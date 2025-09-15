<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Alumni Registration — MySite</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --accent: #1a237e;
      --accent-600: #0f154a;
      --muted: #6b7280;
      --danger: #ef4444;
    }

    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      background: url('../assets/images/background1.jpg') no-repeat center center/cover fixed;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 20px;
    }

    .card-reg {
      display: grid;
      grid-template-columns: 350px 1fr;
      max-width: 1200px;
      width: 100%;
      margin: auto;
      border-radius: 18px;
      box-shadow: 0 15px 50px rgba(0, 0, 0, 0.25);
      overflow: hidden;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(14px);
    }

    /* Left Hero Panel */
    .card-hero {
      padding: 30px;
      background: linear-gradient(160deg, var(--accent), #3949ab);
      color: #fff;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 20px;
    }

    .brand .logo {
      width: 56px;
      height: 56px;
      border-radius: 14px;
      background: #fff;
      color: var(--accent);
      font-weight: 800;
      font-size: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .hero-title {
      font-size: 20px;
      font-weight: 700;
      margin-bottom: 8px;
    }

    .hero-sub {
      font-size: 14px;
      opacity: 0.95;
      line-height: 1.5;
      margin-bottom: 10px;
    }

    .hero-features {
      margin-top: 20px;
    }

    .hero-features .feature {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 14px;
      margin-bottom: 10px;
    }

    .hero-features i {
      width: 30px;
      height: 30px;
      background: rgba(255, 255, 255, 0.12);
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    /* Right Form */
    .card-form {
      padding: 22px 30px;
      background: #fff;
    }

    .card-form h2 {
      font-weight: 700;
      font-size: 22px;
      color: var(--accent-600);
      margin-bottom: 8px;
    }

    .card-form p.lead {
      font-size: 14px;
      color: var(--muted);
      margin-bottom: 16px;
    }

    .reg-type {
      display: flex;
      gap: 10px;
      margin-bottom: 18px;
      flex-wrap: wrap;
    }

    .reg-type button {
      flex: 1 1 120px;
      border-radius: 10px;
      border: 1px solid #e6e9ef;
      padding: 10px 12px;
      background: #fff;
      cursor: pointer;
      text-align: center;
      transition: 0.18s;
      font-weight: 600;
    }

    .reg-type button.active {
      background: linear-gradient(90deg, #ff7a59, #ffb86b);
      color: #fff;
      border-color: transparent;
      box-shadow: 0 6px 22px rgba(255, 122, 89, 0.18);
    }

    .section-title {
      font-weight: 600;
      margin: 12px 0 8px;
      font-size: 14px;
      border-bottom: 2px solid #eee;
      padding-bottom: 5px;
      color: #333;
    }

    .form-control,
    .form-select {
      border-radius: 10px;
      padding: 10px 12px;
      font-size: 14px;
      border: 1px solid #ddd;
      transition: 0.3s;
    }

    .form-control:focus,
    .form-select:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(26, 35, 126, 0.12);
    }

    .btn-primary {
      background: linear-gradient(90deg, var(--accent), #2a7bff);
      border: none;
      font-weight: 600;
      padding: 12px;
      border-radius: 10px;
      transition: 0.3s;
    }

    .btn-primary:hover {
      background: linear-gradient(90deg, #2a7bff, var(--accent));
      transform: translateY(-2px);
    }

    .img-preview {
      width: 70px;
      height: 70px;
      border-radius: 10px;
      object-fit: cover;
      display: none;
    }

    .small-note {
      color: var(--muted);
      font-size: 13px;
      margin-top: 6px;
    }

    @media (max-width: 992px) {
      .card-reg {
        grid-template-columns: 1fr;
      }

      .card-hero {
        text-align: center;
        align-items: center;
      }

      .reg-type button {
        flex: 1 1 calc(50% - 10px);
      }
    }
  </style>
</head>

<body>
  <div class="card-reg">
    <!-- Left Panel -->
    <div class="card-hero">
      <div class="brand">
        <div class="logo">AA</div>
        <div>
          <div style="font-weight:700">Alumni Association</div>
          <small>Reconnect • Contribute • Grow</small>
        </div>
      </div>

      <h3 id="leftTitle" class="hero-title">Join the Alumni Network</h3>
      <p id="leftSubtitle" class="hero-sub">Register now to stay connected with batchmates, get event updates, and
        unlock alumni benefits.</p>

      <div class="hero-features">
        <div class="feature"><i class="fas fa-bullhorn"></i> Announcements & Events</div>
        <div class="feature"><i class="fas fa-briefcase"></i> Job Board & Careers</div>
        <div class="feature"><i class="fas fa-users"></i> Mentorship & Networking</div>
      </div>
    </div>

    <!-- Right Panel -->
    <div class="card-form">
      <h2 id="formTitle">Registration</h2>
      <p class="lead">Choose registration type then fill the form. Admin will verify before approval.</p>

      <!-- Registration Type Buttons -->
      <div class="reg-type" role="tablist" aria-label="Select registration type">
        <button type="button" class="reg-btn active" data-type="alumni" aria-pressed="true">
          <i class="fas fa-user-graduate"></i> Alumni
        </button>
        <button type="button" class="reg-btn" data-type="student" aria-pressed="false">
          <i class="fas fa-user"></i> Student
        </button>
      
        <button type="button" class="reg-btn" data-type="admin" aria-pressed="false">
          <i class="fas fa-user-shield"></i> Admin
        </button>
      </div>

      <form id="alumniForm" method="post" action="register.php" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="registration_type" id="registration_type" value="alumni">

        <!-- Personal row: condensed to 3/4 columns -->
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Full Name *</label>
            <input name="fullname" type="text" class="form-control" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Email *</label>
            <input name="email" type="email" class="form-control" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Mobile</label>
            <input name="phone" type="tel" class="form-control" placeholder="+91 98765 43210">
          </div>

          <div class="col-md-3">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select">
              <option value="">Select</option>
              <option>Male</option>
              <option>Female</option>
              <option>Other</option>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label">DOB</label>
            <input name="dob" type="date" class="form-control">
          </div>

          <div class="col-md-6">
            <label class="form-label">Profile Photo</label>
            <input id="photoInput" name="photo" type="file" class="form-control" accept="image/*">
            <img id="photoPreview" class="img-preview mt-2" alt="Preview">
            <div class="small-note">Optional — JPG/PNG, max ~2MB recommended.</div>
          </div>
        </div>

        <!-- Academic -->
        <div class="section-title">Academic Details</div>
        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label">Roll No *</label>
            <input name="rollno" type="text" class="form-control" required>
          </div>

          <div class="col-md-3">
            <label class="form-label">Degree</label>
            <input name="degree" type="text" class="form-control" placeholder="e.g. B.E.">
          </div>

          <div class="col-md-3">
            <label class="form-label">Department</label>
            <input name="department" type="text" class="form-control">
          </div>

          <div class="col-md-3">
            <label class="form-label">Passing Year</label>
            <input name="passing_year" type="text" class="form-control" placeholder="e.g. 2022">
          </div>

          <div class="col-md-6">
            <label class="form-label">Location</label>
            <input name="location" type="text" class="form-control">
          </div>
        </div>

        <!-- Professional -->
        <div class="section-title">Professional Details</div>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Occupation</label>
            <input name="occupation" type="text" class="form-control">
          </div>

          <div class="col-md-6">
            <label class="form-label">Company</label>
            <input name="company" type="text" class="form-control">
          </div>
        </div>

        <!-- Admin-only extra (hidden by default) -->
        <div class="row g-3" id="adminFields" style="display:none; margin-top:8px;">
          <div class="col-md-6">
            <label class="form-label">Admin Code</label>
            <input name="admin_code" id="admin_code" type="text" class="form-control"
              placeholder="Enter admin verification code">
            <div class="small-note">Only required for Admin registration.</div>
          </div>
        </div>

        <!-- Account -->
        <div class="section-title">Account</div>
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Username *</label>
            <input name="username" type="text" class="form-control" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Password *</label>
            <input id="password" name="password" type="password" class="form-control" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Confirm Password</label>
            <input id="confirm_password" name="confirm_password" type="password" class="form-control" required>
          </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mt-4">Register Now</button>
      </form>
    </div>
  </div>

  <!-- FontAwesome -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js" defer></script>

  <script>
    // Registration type behavior
    const regBtns = document.querySelectorAll('.reg-btn');
    const registrationTypeInput = document.getElementById('registration_type');
    const leftTitle = document.getElementById('leftTitle');
    const leftSubtitle = document.getElementById('leftSubtitle');
    const adminFields = document.getElementById('adminFields');

    function setActiveType(typeBtn) {
      regBtns.forEach(b => {
        b.classList.remove('active');
        b.setAttribute('aria-pressed', 'false');
      });
      typeBtn.classList.add('active');
      typeBtn.setAttribute('aria-pressed', 'true');

      const type = typeBtn.getAttribute('data-type');
      registrationTypeInput.value = type;

      // Adjust left column text + hint
      if (type === 'alumni') {
        leftTitle.textContent = 'Join the Alumni Network';
        leftSubtitle.textContent = 'Register to stay connected with batchmates, receive event updates and access alumni resources.';
        adminFields.style.display = 'none';
      } else if (type === 'student') {
        leftTitle.textContent = 'Student Registration';
        leftSubtitle.textContent = 'Students — register to access student resources, events and alumni mentorship.';
        adminFields.style.display = 'none';
      } else if (type === 'staff') {
        leftTitle.textContent = 'Staff / Faculty Registration';
        leftSubtitle.textContent = 'Staff members can register to access institutional tools and manage alumni relations.';
        adminFields.style.display = 'none';
      } else if (type === 'admin') {
        leftTitle.textContent = 'Admin Registration';
        leftSubtitle.textContent = 'Admins require verification; enter the admin code below to proceed.';
        adminFields.style.display = 'flex';
      }
    }

    regBtns.forEach(btn => {
      btn.addEventListener('click', () => setActiveType(btn));
    });

    // Set initial active
    setActiveType(document.querySelector('.reg-btn.active'));

    // Photo preview
    const photoInput = document.getElementById('photoInput');
    const photoPreview = document.getElementById('photoPreview');
    photoInput?.addEventListener('change', e => {
      const f = e.target.files[0];
      if (!f) { photoPreview.style.display = 'none'; return; }
      const reader = new FileReader();
      reader.onload = () => {
        photoPreview.src = reader.result;
        photoPreview.style.display = 'block';
      };
      reader.readAsDataURL(f);
    });

    // Simple client-side validation: passwords match, admin code required for admin
    const form = document.getElementById('alumniForm');
    form.addEventListener('submit', (e) => {
      const pwd = document.getElementById('password');
      const cpwd = document.getElementById('confirm_password');
      if (pwd.value !== cpwd.value) {
        e.preventDefault();
        alert('Passwords do not match. Please confirm your password.');
        cpwd.focus();
        return false;
      }
      if (registrationTypeInput.value === 'admin') {
        const code = document.getElementById('admin_code').value.trim();
        if (!code) {
          e.preventDefault();
          alert('Admin code is required for Admin registration.');
          document.getElementById('admin_code').focus();
          return false;
        }
      }
      // allow submit (server-side must re-validate everything)
    });
  </script>
</body>

</html>