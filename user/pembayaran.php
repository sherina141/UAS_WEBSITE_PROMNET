<?php
session_start();
require '../function.php';

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'user'){
    header("Location: ../login.php");
    exit;
}

$id_transaksi = intval($_GET['id'] ?? 0);
$message = "";

$cek = mysqli_query($conn,"
    SELECT t.*, pb.id_pesanan, pb.bukti_bayar, pb.metode, pb.status AS status_pembayaran
    FROM transaksi t
    LEFT JOIN pembayaran pb ON pb.id_pesanan = t.id_transaksi
    WHERE t.id_transaksi = $id_transaksi
");
$order = mysqli_fetch_assoc($cek);
if(!$order){
    die("Pesanan tidak ditemukan");
}

if(isset($_POST['submit'])){
    $bukti = NULL;
    if(!empty($_FILES['bukti']['name'])){
        $bukti = time().'_'.$_FILES['bukti']['name'];
        $tmp   = $_FILES['bukti']['tmp_name'];
        $target_dir = "../uploads/";
        if(!is_dir($target_dir)) mkdir($target_dir,0777,true);
        move_uploaded_file($tmp,$target_dir.$bukti);

        mysqli_query($conn,"
            UPDATE pembayaran SET bukti_bayar='$bukti', status='menunggu_verifikasi'
            WHERE id_pesanan=$id_transaksi
        ");

        mysqli_query($conn,"
            UPDATE transaksi SET status='menunggu_verifikasi'
            WHERE id_transaksi=$id_transaksi
        ");

        header("Location: riwayat.php");
        exit;
    } else {
        $message = "<span style='color:red'>Bukti pembayaran wajib diupload</span>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Upload Bukti Pembayaran</title>

<style>
body {
    min-height: 100vh;
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #e79dcdff;
    background-image: radial-gradient(rgba(255,255,255,0.25) 1px, transparent 1px);
    background-size: 18px 18px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.container {
    width: 100%;
    max-width: 500px;
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}

.input-file-wrapper {
    position: relative;
    overflow: hidden;
}

.input-file-wrapper input[type="file"] {
    position: absolute;
    inset: 0;
    opacity: 0;
    cursor: pointer;
}

.input-file-label {
    display: block;
    padding: 18px;
    background: #4CAF50;
    color: #fff;
    text-align: center;
    border-radius: 10px;
    font-weight: bold;
    cursor: pointer;
}

button {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    background: #2196F3;
    border: none;
    color: #fff;
    font-weight: bold;
    border-radius: 10px;
    cursor: pointer;
}

.message {
    text-align: center;
    margin-top: 15px;
    font-weight: bold;
}

select {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 10px;
}
</style>
</head>

<body>
<div class="container">
    <h2>Upload Bukti Transfer & COD</h2>

    <?php if($message): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <label>Metode Pembayaran</label>
        <select name="metode" id="metode" onchange="toggleFile()">
            <option value="Transfer">Transfer</option>
            <option value="COD">COD</option>
        </select>

        <div id="fileDiv">
            <div class="input-file-wrapper">
                <label class="input-file-label">Pilih Bukti Transfer</label>
                <input type="file" name="bukti" accept="image/*">
            </div>
        </div>
        <button type="submit" name="submit">Kirim</button>
    </form>
</div>

<script>
function toggleFile(){
    let metode = document.getElementById('metode').value;
    document.getElementById('fileDiv').style.display =
        (metode === 'COD') ? 'none' : 'block';
}
window.onload = toggleFile;
</script>
</body>
</html>
