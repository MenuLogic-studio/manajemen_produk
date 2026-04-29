<?php
include 'koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM produk");
$produkList = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen Produk – E-Kantin</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root {
    --orange: #FA8E3C;
    --orange-dark: #d9700e;
    --orange-light: #fff0e3;
    --orange-bg: #fdf6ef;
    --sidebar-w: 240px;
    --radius: 12px;
    --shadow: 0 2px 12px rgba(0,0,0,0.08);
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--orange-bg); color: #1a1a1a; min-height: 100vh; display: flex; }

  .sidebar { width: var(--sidebar-w); background: #fff; display: flex; flex-direction: column; padding: 24px 16px; position: fixed; top: 0; left: 0; bottom: 0; box-shadow: 2px 0 12px rgba(0,0,0,0.06); z-index: 100; transition: transform .3s ease; }
  .sidebar-brand { padding: 0 8px 24px; border-bottom: 1px solid #f0f0f0; }
  .sidebar-brand h2 { font-size: 15px; font-weight: 700; }
  .sidebar-brand p { font-size: 12px; color: #888; margin-top: 2px; }
  .badge-admin { display: inline-block; background: var(--orange); color: #fff; font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 20px; margin-top: 6px; }
  .sidebar-nav { margin-top: 20px; flex: 1; }
  .nav-label { font-size: 10px; font-weight: 700; color: #bbb; letter-spacing: .08em; padding: 0 8px; margin: 16px 0 6px; }
  .nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 8px; font-size: 14px; color: #555; cursor: pointer; text-decoration: none; transition: background .15s, color .15s; margin-bottom: 2px; }
  .nav-item:hover { background: var(--orange-light); color: var(--orange-dark); }
  .nav-item.active { background: var(--orange); color: #fff; font-weight: 600; }
  .nav-item .icon { font-size: 16px; width: 20px; text-align: center; }
  .logout { color: #e05353 !important; }
  .logout:hover { background: #ffeaea !important; }

  .main { margin-left: var(--sidebar-w); flex: 1; padding: 28px 32px; min-height: 100vh; }
  .topbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; gap: 16px; flex-wrap: wrap; }
  .topbar h1 { font-size: 22px; font-weight: 700; }
  .topbar p { font-size: 13px; color: #888; margin-top: 2px; }
  .btn-tambah { background: var(--orange); color: #fff; border: none; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px; transition: background .15s, transform .1s; white-space: nowrap; }
  .btn-tambah:hover { background: var(--orange-dark); transform: translateY(-1px); }

  .toolbar { display: flex; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; align-items: center; }
  .search-wrap { position: relative; flex: 1; min-width: 200px; }
  .search-wrap input { width: 100%; padding: 10px 16px 10px 40px; border: 1.5px solid #e8e8e8; border-radius: 8px; font-size: 14px; font-family: inherit; background: #fff; transition: border-color .15s; outline: none; }
  .search-wrap input:focus { border-color: var(--orange); }
  .search-wrap .search-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); font-size: 15px; color: #aaa; }
  .filter-select { padding: 10px 14px; border: 1.5px solid #e8e8e8; border-radius: 8px; font-size: 14px; font-family: inherit; background: #fff; outline: none; cursor: pointer; transition: border-color .15s; }
  .filter-select:focus { border-color: var(--orange); }

  .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 14px; margin-bottom: 24px; }
  .stat-card { background: var(--orange); border-radius: var(--radius); padding: 16px 20px; box-shadow: var(--shadow); }
  .stat-card .label { font-size: 12px; color: rgba(255,255,255,0.8); margin-bottom: 6px; }
  .stat-card .value { font-size: 24px; font-weight: 700; color: #fff; }
  .stat-card .sub { font-size: 11px; color: rgba(255,255,255,0.65); margin-top: 2px; }

  .table-card { background: #fff; border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; }
  .table-wrap { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; min-width: 600px; }
  thead { background: var(--orange-light); }
  th { padding: 13px 16px; text-align: left; font-size: 12px; font-weight: 700; color: var(--orange-dark); letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
  td { padding: 14px 16px; border-bottom: 1px solid #f4f4f4; font-size: 14px; color: #333; vertical-align: middle; }
  tr:last-child td { border-bottom: none; }
  tr:hover td { background: #fafafa; }
  .product-info { display: flex; align-items: center; gap: 12px; }
  .product-img { width: 44px; height: 44px; border-radius: 8px; background: var(--orange-light); display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
  .product-name { font-weight: 600; font-size: 14px; }
  .product-cat { font-size: 12px; color: #aaa; }
  .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
  .badge-tersedia { background: #e8f5e9; color: #388e3c; }
  .badge-habis { background: #fce4ec; color: #c62828; }
  .stok-low { color: #e05353; font-weight: 700; }
  .actions { display: flex; gap: 8px; }
  .btn-edit, .btn-hapus { border: none; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: opacity .15s; }
  .btn-edit { background: var(--orange-light); color: var(--orange-dark); }
  .btn-hapus { background: #fce4ec; color: #c62828; }
  .btn-edit:hover, .btn-hapus:hover { opacity: .75; }
  .empty-state { text-align: center; padding: 48px 20px; color: #aaa; }
  .empty-state .big { font-size: 48px; margin-bottom: 12px; }

  .pagination { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; border-top: 1px solid #f4f4f4; font-size: 13px; color: #888; flex-wrap: wrap; gap: 10px; }
  .page-btns { display: flex; gap: 6px; flex-wrap: wrap; }
  .page-btn { padding: 6px 12px; border: 1.5px solid #e8e8e8; border-radius: 6px; background: #fff; font-size: 13px; cursor: pointer; transition: border-color .15s, background .15s; font-family: inherit; }
  .page-btn.active { background: var(--orange); color: #fff; border-color: var(--orange); }
  .page-btn:hover:not(.active):not(:disabled) { border-color: var(--orange); color: var(--orange-dark); }
  .page-btn:disabled { opacity: .4; cursor: not-allowed; }

  .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); z-index: 200; align-items: center; justify-content: center; padding: 16px; }
  .modal-overlay.open { display: flex; }
  .modal { background: #fff; border-radius: 16px; width: 100%; max-width: 480px; padding: 28px; box-shadow: 0 20px 60px rgba(0,0,0,0.2); animation: slideUp .25s ease; max-height: 90vh; overflow-y: auto; }
  @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } }
  .modal h3 { font-size: 18px; font-weight: 700; margin-bottom: 20px; }
  .form-group { margin-bottom: 16px; }
  .form-group label { display: block; font-size: 13px; font-weight: 600; color: #555; margin-bottom: 6px; }
  .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px 14px; border: 1.5px solid #e8e8e8; border-radius: 8px; font-size: 14px; font-family: inherit; outline: none; transition: border-color .15s; }
  .form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: var(--orange); }
  .form-group textarea { resize: vertical; min-height: 80px; }
  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  .modal-footer { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
  .btn-batal { padding: 10px 20px; border: 1.5px solid #e8e8e8; border-radius: 8px; background: #fff; font-size: 14px; font-family: inherit; cursor: pointer; font-weight: 600; }
  .btn-simpan { padding: 10px 20px; background: var(--orange); color: #fff; border: none; border-radius: 8px; font-size: 14px; font-family: inherit; font-weight: 600; cursor: pointer; transition: background .15s; }
  .btn-simpan:hover { background: var(--orange-dark); }

  .toast { position: fixed; bottom: 24px; right: 24px; background: #1a1a1a; color: #fff; padding: 12px 20px; border-radius: 10px; font-size: 14px; font-weight: 500; z-index: 999; opacity: 0; transform: translateY(10px); transition: all .3s; pointer-events: none; }
  .toast.show { opacity: 1; transform: translateY(0); }

  .hamburger { display: none; position: fixed; top: 16px; left: 16px; z-index: 300; background: var(--orange); color: #fff; border: none; border-radius: 8px; padding: 8px 10px; font-size: 18px; cursor: pointer; }
  .overlay-sidebar { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.3); z-index: 90; }
  .overlay-sidebar.open { display: block; }

  @media (max-width: 768px) {
    .sidebar { transform: translateX(-100%); }
    .sidebar.open { transform: translateX(0); }
    .main { margin-left: 0; padding: 72px 16px 24px; }
    .hamburger { display: block; }
    .topbar h1 { font-size: 18px; }
    .form-row { grid-template-columns: 1fr; }
    .stats { grid-template-columns: repeat(2, 1fr); }
  }
  @media (max-width: 480px) {
    .btn-tambah span { display: none; }
  }
</style>
</head>
<body>

<button class="hamburger" onclick="toggleSidebar()">☰</button>
<div class="overlay-sidebar" id="sidebarOverlay" onclick="closeSidebar()"></div>

<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <h2>E-Kantin</h2>
    <p>Kelola semua produk kantin</p>
    <span class="badge-admin">ADMIN</span>
  </div>
  <nav class="sidebar-nav">
    <a class="nav-item" href="#"><span class="icon">📊</span> Dashboard</a>
    <a class="nav-item active" href="#"><span class="icon">🛍️</span> Manajemen Produk</a>
    <a class="nav-item" href="./daftar_pesanan.php"><span class="icon">📋</span> Daftar Pesanan</a>
    <a class="nav-item" href="#"><span class="icon">🛒</span> Keranjang</a>
    <div class="nav-label">ADMINISTRASI</div>
    <a class="nav-item" href="#"><span class="icon">👥</span> Manajemen User</a>
    <a class="nav-item" href="#"><span class="icon">📈</span> Laporan Global</a>
    <a class="nav-item logout" href="#"><span class="icon">🚪</span> Logout</a>
  </nav>
</aside>

<main class="main">
  <div class="topbar">
    <div>
      <h1>Manajemen Produk</h1>
      <p>Kelola semua produk yang tersedia di kantin</p>
    </div>
    <button class="btn-tambah" onclick="openModal()">＋ <span>Tambah Produk</span></button>
  </div>

  <div class="stats">
    <div class="stat-card"><div class="label">Total Produk</div><div class="value" id="statTotal">0</div><div class="sub">Semua kategori</div></div>
    <div class="stat-card"><div class="label">Tersedia</div><div class="value" id="statTersedia">0</div><div class="sub">Stok ada</div></div>
    <div class="stat-card"><div class="label">Habis</div><div class="value" id="statHabis">0</div><div class="sub">Perlu restock</div></div>
    <div class="stat-card"><div class="label">Kategori</div><div class="value" id="statKategori">0</div><div class="sub">Jenis produk</div></div>
  </div>

  <div class="toolbar">
    <div class="search-wrap">
      <span class="search-icon">🔍</span>
      <input type="text" id="searchInput" placeholder="Cari nama produk..." oninput="filterProduk()">
    </div>
    <select class="filter-select" id="filterKategori" onchange="filterProduk()">
      <option value="">Semua Kategori</option>
      <option value="Makanan Berat">Makanan Berat</option>
      <option value="Cemilan">Cemilan</option>
      <option value="Minuman">Minuman</option>
      <option value="Dessert">Dessert</option>
    </select>
    <select class="filter-select" id="filterStatus" onchange="filterProduk()">
      <option value="">Semua Status</option>
      <option value="tersedia">Tersedia</option>
      <option value="habis">Habis</option>
    </select>
  </div>

  <div class="table-card">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>No</th><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody id="tableBody"></tbody>
      </table>
    </div>
    <div class="pagination">
      <span id="paginasiInfo"></span>
      <div class="page-btns" id="pageButtons"></div>
    </div>
  </div>
</main>

<div class="modal-overlay" id="modalOverlay">
  <div class="modal">
    <h3 id="modalTitle">➕ Tambah Produk Baru</h3>
    <input type="hidden" id="modalId">
    <div class="form-group">
      <label>Nama Produk *</label>
      <input type="text" id="modalNama" placeholder="Contoh: Nasi Goreng Spesial">
    </div>
    <div class="form-row">
      <div class="form-group">
        <label>Harga (Rp) *</label>
        <input type="number" id="modalHarga" placeholder="15000" min="0">
      </div>
      <div class="form-group">
        <label>Stok *</label>
        <input type="number" id="modalStok" placeholder="10" min="0">
      </div>
    </div>
    <div class="form-group">
      <label>Kategori *</label>
      <select id="modalKategori">
        <option value="">-- Pilih Kategori --</option>
        <option value="Makanan Berat">Makanan Berat</option>
        <option value="Cemilan">Cemilan</option>
        <option value="Minuman">Minuman</option>
        <option value="Dessert">Dessert</option>
      </select>
    </div>
    <div class="form-group">
      <label>Icon Produk</label>
      <select id="modalEmoji">
        <option value="🍛">🍛 Nasi / Makanan Berat</option>
        <option value="🍜">🍜 Mie / Bakso</option>
        <option value="🍟">🍟 Cemilan Goreng</option>
        <option value="🧋">🧋 Minuman</option>
        <option value="🍦">🍦 Dessert / Es</option>
        <option value="🍱">🍱 Lainnya</option>
      </select>
    </div>
    <div class="form-group">
      <label>Deskripsi</label>
      <textarea id="modalDeskripsi" placeholder="Deskripsi singkat produk..."></textarea>
    </div>
    <div class="modal-footer">
      <button class="btn-batal" onclick="closeModal()">Batal</button>
      <button class="btn-simpan" onclick="simpanProduk()">💾 Simpan</button>
    </div>
  </div>
</div>

<div class="modal-overlay" id="modalHapus">
  <div class="modal" style="max-width:360px; text-align:center;">
    <div style="font-size:48px; margin-bottom:12px;">🗑️</div>
    <h3 style="margin-bottom:8px;">Hapus Produk?</h3>
    <p id="hapusNama" style="color:#888; font-size:14px; margin-bottom:24px;"></p>
    <div style="display:flex; gap:10px; justify-content:center;">
      <button class="btn-batal" onclick="closeHapus()">Batal</button>
      <button class="btn-simpan" id="btnKonfirmasiHapus" style="background:#e05353;">🗑️ Ya, Hapus</button>
    </div>
  </div>
</div>

<div class="toast" id="toast"></div>

<script>
let produkList = <?= json_encode($produkList) ?>;
let filteredList = [...produkList];
let currentPage = 1;
const perPage = 5;
let hapusTargetId = null;


function renderTable() {
  updateStats();
  const tbody = document.getElementById('tableBody');
  const start = (currentPage - 1) * perPage;
  const pageData = filteredList.slice(start, start + perPage);

  if (pageData.length === 0) {
    tbody.innerHTML = `<tr><td colspan="7"><div class="empty-state"><div class="big">🍽️</div><p>Tidak ada produk.</p></div></td></tr>`;
  } else {
    tbody.innerHTML = pageData.map((p, i) => {
      const no = start + i + 1;
      const habis = p.stok == 0;
      const stokClass = (!habis && p.stok <= 3) ? 'stok-low' : '';
      return `
        <tr>
          <td>${no}</td>
          <td>
            <div class="product-info">
              <div class="product-img">${p.emoji ?? '🍱'}</div>
              <div>
                <div class="product-name">${p.nama}</div>
                <div class="product-cat">${p.kategori}</div>
              </div>
            </div>
          </td>
          <td>${p.kategori}</td>
          <td>Rp ${parseInt(p.harga).toLocaleString('id-ID')}</td>
          <td class="${stokClass}">${p.stok}</td>
          <td><span class="badge ${habis ? 'badge-habis' : 'badge-tersedia'}">${habis ? 'Habis' : 'Tersedia'}</span></td>
          <td>
            <div class="actions">
              <button class="btn-edit" onclick="openEdit(${p.id})">✏️ Edit</button>
              <button class="btn-hapus" onclick="konfirmasiHapus(${p.id}, '${p.nama}')">🗑️ Hapus</button>
            </div>
          </td>
        </tr>`;
    }).join('');
  }
  renderPagination();
}

 
function renderPagination() {
  const total = filteredList.length;
  const totalPages = Math.ceil(total / perPage) || 1;
  const start = total === 0 ? 0 : (currentPage - 1) * perPage + 1;
  const end = Math.min(currentPage * perPage, total);
  document.getElementById('paginasiInfo').textContent =
    total === 0 ? 'Tidak ada produk' : `Menampilkan ${start}–${end} dari ${total} produk`;
  let html = `<button class="page-btn" onclick="goPage(${currentPage-1})" ${currentPage===1?'disabled':''}>‹ Prev</button>`;
  for (let p = 1; p <= totalPages; p++) {
    html += `<button class="page-btn ${p===currentPage?'active':''}" onclick="goPage(${p})">${p}</button>`;
  }
  html += `<button class="page-btn" onclick="goPage(${currentPage+1})" ${currentPage>=totalPages?'disabled':''}>Next ›</button>`;
  document.getElementById('pageButtons').innerHTML = html;
}

function goPage(p) {
  const totalPages = Math.ceil(filteredList.length / perPage) || 1;
  if (p < 1 || p > totalPages) return;
  currentPage = p;
  renderTable();
}


function updateStats() {
  document.getElementById('statTotal').textContent    = produkList.length;
  document.getElementById('statTersedia').textContent = produkList.filter(p => p.stok > 0).length;
  document.getElementById('statHabis').textContent    = produkList.filter(p => p.stok == 0).length;
  document.getElementById('statKategori').textContent = new Set(produkList.map(p => p.kategori)).size;
}


function filterProduk() {
  const keyword  = document.getElementById('searchInput').value.toLowerCase();
  const kategori = document.getElementById('filterKategori').value;
  const status   = document.getElementById('filterStatus').value;
  filteredList = produkList.filter(p => {
    const matchNama = p.nama.toLowerCase().includes(keyword);
    const matchKat  = !kategori || p.kategori === kategori;
    const matchStat = !status ||
      (status === 'tersedia' && p.stok > 0) ||
      (status === 'habis'    && p.stok == 0);
    return matchNama && matchKat && matchStat;
  });
  currentPage = 1;
  renderTable();
}


function openModal() {
  document.getElementById('modalTitle').textContent = '➕ Tambah Produk Baru';
  document.getElementById('modalId').value          = '';
  document.getElementById('modalNama').value        = '';
  document.getElementById('modalHarga').value       = '';
  document.getElementById('modalStok').value        = '';
  document.getElementById('modalKategori').value    = '';
  document.getElementById('modalEmoji').value       = '🍛';
  document.getElementById('modalDeskripsi').value   = '';
  document.getElementById('modalOverlay').classList.add('open');
}


function openEdit(id) {
  const p = produkList.find(x => x.id == id);
  if (!p) return;
  document.getElementById('modalTitle').textContent = '✏️ Edit Produk';
  document.getElementById('modalId').value          = p.id;
  document.getElementById('modalNama').value        = p.nama;
  document.getElementById('modalHarga').value       = p.harga;
  document.getElementById('modalStok').value        = p.stok;
  document.getElementById('modalKategori').value    = p.kategori;
  document.getElementById('modalEmoji').value       = p.emoji ?? '🍛';
  document.getElementById('modalDeskripsi').value   = p.deskripsi ?? '';
  document.getElementById('modalOverlay').classList.add('open');
}

function closeModal() { document.getElementById('modalOverlay').classList.remove('open'); }


async function simpanProduk() {
  const id       = document.getElementById('modalId').value;
  const nama     = document.getElementById('modalNama').value.trim();
  const harga    = parseInt(document.getElementById('modalHarga').value);
  const stok     = parseInt(document.getElementById('modalStok').value);
  const kategori = document.getElementById('modalKategori').value;
  const emoji    = document.getElementById('modalEmoji').value;
  const deskripsi= document.getElementById('modalDeskripsi').value;

  if (!nama)            { showToast('⚠️ Nama produk wajib diisi!'); return; }
  if (!harga||isNaN(harga)) { showToast('⚠️ Harga wajib diisi!'); return; }
  if (isNaN(stok))      { showToast('⚠️ Stok wajib diisi!'); return; }
  if (!kategori)        { showToast('⚠️ Kategori wajib dipilih!'); return; }

  const formData = new URLSearchParams();
  formData.append('id', id);
  formData.append('nama', nama);
  formData.append('harga', harga);
  formData.append('stok', stok);
  formData.append('kategori', kategori);
  formData.append('emoji', emoji);
  formData.append('deskripsi', deskripsi);

  const res = await fetch('tambah_menu.php', { method: 'POST', body: formData });
  const text = await res.text();

  if (text.includes('Error')) {
    showToast('❌ Gagal: ' + text);
    return;
  }

  closeModal();
  showToast(id ? '✅ Produk berhasil diupdate!' : '✅ Produk berhasil ditambahkan!');
  setTimeout(() => location.reload(), 1000);
}


function konfirmasiHapus(id, nama) {
  hapusTargetId = id;
  document.getElementById('hapusNama').textContent = `Produk "${nama}" akan dihapus permanen.`;
  document.getElementById('modalHapus').classList.add('open');
}

document.getElementById('btnKonfirmasiHapus').onclick = async function() {
  const formData = new URLSearchParams();
  formData.append('hapus_id', hapusTargetId);

  const res = await fetch('hapus_produk.php', { method: 'POST', body: formData });
  closeHapus();
  showToast('🗑️ Produk berhasil dihapus!');
  setTimeout(() => location.reload(), 1000);
};

function closeHapus() { document.getElementById('modalHapus').classList.remove('open'); }

document.getElementById('modalOverlay').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});
document.getElementById('modalHapus').addEventListener('click', function(e) {
  if (e.target === this) closeHapus();
});


function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.classList.add('show');
  clearTimeout(t._timer);
  t._timer = setTimeout(() => t.classList.remove('show'), 3000);
}


function toggleSidebar() {
  document.getElementById('sidebar').classList.toggle('open');
  document.getElementById('sidebarOverlay').classList.toggle('open');
}
function closeSidebar() {
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('sidebarOverlay').classList.remove('open');
}

renderTable();
</script>
</body>
</html>