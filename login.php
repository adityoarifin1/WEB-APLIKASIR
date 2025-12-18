<?php
session_start();
// Jika nanti sudah siap pakai database, uncomment baris di bawah ini:
// include 'includes/db.php'; 

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // --- CONTOH LOGIKA SEMENTARA (HARDCODED) ---
    // Nanti diganti dengan logika database yang sudah saya berikan sebelumnya
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == 'admin' && $password == 'admin123') {
        $_SESSION['username'] = $username;
        $_SESSION['role'] = 'Admin';
        header("Location: dashboard.php");
        exit;
    } else if ($username == 'kasir' && $password == 'kasir123') {
        $_SESSION['username'] = $username;
        $_SESSION['role'] = 'Kasir';
        header("Location: dashboard.php");
        exit;
    } else {
        $error_message = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasir</title>
    <link href="assets/style.css" rel="stylesheet">
</head>

<body class="auth-body">

    <div class="auth-container">
        
        <div style="text-align:center; margin-bottom:10px;">
            <img src="https://cdn-icons-png.flaticon.com/512/5799/5799175.png" width="80" alt="Logo">
        </div>

        <h2 class="auth-title">Login Aplikasi</h2>
        
        <?php if($error_message): ?>
            <div style="background:#fadbd8; color:#e74c3c; padding:10px; border-radius:5px; margin-bottom:15px; text-align:center;">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            
            <div class="auth-form-group">
                <label>Username</label>
                <input type="text" name="username" required placeholder="Masukkan username...">
            </div>
            
            <div class="auth-form-group">
                <label>Password</label>
                <input type="password" name="password" id="passLogin" required placeholder="Masukkan password...">
                <span class="password-toggle-icon" onclick="togglePasswordVisibility('passLogin', this)">Tampilkan</span>
            </div>
            
            <button type="submit" class="btn-auth">Masuk</button>
        </form>

        <div class="auth-footer">
            Belum punya akun? <a href="register.php">Daftar disini</a>
        </div>
    </div>

    <script src="assets/script.js"></script>
</body>
</html>