<?php
session_start();
require_once '../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Ambil informasi gambar sebelum menghapus
    $query = "SELECT foto FROM produk WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $produk = mysqli_fetch_assoc($result);
    
    // Hapus file gambar jika ada
    if ($produk && !empty($produk['foto'])) {
        $file_gambar = "../gambar_produk/" . $produk['foto'];
        if (file_exists($file_gambar)) {
            unlink($file_gambar);
        }
    }
    
    // Hapus data dari database
    $query_hapus = "DELETE FROM produk WHERE id = ?";
    $stmt_hapus = mysqli_prepare($koneksi, $query_hapus);
    mysqli_stmt_bind_param($stmt_hapus, "i", $id);
    
    if (mysqli_stmt_execute($stmt_hapus)) {
        $_SESSION['success'] = "Produk berhasil dihapus";
    } else {
        $_SESSION['error'] = "Gagal menghapus produk";
    }
    
    mysqli_stmt_close($stmt_hapus);
}

header("Location: produk.php");
exit;
?>
