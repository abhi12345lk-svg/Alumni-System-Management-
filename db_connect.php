<?php
// db_connect.php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = 'seedit';
$DB_NAME = 'student';
$DB_PORT = 3309;

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);
if ($conn->connect_errno) {
    error_log("DB connect error: " . $conn->connect_error);
    die("DB connection failed");
}
$conn->set_charset('utf8mb4');
