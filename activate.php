<?php
include 'koneksi.php';

if (!isset($_GET['token'])) {
    die("Token tidak ditemukan!");
}

$token = $_GET['token'];

// Cek token di database
$stmt = $koneksi->prepare("SELECT id FROM users WHERE activation_token=? AND is_active=0");
$stmt->bind_param("s", $token);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 0) {
    die("Token tidak valid atau akun sudah aktif.");
}

// Update user menjadi aktif
$stmt = $koneksi->prepare("UPDATE users SET is_active=1, activation_token=NULL WHERE activation_token=?");
$stmt->bind_param("s", $token);
$stmt->execute();

echo "<h2>Akun Anda berhasil diaktifkan!</h2>";
echo "<a href='login.php'>Klik di sini untuk login</a>";
?>
