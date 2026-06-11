<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: ../login.php?error=session');
  exit;
}
include '../connection.php';

$patient_id = (int)($_GET['id'] ?? 0);
if (!$patient_id) { header('Location: patients.php'); exit; }

$q = mysqli_query($conn, "SELECT * FROM patients WHERE patient_id = $patient_id");
$patient = mysqli_fetch_assoc($q);
if (!$patient) { header('Location: patients.php'); exit; }

$appts = mysqli_query($conn, "SELECT a.*, d.doctor_name FROM appointments a JOIN doctors d ON a.doctor_id = d.doctor_id WHERE a.patient_id = $patient_id ORDER BY a.appointment_date DESC LIMIT 20");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Pasien — Klinik Materna</title>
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
        <li class="nav-item"><a href="medical_records.php" class="nav-link"><i class="bi bi-journal-text me-2"></i> Rekam Medis</a></li>
        <li class="nav-item"><a href="statistics.php" class="nav-link"><i class="bi bi-graph-up me-2"></i> Statistik</a></li>
      </ul>
    </div>
  </div>

  <div class="content">
    <a href="patients.php" class="btn btn-sm btn-outline mb-3"><i class="bi bi-arrow-left me-1"></i> Kembali</a>

    <div class="row g-4 mb-4">
      <div class="col-md-4">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <div class="text-center mb-3">
              <div style="width:64px;height:64px;border-radius:50%;background:var(--blush-bg);display:flex;align-items:center;justify-content:center;font-size:28px;margin:0 auto">👤</div>
              <h4 class="mt-2 mb-1"><?= htmlspecialchars($patient['name']) ?></h4>
              <span class="badge bg-primary rounded-pill">Pasien</span>
            </div>
            <hr>
            <div class="mb-2"><small class="text-muted">Email</small><div><?= htmlspecialchars($patient['email']) ?></div></div>
            <div class="mb-2"><small class="text-muted">Telepon</small><div><?= htmlspecialchars($patient['phone'] ?? '-') ?></div></div>
          </div>
        </div>
      </div>
      <div class="col-md-8">
        <div class="card shadow-sm h-100">
          <div class="card-header bg-primary text-white"><i class="bi bi-journal-text me-2"></i> Rekam Medis</div>
          <div class="card-body" id="medicalRecordsBody">
            <div class="text-center py-4 text-muted">Memuat...</div>
          </div>
        </div>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white"><i class="bi bi-calendar-check me-2"></i> Riwayat Janji Temu</div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr><th>No</th><th>Tiket</th><th>Dokter</th><th>Tanggal</th><th>Jam</th><th>Status</th></tr>
            </thead>
            <tbody>
              <?php if (mysqli_num_rows($appts) > 0): $no = 1; while ($a = mysqli_fetch_assoc($appts)): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><span class="ticket-badge"><?= htmlspecialchars($a['ticket_number']) ?></span></td>
                <td><?= htmlspecialchars($a['doctor_name']) ?></td>
                <td><?= date('d/m/Y', strtotime($a['appointment_date'])) ?></td>
                <td><?= htmlspecialchars($a['appointment_time'] ?? '-') ?></td>
                <td><span class="badge rounded-pill <?= match($a['status']) { 'confirmed' => 'bg-primary', 'completed' => 'bg-success', 'canceled' => 'bg-danger', default => 'bg-warning text-dark' } ?>"><?= ucfirst($a['status']) ?></span></td>
              </tr>
              <?php endwhile; else: ?>
              <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada janji temu.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalAddRecord" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold" id="modalRecordTitle">Tambah Rekam Medis</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="recordId">
          <div class="mb-3">
            <label class="form-label fw-bold">Tanggal Kunjungan</label>
            <input type="date" class="form-control" id="recordDate">
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Keluhan</label>
            <textarea class="form-control" id="recordComplaint" rows="2"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Diagnosa</label>
            <textarea class="form-control" id="recordDiagnosis" rows="2"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Tindakan</label>
            <textarea class="form-control" id="recordAction" rows="2"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Resep Obat</label>
            <textarea class="form-control" id="recordPrescription" rows="2"></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold">Catatan Dokter</label>
            <textarea class="form-control" id="recordNotes" rows="2"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="button" class="btn btn-primary" onclick="saveRecord()"><i class="bi bi-check-lg me-1"></i> Simpan</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  const PATIENT_ID = <?= $patient_id ?>;

  async function loadRecords() {
    const el = document.getElementById('medicalRecordsBody');
    try {
      const r = await fetch(`../api/admin/medical_records.php?patient_id=${PATIENT_ID}`);
      const data = await r.json();
      if (!data.success || !data.records.length) {
        el.innerHTML = `<div class="text-center py-4"><p class="text-muted">Belum ada rekam medis.</p><button class="btn btn-primary btn-sm" onclick="openAddRecord()"><i class="bi bi-plus-lg me-1"></i> Tambah Rekam Medis</button></div>`;
        return;
      }
      el.innerHTML = data.records.map(r => `
        <div class="border-bottom pb-3 mb-3">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <strong>${r.visit_date}</strong>
              <span class="badge bg-light text-muted ms-2">oleh ${r.created_by_name || '-'}</span>
            </div>
            <div class="d-flex gap-1">
              <button class="btn btn-sm btn-outline" onclick='openEditRecord(${JSON.stringify(r).replace(/"/g,'&quot;')})'><i class="bi bi-pencil"></i></button>
            </div>
          </div>
          ${r.complaint ? `<div class="mt-2"><small class="text-muted">Keluhan:</small><p class="mb-1">${r.complaint}</p></div>` : ''}
          ${r.diagnosis ? `<div><small class="text-muted">Diagnosa:</small><p class="mb-1">${r.diagnosis}</p></div>` : ''}
          ${r.action_taken ? `<div><small class="text-muted">Tindakan:</small><p class="mb-1">${r.action_taken}</p></div>` : ''}
          ${r.prescription ? `<div><small class="text-muted">Resep:</small><p class="mb-1">${r.prescription}</p></div>` : ''}
          ${r.notes ? `<div><small class="text-muted">Catatan:</small><p class="mb-1">${r.notes}</p></div>` : ''}
        </div>
      `).join('') + `<button class="btn btn-primary btn-sm mt-2" onclick="openAddRecord()"><i class="bi bi-plus-lg me-1"></i> Tambah Rekam Medis</button>`;
    } catch(e) {
      el.innerHTML = '<div class="text-center py-4 text-danger">Gagal memuat rekam medis.</div>';
    }
  }

  function openAddRecord() {
    document.getElementById('modalRecordTitle').textContent = 'Tambah Rekam Medis';
    document.getElementById('recordId').value = '';
    document.getElementById('recordDate').value = new Date().toISOString().split('T')[0];
    document.getElementById('recordComplaint').value = '';
    document.getElementById('recordDiagnosis').value = '';
    document.getElementById('recordAction').value = '';
    document.getElementById('recordPrescription').value = '';
    document.getElementById('recordNotes').value = '';
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalAddRecord')).show();
  }

  function openEditRecord(r) {
    document.getElementById('modalRecordTitle').textContent = 'Edit Rekam Medis';
    document.getElementById('recordId').value = r.record_id;
    document.getElementById('recordDate').value = r.visit_date;
    document.getElementById('recordComplaint').value = r.complaint || '';
    document.getElementById('recordDiagnosis').value = r.diagnosis || '';
    document.getElementById('recordAction').value = r.action_taken || '';
    document.getElementById('recordPrescription').value = r.prescription || '';
    document.getElementById('recordNotes').value = r.notes || '';
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalAddRecord')).show();
  }

  async function saveRecord() {
    const id = document.getElementById('recordId').value;
    const fd = new FormData();
    fd.append('patient_id', PATIENT_ID);
    fd.append('visit_date', document.getElementById('recordDate').value);
    fd.append('complaint', document.getElementById('recordComplaint').value.trim());
    fd.append('diagnosis', document.getElementById('recordDiagnosis').value.trim());
    fd.append('action_taken', document.getElementById('recordAction').value.trim());
    fd.append('prescription', document.getElementById('recordPrescription').value.trim());
    fd.append('notes', document.getElementById('recordNotes').value.trim());

    if (id) {
      fd.append('action', 'update');
      fd.append('record_id', id);
    } else {
      fd.append('action', 'create');
    }

    if (!fd.get('visit_date')) { alert('Tanggal kunjungan wajib diisi.'); return; }

    try {
      const r = await fetch('../api/admin/medical_records.php', { method: 'POST', body: fd });
      const data = await r.json();
      if (data.success) {
        bootstrap.Modal.getInstance(document.getElementById('modalAddRecord')).hide();
        loadRecords();
      } else {
        alert(data.error || 'Gagal menyimpan.');
      }
    } catch(e) { alert('Terjadi kesalahan.'); }
  }

  loadRecords();
  </script>
</body>
</html>
