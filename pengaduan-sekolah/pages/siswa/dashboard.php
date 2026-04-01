<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';
requireSiswa();

$conn = getConnection();
$nis  = (int)$_SESSION['siswa_nis'];

$aspirasiku = getAspirasiSiswa($conn, $nis);

// Hitung per status
$counts = ['Menunggu'=>0,'Proses'=>0,'Selesai'=>0];
foreach ($aspirasiku as $a) $counts[$a['status']] = ($counts[$a['status']] ?? 0) + 1;

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Beranda Siswa – <?= APP_NAME ?></title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include '../../includes/sidebar_siswa.php'; ?>
  <main class="main-content">
    <div class="topbar">
      <div>
        <h3>🏠 Beranda</h3>
        <p>Halo, <?= htmlspecialchars($_SESSION['siswa_nama']) ?>!</p>
      </div>
      <a href="form_aspirasi.php" class="btn btn-primary">✏️ Buat Aspirasi Baru</a>
    </div>
    <div class="page-body">
      <?= showFlash() ?>

      <!-- Stats -->
      <div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:24px;">
        <div class="stat-card">
          <div class="stat-icon yellow">⏳</div>
          <div><div class="stat-label">Menunggu</div><div class="stat-value"><?= $counts['Menunggu'] ?></div></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon blue">🔧</div>
          <div><div class="stat-label">Diproses</div><div class="stat-value"><?= $counts['Proses'] ?></div></div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green">✅</div>
          <div><div class="stat-label">Selesai</div><div class="stat-value"><?= $counts['Selesai'] ?></div></div>
        </div>
      </div>

      <!-- Aspirasi Terbaru -->
      <div class="card">
        <div class="card-header">
          <h4>📋 Aspirasi Saya (<?= count($aspirasiku) ?>)</h4>
          <a href="histori_aspirasi.php" class="btn btn-outline btn-sm">Lihat Histori</a>
        </div>
        <?php if (empty($aspirasiku)): ?>
          <div class="empty-state">
            <div class="empty-icon">📝</div>
            <h4>Belum Ada Aspirasi</h4>
            <p>Klik tombol "Buat Aspirasi Baru" untuk menyampaikan pengaduan sarana sekolah</p>
            <a href="form_aspirasi.php" class="btn btn-primary" style="margin-top:16px;">✏️ Buat Aspirasi</a>
          </div>
        <?php else: ?>
          <div class="table-wrap">
            <table>
              <thead>
                <tr><th>Kategori</th><th>Lokasi</th><th>Keterangan</th><th>Status</th><th>Umpan Balik</th><th>Tanggal</th></tr>
              </thead>
              <tbody>
                <?php foreach (array_slice($aspirasiku,0,5) as $r): ?>
                <tr>
                  <td><span style="font-size:12px;background:var(--primary-l);color:var(--primary);padding:3px 8px;border-radius:20px;font-weight:600;"><?= htmlspecialchars($r['ket_kategori']) ?></span></td>
                  <td style="font-size:13px;"><?= htmlspecialchars($r['lokasi']) ?></td>
                  <td style="font-size:12px;color:var(--gray);max-width:200px;"><?= htmlspecialchars(mb_strimwidth($r['ket'],0,60,'...')) ?></td>
                  <td><?= badgeStatus($r['status']) ?></td>
                  <td style="font-size:12px;max-width:180px;">
                    <?= $r['feedback'] ? htmlspecialchars(mb_strimwidth($r['feedback'],0,60,'...')) : '<em style="color:var(--gray-l)">Menunggu respon</em>' ?>
                  </td>
                  <td style="font-size:12px;color:var(--gray);"><?= formatTanggal($r['created_at']) ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </main>
</div>
</body>
</html>
