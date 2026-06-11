<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
  http_response_code(403);
  echo json_encode(['success' => false, 'error' => 'Akses ditolak.']);
  exit;
}

include '../../connection.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
  $patient_id = (int)($_GET['patient_id'] ?? 0);

  if (!$patient_id) {
    echo json_encode(['success' => false, 'error' => 'ID pasien diperlukan.']);
    exit;
  }

  $query = "SELECT mr.*, u.username as created_by_name
            FROM medical_records mr
            LEFT JOIN users u ON mr.created_by = u.user_id
            WHERE mr.patient_id = $patient_id
            ORDER BY mr.visit_date DESC, mr.created_at DESC";
  $result = mysqli_query($conn, $query);
  $records = [];
  while ($row = mysqli_fetch_assoc($result)) {
    $records[] = $row;
  }

  echo json_encode(['success' => true, 'records' => $records]);
  exit;
}

if ($method === 'POST') {
  $action = $_POST['action'] ?? '';

  if ($action === 'create') {
    $patient_id = (int)($_POST['patient_id'] ?? 0);
    $appointment_id = !empty($_POST['appointment_id']) ? (int)$_POST['appointment_id'] : 'NULL';
    $visit_date = mysqli_real_escape_string($conn, $_POST['visit_date'] ?? '');
    $complaint = mysqli_real_escape_string($conn, $_POST['complaint'] ?? '');
    $diagnosis = mysqli_real_escape_string($conn, $_POST['diagnosis'] ?? '');
    $action_taken = mysqli_real_escape_string($conn, $_POST['action_taken'] ?? '');
    $prescription = mysqli_real_escape_string($conn, $_POST['prescription'] ?? '');
    $notes = mysqli_real_escape_string($conn, $_POST['notes'] ?? '');
    $created_by = (int)$_SESSION['user_id'];

    if (!$patient_id || empty($visit_date)) {
      echo json_encode(['success' => false, 'error' => 'Data tidak lengkap.']);
      exit;
    }

    $query = "INSERT INTO medical_records (patient_id, appointment_id, visit_date, complaint, diagnosis, action_taken, prescription, notes, created_by)
              VALUES ($patient_id, $appointment_id, '$visit_date', '$complaint', '$diagnosis', '$action_taken', '$prescription', '$notes', $created_by)";
    if (mysqli_query($conn, $query)) {
      echo json_encode(['success' => true, 'record_id' => mysqli_insert_id($conn)]);
    } else {
      echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
    exit;
  }

  if ($action === 'update') {
    $record_id = (int)($_POST['record_id'] ?? 0);
    $visit_date = mysqli_real_escape_string($conn, $_POST['visit_date'] ?? '');
    $complaint = mysqli_real_escape_string($conn, $_POST['complaint'] ?? '');
    $diagnosis = mysqli_real_escape_string($conn, $_POST['diagnosis'] ?? '');
    $action_taken = mysqli_real_escape_string($conn, $_POST['action_taken'] ?? '');
    $prescription = mysqli_real_escape_string($conn, $_POST['prescription'] ?? '');
    $notes = mysqli_real_escape_string($conn, $_POST['notes'] ?? '');

    if (!$record_id || empty($visit_date)) {
      echo json_encode(['success' => false, 'error' => 'Data tidak lengkap.']);
      exit;
    }

    $query = "UPDATE medical_records SET visit_date='$visit_date', complaint='$complaint', diagnosis='$diagnosis', action_taken='$action_taken', prescription='$prescription', notes='$notes' WHERE record_id=$record_id";
    if (mysqli_query($conn, $query)) {
      echo json_encode(['success' => true]);
    } else {
      echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
    exit;
  }

  if ($action === 'delete') {
    $record_id = (int)($_POST['record_id'] ?? 0);
    if (!$record_id) {
      echo json_encode(['success' => false, 'error' => 'ID tidak valid.']);
      exit;
    }

    $query = "DELETE FROM medical_records WHERE record_id=$record_id";
    if (mysqli_query($conn, $query)) {
      echo json_encode(['success' => true]);
    } else {
      echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
    exit;
  }

  echo json_encode(['success' => false, 'error' => 'Aksi tidak dikenal.']);
  exit;
}

echo json_encode(['success' => false, 'error' => 'Method tidak diizinkan.']);
