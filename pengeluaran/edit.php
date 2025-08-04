<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login/login.php");
    exit;
}
require_once('../koneksi.php');

$error = '';
$success = '';

// Validate and sanitize input
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php");
    exit;
}

// Get existing data
$query = "SELECT * FROM pengeluaran WHERE id_pengeluaran = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['update'])) {
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $nominal = str_replace('.', '', $_POST['nominal']); // Remove thousand separator

    // Hitung saldo kas saat ini
    $total_iuran = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(nominal) as total FROM iuran"))['total'] ?? 0;
    $total_pengeluaran = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(nominal) as total FROM pengeluaran WHERE id_pengeluaran != $id"))['total'] ?? 0;
    $saldo_kas = $total_iuran - $total_pengeluaran;

    if ($nominal > $saldo_kas) {
        $error = "Saldo kas tidak cukup! Sisa saldo kas: Rp " . number_format($saldo_kas, 0, ',', '.');
    } else {
        $query = "UPDATE pengeluaran SET tanggal=?, keterangan=?, nominal=? WHERE id_pengeluaran=?";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "ssii", $tanggal, $keterangan, $nominal, $id);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php?status=success&message=Pengeluaran berhasil diupdate");
            exit;
        } else {
            $error = "Error: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengeluaran - KasKita</title>
    <link rel="stylesheet" href="../css/main.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            background: #f6f8fa;
        }
        .centered-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .edit-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            padding: 32px 32px 24px 32px;
            max-width: 440px;
            width: 100%;
            margin: 0 auto;
        }
        .edit-back {
            margin-bottom: 18px;
            display: flex;
            justify-content: flex-start;
        }
        .edit-back .btn {
            min-width: 110px;
            font-size: 1em;
            padding: 10px 0;
        }
        .edit-header {
            text-align: center;
            color: #2563eb;
            font-weight: 700;
            font-size: 2em;
            margin-bottom: 18px;
            margin-top: 0;
        }
        .edit-form label {
            font-weight: 600;
            color: #222;
            margin-bottom: 6px;
            display: block;
            font-size: 1.08em;
        }
        .edit-form .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            font-size: 1em;
            background: #f9fafb;
            margin-top: 4px;
            margin-bottom: 18px;
        }
        .edit-form button[type="submit"] {
            width: 100%;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 14px 0;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 8px;
        }
        .edit-form button[type="submit"]:hover {
            background: #1741a6;
        }
        .alert-error {
            margin-bottom: 18px;
        }
    </style>
</head>
<body>
    <div class="centered-container">
        <div class="edit-card">
            <div class="edit-back">
                <a href="index.php" class="btn">Kembali</a>
    </div>
            <h2 class="edit-header">Edit Pengeluaran</h2>
            <?php if($error): ?>
            <div class="alert alert-error">
                <?= $error ?>
            </div>
            <?php endif; ?>
            <form method="POST" class="edit-form" onsubmit="return validateForm()">
                <label for="tanggal">Tanggal Pengeluaran</label>
                <input type="date" id="tanggal" name="tanggal" class="form-control" required value="<?= htmlspecialchars($data['tanggal']) ?>">
                <label for="keterangan">Keterangan</label>
                <textarea id="keterangan" name="keterangan" class="form-control" required placeholder="Masukkan detail pengeluaran..."><?= htmlspecialchars($data['keterangan']) ?></textarea>
                <label for="nominal">Nominal (Rp)</label>
                <input type="text" id="nominal" name="nominal" class="form-control currency-input" required value="<?= number_format($data['nominal'], 0, ',', '.') ?>">
                <button type="submit" name="update">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <script>
        // Add fade-in effect
        document.addEventListener('DOMContentLoaded', function() {
            document.body.classList.add('fade-in');
        });

        // Format currency input
        const currencyInput = document.querySelector('.currency-input');
        currencyInput.addEventListener('input', function(e) {
            let value = this.value.replace(/\D/g, '');
            if (value === '') return;
            value = parseInt(value);
            this.value = value.toLocaleString('id-ID');
        });

        // Form validation
        function validateForm() {
            const keterangan = document.getElementById('keterangan').value.trim();
            const nominal = document.getElementById('nominal').value.trim();

            if (keterangan === '') {
                alert('Keterangan tidak boleh kosong!');
                return false;
            }

            if (nominal === '' || nominal === '0') {
                alert('Nominal tidak boleh kosong atau 0!');
                return false;
            }

            return true;
        }
    </script>
</body>
</html>
