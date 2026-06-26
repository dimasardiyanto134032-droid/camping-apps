<?php 
include 'koneksi.php'; 
$query = mysqli_query($conn, "SELECT * FROM alat_camping");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris Alat Camping</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body onload="window.print()">
<div class="container mt-4">
    <div class="text-center mb-4">
        <h2 class="fw-bold">LAPORAN DATA INVENTARIS ALAT CAMPING</h2>
        <hr style="border: 2px solid #000;">
    </div>
    <table class="table table-bordered align-middle">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th><th>Kode Alat</th><th>Nama Alat</th><th>Merk</th><th>Kapasitas</th><th>Kondisi</th><th>Tanggal Cek/Cuci</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while($row = mysqli_fetch_assoc($query)) : ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td class="fw-bold text-center"><?= $row['kode_alat']; ?></td>
                <td><?= $row['nama_alat']; ?></td>
                <td><?= $row['merk']; ?></td>
                <td class="text-center"><?= $row['kapasitas']; ?></td>
                <td class="text-center"><?= $row['kondisi']; ?></td>
                <td class="text-center"><?= date('d-m-Y', strtotime($row['tgl_cuci'])); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
