<?php
session_start();
require __DIR__ . '/../function.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: index.php"); 
    exit;
}

$id = intval($_GET['id']);

if (!hapus_produk($id)) {
    echo "<script>
        alert('Produk tidak bisa dihapus karena sudah pernah ditransaksikan!');
        window.location='index.php';
    </script>";
    exit;
}

echo "<script>
    alert('Produk berhasil dihapus!');
    window.location='index.php';
</script>";
exit;
?>
