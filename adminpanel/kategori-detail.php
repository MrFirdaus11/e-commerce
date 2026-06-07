<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/session.php';

// Pastikan variabel $id_kategori sudah didefinisikan, misalnya dari parameter URL
$id_kategori = isset($_GET['p']) ? $_GET['p'] : null;

if (!$id_kategori) {
    die("ID kategori tidak ditemukan");
}

$queryKategori = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id = '$id_kategori'");
$dataKategori = mysqli_fetch_assoc($queryKategori);

if (!$dataKategori) {
    die("Kategori tidak ditemukan");
}

// Pagination
$limit = 12; // Jumlah produk per halaman
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Query untuk mengambil produk dalam kategori
$queryProduk = mysqli_query($koneksi, "SELECT * FROM produk WHERE kategori_id = '$id_kategori' LIMIT $start, $limit");
$totalProduk = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM produk WHERE kategori_id = '$id_kategori'"));
$totalPages = ceil($totalProduk / $limit);

// Sorting
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'default';
$orderBy = "nama ASC"; // Default sorting

if ($sort == 'price_asc') {
    $orderBy = "harga ASC";
} elseif ($sort == 'price_desc') {
    $orderBy = "harga DESC";
} elseif ($sort == 'name_asc') {
    $orderBy = "nama ASC";
} elseif ($sort == 'name_desc') {
    $orderBy = "nama DESC";
}

$queryProduk = mysqli_query($koneksi, "SELECT * FROM produk WHERE kategori_id = '$id_kategori' ORDER BY $orderBy LIMIT $start, $limit");

// Periksa apakah query berhasil
if (!$queryProduk) {
    die("Error in query: " . mysqli_error($koneksi));
}

error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kategori - <?php echo $dataKategori['nama']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<style>
    .no-decoration {
        text-decoration: none;
    }
    .breadcrumb-item a {
        color: inherit;
        text-decoration: none;
    }
    .breadcrumb-item.active {
        color: inherit;
    }
</style>

<body>
    <?php require "navbar.php"; ?>

    <div class="container mt-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item no-decoration"><i class="fa-solid fa-house"></i> <a href="index.php">Home</a></li>
                <li class="breadcrumb-item no-decoration"><a href="kategori.php">Kategori</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo $dataKategori['nama']; ?></li>
            </ol>
        </nav>

        <h1><?php echo htmlspecialchars($dataKategori['nama']); ?></h1>
        <?php if (!empty($dataKategori['deskripsi'])): ?>
            <p><?php echo nl2br(htmlspecialchars($dataKategori['deskripsi'])); ?></p>
        <?php else: ?>
            <p>Tidak ada deskripsi untuk kategori ini.</p>
        <?php endif; ?>

        <div class="row mb-4">
            <div class="col-md-6">
                <p class="mb-0">Total Produk: <?php echo $totalProduk; ?></p>
            </div>
            <div class="col-md-6 text-end">
                <form action="" method="get" class="form-inline">
                    <input type="hidden" name="p" value="<?php echo $id_kategori; ?>">
                    <select name="sort" class="form-select d-inline-block w-auto" onchange="this.form.submit()">
                        <option value="default" <?php echo $sort == 'default' ? 'selected' : ''; ?>>Urutkan</option>
                        <option value="price_asc" <?php echo $sort == 'price_asc' ? 'selected' : ''; ?>>Harga: Rendah ke Tinggi</option>
                        <option value="price_desc" <?php echo $sort == 'price_desc' ? 'selected' : ''; ?>>Harga: Tinggi ke Rendah</option>
                        <option value="name_asc" <?php echo $sort == 'name_asc' ? 'selected' : ''; ?>>Nama: A-Z</option>
                        <option value="name_desc" <?php echo $sort == 'name_desc' ? 'selected' : ''; ?>>Nama: Z-A</option>
                    </select>
                </form>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
            <?php
            while($data = mysqli_fetch_array($queryProduk)){
                $imagePath = "../gambar_produk/" . $data['foto'];
            ?>
            <div class="col">
                <div class="card h-100">
                    <?php if (file_exists($imagePath) && is_file($imagePath)): ?>
                        <img src="<?php echo htmlspecialchars($imagePath); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($data['nama']); ?>" style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <img src="../gambar_produk/default.jpg" class="card-img-top" alt="Image not found" style="height: 200px; object-fit: cover;">
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($data['nama']); ?></h5>
                        <p class="card-text mb-4">Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></p>
                        <a href="produk-detail.php?p=<?php echo $data['id']; ?>" class="btn btn-primary mt-auto">Detail</a>
                    </div>
                </div>
            </div>
            <?php
            }
            ?>
        </div>

        <?php if ($totalPages > 1) : ?>
            <nav aria-label="Page navigation" class="mt-4">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                        <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                            <a class="page-link" href="?p=<?php echo $id_kategori; ?>&page=<?php echo $i; ?>&sort=<?php echo $sort; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
