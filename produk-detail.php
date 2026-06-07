<?php
include "config/koneksi.php";

$id = htmlspecialchars($_GET['id']);
$queryProduk = mysqli_query($koneksi, "SELECT * FROM produk WHERE id = '$id'");
$produk = mysqli_fetch_assoc($queryProduk);

$queryProdukTerkait = mysqli_query($koneksi, "SELECT * FROM produk WHERE kategori_id = '$produk[kategori_id]' AND id != '$produk[id]' LIMIT 4");
$queryProdukLain = mysqli_query($koneksi, "SELECT * FROM produk WHERE kategori_id != '$produk[kategori_id]' LIMIT 4");

// Ambil rating produk dengan query yang lebih sederhana
$queryRating = "SELECT 
    AVG(r.rating) as average_rating,
    COUNT(r.id) as total_ratings
    FROM produk p 
    LEFT JOIN product_ratings r ON p.id = r.product_id
    WHERE p.id = ?";

$stmt = $koneksi->prepare($queryRating);
if (!$stmt) {
    // Debug: tampilkan error jika query gagal
    error_log("Query Error: " . $koneksi->error);
    $averageRating = 0;
    $totalRatings = 0;
} else {
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $ratingData = $stmt->get_result()->fetch_assoc();
    $averageRating = round($ratingData['average_rating'], 1) ?: 0;
    $totalRatings = $ratingData['total_ratings'] ?: 0;
}

// Ambil review secara terpisah
$queryReviews = "SELECT 
    r.rating,
    r.review,
    r.created_at,
    u.username
    FROM product_ratings r
    JOIN users_public u ON r.user_id = u.id
    WHERE r.product_id = ?
    ORDER BY r.created_at DESC";

$reviews = []; // Inisialisasi array reviews kosong
$stmt = $koneksi->prepare($queryReviews);
if ($stmt) {
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $reviews[] = $row;
    }
}

// Proses submit rating
if(isset($_POST['submit_rating']) && isset($_SESSION['user_id'])) {
    $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
    $review = filter_input(INPUT_POST, 'review', FILTER_SANITIZE_STRING);
    $user_id = $_SESSION['user_id'];
    
    if($rating >= 1 && $rating <= 5) {
        $stmt = $koneksi->prepare("INSERT INTO product_ratings (product_id, user_id, rating, review) 
                                  VALUES (?, ?, ?, ?) 
                                  ON DUPLICATE KEY UPDATE rating = ?, review = ?");
        $stmt->bind_param("iiisss", $id, $user_id, $rating, $review, $rating, $review);
        
        if($stmt->execute()) {
            header("Location: produk-detail.php?id=$id&rated=1");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Online | Produk Detail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

<div class="container-fluid py-5">
    <div class="container">
        <div class="row flex-column">
           <div class="col-12 mb-4 text-center">
    <img
        src="gambar_produk/<?php echo $produk['foto']; ?>"
        alt="<?php echo $produk['nama']; ?>"
        class="img-fluid"
        style="max-width: 420px; height: auto;"
    >
</div>

            <div class="col-12">
                <h2><?php echo $produk['nama']; ?></h2>
                <p class="fs-5 text-break"><?php echo nl2br(htmlspecialchars($produk['detail'], ENT_QUOTES, 'UTF-8')); ?></p>
            </div>
        </div>
    </div>
</div>


    
   

            
    </div>


    <div class="container-fluid py-5 warna3">
        <div class="container">
            <h2 class="mb-4">Baca berita lainnya</h2>
            <div class="row g-4">
            <?php while($produkTerkait = mysqli_fetch_assoc($queryProdukTerkait)){?>
             <div class="col-6 col-md-4 col-lg-3">
                <div class="card h-100">
                    <div class="card-img-top position-relative overflow-hidden" style="aspect-ratio: 1/1;">
                        <a href="produk-detail.php?id=<?php echo $produkTerkait['id']; ?>">
                            <img src="gambar_produk/<?php echo $produkTerkait['foto']; ?>" class="w-100 h-100 object-fit-cover" alt="<?php echo $produkTerkait['nama']; ?>">
                        </a>
                    </div>
                </div>
             </div>
             <?php } ?>
            </div>
        </div>
    </div>

    <div class="container-fluid py-5">
        <div class="container">
            <h2 class="mb-4">Berita lainnya</h2>
            <div class="row g-4">
             <?php while($produkLain = mysqli_fetch_assoc($queryProdukLain)){?>
             <div class="col-6 col-md-4 col-lg-3">
                <div class="card h-100">
                    <div class="card-img-top position-relative overflow-hidden" style="aspect-ratio: 1/1;">
                        <a href="produk-detail.php?id=<?php echo $produkLain['id']; ?>">
                            <img src="gambar_produk/<?php echo $produkLain['foto']; ?>" class="w-100 h-100 object-fit-cover" alt="<?php echo $produkLain['nama']; ?>">
                        </a>
                    </div>
                </div>
             </div>
             <?php } ?>

            </div>
        </div>
    </div>

    <?php include "footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="fontawesome/js/all.min.js"></script>
    <style>
    .rating {
        display: flex;
        flex-direction: row-reverse;
        gap: 0.3rem;
        font-size: 1.5rem;
        justify-content: flex-end;
    }

    .rating input {
        display: none;
    }

    .rating label {
        cursor: pointer;
        color: #ccc;
        transition: color 0.2s;
    }

    .rating input:checked ~ label,
    .rating label:hover,
    .rating label:hover ~ label {
        color: #ffc107;
    }
    </style>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const stars = document.querySelectorAll('.rating label');
        stars.forEach(star => {
            star.addEventListener('mouseover', function() {
                this.style.transform = 'scale(1.1)';
            });
            star.addEventListener('mouseout', function() {
                this.style.transform = 'scale(1)';
            });
        });
    });
    </script>
</body>
</html>
