<?php
require_once 'auth.php';
$pageTitle = 'Kelola User';
$activeMenu = 'user';

if (!isAdmin()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$successMsg = $_GET['msg'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $level = $_POST['level'];

    if ($username === '' || $password === '' || $nama_lengkap === '') {
        $error = 'Semua field wajib diisi.';
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = mysqli_prepare($koneksi, "INSERT INTO tb_user (username, password, nama_lengkap, level) VALUES (?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'ssss', $username, $hash, $nama_lengkap, $level);

        if (mysqli_stmt_execute($stmt)) {
            header('Location: user_list.php?msg=User berhasil ditambahkan');
            exit;
        } else {
            $error = 'Gagal menambah user (username mungkin sudah dipakai).';
        }
    }
}

$data = mysqli_query($koneksi, "SELECT * FROM tb_user ORDER BY id ASC");

include 'includes/header.php';
?>

<?php if ($successMsg): ?>
    <div class="alert alert-success alert-dismissible fade show"><?= htmlspecialchars($successMsg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Tambah User / Kader</div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Level</label>
                        <select name="level" class="form-select">
                            <option value="kader">Kader</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Tambah User</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Daftar User</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr><th>Username</th><th>Nama Lengkap</th><th>Level</th><th class="text-center">Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($data)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['username']) ?></td>
                                <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($row['level']) ?></span></td>
                                <td class="text-center">
                                    <?php if ($row['id'] != $_SESSION['user_id']): ?>
                                    <a href="user_hapus.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Hapus user ini?')"><i class="bi bi-trash"></i></a>
                                    <?php else: ?>
                                    <span class="text-muted small">Anda</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
