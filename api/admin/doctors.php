<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'superadmin') {
  http_response_code(403);
  echo json_encode(['success' => false, 'error' => 'Akses ditolak.']);
  exit;
}

include '../../connection.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
  $result = mysqli_query($conn, "SELECT * FROM doctors ORDER BY doctor_name ASC");
  $doctors = [];
  while ($row = mysqli_fetch_assoc($result)) {
    $doctors[] = $row;
  }
  echo json_encode($doctors);
  exit;
}

if ($method === 'POST') {
  $action = $_POST['action'] ?? '';

  if ($action === 'create') {
    $name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $specialist = mysqli_real_escape_string($conn, $_POST['specialist'] ?? '');
    $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
    $is_active = isset($_POST['is_active']) ? (int)$_POST['is_active'] : 1;

    if (empty($name)) {
      echo json_encode(['success' => false, 'error' => 'Nama dokter wajib diisi.']);
      exit;
    }

    $query = "INSERT INTO doctors (doctor_name, specialist, phone, is_active) VALUES ('$name', '$specialist', '$phone', $is_active)";
    if (mysqli_query($conn, $query)) {
      echo json_encode(['success' => true, 'doctor_id' => mysqli_insert_id($conn)]);
    } else {
      echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
    exit;
  }

  if ($action === 'update') {
    $id = (int)($_POST['doctor_id'] ?? 0);
    $name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $specialist = mysqli_real_escape_string($conn, $_POST['specialist'] ?? '');
    $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
    $is_active = isset($_POST['is_active']) ? (int)$_POST['is_active'] : 1;

    if (!$id || empty($name)) {
      echo json_encode(['success' => false, 'error' => 'Data tidak valid.']);
      exit;
    }

    $query = "UPDATE doctors SET doctor_name='$name', specialist='$specialist', phone='$phone', is_active=$is_active WHERE doctor_id=$id";
    if (mysqli_query($conn, $query)) {
      echo json_encode(['success' => true]);
    } else {
      echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
    }
    exit;
  }

  if ($action === 'toggle_active') {
    $id = (int)($_POST['doctor_id'] ?? 0);
    $is_active = (int)($_POST['is_active'] ?? 0);

    if (!$id) {
      echo json_encode(['success' => false, 'error' => 'ID tidak valid.']);
      exit;
    }

    $query = "UPDATE doctors SET is_active=$is_active WHERE doctor_id=$id";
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
