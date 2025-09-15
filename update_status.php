<?php
// update_status.php - secure, flexible version
header('Content-Type: application/json; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB connection (adjust if needed)
$con = mysqli_connect("localhost", "root", "seedit", "student", 3309);
if (!$con) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "DB connection failed"]);
    exit;
}

// Read and sanitize inputs
$id     = isset($_POST['id']) ? intval($_POST['id']) : 0;
$action = isset($_POST['action']) ? trim($_POST['action']) : '';
$type   = isset($_POST['type']) ? trim(strtolower($_POST['type'])) : '';

// Basic validation
if ($id <= 0 || $action === '') {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid request parameters (id/action required)"]);
    mysqli_close($con);
    exit;
}

// Normalize type (accept singular or plural)
if ($type === '') {
    $type = 'alumni';
} elseif ($type === 'student') {
    $type = 'students';
} elseif ($type === 'admin') {
    $type = 'admins';
}

// Whitelist configuration for allowed tables and action -> status mapping
$allowed = [
    'alumni' => [
        'table' => 'alumni',
        'mapping' => ['approve' => 'approved', 'deny' => 'denied', 'activate' => 'approved', 'deactivate' => 'denied'],
        'status_col' => 'status'
    ],
    'students' => [
        'table' => 'students',
        'mapping' => ['approve' => 'approved', 'deny' => 'denied', 'activate' => 'approved', 'deactivate' => 'denied'],
        'status_col' => 'status'
    ],
    'staff' => [
        'table' => 'staff',
        'mapping' => ['approve' => 'active', 'deny' => 'inactive', 'activate' => 'active', 'deactivate' => 'inactive'],
        'status_col' => 'status'
    ],
    'admins' => [
        'table' => 'admins',
        'mapping' => ['approve' => 'active', 'deny' => 'inactive', 'activate' => 'active', 'deactivate' => 'inactive'],
        'status_col' => 'status'
    ],
];

// Validate type
if (!array_key_exists($type, $allowed)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid type"]);
    mysqli_close($con);
    exit;
}

$conf = $allowed[$type];

// Validate action for this type
if (!isset($conf['mapping'][$action])) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Invalid action for this type"]);
    mysqli_close($con);
    exit;
}

$newStatus = $conf['mapping'][$action];
$table = $conf['table'];
$statusCol = $conf['status_col'];

// Prepare and execute update (use prepared statement)
$sql = "UPDATE `{$table}` SET `{$statusCol}` = ? WHERE id = ? LIMIT 1";
$stmt = mysqli_prepare($con, $sql);
if (!$stmt) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "DB prepare failed: " . mysqli_error($con)]);
    mysqli_close($con);
    exit;
}

mysqli_stmt_bind_param($stmt, "si", $newStatus, $id);
$exec = mysqli_stmt_execute($stmt);

if ($exec) {
    $affected = mysqli_stmt_affected_rows($stmt);
    // If 0 rows affected, maybe id not exist or status already same
    if ($affected === 1) {
        echo json_encode(["success" => true, "status" => $newStatus, "message" => "Status updated"]);
    } else {
        // Try to fetch current status to be informative
        $q = "SELECT `{$statusCol}` as cur_status FROM `{$table}` WHERE id = ? LIMIT 1";
        $s2 = mysqli_prepare($con, $q);
        if ($s2) {
            mysqli_stmt_bind_param($s2, "i", $id);
            mysqli_stmt_execute($s2);
            $res = mysqli_stmt_get_result($s2);
            $row = $res ? mysqli_fetch_assoc($res) : null;
            mysqli_stmt_close($s2);
            if ($row && isset($row['cur_status'])) {
                echo json_encode(["success" => true, "status" => $row['cur_status'], "message" => "No change (status already '{$row['cur_status']}')"]);
            } else {
                echo json_encode(["success" => false, "message" => "No rows updated (maybe record not found)"]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "No rows updated"]);
        }
    }
} else {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Update failed: " . mysqli_stmt_error($stmt)]);
}

mysqli_stmt_close($stmt);
mysqli_close($con);
