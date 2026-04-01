<?php
// ============================================
// Logout Handler - SIAPAS
// ============================================
require_once 'config/database.php';

// Hapus semua session
$_SESSION = [];
session_destroy();

// Redirect ke halaman login
header("Location: index.php?msg=logged_out");
exit();
