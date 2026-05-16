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
  .sidebar { width: var(--sidebar-w); background: #fff; display: flex; flex-direction: column; padding: 24px 16px; position: fixed; top: 0; left: 0; bottom: 0; box-shadow: 2px 0 12px rgba(0,0,0,0.06); z-index: 100; }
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
  .btn-tambah { background: var(--orange); color: #fff; border: none; padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px; text-decoration: none; white-space: nowrap; }
  .btn-tambah:hover { background: var(--orange-dark); }
  .toolbar { display: flex; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; align-items: center; }
  .search-wrap { position: relative; flex: 1; min-width: 200px; }
  .search-wrap input { width: 100%; padding: 10px 16px 10px 40px; border: 1.5px solid #e8e8e8; border-radius: 8px; font-size: 14px; font-family: inherit; background: #fff; outline: none; }
  .search-wrap input:focus { border-color: var(--orange); }
  .search-wrap .search-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); font-size: 15px; color: #aaa; }
  .filter-select { padding: 10px 14px; border: 1.5px solid #e8e8e8; border-radius: 8px; font-size: 14px; font-family: inherit; background: #fff; outline: none; cursor: pointer; }
  .filter-select:focus { border-color: var(--orange); }
  .btn-cari { background: var(--orange); color: #fff; border: none; padding: 10px 18px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
  .btn-cari:hover { background: var(--orange-dark); }
  .btn-reset { background: #fff; color: #888; border: 1.5px solid #e8e8e8; padding: 10px 14px; border-radius: 8px; font-size: 14px; text-decoration: none; display: inline-block; }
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
  .actions { display: flex; gap: 8px; align-items: center; }
  .btn-edit { background: var(--orange-light); color: var(--orange-dark); border: none; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; }
  .btn-edit:hover { opacity: .75; }
  .btn-hapus { background: #fce4ec; color: #c62828; border: none; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; }
  .btn-hapus:hover { opacity: .75; }
  .empty-state { text-align: center; padding: 48px 20px; color: #aaa; }
  .empty-state .big { font-size: 48px; margin-bottom: 12px; }
  .pagination { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; border-top: 1px solid #f4f4f4; font-size: 13px; color: #888; flex-wrap: wrap; gap: 10px; }
  .page-btns { display: flex; gap: 6px; flex-wrap: wrap; }
  .page-btn { padding: 6px 12px; border: 1.5px solid #e8e8e8; border-radius: 6px; background: #fff; font-size: 13px; text-decoration: none; color: #333; display: inline-block; }
  .page-btn.active { background: var(--orange); color: #fff; border-color: var(--orange); pointer-events: none; }
  .page-btn.disabled { opacity: .4; pointer-events: none; }
  .page-btn:hover:not(.active):not(.disabled) { border-color: var(--orange); color: var(--orange-dark); }
  .notif-sukses { background: #e8f5e9; color: #388e3c; border: 1px solid #c8e6c9; padding: 12px 20px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; font-weight: 500; }
  .notif-error  { background: #fce4ec; color: #c62828; border: 1px solid #f8bbd0; padding: 12px 20px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; font-weight: 500; }
  @media (max-width: 768px) {
    .main { margin-left: 0; padding: 24px 16px; }
    .sidebar { display: none; }
    .form-row { grid-template-columns: 1fr; }
    .stats { grid-template-columns: repeat(2, 1fr); }
  }
</style>
</head>
<body>

<?php
$pesanSukses = '';
$pesanError  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {

    $hapusId = (int) $_POST['hapus_id'];

    $hapus = mysqli_query($conn, "DELETE FROM produk WHERE id = $hapusId");

    if ($hapus) {
        $pesanSukses = 'Produk berhasil dihapus.';
        $result     = mysqli_query($conn, "SELECT * FROM produk");
        $produkList = mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        $pesanError = 'Gagal menghapus produk.';
    }
}
?>

<aside class="sidebar">
  <div class="sidebar-brand">
    <h2>E-Kantin</h2>
    <p>Kelola semua produk kantin</p>
    <span class="badge-admin">ADMIN</span>
  </div>
  <nav class="sidebar-nav">
    <a class="nav-item" href="#"><span class="icon">📊</span> Dashboard</a>
    <a class="nav-item active" href="#"><span class="icon">🛍️</span> Manajemen Produk</a>
    <a class="nav-item" href="./pesanan.php"><span class="icon">📋</span> Daftar Pesanan</a>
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
    <a class="btn-tambah" href="tambah_menu.php">＋ <span>Tambah Produk</span></a>
  </div>

  <?php
  if ($pesanSukses): ?>
    <div class="notif-sukses"> <?= $pesanSukses ?></div>
  <?php endif; ?>
  <?php if ($pesanError): ?>
    <div class="notif-error"> <?= $pesanError ?></div>
  <?php endif; ?>

  <?php
  
  $statTotal    = count($produkList);
  $statTersedia = count(array_filter($produkList, fn($p) => $p['stok'] > 0));
  $statHabis    = count(array_filter($produkList, fn($p) => $p['stok'] == 0));
  $statKategori = count(array_unique(array_column($produkList, 'kategori')));
  ?>

  <div class="stats">
    <div class="stat-card">
      <div class="label">Total Produk</div>
      <div class="value"><?= $statTotal ?></div>
      <div class="sub">Semua kategori</div>
    </div>
    <div class="stat-card">
      <div class="label">Tersedia</div>
      <div class="value"><?= $statTersedia ?></div>
      <div class="sub">Stok ada</div>
    </div>
    <div class="stat-card">
      <div class="label">Habis</div>
      <div class="value"><?= $statHabis ?></div>
      <div class="sub">Perlu restock</div>
    </div>
    <div class="stat-card">
      <div class="label">Kategori</div>
      <div class="value"><?= $statKategori ?></div>
      <div class="sub">Jenis produk</div>
    </div>
  </div>

  <?php
  $search    = isset($_GET['search'])   ? trim($_GET['search'])   : '';
  $filterKat = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';
  $filterSts = isset($_GET['status'])   ? trim($_GET['status'])   : '';

 
  $filtered = array_filter($produkList, function($p) use ($search, $filterKat, $filterSts) {
   
      $cokNama = ($search === '') || stripos($p['nama'], $search) !== false;

      $cokKat  = ($filterKat === '') || $p['kategori'] === $filterKat;

      $cokSts  = ($filterSts === '')
               || ($filterSts === 'tersedia' && $p['stok'] > 0)
               || ($filterSts === 'habis'    && $p['stok'] == 0);

      return $cokNama && $cokKat && $cokSts;
  });

  
  $filtered = array_values($filtered);
  ?>

  
  <form method="GET" action="" class="toolbar">
    <div class="search-wrap">
      <span class="search-icon">🔍</span>

      <input type="text" name="search"
             placeholder="Cari nama produk..."
             value="<?= htmlspecialchars($search) ?>">
    </div>

    <select class="filter-select" name="kategori">
      <option value="">Semua Kategori</option>
      <?php
     
      foreach (['Makanan Berat', 'Cemilan', 'Minuman', 'Dessert'] as $kat): ?>
        <option value="<?= $kat ?>" <?= $filterKat === $kat ? 'selected' : '' ?>>
          <?= $kat ?>
        </option>
      <?php endforeach; ?>
    </select>

    <select class="filter-select" name="status">
      <option value="">Semua Status</option>
      <option value="tersedia" <?= $filterSts === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
      <option value="habis"    <?= $filterSts === 'habis'    ? 'selected' : '' ?>>Habis</option>
    </select>

    <button type="submit" class="btn-cari">🔍 Cari</button>
   
  </form>

  <?php
  $perHalaman  = 5;
  $totalData   = count($filtered);

  $halamanAktif = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;

  $totalHalaman = $totalData > 0 ? (int) ceil($totalData / $perHalaman) : 1;

  $halamanAktif = min($halamanAktif, $totalHalaman);

  $offset = ($halamanAktif - 1) * $perHalaman;

  $produkHalaman = array_slice($filtered, $offset, $perHalaman);

  $barisMulai  = $offset + 1;
  $barisSampai = min($offset + $perHalaman, $totalData);

  function urlHalaman($page, $search, $filterKat, $filterSts) {
      return '?' . http_build_query(array_filter([
          'search'   => $search,
          'kategori' => $filterKat,
          'status'   => $filterSts,
          'page'     => $page,
      ]));
  }
  ?>

  
  <div class="table-card">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>

          <?php if (empty($produkHalaman)): ?>
           
            <tr>
              <td colspan="7">
                <div class="empty-state">
                  <div class="big">🍽️</div>
                  <p>Tidak ada produk ditemukan.</p>
                </div>
              </td>
            </tr>

          <?php else: ?>
            <?php
           
            foreach ($produkHalaman as $i => $p):

                $no = $offset + $i + 1;

                $habis = (int) $p['stok'] === 0;

                $stokLow = !$habis && (int) $p['stok'] <= 3;

                $badgeClass = $habis ? 'badge-habis' : 'badge-tersedia';
                $badgeTeks  = $habis ? 'Habis' : 'Tersedia';

                
                $stokClass = $stokLow ? 'stok-low' : '';

               
                $deskripsi = $p['deskripsi'] ?? '';
            ?>
            <tr>
              <td><?= $no ?></td>
              <td>
                <div class="product-info">
                  <div>
                    <div class="product-name"><?= htmlspecialchars($p['nama']) ?></div>
                    <div class="product-cat"><?= htmlspecialchars($deskripsi) ?></div>
                  </div>
                </div>
              </td>
              <td><?= htmlspecialchars($p['kategori']) ?></td>

              
              <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>

              <td <?= $stokClass ? "class=\"$stokClass\"" : '' ?>><?= (int) $p['stok'] ?></td>

              <td><span class="badge <?= $badgeClass ?>"><?= $badgeTeks ?></span></td>

              <td>
                <div class="actions">
                 
                  <a class="btn-edit" href="edit_produk.php?id=<?= $p['id'] ?>">✏️ Edit</a>

                 
                  <form method="POST" action="">
                    <input type="hidden" name="hapus_id" value="<?= $p['id'] ?>">
                    <button type="submit" class="btn-hapus">🗑️ Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>

          <?php endif; ?>

        </tbody>
      </table>
    </div>

  
    <div class="pagination">
      
      <span>
        <?php if ($totalData === 0): ?>
          Tidak ada produk
        <?php else: ?>
          Menampilkan <?= $barisMulai ?>–<?= $barisSampai ?> dari <?= $totalData ?> produk
        <?php endif; ?>
      </span>

      <div class="page-btns">
       
        <a class="page-btn <?= $halamanAktif <= 1 ? 'disabled' : '' ?>"
           href="<?= urlHalaman($halamanAktif - 1, $search, $filterKat, $filterSts) ?>">
          ‹ Prev
        </a>

        <?php
        
        for ($p = 1; $p <= $totalHalaman; $p++): ?>
          <a class="page-btn <?= $p === $halamanAktif ? 'active' : '' ?>"
             href="<?= urlHalaman($p, $search, $filterKat, $filterSts) ?>">
            <?= $p ?>
          </a>
        <?php endfor; ?>

       
        <a class="page-btn <?= $halamanAktif >= $totalHalaman ? 'disabled' : '' ?>"
           href="<?= urlHalaman($halamanAktif + 1, $search, $filterKat, $filterSts) ?>">
          Next ›
        </a>
      </div>
    </div>

  </div>

</main>
</body>
</html>