<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login.php");
    exit;
}
require_once("../koneksi.php");
$error = '';
if (isset($_POST['submit'])) {
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $nominal = str_replace('.', '', $_POST['nominal']);
    $nominal = (int) $nominal;

    // Hitung saldo kas real time dari database
    $total_iuran = (int) (mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(nominal) as total FROM iuran"))['total'] ?? 0);
    $total_pengeluaran = (int) (mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(nominal) as total FROM pengeluaran"))['total'] ?? 0);
    $saldo_kas = $total_iuran - $total_pengeluaran;

    // Debug visual
    echo '<div style="background:#ffeeba;color:#856404;padding:10px 16px;margin-bottom:10px;border-radius:7px;">DEBUG: Saldo kas saat ini: Rp '.number_format($saldo_kas,0,',','.').' | Nominal pengeluaran: Rp '.number_format($nominal,0,',','.').'</div>';

    // Validasi: pengeluaran tidak boleh lebih dari saldo kas
    if ($nominal > $saldo_kas) {
        $error = "Saldo kas tidak cukup! Sisa saldo kas: Rp " . number_format(max(0, $saldo_kas), 0, ',', '.');
    } else {
        // Hanya lakukan insert jika saldo cukup
        $query = "INSERT INTO pengeluaran (tanggal, keterangan, nominal) VALUES ('$tanggal', '$keterangan', '$nominal')";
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
    <title>Tambah Pengeluaran - KasKita</title>
    <link rel="stylesheet" href="../css/main.css">
</head>
<body>
    <div class="centered-container">
        <div class="login-card" style="max-width:420px;">
            <h2 class="login-title">Tambah Pengeluaran</h2>
            <?php if($error): ?>
            <div class="alert alert-error">
                <?= $error ?>
            </div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" required>
                </div>
                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <input type="text" id="keterangan" name="keterangan" required placeholder="Keterangan">
                </div>
                <div class="form-group">
                    <label for="nominal">Nominal</label>
                    <input type="number" id="nominal" name="nominal" required placeholder="Nominal">
                </div>
                <button type="submit" name="submit" class="btn btn-primary full-width">Simpan Data</button>
            </form>
            <div style="display:flex;gap:10px;margin-top:18px;">
                <a href="index.php" class="btn full-width">Kembali</a>
                <a href="../iuran/index.php">Data Pemasukan</a>
            </div>
        </div>
    </div>
</body>
</html>
