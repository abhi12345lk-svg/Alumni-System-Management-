<?php
// friends_logic.php
// Server-side logic (no-AJAX). Include at the top of dashboard.php (after session_start/auth).
// Requires db_connect.php in same dir which must set $conn (mysqli).

ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE)
    session_start();

// ensure db_connect.php sets $conn (mysqli)
require_once __DIR__ . '/db_connect.php';

$me = isset($_SESSION['profile_id']) ? intval($_SESSION['profile_id']) : 0;
$flash = '';

// helper
function h($s)
{
    return htmlspecialchars($s ?? '', ENT_QUOTES);
}

// ---------------- CIRCLE create (POST form_type=circle) ----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_type'] ?? '') === 'circle') {
    $circle_name = trim($_POST['circle_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $members_raw = trim($_POST['members'] ?? '');
    $created_by = $_SESSION['username'] ?? 'admin';
    if ($circle_name === '') {
        $flash = 'Circle name required.';
    } else {
        $members_arr = [];
        if ($members_raw !== '') {
            $parts = array_map('trim', explode(',', $members_raw));
            $members_arr = array_values(array_filter($parts, fn($v) => $v !== ''));
        }
        $members_json = json_encode($members_arr, JSON_UNESCAPED_UNICODE);
        $stmt = $conn->prepare("INSERT INTO friends_circles (circle_name, description, members, created_by) VALUES (?,?,?,?)");
        if ($stmt) {
            $stmt->bind_param('ssss', $circle_name, $description, $members_json, $created_by);
            if (!$stmt->execute())
                $flash = 'DB error saving circle: ' . $stmt->error;
            $stmt->close();
        } else {
            $flash = 'DB prepare error: ' . $conn->error;
        }
        if (!$flash) {
            header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
            exit;
        }
    }
}

// ------------- PROFILE create/update (with optional photo) ------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_type'] ?? '') === 'profile') {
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

    if ($fullname === '' || $email === '') {
        $flash = 'Name and email are required.';
    } else {
        // handle photo
        $photo_filename = null;
        if (!empty($_FILES['photo']) && ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
                $flash = 'Upload error.';
            } else {
                $info = @getimagesize($_FILES['photo']['tmp_name']);
                $allowed = ['image/jpeg', 'image/png', 'image/gif'];
                if ($info === false || !in_array($info['mime'], $allowed)) {
                    $flash = 'Only JPG/PNG/GIF allowed.';
                } elseif ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
                    $flash = 'Max 2MB.';
                } else {
                    $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
                    $safe = 'profile_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
                    $updir = __DIR__ . '/uploads';
                    if (!is_dir($updir))
                        mkdir($updir, 0755, true);
                    $target = $updir . '/' . $safe;
                    if (move_uploaded_file($_FILES['photo']['tmp_name'], $target))
                        $photo_filename = $safe;
                    else
                        $flash = 'Failed saving upload.';
                }
            }
        }

        if (!$flash) {
            if ($id > 0) {
                // update
                if ($photo_filename) {
                    $stmt = $conn->prepare("UPDATE friends_profiles SET fullname=?, email=?, phone=?, country=?, location=?, job_title=?, company=?, salary=?, bio=?, circle_id=?, photo=? WHERE id=?");
                    if ($stmt) {
                        $stmt->bind_param('ssssssssisii', $fullname, $email, $phone, $country, $location, $job_title, $company, $salary, $bio, $circle_id, $photo_filename, $id);
                        if (!$stmt->execute())
                            $flash = 'DB update error: ' . $stmt->error;
                        $stmt->close();
                    } else
                        $flash = 'DB prepare error: ' . $conn->error;
                } else {
                    $stmt = $conn->prepare("UPDATE friends_profiles SET fullname=?, email=?, phone=?, country=?, location=?, job_title=?, company=?, salary=?, bio=?, circle_id=? WHERE id=?");
                    if ($stmt) {
                        $stmt->bind_param('ssssssssii', $fullname, $email, $phone, $country, $location, $job_title, $company, $salary, $bio, $circle_id, $id);
                        if (!$stmt->execute())
                            $flash = 'DB update error: ' . $stmt->error;
                        $stmt->close();
                    } else
                        $flash = 'DB prepare error: ' . $conn->error;
                }
            } else {
                // insert
                $stmt = $conn->prepare("INSERT INTO friends_profiles (fullname,email,phone,country,location,job_title,company,salary,bio,circle_id,photo) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
                if ($stmt) {
                    $stmt->bind_param('sssssssssis', $fullname, $email, $phone, $country, $location, $job_title, $company, $salary, $bio, $circle_id, $photo_filename);
                    if (!$stmt->execute())
                        $flash = 'DB insert error: ' . $stmt->error;
                    $stmt->close();
                } else
                    $flash = 'DB prepare error: ' . $conn->error;
            }
            if (!$flash) {
                header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
                exit;
            }
        }
    }
}

// ----------------- Deletes (GET) -----------------
if (isset($_GET['delete_circle'])) {
    $id = intval($_GET['delete_circle']);
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM friends_circles WHERE id=?");
        if ($stmt) {
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
        }
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
        exit;
    }
}
if (isset($_GET['delete_profile'])) {
    $id = intval($_GET['delete_profile']);
    if ($id > 0) {
        // delete photo file
        $stmt = $conn->prepare("SELECT photo FROM friends_profiles WHERE id=?");
        if ($stmt) {
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res->fetch_assoc();
            $stmt->close();
            if (!empty($row['photo'])) {
                $f = __DIR__ . '/uploads/' . $row['photo'];
                if (is_file($f))
                    @unlink($f);
            }
        }
        $stmt = $conn->prepare("DELETE FROM friends_profiles WHERE id=?");
        if ($stmt) {
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
        }
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
        exit;
    }
}

// ----------------- Friend requests (POST forms) -----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_type'] ?? '') === 'send_request') {
    if (!$me)
        $flash = 'Login required.';
    else {
        $to = intval($_POST['to'] ?? 0);
        if ($to <= 0 || $to === $me)
            $flash = 'Invalid recipient.';
        else {
            $stmt = $conn->prepare("SELECT id,status FROM friend_requests WHERE (from_profile_id=? AND to_profile_id=?) OR (from_profile_id=? AND to_profile_id=?) LIMIT 1");
            if ($stmt) {
                $stmt->bind_param('iiii', $me, $to, $to, $me);
                $stmt->execute();
                $res = $stmt->get_result();
                if ($row = $res->fetch_assoc()) {
                    $flash = 'Request exists: ' . $row['status'];
                    $stmt->close();
                } else {
                    $stmt->close();
                    $stmt2 = $conn->prepare("INSERT INTO friend_requests (from_profile_id,to_profile_id) VALUES (?,?)");
                    if ($stmt2) {
                        $stmt2->bind_param('ii', $me, $to);
                        if (!$stmt2->execute())
                            $flash = 'DB error: ' . $stmt2->error;
                        $stmt2->close();
                    } else
                        $flash = 'DB prepare error: ' . $conn->error;
                }
            } else
                $flash = 'DB prepare error: ' . $conn->error;
        }
    }
    if (!$flash) {
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
        exit;
    }
}

// respond (accept/decline)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_type'] ?? '') === 'respond_request') {
    if (!$me)
        $flash = 'Login required.';
    else {
        $id = intval($_POST['id'] ?? 0);
        $resp = $_POST['resp'] ?? '';
        if (!in_array($resp, ['accepted', 'declined']))
            $flash = 'Invalid response.';
        else {
            $stmt = $conn->prepare("SELECT id FROM friend_requests WHERE id=? AND to_profile_id=? LIMIT 1");
            if ($stmt) {
                $stmt->bind_param('ii', $id, $me);
                $stmt->execute();
                $res = $stmt->get_result();
                if (!$res->fetch_assoc()) {
                    $flash = 'Request not found.';
                    $stmt->close();
                } else {
                    $stmt->close();
                    $stmt2 = $conn->prepare("UPDATE friend_requests SET status=? WHERE id=?");
                    if ($stmt2) {
                        $stmt2->bind_param('si', $resp, $id);
                        if (!$stmt2->execute())
                            $flash = 'DB error: ' . $stmt2->error;
                        $stmt2->close();
                    } else
                        $flash = 'DB prepare error: ' . $conn->error;
                }
            } else
                $flash = 'DB prepare error: ' . $conn->error;
        }
    }
    if (!$flash) {
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
        exit;
    }
}

// ----------------- Messaging (POST) -----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_type'] ?? '') === 'send_message') {
    if (!$me)
        $flash = 'Login required.';
    else {
        $to = intval($_POST['to'] ?? 0);
        $body = trim($_POST['body'] ?? '');
        if ($to <= 0 || $body === '')
            $flash = 'Invalid message.';
        else {
            $stmt = $conn->prepare("SELECT id FROM friend_requests WHERE ((from_profile_id=? AND to_profile_id=?) OR (from_profile_id=? AND to_profile_id=?)) AND status='accepted' LIMIT 1");
            if ($stmt) {
                $stmt->bind_param('iiii', $me, $to, $to, $me);
                $stmt->execute();
                $res = $stmt->get_result();
                if (!$res->fetch_assoc()) {
                    $flash = 'Not connected.';
                    $stmt->close();
                } else {
                    $stmt->close();
                    $stmt2 = $conn->prepare("INSERT INTO messages (sender_id,recipient_id,body) VALUES (?,?,?)");
                    if ($stmt2) {
                        $stmt2->bind_param('iis', $me, $to, $body);
                        if (!$stmt2->execute())
                            $flash = 'DB error: ' . $stmt2->error;
                        $stmt2->close();
                    } else
                        $flash = 'DB prepare error: ' . $conn->error;
                }
            } else
                $flash = 'DB prepare error: ' . $conn->error;
        }
    }
    if (!$flash) {
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?') . '?chat_with=' . $to);
        exit;
    }
}

// --------------- Fetch data for display ---------------
// circles
$circles = [];
$res = $conn->query("SELECT id,circle_name,description FROM friends_circles ORDER BY id DESC");
if ($res)
    while ($r = $res->fetch_assoc())
        $circles[] = $r;

// profiles
$profiles = [];
$res = $conn->query("SELECT p.*, c.circle_name FROM friends_profiles p LEFT JOIN friends_circles c ON p.circle_id = c.id ORDER BY p.created_at DESC LIMIT 500");
if ($res)
    while ($r = $res->fetch_assoc())
        $profiles[] = $r;

// incoming requests
$incoming_requests = [];
if ($me) {
    $stmt = $conn->prepare("SELECT fr.*, pf.fullname AS from_name, pf.photo FROM friend_requests fr JOIN friends_profiles pf ON fr.from_profile_id = pf.id WHERE fr.to_profile_id=? AND fr.status='pending' ORDER BY fr.created_at DESC");
    if ($stmt) {
        $stmt->bind_param('i', $me);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($r = $res->fetch_assoc())
            $incoming_requests[] = $r;
        $stmt->close();
    }
}

// friends accepted
$friends = [];
if ($me) {
    $stmt = $conn->prepare("SELECT p.* FROM friends_profiles p JOIN friend_requests fr ON ((fr.from_profile_id = p.id AND fr.to_profile_id = ?) OR (fr.to_profile_id = p.id AND fr.from_profile_id = ?)) WHERE fr.status='accepted' GROUP BY p.id ORDER BY p.fullname ASC");
    if ($stmt) {
        $stmt->bind_param('ii', $me, $me);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($r = $res->fetch_assoc())
            $friends[] = $r;
        $stmt->close();
    }
}

// chat fetch
$chat_with = intval($_GET['chat_with'] ?? 0);
$chat_messages = [];
if ($me && $chat_with > 0) {
    $stmt = $conn->prepare("SELECT id FROM friend_requests WHERE ((from_profile_id=? AND to_profile_id=?) OR (from_profile_id=? AND to_profile_id=?)) AND status='accepted' LIMIT 1");
    if ($stmt) {
        $stmt->bind_param('iiii', $me, $chat_with, $chat_with, $me);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->fetch_assoc()) {
            $stmt->close();
            $stmt2 = $conn->prepare("SELECT m.*, s.fullname AS sender_name FROM messages m JOIN friends_profiles s ON m.sender_id = s.id WHERE (sender_id=? AND recipient_id=?) OR (sender_id=? AND recipient_id=?) ORDER BY m.created_at ASC");
            if ($stmt2) {
                $stmt2->bind_param('iiii', $me, $chat_with, $chat_with, $me);
                $stmt2->execute();
                $res2 = $stmt2->get_result();
                while ($r = $res2->fetch_assoc())
                    $chat_messages[] = $r;
                $stmt2->close();
            }
        } else {
            $stmt->close();
        }
    }
}

// prefill edit profile
$edit_profile = null;
if (!empty($_GET['edit_profile'])) {
    $eid = intval($_GET['edit_profile']);
    $stmt = $conn->prepare("SELECT * FROM friends_profiles WHERE id=? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param('i', $eid);
        $stmt->execute();
        $res = $stmt->get_result();
        $edit_profile = $res->fetch_assoc();
        $stmt->close();
    }
}
