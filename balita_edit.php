<?php
require_once 'auth.php';
$pageTitle = 'Edit Balita';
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

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nik = trim($_POST['nik']);
    $nama_balita = trim($_POST['nama_balita']);
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tempat_lahir = trim($_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $nama_ortu = trim($_POST['nama_ortu']);
    $nik_ortu = trim($_POST['nik_ortu']);
    $alamat = trim($_POST['alamat']);
    $no_hp = trim($_POST['no_hp']);
    $berat_lahir = $_POST['berat_lahir'] ?: null;
    $tinggi_lahir = $_POST['tinggi_lahir'] ?: null;

    if ($nik === '' || $nama_balita === '' || $tanggal_lahir === '' || $nama_ortu === '') {
        $error = 'Mohon lengkapi field yang wajib diisi.';
    } else {
        $stmt2 = mysqli_prepare($koneksi, "UPDATE tb_balita SET
            nik=?, nama_balita=?, jenis_kelamin=?, tempat_lahir=?, tanggal_lahir=?,
            nama_ortu=?, nik_ortu=?, alamat=?, no_hp=?, berat_lahir=?, tinggi_lahir=?
            WHERE id=?");
        mysqli_stmt_bind_param($stmt2, 'sssssssssddi',
            $nik, $nama_balita, $jenis_kelamin, $tempat_lahir, $tanggal_lahir,
            $nama_ortu, $nik_ortu, $alamat, $no_hp, $berat_lahir, $tinggi_lahir, $id
        );

        if (mysqli_stmt_execute($stmt2)) {
            header('Location: balita_list.php?msg=Data balita berhasil diperbarui');
            exit;
        } else {
            $error = 'Gagal memperbarui data: ' . mysqli_error($koneksi);
        }
    }
    // supaya form tetap terisi input terbaru saat error
    $balita = array_merge($balita, $_POST);
}

include 'includes/header.php';
?>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Form Edit Data Balita</div>
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST" id="formBalita" novalidate>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">NIK Balita *</label>
                    <input type="text" name="nik" class="form-control" required maxlength="16" pattern="\d{16}"
                           title="NIK harus 16 digit angka" value="<?= htmlspecialchars($balita['nik']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nama Balita *</label>
                    <input type="text" name="nama_balita" class="form-control" required value="<?= htmlspecialchars($balita['nama_balita']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="L" <?= $balita['jenis_kelamin'] === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= $balita['jenis_kelamin'] === 'P' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control" value="<?= htmlspecialchars($balita['tempat_lahir']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Lahir *</label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" required
                           max="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($balita['tanggal_lahir']) ?>">
                    <div id="previewUsia" class="form-text"></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">No. HP Orang Tua</label>
                    <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($balita['no_hp']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Orang Tua *</label>
                    <input type="text" name="nama_ortu" class="form-control" required value="<?= htmlspecialchars($balita['nama_ortu']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">NIK Orang Tua</label>
                    <input type="text" name="nik_ortu" class="form-control" value="<?= htmlspecialchars($balita['nik_ortu']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Berat Badan Lahir (kg)</label>
                    <input type="number" step="0.01" name="berat_lahir" class="form-control" value="<?= htmlspecialchars($balita['berat_lahir']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tinggi/Panjang Badan Lahir (cm)</label>
                    <input type="number" step="0.01" name="tinggi_lahir" class="form-control" value="<?= htmlspecialchars($balita['tinggi_lahir']) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($balita['alamat']) ?></textarea>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Update</button>
                <a href="balita_list.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
