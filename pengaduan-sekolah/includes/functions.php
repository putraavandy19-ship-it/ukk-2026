<?php
// ============================================
// Fungsi-fungsi Helper Aplikasi
// ============================================

require_once __DIR__ . '/../config/database.php';

/**
 * Sanitasi input untuk mencegah XSS
 * @param string $data
 * @return string
 */
function sanitize(string $data): string {
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * Redirect ke URL tertentu
 * @param string $url
 */
function redirect(string $url): void {
    header("Location: $url");
    exit();
}

/**
 * Cek apakah user sudah login sebagai admin
 */
function requireAdmin(): void {
    if (!isset($_SESSION['admin_id'])) {
        redirect('../index.php?msg=login_required');
    }
}

/**
 * Cek apakah user sudah login sebagai siswa
 */
function requireSiswa(): void {
    if (!isset($_SESSION['siswa_nis'])) {
        redirect('../index.php?msg=login_required');
    }
}

/**
 * Mengambil semua aspirasi dengan filter
 * @param mysqli $conn
 * @param array $filter ['tanggal','bulan','nis','kategori']
 * @return array
 */
function getAspirasi(mysqli $conn, array $filter = []): array {
    $sql = "SELECT ia.*, a.status, a.feedback, a.created_at as tgl_aspirasi,
                   s.nama, s.kelas, k.ket_kategori
            FROM input_aspirasi ia
            JOIN aspirasi a ON ia.id_aspirasi = a.id_aspirasi
            JOIN siswa s ON ia.nis = s.nis
            JOIN kategori k ON ia.id_kategori = k.id_kategori
            WHERE 1=1";
    $params = [];
    $types  = '';

    if (!empty($filter['tanggal'])) {
        $sql .= " AND DATE(ia.created_at) = ?";
        $params[] = $filter['tanggal'];
        $types   .= 's';
    }
    if (!empty($filter['bulan'])) {
        $sql .= " AND DATE_FORMAT(ia.created_at, '%Y-%m') = ?";
        $params[] = $filter['bulan'];
        $types   .= 's';
    }
    if (!empty($filter['nis'])) {
        $sql .= " AND ia.nis = ?";
        $params[] = (int)$filter['nis'];
        $types   .= 'i';
    }
    if (!empty($filter['kategori'])) {
        $sql .= " AND ia.id_kategori = ?";
        $params[] = (int)$filter['kategori'];
        $types   .= 'i';
    }

    $sql .= " ORDER BY ia.created_at DESC";

    $stmt = $conn->prepare($sql);
    if ($params) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $data   = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    $stmt->close();
    return $data;
}

/**
 * Mengambil semua kategori
 * @param mysqli $conn
 * @return array
 */
function getKategori(mysqli $conn): array {
    $result = $conn->query("SELECT * FROM kategori ORDER BY ket_kategori ASC");
    $data   = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    return $data;
}

/**
 * Mengambil aspirasi milik siswa tertentu
 * @param mysqli $conn
 * @param int $nis
 * @return array
 */
function getAspirasiSiswa(mysqli $conn, int $nis): array {
    return getAspirasi($conn, ['nis' => $nis]);
}

/**
 * Format badge status aspirasi (HTML)
 * @param string $status
 * @return string
 */
function badgeStatus(string $status): string {
    $map = [
        'Menunggu' => ['class' => 'badge-waiting',  'icon' => '⏳'],
        'Proses'   => ['class' => 'badge-process',  'icon' => '🔧'],
        'Selesai'  => ['class' => 'badge-done',     'icon' => '✅'],
    ];
    $info = $map[$status] ?? ['class' => 'badge-waiting', 'icon' => '❓'];
    return "<span class='badge {$info['class']}'>{$info['icon']} $status</span>";
}

/**
 * Format tanggal ke bahasa Indonesia
 * @param string $date
 * @return string
 */
function formatTanggal(string $date): string {
    $bulan = ['','Januari','Februari','Maret','April','Mei','Juni',
              'Juli','Agustus','September','Oktober','November','Desember'];
    $t = explode('-', date('Y-m-d', strtotime($date)));
    return $t[2] . ' ' . $bulan[(int)$t[1]] . ' ' . $t[0];
}

/**
 * Set flash message
 * @param string $type success|error|info
 * @param string $message
 */
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Tampilkan dan hapus flash message
 * @return string HTML
 */
function showFlash(): string {
    if (!isset($_SESSION['flash'])) return '';
    $f   = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $icons = ['success' => '✅', 'error' => '❌', 'info' => 'ℹ️'];
    $icon  = $icons[$f['type']] ?? 'ℹ️';
    return "<div class='flash flash-{$f['type']}'>{$icon} {$f['message']}</div>";
}
