<?php
session_start();
require '../function.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? null;
$status = $_GET['status'] ?? null;

if ($id && $status) {
    mysqli_query($conn, "
        UPDATE transaksi 
        SET status = '$status'
        WHERE id_transaksi = $id
    ");
}

header("Location: pesanan.php");
exit;
