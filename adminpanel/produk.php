<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/session.php';

// Pastikan user sudah login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: login.php');
    exit;
}

// Inisialisasi variabel
$search = isset($_GET['search']) ? $_GET['search'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'nama_asc';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$start = ($page - 1) * $limit;

// Buat query WHERE untuk pencarian
$whereClause = "";
if (!empty($search)) {
    $whereClause = "WHERE nama LIKE '%$search%'";
}

// Buat query ORDER BY untuk pengurutan
$orderBy = "nama ASC";
if ($sort == 'nama_desc') {
    $orderBy = "nama DESC";
} elseif ($sort == 'harga_asc') {
    $orderBy = "harga ASC";
} elseif ($sort == 'harga_desc') {
    $orderBy = "harga DESC";
}

// Hitung total produk
$result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM produk $whereClause");
if (!$result) {
    die("Error in query: " . mysqli_error($koneksi));
}
$row = mysqli_fetch_assoc($result);
$totalProduk = $row['total'];

// Hitung total halaman
$totalPages = ceil($totalProduk / $limit);

// Ambil data produk
$queryProduk = mysqli_query($koneksi, "SELECT * FROM produk $whereClause ORDER BY $orderBy LIMIT $start, $limit");
if (!$queryProduk) {
    die("Error in query: " . mysqli_error($koneksi));
}

$jumlahDataProduk = mysqli_num_rows($queryProduk);

$queryKategori = mysqli_query($koneksi, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require 'navbar.php'; ?>
    <div class="container mt-5">
        <h2>Daftar Berita</h2>

        <!-- Form pencarian dan sorting -->
        <div class="mb-3">
            <form action="" method="GET" class="row g-3">
                <div class="col-md-6">
                    <input type="text" name="search" class="form-control" placeholder="Cari Berita..." value="<?= htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-4">
                    <select name="sort" class="form-select">
                        <option value="nama_asc" <?= $sort == 'nama_asc' ? 'selected' : ''; ?>>Nama (A-Z)</option>
                        <option value="nama_desc" <?= $sort == 'nama_desc' ? 'selected' : ''; ?>>Nama (Z-A)</option>
                        <option value="harga_asc" <?= $sort == 'harga_asc' ? 'selected' : ''; ?>>Harga (Terendah - Tertinggi)</option>
                        <option value="harga_desc" <?= $sort == 'harga_desc' ? 'selected' : ''; ?>>Harga (Tertinggi - Terendah)</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">Terapkan</button>
                </div>
            </form>
        </div>

        <!-- Tabel produk -->
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = $start + 1;
                while ($data = mysqli_fetch_array($queryProduk)) {
                    $queryKategoriProduk = mysqli_query($koneksi, "SELECT nama FROM kategori WHERE id = " . $data['kategori_id']);
                    $kategoriProduk = mysqli_fetch_assoc($queryKategoriProduk);
                ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $data['nama']; ?></td>
                        <td><?= $kategoriProduk['nama']; ?></td>
                       
                      
                        <td>
                            <a href="produk-detail.php?p=<?= $data['id']; ?>" class="btn btn-info btn-sm">Detail</a>
                            <a href="edit-produk.php?p=<?php echo $data['id']; ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="hapus-produk.php?id=<?= $data['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                    <li class="page-item <?= $i == $page ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?= $i; ?>&search=<?= urlencode($search); ?>&sort=<?= $sort; ?>"><?= $i; ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>

        <a href="tambah-produk.php" class="btn btn-primary mb-3">Tambah Berita</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
