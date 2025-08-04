<?php
session_start();
require_once('../koneksi.php');
$error = '';
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $login_as = $_POST['login_as'] ?? 'admin';
    if ($login_as === 'admin') {
        $admin_result = mysqli_query($conn, "SELECT * FROM admin WHERE username = '$username'");
        if ($admin_result && mysqli_num_rows($admin_result) === 1) {
            $admin = mysqli_fetch_assoc($admin_result);
            if (password_verify($password, $admin['password'])) {
                $_SESSION['login'] = true;
                $_SESSION['role'] = 'admin';
                $_SESSION['username'] = $username;
                header("Location: ../dashboard.php");
                exit;
            } else {
                $error = "Password tidak cocok";
            }
        } else {
            $error = "Username admin tidak ditemukan";
        }
    } else {
        $siswa_result = mysqli_query($conn, "SELECT * FROM siswa WHERE nis = '$username'");
        if ($siswa_result && mysqli_num_rows($siswa_result) === 1) {
            $siswa = mysqli_fetch_assoc($siswa_result);
            if ($password === $username) {
                $_SESSION['login'] = true;
                $_SESSION['role'] = 'user';
                $_SESSION['nis'] = $username;
                $_SESSION['nama'] = $siswa['nama'];
                header("Location: ../user/dashboard.php");
                exit;
            } else {
                $error = "Password siswa tidak cocok";
            }
        } else {
            $error = "NIS tidak ditemukan";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KasKita</title>
    <link rel="stylesheet" href="../css/main.css">
</head>
<body>
    <div class="centered-container">
        <div class="login-card">
            <h1 class="brand">KasKita</h1>
            <h2 class="login-title">Login</h2>
            <?php if($error): ?>
            <div class="alert alert-error">
                <?= $error ?>
            </div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Login Sebagai</label>
                    <div class="radio-group">
                        <label><input type="radio" name="login_as" value="admin" checked> Admin</label>
                        <label><input type="radio" name="login_as" value="siswa"> Siswa</label>
                    </div>
                </div>
                <div class="form-group">
                    <label for="username">Username / NIS</label>
                    <input type="text" id="username" name="username" required placeholder="Masukkan username atau NIS">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Masukkan password">
                </div>
                <button type="submit" name="login" class="btn btn-primary full-width">Masuk</button>
            </form>
        </div>
    </div>
</body>
</html> 