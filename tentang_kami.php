<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Online | Tentang Kami</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="fontawesome/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php require "navbar.php"; ?>

    <!-- banner -->
    <div class="container-fluid banner-tentang d-flex justify-content-center align-items-center">
        <div class="container text-center text-white px-3">
            <h1 class="fs-2 fs-md-1">Tentang Kami</h1>
        </div>
    </div>

    <!-- MAIN -->
    <div class="container-fluid main about-main py-5">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-6">
                    <div class="about-panel h-100">
                        <div class="about-icon">
                            <i class="fa-solid fa-circle-info"></i>
                        </div>
                        <h2 class="mb-3">Tentang Kami</h2>
                        <p class="text-dark">Lorem ipsum dolor sit amet consectetur adipisicing elit. Tenetur et sapiente asperiores? Ea, atque repudiandae. Soluta harum voluptatibus eum sed inventore culpa fugit sint neque repellat. Odio, minima eos nobis quo sed repellendus obcaecati quae magnam consequuntur voluptatum et nesciunt! Adipisci laboriosam animi sint nostrum amet hic blanditiis placeat nihil exercitationem vitae, similique temporibus minus tenetur reprehenderit odit harum laudantium aut, repudiandae culpa explicabo asperiores inventore illo. Debitis, ad aliquam nulla ab velit, est sunt ipsa dolor perferendis rem pariatur esse ipsam! Impedit tenetur, vel quod voluptas qui dolor minus saepe eaque cupiditate porro. Quia soluta esse fugiat incidunt harum!</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-panel about-panel-alt h-100">
                        <div class="about-icon">
                            <i class="fa-solid fa-bullseye"></i>
                        </div>
                        <h2 class="mb-3">Visi dan Misi</h2>
                        <p class="text-dark">Lorem ipsum dolor sit amet consectetur adipisicing elit. Tenetur et sapiente asperiores? Ea, atque repudiandae. Soluta harum voluptatibus eum sed inventore culpa fugit sint neque repellat. Odio, minima eos nobis quo sed repellendus obcaecati quae magnam consequuntur voluptatum et nesciunt! Adipisci laboriosam animi sint nostrum amet hic blanditiis placeat nihil exercitationem vitae, similique temporibus minus tenetur reprehenderit odit harum laudantium aut, repudiandae culpa explicabo asperiores inventore illo. Debitis, ad aliquam nulla ab velit, est sunt ipsa dolor perferendis rem pariatur esse ipsam! Impedit tenetur, vel quod voluptas qui dolor minus saepe eaque cupiditate porro. Quia soluta esse fugiat incidunt harum!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid profile-section py-5" id="profil-admin">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-kicker">Tim</div>
                <h2 class="mb-2">Profil Admin</h2>
                <p class="mb-0">Kenali admin di balik konten dan pengelolaan situs.</p>
            </div>

            <?php
            $admins = [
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

            <div class="row g-4">
                <?php foreach ($admins as $admin): ?>
                    <?php $initial = strtoupper(substr(trim($admin['nama']), 0, 1)); ?>
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="card h-100 profile-card">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="profile-initial"><?php echo $initial; ?></div>
                                    <div class="ms-3">
                                        <h5 class="mb-1"><?php echo $admin['nama']; ?></h5>
                                        <span class="profile-role"><?php echo $admin['peran']; ?></span>
                                    </div>
                                </div>
                                <p class="text-muted flex-grow-1 mb-3"><?php echo $admin['bio']; ?></p>
                                <a class="btn warna3 text-white w-100" href="mailto:<?php echo $admin['email']; ?>">Hubungi</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- footer -->
    <?php require "footer.php"; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="fontawesome/js/all.min.js"></script>
</body>
</html>
