<?php
session_start();
require __DIR__ . '/../function.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$produk = getProduk();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', Arial, sans-serif;
        }

        .page-bg {
            min-height: 100vh;
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            background: #e79dcdff;
            background-image: radial-gradient(rgba(255,255,255,0.25) 1px, transparent 1px);
            background-size: 18px 18px;
        }

        .table-card {
            background: white;
            padding: 25px;
            border-radius: 20px;
            width: 100%;
            max-width: 1100px;
            box-shadow:
                0 20px 40px rgba(0,0,0,0.15),
                0 8px 15px rgba(168,85,247,0.4);
            transition: 0.3s ease;
        }

        .table-title {
            font-size: 22px;
            font-weight: 600;
            color: #9333ea;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 15px;
            overflow: hidden;
        }

        thead {
            background: linear-gradient(90deg, #ec4899, #8b5cf6);
            color: white;
        }

        th, td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        tbody tr {
            background: #faf5ff;
        }

        tbody tr:nth-child(even) {
            background: #f3e8ff;
        }

        tbody tr:hover {
            background: #e9d5ff;
        }

        td img {
            width: 80px;
            height: 70px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .btn-detail {
            padding: 6px 12px;
            background: #356fb6;
            color: white;
            border-radius: 8px;
            border: none;
            font-size: 14px;
            margin-right: 5px;
        }

        .btn-hapus {
            padding: 6px 12px;
            background: #c71d39ff;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-kembali {
            padding: 8px 14px;
            background: #eccfe5ff;
            color: #6b21a8;
            font-weight: 600;
            border-radius: 8px;
            text-decoration: none;
        }

        .modal-content {
            background-color: #e99dc9ff !important;
            border-radius: 18px; 
         }

        .modal-title {
            color: #1e1d1fff; 
         }
         
        .modal-header .btn-close {
            background-color: #f0a9d1ff; 
            border-radius: 6px;
            width: 30px;
            height: 30px;
         }

        .modal-footer .btn-secondary {
            background-color: #3d3a3bff !important;
            color: #eaeaf5ff !important;
            border: none;
            font-weight: 600;
            border-radius: 8px;
            padding: 6px 14px;
         }

        .modal-footer .btn-secondary:hover {
            background-color: #ec9bc7ff !important;
        }
    </style>
</head>
<body>

<div class="page-bg">
<div class="table-card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2 class="table-title">Data Produk</h2>
        <a href="index.php" class="btn-kembali">← Kembali</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php $no = 1; foreach ($produk as $p): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td>
                    <img src="/toko_sepatu/dist/assets/img/<?= htmlspecialchars($p['gambar']); ?>">
                </td>
                <td><?= htmlspecialchars($p['nama_produk']); ?></td>
                <td>Rp <?= number_format($p['harga'],0,",","."); ?></td>
                <td>
                    <button 
                        class="btn-detail"
                        data-bs-toggle="modal"
                        data-bs-target="#detailModal<?= $p['id_produk']; ?>">
                        Detail
                    </button>

                    <a href="hapus_produk.php?id=<?= (int)$p['id_produk']; ?>"
                    class="btn-hapus"
                    onclick="return confirm('Yakin hapus produk?')">Hapus</a>

                </td>
            </tr>

            <div class="modal fade" id="detailModal<?= $p['id_produk']; ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content" style="border-radius:18px;">
                        <div class="modal-header">
                            <h5 class="modal-title"><?= htmlspecialchars($p['nama_produk']); ?></h5>
                            <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body text-center">
                            <img 
                                src="/toko_sepatu/dist/assets/img/<?= htmlspecialchars($p['gambar']); ?>"
                                style="width:220px; border-radius:14px; margin-bottom:15px;">

                            <p><b>Harga:</b> Rp <?= number_format($p['harga'],0,",","."); ?></p>
                            <p><b>Deskripsi:</b><br><?= nl2br($p['deskripsi']); ?></p>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
