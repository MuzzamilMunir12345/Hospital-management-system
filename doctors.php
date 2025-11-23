<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'doctors';
$perPage = 10; 

// connect
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("DB connection failed: " . $conn->connect_error);

// read inputs (safe defaults)
$q = trim($_GET['q'] ?? '');
$spec = trim($_GET['spec'] ?? '');
$feesRange = $_GET['fees'] ?? '';
$sort = $_GET['sort'] ?? 'name_asc';
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;


$where = [];
$params = [];
$types = '';

if ($q !== '') {
  $where[] = "(name LIKE CONCAT('%', ?, '%') OR specialization LIKE CONCAT('%', ?, '%') OR bio LIKE CONCAT('%', ?, '%'))";
  $params[] = $q; $params[] = $q; $params[] = $q;
  $types .= 'sss';
}
if ($spec !== '') {
  $where[] = "LOWER(specialization) = LOWER(?)";
  $params[] = $spec; $types .= 's';
}
if ($feesRange === 'low') {
  $where[] = "fees < 1500";
} elseif ($feesRange === 'mid') {
  $where[] = "fees BETWEEN 1500 AND 2499";
} elseif ($feesRange === 'high') {
  $where[] = "fees >= 2500";
}

// combine
$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// sorting
$sort_sql = "ORDER BY name ASC";
if ($sort === 'name_desc') $sort_sql = "ORDER BY name DESC";
if ($sort === 'fees_asc') $sort_sql = "ORDER BY fees ASC";
if ($sort === 'fees_desc') $sort_sql = "ORDER BY fees DESC";
if ($sort === 'exp_desc') $sort_sql = "ORDER BY experience_years DESC";
if ($sort === 'exp_asc') $sort_sql = "ORDER BY experience_years ASC";

// count total
$count_sql = "SELECT COUNT(*) as c FROM doctors $where_sql";
$stmt = $conn->prepare($count_sql);
if ($types) {
  $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$cres = $stmt->get_result()->fetch_assoc();
$total = (int)$cres['c'];
$pages = max(1, (int)ceil($total / $perPage));
$stmt->close();

// fetch page data
$data_sql = "SELECT * FROM doctors $where_sql $sort_sql LIMIT ? OFFSET ?";
$stmt = $conn->prepare($data_sql);
if ($types) {
  // bind params then limit & offset
  $bindNames = $types . 'ii';
  // Add types for LIMIT and OFFSET
$bindNames .= "ii";
$params[] = $perPage;
$params[] = $offset;

// Merge into one array
$bindValues = [];
$bindValues[] = $bindNames; // first element must be types
foreach ($params as $key => $value) {
    $bindValues[] = &$params[$key]; // pass by reference
}

// Bind params dynamically
$stmt->bind_param("sii", $specialization, $limit, $offset);






} else {
  $stmt->bind_param('ii', $perPage, $offset);
}
$stmt->execute();
$res = $stmt->get_result();
$doctors = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();


$specs = $conn->query("SELECT DISTINCT specialization FROM doctors ORDER BY specialization")->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Doctors Directory</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body{background:#f6f8fb}
  .card-doctor{border-radius:12px; box-shadow:0 10px 30px rgba(20,30,60,0.06); overflow:hidden}
  .doc-img{width:140px;height:140px;object-fit:cover;border-radius:8px}
  .badge-fee{font-weight:700;color:#0d6efd}
  .details{display:none}
  .expand-open .details{display:block}
  .expand-open .chev{transform:rotate(180deg)}
   nav {
      background-color: #0d6efd;
      padding: 15px 40px;
      display: flex;
      justify-content: center;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .logo {
      position: absolute;
      left: 40px;
      color: white;
      font-size: 24px;
      font-weight: bold;
    }

    .nav-links {
      display: flex;
      gap: 30px;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      font-size: 16px;
      position: relative;
      transition: 0.3s ease;
    }

    .nav-links a::after {
      content: '';
      position: absolute;
      width: 0%;
      height: 2px;
      bottom: -4px;
      left: 0;
      background-color: white;
      transition: 0.3s ease;
    }

    .nav-links a:hover {
      color: #ffd700;
    }

    .nav-links a:hover::after {
      width: 100%;
    }

    /* Responsive */
    @media (max-width: 768px) {
      nav {
        flex-direction: column;
        align-items: flex-start;
        padding: 15px 20px;
      }

      .logo {
        position: static;
        margin-bottom: 10px;
      }

      .nav-links {
        flex-direction: column;
        width: 100%;
        gap: 15px;
      }

      .nav-links a {
        padding: 10px 0;
        width: 100%;
      }
    }
    .appointment-btn {
  background-color: #ffffffff;
  color: #0d6efd;
  padding: 8px 16px;
  margin-left: 20px;
  border-radius: 20px;
  font-weight: bold;
  text-decoration: none;
  transition: 0.3s ease;
}

.appointment-btn:hover {
  background-color: smoke white ;
  color: #0d6efd;
}
</style>
</head>
<body>
 <nav>
    <div class="logo">HealthCare</div>
    <div class="nav-links">
      <a href="home.php">Home</a>
      <a href="about.php">About</a>
      <a href="services.php">Services</a>
      <a href="doctors.php">Doctors</a> 
      <a href="register.php">Register</a>
      <a href="contact.php">Contact</a>
    </div>
     </div>
  <a href="pharmacy.php" class="appointment-btn">Pharmacy</a>
  </nav>

<main class="container py-4">
  <div class="d-flex gap-3 align-items-center mb-3">
    <form class="row g-2 flex-fill" method="get" id="filterForm">
      <div class="col-md-4">
        <input name="q" value="<?=htmlspecialchars($q)?>" class="form-control" placeholder="Search name / specialization / bio">
      </div>
      <div class="col-md-2">
        <select name="spec" class="form-select">
          <option value="">All Specializations</option>
          <?php foreach($specs as $s): $val = strtolower($s['specialization']); ?>
            <option value="<?=htmlspecialchars($val)?>" <?=($val===strtolower($spec))?'selected':''?>><?=htmlspecialchars($s['specialization'])?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <select name="fees" class="form-select">
          <option value="">All Fees</option>
          <option value="low" <?=$feesRange==='low'?'selected':''?>>Below 1500</option>
          <option value="mid" <?=$feesRange==='mid'?'selected':''?>>1500 - 2499</option>
          <option value="high" <?=$feesRange==='high'?'selected':''?>>2500+</option>
        </select>
      </div>
      <div class="col-md-2">
        <select name="sort" class="form-select">
          <option value="name_asc" <?= $sort==='name_asc' ? 'selected' : '' ?>>Name A→Z</option>
          <option value="name_desc" <?= $sort==='name_desc' ? 'selected' : '' ?>>Name Z→A</option>
          <option value="fees_asc" <?= $sort==='fees_asc' ? 'selected' : '' ?>>Fees Low→High</option>
          <option value="fees_desc" <?= $sort==='fees_desc' ? 'selected' : '' ?>>Fees High→Low</option>
          <option value="exp_desc" <?= $sort==='exp_desc' ? 'selected' : '' ?>>Experience High→Low</option>
        </select>
      </div>
      <div class="col-md-2 d-grid">
        <button class="btn btn-primary">Apply</button>
      </div>
    </form>
  </div>

  <div class="row g-3">
  <?php if (!$doctors): ?>
    <div class="col-12">
      <div class="alert alert-warning">No doctors found for current filters.</div>
    </div>
  <?php endif; ?>

  <?php foreach($doctors as $d): ?>
    <div class="col-md-6 col-lg-4">
      <div class="card card-doctor p-3">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <h5 class="mb-1"><?=htmlspecialchars($d['name'])?></h5>
            <div class="text-muted small">
              <?=htmlspecialchars($d['specialization'])?> • 
              <?=htmlspecialchars($d['experience_text'] ?? ($d['experience'].' Years'))?>
            </div>
          </div>
          <div class="text-end">
            <div class="badge-fee">Rs <?=number_format($d['fees'])?></div>
            <div class="small text-muted">Consultation</div>
          </div>
        </div>

        <div class="mt-2">
          <button class="btn btn-sm btn-outline-secondary toggle-details">
            Details <span class="chev">▾</span>
          </button>
          <a href="appointment.php?doctor=<?=urlencode($d['id'])?>" 
             class="btn btn-sm btn-primary ms-2">Book</a>
          <a href="profile.php?id=<?=urlencode($d['id'])?>" 
             class="btn btn-sm btn-success ms-2">Profile</a>
        </div>

        <div class="mt-3 details bg-light p-3 rounded">
          <div><strong>Availability:</strong> <?=htmlspecialchars($d['availability'])?></div>
          <div><strong>Qualifications:</strong> <?=htmlspecialchars($d['qualifications'] ?? 'MBBS, FCPS')?></div>
          <div><strong>Contact:</strong> <?=htmlspecialchars($d['contact'] ?? '0300-1234567')?></div>
          <div class="mt-2"><?=nl2br(htmlspecialchars($d['bio'] ?? 'No bio available.'))?></div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
``


  <!-- pagination -->
  <div class="d-flex justify-content-between align-items-center mt-4">
    <div>Showing <?=count($doctors)?> of <?=$total?> doctors</div>
    <nav>
      <ul class="pagination mb-0">
        <?php
        $base = '?'.http_build_query(array_merge($_GET, ['page'=>1]));
        $prev = max(1, $page-1);
        $next = min($pages, $page+1);
        ?>
        <li class="page-item <?=$page<=1?'disabled':''?>"><a class="page-link" href="?<?php echo http_build_query(array_merge($_GET,['page'=>$prev])); ?>">Prev</a></li>
        <?php for($i=1;$i<=$pages;$i++): if($pages>10 && abs($i-$page)>5 && $i!==1 && $i!==$pages) continue; ?>
          <li class="page-item <?=$i===$page?'active':''?>"><a class="page-link" href="?<?php echo http_build_query(array_merge($_GET,['page'=>$i])); ?>"><?=$i?></a></li>
        <?php endfor; ?>
        <li class="page-item <?=$page>=$pages?'disabled':''?>"><a class="page-link" href="?<?php echo http_build_query(array_merge($_GET,['page'=>$next])); ?>">Next</a></li>
      </ul>
    </nav>
  </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>

  document.querySelectorAll('.toggle-details').forEach(btn=>{
    btn.addEventListener('click', e=>{
      e.preventDefault();
      const card = btn.closest('.card-doctor');
      card.classList.toggle('expand-open');
      const details = card.querySelector('.details');
      if (card.classList.contains('expand-open')) {
        details.style.display = 'block';
      } else {
        details.style.display = 'none';
      }
    });
  });
</script>
</body>
</html>
