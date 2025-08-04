<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login/login.php");
    exit;
}
require_once("koneksi.php");
// Hitung total iuran
$total_iuran = (int) (mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(nominal) as total FROM iuran"))['total'] ?? 0);
// Hitung total pengeluaran
$total_pengeluaran = (int) (mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(nominal) as total FROM pengeluaran"))['total'] ?? 0);
// Hitung saldo kas
$saldo_kas = $total_iuran - $total_pengeluaran;
$saldo_kas_tampil = max(0, $saldo_kas);
// Ambil data pengeluaran terbaru
$pengeluaran_terbaru = mysqli_query($conn, "SELECT * FROM pengeluaran ORDER BY tanggal DESC, id_pengeluaran DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard KasKita</title>
    <link rel="stylesheet" href="css/main.css">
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
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand">KasKita</div>
        <nav class="sidebar-menu">
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="siswa/index.php">Data Siswa</a>
            <a href="iuran/index.php">Data Pemasukan</a>
            <a href="pengeluaran/index.php">Data Pengeluaran</a>
            <a href="laporan/index.php">Laporan Kas</a>
            <a href="login/logout.php" class="btn btn-danger" style="margin-top:32px;">Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <header class="header">
            <h1>Dashboard Admin</h1>
        </header>
        <section class="info-card">
            <h2>Selamat datang di KasKita</h2>
            <p>Gunakan menu di kiri untuk mengelola data kas, siswa, iuran, pengeluaran, dan laporan keuangan.</p>
        </section>
        <div class="card-container" style="max-width: 480px; margin: 36px auto; padding: 36px 32px 32px 32px;">
            <h2 style="color: #2563eb; font-size: 2em; font-weight: 700; text-align: center; margin-bottom: 24px;">Ringkasan Kas</h2>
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
            <h3 style="color: #2563eb; font-size: 1.3em; font-weight: 700; text-align: center; margin: 32px 0 12px 0;">Pemasukan Terbaru</h3>
            <table style="width:100%; margin-bottom: 24px; border-collapse:collapse;">
                <tr style="border-bottom:1px solid #e5e7eb;">
                    <th style="text-align:left; padding:6px 12px; color:#222; font-size:1em;">Tanggal</th>
                    <th style="text-align:left; padding:6px 12px; color:#222; font-size:1em;">Nama</th>
                    <th style="text-align:right; padding:6px 12px; color:#222; font-size:1em;">Nominal</th>
                </tr>
                <?php
                $iuran_terbaru = mysqli_query($conn, "SELECT i.*, s.nama FROM iuran i JOIN siswa s ON i.nis = s.nis ORDER BY i.tanggal DESC, i.id_iuran DESC LIMIT 5");
                while($row = mysqli_fetch_assoc($iuran_terbaru)): ?>
                <tr style="border-bottom:1px solid #e5e7eb;">
                    <td style="padding:6px 12px;"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                    <td style="padding:6px 12px;"><?= htmlspecialchars($row['nama']) ?></td>
                    <td style="padding:6px 12px; text-align:right; white-space:nowrap;">Rp <?= number_format($row['nominal'],0,',','.') ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
            <h3 style="color: #2563eb; font-size: 1.3em; font-weight: 700; text-align: center; margin: 32px 0 12px 0;">Pengeluaran Terbaru</h3>
            <table style="width:100%; border-collapse:collapse;">
                <tr style="border-bottom:1px solid #e5e7eb;">
                    <th style="text-align:left; padding:6px 12px; color:#222; font-size:1em;">Tanggal</th>
                    <th style="text-align:left; padding:6px 12px; color:#222; font-size:1em;">Keterangan</th>
                    <th style="text-align:right; padding:6px 12px; color:#222; font-size:1em;">Nominal</th>
                </tr>
                <?php mysqli_data_seek($pengeluaran_terbaru, 0); while($row = mysqli_fetch_assoc($pengeluaran_terbaru)): ?>
                <tr style="border-bottom:1px solid #e5e7eb;">
                    <td style="padding:6px 12px;"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                    <td style="padding:6px 12px;"><?= htmlspecialchars($row['keterangan']) ?></td>
                    <td style="padding:6px 12px; text-align:right;">Rp <?= number_format($row['nominal'],0,',','.') ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html> 