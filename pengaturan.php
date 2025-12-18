<?php 
include 'includes/header.php'; 

// --- LOGIKA PROSES DATA (PHP) ---

// 1. Simpan Pengaturan Toko
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'save_store') {
    $_SESSION['store_name'] = htmlspecialchars($_POST['store_name']);
    $_SESSION['store_address'] = htmlspecialchars($_POST['store_address']);
    echo "<script>alert('Informasi toko berhasil diperbarui!'); window.location='pengaturan.php';</script>";
}

// 2. Tambah Menu Baru
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_menu') {
    $new_menu = [
        'id' => time(), // ID unik berdasarkan waktu
        'name' => htmlspecialchars($_POST['menu_name']),
        'price' => (int)$_POST['menu_price'],
        // Jika URL gambar kosong, pakai gambar default
        'img' => !empty($_POST['menu_img']) ? $_POST['menu_img'] : 'https://cdn-icons-png.flaticon.com/512/1160/1160358.png' 
    ];

    // Cek apakah session products sudah ada, jika belum buat array baru
    if (!isset($_SESSION['products'])) {
        // Init data default dulu jika kosong (agar sinkron dengan transaksi.php)
        $_SESSION['products'] = [
            ['id' => 1, 'name' => 'Nasi Goreng', 'price' => 15000, 'img' => 'https://cdn-icons-png.flaticon.com/512/3014/3014520.png'],
            ['id' => 2, 'name' => 'Ayam Bakar', 'price' => 20000, 'img' => 'https://cdn-icons-png.flaticon.com/512/1046/1046751.png'],
            ['id' => 3, 'name' => 'Es Teh Manis', 'price' => 5000, 'img' => 'https://cdn-icons-png.flaticon.com/512/9637/9637731.png']
        ];
    }
    
    // Masukkan menu baru ke array session
    $_SESSION['products'][] = $new_menu;
    echo "<script>alert('Menu berhasil ditambahkan!'); window.location='pengaturan.php';</script>";
}

// Ambil nilai saat ini untuk ditampilkan di form
$current_name = isset($_SESSION['store_name']) ? $_SESSION['store_name'] : '';
$current_addr = isset($_SESSION['store_address']) ? $_SESSION['store_address'] : '';
?>

<div class="content">
    <h2 class="page-title">Pengaturan</h2>

    <div style="display: flex; gap: 20px; flex-wrap: wrap;">
        
        <div class="card" style="flex: 1; min-width: 300px;">
            <h3 style="margin-top:0; color:var(--primary); border-bottom:1px solid #eee; padding-bottom:10px;">Profil Toko</h3>
            <form method="POST" action="">
                <input type="hidden" name="action" value="save_store">
                <div class="form-group">
                    <label>Nama Toko</label>
                    <input type="text" name="store_name" value="<?php echo $current_name; ?>" placeholder="Contoh: Toko Serda" required>
                    <small style="color:#999;">Akan muncul sebagai "<?php echo $current_name ? $current_name : '...'; ?> by APLIKASIR"</small>
                </div>
                <div class="form-group">
                    <label>Alamat Toko</label>
                    <textarea name="store_address" rows="3" placeholder="Alamat lengkap..."><?php echo $current_addr; ?></textarea>
                </div>
                <button type="submit" class="btn-save">Simpan Profil</button>
            </form>
        </div>

        <div class="card" style="flex: 1; min-width: 300px;">
            <h3 style="margin-top:0; color:var(--primary); border-bottom:1px solid #eee; padding-bottom:10px;">Tambah Menu Baru</h3>
            <form method="POST" action="">
                <input type="hidden" name="action" value="add_menu">
                <div class="form-group">
                    <label>Nama Makanan/Minuman</label>
                    <input type="text" name="menu_name" placeholder="Contoh: Mie Ayam" required>
                </div>
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="menu_price" placeholder="Contoh: 12000" required>
                </div>
                <div class="form-group">
                    <label>URL Gambar (Opsional)</label>
                    <input type="text" name="menu_img" placeholder="https://...">
                    <small style="color:#999;">Biarkan kosong untuk gambar default.</small>
                </div>
                <button type="submit" class="btn-save" style="background:var(--dark);">Tambah Menu</button>
            </form>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>