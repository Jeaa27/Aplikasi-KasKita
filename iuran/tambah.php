<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login/login.php");
    exit;
}

require_once("../koneksi.php");

// Ambil data siswa untuk dropdown
$siswa_result = mysqli_query($koneksi, "SELECT nis, nama, kelas FROM siswa ORDER BY nama ASC");

$error = '';
if (isset($_POST['submit'])) {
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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pemasukan - KasKita</title>
    <link rel="stylesheet" href="../css/main.css">
</head>
<body>
    <div class="centered-container">
        <div class="login-card" style="max-width:420px;">
            <h2 class="login-title">Tambah Pemasukan</h2>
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
                    <label for="nis">Siswa</label>
                    <select id="nis" name="nis" required>
                        <option value="">Pilih Siswa</option>
                        <?php while($row = mysqli_fetch_assoc($siswa_result)): ?>
                        <option value="<?= $row['nis'] ?>"><?= htmlspecialchars($row['nama']) ?> (<?= $row['nis'] ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="nominal">Nominal</label>
                    <input type="number" id="nominal" name="nominal" required placeholder="Nominal">
                </div>
                <button type="submit" name="submit" class="btn btn-primary full-width">Simpan Data</button>
            </form>
            <div style="display:flex;gap:10px;margin-top:18px;">
                <a href="index.php" class="btn full-width">Kembali</a>
                <a href="../dashboard.php" class="btn full-width">Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>
