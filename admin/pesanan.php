<?php
session_start();
require '../function.php';

if(!isset($_SESSION['role']) || $_SESSION['role']!=='admin'){
    header("Location: ../login.php");
    exit;
}

$transaksi_list = get_admin_orders();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: Arial,sans-serif; 
            background:#e79dcdff; 
            background-image:radial-gradient(rgba(255,255,255,0.25) 1px,transparent 1px); 
            background-size:18px 18px; 
            min-height:100vh; 
            padding:20px; 
        }

        .pesanan-grid { 
            display:grid; 
            grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); 
            gap:20px; 
        }

        .pesanan-card { 
            background:#fff; 
            border-radius:15px; 
            padding:15px; 
            box-shadow:0 8px 20px rgba(0,0,0,0.15); 
            max-width:400px; 
            transition:0.3s; 
            display: flex; 
            flex-direction: column; 
            justify-content: space-between; 
        }

        .pesanan-card:hover { 
            transform:translateY(-5px); 
            box-shadow:0 15px 25px rgba(0,0,0,0.25); 
        }

        .pesanan-header { 
            display:flex; 
            justify-content:space-between; 
            margin-bottom:10px; 
            border-bottom: 1px solid #eee; 
            padding-bottom: 8px; 
        }

        .pesanan-header .nama { 
            font-weight:bold; 
            font-size:1.1em; 
            color: #333; 
        }

        .pesanan-header .id { 
            font-size:0.9em; 
            color:#777; 
        }

        .produk-item-wrapper { 
            max-height:250px; 
            overflow-y:auto; 
            margin-bottom:10px; 
        }

        .produk-item { 
            display:flex; 
            align-items:center; 
            gap:12px; 
            margin-bottom:12px; 
            padding: 5px; 
            background: #f9f9f9; 
            border-radius: 10px; 
        }

        .produk-item img { 
            width:70px; 
            height:70px; 
            object-fit:cover; 
            border-radius:8px; 
            border: 1px solid #ddd; 
        }

        .pesanan-footer { 
            display:flex; 
            justify-content:space-between; 
            flex-wrap:wrap; 
            gap:10px; 
            margin-top:10px; 
            padding-top: 10px; 
            border-top: 1px solid #eee; 
        }

        .total { 
            font-weight:bold; 
            color: #d71f91; 
            font-size: 1.1em; 
            width: 100%; 
        }

        .status { 
            font-weight:bold; 
            padding:5px 12px; 
            border-radius:12px; 
            color:#fff; 
            font-size:0.85em; 
        }

        .status-menunggu_pembayaran { 
            background:#efaa48ff; 
        }

        .status-diproses { 
            background:#3b82f6; 
        }

        .status-menunggu_verifikasi { 
            background:#f59e0b;
        }

        .status-selesai { 
            background:#45a145ff; 
        }

        .status-batal { 
            background:#a12a26ff; 
        }

        .status-dikirim { 
            background:#0ea5e9; 
        }

        .tanggal, .pembayaran { 
            font-size:0.85em; 
            color:#555; 
            width: 100%; 
        }

        .status-select { 
            width: 100%; 
            margin-top: 5px; 
        }

        .status-select select { 
            width: 100%; 
            padding:6px 10px; 
            border-radius:8px; 
            border:1px solid #ccc; 
            font-size:0.85em; 
        }

        .btn-kembali { 
            display:inline-block; 
            background:linear-gradient(135deg,#d71f91); 
            color:#fff; 
            padding:10px 25px; 
            border-radius:10px; 
            font-weight:600; 
            text-decoration:none; 
            transition:0.3s; 
        }

        .btn-kembali:hover { 
            background:linear-gradient(135deg,#d92fb4); 
            transform:translateY(-3px); 
            box-shadow:0 8px 20px rgba(0,0,0,0.25); 
            color: white; 
        }
    </style>
</head>
<body>
<div class="container">
    <h2 class="mb-4 text-white">Daftar Pesanan Admin</h2>
    <div class="pesanan-grid">

    <?php foreach($transaksi_list as $trans): 
        $total_transaksi = 0;
    ?>
    <div class="pesanan-card">
        <div class="pesanan-header">
            <span class="nama"><?= htmlspecialchars($trans['nama_pelanggan']); ?></span>
            <span class="id">#<?= $trans['id_transaksi']; ?></span>
        </div>

        <div class="produk-item-wrapper">
        <?php foreach($trans['produk'] as $prod):
            $prod_harga = $prod['harga'] ?? 0;
            $prod_jumlah = $prod['jumlah'] ?? 0;
            $subtotal = $prod_jumlah * $prod_harga;
            $total_transaksi += $subtotal;

            $file = $prod['gambar'] ?? 'default.png';
            $path_dist = "../dist/assets/img/" . $file;
            $path_uploads = "../uploads/" . $file;

            if (!empty($file) && file_exists($path_dist)) {
                $final_img = $path_dist;
            } elseif (!empty($file) && file_exists($path_uploads)) {
                $final_img = $path_uploads;
            } else {
                $final_img = "../dist/assets/img/default.png";
            }
        ?>
        <div class="produk-item">
    <?php 
        $id_p = $prod['id_produk'];
        $gambar_manual = "default.png"; 

        if ($id_p == 1) { $gambar_manual = "puma_pink.jpeg"; }
        elseif ($id_p == 2) { $gambar_manual = "nb_putih.jpeg"; }
        elseif ($id_p == 3) { $gambar_manual = "puma_hitam.jpeg"; }
        elseif ($id_p == 4) { $gambar_manual = "nike.jpeg"; }
        elseif ($id_p == 5) { $gambar_manual = "jordan.jpeg"; }
        elseif ($id_p == 6) { $gambar_manual = "onitsuka_pink.jpeg"; }
        elseif ($id_p == 7) { $gambar_manual = "nb_pink.jpeg"; }
        elseif ($id_p == 8) { $gambar_manual = "puma.jpeg"; }
        elseif ($id_p == 9) { $gambar_manual = "compas.jpeg"; }
        elseif ($id_p == 10) { $gambar_manual = "samba.jpeg"; }
        
        $hasil_path = "../dist/assets/img/" . $gambar_manual;
    ?>
    
    <img src="<?= $hasil_path; ?>" 
         alt="<?= htmlspecialchars($prod['nama_produk'] ?? 'Produk'); ?>"
         style="width: 70px; height: 70px; object-fit: cover; border-radius: 8px;">
    
    <div>
        <div><strong><?= htmlspecialchars($prod['nama_produk'] ?? 'Data Produk Hilang'); ?></strong></div>
        <div>Qty: <?= $prod_jumlah; ?> | Rp <?= number_format($prod_harga, 0, ',', '.'); ?></div>
        <div class="text-muted" style="font-size: 0.8em;">ID Produk: <?= $id_p; ?></div>
    </div>
</div>
        <?php endforeach; ?>
        </div>

        <div class="pesanan-footer">
            <div class="total">Total: Rp <?= number_format($total_transaksi, 0, ',', '.'); ?></div>
            <div class="pembayaran">Metode: <strong><?= htmlspecialchars($trans['metode']); ?></strong></div>
            <div class="pembayaran">Bayar: <strong><?= htmlspecialchars($trans['status_pembayaran']); ?></strong></div>
            <div class="mt-2 mb-2">
                <span class="status status-<?= $trans['status']; ?>"><?= ucfirst(str_replace('_',' ',$trans['status'])); ?></span>
            </div>

            <div class="status-select">
                <form method="get" action="update_status.php">
                    <input type="hidden" name="id" value="<?= $trans['id_transaksi']; ?>">
                    <select name="status" onchange="this.form.submit()">
                        <option value="menunggu_pembayaran" <?= $trans['status']=='menunggu_pembayaran'?'selected':''; ?>>Menunggu Pembayaran</option>
                        <option value="diproses" <?= $trans['status']=='diproses'?'selected':''; ?>>Diproses</option>
                        <option value="menunggu_verifikasi" <?= $trans['status']=='menunggu_verifikasi'?'selected':''; ?>>Menunggu Verifikasi</option>
                        <option value="dikirim" <?= $trans['status']=='dikirim'?'selected':''; ?>>Dikirim</option>
                        <option value="selesai" <?= $trans['status']=='selesai'?'selected':''; ?>>Selesai</option>
                        <option value="batal" <?= $trans['status']=='batal'?'selected':''; ?>>Batal</option>
                    </select>
                </form>
            </div>

            <div class="tanggal mt-2 small text-muted"><?= $trans['tanggal']; ?></div>
        </div>
    </div>
    <?php endforeach; ?>

    </div>
    <div style="text-align:center; margin-top:30px;">
        <a href="index.php" class="btn-kembali">Kembali ke Dashboard</a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>