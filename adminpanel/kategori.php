<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/session.php';
// require_once __DIR__ . '/navbar.php';

// Tambahkan ini di bagian atas file untuk melihat error
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Gunakan $koneksi untuk query pertama
$queryKategori = mysqli_query($koneksi, "SELECT * FROM kategori");
$jumlahKategori = mysqli_num_rows($queryKategori);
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
    .no-decoration {
        text-decoration: none;
    }
</style>


<body>
    <?php require 'navbar.php'; ?>
    <div class="container mt-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="../adminpanel" class="no-decoration text-muted">
                        <i class="fa-solid fa-house"></i> Home
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Kategori</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">Tambah Kategori</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="kategori" class="form-label">Nama Kategori</label>
                                <input type="text" class="form-control" id="kategori" name="kategori" placeholder="Masukkan Nama Kategori" required>
                            </div>
                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi Kategori</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Masukkan Deskripsi Kategori"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" name="simpan_kategori">Simpan Kategori</button>
                        </form>

                        <?php
                        if(isset($_POST['simpan_kategori'])){
                            // Hapus atau jadikan komentar baris debugging berikut:
                            /* 
                            echo "Data yang dikirim: <br>";
                            echo "Kategori: " . $_POST['kategori'] . "<br>";
                            echo "Deskripsi: " . $_POST['deskripsi'] . "<br>";
                            */
                            
                            $kategori = htmlspecialchars($_POST['kategori']);
                            $deskripsi = htmlspecialchars($_POST['deskripsi']);

                            // Hapus atau jadikan komentar baris debugging query
                            /*
                            $sql = "INSERT INTO kategori (nama, deskripsi) VALUES ('$kategori', '$deskripsi')";
                            echo "Query yang dijalankan: " . $sql . "<br>";
                            */
                            
                            $queryExit = mysqli_query($koneksi, "SELECT nama FROM kategori WHERE nama='$kategori'");
                            $jumlahDataKategoriBaru = mysqli_num_rows($queryExit);

                            if($jumlahDataKategoriBaru > 0){
                                ?>
                                <div class="alert alert-danger mt-3" role="alert">
                                    Kategori sudah ada
                                </div>
                                <?php
                            } else {
                                $querySimpan = mysqli_query($koneksi, "INSERT INTO kategori (nama, deskripsi) VALUES ('$kategori', '$deskripsi')");
                                if($querySimpan){
                                    ?>
                                    <div class="alert alert-success mt-3" role="alert">
                                        Kategori berhasil ditambahkan
                                    </div>

                                    <meta http-equiv="refresh" content="1;url=kategori.php">
                                    <?php
                                } else {
                                    ?>
                                    <div class="alert alert-danger mt-3" role="alert">
                                        Gagal menambahkan kategori
                                    </div>
                                    <?php
                                }
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-secondary text-white">
                        <h3 class="mb-0">List Kategori</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No.</th>
                                        <th>Nama Kategori</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if($jumlahKategori == 0){
                                        echo '<tr><td colspan="3" class="text-center">Tidak Ada Kategori</td></tr>';
                                    } else {
                                        $jumlah = 1;
                                        while($data = mysqli_fetch_array($queryKategori)){
                                            echo '<tr>';
                                            echo '<td>'.$jumlah++.'</td>';
                                            echo '<td>'.$data['nama'].'</td>';
                                            echo '<td>
                                                <a href="kategori-detail.php?p='.$data['id'].'" class="btn btn-info btn-sm">
                                                    <i class="fas fa-search"></i> Detail
                                                </a>
                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal'.$data['id'].'">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal'.$data['id'].'">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </td>';
                                            echo '</tr>';

                                            // Modal Edit
                                            echo '<div class="modal fade" id="editModal'.$data['id'].'" tabindex="-1" aria-labelledby="editModalLabel'.$data['id'].'" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="editModalLabel'.$data['id'].'">Edit Kategori</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form action="" method="post">
                                                            <div class="modal-body">
                                                                <input type="hidden" name="id" value="'.$data['id'].'">
                                                                <div class="mb-3">
                                                                    <label for="kategori" class="form-label">Nama Kategori</label>
                                                                    <input type="text" class="form-control" id="kategori" name="kategori" value="'.$data['nama'].'" required>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-primary" name="update">Update</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>';

                                            // Modal Delete
                                            echo '<div class="modal fade" id="deleteModal'.$data['id'].'" tabindex="-1" aria-labelledby="deleteModalLabel'.$data['id'].'" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="deleteModalLabel'.$data['id'].'">Hapus Kategori</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Apakah Anda yakin ingin menghapus kategori "'.$data['nama'].'"?
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <form action="" method="post">
                                                                <input type="hidden" name="id" value="'.$data['id'].'">
                                                                <button type="submit" class="btn btn-danger" name="delete">Hapus</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>';
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>

<?php
// Tambahkan kode untuk menangani update dan delete
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $kategori = htmlspecialchars($_POST['kategori']);

    $queryCheck = mysqli_query($koneksi, "SELECT * FROM kategori WHERE nama = '$kategori' AND id != '$id'");
    if(mysqli_num_rows($queryCheck) > 0){
        echo "<script>alert('Nama kategori sudah ada. Silakan gunakan nama lain.');</script>";
    } else {
        $queryUpdate = mysqli_query($koneksi, "UPDATE kategori SET nama = '$kategori' WHERE id = '$id'");
        if($queryUpdate){
            echo "<script>alert('Kategori berhasil diperbarui.'); window.location.href='kategori.php';</script>";
        } else {
            echo "<script>alert('Terjadi kesalahan saat memperbarui kategori.');</script>";
        }
    }
}

if(isset($_POST['delete'])){
    $id = $_POST['id'];
    $queryDelete = mysqli_query($koneksi, "DELETE FROM kategori WHERE id = '$id'");
    if($queryDelete){
        echo "<script>alert('Kategori berhasil dihapus.'); window.location.href='kategori.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan saat menghapus kategori.');</script>";
    }
}
?>
