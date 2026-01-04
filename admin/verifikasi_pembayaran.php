<?php
session_start();
require '../function.php';

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit;
}

$result = mysqli_query($conn, "
    SELECT 
        t.id_transaksi, 
        t.id_user, 
        t.total_harga, 
        t.status AS status_pesanan,
        pb.id_pembayaran, 
        pb.metode, 
        CASE 
            WHEN pb.metode='Transfer' AND (pb.status IS NULL OR pb.status='pending') 
            THEN 'menunggu_verifikasi'
            ELSE pb.status
        END AS status_pembayaran
    FROM transaksi t
    JOIN pembayaran pb ON pb.id_pesanan = t.id_transaksi
    WHERE pb.metode = 'Transfer'
    ORDER BY t.tanggal DESC
");

$pesanan = mysqli_fetch_all($result, MYSQLI_ASSOC);

if(isset($_POST['verifikasi'])){
    $id_pembayaran = intval($_POST['id_pembayaran']);
    $id_transaksi  = intval($_POST['id_transaksi']);

    mysqli_query($conn, "UPDATE pembayaran SET status='diverifikasi' WHERE id_pembayaran=$id_pembayaran");
    mysqli_query($conn, "UPDATE transaksi SET status='diproses' WHERE id_transaksi=$id_transaksi");

    header("Location: verifikasi_pembayaran.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Verifikasi Pembayaran Transfer</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #e79dcdff;
    min-height: 100vh;
    padding: 20px;
}
.container {
    max-width: 1000px;
    margin: auto;
    padding: 10px 20px;
}

table {
    border-collapse: collapse;
    width: 100%;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
}

th, td {
    padding: 12px 15px;
    text-align: center;
}

th {
    background: linear-gradient(135deg, #82aaf0ff, #ed6fd4ff);
    color: #fff;
    font-weight: bold;
}

tr:nth-child(even) {
    background-color: #f6f6f6;
}

tr:hover {
    background-color: #ffe0f0;
    transform: translateY(-2px);
    transition: all 0.3s;
}

button {
    background: linear-gradient(135deg, #83addeff, #e673cdff);
    color: #fff;
    border: none;
    padding: 8px 15px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: all 0.3s;
}

button:hover {
    background: linear-gradient(135deg, #7ca2e4ff, #dd79bfff);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
}

.btn-back {
    display: inline-block;
    margin-top: 20px;
    background: linear-gradient(135deg, #7f4bb8ff, #4273c7ff);
    color: #fff;
    padding: 10px 18px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}
.btn-back:hover {
    background: linear-gradient(135deg, #78a2ebff, #c08df5ff);
    color: #fff;
    text-decoration: none;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

</style>
</head>
<body>
<div class="container">
<h2>Verifikasi Pembayaran </h2>

<?php if(empty($pesanan)): ?>
    <p style="text-align:center;">Tidak ada pembayaran yang perlu diverifikasi.</p>
<?php else: ?>
<table>
<tr>
    <th>No</th>
    <th>ID Transaksi</th>
    <th>ID User</th>
    <th>Total</th>
    <th>Status Pesanan</th>
    <th>Status Pembayaran</th>
    <th>Aksi</th>
</tr>
<?php foreach($pesanan as $i => $p): ?>
<tr>
    <td><?= $i+1 ?></td>
    <td><?= $p['id_transaksi'] ?></td>
    <td><?= $p['id_user'] ?></td>
    <td>Rp <?= number_format($p['total_harga'],0,',','.') ?></td>
    <td><?= ucfirst(str_replace('_',' ',$p['status_pesanan'])) ?></td>
    <td><?= ucfirst(str_replace('_',' ',$p['status_pembayaran'])) ?></td>
    <td>
        <form method="post">
            <input type="hidden" name="id_pembayaran" value="<?= $p['id_pembayaran'] ?>">
            <input type="hidden" name="id_transaksi" value="<?= $p['id_transaksi'] ?>">
            <button type="submit" name="verifikasi">Verifikasi</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
    
</table> 

<div style="text-align:center; margin-top:30px;">
    <a href="index.php" class="btn-back">← Kembali ke Dashboard</a>
</div>


</table>
<?php endif; ?>
</div>
</body>
</html>
