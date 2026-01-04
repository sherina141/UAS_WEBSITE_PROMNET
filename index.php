<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Selamat Datang | Shoesrin</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
    background: linear-gradient(135deg, #dc55c8ff, #cd79adff);
    display: flex;
    justify-content: center;
    align-items: center;
}

.welcome-card {
    width: 100%;
    max-width: 520px;
    padding: 45px 40px;
    text-align: center;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(12px);
    border-radius: 25px;
    box-shadow: 0 25px 60px rgba(0,0,0,0.25);
    color: white;
}

.badge {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 14px;
    margin-bottom: 18px;
}

.welcome-card h1 {
    font-size: 34px;
    font-weight: 700;
    margin-bottom: 10px;
    line-height: 1.3;
}

.welcome-card h1 span {
    color: #e0d558ff;
}

.welcome-card p {
    font-size: 16px;
    opacity: 0.9;
    margin-bottom: 35px;
}

.button-group {
    display: flex;
    gap: 15px;
    justify-content: center;
}

.btn {
    flex: 1;
    padding: 14px 0;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-login,
.btn-register {
    background: transparent;
    color: white;
    border: 2px solid white;
    transition: all 0.3s ease;
}

.btn-login:hover,
.btn-register:hover {
    background: white;
    color: #2575fc;
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}

.footer-text {
    margin-top: 30px;
    font-size: 14px;
    opacity: 0.8;
}
</style>
</head>
<body>

<div class="welcome-card">
    <div class="badge">👟 Shoesrin Store</div>

    <h1>
        Selamat Datang di  
        <span>Shoesrin</span>
    </h1>

    <p>
        Ayo, temukan sepatu terbaik untuk gaya dan kenyamananmu.  
        Login atau daftar untuk mulai berbelanja sekarang.
    </p>

    <div class="button-group">
        <a href="login.php" class="btn btn-login">Login</a>
        <a href="register.php" class="btn btn-register">Register</a>
    </div>

    <div class="footer-text">
        © 2025 Shoesrin. All rights reserved
    </div>

</div>
</body>
</html>
