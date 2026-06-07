<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/session.php';

$status = isset($_GET['status']) ? $_GET['status'] : 'pending';
$allowedStatuses = ['pending', 'approved', 'rejected', 'all'];
if (!in_array($status, $allowedStatuses, true)) {
    $status = 'pending';
}

$error = '';
$result = null;

if ($status === 'all') {
    $stmt = $koneksi->prepare("SELECT * FROM artikel_kiriman ORDER BY created_at DESC");
} else {
    $stmt = $koneksi->prepare("SELECT * FROM artikel_kiriman WHERE status = ? ORDER BY created_at DESC");
}

if ($stmt) {
    if ($status !== 'all') {
        $stmt->bind_param("s", $status);
    }
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $error = 'Tabel artikel_kiriman belum tersedia. Jalankan migrasi database terlebih dahulu.';
}

function status_badge_class($status) {
    if ($status === 'approved') {
        return 'success';
    }
    if ($status === 'rejected') {
        return 'danger';
    }
    return 'warning';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiriman Artikel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require 'navbar.php'; ?>

    <div class="container mt-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h2 class="mb-0">Kiriman Artikel</h2>
            <div class="btn-group" role="group" aria-label="Filter status">
                <a class="btn btn-sm <?php echo $status === 'pending' ? 'btn-primary' : 'btn-outline-primary'; ?>" href="?status=pending">Pending</a>
                <a class="btn btn-sm <?php echo $status === 'approved' ? 'btn-primary' : 'btn-outline-primary'; ?>" href="?status=approved">Disetujui</a>
                <a class="btn btn-sm <?php echo $status === 'rejected' ? 'btn-primary' : 'btn-outline-primary'; ?>" href="?status=rejected">Ditolak</a>
                <a class="btn btn-sm <?php echo $status === 'all' ? 'btn-primary' : 'btn-outline-primary'; ?>" href="?status=all">Semua</a>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-warning"><?php echo htmlspecialchars($error); ?></div>
        <?php elseif ($result && $result->num_rows === 0): ?>
            <div class="alert alert-info">Belum ada kiriman artikel untuk status ini.</div>
        <?php elseif ($result): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Pengirim</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($row['judul']); ?></td>
                                <td>
                                    <div><?php echo htmlspecialchars($row['nama']); ?></div>
                                    <small class="text-muted"><?php echo htmlspecialchars($row['email']); ?></small>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo status_badge_class($row['status']); ?>">
                                        <?php echo htmlspecialchars($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="artikel-masuk-detail.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-sm btn-primary">Detail</a>
                                    <?php if ($row['status'] === 'approved' && !empty($row['produk_id'])): ?>
                                        <a href="../produk-detail.php?id=<?php echo (int)$row['produk_id']; ?>" class="btn btn-sm btn-success">Lihat Berita</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
