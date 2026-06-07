<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/session.php';

// Pastikan variabel $id_produk sudah didefinisikan, misalnya dari parameter URL
$id_produk = isset($_GET['p']) ? $_GET['p'] : null;

if (!$id_produk) {
    die("ID produk tidak ditemukan");
}

$query = mysqli_prepare($koneksi, "SELECT * FROM produk WHERE id = ?");
mysqli_stmt_bind_param($query, "i", $id_produk);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$produk = mysqli_fetch_assoc($result);

if (!$produk) {
    die("Produk tidak ditemukan");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Berita - <?php echo htmlspecialchars($produk['nama']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require 'navbar.php'; ?>
    
    <div class="container mt-5">
        <h1 class="mb-4"><?php echo htmlspecialchars($produk['nama']); ?></h1>
        <div class="row">
            <div class="col-md-6 mb-4">
                <?php if (!empty($produk['foto']) && file_exists("../gambar_produk/" . $produk['foto'])): ?>
                    <img src="../gambar_produk/<?php echo htmlspecialchars($produk['foto']); ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($produk['nama']); ?>">
                <?php else: ?>
                    <div class="alert alert-warning">Gambar tidak tersedia</div>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Informasi Berita</h5>
                        <h6 class="mt-4">Isi Berita:</h6>
                        <p class="card-text"><?php echo nl2br(htmlspecialchars($produk['detail'])); ?></p>
                        <a href="kategori-detail.php?p=<?php echo $produk['kategori_id']; ?>" class="btn btn-secondary mt-3">Kembali ke Kategori</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
