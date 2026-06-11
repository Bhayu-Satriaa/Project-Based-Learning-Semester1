<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header('Location: ../login.php?error=session');
  exit;
}
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Statistik — Klinik Materna</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../dashboard.style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <style>
    .stat-card {
      background: #fff;
      border-radius: var(--radius, 14px);
      padding: 20px;
      box-shadow: var(--shadow, 0 2px 16px rgba(139,76,92,0.10));
      border: 1px solid var(--border, #F0E0E4);
      height: 100%;
    }
    .stat-card .num {
      font-size: 28px;
      font-weight: 700;
      color: var(--rose, #8B4C5C);
      line-height: 1.2;
    }
    .stat-card .lbl {
      font-size: 12px;
      color: var(--muted, #8a6870);
      margin-top: 2px;
    }
    .stat-card .icon {
      font-size: 24px;
      opacity: 0.5;
    }
    .chart-container {
      position: relative;
      height: 280px;
      width: 100%;
    }
    .badge-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      display: inline-block;
      margin-right: 6px;
    }
  </style>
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
            <span class="badge <?= $role === 'superadmin' ? 'bg-danger' : 'bg-primary' ?> role-tag"><?= $role === 'superadmin' ? 'Super Admin' : 'Admin' ?></span>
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
        <?php if ($role === 'superadmin'): ?>
        <li class="nav-item"><a href="doctors.php" class="nav-link"><i class="bi bi-person-badge me-2"></i> Kelola Dokter</a></li>
        <?php endif; ?>
        <li class="nav-item"><a href="patients.php" class="nav-link"><i class="bi bi-people me-2"></i> Kelola Pasien</a></li>
        <li class="nav-item"><a href="medical_records.php" class="nav-link"><i class="bi bi-journal-text me-2"></i> Rekam Medis</a></li>
        <li class="nav-item"><a href="statistics.php" class="nav-link active"><i class="bi bi-graph-up me-2"></i> Statistik</a></li>
      </ul>
    </div>
  </div>

  <div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0"><i class="bi bi-graph-up me-2"></i> Statistik Klinik</h2>
      <div>
        <span class="badge bg-light text-muted" id="lastUpdate"></span>
      </div>
    </div>

    <div class="row g-3 mb-4" id="overviewCards"></div>

    <div class="row g-3 mb-4">
      <div class="col-md-8">
        <div class="stat-card">
          <h6 class="fw-semibold mb-3" style="color:var(--deep)">📊 Janji Temu 30 Hari Terakhir</h6>
          <div class="chart-container"><canvas id="dailyChart"></canvas></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stat-card">
          <h6 class="fw-semibold mb-3" style="color:var(--deep)">🍩 Status Janji Temu</h6>
          <div class="chart-container"><canvas id="statusChart"></canvas></div>
        </div>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-md-6">
        <div class="stat-card">
          <h6 class="fw-semibold mb-3" style="color:var(--deep)">👨‍⚕️ Kinerja Dokter</h6>
          <div class="chart-container" style="height:260px"><canvas id="doctorChart"></canvas></div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="stat-card">
          <h6 class="fw-semibold mb-3" style="color:var(--deep)">🏆 Top 5 Dokter (Selesai)</h6>
          <div id="topDoctorsList"></div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  const COLORS = {
    rose: '#8B4C5C',
    blush: '#C98B94',
    deep: '#5C2D3B',
    sage: '#5C7A6A',
    lav: '#7B5EA7',
    pending: '#F59E0B',
    confirmed: '#8B4C5C',
    completed: '#5C7A6A',
    canceled: '#EF4444'
  };

  let charts = {};

  async function loadStats() {
    try {
      const r = await fetch('../api/admin/statistics.php');
      const data = await r.json();
      if (!data.success) { document.querySelector('.content').innerHTML = '<div class="alert alert-danger">Gagal memuat data.</div>'; return; }

      renderOverview(data.overview);
      renderDailyChart(data.daily);
      renderStatusChart(data.status_distribution);
      renderDoctorChart(data.doctor_stats);
      renderTopDoctors(data.top_doctors);
      document.getElementById('lastUpdate').textContent = 'Diperbarui: ' + new Date().toLocaleTimeString('id-ID');
    } catch(e) {
      document.querySelector('.content').innerHTML = '<div class="alert alert-danger">Terjadi kesalahan saat memuat data.</div>';
    }
  }

  function renderOverview(o) {
    const cards = [
      { num: o.today, lbl: 'Janji Hari Ini', sub: o.today_pending + ' pending', icon: '📅' },
      { num: o.this_week, lbl: 'Minggu Ini', icon: '📆' },
      { num: o.this_month, lbl: 'Bulan Ini', icon: '📊' },
      { num: o.total_active, lbl: 'Total Aktif', icon: '✅' },
      { num: o.total_patients, lbl: 'Total Pasien', icon: '👤' },
    ];
    document.getElementById('overviewCards').innerHTML = cards.map(c => `
      <div class="col-md-3 col-6">
        <div class="stat-card d-flex align-items-center justify-content-between">
          <div>
            <div class="num">${c.num}</div>
            <div class="lbl">${c.lbl}${c.sub ? '<br><small>' + c.sub + '</small>' : ''}</div>
          </div>
          <div class="icon">${c.icon}</div>
        </div>
      </div>
    `).join('');
  }

  function renderDailyChart(daily) {
    if (charts.daily) charts.daily.destroy();
    const dates = daily.map(d => d.date.slice(5));
    const datasets = [
      { label: 'Pending', data: daily.map(d => +d.pending), backgroundColor: COLORS.pending },
      { label: 'Confirmed', data: daily.map(d => +d.confirmed), backgroundColor: COLORS.confirmed },
      { label: 'Completed', data: daily.map(d => +d.completed), backgroundColor: COLORS.completed },
      { label: 'Canceled', data: daily.map(d => +d.canceled), backgroundColor: COLORS.canceled },
    ];

    charts.daily = new Chart(document.getElementById('dailyChart'), {
      type: 'bar',
      data: { labels: dates, datasets },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, padding: 12, font: { size: 11 } } } },
        scales: {
          x: { stacked: true, grid: { display: false }, ticks: { font: { size: 10 } } },
          y: { stacked: true, beginAtZero: true, ticks: { stepSize: 1, font: { size: 10 } } }
        }
      }
    });
  }

  function renderStatusChart(dist) {
    if (charts.status) charts.status.destroy();
    const labels = ['Pending', 'Confirmed', 'Completed', 'Canceled'];
    const values = [dist.pending, dist.confirmed, dist.completed, dist.canceled];
    const colors = [COLORS.pending, COLORS.confirmed, COLORS.completed, COLORS.canceled];

    charts.status = new Chart(document.getElementById('statusChart'), {
      type: 'doughnut',
      data: {
        labels,
        datasets: [{ data: values, backgroundColor: colors, borderWidth: 0 }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '65%',
        plugins: {
          legend: { position: 'bottom', labels: { boxWidth: 12, padding: 10, font: { size: 11 } } }
        }
      }
    });
  }

  function renderDoctorChart(stats) {
    if (charts.doctor) charts.doctor.destroy();
    const names = stats.map(d => d.doctor_name.length > 12 ? d.doctor_name.slice(0,12)+'…' : d.doctor_name);
    const total = stats.map(d => +d.total);
    const completed = stats.map(d => +d.completed);
    const colors = stats.map((_, i) => {
      const palette = [COLORS.rose, COLORS.blush, COLORS.sage, COLORS.lav, COLORS.deep];
      return palette[i % palette.length];
    });

    charts.doctor = new Chart(document.getElementById('doctorChart'), {
      type: 'bar',
      data: {
        labels: names,
        datasets: [
          { label: 'Total', data: total, backgroundColor: colors, borderRadius: 4 }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        indexAxis: 'y',
        plugins: { legend: { display: false } },
        scales: {
          x: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 10 } } },
          y: { grid: { display: false }, ticks: { font: { size: 10 } } }
        }
      }
    });
  }

  function renderTopDoctors(doctors) {
    const el = document.getElementById('topDoctorsList');
    if (!doctors.length) {
      el.innerHTML = '<p class="text-muted text-center py-4">Belum ada data.</p>';
      return;
    }
    const max = Math.max(...doctors.map(d => +d.total));
    el.innerHTML = doctors.map((d, i) => {
      const pct = (d.total / max * 100).toFixed(0);
      return `
        <div class="mb-3">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <small class="fw-semibold" style="color:var(--deep)">${i+1}. ${d.doctor_name}</small>
            <small class="fw-bold" style="color:var(--rose)">${d.total}</small>
          </div>
          <div style="height:6px;background:var(--blush-bg,#FCEEF2);border-radius:4px;overflow:hidden">
            <div style="height:100%;width:${pct}%;background:var(--rose,#8B4C5C);border-radius:4px;transition:width 0.6s"></div>
          </div>
        </div>
      `;
    }).join('');
  }

  loadStats();
  setInterval(loadStats, 60000);
  </script>
</body>
</html>
