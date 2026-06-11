<?php
header('Content-Type: application/json');
include __DIR__ . '/../connection.php';

$result = mysqli_query($conn, 'SELECT doctor_id, doctor_name FROM doctors ORDER BY doctor_name ASC');
$doctors = [];
while ($row = mysqli_fetch_assoc($result)) {
    $doctors[] = $row;
}
echo json_encode($doctors);
