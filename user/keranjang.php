<?php
session_start();
require '../function.php';

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'user'){
    header("Location: ../login.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];

foreach($cart as $id => &$item){
    if(!isset($item['subtotal'])){
        $item['subtotal'] = $item['harga'] * $item['qty'];
    }
}
unset($item); 

$total = 0;
foreach($cart as $item){
    $total += $item['subtotal'];
}

if(isset($_GET['hapus'])){
    $id = (int)$_GET['hapus'];
    unset($_SESSION['cart'][$id]);
    header("Location: keranjang.php");
    exit;
}

if(isset($_GET['update']) && isset($_GET['id'])){
    $id = (int)$_GET['id'];
    $action = $_GET['update'];

    if(isset($_SESSION['cart'][$id])){
        if($action == 'plus'){
            $_SESSION['cart'][$id]['qty'] += 1;
        } elseif($action == 'minus'){
            $_SESSION['cart'][$id]['qty'] -= 1;
            if($_SESSION['cart'][$id]['qty'] <= 0){
                unset($_SESSION['cart'][$id]);
            }
        }
        if(isset($_SESSION['cart'][$id])){
            $_SESSION['cart'][$id]['subtotal'] = $_SESSION['cart'][$id]['qty'] * $_SESSION['cart'][$id]['harga'];
        }
    }
    header("Location: keranjang.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Keranjang | Shoesrin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    min-height: 100vh;
    font-family: Arial, sans-serif;
    background-color: #e79dcdff;
    background-image:
        radial-gradient(rgba(255,255,255,0.25) 1px, transparent 1px);
    background-size: 18px 18px;
}

.table-3d {
    border-collapse: separate;
    border-spacing: 0;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    border-radius: 15px;
    overflow: hidden;
    background: linear-gradient(145deg, #ffffff, #d1def3);
}
.table-3d th, .table-3d td {
    padding: 12px;
    text-align: center;
}
.table-3d th {
    background: linear-gradient(to right, #f956a5ff);
    color: white;
}
.table-3d tr {
    transition: transform 0.2s, box-shadow 0.2s;
}
.table-3d tr:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
.qty-btn { width:30px; }
.btn-checkout {
    background: linear-gradient(135deg, #802263ff);
    color: #fff;
    border: none;
}
.btn-checkout:hover {
    background: linear-gradient(135deg, #852271ff);
}

.btn {
    display: inline-block;
    padding: 15px 35px;
    font-size: 18px;
    font-weight: 600;
    border-radius: 12px;
    text-decoration: none;
    text-align: center;
    color: #fff;
    position: relative;
    overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s, background 0.2s;
    cursor: pointer;
}

.btn-primary { background: #ff4d4f; }
.btn-secondary { background: #6c757d; }

.btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.25);
}

.ripple-btn::after {
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0; left: 0;
    background: rgba(177, 96, 96, 0.3);
    border-radius: 12px;
    opacity: 0;
    transition: opacity 0.4s, transform 0.4s;
    transform: scale(0);
}

.ripple-btn:active::after {
    opacity: 1;
    transform: scale(2);
    transition: 0s;
}

</style>
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Keranjang Belanja</h2>

    <?php if(!empty($cart)): ?>
    <form method="post" action="checkout.php">
    <table class="table table-3d">
        <thead>
            <tr>
                <th>Pilih</th>
                <th>Produk</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($cart as $id => $item): 
            $total += $item['subtotal'];
        ?>
            <tr>
                <td>
                    <input type="checkbox" name="checkout_ids[]" value="<?= $id; ?>">
                </td>
                <td><?= htmlspecialchars($item['nama']); ?></td>
                <td>Rp <?= number_format($item['harga'],0,',','.'); ?></td>
                <td>
                    <a href="keranjang.php?update=minus&id=<?= $id; ?>" class="btn btn-sm btn-secondary qty-btn">-</a>
                    <span class="mx-2"><?= $item['qty']; ?></span>
                    <a href="keranjang.php?update=plus&id=<?= $id; ?>" class="btn btn-sm btn-secondary qty-btn">+</a>
                </td>
                <td>Rp <?= number_format($item['subtotal'],0,',','.'); ?></td>
                <td>
                    <a href="keranjang.php?hapus=<?= $id; ?>" class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h4 class="text-end mt-3">Total: Rp <?= number_format($total,0,',','.'); ?></h4>

        <div class="text-end mt-3">
            <a href="index.php" class="btn btn-secondary me-2">Lanjut Belanja</a>
            <form action="checkout.php" method="POST" style="display:inline;">
                <button type="submit" class="btn btn-checkout btn-lg">Checkout</button>
            </form>
        </div>

    <?php else: ?>
        <p class="text-center">Keranjang kosong.</p>
        <div class="text-center mt-3">
            <a href="index.php" class="btn btn-primary">Lanjut Belanja</a>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
