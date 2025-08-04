<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login.php");
    exit;
}
require_once("../koneksi.php");

// Proses simpan data pengeluaran jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tanggal'], $_POST['keterangan'], $_POST['nominal'])) {
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $nominal = str_replace('.', '', $_POST['nominal']);
    $nominal = (int) $nominal;

    // Hitung saldo kas real time dari database
    $total_iuran = (int) (mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(nominal) as total FROM iuran"))['total'] ?? 0);
    $total_pengeluaran = (int) (mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(nominal) as total FROM pengeluaran"))['total'] ?? 0);
    $saldo_kas = $total_iuran - $total_pengeluaran;

    if ($nominal > $saldo_kas) {
        $error = "Saldo kas tidak cukup! Sisa saldo kas: Rp " . number_format(max(0, $saldo_kas), 0, ',', '.');
    } else {
        $query = "INSERT INTO pengeluaran (tanggal, keterangan, nominal) VALUES ('$tanggal', '$keterangan', '$nominal')";
        if (mysqli_query($koneksi, $query)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Error: " . mysqli_error($koneksi);
        }
    }
}

// Ambil data pengeluaran
$result = mysqli_query($koneksi, "SELECT * FROM pengeluaran ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengeluaran - KasKita</title>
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
            <a href="../iuran/index.php">Data Pemasukan</a>
            <a href="index.php" class="active">Data Pengeluaran</a>
            <a href="../laporan/index.php">Laporan Kas</a>
            <a href="../login/logout.php" class="btn btn-danger" style="margin-top:32px;">Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <header class="header">
            <h1>Data Pengeluaran</h1>
        </header>
        <section class="info-card">
            <?php if(isset($error) && $error): ?>
                <div class="alert alert-error" style="margin-bottom:18px;">
                    <?= $error ?>
                </div>
            <?php endif; ?>
            <div style="display:flex; justify-content:center; margin-bottom: 24px;">
                <button id="showFormPengeluaran" class="btn btn-primary" type="button">Tambah Pengeluaran</button>
            </div>
            <div id="formTambahPengeluaran" style="display: none; margin-bottom: 32px; justify-content: center;">
                <div class="card-container" style="max-width: 400px; width: 100%;">
                    <h2 style="color: #2563eb; font-weight: 700; text-align: center; margin-bottom: 24px;">Tambah Pengeluaran</h2>
                    <form method="POST">
                        <div style="margin-bottom: 16px;">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" required>
                        </div>
                        <div style="margin-bottom: 16px;">
                            <label>Keterangan</label>
                            <input type="text" name="keterangan" class="form-control" required placeholder="Keterangan">
                        </div>
                        <div style="margin-bottom: 16px;">
                            <label>Nominal</label>
                            <input type="number" name="nominal" class="form-control" required placeholder="Nominal">
                        </div>
                        <button type="submit" class="btn btn-primary" style="margin-top: 12px;">Simpan Data</button>
                    </form>
                </div>
            </div>
            <table class="info-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Nominal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                        <td><?= htmlspecialchars($row['keterangan']) ?></td>
                        <td>Rp <?= number_format($row['nominal'],0,',','.') ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="edit.php?id=<?= $row['id_pengeluaran'] ?>" class="btn btn-primary">Edit</a>
                                <a href="hapus.php?id=<?= $row['id_pengeluaran'] ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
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
    $('#showFormPengeluaran').on('click', function() {
        $('#formTambahPengeluaran').slideToggle(400);
    });
    </script>
</body>
</html>
