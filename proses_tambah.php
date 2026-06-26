<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $kode_alat   = $_POST['kode_alat'];
    $nama_alat   = $_POST['nama_alat'];
    $merk        = $_POST['merk'];
    $kapasitas   = $_POST['kapasitas'];
    $kondisi     = $_POST['kondisi'];
    $tgl_cuci    = $_POST['tgl_cuci'];

    // Proses Upload Gambar
    $foto_nama   = $_FILES['foto']['name'];
    $foto_tmp    = $_FILES['foto']['tmp_name'];
    
    // Beri nama acak unik pada file gambar agar tidak tabrakan
    $foto_baru   = time() . '_' . $foto_nama;
    $target_path = "uploads/" . $foto_baru;

    if (move_uploaded_file($foto_tmp, $target_path)) {
        // Masukkan data ke database
        $query = "INSERT INTO alat_camping (kode_alat, nama_alat, merk, kapasitas, kondisi, tgl_cuci, foto) 
                  VALUES ('$kode_alat', '$nama_alat', '$merk', '$kapasitas', '$kondisi', '$tgl_cuci', '$foto_baru')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Aset alat camping berhasil disimpan!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan ke database!'); window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('Gagal mengunggah foto!'); window.location='index.php';</script>";
    }
}
?>
