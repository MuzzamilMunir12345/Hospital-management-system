<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Hospital Services | Your Hospital</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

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
  <a href="Pharmacy.php" class="appointment-btn">Pharmacy</a>
</nav>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>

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

    :root{
      --brand:#0d6efd;
      --ink:#111827;
      --muted:#6b7280;
      --card:#ffffff;
      --bg:#f6f8fb;
      --ring: rgba(13,110,253,.15);
    }
    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
      background: var(--bg);
      color: var(--ink);
      font-family: "Inter", system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji","Segoe UI Emoji", "Segoe UI Symbol";
    }

    /* Hero */
    .hero {
      position: relative;
      background: linear-gradient( to bottom right, rgba(13,110,253,.85), rgba(2,132,199,.85)),
                  url("https://images.unsplash.com/photo-1586773860418-d37222d8fce3?q=80&w=1900&auto=format&fit=crop") center/cover no-repeat;
      color: #fff;
      padding: 96px 0 110px;
      overflow: hidden;
    }
    .hero h1 { font-weight: 800; letter-spacing: -0.02em; }
    .hero .lead { opacity: .95; max-width: 820px; }

    /* Sticky subnav */
    .subnav {
      position: sticky; top: 0; z-index: 1020;
      backdrop-filter: saturate(1.2) blur(8px);
      background: rgba(255,255,255,.75);
      border-bottom: 1px solid rgba(0,0,0,.06);
    }
    .subnav .nav-link { color: #334155; font-weight: 600; }
    .subnav .nav-link.active { color: var(--brand); }

    /* Sections */
    .section-title {
      font-weight: 800; color:#0b5ed7; letter-spacing: -0.01em;
    }
    .section-sub { color: var(--muted); }

    /* Cards */
    .cardx {
      background: var(--card);
      border: 1px solid rgba(0,0,0,.06);
      border-radius: 22px;
      box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
      transition: transform .2s ease, box-shadow .2s ease;
    }
    .cardx:hover { transform: translateY(-4px); box-shadow: 0 16px 38px rgba(15, 23, 42, .08); }
    .cardx .icon {
      width: 56px; height: 56px; border-radius: 14px;
      display: grid; place-items: center;
      background: #eef4ff; color: var(--brand); font-size: 22px;
      box-shadow: inset 0 0 0 1px rgba(13,110,253,.15);
    }
    .badge-soft {
      background: #eff6ff; color: #1d4ed8; border: 1px solid rgba(59,130,246,.25);
      font-weight: 600;
    }
    .list-chip {
      display:inline-flex; gap:.5rem; flex-wrap: wrap;
    }
    .list-chip .chip {
      padding: .35rem .7rem; border-radius: 999px;
      background:#f1f5f9; border:1px solid rgba(0,0,0,.06);
      font-weight:600; font-size:.85rem; cursor:pointer; user-select:none;
    }
    .chip.active { background:#e7f0ff; border-color: var(--ring); color:#0b5ed7; box-shadow:0 0 0 4px var(--ring); }

    /* Doctor list */
    .doc-item {
      background:#f8fafc; border:1px solid rgba(0,0,0,.05); border-radius: 14px;
      padding: .75rem .9rem; display:flex; align-items:center; gap:.75rem;
    }
    .doc-avatar {
      width:36px; height:36px; border-radius:50%; background:#e2e8f0; display:grid; place-items:center; font-weight:700;
      color:#334155;
    }
    .btn-ghost {
      background:#fff; border:1px solid rgba(0,0,0,.08);
    }

    /* Appointment modal tiny polish */
    .form-control:focus, .form-select:focus {
      border-color: var(--brand); box-shadow: 0 0 0 .25rem var(--ring);
    }

    /* Footer CTA */
    .cta {
      background: linear-gradient( to right, #0b5ed7, #06b6d4);
      color:#fff; border-radius: 24px;
    }

    /* Utilities */
    .shadow-soft { box-shadow: 0 6px 20px rgba(2, 6, 23, .08); }
    .minh-100 { min-height: 100px; }

    /* Small tweaks */
    @media (max-width: 575.98px){
      .hero { padding: 76px 0 86px; }
    }
     footer{background:#0c1f2f;color:#d1d7de;margin-top:60px}
  .f-grid{display:grid;grid-template-columns:2fr 1fr 1fr;gap:20px;padding:32px 0}
  .f-grid h5{color:#fff;margin-bottom:8px}
  .f-grid a{color:#d1d7de;opacity:.9}
  .copybar{border-top:1px solid rgba(255,255,255,.08);padding:14px 0;text-align:center;color:#c7d2da}

  </style>
</head>
<body>

  <!-- HERO -->
  <header class="hero">
    <div class="container">
      <div class="row align-items-center gy-4">
        <div class="col-lg-8">
          <span class="badge badge-soft mb-3">Your Hospital • Since 1998</span>
          <h1 class="display-5 mb-3">Comprehensive <span class="text-warning">Hospital Services</span> under one roof</h1>
          <p class="lead mb-4">
            From 24/7 Emergency and ICU to advanced specialties like Cardiology, Orthopedics, Neurology and more—meet our expert doctors and explore all facilities.
          </p>
          <div class="d-flex gap-2">
            <a href="#hospital-facilities" class="btn btn-light btn-lg fw-semibold"><i class="fa-solid fa-circle-nodes me-2"></i>Explore Services</a>
            <button class="btn btn-dark btn-lg fw-semibold" data-bs-toggle="modal" data-bs-target="#appointmentModal">
              <i class="fa-solid fa-calendar-check me-2"></i>Book Appointment
            </button>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- STICKY SUBNAV -->
  <nav class="subnav py-2">
    <div class="container d-flex flex-wrap align-items-center gap-2">
      <a class="nav-link px-2" href="#hospital-facilities">Hospital Facilities</a>
      <a class="nav-link px-2" href="#specialties">Doctors & Specialties</a>
      <a class="nav-link px-2" href="#departments">Departments Directory</a>
      <a class="nav-link px-2 ms-auto btn btn-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#appointmentModal">
        <i class="fa-regular fa-calendar-plus me-1"></i> Book
      </a>
    </div>
  </nav>

  <!-- SEARCH + FILTER -->
  <section class="py-5">
    <div class="container">
      <div class="row g-3 align-items-center">
        <div class="col-lg-7">
          <input id="searchAll" class="form-control form-control-lg shadow-soft" placeholder="🔎 Search services, facilities or doctors…" />
        </div>
        <div class="col-lg-5">
          <div class="list-chip">
            <span class="chip active" data-filter="all">All</span>
            <span class="chip" data-filter="facility">Facilities</span>
            <span class="chip" data-filter="specialty">Specialties</span>
            <span class="chip" data-filter="department">Departments</span>
            <span class="chip" data-filter="available">Available Now</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- HOSPITAL FACILITIES -->
  <section id="hospital-facilities" class="py-3">
    <div class="container">
      <div class="mb-4">
        <h2 class="section-title mb-1">🏥 Hospital Facilities</h2>
        <p class="section-sub mb-0">Everything you need—from emergency care to diagnostics and comfort services.</p>
      </div>

      <div class="row g-4" id="facilitiesGrid">
        <!-- Facility Card -->
        <!-- Each card has data-tags for filtering -->
        <div class="col-md-4 filter-item" data-type="facility" data-availability="available" data-tags="emergency trauma ambulance">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="icon"><i class="fa-solid fa-truck-medical"></i></div>
              <div>
                <h5 class="mb-0">24/7 Emergency</h5>
                <small class="text-success fw-semibold">Available</small>
              </div>
            </div>
            <p class="mb-3">Immediate trauma response, resuscitation bay, triage and on-call specialists.</p>
            <img class="w-100 rounded-4 shadow-soft" alt="Emergency" loading="lazy"
                 src="istockphoto-1452316636-612x612.jpg">
          </div>
        </div>

        <div class="col-md-4 filter-item" data-type="facility" data-availability="available" data-tags="pharmacy medicines drugs">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="icon"><i class="fa-solid fa-pills"></i></div>
              <div>
                <h5 class="mb-0">24/7 Pharmacy</h5>
                <small class="text-success fw-semibold">Available</small>
              </div>
            </div>
            <p class="mb-3">In-house pharmacy for prescribed drugs and surgical items round the clock.</p>
            <img class="w-100 rounded-4 shadow-soft" alt="Pharmacy" loading="lazy"
                 src="hospital-pharmacy.jpg">
          </div>
        </div>

        <div class="col-md-4 filter-item" data-type="facility" data-availability="available" data-tags="lab tests diagnostics blood urine pathology">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="icon"><i class="fa-solid fa-flask-vial"></i></div>
              <div>
                <h5 class="mb-0">Diagnostic Laboratory</h5>
                <small class="text-success fw-semibold">Available</small>
              </div>
            </div>
            <p class="mb-3">Full range diagnostics: hematology, biochemistry, microbiology & pathology.</p>
            <img class="w-100 rounded-4 shadow-soft" alt="Laboratory" loading="lazy"
                 src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?q=80&w=1200&auto=format&fit=crop">
          </div>
        </div>

        <div class="col-md-4 filter-item" data-type="facility" data-availability="available" data-tags="blood bank transfusion donation">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="icon"><i class="fa-solid fa-droplet"></i></div>
              <div>
                <h5 class="mb-0">Blood Bank</h5>
                <small class="text-success fw-semibold">Available</small>
              </div>
            </div>
            <p class="mb-3">Safe storage, cross-matching and transfusion services.</p>
            <img class="w-100 rounded-4 shadow-soft" alt="Blood Bank" loading="lazy"
                 src="https://images.unsplash.com/photo-1600959907703-125ba1374a12?q=80&w=1200&auto=format&fit=crop">
          </div>
        </div>

        <div class="col-md-4 filter-item" data-type="facility" data-availability="available" data-tags="icu intensive care ventilation">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="icon"><i class="fa-solid fa-heart-pulse"></i></div>
              <div>
                <h5 class="mb-0">ICU & CCU</h5>
                <small class="text-success fw-semibold">Available</small>
              </div>
            </div>
            <p class="mb-3">Advanced critical care units with ventilators and continuous monitoring.</p>
            <img class="w-100 rounded-4 shadow-soft" alt="ICU" loading="lazy"
                 src="intensive-care-unit-1.webp">
          </div>
        </div>

        <div class="col-md-4 filter-item" data-type="facility" data-availability="available" data-tags="ot operation surgery theaters sterile">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="icon"><i class="fa-solid fa-suitcase-medical"></i></div>
              <div>
                <h5 class="mb-0">Operation Theaters</h5>
                <small class="text-success fw-semibold">Available</small>
              </div>
            </div>
            <p class="mb-3">Laminar airflow, modern anesthesia & surgical equipment.</p>
            <img class="w-100 rounded-4 shadow-soft" alt="OT" loading="lazy"
                 src="istockphoto-501707914-612x612.jpg">
          </div>
        </div>

        <div class="col-md-4 filter-item" data-type="facility" data-availability="available" data-tags="radiology xray mri ct ultrasound imaging">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="icon"><i class="fa-solid fa-x-ray"></i></div>
              <div>
                <h5 class="mb-0">Radiology & Imaging</h5>
                <small class="text-success fw-semibold">Available</small>
              </div>
            </div>
            <p class="mb-3">Digital X-Ray, Ultrasound, CT Scan & MRI with expert radiologists.</p>
            <img class="w-100 rounded-4 shadow-soft" alt="Radiology" loading="lazy"
                 src="Radiologyy-1024x768.jpg">
          </div>
        </div>

        <div class="col-md-4 filter-item" data-type="facility" data-availability="available" data-tags="physiotherapy rehab pain">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="icon"><i class="fa-solid fa-spa"></i></div>
              <div>
                <h5 class="mb-0">Physiotherapy & Rehab</h5>
                <small class="text-success fw-semibold">Available</small>
              </div>
            </div>
            <p class="mb-3">Post-surgery rehab, sports injury and pain management.</p>
            <img class="w-100 rounded-4 shadow-soft" alt="Physio" loading="lazy"
                 src="https://images.unsplash.com/photo-1599058917212-d750089bc07e?q=80&w=1200&auto=format&fit=crop">
          </div>
        </div>

        <div class="col-md-4 filter-item" data-type="facility" data-availability="available" data-tags="vaccination immunization child adult travel">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="icon"><i class="fa-solid fa-syringe"></i></div>
              <div>
                <h5 class="mb-0">Vaccination Center</h5>
                <small class="text-success fw-semibold">Available</small>
              </div>
            </div>
            <p class="mb-3">Childhood, seasonal and travel immunizations.</p>
            <img class="w-100 rounded-4 shadow-soft" alt="Vaccination" loading="lazy"
                 src="images (3).jpg">
          </div>
        </div>

        <div class="col-md-4 filter-item" data-type="facility" data-availability="available" data-tags="ambulance transport transfer">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="icon"><i class="fa-solid fa-ambulance"></i></div>
              <div>
                <h5 class="mb-0">Ambulance Services</h5>
                <small class="text-success fw-semibold">Available</small>
              </div>
            </div>
            <p class="mb-3">Fully equipped fleet with trained paramedics.</p>
            <img class="w-100 rounded-4 shadow-soft" alt="Ambulance" loading="lazy"
                 src="photo-1619025873875-59dfdd2bbbd6.avif">
          </div>
        </div>
        <div class="col-md-4 filter-item" data-type="facility" data-availability="available" data-tags="cafeteria food waiting lounge">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="icon"><i class="fa-solid fa-mug-hot"></i></div>
              <div>
                <h5 class="mb-0">Cafeteria & Waiting</h5>
                <small class="text-success fw-semibold">Available</small>
              </div>
            </div>
            <p class="mb-3">Comfortable lounges with healthy meal options.</p>
            <img class="w-100 rounded-4 shadow-soft" alt="Cafe" loading="lazy"
                 src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?q=80&w=1200&auto=format&fit=crop">
          </div>
        </div>

        <div class="col-md-4 filter-item" data-type="facility" data-availability="available" data-tags="parking valet secure">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="icon"><i class="fa-solid fa-square-parking"></i></div>
              <div>
                <h5 class="mb-0">Secure Parking</h5>
                <small class="text-success fw-semibold">Available</small>
              </div>
            </div>
            <p class="mb-3">Ample on-site parking with assistance and big space.</p>
            <img class="w-100 rounded-4 shadow-soft" alt="Parking" loading="lazy"
                 src="photo-1637970067784-927e66e07e36.avif">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SPECIALTIES -->
  <section id="specialties" class="py-5">
    <div class="container">
      <div class="mb-4">
        <h2 class="section-title mb-1">👨‍⚕️ Doctors & Specialties</h2>
        <p class="section-sub mb-0">Meet our specialists across major medical disciplines.</p>
      </div>

      <div class="row g-4" id="specialtyGrid">
        <!-- Specialty Card -->
        <div class="col-lg-6 filter-item" data-type="specialty" data-availability="available" data-tags="cardiology heart ecg angioplasty bypass">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <h4 class="mb-0"><span class="me-2">❤️</span> Cardiology</h4>
              <span class="badge text-bg-success">Available</span>
            </div>
            <p class="text-muted">Heart diseases, ECG, echo, angioplasty & cardiac surgery.</p>
            <div class="vstack gap-2">
              <div class="doc-item">
                <div class="doc-avatar">AA</div>
                <div class="flex-grow-1">
                  <div class="fw-semibold">Dr. Ahsan Ali</div>
                  <small class="text-muted">Consultant Cardiologist • 0312-1234567</small>
                </div>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#appointmentModal" data-doctor="Dr. Ahsan Ali" data-dept="Cardiology">Book</button>
              </div>
              <div class="doc-item">
                <div class="doc-avatar">SK</div>
                <div class="flex-grow-1">
                  <div class="fw-semibold">Dr. Sana Khan</div>
                  <small class="text-muted">Cardiac Surgeon • 0334-9876543</small>
                </div>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#appointmentModal" data-doctor="Dr. Sana Khan" data-dept="Cardiology">Book</button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6 filter-item" data-type="specialty" data-availability="available" data-tags="orthopedic bones joints fracture replacement spine">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <h4 class="mb-0"><span class="me-2">🦴</span> Orthopedics</h4>
              <span class="badge text-bg-success">Available</span>
            </div>
            <p class="text-muted">Joint replacement, fractures, sports injuries & spine surgery.</p>
            <div class="vstack gap-2">
              <div class="doc-item">
                <div class="doc-avatar">HM</div>
                <div class="flex-grow-1">
                  <div class="fw-semibold">Dr. Hamza Malik</div>
                  <small class="text-muted">Orthopedic Surgeon • 0300-5551112</small>
                </div>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#appointmentModal" data-doctor="Dr. Hamza Malik" data-dept="Orthopedics">Book</button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6 filter-item" data-type="specialty" data-availability="available" data-tags="pediatrics child vaccination newborn adolescent">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <h4 class="mb-0"><span class="me-2">👶</span> Pediatrics</h4>
              <span class="badge text-bg-warning">Limited</span>
            </div>
            <p class="text-muted">Newborn to adolescent care, growth & vaccinations.</p>
            <div class="vstack gap-2">
              <div class="doc-item">
                <div class="doc-avatar">ZN</div>
                <div class="flex-grow-1">
                  <div class="fw-semibold">Dr. Zainab Noor</div>
                  <small class="text-muted">Child Specialist • 0321-1122334</small>
                </div>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#appointmentModal" data-doctor="Dr. Zainab Noor" data-dept="Pediatrics">Book</button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6 filter-item" data-type="specialty" data-availability="available" data-tags="neurology brain nerves stroke epilepsy spine">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <h4 class="mb-0"><span class="me-2">🧠</span> Neurology</h4>
              <span class="badge text-bg-success">Available</span>
            </div>
            <p class="text-muted">Brain & nerve disorders, epilepsy, stroke & spine.</p>
            <div class="vstack gap-2">
              <div class="doc-item">
                <div class="doc-avatar">IS</div>
                <div class="flex-grow-1">
                  <div class="fw-semibold">Dr. Imran Shaikh</div>
                  <small class="text-muted">Neurologist • 0315-3344556</small>
                </div>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#appointmentModal" data-doctor="Dr. Imran Shaikh" data-dept="Neurology">Book</button>
              </div>
              <div class="doc-item">
                <div class="doc-avatar">MA</div>
                <div class="flex-grow-1">
                  <div class="fw-semibold">Dr. Mahira Anwar</div>
                  <small class="text-muted">Neuro Surgeon • 0309-2233445</small>
                </div>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#appointmentModal" data-doctor="Dr. Mahira Anwar" data-dept="Neurology">Book</button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6 filter-item" data-type="specialty" data-availability="available" data-tags="gynecology obstetrics pregnancy delivery infertility women">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <h4 class="mb-0"><span class="me-2">🩺</span> Gynecology & Obstetrics</h4>
              <span class="badge text-bg-success">Available</span>
            </div>
            <p class="text-muted">Pregnancy care, C-section, infertility & women’s health.</p>
            <div class="vstack gap-2">
              <div class="doc-item">
                <div class="doc-avatar">MN</div>
                <div class="flex-grow-1">
                  <div class="fw-semibold">Dr. Maria Noor</div>
                  <small class="text-muted">Gynecologist • 0315-7778889</small>
                </div>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#appointmentModal" data-doctor="Dr. Maria Noor" data-dept="Gynecology">Book</button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6 filter-item" data-type="specialty" data-availability="available" data-tags="dentistry teeth braces implants root canal">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <h4 class="mb-0"><span class="me-2">🦷</span> Dentistry</h4>
              <span class="badge text-bg-success">Available</span>
            </div>
            <p class="text-muted">Cleaning, fillings, RCT, braces, implants & oral surgery.</p>
            <div class="vstack gap-2">
              <div class="doc-item">
                <div class="doc-avatar">HS</div>
                <div class="flex-grow-1">
                  <div class="fw-semibold">Dr. Hira Shah</div>
                  <small class="text-muted">Dentist • 0318-6543210</small>
                </div>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#appointmentModal" data-doctor="Dr. Hira Shah" data-dept="Dentistry">Book</button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6 filter-item" data-type="specialty" data-availability="available" data-tags="ophthalmology eye cataract lasik">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <h4 class="mb-0"><span class="me-2">👁️</span> Eye Care</h4>
              <span class="badge text-bg-success">Available</span>
            </div>
            <p class="text-muted">Eye checkups, cataract surgery, LASIK & retina care.</p>
            <div class="vstack gap-2">
              <div class="doc-item">
                <div class="doc-avatar">ST</div>
                <div class="flex-grow-1">
                  <div class="fw-semibold">Dr. Salman Tariq</div>
                  <small class="text-muted">Ophthalmologist • 0309-1122334</small>
                </div>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#appointmentModal" data-doctor="Dr. Salman Tariq" data-dept="Eye Care">Book</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Add a few more specialties compactly -->
        <div class="col-lg-6 filter-item" data-type="specialty" data-availability="available" data-tags="dermatology skin acne hair">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <h4 class="mb-0"><span class="me-2">🧴</span> Dermatology</h4>
              <span class="badge text-bg-success">Available</span>
            </div>
            <p class="text-muted">Skin, hair & nail treatments, cosmetology procedures.</p>
            <div class="vstack gap-2">
              <div class="doc-item">
                <div class="doc-avatar">AR</div>
                <div class="flex-grow-1">
                  <div class="fw-semibold">Dr. Areeba Rahman</div>
                  <small class="text-muted">Dermatologist • 0345-2223344</small>
                </div>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#appointmentModal" data-doctor="Dr. Areeba Rahman" data-dept="Dermatology">Book</button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6 filter-item" data-type="specialty" data-availability="available" data-tags="oncology cancer chemo radiotherapy">
          <div class="cardx p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <h4 class="mb-0"><span class="me-2">🎗️</span> Oncology</h4>
              <span class="badge text-bg-success">Available</span>
            </div>
            <p class="text-muted">Comprehensive cancer care, chemotherapy & support.</p>
            <div class="vstack gap-2">
              <div class="doc-item">
                <div class="doc-avatar">RB</div>
                <div class="flex-grow-1">
                  <div class="fw-semibold">Dr. Raza Butt</div>
                  <small class="text-muted">Oncologist • 0323-8899776</small>
                </div>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#appointmentModal" data-doctor="Dr. Raza Butt" data-dept="Oncology">Book</button>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- DEPARTMENTS DIRECTORY -->
  <section id="departments" class="py-5">
    <div class="container">
      <div class="mb-4">
        <h2 class="section-title mb-1">🏷️ Departments Directory</h2>
        <p class="section-sub mb-0">Quick view of all active departments at our hospital.</p>
      </div>
      <div class="row g-3" id="deptGrid">
        <!-- Compact department chips/cards -->
        <!-- Repeat and expand as needed -->
        <div class="col-6 col-md-3 filter-item" data-type="department" data-availability="available" data-tags="cardiology heart"> 
          <div class="cardx p-3 h-100 d-flex align-items-center justify-content-center text-center">
            <div><i class="fa-solid fa-heart-pulse me-1"></i> Cardiology</div>
          </div>
        </div>
        <div class="col-6 col-md-3 filter-item" data-type="department" data-availability="available" data-tags="orthopedics bones">
          <div class="cardx p-3 h-100 d-flex align-items-center justify-content-center text-center">
            <div><i class="fa-solid fa-bone me-1"></i> Orthopedics</div>
          </div>
        </div>
        <div class="col-6 col-md-3 filter-item" data-type="department" data-availability="available" data-tags="pediatrics child">
          <div class="cardx p-3 h-100 d-flex align-items-center justify-content-center text-center">
            <div><i class="fa-solid fa-baby me-1"></i> Pediatrics</div>
          </div>
        </div>
        <div class="col-6 col-md-3 filter-item" data-type="department" data-availability="available" data-tags="gynecology women">
          <div class="cardx p-3 h-100 d-flex align-items-center justify-content-center text-center">
            <div><i class="fa-solid fa-person-pregnant me-1"></i> Gynecology</div>
          </div>
        </div>
        <div class="col-6 col-md-3 filter-item" data-type="department" data-availability="available" data-tags="dermatology skin">
          <div class="cardx p-3 h-100 d-flex align-items-center justify-content-center text-center">
            <div><i class="fa-regular fa-face-smile me-1"></i> Dermatology</div>
          </div>
        </div>
        <div class="col-6 col-md-3 filter-item" data-type="department" data-availability="available" data-tags="neurology brain">
          <div class="cardx p-3 h-100 d-flex align-items-center justify-content-center text-center">
            <div><i class="fa-solid fa-brain me-1"></i> Neurology</div>
          </div>
        </div>
        <div class="col-6 col-md-3 filter-item" data-type="department" data-availability="available" data-tags="ent ear nose throat">
          <div class="cardx p-3 h-100 d-flex align-items-center justify-content-center text-center">
            <div><i class="fa-solid fa-ear-listen me-1"></i> ENT</div>
          </div>
        </div>
        <div class="col-6 col-md-3 filter-item" data-type="department" data-availability="available" data-tags="psychiatry mental">
          <div class="cardx p-3 h-100 d-flex align-items-center justify-content-center text-center">
            <div><i class="fa-solid fa-head-side-virus me-1"></i> Psychiatry</div>
          </div>
        </div>
        <div class="col-6 col-md-3 filter-item" data-type="department" data-availability="available" data-tags="urology kidney">
          <div class="cardx p-3 h-100 d-flex align-items-center justify-content-center text-center">
            <div><i class="fa-solid fa-toilet me-1"></i> Urology</div>
          </div>
        </div>
        <div class="col-6 col-md-3 filter-item" data-type="department" data-availability="available" data-tags="nephrology kidney dialysis">
          <div class="cardx p-3 h-100 d-flex align-items-center justify-content-center text-center">
            <div><i class="fa-solid fa-water me-1"></i> Nephrology</div>
          </div>
        </div>
        <div class="col-6 col-md-3 filter-item" data-type="department" data-availability="available" data-tags="endocrinology diabetes thyroid">
          <div class="cardx p-3 h-100 d-flex align-items-center justify-content-center text-center">
            <div><i class="fa-solid fa-cubes-stacked me-1"></i> Endocrinology</div>
          </div>
        </div>
        <div class="col-6 col-md-3 filter-item" data-type="department" data-availability="available" data-tags="pulmonology chest lungs">
          <div class="cardx p-3 h-100 d-flex align-items-center justify-content-center text-center">
            <div><i class="fa-solid fa-lungs me-1"></i> Pulmonology</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="py-5">
    <div class="container">
      <div class="cta p-5 shadow-soft d-lg-flex align-items-center gap-4">
        <div class="flex-grow-1">
          <h3 class="fw-bold mb-1">Need help choosing the right department?</h3>
          <p class="mb-0">Tell us your symptoms and we’ll guide you to the right specialist.</p>
        </div>
        <button class="btn btn-light btn-lg mt-3 mt-lg-0" data-bs-toggle="modal" data-bs-target="#appointmentModal">
          <i class="fa-regular fa-calendar-check me-2"></i> Book Appointment
        </button>
      </div>
    </div>
  </section>

  
  <div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <form class="modal-content needs-validation" novalidate id="appointmentForm">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fa-solid fa-calendar-check me-2 text-primary"></i>Book Appointment</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body vstack gap-3">
          <div class="">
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
  <div class="copybar">© 2025 Lifeline Hospital Management System. All rights reserved.</div>
</footer>
