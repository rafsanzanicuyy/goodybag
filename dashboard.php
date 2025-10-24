<?php
include 'config/koneksi.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

$totalStok = $mysqli->query("SELECT SUM(jumlah) as total FROM stok")->fetch_assoc()['total'] ?? 0;
$totalTerpakai = $mysqli->query("SELECT SUM(terpakai) as total FROM stok")->fetch_assoc()['total'] ?? 0;
$jenisGoodybag = $mysqli->query("SELECT COUNT(*) as jenis FROM stok")->fetch_assoc()['jenis'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link rel="icon" type="img/png" href="img/univ.png">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">

  <!-- Sidebar -->
  <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
  <main class="flex-1 bg-gray-100 min-h-screen">
    <!-- Topbar -->
    <div class="flex justify-between items-center bg-white px-6 py-4 shadow">
      <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
      <p class="text-gray-500"><?= strftime('%A, %d %B %Y') ?></p>
    </div>

    <!-- Welcome -->
    <div class="bg-white shadow rounded p-4 m-6">
      <p class="text-gray-700">
        Selamat Datang, di Sistem Manajemen Goodybag Universitas.
      </p>
    </div>

    <!-- Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 px-6">
      <!-- Total Stok -->
      <div class="bg-blue-500 text-white p-6 rounded-lg shadow flex items-center justify-between">
        <div>
          <p class="text-sm uppercase">Total Stok</p>
          <p class="text-4xl font-bold"><?= $totalStok ?></p>
          <a href="stok/index.php" class="text-sm underline">More info ➜</a>
        </div>
        <i class="fas fa-box-open text-5xl opacity-50"></i>
      </div>

      <!-- Total Terpakai -->
      <div class="bg-red-500 text-white p-6 rounded-lg shadow flex items-center justify-between">
        <div>
          <p class="text-sm uppercase">Total Terpakai</p>
          <p class="text-4xl font-bold"><?= $totalTerpakai ?></p>
          <a href="keluar/index.php" class="text-sm underline">More info ➜</a>
        </div>
        <i class="fas fa-upload text-5xl opacity-50"></i>
      </div>

      <!-- Jenis Goodybag -->
      <div class="bg-green-500 text-white p-6 rounded-lg shadow flex items-center justify-between">
        <div>
          <p class="text-sm uppercase">Jenis Goodybag</p>
          <p class="text-4xl font-bold"><?= $jenisGoodybag ?></p>
          <a href="stok/index.php" class="text-sm underline">More info ➜</a>
        </div>
        <i class="fas fa-tags text-5xl opacity-50"></i>
      </div>
    </div>

    <!-- Logo + Nama Aplikasi -->
    <div class="flex flex-col justify-center items-center mt-12">
      <img src="img/univ.png" alt="Logo Universitas" class="w-32 opacity-80">
      <h2 class="text-center text-gray-600 text-xl mt-4">Sistem Goodybag Universitas</h2>
    </div>
  </main>

<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
