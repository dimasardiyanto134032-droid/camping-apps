<?php
include 'koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Ambil ID data yang mau diubah
$id = $_GET['id'];
$ambil_data = mysqli_query($conn, "SELECT * FROM alat_camping WHERE id_alat = '$id'");
$data = mysqli_fetch_assoc($ambil_data);

if (isset($_POST['ubah'])) {
    $kode_alat   = $_POST['kode_alat'];
    $nama_alat   = $_POST['nama_alat'];
    $merk        = $_POST['merk'];
    $kapasitas   = $_POST['kapasitas'];
    $kondisi     = $_POST['kondisi'];
    $tgl_cuci    = $_POST['tgl_cuci'];

    $foto_nama   = $_FILES['foto']['name'];
    $foto_tmp    = $_FILES['foto']['tmp_name'];

    // Jika user mengunggah foto baru
    if (!empty($foto_nama)) {
        $foto_baru = time() . '_' . $foto_nama;
        $target_path = "uploads/" . $foto_baru;

        if (move_uploaded_file($foto_tmp, $target_path)) {
            // Hapus foto lama biar hemat memori
            if (file_exists("uploads/" . $data['foto'])) {
                unlink("uploads/" . $data['foto']);
            }
            // Update dengan foto baru
            $query = "UPDATE alat_camping SET kode_alat='$kode_alat', nama_alat='$nama_alat', merk='$merk', kapasitas='$kapasitas', kondisi='$kondisi', tgl_cuci='$tgl_cuci', foto='$foto_baru' WHERE id_alat='$id'";
        }
    } else {
        // Jika tidak ganti foto, pakai foto lama
        $query = "UPDATE alat_camping SET kode_alat='$kode_alat', nama_alat='$nama_alat', merk='$merk', kapasitas='$kapasitas', kondisi='$kondisi', tgl_cuci='$tgl_cuci' WHERE id_alat='$id'";
    }

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data alat camping berhasil diubah!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal mengubah data!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Data Alat Camping</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0 fw-bold">📝 Form Ubah Data Alat Camping</h5>
        </div>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">1. Kode Alat</label>
                    <input type="text" name="kode_alat" class="form-control" value="<?= $data['kode_alat']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">2. Nama Alat</label>
                    <input type="text" name="nama_alat" class="form-control" value="<?= $data['nama_alat']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">3. Merk</label>
                    <input type="text" name="merk" class="form-control" value="<?= $data['merk']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">4. Kapasitas / Ukuran</label>
                    <input type="text" name="kapasitas" class="form-control" value="<?= $data['kapasitas']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">5. Kondisi Alat</label>
                    <select name="kondisi" class="form-select">
                        <option value="Baik" <?= $data['kondisi'] == 'Baik' ? 'selected' : ''; ?>>Baik (Siap Pakai)</option>
                        <option value="Rusak Ringan" <?= $data['kondisi'] == 'Rusak Ringan' ? 'selected' : ''; ?>>Rusak Ringan</option>
                        <option value="Rusak Berat" <?= $data['kondisi'] == 'Rusak Berat' ? 'selected' : ''; ?>>Rusak Berat</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">6. Tanggal Cuci Terakhir</label>
                    <input type="date" name="tgl_cuci" class="form-control" value="<?= $data['tgl_cuci']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">7. Foto Saat Ini</label><br>
                    <img src="uploads/<?= $data['foto']; ?>" width="100" class="img-thumbnail mb-2"><br>
                    <small class="text-muted">Pilih file baru jika ingin mengganti foto:</small>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                </div>
            </div>
            <div class="modal-footer p-3 bg-light">
                <a href="index.php" class="btn btn-secondary btn-sm me-2">Batal</a>
                <button type="submit" name="ubah" class="btn btn-success btn-sm px-3">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
