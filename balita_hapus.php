<?php
require_once 'auth.php';

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM tb_balita WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
}

header('Location: balita_list.php?msg=Data balita berhasil dihapus');
exit;
