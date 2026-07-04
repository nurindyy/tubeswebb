<?php
require_once 'auth.php';
$pageTitle = 'Data Imunisasi';
$activeMenu = 'imunisasi';

$keyword = trim($_GET['q'] ?? '');
$where = '';
if ($keyword !== '') {
    $kw = mysqli_real_escape_string($koneksi, $keyword);
    $where = "WHERE b.nama_balita LIKE '%$kw%' OR i.jenis_imunisasi LIKE '%$kw%'";
}

$data = mysqli_query($koneksi, "
    SELECT i.*, b.nama_balita FROM tb_imunisasi i
    JOIN tb_balita b ON b.id = i.id_balita
    $where
    ORDER BY i.tanggal_imunisasi DESC
");

include 'includes/header.php';
?>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show"><?= htmlspecialchars($_GET['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <input type="text" class="form-control form-control-sm" style="max-width:300px"
               data-live-search="tabelImunisasi" placeholder="Cari nama balita / jenis imunisasi">
        <a href="imunisasi_tambah.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Input Imunisasi</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle" id="tabelImunisasi">
            <thead class="table-light">
                <tr><th>Tanggal</th><th>Nama Balita</th><th>Jenis Imunisasi</th><th>Petugas</th><th>Keterangan</th><th class="text-center">Aksi</th></tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($data) === 0): ?>
                    <tr class="js-empty-state"><td colspan="6" class="text-center text-muted py-3">Belum ada data imunisasi</td></tr>
                <?php else: while ($row = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= date('d-m-Y', strtotime($row['tanggal_imunisasi'])) ?></td>
                        <td><?= htmlspecialchars($row['nama_balita']) ?></td>
                        <td><?= htmlspecialchars($row['jenis_imunisasi']) ?></td>
                        <td><?= htmlspecialchars($row['petugas']) ?></td>
                        <td><?= htmlspecialchars($row['keterangan']) ?></td>
                        <td class="text-center">
                            <a href="imunisasi_hapus.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger btn-hapus-konfirmasi" title="Hapus"
                               data-pesan="Hapus data imunisasi ini?"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                    <tr class="js-empty-state" style="display:none" data-empty="1">
                        <td colspan="6" class="text-center text-muted py-3">Data tidak ditemukan untuk pencarian ini</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
