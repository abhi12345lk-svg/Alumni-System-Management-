<?php
// login_check.php
session_start();
require 'db_connect.php'; // Database connection include

// Debugging ke liye errors visible
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Agar direct file access hua POST ke bina, redirect karo
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit();
}

// Safe input lena
$loginType = $_POST['login_type'] ?? '';
$email     = trim($_POST['email'] ?? '');
$password  = trim($_POST['password'] ?? '');

// Basic validation
if (empty($loginType) || empty($email) || empty($password)) {
    $_SESSION['login_error'] = "⚠️ Please fill all fields.";
    header("Location: login.php");
    exit();
}

// Ab sirf admin login allow karna hai
if ($loginType === 'admin') {

    // DB se admin find karo
    $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $admin = $result->fetch_assoc();

        // Password check (yaha plain password compare ho raha hai,
        // lekin aap chahe to password_hash / verify ka use kar sakte ho)
        if ($password === $admin['password']) {
            session_regenerate_id(true);

            // Session set
            $_SESSION['user_type']   = 'admin';
            $_SESSION['admin_id']    = $admin['id'];
            $_SESSION['name']        = $admin['full_name'];
            $_SESSION['email']       = $admin['email'];
            $_SESSION['phone']       = $admin['phone'];
            $_SESSION['profile_img'] = !empty($admin['profile_pic']) 
                                        ? "uploads/" . $admin['profile_pic'] 
                                        : "assets/images/default_admin.png";

            header("Location: dashboard.php");
            exit();
        } else {
            $_SESSION['login_error'] = "❌ Incorrect password!";
        }
    } else {
        $_SESSION['login_error'] = "❌ Admin account not found!";
    }

    $stmt->close();

} else {
    $_SESSION['login_error'] = "🚫 Only Admin login is allowed here.";
}

// Wapas login.php bhej do
header("Location: login.php");
exit();
?>
