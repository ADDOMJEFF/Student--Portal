<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Portal</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="navbar">
    <a href="index.php" class="brand">🎓 Student Portal</a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="form.php">Register</a>
        <a href="dashboard.php">Dashboard</a>
    </div>
</nav>
<main class="container">