<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Form</title>
  <style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif}

    body {
        background: #eef3f9;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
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
    .nav-links a:hover {color:#ffd700;}
    .appointment-btn {
      background-color: white;
      color: #0d6efd;
      padding: 8px 16px;
      margin-left: 20px;
      border-radius: 20px;
      font-weight: bold;
      text-decoration: none;
      transition: 0.3s ease;
    }
    .appointment-btn:hover {background:whitesmoke;}

    .contact-container {
        background: #fff;
        padding: 30px;
        max-width: 600px;
        width: 100%;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        margin: 50px auto;
    }
    .contact-container h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #0d6efd;
    }
    .contact-container input,
    .contact-container textarea {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
        transition: 0.3s;
    }
    .contact-container input:focus,
    .contact-container textarea:focus {
        border-color: #0d6efd;
        outline: none;
        box-shadow: 0 0 8px rgba(13, 110, 253, 0.2);
    }
    .contact-container textarea {
        resize: none;
        height: 120px;
    }
    .contact-container button {
        background: #0d6efd;
        color: white;
        padding: 12px;
        border: none;
        width: 100%;
        border-radius: 8px;
        font-size: 18px;
        cursor: pointer;
        transition: background 0.3s;
    }
    .contact-container button:hover {background:#084298;}

    footer {
      background:#0c1f2f;
      color:#d1d7de;
      margin-top:auto;
    }
    .f-grid {display:grid;grid-template-columns:2fr 1fr 1fr;gap:20px;padding:32px 0}
    .f-grid h5{color:#fff;margin-bottom:8px}
    .f-grid a{color:#d1d7de;opacity:.9}
    .copybar{border-top:1px solid rgba(255,255,255,.08);padding:14px 0;text-align:center;color:#c7d2da}
  </style>
</head>
<body>

<!-- Navbar -->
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
  <a href="Pharmacy.php" class="appointment-btn">Pharmacy</a>
</nav>

<!-- Contact Form -->
<div class="contact-container">
  <h2>Contact Us</h2>
  <form>
    <input type="text" placeholder="Your Name" required>
    <input type="email" placeholder="Your Email" required>
    <input type="tel" placeholder="Your Phone" required>
    <input type="text" placeholder="Subject" required>
    <textarea placeholder="Your Message" required></textarea>
    <button type="submit">Send Message</button>
  </form>
</div>
<div style="max-width:600px; margin:40px auto; border-radius:12px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.1)">
  <iframe 
    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d13618.40457497087!2d74.3025!3d31.5204!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391904b3c1f36a1b%3A0x9bdb3b7cb1cf3b56!2sFaisal%20Town%2C%20Lahore!5e0!3m2!1sen!2s!4v1695800000000!5m2!1sen!2s"
    width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy">
  </iframe>
</div>

<!-- Footer -->
<footer>
  <div class="container f-grid">
    <div>
      <h5>Lifeline Hospital</h5>
      <p class="muted">Digital backbone for modern hospitals — from OPD to discharge, we keep every workflow connected.</p>
    </div>
    <div>
      <h5>Contact</h5>
      <p class="muted">info@lifeline-hms.com</p>
      <p class="muted">+92 300 123 4567</p>
      <p class="muted">Clifton, karachi, Pakistan</p>
    </div>
    <div>
      <h5>Quick Links</h5>
      <p><a href="home.php">Home</a></p>
      <p><a href="services.php">Services</a></p>
      <p><a href="appointment.php">Appointments</a></p>
      <p><a href="contact.php">Contact</a></p>
    </div>
  </div>
  <div class="copybar">© 2025 Lifeline Hospital Management System. All rights reserved.</div>
</footer>

</body>
</html>
