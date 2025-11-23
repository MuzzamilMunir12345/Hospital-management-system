<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>About Us | Lifeline Hospital</title>
<meta name="description" content="Lifeline Hospital - About Us. Our story, mission & vision, services, leadership, testimonials, and gallery.">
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
  </style>
</head>
<body>

 <nav>
    <div class="logo">HospitalCare</div>
    <div class="nav-links">
      <a href="home.php">Home</a>
      <a href="about.php">About</a>
      <a href="services.php">Services</a>
      <a href="docotrs.php">Doctors</a> 
      <a href="register.php">Register</a>
      <a href="contact.php">Contact</a>
    </div>
     </div>
  <a href="pharmacy.php" class="appointment-btn">Pharmacy</a>
  </nav>

 
<style>
  :root{
    --primary:#0B74D1;
    --dark:#0B2D45;
    --light:#F5F7FA;
    --card:#FFFFFF;
    --muted:#6b7280;
  }
  *{box-sizing:border-box;margin:0;padding:0}
  html,body{scroll-behavior:smooth}
  body{
    font-family: system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Inter,Arial,sans-serif;
    background:var(--light);
    color:#1f2937;
    line-height:1.6;
  }
  a{color:inherit;text-decoration:none}
  img{display:block;max-width:100%;height:auto;border-radius:12px}

  /* Container */
  .container{max-width:1200px;margin:0 auto;padding:0 20px}

  /* Hero */
  .hero{
    position:relative;
    min-height:68vh;
    display:grid;
    place-items:center;
    text-align:center;
    color:#fff;
    overflow:hidden;
    isolation:isolate;
    background:linear-gradient(120deg,rgba(11,45,69,.85),rgba(11,116,209,.75)),
               url('https://images.unsplash.com/photo-1588776814546-ec7abf1be7b3?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
  }
  .hero .content{padding:90px 20px}
  .badge{display:inline-block;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.3);padding:6px 12px;border-radius:999px;font-size:.85rem;backdrop-filter:blur(6px)}
  .hero h1{font-size:clamp(2rem,4vw,3.5rem);font-weight:800;margin:.8rem 0 .5rem}
  .hero p{max-width:800px;margin:0 auto 1rem;color:#e5ecf5}
  .crumbs{font-size:.9rem;opacity:.9}

  /* Sections */
  section{padding:70px 0}
  .section-title{text-align:center;margin-bottom:28px}
  .section-title h2{font-size:clamp(1.6rem,3vw,2.4rem);color:var(--dark)}
  .section-title p{color:var(--muted);max-width:760px;margin:8px auto 0}

  /* Split */
  .split{display:grid;grid-template-columns:1.1fr 1fr;gap:40px;align-items:center}
  .card{
    background:var(--card);
    border-radius:14px;
    box-shadow:0 10px 35px rgba(2,12,27,.08);
    padding:26px;
  }

  /* Mission Vision */
  .mv-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:20px;margin-top:10px}
  .mv-item h3{color:var(--primary);margin-bottom:.3rem}
  .mv-item p{color:#374151}

  /* Features / Services */
  .features{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
  .feature{
    background:var(--card);
    border-radius:14px;
    padding:22px;
    box-shadow:0 8px 30px rgba(2,12,27,.06);
    transition:transform .25s ease,box-shadow .25s ease;
    position:relative;overflow:hidden;
  }
  .feature:hover{transform:translateY(-6px);box-shadow:0 14px 40px rgba(2,12,27,.12)}
  .icon{
    width:48px;height:48px;border-radius:12px;display:grid;place-items:center;
    background:linear-gradient(135deg,#e8f2ff,#fff);
    box-shadow:inset 0 0 0 1px #dbe7ff, 0 6px 20px rgba(11,116,209,.15);
    margin-bottom:10px;font-weight:700;color:var(--primary)
  }
  .feature h4{margin-bottom:6px;color:var(--dark)}
  .feature p{color:#4b5563;font-size:.98rem}

  /* Stats */
  .stats{
    background:linear-gradient(120deg,#08243a,#0b74d1);
    color:#fff;border-radius:16px;padding:28px;margin-top:30px
  }
  .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;text-align:center}
  .stat .num{font-size:clamp(1.6rem,3vw,2.2rem);font-weight:800}
  .stat .label{opacity:.9}

  /* Team */
  .team{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
  .member{background:var(--card);border-radius:14px;box-shadow:0 8px 30px rgba(2,12,27,.06);overflow:hidden}
  .member .info{padding:18px}
  .member h5{font-size:1.1rem;margin-bottom:4px}
  .role{color:var(--primary);font-size:.95rem;margin-bottom:6px}
  .muted{color:#6b7280;font-size:.95rem}

  /* Testimonials */
  .t-wrap{display:grid;grid-template-columns:1.2fr .8fr;gap:22px}
  .t-primary{background:var(--card);border-radius:14px;padding:26px;box-shadow:0 8px 30px rgba(2,12,27,.06)}
  blockquote{font-size:1.05rem;color:#1f2937}
  .t-author{margin-top:10px;color:#374151}
  .t-list{display:grid;gap:14px}
  .t-item{background:var(--card);padding:16px;border-radius:12px;box-shadow:0 6px 22px rgba(2,12,27,.05)}
  .t-item p{font-size:.98rem}

  /* Gallery */
  .gallery{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
  .gallery img{border-radius:12px;box-shadow:0 6px 22px rgba(2,12,27,.08)}
  .gallery img:nth-child(2){grid-row:span 2}
  .gallery img:nth-child(5){grid-column:span 2}

  /* CTA band */
  .cta{
    margin-top:34px;border-radius:16px;overflow:hidden;color:#fff;
    background:linear-gradient(135deg,#0b74d1 0%,#0b2d45 100%);
    display:grid;grid-template-columns:1.2fr .8fr;align-items:center
  }
  .cta .copy{padding:26px}
  .cta h3{font-size:clamp(1.4rem,2.6vw,2rem);margin-bottom:6px}
  .cta p{color:#e5f1ff}
  .cta .img{height:100%;min-height:220px;background:url('https://images.unsplash.com/photo-1584982751601-97dcc096659c?auto=format&fit=crop&w=1200&q=70') center/cover no-repeat}

  /* Footer */
  footer{background:#0c1f2f;color:#d1d7de;margin-top:60px}
  .f-grid{display:grid;grid-template-columns:2fr 1fr 1fr;gap:20px;padding:32px 0}
  .f-grid h5{color:#fff;margin-bottom:8px}
  .f-grid a{color:#d1d7de;opacity:.9}
  .copybar{border-top:1px solid rgba(255,255,255,.08);padding:14px 0;text-align:center;color:#c7d2da}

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
</style>
</head>
<body>

<!-- HERO -->
<section class="hero">
  <div class="content container">
    <span class="badge">About Lifeline Hospital</span>
    <h1>Compassion, Expertise & Digital Excellence</h1>
    <p>We combine world‑class clinical care with modern hospital information systems to deliver a safer, faster, and more transparent healthcare experience.</p>
    <div class="crumbs">Home › About Us</div>
  </div>
</section>

<!-- WHO WE ARE -->
<section class="container reveal">
  <div class="section-title">
    <h2>Who We Are</h2>
    <p>Lifeline Hospital Management System digitizes end‑to‑end workflows: OPD, IPD, labs, pharmacy, radiology, billing, and blood bank — ensuring every patient touchpoint is efficient and secure.</p>
  </div>

  <div class="split">
    <div class="card">
      <h3 style="color:var(--primary);margin-bottom:.4rem">Our Story</h3>
      <p>Founded in 2010, Lifeline began with a simple belief: technology should enable doctors and nurses to focus more on patients, not paperwork. Today, we help hospitals of every size deliver care with confidence.</p>
      <p>Our platform is modular, interoperable, and compliant with modern security standards so you can scale without friction.</p>
      <ul style="margin-top:10px;color:#374151;list-style: disc;padding-left:18px">
        <li>150+ Hospitals served</li>
        <li>2M+ Patient records managed</li>
        <li>99.95% uptime with 24/7 support</li>
      </ul>
    </div>
    <img src="istockphoto-1431625668-612x612.jpg" alt="Hospital corridor">
  </div>
</section>

<!-- MISSION & VISION -->
<section class="container reveal">
  <div class="section-title">
    <h2>Mission & Vision</h2>
    <p>Our north star is simple: safer hospitals, empowered staff, delighted patients.</p>
  </div>
  <div class="mv-grid">
    <div class="card mv-item">
      <h3>Mission</h3>
      <p>To deliver a secure, reliable, and intuitive hospital platform that streamlines operations, reduces errors, and elevates patient outcomes.</p>
    </div>
    <div class="card mv-item">
      <h3>Vision</h3>
      <p>To be the most trusted digital health backbone across the region — where every heartbeat is supported by smart systems.</p>
    </div>
  </div>
</section>


<section class="container reveal">
  <div class="section-title">
    <h2>What We Offer</h2>
    <p>All core departments unified into one clean, powerful system.</p>
  </div>
  <div class="features">
    <div class="feature">
      <div class="icon">PM</div>
      <h4>Patient Management</h4>
      <p>Appointments, admissions, discharges & medical history — all in one place.</p>
    </div>
    <div class="feature">
      <div class="icon">LAB</div>
      <h4>Lab & Reports</h4>
      <p>Integrated orders, test tracking, and auto‑generated, sharable reports.</p>
    </div>
    <div class="feature">
      <div class="icon">RX</div>
      <h4>Pharmacy</h4>
      <p>Inventory, prescriptions, e‑med lists, expiries and billing — fully synced.</p>
    </div>
    <div class="feature">
      <div class="icon">BB</div>
      <h4>Blood Bank</h4>
      <p>Donor registry, stock levels, cross‑match logs, and emergency alerts.</p>
    </div>
    <div class="feature">
      <div class="icon">$</div>
      <h4>Billing</h4>
      <p>Transparent invoices, insurance claims, tariffs and audit trails.</p>
    </div>
    <div class="feature">
      <div class="icon">RAD</div>
      <h4>Radiology</h4>
      <p>Order entry, PACS links, and image/report access for clinicians.</p>
    </div>
    <div class="feature">
      <div class="icon">QA</div>
      <h4>Analytics</h4>
      <p>Real‑time dashboards, KPIs and actionable insights for leadership.</p>
    </div>
    <div class="feature">
      <div class="icon">SEC</div>
      <h4>Security</h4>
      <p>Role‑based access, encryption at rest & in transit, detailed logs.</p>
    </div>
  </div>

  <div class="stats reveal" style="margin-top:26px">
    <div class="stats-grid">
      <div class="stat"><div class="num counter" data-target="150">0</div><div class="label">Hospitals</div></div>
      <div class="stat"><div class="num counter" data-target="2000000">0</div><div class="label">Patient Records</div></div>
      <div class="stat"><div class="num counter" data-target="1200">0</div><div class="label">Daily Appointments</div></div>
      <div class="stat"><div class="num counter" data-target="99.95">0</div><div class="label">Uptime %</div></div>
    </div>
  </div>
</section>

<!-- LEADERSHIP -->
<section class="container reveal">
  <div class="section-title">
    <h2>Leadership Team</h2>
    <p>Healthcare veterans and technology builders — united by a patient‑first mindset.</p>
  </div>
  <div class="team">
    <div class="member">
      <img src="https://images.unsplash.com/photo-1550831107-1553da8c8464?auto=format&fit=crop&w=900&q=80" alt="CEO">
      <div class="info">
        <h5>Dr. Amina Tariq</h5>
        <div class="role">Founder & CEO</div>
        <p class="muted">18+ years leading clinical teams and health IT initiatives across South Asia.</p>
      </div>
    </div>
    <div class="member">
      <img src="https://images.unsplash.com/photo-1537368910025-700350fe46c7?auto=format&fit=crop&w=900&q=80" alt="CTO">
      <div class="info">
        <h5>Hassan Ali</h5>
        <div class="role">Chief Technology Officer</div>
        <p class="muted">Built secure, scalable platforms powering millions of daily transactions.</p>
      </div>
    </div>
    <div class="member">
      <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=900&q=80" alt="COO">
      <div class="info">
        <h5>Sara Khan</h5>
        <div class="role">Chief Operations Officer</div>
        <p class="muted">Operational excellence, training programs, and hospital onboarding.</p>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="container reveal">
  <div class="section-title">
    <h2>What Our Partners Say</h2>
    <p>Hospitals and clinicians share their experiences after adopting Lifeline.</p>
  </div>
  <div class="t-wrap">
    <div class="t-primary">
      <blockquote id="t-quote">“Lifeline reduced our patient wait times by 35% and improved inter‑department visibility dramatically.”</blockquote>
      <div class="t-author" id="t-author">— Dr. Farooq, Medical Director, CityCare</div>
    </div>
    <div class="t-list">
      <div class="t-item"><p>“Billing accuracy went up and audit time dropped to half.” — CFO, Mercy Hospital</p></div>
      <div class="t-item"><p>“The blood bank module is a lifesaver in emergencies.” — Head of Pathology</p></div>
      <div class="t-item"><p>“Training was smooth, staff adopted it within a week.” — Nursing Supervisor</p></div>
    </div>
  </div>
</section>

<!-- GALLERY -->
<section class="container reveal">
  <div class="section-title">
    <h2>Inside Our Care</h2>
    <p>A glimpse of our facilities, teams, and patient‑first culture.</p>

  <div class="gallery">
    <img src="360_F_123882907_YWqFu2huZM7suBxoGHjIxz3aJs2pU6Pt.jpg" alt="Reception">
    <img src="COLOURBOX20452632.webp" alt="Ward">
    <img src="istockphoto-1450931952-612x612.jpg" alt="Lab">
    <img src="istockphoto-1431625668-612x612.jpg" alt="Corridor">
    <img src="images (1).jpg" alt="Radiology">
    <img src="Headerbild_iStock-1271178839.jpg" alt="Pharmacy">
    <img src="images (2).jpg" alt="Pharmacy">
    <img src="istockphoto-1450931952-612x612.jpg" alt="Pharmacy">
    <img src="adl_ambulance_services_-_optimizing_operations_cover.jpg" alt="Pharmacy">


  </div>

  <!-- CTA -->
  <div class="cta reveal">
    <div class="copy">
      <h3>Ready to experience safer, smarter hospital operations?</h3>
      <p>Talk to our implementation team for a live walkthrough tailored to your departments.</p>
    </div>
    <div class="img" aria-hidden="true"></div>
  </div>
</section>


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
      <p class="muted">clifton, karachi, Pakistan</p>
    </div>
    <div>
      <h5>Quick Links</h5>
      <p><a href="#">Home</a></p>
      <p><a href="#">Services</a></p>
      <p><a href="#">Appointments</a></p>
      <p><a href="#">Contact</a></p>
    </div>
  </div>
  <div class="copybar">© 2025 Healthcare Hospital Management System. All rights reserved.</div>
</footer>

<button class="to-top" id="toTop" aria-label="Back to top">↑</button>

<script>
  // Reveal on scroll
  const observer = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{
      if(e.isIntersecting){ e.target.classList.add('show'); observer.unobserve(e.target); }
    });
  },{threshold:.12});
  document.querySelectorAll('.reveal').forEach(el=>observer.observe(el));

  // Back to top
  const toTop = document.getElementById('toTop');
  window.addEventListener('scroll', ()=>{
    if(window.scrollY>400) toTop.classList.add('show'); else toTop.classList.remove('show');
  });
  toTop.addEventListener('click', ()=> window.scrollTo({top:0,behavior:'smooth'}));

  // Counters
  const counters = document.querySelectorAll('.counter');
  let countersStarted = false;
  const startCounters = ()=>{
    counters.forEach(c=>{
      const target = +c.dataset.target;
      const isPercent = String(target).includes('.');
      const duration = 1400;
      const start = performance.now();
      const step = (now)=>{
        const p = Math.min((now-start)/duration,1);
        const val = Math.floor(p*target);
        c.textContent = isPercent ? (p*target).toFixed(2) : val.toLocaleString();
        if(p<1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    });
  };
  const statObs = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{
      if(e.isIntersecting && !countersStarted){ countersStarted=true; startCounters(); statObs.disconnect(); }
    });
  },{threshold:.3});
  const statsSection = document.querySelector('.stats');
  if(statsSection) statObs.observe(statsSection);

 
  const quotes = [
    {q:"“Lifeline reduced our patient wait times by 35% and improved inter‑department visibility dramatically.”", a:"— Dr. Farooq, Medical Director, CityCare"},
    {q:"“Inventory losses dropped after pharmacy digitization. Reports are one click.”", a:"— CFO, Mercy Hospital"},
    {q:"“Staff adoption was quick. The blood bank alerts are game‑changers.”", a:"— Head of Pathology"}
  ];
  let qi=0;
  setInterval(()=>{
    qi=(qi+1)%quotes.length;
    document.getElementById('t-quote').textContent = quotes[qi].q;
    document.getElementById('t-author').textContent = quotes[qi].a;
  }, 4200);
</script>
</body>
</html>

 


</body>
</html>
