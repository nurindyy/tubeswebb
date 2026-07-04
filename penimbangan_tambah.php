<?php
require_once 'auth.php';
$pageTitle = 'Input Penimbangan';
$activeMenu = 'penimbangan';

$daftarBalita = mysqli_query($koneksi, "SELECT id, nama_balita, tanggal_lahir FROM tb_balita ORDER BY nama_balita ASC");
$balitaTerpilih = (int)($_GET['id_balita'] ?? $_POST['id_balita'] ?? 0);
$error = '';

// -----------------------------------------------------------------
// Fungsi penentuan status gizi SEDERHANA berdasarkan BB/U (bukan
// pengganti tabel WHO/Kemenkes resmi, hanya estimasi kasar untuk demo).
// Untuk implementasi produksi, sebaiknya gunakan tabel standar
// antropometri anak dari Kemenkes RI.
// -----------------------------------------------------------------
function tentukanStatusGizi($usiaBulan, $beratBadan, $jenisKelamin) {
    // Estimasi median berat badan ideal per usia (kg) - disederhanakan
    $medianBB = 3.3 + ($usiaBulan * 0.5); // pendekatan kasar, bukan standar WHO resmi
    if ($usiaBulan > 24) {
        $medianBB = 3.3 + (24 * 0.5) + (($usiaBulan - 24) * 0.2);
    }
    $selisihPersen = (($beratBadan - $medianBB) / $medianBB) * 100;

    if ($selisihPersen <= -30) return 'Gizi Buruk';
    if ($selisihPersen <= -15) return 'Gizi Kurang';
    if ($selisihPersen >= 20) return 'Gizi Lebih';
    return 'Gizi Baik';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_balita = (int)$_POST['id_balita'];
    $tanggal_periksa = $_POST['tanggal_periksa'];
    $berat_badan = $_POST['berat_badan'];
    $tinggi_badan = $_POST['tinggi_badan'];
    $lingkar_kepala = $_POST['lingkar_kepala'] ?: null;
    $lingkar_lengan = $_POST['lingkar_lengan'] ?: null;
    $keterangan = trim($_POST['keterangan']);
    $petugas = trim($_POST['petugas']);

    if ($id_balita <= 0 || $tanggal_periksa === '' || $berat_badan === '' || $tinggi_badan === '') {
        $error = 'Mohon lengkapi field yang wajib diisi.';
    } else {
        // Hitung usia dalam bulan
        $stmtB = mysqli_prepare($koneksi, "SELECT tanggal_lahir, jenis_kelamin FROM tb_balita WHERE id = ?");
        mysqli_stmt_bind_param($stmtB, 'i', $id_balita);
        mysqli_stmt_execute($stmtB);
        $b = mysqli_stmt_get_result($stmtB)->fetch_assoc();

        $lahir = new DateTime($b['tanggal_lahir']);
        $periksa = new DateTime($tanggal_periksa);
        $usia_bulan = $lahir->diff($periksa)->y * 12 + $lahir->diff($periksa)->m;

        $status_gizi_input = $_POST['status_gizi'] ?? '';
        $status_gizi = $status_gizi_input !== '' ? $status_gizi_input : tentukanStatusGizi($usia_bulan, (float)$berat_badan, $b['jenis_kelamin']);

        $stmt = mysqli_prepare($koneksi, "INSERT INTO tb_penimbangan
            (id_balita, tanggal_periksa, usia_bulan, berat_badan, tinggi_badan, lingkar_kepala, lingkar_lengan, status_gizi, keterangan, petugas)
            VALUES (?,?,?,?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'isiddddsss',
            $id_balita, $tanggal_periksa, $usia_bulan, $berat_badan, $tinggi_badan,
            $lingkar_kepala, $lingkar_lengan, $status_gizi, $keterangan, $petugas
        );

        if (mysqli_stmt_execute($stmt)) {
            header('Location: penimbangan_list.php?msg=Data penimbangan berhasil disimpan');
            exit;
        } else {
            $error = 'Gagal menyimpan data: ' . mysqli_error($koneksi);
        }
    }
}

include 'includes/header.php';
?>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Form Input Penimbangan</div>
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Balita *</label>
                    <select name="id_balita" id="id_balita" class="form-select" required>
                        <option value="">-- Pilih Balita --</option>
                        <?php mysqli_data_seek($daftarBalita, 0); while ($b = mysqli_fetch_assoc($daftarBalita)): ?>
                            <option value="<?= $b['id'] ?>" data-tgl-lahir="<?= htmlspecialchars($b['tanggal_lahir']) ?>"
                                <?= $balitaTerpilih === (int)$b['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($b['nama_balita']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Periksa *</label>
                    <input type="date" name="tanggal_periksa" id="tanggal_periksa" class="form-control" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Berat Badan (kg) *</label>
                    <input type="number" step="0.01" name="berat_badan" id="berat_badan" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tinggi Badan (cm) *</label>
                    <input type="number" step="0.01" name="tinggi_badan" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Lingkar Kepala (cm)</label>
                    <input type="number" step="0.01" name="lingkar_kepala" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Lingkar Lengan (cm)</label>
                    <input type="number" step="0.01" name="lingkar_lengan" class="form-control">
                </div>
                <div class="col-12">
                    <div id="previewStatusGizi" class="alert alert-light border py-2 mb-0" style="display:none"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status Gizi (kosongkan untuk estimasi otomatis)</label>
                    <select name="status_gizi" class="form-select">
                        <option value="">-- Otomatis --</option>
                        <option value="Gizi Baik">Gizi Baik</option>
                        <option value="Gizi Kurang">Gizi Kurang</option>
                        <option value="Gizi Buruk">Gizi Buruk</option>
                        <option value="Gizi Lebih">Gizi Lebih</option>
                        <option value="Stunting">Stunting</option>
                        <option value="Normal">Normal</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Petugas/Kader</label>
                    <input type="text" name="petugas" class="form-control" value="<?= htmlspecialchars($_SESSION['nama_lengkap']) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="alert alert-warning mt-3 py-2 small mb-0">
                <i class="bi bi-info-circle me-1"></i> Estimasi status gizi otomatis pada sistem ini bersifat sederhana.
                Untuk penilaian resmi, gunakan tabel antropometri standar Kemenkes RI / KMS.
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
                <a href="penimbangan_list.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
