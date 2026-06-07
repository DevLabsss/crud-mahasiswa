<?php
// ============================================
// generate_password.php
// Jalankan SEKALI di browser: http://localhost/crud-mahasiswa/generate_password.php
// Setelah dapat hash, update ke tabel users lalu HAPUS file ini
// ============================================

$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h2>Password Hash Generator</h2>";
echo "<p>Password: <strong>" . $password . "</strong></p>";
echo "<p>Hash: <code>" . $hash . "</code></p>";
echo "<hr>";
echo "<p>Jalankan SQL berikut di phpMyAdmin untuk update password admin:</p>";
echo "<pre>UPDATE users SET password = '" . $hash . "' WHERE username = 'admin';</pre>";
echo "<p style='color:red'><strong>PENTING: Hapus file ini setelah selesai!</strong></p>";
?>
