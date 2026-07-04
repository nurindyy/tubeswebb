<?php
// =======================================================
// Konfigurasi Koneksi Database
// =======================================================
date_default_timezone_set('Asia/Jakarta');

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'db_posyandu';

$koneksi = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if (!$koneksi) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($koneksi, 'utf8mb4');

// =======================================================
// Konfigurasi Session & Remember Me
// =======================================================
define('SESSION_TIMEOUT', 30 * 60);      // Auto-logout setelah 30 menit tanpa aktivitas
define('REMEMBER_ME_DAYS', 30);          // Lama cookie "Ingat Saya" (hari)
define('REMEMBER_COOKIE_NAME', 'posyandu_remember');

// Mulai session di semua halaman yang meng-include file ini
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// -------------------------------------------------------
// Auto-login dari cookie "Ingat Saya" jika session belum ada
// -------------------------------------------------------
if (!isset($_SESSION['user_id']) && isset($_COOKIE[REMEMBER_COOKIE_NAME])) {
    $cookieValue = $_COOKIE[REMEMBER_COOKIE_NAME];
    $parts = explode(':', $cookieValue, 2);

    if (count($parts) === 2) {
        [$userId, $token] = $parts;
        $userId = (int)$userId;

        $stmt = mysqli_prepare($koneksi, "SELECT id, username, nama_lengkap, level, remember_token, remember_expiry
                                           FROM tb_user WHERE id = ? AND remember_token IS NOT NULL");
        mysqli_stmt_bind_param($stmt, 'i', $userId);
        mysqli_stmt_execute($stmt);
        $user = mysqli_stmt_get_result($stmt)->fetch_assoc();

        if ($user && strtotime($user['remember_expiry']) > time() && hash_equals($user['remember_token'], hash('sha256', $token))) {
            // Token valid -> buat session baru (regenerasi token untuk keamanan)
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['level'] = $user['level'];
            $_SESSION['last_activity'] = time();

            $newToken = bin2hex(random_bytes(32));
            $newExpiry = date('Y-m-d H:i:s', time() + REMEMBER_ME_DAYS * 86400);
            $stmtU = mysqli_prepare($koneksi, "UPDATE tb_user SET remember_token = ?, remember_expiry = ? WHERE id = ?");
            $hashedNew = hash('sha256', $newToken);
            mysqli_stmt_bind_param($stmtU, 'ssi', $hashedNew, $newExpiry, $user['id']);
            mysqli_stmt_execute($stmtU);

            setcookie(REMEMBER_COOKIE_NAME, $user['id'] . ':' . $newToken, [
                'expires' => time() + REMEMBER_ME_DAYS * 86400,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        } else {
            // Token tidak valid / kadaluarsa -> hapus cookie
            setcookie(REMEMBER_COOKIE_NAME, '', time() - 3600, '/');
        }
    }
}
