<?php
include 'connection.php';

// Cegah akses langsung
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

// Ambil dan sanitasi data
$name = mysqli_real_escape_string($conn, trim($_POST['name']));
$email = mysqli_real_escape_string($conn, trim($_POST['email']));
$doctor = mysqli_real_escape_string($conn, $_POST['doctor']);
$date = $_POST['appointment_date'];
$condition = mysqli_real_escape_string($conn, trim($_POST['condition']));

// 1. Insert patient
$insertPatient = "INSERT INTO patients (name, email) VALUES ('$name', '$email')";

if (!mysqli_query($conn, $insertPatient)) {
    die('Patient Error: ' . mysqli_error($conn));
}

$patient_id = mysqli_insert_id($conn);

// 2. Ambil doctor_id
$queryDoctor = "SELECT doctor_id FROM doctors WHERE doctor_name = '$doctor' LIMIT 1";
$resultDoctor = mysqli_query($conn, $queryDoctor);
$doctorRow = mysqli_fetch_assoc($resultDoctor);

if (!$doctorRow) {
    die('Doctor not found');
}

$doctor_id = $doctorRow['doctor_id'];

// Cek double booking (legacy: tanpa time slot, periksa per tanggal)
$checkQuery = "SELECT COUNT(*) as total FROM appointments 
               WHERE doctor_id = '$doctor_id' 
               AND appointment_date = '$date' 
               AND status != 'canceled'";
$checkResult = mysqli_query($conn, $checkQuery);
$checkRow = mysqli_fetch_assoc($checkResult);
if ($checkRow['total'] > 20) {
    echo "<script>alert('Maaf, dokter sudah penuh di tanggal tersebut. Silakan pilih tanggal lain.'); window.location.href='contact.php';</script>";
    exit;
}

// 3. Generate ticket number (reset per hari)
//    Format: APT-YYYYMMDD-XXX  (contoh: APT-20260511-003)
$today = date('Y-m-d');
$today_formatted = date('Ymd');  // untuk format ticket

// Hitung berapa appointment hari ini (termasuk yang akan diinsert)
$countQuery = "SELECT COUNT(*) as total FROM appointments WHERE DATE(created_at) = '$today'";
$countResult = mysqli_query($conn, $countQuery);
$countRow = mysqli_fetch_assoc($countResult);
$urutan = $countRow['total'] + 1;  // nomor berikutnya

$ticket_number = 'APT-' . $today_formatted . '-' . str_pad($urutan, 3, '0', STR_PAD_LEFT);

// 4. Insert appointment (dengan ticket_number)
$insertAppointment = "
    INSERT INTO appointments 
    (patient_id, doctor_id, appointment_date, present_condition, status, ticket_number)
    VALUES
    ('$patient_id', '$doctor_id', '$date', '$condition', 'pending', '$ticket_number')
";

if (mysqli_query($conn, $insertAppointment)) {
    // Kirim ticket_number ke halaman sukses
    header('Location: contact.php?success=1&ticket=' . urlencode($ticket_number));
    exit;
} else {
    echo 'Appointment Error: ' . mysqli_error($conn);
}
?>