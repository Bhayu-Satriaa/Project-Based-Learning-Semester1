<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
  http_response_code(403);
  echo json_encode(['success' => false, 'error' => 'Akses ditolak.']);
  exit;
}

include '../../connection.php';

$role = $_SESSION['role'];
$doctor_id = $_SESSION['doctor_id'];

// =============== OVERVIEW ===============
$today = date('Y-m-d');
$first_of_month = date('Y-m-01');
$first_of_week = date('Y-m-d', strtotime('monday this week'));

// Role filter
$admin_filter = '';
if ($role === 'admin' && $doctor_id) {
  $admin_filter = " AND a.doctor_id = '$doctor_id'";
}
$admin_filter_patients = '';
if ($role === 'admin' && $doctor_id) {
  $admin_filter_patients = " AND a.doctor_id = '$doctor_id'";
}

$overview = [];

$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM appointments a WHERE a.status NOT IN ('canceled')$admin_filter");
$overview['total_active'] = (int)mysqli_fetch_assoc($r)['c'];

$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM appointments a WHERE a.appointment_date = '$today' AND a.status NOT IN ('canceled')$admin_filter");
$overview['today'] = (int)mysqli_fetch_assoc($r)['c'];

$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM appointments a WHERE a.appointment_date >= '$first_of_week' AND a.status NOT IN ('canceled')$admin_filter");
$overview['this_week'] = (int)mysqli_fetch_assoc($r)['c'];

$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM appointments a WHERE a.appointment_date >= '$first_of_month' AND a.status NOT IN ('canceled')$admin_filter");
$overview['this_month'] = (int)mysqli_fetch_assoc($r)['c'];

$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM patients");
$overview['total_patients'] = (int)mysqli_fetch_assoc($r)['c'];

$r = mysqli_query($conn, "SELECT COUNT(*) as c FROM appointments a WHERE a.appointment_date = '$today' AND a.status = 'pending'$admin_filter");
$overview['today_pending'] = (int)mysqli_fetch_assoc($r)['c'];

// =============== STATUS DISTRIBUTION ===============
$statuses = ['pending', 'confirmed', 'completed', 'canceled'];
$status_dist = [];
foreach ($statuses as $s) {
  $r = mysqli_query($conn, "SELECT COUNT(*) as c FROM appointments a WHERE a.status = '$s'$admin_filter");
  $status_dist[$s] = (int)mysqli_fetch_assoc($r)['c'];
}

// =============== PER DOCTOR ===============
$doctor_stats = [];
$q = "SELECT d.doctor_id, d.doctor_name,
      COUNT(a.appointment_id) as total,
      SUM(CASE WHEN a.status = 'pending' THEN 1 ELSE 0 END) as pending,
      SUM(CASE WHEN a.status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
      SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) as completed,
      SUM(CASE WHEN a.status = 'canceled' THEN 1 ELSE 0 END) as canceled
      FROM doctors d
      LEFT JOIN appointments a ON d.doctor_id = a.doctor_id
      GROUP BY d.doctor_id, d.doctor_name
      ORDER BY total DESC";
$rr = mysqli_query($conn, $q);
while ($row = mysqli_fetch_assoc($rr)) {
  $doctor_stats[] = $row;
}

// =============== DAILY LAST 30 DAYS ===============
$daily = [];
$q = "SELECT a.appointment_date as date, COUNT(*) as total,
      SUM(CASE WHEN a.status = 'pending' THEN 1 ELSE 0 END) as pending,
      SUM(CASE WHEN a.status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
      SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) as completed,
      SUM(CASE WHEN a.status = 'canceled' THEN 1 ELSE 0 END) as canceled
      FROM appointments a
      WHERE a.appointment_date >= DATE_SUB('$today', INTERVAL 30 DAY)
      $admin_filter
      GROUP BY a.appointment_date
      ORDER BY a.appointment_date ASC";
$rr = mysqli_query($conn, $q);
while ($row = mysqli_fetch_assoc($rr)) {
  $daily[] = $row;
}

// =============== TOP DOCTORS (BY COMPLETED) ===============
$top_doctors = [];
$q = "SELECT d.doctor_name, COUNT(a.appointment_id) as total
      FROM doctors d
      JOIN appointments a ON d.doctor_id = a.doctor_id
      WHERE a.status = 'completed'$admin_filter
      GROUP BY d.doctor_id, d.doctor_name
      ORDER BY total DESC
      LIMIT 5";
$rr = mysqli_query($conn, $q);
while ($row = mysqli_fetch_assoc($rr)) {
  $top_doctors[] = $row;
}

// =============== MONTHLY REGISTRATIONS ===============
$registrations = [];
$q = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total
      FROM appointments
      WHERE created_at >= DATE_SUB('$today', INTERVAL 12 MONTH)
      GROUP BY DATE_FORMAT(created_at, '%Y-%m')
      ORDER BY month ASC";
$rr = mysqli_query($conn, $q);
while ($row = mysqli_fetch_assoc($rr)) {
  $registrations[] = $row;
}

echo json_encode([
  'success' => true,
  'overview' => $overview,
  'status_distribution' => $status_dist,
  'doctor_stats' => $doctor_stats,
  'daily' => $daily,
  'top_doctors' => $top_doctors,
  'registrations' => $registrations
]);
