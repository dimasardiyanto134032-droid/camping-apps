<?php
// 1. Hubungkan ke MySQL bawaan XAMPP
$koneksi = mysqli_connect("localhost", "root", "");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// 2. Perintah untuk membuat database
$sql_db = "CREATE DATABASE IF NOT EXISTS db_camping";
if (mysqli_query($koneksi, $sql_db)) {
    echo "✅ Database 'db_camping' berhasil dibuat!<br>";
} else {
    die("❌ Gagal membuat database: " . mysqli_error($koneksi));
}

// 3. Masuk ke database yang baru dibuat
mysqli_select_db($koneksi, "db_camping");

// 4. Perintah untuk membuat tabel users (untuk login)
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
)";
mysqli_query($koneksi, $sql_users);

// 5. Perintah untuk membuat tabel alat_camping (7 kolom wajib + id)
$sql_alat = "CREATE TABLE IF NOT EXISTS alat_camping (
    id_alat INT AUTO_INCREMENT PRIMARY KEY,
    kode_alat VARCHAR(20) NOT NULL,
    nama_alat VARCHAR(100) NOT NULL,
    merk VARCHAR(50) NOT NULL,
    kapasitas VARCHAR(30) NOT NULL,
    kondisi ENUM('Baik', 'Rusak Ringan', 'Rusak Berat') NOT NULL,
    tgl_cuci DATE NOT NULL,
    foto VARCHAR(255) NOT NULL
)";
mysqli_query($koneksi, $sql_alat);

// 6. Isi akun admin bawaan jika belum ada (Username: admin | Password: password123)
$cek_user = mysqli_query($koneksi, "SELECT * FROM users WHERE username='admin'");
if (mysqli_num_rows($cek_user) == 0) {
    $pass_hash = password_hash("password123", PASSWORD_DEFAULT);
    mysqli_query($koneksi, "INSERT INTO users (username, password) VALUES ('admin', '$pass_hash')");
}

echo "✅ Tabel 'users' dan 'alat_camping' berhasil dibuat otomatis!<br>";
echo "👉 Silakan hapus file ini jika sudah selesai.";
?>
