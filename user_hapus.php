<?php
require_once 'auth.php';

if (!isAdmin()) {
    header('Location: dashboard.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);

if ($id > 0 && $id !== (int)$_SESSION['user_id']) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM tb_user WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
}

header('Location: user_list.php?msg=User berhasil dihapus');
exit;
