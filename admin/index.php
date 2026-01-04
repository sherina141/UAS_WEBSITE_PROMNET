<?php
session_start();
require '../function.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['role'] === 'admin') {
    
} else {
    
}

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

if ($keyword !== '') {
    $produk = query("
        SELECT 
            p.id_produk,
            p.nama_produk,
            p.deskripsi,
            p.harga,
            p.gambar,
            k.nama_kategori
        FROM produk p
        JOIN kategori k ON p.id_kategori = k.id_kategori
        WHERE 
            p.nama_produk LIKE '%$keyword%' OR
            p.deskripsi LIKE '%$keyword%' OR
            k.nama_kategori LIKE '%$keyword%'
    ");
} else {
    $produk = query("
        SELECT 
            p.id_produk,
            p.nama_produk,
            p.deskripsi,
            p.harga,
            p.gambar,
            k.nama_kategori
        FROM produk p
        JOIN kategori k ON p.id_kategori = k.id_kategori
    ");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f7fb;
    margin: 0;
}

.sidebar {
    width: 250px;
    height: 100vh;
    background: linear-gradient(180deg, #e87ec3ff, #d25cb4ff);
    color: #fff;
    float: left;
    display: flex;
    flex-direction: column;
    padding-top: 20px;
}

.sidebar h4 {
    text-align: center;
    margin-bottom: 20px;
    font-weight: bold;
}

.sidebar a {
    color: #fff;
    display: block;
    padding: 12px 20px;
    text-decoration: none;
    margin-bottom: 5px;
    border-radius: 5px;
    font-weight: 500;
    background: linear-gradient(90deg, #e87ec3ff, #e69cd3ff);
    transition: 0.3s;
}

.sidebar a:hover {
    background: linear-gradient(90deg, #e87ec3ff, #e69cd3ff);
}

.sidebar a.btn-success {
    margin: 5px 20px;
    text-align: center;
}

.main {
    margin-left: 250px;
    padding: 25px;
}

.main h3 {
    background: linear-gradient(90deg, #e87ec3ff, #e69cd3ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: bold;
}

.header-produk {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    gap: 12px;
}

.table img {
    width: 55px;
    border-radius: 8px;
}

.ukuran-stok {
    display: flex;
    gap: 4px;
    justify-content: center;
    flex-wrap: wrap;
}

.ukuran-item {
    background: #f1f1f1;
    padding: 2px 6px;
    border-radius: 5px;
    font-size: 0.85rem;
}

.aksi-group {
    display: flex;
    gap: 5px;
    justify-content: center;
}

.notif-success {
    padding: 10px;
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #10b981;
    margin-bottom: 15px;
    border-radius: 5px;
    text-align: center;
}

.table-responsive {
    background: #ffffff;
    border-radius: 18px;
    padding: 18px;
    box-shadow:
        0 18px 35px rgba(0, 0, 0, 0.15),
        0 8px 15px rgba(0, 0, 0, 0.1);
}

.table thead th {
    background: linear-gradient(90deg, #e87ec3ff, #e69cd3ff);
    color: #fff;
    border: none;
}

.table tbody tr {
    transition: all 0.25s ease;
}

.table tbody tr:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 18px rgba(0,0,0,0.12);
}

.table td {
    vertical-align: middle;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 10px;
}

.sidebar a i {
    width: 18px;
    text-align: center;
}

.sidebar-divider {
    margin: 10px 20px;
    border-top: 1px solid rgba(255,255,255,0.4);
}

.sidebar a.logout {
    color: #cc1313ff;
    font-weight: 600;
}

.sidebar a.logout i {
    color: #cc1313ff;
}

.sidebar a.logout:hover {
    background: rgba(255,255,255,0.15);
    color: #fff;
}
</style>
</head>
<body>

<div class="sidebar">
    <h4>Toko sepatu</h4>

    <a href="index.php">
        <i class="fa-solid fa-house"></i> Dashboard </a>

    <a href="produk.php">
        <i class="fa-solid fa-box"></i> Data Produk </a>

    <a href="tambah_produk.php">
        <i class="fa-solid fa-plus"></i> Tambah Produk </a>

    <a href="tambah_ukuran.php">
        <i class="fa-solid fa-ruler"></i> Tambah Ukuran </a>

    <a href="pesanan.php">
        <i class="fa-solid fa-cart-shopping"></i> Pesanan </a>

    <a href="verifikasi_pembayaran.php">
    <i class="fa-solid fa-circle-check"></i> Verifikasi Pembayaran</a>

    <div class="sidebar-divider"></div>
    <a href="#" id="btnLogout" class="logout">
        <i class="fa-solid fa-right-from-bracket"></i> Logout </a>
    </div>

<div class="main">
    <h3>Selamat datang, <?= htmlspecialchars($_SESSION['nama']); ?> ! 🌺</h3>

    <div class="header-produk">
    <h5>Data Produk</h5>
    <div class="d-flex align-items-center gap-3">

        <form method="GET" class="d-flex gap-2">
            <input type="text" name="keyword" class="form-control"
                   placeholder="Cari produk..."
                   value="<?= htmlspecialchars($keyword); ?>">
            <button class="btn btn-primary">Cari</button>

            <?php if ($keyword !== ''): ?>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            <?php endif; ?>
        </form>
    </div>
</div>

    <?php if (isset($_GET['notif']) && $_GET['notif'] == 'success'): ?>
        <div class="notif-success">Produk berhasil dihapus!</div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>ID Produk</th>
                    <th>Nama Kategori</th>
                    <th>Nama Produk</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th>Gambar</th>
                    <th>Ukuran & Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($produk)): ?>
                <tr><td colspan="9">Data tidak ditemukan</td></tr>
            <?php endif; ?>

            <?php $no=1; foreach ($produk as $p): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $p['id_produk']; ?></td>
                    <td><?= $p['nama_kategori']; ?></td>
                    <td><?= $p['nama_produk']; ?></td>
                    <td><?= $p['deskripsi']; ?></td>
                    <td>Rp <?= number_format($p['harga'],0,",","."); ?></td>
                    <td>
                        <img src="../dist/assets/img/<?= htmlspecialchars($p['gambar']); ?>">
                    </td>
                    <td>
                        <?php
                        $ukuran = query("SELECT * FROM produk_ukuran WHERE id_produk=".$p['id_produk']);
                        if ($ukuran) {
                            echo '<div class="ukuran-stok">';
                            foreach ($ukuran as $u) {
                                echo '<span class="ukuran-item">'.$u['ukuran'].':'.$u['stok'].'</span>';
                            }
                            echo '</div>';
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>
                    <td>
                    <div class="aksi-group">
                     <a href="edit_produk.php?id=<?= (int)$p['id_produk']; ?>"
                      class="btn btn-warning btn-sm">Edit</a>

                     <a href="hapus_produk.php?id=<?= (int)$p['id_produk']; ?>"
                     class="btn btn-danger btn-sm"
                     onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                   </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
    <div class="modal-content shadow-lg" style="border-radius: 15px; transform: perspective(1000px) rotateX(5deg);">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Konfirmasi Logout</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        Apakah kamu yakin ingin logout?
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <a href="../logout.php" class="btn btn-danger">Ya, Logout</a>
      </div>
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const btnLogout = document.getElementById('btnLogout');
  const logoutModal = new bootstrap.Modal(document.getElementById('logoutModal'));

  btnLogout.addEventListener('click', (e) => {
    e.preventDefault(); 
    logoutModal.show();
  });
</script>

</body>
</html>
