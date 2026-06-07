<?php
require_once 'session.php';
require_once '../config/koneksi.php';

// Update status pesanan
if(isset($_POST['update_status'])) {
    $pesanan_id = $_POST['pesanan_id'];
    $status = $_POST['status'];
    mysqli_query($koneksi, "UPDATE pesanan SET status = '$status' WHERE id = $pesanan_id");
}

// Filter pesanan berdasarkan status
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$where_clause = $status_filter ? "WHERE p.status = '$status_filter'" : '';

// Query untuk mengambil data pesanan
$query = "SELECT p.*, 
          COUNT(pd.id) as total_items,
          u.username as customer_name
          FROM pesanan p 
          LEFT JOIN pesanan_detail pd ON p.id = pd.pesanan_id 
          LEFT JOIN users u ON p.user_id = u.id 
          $where_clause
          GROUP BY p.id 
          ORDER BY p.created_at DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Kelola Pesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header warna1 text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Daftar Pesanan</h5>
                        <div>
                            <a href="?status=" class="btn btn-sm <?= !$status_filter ? 'btn-light' : 'btn-outline-light' ?>">Semua</a>
                            <a href="?status=pending" class="btn btn-sm <?= $status_filter == 'pending' ? 'btn-light' : 'btn-outline-light' ?>">Pending</a>
                            <a href="?status=dibayar" class="btn btn-sm <?= $status_filter == 'dibayar' ? 'btn-light' : 'btn-outline-light' ?>">Dibayar</a>
                            <a href="?status=dikirim" class="btn btn-sm <?= $status_filter == 'dikirim' ? 'btn-light' : 'btn-outline-light' ?>">Dikirim</a>
                            <a href="?status=selesai" class="btn btn-sm <?= $status_filter == 'selesai' ? 'btn-light' : 'btn-outline-light' ?>">Selesai</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Tanggal</th>
                                        <th>Pelanggan</th>
                                        <th>Penerima</th>
                                        <th>Total Items</th>
                                        <th>Total Harga</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($pesanan = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td>#<?= $pesanan['id'] ?></td>
                                        <td><?= date('d/m/Y H:i', strtotime($pesanan['created_at'])) ?></td>
                                        <td><?= $pesanan['customer_name'] ?></td>
                                        <td><?= $pesanan['nama_penerima'] ?></td>
                                        <td><?= $pesanan['total_items'] ?> items</td>
                                        <td>Rp <?= number_format($pesanan['total_harga'], 0, ',', '.') ?></td>
                                        <td>
                                            <form method="post" class="d-inline">
                                                <input type="hidden" name="pesanan_id" value="<?= $pesanan['id'] ?>">
                                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 100px;">
                                                    <option value="pending" <?= $pesanan['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                                    <option value="dibayar" <?= $pesanan['status'] == 'dibayar' ? 'selected' : '' ?>>Dibayar</option>
                                                    <option value="dikirim" <?= $pesanan['status'] == 'dikirim' ? 'selected' : '' ?>>Dikirim</option>
                                                    <option value="selesai" <?= $pesanan['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                                </select>
                                                <input type="hidden" name="update_status" value="1">
                                            </form>
                                        </td>
                                        <td>
                                            <a href="pesanan-detail.php?id=<?= $pesanan['id'] ?>" class="btn btn-sm warna2 text-white">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>