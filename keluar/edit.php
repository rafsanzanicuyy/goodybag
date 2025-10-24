<?php
include "../config/koneksi.php";

$id = $_GET['id'] ?? 0;

// Ambil data lama
$stmt = $mysqli->prepare("SELECT * FROM barang_keluar WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("Data tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = $_POST['nama'];
    $jumlah  = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    $stmt = $mysqli->prepare("UPDATE barang_keluar SET nama = ?, jumlah = ?, tanggal = ? WHERE id = ?");
    $stmt->bind_param("sisi", $nama, $jumlah, $tanggal, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal mengupdate data.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Barang Keluar</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
  <div class="max-w-lg mx-auto bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-bold mb-4">Edit Barang Keluar</h2>

    <?php if (isset($error)) echo "<p class='text-red-500'>$error</p>"; ?>

    <form method="post">
      <div class="mb-3">
        <label>Nama Barang</label>
        <input type="text" name="nama" value="<?= $data['nama'] ?>" class="w-full border px-3 py-2 rounded" required>
      </div>
      <div class="mb-3">
        <label>Jumlah</label>
        <input type="number" name="jumlah" value="<?= $data['jumlah'] ?>" class="w-full border px-3 py-2 rounded" required>
      </div>
      <div class="mb-3">
        <label>Tanggal</label>
        <input type="date" name="tanggal" value="<?= $data['tanggal'] ?>" class="w-full border px-3 py-2 rounded" required>
      </div>
      <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
      <a href="index.php" class="ml-3 text-gray-600">Kembali</a>
    </form>
  </div>
</body>
</html>
