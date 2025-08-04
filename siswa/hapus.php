<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login/login.php");
    exit;
}

include("../koneksi.php");

if (isset($_GET['nis'])) {
    $nis = $_GET['nis'];

    // Siapkan query hapus
    $query = "DELETE FROM siswa WHERE nis = ?";
    $stmt = $conn->prepare($query);

    if ($stmt) {
        $stmt->bind_param("s", $nis);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: index.php");
    exit;
} else {
    echo "NIS tidak ditemukan.";
}
