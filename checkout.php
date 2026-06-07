<?php
session_start();
require_once 'config/koneksi.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Ambil data user terlebih dahulu
$user_id = $_SESSION['user_id'];
$stmt = $koneksi->prepare("SELECT * FROM users_public WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Query untuk mengambil data cart dan menghitung total
$query = "SELECT c.*, p.nama, p.harga, (p.harga * c.jumlah) as subtotal 
          FROM keranjang c 
          JOIN produk p ON c.produk_id = p.id 
          WHERE c.user_id = $user_id";

$result = $koneksi->query($query);
$cart_items = [];
$total = 0;

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $cart_items[] = [
            'produk_id' => $row['produk_id'],
            'nama' => $row['nama'],
            'harga' => $row['harga'],
            'jumlah' => $row['jumlah'],
            'subtotal' => $row['subtotal']
        ];
        $total += $row['subtotal'];
    }
}

if(isset($_POST['checkout'])) {
    // Ambil data dari form
    $user_id = $_SESSION['user_id'];
    $nama_penerima = $user['nama_lengkap']; 
    $alamat = $_POST['alamat'];
    $no_telp = $user['no_telp'];
    
    // Debug values
    echo "<!-- Debug values:
    user_id: $user_id
    nama_penerima: $nama_penerima
    alamat: $alamat
    no_telp: $no_telp
    total: $total
    -->";
    
    // Query sesuai dengan struktur tabel
    $query = "INSERT INTO pesanan (user_id, nama_penerima, no_telp, alamat, total_harga, status) 
              VALUES (?, ?, ?, ?, ?, 'pending')";
    echo "<!-- Query: $query -->";
    
    $stmt = $koneksi->prepare($query);
    if (!$stmt) {
        echo "<!-- MySQL Error: " . $koneksi->error . " -->";
        echo "<!-- MySQL Errno: " . $koneksi->errno . " -->";
        die("Prepare failed: " . $koneksi->error);
    }
    
    $stmt->bind_param("isssd", $user_id, $nama_penerima, $no_telp, $alamat, $total);
    
    if($stmt->execute()) {
        $pesanan_id = $koneksi->insert_id;
        
        // Pindahkan item dari keranjang ke pesanan_detail
        foreach($cart_items as $item) {
            $detail_query = "INSERT INTO pesanan_detail (pesanan_id, produk_id, jumlah, harga) 
                      VALUES (?, ?, ?, ?)";
            $detail_stmt = $koneksi->prepare($detail_query);
            if (!$detail_stmt) {
                echo "<!-- Detail prepare failed: " . $koneksi->error . " -->";
                die("Detail prepare failed: " . $koneksi->error);
            }
            $detail_stmt->bind_param("iiid", $pesanan_id, $item['produk_id'], $item['jumlah'], $item['harga']);
            $detail_stmt->execute();
        }
        
        // Kosongkan keranjang
        mysqli_query($koneksi, "DELETE FROM keranjang WHERE user_id = $user_id");
        
        // Redirect ke halaman sukses
        header("Location: checkout-success.php?order_id=" . $pesanan_id);
        exit();
    }
}

// Tampilkan ringkasan pesanan
echo "<!-- Total items: " . count($cart_items) . " -->";
echo "<!-- Total harga: " . $total . " -->";

// Tambahkan debugging setelah query
$query = "SELECT c.*, p.nama, p.harga, (p.harga * c.jumlah) as subtotal 
          FROM keranjang c 
          JOIN produk p ON c.produk_id = p.id 
          WHERE c.user_id = $user_id";
echo "<!-- Query: " . $query . " -->";

$result = $koneksi->query($query);
if (!$result) {
    echo "<!-- Error: " . $koneksi->error . " -->";
}

// Debug cart items
echo "<!-- Cart Items: -->";
foreach ($cart_items as $item) {
    echo "<!-- 
    Product: {$item['nama']}
    Quantity: {$item['jumlah']}
    Harga: {$item['harga']}
    Subtotal: {$item['subtotal']}
    -->";
}
echo "<!-- Total: " . $total . " -->";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="container py-5">
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header warna1 text-white">
                        <h5 class="mb-0">Detail Pengiriman</h5>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars(isset($user['nama_lengkap']) ? $user['nama_lengkap'] : '') ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">No. Telepon</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars(isset($user['no_telp']) ? $user['no_telp'] : '') ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat Pengiriman</label>
                                <textarea name="alamat" class="form-control" rows="3" required><?= htmlspecialchars(isset($user['alamat']) ? $user['alamat'] : '') ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Metode Pembayaran</label>
                                <select name="payment_method" class="form-control" required>
                                    <option value="">Pilih metode pembayaran</option>
                                    <option value="transfer_bca">Transfer BCA</option>
                                    <option value="transfer_mandiri">Transfer Mandiri</option>
                                    <option value="transfer_bni">Transfer BNI</option>
                                </select>
                            </div>
                            
                            <div class="card mt-4">
                                <div class="card-header warna1 text-white">
                                    <h5 class="mb-0">Ringkasan Pesanan</h5>
                                </div>
                                <div class="card-body">
                                    <?php foreach($cart_items as $item): ?>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span><?= htmlspecialchars($item['nama']) ?> x <?= $item['jumlah'] ?></span>
                                            <span>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                    <hr>
                                    <div class="d-flex justify-content-between mb-2">
                                        <strong>Total</strong>
                                        <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong>
                                    </div>
                                    <button type="submit" name="checkout" class="btn warna2 text-white w-100">Bayar Sekarang</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include "footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 