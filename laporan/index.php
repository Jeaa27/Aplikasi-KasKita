<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login.php");
    exit;
}
require_once("../koneksi.php");

// Hitung total pemasukan dari iuran
$total_iuran = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(nominal) as total FROM iuran"))['total'] ?? 0;

// Hitung total pengeluaran
$total_pengeluaran = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(nominal) as total FROM pengeluaran"))['total'] ?? 0;

// Hitung saldo kas
$saldo_kas = $total_iuran - $total_pengeluaran;
$saldo_kas_tampil = max(0, $saldo_kas);

// Ambil data iuran terbaru
$iuran_terbaru = mysqli_query($koneksi, "SELECT i.*, s.nama FROM iuran i JOIN siswa s ON i.nis = s.nis ORDER BY i.tanggal DESC LIMIT 5");

// Ambil data pengeluaran terbaru
$pengeluaran_terbaru = mysqli_query($koneksi, "SELECT * FROM pengeluaran ORDER BY tanggal DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kas - KasKita</title>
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
        .info-card {
            max-width: 360px;
            width: 100%;
            margin: 0 auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            padding: 24px 16px 20px 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        #tabelPemasukan, #tabelPengeluaran {
            width: 100%;
        }
        #tabelPemasukan table, #tabelPengeluaran table {
            width: 100%;
            min-width: 280px;
        }
        .laporan-box {
            max-width: 480px;
            margin: 32px auto 0 auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            padding: 24px 16px;
        }
        @media (max-width: 800px) {
            .sidebar { width: 100px; }
            .sidebar .brand { font-size: 1.2em; margin-left: 12px; }
            .sidebar-menu a { font-size: 0.95em; padding: 10px 10px; }
            .main-content { margin-left: 110px; padding: 18px 6px; }
            .info-card { max-width: 98vw; padding: 8px 1vw; }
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
            <a href="../pengeluaran/index.php">Data Pengeluaran</a>
            <a href="index.php" class="active">Laporan Kas</a>
            <a href="../login/logout.php" class="btn btn-danger" style="margin-top:32px;">Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <header class="header">
            <h1 style="color: #2563eb; font-family: 'Playfair Display', serif; font-size: 2.3em; font-weight: bold; text-align: center; margin-bottom: 0.5em;">Laporan Kas</h1>
        </header>
        <section class="info-card">
            <h2 style="color: #2563eb; font-size: 1.5em; font-weight: 700; text-align: center; margin-bottom: 24px;">Ringkasan Kas</h2>
            <table style="width:100%; margin-bottom: 28px; font-size:1.08em;">
                <tr style="border-bottom:1px solid #e5e7eb;">
                    <td style="padding:8px 0; color:#444;">Total Pemasukan</td>
                    <td style="text-align:right; font-weight:600; color:#2563eb;">Rp <?= number_format($total_iuran,0,',','.') ?></td>
                </tr>
                <tr style="border-bottom:1px solid #e5e7eb;">
                    <td style="padding:8px 0; color:#444;">Total Pengeluaran</td>
                    <td style="text-align:right; font-weight:600; color:#e53e3e;">Rp <?= number_format($total_pengeluaran,0,',','.') ?></td>
                </tr>
                <tr>
                    <td style="padding:8px 0; color:#444;">Saldo Kas</td>
                    <td style="text-align:right; font-weight:700; color:#16a34a;">Rp <?= number_format($saldo_kas_tampil,0,',','.') ?></td>
                </tr>
            </table>
        </section>
        <div style="text-align:center; margin:32px auto 0 auto;">
            <button id="btnPemasukan" class="btn btn-primary" style="margin-right:12px;">Tampilkan Pemasukan</button>
            <button id="btnPengeluaran" class="btn btn-danger">Tampilkan Pengeluaran</button>
        </div>
        <div id="tabelPemasukan" class="laporan-box" style="display:none;">
            <div style="text-align:right; margin-bottom:8px;">
                <a href="cetak_pemasukan.php" target="_blank" class="btn btn-primary">Cetak PDF Pemasukan</a>
            </div>
            <h2 style="color: #2563eb; font-size: 1.2em; font-weight: 700; text-align: center; margin: 32px 0 12px 0;">Pemasukan Terbaru</h2>
            <table style="width:100%; margin-bottom: 24px; border-collapse:collapse;">
                <thead>
                    <tr style="border-bottom:1px solid #e5e7eb;">
                        <th style="text-align:center; padding:6px 12px; color:#222; font-size:1em;">Tanggal</th>
                        <th style="text-align:center; padding:6px 12px; color:#222; font-size:1em;">Nama</th>
                        <th style="text-align:center; padding:6px 12px; color:#222; font-size:1em;">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php mysqli_data_seek($iuran_terbaru, 0); while($row = mysqli_fetch_assoc($iuran_terbaru)): ?>
                    <tr style="border-bottom:1px solid #e5e7eb;">
                        <td style="text-align:center; padding:6px 12px;"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                        <td style="text-align:center; padding:6px 12px;"><?= htmlspecialchars($row['nama']) ?></td>
                        <td style="text-align:center; padding:6px 12px;">Rp <?= number_format($row['nominal'],0,',','.') ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <div id="tabelPengeluaran" class="laporan-box" style="display:none;">
            <div style="text-align:right; margin-bottom:8px;">
                <a href="cetak_pengeluaran.php" target="_blank" class="btn btn-danger">Cetak PDF Pengeluaran</a>
            </div>
            <h2 style="color: #e53e3e; font-size: 1.2em; font-weight: 700; text-align: center; margin: 32px 0 12px 0;">Pengeluaran Terbaru</h2>
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="border-bottom:1px solid #e5e7eb;">
                        <th style="text-align:center; padding:6px 0; color:#222; font-size:1em;">Tanggal</th>
                        <th style="text-align:center; padding:6px 0; color:#222; font-size:1em;">Keterangan</th>
                        <th style="text-align:center; padding:6px 0; color:#222; font-size:1em;">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php mysqli_data_seek($pengeluaran_terbaru, 0); while($row = mysqli_fetch_assoc($pengeluaran_terbaru)): ?>
                    <tr style="border-bottom:1px solid #e5e7eb;">
                        <td style="text-align:center; padding:6px 0;"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                        <td style="text-align:center; padding:6px 0;"><?= htmlspecialchars($row['keterangan']) ?></td>
                        <td style="text-align:center; padding:6px 0;">Rp <?= number_format($row['nominal'],0,',','.') ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#btnPemasukan').on('click', function() {
            $('#tabelPemasukan').show();
            $('#tabelPengeluaran').hide();
        });
        $('#btnPengeluaran').on('click', function() {
            $('#tabelPengeluaran').show();
            $('#tabelPemasukan').hide();
        });
        // Default tampil pemasukan
        $('#btnPemasukan').click();
    });
    </script>
</body>
</html>
