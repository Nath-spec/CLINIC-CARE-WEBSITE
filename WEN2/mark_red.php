<?php
session_start();
include 'db_connect.php'; 

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
  echo json_encode(['success' => false, 'error' => 'Not authenticated']);
  exit;
}

$user_id_from_session = $_SESSION['user_id'];

$data = json_decode(file_get_contents('php://input'), true);

$user_id_from_body = $data['user_id'] ?? $data['patient_id'] ?? null; 

if ($user_id_from_session != $user_id_from_body) {
  error_log("Mark Read Mismatch: Session ID=" . $user_id_from_session . ", Body ID=" . $user_id_from_body); // Log for debugging
  echo json_encode(['success' => false, 'error' => 'Unauthorized ID mismatch']);
  exit;
}

$sql = "UPDATE notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    error_log("Mark Read Prepare Error: " . $conn->error);
    echo json_encode(['success' => false, 'error' => 'Database prepare failed']);
    exit;
}

$stmt->bind_param("i", $user_id_from_session); 

if ($stmt->execute()) {

  $affected_rows = $stmt->affected_rows;
  if ($affected_rows >= 0) { 
        echo json_encode(['success' => true, 'updated_count' => $affected_rows]);
  } else {
       error_log("Mark Read Execute Error: " . $stmt->error); 
       echo json_encode(['success' => false, 'error' => 'Failed to update notifications status']);
  }
} else {
  error_log("Mark Read Execute Error: " . $stmt->error); 
  echo json_encode(['success' => false, 'error' => $stmt->error]);
}

$stmt->close();
$conn->close();

?>

