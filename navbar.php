<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Debug navbar session
error_log("Navbar session: " . print_r($_SESSION, true));
?>

<nav class="navbar navbar-expand-lg navbar-dark warna1">
  <div class="container">
    <a class="navbar-brand" href="#"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item me-4">
          <a class="nav-link" href="index.php">Beranda</a>
        </li>
        <li class="nav-item me-4">
          <a class="nav-link" href="produk.php">Berita</a>
        </li>
        <li class="nav-item me-4">
          <a class="nav-link" href="kirim-artikel.php">Kirim Artikel</a>
        </li>
        <li class="nav-item me-4">
          <a class="nav-link" href="kontak.php">Kontak</a>
        </li>
        <li class="nav-item me-4">
          <a class="nav-link" href="faq.php">FAQ</a>
        </li>
        <li class="nav-item me-4">
          <a class="nav-link" href="tentang_kami.php">Tentang Kami</a>
        </li>
        <li class="nav-item me-4">
          <a class="nav-link" href="adminpanel/login.php">Masuk Admin</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

