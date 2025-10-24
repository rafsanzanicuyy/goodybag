<?php
$mysqli = new mysqli("localhost", "root", "", "goodybag");

if ($mysqli->connect_errno) {
    echo "Gagal koneksi: " . $mysqli->connect_error;
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
