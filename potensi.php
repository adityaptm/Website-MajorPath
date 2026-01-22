<?php
session_start();

if (!isset($_SESSION['user_name'])) {
  header("Location: login.php");
  exit();
}

$user = $_SESSION['user_name'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MajorPath | Cek Potensi</title>
  <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="css/potensi.css">
  <link rel="icon" href="logo.png" type="image/png">
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white">
    <div class="container-fluid px-4">
      <a class="navbar-brand d-flex align-items-center" href="home.php">
   <img src="gambar/logo.png" alt="MajorPath" class="navbar-logo me-2">

      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item"><a href="home.php" class="nav-link">Beranda</a></li>
          <li class="nav-item"><a href="potensi.php" class="nav-link active">Cek potensi</a></li>
          <li class="nav-item"><a href="bandingkan.php" class="nav-link">Bandingkan pilihanmu!</a></li>
          <li class="nav-item"><a href="majorpedia.php" class="nav-link">MajorPedia</a></li>
          <li class="nav-item"><a href="#" class="nav-link">Info Beasiswa</a></li>
          <li class="nav-item">
            <a href="logout.php" class="btn btn-logout ms-3">Log Out</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

 <!-- Hero Section -->
<section class="hero-potensi">
  <!-- Background image DIPINDAH KE SINI agar full width -->
  <img src="potensi.png" alt="Potensi" class="hero-bg-img">

  <!-- Overlay gradient -->
  <div class="hero-overlay"></div>

  <!-- Container hanya untuk konten teks & tombol (tetap terpusat) -->
  <div class="container position-relative text-center">
    <a href="home.php" class="btn-home-icon">
      <i class="bi bi-house-fill"></i>
    </a>
    <div class="hero-content">
      <h1 class="hero-title">Lihat Potensi mu!</h1>
      <p class="hero-subtitle">
        MajorPath membantu mu memahami potensi akademik<br>
        dan pilihan studi yang paling sesuai
      </p>
      <a href="cekpotensi.php" class="btn btn-hero-cta">Ayo cek!</a>
    </div>
  </div>
</section>

  <!-- Pilihan Mata Pelajaran Section -->
  <section class="pilihan-mapel" id="pilih-mapel">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="section-title">Asah Lagi Kemampuanmu!</h2>
        <p class="section-subtitle">mata pelajaran umum</p>
      </div>

      <!-- Mapel Umum -->
      <div class="row justify-content-center g-3 mb-5">
        <div class="col-auto">
          <a href="https://www.bisadanedu.com/#materi" class="btn-mapel">MTK</a>
        </div>
        <div class="col-auto">
          <a href="https://www.bisadanedu.com/#materi" class="btn-mapel">Bahasa Indonesia</a>
        </div>
        <div class="col-auto">
          <a href="https://www.bisadanedu.com/#materi" class="btn-mapel">Bahasa Inggris</a>
        </div>
      </div>

      <!-- Mapel Penjurusan -->
      <div class="text-center mb-4">
        <p class="section-subtitle">mata pelajaran pilihan</p>
      </div>

      <div class="row justify-content-center g-3">
        <div class="col-auto">
          <a href="https://www.bisadanedu.com/#materi" class="btn-mapel-alt">IPA</a>
        </div>
        <div class="col-auto">
          <a href="https://www.bisadanedu.com/#materi" class="btn-mapel-alt">IPS</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer-main">
    <div class="container">
      <div class="row align-items-center py-4">
        <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">
          <div class="d-flex align-items-center justify-content-center justify-content-md-start">
            <img src="gambar/logo.png" alt="MajorPath" height="60" class="me-2">
          </div>
        </div>
        <div class="col-md-4 text-center mb-3 mb-md-0">
          <p class="footer-text mb-0">Yakin Bersama MajorPath!</p>
          <small class="footer-subtext">Designed by Team A-C</small>
        </div>
        <div class="col-md-4 text-center text-md-end">
          <div class="footer-social d-inline-flex gap-3">
            <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
            <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
            <a href="#" class="social-icon"><i class="bi bi-twitter"></i></a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <script src="bootstrap-5.0.0-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>