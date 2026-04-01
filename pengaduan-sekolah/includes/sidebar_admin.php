<?php
// Pastikan hanya bisa diakses dari dalam aplikasi
if (!defined('APP_NAME')) die('Direct access denied');

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-text">
      <h2>📢 <?= APP_NAME ?></h2>
      <p>Panel Administrator</p>
    </div>
  </div>

  <div class="sidebar-user">
    <div class="user-avatar">A</div>
    <div class="user-info">
      <div class="name"><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></div>
      <div class="role">Administrator</div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-label">Menu Utama</div>

    <a href="dashboard.php" class="nav-item <?= $currentPage==='dashboard.php'?'active':'' ?>">
      <span class="nav-icon">📊</span> Dashboard
    </a>

    <a href="list_aspirasi.php" class="nav-item <?= $currentPage==='list_aspirasi.php'?'active':'' ?>">
      <span class="nav-icon">📋</span> List Aspirasi
    </a>

    <a href="kelola_aspirasi.php" class="nav-item <?= $currentPage==='kelola_aspirasi.php'?'active':'' ?>">
      <span class="nav-icon">🔧</span> Kelola Aspirasi
    </a>

    <div class="nav-label">Data Master</div>

    <a href="data_siswa.php" class="nav-item <?= $currentPage==='data_siswa.php'?'active':'' ?>">
      <span class="nav-icon">🎓</span> Data Siswa
    </a>

    <a href="data_kategori.php" class="nav-item <?= $currentPage==='data_kategori.php'?'active':'' ?>">
      <span class="nav-icon">🏷️</span> Kategori
    </a>
  </nav>

  <div class="sidebar-footer">
    <a href="../../logout.php" class="btn btn-outline btn-full btn-sm">⬅ Logout</a>
  </div>
</aside>
