<?php
require_once "config/koneksi.php";

$success = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim((string)filter_input(INPUT_POST, 'nama', FILTER_SANITIZE_SPECIAL_CHARS));
    $email = trim((string)filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $judul = trim((string)filter_input(INPUT_POST, 'judul', FILTER_SANITIZE_SPECIAL_CHARS));
    $ringkasan = trim((string)filter_input(INPUT_POST, 'ringkasan', FILTER_SANITIZE_SPECIAL_CHARS));
    $tautan = trim((string)filter_input(INPUT_POST, 'tautan', FILTER_SANITIZE_URL));

    if ($nama === '') {
        $errors[] = 'Nama wajib diisi.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email tidak valid.';
    }
    if ($judul === '') {
        $errors[] = 'Judul artikel wajib diisi.';
    }
    if ($ringkasan === '') {
        $errors[] = 'Ringkasan wajib diisi.';
    }

    if (empty($errors)) {
        $tautan = $tautan !== '' ? $tautan : null;
        $stmt = $koneksi->prepare("INSERT INTO artikel_kiriman (nama, email, judul, ringkasan, tautan) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssss", $nama, $email, $judul, $ringkasan, $tautan);
            if ($stmt->execute()) {
                $success = true;
                $nama = $email = $judul = $ringkasan = $tautan = '';
            } else {
                $errors[] = 'Gagal menyimpan artikel. Silakan coba lagi.';
            }
        } else {
            $errors[] = 'Gagal menyimpan artikel. Silakan coba lagi.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Artikel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include "navbar.php"; ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="mb-4 text-center">Kirim Artikel</h1>

                    <?php if ($success): ?>
                        <div class="alert alert-success" role="alert">
                            Terima kasih! Artikel Anda sudah kami terima. Tim redaksi akan meninjau secepatnya.
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php foreach ($errors as $err): ?>
                                <div>- <?php echo $err; ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" novalidate>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo isset($nama) ? htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($email) ? htmlspecialchars($email, ENT_QUOTES, 'UTF-8') : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul artikel</label>
                            <input type="text" class="form-control" id="judul" name="judul" value="<?php echo isset($judul) ? htmlspecialchars($judul, ENT_QUOTES, 'UTF-8') : ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="ringkasan" class="form-label">Ringkasan (maks 1-2 paragraf)</label>
                            <textarea class="form-control" id="ringkasan" name="ringkasan" rows="5" required><?php echo isset($ringkasan) ? htmlspecialchars($ringkasan, ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="tautan" class="form-label">Tautan referensi (opsional)</label>
                            <input type="url" class="form-control" id="tautan" name="tautan" value="<?php echo isset($tautan) ? htmlspecialchars($tautan, ENT_QUOTES, 'UTF-8') : ''; ?>">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn warna3 text-white">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
