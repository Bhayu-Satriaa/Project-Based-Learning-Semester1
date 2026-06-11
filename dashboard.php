<?php
// ============================================================
// SESSION GUARD — Wajib login sebelum akses halaman ini
// ============================================================
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?error=session');
    exit;
}

// Ambil info user dari session
$current_user = $_SESSION['username'];
$current_role = $_SESSION['role'];
$current_doctor = $_SESSION['doctor_id'];  // NULL = superadmin

include 'connection.php';

// ============================================================
// FUNGSI HELPER
// ============================================================
function formatTanggalIndo($date)
{
    if ($date == '0000-00-00' || $date == null)
        return '-';

    $hari_array = [
        'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
    ];
    $bulan_array = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    $timestamp = strtotime($date);
    $hari_indo = $hari_array[date('l', $timestamp)];
    $tgl = date('d', $timestamp);
    $bln = (int) date('m', $timestamp);
    $thn = date('Y', $timestamp);

    return "$hari_indo, $tgl " . $bulan_array[$bln] . " $thn";
}

// ============================================================
// FILTER & SEARCH
// ============================================================
$query_doctors = 'SELECT * FROM doctors ORDER BY doctor_name ASC';
$result_doctors = mysqli_query($conn, $query_doctors);

$search_keyword = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$filter_doctor = isset($_GET['doctor_id']) ? mysqli_real_escape_string($conn, $_GET['doctor_id']) : '';
$filter_date = isset($_GET['date']) ? mysqli_real_escape_string($conn, $_GET['date']) : '';

// Admin: default tampilkan pending saat pertama buka
// Superadmin: default tampilkan semua
if (isset($_GET['status'])) {
    $filter_status = mysqli_real_escape_string($conn, $_GET['status']);
} elseif ($current_role === 'admin') {
    $filter_status = 'pending';
} else {
    $filter_status = '';
}

// PAGINATION
$limit = 10;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$page = ($page < 1) ? 1 : $page;
$offset = ($page - 1) * $limit;

// ============================================================
// WHERE CLAUSE
// Role admin: hanya lihat dokter miliknya
// Role superadmin: bisa lihat semua, bisa filter
// ============================================================
$where_clause = 'WHERE 1=1';

// Kalau admin (bukan superadmin), paksa filter ke dokternya
if ($current_role === 'admin' && $current_doctor !== null) {
    $where_clause .= " AND a.doctor_id = '$current_doctor'";
} elseif ($current_role === 'superadmin' && !empty($filter_doctor)) {
    // Superadmin boleh filter manual
    $where_clause .= " AND a.doctor_id = '$filter_doctor'";
}

if (!empty($search_keyword)) {
    $where_clause .= " AND p.name LIKE '%$search_keyword%'";
}
if (!empty($filter_date)) {
    $where_clause .= " AND DATE(a.appointment_date) = '$filter_date'";
}
if (!empty($filter_status)) {
    $where_clause .= " AND a.status = '$filter_status'";
}

// ============================================================
// HITUNG TOTAL (PAGINATION)
// ============================================================
$query_count = "SELECT COUNT(*) as total 
                FROM appointments a
                JOIN patients p ON a.patient_id = p.patient_id
                JOIN doctors d ON a.doctor_id = d.doctor_id
                $where_clause";
$result_count = mysqli_query($conn, $query_count);
$row_count = mysqli_fetch_assoc($result_count);
$total_data = $row_count['total'];
$total_pages = ceil($total_data / $limit);

// ============================================================
// AMBIL DATA UTAMA
// ============================================================
$query = "SELECT 
            a.appointment_id,
            a.ticket_number,
            p.name       AS nama_pasien,
            d.doctor_name AS nama_dokter,
            a.appointment_date,
            a.present_condition,
            a.status
          FROM appointments a
          JOIN patients p ON a.patient_id = p.patient_id
          JOIN doctors d  ON a.doctor_id  = d.doctor_id
          $where_clause
          ORDER BY a.appointment_date ASC
          LIMIT $limit OFFSET $offset";

$result = mysqli_query($conn, $query);

$url_filters = "&search=$search_keyword&doctor_id=$filter_doctor&date=$filter_date&status=$filter_status";

// Nama dokter untuk header kalau role admin
$admin_doctor_name = '';
if ($current_role === 'admin' && $current_doctor) {
    $q = "SELECT doctor_name FROM doctors WHERE doctor_id = '$current_doctor' LIMIT 1";
    $r = mysqli_query($conn, $q);
    $admin_doctor_name = mysqli_fetch_assoc($r)['doctor_name'] ?? '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard — Klinik Materna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="dashboard.style.css">
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-primary" href="#">
                <i class="bi bi-heart-pulse-fill"></i> Klinik Materna
            </a>
            <div class="ms-auto d-flex align-items-center gap-3 pe-3">
                <!-- Info user login -->
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-person-circle fs-5 text-muted"></i>
                    <div>
                        <div class="fw-semibold small lh-1"><?= htmlspecialchars($current_user) ?></div>
                        <?php if ($current_role === 'superadmin'): ?>
                            <span class="badge bg-danger role-tag">Super Admin</span>
                        <?php else: ?>
                            <span class="badge bg-primary role-tag">Admin</span>
                        <?php endif; ?>
                    </div>
                </div>
                <a href="logout.php" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin logout?')">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- SIDEBAR -->
    <div class="sidebar bg-white shadow-sm">
        <div class="d-flex flex-column">
            <div class="mb-4 px-3">
                <h6 class="sidebar-heading d-flex justify-content-between align-items-center text-muted text-uppercase">
                    <span>Menu Utama</span>
                </h6>
            </div>
            <ul class="nav nav-pills flex-column mb-auto px-2">
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link active">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <?php if ($current_role === 'superadmin'): ?>
                <li class="nav-item">
                    <a href="admin/doctors.php" class="nav-link">
                        <i class="bi bi-person-badge me-2"></i> Kelola Dokter
                    </a>
                </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a href="admin/patients.php" class="nav-link">
                        <i class="bi bi-people me-2"></i> Kelola Pasien
                    </a>
                </li>
                <li class="nav-item">
                    <a href="admin/medical_records.php" class="nav-link">
                        <i class="bi bi-journal-text me-2"></i> Rekam Medis
                    </a>
                </li>
                <li class="nav-item">
                    <a href="admin/statistics.php" class="nav-link">
                        <i class="bi bi-graph-up me-2"></i> Statistik
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="content">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="mb-0">Jadwal Janji Temu</h2>
                <?php if ($current_role === 'admin'): ?>
                    <small class="text-muted"><i class="bi bi-person-badge me-1"></i><?= htmlspecialchars($admin_doctor_name) ?></small>
                <?php endif; ?>
            </div>
            <p class="text-muted mb-0">Total ditemukan: <b><?= $total_data ?></b> antrian</p>
        </div>

        <!-- FILTER (hanya tampil dokter dropdown untuk superadmin) -->
        <div class="card shadow-sm mb-4 filter-card">
            <div class="card-body">
                <form method="GET" action="Dashboard.php">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Cari Pasien</label>
                            <input type="text" name="search" class="form-control" placeholder="Nama pasien..." value="<?= htmlspecialchars($search_keyword) ?>">
                        </div>

                        <?php if ($current_role === 'superadmin'): ?>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Dokter</label>
                            <select name="doctor_id" class="form-select">
                                <option value="">- Semua -</option>
                                <?php
                                mysqli_data_seek($result_doctors, 0);
                                while ($doc = mysqli_fetch_assoc($result_doctors)):
                                    ?>
                                    <option value="<?= $doc['doctor_id'] ?>" <?= ($filter_doctor == $doc['doctor_id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($doc['doctor_name']) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <?php endif; ?>

                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Tanggal</label>
                            <input type="date" name="date" class="form-control" value="<?= $filter_date ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Status</label>
                            <select name="status" class="form-select">
                                <option value="">- Semua -</option>
                                <option value="pending"   <?= ($filter_status == 'pending') ? 'selected' : '' ?>>Pending</option>
                                <option value="confirmed" <?= ($filter_status == 'confirmed') ? 'selected' : '' ?>>Confirmed</option>
                                <option value="completed" <?= ($filter_status == 'completed') ? 'selected' : '' ?>>Completed</option>
                                <option value="canceled"  <?= ($filter_status == 'canceled') ? 'selected' : '' ?>>Canceled</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i></button>
                            <a href="Dashboard.php" class="btn btn-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- TABEL -->
        <div class="card shadow-sm mb-4">
            <div class="card-header text-white bg-primary">
                <i class="bi bi-calendar-check me-2"></i>
                Daftar Antrian (Halaman <?= $page ?> dari <?= max($total_pages, 1) ?>)
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>No. Tiket</th>
                                <th>Nama Pasien</th>
                                <th>Dokter Tujuan</th>
                                <th>Tanggal</th>
                                <th>Keluhan / Kondisi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $no = $offset + 1;

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $id_apt = $row['appointment_id'];
                                $ticket = $row['ticket_number'] ?? '-';
                                $pasien = $row['nama_pasien'];
                                $dokter = $row['nama_dokter'];
                                $tanggal = $row['appointment_date'];
                                $kondisi = $row['present_condition'];
                                $status = $row['status'];

                                $badge_color = match ($status) {
                                    'confirmed' => 'bg-primary',
                                    'completed' => 'bg-success',
                                    'canceled' => 'bg-danger',
                                    'pending' => 'bg-warning text-dark',
                                    default => 'bg-secondary'
                                };
                                ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><span class="ticket-badge"><?= htmlspecialchars($ticket) ?></span></td>
                                <td class="fw-bold"><?= htmlspecialchars($pasien) ?></td>
                                <td><?= htmlspecialchars($dokter) ?></td>
                                <td><?= formatTanggalIndo($tanggal) ?></td>
                                <td><?= htmlspecialchars($kondisi) ?></td>
                                <td><span class="badge <?= $badge_color ?> rounded-pill status-badge"><?= ucfirst($status) ?></span></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info text-white"
                                        data-bs-toggle="modal" data-bs-target="#modalKelola<?= $id_apt ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- MODAL EDIT -->
                            <div class="modal fade" id="modalKelola<?= $id_apt ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Kelola Janji Temu</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="proses_edit.php" method="POST">
                                            <div class="modal-body">
                                                <input type="hidden" name="appointment_id" value="<?= $id_apt ?>">

                                                <div class="mb-2">
                                                    <label class="form-label text-muted small">No. Tiket</label>
                                                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($ticket) ?>" readonly>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label text-muted small">Nama Pasien</label>
                                                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($pasien) ?>" readonly>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label fw-bold">Tanggal</label>
                                                    <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?>" required>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label fw-bold">Dokter</label>
                                                    <input type="text" class="form-control bg-light" value="<?= htmlspecialchars($dokter) ?>" readonly>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label fw-bold">Keluhan</label>
                                                    <textarea name="kondisi" class="form-control" rows="2"><?= htmlspecialchars($kondisi) ?></textarea>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label fw-bold">Status</label>
                                                    <select name="status" class="form-select">
                                                        <option value="pending"   <?= ($status == 'pending') ? 'selected' : '' ?>>Pending</option>
                                                        <option value="confirmed" <?= ($status == 'confirmed') ? 'selected' : '' ?>>Confirmed</option>
                                                        <option value="completed" <?= ($status == 'completed') ? 'selected' : '' ?>>Completed</option>
                                                        <option value="canceled"  <?= ($status == 'canceled') ? 'selected' : '' ?>>Canceled</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer d-flex justify-content-between">
                                                <a href="proses_hapus.php?id=<?= $id_apt ?>" class="btn btn-outline-danger"
                                                   onclick="return confirm('Yakin batalkan janji ini?');">
                                                   <i class="bi bi-x-circle me-1"></i> Batalkan
                                                </a>
                                                <div>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                    <button type="submit" name="update_data" class="btn btn-primary">
                                                        <i class="bi bi-check-lg me-1"></i> Simpan
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='8' class='text-center py-4 text-muted'>Data tidak ditemukan.</td></tr>";
                        }
                        ?>
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION -->
                <?php if ($total_pages > 1): ?>
                <nav aria-label="Page navigation" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $page - 1 ?><?= $url_filters ?>">Previous</a>
                        </li>
                        <?php
                        $start_number = max(1, $page - 2);
                        $end_number = min($total_pages, $page + 2);
                        if ($start_number > 1)
                            echo '<li class="page-item disabled"><a class="page-link">...</a></li>';
                        for ($i = $start_number; $i <= $end_number; $i++):
                            ?>
                            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?><?= $url_filters ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <?php if ($end_number < $total_pages) echo '<li class="page-item disabled"><a class="page-link">...</a></li>'; ?>
                        <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $page + 1 ?><?= $url_filters ?>">Next</a>
                        </li>
                    </ul>
                </nav>
                <?php endif; ?>

            </div>
        </div>
    </div>

</body>
</html>