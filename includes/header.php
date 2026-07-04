<?php
// Variabel $pageTitle dan $activeMenu diset di masing-masing halaman sebelum include ini
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : '' ?>Posyandu Online</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="assets/style.css" rel="stylesheet">
    <style media="print">
        .sidebar, nav.navbar, .btn, .no-print { display: none !important; }
        .content { width: 100% !important; }
        body { background: #fff !important; }
    </style>
</head>
<body>
<div class="wrapper d-flex">
    <?php include 'includes/sidebar.php'; ?>

    <div class="content flex-grow-1">
        <nav class="navbar navbar-light bg-white border-bottom px-3 d-flex justify-content-between">
            <button id="btnToggleSidebar" class="btn btn-outline-secondary d-md-none">
                <i class="bi bi-list"></i>
            </button>
            <h5 class="mb-0"><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : '' ?></h5>
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle fs-5 me-2"></i>
                    <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? '') ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-item-text text-muted small">Level: <?= htmlspecialchars($_SESSION['level'] ?? '') ?></span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-1"></i> Keluar</a></li>
                </ul>
            </div>
        </nav>
        <main class="p-3 p-md-4">
