-- ============================================
-- DATABASE: Aplikasi Pengaduan Sarana Sekolah
-- UKK RPL 2025/2026 - Paket 3
-- ============================================

CREATE DATABASE IF NOT EXISTS db_pengaduan_sekolah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_pengaduan_sekolah;

-- Tabel Admin
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Siswa
CREATE TABLE siswa (
    nis INT(10) NOT NULL PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(10) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Kategori
CREATE TABLE kategori (
    id_kategori INT(5) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    ket_kategori VARCHAR(30) NOT NULL
);

-- Tabel Aspirasi
CREATE TABLE aspirasi (
    id_aspirasi INT(5) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    status ENUM('Menunggu','Proses','Selesai') NOT NULL DEFAULT 'Menunggu',
    id_kategori INT(5) NOT NULL,
    feedback TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
);

-- Tabel Input Aspirasi
CREATE TABLE input_aspirasi (
    id_pelaporan INT(5) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nis INT(10) NOT NULL,
    id_aspirasi INT(5) NOT NULL,
    id_kategori INT(5) NOT NULL,
    lokasi VARCHAR(50) NOT NULL,
    ket VARCHAR(200) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (nis) REFERENCES siswa(nis),
    FOREIGN KEY (id_aspirasi) REFERENCES aspirasi(id_aspirasi),
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
);

-- ============================================
-- DATA AWAL (SEED)
-- ============================================

-- Admin default (password: admin123)
INSERT INTO admin (username, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Kategori sarana
INSERT INTO kategori (ket_kategori) VALUES
('Toilet'),
('Laboratorium'),
('Perpustakaan'),
('Lapangan Olahraga'),
('Ruang Kelas'),
('Kantin'),
('Aula'),
('Mushola'),
('Parkiran'),
('Lainnya');

-- Siswa contoh (password: siswa123)
INSERT INTO siswa (nis, nama, kelas, password) VALUES
(1234567890, 'Ahmad Fauzi', 'XII RPL 1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(1234567891, 'Budi Santoso', 'XII RPL 2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(1234567892, 'Citra Dewi', 'XII RPL 1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Aspirasi contoh
INSERT INTO aspirasi (status, id_kategori, feedback) VALUES
('Menunggu', 1, NULL),
('Proses', 2, 'Sedang dalam perbaikan oleh tim teknisi'),
('Selesai', 5, 'Sudah diperbaiki dan siap digunakan');

-- Input aspirasi contoh
INSERT INTO input_aspirasi (nis, id_aspirasi, id_kategori, lokasi, ket) VALUES
(1234567890, 1, 1, 'Toilet Lantai 2 Gedung A', 'Kran air rusak dan pintu tidak bisa dikunci'),
(1234567891, 2, 2, 'Lab Komputer', 'AC mati dan beberapa komputer tidak bisa menyala'),
(1234567892, 3, 5, 'Ruang XII RPL 1', 'Proyektor rusak dan papan tulis sudah tidak layak');
