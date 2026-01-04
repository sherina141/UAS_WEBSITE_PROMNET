<?php
session_start();
require '../function.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') {
    header("Location: ../login.php");
    exit;
}

$nama = $_SESSION['nama'];

if(isset($_GET['id'])) {
    $id_produk = (int)$_GET['id'];
    $produk = query("SELECT * FROM produk WHERE id_produk = $id_produk")[0];

    if($produk) {
        if(isset($_SESSION['cart'][$id_produk])) {
            $_SESSION['cart'][$id_produk]['qty'] += 1;
            $_SESSION['cart'][$id_produk]['subtotal'] = $_SESSION['cart'][$id_produk]['qty'] * $produk['harga'];
        } else {
            $_SESSION['cart'][$id_produk] = [
                'nama' => $produk['nama_produk'],
                'harga' => $produk['harga'],
                'qty' => 1,
                'subtotal' => $produk['harga']
            ];
        }
    }
    header("Location: keranjang.php");
    exit;
}

$produk = query("SELECT * FROM produk");

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

$reviews_user = query("
    SELECT p.nama_produk, r.rating, r.komentar
    FROM review r
    JOIN produk p ON r.id_produk = p.id_produk
    WHERE r.id_user = $user_id
    ORDER BY r.tanggal DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>User | Shoesrin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css"/>

<style>
body { font-family: 'Inter', sans-serif; background: #f5f5f5; }

.hero { 
    background: linear-gradient(135deg, #ef6fdaff, #d07eeeff); 
    padding: 60px 0; 
    border-radius: 15px; 
}
.swiper { 
    width: 90%; 
    margin: auto; 
}
.swiper-slide { 
    display: flex; 
    justify-content: center; 
    align-items: center; 
    transition: 0.4s; 
    opacity: 0.4; 
    transform: scale(0.8); 
}
.swiper-slide-active { 
    opacity: 1; 
    transform: scale(1.15); 
}
.swiper-slide-prev, .swiper-slide-next { 
    opacity: 0.7; 
    transform: scale(0.95); 
}
.swiper-slide img { 
    width: 260px; 
    object-fit: contain; 
    filter: drop-shadow(0 20px 30px rgba(0,0,0,0.25)); 
}

.product-card { 
    border-radius: 15px; 
    background: #fff; 
    box-shadow: 0 10px 25px rgba(0,0,0,0.15); 
}
.product-card img { 
    height: 220px; 
    object-fit: cover; 
    border-top-left-radius: 15px; 
    border-top-right-radius: 15px; 
}

.product-card .price { 
    font-weight: bold; 
    color: #ff4d4f; 
}

footer { 
    background: linear-gradient(135deg, #4c8fe1ff, #a78bfa, #e05aa4ff); 
    color: #fff; padding: 40px 0; 
}

#logoutModal .modal-content { 
    border-radius: 20px; 
    border: none; box-shadow: 0 25px 50px rgba(0,0,0,0.25); 
}

#logoutModal .modal-header, #logoutModal .modal-footer { 
    border: none; 
}

#logoutModal .modal-body { 
    font-size: 0.95rem; 
    color: #555; 
}

.product-card {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    padding: 15px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.product-card:hover {
    transform: translateY(-8px) scale(1.02); 
    box-shadow: 0 15px 30px rgba(0,0,0,0.25);
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
<div class="container">
    <a class="navbar-brand fw-bold fs-4" href="index.php">Shoesrin</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbar">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="userNavbar">
        <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item me-3"><a class="nav-link active fw-semibold" href="index.php">Home</a></li>
            <li class="nav-item me-3"><a class="nav-link" href="#products">Product</a></li>
            <li class="nav-item me-3"><a class="nav-link" href="keranjang.php">Keranjang</a></li>
            <li class="nav-item me-3"><a class="nav-link" href="riwayat.php">Riwayat</a></li>
            <li class="nav-item me-3 fw-semibold">Halo, <?= htmlspecialchars($nama); ?></li>
            <li class="nav-item">
                <button class="btn btn-danger btn-sm d-flex align-items-center gap-1"
                        data-bs-toggle="modal" data-bs-target="#logoutModal">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </li>
        </ul>
    </div>
</div>
</nav>

<!-- HERO SLIDER -->
<section class="hero mb-5">
<div class="swiper mySwiper">
    <div class="swiper-wrapper">
        <?php foreach ($produk as $p) : ?>
        <div class="swiper-slide">
            <img src="../dist/assets/img/<?= htmlspecialchars($p['gambar']); ?>">
        </div>
        <?php endforeach; ?>
    </div>
    <div class="swiper-pagination"></div>
</div>
</section>

<!-- PRODUCTS -->
<section id="products" class="py-5">
<div class="container">
    <h2 class="fw-bold text-center mb-5">Products</h2>
    <div class="row g-4 justify-content-center">
        <?php foreach ($produk as $p) : ?>
        <div class="col-lg-3 col-md-4 col-sm-6">
            <div class="card product-card h-100">
                <img src="../dist/assets/img/<?= htmlspecialchars($p['gambar']); ?>">
                <div class="card-body text-center">
                    <h5><?= htmlspecialchars($p['nama_produk']); ?></h5>
                    <p><?= htmlspecialchars($p['deskripsi']); ?></p>
                    <p class="price">Rp <?= number_format($p['harga'],0,',','.'); ?></p>
                    <a href="detail_produk.php?id=<?= $p['id_produk']; ?>" class="btn btn-primary btn-sm">Lihat Detail</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</section>

<!-- FOOTER -->
<footer>
<div class="container">
<div class="row">
    <div class="col-md-4">
        <h6 class="fw-bold">Tentang Shoesrin</h6>
        <p class="small">Shoesrin adalah toko sepatu online dengan koleksi terbaik.
            Bahan yang halus dan nyaman sekali, jadi ayo belanja produk sepatu disini!</p>
    </div>
    <div class="col-md-4">
        <h6 class="fw-bold">Link Cepat</h6>
        <a href="index.php" class="text-white d-block">Home</a>
        <a href="#products" class="text-white d-block">Product</a>
        <a href="keranjang.php" class="text-white d-block">Keranjang</a>
    </div>
    <div class="col-md-4">
        <h6 class="fw-bold">Hubungi Kami</h6>
        <p class="small">08xxxxxxxxx</p>
        <p class="small">shoesrin@gmail.com</p>
        <p class="small">admin@toko.com</p>
    </div>
</div>
<hr>
<p class="text-center small mb-0">© 2026 Shoesrin</p>
</div>
</footer>

<!-- LOGOUT MODAL -->
<div class="modal fade" id="logoutModal" tabindex="-1">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">
    <div class="modal-header justify-content-center">
        <h5 class="modal-title fw-semibold">
            <i class="bi bi-exclamation-circle text-danger me-2"></i>
            Konfirmasi Logout
        </h5>
    </div>
    <div class="modal-body text-center">
        Kamu yakin ingin <strong>logout</strong> dari akun ini?
    </div>
    <div class="modal-footer justify-content-center gap-2">
        <button class="btn btn-outline-secondary btn-sm px-4" data-bs-dismiss="modal">Batal</button>
        <a href="../logout.php" class="btn btn-danger btn-sm px-4">Logout</a>
    </div>
</div>
</div>
</div>

<!-- SCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

<script>
new Swiper(".mySwiper", {
    centeredSlides: true,
    slidesPerView: 3,
    loop: true,
    autoplay: { delay: 2500 },
    pagination: { el: ".swiper-pagination", clickable: true }
});
</script>
</body>
</html>