<?php
// department.php
require_once 'db.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: index.php");
    exit;
}
$dept = fetch_row($mysqli, "SELECT * FROM departments WHERE id = ?", [$id], 'i');
if (!$dept) {
    header("Location: index.php");
    exit;
}

// fetch services that mention this department (if any)
$dept_services = fetch_all_rows($mysqli, "SELECT s.id, s.name, s.short_description FROM services s JOIN service_department sd ON sd.service_id = s.id WHERE sd.department_id = ? ORDER BY s.name", [$id], 'i');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?=htmlspecialchars($dept['name'])?> — Department</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:Inter,Arial;background:#f6f9fc;margin:0;color:#222}
    .wrap{max-width:1000px;margin:18px auto;padding:16px}
    .card{background:#fff;padding:16px;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.06)}
    img.hero{width:100%;height:340px;object-fit:cover;border-radius:10px}
    .btn{background:#0d6efd;color:#fff;padding:8px 12px;border-radius:8px;text-decoration:none}
    .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:12px}
  </style>
</head>
<body>
  <div class="wrap">
    <a class="btn" href="index.php">&larr; Back to Home</a>
    <div class="card" style="margin-top:12px">
      <img class="hero" src="<?=htmlspecialchars($dept['image'] ?: 'https://via.placeholder.com/1200x340?text=Department')?>" alt="">
      <h1 style="margin-top:12px"><?=htmlspecialchars($dept['name'])?></h1>
      <p style="color:#6c757d"><?=nl2br(htmlspecialchars($dept['long_description'] ?: $dept['short_description'] ?: 'No description.'))?></p>
    </div>

    <?php if(!empty($dept_services)): ?>
      <div class="card" style="margin-top:14px">
        <h3>Services under <?=htmlspecialchars($dept['name'])?></h3>
        <div class="grid">
          <?php foreach($dept_services as $s): ?>
            <div style="padding:12px;border-radius:8px;background:#f8fbff">
              <h4><?=htmlspecialchars($s['name'])?></h4>
              <p style="color:#6c757d"><?=htmlspecialchars($s['short_description'])?></p>
              <a class="btn" href="service.php?id=<?= (int)$s['id'] ?>">View</a>
            </div>
          <?php endforeach;?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
