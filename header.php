<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cek Login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// LOGIKA NAMA TOKO DINAMIS
// Jika ada session nama_toko, pakai format "NamaToko by APLIKASIR"
// Jika tidak ada, default "APLIKASIR"
if (isset($_SESSION['store_name']) && !empty($_SESSION['store_name'])) {
    $brand_html = strtoupper($_SESSION['store_name']) . "<br><span style='font-size:0.5em; letter-spacing:1px; font-weight:400;'>by APLIKASIR</span>";
} else {
    $brand_html = "APLIKASIR";
}

$current_page = basename($_SERVER['PHP_SELF']);
$is_transaksi = ($current_page == 'transaksi.php') ? 'transaksi-mode' : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasir System</title>
    <link href="assets/style.css" rel="stylesheet">
</head>
<body>
    <div class="app-container <?php echo $is_transaksi; ?>">
        
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2 style="line-height: 1.2;"><?php echo $brand_html; ?></h2>
            </div>
            <nav>
                <ul>
                    <li><a href="dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">Dashboard Utama</a></li>
                    <li><a href="transaksi.php" class="<?php echo $current_page == 'transaksi.php' ? 'active' : ''; ?>">Halaman Transaksi</a></li>
                    <li><a href="laporan.php" class="<?php echo $current_page == 'laporan.php' ? 'active' : ''; ?>">Laporan Penjualan</a></li>
                    <li><a href="pengaturan.php" class="<?php echo $current_page == 'pengaturan.php' ? 'active' : ''; ?>">Pengaturan</a></li>
                </ul>
            </nav>
        </aside>

        <div class="main-wrapper">
            <header class="top-header">
                <div class="user-welcome">
                    Halo, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> 
                    (<?php echo isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role']) : 'User'; ?>)
                </div>
                <div class="header-actions">
                    <span id="clock" class="time-display">--:--:--</span>
                    <a href="logout.php" class="btn-logout">Logout</a>
                </div>
            </header>