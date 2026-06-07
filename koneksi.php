<?php
// ============================================
// koneksi.php - Konfigurasi Koneksi Database
// ============================================
$host = "localhost";
$user = "root";       // Default XAMPP
$pass = "";           // Default XAMPP (kosong)
$db   = "db_mahasiswa";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die(json_encode([
        'status'  => 'error',
        'message' => 'Koneksi database gagal: ' . mysqli_connect_error()
    ]));
}

mysqli_set_charset($conn, 'utf8mb4');
?>
