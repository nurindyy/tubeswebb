<?php
require_once 'auth.php';
$pageTitle = 'Data Balita';
$activeMenu = 'balita';

$keyword = trim($_GET['q'] ?? '');
$where = '';
if ($keyword !== '') {
    $kw = mysqli_real_escape_string($koneksi, $keyword);
    $where = "WHERE nama_balita LIKE '%$kw%' OR nik LIKE '%$kw%' OR nama_ortu LIKE '%$kw%'";
}

$data = mysqli_query($koneksi, "SELECT * FROM tb_balita $where ORDER BY nama_balita ASC");

function hitungUsia($tglLahir) {
    $lahir = new DateTime($tglLahir);
    $now = new DateTime();
    $diff = $lahir->diff($now);
    return $diff->y . " th " . $diff->m . " bln";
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
               data-live-search="tabelBalita" placeholder="Cari nama / NIK / ortu (langsung tanpa reload)">
        <a href="balita_tambah.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Balita</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle" id="tabelBalita">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>NIK</th>
                    <th>Nama Balita</th>
                    <th>JK</th>
                    <th>Usia</th>
                    <th>Nama Ortu</th>
                    <th>No. HP</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($data) === 0): ?>
                    <tr class="js-empty-state"><td colspan="8" class="text-center text-muted py-3">Data balita tidak ditemukan</td></tr>
                <?php else: $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nik']) ?></td>
                        <td><?= htmlspecialchars($row['nama_balita']) ?></td>
                        <td><?= $row['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                        <td><?= hitungUsia($row['tanggal_lahir']) ?></td>
                        <td><?= htmlspecialchars($row['nama_ortu']) ?></td>
                        <td><?= htmlspecialchars($row['no_hp']) ?></td>
                        <td class="text-center text-nowrap">
                            <a href="balita_detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-info" title="Detail"><i class="bi bi-eye"></i></a>
                            <a href="balita_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                            <a href="balita_hapus.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger btn-hapus-konfirmasi" title="Hapus"
                               data-pesan="Hapus data balita ini beserta seluruh riwayat penimbangan & imunisasinya?"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                    <tr class="js-empty-state" style="display:none" data-empty="1">
                        <td colspan="8" class="text-center text-muted py-3">Data tidak ditemukan untuk pencarian ini</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
