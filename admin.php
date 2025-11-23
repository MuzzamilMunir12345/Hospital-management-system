<?php
// admin.php
// Single-file professional HMS admin panel (PHP + MySQL + Bootstrap)
// ---------------------------------------------------------------
// - Update DB credentials below
// - This file contains API endpoints (GET via ?api=..., POST via ?api=...)
// - Demo admin credentials can be created using provided SQL (see comment at bottom)
// ---------------------------------------------------------------
session_start();
date_default_timezone_set('Asia/Karachi');

/* ================== CONFIG ================== */
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';      // <-- set your DB password
$dbName = 'hms'; // <-- set your DB name

$mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($mysqli->connect_errno) {
    http_response_code(500);
    echo "DB connection failed: " . $mysqli->connect_error;
    exit;
}

/* ================== HELPERS ================== */
function h($s){ return htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8'); }
function is_logged(){ return !empty($_SESSION['admin_id']); }
function require_login(){ if (!is_logged()){ header('Location: ?action=login'); exit; } }
function safe_fetch_all($res){ $out=[]; if ($res && $res instanceof mysqli_result) while($r=$res->fetch_assoc()) $out[]=$r; return $out; }
function safe_fetch_assoc($res){ return ($res && $res instanceof mysqli_result) ? $res->fetch_assoc() : null; }
function sanitize_table($t){ return preg_replace('/[^a-z0-9_]/i','',$t); }
function count_rows($mysqli,$table){ $table = sanitize_table($table); $r = $mysqli->query("SELECT COUNT(*) AS c FROM `{$table}`"); if(!$r) return 0; $a = $r->fetch_assoc(); return (int)($a['c'] ?? 0); }
function json_resp($arr){ header('Content-Type: application/json; charset=utf-8'); echo json_encode($arr); exit; }

/* Flash messaging (for redirects) */
if (!isset($_SESSION['flash'])) $_SESSION['flash'] = null;
$flash = $_SESSION['flash']; $_SESSION['flash'] = null;

/* ================== ROUTING ================== */
$action = $_GET['action'] ?? 'dashboard';
$module = $_GET['module'] ?? ''; // for CRUD module selection

/* ================== API (AJAX) ================== */
if (isset($_GET['api'])) {
    $api = $_GET['api'];
    // GET: appointments list
    if ($api === 'appointments') {
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 200;
        $res = $mysqli->query("SELECT * FROM appointments ORDER BY appointment_date DESC, created_at DESC LIMIT $limit");
        $rows = safe_fetch_all($res);
        json_resp(['ok'=>1,'data'=>$rows]);
    }

    // GET: dashboard stats
    if ($api === 'stats') {
        $stats = [
            'patients' => count_rows($mysqli,'patients'),
            'doctors' => count_rows($mysqli,'doctors'),
            'appointments' => count_rows($mysqli,'appointments'),
            'medicines' => count_rows($mysqli,'medicines'),
        ];
        json_resp(['ok'=>1,'data'=>$stats]);
    }

    // POST: update appointment status
    if ($api === 'update_status' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        parse_str(file_get_contents("php://input"), $post);
        $id = (int)($post['id'] ?? 0);
        $mode = ($post['mode'] === 'approve') ? 'Approved' : 'Rejected';
        $stmt = $mysqli->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $mode, $id);
        $ok = $stmt->execute();
        json_resp(['ok'=>$ok?1:0,'status'=>$mode]);
    }

    // POST: CRUD endpoints for patients/doctors/medicines (create/edit/delete)
    if ($api === 'patient_create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        parse_str(file_get_contents("php://input"), $post);
        $name = trim($post['name'] ?? '');
        $phone = trim($post['phone'] ?? '');
        $email = trim($post['email'] ?? '');
        $notes = trim($post['notes'] ?? '');
        if ($name === '') json_resp(['ok'=>0,'error'=>'Name required']);
        $stmt = $mysqli->prepare("INSERT INTO patients (name, phone, email, notes) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss",$name,$phone,$email,$notes);
        $ok = $stmt->execute();
        json_resp(['ok'=>$ok?1:0,'id'=>$mysqli->insert_id]);
    }

    if ($api === 'patient_delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        parse_str(file_get_contents("php://input"), $post);
        $id = (int)($post['id'] ?? 0);
        $stmt = $mysqli->prepare("DELETE FROM patients WHERE id = ?");
        $stmt->bind_param("i",$id);
        $ok = $stmt->execute();
        json_resp(['ok'=>$ok?1:0]);
    }

    // doctors CRUD (create)
    if ($api === 'doctor_create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        parse_str(file_get_contents("php://input"), $post);
        $name = trim($post['name'] ?? '');
        $spec = trim($post['specialization'] ?? '');
        if ($name === '') json_resp(['ok'=>0,'error'=>'Name required']);
        $stmt = $mysqli->prepare("INSERT INTO doctors (name, specialization) VALUES (?,?)");
        $stmt->bind_param("ss",$name,$spec);
        $ok = $stmt->execute();
        json_resp(['ok'=>$ok?1:0,'id'=>$mysqli->insert_id]);
    }

    // medicines CRUD (create)
    if ($api === 'medicine_create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        parse_str(file_get_contents("php://input"), $post);
        $name = trim($post['name'] ?? '');
        $sku = trim($post['sku'] ?? '');
        $price = (float)($post['price'] ?? 0);
        $stock = (int)($post['stock'] ?? 0);
        if ($name === '') json_resp(['ok'=>0,'error'=>'Name required']);
        $stmt = $mysqli->prepare("INSERT INTO medicines (name, sku, price, stock) VALUES (?,?,?,?)");
        $stmt->bind_param("ssdi",$name,$sku,$price,$stock);
        $ok = $stmt->execute();
        json_resp(['ok'=>$ok?1:0,'id'=>$mysqli->insert_id]);
    }

    // appointment counts grouped by status
    if ($api === 'appt_counts') {
        $res = $mysqli->query("SELECT status, COUNT(*) AS c FROM appointments GROUP BY status");
        $rows = safe_fetch_all($res);
        json_resp(['ok'=>1,'data'=>$rows]);
    }

    // unknown api
    json_resp(['ok'=>0,'error'=>'unknown api']);
}

/* ================== POST HANDLERS (non-AJAX) ========== */
/* Login form */
if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = trim($_POST['password'] ?? '');
    if ($user === '' || $pass === '') {
        $_SESSION['login_error'] = "Enter username & password.";
        header("Location:?action=login"); exit;
    }
    // demo uses SHA256 (replace with password_verify in production)
    $sha = hash('sha256', $pass);
    $stmt = $mysqli->prepare("SELECT id, username, full_name FROM admins WHERE username = ? AND password_hash = ?");
    $stmt->bind_param("ss", $user, $sha);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = safe_fetch_assoc($res);
    if ($row) {
        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['admin_user'] = $row['username'];
        $_SESSION['admin_name'] = $row['full_name'] ?: $row['username'];
        header("Location:?action=dashboard"); exit;
    } else {
        $_SESSION['login_error'] = "Invalid credentials.";
        header("Location:?action=login"); exit;
    }
}

/* Logout */
if ($action === 'logout') { session_destroy(); header("Location:?action=login"); exit; }

/* Admin forms: create/edit/delete for patients/doctors/medicines handled via admin_post */
if ($action === 'admin_post' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();
    $flash = null;

    // Patients: save / delete
    if (isset($_POST['save_patient'])) {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $notes = trim($_POST['notes'] ?? '');
        if ($name === '') $flash = "Patient name required.";
        else {
            if ($id > 0) {
                $stmt = $mysqli->prepare("UPDATE patients SET name=?, phone=?, email=?, notes=? WHERE id=?");
                $stmt->bind_param("ssssi",$name,$phone,$email,$notes,$id);
                $stmt->execute();
                $flash = "Patient updated.";
            } else {
                $stmt = $mysqli->prepare("INSERT INTO patients (name,phone,email,notes) VALUES (?,?,?,?)");
                $stmt->bind_param("ssss",$name,$phone,$email,$notes);
                $stmt->execute();
                $flash = "Patient added.";
            }
        }
    }
    if (isset($_POST['delete_patient'])) {
        $pid = (int)$_POST['delete_patient'];
        $stmt = $mysqli->prepare("DELETE FROM patients WHERE id=?");
        $stmt->bind_param("i",$pid); $stmt->execute();
        $flash = "Patient deleted.";
    }

    // Doctors
    if (isset($_POST['save_doctor'])) {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $spec = trim($_POST['specialization'] ?? '');
        if ($name === '') $flash = "Doctor name required.";
        else {
            if ($id > 0) {
                $stmt = $mysqli->prepare("UPDATE doctors SET name=?, specialization=? WHERE id=?");
                $stmt->bind_param("ssi",$name,$spec,$id); $stmt->execute(); $flash = "Doctor updated.";
            } else {
                $stmt = $mysqli->prepare("INSERT INTO doctors (name,specialization) VALUES (?,?)");
                $stmt->bind_param("ss",$name,$spec); $stmt->execute(); $flash = "Doctor added.";
            }
        }
    }
    if (isset($_POST['delete_doctor'])) {
        $did = (int)$_POST['delete_doctor']; $stmt = $mysqli->prepare("DELETE FROM doctors WHERE id=?"); $stmt->bind_param("i",$did); $stmt->execute(); $flash = "Doctor deleted.";
    }

    // Medicines
    if (isset($_POST['save_medicine'])) {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $sku = trim($_POST['sku'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $stock = (int)($_POST['stock'] ?? 0);
        if ($name === '') $flash = "Medicine name required.";
        else {
            if ($id > 0) {
                $stmt = $mysqli->prepare("UPDATE medicines SET name=?, sku=?, price=?, stock=? WHERE id=?");
                $stmt->bind_param("ssdii",$name,$sku,$price,$stock,$id); $stmt->execute(); $flash = "Medicine updated.";
            } else {
                $stmt = $mysqli->prepare("INSERT INTO medicines (name,sku,price,stock) VALUES (?,?,?,?)");
                $stmt->bind_param("ssdi",$name,$sku,$price,$stock); $stmt->execute(); $flash = "Medicine added.";
            }
        }
    }
    if (isset($_POST['delete_medicine'])) {
        $mid = (int)$_POST['delete_medicine']; $stmt = $mysqli->prepare("DELETE FROM medicines WHERE id=?"); $stmt->bind_param("i",$mid); $stmt->execute(); $flash = "Medicine deleted.";
    }

    // Appointment approve/reject fallback (non-AJAX)
    if (isset($_POST['appt_action']) && isset($_POST['appt_id'])) {
        $aid = (int)$_POST['appt_id'];
        $mode = $_POST['appt_action'] === 'approve' ? 'Approved' : 'Rejected';
        $stmt = $mysqli->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $mode, $aid); $stmt->execute();
        $flash = "Appointment #{$aid} updated to {$mode}.";
    }

    $_SESSION['flash'] = $flash;
    header("Location:?action=dashboard"); exit;
}

/* ================== FETCH LISTS FOR RENDER ================== */
$departments_list = safe_fetch_all($mysqli->query("SELECT * FROM departments ORDER BY id DESC LIMIT 200"));
$doctors_list = safe_fetch_all($mysqli->query("SELECT * FROM doctors ORDER BY id DESC LIMIT 200"));
$medicines_list = safe_fetch_all($mysqli->query("SELECT * FROM medicines ORDER BY id DESC LIMIT 200"));
$appointments_list = safe_fetch_all($mysqli->query("SELECT * FROM patients ORDER BY gender DESC, created_at DESC LIMIT 200"));
$orders_list = safe_fetch_all($mysqli->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 100"));

/* ================== RENDER HTML ================== */
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1"/>
  <title>Admin • HMS</title>

  <!-- CSS libs -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root{--accent:#1366d6}
    body{background:#f5f7fb;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,Helvetica,Arial}
    .sidebar{min-height:100vh;background:#fff;border-right:1px solid #eef2f7}
    .card-hover{transition:all .18s ease}
    .card-hover:hover{box-shadow:0 12px 30px rgba(15,23,42,.06);transform:translateY(-6px)}
    .small-muted{color:#6b7280;font-size:.92rem}
    .badge-status{font-size:.85rem;padding:.42em .6em;border-radius:.35rem}
    .stat-value{font-size:1.6rem;font-weight:700}
    .toast-notify{position:fixed;right:20px;top:20px;z-index:1050}
    .nowrap{white-space:nowrap}
    .table-sm td, .table-sm th{vertical-align:middle}
    footer{color:#94a3b8;padding:18px 0}
    .search-input{max-width:360px}
  </style>
</head>
<body>
<?php if (!is_logged()): ?>
  <!-- LOGIN -->
  <?php if ($action === 'login'): ?>
    <div class="container py-5">
      <div class="row justify-content-center">
        <div class="col-md-5">
          <div class="card shadow-sm">
            <div class="card-body">
              <h4 class="mb-3">Admin Sign in</h4>
              <?php if (!empty($_SESSION['login_error'])): ?><div class="alert alert-danger"><?=h($_SESSION['login_error'])?></div><?php unset($_SESSION['login_error']); endif; ?>
              <form method="post" action="?action=login">
                <div class="mb-2"><label class="form-label">Username</label><input name="username" class="form-control" placeholder="admin"></div>
                <div class="mb-3"><label class="form-label">Password</label><input name="password" type="password" class="form-control" placeholder="••••••"></div>
                <div class="d-flex justify-content-between align-items-center">
                  <button class="btn btn-primary">Sign in</button>
                  <a class="small-muted" href="?action=book">Book appointment (public)</a>
                </div>
              </form>
              <hr>
              <div class="small-muted">Demo admin: <strong>admin</strong> / <strong>password123</strong></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php else: ?>
    <!-- If not logged and not on login: redirect -->
    <?php header("Location:?action=login"); exit; ?>
  <?php endif; ?>

<?php else: ?>
  <!-- MAIN ADMIN UI -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="?action=dashboard">HMS Admin</a>
      <form class="d-none d-md-flex" role="search">
        <input class="form-control search-input" placeholder="Search patients, doctors, appointments...">
      </form>
      <div class="d-flex align-items-center gap-3">
        <div class="small-muted">Signed in as <?=h($_SESSION['admin_name'])?></div>
        <a class="btn btn-outline-secondary btn-sm" href="?action=logout">Logout</a>
      </div>
    </div>
  </nav>

  <div class="container-fluid">
    <div class="row">
      <aside class="col-lg-2 sidebar p-3">
        <h6 class="text-muted">Menu</h6>
        <div class="list-group mb-3">
          <a class="list-group-item list-group-item-action <?= $action==='dashboard' ? 'active' : '' ?>" href="?action=dashboard">Dashboard</a>
          <a class="list-group-item list-group-item-action <?= $action==='appointments' ? 'active' : '' ?>" href="?action=appointments">Appointments</a>
          <a class="list-group-item list-group-item-action <?= $action==='patients' ? 'active' : '' ?>" href="?action=patients">Patients</a>
          <a class="list-group-item list-group-item-action <?= $action==='doctors' ? 'active' : '' ?>" href="?action=doctors">Doctors</a>
          <a class="list-group-item list-group-item-action <?= $action==='medicines' ? 'active' : '' ?>" href="?action=medicines">Medicines</a>
          <a class="list-group-item list-group-item-action <?= $action==='orders' ? 'active' : '' ?>" href="?action=orders">Orders</a>
          <a class="list-group-item list-group-item-action" href="?action=settings">Settings</a>
        </div>

        <div class="small-muted">Quick</div>
        <div class="d-grid gap-2 mt-2">
          <a class="btn btn-sm btn-primary" href="?action=appointments">Open appointments</a>
          <a class="btn btn-sm btn-outline-secondary" href="?action=patients">Manage patients</a>
        </div>
      </aside>

      <main class="col-lg-10 p-4">
        <?php if (!empty($flash)): ?><div class="alert alert-success"><?=h($flash)?></div><?php endif; ?>

        <?php if ($action === 'dashboard'): ?>
          <div class="row g-3">
            <div class="col-md-3">
              <div class="card p-3 card-hover">
                <div class="d-flex justify-content-between">
                  <div><div class="small-muted">Patients</div><div class="stat-value"><?=count_rows($mysqli,'patients')?></div></div>
                  <i class="bi bi-people" style="font-size:1.6rem;color:var(--accent)"></i>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card p-3 card-hover">
                <div class="d-flex justify-content-between">
                  <div><div class="small-muted">Doctors</div><div class="stat-value"><?=count_rows($mysqli,'doctors')?></div></div>
                  <i class="bi bi-person-badge" style="font-size:1.6rem;color:#16a34a"></i>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card p-3 card-hover">
                <div class="d-flex justify-content-between">
                  <div><div class="small-muted">Appointments</div><div class="stat-value"><?=count_rows($mysqli,'appointments')?></div></div>
                  <i class="bi bi-calendar-event" style="font-size:1.6rem;color:#f59e0b"></i>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card p-3 card-hover">
                <div class="d-flex justify-content-between">
                  <div><div class="small-muted">Medicines</div><div class="stat-value"><?=count_rows($mysqli,'medicines')?></div></div>
                  <i class="bi bi-capsule" style="font-size:1.6rem;color:#ef4444"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="row mt-4">
            <div class="col-lg-8">
              <div class="card p-3">
                <div class="d-flex justify-content-between align-items-center">
                  <h5 class="mb-0">Latest Appointments</h5>
                  <div class="small-muted">Auto-refreshing list</div>
                </div>
                <div class="table-responsive mt-2" style="max-height:420px;overflow:auto">
                  <table class="table table-sm table-hover" id="liveApptTable">
                    <thead class="table-light"><tr><th>ID</th><th>Patient</th><th>When</th><th>Dept</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody><!-- filled by JS --></tbody>
                  </table>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="card p-3 mb-3">
                <h6>Appointment Status</h6>
                <canvas id="statusChart" height="200"></canvas>
              </div>
              <div class="card p-3">
                <h6>Recent Orders</h6>
                <ul class="list-group list-group-flush mt-2">
                  <?php foreach(array_slice($orders_list,0,6) as $o): ?>
                    <li class="list-group-item small-muted nowrap">#<?=h($o['id'])?> — <?=h($o['patient_name'] ?? 'N/A')?> <span class="float-end">Rs <?=number_format((float)($o['total'] ?? 0),2)?></span></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </div>
          </div>

        <?php elseif ($action === 'appointments'): ?>
          <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h5>Appointments</h5>
              <div class="small-muted">Approve / Reject — table updates automatically</div>
            </div>
            <div class="table-responsive">
              <table class="table table-striped table-sm" id="appointmentsTable">
                <thead><tr><th>ID</th><th>Patient</th><th>Phone / Email</th><th>When</th><th>Department</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                  <?php foreach($appointments_list as $p): ?>
                    <tr data-id="<?=h($p['id'])?>">
                      <td><?=h($p['id'])?></td>
                      <td><?=h($p['name'])?></td>
                      <td><?=h($p['phone'])?> <?= $p['email'] ? '/ ' . h($p['email']) : '' ?></td>
                      <td><?=h($p['appointment_date'])?></td>
                      <td><?=h($p['department'])?></td>
                      <td><span class="badge <?=($p['status']==='Approved')? 'bg-success' : (($p['status']==='Rejected')? 'bg-danger':'bg-secondary')?> badge-status"><?=h($p['status'] ?? 'Pending')?></span></td>
                      <td class="nowrap">
                        <button class="btn btn-sm btn-success btn-appr" data-id="<?=h($p['id'])?>" <?=($p['status']==='Approved')? 'disabled':''?>>Approve</button>
                        <button class="btn btn-sm btn-danger btn-rej" data-id="<?=h($p['id'])?>" <?=($p['status']==='Rejected')? 'disabled':''?>>Reject</button>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>

        <?php elseif ($action === 'patients'): ?>
          <div class="card p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center">
              <h5>Patients</h5>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#patientModal" onclick="patientForm(0)">Add Patient</button>
            </div>
          </div>
          <div class="card p-3">
            <div class="table-responsive">
              <table class="table table-striped table-sm" id="patientsTable">
                <thead><tr><th>#</th><th>Name</th><th>Phone</th><th>Email</th><th>Notes</th><th>Action</th></tr></thead>
                <tbody>
                  <?php foreach($patients_list as $pt): ?>
                    <tr>
                      <td><?=h($pt['id'])?></td>
                      <td><?=h($pt['name'])?></td>
                      <td><?=h($pt['phone'])?></td>
                      <td><?=h($pt['email'])?></td>
                      <td><?=h($pt['notes'])?></td>
                      <td class="nowrap">
                        <button class="btn btn-sm btn-outline-primary" onclick='patientForm(<?=json_encode($pt)?>)'>Edit</button>
                        <form method="post" style="display:inline" onsubmit="return confirm('Delete patient?');">
                          <input type="hidden" name="delete_patient" value="<?=h($pt['id'])?>">
                          <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>

        <?php elseif ($action === 'doctors'): ?>
          <div class="card p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center">
              <h5>Doctors</h5>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#doctorModal" onclick="doctorForm(0)">Add Doctor</button>
            </div>
          </div>
          <div class="card p-3">
            <div class="table-responsive">
              <table class="table table-striped table-sm" id="doctorsTable">
                <thead><tr><th>#</th><th>Name</th><th>Specialization</th><th>Action</th></tr></thead>
                <tbody>
                  <?php foreach($doctors_list as $d): ?>
                    <tr>
                      <td><?=h($d['id'])?></td>
                      <td><?=h($d['name'])?></td>
                      <td><?=h($d['specialization'])?></td>
                      <td class="nowrap">
                        <button class="btn btn-sm btn-outline-primary" onclick='doctorForm(<?=json_encode($d)?>)'>Edit</button>
                        <form method="post" style="display:inline" onsubmit="return confirm('Delete doctor?');">
                          <input type="hidden" name="delete_doctor" value="<?=h($d['id'])?>">
                          <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>

        <?php elseif ($action === 'medicines'): ?>
          <div class="card p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center">
              <h5>Medicines</h5>
              <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#medicineModal" onclick="medicineForm(0)">Add Medicine</button>
            </div>
          </div>
          <div class="card p-3">
            <div class="table-responsive">
              <table class="table table-striped table-sm" id="medTable">
                <thead><tr><th>#</th><th>Name</th><th>SKU</th><th>Price</th><th>Stock</th><th>Action</th></tr></thead>
                <tbody>
                  <?php foreach($medicines_list as $m): ?>
                    <tr>
                      <td><?=h($m['id'])?></td>
                      <td><?=h($m['name'])?></td>
                      <td><?=h($m['sku'])?></td>
                      <td>Rs <?=number_format((float)$m['price'],2)?></td>
                      <td><?=h($m['stock'])?></td>
                      <td class="nowrap">
                        <button class="btn btn-sm btn-outline-primary" onclick='medicineForm(<?=json_encode($m)?>)'>Edit</button>
                        <form method="post" style="display:inline" onsubmit="return confirm('Delete medicine?');">
                          <input type="hidden" name="delete_medicine" value="<?=h($m['id'])?>">
                          <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>

        <?php elseif ($action === 'orders'): ?>
          <div class="card p-3">
            <h5>Orders / Billing</h5>
            <div class="table-responsive">
              <table class="table table-striped table-sm" id="ordersTable">
                <thead><tr><th>#</th><th>Patient</th><th>Total</th><th>Status</th><th>Placed</th></tr></thead>
                <tbody>
                  <?php foreach($orders_list as $o): ?>
                    <tr><td><?=h($o['id'])?></td><td><?=h($o['patient_name'])?></td><td>Rs <?=number_format((float)$o['total'],2)?></td><td><?=h($o['status'])?></td><td><?=h($o['created_at'])?></td></tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>

        <?php elseif ($action === 'settings'): ?>
          <div class="card p-3">
            <h5>Settings</h5>
            <p class="small-muted">This demo includes a settings placeholder. For production add password change (use password_hash), role management, audit logs, etc.</p>
          </div>
        <?php endif; ?>

        <footer class="mt-4">&copy; <?=date('Y')?> HMS — Admin panel</footer>
      </main>
    </div>
  </div>

  <!-- Modals: patient/doctor/medicine -->
  <div class="modal fade" id="patientModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <form method="post" action="?action=admin_post" class="modal-content">
        <input type="hidden" name="id" id="patient_id" value="0">
        <div class="modal-header"><h5 class="modal-title">Patient</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-2"><label>Name</label><input name="name" id="patient_name" class="form-control" required></div>
          <div class="mb-2"><label>Phone</label><input name="phone" id="patient_phone" class="form-control"></div>
          <div class="mb-2"><label>Email</label><input name="email" id="patient_email" class="form-control"></div>
          <div class="mb-2"><label>Notes</label><textarea name="notes" id="patient_notes" class="form-control"></textarea></div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="save_patient" class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>

  <div class="modal fade" id="doctorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
      <form method="post" action="?action=admin_post" class="modal-content">
        <input type="hidden" name="id" id="doctor_id" value="0">
        <div class="modal-header"><h5 class="modal-title">Doctor</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-2"><label>Name</label><input name="name" id="doctor_name" class="form-control" required></div>
          <div class="mb-2"><label>Specialization</label><input name="specialization" id="doctor_spec" class="form-control"></div>
        </div>
        <div class="modal-footer"><button type="submit" name="save_doctor" class="btn btn-primary">Save</button></div>
      </form>
    </div>
  </div>

  <div class="modal fade" id="medicineModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
      <form method="post" action="?action=admin_post" class="modal-content">
        <input type="hidden" name="id" id="medicine_id" value="0">
        <div class="modal-header"><h5 class="modal-title">Medicine</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-2"><label>Name</label><input name="name" id="medicine_name" class="form-control" required></div>
          <div class="mb-2"><label>SKU</label><input name="sku" id="medicine_sku" class="form-control"></div>
          <div class="row">
            <div class="col-md-6 mb-2"><label>Price</label><input name="price" id="medicine_price" type="number" step="0.01" class="form-control"></div>
            <div class="col-md-6 mb-2"><label>Stock</label><input name="stock" id="medicine_stock" type="number" class="form-control"></div>
          </div>
        </div>
        <div class="modal-footer"><button type="submit" name="save_medicine" class="btn btn-primary">Save</button></div>
      </form>
    </div>
  </div>

  <!-- Toast container -->
  <div class="toast-notify"></div>

<?php endif; // logged conditional ?>

<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios@1.4.0/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
/* Utility: show toast */
function showToast(title, body, type='info') {
  const container = document.querySelector('.toast-notify');
  const id = 't' + Date.now();
  const colors = {info:'primary', success:'success', danger:'danger'};
  const html = `<div id="${id}" class="toast align-items-center text-bg-${colors[type]||'primary'} border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body"><strong>${title}</strong><div>${body}</div></div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>`;
  container.insertAdjacentHTML('beforeend', html);
  const el = document.getElementById(id);
  const t = new bootstrap.Toast(el, {delay: 4500});
  t.show();
  el.addEventListener('hidden.bs.toast', ()=> el.remove());
}

/* DataTables init */
$(document).ready(function(){
  if ($('#appointmentsTable').length) $('#appointmentsTable').DataTable({responsive:true, pageLength: 25});
  if ($('#patientsTable').length) $('#patientsTable').DataTable({responsive:true, pageLength: 25});
  if ($('#doctorsTable').length) $('#doctorsTable').DataTable({responsive:true, pageLength: 25});
  if ($('#medTable').length) $('#medTable').DataTable({responsive:true, pageLength: 25});
  if ($('#ordersTable').length) $('#ordersTable').DataTable({responsive:true, pageLength: 25});
});

/* Escape HTML */
function escapeHtml(s){ if (!s && s !== 0) return ''; return String(s).replace(/[&"'<>\n]/g, function(m){ return {'&':'&amp;','"':'&quot;',"'":'&#39;','<':'&lt;','>':'&gt;','\n':'<br/>'}[m]; }); }

/* Live appointments loader (polling) */
async function loadLiveAppointments() {
  try {
    const res = await axios.get('?api=appointments&limit=200');
    if (res.data && res.data.ok) {
      const rows = res.data.data;
      const liveTableBody = document.querySelector('#liveApptTable tbody');
      if (liveTableBody) {
        liveTableBody.innerHTML = rows.slice(0,80).map(p=>{
          const s = p.status || 'Pending';
          return `<tr data-id="${p.id}">
            <td>${p.id}</td>
            <td>${escapeHtml(p.name)} <div class="small-muted">${escapeHtml(p.email||'')}</div></td>
            <td>${escapeHtml(p.appointment_date)}</td>
            <td>${escapeHtml(p.department||'')}</td>
            <td><span class="badge ${s==='Approved'?'bg-success':(s==='Rejected'?'bg-danger':'bg-secondary')} badge-status">${s}</span></td>
            <td class="nowrap">
              <button class="btn btn-sm btn-success btn-appr" data-id="${p.id}" ${s==='Approved'?'disabled':''}>Approve</button>
              <button class="btn btn-sm btn-danger btn-rej" data-id="${p.id}" ${s==='Rejected'?'disabled':''}>Reject</button>
            </td>
          </tr>`;
        }).join('');
      }

      // update DataTable appointmentsTable if exists
      const dtApi = $('#appointmentsTable').DataTable ? $('#appointmentsTable').DataTable() : null;
      if (dtApi) {
        dtApi.clear();
        rows.forEach(p=>{
          const s = p.status || 'Pending';
          dtApi.row.add([
            p.id,
            `<div>${escapeHtml(p.name)}<div class="small-muted">${escapeHtml(p.email||'')}</div></div>`,
            escapeHtml(p.phone||''),
            escapeHtml(p.appointment_date),
            escapeHtml(p.department||''),
            `<span class="badge ${s==='Approved'?'bg-success':(s==='Rejected'?'bg-danger':'bg-secondary')} badge-status">${s}</span>`,
            `<button class="btn btn-sm btn-success btn-appr" data-id="${p.id}" ${s==='Approved'?'disabled':''}>Approve</button>
             <button class="btn btn-sm btn-danger btn-rej" data-id="${p.id}" ${s==='Rejected'?'disabled':''}>Reject</button>`
          ]);
        });
        dtApi.draw(false);
      }
    }
  } catch (err) {
    console.warn('loadLiveAppointments error', err);
  }
}
loadLiveAppointments();
setInterval(loadLiveAppointments, 7000);

/* Approve / Reject via delegation */
document.addEventListener('click', async function(e){
  if (e.target.matches('.btn-appr') || e.target.matches('.btn-rej')) {
    const id = e.target.getAttribute('data-id');
    const mode = e.target.matches('.btn-appr') ? 'approve' : 'reject';
    if (!confirm('Confirm ' + (mode === 'approve' ? 'Approve' : 'Reject') + ' for appointment #' + id + '?')) return;
    try {
      const res = await axios.post('?api=update_status', new URLSearchParams({id: id, mode: mode}));
      if (res.data && res.data.ok) {
        showToast('Updated', 'Appointment #' + id + ' set to ' + res.data.status, 'success');
        document.querySelectorAll(`tr[data-id='${id}']`).forEach(tr => {
          const badge = tr.querySelector('.badge');
          if (badge) {
            badge.className = 'badge ' + (res.data.status === 'Approved' ? 'bg-success' : 'bg-danger') + ' badge-status';
            badge.textContent = res.data.status;
          }
          const btnA = tr.querySelector('.btn-appr'); const btnR = tr.querySelector('.btn-rej');
          if (btnA) btnA.disabled = res.data.status === 'Approved';
          if (btnR) btnR.disabled = res.data.status === 'Rejected';
        });
        setTimeout(loadChart, 500);
      } else {
        showToast('Error', 'Update failed', 'danger');
      }
    } catch (err) {
      console.error(err); showToast('Network', 'Request failed', 'danger');
    }
  }
});

/* Chart: appointment status counts */
let statusChart = null;
async function loadChart(){
  try {
    const res = await axios.get('?api=appt_counts');
    if (res.data && res.data.ok) {
      const data = res.data.data;
      const labels = data.map(r=>r.status || 'Pending');
      const values = data.map(r=>r.c);
      const ctx = document.getElementById('statusChart');
      if (!ctx) return;
      if (!statusChart) {
        statusChart = new Chart(ctx, {
          type: 'doughnut',
          data: { labels: labels, datasets: [{ data: values }] },
          options: { plugins: { legend: { position: 'bottom' } } }
        });
      } else {
        statusChart.data.labels = labels; statusChart.data.datasets[0].data = values; statusChart.update();
      }
    }
  } catch (err) {
    console.warn('chart load error', err);
  }
}
loadChart();
setInterval(loadChart, 12000);

/* Utility: prefill and open patient modal (object or id=0) */
function patientForm(data) {
  const modal = new bootstrap.Modal(document.getElementById('patientModal'));
  if (!data || data === 0) {
    document.getElementById('patient_id').value = 0;
    document.getElementById('patient_name').value = '';
    document.getElementById('patient_phone').value = '';
    document.getElementById('patient_email').value = '';
    document.getElementById('patient_notes').value = '';
  } else {
    const obj = (typeof data === 'string') ? JSON.parse(data) : data;
    document.getElementById('patient_id').value = obj.id;
    document.getElementById('patient_name').value = obj.name || '';
    document.getElementById('patient_phone').value = obj.phone || '';
    document.getElementById('patient_email').value = obj.email || '';
    document.getElementById('patient_notes').value = obj.notes || '';
  }
  modal.show();
}

function doctorForm(data) {
  const modal = new bootstrap.Modal(document.getElementById('doctorModal'));
  if (!data || data === 0) {
    document.getElementById('doctor_id').value = 0;
    document.getElementById('doctor_name').value = '';
    document.getElementById('doctor_spec').value = '';
  } else {
    const obj = (typeof data === 'string') ? JSON.parse(data) : data;
    document.getElementById('doctor_id').value = obj.id;
    document.getElementById('doctor_name').value = obj.name || '';
    document.getElementById('doctor_spec').value = obj.specialization || '';
  }
  modal.show();
}

function medicineForm(data) {
  const modal = new bootstrap.Modal(document.getElementById('medicineModal'));
  if (!data || data === 0) {
    document.getElementById('medicine_id').value = 0;
    document.getElementById('medicine_name').value = '';
    document.getElementById('medicine_sku').value = '';
    document.getElementById('medicine_price').value = '';
    document.getElementById('medicine_stock').value = '';
  } else {
    const obj = (typeof data === 'string') ? JSON.parse(data) : data;
    document.getElementById('medicine_id').value = obj.id;
    document.getElementById('medicine_name').value = obj.name || '';
    document.getElementById('medicine_sku').value = obj.sku || '';
    document.getElementById('medicine_price').value = obj.price || '';
    document.getElementById('medicine_stock').value = obj.stock || '';
  }
  modal.show();
}
</script>
</body>
</html>

<?php
/* ========== Sample SQL to create tables (run in your DB) ==========
CREATE DATABASE IF NOT EXISTS hms_demo;
USE hms_demo;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  full_name VARCHAR(120),
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- demo admin (username=admin, password=password123)
INSERT INTO admins (username, full_name, password_hash) VALUES ('admin','Hospital Admin', SHA2('password123',256));

CREATE TABLE patients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120),
  phone VARCHAR(40),
  email VARCHAR(120),
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE doctors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120),
  specialization VARCHAR(120),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE medicines (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255),
  sku VARCHAR(80),
  price DECIMAL(10,2) DEFAULT 0,
  stock INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  phone VARCHAR(40),
  email VARCHAR(120),
  appointment_date DATETIME NOT NULL,
  department VARCHAR(120),
  notes TEXT,
  status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE departments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120),
  short VARCHAR(120),
  details TEXT,
  slug VARCHAR(120),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  patient_name VARCHAR(120),
  patient_phone VARCHAR(40),
  total DECIMAL(10,2),
  status VARCHAR(60),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
================================================================= */
?>
