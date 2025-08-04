<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "kaskita";

$conn = mysqli_connect($host, $user, $pass, $db);
$koneksi = $conn; // For backward compatibility

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
