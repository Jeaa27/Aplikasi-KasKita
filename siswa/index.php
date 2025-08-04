<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login.php");
    exit;
}
require_once("../koneksi.php");
$result = mysqli_query($conn, "SELECT * FROM siswa ORDER BY nama ASC");

// Proses tambah siswa jika form disubmit
$error = '';
if (isset($_POST['submit_tambah'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $jk = $_POST['jenis_kelamin'];
    $hutang = $_POST['hutang_kmasihas'];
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
    <title>Data Siswa - KasKita</title>
    <link rel="stylesheet" href="../css/main.css">
    <style>
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 220px;
            height: 100vh;
            background: #2563eb;
            color: #fff;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            padding: 32px 0 0 0;
            z-index: 100;
        }
        .sidebar .brand {
            font-family: 'Playfair Display', serif;
            font-size: 2em;
            color: #fff;
            margin: 0 0 32px 32px;
            font-weight: bold;
        }
        .sidebar-menu {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-left: 16px;
        }
        .sidebar-menu a {
            color: #fff;
            background: none;
            padding: 12px 24px;
            border-radius: 8px 0 0 8px;
            font-size: 1.1em;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s, color 0.2s;
        }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: #1d4ed8;
            color: #fff;
        }
        .main-content {
            margin-left: 240px;
            padding: 32px 24px;
        }
        @media (max-width: 800px) {
            .sidebar { width: 100px; }
            .sidebar .brand { font-size: 1.2em; margin-left: 12px; }
            .sidebar-menu a { font-size: 0.95em; padding: 10px 10px; }
            .main-content { margin-left: 110px; padding: 18px 6px; }
        }
        .info-card .top-action {
            width: 100%;
            display: flex;
            justify-content: flex-end;
            margin-bottom: 18px;
        }
        .top-action-center {
            width: 100%;
            display: flex;
            justify-content: center;
            margin-bottom: 18px;
        }
        .form-slide {
            max-width: 480px;
            margin: 0 auto 24px auto;
            overflow: hidden;
            max-height: 0;
            opacity: 0;
            transition: max-height 0.8s cubic-bezier(.4,2,.6,1), opacity 0.5s;
        }
        .form-slide.active {
            max-height: 900px;
            opacity: 1;
            transition: max-height 0.8s cubic-bezier(.4,2,.6,1), opacity 0.5s;
        }
        .form-card {
            background: none;
            box-shadow: none;
            border-radius: 0;
            padding: 36px 32px 28px 32px;
            max-width: 420px;
            width: 100%;
            margin: 0 auto;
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
        .tabel-data-siswa {
            margin-left: auto;
            margin-right: auto;
        }
        .tabel-data-siswa th, .tabel-data-siswa td {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand">KasKita</div>
        <nav class="sidebar-menu">
            <a href="../dashboard.php">Dashboard</a>
            <a href="index.php" class="active">Data Siswa</a>
            <a href="../iuran/index.php">Data Pemasukan</a>
            <a href="../pengeluaran/index.php">Data Pengeluaran</a>
            <a href="../laporan/index.php">Laporan Kas</a>
            <a href="../login/logout.php" class="btn btn-danger" style="margin-top:32px;">Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <header class="header">
            <h1>Data Siswa</h1>
        </header>
        <div class="top-action-center">
            <button id="showFormBtn" class="btn btn-primary">Tambah Siswa</button>
        </div>
        <div id="formSlide" class="form-slide<?php if($error) echo ' active'; ?>">
            <div class="form-card">
                <h2>Tambah Siswa</h2>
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
                    <button type="submit" name="submit_tambah" class="btn-submit">Simpan Data</button>
                </form>
            </div>
        </div>
        <section class="info-card">
            <table class="info-table tabel-data-siswa">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Jenis Kelamin</th>
                        <th>Hutang Kas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nis']) ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['kelas']) ?></td>
                        <td><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
                        <td>Rp <?= number_format($row['hutang_kas'],0,',','.') ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="edit.php?nis=<?= $row['nis'] ?>" class="btn btn-primary">Edit</a>
                                <a href="hapus.php?nis=<?= $row['nis'] ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    document.getElementById('showFormBtn').onclick = function() {
        var form = document.getElementById('formSlide');
        form.classList.toggle('active');
        if(form.classList.contains('active')) {
            form.scrollIntoView({behavior: 'smooth', block: 'start'});
        }
    };
    </script>
</body>
</html>
