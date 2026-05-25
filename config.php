<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "perpustakaan_db";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Fungsi untuk mencegah SQL Injection
function bersihkan($data) {
    global $koneksi;
    return mysqli_real_escape_string($koneksi, $data);
}
?>