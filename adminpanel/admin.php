<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/session.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS));
    $email = trim((string)filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $namaLengkap = trim((string)filter_input(INPUT_POST, 'nama_lengkap', FILTER_SANITIZE_SPECIAL_CHARS));
    $noTelp = trim((string)filter_input(INPUT_POST, 'no_telp', FILTER_SANITIZE_SPECIAL_CHARS));
    $password = isset($_POST['password']) ? (string)$_POST['password'] : '';
    $confirmPassword = isset($_POST['confirm_password']) ? (string)$_POST['confirm_password'] : '';

    if ($username === '') {
        $errors[] = 'Username wajib diisi.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email tidak valid.';
    }
    if ($password === '') {
        $errors[] = 'Password wajib diisi.';
    }
    if ($password !== $confirmPassword) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    }

    if (empty($errors)) {
        $stmt = $koneksi->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $exists = $stmt->get_result()->fetch_assoc();
            if ($exists) {
                $errors[] = 'Username sudah digunakan.';
            }
        }
    }

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $koneksi->prepare("INSERT INTO users (username, password, nama_lengkap, email, no_telp, role) VALUES (?, ?, ?, ?, ?, 'admin')");
        if ($stmt) {
            $stmt->bind_param("sssss", $username, $hashedPassword, $namaLengkap, $email, $noTelp);
            if ($stmt->execute()) {
                $success = 'Admin berhasil ditambahkan.';
                $username = $email = $namaLengkap = $noTelp = '';
            } else {
                $errors[] = 'Gagal menambahkan admin. Silakan coba lagi.';
            }
        } else {
            $errors[] = 'Gagal menambahkan admin. Silakan coba lagi.';
        }
    }
}

$adminList = [];
$result = mysqli_query($koneksi, "SELECT id, username, nama_lengkap, email, no_telp, role FROM users WHERE role = 'admin' ORDER BY id DESC");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $adminList[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require 'navbar.php'; ?>

    <div class="container mt-5">
        <h2 class="mb-4">Kelola Admin</h2>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $err): ?>
                    <div>- <?php echo htmlspecialchars($err); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm mb-4">
            <div class="card-header">Tambah Admin</div>
            <div class="card-body">
                <form method="post">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email (opsional)</label>
                            <input type="email" name="email" class="form-control" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap (opsional)</label>
                            <input type="text" name="nama_lengkap" class="form-control" value="<?php echo isset($namaLengkap) ? htmlspecialchars($namaLengkap) : ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. Telepon (opsional)</label>
                            <input type="text" name="no_telp" class="form-control" value="<?php echo isset($noTelp) ? htmlspecialchars($noTelp) : ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Simpan Admin</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header">Daftar Admin</div>
            <div class="card-body">
                <?php if (empty($adminList)): ?>
                    <div class="alert alert-info mb-0">Belum ada akun admin.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Username</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>No. Telepon</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($adminList as $index => $admin): ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td><?php echo htmlspecialchars($admin['username']); ?></td>
                                        <td><?php echo htmlspecialchars($admin['nama_lengkap'] ?? '-'); ?></td>
                                        <td><?php echo htmlspecialchars($admin['email'] ?? '-'); ?></td>
                                        <td><?php echo htmlspecialchars($admin['no_telp'] ?? '-'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
