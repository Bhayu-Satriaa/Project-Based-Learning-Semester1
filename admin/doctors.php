<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'superadmin') {
  header('Location: ../login.php?error=session');
  exit;
}
include '../connection.php';
$result = mysqli_query($conn, "SELECT * FROM doctors ORDER BY doctor_name ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Dokter — Klinik Materna</title>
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
            <span class="badge bg-danger role-tag">Super Admin</span>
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
        <li class="nav-item"><a href="doctors.php" class="nav-link active"><i class="bi bi-person-badge me-2"></i> Kelola Dokter</a></li>
        <li class="nav-item"><a href="patients.php" class="nav-link"><i class="bi bi-people me-2"></i> Kelola Pasien</a></li>
        <li class="nav-item"><a href="medical_records.php" class="nav-link"><i class="bi bi-journal-text me-2"></i> Rekam Medis</a></li>
        <li class="nav-item"><a href="statistics.php" class="nav-link"><i class="bi bi-graph-up me-2"></i> Statistik</a></li>
      </ul>
    </div>
  </div>

  <div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0"><i class="bi bi-person-badge me-2"></i> Kelola Dokter</h2>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalDoctor" onclick="openAdd()"><i class="bi bi-plus-lg me-1"></i> Tambah Dokter</button>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>No</th>
                <th>Nama Dokter</th>
                <th>Spesialisasi</th>
                <th>Telepon</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; while ($doc = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td class="fw-bold"><?= htmlspecialchars($doc['doctor_name']) ?></td>
                <td><?= htmlspecialchars($doc['specialist'] ?? '-') ?></td>
                <td><?= htmlspecialchars($doc['phone'] ?? '-') ?></td>
                <td>
                  <span class="badge <?= $doc['is_active'] ? 'bg-success' : 'bg-secondary' ?> rounded-pill">
                    <?= $doc['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                  </span>
                </td>
                <td>
                  <button class="btn btn-sm btn-info text-white" onclick='openEdit(<?= json_encode($doc) ?>)'><i class="bi bi-pencil-square"></i></button>
                  <button class="btn btn-sm <?= $doc['is_active'] ? 'btn-warning' : 'btn-success' ?>" onclick="toggleActive(<?= $doc['doctor_id'] ?>, <?= $doc['is_active'] ? 0 : 1 ?>)">
                    <i class="bi <?= $doc['is_active'] ? 'bi-pause-circle' : 'bi-play-circle' ?>"></i>
                  </button>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalDoctor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="modalDoctorTitle">Tambah Dokter</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="editDoctorId">
          <div class="mb-3">
            <label class="form-label fw-bold">Nama Dokter</label>
            <input type="text" class="form-control" id="doctorName" placeholder="dr. ...">
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Spesialisasi</label>
            <input type="text" class="form-control" id="doctorSpecialist" placeholder="Spesialis Kandungan">
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Nomor Telepon</label>
            <input type="text" class="form-control" id="doctorPhone" placeholder="08xx-xxxx-xxxx">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="button" class="btn btn-primary" id="doctorSaveBtn" onclick="saveDoctor()"><i class="bi bi-check-lg me-1"></i> Simpan</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  function openAdd() {
    document.getElementById('modalDoctorTitle').textContent = 'Tambah Dokter';
    document.getElementById('editDoctorId').value = '';
    document.getElementById('doctorName').value = '';
    document.getElementById('doctorSpecialist').value = '';
    document.getElementById('doctorPhone').value = '';
  }

  function openEdit(doc) {
    document.getElementById('modalDoctorTitle').textContent = 'Edit Dokter';
    document.getElementById('editDoctorId').value = doc.doctor_id;
    document.getElementById('doctorName').value = doc.doctor_name;
    document.getElementById('doctorSpecialist').value = doc.specialist || '';
    document.getElementById('doctorPhone').value = doc.phone || '';
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalDoctor')).show();
  }

  async function saveDoctor() {
    const id = document.getElementById('editDoctorId').value;
    const name = document.getElementById('doctorName').value.trim();
    const specialist = document.getElementById('doctorSpecialist').value.trim();
    const phone = document.getElementById('doctorPhone').value.trim();

    if (!name) { alert('Nama dokter wajib diisi.'); return; }

    const fd = new FormData();
    fd.append('name', name);
    fd.append('specialist', specialist);
    fd.append('phone', phone);

    if (id) {
      fd.append('action', 'update');
      fd.append('doctor_id', id);
    } else {
      fd.append('action', 'create');
    }

    try {
      const r = await fetch('../api/admin/doctors.php', { method: 'POST', body: fd });
      const data = await r.json();
      if (data.success) {
        location.reload();
      } else {
        alert(data.error || 'Gagal menyimpan.');
      }
    } catch(e) {
      alert('Terjadi kesalahan.');
    }
  }

  async function toggleActive(id, is_active) {
    const fd = new FormData();
    fd.append('action', 'toggle_active');
    fd.append('doctor_id', id);
    fd.append('is_active', is_active);
    try {
      const r = await fetch('../api/admin/doctors.php', { method: 'POST', body: fd });
      const data = await r.json();
      if (data.success) location.reload();
      else alert(data.error);
    } catch(e) { alert('Terjadi kesalahan.'); }
  }
  </script>
</body>
</html>
