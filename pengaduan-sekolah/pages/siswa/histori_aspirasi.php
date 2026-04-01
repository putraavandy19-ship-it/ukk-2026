<?php
// ============================================
// Histori & Umpan Balik Aspirasi Siswa
// Halaman utama 2 (Output + Feedback)
// ============================================
require_once '../../config/database.php';
require_once '../../includes/functions.php';
requireSiswa();

$conn = getConnection();
$nis  = (int)$_SESSION['siswa_nis'];

$aspirasiku = getAspirasiSiswa($conn, $nis);
$conn->close();

// Detail view jika ada id
$detailId = (int)($_GET['id'] ?? 0);
$detail   = null;
if ($detailId > 0) {
    foreach ($aspirasiku as $a) {
        if ($a['id_aspirasi'] == $detailId) { $detail = $a; break; }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Histori Aspirasi – <?= APP_NAME ?></title>
<link rel="stylesheet" href="../../assets/css/style.css">
<style>
.aspiration-card {
  border:1px solid var(--border); border-radius:var(--radius);
  padding:18px 20px; margin-bottom:12px; background:var(--white);
  transition:.2s; cursor:pointer;
  display:grid; grid-template-columns:1fr auto; gap:12px; align-items:start;
}
.aspiration-card:hover { border-color:var(--primary); box-shadow:0 0 0 3px var(--primary-l); }
.aspiration-card.selected { border-color:var(--primary); background:var(--primary-l); }
.aspiration-card .cat-tag {
  font-size:11px; font-weight:700; background:var(--primary-l);
  color:var(--primary); padding:3px 10px; border-radius:20px;
  display:inline-block; margin-bottom:6px;
}
.aspiration-card .title { font-weight:700; font-size:14px; margin-bottom:4px; }
.aspiration-card .meta  { font-size:12px; color:var(--gray); }

.detail-panel {
  position:sticky; top:80px;
}

.status-timeline {
  display:flex; gap:0; margin:20px 0;
}
.st-item {
  flex:1; text-align:center; position:relative;
}
.st-item::after {
  content:''; position:absolute; top:16px; left:50%; width:100%;
  height:2px; background:var(--border);
}
.st-item:last-child::after { display:none; }
.st-dot {
  width:34px; height:34px; border-radius:50%;
  background:var(--border); color:white; font-size:14px;
  display:flex; align-items:center; justify-content:center;
  margin:0 auto 8px; position:relative; z-index:1;
  transition:.3s;
}
.st-dot.active { background:var(--primary); box-shadow:0 0 0 4px var(--primary-l); }
.st-dot.done   { background:var(--success); box-shadow:0 0 0 4px var(--success-l); }
.st-label { font-size:11px; font-weight:600; color:var(--gray); }
.st-label.active { color:var(--primary); }
.st-label.done   { color:var(--success); }
</style>
</head>
<body>
<div class="app-layout">
  <?php include '../../includes/sidebar_siswa.php'; ?>

  <main class="main-content">
    <div class="topbar">
      <div>
        <h3>📜 Histori Aspirasi</h3>
        <p>Pantau status dan umpan balik aspirasi Anda</p>
      </div>
      <a href="form_aspirasi.php" class="btn btn-primary btn-sm">+ Aspirasi Baru</a>
    </div>

    <div class="page-body">
      <?= showFlash() ?>

      <?php if (empty($aspirasiku)): ?>
        <div class="empty-state" style="padding:80px 20px;">
          <div class="empty-icon">📝</div>
          <h4>Belum Ada Aspirasi</h4>
          <p>Anda belum pernah mengirimkan aspirasi</p>
          <a href="form_aspirasi.php" class="btn btn-primary" style="margin-top:20px;">✏️ Buat Aspirasi Pertama</a>
        </div>
      <?php else: ?>

        <div style="display:grid;grid-template-columns:1fr <?= $detail?'400px':'0' ?>;gap:20px;align-items:start;">

          <!-- List Aspirasi -->
          <div>
            <div style="font-size:13px;color:var(--gray);margin-bottom:14px;font-weight:500;">
              Total <?= count($aspirasiku) ?> aspirasi – klik untuk melihat detail dan umpan balik
            </div>

            <?php foreach ($aspirasiku as $a): ?>
            <a href="histori_aspirasi.php?id=<?= $a['id_aspirasi'] ?>"
               class="aspiration-card <?= $detail && $detail['id_aspirasi']==$a['id_aspirasi']?'selected':'' ?>"
               style="text-decoration:none;color:inherit;">
              <div>
                <span class="cat-tag"><?= htmlspecialchars($a['ket_kategori']) ?></span>
                <div class="title">📍 <?= htmlspecialchars($a['lokasi']) ?></div>
                <div class="meta"><?= htmlspecialchars(mb_strimwidth($a['ket'],0,80,'...')) ?></div>
                <div class="meta" style="margin-top:6px;">📅 <?= formatTanggal($a['created_at']) ?></div>
              </div>
              <div><?= badgeStatus($a['status']) ?></div>
            </a>
            <?php endforeach; ?>
          </div>

          <!-- Detail Panel -->
          <?php if ($detail): ?>
          <div class="detail-panel">
            <div class="card">
              <div class="card-header">
                <h4>📄 Detail Aspirasi #<?= $detail['id_aspirasi'] ?></h4>
                <a href="histori_aspirasi.php" class="btn btn-outline btn-sm">✕</a>
              </div>
              <div class="card-body">

                <!-- Status Timeline -->
                <?php
                  $statusOrder = ['Menunggu','Proses','Selesai'];
                  $currentIdx  = array_search($detail['status'], $statusOrder);
                ?>
                <div class="status-timeline">
                  <?php foreach ($statusOrder as $idx => $s): ?>
                  <div class="st-item">
                    <div class="st-dot <?= $idx<$currentIdx?'done':($idx==$currentIdx?'active':'') ?>">
                      <?= $idx<$currentIdx?'✓':($idx==$currentIdx?'●':'○') ?>
                    </div>
                    <div class="st-label <?= $idx<$currentIdx?'done':($idx==$currentIdx?'active':'') ?>"><?= $s ?></div>
                  </div>
                  <?php endforeach; ?>
                </div>

                <!-- Detail Info -->
                <div class="detail-box" style="margin-bottom:16px;">
                  <div class="detail-row">
                    <span class="label">🏷️ Kategori</span>
                    <span class="value"><?= htmlspecialchars($detail['ket_kategori']) ?></span>
                  </div>
                  <div class="detail-row">
                    <span class="label">📍 Lokasi</span>
                    <span class="value"><?= htmlspecialchars($detail['lokasi']) ?></span>
                  </div>
                  <div class="detail-row">
                    <span class="label">📋 Keterangan</span>
                    <span class="value"><?= htmlspecialchars($detail['ket']) ?></span>
                  </div>
                  <div class="detail-row">
                    <span class="label">📅 Dilaporkan</span>
                    <span class="value"><?= formatTanggal($detail['created_at']) ?></span>
                  </div>
                  <div class="detail-row">
                    <span class="label">🔄 Status</span>
                    <span class="value"><?= badgeStatus($detail['status']) ?></span>
                  </div>
                </div>

                <!-- Umpan Balik -->
                <div>
                  <h5 style="font-size:13px;font-weight:700;margin-bottom:10px;color:var(--dark);">
                    💬 Umpan Balik Admin
                  </h5>
                  <?php if ($detail['feedback']): ?>
                    <div style="background:var(--success-l);border:1px solid #a7f3d0;border-radius:8px;padding:14px;">
                      <p style="font-size:13px;color:var(--success);font-weight:500;line-height:1.6;">
                        <?= htmlspecialchars($detail['feedback']) ?>
                      </p>
                    </div>
                  <?php else: ?>
                    <div style="background:var(--warning-l);border:1px solid #fde68a;border-radius:8px;padding:14px;text-align:center;">
                      <p style="font-size:13px;color:var(--warning);">⏳ Menunggu umpan balik dari admin</p>
                    </div>
                  <?php endif; ?>
                </div>

                <!-- Progres Info -->
                <div style="margin-top:16px;padding:12px;background:var(--bg);border-radius:8px;">
                  <h6 style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;color:var(--gray);margin-bottom:8px;">📈 Progres Perbaikan</h6>
                  <?php
                    $pct = ['Menunggu'=>0, 'Proses'=>50, 'Selesai'=>100][$detail['status']];
                  ?>
                  <div class="progress">
                    <div class="progress-bar" style="width:<?= $pct ?>%"></div>
                  </div>
                  <div style="display:flex;justify-content:space-between;margin-top:6px;font-size:11px;color:var(--gray);">
                    <span>Dilaporkan</span><span><?= $pct ?>%</span><span>Selesai</span>
                  </div>
                </div>

              </div>
            </div>
          </div>
          <?php endif; ?>

        </div>
      <?php endif; ?>
    </div>
  </main>
</div>
</body>
</html>
