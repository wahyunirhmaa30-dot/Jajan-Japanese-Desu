<?php
session_start();
include 'koneksi.php';

/* ===============================
   NOMOR PESANAN OTOMATIS (1x SAJA)
================================ */
if (!isset($_SESSION['no_pesanan'])) {
    $_SESSION['no_pesanan'] = "JJD-" . date("Ymd-His");
}
$no_pesanan = $_SESSION['no_pesanan'];

/* ===============================
   HITUNG CART & TOTAL
================================ */
$jumlah_cart = 0;
$total = 0;
$items_wa = "";

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id => $item) {
        $qty = (int)$item['qty'];
        $harga = (int)$item['harga'];
        $jumlah_cart += $qty;
        $subtotal = $harga * $qty;
        $total += $subtotal;

        // Format pesan untuk WhatsApp
        $items_wa .= "- " . $item['nama'] . " (" . $qty . " x Rp " . number_format($harga, 0, ',', '.') . ")%0A";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Anda | Jajan Japanese Desu</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 10px 5%; background-color: #ff4757; color: white; }
        .nav-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; color: white; }
        .nav-logo img { height: 40px; width: auto; border-radius: 5px; }
        .nav-links { display: flex; align-items: center; gap: 15px; }
        .nav-links a { color: white !important; text-decoration: none; font-weight: 500; padding-bottom: 5px; border-bottom: 2px solid transparent; transition: 0.3s; }
        .nav-links a.active { border-bottom: 2px solid white !important; }

        /* PERBAIKAN DARK MODE PESANAN */
        body.dark-mode { background-color: #121212 !important; color: #f1f1f1 !important; }
        body.dark-mode .navbar { background-color: #1f1f1f !important; }
        
        /* Tabel Pesanan */
        table { width: 100%; border-collapse: separate; border-spacing: 0; margin-bottom: 20px; background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        th { background: #ff4757; color: white; padding: 18px; font-size: 14px; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid #f1f1f1; text-align: center; color: #333; }
        
        body.dark-mode table { background-color: #1f1f1f !important; color: #eee !important; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        body.dark-mode td { border-bottom: 1px solid #333; color: #eee; }

        /* Qty Button */
        .qty-control { display: flex; align-items: center; justify-content: center; gap: 10px; }
        .qty-btn { text-decoration: none; background: #f8f9fa; color: #333; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 8px; font-weight: bold; transition: 0.2s; }
        .qty-btn:hover { background: #ff4757; color: white; }
        body.dark-mode .qty-btn { background: #2c2c2c; color: white; }

        /* Struk Box */
        .struk-box { max-width: 400px; margin: 30px auto; padding: 25px; border-radius: 15px; background: #ffffff; color: #333; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border: 1px solid #eee; }
        body.dark-mode .struk-box { background: #ffffff !important; color: #333 !important; }

        /* Form Checkout */
        .form-checkout { max-width: 500px; margin: 20px auto; display: flex; flex-direction: column; gap: 12px; }
        .form-checkout input, .form-checkout textarea { padding: 12px; border-radius: 10px; border: 1px solid #ddd; font-family: inherit; transition: 0.3s; }
        body.dark-mode .form-checkout input, body.dark-mode .form-checkout textarea { background: #222; border-color: #444; color: white; }
        .btn-wa { background: #25d366; color: white; padding: 15px; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; font-size: 1rem; transition: 0.3s; }
        .btn-wa:hover { background: #1eb954; transform: translateY(-2px); }

        .content { padding: 40px 5%; max-width: 900px; margin: auto; }

        /* CSS KHUSUS PRINT */
        @media print {
            .navbar, .qty-control, th:last-child, td:last-child, .form-checkout, .no-print-struk, h2, h3 {
                display: none !important;
            }
            body { background: white !important; }
            .struk-box { box-shadow: none !important; border: none !important; margin: 0 auto !important; }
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
        <a href="kontak.php">Kontak</a>
        <a href="pesanan.php" class="active">🛒 Pesanan <?php if($jumlah_cart > 0){ ?><span>(<?= $jumlah_cart ?>)</span><?php } ?></a>
        <button id="darkToggle" style="background:none; border:none; cursor:pointer; font-size:1.2rem;">🌙</button>
    </div>
</nav>

<div class="content">
    <h2 style="text-align:center; color:#ff4757; margin-bottom: 30px;">🛒 Keranjang Belanja</h2>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($_SESSION['cart'])){ ?>
                <?php foreach($_SESSION['cart'] as $id => $item){ ?>
                <tr>
                    <td style="text-align:left; font-weight:bold;"><?= htmlspecialchars($item['nama']) ?></td>
                    <td>
                        <div class="qty-control">
                            <a href="ubah_qty.php?id=<?= $id ?>&aksi=kurang" class="qty-btn">−</a>
                            <span><?= $item['qty'] ?></span>
                            <a href="ubah_qty.php?id=<?= $id ?>&aksi=tambah" class="qty-btn">+</a>
                        </div>
                    </td>
                    <td style="font-weight:bold; color:#ff4757;">Rp <?= number_format($item['harga'] * $item['qty'], 0, ',', '.') ?></td>
                    <td><a href="hapus_cart.php?id=<?= $id ?>" style="color:#ff4757; text-decoration:none; font-size:20px;" onclick="return confirm('Hapus item?')">×</a></td>
                </tr>
                <?php } ?>
            <?php } else { ?>
                <tr><td colspan="4" style="padding:40px;">Wah, keranjangmu masih kosong nih! 🍡</td></tr>
            <?php } ?>
        </tbody>
    </table>

    <h3 style="text-align:right; margin-bottom: 40px;">Total Pembayaran: <span style="color:#ff4757;">Rp <?= number_format($total, 0, ',', '.') ?></span></h3>

    <?php if(!empty($_SESSION['cart'])){ ?>
    <div id="struk" class="struk-box">
        <h3 style="text-align:center; margin-bottom:5px;">🧾 JAJAN JAPANESE DESU</h3>
        <p style="text-align:center; font-size:12px; margin-bottom:15px;">Palembang, Sumatera Selatan</p>
        <div style="border-top:1px dashed #ccc; padding-top:10px;">
            <p style="font-size:13px;">No: <?= $no_pesanan ?></p>
            <p style="font-size:13px;">Waktu: <?= date("d/m/Y H:i") ?></p>
        </div>
        <div style="border-top:1px dashed #ccc; margin-top:10px; padding-top:10px;">
            <?php foreach($_SESSION['cart'] as $item){ ?>
                <div style="display:flex; justify-content:space-between; font-size:14px; margin-bottom:5px;">
                    <span><?= htmlspecialchars($item['nama']) ?> x<?= $item['qty'] ?></span>
                    <span><?= number_format($item['harga'] * $item['qty'], 0, ',', '.') ?></span>
                </div>
            <?php } ?>
        </div>
        <div style="border-top:1px dashed #ccc; margin-top:10px; padding-top:10px; font-weight:bold; display:flex; justify-content:space-between;">
            <span>TOTAL</span>
            <span>Rp <?= number_format($total, 0, ',', '.') ?></span>
        </div>
        <p style="text-align:center; font-size:12px; margin-top:20px;">Arigatou Gozaimasu! 💖</p>
        
        <div style="display:flex; gap:10px; margin-top:20px;" class="no-print-struk">
            <button onclick="downloadStruk()" style="flex:1; padding:10px; cursor:pointer; border-radius:8px; border:1px solid #ff4757; background:#fff; color:#ff4757; font-weight:bold;">📥 Download</button>
            <button onclick="window.print()" style="flex:1; padding:10px; cursor:pointer; border-radius:8px; border:none; background:#ff4757; color:#fff; font-weight:bold;">🖨️ Cetak</button>
        </div>
    </div>

    <div style="background:#fff5f6; padding:35px; border-radius:20px; margin-top:40px; box-shadow: 0 5px 15px rgba(255, 71, 87, 0.1);" class="product-card">
        <h3 style="text-align:center; color:#ff4757; margin-bottom:20px;">Konfirmasi Pesanan</h3>
        <form onsubmit="kirimWA(); return false;" class="form-checkout">
            <input type="text" id="nama" placeholder="Nama Lengkap Pemesan" required>
            <input type="text" id="wa" placeholder="Nomor WhatsApp (Aktif)" required>
            <textarea id="catatan" rows="3" placeholder="Catatan tambahan (contoh: Level pedas, tanpa bawang, dll)"></textarea>
            <input type="hidden" id="no_pesanan" value="<?= $no_pesanan ?>">
            <button type="submit" class="btn-wa">🚀 Kirim Pesanan ke WhatsApp</button>
        </form>
    </div>
    <?php } ?>
</div>

<script>
function downloadStruk() {
    const struk = document.getElementById("struk");
    const tombol = struk.querySelector(".no-print-struk");
    
    // Sembunyikan tombol aksi agar tidak ikut kefoto
    tombol.style.display = "none";

    html2canvas(struk, {
        backgroundColor: "#ffffff",
        scale: 2 
    }).then(canvas => {
        const link = document.createElement("a");
        link.download = "Struk-JJD-<?= $no_pesanan ?>.png";
        link.href = canvas.toDataURL("image/png");
        link.click();
        
        // Tampilkan kembali tombolnya
        tombol.style.display = "flex";
    });
}

function kirimWA(){
    let nama = document.getElementById("nama").value;
    let wa = document.getElementById("wa").value;
    let catatan = document.getElementById("catatan").value;
    let no_pesanan = document.getElementById("no_pesanan").value;

    fetch("simpan_pesanan.php", {
        method: "POST",
        headers: {"Content-Type":"application/x-www-form-urlencoded"},
        body: "no_pesanan="+no_pesanan+"&nama="+nama+"&wa="+wa+"&catatan="+catatan
    }).then(()=>{
        let pesan = 
            "🧾 *STRUK PESANAN - JAJAN JAPANESE DESU*%0A" +
            "------------------------------------------%0A" +
            "No: " + no_pesanan + "%0A" +
            "Nama: " + nama + "%0A" +
            "------------------------------------------%0A" +
            "🛒 *Daftar Pesanan:*%0A" + 
            "<?= $items_wa ?>" +
            "------------------------------------------%0A" +
            "💰 *Total: Rp <?= number_format($total, 0, ',', '.') ?>*%0A%0A" +
            "📝 *Catatan:* " + (catatan ? catatan : "-") + "%0A%0A" +
            "Mohon segera dikonfirmasi ya, Kak! 🙏✨";

        window.open("https://wa.me/6281271344593?text="+pesan, "_blank");
    });
}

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