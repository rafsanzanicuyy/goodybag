<?php
include '../config/koneksi.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];
$mysqli->query("DELETE FROM stok WHERE id=$id");

header("Location: index.php");
exit;
