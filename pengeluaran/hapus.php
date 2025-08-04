<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../login/login.php");
    exit;
}
require_once('../koneksi.php');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php");
    exit;
}

mysqli_query($koneksi, "DELETE FROM pengeluaran WHERE id_pengeluaran = $id");
header("Location: index.php");
exit;
