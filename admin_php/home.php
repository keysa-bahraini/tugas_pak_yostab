<div class="dashboard-about">
    <!-- Header -->
    <div class="dashboard-header">
        <h2><i class="fas fa-info-circle"></i> Tentang Sistem Informasi Sekolah</h2>
        <p>Platform terintegrasi untuk manajemen sekolah yang modern dan efisien</p>
    </div>

    <!-- Keunggulan Fitur -->
    <div class="features-section">
        <h3 class="section-title"><i class="fas fa-star"></i> Keunggulan Fitur</h3>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <h4>Responsif & Cepat</h4>
                <p>Dapat diakses dari berbagai perangkat dengan loading time yang optimal</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h4>Keamanan Data</h4>
                <p>Sistem keamanan terenkripsi untuk melindungi data sensitif sekolah</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h4>Analitik Lengkap</h4>
                <p>Laporan dan statistik detail untuk pengambilan keputusan</p>
            </div>
        </div>
    </div>

    <!-- Tentang Kami -->
    <div class="about-section">
        <h3 class="section-title"><i class="fas fa-users"></i> Tentang Kami</h3>
        <div class="about-content">
            <div class="about-text">
                <p><strong>SMK Negeri 1 Sukawati</strong> merupakan sekolah menengah kejuruan yang berkomitmen untuk memberikan pendidikan berkualitas dengan dukungan teknologi modern.</p>
                
                <div class="about-details">
                    <div class="detail-item">
                        <i class="fas fa-calendar"></i>
                        <div>
                            <strong>Didirikan</strong>
                            <span>1985</span>
                        </div>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Lokasi</strong>
                            <span>Sukawati, Gianyar, Bali</span>
                        </div>
                    </div>
                    <div class="detail-item">
                        <i class="fas fa-graduation-cap"></i>
                        <div>
                            <strong>Akreditasi</strong>
                            <span>A (Unggul)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informasi Fitur -->
    <div class="info-features">
        <h3 class="section-title"><i class="fas fa-cogs"></i> Informasi Fitur Sistem</h3>
        <div class="info-grid">
            <div class="info-card">
                <h4><i class="fas fa-user-tie"></i> Manajemen Guru & Staff</h4>
                <ul>
                    <li>Data lengkap guru dan staff</li>
                    <li>Jadwal mengajar</li>
                    <li>Riwayat pendidikan</li>
                    <li>Manajemen absensi</li>
                </ul>
            </div>

            <div class="info-card">
                <h4><i class="fas fa-user-graduate"></i> Manajemen Siswa</h4>
                <ul>
                    <li>Data siswa lengkap</li>
                    <li>Nilai dan raport</li>
                    <li>Kehadiran siswa</li>
                    <li>Perkembangan akademik</li>
                </ul>
            </div>

            <div class="info-card">
                <h4><i class="fas fa-book"></i> Akademik</h4>
                <ul>
                    <li>Manajemen mata pelajaran</li>
                    <li>Jadwal pelajaran</li>
                    <li>Jurnal mengajar</li>
                    <li>Bank soal</li>
                </ul>
            </div>

            <div class="info-card">
                <h4><i class="fas fa-money-bill-wave"></i> Keuangan</h4>
                <ul>
                    <li>Pembayaran SPP</li>
                    <li>Laporan keuangan</li>
                    <li>Tagihan lainnya</li>
                    <li>History pembayaran</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="quick-stats">
        <div class="stat-item">
            <i class="fas fa-clock"></i>
            <div>
                <span class="stat-number">24/7</span>
                <span class="stat-label">Akses Sistem</span>
            </div>
        </div>
        <div class="stat-item">
            <i class="fas fa-database"></i>
            <div>
                <span class="stat-number">100%</span>
                <span class="stat-label">Data Terproteksi</span>
            </div>
        </div>
    </div>
</div>

<style>
/* Dashboard About Styles */
.dashboard-about {
    padding: 20px;
    max-width: 1200px;
    margin: 0 auto;
}

.dashboard-header {
    text-align: center;
    margin-bottom: 40px;
    padding: 30px;
    background: linear-gradient(135deg, #1e5799, #207cca);
    color: white;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(30, 87, 153, 0.2);
}

.dashboard-header h2 {
    margin-bottom: 10px;
    font-size: 2.2rem;
}

.dashboard-header p {
    opacity: 0.9;
    font-size: 1.2rem;
}

.section-title {
    color: #1e5799;
    font-size: 1.8rem;
    margin-bottom: 25px;
    padding-bottom: 10px;
    border-bottom: 2px solid #eaeaea;
    display: flex;
    align-items: center;
    gap: 10px;
}

/* Features Section */
.features-section {
    margin-bottom: 50px;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
}

.feature-card {
    background: white;
    padding: 30px 25px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    border: 1px solid #f0f0f0;
}

.feature-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(30, 87, 153, 0.15);
    border-color: #1e5799;
}

.feature-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #1e5799, #207cca);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 1.8rem;
}

.feature-card h4 {
    color: #1e5799;
    margin-bottom: 15px;
    font-size: 1.3rem;
}

.feature-card p {
    color: #666;
    line-height: 1.6;
}

/* About Section */
.about-section {
    margin-bottom: 50px;
}

.about-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    align-items: center;
}

.about-text p {
    font-size: 1.1rem;
    line-height: 1.7;
    margin-bottom: 25px;
    color: #333;
}

.about-details {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #1e5799;
}

.detail-item i {
    color: #1e5799;
    font-size: 1.2rem;
    width: 30px;
}

.detail-item div {
    display: flex;
    flex-direction: column;
}

.detail-item strong {
    color: #333;
    font-size: 0.9rem;
}

.detail-item span {
    color: #1e5799;
    font-weight: 600;
    font-size: 1rem;
}

.about-image {
    display: flex;
    justify-content: center;
}

.image-placeholder {
    width: 100%;
    max-width: 300px;
    height: 200px;
    background: linear-gradient(135deg, #e3f2fd, #bbdefb);
    border-radius: 12px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #1e5799;
    border: 2px dashed #90caf9;
}

.image-placeholder i {
    font-size: 3rem;
    margin-bottom: 15px;
}

/* Info Features */
.info-features {
    margin-bottom: 50px;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
}

.info-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    border-left: 4px solid #1e5799;
}

.info-card h4 {
    color: #1e5799;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 1.2rem;
}

.info-card ul {
    list-style: none;
    padding: 0;
}

.info-card li {
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
    color: #555;
    position: relative;
    padding-left: 20px;
}

.info-card li:before {
    content: "✓";
    color: #28a745;
    font-weight: bold;
    position: absolute;
    left: 0;
}

.info-card li:last-child {
    border-bottom: none;
}

/* Quick Stats */
.quick-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 40px;
}

.stat-item {
    background: white;
    padding: 25px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    transition: transform 0.3s ease;
}

.stat-item:hover {
    transform: translateY(-5px);
}

.stat-item i {
    font-size: 2.5rem;
    color: #1e5799;
}

.stat-number {
    display: block;
    font-size: 1.8rem;
    font-weight: bold;
    color: #1e5799;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 0.9rem;
    color: #666;
    font-weight: 500;
}

/* Responsive Design */
@media (max-width: 768px) {
    .dashboard-about {
        padding: 15px;
    }
    
    .dashboard-header {
        padding: 20px;
    }
    
    .dashboard-header h2 {
        font-size: 1.8rem;
    }
    
    .section-title {
        font-size: 1.5rem;
    }
    
    .about-content {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .features-grid,
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .quick-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .stat-item {
        flex-direction: column;
        text-align: center;
        gap: 10px;
    }
}

@media (max-width: 480px) {
    .quick-stats {
        grid-template-columns: 1fr;
    }
    
    .feature-card {
        padding: 20px 15px;
    }
    
    .info-card {
        padding: 20px;
    }
    
    .detail-item {
        flex-direction: column;
        text-align: center;
        gap: 10px;
    }
    
    .detail-item i {
        width: auto;
    }
}
</style>