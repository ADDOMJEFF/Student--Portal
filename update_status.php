<?php
require 'config/db.php';
header('Content-Type: application/json');

$id     = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';

if ($id <= 0 || !in_array($status, ['Admitted','Undecided'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid input']);
    exit;
}

$stmt = $conn->prepare("UPDATE students SET admission_status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $id);
$ok = $stmt->execute();
echo json_encode(['success' => $ok]);