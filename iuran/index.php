<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login.php");
    exit;
}
require_once("../koneksi.php");

// Proses simpan data iuran jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tanggal'], $_POST['nis'], $_POST['nominal'])) {
    $tanggal = $_POST['tanggal'];
    $nis = $_POST['nis'];
    $nominal = $_POST['nominal'];
    $query = "INSERT INTO iuran (tanggal, nis, nominal) VALUES ('$tanggal', '$nis', '$nominal')";
    if (mysqli_query($koneksi, $query)) {
        // Kurangi hutang_kas siswa
        mysqli_query($koneksi, "UPDATE siswa SET hutang_kas = GREATEST(0, hutang_kas - $nominal) WHERE nis = '$nis'");
        header("Location: index.php");
        exit;
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}

// Query gabung tabel iuran dan siswa untuk data lengkap
$result = mysqli_query($koneksi, "SELECT iuran.*, siswa.nama, siswa.kelas FROM iuran JOIN siswa ON iuran.nis = siswa.nis ORDER BY iuran.tanggal DESC");
// Ambil data siswa untuk dropdown
$siswa_result = mysqli_query($koneksi, "SELECT nis, nama, kelas FROM siswa ORDER BY nama ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pemasukan - KasKita</title>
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
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand">KasKita</div>
        <nav class="sidebar-menu">
            <a href="../dashboard.php">Dashboard</a>
            <a href="../siswa/index.php">Data Siswa</a>
            <a href="index.php" class="active">Data Pemasukan</a>
            <a href="../pengeluaran/index.php">Data Pengeluaran</a>
            <a href="../laporan/index.php">Laporan Kas</a>
            <a href="../login/logout.php" class="btn btn-danger" style="margin-top:32px;">Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <header class="header">
            <h1>Data Pemasukan</h1>
        </header>
        <div style="text-align: center; margin-bottom: 24px;">
            <button id="showFormIuran" class="btn btn-primary" type="button">Tambah Pemasukan</button>
        </div>
        <div id="formTambahIuran" style="display: none; margin-bottom: 32px; justify-content: center;">
            <div class="card-container" style="max-width: 400px; width: 100%;">
                <h2 style="color: #2563eb; font-weight: 700; text-align: center; margin-bottom: 24px;">Tambah Pemasukan</h2>
                <form method="POST">
                    <div style="margin-bottom: 16px;">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label>Siswa</label>
                        <select name="nis" class="form-control" required>
                            <option value="">Pilih Siswa</option>
                            <?php while($row = mysqli_fetch_assoc($siswa_result)): ?>
                            <option value="<?= $row['nis'] ?>"><?= htmlspecialchars($row['nama']) ?> (<?= $row['nis'] ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label>Nominal</label>
                        <input type="number" name="nominal" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="margin-top: 12px;">Simpan Data</button>
                </form>
            </div>
        </div>
        <div class="card-container" style="max-width: 900px; margin: 32px auto 0 auto;">
            <table class="info-table" style="min-width: 700px;">
                <thead>
                    <tr>
                        <th style="padding: 12px 8px; background: #f1f5fb; border-bottom: 2px solid #e5e7eb; text-align: center;">No</th>
                        <th style="padding: 12px 8px; background: #f1f5fb; border-bottom: 2px solid #e5e7eb; text-align: center;">Tanggal</th>
                        <th style="padding: 12px 8px; background: #f1f5fb; border-bottom: 2px solid #e5e7eb; text-align: center;">NIS</th>
                        <th style="padding: 12px 8px; background: #f1f5fb; border-bottom: 2px solid #e5e7eb; text-align: center;">Nama</th>
                        <th style="padding: 12px 8px; background: #f1f5fb; border-bottom: 2px solid #e5e7eb; text-align: center;">Kelas</th>
                        <th style="padding: 12px 8px; background: #f1f5fb; border-bottom: 2px solid #e5e7eb; text-align: center;">Nominal</th>
                        <th style="padding: 12px 8px; background: #f1f5fb; border-bottom: 2px solid #e5e7eb; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) === 0): ?>
                        <tr>
                            <td colspan="7" style="text-align:center; color:#888; font-size:1.1em; padding: 48px 0 48px 0; border-bottom: 1px solid #e5e7eb;" align="center">
                                <div style="display: flex; justify-content: center; align-items: center; height: 100%; width: 100%;">Belum ada data pemasukan.</div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                            <td><?= htmlspecialchars($row['nis']) ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['kelas']) ?></td>
                            <td>Rp <?= number_format($row['nominal'],0,',','.') ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="edit.php?id=<?= $row['id_iuran'] ?>" class="btn btn-primary">Edit</a>
                                    <a href="hapus.php?id=<?= $row['id_iuran'] ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $('#showFormIuran').on('click', function() {
        $('#formTambahIuran').slideToggle(400);
    });
    </script>
</body>
</html>
