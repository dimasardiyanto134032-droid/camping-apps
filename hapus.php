<?php
include 'koneksi.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $ambil_data = mysqli_query($conn, "SELECT foto FROM alat_camping WHERE id_alat = '$id'");
    $data = mysqli_fetch_assoc($ambil_data);
    if (file_exists("uploads/" . $data['foto'])) {
        unlink("uploads/" . $data['foto']);
    }
    $query = mysqli_query($conn, "DELETE FROM alat_camping WHERE id_alat = '$id'");
    if ($query) {
        echo "<script>alert('Data alat camping berhasil dihapus!'); window.location='index.php';</script>";
    }
}
?>
