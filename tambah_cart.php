<?php
session_start();
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data produk
    $q = mysqli_query($koneksi, "SELECT * FROM produk WHERE id='$id'");
    $p = mysqli_fetch_assoc($q);

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['qty'] += 1;
    } else {
        $_SESSION['cart'][$id] = [
            'nama' => $p['nama_produk'],
            'harga' => $p['harga'],
            'qty' => 1,
            'gambar' => $p['gambar']
        ];
    }

    // Hitung total QTY seluruh keranjang untuk dikirim ke Navbar
    $total_qty = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total_qty += (int)$item['qty'];
    }

    // Mengembalikan angka total ke AJAX
    echo $total_qty;
}
?>