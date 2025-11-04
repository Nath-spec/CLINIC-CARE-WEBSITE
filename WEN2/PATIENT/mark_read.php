<?php
session_start();
include '../db_connect.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($_SESSION['user_id']) || 
    $_SESSION['role'] !== 'patient' || 
    !isset($data['patient_id']) ||
    $_SESSION['user_id'] != $data['patient_id']) {
  
  echo json_encode(['success' => false, 'error' => 'Unauthorized']);
  exit;
}

$patient_id = $_SESSION['user_id'];

$sql = "UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $patient_id);

if ($stmt->execute()) {
  echo json_encode(['success' => true]);
} else {
  echo json_encode(['success' => false, 'error' => $stmt->error]);
}

$stmt->close();
$conn->close();

?>
