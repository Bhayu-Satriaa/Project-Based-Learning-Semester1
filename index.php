<?php
session_start();
include 'connection.php';

$result_doctors = mysqli_query($conn, 'SELECT doctor_id, doctor_name FROM doctors ORDER BY doctor_name ASC');
$doctors = [];
while ($doc = mysqli_fetch_assoc($result_doctors)) {
    $doctors[] = $doc;
}
$doctors_json = json_encode($doctors);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Materna — Klinik Ibu & Anak</title>
  <link href="assets/main.css" rel="stylesheet">
</head>
<body>

<div id="toast"></div>

<div class="profile-menu" id="profileMenu">
  <button class="pm-item" onclick="showPage('appointments')">📅 Janji Temu Saya</button>
  <button class="pm-item" onclick="showPage('medical-records')">📋 Rekam Medis Saya</button>
  <div class="pm-divider"></div>
  <button class="pm-item danger" onclick="doLogout()">🚪 Keluar</button>
</div>

<nav id="mainNav">
  <div class="logo" onclick="showPage('home')">
    <span class="logo-r">M</span><span class="logo-b">ater</span><span class="logo-r">na</span>
  </div>
  <div class="nav-center">
    <button class="nav-link active" data-page="home"     onclick="showPage('home')">Beranda</button>
    <button class="nav-link"        data-page="about"    onclick="showPage('about')">Tentang</button>
    <button class="nav-link"        data-page="services" onclick="showPage('services')">Layanan</button>
    <button class="nav-link"        data-page="contact"  onclick="showPage('contact')">Kontak</button>
  </div>
  <div class="nav-right" id="navRight">
    <button class="btn btn-ghost btn-sm" onclick="openModal('loginModal')">Masuk</button>
    <button class="btn btn-primary btn-sm" onclick="showPage('contact')">Buat Janji</button>
  </div>
  <button class="hamburger" id="hamburgerBtn" onclick="toggleMobileNav()">
    <span></span><span></span><span></span>
  </button>
</nav>

<div class="mobile-nav" id="mobileNav">
  <button class="nav-link" onclick="showPage('home');closeMobileNav()">Beranda</button>
  <button class="nav-link" onclick="showPage('about');closeMobileNav()">Tentang</button>
  <button class="nav-link" onclick="showPage('services');closeMobileNav()">Layanan</button>
  <button class="nav-link" onclick="showPage('contact');closeMobileNav()">Kontak</button>
  <div style="height:1px;background:var(--border);margin:8px 0"></div>
  <div id="mobileAuthBtns">
    <button class="btn btn-primary btn-sm" style="width:100%;justify-content:center;border-radius:12px" onclick="openModal('loginModal');closeMobileNav()">Masuk / Daftar</button>
  </div>
</div>

<div class="overlay" id="loginModal">
  <div class="modal" style="position:relative">
    <button class="modal-close" onclick="closeModal('loginModal')">✕</button>
    <div class="tabs">
      <button class="tab-btn active" id="tabLogin"    onclick="switchTab('login')">Masuk</button>
      <button class="tab-btn"        id="tabRegister" onclick="switchTab('register')">Daftar</button>
    </div>
    <div id="formLogin">
      <h2>Selamat datang 👋</h2>
      <p class="modal-sub">Masuk untuk mengelola janji temu Anda.</p>
      <div class="form-col">
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" class="form-input" id="loginEmail" placeholder="ibu@email.com">
        </div>
        <div class="form-group">
          <label class="form-label">Kata Sandi</label>
          <div class="input-wrap">
            <input type="password" class="form-input" id="loginPass" placeholder="••••••••">
            <button class="eye-btn" onclick="togglePass('loginPass',this)">👁</button>
          </div>
        </div>
        <button class="btn btn-primary btn-md" style="width:100%;justify-content:center" id="loginBtn" onclick="doLogin()">Masuk</button>
        <p style="font-size:12px;color:var(--muted);text-align:center">
          Belum punya akun? <span style="color:var(--rose);cursor:pointer;font-weight:600" onclick="switchTab('register')">Daftar sekarang</span>
        </p>
      </div>
    </div>
    <div id="formRegister" style="display:none">
      <h2>Buat Akun Baru</h2>
      <p class="modal-sub">Daftar untuk mulai membuat janji temu.</p>
      <div class="form-col">
        <div class="form-group">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" class="form-input" id="regName" placeholder="Nama ibu">
        </div>
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" class="form-input" id="regEmail" placeholder="ibu@email.com">
        </div>
        <div class="form-group">
          <label class="form-label">No. WhatsApp</label>
          <input type="tel" class="form-input" id="regPhone" placeholder="+62 8xx-xxxx-xxxx">
        </div>
        <div class="form-group">
          <label class="form-label">Kata Sandi</label>
          <div class="input-wrap">
            <input type="password" class="form-input" id="regPass" placeholder="Minimal 6 karakter">
            <button class="eye-btn" onclick="togglePass('regPass',this)">👁</button>
          </div>
        </div>
        <button class="btn btn-primary btn-md" style="width:100%;justify-content:center" id="regBtn" onclick="doRegister()">Buat Akun</button>
        <p style="font-size:12px;color:var(--muted);text-align:center">
          Sudah punya akun? <span style="color:var(--rose);cursor:pointer;font-weight:600" onclick="switchTab('login')">Masuk</span>
        </p>
      </div>
    </div>
  </div>
</div>

<div class="overlay" id="apptModal">
  <div class="modal" style="max-width:520px;position:relative">
    <button class="modal-close" onclick="closeModal('apptModal')">✕</button>
    <h2 id="apptModalTitle">Buat Janji Temu</h2>
    <p class="modal-sub">Isi form berikut untuk membuat janji dengan tim kami.</p>
    <input type="hidden" id="apptEditId">
    <div class="form-col">
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Pilih Dokter</label>
          <select class="form-select" id="apptDoctor">
            <option value="">Pilih dokter…</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Usia Kehamilan (minggu)</label>
          <input type="number" class="form-input" id="apptWeeks" placeholder="cth: 20" min="1" max="42">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Pilih Layanan</label>
          <select class="form-select" id="apptService">
            <option value="">Pilih layanan…</option>
            <option>Pemeriksaan Rutin</option>
            <option>Kelas Prenatal</option>
            <option>Konsultasi Gizi</option>
            <option>Pemantauan Risiko Tinggi</option>
            <option>Pendampingan Persalinan</option>
            <option>Perawatan Pasca Melahirkan</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Tanggal Janji</label>
          <input type="date" class="form-input" id="apptDate">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Jam</label>
          <select class="form-select" id="apptTime">
            <option value="">Pilih jam…</option>
            <option>08:00</option><option>09:00</option><option>10:00</option>
            <option>11:00</option><option>13:00</option><option>14:00</option>
            <option>15:00</option><option>16:00</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Catatan (opsional)</label>
          <textarea class="form-textarea" id="apptNote" placeholder="Keluhan atau pertanyaan untuk dokter…"></textarea>
        </div>
      </div>
      <button class="btn btn-primary btn-md" style="width:100%;justify-content:center" id="apptSaveBtn" onclick="saveAppointment()">Simpan Janji</button>
    </div>
  </div>
</div>

<div class="overlay" id="confirmModal">
  <div class="modal confirm-modal" style="position:relative">
    <button class="modal-close" onclick="closeModal('confirmModal')">✕</button>
    <div class="ci">🗑️</div>
    <h3>Batalkan Janji?</h3>
    <p>Janji ini akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.</p>
    <div class="btn-row">
      <button class="btn btn-outline btn-md" onclick="closeModal('confirmModal')">Tidak, Kembali</button>
      <button class="btn btn-danger btn-md" id="confirmDeleteBtn" onclick="confirmDelete()">Ya, Batalkan</button>
    </div>
  </div>
</div>

<div class="overlay" id="successModal">
  <div class="modal confirm-modal" style="position:relative">
    <button class="modal-close" onclick="closeModal('successModal')">✕</button>
    <div class="ci">✅</div>
    <h3>Janji Berhasil Dibuat!</h3>
    <p>Nomor antrian Anda:</p>
    <div id="ticketDisplay" style="font-family:monospace;font-size:1.6rem;font-weight:700;color:var(--rose);background:var(--blush-bg);border-radius:14px;padding:16px;margin:16px 0;letter-spacing:2px;"></div>
    <p style="font-size:12px;color:var(--muted);margin-bottom:20px">Simpan nomor tiket ini. Staf kami akan segera menghubungi Anda.</p>
    <button class="btn btn-primary btn-md" style="width:100%;justify-content:center" onclick="closeModal('successModal')">OK, Mengerti</button>
  </div>
</div>

<div id="page-home" class="page active">
  <div class="hero">
    <div class="hero-left">
      <div class="badge">🌸 Klinik Ibu & Anak Terpercaya</div>
      <h1 class="hero-title">Menemani <em>Setiap Langkah</em><br>Perjalanan Kehamilan Anda</h1>
      <p class="hero-sub">Dari trimester pertama hingga pasca persalinan — tim dokter spesialis kami hadir dengan pelayanan penuh kasih dan teknologi terkini.</p>
      <div class="hero-btns">
        <button class="btn btn-primary btn-md" onclick="showPage('contact')">🗓 Buat Janji Sekarang</button>
        <button class="btn btn-outline btn-md" onclick="showPage('services')">Lihat Layanan</button>
      </div>
    </div>
    <div class="hero-right">
      <div class="hero-illus"><span class="big-icon">🤰</span></div>
      <div class="hero-stat-card hs1"><div class="num">5.000+</div><div class="lbl">Ibu dilayani</div></div>
      <div class="hero-stat-card hs2"><div class="num">4.9 ⭐</div><div class="lbl">Rating pasien</div></div>
    </div>
  </div>
  <div class="stats-row">
    <div class="stat-item"><div class="n">5.000+</div><div class="l">Ibu Hamil Dilayani</div></div>
    <div class="stat-item"><div class="n">12+</div><div class="l">Dokter Spesialis</div></div>
    <div class="stat-item"><div class="n">15 Thn</div><div class="l">Pengalaman Klinik</div></div>
    <div class="stat-item"><div class="n">4.9★</div><div class="l">Rating Kepuasan</div></div>
  </div>
  <div class="section">
    <div class="section-header">
      <span class="section-tag">Layanan Unggulan</span>
      <h2 class="section-title">Perawatan Terbaik untuk Anda</h2>
      <p class="section-desc">Layanan komprehensif dari awal kehamilan hingga pasca persalinan.</p>
    </div>
    <div class="services-grid">
      <div class="service-card" onclick="showPage('services')">
        <div class="sc-icon rose">🍼</div>
        <h3>Pemeriksaan Rutin</h3>
        <p>USG 2D/3D/4D, cek laboratorium, dan konsultasi spesialis kandungan setiap trimester.</p>
      </div>
      <div class="service-card" onclick="showPage('services')">
        <div class="sc-icon sage">💪</div>
        <h3>Kelas Prenatal</h3>
        <p>Edukasi dan senam hamil untuk mempersiapkan persalinan yang lancar dan nyaman.</p>
      </div>
      <div class="service-card" onclick="showPage('services')">
        <div class="sc-icon lav">🍽️</div>
        <h3>Konsultasi Gizi</h3>
        <p>Program nutrisi personal untuk memastikan kebutuhan gizi ibu dan janin terpenuhi optimal.</p>
      </div>
    </div>
    <div style="text-align:center;margin-top:24px">
      <button class="btn btn-outline btn-md" onclick="showPage('services')">Lihat Semua Layanan →</button>
    </div>
  </div>
  <div class="section-full">
    <div class="section" style="padding-top:0;padding-bottom:0">
      <div class="section-header">
        <span class="section-tag">Testimoni</span>
        <h2 class="section-title">Cerita dari Para Ibu</h2>
      </div>
      <div class="testi-grid">
        <div class="testi-card">
          <div class="testi-stars">★★★★★</div>
          <p class="testi-text">"Dokter dan bidannya sangat sabar dan ramah. Saya merasa nyaman dan tenang sepanjang kehamilan."</p>
          <div class="testi-author"><div class="testi-ava">👩</div><div><div class="testi-name">Siti Rahayu</div><div class="testi-week">Hamil 36 minggu</div></div></div>
        </div>
        <div class="testi-card">
          <div class="testi-stars">★★★★★</div>
          <p class="testi-text">"Fasilitas modern dan bersih. Sistem janji online sangat memudahkan, tidak perlu antri lama."</p>
          <div class="testi-author"><div class="testi-ava">👩‍🦱</div><div><div class="testi-name">Dewi Lestari</div><div class="testi-week">Pasca melahirkan</div></div></div>
        </div>
        <div class="testi-card">
          <div class="testi-stars">★★★★★</div>
          <p class="testi-text">"Kelas prenatal-nya sangat informatif. Saya jadi lebih siap menghadapi persalinan pertama saya."</p>
          <div class="testi-author"><div class="testi-ava">👩‍🦰</div><div><div class="testi-name">Ani Wijaya</div><div class="testi-week">Hamil 28 minggu</div></div></div>
        </div>
      </div>
    </div>
  </div>
  <div class="section">
    <div class="cta-banner">
      <div><h3>Siap Memulai Perjalanan Sehat?</h3><p>Buat janji temu sekarang dan rasakan perbedaannya.</p></div>
      <button class="btn btn-white btn-lg" onclick="showPage('contact')">Buat Janji Temu →</button>
    </div>
  </div>
</div>

<div id="page-about" class="page">
  <div style="background:linear-gradient(to right,#FFF5F0,#FCEEF2);padding:48px 20px;text-align:center">
    <span class="section-tag">Tentang Kami</span>
    <h1 style="font-size:28px;font-weight:600;color:var(--deep);margin-bottom:10px">Mengenal Materna Lebih Dekat</h1>
    <p style="font-size:13px;color:var(--muted);max-width:520px;margin:0 auto;line-height:1.7">Klinik kesehatan maternal berdiri sejak 2010, melayani ribuan keluarga dengan standar medis tertinggi.</p>
  </div>
  <div class="section">
    <div class="about-grid">
      <div>
        <span class="section-tag">Visi & Misi</span>
        <h2 class="section-title">Kehamilan yang Sehat dan Bahagia</h2>
        <p style="font-size:13px;color:var(--muted);line-height:1.8;margin-bottom:12px">Kami percaya setiap ibu berhak mendapatkan perawatan terbaik. Dengan dokter spesialis dan fasilitas modern, kami siap mendampingi setiap langkah perjalanan Anda.</p>
        <p style="font-size:13px;color:var(--muted);line-height:1.8">Materna hadir dengan pendekatan holistik yang memperhatikan kesehatan fisik, mental, dan emosional ibu hamil.</p>
      </div>
      <div class="about-img">❤️</div>
    </div>
  </div>
  <div class="section-full" style="padding:40px 16px">
    <div style="max-width:1200px;margin:0 auto">
      <div class="section-header">
        <span class="section-tag">Nilai Kami</span>
        <h2 class="section-title">Fondasi Pelayanan Kami</h2>
      </div>
      <div class="values-grid">
        <div class="value-card v1">
          <div class="value-icon vi1">❤️</div><h4>Empati</h4>
          <p>Kami mendengarkan setiap kekhawatiran ibu dengan penuh perhatian dan dukungan emosional yang tulus.</p>
        </div>
        <div class="value-card v2">
          <div class="value-icon vi2">🏆</div><h4>Profesionalisme</h4>
          <p>Tim dokter dan bidan bersertifikat internasional dengan pengalaman bertahun-tahun di bidang kebidanan.</p>
        </div>
        <div class="value-card v3">
          <div class="value-icon vi3">🛡️</div><h4>Keamanan</h4>
          <p>Standar keselamatan tertinggi diterapkan di setiap prosedur untuk memastikan keselamatan ibu dan bayi.</p>
        </div>
      </div>
    </div>
  </div>
  <div class="section">
    <span class="section-tag">Tim Dokter</span>
    <h2 class="section-title">Dokter Spesialis Kami</h2>
    <div class="doctors-grid" style="margin-top:24px">
      <div class="doctor-card">
        <div class="doc-photo dp1">👩‍⚕️</div>
        <div class="doc-info"><h4>dr. Anisa Rahayu, SpOG</h4><div class="spec">Spesialis Kandungan</div><div class="exp">⭐ 4.9 · 10 tahun pengalaman</div></div>
      </div>
      <div class="doctor-card">
        <div class="doc-photo dp2">👨‍⚕️</div>
        <div class="doc-info"><h4>dr. Bayu Pratama, SpA</h4><div class="spec">Spesialis Anak</div><div class="exp">⭐ 4.8 · 8 tahun pengalaman</div></div>
      </div>
      <div class="doctor-card">
        <div class="doc-photo dp3">👩‍⚕️</div>
        <div class="doc-info"><h4>dr. Sari Dewi, M.Gz</h4><div class="spec">Ahli Gizi Maternal</div><div class="exp">⭐ 4.9 · 6 tahun pengalaman</div></div>
      </div>
    </div>
  </div>
</div>

<div id="page-services" class="page">
  <div style="background:linear-gradient(to right,#FFF5F0,#FCEEF2);padding:48px 20px;text-align:center">
    <span class="section-tag">Layanan Kami</span>
    <h1 style="font-size:28px;font-weight:600;color:var(--deep);margin-bottom:10px">Perawatan Lengkap untuk Ibu & Bayi</h1>
    <p style="font-size:13px;color:var(--muted);max-width:520px;margin:0 auto;line-height:1.7">Berbagai layanan komprehensif dari awal kehamilan hingga perawatan pasca persalinan.</p>
  </div>
  <div class="section">
    <div class="services-full-grid">
      <div class="sf-card">
        <div class="sf-icon" style="background:var(--blush-bg)">🍼</div>
        <div><h3>Pemeriksaan Kehamilan Rutin</h3><p>USG 2D/3D/4D, pemeriksaan laboratorium, dan konsultasi dokter spesialis kandungan secara berkala setiap trimester.</p></div>
      </div>
      <div class="sf-card">
        <div class="sf-icon" style="background:var(--sage-bg)">💪</div>
        <div><h3>Kelas Prenatal & Senam Hamil</h3><p>Program edukasi dan latihan fisik khusus ibu hamil untuk mempersiapkan proses persalinan yang lancar dan nyaman.</p></div>
      </div>
      <div class="sf-card">
        <div class="sf-icon" style="background:var(--lav-bg)">🍽️</div>
        <div><h3>Konsultasi Gizi & Nutrisi</h3><p>Program nutrisi personal oleh ahli gizi untuk memastikan kebutuhan gizi ibu dan janin terpenuhi secara optimal.</p></div>
      </div>
      <div class="sf-card">
        <div class="sf-icon" style="background:var(--blush-bg)">📊</div>
        <div><h3>Pemantauan Risiko Tinggi</h3><p>Monitoring ketat untuk kehamilan berisiko tinggi seperti preeklampsia, diabetes gestasional, dan kehamilan ganda.</p></div>
      </div>
      <div class="sf-card">
        <div class="sf-icon" style="background:var(--sage-bg)">👶</div>
        <div><h3>Pendampingan Persalinan</h3><p>Tim bidan dan dokter siap mendampingi proses persalinan normal maupun caesar dengan protokol keselamatan tertinggi.</p></div>
      </div>
      <div class="sf-card">
        <div class="sf-icon" style="background:var(--lav-bg)">🤝</div>
        <div><h3>Perawatan Pasca Melahirkan</h3><p>Konseling laktasi, kontrol nifas, dan dukungan psikologis untuk ibu baru agar masa pemulihan berjalan optimal.</p></div>
      </div>
    </div>
    <div class="cta-banner" style="margin-top:32px">
      <div><h3>Butuh Informasi Lebih Lanjut?</h3><p>Konsultasikan kebutuhan Anda dengan tim kami secara gratis.</p></div>
      <button class="btn btn-white btn-lg" onclick="showPage('contact')">Hubungi Kami →</button>
    </div>
  </div>
</div>

<div id="page-contact" class="page">
  <div style="background:linear-gradient(to right,#FFF5F0,#FCEEF2);padding:48px 20px;text-align:center">
    <span class="section-tag">Hubungi Kami</span>
    <h1 style="font-size:28px;font-weight:600;color:var(--deep);margin-bottom:10px">Kami Siap Membantu Anda</h1>
    <p style="font-size:13px;color:var(--muted);max-width:520px;margin:0 auto;line-height:1.7">Jangan ragu untuk menghubungi tim kami. Kami dengan senang hati menjawab pertanyaan Anda.</p>
  </div>
  <div class="section">
    <div class="contact-grid">
      <div>
        <h2 style="font-size:18px;font-weight:600;color:var(--deep);margin-bottom:20px">Informasi Klinik</h2>
        <div class="contact-card">
          <div class="cc-icon cc-rose">✉️</div>
          <div><h4>Email</h4><p>info@materna.id</p><p>Balasan dalam 2–4 jam kerja</p></div>
        </div>
        <div class="contact-card">
          <div class="cc-icon cc-sage">📱</div>
          <div><h4>Telepon / WhatsApp</h4><p>+62 812-3456-7890</p><p>Senin–Sabtu, 08.00–20.00</p></div>
        </div>
        <div class="contact-card">
          <div class="cc-icon cc-lav">📍</div>
          <div><h4>Alamat Klinik</h4><p>Jl. Samratulangi, Tepi Sungai Keledang</p><p>Sendawar, Kalimantan Timur</p></div>
        </div>
        <div class="map-box">
          <div style="text-align:center;color:var(--sage)"><div style="font-size:32px">🗺️</div><p style="font-size:12px;font-weight:600;margin-top:4px">Peta Lokasi Klinik Materna</p><p style="font-size:11px;color:var(--muted)">Jl. Samratulangi, Sendawar</p></div>
        </div>
      </div>
      <div id="apptFormArea"></div>
    </div>
  </div>
</div>

<div id="page-appointments" class="page">
  <div class="section">
    <div class="appts-header">
      <h2>📅 Janji Temu Saya</h2>
      <button class="btn btn-primary btn-md" onclick="openAddAppt()">+ Buat Janji Baru</button>
    </div>
    <div id="apptList"></div>
  </div>
</div>

<div id="page-medical-records" class="page">
  <div class="section">
    <div class="appts-header">
      <h2>📋 Rekam Medis Saya</h2>
    </div>
    <div id="medicalRecordsList"></div>
  </div>
</div>

<footer>
  <div class="footer-inner">
    <div class="footer-grid">
      <div class="footer-brand">
        <span class="logo"><span class="logo-r">M</span><span class="logo-b">ater</span><span class="logo-r">na</span></span>
        <p>Klinik kesehatan maternal dan anak yang hadir dengan standar terbaik untuk mendampingi perjalanan kehamilan Anda.</p>
      </div>
      <div class="footer-col">
        <h5>NAVIGASI</h5>
        <a onclick="showPage('home')">Beranda</a>
        <a onclick="showPage('about')">Tentang Kami</a>
        <a onclick="showPage('services')">Layanan</a>
        <a onclick="showPage('contact')">Kontak</a>
      </div>
      <div class="footer-col">
        <h5>LAYANAN</h5>
        <a>Pemeriksaan Rutin</a>
        <a>Kelas Prenatal</a>
        <a>Konsultasi Gizi</a>
        <a>Pendampingan Persalinan</a>
      </div>
      <div class="footer-col">
        <h5>KONTAK</h5>
        <a>info@materna.id</a>
        <a>+62 812-3456-7890</a>
        <a>Jl. Samratulangi, Sendawar</a>
        <a>Kalimantan Timur</a>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© 2025 Materna. All Rights Reserved</p>
      <p>Made with ❤️ for maternal healthcare</p>
    </div>
  </div>
</footer>

<script>
const DOCTORS = <?= $doctors_json ?>;
let currentUser = null;
let deleteTarget = null;

checkSession();

function checkSession() {
  fetch('api/auth.php?action=check')
    .then(r => r.json())
    .then(data => {
      if (data.logged_in) {
        currentUser = data.patient;
        updateNavUI();
        renderApptFormArea();
      }
    });
}

function setMinDate() {
  const today = new Date().toISOString().split('T')[0];
  document.getElementById('apptDate').min = today;
}

function showPage(page) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  const el = document.getElementById('page-' + page);
  if (el) el.classList.add('active');
  document.querySelectorAll('.nav-link').forEach(l => {
    l.classList.toggle('active', l.dataset.page === page);
  });
  window.scrollTo({ top: 0, behavior: 'smooth' });
  if (page === 'contact') renderApptFormArea();
  if (page === 'appointments') {
    if (!currentUser) { showPage('home'); openModal('loginModal'); return; }
    renderApptList();
  }
  if (page === 'medical-records') {
    if (!currentUser) { showPage('home'); openModal('loginModal'); return; }
    renderMedicalRecords();
  }
}

function toggleMobileNav() { document.getElementById('mobileNav').classList.toggle('open'); }
function closeMobileNav() { document.getElementById('mobileNav').classList.remove('open'); }

document.addEventListener('click', e => {
  const nav = document.getElementById('mobileNav');
  const btn = document.getElementById('hamburgerBtn');
  const pm  = document.getElementById('profileMenu');
  if (nav.classList.contains('open') && !nav.contains(e.target) && !btn.contains(e.target)) nav.classList.remove('open');
  if (pm.classList.contains('open') && !pm.contains(e.target)) pm.classList.remove('open');
});

function openModal(id) { document.getElementById(id).classList.add('open'); document.body.style.overflow = 'hidden'; }
function closeModal(id) { document.getElementById(id).classList.remove('open'); document.body.style.overflow = ''; }
document.querySelectorAll('.overlay').forEach(o => {
  o.addEventListener('click', e => { if(e.target === o) closeModal(o.id); });
});

function updateNavUI() {
  const navRight = document.getElementById('navRight');
  const mobileAuth = document.getElementById('mobileAuthBtns');
  if (currentUser) {
    const initials = currentUser.name.split(' ').map(n=>n[0]).join('').toUpperCase().slice(0,2);
    navRight.innerHTML = `<button class="user-chip" onclick="toggleProfileMenu()"><div class="user-avatar">${initials}</div><span>${currentUser.name.split(' ')[0]}</span><span style="font-size:10px;color:var(--muted)">▾</span></button>`;
    mobileAuth.innerHTML = `<div style="display:flex;gap:8px;flex-wrap:wrap"><button class="btn btn-ghost btn-sm" style="flex:1;border-radius:12px;justify-content:center" onclick="showPage('appointments');closeMobileNav()">📅 Janji Saya</button><button class="btn btn-ghost btn-sm" style="flex:1;border-radius:12px;justify-content:center" onclick="showPage('medical-records');closeMobileNav()">📋 Rekam Medis</button><button class="btn btn-outline btn-sm" style="flex:1;border-radius:12px;justify-content:center" onclick="doLogout()">Keluar</button></div>`;
  } else {
    navRight.innerHTML = `<button class="btn btn-ghost btn-sm" onclick="openModal('loginModal')">Masuk</button><button class="btn btn-primary btn-sm" onclick="showPage('contact')">Buat Janji</button>`;
    mobileAuth.innerHTML = `<button class="btn btn-primary btn-sm" style="width:100%;justify-content:center;border-radius:12px" onclick="openModal('loginModal');closeMobileNav()">Masuk / Daftar</button>`;
  }
}

function toggleProfileMenu() { document.getElementById('profileMenu').classList.toggle('open'); }

function switchTab(tab) {
  document.getElementById('formLogin').style.display = tab === 'login' ? '' : 'none';
  document.getElementById('formRegister').style.display = tab === 'register' ? '' : 'none';
  document.getElementById('tabLogin').classList.toggle('active', tab === 'login');
  document.getElementById('tabRegister').classList.toggle('active', tab === 'register');
}

function togglePass(id, btn) {
  const el = document.getElementById(id);
  el.type = el.type === 'password' ? 'text' : 'password';
  btn.textContent = el.type === 'password' ? '👁' : '🙈';
}

async function doLogin() {
  const email = document.getElementById('loginEmail').value.trim();
  const pass  = document.getElementById('loginPass').value;
  if (!email || !pass) { toast('Isi semua kolom terlebih dahulu.', 'error'); return; }

  const fd = new FormData();
  fd.append('email', email);
  fd.append('password', pass);

  try {
    const r = await fetch('api/auth.php?action=login', { method: 'POST', body: fd });
    const data = await r.json();
    if (data.success) {
      currentUser = data.patient;
      updateNavUI();
      renderApptFormArea();
      closeModal('loginModal');
      toast('Selamat datang kembali, ' + currentUser.name.split(' ')[0] + '! 👋', 'success');
    } else {
      toast(data.error || 'Login gagal.', 'error');
    }
  } catch(e) {
    toast('Terjadi kesalahan. Coba lagi.', 'error');
  }
}

async function doRegister() {
  const name  = document.getElementById('regName').value.trim();
  const email = document.getElementById('regEmail').value.trim();
  const phone = document.getElementById('regPhone').value.trim();
  const pass  = document.getElementById('regPass').value;

  if (!name || !email || !pass) { toast('Isi semua kolom yang wajib diisi.', 'error'); return; }
  if (pass.length < 6) { toast('Kata sandi minimal 6 karakter.', 'error'); return; }

  const fd = new FormData();
  fd.append('name', name);
  fd.append('email', email);
  fd.append('phone', phone);
  fd.append('password', pass);

  try {
    const r = await fetch('api/auth.php?action=register', { method: 'POST', body: fd });
    const data = await r.json();
    if (data.success) {
      currentUser = data.patient;
      updateNavUI();
      renderApptFormArea();
      closeModal('loginModal');
      toast('Akun berhasil dibuat! Selamat datang, ' + name.split(' ')[0] + '! 🎉', 'success');
    } else {
      toast(data.error || 'Gagal mendaftar.', 'error');
    }
  } catch(e) {
    toast('Terjadi kesalahan. Coba lagi.', 'error');
  }
}

async function doLogout() {
  await fetch('api/auth.php?action=logout', { method: 'POST' });
  currentUser = null;
  updateNavUI();
  renderApptFormArea();
  document.getElementById('profileMenu').classList.remove('open');
  showPage('home');
  toast('Anda telah keluar.', 'success');
}

function renderApptFormArea() {
  const area = document.getElementById('apptFormArea');
  if (!area) return;

  if (!currentUser) {
    area.innerHTML = `<div class="login-wall"><div class="lw-icon">🔒</div><h3>Login untuk Membuat Janji</h3><p>Anda perlu masuk atau membuat akun terlebih dahulu untuk mengisi formulir janji temu.</p><div class="btn-group"><button class="btn btn-primary btn-md" onclick="openModal('loginModal')">Masuk Sekarang</button><button class="btn btn-outline btn-md" onclick="switchTab('register');openModal('loginModal')">Daftar Akun Baru</button></div></div>`;
  } else {
    const docs = DOCTORS.map(d => `<option value="${d.doctor_id}">${d.doctor_name}</option>`).join('');
    area.innerHTML = `<div class="appt-box"><h3>Buat Janji Temu</h3><p style="font-size:12px;color:var(--muted);margin-bottom:20px">Halo, <strong style="color:var(--rose)">${currentUser.name.split(' ')[0]}</strong>! Isi form di bawah ini.</p><div class="form-col"><div class="form-row"><div class="form-group"><label class="form-label">Pilih Dokter</label><select class="form-select" id="qApptDoctor"><option value="">Pilih dokter…</option>${docs}</select></div><div class="form-group"><label class="form-label">Usia Kehamilan (minggu)</label><input type="number" class="form-input" id="qApptWeeks" placeholder="cth: 20" min="1" max="42"></div></div><div class="form-row"><div class="form-group"><label class="form-label">Pilih Layanan</label><select class="form-select" id="qApptService"><option value="">Pilih layanan…</option><option>Pemeriksaan Rutin</option><option>Kelas Prenatal</option><option>Konsultasi Gizi</option><option>Pemantauan Risiko Tinggi</option><option>Pendampingan Persalinan</option><option>Perawatan Pasca Melahirkan</option></select></div><div class="form-group"><label class="form-label">Tanggal Janji</label><input type="date" class="form-input" id="qApptDate" min="${new Date().toISOString().split('T')[0]}"></div></div><div class="form-row"><div class="form-group"><label class="form-label">Jam</label><select class="form-select" id="qApptTime"><option value="">Pilih jam…</option><option>08:00</option><option>09:00</option><option>10:00</option><option>11:00</option><option>13:00</option><option>14:00</option><option>15:00</option><option>16:00</option></select></div><div class="form-group"><label class="form-label">Catatan (opsional)</label><textarea class="form-textarea" id="qApptNote" placeholder="Keluhan atau pertanyaan untuk dokter…"></textarea></div></div><button class="btn btn-primary btn-md" style="width:100%;justify-content:center" onclick="submitQuickAppt()">🗓 Kirim Permintaan Janji</button></div></div>`;
  }
}

async function submitQuickAppt() {
  const doctor = document.getElementById('qApptDoctor').value;
  const weeks  = document.getElementById('qApptWeeks').value;
  const service= document.getElementById('qApptService').value;
  const date   = document.getElementById('qApptDate').value;
  const time   = document.getElementById('qApptTime').value;
  const note   = document.getElementById('qApptNote').value;

  if (!doctor) { toast('Pilih dokter terlebih dahulu.', 'error'); return; }
  if (!service){ toast('Pilih layanan terlebih dahulu.', 'error'); return; }
  if (!date)   { toast('Pilih tanggal janji.', 'error'); return; }
  if (!time)   { toast('Pilih jam janji.', 'error'); return; }

  const fd = new FormData();
  fd.append('doctor_id', doctor);
  fd.append('weeks', weeks);
  fd.append('service', service);
  fd.append('date', date);
  fd.append('time', time);
  fd.append('note', note);

  try {
    const r = await fetch('api/appointments.php?action=create', { method: 'POST', body: fd });
    const data = await r.json();
    if (data.success) {
      document.getElementById('ticketDisplay').textContent = data.ticket;
      closeModal('apptModal');
      openModal('successModal');
      document.getElementById('qApptDoctor').value = '';
      document.getElementById('qApptWeeks').value = '';
      document.getElementById('qApptService').value = '';
      document.getElementById('qApptDate').value = '';
      document.getElementById('qApptTime').value = '';
      document.getElementById('qApptNote').value = '';
    } else {
      toast(data.error || 'Gagal membuat janji.', 'error');
    }
  } catch(e) {
    toast('Terjadi kesalahan. Coba lagi.', 'error');
  }
}

async function renderApptList() {
  const el = document.getElementById('apptList');
  try {
    const r = await fetch('api/appointments.php?action=list');
    const appts = await r.json();
    if (!Array.isArray(appts) || !appts.length) {
      el.innerHTML = `<div class="empty-state"><div class="ei">📭</div><p>Anda belum memiliki janji temu.</p><button class="btn btn-primary btn-md" onclick="openAddAppt()">Buat Janji Pertama</button></div>`;
      return;
    }
    const statusMap = { pending: ['st-pending','Menunggu'], confirmed: ['st-confirmed','Dikonfirmasi'], completed: ['st-done','Selesai'], canceled: ['st-pending','Dibatalkan'] };
    el.innerHTML = `<div class="appt-list">` + appts.map(a => {
      const d = new Date(a.appointment_date + 'T00:00:00');
      const day = d.getDate();
      const mon = d.toLocaleString('id-ID', { month: 'short' });
      const [sc, sl] = statusMap[a.status] || statusMap.pending;
      return `<div class="appt-item"><div class="appt-date-box"><div class="day">${day}</div><div class="mon">${mon}</div></div><div class="appt-info"><h4>${a.doctor_name}</h4><p>🕐 ${a.appointment_time}${a.gestational_weeks ? '  ·  🤰 ' + a.gestational_weeks + ' minggu' : ''}${a.present_condition ? '  ·  📝 ' + a.present_condition.slice(0,40) + (a.present_condition.length>40?'…':'') : ''}</p></div><span class="appt-status ${sc}">${sl}</span><div class="appt-actions"><button class="btn btn-ghost btn-sm" onclick="openEditAppt(${a.appointment_id})">✏️ Edit</button><button class="btn btn-danger btn-sm" onclick="askDelete(${a.appointment_id})">🗑 Hapus</button></div></div>`;
    }).join('') + `</div>`;
  } catch(e) {
    el.innerHTML = `<div class="empty-state"><p>Gagal memuat data.</p></div>`;
  }
}

function openAddAppt() {
  document.getElementById('apptModalTitle').textContent = 'Buat Janji Temu';
  document.getElementById('apptEditId').value = '';
  document.getElementById('apptDoctor').value = '';
  document.getElementById('apptWeeks').value = '';
  document.getElementById('apptService').value = '';
  document.getElementById('apptDate').value = '';
  document.getElementById('apptTime').value = '';
  document.getElementById('apptNote').value = '';
  populateDoctorSelect('apptDoctor');
  openModal('apptModal');
}

function populateDoctorSelect(id) {
  const sel = document.getElementById(id);
  sel.innerHTML = '<option value="">Pilih dokter…</option>';
  DOCTORS.forEach(d => {
    sel.innerHTML += `<option value="${d.doctor_id}">${d.doctor_name}</option>`;
  });
}

async function openEditAppt(id) {
  try {
    const r = await fetch('api/appointments.php?action=list');
    const appts = await r.json();
    const appt = Array.isArray(appts) && appts.find(a => a.appointment_id == id);
    if (!appt) return;

    document.getElementById('apptModalTitle').textContent = 'Edit Janji Temu';
    document.getElementById('apptEditId').value = id;
    populateDoctorSelect('apptDoctor');
    document.getElementById('apptDoctor').value = appt.doctor_id || '';
    document.getElementById('apptWeeks').value = appt.gestational_weeks || '';
    document.getElementById('apptService').value = appt.present_condition || '';
    document.getElementById('apptDate').value = appt.appointment_date || '';
    document.getElementById('apptTime').value = appt.appointment_time || '';
    document.getElementById('apptNote').value = '';
    openModal('apptModal');
  } catch(e) {
    toast('Gagal memuat data janji.', 'error');
  }
}

async function saveAppointment() {
  const editId  = document.getElementById('apptEditId').value;
  const doctor  = document.getElementById('apptDoctor').value;
  const weeks   = document.getElementById('apptWeeks').value;
  const service = document.getElementById('apptService').value;
  const date    = document.getElementById('apptDate').value;
  const time    = document.getElementById('apptTime').value;
  const note    = document.getElementById('apptNote').value;

  if (!doctor) { toast('Pilih dokter terlebih dahulu.', 'error'); return; }
  if (!service){ toast('Pilih layanan terlebih dahulu.', 'error'); return; }
  if (!date)   { toast('Pilih tanggal janji.', 'error'); return; }
  if (!time)   { toast('Pilih jam janji.', 'error'); return; }

  const fd = new FormData();
  fd.append('doctor_id', doctor);
  fd.append('weeks', weeks);
  fd.append('service', service);
  fd.append('date', date);
  fd.append('time', time);
  fd.append('note', note);

  try {
    let r;
    if (editId) {
      fd.append('appt_id', editId);
      r = await fetch('api/appointments.php?action=update', { method: 'POST', body: fd });
    } else {
      r = await fetch('api/appointments.php?action=create', { method: 'POST', body: fd });
    }
    const data = await r.json();
    if (data.success) {
      closeModal('apptModal');
      if (editId) {
        toast('Janji berhasil diperbarui! ✅', 'success');
      } else {
        document.getElementById('ticketDisplay').textContent = data.ticket;
        openModal('successModal');
      }
      renderApptList();
    } else {
      toast(data.error || 'Gagal menyimpan janji.', 'error');
    }
  } catch(e) {
    toast('Terjadi kesalahan. Coba lagi.', 'error');
  }
}

function askDelete(id) {
  deleteTarget = id;
  openModal('confirmModal');
}

async function confirmDelete() {
  if (!deleteTarget) return;
  const fd = new FormData();
  fd.append('appt_id', deleteTarget);

  try {
    const r = await fetch('api/appointments.php?action=delete', { method: 'POST', body: fd });
    const data = await r.json();
    if (data.success) {
      deleteTarget = null;
      closeModal('confirmModal');
      renderApptList();
      toast('Janji telah dibatalkan.', 'success');
    } else {
      toast(data.error || 'Gagal membatalkan.', 'error');
    }
  } catch(e) {
    toast('Terjadi kesalahan.', 'error');
  }
}

async function renderMedicalRecords() {
  const el = document.getElementById('medicalRecordsList');
  try {
    const r = await fetch('api/medical_records.php');
    const data = await r.json();
    if (!data.success || !data.records.length) {
      el.innerHTML = `<div class="empty-state"><div class="ei">📋</div><p>Belum ada rekam medis.</p></div>`;
      return;
    }
    el.innerHTML = `<div style="display:flex;flex-direction:column;gap:16px;">` + data.records.map(r => `
      <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:20px">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
          <div style="display:flex;align-items:center;gap:8px">
            <span style="font-size:18px">📅</span>
            <strong style="color:var(--deep)">${r.visit_date}</strong>
            ${r.doctor_name ? `<span style="color:var(--muted);font-size:12px">· ${r.doctor_name}</span>` : ''}
          </div>
        </div>
        ${r.complaint ? `<div style="margin-bottom:8px"><small style="color:var(--muted);font-weight:600">Keluhan</small><p style="margin:2px 0 0;font-size:13px;color:var(--deep)">${r.complaint}</p></div>` : ''}
        ${r.diagnosis ? `<div style="margin-bottom:8px"><small style="color:var(--muted);font-weight:600">Diagnosa</small><p style="margin:2px 0 0;font-size:13px;color:var(--deep)">${r.diagnosis}</p></div>` : ''}
        ${r.action_taken ? `<div style="margin-bottom:8px"><small style="color:var(--muted);font-weight:600">Tindakan</small><p style="margin:2px 0 0;font-size:13px;color:var(--deep)">${r.action_taken}</p></div>` : ''}
        ${r.prescription ? `<div style="margin-bottom:8px"><small style="color:var(--muted);font-weight:600">Resep Obat</small><p style="margin:2px 0 0;font-size:13px;color:var(--deep)">${r.prescription}</p></div>` : ''}
        ${r.notes ? `<div><small style="color:var(--muted);font-weight:600">Catatan Dokter</small><p style="margin:2px 0 0;font-size:13px;color:var(--deep)">${r.notes}</p></div>` : ''}
      </div>
    `).join('') + `</div>`;
  } catch(e) {
    el.innerHTML = `<div class="empty-state"><p>Gagal memuat rekam medis.</p></div>`;
  }
}

let toastTimer;
function toast(msg, type = 'success') {
  const el = document.getElementById('toast');
  el.textContent = msg;
  el.className = 'show ' + type;
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => { el.className = ''; }, 3500);
}
</script>
</body>
</html>
