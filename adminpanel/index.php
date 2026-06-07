<?php
require_once '../config/koneksi.php';  // Tambahkan baris ini
require_once 'session.php';
// require_once 'navbar.php';

// Periksa apakah user sudah login
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: login.php');
    exit;
}

$queryKategori = mysqli_query($koneksi, "SELECT * FROM kategori");
$jumlahKategori = mysqli_num_rows($queryKategori);

$queryProduk = mysqli_query($koneksi, "SELECT * FROM produk");
$jumlahProduk = mysqli_num_rows($queryProduk);

// Tambahkan query untuk mendapatkan jumlah pengguna
$queryPengguna = mysqli_query($koneksi, "SELECT * FROM users");
$jumlahPengguna = mysqli_num_rows($queryPengguna);

// Hapus atau komentari var_dump($_SESSION) jika tidak diperlukan lagi
// var_dump($_SESSION);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<style>
    .kotak {
        border: solid;
    }

    .summary-kategori {
        background-color: #0a6b4a;
        border-radius: 15px;
    }

    .no-decoration {
        text-decoration: none;
    }

    .summary-produk {
        background-color: #0a516b;
        border-radius: 15px;
    }

    .summary-pengguna {
        background-color: #6b0a51;
        border-radius: 15px;
    }
</style>


<body>
    <?php require 'navbar.php'; ?>
    <div class="container mt-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page"><i class="fa-solid fa-house"></i>Home</li>
            </ol>
        </nav>
        <h2>Selamat Datang <?php echo $_SESSION['username']; ?></h2>

        <div class="container mt-5">
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <div class="summary-kategori p-3">    
                        <div class="row">
                            <div class="col-6">
                                <i class="fa fa-align-justify fa-7x text-black-50"></i>
                            </div>
                            <div class="col-6 text-white">
                                <h3 class="fs-2">Kategori</h3>
                                <p class="fs-4"><?php echo $jumlahKategori; ?></p>
                                <p><a href="kategori.php" class="text-white no-decoration">Lihat Kategori</a></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <div class="summary-produk p-3">
                        <div class="row">
                            <div class="col-6">
                                <i class="fa fa-box fa-7x text-black-50"></i>
                            </div>
                            <div class="col-6 text-white">
                                <h3 class="fs-2">Berita</h3>
                                <p class="fs-4"><?php echo $jumlahProduk; ?></p>
                                <p><a href="produk.php" class="text-white no-decoration">Lihat Berita</a></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12 mb-3">
                    <div class="summary-pengguna p-3">
                        <div class="row">
                            <div class="col-6">
                                <i class="fa fa-users fa-7x text-black-50"></i>
                            </div>
                            <div class="col-6 text-white">
                                <h3 class="fs-2">Pengguna</h3>
                                <p class="fs-4"><?php echo $jumlahPengguna; ?></p>
                                <p><a href="pengguna.php" class="text-white no-decoration">Lihat Pengguna</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>




    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>

