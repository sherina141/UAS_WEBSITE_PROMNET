<?php
session_start();
require "function.php";

$error = "";  

if (isset($_POST["tombol_login"])) {
    $user = login($_POST);

    if($user){
        $_SESSION['login'] = true;          
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        if($user['role']==='admin'){
            header("Location: admin/index.php");
            exit;
        } else {
            header("Location: user/index.php");
            exit;
        }
    } else {
        $error = "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
    body { 
        background: linear-gradient(135deg, #e7a0ddff, #b8cae7ff);
        font-family: 'Inter', sans-serif;
    }
    .login-card {
        margin-top: 15%;
        padding: 30px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.1);
    }
    .alert { font-weight: bold; font-size: 0.95rem; }
    .logout-msg { 
        color: green; 
        font-weight: bold; 
        text-align: center; 
        margin-bottom: 15px; 
    }
</style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="login-card">
                <h3 class="text-center mb-4">Login</h3>

                <!-- Notifikasi Logout -->
                <?php
                if (isset($_GET['logout']) && $_GET['logout'] === 'success') {
                    echo '<p class="logout-msg">✅ Berhasil Logout!</p>';
                }
                ?>

                <!-- Notifikasi Error Login -->
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show text-center mb-3" role="alert">
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" autocomplete="off">

                    <!-- EMAIL -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa-solid fa-envelope"></i>
                            </span>
                            <input type="email" name="email"
                                   class="form-control"
                                   placeholder="Masukkan email..."
                                   required autocomplete="off">
                        </div>
                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" name="password"
                                   class="form-control"
                                   placeholder="Masukkan password..."
                                   required autocomplete="off">
                        </div>
                    </div>

                    <button type="submit" name="tombol_login" class="btn btn-primary w-100">
                        Login
                    </button>

                    <p class="mt-2 text-center">
                        Belum punya akun? <a href="register.php">Register</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
