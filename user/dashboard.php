<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login/login.php");
    exit;
}
require_once("../koneksi.php");
$nis = $_SESSION['nis'];
$siswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM siswa WHERE nis = '$nis'"));
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(nominal) as total FROM iuran WHERE nis = '$nis'"))['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - KasKita</title>
    <link rel="stylesheet" href="../css/main.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>Dashboard Siswa</h1>
            <a href="../login/logout.php" class="btn btn-danger logout-btn">Logout</a>
        </header>
        <section class="info-card">
            <h2 style="text-align:center; color:#2563eb; font-weight:700; margin-bottom:28px;">Selamat datang, <?= htmlspecialchars($siswa['nama']) ?></h2>
            <div style="display:flex; justify-content:center;">
            <table class="info-table" style="width:auto; min-width:340px;">
                <tr><td><strong>NIS</strong></td><td><?= htmlspecialchars($siswa['nis']) ?></td></tr>
                <tr><td><strong>Nama</strong></td><td><?= htmlspecialchars($siswa['nama']) ?></td></tr>
                <tr><td><strong>Kelas</strong></td><td><?= htmlspecialchars($siswa['kelas']) ?></td></tr>
                <tr><td><strong>Total Iuran</strong></td><td>Rp <?= number_format($total, 0, ',', '.') ?></td></tr>
                <tr><td><strong>Hutang Kas</strong></td><td>Rp <?= number_format($siswa['hutang_kas'], 0, ',', '.') ?></td></tr>
            </table>
            </div>
        </section>
    </div>
</body>
</html> 