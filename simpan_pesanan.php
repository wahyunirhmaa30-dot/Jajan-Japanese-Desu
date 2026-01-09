<?php
session_start();
include 'koneksi.php';

$no_pesanan = $_POST['no_pesanan'];
$nama = $_POST['nama'];
$wa = $_POST['wa'];
$catatan = $_POST['catatan'];
$total = 0;

foreach($_SESSION['cart'] as $item){
    $total += $item['harga'] * $item['qty'];
}

/* SIMPAN PESANAN */
mysqli_query($koneksi, "
INSERT INTO pesanan 
(no_pesanan,nama,whatsapp,catatan,total,tanggal)
VALUES
('$no_pesanan','$nama','$wa','$catatan','$total',NOW())
");

$pesanan_id = mysqli_insert_id($koneksi);

/* SIMPAN DETAIL */
foreach($_SESSION['cart'] as $item){
    $subtotal = $item['harga'] * $item['qty'];

    mysqli_query($koneksi, "
    INSERT INTO pesanan_detail 
    (pesanan_id,nama_produk,harga,qty,subtotal)
    VALUES
    ('$pesanan_id','{$item['nama']}','{$item['harga']}','{$item['qty']}','$subtotal')
    ");
}
