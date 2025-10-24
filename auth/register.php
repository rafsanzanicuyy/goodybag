<?php
session_start();
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'];
    $user = $_POST['username'];
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $mysqli->prepare("INSERT INTO users (fullname, username, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $fullname, $user, $pass);

    if ($stmt->execute()) {
        header("Location: login.php");
        exit;
    } else {
        $error = "Pendaftaran gagal, coba username lain.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <link rel="icon" type="img/png" href="img/univ.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="flex items-center justify-center min-h-screen bg-cover bg-center bg-no-repeat"
      style="background-image: url('../img/bg.jpg')">

  <div class="bg-white/90 backdrop-blur p-8 rounded-xl shadow-md w-96">
    <!-- Logo -->
    <div class="flex flex-col items-center mb-6">
      <img src="../img/univ.png" alt="Logo" class="w-20 h-20 mb-3">
      <h2 class="font-bold text-lg">UNIVERSITAS PERTAHANAN</h2>
    </div>

    <?php if(isset($error)) echo "<p class='text-red-500 text-sm mb-3'>$error</p>"; ?>

    <form method="post">
      <div class="relative mb-4">
        <input type="text" name="fullname" placeholder="Nama Lengkap" required
               class="w-full border rounded px-10 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <i class="fa fa-user absolute left-3 top-3 text-gray-400"></i>
      </div>

      <div class="relative mb-4">
        <input type="text" name="username" placeholder="Nama Pengguna" required
               class="w-full border rounded px-10 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <i class="fa fa-user absolute left-3 top-3 text-gray-400"></i>
      </div>

      <div class="relative mb-4">
        <input type="password" name="password" placeholder="Kata Sandi" required
               class="w-full border rounded px-10 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <i class="fa fa-lock absolute left-3 top-3 text-gray-400"></i>
      </div>

      <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded">
        Daftar Sekarang
      </button>
    </form>

    <div class="text-center my-3 text-gray-400 text-sm">- ATAU -</div>

    <a href="login.php" class="block w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded text-center">
      <i class="fa fa-sign-in-alt"></i> Sudah mempunyai akun ? Masuk
    </a>
  </div>
</body>
</html>
