<?php
// ============================================
// Dashboard Admin - SIAPAS
// ============================================
require_once '../../config/database.php';
require_once '../../includes/functions.php';
requireAdmin();

$conn = getConnection();

// Statistik utama
function getStat(mysqli $conn, string $sql): int {
    $r = $conn->query($sql);
    return (int)$r->fetch_row()[0];
}

$totalAspirasi = getStat($conn, "SELECT COUNT(*) FROM input_aspirasi");
$totalMenunggu = getStat($conn, "SELECT COUNT(*) FROM aspirasi WHERE status='Menunggu'");
$totalProses   = getStat($conn, "SELECT COUNT(*) FROM aspirasi WHERE status='Proses'");
$totalSelesai  = getStat($conn, "SELECT COUNT(*) FROM aspirasi WHERE status='Selesai'");
$totalSiswa    = getStat($conn, "SELECT COUNT(*) FROM siswa");

// 5 aspirasi terbaru
$recents = getAspirasi($conn);
$recents = array_slice($recents, 0, 5);

// Aspirasi per kategori (untuk progress)
$catResult = $conn->query("
    SELECT k.ket_kategori, COUNT(ia.id_pelaporan) as jumlah
    FROM kategori k
    LEFT JOIN input_aspirasi ia ON k.id_kategori = ia.id_kategori
    GROUP BY k.id_kategori
    ORDER BY jumlah DESC
    LIMIT 5
");
$perKategori = [];
while ($r = $catResult->fetch_assoc()) $perKategori[] = $r;

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin – <?= APP_NAME ?></title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include '../../includes/sidebar_admin.php'; ?>

  <main class="main-content">
    <div class="topbar">
      <div>
        <h3>Dashboard</h3>
        <p>Selamat datang, <?= htmlspecialchars($_SESSION['admin_name']) ?></p>
      </div>
      <div style="font-size:13px;color:var(--gray);">
        📅 <?= date('l, d F Y') ?>
      </div>
    </div>

    <div class="page-body">
      <?= showFlash() ?>

      <!-- Stats -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon blue">📋</div>
          <div>
            <div class="stat-label">Total Aspirasi</div>
            <div class="stat-value"><?= $totalAspirasi ?></div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon yellow">⏳</div>
          <div>
            <div class="stat-label">Menunggu</div>
            <div class="stat-value"><?= $totalMenunggu ?></div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon blue">🔧</div>
          <div>
            <div class="stat-label">Diproses</div>
            <div class="stat-value"><?= $totalProses ?></div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon green">✅</div>
          <div>
            <div class="stat-label">Selesai</div>
            <div class="stat-value"><?= $totalSelesai ?></div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon red">🎓</div>
          <div>
            <div class="stat-label">Siswa Terdaftar</div>
            <div class="stat-value"><?= $totalSiswa ?></div>
          </div>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start;">

        <!-- Aspirasi Terbaru -->
        <div class="card">
          <div class="card-header">
            <h4>📋 Aspirasi Terbaru</h4>
            <a href="list_aspirasi.php" class="btn btn-outline btn-sm">Lihat Semua</a>
          </div>
          <?php if (empty($recents)): ?>
            <div class="empty-state">
              <div class="empty-icon">📭</div>
              <h4>Belum Ada Aspirasi</h4>
              <p>Aspirasi dari siswa akan muncul di sini</p>
            </div>
          <?php else: ?>
            <div class="table-wrap">
              <table>
                <thead>
                  <tr>
                    <th>Siswa</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($recents as $r): ?>
                  <tr>
                    <td>
                      <div style="font-weight:600;"><?= htmlspecialchars($r['nama']) ?></div>
                      <div style="font-size:12px;color:var(--gray);"><?= $r['kelas'] ?></div>
                    </td>
                    <td><span style="font-size:12px;background:var(--primary-l);color:var(--primary);padding:3px 8px;border-radius:20px;font-weight:600;"><?= htmlspecialchars($r['ket_kategori']) ?></span></td>
                    <td style="font-size:13px;"><?= htmlspecialchars($r['lokasi']) ?></td>
                    <td><?= badgeStatus($r['status']) ?></td>
                    <td style="font-size:12px;color:var(--gray);"><?= formatTanggal($r['created_at']) ?></td>
                    <td>
                      <a href="kelola_aspirasi.php?id=<?= $r['id_aspirasi'] ?>" class="btn btn-primary btn-sm">Kelola</a>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>

        <!-- Top Kategori -->
        <div class="card">
          <div class="card-header">
            <h4>🏷️ Top Kategori</h4>
          </div>
          <div class="card-body">
            <?php if (empty($perKategori) || $perKategori[0]['jumlah'] == 0): ?>
              <p style="color:var(--gray);font-size:13px;">Belum ada data</p>
            <?php else: ?>
              <?php $max = $perKategori[0]['jumlah']; ?>
              <?php foreach ($perKategori as $k): ?>
              <div style="margin-bottom:16px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                  <span style="font-size:13px;font-weight:600;"><?= htmlspecialchars($k['ket_kategori']) ?></span>
                  <span style="font-size:13px;color:var(--gray);"><?= $k['jumlah'] ?></span>
                </div>
                <div class="progress">
                  <div class="progress-bar" style="width:<?= $max > 0 ? round($k['jumlah']/$max*100) : 0 ?>%"></div>
                </div>
              </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

      </div>
    </div><!-- /page-body -->
  </main>
</div>
</body>
</html>
