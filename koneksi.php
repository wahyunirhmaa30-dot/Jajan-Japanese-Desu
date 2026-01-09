<?php
// Konfigurasi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "jajan_japanese_desu";

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Optional: set charset agar aman dari error karakter
mysqli_set_charset($koneksi, "utf8");
?>
