<?php
include 'config/koneksi.php';
$queryProduk = mysqli_query($koneksi, "SELECT id, nama, harga, stok, foto, detail FROM produk LIMIT 6");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container-fluid banner d-flex justify-content-center align-items-center">
        <div class="container text-center text-white px-3"><br>
            <h1 class="fs-2 fs-md-1">Galaksi Digital</h1>
            <h3 class="fs-5 fs-md-3"> Kami Menyediakan Berbagai info manarik seputar dunia AI, yang terkini dan terpercaya.</h3>
            <div class="col-12 col-md-8 mx-auto">
                <form method="get" action="produk.php">
                    <div class="input-group input-group-lg my-4">
                        <input type="text" class="form-control" placeholder="Cari berita" name="keyword">
                        <button type="submit" class="btn warna2">Cari</button></br>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--kategori-->
    <div class="container-fluid py-5">
        <div class="container text-center">
            <h3>Berita terkini</h3>

            <div class="row mt-5">
                <div class="col-md-4 mb-3">
                    <div class="highlighted-kategori Smartphone d-flex justify-content-center align-items-center">
                    <h4 class="text-white"><a href="produk.php?kategori=Smartphone">Berita AI</a></h4>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="highlighted-kategori Headphone d-flex justify-content-center align-items-center">
                    <h4 class="text-white"><a href="produk.php?kategori=Headphone">Teknologi & inovasi</a></h4>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="highlighted-kategori Jam_tangan_pria d-flex justify-content-center align-items-center">
                    <h4 class="text-white"><a href="produk.php?kategori=Jam Tangan pria">Tools dan aplikasi AI</a></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- tentang kami -->
    <div class="container-fluid py-5 warna3 py-5">
        <div class="container text-center">
            <h3>Tentang Kami</h3>
            <p class="fs-5 mt-3">Website ini di buat untuk memberikan informasi edukasi seputar dunia teknologi, lebih tepatnya dunia AI.</p>
        </div>
    </div>

    <!-- produk -->
    <div class="container-fluid py-5">
        <div class="container text-center">
            <h3>Berita</h3>
            <div class="row mt-5">
            <?php while($data = mysqli_fetch_array($queryProduk)){?>
                <div class="col-sm-6 col-md-4 mb-3">
                    <div class="card">
                        <div class="image-box">
                            <img src="gambar_produk/<?php echo $data['foto']; ?>" class="card-img-top" alt="...">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $data['nama']; ?></h5>
                            <p class="card-text text-truncate"><?php echo $data['detail']; ?></p>
                            <!-- <p class="card-text">Headline <?php echo $data['harga']; ?></p> -->
                            <a href=produk-detail.php?id=<?php echo $data['id']; ?>" class="btn warna2 text-white">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
            </div>
            <a href="produk.php" class="btn warna3 mt-3">Lihat Semua</a>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="fontawesome/js/all.min.js"></script>
 </body>
 </html>