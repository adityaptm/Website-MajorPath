<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MajorPath</title>
    <link rel="icon" href="" type="" />

    <!-- Bootstrap -->
    <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
    />
    <link rel="stylesheet" href="css/style.css">
   <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
    />
    <link rel="stylesheet" href="css/home.css">

  </head>

  <body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
      <div class="container-fluid px-4">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="#">
       <img src="gambar/logo.png" alt="MajorPath" class="navbar-logo me-2">

        </a>

        <!-- Toggle -->
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
          <div class="d-flex flex-column flex-lg-row align-items-center gap-3 mt-3 mt-lg-0">
            <?php if (isset($_SESSION['user'])): ?>
              <span class="fw-semibold text-dark">
                Halo, <?php echo htmlspecialchars($_SESSION['user']); ?> 
              </span>
              <a href="home.php" class="btn btn-nav-primary rounded-pill px-4">Dashboard</a>
              <a href="logout.php" class="btn btn-nav-secondary rounded-pill px-4">Logout</a>
            <?php else: ?>
              <a href="login.php" class="btn btn-nav-primary rounded-pill px-4 py-2">Sign in</a>
              <a href="signup.php" class="btn btn-nav-secondary rounded-pill px-4 py-2">Sign up</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </nav>

    <!-- HERO SECTION -->
  <section class="hero-main">
  <!-- BACKGROUND IMAGE -->
  <img src="kampus.png" alt="Kampus" class="hero-bg-img">

  <div class="container position-relative">
    <div class="row align-items-center">

      <!-- KIRI: TEKS -->
      <div class="col-lg-8">
        <div class="hero-content">
          <h1 class="hero-title">
            Selamat Datang<br>di Major Path!
          </h1>

          <p class="hero-description">
            Temukan arah yang paling sesuai dengan potensimu.
          </p>

          <p class="hero-subdesc">
            Di sini, kamu bisa melihat peluang, minat, dan kemampuanmu secara jelas agar 
            langkahmu menuju perguruan tinggi terasa lebih pasti dan percaya diri.
          </p>
        </div>
      </div>

      <!-- KANAN: SIGN IN -->
      <div class="col-lg-4 text-lg-end text-start mt-4 mt-lg-0">
        <a href="signin.php" class="btn btn-hero-signin rounded-pill px-5 py-3">
          Sign In
        </a>
      </div>

    </div>
  </div>
</section>


    <!-- KENAPA MAJORPATH -->
    <section class="why-majorpath">
      <div class="container">
        <div class="row">
          <div class="col-lg-10 mx-auto">
            <p class="section-content">
              Banyak siswa SMA di Indonesia masih mengalami kebingungan dalam menentukan jurusan 
              kuliah karena kurang memahami minat, bakat, serta prospek karier yang sesuai. 
              Menurut survei yang dilakukan oleh Yayasan Pendidikan Dian Harapan pada tahun 
              <strong>2022</strong>, mencatat <strong>87% mahasiswa merasa salah jurusan</strong> akibat minimnya eksplorasi diri dan 
              informasi. Melihat kondisi ini, aplikasi MajorPath hadir sebagai solusi untuk membantu siswa 
              mengenali potensi diri, menganalisis peluang jurusan, serta melihat grafik potensi dan 
              kecocokan mereka secara visual dan interaktif.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- PERBANDINGAN PILIHAN -->
    <section class="comparison-section">
      <div class="container text-center">
        <h2 class="comparison-title">Lihat Perbandingan<br>Pilihanmu Disini!</h2>
        <a href="login.php" class="btn btn-comparison rounded-pill px-5 py-3 mt-3">Coba</a>
      </div>
    </section>

    <!-- FITUR -->
    <section class="features-main">
      <div class="container text-center">
        <h3 class="features-title">Ada Apa Aja<br>Di MajorPath?</h3>
        
        <div class="my-5">
          <a href="login.php" class="btn btn-input-nilai rounded-pill px-5 py-3">Latihan Soal</a>
        </div>

        <div class="features-grid">
          <div class="feature-row mb-3">
            <span class="feature-item">Info<br>Beasiswa</span>
            <span class="feature-item">Input Nilai</span>
            <span class="feature-item">Info Kampus</span>
          </div>
          <div class="feature-row">
            <span class="feature-item">Perbandingan<br>Pilihan</span>
            <span class="feature-item">Info Jurusan</span>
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