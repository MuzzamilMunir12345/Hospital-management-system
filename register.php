<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System - Register</title>
    <style>
          * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background-color: #eef3f9;
    }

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
        .form-container {
            max-width: 400px;
            background: white;
            margin: 50px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 119, 182, 0.3);
            border-top: 5px solid #0077b6;
        }
        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #0077b6;
        }
        .form-container label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #0077b6;
        }
        .form-container input, 
        .form-container select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            outline: none;
            transition: border 0.3s;
        }
        .form-container input:focus, 
        .form-container select:focus {
            border-color: #0077b6;
        }
        .form-container button {
            width: 100%;
            padding: 12px;
            background-color: #0077b6;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .form-container button:hover {
            background-color: #005f87;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav>
        <div class="logo">HospitalCare</div>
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

    
    <div class="form-container">
        <h2>Patient Registration</h2>
        <form method="POST" action="">
            <label for="name">Full Name</label>
            <input type="text" name="name" id="name" placeholder="Enter your full name" required>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="Enter your email" required>

            <label for="phone">Phone</label>
            <input type="tel" name="phone" id="phone" placeholder="Enter your phone number" required>

            <label for="gender">Gender</label>
            <select name="gender" id="gender" required>
                <option value="">-- Select Gender --</option>
                <option>Male</option>
                <option>Female</option>
                <option>Other</option>
            </select>

            <label for="dob">Date of Birth</label>
            <input type="date" name="dob" id="dob" required>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Enter your password" required>

            <label for="confirm_password">Confirm Password</label>
            <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm your password" required>

            <button type="submit">Register</button>
        </form>
    </div>

</body>
</html>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "registered";

// Database connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $gender   = $_POST['gender'];
    $dob      = $_POST['dob'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // Password check
    if ($password !== $confirm) {
        echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
        exit();
    }

    // Email duplicate check
    $check_email = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check_email->bind_param("s", $email);
    $check_email->execute();
    $check_email->store_result();

    if ($check_email->num_rows > 0) {
        echo "<script>alert('Email already registered!'); window.history.back();</script>";
        $check_email->close();
        exit();
    }
    $check_email->close();

    // Password hash
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert query
    $stmt = $conn->prepare("INSERT INTO users (name, email, phone, gender, dob, password) VALUES (?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ssssss", $name, $email, $phone, $gender, $dob, $hashed_password);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful!'); window.location='admin.php'</script>";
    } else {
        echo "MySQL Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
