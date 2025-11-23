<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Appointment</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
    body { background-color: #eef3f9; color: #333; }
    nav { background-color: #0d6efd; padding: 15px 40px; display: flex; justify-content: center; align-items: center; position: sticky; top: 0; z-index: 1000; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .logo { position: absolute; left: 40px; color: white; font-size: 24px; font-weight: bold; }
    .nav-links { display: flex; gap: 30px; }
    .nav-links a { color: white; text-decoration: none; font-size: 16px; position: relative; transition: 0.3s ease; }
    .nav-links a:hover { color: #ffd700; }
    .appointment-btn { background-color: white; color: #0d6efd; padding: 8px 16px; margin-left: 20px; border-radius: 20px; font-weight: bold; text-decoration: none; }
    header { background: #0066cc; color: white; padding: 20px 40px; text-align: center; }
    .container { max-width: 800px; margin: 40px auto; background: white; padding: 30px; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; }
    input, select, textarea { margin-bottom: 15px; padding: 12px; font-size: 16px; border: 1px solid #ccc; border-radius: 5px; width: 100%; }
    button { padding: 12px; font-size: 18px; background: #0066cc; color: white; border: none; border-radius: 5px; cursor: pointer; }
    button:hover { background: #004c99; }
   

  </style>
</head>
<body>

  <nav>
    <div class="logo">HospitalCare</div>
    <div class="nav-links">
      <a href="home.php">Home</a>
      <a href="about.php">About</a>
      <a href="#">Services</a>
      <a href="#">Doctors</a>
      <a href="#">Register</a>
      <a href="contact.php">Contact</a>
    </div>
    <a href="appointment.php" class="appointment-btn">Appointment</a>
  </nav>

  <header>
    <h1>HealthCare Hospital</h1>
    <p>Book Your Appointment</p>
  </header>

  <div class="container">
    <h2>Appointment Form</h2>
    <form action="" method="post">
      <input type="text" name="name" placeholder="Full Name" required />
      <input type="email" name="email" placeholder="Email Address" required />
      <input type="tel" name="phone" placeholder="Phone Number" required />
      <input type="text" name="address" placeholder="Address" required />
      <input type="date" name="date" required />
      <input type="time" name="time" required />
      
      <select name="department" id="department" onchange="setFees()" required>
        <option value="">Select Department</option>
        <option value="cardiology">Cardiology</option>
        <option value="dentistry">Dentistry</option>
        <option value="dermatology">Dermatology</option>
        <option value="ent">ENT</option>
        <option value="surgery">General Surgery</option>
        <option value="gynecology">Gynecology</option>
        <option value="nephrology">Nephrology</option>
        <option value="neurology">Neurology</option>
        <option value="oncology">Oncology</option>
        <option value="orthopedics">Orthopedics</option>
        <option value="pediatrics">Pediatrics</option>
        <option value="psychiatry">Psychiatry</option>
        <option value="radiology">Radiology</option>
        <option value="urology">Urology</option>
      </select>

      <input type="number" id="fees" name="fees" placeholder="Consultation Fees (PKR)" required />

      <select name="doctor" required>
        <option value="">Preferred Doctor</option>
        <option value="dr-ahmed">Dr. Ali Raza</option>
        <option value="dr-ayesha">Dr. Ayesha Khan</option>
        <option value="dr-bilal">Dr. Bilal Sheikh</option>
        <option value="dr-farah">Dr. Farah Javed</option>
        <option value="dr-hamza">Dr. Hamza Ahmed</option>
        <option value="dr-hina">Dr. Hina Gul</option>
        <option value="dr-imran">Dr. Imran Akhter</option>
        <option value="dr-kamran">Dr. Kamran Saeed</option>
        <option value="dr-marium">Dr. Marium Fatima</option>
        <option value="dr-nida">Dr. Nida Hassan</option>
        <option value="dr-rabia">Dr. Rabia Zafar</option>
        <option value="dr-sana">Dr. Sana Tariq</option>
        <option value="dr-sara">Dr. Sara Malik</option>
        <option value="dr-shahid">Dr. Shahid Nawaz</option>
        <option value="dr-usman">Dr. Usman Qureshi</option>
      </select>

      <textarea name="notes" rows="4" placeholder="Additional Notes (optional)"></textarea> 
      <button type="submit">Submit Appointment</button>
      <div style="max-width:600px; margin:30px auto; padding:20px; border:2px solid #0066cc; border-radius:8px; background:#f9f9f9; font-family:Arial;">
  <h2 style="text-align:center; color:green;">✅ Appointment Booked Successfully!</h2>
  <h3 style="text-align:center; color:#0066cc;">Appointment Receipt</h3>
  

    </form> 
  </div>

<?php
$servername = "localhost";
$username   = "root"; 
$password   = "";     
$dbname     = "appointment"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$receiptData = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name       = trim($_POST['name']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);
    $address    = trim($_POST['address']);
    $date       = $_POST['date'];
    $time       = $_POST['time'];
    $department = $_POST['department'];
    $doctor     = $_POST['doctor'];
    $notes      = trim($_POST['notes']);
    $fees       = $_POST['fees'];

    $stmt = $conn->prepare("INSERT INTO patient (name, email, phone, address, appointment_date, appointment_time, department, doctor, notes, fees) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssi", $name, $email, $phone, $address, $date, $time, $department, $doctor, $notes, $fees);

    if ($stmt->execute()) {
        $receiptData = [
            "name"       => $name,
            "email"      => $email,
            "phone"      => $phone,
            "address"    => $address,
            "date"       => $date,
            "time"       => $time,
            "department" => ucfirst($department),
            "doctor"     => ucfirst(str_replace("-", " ", $doctor)),
            "fees"       => $fees
        ];
    } else {
        echo "<script>alert('Error: Could not book appointment.');</script>";
    }
    $stmt->close();
    $conn->close();
}
?>

<?php if ($receiptData): ?>
<div style="max-width:600px; margin:30px auto; padding:20px; border:2px solid #0066cc; border-radius:8px; background:#f9f9f9; font-family:Arial;">
  <h2 style="text-align:center; color:#0066cc;">Appointment Receipt</h2>
  <p><strong>Name:</strong> <?= htmlspecialchars($receiptData['name']) ?></p>
  <p><strong>Email:</strong> <?= htmlspecialchars($receiptData['email']) ?></p>
  <p><strong>Phone:</strong> <?= htmlspecialchars($receiptData['phone']) ?></p>
  <p><strong>Address:</strong> <?= htmlspecialchars($receiptData['address']) ?></p>
  <p><strong>Department:</strong> <?= htmlspecialchars($receiptData['department']) ?></p>
  <p><strong>Doctor:</strong> <?= htmlspecialchars($receiptData['doctor']) ?></p>
  <p><strong>Date:</strong> <?= htmlspecialchars($receiptData['date']) ?></p>
  <p><strong>Time:</strong> <?= htmlspecialchars($receiptData['time']) ?></p>
  <p><strong>Fees:</strong> Rs. <?= htmlspecialchars($receiptData['fees']) ?></p>
  <button onclick="window.print()" style="margin-top:15px; padding:10px 20px; background:#0066cc; color:#fff; border:none; border-radius:5px; cursor:pointer;">
    Print Receipt
  </button>
</div>
<?php endif; ?>

<script>
function setFees() {
  let dept = document.getElementById("department").value;
  let feesField = document.getElementById("fees");
  
  switch(dept) {
    case "cardiology": feesField.value = 2000; break;
    case "neurology": feesField.value = 2500; break;
    case "orthopedics": feesField.value = 1800; break;
    case "general": feesField.value = 1000; break;
    default: feesField.value = "";
  }
}
</script>

</body>
</html>
<script>
  // Prevent past dates
  const dateInput = document.getElementById("date");
  let today = new Date().toISOString().split("T")[0];
  dateInput.setAttribute("min", today);

  function setFees() {
    let dept = document.getElementById("department").value;
    let feesField = document.getElementById("fees");

    switch (dept) {
      case "cardiology": feesField.value = 2000; break;
      case "neurology": feesField.value = 2500; break;
      case "orthopedics": feesField.value = 1800; break;
      case "surgery": feesField.value = 1500; break;
      default: feesField.value = ""; 
    }
  }
</script>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'];
    $fees = $_POST['fees'];

    // Date validation (must not be past)
    if (strtotime($date) < strtotime(date("Y-m-d"))) {
        die("<script>alert('❌ Invalid date! Please choose today or future date.'); window.history.back();</script>");
    }

    // Fees validation (only allowed fixed values)
    $validFees = [2000, 2500, 1800, 1500];
    if (!in_array($fees, $validFees)) {
        die("<script>alert('❌ Invalid consultation fees!'); window.history.back();</script>");
    }

    // ... baaki insert code same
}





?>
<!-- Date field -->


<script>
  // Set today's date as minimum
  const dateInput = document.getElementById("date");
  let today = new Date().toISOString().split("T")[0];
  dateInput.setAttribute("min", today);

  // Extra check on form submit
  document.querySelector("form").addEventListener("submit", function(e) {
    let selectedDate = new Date(dateInput.value);
    let now = new Date();
    now.setHours(0,0,0,0); // sirf date check hoga, time nahi

    if (selectedDate < now) {
      e.preventDefault();
      alert("❌ Invalid Date! Please choose today or a future date.");
    }
  });
</script>
