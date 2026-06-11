<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?error=session');
    exit;
}
include 'connection.php';

// Cek apakah tombol "Simpan Perubahan" (name="update_data") sudah ditekan
if (isset($_POST['update_data'])) {

    // 1. Ambil data dari form
    $id_apt  = $_POST['appointment_id']; // Dari input hidden
    $tanggal = $_POST['tanggal'];        // Dari input type="date"
    $kondisi = $_POST['kondisi'];        // Dari textarea
    $status  = $_POST['status'];         // Dari select option

    // 2. Amankan input data (mencegah SQL Injection sederhana)
    $tanggal = mysqli_real_escape_string($conn, $tanggal);
    $kondisi = mysqli_real_escape_string($conn, $kondisi);
    $status  = mysqli_real_escape_string($conn, $status);
    $id_apt  = mysqli_real_escape_string($conn, $id_apt);

    // 3. Query Update
    // Sesuaikan nama kolom dengan gambar database kamu:
    // appointment_date, present_condition, status
    $query = "UPDATE appointments SET 
              appointment_date = '$tanggal',
              present_condition = '$kondisi',
              status = '$status'
              WHERE appointment_id = '$id_apt'";

    // 4. Eksekusi Query
    if (mysqli_query($conn, $query)) {
        // Jika berhasil, tampilkan alert dan redirect kembali ke Dashboard
        echo "<script>
                alert('Data janji temu berhasil diperbarui!');
                window.location.href = 'dashboard.php'; 
              </script>";
    } else {
        // Jika gagal
        echo "Gagal mengupdate data: " . mysqli_error($conn);
    }
} else {
    // Jika ada orang coba akses file ini tanpa lewat form
    header("Location: dashboard.php");
}
?>