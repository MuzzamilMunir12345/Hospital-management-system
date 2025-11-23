<?php
require 'db.php';
session_start();
// require 'admin_auth.php';

// daily tests last 14 days
$res = $mysqli->query("SELECT DATE(created_at) as day, COUNT(*) as cnt FROM laboratory_tests WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 14 DAY) GROUP BY DATE(created_at) ORDER BY day ASC");
$chart = [];
while($r=$res->fetch_assoc()){
    $chart[] = $r;
}

// blood stock summary
$stocks = $mysqli->query("SELECT blood_group, units_available FROM blood_bank ORDER BY blood_group")->fetch_all(MYSQLI_ASSOC);

// some totals
$total_tests = $mysqli->query("SELECT COUNT(*) as c FROM laboratory_tests")->fetch_assoc()['c'] ?? 0;
$pending_tests = $mysqli->query("SELECT COUNT(*) as c FROM laboratory_tests WHERE status='Pending'")->fetch_assoc()['c'] ?? 0;
$total_blood_units = $mysqli->query("SELECT SUM(units_available) as s FROM blood_bank")->fetch_assoc()['s'] ?? 0;
?>
<!doctype html><html><head>
<meta charset="utf-8"><title>Reports — Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head><body class="p-4">
<div class="container">
  <h3>Reports & Analytics</h3>
  <div class="row g-3 mb-3">
    <div class="col-md-3"><div class="card p-3"><h5>Total Lab Tests</h5><div class="display-6"><?=$total_tests?></div></div></div>
    <div class="col-md-3"><div class="card p-3"><h5>Pending Tests</h5><div class="display-6"><?=$pending_tests?></div></div></div>
    <div class="col-md-3"><div class="card p-3"><h5>Total Blood Units</h5><div class="display-6"><?=$total_blood_units?></div></div></div>
    <div class="col-md-3"><div class="card p-3"><h5>Active Blood Groups</h5><div class="display-6"><?=count($stocks)?></div></div></div>
  </div>

  <div class="card p-3 mb-3">
    <h5>Lab Tests (last 14 days)</h5>
    <canvas id="testsChart" height="120"></canvas>
  </div>

  <div class="card p-3">
    <h5>Blood Stock Summary</h5>
    <div class="row">
      <?php foreach($stocks as $s): ?>
        <div class="col-md-2"><div class="p-2 border rounded text-center">
          <strong><?=htmlspecialchars($s['blood_group'])?></strong><div><?= (int)$s['units_available'] ?> units</div>
        </div></div>
      <?php endforeach; ?>
    </div>
  </div>

</div>

<script>
const chartData = <?= json_encode($chart) ?>;
const labels = chartData.map(r => r.day);
const data = chartData.map(r => parseInt(r.cnt));
const ctx = document.getElementById('testsChart').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: { labels, datasets: [{ label: 'Lab tests per day', data }] },
  options: { responsive:true, maintainAspectRatio:false }
});
</script>
</body></html>
