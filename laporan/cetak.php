<?php
require_once('../koneksi.php');

header("Content-type: application/vnd.ms-word");
header("Content-Disposition: attachment; filename=laporan_kas.doc");

$iuran = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(nominal) as total FROM iuran"));
$pengeluaran = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(nominal) as total FROM pengeluaran"));

$masuk = $iuran['total'] ?? 0;
$keluar = $pengeluaran['total'] ?? 0;
$saldo = $masuk - $keluar;
?>

<h2>Laporan Keuangan KasKita</h2>
<p>Total Pemasukan: Rp <?= number_format($masuk) ?></p>
<p>Total Pengeluaran: Rp <?= number_format($keluar) ?></p>
<p><strong>Saldo Akhir: Rp <?= number_format($saldo) ?></strong></p>
