<?php
include 'koneksi.php';

// Proteksi halaman: jika belum login, tendang balik ke login.php
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Ambil data alat camping dari database
$query = mysqli_query($conn, "SELECT * FROM alat_camping");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Outdoor Logistik</title>
    <!-- Memanggil file CSS Bootstrap lokal yang offline -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar Atas -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">⛺ Outdoor Logistik</a>
        <div class="ms-auto d-flex align-items-center">
            <span class="text-white me-3">Halo, <?= $_SESSION['user']; ?>!</span>
            <a class="btn btn-sm btn-danger" href="logout.php">Keluar</a>
        </div>
    </div>
</nav>

<div class="container bg-white p-4 rounded shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-bold text-success">📦 Inventaris Alat Camping</h4>
        <div>
            <!-- Tombol Tambah Pemicu Modal Pop-up secara Offline -->
            <a class="btn btn-success btn-sm px-3" href="#modalTambah">+ Tambah Alat</a>
            <!-- Tombol Cetak PDF -->
            <a href="cetak.php" target="_blank" class="btn btn-secondary btn-sm px-3">📄 Cetak PDF</a>
        </div>
    </div>

    <!-- TABEL UTAMA (7 Kolom Data Input Wajib) -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>Foto Alat</th>
                    <th>Kode</th>
                    <th>Nama Alat</th>
                    <th>Merk</th>
                    <th>Kapasitas</th>
                    <th>Kondisi</th>
                    <th>Tgl Cuci Terakhir</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($query) == 0) : ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data alat camping. Silakan klik "+ Tambah Alat"</td>
                    </tr>
                <?php else : ?>
                    <?php while($row = mysqli_fetch_assoc($query)) : ?>
                    <tr>
                        <td class="text-center">
                            <img src="uploads/<?= $row['foto']; ?>" width="65" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-center"><?= $row['kode_alat']; ?></td>
                        <td><?= $row['nama_alat']; ?></td>
                        <td><?= $row['merk']; ?></td>
                        <td class="text-center"><?= $row['kapasitas']; ?></td>
                        <td class="text-center">
                            <span class="badge bg-<?= $row['kondisi']=='Baik'?'success':($row['kondisi']=='Rusak Ringan'?'warning':'danger'); ?>">
                                <?= $row['kondisi']; ?>
                            </span>
                        </td>
                        <td class="text-center"><?= date('d-m-Y', strtotime($row['tgl_cuci'])); ?></td>
                        <td class="text-center">
                            <!-- TOMBOL UBAH & HAPUS (Memenuhi Syarat CRUD Lengkap) -->
                            <a href="ubah.php?id=<?= $row['id_alat']; ?>" class="btn btn-secondary btn-sm" style="background-color: #8a948a; color: white;">Ubah</a>
                            <a href="hapus.php?id=<?= $row['id_alat']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus alat ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- POP-UP MODAL FORM INPUT (7 Input Kolom Wajib) -->
<div class="modal" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold">⛺ Registrasi Alat Camping Baru</h5>
                <a href="#" class="text-white text-decoration-none fw-bold" style="font-size: 1.25rem;">✕</a>
            </div>
            <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">1. Kode Alat</label>
                        <input type="text" name="kode_alat" class="form-control" placeholder="Contoh: TND-01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">2. Nama Alat</label>
                        <input type="text" name="nama_alat" class="form-control" placeholder="Contoh: Tenda Dome Borneo" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">3. Merk</label>
                        <input type="text" name="merk" class="form-control" placeholder="Contoh: Eiger, Consina" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">4. Kapasitas / Ukuran</label>
                        <input type="text" name="kapasitas" class="form-control" placeholder="Contoh: 4 Orang / 60 Liter" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">5. Kondisi Alat</label>
                        <select name="kondisi" class="form-select">
                            <option value="Baik">Baik (Siap Pakai)</option>
                            <option value="Rusak Ringan">Rusak Ringan</option>
                            <option value="Rusak Berat">Rusak Berat</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">6. Tanggal Cuci Terakhir</label>
                        <input type="date" name="tgl_cuci" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">7. Upload Foto Alat (Wajib Gambar)</label>
                        <input type="file" name="foto" class="form-control" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="#" class="btn btn-secondary btn-sm">Batal</a>
                    <button type="submit" name="simpan" class="btn btn-success btn-sm px-3">Simpan Aset</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
