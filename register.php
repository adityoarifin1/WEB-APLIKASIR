<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Aplikasir</title>
    <link href="assets/style.css" rel="stylesheet">
</head>
<body class="auth-body"> <div class="auth-container">
        <h2 class="auth-title">Buat Akun Baru</h2>
        
        <form action="" method="POST">
            
            <div class="auth-form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Buat username unik..." required>
            </div>

            <div class="auth-form-group">
                <label>Daftar Sebagai</label>
                <select name="role">
                    <option value="Kasir">Kasir</option>
                    <option value="Admin">Admin (Pemilik Toko)</option>
                </select>
            </div>

            <div class="auth-form-group">
                <label>Password</label>
                <input type="password" name="password" id="passRegister" placeholder="Minimal 6 karakter" required>
                <span class="password-toggle-icon" onclick="togglePasswordVisibility('passRegister', this)">Tampilkan</span>
            </div>

            <div class="auth-form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="confirm_password" id="passConfirm" placeholder="Ulangi password..." required>
                <span class="password-toggle-icon" onclick="togglePasswordVisibility('passConfirm', this)">Tampilkan</span>
            </div>

            <button type="submit" class="btn-auth">Daftar Sekarang</button>
        </form>

        <div class="auth-footer">
            Sudah punya akun? <a href="login.php">Masuk disini</a>
        </div>
    </div>

    <script src="assets/script.js"></script>
</body>
</html>