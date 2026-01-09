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

/* ===============================
   AMBIL MENU BEST SELLER (LEBIH BANYAK)
================================ */
$menu_favorit = mysqli_query($koneksi, "SELECT * FROM produk WHERE favorit = 1 ORDER BY id DESC LIMIT 15");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda | Jajan Japanese Desu</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* NAVBAR SINKRON */
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 10px 5%; background-color: #ff4757; color: white; border-bottom: none; }
        .nav-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; color: white; }
        .nav-logo img { height: 40px; width: auto; border-radius: 5px; }
        .nav-links { display: flex; align-items: center; gap: 15px; }
        .nav-links a { color: white !important; text-decoration: none; font-weight: 500; padding-bottom: 5px; border-bottom: 2px solid transparent; transition: 0.3s; }
        .nav-links a.active { border-bottom: 2px solid white !important; }

        /* DARK MODE UTAMA */
        body.dark-mode { background-color: #121212 !important; color: #ffffff !important; }
        body.dark-mode .navbar { background-color: #1f1f1f !important; }
        body.dark-mode .hero-split { background-color: #1a1a1a !important; border-bottom: 1px solid #333; }
        body.dark-mode .info-card { background: #1f1f1f !important; color: white !important; }
        body.dark-mode .favorite-section { background: #111 !important; }

        /* LAYOUT HERO: TEKS KIRI, VIDEO KANAN */
        .hero-split { 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            padding: 60px 8%; 
            gap: 50px;
            background: #fff5f6; 
            flex-wrap: wrap;
        }
        .hero-text { flex: 1; min-width: 350px; text-align: left; }
        .hero-text h1 { color: #ff4757; font-size: 3rem; margin-bottom: 20px; line-height: 1.2; }
        .hero-text p { font-size: 1.15rem; line-height: 1.8; color: #555; margin-bottom: 30px; }
        body.dark-mode .hero-text p { color: #ccc; }

        .hero-video { 
            flex: 0 0 320px; /* Ukuran pas untuk Portrait/Reels */
            max-width: 320px;
            border-radius: 25px; 
            overflow: hidden; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.2); 
            border: 6px solid white;
            background: #000;
        }
        body.dark-mode .hero-video { border-color: #333; }
        .hero-video video { width: 100%; display: block; }

        /* ANIMASI SLIDER BEST SELLER */
        .favorite-section { overflow: hidden; padding: 50px 0; background: #fff5f6; transition: 0.3s; }
        .slider-container { width: 100%; overflow: hidden; }
        .favorite-wrapper {
            display: flex;
            gap: 20px;
            padding: 20px;
            width: max-content;
            animation: scroll-left 30s linear infinite;
        }
        .favorite-wrapper:hover { animation-play-state: paused; }

        @keyframes scroll-left {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .favorite-card {
            min-width: 230px;
            background: white;
            padding: 15px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            text-decoration: none;
            color: #333;
        }
        body.dark-mode .favorite-card { background: #1f1f1f; color: #eee; }
        .favorite-card img { width: 100%; height: 160px; object-fit: cover; border-radius: 12px; }
        .favorite-card h4 { margin: 12px 0 5px; color: #ff4757; font-size: 1.1rem; }

        /* INFO BOX: 1 BARIS 3 KOTAK */
        .info-container { padding: 60px 5%; text-align: center; }
        .info-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 25px; margin-top: 40px; }
        .info-card { 
            background: white; 
            padding: 35px 25px; 
            border-radius: 20px; 
            box-shadow: 0 5px 20px rgba(0,0,0,0.05); 
            transition: 0.3s;
        }
        .info-card h3 { color: #ff4757; margin: 15px 0; font-size: 1.2rem; }
        .info-card p { font-size: 0.95rem; line-height: 1.6; color: #666; }
        body.dark-mode .info-card p { color: #bbb; }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .hero-split { text-align: center; padding-top: 40px; }
            .hero-text { text-align: center; min-width: 100%; }
            .info-grid { grid-template-columns: 1fr; }
            .hero-video { margin: 0 auto; }
        }
    </style>
</head>
<body id="mainBody">

<nav class="navbar">
    <a href="index.php" class="nav-logo">
        <img src="images/logo.png" alt="Logo JJD">
        <span>Jajan Japanese Desu</span>
    </a>
    <div class="nav-links">
        <a href="index.php" class="active">Beranda</a>
        <a href="tentang.php">Tentang</a>
        <a href="menu.php">Menu</a>
        <a href="kontak.php">Kontak</a>
        <a href="pesanan.php">
            🛒 Pesanan <span id="cart-count"><?php if($jumlah_cart > 0){ echo "($jumlah_cart)"; } ?></span>
        </a>
        <button id="darkToggle" style="background:none; border:none; cursor:pointer; font-size:1.2rem;">🌙</button>
    </div>
</nav>

<section class="hero-split">
    <div class="hero-text">
        <h1>🍡 Jajan Japanese Desu</h1>
        <p>Cita rasa Jepang Premium dengan harga ramah di kantong. Kami menghadirkan Ramen, Sushi, dan Rice Bowl autentik yang disesuaikan dengan lidah wong Palembang. Dibuat fresh setiap hari untuk kepuasan Anda!</p>
        <a href="menu.php" style="display: inline-block; background: #ff4757; color: white; padding: 15px 35px; text-decoration: none; border-radius: 50px; font-weight: bold; font-size: 1.1rem; box-shadow: 0 10px 20px rgba(255, 71, 87, 0.3);">Mulai Jajan Sekarang</a>
    </div>
    <div class="hero-video">
        <video autoplay muted loop playsinline controls>
            <source src="video/profile_umkm.mp4" type="video/mp4">
            Browser Anda tidak mendukung video.
        </video>
    </div>
</section>

<section class="favorite-section">
    <h2 style="text-align: center; color: #ff4757; margin-bottom: 20px; font-size: 2rem;">🍣 Menu Terlaris (Best Seller)</h2>
    <div class="slider-container">
        <div class="favorite-wrapper">
            <?php 
            if(mysqli_num_rows($menu_favorit) > 0){
                $items = mysqli_fetch_all($menu_favorit, MYSQLI_ASSOC);
                $display_items = array_merge($items, $items);
                foreach ($display_items as $f){ ?>
                    <a href="menu.php" class="favorite-card">
                        <img src="images/<?= htmlspecialchars($f['gambar']) ?>" alt="<?= htmlspecialchars($f['nama_produk']) ?>">
                        <h4><?= htmlspecialchars($f['nama_produk']) ?></h4>
                        <span style="font-weight:bold; color: #333;">Rp <?= number_format($f['harga'], 0, ',', '.') ?></span>
                    </a>
                <?php } 
            } ?>
        </div>
    </div>
</section>

<section class="info-container">
    <h2 style="color: #ff4757; font-size: 2rem;">Mengapa Jajan di Sini?</h2>
    <div class="info-grid">
        <div class="info-card">
            <div style="font-size: 3rem;">👨‍🍳</div>
            <h3>Pengalaman Autentik</h3>
            <p>Dirintis oleh tenaga ahli yang pernah bekerja langsung di Jepang untuk menjaga standar kualitas rasa yang asli.</p>
        </div>
        <div class="info-card">
            <div style="font-size: 3rem;">👅</div>
            <h3>Lidah Lokal</h3>
            <p>Resep inovatif yang menggabungkan teknik asli Jepang dengan bumbu yang familiar di lidah masyarakat Indonesia.</p>
        </div>
        <div class="info-card">
            <div style="font-size: 3rem;">💰</div>
            <h3>Harga Terjangkau</h3>
            <p>Menikmati menu premium seperti Ramen dan Sushi tidak harus mahal. Kami hadir dengan harga street food!</p>
        </div>
    </div>
</section>

<footer style="text-align: center; padding: 30px; background: #ff4757; color: white; margin-top: 50px;">
    <p>&copy; 2026 Jajan Japanese Desu </p>
</footer>

<script>
// LOGIKA DARK MODE SINKRON
const toggle = document.getElementById("darkToggle");
const body = document.body;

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