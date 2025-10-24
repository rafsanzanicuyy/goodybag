<?php
include '../config/koneksi.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$result = $mysqli->query("SELECT * FROM stok ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Stok Goodybag</title>
  <link rel="icon" type="img/png" href="img/univ.png">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen bg-gray-100 text-gray-900">
  <?php include '../sidebar.php'; ?>
  
  <div class="flex-1 p-6 relative">

    <!-- Header -->
<h1 class="text-2xl font-bold mb-4">Stok Goodybag</h1>
<a href="create.php" class="bg-blue-500 text-white px-4 py-2 rounded shadow">+ Tambah</a>
<a href="print.php" target="_blank" class="bg-green-600 text-white px-4 py-2 rounded shadow ml-2">🖨 Cetak</a>


    <!-- Tabel -->
    <div class="overflow-x-auto mt-6 bg-white shadow rounded-lg">
      <table class="table-auto w-full border border-gray-200 rounded-lg">
        <thead class="bg-gray-200 text-gray-900">
          <tr>
            <th class="px-4 py-2 border">ID</th>
            <th class="px-4 py-2 border">Nama</th>
            <th class="px-4 py-2 border">Jumlah</th>
            <th class="px-4 py-2 border">Terpakai</th>
            <th class="px-4 py-2 border">Keterangan</th>
            <th class="px-4 py-2 border">Aksi</th>
          </tr>
        </thead>
        <tbody class="text-gray-700">
          <?php while($row = $result->fetch_assoc()): ?>
          <tr class="hover:bg-gray-100">
            <td class="px-4 py-2 border"><?= $row['id'] ?></td>
            <td class="px-4 py-2 border"><?= $row['nama'] ?></td>
            <td class="px-4 py-2 border"><?= $row['jumlah'] ?></td>
            <td class="px-4 py-2 border"><?= $row['terpakai'] ?></td>
            <td class="px-4 py-2 border"><?= $row['keterangan'] ?></td>
            <td class="px-4 py-2 border space-x-2">
              <a href="edit.php?id=<?= $row['id'] ?>" class="bg-yellow-500 text-white px-2 py-1 rounded shadow">Edit</a>
              <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus data?')" class="bg-red-500 text-white px-2 py-1 rounded shadow">Hapus</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <!-- Logo Univ di bawah -->
    <div class="mt-12 flex justify-center">
      <div class="text-center">
        <img src="../img/univ.png" alt="Universitas" class="w-40 mx-auto mb-2">
        <p class="text-gray-600 font-medium">Sistem Goodybag Universitas</p>
      </div>
    </div>

  </div>
</body>
</html>
