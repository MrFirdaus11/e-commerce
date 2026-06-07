<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/session.php';

// Pastikan user sudah login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: login.php');
    exit;
}

$queryKategori = mysqli_query($koneksi, "SELECT * FROM kategori");

if(isset($_POST['tambahProduk'])){
    $nama = htmlspecialchars($_POST['nama']);
    $kategori = htmlspecialchars($_POST['kategori']);
    $harga = 0;
    $stok = 0;
    $deskripsi = htmlspecialchars($_POST['deskripsi']);

    // Proses upload gambar
    $namaFile = '';
    $uploadSuccess = true;
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0){
        $targetDir = __DIR__ . "/../gambar_produk/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $fileExtension = strtolower(pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION));
        $namaFile = time() . '_' . uniqid() . '.' . $fileExtension;
        $targetFile = $targetDir . $namaFile;
        
        // Cek apakah file adalah gambar
        $allowedTypes = array('jpg', 'jpeg', 'png', 'gif');
        if(in_array($fileExtension, $allowedTypes)){
            if(!move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFile)){
                $uploadSuccess = false;
                $errorMessage = "Maaf, terjadi kesalahan saat mengupload file.";
            }
        } else {
            $uploadSuccess = false;
            $errorMessage = "Maaf, hanya file JPG, JPEG, PNG & GIF yang diizinkan.";
        }
    }

    if($uploadSuccess){
        $queryTambah = mysqli_query($koneksi, "INSERT INTO produk (kategori_id, nama, harga, detail, ketersediaan_stok, foto) 
                                             VALUES('$kategori', '$nama', '$harga', '$deskripsi', '$stok', '$namaFile')");

        if($queryTambah){
            echo "<script>alert('Berita berhasil ditambahkan'); window.location='produk.php';</script>";
            exit;
        } else {
            echo "<script>alert('Gagal menambahkan berita: " . mysqli_error($koneksi) . "');</script>";
        }
    } else {
        echo "<script>alert('$errorMessage');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require 'navbar.php'; ?>
    <div class="container mt-5">
        <h2>Tambah Berita Baru</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="nama" class="form-label">Judul Berita</label>
                <input type="text" class="form-control" id="nama" name="nama" required>
            </div>
            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <select name="kategori" id="kategori" class="form-select" required>
                    <option value="">Pilih Kategori</option>
                    <?php while($kategori = mysqli_fetch_assoc($queryKategori)): ?>
                        <option value="<?= $kategori['id']; ?>"><?= $kategori['nama']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Isi Berita</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="8" required></textarea>
            </div>
            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar Berita</label>
                <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
            </div>
            <button type="submit" name="tambahProduk" class="btn btn-primary">Tambah Berita</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
