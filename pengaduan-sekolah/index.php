<?php
// ============================================
// Halaman Login - SIAPAS
// ============================================
require_once 'config/database.php';
require_once 'includes/functions.php';

// Redirect jika sudah login
if (isset($_SESSION['admin_id'])) redirect('pages/admin/dashboard.php');
if (isset($_SESSION['siswa_nis'])) redirect('pages/siswa/dashboard.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role     = sanitize($_POST['role'] ?? 'siswa');
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username/NIS dan password tidak boleh kosong!';
    } else {
        $conn = getConnection();
        $hashed = md5($password); // Hash password dengan MD5

        if ($role === 'admin') {
            // Login Admin
            $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $admin = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($admin && $admin['password'] === $hashed) {
                $_SESSION['admin_id']   = $admin['id'];
                $_SESSION['admin_name'] = $admin['username'];
                redirect('pages/admin/dashboard.php');
            } else {
                $error = 'Username atau password admin salah!';
            }
        } else {
            // Login Siswa
            $nis  = (int)$username;
            $stmt = $conn->prepare("SELECT * FROM siswa WHERE nis = ? LIMIT 1");
            $stmt->bind_param('i', $nis);
            $stmt->execute();
            $siswa = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($siswa && $siswa['password'] === $hashed) {
                $_SESSION['siswa_nis']  = $siswa['nis'];
                $_SESSION['siswa_nama'] = $siswa['nama'];
                $_SESSION['siswa_kelas']= $siswa['kelas'];
                redirect('pages/siswa/dashboard.php');
            } else {
                $error = 'NIS atau password siswa salah!';
            }
        }
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login – <?= APP_NAME ?></title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
  .demo-info {
    margin-top:20px; padding:14px; background:#f0f9ff; border-radius:8px;
    border:1px solid #bae6fd; font-size:12px; color:#0369a1;
  }
  .demo-info strong { display:block; margin-bottom:6px; }
  .demo-info code {
    background:#e0f2fe; padding:2px 6px; border-radius:4px;
    font-family:monospace;
  }
</style>
</head>
<body>
<div class="auth-page">
  <div class="auth-box">
    <div class="auth-logo">
      <h1><?= APP_NAME ?></h1>
      <p><?= APP_FULLNAME ?></p>
    </div>

    <!-- Tab Role -->
    <div class="tab-switch">
      <button type="button" class="active" id="tab-siswa" onclick="switchRole('siswa')">Siswa</button>
      <button type="button" id="tab-admin" onclick="switchRole('admin')">Admin</button>
    </div>

    <?php if ($error): ?>
      <div class="flash flash-error">❌ <?= $error ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'login_required'): ?>
      <div class="flash flash-info">ℹ️ Silakan login terlebih dahulu.</div>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="hidden" name="role" id="role-input" value="siswa">

      <div class="form-group">
        <label id="label-username">NIS Siswa</label>
        <div class="input-icon-wrap">
          <input type="text" name="username" id="field-username"
                 placeholder="Masukkan NIS anda" required autocomplete="off">
        </div>
      </div>

      <div class="form-group">
        <label>Password</label>
        <div class="input-icon-wrap">        
          <input type="password" name="password" placeholder="Masukkan password" required>
        </div>
      </div>

      <button type="submit" class="btn btn-primary btn-full" style="margin-top:8px;">
        Masuk →
      </button>
    </form>

    
  </div>
</div>

<script>
function switchRole(role) {
  document.getElementById('role-input').value = role;
  document.getElementById('tab-siswa').classList.toggle('active', role === 'siswa');
  document.getElementById('tab-admin').classList.toggle('active', role === 'admin');
  document.getElementById('label-username').textContent = role === 'admin' ? 'Username Admin' : 'NIS Siswa';
  document.getElementById('field-username').placeholder  = role === 'admin' ? 'Masukkan username' : 'Masukkan NIS anda';
}
</script>
</body>
</html>