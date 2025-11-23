<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../db.php';

// summary counts
$counts = [];
$counts['departments'] = $mysqli->query("SELECT COUNT(*) as c FROM departments")->fetch_assoc()['c'] ?? 0;
$counts['services'] = $mysqli->query("SELECT COUNT(*) as c FROM services")->fetch_assoc()['c'] ?? 0;
?>
<h4>Dashboard</h4>
<div class="row g-3 mt-2">
  <div class="col-md-3">
    <div class="card p-3">
      <h6>Departments</h6>
      <div class="display-6"><?= (int)$counts['departments'] ?></div>
      <a href="departments.php" class="small">Manage departments</a>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3">
      <h6>Services</h6>
      <div class="display-6"><?= (int)$counts['services'] ?></div>
      <a href="services.php" class="small">Manage services</a>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card p-3">
      <h6>Quick links</h6>
      <div class="d-flex gap-2 flex-wrap">
        <a class="btn btn-sm btn-outline-primary" href="departments.php">Departments</a>
        <a class="btn btn-sm btn-outline-primary" href="services.php">Services</a>
        <a class="btn btn-sm btn-outline-primary" href="../doctors.php">Doctors</a>
        <a class="btn btn-sm btn-outline-primary" href="../pharmacy.php">Pharmacy</a>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
