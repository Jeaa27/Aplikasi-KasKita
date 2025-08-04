<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login.php");
    exit;
}
require_once("../koneksi.php");

$error = '';
if (isset($_POST['submit'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $jk = $_POST['jenis_kelamin'];
    $hutang = $_POST['hutang_kas'];
    $cek = mysqli_query($conn, "SELECT nis FROM siswa WHERE nis='$nis'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "NIS sudah terdaftar!";
    } else {
        $query = "INSERT INTO siswa (nis, nama, kelas, jenis_kelamin, hutang_kas) VALUES ('$nis', '$nama', '$kelas', '$jk', '$hutang')";
        if (mysqli_query($conn, $query)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa - KasKita</title>
    <link rel="stylesheet" href="../css/main.css">
    <style>
        .form-card {
            max-width: 480px;
            margin: 40px auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
            padding: 36px 32px 28px 32px;
            display: flex;
            flex-direction: column;
            gap: 18px;
            align-items: center;
        }
        .form-card h2 {
            color: #2563eb;
            margin-bottom: 18px;
            text-align: center;
        }
        .form-group {
            width: 100%;
            margin-bottom: 16px;
        }
        .form-group label {
            font-weight: 500;
            color: #222;
            margin-bottom: 6px;
            display: block;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            font-size: 1em;
            background: #f9fafb;
            margin-top: 4px;
        }
        .form-group input:focus, .form-group select:focus {
            border-color: #2563eb;
            outline: none;
        }
        .btn-submit {
            width: 100%;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 7px;
            padding: 14px 0;
            font-size: 1.08em;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.2s;
        }
        .btn-submit:hover {
            background: #1d4ed8;
        }
        .alert-error {
            background: #ffeaea;
            color: #b91c1c;
            border: 1px solid #fca5a5;
            padding: 12px 16px;
            border-radius: 7px;
            margin-bottom: 14px;
            font-size: 0.98em;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand">KasKita</div>
        <nav class="sidebar-menu">
            <a href="../dashboard.php">Dashboard</a>
            <a href="index.php">Data Siswa</a>
            <a href="../iuran/index.php">Data Pemasukan</a>
            <a href="../pengeluaran/index.php">Data Pengeluaran</a>
            <a href="../laporan/index.php">Laporan Kas</a>
            <a href="../login/logout.php" class="btn btn-danger" style="margin-top:32px;">Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <header class="header">
            <h1>Tambah Siswa</h1>
        </header>
        <div class="form-card">
            <h2>Form Tambah Siswa</h2>
            <?php if($error): ?>
            <div class="alert-error">
                <?= $error ?>
            </div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label for="nis">NIS</label>
                    <input type="text" id="nis" name="nis" required maxlength="20">
                </div>
                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" required maxlength="100">
                </div>
                <div class="form-group">
                    <label for="kelas">Kelas</label>
                    <input type="text" id="kelas" name="kelas" required maxlength="50">
                </div>
                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="hutang_kas">Hutang Kas</label>
                    <input type="number" id="hutang_kas" name="hutang_kas" required min="0" value="0">
                </div>
                <button type="submit" name="submit" class="btn-submit">Simpan Data</button>
            </form>
        </div>
    </div>
</body>
</html>
