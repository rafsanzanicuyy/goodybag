<?php
include '../config/koneksi.php';
$result = $mysqli->query("SELECT * FROM stok ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Cetak Stok Goodybag</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @media print {
      .no-print { display: none; }
    }
  </style>
</head>
<body class="p-6 text-gray-900 bg-white">

  <h1 class="text-2xl font-bold mb-4 text-center">Laporan Stok Goodybag</h1>

  <table class="table-auto w-full border border-gray-300 mb-6">
    <thead class="bg-gray-200">
      <tr>
        <th class="px-4 py-2 border">ID</th>
        <th class="px-4 py-2 border">Nama</th>
        <th class="px-4 py-2 border">Jumlah</th>
        <th class="px-4 py-2 border">Terpakai</th>
        <th class="px-4 py-2 border">Keterangan</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td class="px-4 py-2 border"><?= $row['id'] ?></td>
        <td class="px-4 py-2 border"><?= $row['nama'] ?></td>
        <td class="px-4 py-2 border"><?= $row['jumlah'] ?></td>
        <td class="px-4 py-2 border"><?= $row['terpakai'] ?></td>
        <td class="px-4 py-2 border"><?= $row['keterangan'] ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

      <p class="font-medium">Tanggal: <?= date("d-m-Y") ?></p>
    </div>
  </div>

  <button onclick="window.print()" class="no-print mt-6 bg-green-600 text-white px-4 py-2 rounded shadow">
    Cetak Halaman Ini
  </button>

</body>
</html>
