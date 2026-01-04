<?php
session_start();
require 'function.php';

$error = '';
$success = '';

if (isset($_POST["tombol_register"])) {
    $result = register($_POST);

    if ($result > 0) {
        echo "<script>
                alert('Berhasil daftar! Silakan login.');
                document.location.href = 'login.php';
              </script>";
    } elseif ($result == -1) {
        $error = "Email sudah digunakan!";
    } else {
        $error = "Gagal daftar! Pastikan password sama.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #e7a0ddff, #b8cae7ff);
    font-family: 'Inter', sans-serif;
    min-height: 100vh;
}

.login-card {
    margin-top: 10%;
    padding: 30px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.1);
}
</style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="login-card">

                <h3 class="text-center mb-4">Register</h3>

                <!-- ERROR -->
                <?php if ($error) : ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" autocomplete="off">

                    <!-- NAMA -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama..." required>
                        </div>
                    </div>

                    <!-- EMAIL -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="Masukkan email..." required>
                        </div>
                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password..." required>
                        </div>
                    </div>

                    <!-- KONFIRMASI PASSWORD -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Konfirmasi Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                            <input type="password" name="password_confirm" class="form-control" placeholder="Ulangi password..." required>
                        </div>
                    </div>

                    <button type="submit" name="tombol_register" class="btn btn-primary w-100">
                        Register
                    </button>

                    <p class="mt-2 text-center">
                        Sudah punya akun? <a href="login.php">Login</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
