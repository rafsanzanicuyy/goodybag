<?php 
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
$current_page = basename($_SERVER['PHP_SELF']); 
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';
?>

<div class="w-64 bg-gray-900 text-white min-h-screen flex flex-col shadow-lg">
  <!-- Header Aplikasi -->
  <div class="bg-blue-600 text-white font-bold text-center py-4 text-lg tracking-wide">
    Gudang Goodybag 🎒
  </div>

  <!-- Profil Admin -->
  <div class="flex flex-col items-center py-6 border-b border-gray-700">
    <img src="/goodybag/img/user.png" alt="User" 
         class="w-16 h-16 rounded-full border-2 border-blue-500 shadow">
    <p class="mt-3 font-semibold"><?= htmlspecialchars($username) ?></p>
    <p class="text-green-400 text-sm flex items-center gap-1">
      <i class="fas fa-circle text-xs"></i> Online
    </p>
  </div>

  <!-- Menu -->
  <nav class="flex-1 px-4 py-4 overflow-y-auto">
    <p class="text-gray-400 text-xs uppercase mb-2">Main Menu</p>

    <a href="/goodybag/dashboard.php" 
       class="flex items-center gap-2 px-3 py-2 rounded hover:bg-gray-700 <?= $current_page=='dashboard.php' ? 'bg-gray-700' : '' ?>">
      <i class="fas fa-home w-5"></i> Dashboard
    </a>

    <a href="/goodybag/stok/index.php" 
       class="flex items-center gap-2 px-3 py-2 rounded hover:bg-gray-700 <?= $current_page=='index.php' && strpos($_SERVER['PHP_SELF'],'stok')!==false ? 'bg-gray-700' : '' ?>">
      <i class="fas fa-box-open w-5"></i> Stok Goodybag
    </a>

    <a href="/goodybag/keluar/index.php" 
       class="flex items-center gap-2 px-3 py-2 rounded hover:bg-gray-700 <?= $current_page=='index.php' && strpos($_SERVER['PHP_SELF'],'keluar')!==false ? 'bg-gray-700' : '' ?>">
      <i class="fas fa-upload w-5"></i> Barang Keluar
    </a>

    <p class="text-gray-400 text-xs uppercase mt-6 mb-2">Lanjutan</p>
    <a href="/goodybag/auth/logout.php" 
       onclick="return confirm('Anda yakin ingin logout?');"
       class="flex items-center gap-2 px-3 py-2 rounded hover:bg-gray-700 text-red-400">
      <i class="fas fa-sign-out-alt w-5"></i> Keluar
    </a>
  </nav>
</div>

<!-- Tambahkan FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
