<?php
session_start();
require '../function.php';

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'user'){
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$cart = $_SESSION['cart'] ?? [];
$selected_ids = $_POST['checkout_ids'] ?? [];

$selected_cart = [];
$total_harga = 0;
foreach($selected_ids as $id){
    if(isset($cart[$id])) {
        $item = $cart[$id];
        $item['subtotal'] = $item['harga'] * $item['qty'];
        $selected_cart[$id] = $item;
        $total_harga += $item['subtotal'];
    }
}

if(isset($_POST['checkout']) && !empty($selected_cart)){
    $alamat = htmlspecialchars($_POST['alamat']);
    $no_hp  = htmlspecialchars($_POST['no_hp']);
    $metode = htmlspecialchars($_POST['metode']);

    $id_transaksi = tambahPesanan($id_user, $selected_cart, $metode);

    if($id_transaksi){
        foreach($selected_cart as $id_produk => $item){
            unset($_SESSION['cart'][$id_produk]);
        }
        
        $location = ($metode === 'Transfer') ? "pembayaran.php?id=$id_transaksi" : "riwayat.php";
        header("Location: $location");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout | Shoesrin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    min-height: 100vh;
    font-family: Arial, sans-serif;
    background-color: #e79dcdff;
    background-image: radial-gradient(rgba(255,255,255,0.25) 1px, transparent 1px);
    background-size: 18px 18px;
}
.container {
    max-width: 800px;
    margin: auto;
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
h2 { text-align: center; margin-bottom: 30px; color: #333; }
.table {
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.table th {
    background: linear-gradient(to right, #719be3ff, #dd59c3ff);
    color: #fff;
    text-align: center;
}
.table td, .table th {
    padding: 12px 15px;
    text-align: center;
}
h4 { margin-top: 20px; text-align: right; color: #555; }
textarea, input[type="text"], select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
}
button, .btn {
    background: linear-gradient(135deg, #79a9dfff, #e761caff);
    color: #fff;
    border: none;
    padding: 10px 25px;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}
button:hover, .btn:hover {
    background: linear-gradient(135deg, #6f9eefff, #eb6cc5ff);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}
a.btn { text-decoration: none; display: inline-block; text-align: center; }
</style>
</head>
<body>
<div class="container">
<h2>Checkout</h2>

<?php if(empty($selected_cart)): ?>

<p>Tidak ada barang yang dipilih.</p>
<a href="keranjang.php" class="btn">Kembali</a>
<?php else: ?>

<form method="post">
<table class="table">
<tr>
    <th>Produk</th>
    <th>Harga</th>
    <th>Qty</th>
    <th>Subtotal</th>
</tr>
<?php foreach($selected_cart as $item): ?>

<tr>
<td><?= htmlspecialchars($item['nama']); ?></td>
<td>Rp <?= number_format($item['harga'],0,',','.'); ?></td>
<td><?= $item['qty']; ?></td>
<td>Rp <?= number_format($item['subtotal'],0,',','.'); ?></td>
</tr>
<?php endforeach; ?>
</table>
<h4>Total: Rp <?= number_format($total_harga,0,',','.'); ?></h4>

<div>
<label>Alamat</label>
<textarea name="alamat" required></textarea>
</div>

<div>
<label>No HP</label>
<input type="text" name="no_hp" required>
</div>

<div>
<label>Metode Pembayaran</label>
<select name="metode" required>
<option value="">-- Pilih --</option>
<option value="Transfer">Transfer</option>
<option value="COD">COD</option>
</select>
</div>

<?php foreach($selected_ids as $id): ?>
<input type="hidden" name="checkout_ids[]" value="<?= intval($id); ?>">
<?php endforeach; ?>

<button type="submit" name="checkout">Checkout</button>
<a href="keranjang.php" class="btn ms-2">Kembali</a>
</form>
<?php endif; ?>
</div>
</body>
</html>
