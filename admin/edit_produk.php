<?php
session_start();
require '../function.php';

$id_produk = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$produk = query("SELECT * FROM produk WHERE id_produk=$id_produk")[0];
if (!$produk) {
    echo "Produk tidak ditemukan!";
    exit;
}

$kategori = query("SELECT * FROM kategori");

$ukuran_list = query("SELECT * FROM produk_ukuran WHERE id_produk=$id_produk ORDER BY ukuran ASC");

if (isset($_POST['submit_produk'])) {
    $nama_produk = htmlspecialchars($_POST['nama_produk']);
    $harga       = (int)$_POST['harga'];
    $deskripsi   = htmlspecialchars($_POST['deskripsi']);
    $id_kategori = (int)$_POST['id_kategori'];

    if ($_FILES['gambar']['error'] === 0) {
        $gambar_tmp = $_FILES['gambar']['tmp_name'];
        $gambar_name = $_FILES['gambar']['name'];
        move_uploaded_file($gambar_tmp, "../assets/img/$gambar_name");
    } else {
        $gambar_name = $produk['gambar'];
    }

    mysqli_query($conn, "UPDATE produk SET 
                nama_produk='$nama_produk',
                harga=$harga,
                deskripsi='$deskripsi',
                id_kategori=$id_kategori,
                gambar='$gambar_name'
              WHERE id_produk=$id_produk");

    echo "<script>alert('Produk berhasil diupdate!'); window.location.href='edit_produk.php?id=$id_produk';</script>";
}

if (isset($_POST['submit_ukuran'])) {
    $id_ukuran = (int)$_POST['id_ukuran'];
    $ukuran    = (int)$_POST['ukuran'];
    $stok      = (int)$_POST['stok'];

    mysqli_query($conn, "UPDATE produk_ukuran SET ukuran=$ukuran, stok=$stok WHERE id_ukuran=$id_ukuran");
    echo "<script>alert('Ukuran & stok berhasil diupdate!'); window.location.href='edit_produk.php?id=$id_produk';</script>";
}

if (isset($_GET['hapus_ukuran'])) {
    $id_ukuran = (int)$_GET['hapus_ukuran'];
    mysqli_query($conn, "DELETE FROM produk_ukuran WHERE id_ukuran=$id_ukuran");
    echo "<script>alert('Ukuran berhasil dihapus!'); window.location.href='edit_produk.php?id=$id_produk';</script>";
}


if (isset($_POST['tambah_ukuran'])) {
    $ukuran = (int)$_POST['ukuran_baru'];
    $stok   = (int)$_POST['stok_baru'];
    mysqli_query($conn, "INSERT INTO produk_ukuran (id_produk, ukuran, stok) VALUES ($id_produk, $ukuran, $stok)");
    echo "<script>alert('Ukuran baru berhasil ditambahkan!'); 
    window.location.href='edit_produk.php?id=$id_produk';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Produk & Ukuran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { 
    background: #e79dcdff; 
}

.card-custom { 
    background: #fff; 
    padding: 25px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); 
    margin-bottom: 20px;
}

.img-preview { 
    max-height: 150px; margin-top: 10px; border-radius: 10px; object-fit: cover; 
}

.form-label { 
    font-weight: 600; 
}

.bg-dot {
    background-color: #f3a6d8;
    background-image: radial-gradient(
        rgba(255,255,255,0.25) 1px,
        transparent 1px
    );
    background-size: 18px 18px;
    min-height: 100vh;
}

.card-3d {
    max-width: 1100px;
    margin: 40px auto;
    background: linear-gradient(135deg, #f7d1ea, #e6e9f9);
    border-radius: 22px;
    padding: 35px;
    box-shadow: 0 30px 60px rgba(0,0,0,0.25), 0 10px 25px rgba(0,0,0,0.15);
}

.card-3d h3,
.card-3d h4 {
    font-weight: 700;
}

.card-3d table {
    background: #fff;
    border-radius: 14px;
    overflow: hidden;
}

.btn-kembali {
    margin-left: 100px;
}
</style>
</head>
<body class="bg-dot">
<div class="container mt-5 mb-5">
    <div class="card-3d">
        <h3>Edit Produk</h3>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" value="<?= htmlspecialchars($produk['nama_produk']); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" value="<?= $produk['harga']; ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3" required><?= htmlspecialchars($produk['deskripsi']); ?></textarea>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-select" required>
                        <?php foreach($kategori as $kat): ?>
                            <option value="<?= $kat['id_kategori']; ?>" <?= ($kat['id_kategori']==$produk['id_kategori'])?'selected':''; ?>>
                                <?= $kat['nama_kategori']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Gambar Produk</label>
                <input type="file" name="gambar" class="form-control" id="gambar" onchange="previewImage()">
                <img id="img-preview" class="img-preview" src="../assets/img/<?= $produk['gambar']; ?>">
            </div>
            <button type="submit" name="submit_produk" class="btn btn-warning">Update Produk</button>
        </form>
    </div>

    <div class="container mt-5 mb-5"></div>
    <a href="index.php" class="btn btn-secondary mb-3 btn-kembali">← Kembali</a>

    <div class="card-3d">
        <h3>Edit Ukuran & Stok</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Ukuran</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($ukuran_list as $u): ?>
                <tr>
                    <form action="" method="post">
                        <td><input type="number" name="ukuran" class="form-control" value="<?= $u['ukuran']; ?>" required></td>
                        <td><input type="number" name="stok" class="form-control" value="<?= $u['stok']; ?>" required></td>
                        <td>
                            <input type="hidden" name="id_ukuran" value="<?= $u['id_ukuran']; ?>">
                            <button type="submit" name="submit_ukuran" class="btn btn-warning btn-sm">Update</button>
                            <a href="?id=<?= $id_produk; ?>&hapus_ukuran=<?= $u['id_ukuran']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus ukuran ini?')">Hapus</a>
                        </td>
                    </form>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

<script>
function previewImage() {
    const preview = document.getElementById('img-preview');
    const file = document.getElementById('gambar').files[0];
    if (!file) { preview.src = '../assets/img/<?= $produk['gambar']; ?>'; return; }
    const reader = new FileReader();
    reader.onload = () => preview.src = reader.result;
    reader.readAsDataURL(file);
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
