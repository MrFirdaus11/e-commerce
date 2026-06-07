<?php
include "config/koneksi.php";

$queryKategori = mysqli_query($koneksi, "SELECT * FROM kategori");


// get produk search
if(isset($_GET['keyword'])){
    $queryProduk = mysqli_query($koneksi, "SELECT * FROM produk WHERE nama LIKE '%$_GET[keyword]%'");
}

// get produk kategori
else if(isset($_GET['kategori'])){
    $queryGetKategori = mysqli_query($koneksi, "SELECT id FROM kategori WHERE nama = '$_GET[kategori]'");
    $kategoriId = mysqli_fetch_array($queryGetKategori);

    $queryProduk = mysqli_query($koneksi, "SELECT * FROM produk WHERE kategori_id = '$kategoriId[id]'");
}

// get produk default
else{
    $queryProduk = mysqli_query($koneksi, "SELECT * FROM produk");
}

$countProduk = mysqli_num_rows($queryProduk);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita seputar AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <!-- banner -->
     <div class="container-fluid banner-produk d-flex align-items-center">
        <div class="container">
            <h1 class="text-white text-white text-center">Berita</h1>
        </div>
     </div>



     <!-- produk -->
     <div class="container-fluid py-5">
        <div class="row">
            <div class="col-12">
            <h3 class="text-center mb-3">Berita</h3>
                <div class="row">

                <?php 
                    if($countProduk<1){
                ?>
                    <h4 class="text-center my-5">Produk tidak ditemukan</h4>
                <?php 
                    } 
                ?>

                <?php while($produk = mysqli_fetch_array($queryProduk)){ ?>
                    <div class="col-6 col-md-4 col-lg-3 mb-4">
                        <div class="card h-100">
                            <div class="image-box">
                                <img src="gambar_produk/<?php echo $produk['foto']; ?>" class="card-img-top" alt="">
                            </div>
                            <div class="card-body">
                                <h4 class="card-title"><?php echo $produk['nama']; ?></h4>
                                <p class="card-text text-truncate"><?php echo $produk['detail']; ?></p>
                                <div class="mt-3 d-grid">
                                    <a href="produk-detail.php?id=<?php echo $produk['id']; ?>" class="btn warna3 text-white p-1">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
     </div>



     
<!-- footer -->
<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="fontawesome/js/all.min.js"></script>
</body>
</html>
