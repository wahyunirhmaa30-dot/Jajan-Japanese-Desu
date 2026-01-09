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
   AMBIL DATA PRODUK BERDASARKAN KATEGORI
================================ */
$data = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY kategori ASC, nama_produk ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Menu | Jajan Japanese Desu</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 10px 5%; background-color: #ff4757; color: white; }
        .nav-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; color: white; }
        .nav-logo img { height: 40px; width: auto; border-radius: 5px; }
        .nav-links { display: flex; align-items: center; gap: 15px; }
        .nav-links a { color: white !important; text-decoration: none; font-weight: 500; padding-bottom: 5px; border-bottom: 2px solid transparent; transition: 0.3s; }
        .nav-links a.active { border-bottom: 2px solid white !important; }

        body.dark-mode { background-color: #121212 !important; color: #ffffff !important; }
        body.dark-mode .product-card, body.dark-mode .navbar { background-color: #1f1f1f !important; color: #ffffff !important; }
        body.dark-mode .menu-title { background-color: #1a1a1a !important; }
        
        /* TITLE BESAR MENU */
        .menu-title { text-align: center; padding: 40px 0; background: #fff5f6; transition: 0.3s; }
        .menu-title h1 { color: #ff4757; margin: 0; }

        /* Filter Kategori */
        .category-filter { display: flex; justify-content: center; gap: 10px; margin: 25px 0; flex-wrap: wrap; }
        .filter-btn-kategori { padding: 10px 20px; border: 2px solid #ff4757; background: white; color: #ff4757; border-radius: 25px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        .filter-btn-kategori.active, .filter-btn-kategori:hover { background: #ff4757; color: white; }

        .catalog { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 25px; padding: 20px 5%; }
        .category-header { width: 100%; grid-column: 1 / -1; margin-top: 40px; border-bottom: 3px solid #ff4757; color: #ff4757; padding-bottom: 5px; }
        
        .product-card { background: white; border-radius: 15px; padding: 15px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: 0.3s; color: #333; }
        .product-card img { width: 100%; height: 200px; object-fit: cover; border-radius: 10px; margin-bottom: 15px; }
        .price { font-weight: bold; color: #ff4757; font-size: 1.2rem; margin: 10px 0; }
        
        .add-btn { width: 100%; background: #ff4757; color: white; border: none; padding: 10px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .add-btn:hover { background: #e8414e; }

        .notif-sukses { color: #28a745; font-size: 0.8rem; font-weight: bold; margin-top: 8px; display: none; }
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
        <a href="tentang.php">Tentang</a>
        <a href="menu.php" class="active">Menu</a>
        <a href="kontak.php">Kontak</a>
        <a href="pesanan.php" class="cart-link">
            🛒 Pesanan <span id="cart-count"><?php if($jumlah_cart > 0){ echo "($jumlah_cart)"; } ?></span>
        </a>
        <button id="darkToggle" style="background:none; border:none; cursor:pointer; font-size:1.2rem;">🌙</button>
    </div>
</nav>

<div class="menu-title">
    <h1>Menu Jajan Japanese Desu 🍱</h1>
    <p>Premium Taste, Street Food Price!</p>
</div>

<div class="category-filter">
    <button class="filter-btn-kategori active" onclick="filterMenu('all')">Semua Menu</button>
    <button class="filter-btn-kategori" onclick="filterMenu('Ramen')">🍜 Ramen</button>
    <button class="filter-btn-kategori" onclick="filterMenu('Rice Bowl')">🍚 Rice Bowl</button>
    <button class="filter-btn-kategori" onclick="filterMenu('Sushi')">🍣 Sushi</button>
    <button class="filter-btn-kategori" onclick="filterMenu('Salmon')">🐟 Salmon</button>
    <button class="filter-btn-kategori" onclick="filterMenu('Minuman')">🍹 Minuman</button>
</div>

<div class="catalog">
    <?php 
    $last_category = "";
    while($p = mysqli_fetch_assoc($data)){ 
        if($last_category != $p['kategori']){
            $last_category = $p['kategori'];
            echo "<h2 class='category-header' data-catname='{$last_category}'>{$last_category}</h2>";
        }
    ?>
        <div class="product-card" data-category="<?= $p['kategori'] ?>">
            <img src="images/<?= htmlspecialchars($p['gambar']) ?>" alt="<?= htmlspecialchars($p['nama_produk']) ?>">
            <h3><?= htmlspecialchars($p['nama_produk']) ?></h3>
            <p class="price">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
            
            <button class="add-btn" onclick="tambahKeKeranjang(<?= $p['id'] ?>)">
                + Tambah ke Pesanan
            </button>
            <div id="notif-<?= $p['id'] ?>" class="notif-sukses">✅ Berhasil menambah pesanan!</div>
        </div>
    <?php } ?>
</div>

<script>
// FUNGSI FILTER MENU
function filterMenu(cat) {
    const cards = document.querySelectorAll('.product-card');
    const headers = document.querySelectorAll('.category-header');
    const btns = document.querySelectorAll('.filter-btn-kategori');

    btns.forEach(b => b.classList.remove('active'));
    event.currentTarget.classList.add('active');

    cards.forEach(card => {
        if (cat === 'all' || card.getAttribute('data-category') === cat) {
            card.style.display = "block";
        } else {
            card.style.display = "none";
        }
    });

    headers.forEach(head => {
        if (cat === 'all' || head.getAttribute('data-catname') === cat) {
            head.style.display = "block";
        } else {
            head.style.display = "none";
        }
    });
}

// TAMBAH KE KERANJANG (AJAX)
function tambahKeKeranjang(id) {
    fetch('tambah_cart.php?id=' + id)
    .then(response => response.text())
    .then(data => {
        document.getElementById('cart-count').innerText = "(" + data + ")";
        const notif = document.getElementById('notif-' + id);
        notif.style.display = "block";
        setTimeout(() => { notif.style.display = "none"; }, 2000);
    });
}

// DARK MODE
const toggle = document.getElementById("darkToggle");
const body = document.body;
function updateDarkModeUI(isDark) {
    if (isDark) { body.classList.add("dark-mode"); toggle.textContent = "☀️"; } 
    else { body.classList.remove("dark-mode"); toggle.textContent = "🌙"; }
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