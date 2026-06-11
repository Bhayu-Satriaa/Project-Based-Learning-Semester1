<?php
session_start();
include 'connection.php';

// Hanya terima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Validasi tidak kosong
if (empty($username) || empty($password)) {
    header('Location: login.php?error=invalid');
    exit;
}

// Ambil user dari DB
$username_safe = mysqli_real_escape_string($conn, $username);
$query = "SELECT * FROM users WHERE username = '$username_safe' LIMIT 1";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    header('Location: login.php?error=invalid&username=' . urlencode($username));
    exit;
}

$user = mysqli_fetch_assoc($result);

// Verifikasi password
if (!password_verify($password, $user['password'])) {
    header('Location: login.php?error=invalid&username=' . urlencode($username));
    exit;
}

// Login berhasil — simpan ke session
$_SESSION['user_id'] = $user['user_id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];
$_SESSION['doctor_id'] = $user['doctor_id'];  // NULL kalau superadmin

// Redirect ke dashboard
header('Location: Dashboard.php');
exit;
?>