<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';
requireAdmin();
$conn = getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['action'] === 'tambah') {
        $ket = sanitize($_POST['ket_kategori'] ?? '');
        if ($ket) {
            $stmt = $conn->prepare("INSERT INTO kategori (ket_kategori) VALUES (?)");
            $stmt->bind_param('s', $ket);
            $stmt->execute() ? setFlash('success',"Kategori '$ket' ditambahkan!") : setFlash('error','Gagal!');
            $stmt->close();
        }
    }
    if ($_POST['action'] === 'hapus') {
        $id = (int)$_POST['id_kategori'];
        $stmt = $conn->prepare("DELETE FROM kategori WHERE id_kategori=?");
        $stmt->bind_param('i',$id);
        $stmt->execute() ? setFlash('success','Kategori dihapus!') : setFlash('error','Gagal hapus!');
        $stmt->close();
    }
    redirect('data_kategori.php');
}

$kategoriList = $conn->query("SELECT k.*, COUNT(ia.id_pelaporan) as jml FROM kategori k LEFT JOIN input_aspirasi ia ON k.id_kategori=ia.id_kategori GROUP BY k.id_kategori ORDER BY k.ket_kategori ASC")->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Kategori – <?= APP_NAME ?></title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="app-layout">
  <?php include '../../includes/sidebar_admin.php'; ?>
  <main class="main-content">
    <div class="topbar"><div><h3>🏷️ Kategori Sarana</h3><p>Kelola kategori aspirasi</p></div></div>
    <div class="page-body">
      <?= showFlash() ?>
      <div style="display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start;">
        <div class="card">
          <div class="card-header"><h4>Daftar Kategori (<?= count($kategoriList) ?>)</h4></div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>#</th><th>Nama Kategori</th><th>Jml Aspirasi</th><th>Aksi</th></tr></thead>
              <tbody>
                <?php foreach ($kategoriList as $i=>$k): ?>
                <tr>
                  <td style="color:var(--gray);font-size:12px;"><?= $i+1 ?></td>
                  <td style="font-weight:600;"><?= htmlspecialchars($k['ket_kategori']) ?></td>
                  <td><span style="background:var(--primary-l);color:var(--primary);padding:2px 8px;border-radius:20px;font-size:12px;font-weight:600;"><?= $k['jml'] ?></span></td>
                  <td>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus kategori ini?')">
                      <input type="hidden" name="action" value="hapus">
                      <input type="hidden" name="id_kategori" value="<?= $k['id_kategori'] ?>">
                      <button type="submit" class="btn btn-danger btn-sm" <?= $k['jml']>0?'disabled title="Ada aspirasi terkait"':'' ?>>🗑 Hapus</button>
                    </form>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
        <div class="card">
          <div class="card-header"><h4>➕ Tambah Kategori</h4></div>
          <div class="card-body">
            <form method="POST">
              <input type="hidden" name="action" value="tambah">
              <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="ket_kategori" placeholder="cth: Toilet, Lab, dll" required maxlength="30">
              </div>
              <button type="submit" class="btn btn-primary btn-full">➕ Tambah</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>
</body>
</html>
