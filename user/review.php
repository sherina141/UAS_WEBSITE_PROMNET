<?php
session_start();

$conn = new mysqli("localhost","root","","toko_sepatu");
if($conn->connect_error){
    die("Koneksi gagal: ".$conn->connect_error);
}

$user_id = isset($_SESSION['id_user']) ? (int)$_SESSION['id_user'] : 0;

$id_produk = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_produk === 0) {
    die("ID produk tidak valid. Silakan kembali ke halaman riwayat pesanan.");
}

$nama_produk = "Produk";
$res_p = $conn->query("SELECT nama_produk FROM produk WHERE id_produk = $id_produk");
if($res_p && $res_p->num_rows > 0) {
    $row_p = $res_p->fetch_assoc();
    $nama_produk = $row_p['nama_produk'];
}

if(isset($_POST['rating']) && isset($_POST['comment'])){
    $rating = (int)$_POST['rating'];
    $comment = $conn->real_escape_string($_POST['comment']); 
    
    if($user_id > 0 && $id_produk > 0){
        
        $sql = "INSERT INTO review (id_user, id_produk, rating, komentar, tanggal) 
                VALUES ($user_id, $id_produk, $rating, '$comment', NOW())";
        
        if($conn->query($sql)){
            
            header("Location: detail_produk.php?id=" . $id_produk);
            exit;
        } else {
            echo "Gagal menyimpan: " . $conn->error;
        }
    } else {
        echo "<script>alert('Sesi habis, silakan login ulang'); window.location='../login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review <?= htmlspecialchars($nama_produk); ?></title>
    <style>
        body {
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #e79dcdff;
            background-image: radial-gradient(rgba(255,255,255,0.25) 1px, transparent 1px);
            background-size: 18px 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .review-container {
            background: #fff;
            width: 100%;
            max-width: 450px;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2 { color: #333; margin-bottom: 5px; font-size: 22px; }
        p.subtitle { color: #666; margin-bottom: 25px; font-size: 14px; }

        label { display: block; text-align: left; font-weight: bold; margin-bottom: 8px; color: #444; }

        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
            margin-bottom: 20px;
            gap: 10px;
        }
        .star-rating input { display: none; }
        .star-rating label {
            font-size: 45px;
            color: #ccc;
            cursor: pointer;
            transition: 0.2s;
            margin: 0;
        }
        .star-rating input:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: #ffb400;
        }

        textarea {
            width: 100%;
            padding: 15px;
            border-radius: 12px;
            border: 1px solid #ddd;
            font-size: 15px;
            resize: none;
            box-sizing: border-box;
            margin-bottom: 20px;
            background: #f9f9f9;
        }

        button {
            background: #ff7f50;
            color: white;
            border: none;
            padding: 15px;
            width: 100%;
            border-radius: 12px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover { background: #ff6347; transform: translateY(-2px); }
        
        .back-btn {
            display: inline-block;
            margin-top: 15px;
            color: #888;
            text-decoration: none;
            font-size: 13px;
        }
    </style>
</head>
<body>

    <div class="review-container">
        <h2>Beri Ulasan</h2>
        <p class="subtitle"><?= htmlspecialchars($nama_produk); ?></p>

        <form method="POST">
            <label>Rating Produk:</label>
            <div class="star-rating">
                <?php for($i=5; $i>=1; $i--): ?>
                    <input type="radio" name="rating" id="star<?= $i ?>" value="<?= $i ?>" required>
                    <label for="star<?= $i ?>">★</label>
                <?php endfor; ?>
            </div>

            <label>Komentar Anda:</label>
            <textarea name="comment" rows="4" placeholder="Ceritakan kepuasanmu belanja di sini..." required></textarea>
            
            <button type="submit">Kirim Ulasan Sekarang</button>
        </form>
        
        <a href="riwayat.php" class="back-link">Batal</a>
    </div>

</body>
</html>