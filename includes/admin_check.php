<?php
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: /KasKita/login/login.php");
    exit;
}
?> 