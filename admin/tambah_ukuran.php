<?php
session_start();
require '../function.php';

$produk_list = query("SELECT * FROM produk");
if (!$produk_list) {
    echo "Produk tidak ditemukan!";
    exit;
}

if (isset($_POST['submit'])) {
    $id_produk = (int)$_POST['id_produk'];
    $ukuran   = htmlspecialchars($_POST['ukuran']);
    $stok     = (int)$_POST['stok'];

    mysqli_query($conn, "INSERT INTO produk_ukuran (id_produk, ukuran, stok) VALUES ($id_produk, '$ukuran', $stok)");
    echo "<script>
            alert('Ukuran & stok berhasil ditambahkan!');
            window.location.href='index.php';
          </script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Ukuran & Stok</title>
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
    padding: 30px;
    border-radius: 20px;
    z-index: 2;
    box-shadow: 0 14px 30px rgba(0,0,0,0.15);
}

.card-custom::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, #f3b6dd, #cfe7f7);
    border-radius: 20px;
    z-index: -1;
    transform: translate(14px, 14px);
    opacity: 0.9;
}

.card-custom::after {
    content: "";
    position: absolute;
    inset: 0;
    background: #000;
    border-radius: 20px;
    z-index: -2;
    transform: translate(26px, 26px);
    opacity: 0.08;
}

.card-custom h2 {
    font-weight: bold;
    margin-bottom: 25px;
    text-align: center;
    color: #302b30ff !important;   
    background: none !important;
    -webkit-text-fill-color: initial !important;
}

.form-label {
    font-weight: 600;
}

.form-control,
.form-select {
    border-radius: 12px;
}

::placeholder {
    color: transparent !important;
}

</style>
</head>

<body>
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card-custom">
                <h2>Tambah Ukuran & Stok</h2>

                <form action="" method="post">
                    <div class="mb-3">
                        <label class="form-label">Pilih Produk</label>
                        <select name="id_produk" class="form-select" required>
                            <option value="">-- Pilih Produk --</option>
                            <?php foreach($produk_list as $p): ?>
                                <option value="<?= $p['id_produk']; ?>">
                                    <?= htmlspecialchars($p['nama_produk']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ukuran</label>
                        <input type="text" name="ukuran" class="form-control" placeholder="Misal: 36" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" placeholder="Misal: 10" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary">Kembali</a>
                        <button type="submit" name="submit" class="btn btn-success">Tambah</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
