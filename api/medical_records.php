<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['patient_id'])) {
  http_response_code(401);
  echo json_encode(['success' => false, 'error' => 'Silakan login terlebih dahulu.']);
  exit;
}

include '../connection.php';

$patient_id = (int)$_SESSION['patient_id'];

$query = "SELECT mr.*, u.username as created_by_name, d.doctor_name
          FROM medical_records mr
          LEFT JOIN users u ON mr.created_by = u.user_id
          LEFT JOIN appointments a ON mr.appointment_id = a.appointment_id
          LEFT JOIN doctors d ON a.doctor_id = d.doctor_id
          WHERE mr.patient_id = $patient_id
          ORDER BY mr.visit_date DESC, mr.created_at DESC";
$result = mysqli_query($conn, $query);
$records = [];
while ($row = mysqli_fetch_assoc($result)) {
  $records[] = $row;
}

echo json_encode(['success' => true, 'records' => $records]);
