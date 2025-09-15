<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="x-ua-compatible" content="ie=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Alumni Hub — Connect · Grow · Succeed</title>
  <meta name="description" content="Alumni Hub — Connect with alumni, join events, share news and career opportunities.">

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root {
      --accent: #0b63ff;
      --muted: #6b7280;
      --card-bg: #ffffff;
      --glass: rgba(255, 255, 255, 0.04);
      --soft-shadow: 0 8px 30px rgba(2, 6, 23, 0.06);
      --radius: 12px;
    }

    html,
    body {
      height: 100%;
      scroll-behavior: smooth; /* fallback native smooth */
    }

    body {
      font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      background: #f6f8fb;
      color: #0f172a;
      margin: 0;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    /* skip link (accessible) */
    .skip-link {
      position: absolute;
      left: -999px;
      top: auto;
      width: 1px;
      height: 1px;
      overflow: hidden;
    }

    .skip-link:focus {
      left: 10px;
      top: 10px;
      width: auto;
      height: auto;
      padding: .5rem .75rem;
      background: #000;
      color: #fff;
      z-index: 1050;
      border-radius: 6px;
    }

    /* ---------- NAVBAR ---------- */
    .modern-nav {
      background: linear-gradient(180deg, rgba(255, 255, 255, 0.98), rgba(255, 255, 255, 0.95));
      backdrop-filter: blur(6px);
      box-shadow: var(--soft-shadow);
      transition: background .25s, box-shadow .2s, transform .12s;
      z-index: 1100;
    }

    .modern-nav.transparent {
      background: transparent;
      box-shadow: none;
      color: #fff;
    }

    .brand-logo {
      height: 48px;
      width: 48px;
      border-radius: 10px;
      object-fit: cover;
      box-shadow: 0 6px 18px rgba(11, 99, 255, 0.08);
    }

    .brand-text .text-accent {
      color: var(--accent);
      font-weight: 700;
    }

    .modern-nav .nav-link {
      color: #0f172a;
      font-weight: 600;
      padding: .5rem .75rem;
    }

    .modern-nav.transparent .nav-link {
      color: #f7fbff;
      text-shadow: 0 2px 6px rgba(0, 0, 0, 0.45);
    }

    .modern-nav .nav-link.active {
      position: relative;
    }

    .modern-nav .nav-link.active::after {
      content: "";
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      bottom: -6px;
      height: 3px;
      width: 36%;
      background: var(--accent);
      border-radius: 3px;
    }

    .modern-nav .nav-link:hover {
      color: var(--accent);
      transform: translateY(-2px);
      transition: transform .12s;
    }

    .search-wrap {
      position: relative;
      display: flex;
      align-items: center;
      margin-right: 6px;
    }

    .search-input {
      width: 0;
      opacity: 0;
      transition: width .25s ease, opacity .25s ease, padding .25s ease;
      padding-left: .6rem;
      border-radius: 999px;
      border: 1px solid rgba(15, 23, 42, 0.06);
      height: 34px;
      background: rgba(255, 255, 255, 0.92);
      font-size: .9rem;
    }

    .search-btn {
      margin-left: 6px;
      height: 34px;
      width: 38px;
      border-radius: 10px;
    }

    .search-wrap.open .search-input {
      width: 220px;
      opacity: 1;
      padding-left: .8rem;
    }

    .notif-badge {
      position: absolute;
      top: 2px;
      right: 2px;
      background: #ef4444;
      color: #fff;
      font-size: 10px;
      padding: 2px 6px;
      border-radius: 999px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.12);
    }

    /* ---------- FULLSCREEN CAROUSEL ---------- */
    .fullpage-carousel {
      position: relative;
    }

    .fullpage-carousel .carousel-item {
      height: 100vh;
      min-height: 520px;
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center center;
      position: relative;
      display: block;
      overflow: hidden;
      -webkit-backface-visibility: hidden;
      backface-visibility: hidden;
    }

    .fullpage-carousel .overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(3, 7, 18, 0.35), rgba(3, 7, 18, 0.45));
      z-index: 1;
    }

    .fullpage-carousel .carousel-caption {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      left: 6%;
      right: 6%;
      bottom: auto;
      text-align: left;
      z-index: 3;
      max-width: 62ch;
      background: rgba(0, 0, 0, 0.18);
      padding: 22px;
      border-radius: 10px;
      box-shadow: 0 10px 30px rgba(2, 6, 23, 0.28);
      pointer-events: auto;
      transition: opacity .45s ease, transform .45s ease;
      opacity: 0;
      transform: translateY(-40px);
    }

    .fullpage-carousel .carousel-item.active .carousel-caption { opacity: 1; transform: translateY(-50%); }

    .fullpage-carousel .carousel-caption h1 {
      font-size: clamp(2rem, 4.2vw, 3.2rem);
      line-height: 1.02;
      color: #fff;
      margin: 0 0 0.35rem 0;
      font-weight: 700;
      text-shadow: 0 8px 26px rgba(0, 0, 0, 0.55);
      word-break: break-word;
      hyphens: auto;
    }

    .fullpage-carousel .carousel-caption .lead {
      font-size: clamp(.95rem, 1.1vw, 1.05rem);
      color: #f7fbff;
      margin-bottom: .8rem;
      line-height: 1.45;
      text-shadow: 0 4px 14px rgba(0, 0, 0, 0.35);
    }

    /* hero stats */
    .stats-hero {
      background: linear-gradient(120deg, #0b63ff 0%, #06b6d4 60%);
      position: relative;
      overflow: hidden;
      padding-top: 4rem;
      padding-bottom: 4rem;
    }

    .stats-card-hero {
      background: rgba(255,255,255,0.08);
      border-radius: 14px;
      backdrop-filter: blur(6px);
      transition: transform .18s ease, box-shadow .18s ease;
      color: #fff;
    }

    .stats-card-hero:hover { transform: translateY(-8px); box-shadow: 0 18px 40px rgba(2,6,23,0.18); }

    .stat-icon {
      font-size: 1.8rem;
      width:64px;height:64px;border-radius:12px;
      display:flex;align-items:center;justify-content:center;
      background: rgba(255,255,255,0.12);
    }

    .stats-number { color: #fff; text-shadow: 0 6px 18px rgba(0,0,0,0.25); }

    /* charts + testimonials */
    .card-box { border-radius: 12px; background: #fff; box-shadow: 0 10px 30px rgba(2,6,23,0.06); }
    .testimonial img { margin: 0 auto; }

    /* news */
    .news-card img { width:100%; height: auto; display:block; }
    .news-card h5 { font-size: 1.05rem; }

    /* gallery grid */
    .gallery-grid { display: grid; grid-template-columns: repeat(auto-fit,minmax(220px,1fr)); gap:12px; }
    .gallery-item { overflow:hidden; border-radius:10px; }
    .gallery-item img { width:100%; height:220px; object-fit:cover; display:block; transition: transform .35s ease; }
    .gallery-item:hover img { transform: scale(1.06); }

    /* contact */
    footer, .bg-dark .card-box { color: inherit; }
    .opacity-85 { opacity: .85; }

    /* responsive tweaks */
    @media (max-width: 768px) {
      .stats-hero { padding-top: 2.5rem; padding-bottom: 2.5rem; }
      .gallery-item img { height:160px; }
      .search-wrap.open .search-input { width: 140px; }
      .fullpage-carousel .carousel-caption .btn { display: block; width: 100%; margin-bottom: 0.5rem; }
    }
  </style>
</head>

<body>

  <!-- skip link -->
  <a class="skip-link" href="#maincontent">Skip to content</a>

  <!-- NAVBAR (no dropdowns — each item links to its own section) -->
  <nav class="navbar navbar-expand-lg fixed-top modern-nav transparent" aria-label="Main navigation">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="#home">
        <img src="https://r.mobirisesite.com/1574965/assets/images/photo-1519070994522-88c6b756330e.jpeg" alt="Alumni Hub Logo" class="brand-logo">
        <div class="brand-text">
          <div class="h6 mb-0">Alumni <span class="text-accent">Hub</span></div>
          <small class="text-muted d-block">Connect · Grow · Succeed</small>
        </div>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
        aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mainNav">
        <!-- center nav links -->
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0 align-items-lg-center">
          <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#events">Events</a></li>
          <li class="nav-item"><a class="nav-link" href="#news">News</a></li>
          <li class="nav-item"><a class="nav-link" href="#careers">Careers</a></li>
          <li class="nav-item"><a class="nav-link" href="#features">Network</a></li>
          <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        </ul>

        <!-- right controls -->
        <div class="d-flex align-items-center gap-2">
          <div class="search-wrap">
            <input id="navSearch" class="form-control form-control-sm search-input" type="search" placeholder="Search alumni, events..." aria-label="Search">
            <button id="searchToggle" class="btn btn-sm btn-outline-secondary search-btn" aria-label="Open search"><i class="fas fa-search"></i></button>
          </div>

          <div class="dropdown">
            <button class="btn btn-sm btn-light position-relative" id="notifBtn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
              <i class="fas fa-bell"></i>
              <span class="notif-badge">3</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm small" aria-labelledby="notifBtn">
              <li class="dropdown-header">Notifications</li>
              <li><a class="dropdown-item" href="#"><strong>Event:</strong> Hackathon tomorrow</a></li>
              <li><a class="dropdown-item" href="#"><strong>New:</strong> Job posted — Frontend Dev</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-center" href="#">See all</a></li>
            </ul>
          </div>

          <div class="d-none d-lg-flex align-items-center gap-2">
            <a class="btn btn-outline-primary btn-sm" href="admin/login.php">Login</a>
            <a class="btn btn-primary btn-sm" href="admin/register_form.php">Register</a>
          </div>
        </div>
      </div>
    </div>
  </nav>

  <!-- HERO: Fullscreen carousel (id=home so nav links work) -->
  <main id="maincontent" role="main" aria-label="Welcome section">
    <section id="home">
      <div id="heroCarousel" class="carousel slide fullpage-carousel" data-bs-ride="carousel" data-bs-interval="6000">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
          <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <div class="carousel-inner">
          <div class="carousel-item active" style="background-image:url('https://r.mobirisesite.com/1574965/assets/images/photo-1519070994522-88c6b756330e.jpeg')">
            <div class="overlay" aria-hidden="true"></div>
            <div class="carousel-caption d-flex flex-column justify-content-center align-items-start text-start">
              <h1 class="fw-bold">Alumni Hub — Connect · Grow · Succeed</h1>
              <p class="lead mb-3">Join your fellow graduates—share updates, find jobs, attend events and mentor the next generation.</p>
              <div>
                <a class="btn btn-lg btn-light text-dark me-2" href="admin/register_form.php">Join Now</a>
                <a class="btn btn-lg btn-outline-light" href="#features">Learn More</a>
              </div>
            </div>
          </div>

          <div class="carousel-item" style="background-image:url('https://r.mobirisesite.com/1574965/assets/images/photo-1495995424756-6a5a3f9e7543.jpeg')">
            <div class="overlay" aria-hidden="true"></div>
            <div class="carousel-caption d-flex flex-column justify-content-center align-items-start text-start">
              <h1 class="fw-bold">Events & Reunions</h1>
              <p class="lead mb-3">Attend meetups, webinars and workshops to expand your network and skills.</p>
              <div>
                <a class="btn btn-lg btn-light text-dark me-2" href="#events">View Events</a>
                <a class="btn btn-lg btn-outline-light" href="#features">Our Programs</a>
              </div>
            </div>
          </div>

          <div class="carousel-item" style="background-image:url('https://r.mobirisesite.com/1574965/assets/images/photo-1607013407627-6ee814329547.jpeg')">
            <div class="overlay" aria-hidden="true"></div>
            <div class="carousel-caption d-flex flex-column justify-content-center align-items-start text-start">
              <h1 class="fw-bold">Mentorship & Careers</h1>
              <p class="lead mb-3">Connect with mentors and discover career opportunities posted by alumni and partners.</p>
              <div>
                <a class="btn btn-lg btn-light text-dark me-2" href="#careers">See Jobs</a>
                <a class="btn btn-lg btn-outline-light" href="#features">Get Involved</a>
              </div>
            </div>
          </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="Previous slide">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="Next slide">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
      </div>
    </section>
  </main>

  <!-- ========== STYLED FULLSCREEN STATS HERO ========== -->
  <section id="features" class="stats-hero d-flex align-items-center text-white" style="min-height:100vh;">
    <div class="container">
      <div class="row justify-content-center align-items-center text-center">
        <div class="col-12 mb-4">
          <h2 class="display-5 fw-bold mb-2">Our Community — At a Glance</h2>
          <p class="lead mb-0 opacity-85">Active alumni, events, career opportunities and moments captured.</p>
        </div>

        <div class="col-11 col-xl-10">
          <div class="row g-4">
            <div class="col-6 col-md-3">
              <div class="stats-card-hero p-4 h-100 d-flex flex-column justify-content-center align-items-center">
                <div class="stat-icon mb-3"><i class="fas fa-users"></i></div>
                <div class="stats-number display-6 fw-bold" data-target="8000" id="alumniCount">8,000</div>
                <div class="small opacity-80 mt-1">Registered Alumni</div>
              </div>
            </div>

            <div class="col-6 col-md-3">
              <div class="stats-card-hero p-4 h-100 d-flex flex-column justify-content-center align-items-center">
                <div class="stat-icon mb-3"><i class="fas fa-calendar-days"></i></div>
                <div class="stats-number display-6 fw-bold" data-target="12" id="eventsCount">12</div>
                <div class="small opacity-80 mt-1">Upcoming Events</div>
              </div>
            </div>

            <div class="col-6 col-md-3">
              <div class="stats-card-hero p-4 h-100 d-flex flex-column justify-content-center align-items-center">
                <div class="stat-icon mb-3"><i class="fas fa-briefcase"></i></div>
                <div class="stats-number display-6 fw-bold" data-target="34" id="jobsCount">34</div>
                <div class="small opacity-80 mt-1">Open Jobs</div>
              </div>
            </div>

            <div class="col-6 col-md-3">
              <div class="stats-card-hero p-4 h-100 d-flex flex-column justify-content-center align-items-center">
                <div class="stat-icon mb-3"><i class="fas fa-image"></i></div>
                <div class="stats-number display-6 fw-bold" data-target="120" id="galleryCount">120</div>
                <div class="small opacity-80 mt-1">Gallery Uploads</div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 mt-4 text-center">
          <a href="#news" class="btn btn-outline-light btn-lg me-2">See News</a>
          <a href="#careers" class="btn btn-light btn-lg text-dark">Explore Careers</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== LARGER, CARD-FORWARD NEWS GRID ========== -->
  <section id="news" class="section bg-light py-5">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Latest News</h3>
        <a href="#" class="small">See all</a>
      </div>

      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
        <!-- card 1 -->
        <div class="col">
          <article class="card news-card h-100 shadow-sm overflow-hidden">
            <div class="ratio ratio-16x9">
              <img loading="lazy" src="https://r.mobirisesite.com/1574965/assets/images/photo-1495995424756-6a5a3f9e7543.jpeg" alt="Award for Sarah" style="object-fit:cover;">
            </div>
            <div class="p-3">
              <h5 class="mb-1">Award for Sarah</h5>
              <small class="text-muted">June 15, 2025</small>
              <p class="mt-2 small mb-0">Sarah Johnson wins national award.</p>
              <div class="mt-3"><a href="#" class="btn btn-sm btn-primary">Read</a></div>
            </div>
          </article>
        </div>

        <!-- card 2 -->
        <div class="col">
          <article class="card news-card h-100 shadow-sm overflow-hidden">
            <div class="ratio ratio-16x9">
              <img loading="lazy" src="https://r.mobirisesite.com/1574965/assets/images/photo-1607013407627-6ee814329547.jpeg" alt="Research" style="object-fit:cover;">
            </div>
            <div class="p-3">
              <h5 class="mb-1">Dr. Lee's Research</h5>
              <small class="text-muted">June 14, 2025</small>
              <p class="mt-2 small mb-0">New research published by Dr. Lee.</p>
              <div class="mt-3"><a href="#" class="btn btn-sm btn-primary">Read</a></div>
            </div>
          </article>
        </div>

        <!-- card 3 -->
        <div class="col">
          <article class="card news-card h-100 shadow-sm overflow-hidden">
            <div class="ratio ratio-16x9">
              <img loading="lazy" src="https://r.mobirisesite.com/1574965/assets/images/photo-1627556704353-016baeb12c79.jpeg" alt="Reunion" style="object-fit:cover;">
            </div>
            <div class="p-3">
              <h5 class="mb-1">Alumni Reunion</h5>
              <small class="text-muted">June 13, 2025</small>
              <p class="mt-2 small mb-0">Alumni event a huge success.</p>
              <div class="mt-3"><a href="#" class="btn btn-sm btn-primary">Read</a></div>
            </div>
          </article>
        </div>

        <!-- card 4 -->
        <div class="col">
          <article class="card news-card h-100 shadow-sm overflow-hidden">
            <div class="ratio ratio-16x9">
              <img loading="lazy" src="https://r.mobirisesite.com/1574965/assets/images/photo-1576997355598-a5a9def46291.jpeg" alt="Partnership" style="object-fit:cover;">
            </div>
            <div class="p-3">
              <h5 class="mb-1">New Partnership</h5>
              <small class="text-muted">June 12, 2025</small>
              <p class="mt-2 small mb-0">University partners with local business.</p>
              <div class="mt-3"><a href="#" class="btn btn-sm btn-primary">Read</a></div>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section> -
    
  <!-- ========== BOLDER GALLERY (GRID + LIGHT HOVER) ========== -->
  <section id="gallery" class="section bg-white py-5">
    <div class="container-fluid px-4">
      <h3 class="mb-4">Event Gallery</h3>
      <div class="gallery-grid grid-gap-3">
        <div class="gallery-item"><img loading="lazy" src="https://r.mobirisesite.com/1574965/assets/images/photo-1464582883107-8adf2dca8a9f.jpeg" alt="Event"></div>
        <div class="gallery-item"><img loading="lazy" src="https://r.mobirisesite.com/1574965/assets/images/photo-1527269534026-c86f4009eace.jpeg" alt="Event"></div>
        <div class="gallery-item"><img loading="lazy" src="https://r.mobirisesite.com/1574965/assets/images/photo-1658235081452-c2ded30b8d9f.jpeg" alt="Event"></div>
        <div class="gallery-item"><img loading="lazy" src="https://r.mobirisesite.com/1574965/assets/images/photo-1620458738323-4148c6093433.jpeg" alt="Event"></div>
        <div class="gallery-item"><img loading="lazy" src="https://r.mobirisesite.com/1574965/assets/images/photo-1627556704243-5f0771d90783.jpeg" alt="Event"></div>
        <div class="gallery-item"><img loading="lazy" src="https://r.mobirisesite.com/1574965/assets/images/photo-1627556704283-452301a45fd0.jpeg" alt="Event"></div>
      </div>
    </div>
  </section>

  <!-- ========== CONTACT (STRONGER VISUAL) ========== -->
  <section id="contact" class="section py-5 bg-dark text-white">
    <div class="container">
      <div class="row g-4 align-items-center">
        <div class="col-lg-6">
          <div class="card-box bg-white text-dark p-4 shadow-sm">
            <h4 class="fw-bold mb-3">Get In Touch</h4>
            <form action="contact_form.php" method="POST" class="row g-3">
              <div class="col-12">
                <input name="name" class="form-control form-control-lg" placeholder="Your name" required>
              </div>
              <div class="col-12">
                <input name="email" type="email" class="form-control form-control-lg" placeholder="Email address" required>
              </div>
              <div class="col-12">
                <textarea name="message" rows="5" class="form-control form-control-lg" placeholder="How can we help?" required></textarea>
              </div>
              <div class="col-12">
                <button class="btn btn-primary btn-lg">Send Message</button>
              </div>
            </form>
          </div>

          <div class="mt-4 text-white-75">
            <h6 class="mb-2">Contact Information</h6>
            <p class="mb-1"><strong>Phone:</strong> +91 9098710498 , 9575984088</p>
            <p class="mb-1"><strong>Email:</strong> info@onetin.com</p>
            <p class="mb-0"><strong>Location:</strong><br>Techonet Automation, B-648, Street-36, First Floor, Junwani Road, Smriti Nagar, Bhilai Durg, Chhattisgarh 490020, India</p>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="card-box overflow-hidden" style="height:100%;min-height:420px;border-radius:12px;">
            <!-- Replace iframe src with exact embed if you want precise location -->
            <iframe loading="lazy" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3770.000000000000!2d81.0000000!3d21.0000000!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjHCsDAwJzAwLjAiTiA4McKwMDAnMDAuMCJF!5e0!3m2!1sen!2sin!4v0000000000000" width="100%" height="100%" style="border:0;" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <p class="mb-0">&copy; <span id="year"></span> All rights reserved | Design by Techonet Automation.</p>
        </div>
        <div class="col-md-6 text-md-end">
          <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
          <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
          <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>
    </div>
  </footer>

  <!-- SCRIPTS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

  <script>
    // set footer year
    document.getElementById('year').textContent = new Date().getFullYear();

    // Search expand toggle
    (function () {
      const wrap = document.querySelector('.search-wrap');
      const btn = document.getElementById('searchToggle');
      const input = document.getElementById('navSearch');
      if (!wrap || !btn || !input) return;
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        const open = wrap.classList.toggle('open');
        if (open) input.focus(); else input.blur();
      });
      input.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          wrap.classList.remove('open');
          input.blur();
        }
      });
      document.addEventListener('click', function (e) {
        if (!wrap.contains(e.target) && !e.target.classList.contains('search-btn')) wrap.classList.remove('open');
      });
    })();

    // navbar transparency toggle when over hero
    (function () {
      const nav = document.querySelector('.modern-nav');
      const hero = document.querySelector('#home');
      if (!nav) return;
      function updateNav() {
        // if at top and hero present, show transparent nav
        if (window.scrollY < (window.innerHeight * 0.25)) {
          nav.classList.add('transparent');
        } else {
          nav.classList.remove('transparent');
        }
      }
      updateNav();
      window.addEventListener('scroll', updateNav, { passive: true });
      window.addEventListener('resize', updateNav);
      // ensure nav class updated after carousel slide
      const heroCarouselEl = document.getElementById('heroCarousel');
      if (heroCarouselEl) heroCarouselEl.addEventListener('slid.bs.carousel', updateNav);
    })();

    // Force non-active captions hidden on load and handle slide events to prevent overlap
    (function () {
      document.addEventListener('DOMContentLoaded', function () {
        const carousel = document.getElementById('heroCarousel');
        if (!carousel) return;
        // Hide all non-active captions immediately
        carousel.querySelectorAll('.carousel-item').forEach(item => {
          const cap = item.querySelector('.carousel-caption');
          if (!item.classList.contains('active') && cap) {
            cap.style.opacity = 0;
            cap.style.transform = 'translateY(-40px)';
            cap.style.pointerEvents = 'none';
          } else if (cap) {
            cap.style.opacity = 1;
            cap.style.transform = 'translateY(-50%)';
            cap.style.pointerEvents = 'auto';
          }
        });

        carousel.addEventListener('slide.bs.carousel', function () {
          // hide all captions while sliding
          carousel.querySelectorAll('.carousel-caption').forEach(cap => {
            cap.style.opacity = 0;
            cap.style.transform = 'translateY(-40px)';
            cap.style.pointerEvents = 'none';
          });
        });
        carousel.addEventListener('slid.bs.carousel', function () {
          // reveal only active caption after slide completes
          const activeCap = carousel.querySelector('.carousel-item.active .carousel-caption');
          if (activeCap) {
            activeCap.style.opacity = 1;
            activeCap.style.transform = 'translateY(-50%)';
            activeCap.style.pointerEvents = 'auto';
          }
        });
      });
    })();

    // counters animation (improved smoothing)
    (function () {
      document.querySelectorAll('.stats-number').forEach(el => {
        const target = Number(el.dataset.target || el.textContent.replace(/[^0-9]/g, '')) || 0;
        let current = 0;
        const duration = 1100;
        const stepTime = Math.max(Math.floor(duration / (target || 1)), 12);
        const increment = Math.max(1, Math.floor(target / (duration / stepTime)));
        const timer = setInterval(() => {
          current += increment;
          if (current >= target) {
            el.textContent = target.toLocaleString();
            clearInterval(timer);
          } else {
            el.textContent = current.toLocaleString();
          }
        }, stepTime);
      });
    })();

    // Charts (demo static data)
    (function initCharts() {
      const alumniEl = document.getElementById('alumniChart');
      if (alumniEl) {
        new Chart(alumniEl, {
          type: 'bar',
          data: {
            labels: ['2019', '2020', '2021', '2022', '2023', '2024'],
            datasets: [{ label: 'Alumni Registered', data: [50, 75, 120, 90, 150, 200], backgroundColor: 'rgba(11,99,255,0.85)', borderRadius: 6 }]
          },
          options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { grid: { color: 'rgba(15,23,42,0.06)' } } } }
        });
      }

      const eventEl = document.getElementById('eventChart');
      if (eventEl) {
        new Chart(eventEl, {
          type: 'doughnut',
          data: {
            labels: ['Workshops', 'Seminars', 'Meetups', 'Webinars'],
            datasets: [{ data: [120, 90, 60, 30], backgroundColor: ['#0b63ff', '#06b6d4', '#f59e0b', '#ef4444'] }]
          },
          options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });
      }
      // resize after load
      window.addEventListener('load', () => { setTimeout(() => { if (window.Chart && Chart.instances) { Object.values(Chart.instances).forEach(c => { try { c.resize(); } catch(e){} }); } }, 260); });
    })();

    // Smooth scroll for nav anchors + active link update + collapse mobile
    (function () {
      const nav = document.querySelector('.modern-nav');
      const links = document.querySelectorAll('.navbar a.nav-link[href^="#"]');
      if (!links.length) return;

      // click handler: smooth scroll and collapse
      links.forEach(link => {
        link.addEventListener('click', function (e) {
          const href = this.getAttribute('href');
          if (!href || href === '#') return;
          const target = document.querySelector(href);
          if (target) {
            e.preventDefault();
            const navHeight = document.querySelector('.modern-nav').offsetHeight || 80;
            const top = target.getBoundingClientRect().top + window.pageYOffset - navHeight + 6;
            window.scrollTo({ top, behavior: 'smooth' });

            // collapse mobile menu when link clicked
            const bsCollapse = document.getElementById('mainNav');
            if (bsCollapse && bsCollapse.classList.contains('show')) {
              new bootstrap.Collapse(bsCollapse).hide();
            }
          }
        });
      });

      // helper: get sections from links
      const navLinks = Array.from(links);
      const sections = navLinks.map(a => document.querySelector(a.getAttribute('href'))).filter(Boolean);

      function onScroll() {
        const offset = window.scrollY + (document.querySelector('.modern-nav')?.offsetHeight || 80) + 10;
        let currentLink = navLinks[0];
        for (let i = 0; i < sections.length; i++) {
          const s = sections[i];
          if (s.offsetTop <= offset) currentLink = navLinks[i];
        }
        navLinks.forEach(l => l.classList.remove('active'));
        if (currentLink) currentLink.classList.add('active');
      }

      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();
    })();

  </script>
</body>

</html>
