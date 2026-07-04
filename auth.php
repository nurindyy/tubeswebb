<?php
// =======================================================
// Proteksi halaman - panggil file ini di setiap halaman
// yang hanya boleh diakses setelah login
// =======================================================
require_once __DIR__ . '/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// -------------------------------------------------------
// Cek session timeout (auto-logout jika tidak ada aktivitas)
// -------------------------------------------------------
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
    session_unset();
    session_destroy();
    setcookie(REMEMBER_COOKIE_NAME, '', time() - 3600, '/');
    header('Location: index.php?timeout=1');
    exit;
}
$_SESSION['last_activity'] = time(); // perbarui waktu aktivitas terakhir

function isAdmin() {
    return isset($_SESSION['level']) && $_SESSION['level'] === 'admin';
}
