<?php


session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
  header('Location: login.php');
  exit;
}
include __DIR__ . '/friends_logic.php'; // ensure this sets $incoming_requests, $friends, $chat_with, $chat_messages, $profiles, $circles ...

// dashboard.php header - safe version
// Paste this at the very top of dashboard.php (replace your current header block)

// 1) Start session (only if not already started)
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// 2) Basic auth: ensure admin user (change this logic if you use a different check)
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
  // Not authorized -> redirect to login (no output before this header)
  header('Location: login.php');
  exit();
}

// 3) Include central DB connect which must set $conn (mysqli). Adjust path if needed.
require_once __DIR__ . '/db_connect.php'; // <-- ensure this file creates $conn (mysqli)
if (!isset($conn) || !($conn instanceof mysqli)) {
  // Fallback: try legacy $con if your app uses that
  if (isset($con) && ($con instanceof mysqli)) {
    $conn = $con;
  } else {
    // If neither exists, fail gracefully (no HTML output yet)
    // You can uncomment the next line for development to see DB errors:
    // die('Database connection ($conn) not found. Check db_connect.php');
  }
}

// 4) Ensure $_SESSION['profile_id'] exists for friends system (map by session email/username if possible)
//    This must NOT output anything; it silently maps or creates a minimal profile (if session has email/username).
if (empty($_SESSION['profile_id'])) {
  $profile_id = 0;

  // pick possible identity keys from your login system (adjust names if yours differ)
  $user_email = $_SESSION['user_email'] ?? $_SESSION['email'] ?? null;
  $username = $_SESSION['username'] ?? null;
  $user_id = $_SESSION['user_id'] ?? null;

  if (!empty($user_email) && isset($conn) && ($conn instanceof mysqli)) {
    $stmt = $conn->prepare("SELECT id FROM friends_profiles WHERE email = ? LIMIT 1");
    if ($stmt) {
      $stmt->bind_param('s', $user_email);
      $stmt->execute();
      $res = $stmt->get_result();
      if ($row = $res->fetch_assoc()) {
        $profile_id = (int) $row['id'];
      }
      $stmt->close();
    }
  }

  if ($profile_id === 0 && !empty($username) && isset($conn) && ($conn instanceof mysqli)) {
    $stmt = $conn->prepare("SELECT id FROM friends_profiles WHERE fullname = ? LIMIT 1");
    if ($stmt) {
      $stmt->bind_param('s', $username);
      $stmt->execute();
      $res = $stmt->get_result();
      if ($row = $res->fetch_assoc()) {
        $profile_id = (int) $row['id'];
      }
      $stmt->close();
    }
  }

  // If not found, create a minimal profile (only when we have at least email or username)
  if ($profile_id === 0 && (!empty($user_email) || !empty($username)) && isset($conn) && ($conn instanceof mysqli)) {
    $fullname = $username ?? $user_email ?? 'User';
    $email = $user_email ?? '';
    $phone = '';
    $country = '';
    $location = '';
    $job_title = '';
    $company = '';
    $salary = '';
    $bio = '';

    $stmt = $conn->prepare("INSERT INTO friends_profiles (fullname,email,phone,country,location,job_title,company,salary,bio) VALUES (?,?,?,?,?,?,?,?,?)");
    if ($stmt) {
      $stmt->bind_param('sssssssss', $fullname, $email, $phone, $country, $location, $job_title, $company, $salary, $bio);
      if ($stmt->execute()) {
        $profile_id = (int) $stmt->insert_id;
      }
      $stmt->close();
    }
  }

  // set session value (0 if not mapped)
  $_SESSION['profile_id'] = $profile_id;
}

// 5) Now include friends server-side logic which expects $_SESSION['profile_id'] and $conn
//    Keep include after mapping above.
include_once __DIR__ . '/friends_logic.php';

// 6) Optional compatibility: some older code may use $con variable
if (!isset($con) || !($con instanceof mysqli)) {
  $con = $conn;
}

// 7) Continue rest of dashboard.php (no output here)
?>



<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Alumni Management Dashboard</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <link rel="stylesheet" href="../assets/AdminDashboard/css/Dashboard.css">

</head>

<body>


<?php
// ---------- Safe counts loader (paste here after your header, before include 'sidebar.php') ----------
// Requires: $conn or $con (mysqli) must be available from your db_connect.php earlier in header

// prefer $conn, but accept legacy $con
if (!isset($con) && isset($conn)) $con = $conn;

// init default zeroes to avoid undefined variable notices
$events_count_from_db   = 0;
$jobs_count_from_db     = 0;
$gallery_count_from_db  = 0;
$donors_count_from_db   = 0;
$feedback_count_from_db = 0;
$alumni_count_from_db   = 0;
$students_count_from_db = 0;

if (isset($con) && ($con instanceof mysqli)) {
  // Basic sanitizer for table names (letters, numbers, underscore only)
  $sanitize_table = function($name) {
    return preg_replace('/[^a-z0-9_]/i', '', (string)$name);
  };

  // Safe single-count helper using escaped identifier (backticks)
  $safe_count = function($con, $table) use ($sanitize_table) {
    $tbl = $sanitize_table($table);
    if ($tbl === '') return 0;
    $sql = "SELECT COUNT(*) AS c FROM `{$tbl}`";
    $res = @$con->query($sql);
    if ($res && ($row = $res->fetch_assoc())) {
      return (int)$row['c'];
    }
    return 0;
  };

  // list of actual table names in your DB — adjust if your schema uses different names or prefixes
  $events_count_from_db   = $safe_count($con, 'events');
  $jobs_count_from_db     = $safe_count($con, 'jobs');
  $gallery_count_from_db  = $safe_count($con, 'gallery');    // adjust if your table is named event_images etc.
  $donors_count_from_db   = $safe_count($con, 'donations');  // adjust to your donations table name
  $feedback_count_from_db = $safe_count($con, 'feedback');

  // optional counts (useful for dashboard total)
  $alumni_count_from_db   = $safe_count($con, 'alumni');
  $students_count_from_db = $safe_count($con, 'students');
}

// Prepare counts array for sidebar JS
$counts = [
  'events'   => (int)$events_count_from_db,
  'jobs'     => (int)$jobs_count_from_db,
  'gallery'  => (int)$gallery_count_from_db,
  'donors'   => (int)$donors_count_from_db,
  'feedback' => (int)$feedback_count_from_db,
  // optional
  'alumni'   => (int)$alumni_count_from_db,
  'students' => (int)$students_count_from_db,
];

// Expose counts safely to client-side
?>
<script>
  window.SIDEBAR_COUNTS = <?= json_encode($counts, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>;
</script>

<?php
// Now include the sidebar (or include it later in your layout)
include 'sidebar.php';
?>


    <!-- assets/AdminDashboard/partials/dashboard.php -->
<div id="dashboard" class="page full-screen-dashboard" role="main" aria-label="Admin dashboard">
  <header class="dash-header">
    <h3><i class="fas fa-tachometer-alt"></i> Admin Dashboard Overview</h3>
   
  </header>

  <!-- Top summary row -->
  <section class="summary-row" role="list">
    <div class="stat-card" role="button" tabindex="0" data-target="alumniDir" aria-label="Registered alumni">
      <div class="stat-icon" aria-hidden="true"><i class="fas fa-users"></i></div>
      <div class="stat-body">
        <div class="stat-number" id="alumniCount">0</div>
        <div class="stat-label">Registered Alumni</div>
      </div>
      <div class="stat-meta">New today: <span id="alumniNew">0</span></div>
    </div>

    <div class="stat-card" role="button" tabindex="0" data-target="events" aria-label="Upcoming events">
      <div class="stat-icon" aria-hidden="true"><i class="fas fa-calendar-alt"></i></div>
      <div class="stat-body">
        <div class="stat-number" id="eventsCount">0</div>
        <div class="stat-label">Upcoming Events</div>
      </div>
      <div class="stat-meta">Next: <span id="nextEvent">—</span></div>
    </div>

    <div class="stat-card" role="button" tabindex="0" data-target="jobboard" aria-label="Job post requests">
      <div class="stat-icon" aria-hidden="true"><i class="fas fa-briefcase"></i></div>
      <div class="stat-body">
        <div class="stat-number" id="jobsCount">0</div>
        <div class="stat-label">Job Post Requests</div>
      </div>
      <div class="stat-meta">Open positions: <span id="openJobs">0</span></div>
    </div>

    <div class="stat-card" role="button" tabindex="0" data-target="donations" aria-label="Recent donors">
      <div class="stat-icon" aria-hidden="true"><i class="fas fa-hand-holding-heart"></i></div>
      <div class="stat-body">
        <div class="stat-number" id="donorsCount">0</div>
        <div class="stat-label">Recent Donors</div>
      </div>
      <div class="stat-meta">This month: <span id="donationMonth">0</span></div>
    </div>
  </section>

  <!-- middle area: charts + quick lists -->
  <section class="mid-grid" aria-live="polite">
    <div class="charts-col">
      <div class="card" role="region" aria-label="Alumni by year">
        <div class="card-head"><i class="fas fa-chart-bar"></i> Alumni by Year</div>
        <div class="card-body">
          <canvas id="alumniChart"></canvas>
        </div>
      </div>

      <div class="card" style="margin-top:16px" role="region" aria-label="Event participation">
        <div class="card-head"><i class="fas fa-users-cog"></i> Event Participation</div>
        <div class="card-body">
          <canvas id="eventChart"></canvas>
        </div>
      </div>
    </div>

    <aside class="side-col" aria-label="Shortcuts and recent">
      <div class="card quick-links" role="region" aria-label="Shortcuts">
        <div class="card-head"><i class="fas fa-link"></i> Shortcuts</div>
        <div class="card-body">
          <div class="links-grid">
            <button class="shortcut" data-target="alumniDir"><i class="fas fa-address-book"></i><span>Alumni</span></button>
            <button class="shortcut" data-target="students"><i class="fas fa-user-graduate"></i><span>Students</span></button>
            <button class="shortcut" data-target="events"><i class="fas fa-calendar-plus"></i><span>Add Event</span></button>
            <button class="shortcut" data-target="news"><i class="fas fa-newspaper"></i><span>News</span></button>
            <button class="shortcut" data-target="friends"><i class="fas fa-users"></i><span>Circles</span></button>
            <button class="shortcut" data-target="donations"><i class="fas fa-donate"></i><span>Donations</span></button>
          </div>
        </div>
      </div>

      <div class="card small-list">
        <div class="card-head"><i class="fas fa-bell"></i> Recent Activities</div>
        <div class="card-body">
          <ul id="recentList" class="recent-list">
            <li class="muted">Loading recent activities...</li>
          </ul>
        </div>
      </div>

      <div class="card small-list">
        <div class="card-head"><i class="fas fa-comments"></i> Chat / Support</div>
        <div class="card-body">
          <div class="muted">Unread messages: <strong id="chatUnread">0</strong></div>
          <div class="muted" style="margin-top:8px">Active conversations: <strong id="chatActive">0</strong></div>
        </div>
      </div>
    </aside>
  </section>

  <!-- bottom: KPI row (small stats and percentages) -->
  <section class="kpi-row" aria-label="Key performance indicators">
    <div class="kpi">
      <div class="kpi-title">Feedbacks</div>
      <div class="kpi-value" id="feedbackCount">0</div>
      <div class="kpi-trend" id="feedbackTrend">+0%</div>
    </div>
    <div class="kpi">
      <div class="kpi-title">Gallery Uploads</div>
      <div class="kpi-value" id="galleryCount">0</div>
      <div class="kpi-trend" id="galleryTrend">+0%</div>
    </div>
    <div class="kpi">
      <div class="kpi-title">New Profiles</div>
      <div class="kpi-value" id="profileCount">0</div>
      <div class="kpi-trend" id="profileTrend">+0%</div>
    </div>
    <div class="kpi">
      <div class="kpi-title">Events Attendance</div>
      <div class="kpi-value" id="attendanceCount">0</div>
      <div class="kpi-trend" id="attendanceTrend">+0%</div>
    </div>
  </section>
</div>

  
  
  
  
  
  
  <!-- ===== EVENTS PAGE START ===== -->
    <div id="events" class="page">
      <div class="container py-4">

        <!-- ADD EVENT FORM (always visible) -->
        <div id="eventFormContainer" class="card shadow-lg p-4 mb-5"
          style="border-radius:15px; background: rgba(255,255,255,0.9);">
          <h4 class="text-center fw-bold mb-4">
            <i class="fas fa-calendar-plus me-2"></i> Add Event
          </h4>

          <form id="eventForm" action="save_event.php" method="POST" enctype="multipart/form-data">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Event Name:</label>
                <input type="text" name="event_name" class="form-control" required>
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Date:</label>
                <input type="date" name="event_date" class="form-control" required>
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Time:</label>
                <input type="time" name="event_time" class="form-control" required>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Venue:</label>
                <input type="text" name="venue" class="form-control" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Organizer:</label>
                <input type="text" name="organizer" class="form-control" required>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Event Image:</label>
              <input type="file" name="event_image" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Description:</label>
              <textarea name="description" class="form-control" rows="3"></textarea>
            </div>

            <div class="text-center">
              <button type="submit" class="btn btn-warning px-5">
                <i class="fas fa-plus-circle me-1"></i> Add Event
              </button>
            </div>
          </form>
        </div>

        <!-- UPCOMING EVENTS -->
        <div class="text-center mb-4">
          <h5 class="fw-bold text-success" style="font-size: 50px;">Upcoming Events</h5>
        </div>
        <div class="row g-4 mb-5" id="upcomingEvents">
          <!-- Upcoming events load here -->
        </div>

        <!-- PAST EVENTS -->
        <div class="text-center mb-4">
          <h5 class="fw-bold text-secondary" style="font-size: 50px;">Past Events</h5>
        </div>
        <div class="row g-4" id="pastEvents">
          <!-- Past events load here -->
        </div>

      </div>
    </div>
    <!-- ===== EVENTS PAGE END ===== -->
    <!-- ===== EVENTS PAGE END ===== -->




  <!-- ===== JOB BOARD START ===== -->
  <div id="jobboard" class="page">
    <div class="container py-4">

      <!-- Post Job Form (visible by default) -->
      <div id="jobFormContainer" class="card shadow-lg border-0 p-4 mb-5" style="border-radius:15px; ">
        <h4 class="text-center fw-bold mb-4"><i class="fas fa-briefcase me-2"></i> Post a New Job</h4>

        <form id="jobPostForm" autocomplete="off">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Job Title *</label>
              <input type="text" name="title" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Company *</label>
              <input type="text" name="company" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Department</label>
              <input type="text" name="department" class="form-control" placeholder="e.g. Engineering">
            </div>

            <div class="col-md-6">
              <label class="form-label">Location *</label>
              <input type="text" name="location" class="form-control" required>
            </div>

            <div class="col-md-4">
              <label class="form-label">Job Type</label>
              <select name="type" class="form-control">
                <option value="Full-Time">Full-Time</option>
                <option value="Part-Time">Part-Time</option>
                <option value="Internship">Internship</option>
                <option value="Contract">Contract</option>
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label">Created By</label>
              <input type="text" name="created_by" class="form-control" placeholder="Your name / HR">
            </div>

            <div class="col-md-4">
              <label class="form-label">Deadline</label>
              <input type="date" name="deadline" class="form-control">
            </div>

            <div class="col-12">
              <label class="form-label">Description *</label>
              <textarea name="description" class="form-control" rows="4" required></textarea>
            </div>

            <div class="col-md-9">
              <label class="form-label">Apply Link (optional)</label>
              <input type="url" name="apply_link" class="form-control" placeholder="https://company.com/apply">
            </div>

            <div class="col-md-3 d-flex align-items-end">
              <button type="submit" class="btn btn-success w-100">
                <i class="fas fa-paper-plane me-1"></i> Save Job
              </button>
            </div>
          </div>
        </form>
      </div>

      <!-- ACTIVE JOBS -->
      <div class="text-center mb-3">
        <h5 class="fw-bold text-primary">Active Jobs</h5>
      </div>
      <div id="activeJobs" class="row g-4 mb-5"></div>

      <!-- EXPIRED JOBS -->
      <div class="text-center mb-3">
        <h5 class="fw-bold text-secondary">Expired Jobs</h5>
      </div>
      <div id="expiredJobs" class="row g-4"></div>

    </div>
  </div>
  <!-- ===== JOB BOARD END ===== -->


  <!-- ===== EVENT GALLERY START ===== -->
  <div id="gallery" class="page">

    <!-- Top Bar Controls -->
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
      <!-- Left controls -->
      <div class="d-flex flex-wrap gap-2 align-items-center">
        <!-- Search -->
        <div class="input-group">
          <span class="input-group-text"><i class="fas fa-search"></i></span>
          <input id="eg-search" type="search" class="form-control" placeholder="Search images by name...">
        </div>

        <div class="ms-2 d-flex gap-2">
          <!-- Sort -->
          <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
              <i class="fas fa-sort"></i> Sort By
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item eg-sort" data-sort="date" href="#">📅 Date created</a></li>
              <li><a class="dropdown-item eg-sort" data-sort="name" href="#">🔤 Name</a></li>
            </ul>
          </div>

          <!-- Order -->
          <div class="dropdown">
            <button id="eg-order-btn" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
              <i class="fas fa-arrow-down-wide-short"></i> Ascending
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item eg-order" data-order="asc" href="#">⬆ Ascending</a></li>
              <li><a class="dropdown-item eg-order" data-order="desc" href="#">⬇ Descending</a></li>
            </ul>
          </div>

          <!-- Grid size -->
          <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
              <i class="fas fa-th-large"></i> Grid size
            </button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item eg-grid" data-size="sm" href="#">🔲 Small</a></li>
              <li><a class="dropdown-item eg-grid" data-size="md" href="#">🔳 Medium</a></li>
              <li><a class="dropdown-item eg-grid" data-size="lg" href="#">🟦 Large</a></li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Right controls -->
      <div class="d-flex gap-2">
        <label class="btn btn-primary mb-0">
          <i class="fas fa-upload me-2"></i> Upload image
          <input id="eg-file-top" type="file" accept="image/*" hidden multiple>
        </label>
      </div>
    </div>

    <!-- Gallery Grid -->
    <div id="eg-grid" class="gallery-grid">
      <!-- Example items -->
      <div class="gallery-item" data-name="Beach Party" data-date="2025-09-01">
        <img src="https://picsum.photos/400/250?random=1" alt="Beach">
        <div class="caption"><i class="fas fa-image"></i> Beach Party</div>
      </div>
      <div class="gallery-item" data-name="Seminar Hall" data-date="2025-08-20">
        <img src="https://picsum.photos/400/250?random=2" alt="Seminar">
        <div class="caption"><i class="fas fa-chalkboard-teacher"></i> Seminar Hall</div>
      </div>
      <div class="gallery-item" data-name="Sports Event" data-date="2025-08-10">
        <img src="https://picsum.photos/400/250?random=3" alt="Sports">
        <div class="caption"><i class="fas fa-basketball-ball"></i> Sports Event</div>
      </div>
    </div>
    <div id="eg-empty" class="no-results d-none">No images found.</div>
  </div>

  <!-- Fullscreen Modal -->
  <div id="eg-modal" class="eg-modal">
    <span id="eg-modal-close">&times;</span>
    <img id="eg-modal-img" class="eg-modal-content">
    <div id="eg-modal-caption"></div>
  </div>




  <!-- ===== DONATIONS PAGE START ===== -->



  <div id="donations" class="page">
    <!-- Recent Donors -->
    <div class="card shadow-sm mb-4">
      <div class="card-body">
        <h5 class="fw-bold mb-3">
          <i class="fas fa-users text-success me-2"></i> Recent Donors (<span id="donorCount">0</span>)
        </h5>
        <p class="text-muted">Thank you to our generous supporters 💖</p>
        <div class="d-flex flex-wrap gap-3" id="recentDonors">
          <!-- Donors load from DB -->
        </div>
      </div>
    </div>

    <!-- Donation Form -->
    <div class="card shadow-sm">
      <div class="card-body">
        <h5 class="fw-bold mb-3">
          <i class="fas fa-hand-holding-heart text-danger me-2"></i> Send Love ❤️
        </h5>

        <form id="donationForm" enctype="multipart/form-data">
          <!-- Amount -->
          <div class="mb-3">
            <label class="form-label fw-bold">Custom Amount</label>
            <div class="input-group mb-2">
              <span class="input-group-text">$</span>
              <input type="number" name="amount" class="form-control" id="donationAmount" placeholder="0.00">
            </div>
          </div>

          <!-- Payment -->
          <div class="mb-3">
            <label class="form-label fw-bold">Select Payment Method</label>
            <select name="payment_method" class="form-select">
              <option value="Bank Transfer">Bank Transfer</option>
              <option value="UPI">UPI</option>
              <option value="PhonePe">PhonePe</option>
              <option value="Google Pay">Google Pay</option>
              <option value="Paytm">Paytm</option>
            </select>
          </div>

          <!-- Personal Info -->
          <div class="row mb-3">
            <div class="col-md-6">
              <input type="text" name="firstName" class="form-control" placeholder="First Name">
            </div>
            <div class="col-md-6">
              <input type="text" name="lastName" class="form-control" placeholder="Last Name">
            </div>
          </div>
          <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email Address">
          </div>

          <!-- Image Upload -->
          <div class="mb-3">
            <label class="form-label fw-bold">Upload Profile Image</label>
            <input type="file" name="donorImage" class="form-control" accept="image/*">
          </div>

          <!-- Button -->
          <button type="submit" class="btn btn-success w-100">
            <i class="fas fa-donate me-2"></i> Donate Now
          </button>
        </form>
      </div>
    </div>
  </div>


  <!-- Alumni Directory -->
  <div id="alumniDir" class="page">
    <div class="alumni-wrapper">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="text-primary fw-bold">
          <i class="fas fa-users"></i> Alumni Directory
        </h4>
        <input type="text" id="alumniSearch" class="form-control shadow-sm w-50" placeholder="🔍 Search Alumni...">
      </div>

      <div class="row g-4" id="alumniContainer">
        <?php
        $result = mysqli_query($con, "SELECT id, fullname, rollno, passing_year, status, photo FROM alumni ORDER BY created_at DESC");

        if ($result && mysqli_num_rows($result) > 0):
          while ($row = mysqli_fetch_assoc($result)):
            // status class
            $statusClass = "badge bg-secondary";
            if ($row['status'] === 'pending') {
              $statusClass = "badge bg-warning text-dark animate__animated animate__pulse animate__infinite";
            } elseif ($row['status'] === 'approved') {
              $statusClass = "badge bg-success";
            } elseif ($row['status'] === 'denied') {
              $statusClass = "badge bg-danger";
            }

            // photo path
            $photoPath = !empty($row['photo']) ? "../uploads/" . htmlspecialchars($row['photo']) : "../assets/images/default.png";
            $id = (int) $row['id'];
            ?>
            <div class="col-md-3">
              <div class="card alumni-card h-100 shadow-lg border-0" data-id="<?= $id ?>" data-type="alumni">
                <img src="<?= $photoPath ?>" class="card-img-top alumni-img" alt="Profile Photo"
                  onerror="this.src='../assets/images/default.png'">
                <div class="card-body text-center">
                  <h5 class="fw-bold text-dark"><?= htmlspecialchars($row['fullname']) ?></h5>
                  <p class="text-muted mb-1">🎓 <?= htmlspecialchars($row['rollno']) ?> | Batch of
                    <?= htmlspecialchars($row['passing_year']) ?>
                  </p>
                  <span class="status-badge <?= $statusClass ?>"><?= htmlspecialchars($row['status']) ?></span>
                </div>

                <div class="card-footer d-flex justify-content-around action-buttons">
                  <?php if ($row['status'] === 'pending'): ?>
                    <button class="btn btn-sm btn-success approve-btn" title="Approve"><i class="fas fa-check"></i></button>
                    <button class="btn btn-sm btn-danger reject-btn" title="Deny"><i class="fas fa-times"></i></button>
                  <?php endif; ?>

                  <a href="view.php?type=alumni&id=<?= $id ?>" class="btn btn-sm btn-info" title="View"><i
                      class="fas fa-eye"></i></a>
                  <a href="edit.php?type=alumni&id=<?= $id ?>" class="btn btn-sm btn-warning" title="Edit"><i
                      class="fas fa-edit"></i></a>
                  <a href="delete.php?type=alumni&id=<?= $id ?>" onclick="return confirm('Delete this alumni?');"
                    class="btn btn-sm btn-danger" title="Delete"><i class="fas fa-trash"></i></a>
                </div>
              </div>
            </div>
            <?php
          endwhile;
        else:
          echo "<div class='text-center text-muted'>No alumni found.</div>";
        endif;
        ?>
      </div>
    </div>
  </div>

  <!-- Student Directory -->
  <div id="students" class="page">
    <div class="alumni-wrapper">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="text-primary fw-bold"><i class="fas fa-users"></i> Students Directory</h4>
        <input type="text" id="studentSearch" class="form-control shadow-sm w-50" placeholder="🔍 Search Students...">
      </div>

      <div class="row g-4" id="studentContainer">
        <?php
        $res = mysqli_query($con, "SELECT id, fullname, rollno, course, passing_year, status, photo FROM students ORDER BY created_at DESC");
        if ($res && mysqli_num_rows($res) > 0) {
          while ($r = mysqli_fetch_assoc($res)) {
            // Determine status class more robustly
            $status = strtolower($r['status'] ?? '');
            if ($status === 'pending') {
              $statusClass = "badge bg-warning text-dark animate__animated animate__pulse animate__infinite";
            } elseif ($status === 'approved' || $status === 'active') {
              $statusClass = "badge bg-success";
            } elseif ($status === 'denied' || $status === 'inactive') {
              $statusClass = "badge bg-danger";
            } else {
              $statusClass = "badge bg-secondary text-white";
            }

            // Photo path (fallback)
            $photoUrl = !empty($r['photo']) ? "../uploads/" . $r['photo'] : "../assets/images/default.png";
            $photoEsc = htmlspecialchars($photoUrl, ENT_QUOTES, 'UTF-8');

            // Escape other outputs
            $fullnameEsc = htmlspecialchars($r['fullname'] ?? '', ENT_QUOTES, 'UTF-8');
            $rollnoEsc = htmlspecialchars($r['rollno'] ?? '', ENT_QUOTES, 'UTF-8');
            $courseEsc = htmlspecialchars($r['course'] ?? '', ENT_QUOTES, 'UTF-8');
            $passingEsc = htmlspecialchars($r['passing_year'] ?? '', ENT_QUOTES, 'UTF-8');
            $statusEsc = htmlspecialchars($r['status'] ?? '', ENT_QUOTES, 'UTF-8');
            $idEsc = (int) $r['id'];

            echo "
<div class='col-md-3'>
  <div class='card alumni-card h-100 shadow-lg border-0' data-id='{$idEsc}' data-type='students'>
    <img src='{$photoEsc}' class='card-img-top alumni-img' alt='Profile Photo'>
    <div class='card-body text-center'>
      <h5 class='fw-bold text-dark'>{$fullnameEsc}</h5>
      <p class='text-muted mb-1'>🎓 {$rollnoEsc} | {$courseEsc} ({$passingEsc})</p>
      <span class='status-badge {$statusClass}'>{$statusEsc}</span>
    </div>
    <div class='card-footer d-flex justify-content-around action-buttons'>
";
            // Pending => show approve/reject
            if ($status === 'pending') {
              echo "<button class='btn btn-sm btn-success approve-btn'><i class='fas fa-check'></i></button>
                    <button class='btn btn-sm btn-danger reject-btn'><i class='fas fa-times'></i></button>";
            }

            // Action links (use generic files + pass type param)
            echo "
      <a href='view.php?type=students&id={$idEsc}' class='btn btn-sm btn-info'><i class='fas fa-eye'></i></a>
      <a href='edit.php?type=students&id={$idEsc}' class='btn btn-sm btn-warning'><i class='fas fa-edit'></i></a>
      <a href='delete.php?type=students&id={$idEsc}' onclick=\"return confirm('Delete this student?');\" class='btn btn-sm btn-danger'><i class='fas fa-trash'></i></a>
    </div>
  </div>
</div>
";
          }
        } else {
          echo "<div class='text-center text-muted'>No students found.</div>";
        }
        ?>
      </div>
    </div>
  </div>



  <!-- Staff block -->
  <div id="staff" class="page">
    <div class="alumni-wrapper">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="text-primary fw-bold"><i class="fas fa-chalkboard-teacher"></i> Staff / Faculty</h4>
        <input type="text" id="staffSearch" class="form-control shadow-sm w-50" placeholder="🔍 Search Staff...">
      </div>

      <div class="row g-4" id="staffContainer">
        <?php
        $res = mysqli_query($con, "SELECT id, fullname, employee_id, department, designation, photo, status FROM staff ORDER BY created_at DESC");
        if ($res && mysqli_num_rows($res) > 0) {
          while ($r = mysqli_fetch_assoc($res)) {
            $photo = !empty($r['photo']) ? "../uploads/{$r['photo']}" : "../assets/images/default.png";
            // Choose status badge class
            $statusClass = ($r['status'] ?? '') === 'active' ? "badge bg-success" : "badge bg-warning text-dark";
            // Ensure we send type 'staff' (or 'staffs' if your JS expects plural; we use 'staff')
            echo "<div class='col-md-3'>
                  <div class='card alumni-card h-100 shadow-lg border-0' data-id='{$r['id']}' data-type='staff'>
                    <img src='" . htmlspecialchars($photo) . "' class='card-img-top alumni-img' alt='Profile Photo'>
                    <div class='card-body text-center'>
                      <h5 class='fw-bold text-dark'>{$r['fullname']}</h5>
                      <p class='text-muted mb-1'>ID: {$r['employee_id']} | Dept: {$r['department']}</p>
                      <span class='status-badge {$statusClass}'>" . htmlspecialchars($r['status'] ?? 'staff') . "</span>
                    </div>
                    <div class='card-footer d-flex justify-content-around action-buttons'>
                      ";
            // If you want approve/reject for staff (based on status), show buttons:
            if (isset($r['status']) && $r['status'] !== 'active') {
              echo "<button class='btn btn-sm btn-success approve-btn'><i class='fas fa-check'></i></button>
                  <button class='btn btn-sm btn-danger reject-btn'><i class='fas fa-times'></i></button>";
            }
            // type param added to links so view/edit/delete know which table to use
            echo "
                      <a href='view.php?type=staff&id={$r['id']}' class='btn btn-sm btn-info'><i class='fas fa-eye'></i></a>
                      <a href='edit.php?type=staff&id={$r['id']}' class='btn btn-sm btn-warning'><i class='fas fa-edit'></i></a>
                      <a href='delete.php?type=staff&id={$r['id']}' onclick=\"return confirm('Delete this staff?');\" class='btn btn-sm btn-danger'><i class='fas fa-trash'></i></a>
                    </div>
                  </div>
                </div>";
          }
        } else {
          echo "<div class='text-center text-muted'>No staff found.</div>";
        }
        ?>
      </div>
    </div>
  </div>

  <!-- Admins block -->
  <div id="admins" class="page">
    <div class="alumni-wrapper">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="text-primary fw-bold"><i class="fas fa-user-shield"></i> Admins</h4>
        <input type="text" id="adminSearch" class="form-control shadow-sm w-50" placeholder="🔍 Search Admins...">
      </div>

      <div class="row g-4" id="adminContainer">
        <?php
        $res = mysqli_query($con, "SELECT id, fullname, username, email, photo, status FROM admins ORDER BY created_at DESC");
        if ($res && mysqli_num_rows($res) > 0) {
          while ($r = mysqli_fetch_assoc($res)) {
            $photo = !empty($r['photo']) ? "../uploads/{$r['photo']}" : "../assets/images/default.png";
            $statusClass = ($r['status'] ?? '') === 'active' ? "badge bg-success" : "badge bg-secondary";
            echo "<div class='col-md-3'>
                  <div class='card alumni-card h-100 shadow-lg border-0' data-id='{$r['id']}' data-type='admins'>
                    <img src='" . htmlspecialchars($photo) . "' class='card-img-top alumni-img' alt='Profile Photo'>
                    <div class='card-body text-center'>
                      <h5 class='fw-bold text-dark'>{$r['fullname']}</h5>
                      <p class='text-muted mb-1'>@{$r['username']} | {$r['email']}</p>
                      <span class='status-badge {$statusClass}'>" . htmlspecialchars($r['status'] ?? 'admin') . "</span>
                    </div>
                    <div class='card-footer d-flex justify-content-around action-buttons'>
                      ";
            if (isset($r['status']) && $r['status'] !== 'active') {
              echo "<button class='btn btn-sm btn-success approve-btn'><i class='fas fa-check'></i></button>
                  <button class='btn btn-sm btn-danger reject-btn'><i class='fas fa-times'></i></button>";
            }
            echo "
                      <a href='view.php?type=admins&id={$r['id']}' class='btn btn-sm btn-info'><i class='fas fa-eye'></i></a>
                      <a href='edit.php?type=admins&id={$r['id']}' class='btn btn-sm btn-warning'><i class='fas fa-edit'></i></a>
                      <a href='delete.php?type=admins&id={$r['id']}' onclick=\"return confirm('Delete this admin?');\" class='btn btn-sm btn-danger'><i class='fas fa-trash'></i></a>
                    </div>
                  </div>
                </div>";
          }
        } else {
          echo "<div class='text-center text-muted'>No admins found.</div>";
        }
        ?>
      </div>
    </div>
  </div>





  <!-- ===== FEEDBACK PAGE START ===== -->
  <div id="feedback" class="page">
    <div class="container mt-4">

      <!-- ADD FEEDBACK BUTTON -->
      <div class="text-end mb-3">
        <button class="btn btn-success" id="addFeedbackBtn">
          <i class="fas fa-plus"></i> Add Feedback
        </button>
      </div>

      <!-- ===== ADD / EDIT FEEDBACK FORM (Initially Hidden) ===== -->
      <div id="feedbackFormContainer" class="card shadow-lg border-0 p-4 mb-5 d-none"
        style="border-radius:15px; background:#f0f4f8;">
        <h3 class="text-center text-primary fw-bold mb-4">
          <i class="fas fa-comments"></i> Add / Edit Feedback
        </h3>

        <?php
        $editData = null;
        if (isset($_GET['edit'])) {
          $id = intval($_GET['edit']);
          $editResult = mysqli_query($con, "SELECT * FROM feedback WHERE id=$id");
          if ($editResult && mysqli_num_rows($editResult) > 0) {
            $editData = mysqli_fetch_assoc($editResult);
          }
        }
        ?>

        <form action="<?= $editData ? 'update_feedback.php' : 'save_feedback.php'; ?>" method="POST">
          <?php if ($editData): ?>
            <input type="hidden" name="id" value="<?= $editData['id']; ?>">
          <?php endif; ?>

          <div class="mb-3">
            <label class="form-label fw-bold">Name:</label>
            <input type="text" name="name" class="form-control shadow-sm" value="<?= $editData['name'] ?? ''; ?>"
              placeholder="Enter your name" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Email:</label>
            <input type="email" name="email" class="form-control shadow-sm" value="<?= $editData['email'] ?? ''; ?>"
              placeholder="Enter your email" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Subject:</label>
            <input type="text" name="subject" class="form-control shadow-sm" value="<?= $editData['subject'] ?? ''; ?>"
              placeholder="Enter subject" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Message:</label>
            <textarea rows="4" name="message" class="form-control shadow-sm" placeholder="Write your feedback..."
              required><?= $editData['message'] ?? ''; ?></textarea>
          </div>

          <div class="text-center">
            <button type="submit" class="btn <?= $editData ? 'btn-primary' : 'btn-success'; ?> px-4">
              <i class="fas fa-paper-plane"></i> <?= $editData ? 'Update' : 'Submit'; ?>
            </button>
            <?php if ($editData): ?>
              <a href="dashboard.php#feedback" class="btn btn-secondary px-4 ms-2">Cancel</a>
            <?php endif; ?>
            <button type="button" class="btn btn-secondary px-4 ms-2" id="cancelFeedback">Cancel</button>
          </div>
        </form>
      </div>

      <!-- ===== FEEDBACK LIST ===== -->
      <div class="card shadow-lg border-0 p-4">
        <h4 class="fw-bold text-dark mb-3">
          <i class="fas fa-list"></i> Submitted Feedback
        </h4>

        <div class="table-responsive">
          <table class="table table-hover">
            <thead class="table-dark">
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $result = mysqli_query($con, "SELECT * FROM feedback ORDER BY id DESC");
              if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                  echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['subject']}</td>
                        <td>{$row['message']}</td>
                        <td>
                          <a href='dashboard.php?edit={$row['id']}#feedback' class='btn btn-sm btn-primary me-1'>
                            <i class='fas fa-edit'></i>
                          </a>
                          <a href='delete_feedback.php?id={$row['id']}' onclick=\"return confirm('Are you sure you want to delete this feedback?');\" class='btn btn-sm btn-danger'>
                            <i class='fas fa-trash'></i>
                          </a>
                        </td>
                      </tr>";
                }
              } else {
                echo "<tr><td colspan='6' class='text-muted text-center'>No feedback submitted yet.</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
  <!-- ===== FEEDBACK PAGE END ===== -->

  <!-- JS LINK -->
  <script src="../assets/AdminDashboard/js/Dashboard.js"></script>




  <!-- ===== NEWS PAGE START ===== -->
  <div id="news" class="page">
    <div class="container mt-4">

      <!-- ADD NEWS BUTTON -->
      <div class="text-end mb-3">
        <button class="btn btn-success" id="myButton">
          <i class="fas fa-plus"></i> Add News
        </button>
      </div>

      <!-- ===== ADD / EDIT NEWS FORM (Initially Hidden) ===== -->
      <div id="newsFormContainer" class="card shadow-lg border-0 p-4 mb-5 d-none"
        style="border-radius:15px; background:#f0f4f8;">
        <h3 class="text-center text-primary fw-bold mb-4">
          <i class="fas fa-newspaper"></i> Add / Edit News
        </h3>

        <?php
        $editData = null;
        if (isset($_GET['edit'])) {
          $id = intval($_GET['edit']);
          $editResult = mysqli_query($con, "SELECT * FROM news WHERE id=$id");
          if ($editResult && mysqli_num_rows($editResult) > 0) {
            $editData = mysqli_fetch_assoc($editResult);
          }
        }
        ?>

        <form action="<?= $editData ? 'update_news.php' : 'save_news.php'; ?>" method="POST"
          enctype="multipart/form-data">
          <?php if ($editData): ?>
            <input type="hidden" name="id" value="<?= $editData['id']; ?>">
          <?php endif; ?>

          <!-- TITLE -->
          <div class="mb-3">
            <label class="form-label fw-bold">Title:</label>
            <input type="text" name="title" class="form-control shadow-sm" value="<?= $editData['title'] ?? ''; ?>"
              placeholder="Enter news title" required>
          </div>

          <!-- CATEGORY -->
          <div class="mb-3">
            <label class="form-label fw-bold">Category:</label>
            <input type="text" name="category" class="form-control shadow-sm"
              value="<?= $editData['category'] ?? ''; ?>" placeholder="Enter category" required>
          </div>

          <!-- CONTENT -->
          <div class="mb-3">
            <label class="form-label fw-bold">Content:</label>
            <textarea rows="5" name="content" class="form-control shadow-sm" placeholder="Write news content..."
              required><?= $editData['content'] ?? ''; ?></textarea>
          </div>

          <!-- IMAGE -->
          <div class="mb-3">
            <label class="form-label fw-bold">Image:</label>
            <input type="file" name="image" class="form-control shadow-sm">
            <?php if ($editData && $editData['image']): ?>
              <img src="<?= $editData['image']; ?>" width="150" class="mt-2 rounded">
            <?php endif; ?>
          </div>

          <!-- SUBMIT BUTTON -->
          <div class="text-center">
            <button type="submit" class="btn <?= $editData ? 'btn-primary' : 'btn-success'; ?> px-5">
              <i class="fas fa-paper-plane"></i> <?= $editData ? 'Update News' : 'Add News'; ?>
            </button>
            <button type="button" class="btn btn-secondary px-4 ms-2" id="cancelForm">Cancel</button>
          </div>
        </form>
      </div>

      <!-- ===== NEWS BLOG STYLE SECTION ===== -->
      <div class="text-center mb-5">
        <h6 class="text-warning fw-bold">THE BLOG</h6>
        <h2 class="fw-bold">LATEST NEWS</h2>
        <hr style="width:80px; border:2px solid #f1c40f; margin:auto;">
      </div>

      <div class="row g-4">
        <?php
        $result = mysqli_query($con, "SELECT * FROM news ORDER BY id DESC");
        if ($result && mysqli_num_rows($result) > 0):
          while ($row = mysqli_fetch_assoc($result)):
            ?>
            <div class="col-md-6 col-lg-4">
              <div class="card border-0 shadow-sm h-100">
                <!-- IMAGE -->
                <?php if ($row['image']): ?>
                  <img src="<?= $row['image']; ?>" class="card-img-top" style="height:220px; object-fit:cover;">
                <?php endif; ?>

                <!-- CARD BODY -->
                <div class="card-body d-flex flex-column">
                  <h5 class="card-title fw-bold text-uppercase"><?= $row['title']; ?></h5>
                  <p class="text-muted mb-1"><small><?= date('d M Y', strtotime($row['created_at'])); ?> /
                      <?= $row['category']; ?></small></p>
                  <p class="card-text"><?= substr($row['content'], 0, 100); ?>...</p>

                  <!-- ACTION BUTTONS -->
                  <div class="mt-auto d-flex justify-content-between align-items-center">
                    <a href="#" class="fw-bold text-dark" data-bs-toggle="modal"
                      data-bs-target="#newsModal<?= $row['id']; ?>">READ MORE</a>
                    <div>
                      <a href="dashboard.php?edit=<?= $row['id']; ?>#news" class="btn btn-sm btn-primary"><i
                          class="fas fa-edit"></i></a>
                      <a href="delete_news.php?id=<?= $row['id']; ?>" onclick="return confirm('Delete this news?');"
                        class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- ===== NEWS MODAL ===== -->
            <div class="modal fade" id="newsModal<?= $row['id']; ?>" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title fw-bold"><?= $row['title']; ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <?php if ($row['image']): ?>
                      <img src="<?= $row['image']; ?>" class="img-fluid rounded mb-3">
                    <?php endif; ?>
                    <p><strong>Category:</strong> <?= $row['category']; ?></p>
                    <p><strong>Published:</strong> <?= date('d M Y', strtotime($row['created_at'])); ?></p>
                    <p><?= nl2br($row['content']); ?></p>
                  </div>
                </div>
              </div>
            </div>
          <?php endwhile; else: ?>
          <div class="col-12 text-center text-muted">
            <p>No news added yet. Start by adding news above!</p>
          </div>
        <?php endif; ?>
      </div>

    </div>
  </div>
  <!-- ===== NEWS PAGE END ===== -->


  <!-- ===== FRIENDS / CONNECTIONS START ===== -->
  <div id="friends" class="page">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="mb-0">Friends Circles — Connect & Search</h3>
      <div>
        <button class="btn btn-outline-primary" id="openNewCircle">Create New Circle</button>
        <button class="btn btn-primary" id="openNewProfile">Add Profile</button>
      </div>
    </div>

    <?php if (!empty($flash)): ?>
      <div class="alert alert-info"><?= htmlspecialchars($flash) ?></div>
    <?php endif; ?>

    <div class="row g-3">
      <!-- LEFT column: forms, circles, incoming requests -->
      <div class="col-lg-5">
        <!-- create circle form (hidden) -->
        <div id="friendsFormWrap" class="card mb-3 p-3" style="display:none;">
          <h5 id="friendsFormTitle">Create Circle</h5>
          <form method="post" action="">
            <input type="hidden" name="form_type" value="circle">
            <div class="mb-2"><label class="form-label">Circle Name</label>
              <input name="circle_name" class="form-control" required>
            </div>
            <div class="mb-2"><label class="form-label">Description</label>
              <textarea name="description" class="form-control"></textarea>
            </div>
            <div class="mb-2"><label class="form-label">Members (comma-separated)</label>
              <textarea name="members" class="form-control"></textarea>
            </div>
            <div class="d-flex gap-2">
              <button class="btn btn-success">Save Circle</button>
              <button type="button" class="btn btn-secondary" id="cancelFriendsForm">Cancel</button>
            </div>
          </form>
        </div>

        <!-- profile form (hidden) -->
        <div id="profileFormWrap" class="card mb-3 p-3" style="display:none;">
          <h5 id="profileFormTitle"><?= (!empty($edit_profile) ? 'Edit Profile' : 'Add Profile') ?></h5>
          <form method="post" action="" enctype="multipart/form-data">
            <input type="hidden" name="form_type" value="profile">
            <input type="hidden" name="id" value="<?= (int) ($edit_profile['id'] ?? 0) ?>">
            <div class="mb-2"><label class="form-label">Full name</label>
              <input name="fullname" class="form-control" required
                value="<?= htmlspecialchars($edit_profile['fullname'] ?? '') ?>">
            </div>
            <div class="mb-2"><label class="form-label">Email</label>
              <input name="email" type="email" class="form-control" required
                value="<?= htmlspecialchars($edit_profile['email'] ?? '') ?>">
            </div>
            <div class="mb-2 row">
              <div class="col-6"><label class="form-label">Phone</label><input name="phone" class="form-control"
                  value="<?= htmlspecialchars($edit_profile['phone'] ?? '') ?>"></div>
              <div class="col-6"><label class="form-label">Country</label><input name="country" class="form-control"
                  value="<?= htmlspecialchars($edit_profile['country'] ?? '') ?>"></div>
            </div>
            <div class="mb-2 row">
              <div class="col-6"><label class="form-label">Job title</label><input name="job_title" class="form-control"
                  value="<?= htmlspecialchars($edit_profile['job_title'] ?? '') ?>"></div>
              <div class="col-6"><label class="form-label">Company</label><input name="company" class="form-control"
                  value="<?= htmlspecialchars($edit_profile['company'] ?? '') ?>"></div>
            </div>
            <div class="mb-2 row">
              <div class="col-6"><label class="form-label">Salary</label><input name="salary" class="form-control"
                  value="<?= htmlspecialchars($edit_profile['salary'] ?? '') ?>"></div>
              <div class="col-6"><label class="form-label">Circle</label>
                <select name="circle_id" class="form-select">
                  <option value="">— none —</option>
                  <?php foreach ($circles as $c): ?>
                    <option value="<?= (int) $c['id'] ?>" <?= (!empty($edit_profile['circle_id']) && $edit_profile['circle_id'] == (int) $c['id']) ? 'selected' : '' ?>>
                      <?= htmlspecialchars($c['circle_name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="mb-2"><label class="form-label">Location</label><input name="location" class="form-control"
                value="<?= htmlspecialchars($edit_profile['location'] ?? '') ?>"></div>
            <div class="mb-2"><label class="form-label">Bio</label><textarea name="bio" class="form-control"
                rows="3"><?= htmlspecialchars($edit_profile['bio'] ?? '') ?></textarea></div>
            <div class="mb-2"><label class="form-label">Photo</label><input type="file" name="photo" accept="image/*"
                class="form-control"></div>
            <div class="d-flex gap-2">
              <button class="btn btn-success"><?= (!empty($edit_profile) ? 'Update' : 'Save') ?></button>
              <button type="button" id="cancelProfileForm" class="btn btn-secondary">Cancel</button>
            </div>
          </form>
        </div>

        <!-- Circles list -->
        <div class="card p-3 mb-3">
          <h6 class="mb-2">Circles</h6>
          <div class="list-group" style="max-height:220px; overflow:auto;">
            <?php if (!empty($circles)):
              foreach ($circles as $c): ?>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                  <div><strong><?= htmlspecialchars($c['circle_name']) ?></strong><br><small
                      class="small-muted"><?= htmlspecialchars($c['description']) ?></small></div>
                  <div><a href="?delete_circle=<?= (int) $c['id'] ?>" class="btn btn-sm btn-outline-danger"
                      onclick="return confirm('Delete circle?')">Delete</a></div>
                </div>
              <?php endforeach; else: ?>
              <div class="text-muted p-2">No circles yet.</div>
            <?php endif; ?>
          </div>
        </div>

        <!-- Incoming requests -->
        <div class="card p-3 mt-3">
          <h6 class="mb-2">Incoming Requests</h6>
          <?php if (!empty($incoming_requests)):
            foreach ($incoming_requests as $req): ?>
              <div class="d-flex align-items-center gap-2 mb-2">
                <div style="width:44px;height:44px;flex:0 0 44px;">
                  <?php if (!empty($req['photo']) && is_file(__DIR__ . '/uploads/' . $req['photo'])): ?>
                    <img src="<?= 'uploads/' . htmlspecialchars($req['photo']) ?>"
                      style="width:44px;height:44px;object-fit:cover;border-radius:6px;">
                  <?php else: ?>
                    <div style="width:44px;height:44px;background:#f0f0f0;border-radius:6px;"></div>
                  <?php endif; ?>
                </div>
                <div style="flex:1;">
                  <div class="small-muted"><?= htmlspecialchars($req['from_name'] ?? 'Unknown') ?> <small
                      class="text-muted">(<?= htmlspecialchars($req['created_at']) ?>)</small></div>
                </div>

                <form method="post" style="display:inline">
                  <input type="hidden" name="form_type" value="respond_request">
                  <input type="hidden" name="id" value="<?= (int) $req['id'] ?>">
                  <input type="hidden" name="resp" value="accepted">
                  <button type="submit" class="btn btn-sm btn-success">Accept</button>
                </form>

                <form method="post" style="display:inline;margin-left:6px;">
                  <input type="hidden" name="form_type" value="respond_request">
                  <input type="hidden" name="id" value="<?= (int) $req['id'] ?>">
                  <input type="hidden" name="resp" value="declined">
                  <button type="submit" class="btn btn-sm btn-outline-danger">Decline</button>
                </form>
              </div>
            <?php endforeach; else: ?>
            <div class="text-muted small">No incoming requests.</div>
          <?php endif; ?>
        </div>

      </div><!-- end left col -->

      <!-- RIGHT column: search, profiles, friends, chat -->
      <div class="col-lg-7">
        <div class="card p-3 mb-3">
          <form method="get" class="row g-2 align-items-center">
            <div class="col-md-6"><input name="q" value="<?= htmlspecialchars($q ?? '') ?>" id="searchInput"
                class="form-control" placeholder="Search by name, company, job title or email"></div>
            <div class="col-md-3"><input name="country" value="<?= htmlspecialchars($country ?? '') ?>"
                id="filterCountry" class="form-control" placeholder="Filter by country"></div>
            <div class="col-md-3 d-flex gap-2">
              <select name="circle" id="filterCircle" class="form-select">
                <option value="">All circles</option>
                <?php foreach ($circles as $c): ?>
                  <option value="<?= (int) $c['id'] ?>" <?= (!empty($circle_filter) && $circle_filter == (int) $c['id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['circle_name']) ?></option>
                <?php endforeach; ?>
              </select>
              <button class="btn btn-primary" id="searchBtn">Search</button>
            </div>
          </form>
        </div>

        <div class="card p-3 mb-3 results-wrap" id="resultsWrap">
          <div id="resultsCount" class="mb-2 small-muted"><?= count($profiles ?? []) ?> result(s)</div>
          <div id="profilesList" class="row g-3">
            <?php if (!empty($profiles)):
              foreach ($profiles as $p): ?>
                <?php
                // relation lookup (small, safe)
                $relation_status = '';
                if (!empty($_SESSION['profile_id']) && $_SESSION['profile_id'] !== (int) $p['id']) {
                  $stmt = $conn->prepare("SELECT status FROM friend_requests WHERE (from_profile_id=? AND to_profile_id=?) OR (from_profile_id=? AND to_profile_id=?) LIMIT 1");
                  $me_ = (int) $_SESSION['profile_id'];
                  $pid = (int) $p['id'];
                  if ($stmt) {
                    $stmt->bind_param('iiii', $me_, $pid, $pid, $me_);
                    $stmt->execute();
                    $res_c = $stmt->get_result();
                    if ($rc = $res_c->fetch_assoc())
                      $relation_status = $rc['status'];
                    $stmt->close();
                  }
                }
                ?>
                <div class="col-md-6">
                  <div class="profile-card d-flex gap-2 p-2 align-items-center">
                    <div style="width:84px;height:84px;flex:0 0 84px;">
                      <?php if (!empty($p['photo']) && is_file(__DIR__ . '/uploads/' . $p['photo'])): ?>
                        <img src="<?= 'uploads/' . htmlspecialchars($p['photo']) ?>" alt="photo"
                          style="width:84px;height:84px;object-fit:cover;border-radius:8px;">
                      <?php else: ?>
                        <div
                          style="width:84px;height:84px;background:#f0f0f0;display:flex;align-items:center;justify-content:center;border-radius:8px;color:#888;">
                          NO IMG</div>
                      <?php endif; ?>
                    </div>

                    <div style="flex:1;">
                      <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                          <h6 class="mb-0"><?= htmlspecialchars($p['fullname']) ?></h6>
                          <div class="small-muted"><?= htmlspecialchars($p['job_title']) ?> —
                            <?= htmlspecialchars($p['company']) ?></div>
                        </div>
                        <div class="text-end small-muted">
                          <?= htmlspecialchars($p['country']) ?><br><?= htmlspecialchars($p['location']) ?></div>
                      </div>

                      <div class="mb-2 small-muted">Email: <a
                          href="mailto:<?= htmlspecialchars($p['email']) ?>"><?= htmlspecialchars($p['email']) ?></a> |
                        Phone: <?= htmlspecialchars($p['phone']) ?></div>
                      <div class="mb-2"><?= htmlspecialchars($p['bio']) ?></div>

                      <div class="d-flex justify-content-between align-items-center">
                        <div class="small-muted">Salary: <?= htmlspecialchars($p['salary'] ?: '—') ?></div>
                        <div>
                          <?php if (!empty($_SESSION['profile_id']) && $_SESSION['profile_id'] !== (int) $p['id']): ?>
                            <?php if ($relation_status === ''): ?>
                              <form method="post" style="display:inline">
                                <input type="hidden" name="form_type" value="send_request">
                                <input type="hidden" name="to" value="<?= (int) $p['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-success">Connect</button>
                              </form>
                            <?php else: ?>
                              <span
                                class="badge <?= $relation_status === 'accepted' ? 'bg-success' : 'bg-secondary' ?>"><?= strtoupper($relation_status) ?></span>
                              <?php if ($relation_status === 'accepted'): ?>
                                <a href="?chat_with=<?= (int) $p['id'] ?>" class="btn btn-sm btn-primary">Message</a>
                              <?php endif; ?>
                            <?php endif; ?>
                          <?php endif; ?>

                          <?php if (!empty($p['id']) && ($_SESSION['user_type'] ?? '') === 'admin'): ?>
                            <a href="?edit_profile=<?= (int) $p['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <a href="?delete_profile=<?= (int) $p['id'] ?>" class="btn btn-sm btn-outline-danger"
                              onclick="return confirm('Delete profile?')">Delete</a>
                          <?php endif; ?>
                        </div>
                      </div>
                    </div>

                  </div>
                </div>
              <?php endforeach; else: ?>
              <div class="text-muted p-3">No profiles found.</div>
            <?php endif; ?>
          </div>
        </div>

        <!-- Chat area (server-side) -->
        <?php if (!empty($chat_with) && !empty($chat_messages)): ?>
          <div class="card p-3 mb-3">
            <h6>Chat</h6>
            <div style="max-height:360px; overflow:auto; padding:8px;">
              <?php foreach ($chat_messages as $m): ?>
                <div class="<?= $m['sender_id'] == ($_SESSION['profile_id'] ?? 0) ? 'text-end' : 'text-start' ?>"
                  style="margin-bottom:8px;">
                  <div class="small-muted"><?= htmlspecialchars($m['sender_name']) ?></div>
                  <div
                    style="display:inline-block; padding:8px 12px; border-radius:10px; background: <?= $m['sender_id'] == ($_SESSION['profile_id'] ?? 0) ? '#d1ffd1' : '#f0f0f0' ?>">
                    <?= nl2br(htmlspecialchars($m['body'])) ?>
                  </div>
                  <div class="small-muted" style="font-size:0.75rem;"><?= htmlspecialchars($m['created_at']) ?></div>
                </div>
              <?php endforeach; ?>
            </div>

            <form method="post" class="mt-2">
              <input type="hidden" name="form_type" value="send_message">
              <input type="hidden" name="to" value="<?= (int) $chat_with ?>">
              <textarea name="body" rows="3" class="form-control" placeholder="Type message..." required></textarea>
              <div class="mt-2 text-end"><button class="btn btn-primary">Send</button></div>
            </form>
          </div>
        <?php endif; ?>

      </div><!-- end right col -->
    </div>
  </div>

  <!-- ===== FRIENDS / CONNECTIONS END ===== -->

  <!-- ===== PROFILE SETTINGS START ===== -->
   <!-- ===== PROFILE SETTINGS START ===== -->
<div id="profile" class="page" aria-labelledby="profileHeading" role="region">
  <div class="profile-card pro-card-elevate">
    <div class="pro-header">
      <div class="pro-title">
        <h2 id="profileHeading"><i class="fas fa-user-cog"></i> Profile Settings</h2>
        <p class="pro-sub">Update your public profile information. Changes save to your account.</p>
      </div>
    </div>

    <form id="profileForm" action="update_profile.php" method="POST" enctype="multipart/form-data" class="profile-form" novalidate>
      <div class="pro-grid">

        <!-- Avatar column -->
        <div class="pro-avatar-col">
          <div class="avatar-wrap">
            <img id="avatarPreview" src="<?php echo htmlspecialchars($_SESSION['photo'] ?? '../assets/images/default.png'); ?>"
                 alt="Profile photo preview" class="profile-photo preview-img">
            <label for="profilePicInput" class="avatar-upload" title="Upload new profile picture">
              <i class="fas fa-camera"></i> Change
            </label>
            <input id="profilePicInput" type="file" name="profile_pic" accept="image/*" class="visually-hidden">
            <small class="muted">JPG/PNG up to 2MB • Recommended 400×400px</small>
          </div>
        </div>

        <!-- Fields column -->
        <div class="pro-fields-col">
          <div class="form-group">
            <label for="fullName"><i class="fas fa-user"></i> Full Name</label>
            <input id="fullName" name="full_name" type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['name'] ?? ''); ?>" required>
          </div>

          <div class="form-group">
            <label for="emailField"><i class="fas fa-envelope"></i> Email</label>
            <input id="emailField" name="email" type="email" class="form-control" value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>" required>
          </div>

          <div class="form-row">
            <div class="form-group half">
              <label for="phoneField"><i class="fas fa-phone"></i> Phone</label>
              <input id="phoneField" name="phone" type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['phone'] ?? ''); ?>">
            </div>

            <div class="form-group half">
              <label for="locationField"><i class="fas fa-map-marker-alt"></i> Location</label>
              <input id="locationField" name="location" type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['location'] ?? ''); ?>">
            </div>
          </div>

          <div class="form-group">
            <label for="bioField"><i class="fas fa-info-circle"></i> Short Bio</label>
            <textarea id="bioField" name="bio" rows="3" class="form-control" placeholder="A short line about you..."><?php echo htmlspecialchars($_SESSION['bio'] ?? ''); ?></textarea>
            <div class="char-count" id="bioCount">0/250</div>
          </div>

          <div class="form-actions">
            <button type="submit" name="update_profile" class="btn-update">
              <i class="fas fa-save"></i> Save Changes
            </button>
            <a href="dashboard.php" class="btn-cancel">Cancel</a>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
<!-- ===== PROFILE SETTINGS END ===== -->

  <!-- ===== PROFILE SETTINGS END ===== -->

 














  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>

</body >
</html >











  < !--Link JS at bottom-- >
      <script src="../assets/AdminDashboard/js/gallery.js"></script>




  <!-- Scripts Load at the End -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="../assets/AdminDashboard/js/Dashboard.js"></script>
  <script src="assets/AdminDashboard/js/Dashboard.js"></script>
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>




  <script>
      function showPage(pageId, event) {
        // सारे pages hide करो
        document.querySelectorAll(".page").forEach(p => p.classList.remove("active"));

      // selected page show करो
      document.getElementById(pageId).classList.add("active");

      // sidebar active state update करो
      document.querySelectorAll(".nav-link").forEach(l => l.classList.remove("active"));
      event.target.closest("a").classList.add("active");
    }


    document.addEventListener("DOMContentLoaded", () => {
      const toggleBtn = document.getElementById("myButton"); // correct id
      const formContainer = document.getElementById("newsFormContainer");
      const cancelBtn = document.getElementById("cancelForm");

      if (toggleBtn && formContainer) {
        toggleBtn.addEventListener("click", () => {
          formContainer.classList.toggle("d-none");
          window.scrollTo({ top: 0, behavior: 'smooth' });
          toggleBtn.disabled = true; // optional, button disable while form open
        });
      }

      if (cancelBtn && formContainer) {
        cancelBtn.addEventListener("click", () => {
          formContainer.classList.add("d-none");
          toggleBtn.disabled = false; // enable button again
        });
      }
    });





    // Dashboard.js
    document.addEventListener("DOMContentLoaded", () => {
      // --- Feedback Form Toggle ---
      const addFeedbackBtn = document.getElementById("addFeedbackBtn");
      const feedbackForm = document.getElementById("feedbackFormContainer");
      const cancelFeedback = document.getElementById("cancelFeedback");

      if (addFeedbackBtn && feedbackForm) {
        addFeedbackBtn.addEventListener("click", () => {
          feedbackForm.classList.remove("d-none");
          addFeedbackBtn.disabled = true; // optional
          feedbackForm.scrollIntoView({ behavior: 'smooth' });
        });
      }

      if (cancelFeedback && feedbackForm) {
        cancelFeedback.addEventListener("click", () => {
          feedbackForm.classList.add("d-none");
          addFeedbackBtn.disabled = false; // enable button again
        });
      }

      // --- Existing News Form Toggle (optional) ---
      const addNewsBtn = document.getElementById("myButton");
      const newsForm = document.getElementById("newsFormContainer");
      const cancelNews = document.getElementById("cancelForm");

      if (addNewsBtn && newsForm) {
        addNewsBtn.addEventListener("click", () => {
          newsForm.classList.remove("d-none");
          addNewsBtn.disabled = true;
          newsForm.scrollIntoView({ behavior: "smooth" });
        });
      }

      if (cancelNews && newsForm) {
        cancelNews.addEventListener("click", () => {
          newsForm.classList.add("d-none");
          addNewsBtn.disabled = false;
        });
      }
    });


  </script>


  





</body>

</html>



<?php
mysqli_close($con);
?>