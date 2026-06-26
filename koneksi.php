<?php
$conn = mysqli_connect("localhost", "root", "", "db_camping");
if (!$conn) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
session_start();
?>
