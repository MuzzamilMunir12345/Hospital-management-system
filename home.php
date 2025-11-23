<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Healthcare — Home</title>

  <!-- Bootstrap 5 (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
   * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; } 
      body { background: #f4f4f4; } 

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
  
    
    

    /* Hero slider simplified */
    .hero{display:flex;align-items:center;justify-content:center;padding:60px 16px;background-image:linear-gradient(180deg,rgba(13,110,253,.05),transparent)}
    .hero-card{max-width:1200px;width:100%;display:grid;grid-template-columns:1fr 420px;gap:24px;align-items:center}
    .hero-left h1{font-size:38px;margin-bottom:12px;color:#05204a}
    .hero-left p{color:var(--muted);font-size:16px}
    .hero-right .hero-cta{background:var(--card);padding:18px;border-radius:12px;box-shadow:0 12px 30px rgba(13,110,253,.06)}

    /* Services & Departments grid */
    .section-title{font-size:22px;color:#063b66;margin-bottom:14px}
    .cards-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px}
    .feature-card{background:var(--card);padding:16px;border-radius:12px;box-shadow:0 6px 18px rgba(13,110,253,.04);transition:transform .18s}
    .feature-card:hover{transform:translateY(-6px)}
    .feature-card h5{color:var(--brand);font-weight:700;margin-bottom:6px}
    .feature-card p{color:var(--muted);font-size:13px;height:56px;overflow:hidden}

    /* departments/services badges */
    .badge-cat{background:#eef5ff;color:#0b5ed7;padding:6px 10px;border-radius:999px;font-weight:600;font-size:12px}

    /* footer */
    footer{padding:28px 16px;background:#fff;margin-top:28px;border-top:1px solid #eef2f7;color:#6c757d}
    .center{text-align:center}

    /* responsive tweaks */
    @media(max-width:980px){
      .hero-card{grid-template-columns:1fr}
      .hero-right{order:2}
    }

</head>
<body>


    .slider { position: relative; max-width: 100%; height: 90vh; overflow: hidden; } 
      .slide { position: absolute; width: 100%; height: 100%; background-size: cover; background-position: center; opacity: 0; transition: opacity 1s ease-in-out; } 
      .slide.active { opacity: 1; z-index: 1; } 
      .overlay { position: absolute; width: 100%; height: 100%; background-color: rgba(0,0,0,0.6); display: flex; justify-content: center; align-items: center; text-align: center; padding: 40px; color: #fff; } 
      .overlay h2 { font-size: 3rem; margin-bottom: 20px; animation: slideDown 1s ease; } 
      .overlay p { font-size: 1.2rem; line-height: 1.6; animation: fadeIn 1.5s ease; max-width: 800px; } 
      .dots { position: absolute; bottom: 20px; width: 100%; text-align: center; } 
      .dot { display: inline-block; height: 14px; width: 14px; margin: 0 6px; background-color: #fff; border-radius: 50%; opacity: 0.5; cursor: pointer; transition: opacity 0.3s; } 
      .dot.active { opacity: 1; } 
      @keyframes slideDown { from { transform: translateY(-30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } } 
      @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } } 
      @media (max-width: 768px) { .overlay h2 { font-size: 2rem; } .overlay p { font-size: 1rem; } } 
          .slider {
      position: relative;
      width: 100%;
      height: 500px;
      overflow: hidden;
    }

    .slide {
      display: none;
      position: absolute;
      width: 100%;
      height: 100%;
    }

    .slide img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .slide.active {
      display: block;
      animation: fade 1.2s ease-in-out;
    }

    @keyframes fade {
      from { opacity: 0.4; }
      to { opacity: 1; }
    }

    /* Text overlay */
    .text-box {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background-color: rgba(0,0,0,0.5);
      color: #fff;
      padding: 30px 40px;
      border-radius: 10px;
      text-align: center;
      max-width: 80%;
    }

    .text-box h2 {
      font-size: 2.5rem;
      margin-bottom: 10px;
    }

    .text-box p {
      font-size: 1.1rem;
      line-height: 1.5;
    }

    .dots {
      text-align: center;
      position: absolute;
      bottom: 20px;
      width: 100%;
    }

    .dot {
      height: 12px;
      width: 12px;
      margin: 0 4px;
      background-color: #bbb;
      border-radius: 50%;
      display: inline-block;
      transition: background-color 0.3s;
      cursor: pointer;
    }

    .dot.active, .dot:hover {
      background-color: #333;
    }

    @media (max-width: 768px) {
      .slider {
        height: 300px;
      }
      .text-box h2 {
        font-size: 1.5rem;
      }
      .text-box p {
        font-size: 0.9rem;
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
 body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f7f7f7;
      color: #333;
    }
    header {
      background: #0066cc;
      color: white;
      padding: 20px 40px;
      text-align: center;
    }
    h1 {
      margin: 0;
      font-size: 32px;
    }
   
    h2 {
      margin-bottom: 20px;
      font-size: 24px;
      color: #0066cc;
    }
    form {
      display: flex;
      flex-direction: column;
    }

    button {
      padding: 12px;
      font-size: 18px;
      background: #0066cc;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    button:hover {
      background: #004c99;
    }
    :root {
      --primary: #0077b6;
      --dark: #023e8a;
      --light: #f8f9fa;
    }
body {
      font-family: 'Roboto', sans-serif;
      background-color: var(--light);
      color: #333;
    }

    header {
      background: linear-gradient(to right, var(--dark), var(--primary));
      color: white;
      padding: 100px 20px;
      text-align: center;
    }

    header h1 {
      font-size: 3.2rem;
    }

    header p {
      font-size: 1.2rem;
      margin: 20px auto;
      max-width: 700px;
    }

    .cta-btn {
      padding: 15px 30px;
      background: white;
      color: var(--dark);
      border: none;
      border-radius: 30px;
      font-weight: bold;
      cursor: pointer;
      margin-top: 20px;
      transition: 0.3s;
    }

    .cta-btn:hover {
      background: var(--light);
    }

    section {
      max-width: 1200px;
      margin: 60px auto;
      padding: 0 20px;
    }

    .features {
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      justify-content: center;
      margin-top: 40px;
    }

    .feature-box {
      background: white;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
      padding: 30px;
      flex: 1 1 250px;
      text-align: center;
      transition: 0.3s;
    }

    .feature-box:hover {
      transform: translateY(-5px);
    }

    .feature-box h3 {
      color: var(--primary);
      margin-bottom: 10px;
    }

    .about-preview {
      display: flex;
      gap: 40px;
      align-items: center;
      margin-top: 50px;
      flex-wrap: wrap;
    }

    .about-preview img {
      flex: 1;
      max-width: 100%;
      border-radius: 12px;
    }

    .about-preview .text {
      flex: 1;
    }

    .about-preview p {
      font-size: 1.1rem;
      line-height: 1.7;
      margin-bottom: 15px;
    }

    @media (max-width: 768px) {
      header h1 {
        font-size: 2.3rem;
      }

      .about-preview {
        flex-direction: column;
      }
    }
     :root {
      --primary: #0077b6;
      --dark: #023e8a;
      --light: #f0f4f8;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: var(--light);
      color: #333;
    }

    header {
      background: linear-gradient(to right, var(--dark), var(--primary));
      color: white;
      text-align: center;
      padding: 100px 20px;
    }

    header h1 {
      font-size: 3.5rem;
      margin-bottom: 10px;
    }

    header p {
      font-size: 1.2rem;
      max-width: 700px;
      margin: auto;
    }

    .section {
      max-width: 1200px;
      margin: 60px auto;
      padding: 0 20px;
    }

    .section h2 {
      font-size: 2.4rem;
      margin-bottom: 20px;
      color: var(--dark);
      text-align: center;
    }

    .who-we-are {
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
      align-items: center;
    }

    .who-we-are img {
      flex: 1;
      max-width: 100%;
      border-radius: 12px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
    }

    .who-we-are .text {
      flex: 1;
    }

    .who-we-are p {
      font-size: 1.1rem;
      line-height: 1.7;
      margin-bottom: 15px;
    }

    @media (max-width: 768px) {
      header h1 {
        font-size: 2.4rem;
      }

      .section h2 {
        font-size: 2rem;
      }

      .who-we-are {
        flex-direction: column;
      }
    }
       :root {
      --primary: #0077b6;
      --dark: #023e8a;
      --light: #f8f9fa;
    }

    
      .about-preview {
        flex-direction: column;
      }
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
    /* General Styles */
body {
  font-family: Arial, sans-serif;
  margin: 0;
  padding: 0;
  background-color: #f9f9f9;
  color: #333;
}

section {
  padding: 60px 20px;
  max-width: 1200px;
  margin: auto;
}

.section-title {
  text-align: center;
  font-size: 2.5rem;
  margin-bottom: 40px;
  color: #0077b6;
  font-weight: bold;
  position: relative;
}

.section-title::after {
  content: "";
  width: 60px;
  height: 4px;
  background-color: #00b4d8;
  display: block;
  margin: 10px auto 0;
  border-radius: 2px;
}

.about-preview {
  display: flex;
  flex-wrap: wrap;
  gap: 30px;
  align-items: center;
}

.about-preview img {
  flex: 1 1 400px;
  max-width: 100%;
  border-radius: 10px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.about-preview .text {
  flex: 1 1 400px;
}

.about-preview p {
  font-size: 1.1rem;
  line-height: 1.6;
  margin-bottom: 20px;
}

.cta-btn {
  background-color: #0077b6;
  color: #fff;
  padding: 12px 25px;
  text-decoration: none;
  border-radius: 5px;
  transition: 0.3s;
}

.cta-btn:hover {
  background-color: #023e8a;
}


.departments {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
}

.department-box {
  background-color: #fff;
  padding: 20px;
  border-radius: 8px;
  text-align: center;
  box-shadow: 0 4px 15px rgba(0,0,0,0.05);
  transition: 0.3s;
}

.department-box:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.department-box h3 {
  color: #0077b6;
  margin-bottom: 10px;
}


.testimonials {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 20px;
}

.testimonial-box {
  background-color: #fff;
  padding: 25px;
  border-left: 5px solid #00b4d8;
  border-radius: 8px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

.testimonial-box p {
  font-style: italic;
  margin-bottom: 15px;
}

.testimonial-box h4 {
  color: #0077b6;
}


footer {
  background-color: #023e8a;
  color: #fff;
  text-align: center;
  padding: 20px;
  font-size: 0.95rem;
}

footer p {
  margin: 5px 0;
}

/* Responsive */
@media (max-width: 768px) {
  .about-preview {
    flex-direction: column;
    text-align: center;
  }
}
/* General Reset */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}
body {
  line-height: 1.6;
  color: #333;
  background: #f9f9f9;
}

/* Navbar */
.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 10%;
  background: #0077b6;
  color: white;
  position: sticky;
  top: 0;
  z-index: 1000;
}
.navbar .logo {
  font-size: 22px;
  font-weight: bold;
}
.navbar .nav-links a {
  margin-left: 20px;
  text-decoration: none;
  color: white;
  font-weight: 500;
  transition: 0.3s;
}
.navbar .nav-links a:hover,
.navbar .nav-links .active {
  color: #ffd166;
}

/* Hero */
.hero {
  background: url("hospital-bg.jpg") no-repeat center center/cover;
  height: 90vh;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  position: relative;
}
.hero-overlay {
  background: rgba(0, 0, 0, 0.6);
  padding: 40px;
  color: white;
  border-radius: 10px;
}
.hero h1 {
  font-size: 50px;
  margin-bottom: 15px;
}
.hero p {
  font-size: 18px;
  margin-bottom: 20px;
}
.btn-primary,
.btn-secondary {
  display: inline-block;
  padding: 12px 25px;
  border-radius: 30px;
  text-decoration: none;
  font-weight: bold;
  transition: 0.3s;
}
.btn-primary {
  background: #ffd166;
  color: #333;
}
.btn-primary:hover {
  background: #ffb703;
}
.btn-secondary {
  background: #0077b6;
  color: white;
}
.btn-secondary:hover {
  background: #023e8a;
}

/* Stats */
.stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 20px;
  text-align: center;
  padding: 50px 10%;
  background: #eaf4f9;
}
.stat-box h2 {
  font-size: 40px;
  color: #0077b6;
}
.stat-box p {
  font-weight: 500;
}

/* Sections */
.section {
  padding: 70px 10%;
  text-align: center;
}
.section-title {
  font-size: 32px;
  margin-bottom: 40px;
  color: #023e8a;
  position: relative;
}
.section-title::after {
  content: "";
  width: 60px;
  height: 3px;
  background: #ffd166;
  display: block;
  margin: 10px auto 0;
}

/* Cards */
.cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 25px;
}
.card {
  background: white;
  padding: 25px;
  border-radius: 12px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  transition: 0.3s;
}
.card:hover {
  transform: translateY(-8px);
}

/* Departments */
.departments {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
}
.dept {
  background: #0077b6;
  color: white;
  padding: 25px;
  border-radius: 12px;
  transition: 0.3s;
}
.dept:hover {
  background: #023e8a;
}

/* Doctors */
.doctors {
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
}
.doctor-card {
  background: white;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  transition: 0.3s;
}
.doctor-card img {
  width: 100%;
  height: 220px;
  object-fit: cover;
}
.doctor-card h3 {
  margin: 15px 0 5px;
}
.doctor-card p {
  margin-bottom: 15px;
  color: #0077b6;
  font-weight: 600;
}
.doctor-card:hover {
  transform: scale(1.05);
}

/* Appointment Banner */
.appointment-banner {
  background: #0077b6;
  color: white;
  text-align: center;
  padding: 60px 20px;
  margin: 50px 0;
}
.appointment-banner h2 {
  font-size: 32px;
  margin-bottom: 15px;
}

/* Testimonials */
.testimonial-slider {
  display: grid;
  gap: 20px;
  max-width: 900px;
  margin: auto;
}
.testimonial {
  background: white;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.testimonial h4 {
  margin-top: 10px;
  color: #0077b6;
}

/* Contact */
.contact-container {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 30px;
  margin-top: 30px;
}
.contact-info p {
  margin: 10px 0;
}
.contact-form input,
.contact-form textarea {
  width: 100%;
  padding: 12px;
  margin: 10px 0;
  border: 1px solid #ccc;
  border-radius: 8px;
}
.contact-form button {
  width: 100%;
  margin-top: 10px;
}

/* Footer */
footer{background:#0c1f2f;color:#d1d7de;margin-top:60px}
  .f-grid{display:grid;grid-template-columns:2fr 1fr 1fr;gap:20px;padding:32px 0}
  .f-grid h5{color:#fff;margin-bottom:8px}
  .f-grid a{color:#d1d7de;opacity:.9}
  .copybar{border-top:1px solid rgba(255, 255, 255, 0.08);padding:14px 0;text-align:center;color:#c7d2da}

  /* Reveal Animations */
  .reveal{opacity:0;transform:translateY(24px);transition:opacity .7s ease,transform .7s ease}
  .reveal.show{opacity:1;transform:none}

  /* Back to top */
  .to-top{
    position:fixed;right:18px;bottom:18px;border:none;border-radius:999px;
    padding:12px 14px;background:var(--primary);color:#fff;font-weight:700;
    box-shadow:0 12px 28px rgba(11,116,209,.3);cursor:pointer;display:none;z-index:50
  }
  .to-top.show{display:block}

  /* Responsive */
  @media (max-width:1000px){
    .split{grid-template-columns:1fr}
    .mv-grid{grid-template-columns:1fr}
    .features{grid-template-columns:repeat(2,1fr)}
    .stats-grid{grid-template-columns:repeat(2,1fr)}
    .team{grid-template-columns:repeat(2,1fr)}
    .t-wrap{grid-template-columns:1fr}
    .gallery{grid-template-columns:repeat(2,1fr)}
    .cta{grid-template-columns:1fr}
    .f-grid{grid-template-columns:1fr 1fr}
  }
  @media (max-width:600px){
    .features{grid-template-columns:1fr}
    .team{grid-template-columns:1fr}
    .stats-grid{grid-template-columns:1fr}
    .gallery{grid-template-columns:1fr}
    .f-grid{grid-template-columns:1fr}
  }
/* Responsive */
@media (max-width: 768px) {
  .hero h1 {
    font-size: 32px;
  }
  .contact-container {
    grid-template-columns: 1fr;
  }
  .navbar {
    flex-direction: column;
  }
  .nav-links {
    margin-top: 10px;
  }
}


n-title{font-size:22px;color:#063b66;margin-bottom:14px}
    .cards-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px}
    .feature-card{background:var(--card);padding:16px;border-radius:12px;box-shadow:0 6px 18px rgba(13,110,253,.04);transition:transform .18s}
    .feature-card:hover{transform:translateY(-6px)}
    .feature-card h5{color:var(--brand);font-weight:700;margin-bottom:6px}
    .feature-card p{color:var(--muted);font-size:13px;height:56px;overflow:hidden}

    /* departments/services badges */
    .badge-cat{background:#eef5ff;color:#0b5ed7;padding:6px 10px;border-radius:999px;font-weight:600;font-size:12px}

    </style> 

  </head> 
  <body> 
  </body> 
  </html> 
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
    </div> 
    <a href="pharmacy.php" class="appointment-btn">pharmacy</a> 
  </nav> 


  <div class="slider"> 
    <div class="slide active"> 
      <img src="premium_photo-1681843129112-f7d11a2f17e3.avif" alt="Hospital 1"> 
      <div class="text-box"> 
        <h2>Welcome to Our Hospital</h2> 
        <p>We provide 24/7 emergency services and top-notch medical care for all your health needs.</p> 
      </div> 
    </div> 
    <div class="slide"> 
      <img src="istockphoto-501710432-612x612.jpg" alt="Hospital 2"> 
      <div class="text-box"> 
        <h2>Trusted by Thousands</h2> 
        <p>Our experienced doctors and modern facilities ensure the best treatment for you and your family.</p> 
      </div> 
    </div> 
    <div class="slide"> 
      <img src="istockphoto-2170713365-612x612.webp" alt="Hospital 3"> 
      <div class="text-box"> 
        <h2>Advanced Technology</h2> 
        <p>Equipped with cutting-edge medical equipment to deliver precise and effective healthcare.</p> 
      </div> 
    </div> 
    <div class="dots"> 
      <span class="dot active" onclick="currentSlide(1)"></span> 
      <span class="dot" onclick="currentSlide(2)"></span> 
      <span class="dot" onclick="currentSlide(3)"></span> 
    </div> 
  </div> 

  <script> 
    let slideIndex = 1; 
    const slides = document.querySelectorAll(".slide"); 
    const dots = document.querySelectorAll(".dot"); 
    function showSlide(n) { 
      slides.forEach((slide, index) => { 
        slide.classList.remove("active"); 
        dots[index].classList.remove("active"); 
        if (index === n - 1) { 
          slide.classList.add("active"); 
          dots[index].classList.add("active"); 
        } 
      }); 
    } 
    function currentSlide(n) { 
      slideIndex = n; 
      showSlide(slideIndex); 
    } 
    // Auto slide 
    setInterval(() => { 
      slideIndex++; 
      if (slideIndex > slides.length) slideIndex = 1; 
      showSlide(slideIndex); 
    }, 6000); 
  </script> 
     <?php include 'chatbot.php'; ?>
</body> 
</html> 
  <!DOCTYPE html> 
  <html lang="en"> 
  <head> 
    <meta charset="UTF-8" /> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/> 
    <title>Home - Healthcare Hospital</title> 
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap"> 
  </head> 
  <body> 
    <header> 
      <h1>Welcome to Healthcare Hospital</h1> 
      <p>Your health, our mission. Providing world-class care and advanced medical solutions.</p> 
      <button class="cta-btn">Explore Our Services</button> 
    </header> 

    <section> 
      <h2 style="text-align:center; color: var(--dark); font-size: 2rem;">Why Choose Us</h2> 
      <div class="features"> 
        <div class="feature-box"> 
          <h3>24/7 Emergency</h3> 
          <p>Immediate response to critical situations round the clock.</p> 
        </div> 
        <div class="feature-box"> 
          <h3>Digital Records</h3> 
          <p>Track patient history, reports, and prescriptions instantly.</p> 
        </div> 
        <div class="feature-box"> 
          <h3>Expert Doctors</h3> 
          <p>Highly qualified professionals from multiple specialties.</p> 
        </div> 
        <div class="feature-box"> 
          <h3>Modern Equipment</h3> 
          <p>Equipped with latest technology for accurate diagnostics.</p> 
        </div> 
      </div> 
    </section> 

    <section> 
      <div class="about-preview"> 
        <img src=" istockphoto-869288102-612x612.webp " alt="Hospital Image"> 
        <div class="text"> 
          <h2 style="color: var(--dark);">About Healthcare</h2> 
          <p>With 10+ years of excellence in healthcare, Lifeline is a multi-specialty hospital offering best-in-class treatment, advanced diagnostics, and patient-centric care powered by technology.A healthcare hospital is a vital institution that provides medical treatment, preventive care, and specialized services to patients of all ages. It serves as a center of healing, equipped with modern technology, skilled doctors, nurses, and healthcare professionals who work together to ensure quality care. Beyond emergency and inpatient services, hospitals also focus on promoting wellness through outpatient clinics, diagnostic facilities, and community health programs. By combining compassion with advanced medical practices, a hospital plays an essential role in saving lives, improving health outcomes, and supporting the well-being of the community it serves.</p> 
          <a href="about.html" class="cta-btn">Read More</a> 
        </div> 
      </div> 
    </section> 
  <!DOCTYPE html> 
    <html lang="en"> 
    <head> 
      <meta charset="UTF-8" /> 
      <meta name="viewport" content="width=device-width, initial-scale=1.0" /> 
      <title>About Us - Healthcare Hospital</title> 
      <style> </style> 
    </head> 
    <body> 
      <header> 
        <h1>About Healthcare Hospital</h1> 
        <p>Where technology meets compassion — we are committed to transforming healthcare with digital excellence.</p> 
      </header> 

      <section class="section"> 
        <h2>Who We Are</h2> 
        <div class="who-we-are"> 
          <img src="images.jpg" alt="Hospital Team"> 
          <div class="text"> 
            <p> Lifeline Hospital Management System is built to empower hospitals with an end-to-end digital platform. From patient registration to discharge, billing, pharmacy, lab reports, blood bank, and even inventory — every feature is designed with care and precision. </p> 
            <p> Our team of engineers and healthcare experts have spent years crafting a system that is both powerful and easy to use. We serve hundreds of hospitals, clinics, and health organizations across the country. </p> 
          </div> 
        </div> 
      </section> 

  <!DOCTYPE html> 
      <html lang="en"> 
      <head> 
        <meta charset="UTF-8" /> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0" /> 
        <title>Lifeline Hospital - Home</title> 
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"> 
      </head> 
      <body> 
      </style> 
      </head> 
      <body> 




  <section class="hero">
    <div class="hero-card container">
      <div class="hero-left">
        <h1>Welcome to HealthCare — Your trusted hospital</h1>
        <p>We offer comprehensive healthcare services backed by expert doctors, advanced labs, and compassionate staff. Explore our departments and services below — click any card to view a concise detail popup.</p>
        <div class="mt-3 d-flex gap-2">
          <a href="#departmentsSection" class="btn btn-primary">View Departments</a>
          <a href="#servicesSection" class="btn btn-outline-primary">View Services</a>
        </div>
      </div>
      <div class="hero-right">
        <div class="hero-cta">
          <h5 style="margin:0;color:#07305b">Quick Links</h5>
          <div class="d-flex flex-column gap-2 mt-3">
            <a class="btn btn-sm btn-outline-secondary" href="doctors.php">Book a Doctor</a>
            <a class="btn btn-sm btn-outline-secondary" href="contact.php">Contact Us</a>
            <a class="btn btn-sm btn-outline-secondary" href="pharmacy.php">Order Medicines</a>
          </div>
          <div class="mt-3 small text-muted">Call us: +92 300 123 4567 · Emergency: 24/7</div>
        </div>
      </div>
    </div>
  </section>

  <!-- SERVICES -->
  <main class="container my-4">
    <section id="servicesSection" class="mb-5">
      <div class="d-flex justify-content-between align-items-center">
        <h3 class="section-title">Our Services</h3>
        <div>
          <input id="serviceSearch" class="form-control form-control-sm" style="width:220px" placeholder="Search services...">
        </div>
      </div>

      <!-- We'll hardcode 16 service cards -->
      <div class="cards-grid mt-3" id="servicesGrid">
        <!-- We'll generate many cards — each has data attributes used by modal -->
        <!-- Service 1 -->
        <div class="feature-card" role="button"
             data-type="service" data-title="Emergency Care" data-short="24/7 emergency department with trauma & resuscitation"
             data-details="Our Emergency Care provides immediate life-saving treatment with triage, resuscitation bay, and fast-track diagnostics. Staffed 24/7 by experienced emergency physicians and nurses.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Emergency Care</h5>
            <span class="badge-cat">Critical</span>
          </div>
          <p>24/7 emergency department, trauma team, immediate response.</p>
        </div>

        <!-- Service 2 -->
        <div class="feature-card" role="button"
             data-type="service" data-title="Outpatient Clinics" data-short="Specialist outpatient consultations across specialties"
             data-details="Weekly specialist clinics in cardiology, neurology, endocrinology, orthopedics and more. Book appointments online or via call center.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Outpatient Clinics</h5>
            <span class="badge-cat">Clinic</span>
          </div>
          <p>Book specialist consultations for routine and follow-up care.</p>
        </div>

        <!-- Service 3 -->
        <div class="feature-card" role="button"
             data-type="service" data-title="Diagnostics & Imaging" data-short="X-ray, CT, MRI, Ultrasound & advanced imaging"
             data-details="State-of-the-art imaging including MRI, CT, digital X-ray, ultrasound, and Doppler. Fast reporting and integration with patient records.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Diagnostics & Imaging</h5>
            <span class="badge-cat">Diagnostics</span>
          </div>
          <p>Advanced imaging for precise diagnoses and fast turnaround.</p>
        </div>

        <!-- Service 4 -->
        <div class="feature-card" role="button"
             data-type="service" data-title="Laboratory Services" data-short="Full pathology lab with rapid test options"
             data-details="Comprehensive laboratory services including hematology, biochemistry, microbiology, serology, and special tests with same-day reporting for many tests.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Laboratory Services</h5>
            <span class="badge-cat">Lab</span>
          </div>
          <p>Full-spectrum medical lab services with quality controls.</p>
        </div>

        <!-- Service 5 -->
        <div class="feature-card" role="button"
             data-type="service" data-title="Surgery & Theatres" data-short="General, laparoscopic, orthopaedic, cardiac surgery options"
             data-details="Modern operating theatres with laparoscopic suites, sterile workflows, and highly trained surgical teams. Post-op ICU and ward recovery provided.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Surgery & Theatres</h5>
            <span class="badge-cat">Surgery</span>
          </div>
          <p>Multi-specialty surgical care with modern theatre facilities.</p>
        </div>

        <!-- Service 6 -->
        <div class="feature-card" role="button"
             data-type="service" data-title="Pharmacy & Delivery" data-short="Licensed pharmacy with home delivery"
             data-details="In-house pharmacy stocks essential and specialty medicines. Prescription processing, counseling, and home delivery are available for convenience.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Pharmacy & Delivery</h5>
            <span class="badge-cat">Pharmacy</span>
          </div>
          <p>Prescription fulfilment, counseling and doorstep delivery.</p>
        </div>

        <!-- Service 7 -->
        <div class="feature-card" role="button"
             data-type="service" data-title="Physiotherapy & Rehab" data-short="Rehabilitation programs after surgery or injury"
             data-details="Comprehensive physiotherapy, occupational therapy, and rehabilitation programs tailored to post-op recovery, stroke rehab, and sports injuries.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Physiotherapy & Rehab</h5>
            <span class="badge-cat">Rehab</span>
          </div>
          <p>Personalized therapy plans for recovery & mobility improvement.</p>
        </div>

        <!-- Service 8 -->
        <div class="feature-card" role="button"
             data-type="service" data-title="Maternity & Neonatal" data-short="Pre-natal, delivery, and NICU care"
             data-details="Comprehensive maternity services — antenatal care, safe delivery suites, and NICU for newborns. Experienced obstetricians and pediatricians available.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Maternity & Neonatal</h5>
            <span class="badge-cat">Maternity</span>
          </div>
          <p>Antenatal, delivery, postnatal and newborn intensive care.</p>
        </div>

        <!-- Service 9 -->
        <div class="feature-card" role="button"
             data-type="service" data-title="Cardiac Care" data-short="ECG, echo, angiography & cardiac interventions"
             data-details="Comprehensive cardiac diagnostics and interventions including cardiac catheterization, angioplasty, and cardiac rehabilitation programs.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Cardiac Care</h5>
            <span class="badge-cat">Heart</span>
          </div>
          <p>Full-spectrum cardiology services including interventions.</p>
        </div>

        <!-- Service 10 -->
        <div class="feature-card" role="button"
             data-type="service" data-title="Cancer Care (Oncology)" data-short="Medical oncology, chemo & supportive care"
             data-details="Integrated oncology services with diagnostic, medical oncology (chemotherapy), radiation therapy coordination, and palliative/supportive care.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Oncology</h5>
            <span class="badge-cat">Cancer</span>
          </div>
          <p>Diagnosis, treatment planning, chemotherapy and support services.</p>
        </div>

        <!-- Service 11 -->
        <div class="feature-card" role="button"
             data-type="service" data-title="Telemedicine" data-short="Remote consultations with specialists"
             data-details="Telemedicine platform enabling remote consultations, follow-ups, and e-prescriptions for patients who cannot visit in person.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Telemedicine</h5>
            <span class="badge-cat">Remote</span>
          </div>
          <p>Virtual consultations and remote follow-ups for convenience.</p>
        </div>

        <!-- Service 12 -->
        <div class="feature-card" role="button"
             data-type="service" data-title="Dental Clinic" data-short="General & cosmetic dentistry services"
             data-details="Comprehensive dental services including preventive care, restorative dentistry, orthodontics, and cosmetic procedures.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Dental Clinic</h5>
            <span class="badge-cat">Dental</span>
          </div>
          <p>Preventive and advanced dental treatments with modern equipment.</p>
        </div>

        <!-- Service 13 -->
        <div class="feature-card" role="button"
             data-type="service" data-title="Mental Health" data-short="Psychiatry, counselling & therapy"
             data-details="Dedicated mental health services: psychiatry, counseling, psychotherapy, and support groups for a wide range of conditions.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Mental Health</h5>
            <span class="badge-cat">Wellness</span>
          </div>
          <p>Confidential counselling and psychiatric services for mental wellness.</p>
        </div>

        <!-- Service 14 -->
        <div class="feature-card" role="button"
             data-type="service" data-title="Nutrition & Dietetics" data-short="Personalized diet planning & nutritional counseling"
             data-details="Registered dietitians provide tailored nutrition plans for chronic conditions, weight management, and sports nutrition.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Nutrition & Dietetics</h5>
            <span class="badge-cat">Wellness</span>
          </div>
          <p>Customized dietary plans and counseling for optimal health.</p>
        </div>

        <!-- Service 15 -->
        <div class="feature-card" role="button"
             data-type="service" data-title="Occupational Health" data-short="Workplace health services & screenings"
             data-details="Occupational health services including pre-employment screening, periodic health assessments, and workplace wellness programs.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Occupational Health</h5>
            <span class="badge-cat">Work</span>
          </div>
          <p>Health screening and safety programs for organizations.</p>
        </div>

        <!-- Service 16 -->
        <div class="feature-card" role="button"
             data-type="service" data-title="Vaccination & Preventive Care" data-short="Routine immunizations & travel vaccines"
             data-details="Routine immunizations for children and adults, seasonal vaccines (flu), and travel vaccines with documentation services.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Vaccination & Preventive Care</h5>
            <span class="badge-cat">Preventive</span>
          </div>
          <p>Comprehensive immunization services and preventive health checks.</p>
        </div>

      </div>
    </section>

    <!-- DEPARTMENTS -->
    <section id="departmentsSection" class="mb-5">
      <div class="d-flex justify-content-between align-items-center">
        <h3 class="section-title">Departments</h3>
        <div>
          <input id="deptSearch" class="form-control form-control-sm" style="width:220px" placeholder="Search departments...">
        </div>
      </div>

      <div class="cards-grid mt-3" id="departmentsGrid">
        <!-- We'll create 16+ departments — hardcoded. On click they show modal with details. -->

        <div class="feature-card" role="button"
             data-type="dept" data-title="Cardiology Department" data-short="Heart clinic — ECG, echo, cath-lab"
             data-details="Cardiology provides advanced heart care including diagnostic ECG, echo, stress tests, interventional cath lab procedures, cardiac rehabilitation and long-term follow-up. Specialist cardiologists and cardiac nurses manage acute and chronic cardiac conditions.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Cardiology</h5>
            <span class="badge-cat">Heart</span>
          </div>
          <p>Advanced diagnostics, interventions and rehab for heart disease.</p>
        </div>

        <div class="feature-card" role="button"
             data-type="dept" data-title="Neurology Department" data-short="Brain & nervous system care"
             data-details="Neurology treats stroke, epilepsy, neurodegenerative disorders, headaches, and neuropathies. We provide neuro-imaging, EEG, stroke units and rehabilitation support.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Neurology</h5>
            <span class="badge-cat">Brain</span>
          </div>
          <p>Treatment for stroke, epilepsy, Parkinson's and neuromuscular disorders.</p>
        </div>

        <div class="feature-card" role="button"
             data-type="dept" data-title="Orthopedics Department" data-short="Bone & joint surgery, trauma care"
             data-details="Orthopedics covers trauma, spine, joint replacement, sports injuries, and arthroscopy. Experienced orthopedic surgeons perform elective and emergency procedures.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Orthopedics</h5>
            <span class="badge-cat">Bones</span>
          </div>
          <p>Surgical and non-surgical care for musculoskeletal conditions.</p>
        </div>

        <div class="feature-card" role="button"
             data-type="dept" data-title="Pediatrics Department" data-short="Child health & neonatal care"
             data-details="Pediatrics offers outpatient and inpatient care for children, immunizations, growth monitoring, neonatal care and pediatric emergency services.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Pediatrics</h5>
            <span class="badge-cat">Kids</span>
          </div>
          <p>Comprehensive child healthcare from newborn to adolescent years.</p>
        </div>

        <div class="feature-card" role="button"
             data-type="dept" data-title="General Medicine" data-short="Primary & internal medicine"
             data-details="General Medicine provides acute and chronic disease management, diagnostics and referrals. Our physicians coordinate care across specialties for complex patients.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>General Medicine</h5>
            <span class="badge-cat">Internal</span>
          </div>
          <p>Primary inpatient & outpatient care for adults with internal conditions.</p>
        </div>

        <div class="feature-card" role="button"
             data-type="dept" data-title="ENT (Ear Nose Throat)" data-short="ENT surgeries, audiology & clinics"
             data-details="ENT department offers ear, nose and throat consultations, minor and major surgeries, hearing tests and speech therapy coordination.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>ENT</h5>
            <span class="badge-cat">ENT</span>
          </div>
          <p>Diagnosis and surgical treatment for ear, nose and throat disorders.</p>
        </div>

        <div class="feature-card" role="button"
             data-type="dept" data-title="Dermatology" data-short="Skin clinics & minor procedures"
             data-details="Dermatology manages medical and cosmetic skin conditions, mole removal, laser therapies and allergy testing.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Dermatology</h5>
            <span class="badge-cat">Skin</span>
          </div>
          <p>Treatments for acne, eczema, psoriasis, and cosmetic procedures.</p>
        </div>

        <div class="feature-card" role="button"
             data-type="dept" data-title="Ophthalmology" data-short="Eye care, cataract & LASIK referrals"
             data-details="Ophthalmology provides comprehensive eye exams, cataract surgery, glaucoma management, and retinal services with advanced diagnostic equipment.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Ophthalmology</h5>
            <span class="badge-cat">Eyes</span>
          </div>
          <p>Vision care including surgery and specialty retinal services.</p>
        </div>

        <div class="feature-card" role="button"
             data-type="dept" data-title="Urology" data-short="Urinary & male reproductive health"
             data-details="Urology services include stone disease, prostate care, urinary infections, and minimally invasive procedures with endourology expertise.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Urology</h5>
            <span class="badge-cat">Urology</span>
          </div>
          <p>Diagnosis and treatment for urinary tract and male reproductive issues.</p>
        </div>

        <div class="feature-card" role="button"
             data-type="dept" data-title="Endocrinology" data-short="Diabetes & hormonal disorders"
             data-details="Endocrinology focuses on diabetes management, thyroid disorders, adrenal and pituitary conditions with multidisciplinary support. Specialized clinics for diabetes education.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Endocrinology</h5>
            <span class="badge-cat">Hormone</span>
          </div>
          <p>Specialized care for diabetes, thyroid and metabolic disorders.</p>
        </div>

        <div class="feature-card" role="button"
             data-type="dept" data-title="Nephrology" data-short="Kidney care & dialysis services"
             data-details="Nephrology provides acute and chronic kidney disease management, dialysis services, and transplant evaluation in collaboration with other specialties.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Nephrology</h5>
            <span class="badge-cat">Kidney</span>
          </div>
          <p>Dialysis, kidney disease management and transplant care prep.</p>
        </div>

        <div class="feature-card" role="button"
             data-type="dept" data-title="Pulmonology" data-short="Lung & respiratory care"
             data-details="Pulmonology handles COPD, asthma, tuberculosis, interventional bronchoscopy, and sleep disorder evaluations with pulmonary function testing.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Pulmonology</h5>
            <span class="badge-cat">Lungs</span>
          </div>
          <p>Respiratory diagnostics, intervention and long-term disease management.</p>
        </div>

        <div class="feature-card" role="button"
             data-type="dept" data-title="Gastroenterology" data-short="Digestive system care & endoscopy"
             data-details="Gastroenterology manages liver, pancreas, stomach and intestinal disorders. Endoscopy services include diagnostic and therapeutic gastroscopy and colonoscopy.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Gastroenterology</h5>
            <span class="badge-cat">Digestive</span>
          </div>
          <p>Endoscopy, liver disease and digestive tract care and procedures.</p>
        </div>

        <div class="feature-card" role="button"
             data-type="dept" data-title="Plastic & Reconstructive Surgery" data-short="Reconstructive, cosmetic and burn care"
             data-details="Plastic surgery services cover reconstructive surgery, cosmetic procedures, burn management, and microsurgery performed by experienced surgeons.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Plastic Surgery</h5>
            <span class="badge-cat">Surgery</span>
          </div>
          <p>Reconstruction, aesthetic procedures and burn care expertise.</p>
        </div>

        <div class="feature-card" role="button"
             data-type="dept" data-title="ENT Audiology" data-short="Hearing tests and cochlear support"
             data-details="Audiology services for hearing assessment, hearing aids fitting, and cochlear implant evaluations with ENT collaboration.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>ENT Audiology</h5>
            <span class="badge-cat">Hearing</span>
          </div>
          <p>Comprehensive hearing diagnostics and rehabilitation services.</p>
        </div>

        <div class="feature-card" role="button"
             data-type="dept" data-title="Onco-Surgery" data-short="Surgical oncology & tumour removal"
             data-details="Onco-surgical team provides tumour resections, reconstructive support and perioperative oncology care in a multidisciplinary tumor board environment.">
          <div class="d-flex justify-content-between align-items-start">
            <h5>Onco-Surgery</h5>
            <span class="badge-cat">Cancer</span>
          </div>
          <p>Surgical treatment options for cancer patients with supportive care.</p>
        </div>

        <!-- You can add more departments following the same structure -->
      </div>
    </section>

    <!-- OPTIONAL: Highlight row / CTA -->
    <section class="my-4 p-4 bg-white rounded-3 shadow-sm">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
        <div>
          <h5 style="margin:0">Need help choosing a department or service?</h5>
          <p class="small text-muted mb-0">Use the search boxes above or click any card to read quick details. For appointments, call +92 300 123 4567.</p>
        </div>
        <div>
          <a href="contact.php" class="btn btn-outline-primary">Contact Support</a>
          <a href="doctors.php" class="btn btn-primary ms-2">See Doctors</a>
        </div>
      </div>
    </section>

  </main>

  <!-- DETAILS MODAL (reused for services & departments) -->
  <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="detailModalTitle">Title</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p id="detailModalShort" class="text-muted small"></p>
          <p id="detailModalContent"></p>

          <div class="row mt-3">
            <div class="col-md-6">
              <h6>Quick Facts</h6>
              <ul id="detailFacts" class="small"></ul>
            </div>
            <div class="col-md-6">
              <h6>How to access</h6>
              <p class="small mb-0">Book through the <a href="doctors.php">Doctors</a> page or call our helpline. Emergencies go directly to the ER.</p>
            </div>
          </div>

        </div>
        <div class="modal-footer">
          <a id="modalBookBtn" href="doctors.php" class="btn btn-primary">Book Appointment</a>
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
   <section id="testimonials"> 
          <h2 class="section-title">What Our Patients Say</h2> 
          <div class="testimonials"> 
            <div class="testimonial-box"> 
              <p>"I received excellent care during my surgery and recovery. Staff was kind and attentive."</p> 
              <h4>- Ahmed Khan</h4> 
            </div> 
            <div class="testimonial-box"> 
              <p>"One of the best hospitals with advanced equipment and experienced doctors."</p> 
              <h4>- Sara Iqbal</h4> 
            </div> 
          </div> 
        </section> 

  <!-- FOOTER -->
 <footer>
  <div class="container f-grid">
    <div>
      <h5>Healthcare Hospital</h5>
      <p class="muted">Digital backbone for modern hospitals — from OPD to discharge, we keep every workflow connected.</p>
    </div>
    <div>
      <h5>Contact</h5>
      <p class="muted">info@Healthcare-hms.com</p>
      <p class="muted">+92 300 123 4567</p>
      <p class="muted">Clifton, karachi, Pakistan</p>
    </div>
    <div>
      <h5>Quick Links</h5>
      <p><a href="#">Home</a></p>
      <p><a href="#">Services</a></p>
      <p><a href="#">Appointments</a></p>
      <p><a href="#">Contact</a></p>
    </div>
  </div>
  <div class="copybar">© 2025 Lifeline Hospital Management System. All rights reserved.</div>
</footer>

<button class="to-top" id="toTop" aria-label="Back to top">↑</button>


  <!-- Bootstrap JS (CDN) + small script -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Reusable modal
    const detailModal = new bootstrap.Modal(document.getElementById('detailModal'));
    const modalTitle = document.getElementById('detailModalTitle');
    const modalShort = document.getElementById('detailModalShort');
    const modalContent = document.getElementById('detailModalContent');
    const modalFacts = document.getElementById('detailFacts');
    const modalBookBtn = document.getElementById('modalBookBtn');

    
    document.querySelectorAll('.feature-card').forEach(card => {
      card.addEventListener('click', () => {
        const type = card.dataset.type || 'info';
        const title = card.dataset.title || card.querySelector('h5').innerText;
        const short = card.dataset.short || '';
        const details = card.dataset.details || '';
      
        modalTitle.innerText = title;
        modalShort.innerText = short;
        modalContent.innerText = details;
        
        modalFacts.innerHTML = '';
        
        const facts = [
          ['Category', type === 'service' ? 'Service' : 'Department'],
          ['Typical Wait', type === 'service' ? 'Varies — usually immediate to 48 hrs' : 'Depends on appointment; emergencies immediate'],
          ['Hours', '24/7 (for Emergency). Other services: 08:00 - 18:00'],
          ['Contact', '+92 300 123 4567']
        ];
        facts.forEach(f => {
          const li = document.createElement('li');
          li.innerText = f[0] + ': ' + f[1];
          modalFacts.appendChild(li);
        });

        // Book button: link differently for services
        modalBookBtn.href = (type === 'service') ? 'pharmacy.php' : 'doctors.php';
        modalBookBtn.innerText = (type === 'service') ? 'Open Pharmacy / Service' : 'Book Appointment';

        // show
        detailModal.show();
      });
    });

    // Simple search for services
    function applySearch(searchInputId, containerId) {
      const input = document.getElementById(searchInputId);
      const container = document.getElementById(containerId);
      input.addEventListener('input', () => {
        const q = input.value.trim().toLowerCase();
        container.querySelectorAll('.feature-card').forEach(card => {
          const name = (card.dataset.title || card.querySelector('h5').innerText).toLowerCase();
          const desc = (card.dataset.short || '').toLowerCase();
          card.style.display = (!q || name.includes(q) || desc.includes(q)) ? '' : 'none';
        });
      });
    }
    applySearch('serviceSearch', 'servicesGrid');
    applySearch('deptSearch', 'departmentsGrid');

    // Accessibility: make keyboard activation on cards
    document.querySelectorAll('.feature-card').forEach(c => {
      c.tabIndex = 0;
      c.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          c.click();
        }
      });
    });
  </script>

</body>
</html>
