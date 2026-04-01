<?php
// ============================================
// Kelola Aspirasi Admin (Umpan Balik + Status)
// ============================================
require_once '../../config/database.php';
require_once '../../includes/functions.php';
requireAdmin();

$conn = getConnection();

// Handle POST: update status dan feedback
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_aspirasi = (int)($_POST['id_aspirasi'] ?? 0);
    $status      = sanitize($_POST['status'] ?? '');
    $feedback    = sanitize($_POST['feedback'] ?? '');

    $validStatus = ['Menunggu', 'Proses', 'Selesai'];
    if ($id_aspirasi > 0 && in_array($status, $validStatus)) {
        $stmt = $conn->prepare("UPDATE aspirasi SET status=?, feedback=?, updated_at=NOW() WHERE id_aspirasi=?");
        $stmt->bind_param('ssi', $status, $feedback, $id_aspirasi);
        if ($stmt->execute()) {
            setFlash('success', "Aspirasi #$id_aspirasi berhasil diperbarui! Status: $status");
        } else {
            setFlash('error', 'Gagal memperbarui aspirasi!');
        }
        $stmt->close();
        redirect('kelola_aspirasi.php');
    }
}

// Ambil aspirasi yang akan dikelola (jika ada id di GET)
$selectedId  = (int)($_GET['id'] ?? 0);
$selectedRow = null;

if ($selectedId > 0) {
    $stmt = $conn->prepare("
        SELECT ia.*, a.status, a.feedback, a.updated_at,
               s.nama, s.kelas, k.ket_kategori
        FROM input_aspirasi ia
        JOIN aspirasi a ON ia.id_aspirasi = a.id_aspirasi
        JOIN siswa s ON ia.nis = s.nis
        JOIN kategori k ON ia.id_kategori = k.id_kategori
        WHERE a.id_aspirasi = ?
        LIMIT 1
    ");
    $stmt->bind_param('i', $selectedId);
    $stmt->execute();
    $selectedRow = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Semua aspirasi yang perlu dikelola (menunggu/proses)
$daftarKelola = getAspirasi($conn);
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Aspirasi – <?= APP_NAME ?></title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include '../../includes/sidebar_admin.php'; ?>

  <main class="main-content">
    <div class="topbar">
      <div>
        <h3>🔧 Kelola Aspirasi</h3>
        <p>Berikan umpan balik dan ubah status penyelesaian</p>
      </div>
    </div>

    <div class="page-body">
      <?= showFlash() ?>

      <?php if ($selectedRow): ?>
      <!-- Panel Kelola -->
      <div class="card" style="margin-bottom:24px; border-left:4px solid var(--primary);">
        <div class="card-header">
          <h4>📝 Kelola Aspirasi #<?= $selectedRow['id_aspirasi'] ?></h4>
          <a href="kelola_aspirasi.php" class="btn btn-outline btn-sm">✕ Tutup</a>
        </div>
        <div class="card-body">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">

            <!-- Detail Aspirasi -->
            <div>
              <h5 style="margin-bottom:14px;font-size:14px;color:var(--gray);text-transform:uppercase;letter-spacing:.5px;">Detail Laporan</h5>
              <div class="detail-box">
                <div class="detail-row">
                  <span class="label">👤 Siswa</span>
                  <span class="value"><?= htmlspecialchars($selectedRow['nama']) ?></span>
                </div>
                <div class="detail-row">
                  <span class="label">🎓 Kelas</span>
                  <span class="value"><?= $selectedRow['kelas'] ?></span>
                </div>
                <div class="detail-row">
                  <span class="label">🏷️ Kategori</span>
                  <span class="value"><?= htmlspecialchars($selectedRow['ket_kategori']) ?></span>
                </div>
                <div class="detail-row">
                  <span class="label">📍 Lokasi</span>
                  <span class="value"><?= htmlspecialchars($selectedRow['lokasi']) ?></span>
                </div>
                <div class="detail-row">
                  <span class="label">📋 Keterangan</span>
                  <span class="value"><?= htmlspecialchars($selectedRow['ket']) ?></span>
                </div>
                <div class="detail-row">
                  <span class="label">📅 Tanggal</span>
                  <span class="value"><?= formatTanggal($selectedRow['created_at']) ?></span>
                </div>
                <div class="detail-row">
                  <span class="label">Status Saat Ini</span>
                  <span class="value"><?= badgeStatus($selectedRow['status']) ?></span>
                </div>
              </div>
            </div>

            <!-- Form Update -->
            <div>
              <h5 style="margin-bottom:14px;font-size:14px;color:var(--gray);text-transform:uppercase;letter-spacing:.5px;">Tindakan Admin</h5>
              <form method="POST" action="">
                <input type="hidden" name="id_aspirasi" value="<?= $selectedRow['id_aspirasi'] ?>">

                <div class="form-group">
                  <label>Status Penyelesaian</label>
                  <select name="status" required>
                    <option value="Menunggu" <?= $selectedRow['status']==='Menunggu'?'selected':'' ?>>⏳ Menunggu</option>
                    <option value="Proses"   <?= $selectedRow['status']==='Proses'?'selected':'' ?>>🔧 Proses</option>
                    <option value="Selesai"  <?= $selectedRow['status']==='Selesai'?'selected':'' ?>>✅ Selesai</option>
                  </select>
                </div>

                <div class="form-group">
                  <label>Umpan Balik untuk Siswa</label>
                  <textarea name="feedback" rows="5" placeholder="Tulis umpan balik atau perkembangan penanganan aspirasi ini..."><?= htmlspecialchars($selectedRow['feedback'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn btn-success btn-full">
                  💾 Simpan Perubahan
                </button>
              </form>
            </div>

          </div>
        </div>
      </div>
      <?php endif; ?>

      <!-- Daftar Semua Aspirasi -->
      <div class="card">
        <div class="card-header">
          <h4>📋 Semua Aspirasi (<?= count($daftarKelola) ?>)</h4>
        </div>
        <?php if (empty($daftarKelola)): ?>
          <div class="empty-state">
            <div class="empty-icon">🎉</div>
            <h4>Tidak Ada Aspirasi</h4>
            <p>Belum ada aspirasi yang masuk</p>
          </div>
        <?php else: ?>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>#</th>
                  <th>Siswa</th>
                  <th>Kategori</th>
                  <th>Lokasi</th>
                  <th>Status</th>
                  <th>Umpan Balik</th>
                  <th>Tanggal</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($daftarKelola as $i => $r): ?>
                <tr <?= $selectedId==$r['id_aspirasi']?'style="background:var(--primary-l);"':'' ?>>
                  <td style="color:var(--gray);font-size:12px;"><?= $i+1 ?></td>
                  <td>
                    <div style="font-weight:600;font-size:13px;"><?= htmlspecialchars($r['nama']) ?></div>
                    <div style="font-size:11px;color:var(--gray);"><?= $r['kelas'] ?></div>
                  </td>
                  <td>
                    <span style="font-size:11px;background:var(--primary-l);color:var(--primary);padding:2px 8px;border-radius:20px;font-weight:600;">
                      <?= htmlspecialchars($r['ket_kategori']) ?>
                    </span>
                  </td>
                  <td style="font-size:12px;"><?= htmlspecialchars($r['lokasi']) ?></td>
                  <td><?= badgeStatus($r['status']) ?></td>
                  <td style="font-size:12px;color:var(--gray);max-width:160px;">
                    <?= $r['feedback'] ? htmlspecialchars(mb_strimwidth($r['feedback'], 0, 50, '...')) : '<em style="color:var(--gray-l)">-</em>' ?>
                  </td>
                  <td style="font-size:11px;color:var(--gray);white-space:nowrap;"><?= formatTanggal($r['created_at']) ?></td>
                  <td>
                    <a href="kelola_aspirasi.php?id=<?= $r['id_aspirasi'] ?>" class="btn btn-primary btn-sm">✏️ Kelola</a>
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
