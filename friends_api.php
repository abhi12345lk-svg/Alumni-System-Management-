<?php
// friends_api.php
// API endpoints for Friends Circles & Profiles
// Place next to db_connect.php (or update require path)

if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db_connect.php'; // expects $conn (mysqli)

function json_resp($data, $code = 200) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code($code);
    echo json_encode($data);
    exit;
}

$action = $_REQUEST['action'] ?? '';

// ---------- helper: run safe query & return rows ----------
function fetch_rows($conn, $sql, $types = '', $params = []) {
    if ($types === '') {
        $res = $conn->query($sql);
        $out = [];
        while ($r = $res->fetch_assoc()) $out[] = $r;
        return $out;
    }
    $stmt = $conn->prepare($sql);
    if ($stmt === false) return [];
    $refs = [];
    $refs[] = & $types;
    for ($i = 0; $i < count($params); $i++) $refs[] = & $params[$i];
    call_user_func_array([$stmt, 'bind_param'], $refs);
    $stmt->execute();
    $res = $stmt->get_result();
    $out = [];
    while ($r = $res->fetch_assoc()) $out[] = $r;
    $stmt->close();
    return $out;
}

// ---------------- CIRCLES ----------------
if ($action === 'fetch_circles') {
    $sql = "SELECT id, circle_name FROM friends_circles ORDER BY circle_name ASC";
    $rows = fetch_rows($conn, $sql);
    json_resp(['success' => true, 'data' => $rows]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'save_circle') {
    $id = intval($_POST['id'] ?? 0);
    $circle_name = trim($_POST['circle_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $members_raw = trim($_POST['members'] ?? '');
    $created_by = $_SESSION['username'] ?? ($_POST['created_by'] ?? 'admin');

    if ($circle_name === '') json_resp(['success' => false, 'msg' => 'Circle name required'], 400);

    $members_arr = [];
    if ($members_raw !== '') {
        $parts = array_map('trim', explode(',', $members_raw));
        $members_arr = array_values(array_filter($parts, function($v){ return $v !== ''; }));
    }
    $members_json = json_encode($members_arr, JSON_UNESCAPED_UNICODE);

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE friends_circles SET circle_name = ?, description = ?, members = ?, created_by = ? WHERE id = ?");
        $stmt->bind_param('ssssi', $circle_name, $description, $members_json, $created_by, $id);
        $ok = $stmt->execute();
        $stmt->close();
        json_resp(['success' => (bool)$ok]);
    } else {
        $stmt = $conn->prepare("INSERT INTO friends_circles (circle_name, description, members, created_by) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssss', $circle_name, $description, $members_json, $created_by);
        $ok = $stmt->execute();
        $newId = $stmt->insert_id;
        $stmt->close();
        json_resp(['success' => (bool)$ok, 'id' => $newId]);
    }
}

if ($action === 'delete_circle') {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) json_resp(['success' => false, 'msg' => 'Invalid id'], 400);
    $stmt = $conn->prepare("DELETE FROM friends_circles WHERE id = ?");
    $stmt->bind_param('i', $id);
    $ok = $stmt->execute();
    $stmt->close();
    json_resp(['success' => (bool)$ok]);
}

// ---------------- PROFILES ----------------
if ($action === 'fetch_profiles') {
    $q = trim($_GET['q'] ?? '');
    $country = trim($_GET['country'] ?? '');
    $circle = intval($_GET['circle'] ?? 0);
    $single = intval($_GET['_single'] ?? 0);

    $sql = "SELECT p.*, c.circle_name FROM friends_profiles p LEFT JOIN friends_circles c ON p.circle_id = c.id";
    $where = [];
    $types = '';
    $params = [];

    if ($single > 0) {
        $where[] = 'p.id = ?'; $types .= 'i'; $params[] = $single;
    } else {
        if ($q !== '') {
            $where[] = "(p.fullname LIKE ? OR p.email LIKE ? OR p.job_title LIKE ? OR p.company LIKE ?)";
            $like = "%{$q}%";
            $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
            $types .= 'ssss';
        }
        if ($country !== '') { $where[] = 'p.country = ?'; $types .= 's'; $params[] = $country; }
        if ($circle > 0) { $where[] = 'p.circle_id = ?'; $types .= 'i'; $params[] = $circle; }
    }

    if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
    $sql .= ' ORDER BY p.created_at DESC LIMIT 500';

    $rows = fetch_rows($conn, $sql, $types, $params);
    json_resp(['success' => true, 'data' => $rows]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'save_profile') {
    $id = intval($_POST['id'] ?? 0);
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

    if ($fullname === '' || $email === '') json_resp(['success' => false, 'msg' => 'Name and email are required'], 400);

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE friends_profiles SET fullname=?, email=?, phone=?, country=?, location=?, job_title=?, company=?, salary=?, bio=?, circle_id=? WHERE id=?");
        $stmt->bind_param('ssssssssiii', $fullname, $email, $phone, $country, $location, $job_title, $company, $salary, $bio, $circle_id, $id);
        $ok = $stmt->execute();
        $stmt->close();
        json_resp(['success' => (bool)$ok]);
    } else {
        $stmt = $conn->prepare("INSERT INTO friends_profiles (fullname,email,phone,country,location,job_title,company,salary,bio,circle_id) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('sssssssss i', $fullname, $email, $phone, $country, $location, $job_title, $company, $salary, $bio, $circle_id);
        // Some PHP versions might not accept space in types; replace with correct:
        $stmt->close();
        $stmt = $conn->prepare("INSERT INTO friends_profiles (fullname,email,phone,country,location,job_title,company,salary,bio,circle_id) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('sssssssssi', $fullname, $email, $phone, $country, $location, $job_title, $company, $salary, $bio, $circle_id);
        $ok = $stmt->execute();
        $newId = $stmt->insert_id;
        $stmt->close();
        json_resp(['success' => (bool)$ok, 'id' => $newId]);
    }
}

if ($action === 'delete_profile') {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) json_resp(['success' => false, 'msg' => 'Invalid id'], 400);
    $stmt = $conn->prepare("DELETE FROM friends_profiles WHERE id = ?");
    $stmt->bind_param('i', $id);
    $ok = $stmt->execute();
    $stmt->close();
    json_resp(['success' => (bool)$ok]);
}

// If action not recognized:
json_resp(['success' => false, 'msg' => 'No valid action provided'], 400);
