<?php
include "../config/koneksi.php";

$id = $_GET['id'] ?? 0;

if ($id) {
    $stmt = $mysqli->prepare("DELETE FROM barang_keluar WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: index.php");
exit;
?>
