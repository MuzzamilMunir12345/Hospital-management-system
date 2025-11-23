<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "doctors");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get doctor ID from URL
if (!isset($_GET['id'])) {
    die("Doctor not found!");
}
$doctor_id = intval($_GET['id']);

// Fetch doctor data
$result = $conn->query("SELECT * FROM doctors WHERE id=$doctor_id");
if ($result->num_rows == 0) {
    die("Doctor not found in database!");
}
$doctor = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $doctor['name']; ?> - Profile</title>
  <style>
    body {font-family: Arial, sans-serif; background:#f4f7fa; margin:0; padding:0;}
    header {background:#0d6efd; color:#fff; padding:25px; text-align:center;}
    .container {width:90%; max-width:1000px; margin:30px auto; background:#fff;
                padding:25px; border-radius:12px; box-shadow:0 6px 20px rgba(0,0,0,0.1);}
    .profile {display:flex; gap:25px; flex-wrap:wrap;}
    .profile img {width:220px; height:220px; object-fit:cover; border-radius:12px; border:4px solid #0d6efd;}
    .profile-info {flex:1;}
    .profile-info h2 {margin-bottom:10px; color:#0d6efd;}
    .profile-info p {margin:8px 0; font-size:15px; color:#444;}
    .section {margin-top:25px;}
    .section h3 {margin-bottom:10px; color:#0d6efd;}
    .btn-book {
      display:inline-block; margin-top:15px; padding:12px 20px;
      background:#0d6efd; color:#fff; border-radius:8px;
      text-decoration:none; transition:0.3s;
    }
    .btn-book:hover {background:#084298;}
  </style>
</head>
<body>

<header>
  <h1>Doctor Profile</h1>
  <p>Meet our specialist doctor</p>
</header>

<div class="container">
  <div class="profile">
    
    <div class="profile-info">
      <h2><?php echo $doctor['name']; ?></h2>
      <p><b>Specialization:</b> <?php echo $doctor['specialization']; ?></p>
      <p><b>Experience:</b> <?php echo $doctor['experience']; ?></p>
      <p><b>Availability:</b> <?php echo $doctor['availability']; ?></p>
      <p><b>Consultation Fees:</b> Rs. <?php echo $doctor['fees']; ?></p>
      <a href="appointment.php?doctor=<?php echo $doctor['id']; ?>" class="btn-book">Book Appointment</a>
    </div>
  </div>

  <div class="section">
    <h3>About Doctor</h3>
    <p>Dr. <?php echo $doctor['name']; ?> is an experienced <?php echo $doctor['specialization']; ?> with a strong reputation 
       in patient care and treatment. With years of practice, <?php echo $doctor['name']; ?> has been providing 
       top-notch healthcare services to the community.</p>
  </div>

  <div class="section">
    <h3>Qualifications</h3>
    <ul>
      <li>MBBS - King Edward Medical University</li>
      <li>FCPS - College of Physicians and Surgeons</li>
      <li>Special Training in <?php echo $doctor['specialization']; ?></li>
    </ul>
  </div>

  <div class="section">
    <h3>Contact Information</h3>
    <p><b>Email:</b> info@hospital.com</p>
    <p><b>Phone:</b> +92 300 1234567</p>
    <p><b>Address:</b> Lifeline Hospital, Lahore, Pakistan</p>
  </div>
</div>

</body>
</html>
