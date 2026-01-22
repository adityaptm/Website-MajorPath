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
  <title>MajorPath | Home</title>
  <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="css/home.css">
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
          <li class="nav-item"><a href="home.php" class="nav-link active">Beranda</a></li>
          <li class="nav-item"><a href="potensi.php" class="nav-link">Cek potensi</a></li>
          <li class="nav-item"><a href="bandingkan.php" class="nav-link">Bandingkan pilihanmu!</a></li>
          <li class="nav-item"><a href="majorpedia.php" class="nav-link">MajorPedia</a></li>
          <li class="nav-item"><a href="beasiswa.php" class="nav-link">Info Beasiswa</a></li>
          <li class="nav-item">
            <a href="logout.php" class="btn btn-logout ms-3">Log Out</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

 <!-- Hero Section Beranda -->
<section class="hero-beranda">

  <div class="container">
    <div class="row justify-content-center align-items-center g-5">

      <!-- Tombol Home -->
      <a href="home.php" class="btn-home-icon">
        <i class="bi bi-house-fill"></i>
      </a>

      <!-- Welcome Card -->
      <div class="col-lg-5 col-md-6">
        <div class="welcome-card">
          <div class="user-avatar">
            <i class="bi bi-person-fill"></i>
          </div>
          <h4 class="welcome-title">Selamat Datang</h4>
          <h5 class="username">(<?= htmlspecialchars($user) ?>)!</h5>
          <a href="profil.php" class="btn btn-card">Lihat Profile</a>
        </div>
      </div>

      <!-- Graph Card -->
      <div class="col-lg-5 col-md-6">
        <div class="graph-card">
          <div class="chart-container">
            <canvas id="kemampuanPieChart"></canvas>
          </div>
          <a href="grafik.php" class="btn btn-card">
            Lihat Grafik Kemampuanmu!
          </a>
        </div>
      </div>

    </div>
  </div>
</section>
  <!-- Info Section -->
  <section class="why-majorpath">
    <div class="container">
      <div class="row">
        <div class="col-lg-10 mx-auto">
          <p class="section-content">
            Banyak siswa SMA di Indonesia masih mengalami kebingungan dalam menentukan jurusan 
            kuliah karena kurang memahami minat, bakat, serta prospek karier yang sesuai. 
            Menurut survei yang dilakukan oleh Yayasan Pendidikan Dian Harapan pada tahun 
            2022, mencatat <strong>87% mahasiswa merasa salah jurusan</strong> akibat minimnya eksplorasi diri dan 
            informasi. Melihat kondisi ini, aplikasi MajorPath hadir sebagai solusi untuk membantu siswa 
            mengenali potensi diri, menganalisis peluang jurusan, serta melihat grafik potensi dan 
            kecocokan mereka secara visual dan interaktif.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Fitur Section -->
  <section class="features-main">
    <div class="container text-center">
      <h3 class="features-title">
        Ada Apa Aja<br>Di MajorPath?
      </h3>

      <div class="my-5">
        <a href="https://www.bisadanedu.com/index#beranda" class="btn btn-input-nilai rounded-pill px-5 py-3">
          Latihan Soal
        </a>
      </div>

      <div class="features-grid">
        <div class="feature-row mb-3">
          <a href="beasiswa.php" class="feature-item">Info<br>Beasiswa</a>
          <a href="cekpotensi.php" class="feature-item">Input Nilai</a>
          <a href="kampus.php" class="feature-item">Info Kampus</a>
        </div>

        <div class="feature-row">
          <a href="bandingkan.php" class="feature-item">Perbandingan<br>Pilihan</a>
          <a href="majorpedia.php" class="feature-item">Info Jurusan</a>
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

  <!-- Scripts -->
  <script src="bootstrap-5.0.0-dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <!-- Inisialisasi Pie Chart -->
  <script>
  document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('kemampuanPieChart').getContext('2d');
    
    new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: [
          
        ],
        datasets: [{
          data: [85, 78, 92, 70, 88, 65],
          backgroundColor: [
            '#34a9a0',
            '#2d9089',
            '#327391',
            '#5A9FB5',
            '#40a39e',
            '#3a89a0'
          ],
          borderColor: '#ffffff',
          borderWidth: 4,
          hoverOffset: 15
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              padding: 20,
              font: { size: 13 },
              color: '#327391'
            }
          },
          tooltip: {
            callbacks: {
              label: function(context) {
                return context.label + ': ' + context.parsed + '%';
              }
            }
          }
        },
        cutout: '65%' // membuat lubang di tengah lebih besar
      }
    });
  });
  </script>

</body>
</html>