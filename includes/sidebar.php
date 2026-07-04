<?php $activeMenu = $activeMenu ?? ''; ?>
<div class="sidebar bg-dark text-white">
    <div class="p-3 border-bottom border-secondary">
        <h5 class="mb-0"> Posyandu Online</h5>
    </div>
    <ul class="nav flex-column p-2">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link text-white <?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="balita_list.php" class="nav-link text-white <?= $activeMenu === 'balita' ? 'active' : '' ?>">
                <i class="bi bi-people me-2"></i> Data Balita
            </a>
        </li>
        <li class="nav-item">
            <a href="penimbangan_list.php" class="nav-link text-white <?= $activeMenu === 'penimbangan' ? 'active' : '' ?>">
                <i class="bi bi-rulers me-2"></i> Penimbangan
            </a>
        </li>
        <li class="nav-item">
            <a href="imunisasi_list.php" class="nav-link text-white <?= $activeMenu === 'imunisasi' ? 'active' : '' ?>">
                <i class="bi bi-clipboard2-pulse me-2"></i> Imunisasi
            </a>
        </li>
        <?php if (isAdmin()): ?>
        <li class="nav-item">
            <a href="user_list.php" class="nav-link text-white <?= $activeMenu === 'user' ? 'active' : '' ?>">
                <i class="bi bi-person-gear me-2"></i> Kelola User
            </a>
        </li>
        <?php endif; ?>
    </ul>
</div>
