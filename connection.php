<?php
$host = "localhost";
$user = "root"; 
$pass = "";
$db   = "materna_db"; // ganti sesuai nama database kamu

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
