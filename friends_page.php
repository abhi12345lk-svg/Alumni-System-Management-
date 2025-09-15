<?php


// ----------------- bootstrap debug (dev only) -----------------
ini_set('display_errors',1);
error_reporting(E_ALL);

// ----------------- includes -----------------
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db_connect.php'; // ensure this file sets $conn (mysqli)

// Small helper
function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES); }

// Messages
$flash = '';

// ----------------- Handle Circle POST -----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'circle') {
    $circle_name = trim($_POST['circle_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $members_raw = trim($_POST['members'] ?? '');
    $created_by = $_SESSION['username'] ?? 'admin';

    if ($circle_name === '') {
        $flash = 'Circle name is required.';
    } else {
        $members_arr = [];
        if ($members_raw !== '') {
            $parts = array_map('trim', explode(',', $members_raw));
            $members_arr = array_values(array_filter($parts, fn($v)=>$v !== ''));
        }
        $members_json = json_encode($members_arr, JSON_UNESCAPED_UNICODE);
        $stmt = $conn->prepare("INSERT INTO friends_circles (circle_name, description, members, created_by) VALUES (?,?,?,?)");
        $stmt->bind_param('ssss', $circle_name, $description, $members_json, $created_by);
        if ($stmt->execute()) {
            $stmt->close();
            // redirect to avoid re-submission
            header('Location: ' . $_SERVER['PHP_SELF'] . '?saved_circle=1');
            exit;
        } else {
            $flash = 'DB error while saving circle: ' . $stmt->error;
            $stmt->close();
        }
    }
}

// ----------------- Handle Profile POST -----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'profile') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $job_title = trim($_POST['job_title'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $salary = trim($_POST['salary'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $circle_id = intval($_POST['circle_id'] ?? 0);

    if ($fullname === '' || $email === '') {
        $flash = 'Name and email are required for profile.';
    } else {
        $stmt = $conn->prepare("INSERT INTO friends_profiles (fullname,email,phone,country,location,job_title,company,salary,bio,circle_id) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('sssssssssi', $fullname, $email, $phone, $country, $location, $job_title, $company, $salary, $bio, $circle_id);
        if ($stmt->execute()) {
            $stmt->close();
            header('Location: ' . $_SERVER['PHP_SELF'] . '?saved_profile=1');
            exit;
        } else {
            $flash = 'DB error while saving profile: ' . $stmt->error;
            $stmt->close();
        }
    }
}

// ----------------- Handle Delete actions (GET) -----------------
if (isset($_GET['delete_circle'])) {
    $id = intval($_GET['delete_circle']);
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM friends_circles WHERE id = ?");
        $stmt->bind_param('i',$id);
        $stmt->execute(); $stmt->close();
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}
if (isset($_GET['delete_profile'])) {
    $id = intval($_GET['delete_profile']);
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM friends_profiles WHERE id = ?");
        $stmt->bind_param('i',$id);
        $stmt->execute(); $stmt->close();
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

// ----------------- Fetch circles (for selects & list) -----------------
$circles = [];
$res = $conn->query("SELECT id, circle_name, description, members, created_by, created_at FROM friends_circles ORDER BY id DESC");
while ($r = $res->fetch_assoc()) $circles[] = $r;

// ----------------- Handle search/filter (GET) and fetch profiles -----------------
$q = trim($_GET['q'] ?? '');
$country = trim($_GET['country'] ?? '');
$circle_filter = intval($_GET['circle'] ?? 0);

$where = [];
$params = [];
$types = '';

if ($q !== '') {
    $where[] = "(p.fullname LIKE ? OR p.email LIKE ? OR p.job_title LIKE ? OR p.company LIKE ?)";
    $like = "%{$q}%";
    $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
    $types .= 'ssss';
}
if ($country !== '') { $where[] = "p.country = ?"; $params[] = $country; $types .= 's'; }
if ($circle_filter > 0) { $where[] = "p.circle_id = ?"; $params[] = $circle_filter; $types .= 'i'; }

$sql = "SELECT p.*, c.circle_name FROM friends_profiles p LEFT JOIN friends_circles c ON p.circle_id = c.id";
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY p.created_at DESC LIMIT 500';

$profiles = [];
if ($types === '') {
    $res = $conn->query($sql);
    while ($r = $res->fetch_assoc()) $profiles[] = $r;
} else {
    $stmt = $conn->prepare($sql);
    // bind params dynamically
    $refs = [];
    $refs[] = & $types;
    for ($i = 0; $i < count($params); $i++) $refs[] = & $params[$i];
    call_user_func_array([$stmt, 'bind_param'], $refs);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) $profiles[] = $r;
    $stmt->close();
}

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Friends Circles — Simple Server-side</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .profile-card{border-radius:8px;padding:12px;margin-bottom:12px;box-shadow:0 4px 12px rgba(0,0,0,0.04);}
    .small-muted{font-size:0.85rem;color:#666;}
  </style>
</head>
<body class="bg-light">
  <div class="container py-4">
    <?php if (!empty($_GET['saved_circle'])): ?>
      <div class="alert alert-success">Circle saved successfully.</div>
    <?php endif; ?>
    <?php if (!empty($_GET['saved_profile'])): ?>
      <div class="alert alert-success">Profile saved successfully.</div>
    <?php endif; ?>
    <?php if ($flash): ?>
      <div class="alert alert-danger"><?= h($flash) ?></div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="mb-0">Friends Circles — Server-side</h3>
    </div>

    <div class="row g-3">
      <div class="col-lg-5">
        <!-- Circle form -->
        <div class="card p-3 mb-3">
          <h5>Create Circle</h5>
          <form method="post" class="mt-2">
            <input type="hidden" name="form_type" value="circle">
            <div class="mb-2">
              <label class="form-label">Circle Name</label>
              <input name="circle_name" class="form-control" required>
            </div>
            <div class="mb-2">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control"></textarea>
            </div>
            <div class="mb-2">
              <label class="form-label">Members (comma-separated)</label>
              <textarea name="members" class="form-control" placeholder="a@example.com, b@example.com"></textarea>
            </div>
            <div>
              <button class="btn btn-success">Save Circle</button>
            </div>
          </form>
        </div>

        <!-- Profile form -->
        <div class="card p-3 mb-3">
          <h5>Add Profile</h5>
          <form method="post" class="mt-2">
            <input type="hidden" name="form_type" value="profile">
            <div class="mb-2">
              <label class="form-label">Full name</label>
              <input name="fullname" class="form-control" required>
            </div>
            <div class="mb-2">
              <label class="form-label">Email</label>
              <input name="email" type="email" class="form-control" required>
            </div>
            <div class="row g-2 mb-2">
              <div class="col-6">
                <label class="form-label">Phone</label>
                <input name="phone" class="form-control">
              </div>
              <div class="col-6">
                <label class="form-label">Country</label>
                <input name="country" class="form-control">
              </div>
            </div>
            <div class="row g-2 mb-2">
              <div class="col-6">
                <label class="form-label">Job title</label>
                <input name="job_title" class="form-control">
              </div>
              <div class="col-6">
                <label class="form-label">Company</label>
                <input name="company" class="form-control">
              </div>
            </div>
            <div class="row g-2 mb-2">
              <div class="col-6">
                <label class="form-label">Salary</label>
                <input name="salary" class="form-control">
              </div>
              <div class="col-6">
                <label class="form-label">Circle</label>
                <select name="circle_id" class="form-select">
                  <option value="">— none —</option>
                  <?php foreach($circles as $c): ?>
                    <option value="<?= (int)$c['id'] ?>"><?= h($c['circle_name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="mb-2">
              <label class="form-label">Location</label>
              <input name="location" class="form-control">
            </div>
            <div class="mb-2">
              <label class="form-label">Bio / Job description</label>
              <textarea name="bio" class="form-control" rows="3"></textarea>
            </div>
            <div>
              <button class="btn btn-success">Save Profile</button>
            </div>
          </form>
        </div>

        <!-- simple circles list + delete -->
        <div class="card p-3">
          <h6>Circles</h6>
          <div class="list-group mt-2">
            <?php foreach($circles as $c): ?>
              <div class="d-flex justify-content-between align-items-center list-group-item">
                <div>
                  <strong><?= h($c['circle_name']) ?></strong><br>
                  <small class="small-muted"><?= h($c['description']) ?></small>
                </div>
                <div>
                  <a href="?delete_circle=<?= (int)$c['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete circle?')">Delete</a>
                </div>
              </div>
            <?php endforeach; ?>
            <?php if (empty($circles)): ?>
              <div class="text-muted p-2">No circles yet.</div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Right: search + results -->
      <div class="col-lg-7">
        <div class="card p-3 mb-3">
          <form method="get" class="row g-2 align-items-center">
            <div class="col-md-6">
              <input name="q" value="<?= h($q) ?>" class="form-control" placeholder="Search by name, company, job, or email">
            </div>
            <div class="col-md-3">
              <input name="country" value="<?= h($country) ?>" class="form-control" placeholder="Filter by country">
            </div>
            <div class="col-md-3 d-flex gap-2">
              <select name="circle" class="form-select">
                <option value="">All circles</option>
                <?php foreach($circles as $c): ?>
                  <option value="<?= (int)$c['id'] ?>" <?= ($circle_filter && $circle_filter==(int)$c['id'])?'selected':'' ?>><?= h($c['circle_name']) ?></option>
                <?php endforeach; ?>
              </select>
              <button class="btn btn-primary">Search</button>
            </div>
          </form>
        </div>

        <div class="card p-3 mb-3">
          <div class="mb-2 small-muted"><?= count($profiles) ?> result(s)</div>
          <div class="row">
            <?php foreach($profiles as $p): ?>
              <div class="col-md-6">
                <div class="profile-card">
                  <div class="d-flex justify-content-between mb-2">
                    <div>
                      <h6 class="mb-0"><?= h($p['fullname']) ?></h6>
                      <div class="small-muted"><?= h($p['job_title']).' — '.h($p['company']) ?></div>
                    </div>
                    <div class="text-end small-muted">
                      <?= h($p['country']) ?><br><?= h($p['location']) ?>
                    </div>
                  </div>
                  <div class="mb-1 small-muted">Email: <a href="mailto:<?= h($p['email']) ?>"><?= h($p['email']) ?></a> | Phone: <?= h($p['phone']) ?></div>
                  <div class="mb-2"><?= h($p['bio']) ?></div>
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="small-muted">Salary: <?= h($p['salary'] ?: '—') ?></div>
                    <div>
                      <a href="?delete_profile=<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete profile?')">Delete</a>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
            <?php if (empty($profiles)): ?>
              <div class="text-muted p-3">No profiles found.</div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
