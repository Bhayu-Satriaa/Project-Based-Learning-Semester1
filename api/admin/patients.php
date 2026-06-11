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
  $search = mysqli_real_escape_string($conn, $_GET['search'] ?? '');
  $page = max(1, (int)($_GET['page'] ?? 1));
  $limit = 15;
  $offset = ($page - 1) * $limit;

  $where = '';
  if (!empty($search)) {
    $where = "WHERE p.name LIKE '%$search%' OR p.email LIKE '%$search%' OR p.phone LIKE '%$search%'";
  }

  $count_q = "SELECT COUNT(*) as total FROM patients p $where";
  $count_r = mysqli_query($conn, $count_q);
  $total = mysqli_fetch_assoc($count_r)['total'];
  $pages = ceil($total / $limit);

  $query = "SELECT p.*, 
            (SELECT COUNT(*) FROM appointments a WHERE a.patient_id = p.patient_id) as total_visits,
            (SELECT MAX(a.appointment_date) FROM appointments a WHERE a.patient_id = p.patient_id) as last_visit
            FROM patients p $where ORDER BY p.patient_id DESC LIMIT $limit OFFSET $offset";
  $result = mysqli_query($conn, $query);
  $patients = [];
  while ($row = mysqli_fetch_assoc($result)) {
    unset($row['password']);
    $patients[] = $row;
  }

  echo json_encode([
    'success' => true,
    'patients' => $patients,
    'total' => (int)$total,
    'pages' => $pages,
    'page' => $page
  ]);
  exit;
}

if ($method === 'POST' && ($_POST['action'] ?? '') === 'update') {
  if ($_SESSION['role'] !== 'superadmin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Akses ditolak.']);
    exit;
  }

  $id = (int)($_POST['patient_id'] ?? 0);
  $name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
  $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
  $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');

  if (!$id || empty($name) || empty($email)) {
    echo json_encode(['success' => false, 'error' => 'Data tidak valid.']);
    exit;
  }

  $query = "UPDATE patients SET name='$name', email='$email', phone='$phone' WHERE patient_id=$id";
  if (mysqli_query($conn, $query)) {
    echo json_encode(['success' => true]);
  } else {
    echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
  }
  exit;
}

echo json_encode(['success' => false, 'error' => 'Method tidak diizinkan.']);
