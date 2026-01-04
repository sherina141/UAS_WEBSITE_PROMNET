<?php
session_start();
require '../function.php';

if(!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) die("ID produk tidak ditemukan!");
$id_produk = (int)$_GET['id'];

$produk_data = query("SELECT * FROM produk WHERE id_produk = $id_produk");
if(count($produk_data) == 0) die("Produk tidak ditemukan!");
$produk = $produk_data[0];

$reviews = query("
    SELECT r.*, u.nama 
    FROM review r 
    JOIN users u ON r.id_user = u.id_user 
    WHERE r.id_produk = $id_produk 
    ORDER BY r.tanggal DESC
");

if (isset($_POST['add_cart'])) {
    $id = $_POST['id_produk'];

    if (!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = [
            'id_produk' => $id,
            'nama' => $produk['nama_produk'],
            'harga' => $produk['harga'],
            'gambar' => $produk['gambar'],
            'qty' => 1
        ];
    } else {
        $_SESSION['cart'][$id]['qty'] += 1;
    }

    header("Location: keranjang.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Produk | <?= htmlspecialchars($produk['nama_produk']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #f08adaff, #bff1f7ff); 
      min-height: 100vh;
      padding: 40px 15px;
    }

    .product-card {
      max-width: 900px;
      margin: auto;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 15px 40px rgba(0,0,0,0.2);
      background: white;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
    }

    .product-card img {
      max-height: 400px;
      width: 100%;
      object-fit: contain;
      padding: 20px;
    }

    .product-info {
      padding: 40px;
    }

    .product-info h2 {
      color: #2575fc;
      font-weight: 800;
      margin-bottom: 15px;
    }

    .product-info .price {
      font-size: 1.8rem;
      font-weight: bold;
      color: #ff4d4f;
      margin-bottom: 25px;
    }

    .btn-add {
      padding: 12px 30px;
      font-size: 1.1rem;
      border-radius: 12px;
      background: #2575fc;
      border: none;
      transition: all 0.3s ease;
    }

    .btn-add:hover {
      transform: translateY(-3px);
      background: #1a5cc7;
    }

    /* Styling Review */
    .review-section {
        max-width: 900px;
        margin: 30px auto;
        background: rgba(255, 255, 255, 0.9);
        padding: 30px;
        border-radius: 20px;
    }

    .review-item {
        background: white;
        padding: 15px;
        border-radius: 15px;
        margin-bottom: 15px;
        border-left: 5px solid #f08adaff;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }

    .star-color { color: #ffb400; }
    
    .back-link {
        display: inline-block;
        margin-bottom: 20px;
        color: white;
        text-decoration: none;
        font-weight: 600;
    }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" class="back-link"><i class="bi bi-arrow-left"></i> Kembali ke Home</a>

    <div class="product-card">
      <div class="col-md-6 text-center">
        <img src="../dist/assets/img/<?= htmlspecialchars($produk['gambar']); ?>" alt="Gambar Produk">
      </div>

      <div class="col-md-6 product-info">
        <h2><?= htmlspecialchars($produk['nama_produk']); ?></h2>
        <p class="text-muted"><?= htmlspecialchars($produk['deskripsi']); ?></p>
        <p class="price">Rp <?= number_format($produk['harga'],0,',','.'); ?></p>

        <form method="post">
          <input type="hidden" name="id_produk" value="<?= $produk['id_produk']; ?>">
          <button type="submit" name="add_cart" class="btn btn-primary btn-add">
            <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
          </button>
        </form>
      </div>
    </div>

    <div class="review-section">
        <h4 class="fw-bold mb-4"><i class="bi bi-chat-left-heart text-danger"></i> Review Pelanggan</h4>
        
        <?php if (empty($reviews)) : ?>
            <div class="text-center py-4">
                <i class="bi bi-chat-dots fs-1 text-muted"></i>
                <p class="text-muted">Belum ada review untuk sepatu ini. Jadi yang pertama memberikan ulasan!</p>
            </div>
        <?php else : ?>
            <?php foreach ($reviews as $rev) : ?>
                <div class="review-item">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <strong class="d-block text-dark"><?= htmlspecialchars($rev['nama']); ?></strong>
                            <div class="star-color small mb-2">
                                <?php 
                                for($i=1; $i<=5; $i++){
                                    if($i <= $rev['rating']) echo '<i class="bi bi-star-fill"></i>';
                                    else echo '<i class="bi bi-star"></i>';
                                }
                                ?>
                            </div>
                        </div>
                        <small class="text-muted"><?= date('d/m/Y', strtotime($rev['tanggal'])); ?></small>
                    </div>
                    <p class="mb-0 text-secondary" style="font-style: italic;">"<?= htmlspecialchars($rev['komentar']); ?>"</p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>