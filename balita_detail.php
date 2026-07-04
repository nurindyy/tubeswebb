<?php
require_once 'auth.php';
$pageTitle = 'Detail Balita';
$activeMenu = 'balita';

$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($koneksi, "SELECT * FROM tb_balita WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$balita = mysqli_stmt_get_result($stmt)->fetch_assoc();

if (!$balita) {
    header('Location: balita_list.php');
    exit;
}

$stmtP = mysqli_prepare($koneksi, "SELECT * FROM tb_penimbangan WHERE id_balita = ? ORDER BY tanggal_periksa ASC");
mysqli_stmt_bind_param($stmtP, 'i', $id);
mysqli_stmt_execute($stmtP);
$riwayatTimbang = mysqli_stmt_get_result($stmtP)->fetch_all(MYSQLI_ASSOC);

$stmtI = mysqli_prepare($koneksi, "SELECT * FROM tb_imunisasi WHERE id_balita = ? ORDER BY tanggal_imunisasi ASC");
mysqli_stmt_bind_param($stmtI, 'i', $id);
mysqli_stmt_execute($stmtI);
$riwayatImun = mysqli_stmt_get_result($stmtI)->fetch_all(MYSQLI_ASSOC);

$labelTgl = array_map(fn($r) => date('d/m/y', strtotime($r['tanggal_periksa'])), $riwayatTimbang);
$dataBB = array_map(fn($r) => $r['berat_badan'], $riwayatTimbang);
$dataTB = array_map(fn($r) => $r['tinggi_badan'], $riwayatTimbang);

function badgeGizi($status) {
    $map = [
        'Gizi Baik' => 'badge-gizi-baik', 'Gizi Kurang' => 'badge-gizi-kurang',
        'Gizi Buruk' => 'badge-gizi-buruk', 'Gizi Lebih' => 'badge-gizi-lebih',
        'Stunting' => 'badge-stunting', 'Normal' => 'badge-normal',
    ];
    $class = $map[$status] ?? 'badge-normal';
    return "<span class='badge $class'>" . htmlspecialchars($status) . "</span>";
}

include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <a href="balita_list.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
    <div>
        <button id="btnPrintLaporan" type="button" class="btn btn-sm btn-outline-dark"><i class="bi bi-printer"></i> Cetak Laporan</button>
        <a href="penimbangan_tambah.php?id_balita=<?= $id ?>" class="btn btn-sm btn-success"><i class="bi bi-plus-lg"></i> Input Penimbangan</a>
        <a href="imunisasi_tambah.php?id_balita=<?= $id ?>" class="btn btn-sm btn-info text-white"><i class="bi bi-plus-lg"></i> Input Imunisasi</a>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-sm table-borderless mb-0">
                    <tr><th width="160">Nama Balita</th><td>: <?= htmlspecialchars($balita['nama_balita']) ?></td></tr>
                    <tr><th>NIK</th><td>: <?= htmlspecialchars($balita['nik']) ?></td></tr>
                    <tr><th>Jenis Kelamin</th><td>: <?= $balita['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td></tr>
                    <tr><th>Tempat, Tgl Lahir</th><td>: <?= htmlspecialchars($balita['tempat_lahir']) ?>, <?= date('d-m-Y', strtotime($balita['tanggal_lahir'])) ?></td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless mb-0">
                    <tr><th width="160">Nama Orang Tua</th><td>: <?= htmlspecialchars($balita['nama_ortu']) ?></td></tr>
                    <tr><th>No. HP</th><td>: <?= htmlspecialchars($balita['no_hp']) ?></td></tr>
                    <tr><th>Alamat</th><td>: <?= htmlspecialchars($balita['alamat']) ?></td></tr>
                    <tr><th>BB / TB Lahir</th><td>: <?= htmlspecialchars($balita['berat_lahir']) ?> kg / <?= htmlspecialchars($balita['tinggi_lahir']) ?> cm</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<?php if (count($riwayatTimbang) > 0): ?>
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold">Grafik Pertumbuhan</div>
    <div class="card-body">
        <canvas id="chartTumbuh" height="90"></canvas>
    </div>
</div>
<?php endif; ?>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold">Riwayat Penimbangan</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Tanggal</th><th>Usia (bln)</th><th>BB (kg)</th><th>TB (cm)</th><th>LK (cm)</th><th>Status Gizi</th><th>Keterangan</th></tr>
            </thead>
            <tbody>
                <?php if (empty($riwayatTimbang)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-3">Belum ada riwayat penimbangan</td></tr>
                <?php else: foreach ($riwayatTimbang as $row): ?>
                    <tr>
                        <td><?= date('d-m-Y', strtotime($row['tanggal_periksa'])) ?></td>
                        <td><?= htmlspecialchars($row['usia_bulan']) ?></td>
                        <td><?= htmlspecialchars($row['berat_badan']) ?></td>
                        <td><?= htmlspecialchars($row['tinggi_badan']) ?></td>
                        <td><?= htmlspecialchars($row['lingkar_kepala']) ?></td>
                        <td><?= badgeGizi($row['status_gizi']) ?></td>
                        <td><?= htmlspecialchars($row['keterangan']) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Riwayat Imunisasi</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>Tanggal</th><th>Jenis Imunisasi</th><th>Keterangan</th><th>Petugas</th></tr>
            </thead>
            <tbody>
                <?php if (empty($riwayatImun)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-3">Belum ada riwayat imunisasi</td></tr>
                <?php else: foreach ($riwayatImun as $row): ?>
                    <tr>
                        <td><?= date('d-m-Y', strtotime($row['tanggal_imunisasi'])) ?></td>
                        <td><?= htmlspecialchars($row['jenis_imunisasi']) ?></td>
                        <td><?= htmlspecialchars($row['keterangan']) ?></td>
                        <td><?= htmlspecialchars($row['petugas']) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (count($riwayatTimbang) > 0): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('chartTumbuh');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($labelTgl) ?>,
        datasets: [
            {
                label: 'Berat Badan (kg)',
                data: <?= json_encode($dataBB) ?>,
                borderColor: '#4e73df',
                yAxisID: 'y',
                tension: 0.3
            },
            {
                label: 'Tinggi Badan (cm)',
                data: <?= json_encode($dataTB) ?>,
                borderColor: '#1cc88a',
                yAxisID: 'y1',
                tension: 0.3
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            y: { type: 'linear', position: 'left', title: { display: true, text: 'Berat (kg)' } },
            y1: { type: 'linear', position: 'right', title: { display: true, text: 'Tinggi (cm)' }, grid: { drawOnChartArea: false } }
        }
    }
});
</script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
