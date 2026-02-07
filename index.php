<?php
// 1. Panggil konfigurasi database agar variabel $conn terbaca
require_once 'config/database.php';

// 2. Panggil Header HTML
include 'includes/header.php';
?>

<header class="hero">
    <div class="container">
        <h1>Kelola Usaha Jadi Lebih <span class="highlight">Optimis</span></h1>
        <p>Satu ekosistem aplikasi untuk Kasir (POS), Manajemen BMT, dan Pembukuan Warung. Mudah, Cepat, dan Aman.</p>
        <a href="#produk" class="btn-primary">Lihat Produk Kami</a>
    </div>
</header>

<section id="produk" class="section">
    <div class="container">
        <h2>Ekosistem Kami</h2>
        <div class="grid">
            <div class="card">
                <h3>🛍️ Optimis Jualan</h3>
                <p>Aplikasi Kasir (POS) modern untuk toko kelontong dan retail. Catat stok dan penjualan real-time.</p>
            </div>
            <div class="card">
                <h3>🕌 Sistem BMT</h3>
                <p>Sistem manajemen Baitul Maal wat Tamwil (BMT) yang amanah dan sesuai standar akuntansi syariah.</p>
            </div>
            <div class="card">
                <h3>☁️ Optimis Connect</h3>
                <p>Integrasi cloud server mandiri untuk sinkronisasi data antar cabang tanpa batas.</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>