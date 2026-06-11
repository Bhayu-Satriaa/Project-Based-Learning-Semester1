<?php
header('Content-Type: application/json');
session_start();
include __DIR__ . '/../connection.php';

if (!isset($_SESSION['patient_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Silakan login terlebih dahulu.']);
    exit;
}

$patient_id = $_SESSION['patient_id'];
$action = $_GET['action'] ?? '';

if ($action === 'list') {
    $query = "SELECT a.*, d.doctor_name 
              FROM appointments a 
              JOIN doctors d ON a.doctor_id = d.doctor_id 
              WHERE a.patient_id = '$patient_id' 
              ORDER BY a.created_at DESC";
    $result = mysqli_query($conn, $query);
    $appts = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $appts[] = $row;
    }
    echo json_encode($appts);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

if ($action === 'create') {
    $doctor_id = (int)($_POST['doctor_id'] ?? 0);
    $service = trim($_POST['service'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $time = trim($_POST['time'] ?? '');
    $weeks = (int)($_POST['weeks'] ?? 0);
    $note = trim($_POST['note'] ?? '');

    if (!$doctor_id || !$service || !$date || !$time) {
        http_response_code(400);
        echo json_encode(['error' => 'Lengkapi semua field wajib.']);
        exit;
    }

    $service_safe = mysqli_real_escape_string($conn, $service);

    // Cek double booking
    $checkQuery = "SELECT COUNT(*) as total FROM appointments 
                   WHERE doctor_id = '$doctor_id' 
                   AND appointment_date = '$date' 
                   AND appointment_time = '$time' 
                   AND status != 'canceled'";
    $checkResult = mysqli_query($conn, $checkQuery);
    $checkRow = mysqli_fetch_assoc($checkResult);
    if ($checkRow['total'] > 0) {
        http_response_code(409);
        echo json_encode(['error' => 'Dokter sudah memiliki janji di tanggal dan jam tersebut. Silakan pilih jadwal lain.']);
        exit;
    }

    $note_safe = mysqli_real_escape_string($conn, $note);
    $weeks_val = $weeks > 0 ? $weeks : 'NULL';

    $today = date('Y-m-d');
    $today_formatted = date('Ymd');
    $countQuery = "SELECT COUNT(*) as total FROM appointments WHERE DATE(created_at) = '$today'";
    $countResult = mysqli_query($conn, $countQuery);
    $countRow = mysqli_fetch_assoc($countResult);
    $urutan = ($countRow['total'] ?? 0) + 1;
    $ticket = 'APT-' . $today_formatted . '-' . str_pad($urutan, 3, '0', STR_PAD_LEFT);

    $insert = "INSERT INTO appointments 
               (patient_id, doctor_id, appointment_date, appointment_time, gestational_weeks, present_condition, status, ticket_number) 
               VALUES 
               ('$patient_id', '$doctor_id', '$date', '$time', $weeks_val, '$note_safe', 'pending', '$ticket')";

    if (mysqli_query($conn, $insert)) {
        echo json_encode(['success' => true, 'ticket' => $ticket]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Gagal menyimpan: ' . mysqli_error($conn)]);
    }
    exit;
}

if ($action === 'update') {
    $appt_id = (int)($_POST['appt_id'] ?? 0);
    $date = trim($_POST['date'] ?? '');
    $time = trim($_POST['time'] ?? '');
    $weeks = (int)($_POST['weeks'] ?? 0);
    $note = trim($_POST['note'] ?? '');

    if (!$appt_id || !$date || !$time) {
        http_response_code(400);
        echo json_encode(['error' => 'Data tidak lengkap.']);
        exit;
    }

    // Ambil doctor_id dari appointment yang akan diedit
    $docQuery = "SELECT doctor_id FROM appointments WHERE appointment_id = '$appt_id' AND patient_id = '$patient_id'";
    $docResult = mysqli_query($conn, $docQuery);
    $docRow = mysqli_fetch_assoc($docResult);
    if (!$docRow) {
        http_response_code(404);
        echo json_encode(['error' => 'Appointment tidak ditemukan.']);
        exit;
    }
    $doctor_id = $docRow['doctor_id'];

    // Cek double booking (kecuali appointment ini sendiri)
    $checkQuery = "SELECT COUNT(*) as total FROM appointments 
                   WHERE doctor_id = '$doctor_id' 
                   AND appointment_date = '$date' 
                   AND appointment_time = '$time' 
                   AND status != 'canceled'
                   AND appointment_id != '$appt_id'";
    $checkResult = mysqli_query($conn, $checkQuery);
    $checkRow = mysqli_fetch_assoc($checkResult);
    if ($checkRow['total'] > 0) {
        http_response_code(409);
        echo json_encode(['error' => 'Jadwal tersebut sudah dibooking oleh pasien lain. Silakan pilih jadwal lain.']);
        exit;
    }

    $note_safe = mysqli_real_escape_string($conn, $note);
    $weeks_val = $weeks > 0 ? $weeks : 'NULL';

    $update = "UPDATE appointments SET 
               appointment_date = '$date',
               appointment_time = '$time',
               gestational_weeks = $weeks_val,
               present_condition = '$note_safe'
               WHERE appointment_id = '$appt_id' AND patient_id = '$patient_id'";

    if (mysqli_query($conn, $update)) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Gagal mengupdate: ' . mysqli_error($conn)]);
    }
    exit;
}

if ($action === 'delete') {
    $appt_id = (int)($_POST['appt_id'] ?? 0);
    if (!$appt_id) {
        http_response_code(400);
        echo json_encode(['error' => 'ID tidak valid.']);
        exit;
    }

    $update = "UPDATE appointments SET status = 'canceled' WHERE appointment_id = '$appt_id' AND patient_id = '$patient_id'";
    if (mysqli_query($conn, $update)) {
        echo json_encode(['success' => true]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Gagal membatalkan: ' . mysqli_error($conn)]);
    }
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'Action not recognized.']);
