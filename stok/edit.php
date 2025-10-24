<?php
include '../config/koneksi.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];
$data = $mysqli->query("SELECT * FROM stok WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $jumlah = $_POST['jumlah'];
    $terpakai = $_POST['terpakai'];
    $ket = $_POST['keterangan'];

    $stmt = $mysqli->prepare("UPDATE stok SET nama=?, jumlah=?, terpakai=?, keterangan=? WHERE id=?");
    $stmt->bind_param("siisi", $nama, $jumlah, $terpakai, $ket, $id);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Stok</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex bg-gray-100 min-h-screen">
  <?php include '../sidebar.php'; ?>
  <div class="flex-1 p-6">
    <h1 class="text-2xl font-bold mb-4">Edit Stok</h1>
    <form method="post" class="bg-white p-6 rounded shadow w-full max-w-lg">
      <div class="mb-4">
        <label class="block mb-1">Nama</label>
        <input type="text" name="nama" value="<?= $data['nama'] ?>" required class="w-full border px-3 py-2 rounded">
      </div>
      <div class="mb-4">
        <label class="block mb-1">Jumlah</label>
        <input type="number" name="jumlah" value="<?= $data['jumlah'] ?>" required class="w-full border px-3 py-2 rounded">
      </div>
      <div class="mb-4">
        <label class="block mb-1">Terpakai</label>
        <input type="number" name="terpakai" value="<?= $data['terpakai'] ?>" required class="w-full border px-3 py-2 rounded">
      </div>
      <div class="mb-4">
        <label class="block mb-1">Keterangan</label>
        <textarea name="keterangan" class="w-full border px-3 py-2 rounded"><?= $data['keterangan'] ?></textarea>
      </div>
      <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
    </form>
  </div>
</body>
</html>
