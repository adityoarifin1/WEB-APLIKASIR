<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Aplikasir</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* CSS Reset dan Pengaturan Dasar */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth; /* Efek smooth scroll saat klik nav */
        }

        body {
            font-family: 'Poppins', Arial, sans-serif;
            color: #333;
            background-color: #f9f9f9; /* Latar belakang halaman yang netral */
            line-height: 1.6;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 0 auto;
        }

        h1, h2, h3 {
            color: #2c3e50;
            font-weight: 700;
        }

        p {
            color: #34495e;
        }

        /* Navbar (Menu Atas) */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.2rem 5%;
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.07);
            position: fixed; /* Tetap di atas saat scroll */
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .navbar .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1abc9c;
            text-decoration: none;
        }

        .navbar .nav-links {
            list-style: none;
            display: flex;
        }

        .navbar .nav-links li {
            margin-left: 2rem;
        }

        .navbar .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .navbar .nav-links a:hover,
        .navbar .nav-links a.current-active { /* Kelas baru untuk interaktivitas JS */
            color: #1abc9c;
        }

        /* Tombol CTA (Call to Action) di Navbar dan Hero */
        .btn {
            display: inline-block;
            padding: 0.7rem 1.8rem;
            background-color: #1abc9c;
            color: white;
            border: 2px solid #1abc9c; /* Tambahkan border agar ukurannya konsisten */
            border-radius: 50px;
            cursor: pointer;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(26, 188, 156, 0.3);
            transition: all 0.3s ease;
        }

        .btn:hover {
            background-color: #16a085;
            border-color: #16a085; /* Sinkronkan border hover */
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(26, 188, 156, 0.4);
        }

        .btn:active {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(26, 188, 156, 0.3);
        }

        /* Wrapper untuk tombol di navbar */
        .navbar-buttons {
            display: flex;
            gap: 0.8rem; /* Memberi jarak antar tombol */
            align-items: center;
        }

        /* Gaya untuk tombol sekunder (Sign in) */
        .btn-secondary {
            background-color: transparent;
            color: #1abc9c;
            box-shadow: none; /* Hilangkan bayangan default */
        }

        .btn-secondary:hover {
            background-color: #1abc9c; /* Isi warna saat di-hover */
            color: white;
            border-color: #1abc9c;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(26, 188, 156, 0.4);
        }
        
        .btn-secondary:active {
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(26, 188, 156, 0.3);
        }


        /* Hero Section (Selamat Datang) */
        .hero {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 90vh; /* Tinggi minimal */
            padding-top: 100px; /* Jarak dari navbar */
            text-align: center;
            background: linear-gradient(135deg, #f4f7f6 0%, #e8f0ee 100%);
            flex-direction: column; 
        }

        .hero-content {
            max-width: 700px;
            animation: fadeInCard 0.8s ease-out; 
            margin-bottom: 3rem; 
        }
        
        /* Gambar Hero */
        .hero-image {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            animation: fadeInCard 0.8s ease-out 0.2s forwards; 
            opacity: 0; 
        }

        .hero h1 {
            font-size: 3.2rem;
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2.5rem;
            color: #34495e;
        }
        
        /* Menggunakan style tombol .btn, tapi ukuran lebih besar */
        .hero .btn-start-hero { 
            font-size: 1.1rem;
            padding: 0.9rem 2.5rem;
        }

        /* Definisi animasi dari file asli */
        @keyframes fadeInCard {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Section Umum (Untuk Fitur & Manfaat) */
        .section {
            padding: 5rem 0;
            text-align: center;
        }
        
        .section-alternate {
            background-color: #ffffff;
        }

        .section-title {
            font-size: 2.5rem;
            margin-bottom: 3.5rem;
            position: relative;
        }
        
        /* Garis bawah judul */
        .section-title::after {
            content: '';
            width: 80px;
            height: 4px;
            background-color: #1abc9c;
            border-radius: 2px;
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        /* Grid untuk Fitur & Manfaat */
        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            text-align: left;
        }

        .card {
            background-color: #ffffff;
            padding: 2.5rem 2rem;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
            border-top: 5px solid #1abc9c;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }
        
        /* Gambar Ikon di dalam Card */
        .card .icon {
            width: 60px; /* Ukuran ikon */
            height: 60px;
            margin-bottom: 1.5rem;
            object-fit: contain; /* Pastikan gambar ikon tidak terdistorsi */
        }


        .card h3 {
            font-size: 1.5rem;
            margin-bottom: 0.75rem;
            color: #1abc9c;
        }

        /* Footer */
        .footer {
            background-color: #2c3e50;
            color: #ecf0f1;
            text-align: center;
            padding: 2.5rem 1rem;
            margin-top: 3rem;
        }

        .footer p {
            color: #bdc3c7;
        }
        
        /* Media Queries untuk responsivitas */
        @media (min-width: 768px) {
            .hero {
                flex-direction: row; 
                text-align: left;
                justify-content: space-around;
                padding-left: 5%;
                padding-right: 5%;
            }
            
            .hero-content {
                max-width: 50%;
                margin-right: 2rem; 
                margin-bottom: 0;
            }
            
            .hero-image {
                max-width: 40%;
            }
        }

    </style>
</head>
<body>

    <header class="navbar">
        <a href="index.php" class="logo">APLIKASIR</a>
        <ul class="nav-links">
            <li><a href="#fitur" id="link-fitur">Fitur</a></li>
            <li><a href="#manfaat" id="link-manfaat">Manfaat</a></li>
        </ul>
        
        <div class="navbar-buttons">
            <a href="login.php" class="btn">Login</a>
            <a href="register.php" class="btn btn-secondary">Daftar Akun</a>
        </div>
        </header>

    <main>
        <section class="hero" id="hero">
            <div class="hero-content container">
                <h1>Selamat Datang di APLIKASIR</h1>
                <p>Aplikasi kasir digital yang dirancang untuk membantu pelaku usaha kecil dan menengah seperti warung, rumah makan, atau toko dalam mengelola transaksi secara cepat dan efisien.</p>
                <a href="login.php" class="btn btn-start-hero">Masuk untuk Memulai</a>
            </div>
            
            <img src="https://www.bee.id/wp-content/uploads/2022/05/mesin-kasir-digital-di-minimarket-scaled.jpg" alt="Ilustrasi Kasir Digital" class="hero-image">
        </section>

        <section id="fitur" class="section section-alternate">
            <div class="container">
                <h2 class="section-title">Fitur-Fitur Utama</h2>
                <div class="grid-container">
                    <div class="card">
                        <img src="https://cdn-icons-png.flaticon.com/512/3233/3233516.png" alt="Ikon Transaksi" class="icon">
                        <h3>Pencatatan Transaksi</h3>
                        <p>Memasukkan pesanan pelanggan dengan cepat (menu, jumlah, harga).</p>
                    </div>
                    <div class="card">
                        <img src="https://cdn-icons-png.flaticon.com/512/8207/8207758.png" alt="Ikon Perhitungan" class="icon">
                        <h3>Perhitungan Otomatis</h3>
                        <p>Sistem menghitung total harga dan kembalian secara otomatis.</p>
                    </div>
                    <div class="card">
                        <img src="https://cdn-icons-png.flaticon.com/512/3067/3067710.png" alt="Ikon Menu" class="icon">
                        <h3>Manajemen Menu</h3>
                        <p>Admin dapat menambah, mengubah, dan menghapus daftar makanan atau minuman.</p>
                    </div>
                    <div class="card">
                        <img src="https://cdn-icons-png.flaticon.com/512/2910/2910121.png" alt="Ikon Laporan" class="icon">
                        <h3>Laporan Penjualan</h3>
                        <p>Menyediakan laporan pendapatan berdasarkan tanggal dan kategori.</p>
                    </div>
                    <div class="card">
                        <img src="https://cdn-icons-png.flaticon.com/512/3075/3075308.png" alt="Ikon Printer" class="icon">
                        <h3>Cetak Struk</h3>
                        <p>Terhubung dengan printer kasir untuk mencetak bukti pembayaran.</p>
                    </div>
                    <div class="card">
                        <img src="https://cdn-icons-png.flaticon.com/512/6120/6120468.png" alt="Ikon Pengguna" class="icon">
                        <h3>Manajemen Pengguna</h3>
                        <p>Mengatur hak akses yang berbeda untuk Admin dan Kasir.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="manfaat" class="section">
            <div class="container">
                <h2 class="section-title">Manfaat Menggunakan Aplikasir</h2>
                <div class="grid-container">
                    <div class="card">
                        <img src="https://cdn-icons-png.flaticon.com/512/6120/6120464.png" alt="Ikon Waktu" class="icon">
                        <h3>Efisien Waktu</h3>
                        <p>Transaksi menjadi lebih cepat karena semua perhitungan dilakukan otomatis oleh sistem.</p>
                    </div>
                    <div class="card">
                        <img src="https://cdn-icons-png.flaticon.com/512/3257/3257748.png" alt="Ikon Akurasi" class="icon">
                        <h3>Akurasi Data</h3>
                        <p>Semua transaksi tersimpan dengan aman di dalam sistem tanpa risiko kehilangan data.</p>
                    </div>
                    <div class="card">
                        <img src="https://cdn-icons-png.flaticon.com/512/10008/10008514.png" alt="Ikon Manajemen" class="icon">
                        <h3>Kemudahan Manajemen</h3>
                        <p>Pemilik usaha dapat mengatur menu, stok, dan harga produk dengan sangat mudah.</p>
                    </div>
                    <div class="card">
                        <img src="https://cdn-icons-png.flaticon.com/512/6120/6120466.png" alt="Ikon Laporan Real-time" class="icon">
                        <h3>Laporan Real-Time</h3>
                        <p>Pemilik dapat memantau penjualan kapan saja tanpa harus selalu hadir di lokasi usaha.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 APLIKASIR | Dibuat oleh Kelompok 10 - Pendidikan Teknologi Informasi, Universitas Lampung.</p>
        </div>
    </footer>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Ambil semua section yang memiliki ID untuk navigasi
            const sections = document.querySelectorAll('main section[id]');
            // Ambil semua link navigasi
            const navLinks = document.querySelectorAll('.nav-links a');

            // Fungsi untuk menghilangkan kelas 'current-active' dari semua link
            function removeActiveClass() {
                navLinks.forEach(link => {
                    link.classList.remove('current-active');
                });
            }

            // Fungsi yang dipanggil saat scrolling
            function onScroll() {
                let current = '';
                const fromTop = window.scrollY + 100; 

                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    const sectionHeight = section.clientHeight;
                    
                    if (fromTop >= sectionTop && fromTop < sectionTop + sectionHeight) {
                        current = section.getAttribute('id');
                    }
                });

                removeActiveClass();

                // Cari link yang sesuai dengan section yang sedang aktif
                if (current) {
                    const activeLink = document.querySelector(`.nav-links a[href="#${current}"]`);
                    if (activeLink) {
                        activeLink.classList.add('current-active');
                    }
                }
            }

            // Tambahkan event listener untuk scroll
            window.addEventListener('scroll', onScroll);
            
            // Panggil sekali saat halaman dimuat untuk mengecek posisi awal
            onScroll(); 
        });
    </script>
</body>
</html>