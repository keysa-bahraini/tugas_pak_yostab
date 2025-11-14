<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SMK Negeri 1 Sukawati</title>
    <link rel="stylesheet" href="login-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <img src="OIP-removebg-preview.png" width="70" alt="Logo SMK Negeri 1 Sukawati">
                <h2>SMK Negeri 1 Sukawati</h2>
                <p>Silakan masuk ke akun Anda</p>
            </div>

                <form action = "proses_login.php" method = "post">

                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" id="username" name="username" placeholder="Masukkan username" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                    </div>
                </div>
                <div class="form-options">
                    <label class="checkbox-container">
                        <input type="checkbox" id="remember" name="remember">
                        <span class="checkmark"></span>
                        Ingat saya
                    </label>
                    <a href="#" class="forgot-password">Lupa password?</a>
                </div>
                <button type="submit" class="login-button">Masuk</button>

                 <div class="login-footer">
                <p>Belum punya akun? <a href="#">Hubungi Administrator</a></p>
                <a href="index.php" class="back-home"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
                </div>

                
    </div>
</body>
</html>