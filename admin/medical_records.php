<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: ../login.php?error=session');
  exit;
}
include '../connection.php';

$search = mysqli_real_escape_string($conn, $_GET['search'] ?? '');
$where = '';
if (!empty($search)) {
  $where = "WHERE p.name LIKE '%$search%' OR p.email LIKE '%$search%'";
}
$patients_q = mysqli_query($conn, "SELECT patient_id, name, email FROM patients $where ORDER BY name ASC LIMIT 50");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rekam Medis — Klinik Materna</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../dashboard.style.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="../dashboard.php"><i class="bi bi-heart-pulse-fill"></i> Klinik Materna</a>
      <div class="ms-auto d-flex align-items-center gap-3 pe-3">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-person-circle fs-5 text-muted"></i>
          <div>
            <div class="fw-semibold small lh-1"><?= htmlspecialchars($_SESSION['username']) ?></div>
            <span class="badge <?= $_SESSION['role'] === 'superadmin' ? 'bg-danger' : 'bg-primary' ?> role-tag"><?= $_SESSION['role'] === 'superadmin' ? 'Super Admin' : 'Admin' ?></span>
          </div>
        </div>
        <a href="../logout.php" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin logout?')"><i class="bi bi-box-arrow-right me-1"></i> Logout</a>
      </div>
    </div>
  </nav>

  <div class="sidebar bg-white shadow-sm">
    <div class="d-flex flex-column">
      <div class="mb-4 px-3"><h6 class="sidebar-heading d-flex justify-content-between align-items-center text-muted text-uppercase"><span>Menu Utama</span></h6></div>
      <ul class="nav nav-pills flex-column mb-auto px-2">
        <li class="nav-item"><a href="../dashboard.php" class="nav-link"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
        <?php if ($_SESSION['role'] === 'superadmin'): ?>
        <li class="nav-item"><a href="doctors.php" class="nav-link"><i class="bi bi-person-badge me-2"></i> Kelola Dokter</a></li>
        <?php endif; ?>
        <li class="nav-item"><a href="patients.php" class="nav-link"><i class="bi bi-people me-2"></i> Kelola Pasien</a></li>
        <li class="nav-item"><a href="medical_records.php" class="nav-link active"><i class="bi bi-journal-text me-2"></i> Rekam Medis</a></li>
        <li class="nav-item"><a href="statistics.php" class="nav-link"><i class="bi bi-graph-up me-2"></i> Statistik</a></li>
      </ul>
    </div>
  </div>

  <div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0"><i class="bi bi-journal-text me-2"></i> Rekam Medis</h2>
    </div>

    <div class="card shadow-sm mb-4 filter-card">
      <div class="card-body">
        <form method="GET">
          <div class="row g-2 align-items-end">
            <div class="col-md-8">
              <label class="form-label small fw-bold mb-1">Cari Pasien</label>
              <input type="text" name="search" class="form-control" placeholder="Nama atau email pasien..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-2">
              <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i> Cari</button>
            </div>
            <div class="col-md-2">
              <a href="medical_records.php" class="btn btn-secondary w-100"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
            </div>
          </div>
        </form>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white"><i class="bi bi-people me-2"></i> Pilih Pasien</div>
      <div class="card-body">
        <?php if (mysqli_num_rows($patients_q) > 0): ?>
        <div class="list-group">
          <?php while ($p = mysqli_fetch_assoc($patients_q)): ?>
          <a href="patient_detail.php?id=<?= $p['patient_id'] ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <div>
              <strong><?= htmlspecialchars($p['name']) ?></strong>
              <br><small class="text-muted"><?= htmlspecialchars($p['email']) ?></small>
            </div>
            <i class="bi bi-chevron-right text-muted"></i>
          </a>
          <?php endwhile; ?>
        </div>
        <?php else: ?>
        <p class="text-center py-4 text-muted mb-0">Tidak ada pasien ditemukan. Cari dengan kata kunci lain.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
