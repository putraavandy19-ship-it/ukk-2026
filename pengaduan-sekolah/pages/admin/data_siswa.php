<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';
requireAdmin();

$conn = getConnection();
$error = $success = '';

// Tambah siswa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'tambah') {
        $nis      = (int)($_POST['nis'] ?? 0);
        $nama     = sanitize($_POST['nama'] ?? '');
        $kelas    = sanitize($_POST['kelas'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$nis || !$nama || !$kelas || !$password) {
            setFlash('error', 'Semua field wajib diisi!');
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("INSERT INTO siswa (nis, nama, kelas, password) VALUES (?,?,?,?)");
            $stmt->bind_param('isss', $nis, $nama, $kelas, $hash);
            if ($stmt->execute()) {
                setFlash('success', "Siswa $nama berhasil ditambahkan!");
            } else {
                setFlash('error', 'Gagal menambah siswa. NIS mungkin sudah ada!');
            }
            $stmt->close();
        }
        redirect('data_siswa.php');
    }
    if ($_POST['action'] === 'hapus') {
        $nis = (int)($_POST['nis'] ?? 0);
        $stmt = $conn->prepare("DELETE FROM siswa WHERE nis=?");
        $stmt->bind_param('i', $nis);
        $stmt->execute();
        $stmt->close();
        setFlash('success', 'Siswa berhasil dihapus!');
        redirect('data_siswa.php');
    }
}

$siswas = $conn->query("SELECT s.*, COUNT(ia.id_pelaporan) as jml_aspirasi 
    FROM siswa s LEFT JOIN input_aspirasi ia ON s.nis=ia.nis 
    GROUP BY s.nis ORDER BY s.nama ASC")->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Data Siswa – <?= APP_NAME ?></title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include '../../includes/sidebar_admin.php'; ?>
  <main class="main-content">
    <div class="topbar">
      <div><h3>🎓 Data Siswa</h3><p>Kelola akun siswa</p></div>
    </div>
    <div class="page-body">
      <?= showFlash() ?>
      <div style="display:grid;grid-template-columns:1fr 360px;gap:20px;align-items:start;">
        
        <!-- List Siswa -->
        <div class="card">
          <div class="card-header"><h4>Daftar Siswa (<?= count($siswas) ?>)</h4></div>
          <?php if (empty($siswas)): ?>
            <div class="empty-state"><div class="empty-icon">🎓</div><h4>Belum ada siswa</h4></div>
          <?php else: ?>
          <div class="table-wrap">
            <table>
              <thead><tr><th>NIS</th><th>Nama</th><th>Kelas</th><th>Aspirasi</th><th>Aksi</th></tr></thead>
              <tbody>
                <?php foreach ($siswas as $s): ?>
                <tr>
                  <td style="font-family:monospace;font-size:12px;"><?= $s['nis'] ?></td>
                  <td style="font-weight:600;"><?= htmlspecialchars($s['nama']) ?></td>
                  <td><?= $s['kelas'] ?></td>
                  <td><span style="background:var(--primary-l);color:var(--primary);padding:2px 8px;border-radius:20px;font-size:12px;font-weight:600;"><?= $s['jml_aspirasi'] ?></span></td>
                  <td>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus siswa ini?')">
                      <input type="hidden" name="action" value="hapus">
                      <input type="hidden" name="nis" value="<?= $s['nis'] ?>">
                      <button type="submit" class="btn btn-danger btn-sm">🗑 Hapus</button>
                    </form>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <?php endif; ?>
        </div>

        <!-- Form Tambah -->
        <div class="card">
          <div class="card-header"><h4>➕ Tambah Siswa</h4></div>
          <div class="card-body">
            <form method="POST">
              <input type="hidden" name="action" value="tambah">
              <div class="form-group">
                <label>NIS</label>
                <input type="number" name="nis" placeholder="Contoh: 1234567890" required>
              </div>
              <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Nama siswa" required>
              </div>
              <div class="form-group">
                <label>Kelas</label>
                <input type="text" name="kelas" placeholder="Contoh: XII RPL 1" required>
              </div>
              <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Password login siswa" required>
              </div>
              <button type="submit" class="btn btn-primary btn-full">➕ Tambah Siswa</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>
</body>
</html>
