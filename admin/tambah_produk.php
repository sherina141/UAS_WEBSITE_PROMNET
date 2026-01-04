<?php
session_start();
require '../function.php';

$kategori = query("SELECT * FROM kategori");

if (isset($_POST['submit'])) {
    if (tambah_produk_admin($_POST) > 0) {
        echo "<script>
                alert('Produk berhasil ditambahkan!');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Produk gagal ditambahkan!');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    min-height: 100vh;
    font-family: Arial, sans-serif;
    background-color: #e79dcdff;
    background-image:
        radial-gradient(rgba(255,255,255,0.25) 1px, transparent 1px);
    background-size: 18px 18px;
}

.card-custom {
    position: relative;
    background: #ffffff;
    padding: 35px;
    border-radius: 22px;
    z-index: 2;

    box-shadow:
        0 15px 30px rgba(0,0,0,0.15);
}

.card-custom::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, #f3b6dd, #cfe7f7);
    border-radius: 22px;
    z-index: -1;
    transform: translate(16px, 16px);
    opacity: 0.9;
}

.card-custom::after {
    content: "";
    position: absolute;
    inset: 0;
    background: #000;
    border-radius: 22px;
    z-index: -2;
    transform: translate(26px, 26px);
    opacity: 0.08;
}

.img-preview {
    display: block;         
    margin-top: 12px;
    max-width: 190px;        
    max-height: 160px;       
    border-radius: 12px;
    object-fit: cover;
    box-shadow: 0 6px 14px rgba(0,0,0,0.2);
}
</style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-custom">

                <h2>Tambah Produk</h2>

                <form action="" method="post" enctype="multipart/form-data">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Harga</label>
                            <input type="number" name="harga" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Kategori</label>
                            <select name="id_kategori" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach($kategori as $kat): ?>
                                    <option value="<?= $kat['id_kategori']; ?>">
                                        <?= $kat['nama_kategori']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gambar Produk</label>
                        <input type="file" name="gambar" class="form-control" id="gambar" onchange="previewImage()">
                        <img id="img-preview" class="img-preview">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary">Kembali</a>
                        <button type="submit" name="submit" class="btn btn-success">
                            Simpan Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage() {
    const preview = document.getElementById('img-preview');
    const file = document.getElementById('gambar').files[0];
    if (!file) {
        preview.src = '';
        return;
    }
    const reader = new FileReader();
    reader.onload = () => preview.src = reader.result;
    reader.readAsDataURL(file);
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
