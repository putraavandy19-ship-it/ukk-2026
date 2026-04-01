<?php
// ============================================
// Halaman Form Aspirasi Siswa - SIAPAS
// Halaman utama 1 (Input Pengaduan)
// ============================================
require_once '../../config/database.php';
require_once '../../includes/functions.php';
requireSiswa();

$conn = getConnection();
$nis  = (int)$_SESSION['siswa_nis'];

// Handle Submit Aspirasi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_kategori = (int)($_POST['id_kategori'] ?? 0);
    $lokasi      = sanitize($_POST['lokasi'] ?? '');
    $ket         = sanitize($_POST['ket'] ?? '');

    // Validasi input
    $errors = [];
    if (!$id_kategori)    $errors[] = 'Kategori sarana wajib dipilih!';
    if (empty($lokasi))   $errors[] = 'Lokasi wajib diisi!';
    if (strlen($lokasi) > 50) $errors[] = 'Lokasi maksimal 50 karakter!';
    if (empty($ket))      $errors[] = 'Keterangan wajib diisi!';
    if (strlen($ket) > 200) $errors[] = 'Keterangan maksimal 200 karakter!';

    if (empty($errors)) {
        // Gunakan array untuk data aspirasi sebelum insert
        $dataAspirasi = [
            'status'      => 'Menunggu',
            'id_kategori' => $id_kategori,
            'feedback'    => null,
        ];

        // Insert ke tabel aspirasi
        $stmt = $conn->prepare("INSERT INTO aspirasi (status, id_kategori, feedback) VALUES (?,?,?)");
        $stmt->bind_param('sis', $dataAspirasi['status'], $dataAspirasi['id_kategori'], $dataAspirasi['feedback']);
        $stmt->execute();
        $id_aspirasi = $conn->insert_id;
        $stmt->close();

        // Insert ke tabel input_aspirasi
        $stmt2 = $conn->prepare("INSERT INTO input_aspirasi (nis, id_aspirasi, id_kategori, lokasi, ket) VALUES (?,?,?,?,?)");
        $stmt2->bind_param('iiiss', $nis, $id_aspirasi, $id_kategori, $lokasi, $ket);

        if ($stmt2->execute()) {
            setFlash('success', "✅ Aspirasi berhasil dikirim! ID Laporan: #$id_aspirasi. Kami akan segera menindaklanjuti.");
            redirect('form_aspirasi.php');
        } else {
            setFlash('error', 'Gagal mengirim aspirasi. Silakan coba lagi!');
        }
        $stmt2->close();
    } else {
        setFlash('error', implode('<br>', $errors));
    }
}

$kategoriList = getKategori($conn);
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Aspirasi – <?= APP_NAME ?></title>
<link rel="stylesheet" href="../../assets/css/style.css">
<style>
  .form-container {
    max-width: 680px;
  }
  .char-count {
    font-size: 11px; color: var(--gray); text-align:right; margin-top:4px;
  }
  .char-count.warn { color: var(--warning); }
  .char-count.danger { color: var(--danger); }

  .step-indicator {
    display:flex; gap:0; margin-bottom:28px; border-radius:10px; overflow:hidden;
    border:1px solid var(--border);
  }
  .step {
    flex:1; padding:12px 16px; text-align:center; font-size:12px;
    font-weight:600; background:var(--bg); color:var(--gray);
    border-right:1px solid var(--border);
  }
  .step:last-child { border-right:none; }
  .step.active { background:var(--primary); color:white; }
  .step.done   { background:var(--success-l); color:var(--success); }
</style>
</head>
<body>
<div class="app-layout">
  <?php include '../../includes/sidebar_siswa.php'; ?>

  <main class="main-content">
    <div class="topbar">
      <div>
        <h3>✏️ Form Aspirasi Siswa</h3>
        <p>Sampaikan pengaduan sarana dan prasarana sekolah</p>
      </div>
    </div>

    <div class="page-body">
      <?= showFlash() ?>

      <div class="form-container">

        <!-- Panduan -->
        <div class="card" style="margin-bottom:20px;border-left:4px solid var(--primary);">
          <div class="card-body" style="padding:16px 20px;">
            <h5 style="margin-bottom:8px;color:var(--primary);">ℹ️ Panduan Pengisian</h5>
            <ul style="margin-left:16px;font-size:13px;color:var(--gray);line-height:1.8;">
              <li>Pilih kategori sarana yang ingin dilaporkan</li>
              <li>Tuliskan lokasi sarana secara spesifik (gedung, lantai, ruang)</li>
              <li>Jelaskan keterangan permasalahan dengan detail dan jelas</li>
              <li>Aspirasi akan ditinjau dan diproses oleh admin</li>
            </ul>
          </div>
        </div>

        <!-- Form -->
        <div class="card">
          <div class="card-header">
            <h4>📝 Detail Aspirasi</h4>
            <span style="font-size:12px;color:var(--gray);">NIS: <?= $_SESSION['siswa_nis'] ?></span>
          </div>
          <div class="card-body">
            <form method="POST" action="" id="formAspirasi">

              <!-- Kategori -->
              <div class="form-group">
                <label>🏷️ Kategori Sarana <span style="color:var(--danger)">*</span></label>
                <select name="id_kategori" required onchange="updateIcon(this)">
                  <option value="">-- Pilih Kategori Sarana --</option>
                  <?php foreach ($kategoriList as $k): ?>
                  <option value="<?= $k['id_kategori'] ?>"><?= htmlspecialchars($k['ket_kategori']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <!-- Lokasi -->
              <div class="form-group">
                <label>📍 Lokasi Sarana <span style="color:var(--danger)">*</span></label>
                <input type="text" name="lokasi" id="lokasi"
                       placeholder="cth: Toilet Lantai 2 Gedung A / Lab Komputer / Ruang XII RPL 1"
                       maxlength="50" required
                       oninput="updateCharCount('lokasi','lokasi-count',50)">
                <div class="char-count" id="lokasi-count">0 / 50 karakter</div>
              </div>

              <!-- Keterangan -->
              <div class="form-group">
                <label>📋 Keterangan Masalah <span style="color:var(--danger)">*</span></label>
                <textarea name="ket" id="ket" rows="5"
                          placeholder="Jelaskan permasalahan secara detail. Contoh: Kran air rusak tidak bisa ditutup, sudah berlangsung 3 hari dan menyebabkan pemborosan air..."
                          maxlength="200" required
                          oninput="updateCharCount('ket','ket-count',200)"></textarea>
                <div class="char-count" id="ket-count">0 / 200 karakter</div>
              </div>

              <!-- Preview -->
              <div id="preview-box" style="display:none;background:var(--bg);border:1px solid var(--border);border-radius:8px;padding:16px;margin-bottom:20px;">
                <h6 style="font-size:12px;color:var(--gray);margin-bottom:10px;text-transform:uppercase;letter-spacing:.5px;">📋 Preview Aspirasi</h6>
                <div class="detail-row"><span class="label">Pelapor</span><span class="value"><?= htmlspecialchars($_SESSION['siswa_nama']) ?> (<?= $_SESSION['siswa_kelas'] ?>)</span></div>
                <div class="detail-row"><span class="label">Kategori</span><span class="value" id="preview-kategori">-</span></div>
                <div class="detail-row"><span class="label">Lokasi</span><span class="value" id="preview-lokasi">-</span></div>
                <div class="detail-row"><span class="label">Keterangan</span><span class="value" id="preview-ket">-</span></div>
              </div>

              <div style="display:flex;gap:12px;">
                <button type="button" class="btn btn-outline" onclick="togglePreview()">👁 Preview</button>
                <button type="submit" class="btn btn-primary btn-full">
                  📤 Kirim Aspirasi
                </button>
              </div>

            </form>
          </div>
        </div>
      </div><!-- /form-container -->
    </div>
  </main>
</div>

<script>
function updateCharCount(fieldId, countId, max) {
  const field = document.getElementById(fieldId);
  const count = document.getElementById(countId);
  const len = field.value.length;
  count.textContent = len + ' / ' + max + ' karakter';
  count.className = 'char-count';
  if (len > max * 0.85) count.classList.add('warn');
  if (len >= max) count.classList.add('danger');
}

function updateIcon(select) {
  document.getElementById('preview-kategori').textContent = select.options[select.selectedIndex].text;
}

let previewVisible = false;
function togglePreview() {
  const box = document.getElementById('preview-box');
  const lok = document.getElementById('lokasi').value;
  const ket = document.getElementById('ket').value;
  document.getElementById('preview-lokasi').textContent = lok || '-';
  document.getElementById('preview-ket').textContent    = ket || '-';
  previewVisible = !previewVisible;
  box.style.display = previewVisible ? 'block' : 'none';
}

// Live preview update
document.getElementById('lokasi').addEventListener('input', () => {
  if (previewVisible) document.getElementById('preview-lokasi').textContent = document.getElementById('lokasi').value || '-';
});
document.getElementById('ket').addEventListener('input', () => {
  if (previewVisible) document.getElementById('preview-ket').textContent = document.getElementById('ket').value || '-';
});
</script>
</body>
</html>
