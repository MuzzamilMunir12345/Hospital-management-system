<?php
// service.php
require_once 'db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit;
}
$service = fetch_row($mysqli, "SELECT * FROM services WHERE id = ?", [$id], 'i');
if (!$service) {
    header("Location: index.php");
    exit;
}

// optionally fetch related departments or doctors (example)
$related_depts = fetch_all_rows($mysqli, "SELECT id, name FROM departments WHERE id IN (SELECT department_id FROM service_department WHERE service_id = ?) ORDER BY name", [$id], 'i');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?=htmlspecialchars($service['name'])?> — Service</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:Inter,Arial;background:#f6f9fc;margin:0;color:#222}
    .wrap{max-width:900px;margin:18px auto;padding:16px}
    .hero{display:flex;gap:18px;align-items:flex-start}
    .hero img{width:320px;height:220px;object-fit:cover;border-radius:10px}
    .card{background:#fff;padding:16px;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.06)}
    .btn{background:#0d6efd;color:#fff;padding:8px 12px;border-radius:8px;text-decoration:none}
    h1{margin:0 0 8px}
    .meta{color:#6c757d;font-size:14px;margin-bottom:12px}
    .section{margin-top:16px}
  </style>
</head>
<body>
  <div class="wrap">
    <a class="btn" href="index.php">&larr; Back to Home</a>
    <div class="hero" style="margin-top:12px">
      <img src="<?=htmlspecialchars($service['image'] ?: 'https://via.placeholder.com/320x220')?>" alt="">
      <div>
        <div class="card">
          <h1><?=htmlspecialchars($service['name'])?></h1>
          <div class="meta">Category: <?=htmlspecialchars($service['category'] ?: 'General')?></div>
          <p><?=nl2br(htmlspecialchars($service['long_description'] ?: $service['short_description'] ?: 'No description available.'))?></p>
        </div>

        <?php if(!empty($related_depts)): ?>
          <div class="card section">
            <h3>Related Departments</h3>
            <ul>
              <?php foreach($related_depts as $rd): ?>
                <li><a href="department.php?id=<?= (int)$rd['id'] ?>"><?=htmlspecialchars($rd['name'])?></a></li>
              <?php endforeach;?>
            </ul>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="card section">
      <h3>How to book / prepare</h3>
      <p><?=nl2br(htmlspecialchars($service['preparation'] ?? "Call the hospital to schedule. Bring prior reports if available."))?></p>
    </div>
  </div>
</body>
</html>
