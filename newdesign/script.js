
// ─── STATE ───
let currentUser = null;
let deleteTarget  = null;

// Simple in-memory DB (persists in session via localStorage)
const DB = {
  async get(key)      { window.storage.get(key) },
  async set(key, val) { window.storage.set(key, val) },

  async loadUsers()   { return await DB.get('bidanku:users')   || []; },
  async saveUsers(u)  { await DB.set('bidanku:users', u); },
  async loadAppts()   { return await DB.get('bidanku:appts')   || []; },
  async saveAppts(a)  { await DB.set('bidanku:appts', a); },
  async loadSession() { return await DB.get('bidanku:session'); },
  async saveSession(s){ await DB.set('bidanku:session', s); },
}
// ─── INIT ───
window.addEventListener('DOMContentLoaded', () => {
  currentUser = loadSession();
  updateNavUI();
  renderApptFormArea();
  setMinDate();
});

function setMinDate() {
  const today = new Date().toISOString().split('T')[0];
  document.getElementById('apptDate').min = today;
}

// ─── PAGE NAVIGATION ───
function showPage(page) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.getElementById('page-' + page).classList.add('active');
  document.querySelectorAll('.nav-link').forEach(l => {
    l.classList.toggle('active', l.dataset.page === page);
  });
  window.scrollTo({ top: 0, behavior: 'smooth' });
  if (page === 'contact') renderApptFormArea();
  if (page === 'appointments') {
    if (!currentUser) { showPage('home'); openModal('loginModal'); return; }
    renderApptList();
  }
}

// ─── MOBILE NAV ───
function toggleMobileNav() {
  document.getElementById('mobileNav').classList.toggle('open');
}
function closeMobileNav() {
  document.getElementById('mobileNav').classList.remove('open');
}
document.addEventListener('click', e => {
  const nav = document.getElementById('mobileNav');
  const btn = document.getElementById('hamburgerBtn');
  const pm  = document.getElementById('profileMenu');
  if (nav.classList.contains('open') && !nav.contains(e.target) && !btn.contains(e.target)) {
    nav.classList.remove('open');
  }
  if (pm.classList.contains('open') && !pm.contains(e.target)) {
    pm.classList.remove('open');
  }
});

// ─── MODAL ───
function openModal(id) {
  document.getElementById(id).classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeModal(id) {
  document.getElementById(id).classList.remove('open');
  document.body.style.overflow = '';
}
document.querySelectorAll('.overlay').forEach(o => {
  o.addEventListener('click', e => { if(e.target === o) closeModal(o.id); });
});

// ─── AUTH UI ───
function updateNavUI() {
  const navRight = document.getElementById('navRight');
  const mobileAuth = document.getElementById('mobileAuthBtns');

  if (currentUser) {
    const initials = currentUser.name.split(' ').map(n=>n[0]).join('').toUpperCase().slice(0,2);
    navRight.innerHTML = `
      <button class="user-chip" onclick="toggleProfileMenu()">
        <div class="user-avatar">${initials}</div>
        <span>${currentUser.name.split(' ')[0]}</span>
        <span style="font-size:10px;color:var(--muted)">▾</span>
      </button>
    `;
    mobileAuth.innerHTML = `
      <div style="display:flex;gap:8px;flex-wrap:wrap">
        <button class="btn btn-ghost btn-sm" style="flex:1;border-radius:12px;justify-content:center" onclick="showPage('appointments');closeMobileNav()">📅 Janji Saya</button>
        <button class="btn btn-outline btn-sm" style="flex:1;border-radius:12px;justify-content:center" onclick="logout()">Keluar</button>
      </div>`;
  } else {
    navRight.innerHTML = `
      <button class="btn btn-ghost btn-sm" onclick="openModal('loginModal')">Masuk</button>
      <button class="btn btn-primary btn-sm" onclick="showPage('contact')">Buat Janji</button>
    `;
    mobileAuth.innerHTML = `
      <button class="btn btn-primary btn-sm" style="width:100%;justify-content:center;border-radius:12px" onclick="openModal('loginModal');closeMobileNav()">Masuk / Daftar</button>
    `;
  }
}

function toggleProfileMenu() {
  document.getElementById('profileMenu').classList.toggle('open');
}

// ─── AUTH LOGIC ───
function switchTab(tab) {
  document.getElementById('formLogin').style.display    = tab === 'login'    ? '' : 'none';
  document.getElementById('formRegister').style.display = tab === 'register' ? '' : 'none';
  document.getElementById('tabLogin').classList.toggle('active', tab === 'login');
  document.getElementById('tabRegister').classList.toggle('active', tab === 'register');
}

function togglePass(id, btn) {
  const el = document.getElementById(id);
  el.type = el.type === 'password' ? 'text' : 'password';
  btn.textContent = el.type === 'password' ? '👁' : '🙈';
}

function doLogin() {
  const email = document.getElementById('loginEmail').value.trim();
  const pass  = document.getElementById('loginPass').value;
  if (!email || !pass) { toast('Isi semua kolom terlebih dahulu.', 'error'); return; }

  const users = loadUsers();
  const user  = users.find(u => u.email === email && u.pass === pass);
  if (!user) { toast('Email atau kata sandi salah.', 'error'); return; }

  currentUser = user;
  saveSession(user);
  updateNavUI();
  renderApptFormArea();
  closeModal('loginModal');
  toast('Selamat datang kembali, ' + user.name.split(' ')[0] + '! 👋', 'success');
}

function doRegister() {
  const name  = document.getElementById('regName').value.trim();
  const email = document.getElementById('regEmail').value.trim();
  const phone = document.getElementById('regPhone').value.trim();
  const pass  = document.getElementById('regPass').value;

  if (!name || !email || !pass) { toast('Isi semua kolom yang wajib diisi.', 'error'); return; }
  if (pass.length < 6) { toast('Kata sandi minimal 6 karakter.', 'error'); return; }

  const users = loadUsers();
  if (users.find(u => u.email === email)) { toast('Email sudah terdaftar.', 'error'); return; }

  const user = { id: Date.now(), name, email, phone, pass };
  users.push(user);
  saveUsers(users);

  currentUser = user;
  saveSession(user);
  updateNavUI();
  renderApptFormArea();
  closeModal('loginModal');
  toast('Akun berhasil dibuat! Selamat datang, ' + name.split(' ')[0] + '! 🎉', 'success');
}

function logout() {
  currentUser = null;
  saveSession(null);
  updateNavUI();
  renderApptFormArea();
  document.getElementById('profileMenu').classList.remove('open');
  showPage('home');
  toast('Anda telah keluar.', 'success');
}

// ─── CONTACT/APPOINTMENT FORM AREA ───
function renderApptFormArea() {
  const area = document.getElementById('apptFormArea');
  if (!area) return;

  if (!currentUser) {
    area.innerHTML = `
      <div class="login-wall">
        <div class="lw-icon">🔒</div>
        <h3>Login untuk Membuat Janji</h3>
        <p>Anda perlu masuk atau membuat akun terlebih dahulu untuk mengisi formulir janji temu.</p>
        <div class="btn-group">
          <button class="btn btn-primary btn-md" onclick="openModal('loginModal')">Masuk Sekarang</button>
          <button class="btn btn-outline btn-md" onclick="switchTab('register');openModal('loginModal')">Daftar Akun Baru</button>
        </div>
      </div>`;
  } else {
    area.innerHTML = `
      <div class="appt-box">
        <h3>Buat Janji Temu</h3>
        <p style="font-size:12px;color:var(--muted);margin-bottom:20px">Halo, <strong style="color:var(--rose)">${currentUser.name.split(' ')[0]}</strong>! Isi form di bawah ini.</p>
        <div class="form-col">
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Usia Kehamilan (minggu)</label>
              <input type="number" class="form-input" id="qApptWeeks" placeholder="cth: 20" min="1" max="42">
            </div>
            <div class="form-group">
              <label class="form-label">Pilih Layanan</label>
              <select class="form-select" id="qApptService">
                <option value="">Pilih layanan…</option>
                <option>Pemeriksaan Rutin</option>
                <option>Kelas Prenatal</option>
                <option>Konsultasi Gizi</option>
                <option>Pemantauan Risiko Tinggi</option>
                <option>Pendampingan Persalinan</option>
                <option>Perawatan Pasca Melahirkan</option>
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Tanggal Janji</label>
              <input type="date" class="form-input" id="qApptDate" min="${new Date().toISOString().split('T')[0]}">
            </div>
            <div class="form-group">
              <label class="form-label">Jam</label>
              <select class="form-select" id="qApptTime">
                <option value="">Pilih jam…</option>
                <option>08:00</option><option>09:00</option><option>10:00</option>
                <option>11:00</option><option>13:00</option><option>14:00</option>
                <option>15:00</option><option>16:00</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Catatan (opsional)</label>
            <textarea class="form-textarea" id="qApptNote" placeholder="Keluhan atau pertanyaan untuk dokter…"></textarea>
          </div>
          <button class="btn btn-primary btn-md" style="width:100%;justify-content:center" onclick="submitQuickAppt()">
            🗓 Kirim Permintaan Janji
          </button>
        </div>
      </div>`;
  }
}

function submitQuickAppt() {
  const weeks   = document.getElementById('qApptWeeks').value;
  const service = document.getElementById('qApptService').value;
  const date    = document.getElementById('qApptDate').value;
  const time    = document.getElementById('qApptTime').value;
  const note    = document.getElementById('qApptNote').value;

  if (!service) { toast('Pilih layanan terlebih dahulu.', 'error'); return; }
  if (!date)    { toast('Pilih tanggal janji.', 'error'); return; }
  if (!time)    { toast('Pilih jam janji.', 'error'); return; }

  const appts = loadAppts();
  appts.push({
    id: Date.now(),
    userId: currentUser.id,
    service, date, time, weeks, note,
    status: 'pending',
    created: new Date().toISOString()
  });
  saveAppts(appts);

  toast('Janji berhasil dikirim! Kami akan menghubungi Anda. ✅', 'success');

  // Reset form
  document.getElementById('qApptWeeks').value = '';
  document.getElementById('qApptService').value = '';
  document.getElementById('qApptDate').value = '';
  document.getElementById('qApptTime').value = '';
  document.getElementById('qApptNote').value = '';
}

// ─── CRUD APPOINTMENTS ───
function renderApptList() {
  const appts = loadAppts().filter(a => a.userId === currentUser.id)
    .sort((a,b) => new Date(b.created) - new Date(a.created));
  const el = document.getElementById('apptList');

  if (!appts.length) {
    el.innerHTML = `
      <div class="empty-state">
        <div class="ei">📭</div>
        <p>Anda belum memiliki janji temu.</p>
        <button class="btn btn-primary btn-md" onclick="openAddAppt()">Buat Janji Pertama</button>
      </div>`;
    return;
  }

  const statusMap = { pending: ['st-pending','Menunggu'], confirmed: ['st-confirmed','Dikonfirmasi'], done: ['st-done','Selesai'] };

  el.innerHTML = `<div class="appt-list">` + appts.map(a => {
    const d    = new Date(a.date + 'T00:00:00');
    const day  = d.getDate();
    const mon  = d.toLocaleString('id-ID', { month: 'short' });
    const [sc, sl] = statusMap[a.status] || statusMap.pending;
    return `
      <div class="appt-item">
        <div class="appt-date-box">
          <div class="day">${day}</div>
          <div class="mon">${mon}</div>
        </div>
        <div class="appt-info">
          <h4>${a.service}</h4>
          <p>🕐 ${a.time}${a.weeks ? '  ·  🤰 ' + a.weeks + ' minggu' : ''}${a.note ? '  ·  📝 ' + a.note.slice(0,40) + (a.note.length>40?'…':'') : ''}</p>
        </div>
        <span class="appt-status ${sc}">${sl}</span>
        <div class="appt-actions">
          <button class="btn btn-ghost btn-sm" onclick="openEditAppt(${a.id})">✏️ Edit</button>
          <button class="btn btn-danger btn-sm" onclick="askDelete(${a.id})">🗑 Hapus</button>
        </div>
      </div>`;
  }).join('') + `</div>`;
}

function openAddAppt() {
  document.getElementById('apptModalTitle').textContent = 'Buat Janji Temu';
  document.getElementById('apptEditId').value = '';
  document.getElementById('apptWeeks').value = '';
  document.getElementById('apptService').value = '';
  document.getElementById('apptDate').value = '';
  document.getElementById('apptTime').value = '';
  document.getElementById('apptNote').value = '';
  openModal('apptModal');
}

function openEditAppt(id) {
  const appt = loadAppts().find(a => a.id === id);
  if (!appt) return;
  document.getElementById('apptModalTitle').textContent = 'Edit Janji Temu';
  document.getElementById('apptEditId').value = id;
  document.getElementById('apptWeeks').value   = appt.weeks || '';
  document.getElementById('apptService').value = appt.service || '';
  document.getElementById('apptDate').value    = appt.date || '';
  document.getElementById('apptTime').value    = appt.time || '';
  document.getElementById('apptNote').value    = appt.note || '';
  openModal('apptModal');
}

function saveAppointment() {
  const editId  = document.getElementById('apptEditId').value;
  const weeks   = document.getElementById('apptWeeks').value;
  const service = document.getElementById('apptService').value;
  const date    = document.getElementById('apptDate').value;
  const time    = document.getElementById('apptTime').value;
  const note    = document.getElementById('apptNote').value;

  if (!service) { toast('Pilih layanan terlebih dahulu.', 'error'); return; }
  if (!date)    { toast('Pilih tanggal janji.', 'error'); return; }
  if (!time)    { toast('Pilih jam janji.', 'error'); return; }

  let appts = loadAppts();

  if (editId) {
    appts = appts.map(a => a.id === parseInt(editId)
      ? { ...a, service, date, time, weeks, note }
      : a);
    toast('Janji berhasil diperbarui! ✅', 'success');
  } else {
    appts.push({
      id: Date.now(),
      userId: currentUser.id,
      service, date, time, weeks, note,
      status: 'pending',
      created: new Date().toISOString()
    });
    toast('Janji baru berhasil ditambahkan! ✅', 'success');
  }

  saveAppts(appts);
  closeModal('apptModal');
  renderApptList();
}

function askDelete(id) {
  deleteTarget = id;
  openModal('confirmModal');
}

function confirmDelete() {
  if (!deleteTarget) return;
  const appts = loadAppts().filter(a => a.id !== deleteTarget);
  saveAppts(appts);
  deleteTarget = null;
  closeModal('confirmModal');
  renderApptList();
  toast('Janji telah dibatalkan.', 'success');
}

// ─── TOAST ───
let toastTimer;
function toast(msg, type = 'success') {
  const el = document.getElementById('toast');
  el.textContent = msg;
  el.className = 'show ' + type;
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => { el.className = ''; }, 3500);
}
