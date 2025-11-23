<?php

require 'db.php';
session_start();

$msg = '';

// update units
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_units'])) {
    $id = (int)$_POST['id'];
    $units = max(0, (int)$_POST['units']);
    $stmt = $mysqli->prepare("UPDATE blood_bank SET units_available=? WHERE id=?");
    $stmt->bind_param('ii',$units,$id);
    $stmt->execute(); $stmt->close();
    $msg = "Updated stock.";
}

// create new request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['make_request'])) {
    $patient = trim($_POST['patient'] ?? '');
    $group = $_POST['blood_group'] ?? '';
    $units = max(1,(int)($_POST['units'] ?? 1));
    $stmt = $mysqli->prepare("INSERT INTO blood_requests (patient_name, blood_group, units_requested) VALUES (?,?,?)");
    $stmt->bind_param('ssi',$patient,$group,$units);
    $stmt->execute(); $stmt->close();
    $msg = "Request submitted.";
}

// approve / reject / fulfill admin actions
if (isset($_GET['action']) && isset($_GET['rid'])) {
    $rid = (int)$_GET['rid'];
    $act = $_GET['action'];
    if ($act==='approve') {
        // check available units and reduce
        $rq = $mysqli->query("SELECT * FROM blood_requests WHERE id=$rid")->fetch_assoc();
        if ($rq) {
            $bg = $mysqli->real_escape_string($rq['blood_group']);
            $unitsReq = (int)$rq['units_requested'];
            $bank = $mysqli->query("SELECT * FROM blood_bank WHERE blood_group='$bg'")->fetch_assoc();
            if ($bank && $bank['units_available'] >= $unitsReq) {
                $mysqli->query("UPDATE blood_bank SET units_available = units_available - $unitsReq WHERE blood_group='$bg'");
                $mysqli->query("UPDATE blood_requests SET status='Fulfilled' WHERE id=$rid");
                $msg = "Request fulfilled and stock updated.";
            } else {
                $mysqli->query("UPDATE blood_requests SET status='Approved' WHERE id=$rid");
                $msg = "Request approved (awaiting fulfillment).";
            }
        }
    } elseif ($act==='reject') {
        $mysqli->query("UPDATE blood_requests SET status='Rejected' WHERE id=$rid");
        $msg = "Request rejected.";
    } elseif ($act==='fulfill') {
        $mysqli->query("UPDATE blood_requests SET status='Fulfilled' WHERE id=$rid");
        $msg = "Request marked fulfilled.";
    }
    header("Location: blood_bank.php");
    exit;
}

// fetch
$bankRes = $mysqli->query("SELECT * FROM blood_bank ORDER BY FIELD(blood_group,'O+','O-','A+','A-','B+','B-','AB+','AB-') ASC");
$bank = $bankRes->fetch_all(MYSQLI_ASSOC);

$requests = $mysqli->query("SELECT * FROM blood_requests ORDER BY requested_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html><html><head>
<meta charset="utf-8"><title>Blood Bank — Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="p-4">
<div class="container">
  <h3>Blood Bank</h3>
  <?php if($msg): ?><div class="alert alert-info"><?=htmlspecialchars($msg)?></div><?php endif; ?>

  <div class="row">
    <div class="col-md-6">
      <h5>Current Stock</h5>
      <table class="table table-sm">
        <thead><tr><th>Group</th><th>Units</th><th>Update</th></tr></thead>
        <tbody>
          <?php foreach($bank as $b): ?>
          <tr>
            <td><?=htmlspecialchars($b['blood_group'])?></td>
            <td><?= (int)$b['units_available'] ?></td>
            <td>
              <form method="post" class="d-flex gap-2 align-items-center">
                <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                <input type="number" name="units" class="form-control form-control-sm" min="0" style="width:90px" value="<?= (int)$b['units_available'] ?>">
                <button name="update_units" value="1" class="btn btn-sm btn-primary">Save</button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="col-md-6">
      <h5>Make a Blood Request (public use)</h5>
      <form method="post" class="row g-2">
        <input type="hidden" name="make_request" value="1">
        <div class="col-6"><input name="patient" class="form-control" placeholder="Patient name" required></div>
        <div class="col-3">
          <select name="blood_group" class="form-select" required>
            <option value="">Group</option>
            <?php foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $g): ?>
              <option value="<?=$g?>"><?=$g?></option>
            <?php endforeach;?>
          </select>
        </div>
        <div class="col-3"><input type="number" name="units" class="form-control" min="1" value="1" required></div>
        <div class="col-12"><button class="btn btn-success btn-sm">Request</button></div>
      </form>
    </div>
  </div>

  <hr>
  <h5>Requests</h5>
  <table class="table table-sm">
    <thead><tr><th>#</th><th>Patient</th><th>Group</th><th>Units</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach($requests as $r): ?>
        <tr>
          <td><?= (int)$r['id'] ?></td>
          <td><?= htmlspecialchars($r['patient_name']) ?></td>
          <td><?= htmlspecialchars($r['blood_group']) ?></td>
          <td><?= (int)$r['units_requested'] ?></td>
          <td><?= htmlspecialchars($r['status']) ?></td>
          <td>
            <?php if($r['status']==='Pending'): ?>
              <a href="?action=approve&rid=<?= (int)$r['id'] ?>" class="btn btn-sm btn-primary">Approve</a>
              <a href="?action=reject&rid=<?= (int)$r['id'] ?>" class="btn btn-sm btn-danger">Reject</a>
            <?php elseif($r['status']==='Approved'): ?>
              <a href="?action=fulfill&rid=<?= (int)$r['id'] ?>" class="btn btn-sm btn-success">Fulfill</a>
            <?php else: ?>
              <small class="text-muted">-</small>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

</div>
</body></html>
