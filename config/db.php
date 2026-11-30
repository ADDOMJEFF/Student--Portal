<?php
$host   = 'sql209.infinityfree.com';
$user   = 'if0_43569820';
$pass   = 'sdteqVCsa7MZ3yB';
$dbname = 'if0_43569820_Student_portal';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>