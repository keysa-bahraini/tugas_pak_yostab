<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK Negeri 1 Sukawati</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="logo">
                <img src="OIP-removebg-preview.png" width="80" alt="Logo SMK Negeri 1 Sukawati">
                <h1>SMK Negeri 1 Sukawati</h1>
            </div>
            <nav id="navbar">
                <ul>
                    <li><a href="#home">Beranda</a></li>
                    <li><a href="#profile">Profil</a></li>
                    <li><a href="#gallery">Galeri</a></li>
                    <li><a href="#spp">Spp</a></li>
                    <li><a href="login.php" class="login-btn">Login</a></li>
                </ul>
            </nav>
            <div class="menu-toggle" id="menu-toggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <h2>Selamat Datang di SMK Negeri 1 Sukawati</h2>
            <p>Mewujudkan Pendidikan Berkualitas dan Berkarakter</p>
            <a href="#profile" class="cta-btn">Selengkapnya</a>
        </div>
    </section>

    <!-- Profile Section -->
    <section class="profile" id="profile">
        <div class="container">
            <h2>Profil Sekolah</h2>
            <div class="profile-content">
                <div class="profile-text">
                    <h3>SMK Negeri 1 Sukawati</h3>
                    <p>SMK Negeri 1 Sukawati merupakan salah satu sekolah menengah kejuruan terbaik di daerah Sukawati yang telah menghasilkan lulusan-lulusan berkualitas dan siap bekerja di berbagai industri.</p>
                    <p>Kami memiliki fasilitas lengkap, guru yang berpengalaman, dan kurikulum yang selalu update dengan kebutuhan industri.</p>
                    <div class="visi-misi">
                        <div class="visi">
                            <h4>Visi</h4>
                            <p>Menjadi SMK unggulan yang menghasilkan lulusan berkompeten, berkarakter, dan siap bersaing di dunia kerja.</p>
                        </div>
                        <div class="misi">
                            <h4>Misi</h4>
                            <ul>
                                <li>Menyelenggarakan pendidikan yang berkualitas</li>
                                <li>Mengembangkan potensi siswa secara maksimal</li>
                                <li>Menjalin kerjasama dengan dunia industri</li>
                                <li>Membentuk siswa yang berakhlak mulia</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="profile-image">
                    <img src="unnamed.webp" width="100" alt="Gedung SMK Negeri 1 Sukawati">
                </div>
            </div>
        </div>
    </section><br><br>

    
    <!-- SPP Information Section -->
    <section class="spp-info" id="spp">
        <div class="container">
            <h2>Rekapan Pembayaran SPP</h2> 
            <div class="spp-content">
                <div class="spp-text">
                    <p>SMK Negeri 1 Sukawati menyediakan layanan informasi dan rekapan pembayaran SPP secara online untuk memudahkan administrasi keuangan sekolah.</p>
                    <div class="spp-features">
                        <div class="spp-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Pantau status pembayaran SPP siswa</span>
                        </div>
                        <div class="spp-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Lihat riwayat pembayaran lengkap</span>
                        </div>
                        <div class="spp-feature">
                            <i class="fas fa-check-circle"></i>
                            <span>Kelola data pembayaran dengan mudah</span>
                        </div>
     </section><br><br>

    <!-- Gallery Section -->
    <section class="gallery" id="gallery">
        <div class="container">
            <h2>Galeri</h2>
            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="WhatsApp Image 2025-09-07 at 08.19.47_9d230a44.jpg" alt="Ruang Kelas">
                </div>
                <div class="gallery-item">
                    <img src="WhatsApp Image 2025-09-07 at 08.19.48_82dfe677.jpg" alt="Lab Komputer">
                </div>
                <div class="gallery-item">
                    <img src="WhatsApp Image 2025-09-07 at 08.19.48_d8a59a38.jpg" alt="Perpustakaan">
                </div>
            </div>
        </div>
    </section>

    
    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Kontak Kami</h3>
                    <p><i class="fas fa-map-marker-alt"></i> Jl. Raya Sukawati No. 123, Sukawati</p>
                    <p><i class="fas fa-phone"></i> (0361) 123456</p>
                    <p><i class="fas fa-envelope"></i> info@smknegeri1sukawati.sch.id</p>
                </div>
                <div class="footer-section">
                    <h3>Link Terkait</h3>
                    <ul>
                        <li><a href="#">Dinas Pendidikan</a></li>
                        <li><a href="#">Kemdikbud</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Media Sosial</h3>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 SMK Negeri 1 Sukawati. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Toggle menu untuk mobile
        document.getElementById('menu-toggle').addEventListener('click', function() {
            const nav = document.getElementById('navbar');
            nav.classList.toggle('active');
        });
    </script>
</body>
</html>