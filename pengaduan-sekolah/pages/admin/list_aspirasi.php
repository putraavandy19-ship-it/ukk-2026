<?php
// ============================================
// List Aspirasi Admin - SIAPAS
// ============================================
require_once '../../config/database.php';
require_once '../../includes/functions.php';
requireAdmin();

$conn = getConnection();

// Ambil filter dari GET
$filter = [
    'tanggal'  => sanitize($_GET['tanggal']  ?? ''),
    'bulan'    => sanitize($_GET['bulan']    ?? ''),
    'nis'      => sanitize($_GET['nis']      ?? ''),
    'kategori' => sanitize($_GET['kategori'] ?? ''),
];

$data      = getAspirasi($conn, $filter);
$kategoriList = getKategori($conn);

$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>List Aspirasi – <?= APP_NAME ?></title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include '../../includes/sidebar_admin.php'; ?>

  <main class="main-content">
    <div class="topbar">
      <div>
        <h3>📋 List Aspirasi</h3>
        <p>Semua aspirasi dari seluruh siswa</p>
      </div>
    </div>

    <div class="page-body">
      <?= showFlash() ?>

      <!-- Filter -->
      <div class="card" style="margin-bottom:20px;">
        <div class="card-header"><h4>🔍 Filter Aspirasi</h4></div>
        <div class="card-body">
          <form method="GET" action="">
            <div class="filter-bar">
              <div class="form-group">
                <label>Per Tanggal</label>
                <input type="date" name="tanggal" value="<?= $filter['tanggal'] ?>">
              </div>
              <div class="form-group">
                <label>Per Bulan</label>
                <input type="month" name="bulan" value="<?= $filter['bulan'] ?>">
              </div>
              <div class="form-group">
                <label>NIS Siswa</label>
                <input type="number" name="nis" placeholder="Cari NIS..." value="<?= $filter['nis'] ?>">
              </div>
              <div class="form-group">
                <label>Kategori</label>
                <select name="kategori">
                  <option value="">Semua Kategori</option>
                  <?php foreach ($kategoriList as $k): ?>
                  <option value="<?= $k['id_kategori'] ?>" <?= $filter['kategori']==$k['id_kategori']?'selected':'' ?>>
                    <?= htmlspecialchars($k['ket_kategori']) ?>
                  </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="form-group" style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-primary">🔍 Filter</button>
                <a href="list_aspirasi.php" class="btn btn-outline">↺ Reset</a>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Table -->
      <div class="card">
        <div class="card-header">
          <h4>Menampilkan <?= count($data) ?> Aspirasi</h4>
          <a href="kelola_aspirasi.php" class="btn btn-primary btn-sm">🔧 Kelola Aspirasi</a>
        </div>
        <?php if (empty($data)): ?>
          <div class="empty-state">
            <div class="empty-icon">📭</div>
            <h4>Tidak Ada Data</h4>
            <p>Tidak ada aspirasi yang sesuai filter</p>
          </div>
        <?php else: ?>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>#</th>
                  <th>NIS</th>
                  <th>Nama Siswa</th>
                  <th>Kelas</th>
                  <th>Kategori</th>
                  <th>Lokasi</th>
                  <th>Keterangan</th>
                  <th>Status</th>
                  <th>Tanggal</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($data as $i => $r): ?>
                <tr>
                  <td style="color:var(--gray);font-size:12px;"><?= $i+1 ?></td>
                  <td style="font-family:monospace;font-size:12px;"><?= $r['nis'] ?></td>
                  <td style="font-weight:600;"><?= htmlspecialchars($r['nama']) ?></td>
                  <td style="font-size:12px;"><?= $r['kelas'] ?></td>
                  <td>
                    <span style="font-size:12px;background:var(--primary-l);color:var(--primary);padding:3px 8px;border-radius:20px;font-weight:600;">
                      <?= htmlspecialchars($r['ket_kategori']) ?>
                    </span>
                  </td>
                  <td style="font-size:13px;max-width:140px;"><?= htmlspecialchars($r['lokasi']) ?></td>
                  <td style="font-size:12px;color:var(--gray);max-width:180px;">
                    <?= htmlspecialchars(mb_strimwidth($r['ket'], 0, 60, '...')) ?>
                  </td>
                  <td><?= badgeStatus($r['status']) ?></td>
                  <td style="font-size:12px;color:var(--gray);white-space:nowrap;"><?= formatTanggal($r['created_at']) ?></td>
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
    </div>
  </main>
</div>
</body>
</html>
