
<?php
session_start();
$err = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>


<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login — MySite</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --accent: #0b63ff;
      --card-bg: rgba(255, 255, 255, 0.98);
      --muted: #6b7280;
    }

    html, body {
      height: 100%;
      margin: 0;
      font-family: Inter, system-ui, "Segoe UI", Roboto, Arial;
      background: #071020;
    }

    /* HERO as container; remove direct background-image from it and render image in ::before */
    .hero {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
      position: relative;
      overflow: hidden;
    }

    /* blurred background image layer (below content) */
    .hero::before {
      content: "";
      position: absolute;
      inset: -10%; /* expand slightly so blur doesn't show edges */
      background-image: url('../assets/images/4a94268541d7a0ed95a8be5138e8a288.jpg');
      background-repeat: no-repeat;
      background-position: center center;
      background-size: cover;
      filter: blur(20px) brightness(1.00); /* <-- blur amount here */
      transform: scale(1.06); /* prevent visible edges after blur */
      z-index: 0;
      will-change: filter, transform;
    }

    /* subtle dark gradient overlay on top of blurred image to improve contrast */
    .hero::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(6, 10, 22, 0.42), rgba(6, 10, 22, 0.58));
      z-index: 1;
      pointer-events: none;
    }

    /* main content wrapper above background layers */
    .wrap {
      position: relative;
      width: 100%;
      max-width: 520px;
      z-index: 2; /* above ::before & ::after */
    }

    .hero-header {
      text-align: center;
      color: #fff;
      margin-bottom: 18px;
      text-shadow: 0 8px 22px rgba(2, 6, 23, 0.5);
    }

    .hero-header h1 {
      font-size: 42px;
      margin: 0 0 8px;
      font-weight: 800;
    }

    .card {
      background: var(--card-bg);
      border-radius: 16px;
      padding: 36px 28px;
      min-height: 480px;
      box-shadow: 0 22px 60px rgba(2, 6, 23, 0.3);
      border: 1px solid rgba(2, 6, 23, 0.06);
      display: flex;
      flex-direction: column;
      justify-content: center;
      position: relative;
    }

    .title {
      text-align: center;
      margin-bottom: 16px;
      font-weight: 700;
      color: #0f172a;
      font-size: 18px;
    }

    .social-row {
      display: flex;
      gap: 12px;
      justify-content: center;
      margin-bottom: 18px;
      flex-wrap: wrap;
    }

    .social-btn {
      flex: 1;
      min-width: 140px;
      height: 46px;
      border-radius: 10px;
      border: 1px solid rgba(2, 6, 23, 0.06);
      display: flex;
      align-items: center;
      justify-content: center;
      background: #fff;
      cursor: pointer;
      font-size: 15px;
      font-weight: 600;
      gap: 8px;
      transition: transform .18s ease, box-shadow .18s ease;
    }

    .social-btn:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 30px rgba(2, 6, 23, 0.08);
    }

    .or-line {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 12px 0 20px;
      color: var(--muted);
      font-size: 13px;
    }

    .or-line::before,
    .or-line::after {
      content: "";
      height: 1px;
      background: rgba(2, 6, 23, 0.08);
      flex: 1;
    }

    .form-group {
      margin-bottom: 16px;
    }

    label {
      display: block;
      font-size: 13px;
      color: #111827;
      margin-bottom: 6px;
      font-weight: 600;
    }

    input, select {
      width: 100%;
      padding: 14px;
      border-radius: 12px;
      border: 1px solid rgba(2, 6, 23, 0.06);
      background: #fff;
      font-size: 15px;
    }

    input:focus, select:focus {
      outline: none;
      transform: translateY(-1px);
      box-shadow: 0 10px 26px rgba(2, 6, 23, 0.06);
    }

    .pwd-wrap {
      position: relative;
    }

    .pwd-toggle {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: var(--muted);
      font-weight: 600;
      font-size: 13px;
    }

    .actions {
      margin-top: 20px;
      display: flex;
      gap: 12px;
    }

    .btn {
      padding: 14px 16px;
      border-radius: 12px;
      border: 0;
      cursor: pointer;
      font-weight: 700;
      box-shadow: 0 12px 28px rgba(2, 6, 23, 0.08);
    }

    .btn-primary {
      background: linear-gradient(90deg, var(--accent), #2a7bff);
      color: #fff;
      flex: 1;
    }

    .muted {
      text-align: center;
      margin-top: 14px;
      font-size: 13px;
      color: var(--muted);
    }

    .muted a {
      color: var(--accent);
      text-decoration: none;
      font-weight: 600;
    }

    /* small screens tweaks */
    @media (max-width: 600px) {
      .hero-header h1 { font-size: 32px; }
      .card { padding: 28px 18px; min-height: auto; }
    }
  </style>
</head>

<body>
  <section class="hero" aria-label="Welcome">
    <div class="wrap">
      <div class="hero-header">
        <h1>Login</h1>
        <p>Sign in with social account or email & password.</p>
      </div>
      <div class="card" role="region" aria-label="Login card">
        <div class="title">Continue with</div>
        <div class="social-row">
          <button type="button" class="social-btn"><i class="fab fa-facebook-f" style="color:#1877f2"></i>
            Facebook</button>
          <button type="button" class="social-btn"><i class="fab fa-google" style="color:#EA4335"></i> Google</button>
          <button type="button" class="social-btn"><i class="fab fa-twitter" style="color:#1da1f2"></i> Twitter</button>
        </div>
        <div class="or-line">or</div>

        <!-- Login Form -->
        <form method="POST" action="login_check.php" autocomplete="off">
          <div class="form-group">
            <label for="loginType">Login as</label>
            <select id="loginType" name="login_type" required>
              <option value="">-- Select --</option>
              <option value="alumni">Alumni</option>
              <option value="student">Student</option>
              
              <option value="admin">Admin</option>
            </select>
          </div>

          <div class="form-group">
            <label for="loginEmail">Email</label>
            <input id="loginEmail" name="email" type="email" placeholder="you@example.com" required>
          </div>

          <div class="form-group pwd-wrap">
            <label for="loginPassword">Password</label>
            <input id="loginPassword" name="password" type="password" placeholder="Your password" required>
            <span class="pwd-toggle" id="pwdToggle2">Show</span>
          </div>

          <div class="actions">
            <button type="submit" class="btn btn-primary">Sign in</button>
          </div>

          <div class="muted">
            <a href="forgot_password.php">Forgot password?</a><br>
            Don’t have an account? <a href="register.php">Create account</a>
          </div>
        </form>
      </div>
    </div>
  </section>

  <script>
    // Toggle password show/hide
    const pwdToggle = document.getElementById('pwdToggle2');
    const pwdInput = document.getElementById('loginPassword');
    pwdToggle.addEventListener('click', () => {
      if (pwdInput.type === 'password') {
        pwdInput.type = 'text'; pwdToggle.textContent = 'Hide';
      } else {
        pwdInput.type = 'password'; pwdToggle.textContent = 'Show';
      }
    });
  </script>
</body>

</html>
