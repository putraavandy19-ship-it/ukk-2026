<?php
if (!defined('APP_NAME')) die('Direct access denied');
$currentPage = basename($_SERVER['PHP_SELF']);
$initial = strtoupper(substr($_SESSION['siswa_nama'] ?? 'S', 0, 1));
?>
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-text">
      <h2>📢 <?= APP_NAME ?></h2>
      <p>Portal Siswa</p>
    </div>
  </div>

  <div class="sidebar-user">
    <div class="user-avatar"><?= $initial ?></div>
    <div class="user-info">
      <div class="name"><?= htmlspecialchars($_SESSION['siswa_nama'] ?? '') ?></div>
      <div class="role"><?= htmlspecialchars($_SESSION['siswa_kelas'] ?? '') ?> · NIS <?= $_SESSION['siswa_nis'] ?? '' ?></div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-label">Menu</div>

    <a href="dashboard.php" class="nav-item <?= $currentPage==='dashboard.php'?'active':'' ?>">
      <span class="nav-icon">🏠</span> Beranda
    </a>

    <a href="form_aspirasi.php" class="nav-item <?= $currentPage==='form_aspirasi.php'?'active':'' ?>">
      <span class="nav-icon">✏️</span> Buat Aspirasi
    </a>

    <a href="histori_aspirasi.php" class="nav-item <?= $currentPage==='histori_aspirasi.php'?'active':'' ?>">
      <span class="nav-icon">📜</span> Histori Aspirasi
    </a>
  </nav>

  <div class="sidebar-footer">
    <a href="../../logout.php" class="btn btn-outline btn-full btn-sm">⬅ Logout</a>
  </div>
</aside>
