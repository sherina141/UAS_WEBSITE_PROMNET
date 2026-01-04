<?php
session_start();
require '../function.php';

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'user'){
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];


$result = mysqli_query($conn, "
    SELECT t.*, pb.metode AS metode_pembayaran, pb.status AS status_pembayaran, dt.id_produk
    FROM transaksi t
    LEFT JOIN pembayaran pb ON pb.id_pesanan = t.id_transaksi
    LEFT JOIN detail_transaksi dt ON dt.id_transaksi = t.id_transaksi
    WHERE t.id_user = $id_user
    GROUP BY t.id_transaksi
    ORDER BY t.tanggal DESC
");
$orders = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan</title>
    <style>
        body {
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #e79dcdff;
            background-image: radial-gradient(rgba(255,255,255,0.25) 1px, transparent 1px);
            background-size: 18px 18px;
            margin: 0;
            padding: 20px;
        }
        h2 { 
            text-align:center; 
            color: #fff; 
            text-shadow: 1px 1px 4px rgba(0,0,0,0.2); 
            margin-bottom: 30px; 
        }
        
        .order-card {
            background:#f6f3f3ff;
            border-radius:15px;
            box-shadow:0 8px 20px rgba(0,0,0,0.15);
            padding:25px 30px;
            margin:20px auto;
            max-width:520px;
        }

        .order-card p { 
            font-size:16px; 
            margin: 8px 0; 
            color: #444; 
        }

        .order-card strong { 
            color: #333; 
        }

        .btn-action {
            display:inline-block;
            padding:10px 22px;
            margin-top:12px;
            color:#fff;
            text-decoration:none;
            border-radius:8px;
            font-weight: bold;
            transition: 0.3s;
            text-align: center;
        }
        .btn-pay { 
            background:#c23237ff; 
        }

        .btn-review { 
            background:#ff7f50; 
        }

        .btn-action:hover { 
            opacity: 0.8; 
            transform: translateY(-2px); 
        }

        .back-home {
            display:block;
            margin:30px auto;
            text-align:center;
            width:180px;
            padding:12px;
            background:#e149b3ff;
            color:#fff;
            text-decoration: none;
            border-radius:8px;
            font-weight: bold;
        }

        .status {
            font-weight:bold;
            padding:4px 10px;
            border-radius:8px;
            color:#fff;
            font-size: 14px;
        }
        .status-menunggu_pembayaran { 
            background:#efaa48ff; 
        }

        .status-diproses { 
            background:#3b82f6; 
        }

        .status-selesai { 
            background:#45a145ff; 
        }

        .status-cod { 
            background:#3b82f6; 
        }

        .status-menunggu_verifikasi { 
            background:#f59e0b; 
        }
        .status-batal { 
            background:#a12a26ff; 
        }
        .status-dikirim { 
            background:#0ea5e9; 
        }
    </style>
</head>
<body>

    <h2>Riwayat Pesanan Saya</h2>

    <?php if (empty($orders)): ?>
        <p style="text-align:center; color: white;">Belum ada riwayat pesanan.</p>
    <?php endif; ?>

    <?php foreach ($orders as $order): ?>
        <?php
        $status_pesanan = $order['status'] ?? ($order['metode_pembayaran'] === 'Transfer' ? 'menunggu_verifikasi' : 'diproses');
        $metode = $order['metode_pembayaran'] ?? ($status_pesanan === 'diproses' ? 'COD' : 'Transfer');
        $status_pembayaran = null;

        if ($metode === 'COD') {
            $status_pembayaran = 'COD';
        } elseif ($metode === 'Transfer') {
            $status_pembayaran = $order['status_pembayaran'] ?? 'Menunggu Verifikasi';
        } else {
            $status_pembayaran = '-';
        }
        ?>

        <div class="order-card">
            <p><strong>No Pesanan:</strong> #<?= $order['id_transaksi']; ?></p>
            <p><strong>Total:</strong> Rp <?= number_format($order['total_harga'], 0, ',', '.'); ?></p>
            <p>
                <strong>Status Pesanan:</strong>
                <span class="status status-<?= ($status_pesanan === 'diproses' && $metode === 'COD') ? 'cod' : $status_pesanan; ?>">
                    <?= ucfirst(str_replace('_', ' ', $status_pesanan)); ?>
                </span>
            </p>
            <p><strong>Metode:</strong> <?= $metode; ?></p>
            <p><strong>Pembayaran:</strong> <?= $status_pembayaran; ?></p>

            <?php if ($status_pesanan === 'menunggu_pembayaran' && $metode === 'Transfer'): ?>
                <a href="pembayaran.php?id=<?= $order['id_transaksi']; ?>" class="btn-action btn-pay">Upload Bukti Bayar</a>
            <?php endif; ?>

            <?php if ($status_pesanan === 'selesai'): ?>
                <a href="review.php?id=<?= $order['id_produk']; ?>" class="btn-action btn-review">Berikan Review</a>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <a href="index.php" class="back-home">Kembali ke Beranda</a>

</body>
</html>