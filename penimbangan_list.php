<?php
require_once 'auth.php';
$pageTitle = 'Data Penimbangan';
$activeMenu = 'penimbangan';

$keyword = trim($_GET['q'] ?? '');
$where = '';
if ($keyword !== '') {
    $kw = mysqli_real_escape_string($koneksi, $keyword);
    $where = "WHERE b.nama_balita LIKE '%$kw%'";
}

$data = mysqli_query($koneksi, "
    SELECT p.*, b.nama_balita FROM tb_penimbangan p
    JOIN tb_balita b ON b.id = p.id_balita
    $where
    ORDER BY p.tanggal_periksa DESC
");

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

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show"><?= htmlspecialchars($_GET['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <input type="text" class="form-control form-control-sm" style="max-width:260px"
               data-live-search="tabelPenimbangan" placeholder="Cari nama balita (langsung tanpa reload)">
        <a href="penimbangan_tambah.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Input Penimbangan</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle" id="tabelPenimbangan">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th><th>Nama Balita</th><th>Usia (bln)</th>
                    <th>BB (kg)</th><th>TB (cm)</th><th>Status Gizi</th><th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($data) === 0): ?>
                    <tr class="js-empty-state"><td colspan="7" class="text-center text-muted py-3">Belum ada data penimbangan</td></tr>
                <?php else: while ($row = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= date('d-m-Y', strtotime($row['tanggal_periksa'])) ?></td>
                        <td><?= htmlspecialchars($row['nama_balita']) ?></td>
                        <td><?= htmlspecialchars($row['usia_bulan']) ?></td>
                        <td><?= htmlspecialchars($row['berat_badan']) ?></td>
                        <td><?= htmlspecialchars($row['tinggi_badan']) ?></td>
                        <td><?= badgeGizi($row['status_gizi']) ?></td>
                        <td class="text-center">
                            <a href="penimbangan_hapus.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger btn-hapus-konfirmasi" title="Hapus"
                               data-pesan="Hapus data penimbangan ini?"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                    <tr class="js-empty-state" style="display:none" data-empty="1">
                        <td colspan="7" class="text-center text-muted py-3">Data tidak ditemukan untuk pencarian ini</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
