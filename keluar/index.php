<?php
include '../config/koneksi.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// Ambil data barang keluar
$result = $mysqli->query("SELECT * FROM barang_keluar ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Barang Keluar - Sistem Goodybag Universitas</title>
  <link rel="icon" type="img/png" href="img/univ.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background: url('../assets/bg.png') no-repeat center center fixed;
      background-size: cover;
    }
  </style>
</head>
<body class="flex min-h-screen">

  <!-- Sidebar -->
  <?php include '../sidebar.php'; ?>

  <!-- Konten utama -->
  <main class="flex-1 p-8 overflow-auto">
    <div class="max-w-6xl mx-auto bg-white bg-opacity-90 p-6 rounded-lg shadow-lg">

      <!-- Header halaman -->
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-blue-800">Barang Keluar</h1>
        <div class="flex space-x-3">
          <a href="create.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
            + Tambah
          </a>
          <a href="cetak.php" target="_blank" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow">
            🖨 Cetak
          </a>
        </div>
      </div>

      <!-- Tabel data -->
      <div class="overflow-x-auto">
        <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
          <thead class="bg-gray-100">
            <tr class="text-gray-700">
              <th class="border px-4 py-2 text-left">ID</th>
              <th class="border px-4 py-2 text-left">Nama Barang</th>
              <th class="border px-4 py-2 text-left">Jumlah</th>
              <th class="border px-4 py-2 text-left">Keterangan</th>
              <th class="border px-4 py-2 text-left">Tanggal</th>
              <th class="border px-4 py-2 text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $result->fetch_assoc()) : ?>
              <tr class="hover:bg-gray-50">
                <td class="border px-4 py-2"><?= $row['id']; ?></td>
                <td class="border px-4 py-2"><?= htmlspecialchars($row['nama']); ?></td>
                <td class="border px-4 py-2"><?= $row['jumlah']; ?></td>
                <td class="border px-4 py-2"><?= $row['keterangan'] ?: '-'; ?></td>
                <td class="border px-4 py-2"><?= !empty($row['tanggal']) ? date('d-m-Y H:i', strtotime($row['tanggal'])) : '-'; ?></td>
                <td class="border px-4 py-2 text-center">
                  <a href="hapus.php?id=<?= $row['id']; ?>" 
                     onclick="return confirm('Yakin ingin menghapus data ini?')"
                     class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg">
                    Hapus
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>

      <!-- Jika tidak ada data, tampilkan logo -->
      <?php if ($result->num_rows == 0): ?>
        <div class="text-center mt-16">
          <img src="img/logo.png" alt="Logo Universitas" class="mx-auto w-48 mb-5">
          <h2 class="text-2xl font-semibold text-gray-800">Sistem Goodybag Universitas</h2>
        </div>
      <?php endif; ?>

    </div>
  </main>
</body>
</html>
