<?php
header('Content-Type: application/json');
session_start();
include __DIR__ . '/../connection.php';

$action = $_GET['action'] ?? '';

if ($action === 'check') {
    if (isset($_SESSION['patient_id'])) {
        echo json_encode([
            'logged_in' => true,
            'patient' => [
                'id' => $_SESSION['patient_id'],
                'name' => $_SESSION['patient_name'],
                'email' => $_SESSION['patient_email'],
            ]
        ]);
    } else {
        echo json_encode(['logged_in' => false]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

if ($action === 'register') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$name || !$email || !$password) {
        http_response_code(400);
        echo json_encode(['error' => 'Nama, email, dan password wajib diisi.']);
        exit;
    }
    if (strlen($password) < 6) {
        http_response_code(400);
        echo json_encode(['error' => 'Password minimal 6 karakter.']);
        exit;
    }

    $email_safe = mysqli_real_escape_string($conn, $email);
    $check = mysqli_query($conn, "SELECT patient_id FROM patients WHERE email = '$email_safe' LIMIT 1");
    if (mysqli_num_rows($check) > 0) {
        http_response_code(409);
        echo json_encode(['error' => 'Email sudah terdaftar.']);
        exit;
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $name_safe = mysqli_real_escape_string($conn, $name);
    $phone_safe = mysqli_real_escape_string($conn, $phone);

    $insert = "INSERT INTO patients (name, email, password, phone) VALUES ('$name_safe', '$email_safe', '$hashed', '$phone_safe')";
    if (mysqli_query($conn, $insert)) {
        $pid = mysqli_insert_id($conn);
        $_SESSION['patient_id'] = $pid;
        $_SESSION['patient_name'] = $name;
        $_SESSION['patient_email'] = $email;
        echo json_encode(['success' => true, 'patient' => ['id' => $pid, 'name' => $name, 'email' => $email]]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Gagal mendaftar: ' . mysqli_error($conn)]);
    }
    exit;
}

if ($action === 'login') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        http_response_code(400);
        echo json_encode(['error' => 'Email dan password wajib diisi.']);
        exit;
    }

    $email_safe = mysqli_real_escape_string($conn, $email);
    $result = mysqli_query($conn, "SELECT * FROM patients WHERE email = '$email_safe' LIMIT 1");

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['patient_id'] = $row['patient_id'];
            $_SESSION['patient_name'] = $row['name'];
            $_SESSION['patient_email'] = $row['email'];
            echo json_encode(['success' => true, 'patient' => ['id' => $row['patient_id'], 'name' => $row['name'], 'email' => $row['email']]]);
        } else {
            http_response_code(401);
            echo json_encode(['error' => 'Email atau password salah.']);
        }
    } else {
        http_response_code(401);
        echo json_encode(['error' => 'Email atau password salah.']);
    }
    exit;
}

if ($action === 'logout') {
    session_destroy();
    echo json_encode(['success' => true]);
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'Action not recognized.']);
