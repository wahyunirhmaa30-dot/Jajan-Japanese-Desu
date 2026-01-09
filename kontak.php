<?php
session_start();
include 'koneksi.php';

/* ===============================
   HITUNG JUMLAH KERANJANG
================================ */
$jumlah_cart = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $c) {
        $jumlah_cart += (int)$c['qty'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kontak | Jajan Japanese Desu</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* SINKRONISASI NAVBAR */
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 10px 5%; background-color: #ff4757; color: white; }
        .nav-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; color: white; }
        .nav-logo img { height: 40px; width: auto; border-radius: 5px; }
        .nav-links { display: flex; align-items: center; gap: 15px; }
        
        /* Font Navbar Putih & Efek Active */
        .nav-links a { color: white !important; text-decoration: none; font-weight: 500; padding-bottom: 5px; border-bottom: 2px solid transparent; transition: 0.3s; }
        .nav-links a.active { border-bottom: 2px solid white !important; }

        /* SINKRONISASI DARK MODE CSS */
        body.dark-mode { background-color: #121212 !important; color: #ffffff !important; }
        body.dark-mode .product-card, body.dark-mode .navbar { background-color: #1f1f1f !important; color: #ffffff !important; }
        body.dark-mode .menu-title { background-color: #1a1a1a !important; }
        body.dark-mode .desc { color: #bbb; }

        .content { padding: 20px 5%; }
        .menu-title { text-align: center; padding: 40px 0; background: #fff5f6; border-radius: 15px; margin-bottom: 30px; }
        
        /* LAYOUT 3 KOLOM 2 BARIS */
        .contact-grid { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); /* Tetap 3 kolom */
            gap: 20px; 
            margin-top: 30px; 
        }

        .product-card { 
            background: white; 
            border-radius: 15px; 
            padding: 25px; 
            text-align: center; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
            color: #333; 
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product-card h3 { color: #ff4757; margin-bottom: 10px; }
        .btn { display: inline-block; margin-top: auto; background: #ff4757; color: white; padding: 10px; text-decoration: none; border-radius: 8px; font-weight: bold; }

        /* Responsive: Jika layar HP, baru jadi 1 kolom */
        @media (max-width: 768px) {
            .contact-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body id="mainBody">

<nav class="navbar">
    <a href="index.php" class="nav-logo">
        <img src="images/logo.png" alt="Logo">
        <span>Jajan Japanese Desu</span>
    </a>
    <div class="nav-links">
        <a href="index.php">Beranda</a>
        <a href="tentang.php">Tentang</a>
        <a href="menu.php">Menu</a>
        <a href="kontak.php" class="active">Kontak</a>
        <a href="pesanan.php" class="cart-link">
            🛒 Pesanan <?php if($jumlah_cart > 0){ ?><span>(<?= $jumlah_cart ?>)</span><?php } ?>
        </a>
        <button id="darkToggle" style="background:none; border:none; cursor:pointer; font-size:1.2rem;">🌙</button>
    </div>
</nav>

<section class="content">
    <div class="menu-title">
        <h1 style="color: #ff4757;">Hubungi Kami</h1>
        <p>Kami siap melayani pesanan dan pertanyaan Anda 💖</p>
    </div>

    <div class="contact-grid">
        <div class="product-card">
            <h3>📍 Alamat</h3>
            <p class="desc">Lorok Pakjo, Kecamatan Ilir Barat I, Kota Palembang, Sumatera Selatan 30126</p>
        </div>

        <div class="product-card">
            <h3>🗺️ Google Maps</h3>
            <p class="desc">Temukan lokasi kami dengan mudah di Palembang</p>
            <a href="https://maps.app.goo.gl/bFmbFkoTikyQBR1v7" target="_blank" class="btn">Lihat Lokasi</a>
        </div>

        <div class="product-card">
            <h3>📷 Instagram</h3>
            <p class="desc">Update menu & promo terbaru</p>
            <a href="https://instagram.com/jajanjapanesedesu" target="_blank" class="btn">@jajanjapanesedesu</a>
        </div>

        <div class="product-card">
            <h3>📞 WhatsApp</h3>
            <p class="desc">+62 812-7134-4593</p>
            <a href="https://wa.me/6281271344593" target="_blank" class="btn">Chat WhatsApp</a>
        </div>

        <div class="product-card">
            <h3>🎵 TikTok</h3>
            <p class="desc">Tonton video behind the scenes</p>
            <a href="https://www.tiktok.com/@jajanjapanesedesu" target="_blank" class="btn">@jajanjapanesedesu</a>
        </div>

        <div class="product-card">
            <h3>📧 Email</h3>
            <p class="desc">jajan.japanesedesu@gmail.com</p>
            <div style="height: 45px;"></div> </div>
    </div>
</section>

<footer>
    <p>© 2026 Jajan Japanese Desu</p>
</footer>

<script>
const toggle = document.getElementById("darkToggle");
const body = document.getElementById("mainBody");

function updateDarkModeUI(isDark) {
    if (isDark) {
        body.classList.add("dark-mode");
        toggle.textContent = "☀️";
    } else {
        body.classList.remove("dark-mode");
        toggle.textContent = "🌙";
    }
}

const savedMode = localStorage.getItem("mode");
updateDarkModeUI(savedMode === "dark");

toggle.addEventListener("click", () => {
    const isNowDark = body.classList.toggle("dark-mode");
    localStorage.setItem("mode", isNowDark ? "dark" : "light");
    updateDarkModeUI(isNowDark);
});
</script>

</body>
</html>