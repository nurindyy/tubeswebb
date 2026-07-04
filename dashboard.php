<?php
require_once 'auth.php';
$pageTitle = 'Dashboard';
$activeMenu = 'dashboard';

// Total balita
$totalBalita = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM tb_balita"))['jml'];

// Total penimbangan bulan ini
$totalTimbangBulanIni = mysqli_fetch_assoc(mysqli_query($koneksi,
    "SELECT COUNT(*) AS jml FROM tb_penimbangan WHERE MONTH(tanggal_periksa) = MONTH(CURDATE()) AND YEAR(tanggal_periksa) = YEAR(CURDATE())"
))['jml'];

// Balita dengan status gizi kurang/buruk/stunting (data terakhir per balita)
$queryGiziBermasalah = "
    SELECT COUNT(*) AS jml FROM (
        SELECT p1.id_balita, p1.status_gizi
        FROM tb_penimbangan p1
        INNER JOIN (
            SELECT id_balita, MAX(tanggal_periksa) AS max_tgl
            FROM tb_penimbangan GROUP BY id_balita
        ) p2 ON p1.id_balita = p2.id_balita AND p1.tanggal_periksa = p2.max_tgl
        WHERE p1.status_gizi IN ('Gizi Kurang','Gizi Buruk','Stunting')
    ) AS sub";
$giziBermasalah = mysqli_fetch_assoc(mysqli_query($koneksi, $queryGiziBermasalah))['jml'];

// Total imunisasi bulan ini
$totalImunisasiBulanIni = mysqli_fetch_assoc(mysqli_query($koneksi,
    "SELECT COUNT(*) AS jml FROM tb_imunisasi WHERE MONTH(tanggal_imunisasi) = MONTH(CURDATE()) AND YEAR(tanggal_imunisasi) = YEAR(CURDATE())"
))['jml'];

// Data terbaru penimbangan (5 terakhir)
$dataTerbaru = mysqli_query($koneksi, "
    SELECT p.*, b.nama_balita FROM tb_penimbangan p
    JOIN tb_balita b ON b.id = p.id_balita
    ORDER BY p.created_at DESC LIMIT 5
");

function badgeGizi($status) {
    $map = [
        'Gizi Baik' => 'badge-gizi-baik',
        'Gizi Kurang' => 'badge-gizi-kurang',
        'Gizi Buruk' => 'badge-gizi-buruk',
        'Gizi Lebih' => 'badge-gizi-lebih',
        'Stunting' => 'badge-stunting',
        'Normal' => 'badge-normal',
    ];
    $class = $map[$status] ?? 'badge-normal';
    return "<span class='badge $class'>" . htmlspecialchars($status) . "</span>";
}

include 'includes/header.php';
?>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card stat-card bg-blue shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small">Total Balita</div>
                    <div class="fs-3 fw-bold"><?= $totalBalita ?></div>
                </div>
                <i class="bi bi-people stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card bg-green shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small">Penimbangan Bulan Ini</div>
                    <div class="fs-3 fw-bold"><?= $totalTimbangBulanIni ?></div>
                </div>
                <i class="bi bi-rulers stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card bg-red shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small">Gizi Bermasalah</div>
                    <div class="fs-3 fw-bold"><?= $giziBermasalah ?></div>
                </div>
                <i class="bi bi-exclamation-triangle stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card bg-orange shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small">Imunisasi Bulan Ini</div>
                    <div class="fs-3 fw-bold"><?= $totalImunisasiBulanIni ?></div>
                </div>
                <i class="bi bi-clipboard2-pulse stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Penimbangan Terbaru</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Balita</th>
                    <th>BB (kg)</th>
                    <th>TB (cm)</th>
                    <th>Status Gizi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($dataTerbaru) === 0): ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada data penimbangan</td></tr>
                <?php else: while ($row = mysqli_fetch_assoc($dataTerbaru)): ?>
                    <tr>
                        <td><?= date('d-m-Y', strtotime($row['tanggal_periksa'])) ?></td>
                        <td><?= htmlspecialchars($row['nama_balita']) ?></td>
                        <td><?= htmlspecialchars($row['berat_badan']) ?></td>
                        <td><?= htmlspecialchars($row['tinggi_badan']) ?></td>
                        <td><?= badgeGizi($row['status_gizi']) ?></td>
                    </tr>
                <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
