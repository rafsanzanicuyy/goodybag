
<?php
include "../config/koneksi.php";
$result = $mysqli->query("SELECT * FROM barang_keluar ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Cetak Barang Keluar</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @media print {
      body {
        background: white !important;
      }
    }
  </style>
</head>
<body class="bg-white p-8" onload="window.print()">

  <div class="max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-6 text-center">Data Barang Keluar</h2>

    <table class="min-w-full border-collapse border border-gray-300">
      <thead class="bg-gray-200">
        <tr>
          <th class="border border-gray-300 px-4 py-2">No</th>
          <th class="border border-gray-300 px-4 py-2">Nama Barang</th>
          <th class="border border-gray-300 px-4 py-2">Jumlah</th>
          <th class="border border-gray-300 px-4 py-2">Tanggal</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $no = 1; 
        while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td class="border border-gray-300 px-4 py-2 text-center"><?= $no++ ?></td>
            <td class="border border-gray-300 px-4 py-2"><?= htmlspecialchars($row['nama']) ?></td>
            <td class="border border-gray-300 px-4 py-2 text-center"><?= $row['jumlah'] ?></td>
            <td class="border border-gray-300 px-4 py-2 text-center"><?= $row['tanggal'] ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

</body>
</html>

