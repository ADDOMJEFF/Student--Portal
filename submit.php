<?php
session_start();
require 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

$required = ['first_name','last_name','email','date_of_birth','gender',
             'phone_number','address','state_of_origin','local_government',
             'next_of_kin','jamb_score'];

foreach ($required as $f) {
    if (!isset($_POST[$f]) || trim($_POST[$f]) === '') {
        $_SESSION['error'] = "Field '$f' is required.";
        header('Location: form.php');
        exit;
    }
}

if (!isset($_FILES['profile_image']) || $_FILES['profile_image']['error'] !== 0) {
    $_SESSION['error'] = "Profile image is required.";
    header('Location: form.php');
    exit;
}

$allowed = ['jpg','jpeg','png','gif','webp'];
$ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
if (!in_array($ext, $allowed)) {
    $_SESSION['error'] = "Invalid image format.";
    header('Location: form.php');
    exit;
}

$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

$filename = uniqid('stu_', true) . '.' . $ext;
$target   = $uploadDir . $filename;

if (!move_uploaded_file($_FILES['profile_image']['tmp_name'], $target)) {
    $_SESSION['error'] = "Failed to upload image.";
    header('Location: form.php');
    exit;
}

$middle = trim($_POST['middle_name'] ?? '');

$stmt = $conn->prepare("INSERT INTO students 
  (profile_image, first_name, middle_name, last_name, email, date_of_birth, gender,
   phone_number, address, state_of_origin, local_government, next_of_kin, jamb_score)
  VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");

$stmt->bind_param("ssssssssssssi",
    $filename,
    $_POST['first_name'], $middle, $_POST['last_name'], $_POST['email'],
    $_POST['date_of_birth'], $_POST['gender'], $_POST['phone_number'],
    $_POST['address'], $_POST['state_of_origin'], $_POST['local_government'],
    $_POST['next_of_kin'], $_POST['jamb_score']
);

if ($stmt->execute()) {
    $_SESSION['message'] = "✅ Registration submitted successfully!";
} else {
    $_SESSION['error'] = "Database error: " . $stmt->error;
}
$stmt->close();
header('Location: form.php');
exit;