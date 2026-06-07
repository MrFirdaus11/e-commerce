<?php
session_start();
require_once 'config/koneksi.php';

if(!isset($_SESSION['user_id']) || !isset($_GET['order_id'])) {
    header("Location: login.php");
    exit();
}

$order_id = $_GET['order_id'];
$user_id = $_SESSION['user_id'];

// Ambil data pesanan
$stmt = $koneksi->prepare("
    SELECT o.*, p.payment_proof, p.status as payment_status 
    FROM orders o 
    LEFT JOIN payments p ON o.id = p.order_id 
    WHERE o.id = ? AND o.user_id = ?
");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if(!$order) {
    header("Location: profile.php");
    exit();
}

// Upload bukti pembayaran
if(isset($_POST['upload_payment'])) {
    $target_dir = "bukti_pembayaran/";
    $file_extension = strtolower(pathinfo($_FILES["payment_proof"]["name"], PATHINFO_EXTENSION));
    $new_filename = "payment_" . $order_id . "_" . time() . "." . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    // Cek file adalah gambar
    if(getimagesize($_FILES["payment_proof"]["tmp_name"]) !== false) {
        if(move_uploaded_file($_FILES["payment_proof"]["tmp_name"], $target_file)) {
            // Insert atau update bukti pembayaran
            $stmt = $koneksi->prepare("
                INSERT INTO payments (order_id, amount, payment_proof) 
                VALUES (?, ?, ?) 
                ON DUPLICATE KEY UPDATE payment_proof = ?, status = 'pending'
            ");
            $stmt->bind_param("idss", $order_id, $order['total_amount'], $new_filename, $new_filename);
            
            if($stmt->execute()) {
                $success = "Bukti pembayaran berhasil diupload!";
                // Refresh halaman
                header("Location: payment.php?order_id=" . $order_id);
                exit();
            }
        }
    }
    $error = "Gagal mengupload bukti pembayaran!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header warna1 text-white">
                        <h5 class="mb-0">Informasi Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <?php if(isset($success)): ?>
                            <div class="alert alert-success"><?= $success ?></div>
                        <?php endif; ?>
                        <?php if(isset($error)): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>

                        <div class="alert alert-info">
                            <h5>Total Pembayaran: Rp <?= number_format($order['total_amount']) ?></h5>
                            <p class="mb-0">Silakan transfer ke rekening berikut:</p>
                            <?php if($order['payment_method'] == 'transfer_bca'): ?>
                                <p class="mb-0">BCA: 1234567890 (a.n. Nama Toko)</p>
                            <?php elseif($order['payment_method'] == 'transfer_mandiri'): ?>
                                <p class="mb-0">Mandiri: 0987654321 (a.n. Nama Toko)</p>
                            <?php elseif($order['payment_method'] == 'transfer_bni'): ?>
                                <p class="mb-0">BNI: 1122334455 (a.n. Nama Toko)</p>
                            <?php endif; ?>
                        </div>

                        <?php if(!isset($order['payment_proof'])): ?>
                            <form method="post" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label">Upload Bukti Pembayaran</label>
                                    <input type="file" class="form-control" name="payment_proof" required accept="image/*">
                                </div>
                                <button type="submit" name="upload_payment" class="btn warna2 text-white">Upload Bukti Pembayaran</button>
                            </form>
                        <?php else: ?>
                            <div class="text-center">
                                <img src="bukti_pembayaran/<?= $order['payment_proof'] ?>" class="img-fluid mb-3" style="max-height: 300px;">
                                <p>Status: 
                                    <?php if($order['payment_status'] == 'pending'): ?>
                                        <span class="badge bg-warning">Menunggu Verifikasi</span>
                                    <?php elseif($order['payment_status'] == 'verified'): ?>
                                        <span class="badge bg-success">Pembayaran Terverifikasi</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Pembayaran Ditolak</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include "footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 