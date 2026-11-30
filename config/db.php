<?php
$host   = 'sql209.infinityfree.com'; // Your MySQL Hostname
$user   = 'if0_43569820';            // Your MySQL Username
$pass   = '	(Your vPanel Password)';        // Your MySQL Password
$dbname = 'if0_43569820_Student_portal'; // Your Database Name

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");