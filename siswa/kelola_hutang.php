<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login/login.php");
    exit;
}
require_once("../koneksi.php");

if (isset($_POST['submit_single'])) {
    $nis = $_POST['nis'];
    $nominal = $_POST['nominal'];
    $operation = $_POST['operation'];
    
    if ($operation == 'add') {
        $query = "UPDATE siswa SET hutang_kas = hutang_kas + $nominal WHERE nis = '$nis'";
    } else {
        $query = "UPDATE siswa SET hutang_kas = GREATEST(0, hutang_kas - $nominal) WHERE nis = '$nis'";
    }
    
    if (mysqli_query($koneksi, $query)) {
        $success = "Hutang kas berhasil diperbarui!";
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}

if (isset($_POST['submit_all'])) {
    $nominal = $_POST['nominal_all'];
    $operation = $_POST['operation_all'];
    
    if ($operation == 'add') {
        $query = "UPDATE siswa SET hutang_kas = hutang_kas + $nominal";
    } else {
        $query = "UPDATE siswa SET hutang_kas = GREATEST(0, hutang_kas - $nominal)";
    }
    
    if (mysqli_query($koneksi, $query)) {
        $success = "Hutang kas semua siswa berhasil diperbarui!";
    } else {
        $error = "Error: " . mysqli_error($koneksi);
    }
}

// Ambil data siswa untuk dropdown
$siswa_result = mysqli_query($koneksi, "SELECT nis, nama, kelas, hutang_kas FROM siswa ORDER BY nama ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Hutang Kas - KasKita</title>
    <link rel="stylesheet" href="../css/luxury.css">
</head>
<body>
    <div class="pattern"></div>
    <div class="container">
        <h1>Kelola Hutang Kas</h1>
        
        <nav class="navbar">
            <a href="index.php" class="button">Kembali ke Data Siswa</a>
            <a href="../dashboard.php" class="button">Dashboard</a>
        </nav>

        <?php if (isset($success)) : ?>
            <div class="message success">
                <?= $success ?>
            </div>
        <?php endif; ?>

        <?php if (isset($error)) : ?>
            <div class="message error">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <h2>Kelola Hutang Kas Per Siswa</h2>
            <form method="POST">
                <div class="form-group">
                    <label for="nis">Pilih Siswa</label>
                    <select id="nis" name="nis" required onchange="updateHutangInfo()">
                        <option value="">Pilih Siswa</option>
                        <?php 
                        mysqli_data_seek($siswa_result, 0);
                        while ($siswa = mysqli_fetch_assoc($siswa_result)) : 
                        ?>
                            <option value="<?= $siswa['nis'] ?>" data-hutang="<?= $siswa['hutang_kas'] ?>">
                                <?= htmlspecialchars($siswa['nama']) ?> - <?= htmlspecialchars($siswa['kelas']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <p id="hutang-info" class="hutang-info"></p>
                </div>

                <div class="form-group">
                    <label for="operation">Operasi</label>
                    <select id="operation" name="operation" required>
                        <option value="add">Tambah Hutang (+)</option>
                        <option value="subtract">Kurangi Hutang (-)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="nominal">Nominal (Rp)</label>
                    <input type="number" id="nominal" name="nominal" required min="0" step="1000">
                </div>

                <div class="form-actions">
                    <button type="submit" name="submit_single">Update Hutang</button>
                </div>
            </form>
        </div>

        <div class="card">
            <h2>Kelola Hutang Kas Semua Siswa</h2>
            <form method="POST">
                <div class="form-group">
                    <label for="operation_all">Operasi untuk Semua Siswa</label>
                    <select id="operation_all" name="operation_all" required>
                        <option value="add">Tambah Hutang (+)</option>
                        <option value="subtract">Kurangi Hutang (-)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="nominal_all">Nominal (Rp)</label>
                    <input type="number" id="nominal_all" name="nominal_all" required min="0" step="1000">
                </div>

                <div class="form-actions">
                    <button type="submit" name="submit_all" onclick="return confirm('Yakin ingin mengubah hutang kas semua siswa?');">Update Semua Siswa</button>
                </div>
            </form>
        </div>

        <div class="card">
            <h2>Daftar Hutang Kas</h2>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Hutang Kas (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                mysqli_data_seek($siswa_result, 0);
                $no = 1;
                while ($row = mysqli_fetch_assoc($siswa_result)) : 
                    if ($row['hutang_kas'] > 0) :
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['nama']); ?></td>
                        <td><?= htmlspecialchars($row['kelas']); ?></td>
                        <td><?= number_format($row['hutang_kas'], 0, ',', '.'); ?></td>
                    </tr>
                <?php 
                    endif;
                endwhile; 
                ?>
                </tbody>
            </table>
        </div>
    </div>

    <style>
    .hutang-info {
        margin-top: 10px;
        padding: 10px;
        border-radius: 8px;
        background: rgba(191, 149, 63, 0.1);
        color: #FCF6BA;
        font-size: 0.9em;
        display: none;
    }
    </style>

    <script>
        function updateHutangInfo() {
            const select = document.getElementById('nis');
            const info = document.getElementById('hutang-info');
            
            if (select.value) {
                const option = select.options[select.selectedIndex];
                const hutang = parseInt(option.getAttribute('data-hutang'));
                info.style.display = 'block';
                info.textContent = `Hutang kas saat ini: Rp ${hutang.toLocaleString('id-ID')}`;
            } else {
                info.style.display = 'none';
            }
        }

        window.addEventListener('DOMContentLoaded', () => {
            document.body.classList.add('fade-in');
        });
    </script>
</body>
</html> 