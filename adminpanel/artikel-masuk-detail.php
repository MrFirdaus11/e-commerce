<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/session.php';

$artikelId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$artikelId) {
    header('Location: artikel-masuk.php');
    exit;
}

$errors = [];
$success = '';
$defaultFoto = 'banner3.jpg';

function status_badge_class($status) {
    if ($status === 'approved') {
        return 'success';
    }
    if ($status === 'rejected') {
        return 'danger';
    }
    return 'warning';
}

$stmt = $koneksi->prepare("SELECT * FROM artikel_kiriman WHERE id = ?");
if ($stmt) {
    $stmt->bind_param("i", $artikelId);
    $stmt->execute();
    $artikel = $stmt->get_result()->fetch_assoc();
} else {
    $artikel = null;
    $errors[] = 'Tabel artikel_kiriman belum tersedia. Jalankan migrasi database terlebih dahulu.';
}

if (!$artikel) {
    header('Location: artikel-masuk.php');
    exit;
}

$queryKategori = mysqli_query($koneksi, "SELECT * FROM kategori");

$judulValue = $artikel['judul'];
$ringkasanValue = $artikel['ringkasan'];
$tautanValue = $artikel['tautan'];
$catatanValue = $artikel['catatan_admin'];
$selectedKategori = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $catatan = trim((string)filter_input(INPUT_POST, 'catatan', FILTER_SANITIZE_SPECIAL_CHARS));
    $catatanValue = $catatan;

    if ($artikel['status'] !== 'pending') {
        $errors[] = 'Artikel sudah diproses. Tidak bisa diubah lagi.';
    } elseif ($action === 'publish') {
        $judul = trim((string)filter_input(INPUT_POST, 'judul', FILTER_SANITIZE_SPECIAL_CHARS));
        $ringkasan = trim((string)filter_input(INPUT_POST, 'ringkasan', FILTER_SANITIZE_SPECIAL_CHARS));
        $tautan = trim((string)filter_input(INPUT_POST, 'tautan', FILTER_SANITIZE_URL));
        $kategori = filter_input(INPUT_POST, 'kategori', FILTER_VALIDATE_INT);

        $judulValue = $judul;
        $ringkasanValue = $ringkasan;
        $tautanValue = $tautan;
        $selectedKategori = $kategori ? $kategori : 0;

        if ($judul === '') {
            $errors[] = 'Judul artikel wajib diisi.';
        }
        if ($ringkasan === '') {
            $errors[] = 'Ringkasan wajib diisi.';
        }
        if (!$kategori) {
            $errors[] = 'Kategori wajib dipilih.';
        }

        if (empty($errors)) {
            $foto = $defaultFoto;

            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
                if ($_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
                    $targetDir = __DIR__ . "/../gambar_produk/";
                    if (!file_exists($targetDir)) {
                        mkdir($targetDir, 0777, true);
                    }
                    $fileExtension = strtolower(pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION));
                    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
                    if (in_array($fileExtension, $allowedTypes, true)) {
                        $foto = time() . '_' . uniqid() . '.' . $fileExtension;
                        $targetFile = $targetDir . $foto;
                        if (!move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFile)) {
                            $errors[] = 'Maaf, terjadi kesalahan saat mengupload file.';
                        }
                    } else {
                        $errors[] = 'Maaf, hanya file JPG, JPEG, PNG & GIF yang diizinkan.';
                    }
                } else {
                    $errors[] = 'Gagal mengupload gambar.';
                }
            }
        }

        if (empty($errors)) {
            $tautan = $tautan !== '' ? $tautan : null;
            $detail = $ringkasan;
            if ($tautan) {
                $detail .= "\n\nReferensi: " . $tautan;
            }
            $harga = '0';
            $stok = 0;

            $insert = $koneksi->prepare("INSERT INTO produk (kategori_id, nama, harga, detail, ketersediaan_stok, foto) VALUES (?, ?, ?, ?, ?, ?)");
            if ($insert) {
                $insert->bind_param("isssis", $kategori, $judul, $harga, $detail, $stok, $foto);
                if ($insert->execute()) {
                    $produkId = $koneksi->insert_id;
                    $update = $koneksi->prepare("UPDATE artikel_kiriman SET judul = ?, ringkasan = ?, tautan = ?, status = 'approved', catatan_admin = ?, produk_id = ?, reviewed_at = NOW() WHERE id = ?");
                    if ($update) {
                        $update->bind_param("ssssii", $judul, $ringkasan, $tautan, $catatan, $produkId, $artikelId);
                        if ($update->execute()) {
                            $success = 'Artikel berhasil dipublikasikan.';
                        } else {
                            $errors[] = 'Artikel berhasil dipublikasikan, tapi status kiriman gagal diperbarui.';
                        }
                    } else {
                        $errors[] = 'Artikel berhasil dipublikasikan, tapi status kiriman gagal diperbarui.';
                    }
                } else {
                    $errors[] = 'Gagal mempublikasikan artikel.';
                }
            } else {
                $errors[] = 'Gagal mempublikasikan artikel.';
            }
        }
    } elseif ($action === 'reject') {
        $update = $koneksi->prepare("UPDATE artikel_kiriman SET status = 'rejected', catatan_admin = ?, reviewed_at = NOW() WHERE id = ?");
        if ($update) {
            $update->bind_param("si", $catatan, $artikelId);
            if ($update->execute()) {
                $success = 'Artikel berhasil ditolak.';
            } else {
                $errors[] = 'Gagal memperbarui status artikel.';
            }
        } else {
            $errors[] = 'Gagal memperbarui status artikel.';
        }
    } else {
        $errors[] = 'Aksi tidak valid.';
    }

    $stmt = $koneksi->prepare("SELECT * FROM artikel_kiriman WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $artikelId);
        $stmt->execute();
        $artikel = $stmt->get_result()->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kiriman Artikel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php require 'navbar.php'; ?>

    <div class="container mt-5">
        <a href="artikel-masuk.php" class="btn btn-outline-secondary mb-4">Kembali</a>

        <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
            <h2 class="mb-0">Detail Kiriman</h2>
            <span class="badge bg-<?php echo status_badge_class($artikel['status']); ?>">
                <?php echo htmlspecialchars($artikel['status']); ?>
            </span>
            <?php if ($artikel['status'] === 'approved' && !empty($artikel['produk_id'])): ?>
                <a href="../produk-detail.php?id=<?php echo (int)$artikel['produk_id']; ?>" class="btn btn-sm btn-success">Lihat Berita</a>
            <?php endif; ?>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $err): ?>
                    <div>- <?php echo htmlspecialchars($err); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-header">Informasi Pengirim</div>
                    <div class="card-body">
                        <p><strong>Nama:</strong> <?php echo htmlspecialchars($artikel['nama']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($artikel['email']); ?></p>
                        <p><strong>Tanggal:</strong> <?php echo date('d/m/Y H:i', strtotime($artikel['created_at'])); ?></p>
                        <p><strong>Tautan referensi:</strong>
                            <?php if (!empty($artikel['tautan'])): ?>
                                <a href="<?php echo htmlspecialchars($artikel['tautan']); ?>" target="_blank" rel="noopener">Buka tautan</a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </p>
                        <?php if (!empty($artikel['catatan_admin'])): ?>
                            <div class="mt-3">
                                <strong>Catatan admin:</strong>
                                <div class="border rounded p-2 bg-light mt-2"><?php echo nl2br(htmlspecialchars($artikel['catatan_admin'])); ?></div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card shadow-sm">
                    <div class="card-header">Kelola Artikel</div>
                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Judul artikel</label>
                                <input type="text" name="judul" class="form-control" value="<?php echo htmlspecialchars($judulValue); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Ringkasan</label>
                                <textarea name="ringkasan" class="form-control" rows="6"><?php echo htmlspecialchars($ringkasanValue); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tautan referensi</label>
                                <input type="url" name="tautan" class="form-control" value="<?php echo htmlspecialchars($tautanValue); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="kategori" class="form-select">
                                    <option value="">Pilih Kategori</option>
                                    <?php if ($queryKategori): ?>
                                        <?php while ($kategori = mysqli_fetch_assoc($queryKategori)): ?>
                                            <option value="<?php echo (int)$kategori['id']; ?>" <?php echo $selectedKategori === (int)$kategori['id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($kategori['nama']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Gambar (opsional)</label>
                                <input type="file" name="gambar" class="form-control" accept="image/*">
                                <small class="text-muted">Jika tidak diunggah, sistem menggunakan gambar default.</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Catatan admin (opsional)</label>
                                <textarea name="catatan" class="form-control" rows="3"><?php echo htmlspecialchars($catatanValue); ?></textarea>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="submit" name="action" value="publish" class="btn btn-primary" <?php echo $artikel['status'] !== 'pending' ? 'disabled' : ''; ?>>Publikasikan</button>
                                <button type="submit" name="action" value="reject" class="btn btn-outline-danger" <?php echo $artikel['status'] !== 'pending' ? 'disabled' : ''; ?>>Tolak</button>
                            </div>
                        </form>
                        <?php if ($artikel['status'] !== 'pending'): ?>
                            <div class="alert alert-info mt-3 mb-0">Artikel ini sudah diproses. Tidak bisa diubah lagi.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
