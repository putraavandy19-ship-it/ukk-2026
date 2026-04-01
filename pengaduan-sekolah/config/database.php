<?php
// ============================================
// Konfigurasi Database
// Aplikasi Pengaduan Sarana Sekolah
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_pengaduan_sekolah');
define('APP_NAME', 'LOGIN');
define('APP_FULLNAME', 'Sistem Aspirasi & Pengaduan Sarana Sekolah');

/**
 * Fungsi koneksi database menggunakan MySQLi
 * @return mysqli
 */
function getConnection(): mysqli {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("<div style='font-family:monospace;background:#fee;padding:20px;border-radius:8px;color:#c00;'>
            <strong>Koneksi Database Gagal!</strong><br>
            Error: " . $conn->connect_error . "<br>
            Pastikan MySQL berjalan dan database sudah diimport.
        </div>");
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}

// Mulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
