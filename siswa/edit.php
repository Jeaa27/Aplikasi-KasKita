<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login.php");
    exit;
}
require_once("../koneksi.php");
if (!isset($_GET['nis'])) {
    echo "NIS tidak ditemukan.";
    exit;
}
$nis = $_GET['nis'];
$siswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM siswa WHERE nis = '$nis'"));
if (!$siswa) {
    echo "Data siswa tidak ditemukan.";
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $jk = $_POST['jenis_kelamin'];
    $hutang = $_POST['hutang_kas'];
    $update = mysqli_query($conn, "UPDATE siswa SET nama='$nama', kelas='$kelas', jenis_kelamin='$jk', hutang_kas=$hutang WHERE nis='$nis'");
    if ($update) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal menyimpan perubahan.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Siswa - KasKita</title>
    <link rel="stylesheet" href="../css/main.css">
    <style>
        .edit-header {
            text-align: center;
            color: #2563eb;
            font-weight: 700;
            font-size: 2em;
            margin-bottom: 18px;
            margin-top: 0;
        }
        .edit-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            padding: 32px 32px 24px 32px;
            max-width: 440px;
            width: 100%;
            margin: 0 auto;
        }
        .edit-back {
            margin-bottom: 18px;
            display: flex;
            justify-content: flex-start;
        }
        .edit-back .btn {
            min-width: 110px;
            font-size: 1em;
            padding: 10px 0;
        }
        .edit-form label {
            font-weight: 600;
            color: #222;
            margin-bottom: 6px;
            display: block;
            font-size: 1.08em;
        }
        .edit-form .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            font-size: 1em;
            background: #f9fafb;
            margin-top: 4px;
            margin-bottom: 18px;
        }
        .edit-form button[type="submit"] {
            width: 100%;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 14px 0;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 8px;
        }
        .edit-form button[type="submit"]:hover {
            background: #1741a6;
        }
        .alert-error {
            margin-bottom: 18px;
        }
    </style>
</head>
<body style="background: #f6f8fa;">
    <div class="centered-container">
        <div class="edit-card">
            <div class="edit-back">
                <a href="index.php" class="btn">Kembali</a>
            </div>
            <h2 class="edit-header">Edit Data Siswa</h2>
            <?php if($error): ?>
            <div class="alert alert-error">
                <?= $error ?>
            </div>
            <?php endif; ?>
            <form method="POST" class="edit-form">
                <label for="nis">NIS</label>
                <input type="text" id="nis" name="nis" class="form-control" value="<?= htmlspecialchars($siswa['nis']) ?>" readonly>
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" class="form-control" value="<?= htmlspecialchars($siswa['nama']) ?>" required>
                <label for="kelas">Kelas</label>
                <input type="text" id="kelas" name="kelas" class="form-control" value="<?= htmlspecialchars($siswa['kelas']) ?>" required>
                <label for="jenis_kelamin">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
                    <option value="L" <?= $siswa['jenis_kelamin'] == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="P" <?= $siswa['jenis_kelamin'] == 'P' ? 'selected' : '' ?>>Perempuan</option>
                </select>
                <label for="hutang_kas">Hutang Kas</label>
                <input type="number" id="hutang_kas" name="hutang_kas" class="form-control" value="<?= htmlspecialchars($siswa['hutang_kas']) ?>" required>
                <button type="submit">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</body>
</html>
