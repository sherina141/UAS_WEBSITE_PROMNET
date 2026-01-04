<?php
require 'function.php'; 
$cart = [
    ['id_produk'=>3, 'qty'=>1, 'harga'=>1350000, 'id_ukuran'=>2],
    ['id_produk'=>5, 'qty'=>2, 'harga'=>1200000, 'id_ukuran'=>1]
];
$id_user = 28;
$metode = 'COD';

$id_transaksi = tambahPesanan($id_user, $cart, $metode);
echo "ID transaksi baru: $id_transaksi";
?>
