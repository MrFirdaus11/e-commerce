<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/session.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pertanyaan = trim((string)filter_input(INPUT_POST, 'pertanyaan', FILTER_SANITIZE_SPECIAL_CHARS));
    $jawaban = trim((string)filter_input(INPUT_POST, 'jawaban', FILTER_SANITIZE_SPECIAL_CHARS));
    $isActive = isset($_POST['is_active']) ? 1 : 0;

    if ($pertanyaan === '') {
        $errors[] = 'Pertanyaan wajib diisi.';
    }
    if ($jawaban === '') {
        $errors[] = 'Jawaban wajib diisi.';
    }

    if (empty($errors)) {
        $stmt = $koneksi->prepare("INSERT INTO faq (pertanyaan, jawaban, is_active) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssi", $pertanyaan, $jawaban, $isActive);
            if ($stmt->execute()) {
                $success = 'FAQ berhasil ditambahkan.';
                $pertanyaan = '';
                $jawaban = '';
                $isActive = 1;
            } else {
                $errors[] = 'Gagal menambahkan FAQ. Silakan coba lagi.';
            }
        } else {
            $errors[] = 'Gagal menambahkan FAQ. Silakan coba lagi.';
        }
    }
}

$faqList = [];
$stmt = $koneksi->prepare("SELECT id, pertanyaan, jawaban, is_active, created_at FROM faq ORDER BY created_at DESC");
if ($stmt) {
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $faqList[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola FAQ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require 'navbar.php'; ?>

    <div class="container mt-5">
        <h2 class="mb-4">Kelola FAQ</h2>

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
            <div class="card-header">Tambah FAQ</div>
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Pertanyaan</label>
                        <input type="text" name="pertanyaan" class="form-control" value="<?php echo isset($pertanyaan) ? htmlspecialchars($pertanyaan) : ''; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jawaban</label>
                        <textarea name="jawaban" class="form-control" rows="5" required><?php echo isset($jawaban) ? htmlspecialchars($jawaban) : ''; ?></textarea>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" <?php echo !isset($isActive) || $isActive ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_active">Tampilkan di halaman FAQ</label>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan FAQ</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header">Daftar FAQ</div>
            <div class="card-body">
                <?php if (empty($faqList)): ?>
                    <div class="alert alert-info mb-0">Belum ada FAQ yang tersimpan.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Pertanyaan</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($faqList as $index => $faq): ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td><?php echo htmlspecialchars($faq['pertanyaan']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo $faq['is_active'] ? 'success' : 'secondary'; ?>">
                                                <?php echo $faq['is_active'] ? 'Aktif' : 'Nonaktif'; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($faq['created_at'])); ?></td>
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
