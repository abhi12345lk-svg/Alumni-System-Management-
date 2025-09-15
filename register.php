<?php
// register.php - corrected
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "⚠️ Please submit the form.";
    exit;
}

// DB config
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = 'seedit';
$dbName = 'student';
$dbPort = 3309;

$con = new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
if ($con->connect_error) {
    die("❌ Connection failed: " . $con->connect_error);
}

// Helper: sanitize input
function in($con, $key)
{
    return isset($_POST[$key]) ? $con->real_escape_string(trim($_POST[$key])) : null;
}

// Upload photo helper: returns filename or empty string
function uploadPhotoAndReturnFilename($fileField)
{
    if (empty($_FILES[$fileField]) || $_FILES[$fileField]['error'] === UPLOAD_ERR_NO_FILE)
        return '';
    if ($_FILES[$fileField]['error'] !== UPLOAD_ERR_OK)
        return '';

    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'];
    $fType = $_FILES[$fileField]['type'];
    if (!in_array($fType, $allowedTypes))
        return '';

    $uploadDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadDir))
        mkdir($uploadDir, 0755, true);

    $ext = pathinfo($_FILES[$fileField]['name'], PATHINFO_EXTENSION);
    $newName = uniqid('img_') . '.' . $ext;
    $target = $uploadDir . $newName;

    if (move_uploaded_file($_FILES[$fileField]['tmp_name'], $target)) {
        return $newName;
    }
    return '';
}

// Collect common fields
$registration_type = in($con, 'registration_type') ?: 'alumni'; // default
$fullname = in($con, 'fullname');
$email = in($con, 'email');
$phone = in($con, 'phone');
$gender = in($con, 'gender');
$dob = in($con, 'dob');
$location = in($con, 'location');

// required checks
if (!$fullname || !$email) {
    $_SESSION['reg_error'] = "Please fill required fields (name & email).";
    header("Location: register_form.php");
    exit;
}

// handle photo
$photoFilename = uploadPhotoAndReturnFilename('photo');

// hash password if provided
$password_plain = $_POST['password'] ?? '';
$password_hash = $password_plain ? password_hash($password_plain, PASSWORD_DEFAULT) : '';

// Prepare per-type variables and queries
$ok = false;
$errorMsg = '';

if ($registration_type === 'alumni') {
    $rollno = in($con, 'rollno');
    $degree = in($con, 'degree');
    $department = in($con, 'department');
    $passing_year = in($con, 'passing_year');
    $occupation = in($con, 'occupation');
    $company = in($con, 'company');
    $username = in($con, 'username');

    // There are 15 question marks (fields) before 'pending' - so 15 bound variables
    $stmt = $con->prepare("INSERT INTO alumni
      (fullname, email, phone, gender, dob, photo, rollno, degree, department, passing_year, occupation, company, location, username, password, status)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    if ($stmt === false) {
        $errorMsg = $con->error;
    } else {
        // 15 's' because 15 string params
        $stmt->bind_param(
            "sssssssssssssss",
            $fullname,
            $email,
            $phone,
            $gender,
            $dob,
            $photoFilename,
            $rollno,
            $degree,
            $department,
            $passing_year,
            $occupation,
            $company,
            $location,
            $username,
            $password_hash
        );
        $ok = $stmt->execute();
        $errorMsg = $stmt->error ?: $errorMsg;
        $stmt->close();
    }

} elseif ($registration_type === 'student') {
    $rollno = in($con, 'rollno') ?: in($con, 'student_rollno');
    $course = in($con, 'degree') ?: in($con, 'course');
    $department = in($con, 'department');
    $passing_year = in($con, 'passing_year');
    $occupation = in($con, 'occupation');
    $company = in($con, 'company');
    $username = in($con, 'username');

    // ensure placeholders count matches variables (15)
    $stmt = $con->prepare("INSERT INTO students
      (fullname, email, phone, gender, dob, photo, rollno, course, department, passing_year, occupation, company, location, username, password, status)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    if ($stmt === false) {
        $errorMsg = $con->error;
    } else {
        $stmt->bind_param(
            "sssssssssssssss",
            $fullname,
            $email,
            $phone,
            $gender,
            $dob,
            $photoFilename,
            $rollno,
            $course,
            $department,
            $passing_year,
            $occupation,
            $company,
            $location,
            $username,
            $password_hash
        );
        $ok = $stmt->execute();
        $errorMsg = $stmt->error ?: $errorMsg;
        $stmt->close();
    }

} elseif ($registration_type === 'staff') {
    $employee_id = in($con, 'employee_id') ?: '';
    $department = in($con, 'department') ?: '';
    $designation = in($con, 'designation') ?: in($con, 'degree') ?: '';
    $username = in($con, 'username');

    // staff insert: 12 placeholders before 'active'
    $stmt = $con->prepare("INSERT INTO staff
      (fullname, email, phone, gender, dob, photo, employee_id, department, designation, location, username, password, status)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active')");
    if ($stmt === false) {
        $errorMsg = $con->error;
    } else {
        // 12 params -> type string length 12
        $stmt->bind_param(
            "ssssssssssss",
            $fullname,
            $email,
            $phone,
            $gender,
            $dob,
            $photoFilename,
            $employee_id,
            $department,
            $designation,
            $location,
            $username,
            $password_hash
        );
        $ok = $stmt->execute();
        $errorMsg = $stmt->error ?: $errorMsg;
        $stmt->close();
    }

} elseif ($registration_type === 'admin') {
    $admin_code = in($con, 'admin_code');
    $expected_admin_code = 'SECRET2025'; // change as you want
    if (!$admin_code || $admin_code !== $expected_admin_code) {
        $_SESSION['reg_error'] = "Invalid admin verification code.";
        header("Location: register_form.php");
        exit;
    }

    $username = in($con, 'username');
    if (!$username || !$password_hash) {
        $_SESSION['reg_error'] = "Admin must provide username & password.";
        header("Location: register_form.php");
        exit;
    }

    $stmt = $con->prepare("INSERT INTO admins (fullname, email, phone, gender, dob, photo, username, password, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'admin')");
    if ($stmt === false) {
        $errorMsg = $con->error;
    } else {
        $stmt->bind_param("ssssssss", $fullname, $email, $phone, $gender, $dob, $photoFilename, $username, $password_hash);
        $ok = $stmt->execute();
        $errorMsg = $stmt->error ?: $errorMsg;
        $stmt->close();
    }

} else {
    $_SESSION['reg_error'] = "Unknown registration type.";
    header("Location: register_form.php");
    exit;
}

$con->close();

if ($ok) {
    $_SESSION['reg_success'] = ucfirst($registration_type) . " registration submitted successfully. (Status: pending)";
    header("Location: register_form.php?status=pending");
    exit;
} else {
    $_SESSION['reg_error'] = "Database error: " . ($errorMsg ?: 'Unknown error');
    header("Location: register_form.php");
    exit;
}
