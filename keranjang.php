<?php
require_once 'config/koneksi.php';
session_start();

// Cek login
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Tambah produk ke keranjang
if(isset($_GET['id'])) {
    $produk_id = $_GET['id'];
    $check_query = mysqli_query($koneksi, "SELECT * FROM keranjang WHERE user_id = $user_id AND produk_id = $produk_id");
    
    if(mysqli_num_rows($check_query) > 0) {
        // Update jumlah jika produk sudah ada
        mysqli_query($koneksi, "UPDATE keranjang SET jumlah = jumlah + 1 WHERE user_id = $user_id AND produk_id = $produk_id");
    } else {
        // Tambah produk baru ke keranjang
        mysqli_query($koneksi, "INSERT INTO keranjang (user_id, produk_id) VALUES ($user_id, $produk_id)");
    }
    header("Location: keranjang.php");
    exit();
}

// Hapus dari keranjang
if(isset($_GET['delete'])) {
    $cart_id = $_GET['delete'];
    mysqli_query($koneksi, "DELETE FROM keranjang WHERE id = $cart_id AND user_id = $user_id");
    header("Location: keranjang.php");
    exit();
}

// Update jumlah
if(isset($_POST['update'])) {
    $cart_id = $_POST['cart_id'];
    $jumlah = $_POST['jumlah'];
    mysqli_query($koneksi, "UPDATE keranjang SET jumlah = $jumlah WHERE id = $cart_id AND user_id = $user_id");
    header("Location: keranjang.php");
    exit();
}

// Ambil data keranjang
$query = "SELECT k.*, p.nama as nama_produk, p.harga, p.foto 
          FROM keranjang k
          JOIN produk p ON k.produk_id = p.id 
          WHERE k.user_id = $user_id";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="container-fluid banner-produk d-flex align-items-center">
        <div class="container">
            <h1 class="text-white text-center">Keranjang Belanja</h1>
        </div>
    </div>

    <div class="container-fluid py-5">
        <div class="container">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="warna1 text-white">
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $total = 0;
                            while($row = mysqli_fetch_assoc($result)): 
                                $subtotal = $row['harga'] * $row['jumlah'];
                                $total += $subtotal;
                            ?>
                            <tr>
                                <td>
                                    <img src="gambar_produk/<?= $row['foto'] ?>" alt="<?= $row['nama_produk'] ?>" style="width: 50px;">
                                    <?= $row['nama_produk'] ?>
                                </td>
                                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                                <td>
                                    <form method="post" class="d-inline">
                                        <input type="hidden" name="cart_id" value="<?= $row['id'] ?>">
                                        <input type="number" name="jumlah" value="<?= $row['jumlah'] ?>" min="1" class="form-control w-auto d-inline" style="width: 70px !important;">
                                        <button type="submit" name="update" class="btn btn-sm warna2 text-white">Update</button>
                                    </form>
                                </td>
                                <td>Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                                <td>
                                    <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td colspan="2"><strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="text-end mt-3">
                    <a href="produk.php" class="btn warna2 text-white">Lanjut Belanja</a>
                    <a href="checkout.php" class="btn warna1 text-white">Checkout</a>
                </div>
            <?php else: ?>
                <div class="text-center">
                    <p>Keranjang belanja kosong</p>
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
