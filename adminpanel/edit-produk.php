<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/session.php';

// Pastikan ada ID produk yang dikirim
$id_produk = isset($_GET['p']) ? $_GET['p'] : null;

// Debug: tampilkan ID yang diterima
// echo "ID yang diterima: " . $id_produk;

if (!$id_produk) {
    echo "<script>
        alert('ID berita tidak ditemukan');
        window.location.href='produk.php';
    </script>";
    exit;
}

// Gunakan prepared statement untuk keamanan
$query = mysqli_prepare($koneksi, "SELECT * FROM produk WHERE id = ?");
mysqli_stmt_bind_param($query, "i", $id_produk);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_array($result);

if (!$data) {
    echo "<script>
        alert('Berita tidak ditemukan');
        window.location.href='produk.php';
    </script>";
    exit;
}

// Query untuk mengambil data kategori
$query_kategori = mysqli_query($koneksi, "SELECT * FROM kategori");

if(isset($_POST['editProduk'])){
    $nama = htmlspecialchars($_POST['nama']);
    $kategori = htmlspecialchars($_POST['kategori']);
    $harga = 0;
    $stok = 0;
    $deskripsi = htmlspecialchars($_POST['deskripsi']);
    $gambar = $_FILES['gambar'];

    $gambarLama = $data['foto'];

    if($gambar['error'] == 0){
        $namaGambar = time() . '_' . $gambar['name'];
        $tujuan = '../gambar_produk/' . $namaGambar;
        move_uploaded_file($gambar['tmp_name'], $tujuan);

        if($gambarLama && file_exists('../gambar_produk/' . $gambarLama)){
            unlink('../gambar_produk/' . $gambarLama);
        }
    } else {
        $namaGambar = $gambarLama;
    }

    $query = "UPDATE produk SET 
              nama = '$nama', 
              kategori_id = '$kategori', 
              harga = $harga, 
              ketersediaan_stok = '$stok', 
              detail = '$deskripsi',
              foto = '$namaGambar'
              WHERE id = $id_produk";
    $updateQuery = mysqli_query($koneksi, $query);

    if($updateQuery){
        echo "<script>
            alert('Berita berhasil diupdate');
            window.location.href='produk.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal mengupdate berita: " . mysqli_error($koneksi) . "');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require 'navbar.php'; ?>
    <div class="container mt-5">
        <h2>Edit Berita</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="nama" class="form-label">Judul Berita</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?= $data['nama']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <select name="kategori" id="kategori" class="form-select" required>
                    <?php while($kategori = mysqli_fetch_assoc($query_kategori)): ?>
                        <option value="<?= $kategori['id']; ?>" <?= ($kategori['id'] == $data['kategori_id']) ? 'selected' : ''; ?>>
                            <?= $kategori['nama']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Isi Berita</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="14" required><?= $data['detail']; ?></textarea>
            </div>
            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar Berita</label>
                <?php if($data['foto']): ?>
                    <img src="../gambar_produk/<?= $data['foto']; ?>" alt="<?= $data['nama']; ?>" style="width: 100px; height: 100px; object-fit: cover; display: block; margin-bottom: 10px;">
                <?php endif; ?>
                <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
            </div>
            <button type="submit" name="editProduk" class="btn btn-primary">Update Berita</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
