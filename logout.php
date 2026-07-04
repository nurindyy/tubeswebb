<?php
require_once 'config.php';

// Hapus token remember-me dari database jika ada
if (isset($_SESSION['user_id'])) {
    $stmt = mysqli_prepare($koneksi, "UPDATE tb_user SET remember_token = NULL, remember_expiry = NULL WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
}

// Hapus cookie remember-me di browser
if (isset($_COOKIE[REMEMBER_COOKIE_NAME])) {
    setcookie(REMEMBER_COOKIE_NAME, '', time() - 3600, '/');
}

session_unset();
session_destroy();
header('Location: index.php');
exit;
