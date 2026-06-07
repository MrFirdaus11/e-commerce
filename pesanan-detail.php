<?php
require_once 'config/koneksi.php';
session_start();

if(!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$pesanan_id = $_GET['id'];

// Ambil data pesanan
$query = "SELECT p.*, pd.*, pr.nama as nama_produk, pr.foto 
          FROM pesanan p 
          JOIN pesanan_detail pd ON p.id = pd.pesanan_id 
          JOIN produk pr ON pd.produk_id = pr.id 
          WHERE p.id = $pesanan_id AND p.user_id = $user_id";
$result = mysqli_query($koneksi, $query);

if(mysqli_num_rows($result) == 0) {
    header("Location: pesanan-saya.php");
    exit();
}

$pesanan_detail = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #<?= $pesanan_id ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="container-fluid py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header warna1 text-white">
                            <h5 class="mb-0">Detail Pesanan #<?= $pesanan_id ?></h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Produk</th>
                                            <th>Harga</th>
                                            <th>Jumlah</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        mysqli_data_seek($result, 0);
                                        while($item = mysqli_fetch_assoc($result)): 
                                        ?>
                                        <tr>
                                            <td>
                                                <img src="gambar_produk/<?= $item['foto'] ?>" alt="<?= $item['nama_produk'] ?>" style="width: 50px;" class="me-2">
                                                <?= $item['nama_produk'] ?>
                                            </td>
                                            <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                            <td><?= $item['jumlah'] ?></td>
                                            <td>Rp <?= number_format($item['harga'] * $item['jumlah'], 0, ',', '.') ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header warna1 text-white">
                            <h5 class="mb-0">Informasi Pengiriman</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Status:</strong> <?= ucfirst($pesanan_detail['status']) ?></p>
                            <p><strong>Nama Penerima:</strong> <?= $pesanan_detail['nama_penerima'] ?></p>
                            <p><strong>No. Telepon:</strong> <?= $pesanan_detail['no_telp'] ?></p>
                            <p><strong>Alamat:</strong> <?= $pesanan_detail['alamat'] ?></p>
                            <hr>
                            <p><strong>Total Pembayaran:</strong></p>
                            <h3>Rp <?= number_format($pesanan_detail['total_harga'], 0, ',', '.') ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="pesanan-saya.php" class="btn warna2 text-white">Kembali ke Daftar Pesanan</a>
            </div>
        </div>
    </div>

    <?php include "footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="fontawesome/js/all.min.js"></script>
</body>
</html> 