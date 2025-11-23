<?php
$services = [
  1 => ["title" => "Cardiology", "desc" => "Detailed info about Cardiology department. Specialists, treatments, and facilities."],
  2 => ["title" => "Neurology", "desc" => "Detailed info about Neurology department. Brain, spine, and nerve care."],
  3 => ["title" => "Orthopedics", "desc" => "Detailed info about Orthopedics department. Bone and joint surgeries."],
  4 => ["title" => "Pediatrics", "desc" => "Detailed info about Pediatrics department. Child care and vaccination."],
];

$id = $_GET['id'] ?? 1;
$service = $services[$id];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $service['title']; ?> - Details</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f9f9f9; margin:0; padding:20px; }
    .detail {
      background:white;
      padding:30px;
      border-radius:8px;
      max-width:800px;
      margin:auto;
      box-shadow:0 2px 8px rgba(0,0,0,0.2);
    }
    h1 { margin-bottom:20px; }
    p { line-height:1.6; }
  </style>
</head>
<body>
  <div class="detail">
    <h1><?php echo $service['title']; ?></h1>
    <p><?php echo $service['desc']; ?></p>
    <a href="home.php">← Back to Home</a>
  </div>
</body>
</html>
