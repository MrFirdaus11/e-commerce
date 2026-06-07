<?php
require_once 'config/koneksi.php';
session_start();

// Cek login
if(!isset($_SESSION['user_id'])) {
    header("Location: adminpanel/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data pesanan
$query = "SELECT p.*, 
          COUNT(pd.id) as total_items 
          FROM pesanan p 
          LEFT JOIN pesanan_detail pd ON p.id = pd.pesanan_id 
          WHERE p.user_id = $user_id 
          GROUP BY p.id 
          ORDER BY p.created_at DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="container-fluid banner-produk d-flex align-items-center">
        <div class="container">
            <h1 class="text-white text-center">Pesanan Saya</h1>
        </div>
    </div>

    <div class="container-fluid py-5">
        <div class="container">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <div class="row">
                    <?php while($pesanan = mysqli_fetch_assoc($result)): ?>
                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-header warna1 text-white d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Pesanan #<?= $pesanan['id'] ?></h5>
                                    <span class="badge bg-light text-dark">
                                        <?= ucfirst($pesanan['status']) ?>
                                    </span>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-2">
                                        <div class="col-md-6">
                                            <strong>Tanggal Pesanan:</strong><br>
                                            <?= date('d/m/Y H:i', strtotime($pesanan['created_at'])) ?>
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Total Items:</strong><br>
                                            <?= $pesanan['total_items'] ?> items
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-md-6">
                                            <strong>Penerima:</strong><br>
                                            <?= $pesanan['nama_penerima'] ?>
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Total Harga:</strong><br>
                                            Rp <?= number_format($pesanan['total_harga'], 0, ',', '.') ?>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Alamat:</strong><br>
                                        <?= $pesanan['alamat'] ?>
                                    </div>
                                    <a href="pesanan-detail.php?id=<?= $pesanan['id'] ?>" class="btn warna2 text-white">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="text-center">
                    <p>Belum ada pesanan</p>
                    <a href="produk.php" class="btn warna2 text-white">Belanja Sekarang</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include "footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="fontawesome/js/all.min.js"></script>
</body>
</html> 