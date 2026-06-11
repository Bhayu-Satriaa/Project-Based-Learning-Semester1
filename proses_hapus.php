<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?error=session');
    exit;
}
include 'connection.php';

// Cek apakah ada parameter ID di URL
if (isset($_GET['id'])) {
    $id_apt = $_GET['id'];

    // Amankan ID (Mencegah SQL Injection sederhana)
    $id_apt = mysqli_real_escape_string($conn, $id_apt);

    // --- PERUBAHAN DI SINI ---
    // Menggunakan UPDATE untuk mengubah status, bukan DELETE
    // Pastikan ejaan 'canceled' sesuai dengan ENUM di database (satu 'l')
    $query = "UPDATE appointments SET status = 'canceled' WHERE appointment_id = '$id_apt'";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Status janji temu berhasil diubah menjadi canceled.');
                window.location.href = 'dashboard.php';
              </script>";
    } else {
        echo "Gagal mengubah status data: " . mysqli_error($conn);
    }
} else {
    // Jika tidak ada ID, kembalikan ke dashboard
    header("Location: dashboard.php");
}
?>