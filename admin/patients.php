<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: ../login.php?error=session');
  exit;
}
include '../connection.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Pasien — Klinik Materna</title>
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
        <li class="nav-item"><a href="patients.php" class="nav-link active"><i class="bi bi-people me-2"></i> Kelola Pasien</a></li>
        <li class="nav-item"><a href="medical_records.php" class="nav-link"><i class="bi bi-journal-text me-2"></i> Rekam Medis</a></li>
        <li class="nav-item"><a href="statistics.php" class="nav-link"><i class="bi bi-graph-up me-2"></i> Statistik</a></li>
      </ul>
    </div>
  </div>

  <div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0"><i class="bi bi-people me-2"></i> Kelola Pasien</h2>
    </div>

    <div class="card shadow-sm mb-4 filter-card">
      <div class="card-body">
        <div class="row g-2">
          <div class="col-md-8">
            <input type="text" class="form-control" id="searchInput" placeholder="Cari nama, email, atau no. telepon..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
          </div>
          <div class="col-md-2">
            <button class="btn btn-primary w-100" onclick="searchPatients()"><i class="bi bi-search me-1"></i> Cari</button>
          </div>
        </div>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle" id="patientTable">
            <thead class="table-light">
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Total Kunjungan</th>
                <th>Terakhir Datang</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="patientBody">
              <tr><td colspan="7" class="text-center py-4 text-muted">Memuat data...</td></tr>
            </tbody>
          </table>
        </div>
        <nav id="paginationNav" aria-label="Page navigation" class="mt-3"></nav>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalEditPatient" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold">Edit Pasien</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="editPatientId">
          <div class="mb-3">
            <label class="form-label fw-bold">Nama</label>
            <input type="text" class="form-control" id="editPatientName">
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Email</label>
            <input type="email" class="form-control" id="editPatientEmail">
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Telepon</label>
            <input type="text" class="form-control" id="editPatientPhone">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="button" class="btn btn-primary" onclick="savePatientEdit()"><i class="bi bi-check-lg me-1"></i> Simpan</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  let currentPage = 1;

  document.getElementById('searchInput').addEventListener('keyup', e => { if (e.key === 'Enter') searchPatients(); });

  async function loadPatients(page = 1) {
    currentPage = page;
    const search = document.getElementById('searchInput').value.trim();
    const tbody = document.getElementById('patientBody');
    tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></td></tr>';

    try {
      const r = await fetch(`../api/admin/patients.php?search=${encodeURIComponent(search)}&page=${page}`);
      const data = await r.json();
      if (!data.success) { tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-danger">Gagal memuat data.</td></tr>'; return; }

      if (!data.patients.length) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada pasien ditemukan.</td></tr>';
      } else {
        tbody.innerHTML = data.patients.map((p, i) => {
          const no = (data.page - 1) * 15 + i + 1;
          const lastVisit = p.last_visit ? new Date(p.last_visit).toLocaleDateString('id-ID') : '-';
          return `<tr>
            <td>${no}</td>
            <td class="fw-bold">${escapeHtml(p.name)}</td>
            <td>${escapeHtml(p.email)}</td>
            <td>${escapeHtml(p.phone || '-')}</td>
            <td><span class="badge bg-primary rounded-pill">${p.total_visits}</span></td>
            <td>${lastVisit}</td>
            <td>
              <a href="patient_detail.php?id=${p.patient_id}" class="btn btn-sm btn-info text-white"><i class="bi bi-eye"></i></a>
              <?php if ($_SESSION['role'] === 'superadmin'): ?>
              <button class="btn btn-sm btn-primary" onclick="openEditPatient(${p.patient_id}, '${escapeHtml(p.name)}', '${escapeHtml(p.email)}', '${escapeHtml(p.phone || '')}')"><i class="bi bi-pencil-square"></i></button>
              <?php endif; ?>
            </td>
          </tr>`;
        }).join('');
      }

      let pagHtml = '';
      if (data.pages > 1) {
        pagHtml = '<ul class="pagination justify-content-center mb-0">';
        pagHtml += `<li class="page-item ${data.page <= 1 ? 'disabled' : ''}"><a class="page-link" href="javascript:loadPatients(${data.page - 1})">Previous</a></li>`;
        for (let i = 1; i <= data.pages; i++) {
          if (i === data.page || (i >= data.page - 2 && i <= data.page + 2)) {
            pagHtml += `<li class="page-item ${i === data.page ? 'active' : ''}"><a class="page-link" href="javascript:loadPatients(${i})">${i}</a></li>`;
          } else if (i === data.page - 3 || i === data.page + 3) {
            pagHtml += '<li class="page-item disabled"><a class="page-link">...</a></li>';
          }
        }
        pagHtml += `<li class="page-item ${data.page >= data.pages ? 'disabled' : ''}"><a class="page-link" href="javascript:loadPatients(${data.page + 1})">Next</a></li>`;
        pagHtml += '</ul>';
      }
      document.getElementById('paginationNav').innerHTML = pagHtml;
    } catch(e) {
      tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-danger">Terjadi kesalahan.</td></tr>';
    }
  }

  function searchPatients() { loadPatients(1); }

  function openEditPatient(id, name, email, phone) {
    document.getElementById('editPatientId').value = id;
    document.getElementById('editPatientName').value = name;
    document.getElementById('editPatientEmail').value = email;
    document.getElementById('editPatientPhone').value = phone;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditPatient')).show();
  }

  async function savePatientEdit() {
    const id = document.getElementById('editPatientId').value;
    const name = document.getElementById('editPatientName').value.trim();
    const email = document.getElementById('editPatientEmail').value.trim();
    const phone = document.getElementById('editPatientPhone').value.trim();
    if (!name || !email) { alert('Nama dan email wajib diisi.'); return; }

    const fd = new FormData();
    fd.append('action', 'update');
    fd.append('patient_id', id);
    fd.append('name', name);
    fd.append('email', email);
    fd.append('phone', phone);

    try {
      const r = await fetch('../api/admin/patients.php', { method: 'POST', body: fd });
      const data = await r.json();
      if (data.success) {
        bootstrap.Modal.getInstance(document.getElementById('modalEditPatient')).hide();
        loadPatients(currentPage);
      } else {
        alert(data.error || 'Gagal menyimpan.');
      }
    } catch(e) { alert('Terjadi kesalahan.'); }
  }

  function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
  }

  loadPatients(1);
  </script>
</body>
</html>
