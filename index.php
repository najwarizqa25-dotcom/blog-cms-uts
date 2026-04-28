<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistem Manajemen Blog (CMS)</title>
<style>
  /* ===== RESET & BASE ===== */
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --primary:   #1a56db;
    --primary-d: #1244b8;
    --danger:    #e02424;
    --danger-d:  #c81e1e;
    --success:   #057a55;
    --warning:   #b45309;
    --bg:        #f3f4f6;
    --sidebar:   #1e2939;
    --sidebar-h: #263347;
    --card:      #ffffff;
    --border:    #e5e7eb;
    --text:      #111827;
    --muted:     #6b7280;
    --header-h:  60px;
    --sidebar-w: 230px;
  }

  body {
    font-family: 'Segoe UI', system-ui, sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
  }

  /* ===== HEADER ===== */
  header {
    position: fixed; top: 0; left: 0; right: 0; z-index: 100;
    height: var(--header-h);
    background: var(--primary);
    display: flex; align-items: center; padding: 0 24px;
    box-shadow: 0 2px 8px rgba(0,0,0,.25);
  }
  header h1 {
    color: #fff; font-size: 1.25rem; font-weight: 700;
    display: flex; align-items: center; gap: 10px;
  }
  header h1 span { font-size: 1.4rem; }

  /* ===== SIDEBAR ===== */
  aside {
    position: fixed; top: var(--header-h); left: 0; bottom: 0;
    width: var(--sidebar-w);
    background: var(--sidebar);
    padding: 20px 0;
    overflow-y: auto;
  }
  .nav-label {
    color: #9ca3af; font-size: .7rem; font-weight: 700;
    letter-spacing: .1em; text-transform: uppercase;
    padding: 14px 20px 6px;
  }
  .nav-btn {
    display: flex; align-items: center; gap: 10px;
    width: 100%; padding: 11px 20px;
    background: none; border: none; cursor: pointer;
    color: #d1d5db; font-size: .92rem; text-align: left;
    transition: background .15s, color .15s;
    border-left: 3px solid transparent;
  }
  .nav-btn:hover { background: var(--sidebar-h); color: #fff; }
  .nav-btn.active {
    background: var(--sidebar-h); color: #fff;
    border-left-color: var(--primary);
    font-weight: 600;
  }
  .nav-btn .icon { font-size: 1.1rem; width: 20px; text-align: center; }

  /* ===== MAIN CONTENT ===== */
  main {
    margin-top: var(--header-h);
    margin-left: var(--sidebar-w);
    padding: 28px;
    min-height: calc(100vh - var(--header-h));
  }

  /* ===== SECTION ===== */
  .section { display: none; }
  .section.active { display: block; }

  .section-header {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 20px;
  }
  .section-header h2 { font-size: 1.3rem; font-weight: 700; }

  /* ===== CARD ===== */
  .card {
    background: var(--card); border-radius: 10px;
    box-shadow: 0 1px 4px rgba(0,0,0,.07);
    overflow: hidden;
  }

  /* ===== TABLE ===== */
  .tbl-wrap { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; font-size: .9rem; }
  thead th {
    background: #f9fafb; padding: 11px 14px;
    text-align: left; font-weight: 600; color: var(--muted);
    font-size: .8rem; text-transform: uppercase; letter-spacing: .04em;
    border-bottom: 1px solid var(--border);
  }
  tbody tr { border-bottom: 1px solid var(--border); transition: background .1s; }
  tbody tr:last-child { border-bottom: none; }
  tbody tr:hover { background: #f9fafb; }
  tbody td { padding: 10px 14px; vertical-align: middle; }

  .foto-thumb {
    width: 44px; height: 44px; border-radius: 50%;
    object-fit: cover; border: 2px solid var(--border);
    background: #e5e7eb;
  }
  .gambar-thumb {
    width: 64px; height: 44px; border-radius: 6px;
    object-fit: cover; border: 1px solid var(--border);
  }

  .badge {
    display: inline-block; padding: 2px 8px; border-radius: 999px;
    font-size: .75rem; font-weight: 600;
    background: #e0edff; color: var(--primary);
  }

  /* ===== BUTTONS ===== */
  .btn {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 7px 14px; border-radius: 6px; font-size: .85rem;
    font-weight: 600; cursor: pointer; border: none; transition: .15s;
    text-decoration: none;
  }
  .btn-primary { background: var(--primary); color: #fff; }
  .btn-primary:hover { background: var(--primary-d); }
  .btn-warning { background: #fef3c7; color: var(--warning); }
  .btn-warning:hover { background: #fde68a; }
  .btn-danger { background: #fee2e2; color: var(--danger); }
  .btn-danger:hover { background: #fecaca; }
  .btn-secondary { background: #e5e7eb; color: #374151; }
  .btn-secondary:hover { background: #d1d5db; }
  .btn-sm { padding: 5px 10px; font-size: .8rem; }

  .aksi-group { display: flex; gap: 6px; }

  /* ===== MODAL ===== */
  .modal-overlay {
    position: fixed; inset: 0; z-index: 200;
    background: rgba(0,0,0,.45);
    display: none; align-items: center; justify-content: center;
    padding: 16px;
  }
  .modal-overlay.open { display: flex; }
  .modal {
    background: #fff; border-radius: 12px;
    width: 100%; max-width: 520px;
    box-shadow: 0 8px 32px rgba(0,0,0,.2);
    max-height: 90vh; display: flex; flex-direction: column;
  }
  .modal-header {
    padding: 18px 22px 14px;
    border-bottom: 1px solid var(--border);
    display: flex; justify-content: space-between; align-items: center;
    flex-shrink: 0;
  }
  .modal-header h3 { font-size: 1.05rem; font-weight: 700; }
  .modal-close {
    background: none; border: none; cursor: pointer;
    font-size: 1.3rem; color: var(--muted); line-height: 1;
    padding: 2px 6px; border-radius: 4px;
  }
  .modal-close:hover { background: #f3f4f6; }
  .modal-body { padding: 20px 22px; overflow-y: auto; flex: 1; }
  .modal-footer {
    padding: 14px 22px;
    border-top: 1px solid var(--border);
    display: flex; justify-content: flex-end; gap: 8px;
    flex-shrink: 0;
  }

  /* ===== FORM ===== */
  .form-group { margin-bottom: 16px; }
  .form-group label {
    display: block; font-size: .85rem; font-weight: 600;
    margin-bottom: 5px; color: #374151;
  }
  .form-group label .req { color: var(--danger); }
  .form-control {
    width: 100%; padding: 8px 11px; border-radius: 6px;
    border: 1px solid #d1d5db; font-size: .9rem;
    transition: border-color .15s, box-shadow .15s;
    background: #fff; color: var(--text);
  }
  .form-control:focus {
    outline: none; border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(26,86,219,.12);
  }
  textarea.form-control { resize: vertical; min-height: 90px; }
  select.form-control { cursor: pointer; }

  .foto-preview-wrap { margin-top: 8px; }
  .foto-preview {
    width: 64px; height: 64px; border-radius: 50%;
    object-fit: cover; border: 2px solid var(--border);
    display: none;
  }
  .gambar-preview {
    max-width: 100%; max-height: 140px; border-radius: 8px;
    border: 1px solid var(--border); display: none; margin-top: 8px;
  }

  /* ===== TOAST ===== */
  #toast-container {
    position: fixed; bottom: 24px; right: 24px;
    z-index: 9999; display: flex; flex-direction: column; gap: 8px;
    pointer-events: none;
  }
  .toast {
    padding: 12px 18px; border-radius: 8px;
    font-size: .88rem; font-weight: 600; color: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,.2);
    animation: slideIn .3s ease;
    pointer-events: all;
    max-width: 320px;
  }
  .toast.sukses  { background: var(--success); }
  .toast.error   { background: var(--danger); }
  .toast.warning { background: var(--warning); }
  @keyframes slideIn {
    from { opacity:0; transform: translateX(40px); }
    to   { opacity:1; transform: translateX(0); }
  }

  /* ===== CONFIRM MODAL ===== */
  .confirm-icon { font-size: 2.5rem; text-align: center; margin-bottom: 10px; }
  .confirm-text { text-align: center; font-size: .95rem; color: #374151; line-height: 1.5; }
  .confirm-text strong { color: var(--text); }

  /* ===== EMPTY STATE ===== */
  .empty-state {
    text-align: center; padding: 48px 20px; color: var(--muted);
  }
  .empty-state .empty-icon { font-size: 3rem; margin-bottom: 10px; }
  .empty-state p { font-size: .95rem; }

  /* ===== LOADING ===== */
  .loading-row td { text-align: center; padding: 32px; color: var(--muted); }
  .spinner {
    display: inline-block; width: 20px; height: 20px;
    border: 3px solid #e5e7eb; border-top-color: var(--primary);
    border-radius: 50%; animation: spin .7s linear infinite;
    margin-right: 8px; vertical-align: middle;
  }
  @keyframes spin { to { transform: rotate(360deg); } }

  /* ===== RESPONSIVE ===== */
  @media (max-width: 700px) {
    :root { --sidebar-w: 0px; }
    aside { display: none; }
    main  { margin-left: 0; padding: 16px; }
  }
</style>
</head>
<body>

<!-- ===== HEADER ===== -->
<header>
  <h1><span>📝</span> Sistem Manajemen Blog (CMS)</h1>
</header>

<!-- ===== SIDEBAR ===== -->
<aside>
  <div class="nav-label">Menu Utama</div>
  <button class="nav-btn active" onclick="bukaMenu('penulis')" id="nav-penulis">
    <span class="icon">👤</span> Kelola Penulis
  </button>
  <button class="nav-btn" onclick="bukaMenu('artikel')" id="nav-artikel">
    <span class="icon">📄</span> Kelola Artikel
  </button>
  <button class="nav-btn" onclick="bukaMenu('kategori')" id="nav-kategori">
    <span class="icon">🏷️</span> Kelola Kategori
  </button>
</aside>

<!-- ===== MAIN ===== -->
<main>

  <!-- ======= SECTION PENULIS ======= -->
  <div class="section active" id="sec-penulis">
    <div class="section-header">
      <h2>👤 Kelola Penulis</h2>
      <button class="btn btn-primary" onclick="bukaModalTambahPenulis()">
        ➕ Tambah Penulis
      </button>
    </div>
    <div class="card">
      <div class="tbl-wrap">
        <table>
          <thead>
            <tr>
              <th>No</th>
              <th>Foto</th>
              <th>Nama Lengkap</th>
              <th>Username</th>
              <th>Password</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="tbody-penulis">
            <tr class="loading-row"><td colspan="6"><span class="spinner"></span>Memuat data…</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ======= SECTION ARTIKEL ======= -->
  <div class="section" id="sec-artikel">
    <div class="section-header">
      <h2>📄 Kelola Artikel</h2>
      <button class="btn btn-primary" onclick="bukaModalTambahArtikel()">
        ➕ Tambah Artikel
      </button>
    </div>
    <div class="card">
      <div class="tbl-wrap">
        <table>
          <thead>
            <tr>
              <th>No</th>
              <th>Gambar</th>
              <th>Judul</th>
              <th>Kategori</th>
              <th>Penulis</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="tbody-artikel">
            <tr class="loading-row"><td colspan="7"><span class="spinner"></span>Memuat data…</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ======= SECTION KATEGORI ======= -->
  <div class="section" id="sec-kategori">
    <div class="section-header">
      <h2>🏷️ Kelola Kategori Artikel</h2>
      <button class="btn btn-primary" onclick="bukaModalTambahKategori()">
        ➕ Tambah Kategori
      </button>
    </div>
    <div class="card">
      <div class="tbl-wrap">
        <table>
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Kategori</th>
              <th>Keterangan</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="tbody-kategori">
            <tr class="loading-row"><td colspan="4"><span class="spinner"></span>Memuat data…</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</main>

<!-- =====================================================
     MODAL PENULIS TAMBAH
===================================================== -->
<div class="modal-overlay" id="modal-tambah-penulis">
  <div class="modal">
    <div class="modal-header">
      <h3>➕ Tambah Penulis</h3>
      <button class="modal-close" onclick="tutupModal('modal-tambah-penulis')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-group">
        <label>Nama Depan <span class="req">*</span></label>
        <input type="text" id="tp-nama-depan" class="form-control" placeholder="Nama depan">
      </div>
      <div class="form-group">
        <label>Nama Belakang <span class="req">*</span></label>
        <input type="text" id="tp-nama-belakang" class="form-control" placeholder="Nama belakang">
      </div>
      <div class="form-group">
        <label>Username <span class="req">*</span></label>
        <input type="text" id="tp-username" class="form-control" placeholder="Username unik">
      </div>
      <div class="form-group">
        <label>Password <span class="req">*</span></label>
        <input type="password" id="tp-password" class="form-control" placeholder="Password">
      </div>
      <div class="form-group">
        <label>Foto Profil</label>
        <input type="file" id="tp-foto" class="form-control" accept="image/*" onchange="previewFoto(this,'tp-preview')">
        <div class="foto-preview-wrap">
          <img id="tp-preview" class="foto-preview" alt="Preview">
        </div>
        <small style="color:var(--muted)">Maks. 2 MB · JPG, PNG, GIF, WEBP</small>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="tutupModal('modal-tambah-penulis')">Batal</button>
      <button class="btn btn-primary" onclick="simpanPenulis()">💾 Simpan</button>
    </div>
  </div>
</div>

<!-- =====================================================
     MODAL PENULIS EDIT
===================================================== -->
<div class="modal-overlay" id="modal-edit-penulis">
  <div class="modal">
    <div class="modal-header">
      <h3>✏️ Edit Penulis</h3>
      <button class="modal-close" onclick="tutupModal('modal-edit-penulis')">✕</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="ep-id">
      <div class="form-group">
        <label>Nama Depan <span class="req">*</span></label>
        <input type="text" id="ep-nama-depan" class="form-control">
      </div>
      <div class="form-group">
        <label>Nama Belakang <span class="req">*</span></label>
        <input type="text" id="ep-nama-belakang" class="form-control">
      </div>
      <div class="form-group">
        <label>Username <span class="req">*</span></label>
        <input type="text" id="ep-username" class="form-control">
      </div>
      <div class="form-group">
        <label>Password Baru <small style="color:var(--muted)">(kosongkan jika tidak diubah)</small></label>
        <input type="password" id="ep-password" class="form-control" placeholder="Password baru">
      </div>
      <div class="form-group">
        <label>Foto Profil <small style="color:var(--muted)">(kosongkan jika tidak diubah)</small></label>
        <input type="file" id="ep-foto" class="form-control" accept="image/*" onchange="previewFoto(this,'ep-preview')">
        <div class="foto-preview-wrap">
          <img id="ep-preview" class="foto-preview" alt="Preview" style="display:block">
        </div>
        <small style="color:var(--muted)">Maks. 2 MB · JPG, PNG, GIF, WEBP</small>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="tutupModal('modal-edit-penulis')">Batal</button>
      <button class="btn btn-primary" onclick="updatePenulis()">💾 Simpan Perubahan</button>
    </div>
  </div>
</div>

<!-- =====================================================
     MODAL ARTIKEL TAMBAH
===================================================== -->
<div class="modal-overlay" id="modal-tambah-artikel">
  <div class="modal">
    <div class="modal-header">
      <h3>➕ Tambah Artikel</h3>
      <button class="modal-close" onclick="tutupModal('modal-tambah-artikel')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-group">
        <label>Judul <span class="req">*</span></label>
        <input type="text" id="ta-judul" class="form-control" placeholder="Judul artikel">
      </div>
      <div class="form-group">
        <label>Penulis <span class="req">*</span></label>
        <select id="ta-penulis" class="form-control"><option value="">-- Pilih Penulis --</option></select>
      </div>
      <div class="form-group">
        <label>Kategori <span class="req">*</span></label>
        <select id="ta-kategori" class="form-control"><option value="">-- Pilih Kategori --</option></select>
      </div>
      <div class="form-group">
        <label>Isi Artikel <span class="req">*</span></label>
        <textarea id="ta-isi" class="form-control" rows="4" placeholder="Tulis isi artikel di sini…"></textarea>
      </div>
      <div class="form-group">
        <label>Gambar <span class="req">*</span></label>
        <input type="file" id="ta-gambar" class="form-control" accept="image/*" onchange="previewGambar(this,'ta-preview')">
        <img id="ta-preview" class="gambar-preview" alt="Preview">
        <small style="color:var(--muted)">Maks. 2 MB · JPG, PNG, GIF, WEBP</small>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="tutupModal('modal-tambah-artikel')">Batal</button>
      <button class="btn btn-primary" onclick="simpanArtikel()">💾 Simpan</button>
    </div>
  </div>
</div>

<!-- =====================================================
     MODAL ARTIKEL EDIT
===================================================== -->
<div class="modal-overlay" id="modal-edit-artikel">
  <div class="modal">
    <div class="modal-header">
      <h3>✏️ Edit Artikel</h3>
      <button class="modal-close" onclick="tutupModal('modal-edit-artikel')">✕</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="ea-id">
      <div class="form-group">
        <label>Judul <span class="req">*</span></label>
        <input type="text" id="ea-judul" class="form-control">
      </div>
      <div class="form-group">
        <label>Penulis <span class="req">*</span></label>
        <select id="ea-penulis" class="form-control"></select>
      </div>
      <div class="form-group">
        <label>Kategori <span class="req">*</span></label>
        <select id="ea-kategori" class="form-control"></select>
      </div>
      <div class="form-group">
        <label>Isi Artikel <span class="req">*</span></label>
        <textarea id="ea-isi" class="form-control" rows="4"></textarea>
      </div>
      <div class="form-group">
        <label>Gambar <small style="color:var(--muted)">(kosongkan jika tidak diubah)</small></label>
        <input type="file" id="ea-gambar" class="form-control" accept="image/*" onchange="previewGambar(this,'ea-preview')">
        <img id="ea-preview" class="gambar-preview" alt="Preview" style="display:block">
        <small style="color:var(--muted)">Maks. 2 MB · JPG, PNG, GIF, WEBP</small>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="tutupModal('modal-edit-artikel')">Batal</button>
      <button class="btn btn-primary" onclick="updateArtikel()">💾 Simpan Perubahan</button>
    </div>
  </div>
</div>

<!-- =====================================================
     MODAL KATEGORI TAMBAH
===================================================== -->
<div class="modal-overlay" id="modal-tambah-kategori">
  <div class="modal">
    <div class="modal-header">
      <h3>➕ Tambah Kategori</h3>
      <button class="modal-close" onclick="tutupModal('modal-tambah-kategori')">✕</button>
    </div>
    <div class="modal-body">
      <div class="form-group">
        <label>Nama Kategori <span class="req">*</span></label>
        <input type="text" id="tk-nama" class="form-control" placeholder="Nama kategori">
      </div>
      <div class="form-group">
        <label>Keterangan</label>
        <textarea id="tk-ket" class="form-control" rows="3" placeholder="Deskripsi kategori (opsional)"></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="tutupModal('modal-tambah-kategori')">Batal</button>
      <button class="btn btn-primary" onclick="simpanKategori()">💾 Simpan</button>
    </div>
  </div>
</div>

<!-- =====================================================
     MODAL KATEGORI EDIT
===================================================== -->
<div class="modal-overlay" id="modal-edit-kategori">
  <div class="modal">
    <div class="modal-header">
      <h3>✏️ Edit Kategori</h3>
      <button class="modal-close" onclick="tutupModal('modal-edit-kategori')">✕</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="ek-id">
      <div class="form-group">
        <label>Nama Kategori <span class="req">*</span></label>
        <input type="text" id="ek-nama" class="form-control">
      </div>
      <div class="form-group">
        <label>Keterangan</label>
        <textarea id="ek-ket" class="form-control" rows="3"></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="tutupModal('modal-edit-kategori')">Batal</button>
      <button class="btn btn-primary" onclick="updateKategori()">💾 Simpan Perubahan</button>
    </div>
  </div>
</div>

<!-- =====================================================
     MODAL KONFIRMASI HAPUS
===================================================== -->
<div class="modal-overlay" id="modal-hapus">
  <div class="modal" style="max-width:380px">
    <div class="modal-header">
      <h3>⚠️ Konfirmasi Hapus</h3>
      <button class="modal-close" onclick="tutupModal('modal-hapus')">✕</button>
    </div>
    <div class="modal-body">
      <div class="confirm-icon">🗑️</div>
      <p class="confirm-text" id="hapus-pesan">Apakah Anda yakin ingin menghapus data ini?</p>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="tutupModal('modal-hapus')">Batal</button>
      <button class="btn btn-danger" id="btn-konfirm-hapus">🗑️ Ya, Hapus</button>
    </div>
  </div>
</div>

<!-- ===== TOAST CONTAINER ===== -->
<div id="toast-container"></div>

<!-- =====================================================
     JAVASCRIPT
===================================================== -->
<script>
// ============ UTILITAS ============
function esc(s) {
  return String(s ?? '')
    .replace(/&/g,'&amp;').replace(/</g,'&lt;')
    .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function toast(pesan, tipe = 'sukses') {
  const el = document.createElement('div');
  el.className = `toast ${tipe}`;
  el.textContent = pesan;
  document.getElementById('toast-container').appendChild(el);
  setTimeout(() => el.remove(), 3500);
}

function bukaModal(id) {
  document.getElementById(id).classList.add('open');
}
function tutupModal(id) {
  document.getElementById(id).classList.remove('open');
}

function previewFoto(input, previewId) {
  const el = document.getElementById(previewId);
  if (input.files && input.files[0]) {
    el.src = URL.createObjectURL(input.files[0]);
    el.style.display = 'block';
  }
}
function previewGambar(input, previewId) {
  const el = document.getElementById(previewId);
  if (input.files && input.files[0]) {
    el.src = URL.createObjectURL(input.files[0]);
    el.style.display = 'block';
  }
}

// ============ NAVIGASI ============
function bukaMenu(menu) {
  document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
  document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
  document.getElementById('sec-' + menu).classList.add('active');
  document.getElementById('nav-' + menu).classList.add('active');

  if (menu === 'penulis')  muatPenulis();
  if (menu === 'artikel')  muatArtikel();
  if (menu === 'kategori') muatKategori();
}

// =========================================================
//  PENULIS
// =========================================================
async function muatPenulis() {
  const tbody = document.getElementById('tbody-penulis');
  tbody.innerHTML = '<tr class="loading-row"><td colspan="6"><span class="spinner"></span>Memuat data…</td></tr>';
  try {
    const r = await fetch('ambil_penulis.php');
    const j = await r.json();
    if (j.status !== 'sukses' || j.data.length === 0) {
      tbody.innerHTML = `<tr><td colspan="6"><div class="empty-state"><div class="empty-icon">👤</div><p>Belum ada data penulis.</p></div></td></tr>`;
      return;
    }
    tbody.innerHTML = j.data.map((p, i) => `
      <tr>
        <td>${i + 1}</td>
        <td><img src="uploads_penulis/${esc(p.foto)}" alt="${esc(p.nama_depan)}" class="foto-thumb"
            onerror="this.src='uploads_penulis/default.png'"></td>
        <td><strong>${esc(p.nama_depan)} ${esc(p.nama_belakang)}</strong></td>
        <td><span class="badge">${esc(p.user_name)}</span></td>
        <td><small style="color:var(--muted);font-family:monospace">${esc(p.password).slice(0,20)}…</small></td>
        <td>
          <div class="aksi-group">
            <button class="btn btn-warning btn-sm" onclick="bukaEditPenulis(${p.id})">✏️ Edit</button>
            <button class="btn btn-danger btn-sm" onclick="konfirmasiHapus('penulis',${p.id},'${esc(p.nama_depan)} ${esc(p.nama_belakang)}')">🗑️ Hapus</button>
          </div>
        </td>
      </tr>`).join('');
  } catch(e) {
    tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:red">Gagal memuat data.</td></tr>';
  }
}

function bukaModalTambahPenulis() {
  document.getElementById('tp-nama-depan').value    = '';
  document.getElementById('tp-nama-belakang').value = '';
  document.getElementById('tp-username').value      = '';
  document.getElementById('tp-password').value      = '';
  document.getElementById('tp-foto').value          = '';
  document.getElementById('tp-preview').style.display = 'none';
  bukaModal('modal-tambah-penulis');
}

async function simpanPenulis() {
  const fd = new FormData();
  fd.append('nama_depan',    document.getElementById('tp-nama-depan').value.trim());
  fd.append('nama_belakang', document.getElementById('tp-nama-belakang').value.trim());
  fd.append('user_name',     document.getElementById('tp-username').value.trim());
  fd.append('password',      document.getElementById('tp-password').value.trim());
  const fotoFile = document.getElementById('tp-foto').files[0];
  if (fotoFile) fd.append('foto', fotoFile);

  try {
    const r = await fetch('simpan_penulis.php', { method: 'POST', body: fd });
    const j = await r.json();
    toast(j.pesan, j.status);
    if (j.status === 'sukses') { tutupModal('modal-tambah-penulis'); muatPenulis(); }
  } catch(e) { toast('Terjadi kesalahan jaringan.', 'error'); }
}

async function bukaEditPenulis(id) {
  try {
    const r = await fetch(`ambil_satu_penulis.php?id=${id}`);
    const j = await r.json();
    if (j.status !== 'sukses') { toast(j.pesan, 'error'); return; }
    const p = j.data;
    document.getElementById('ep-id').value           = p.id;
    document.getElementById('ep-nama-depan').value    = p.nama_depan;
    document.getElementById('ep-nama-belakang').value = p.nama_belakang;
    document.getElementById('ep-username').value      = p.user_name;
    document.getElementById('ep-password').value      = '';
    document.getElementById('ep-foto').value          = '';
    const prev = document.getElementById('ep-preview');
    prev.src = `uploads_penulis/${esc(p.foto)}`;
    prev.onerror = () => prev.src = 'uploads_penulis/default.png';
    prev.style.display = 'block';
    bukaModal('modal-edit-penulis');
  } catch(e) { toast('Gagal memuat data.', 'error'); }
}

async function updatePenulis() {
  const fd = new FormData();
  fd.append('id',            document.getElementById('ep-id').value);
  fd.append('nama_depan',    document.getElementById('ep-nama-depan').value.trim());
  fd.append('nama_belakang', document.getElementById('ep-nama-belakang').value.trim());
  fd.append('user_name',     document.getElementById('ep-username').value.trim());
  fd.append('password',      document.getElementById('ep-password').value.trim());
  const fotoFile = document.getElementById('ep-foto').files[0];
  if (fotoFile) fd.append('foto', fotoFile);

  try {
    const r = await fetch('update_penulis.php', { method: 'POST', body: fd });
    const j = await r.json();
    toast(j.pesan, j.status);
    if (j.status === 'sukses') { tutupModal('modal-edit-penulis'); muatPenulis(); }
  } catch(e) { toast('Terjadi kesalahan jaringan.', 'error'); }
}

// =========================================================
//  ARTIKEL
// =========================================================
async function muatArtikel() {
  const tbody = document.getElementById('tbody-artikel');
  tbody.innerHTML = '<tr class="loading-row"><td colspan="7"><span class="spinner"></span>Memuat data…</td></tr>';
  try {
    const r = await fetch('ambil_artikel.php');
    const j = await r.json();
    if (j.status !== 'sukses' || j.data.length === 0) {
      tbody.innerHTML = `<tr><td colspan="7"><div class="empty-state"><div class="empty-icon">📄</div><p>Belum ada data artikel.</p></div></td></tr>`;
      return;
    }
    tbody.innerHTML = j.data.map((a, i) => `
      <tr>
        <td>${i + 1}</td>
        <td><img src="uploads_artikel/${esc(a.gambar)}" alt="${esc(a.judul)}" class="gambar-thumb"
            onerror="this.src='https://placehold.co/64x44?text=No+Img'"></td>
        <td style="max-width:200px"><strong>${esc(a.judul)}</strong></td>
        <td><span class="badge">${esc(a.nama_kategori)}</span></td>
        <td>${esc(a.nama_penulis)}</td>
        <td style="font-size:.8rem;color:var(--muted)">${esc(a.hari_tanggal)}</td>
        <td>
          <div class="aksi-group">
            <button class="btn btn-warning btn-sm" onclick="bukaEditArtikel(${a.id})">✏️ Edit</button>
            <button class="btn btn-danger btn-sm" onclick="konfirmasiHapus('artikel',${a.id},'${esc(a.judul)}')">🗑️ Hapus</button>
          </div>
        </td>
      </tr>`).join('');
  } catch(e) {
    tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:red">Gagal memuat data.</td></tr>';
  }
}

async function isiDropdownPenulisDanKategori(selPenulis, selKategori, idPenulisTerpilih = null, idKategoriTerpilih = null) {
  try {
    const [rP, rK] = await Promise.all([fetch('ambil_penulis.php'), fetch('ambil_kategori.php')]);
    const [jP, jK] = await Promise.all([rP.json(), rK.json()]);

    selPenulis.innerHTML  = '<option value="">-- Pilih Penulis --</option>';
    selKategori.innerHTML = '<option value="">-- Pilih Kategori --</option>';

    (jP.data || []).forEach(p => {
      const opt = new Option(`${p.nama_depan} ${p.nama_belakang}`, p.id, false, p.id == idPenulisTerpilih);
      selPenulis.add(opt);
    });
    (jK.data || []).forEach(k => {
      const opt = new Option(k.nama_kategori, k.id, false, k.id == idKategoriTerpilih);
      selKategori.add(opt);
    });
  } catch(e) { toast('Gagal memuat dropdown.', 'error'); }
}

async function bukaModalTambahArtikel() {
  document.getElementById('ta-judul').value  = '';
  document.getElementById('ta-isi').value    = '';
  document.getElementById('ta-gambar').value = '';
  document.getElementById('ta-preview').style.display = 'none';
  await isiDropdownPenulisDanKategori(
    document.getElementById('ta-penulis'),
    document.getElementById('ta-kategori')
  );
  bukaModal('modal-tambah-artikel');
}

async function simpanArtikel() {
  const fd = new FormData();
  fd.append('judul',       document.getElementById('ta-judul').value.trim());
  fd.append('isi',         document.getElementById('ta-isi').value.trim());
  fd.append('id_penulis',  document.getElementById('ta-penulis').value);
  fd.append('id_kategori', document.getElementById('ta-kategori').value);
  const gambarFile = document.getElementById('ta-gambar').files[0];
  if (gambarFile) fd.append('gambar', gambarFile);

  try {
    const r = await fetch('simpan_artikel.php', { method: 'POST', body: fd });
    const j = await r.json();
    toast(j.pesan, j.status);
    if (j.status === 'sukses') { tutupModal('modal-tambah-artikel'); muatArtikel(); }
  } catch(e) { toast('Terjadi kesalahan jaringan.', 'error'); }
}

async function bukaEditArtikel(id) {
  try {
    const r = await fetch(`ambil_satu_artikel.php?id=${id}`);
    const j = await r.json();
    if (j.status !== 'sukses') { toast(j.pesan, 'error'); return; }
    const a = j.data;
    document.getElementById('ea-id').value    = a.id;
    document.getElementById('ea-judul').value = a.judul;
    document.getElementById('ea-isi').value   = a.isi;
    document.getElementById('ea-gambar').value = '';
    const prev = document.getElementById('ea-preview');
    prev.src = `uploads_artikel/${esc(a.gambar)}`;
    prev.onerror = () => prev.src = 'https://placehold.co/100x70?text=No+Img';
    prev.style.display = 'block';

    await isiDropdownPenulisDanKategori(
      document.getElementById('ea-penulis'),
      document.getElementById('ea-kategori'),
      a.id_penulis, a.id_kategori
    );
    bukaModal('modal-edit-artikel');
  } catch(e) { toast('Gagal memuat data.', 'error'); }
}

async function updateArtikel() {
  const fd = new FormData();
  fd.append('id',          document.getElementById('ea-id').value);
  fd.append('judul',       document.getElementById('ea-judul').value.trim());
  fd.append('isi',         document.getElementById('ea-isi').value.trim());
  fd.append('id_penulis',  document.getElementById('ea-penulis').value);
  fd.append('id_kategori', document.getElementById('ea-kategori').value);
  const gambarFile = document.getElementById('ea-gambar').files[0];
  if (gambarFile) fd.append('gambar', gambarFile);

  try {
    const r = await fetch('update_artikel.php', { method: 'POST', body: fd });
    const j = await r.json();
    toast(j.pesan, j.status);
    if (j.status === 'sukses') { tutupModal('modal-edit-artikel'); muatArtikel(); }
  } catch(e) { toast('Terjadi kesalahan jaringan.', 'error'); }
}

// =========================================================
//  KATEGORI
// =========================================================
async function muatKategori() {
  const tbody = document.getElementById('tbody-kategori');
  tbody.innerHTML = '<tr class="loading-row"><td colspan="4"><span class="spinner"></span>Memuat data…</td></tr>';
  try {
    const r = await fetch('ambil_kategori.php');
    const j = await r.json();
    if (j.status !== 'sukses' || j.data.length === 0) {
      tbody.innerHTML = `<tr><td colspan="4"><div class="empty-state"><div class="empty-icon">🏷️</div><p>Belum ada kategori.</p></div></td></tr>`;
      return;
    }
    tbody.innerHTML = j.data.map((k, i) => `
      <tr>
        <td>${i + 1}</td>
        <td><strong>${esc(k.nama_kategori)}</strong></td>
        <td style="color:var(--muted)">${k.keterangan ? esc(k.keterangan) : '<em>-</em>'}</td>
        <td>
          <div class="aksi-group">
            <button class="btn btn-warning btn-sm" onclick="bukaEditKategori(${k.id})">✏️ Edit</button>
            <button class="btn btn-danger btn-sm" onclick="konfirmasiHapus('kategori',${k.id},'${esc(k.nama_kategori)}')">🗑️ Hapus</button>
          </div>
        </td>
      </tr>`).join('');
  } catch(e) {
    tbody.innerHTML = '<tr><td colspan="4" style="text-align:center;color:red">Gagal memuat data.</td></tr>';
  }
}

function bukaModalTambahKategori() {
  document.getElementById('tk-nama').value = '';
  document.getElementById('tk-ket').value  = '';
  bukaModal('modal-tambah-kategori');
}

async function simpanKategori() {
  const fd = new FormData();
  fd.append('nama_kategori', document.getElementById('tk-nama').value.trim());
  fd.append('keterangan',    document.getElementById('tk-ket').value.trim());

  try {
    const r = await fetch('simpan_kategori.php', { method: 'POST', body: fd });
    const j = await r.json();
    toast(j.pesan, j.status);
    if (j.status === 'sukses') { tutupModal('modal-tambah-kategori'); muatKategori(); }
  } catch(e) { toast('Terjadi kesalahan jaringan.', 'error'); }
}

async function bukaEditKategori(id) {
  try {
    const r = await fetch(`ambil_satu_kategori.php?id=${id}`);
    const j = await r.json();
    if (j.status !== 'sukses') { toast(j.pesan, 'error'); return; }
    document.getElementById('ek-id').value   = j.data.id;
    document.getElementById('ek-nama').value = j.data.nama_kategori;
    document.getElementById('ek-ket').value  = j.data.keterangan ?? '';
    bukaModal('modal-edit-kategori');
  } catch(e) { toast('Gagal memuat data.', 'error'); }
}

async function updateKategori() {
  const fd = new FormData();
  fd.append('id',            document.getElementById('ek-id').value);
  fd.append('nama_kategori', document.getElementById('ek-nama').value.trim());
  fd.append('keterangan',    document.getElementById('ek-ket').value.trim());

  try {
    const r = await fetch('update_kategori.php', { method: 'POST', body: fd });
    const j = await r.json();
    toast(j.pesan, j.status);
    if (j.status === 'sukses') { tutupModal('modal-edit-kategori'); muatKategori(); }
  } catch(e) { toast('Terjadi kesalahan jaringan.', 'error'); }
}

// =========================================================
//  HAPUS (universal)
// =========================================================
let _hapusHandler = null;

function konfirmasiHapus(entitas, id, nama) {
  const pesanMap = {
    penulis:  `Yakin ingin menghapus penulis <strong>${esc(nama)}</strong>?`,
    artikel:  `Yakin ingin menghapus artikel <strong>${esc(nama)}</strong>? Gambar juga akan dihapus dari server.`,
    kategori: `Yakin ingin menghapus kategori <strong>${esc(nama)}</strong>?`,
  };
  document.getElementById('hapus-pesan').innerHTML = pesanMap[entitas] ?? 'Yakin ingin menghapus?';

  const btn = document.getElementById('btn-konfirm-hapus');
  if (_hapusHandler) btn.removeEventListener('click', _hapusHandler);
  _hapusHandler = () => eksekusiHapus(entitas, id);
  btn.addEventListener('click', _hapusHandler);

  bukaModal('modal-hapus');
}

async function eksekusiHapus(entitas, id) {
  const urlMap = {
    penulis:  'hapus_penulis.php',
    artikel:  'hapus_artikel.php',
    kategori: 'hapus_kategori.php',
  };
  const muatMap = {
    penulis:  muatPenulis,
    artikel:  muatArtikel,
    kategori: muatKategori,
  };

  const fd = new FormData();
  fd.append('id', id);
  try {
    const r = await fetch(urlMap[entitas], { method: 'POST', body: fd });
    const j = await r.json();
    toast(j.pesan, j.status);
    if (j.status === 'sukses') { tutupModal('modal-hapus'); muatMap[entitas](); }
  } catch(e) { toast('Terjadi kesalahan jaringan.', 'error'); }
}

// Tutup modal jika klik overlay
document.querySelectorAll('.modal-overlay').forEach(el => {
  el.addEventListener('click', e => { if (e.target === el) el.classList.remove('open'); });
});

// =========================================================
//  INIT
// =========================================================
muatPenulis();
</script>
</body>
</html>
