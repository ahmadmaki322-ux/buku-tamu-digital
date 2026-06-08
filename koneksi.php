<?php
// 1. Konfigurasi Parameter Database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_bukutamu";

// 2. Membuka Koneksi ke Server MySQL
$koneksi = mysqli_connect($host, $user, $pass, $db);

// 3. Validasi/Pengecekan Status Koneksi
if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>