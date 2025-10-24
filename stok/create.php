<?php
include '../config/koneksi.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $jumlah = $_POST['jumlah'];
    $ket = $_POST['keterangan'];

   // Cek apakah stok dengan nama yang sama sudah ada
$cek = $mysqli->prepare("SELECT id, jumlah FROM stok WHERE nama = ?");
$cek->bind_param("s", $nama);
$cek->execute();
$hasil = $cek->get_result();

if ($hasil->num_rows > 0) {
    // Kalau ada, update jumlah
    $row = $hasil->fetch_assoc();
    $id = $row['id'];
    $jumlah_baru = $row['jumlah'] + $jumlah;

    $update = $mysqli->prepare("UPDATE stok SET jumlah = ?, keterangan = ? WHERE id = ?");
    $update->bind_param("isi", $jumlah_baru, $ket, $id);
    $update->execute();
} else {
    // Kalau belum ada, insert baru
    $stmt = $mysqli->prepare("INSERT INTO stok (nama, jumlah, keterangan) VALUES (?,?,?)");
    $stmt->bind_param("sis", $nama, $jumlah, $ket);
    $stmt->execute();
}

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Stok</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex bg-gray-100 min-h-screen">
  <?php include '../sidebar.php'; ?>
  <div class="flex-1 p-6">
    <h1 class="text-2xl font-bold mb-4">Tambah Stok</h1>
    <form method="post" class="bg-white p-6 rounded shadow w-full max-w-lg">
      <div class="mb-4">
        <label class="block mb-1">Nama</label>
        <input type="text" name="nama" required class="w-full border px-3 py-2 rounded">
      </div>
      <div class="mb-4">
        <label class="block mb-1">Jumlah</label>
        <input type="number" name="jumlah" required class="w-full border px-3 py-2 rounded">
      </div>
      <div class="mb-4">
        <label class="block mb-1">Keterangan</label>
        <textarea name="keterangan" class="w-full border px-3 py-2 rounded"></textarea>
      </div>
      <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>
  </div>
</body>
</html>
