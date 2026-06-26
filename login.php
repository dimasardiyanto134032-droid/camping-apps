<?php
include 'koneksi.php';

// Jika sudah login, langsung lempar ke halaman utama
if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['masuk'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        // Cek password hash
        if (password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['user'] = $row['username'];
            header("Location: index.php");
            exit;
        }
    }
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Outdoor Logistik</title>
    <!-- Memanggil file CSS Bootstrap lokal yang offline dan estetik -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* CSS tambahan khusus halaman login agar posisi kartu tepat di tengah layar */
        .login-container {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body class="bg-light">

<div class="container login-container">
    <div class="card shadow border-0" style="width: 24rem; max-width: 100%;">
        <div class="card-header text-center py-3">
            <h4 class="mb-0 fw-bold">⛺ Outdoor Gear</h4>
            <small class="text-white-50">Sistem Manajemen Logistik</small>
        </div>
        <div class="card-body p-4">
            
            <?php if (isset($error)) : ?>
                <div class="alert alert-danger text-center py-2 mb-3" style="border-radius: 8px;" role="alert">
                    Username atau password salah!
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autocomplete="off">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <button type="submit" name="masuk" class="btn btn-success w-100 py-2 mt-2">Masuk ke Sistem</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
