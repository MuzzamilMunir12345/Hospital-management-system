<?php
$servername = "localhost";
$username   = "root"; 
$password   = "";     
$dbname     = "appointment"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT * FROM patient WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$appointment = $result->fetch_assoc();

if (!$appointment) {
    die("Invalid Appointment ID");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Appointment Receipt</title>
  <style>
    body { font-family: Arial, sans-serif; background: #eef3f9; }
    .receipt { max-width: 600px; margin: 40px auto; padding: 20px; border: 2px solid #0066cc; border-radius: 8px; background: white; }
    h2 { text-align: center; color: #0066cc; }
    p { margin: 8px 0; font-size: 16px; }
    button { margin-top: 15px; padding: 10px 20px; background: #0066cc; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
    button:hover { background: #004c99; }
  </style>
</head>
<body>
  <div class="receipt">
    <h2>Appointment Receipt</h2>
    <p><strong>Name:</strong> <?= htmlspecialchars($appointment['name']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($appointment['email']) ?></p>
    <p><strong>Phone:</strong> <?= htmlspecialchars($appointment['phone']) ?></p>
    <p><strong>Address:</strong> <?= htmlspecialchars($appointment['address']) ?></p>
    <p><strong>Department:</strong> <?= ucfirst($appointment['department']) ?></p>
    <p><strong>Doctor:</strong> <?= ucfirst(str_replace("-", " ", $appointment['doctor'])) ?></p>
    <p><strong>Date:</strong> <?= htmlspecialchars($appointment['appointment_date']) ?></p>
    <p><strong>Time:</strong> <?= htmlspecialchars($appointment['appointment_time']) ?></p>
    <p><strong>Fees:</strong> Rs. <?= htmlspecialchars($appointment['fees']) ?></p>
    <button onclick="window.print()">Print Receipt</button>
  </div>
</body>
</html>
<button onclick="window.print()">Print Receipt</button>
<a href="download_receipt.php?id=<?= $appointment['id'] ?>" 
   style="display:inline-block; margin-top:15px; padding:10px 20px; background:#28a745; color:#fff; text-decoration:none; border-radius:5px;">
   Download PDF
</a>
