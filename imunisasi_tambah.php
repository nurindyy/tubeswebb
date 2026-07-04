<?php
require_once 'auth.php';
$pageTitle = 'Input Imunisasi';
$activeMenu = 'imunisasi';

$daftarBalita = mysqli_query($koneksi, "SELECT id, nama_balita FROM tb_balita ORDER BY nama_balita ASC");
$balitaTerpilih = (int)($_GET['id_balita'] ?? $_POST['id_balita'] ?? 0);
$error = '';

$jenisImunisasi = ['HB0','BCG','Polio 1','Polio 2','Polio 3','Polio 4','DPT-HB-Hib 1','DPT-HB-Hib 2','DPT-HB-Hib 3','Campak/MR','IPV'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_balita = (int)$_POST['id_balita'];
    $jenis_imunisasi = trim($_POST['jenis_imunisasi']);
    $tanggal_imunisasi = $_POST['tanggal_imunisasi'];
    $keterangan = trim($_POST['keterangan']);
    $petugas = trim($_POST['petugas']);

    if ($id_balita <= 0 || $jenis_imunisasi === '' || $tanggal_imunisasi === '') {
        $error = 'Mohon lengkapi field yang wajib diisi.';
    } else {
        $stmt = mysqli_prepare($koneksi, "INSERT INTO tb_imunisasi
            (id_balita, jenis_imunisasi, tanggal_imunisasi, keterangan, petugas)
            VALUES (?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'issss', $id_balita, $jenis_imunisasi, $tanggal_imunisasi, $keterangan, $petugas);

        if (mysqli_stmt_execute($stmt)) {
            header('Location: imunisasi_list.php?msg=Data imunisasi berhasil disimpan');
            exit;
        } else {
            $error = 'Gagal menyimpan data: ' . mysqli_error($koneksi);
        }
    }
}

include 'includes/header.php';
?>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Form Input Imunisasi</div>
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Balita *</label>
                    <select name="id_balita" class="form-select" required>
                        <option value="">-- Pilih Balita --</option>
                        <?php while ($b = mysqli_fetch_assoc($daftarBalita)): ?>
                            <option value="<?= $b['id'] ?>" <?= $balitaTerpilih === (int)$b['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($b['nama_balita']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Jenis Imunisasi *</label>
                    <select name="jenis_imunisasi" class="form-select" required>
                        <option value="">-- Pilih Jenis --</option>
                        <?php foreach ($jenisImunisasi as $j): ?>
                            <option value="<?= htmlspecialchars($j) ?>"><?= htmlspecialchars($j) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Imunisasi *</label>
                    <input type="date" name="tanggal_imunisasi" class="form-control" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Petugas/Kader</label>
                    <input type="text" name="petugas" class="form-control" value="<?= htmlspecialchars($_SESSION['nama_lengkap']) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2" placeholder="Reaksi setelah imunisasi, catatan tambahan, dsb."></textarea>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
                <a href="imunisasi_list.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
