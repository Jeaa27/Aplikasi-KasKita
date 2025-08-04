<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login/login.php");
    exit;
}

require_once("../koneksi.php");

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php");
    exit;
}

// Ambil data iuran berdasarkan id
$result = mysqli_query($koneksi, "SELECT * FROM iuran WHERE id_iuran = " . mysqli_real_escape_string($koneksi, $id));
if (mysqli_num_rows($result) == 0) {
    echo "Data iuran tidak ditemukan.";
    exit;
}
$iuran = mysqli_fetch_assoc($result);

// Ambil data siswa untuk dropdown
$siswa_result = mysqli_query($koneksi, "SELECT nis, nama, kelas FROM siswa ORDER BY nama ASC");

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = mysqli_real_escape_string($koneksi, $_POST['nis'] ?? '');
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal'] ?? '');
    $nominal = mysqli_real_escape_string($koneksi, $_POST['nominal'] ?? '');

    if ($nis == '' || $tanggal == '' || $nominal == '') {
        $error = "Semua field harus diisi!";
    } else {
        // Validasi siswa ada
        $cek_siswa = mysqli_query($koneksi, "SELECT nis FROM siswa WHERE nis = '$nis'");
        if (mysqli_num_rows($cek_siswa) == 0) {
            $error = "Siswa tidak ditemukan.";
        } else {
            // Ambil data iuran lama
            $iuran_lama = $iuran; // Sudah diambil di atas
            $nis_lama = $iuran_lama['nis'];
            $nominal_lama = $iuran_lama['nominal'];

            // Update iuran
            $update = mysqli_query($koneksi, "UPDATE iuran SET nis='$nis', tanggal='$tanggal', nominal=$nominal WHERE id_iuran=$id");
            if ($update) {
                if ($nis == $nis_lama) {
                    // Siswa sama, update hutang_kas dengan selisih
                    $selisih = $nominal - $nominal_lama;
                    if ($selisih > 0) {
                        // Iuran dinaikkan, hutang_kas dikurangi selisih
                        mysqli_query($koneksi, "UPDATE siswa SET hutang_kas = GREATEST(0, hutang_kas - $selisih) WHERE nis = '$nis'");
                    } else if ($selisih < 0) {
                        // Iuran diturunkan, hutang_kas ditambah selisih (selisih negatif)
                        $plus = abs($selisih);
                        mysqli_query($koneksi, "UPDATE siswa SET hutang_kas = hutang_kas + $plus WHERE nis = '$nis'");
                    }
                } else {
                    // Siswa diganti, kembalikan hutang_kas siswa lama, kurangi hutang_kas siswa baru
                    // Kembalikan hutang_kas siswa lama seperti sebelum iuran ini
                    mysqli_query($koneksi, "UPDATE siswa SET hutang_kas = hutang_kas + $nominal_lama WHERE nis = '$nis_lama'");
                    // Kurangi hutang_kas siswa baru
                    mysqli_query($koneksi, "UPDATE siswa SET hutang_kas = GREATEST(0, hutang_kas - $nominal) WHERE nis = '$nis'");
                }
                header("Location: index.php");
                exit;
            } else {
                $error = "Gagal update data iuran: " . mysqli_error($koneksi);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pemasukan - KasKita</title>
    <link rel="stylesheet" href="../css/main.css">
    <style>
        .edit-header {
            text-align: center;
            color: #2563eb;
            font-weight: 700;
            font-size: 2em;
            margin-bottom: 18px;
            margin-top: 0;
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
<body style="background: #f6f8fa;">
    <div class="centered-container">
        <div class="edit-card">
            <div class="edit-back">
                <a href="index.php" class="btn">Kembali</a>
            </div>
            <h2 class="edit-header">Edit Pemasukan</h2>
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?= $error ?>
                </div>
            <?php endif; ?>
            <form action="" method="post" class="edit-form">
                <label>Nama Siswa</label>
                <select name="nis" class="form-control" required>
                    <option value="">-- Pilih Siswa --</option>
                    <?php mysqli_data_seek($siswa_result, 0); while ($row = mysqli_fetch_assoc($siswa_result)): ?>
                    <option value="<?= $row['nis']; ?>" <?= ($row['nis'] == ($_POST['nis'] ?? $iuran['nis'])) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($row['nama'] . " | " . $row['kelas']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required value="<?= htmlspecialchars($_POST['tanggal'] ?? $iuran['tanggal']) ?>">
                <label>Nominal (Rp)</label>
                <input type="number" name="nominal" class="form-control" required min="0" step="1000" value="<?= htmlspecialchars($_POST['nominal'] ?? $iuran['nominal']) ?>">
                <button type="submit">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</body>
</html>
