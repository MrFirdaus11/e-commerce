<?php include "navbar.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Penulis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container py-5">
    <h1 class="mb-4 text-center">Profil Penulis</h1>
    <p class="text-center mb-5">Kenali kontributor di balik berita dan analisis seputar AI.</p>

    <div class="row g-4">
        <?php
        // Data statis; bisa diganti query DB jika sudah ada tabel penulis.
        $penulis = [
            [
                'nama' => 'FIRDAUS',
                'peran' => 'Redaktur Teknologi',
                'bio' => 'Fokus pada etika AI, kebijakan, dan dampak sosial.',
                'email' => 'USS@gmail.com'
            ],
            [
                'nama' => 'Afri naldika putra',
                'peran' => 'Kontributor Riset',
                'bio' => 'Mengulas riset terbaru machine learning dan aplikasi industri.',
                'email' => 'fri@gamil.com'
            ],
            [
                'nama' => 'Melissa suryani',
                'peran' => 'Editor Keamanan Siber',
                'bio' => 'Menulis topik keamanan, privasi data, dan regulasi.',
                'email' => 'saa@gmail.com'
            ],
            [
                'nama' => 'Seftia Nadilla Cahya Winda Saputri',
                'peran' => 'Jurnalis Produk',
                'bio' => 'Mengulas produk AI/tech dan tren startup.',
                'email' => 'boy@gmail.com'
            ],
        ];
        ?>

        <?php foreach ($penulis as $p): ?>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title mb-1"><?php echo $p['nama']; ?></h5>
                        <p class="text-muted mb-2"><?php echo $p['peran']; ?></p>
                        <p class="flex-grow-1 mb-3"><?php echo $p['bio']; ?></p>
                        <a class="btn warna3 text-white" href="mailto:<?php echo $p['email']; ?>">Hubungi</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
