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
    <title>Tentang Kami | Jajan Japanese Desu</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* SINKRONISASI NAVBAR DENGAN INDEX & MENU */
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
        body.dark-mode h3 { color: #ff4757 !important; border-bottom-color: #333 !important; }
        body.dark-mode .desc { color: #bbb; }

        .content { padding: 20px 5%; }
        .menu-title { text-align: center; padding: 40px 0; background: #fff5f6; margin-bottom: 30px; border-radius: 15px; }
        .product-card { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); color: #333; }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="nav-logo">
        <img src="images/logo.png" alt="Logo">
        <span>Jajan Japanese Desu</span>
    </a>
    <div class="nav-links">
        <a href="index.php">Beranda</a>
        <a href="tentang.php" class="active">Tentang</a>
        <a href="menu.php">Menu</a>
        <a href="kontak.php">Kontak</a>
        <a href="pesanan.php" class="cart-link">
            🛒 Pesanan <?php if($jumlah_cart > 0){ ?><span>(<?= $jumlah_cart ?>)</span><?php } ?>
        </a>
        <button id="darkToggle" style="background:none; border:none; cursor:pointer; font-size:1.2rem;">🌙</button>
    </div>
</nav>

<section class="content">
    <div class="menu-title">
        <h1 style="color: #ff4757;">Tentang Jajan Japanese Desu</h1>
        <p>Cita Rasa Autentik Jepang untuk Lidah Palembang 🍡</p>
    </div>

    <div class="product-card">
        <h3 style="color: #ff4757; border-bottom: 2px solid #f1f1f1; padding-bottom: 10px;">📜 Sejarah & Latar Belakang</h3>
        <p class="desc" style="font-size:15px; line-height:1.8; margin-bottom: 20px;">
            <strong>Jajan Japanese Desu</strong> didirikan lebih dari dua tahun yang lalu oleh pemilik yang memiliki pengalaman langsung bekerja di Jepang. Berawal dari kegemaran mencicipi kuliner asli di sana, pemilik mempelajari teknik memasak autentik hingga muncul keinginan untuk berbagi pengalaman rasa tersebut dengan masyarakat di Indonesia. Kami resmi membuka gerai ini sebagai jembatan kuliner bagi warga Palembang.
        </p>

        <h3 style="color: #ff4757; border-bottom: 2px solid #f1f1f1; padding-bottom: 10px;">🚀 Tantangan & Inovasi</h3>
        <p class="desc" style="font-size:15px; line-height:1.8; margin-bottom: 20px;">
            Memperkenalkan kuliner Jepang di Kota Palembang memiliki tantangan tersendiri. Kami melakukan inovasi dengan menggabungkan teknik masak Jepang dengan sentuhan cita rasa Indonesia agar lebih familiar di lidah masyarakat lokal. Hasilnya, produk kami kini diterima dengan sangat baik dan semakin dikenal luas.
        </p>

        <h3 style="color: #ff4757; border-bottom: 2px solid #f1f1f1; padding-bottom: 10px;">🍱 Kenapa Harus Jajan Japanese Desu?</h3>
        <p class="desc" style="font-size:15px; line-height:1.8; margin-bottom: 20px;">
            Kami menawarkan variasi menu mulai dari <strong>Ramen dan Sushi sebagai produk unggulan (Best Seller)</strong>, hingga berbagai hidangan khas Jepang lainnya. Komitmen kami adalah menghadirkan makanan kualitas premium dengan harga yang tetap terjangkau bagi pelajar, mahasiswa, dan masyarakat umum.
        </p>

        <h3 style="color: #ff4757; border-bottom: 2px solid #f1f1f1; padding-bottom: 10px;">📍 Informasi Operasional</h3>
        <ul class="desc" style="list-style: none; padding-left: 0; line-height: 2;">
            <li><strong>Nama Usaha:</strong> Jajan Japanese Desu</li>
            <li><strong>Lokasi:</strong> Kota Palembang, Sumatera Selatan</li>
            <li><strong>Sistem Penjualan:</strong> Offline & Online</li>
            <li><strong>Visi:</strong> Menghadirkan kuliner Jepang premium yang terjangkau bagi semua kalangan.</li>
        </ul>
    </div>
</section>

<footer>
    <p>&copy; 2026 Jajan Japanese Desu</p>
</footer>

<script>
// SINKRONISASI LOGIKA DARK MODE DENGAN INDEX & MENU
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

// Cek status saat halaman dimuat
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