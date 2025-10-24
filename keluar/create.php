<?php
include '../config/koneksi.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $jumlah_keluar = (int) $_POST['jumlah'];
    $keterangan = $_POST['keterangan'];

    // 1️⃣ Cek apakah barang ada di stok
    $cek = $mysqli->prepare("SELECT * FROM stok WHERE nama = ?");
    $cek->bind_param("s", $nama);
    $cek->execute();
    $result = $cek->get_result();

    if ($result->num_rows > 0) {
        $barang = $result->fetch_assoc();
        $stok_sekarang = $barang['jumlah'];

        // 2️⃣ Hitung stok baru (kurangi)
        $stok_baru = $stok_sekarang - $jumlah_keluar;
        if ($stok_baru < 0) $stok_baru = 0;

        // 3️⃣ Update jumlah dan terpakai
        $terpakai_baru = $barang['terpakai'] + $jumlah_keluar;
        $update = $mysqli->prepare("UPDATE stok SET jumlah = ?, terpakai = ? WHERE id = ?");
        $update->bind_param("iii", $stok_baru, $terpakai_baru, $barang['id']);
        $update->execute();

    } else {
        echo "<script>alert('Barang belum terdaftar di stok! Tambahkan dulu di menu stok.'); window.location.href='../stok/index.php';</script>";
        exit;
    }

    // 4️⃣ Simpan data barang keluar
$stmt = $mysqli->prepare("INSERT INTO barang_keluar (nama, jumlah, keterangan) VALUES (?, ?, ?)");
$stmt->bind_param("sis", $nama, $jumlah_keluar, $keterangan);
$stmt->execute();


    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Barang Keluar</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
  <div class="max-w-2xl mx-auto bg-white p-8 mt-10 rounded-lg shadow-lg">
    <h1 class="text-2xl font-bold mb-6 text-center text-blue-700">Tambah Barang Keluar</h1>

    <form method="post" class="space-y-5">
      <div>
        <label class="block mb-2 font-semibold text-gray-700">Nama Barang</label>
        <input type="text" name="nama" required placeholder="Masukkan nama barang"
          class="w-full border border-gray-300 px-3 py-2 rounded-lg focus:outline-none focus:ring focus:ring-blue-300">
      </div>

      <div>
        <label class="block mb-2 font-semibold text-gray-700">Jumlah Keluar</label>
        <input type="number" name="jumlah" required placeholder="Masukkan jumlah keluar"
          class="w-full border border-gray-300 px-3 py-2 rounded-lg focus:outline-none focus:ring focus:ring-blue-300">
      </div>

      <div>
        <label class="block mb-2 font-semibold text-gray-700">Keterangan</label>
        <textarea name="keterangan" placeholder="Contoh: Barang dipakai untuk acara A"
          class="w-full border border-gray-300 px-3 py-2 rounded-lg focus:outline-none focus:ring focus:ring-blue-300"></textarea>
      </div>

      <div class="flex justify-between items-center">
        <a href="index.php" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg">Kembali</a>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow">
          Simpan
        </button>
      </div>
    </form>
  </div>
</body>
</html>
