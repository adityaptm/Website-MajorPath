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
  <title>MajorPath | Input Nilai</title>

  <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="css/cekpotensi.css">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-light bg-white">
  <div class="container-fluid px-4">
    <a class="navbar-brand d-flex align-items-center" href="home.php">
      <img src="gambar/logo.png" class="navbar-logo me-2">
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

<!-- ===== HERO ===== -->
<section class="hero-section">
  <div class="hero-icons">
    <a href="home.php" class="icon-circle"><i class="bi bi-house-fill"></i></a>
    <a href="potensi.php" class="icon-circle"><i class="bi bi-arrow-left"></i></a>
  </div>
  <div class="container text-center">
    <h1 class="hero-title">Lihat Potensi mu!</h1>
    <p class="hero-subtitle">
      Masukkan nilai terbaikmu dan temukan jurusan<br>
      yang paling cocok untuk masa depanmu
    </p>
  </div>
</section>

<!-- ===== FORM NILAI ===== -->
<section class="form-section">
  <form action="simpan_nilai.php" method="POST">
    <div class="container">
      <div class="row g-3">
<!-- SEMESTER 1 -->
<div class="col-md-6">
  <div class="semester-card">
    <h5 class="semester-title">Semester 1</h5>
    <div class="row g-2">

      <div class="col-6">
        <div class="input-wrapper">
          <label>Matematika</label>
          <input type="number" name="s1_mtk" min="0" max="100" required>
        </div>
      </div>

      <div class="col-6">
        <div class="input-wrapper">
          <label>IPS</label>
          <input type="number" name="s1_ips" min="0" max="100" required>
        </div>
      </div>

      <div class="col-6">
        <div class="input-wrapper">
          <label>Bahasa Indonesia</label>
          <input type="number" name="s1_bindo" min="0" max="100" required>
        </div>
      </div>

      <div class="col-6">
        <div class="input-wrapper">
          <label>IPA</label>
          <input type="number" name="s1_ipa" min="0" max="100" required>
        </div>
      </div>

      <div class="col-6">
        <div class="input-wrapper">
          <label>Bahasa Inggris</label>
          <input type="number" name="s1_bing" min="0" max="100" required>
        </div>
      </div>

      <div class="col-6">
        <div class="input-wrapper">
          <label>Mata pelajaran tambahan</label>
          <input type="text" name="s1_mapel_tambahan" placeholder="Bahasa Jepang" required>
        </div>
      </div>

      <div class="col-6">
        <div class="input-wrapper">
          <label class="invisible">Nilai Tambahan</label>
          <input type="number" name="s1_nilai_tambahan" min="0" max="100" required>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- SEMESTER 2 -->
<div class="col-md-6">
  <div class="semester-card">
    <h5 class="semester-title">Semester 2</h5>
    <div class="row g-2">

      <div class="col-6"><div class="input-wrapper"><label>Matematika</label><input type="number" name="s2_mtk" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>IPS</label><input type="number" name="s2_ips" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>Bahasa Indonesia</label><input type="number" name="s2_bindo" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>IPA</label><input type="number" name="s2_ipa" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>Bahasa Inggris</label><input type="number" name="s2_bing" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>Mata pelajaran tambahan</label><input type="text" name="s2_mapel_tambahan" placeholder="Bahasa Jepang" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label class="invisible">Nilai Tambahan</label><input type="number" name="s2_nilai_tambahan" min="0" max="100" required></div></div>

    </div>
  </div>
</div>

<!-- SEMESTER 3 -->
<div class="col-md-6">
  <div class="semester-card">
    <h5 class="semester-title">Semester 3</h5>
    <div class="row g-2">

      <div class="col-6"><div class="input-wrapper"><label>Matematika</label><input type="number" name="s3_mtk" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>IPS</label><input type="number" name="s3_ips" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>Bahasa Indonesia</label><input type="number" name="s3_bindo" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>IPA</label><input type="number" name="s3_ipa" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>Bahasa Inggris</label><input type="number" name="s3_bing" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>Mata pelajaran tambahan</label><input type="text" name="s3_mapel_tambahan" placeholder="Bahasa Jepang" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label class="invisible">Nilai Tambahan</label><input type="number" name="s3_nilai_tambahan" min="0" max="100" required></div></div>

    </div>
  </div>
</div>

<!-- SEMESTER 4 -->
<div class="col-md-6">
  <div class="semester-card">
    <h5 class="semester-title">Semester 4</h5>
    <div class="row g-2">

      <div class="col-6"><div class="input-wrapper"><label>Matematika</label><input type="number" name="s4_mtk" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>IPS</label><input type="number" name="s4_ips" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>Bahasa Indonesia</label><input type="number" name="s4_bindo" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>IPA</label><input type="number" name="s4_ipa" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>Bahasa Inggris</label><input type="number" name="s4_bing" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>Mata pelajaran tambahan</label><input type="text" name="s4_mapel_tambahan" placeholder="Bahasa Jepang" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label class="invisible">Nilai Tambahan</label><input type="number" name="s4_nilai_tambahan" min="0" max="100" required></div></div>

    </div>
  </div>
</div>

<!-- SEMESTER 5 -->
<div class="col-md-6">
  <div class="semester-card">
    <h5 class="semester-title">Semester 5</h5>
    <div class="row g-2">

      <div class="col-6"><div class="input-wrapper"><label>Matematika</label><input type="number" name="s5_mtk" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>IPS</label><input type="number" name="s5_ips" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>Bahasa Indonesia</label><input type="number" name="s5_bindo" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>IPA</label><input type="number" name="s5_ipa" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>Bahasa Inggris</label><input type="number" name="s5_bing" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>Mata pelajaran tambahan</label><input type="text" name="s5_mapel_tambahan" placeholder="Bahasa Jepang" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label class="invisible">Nilai Tambahan</label><input type="number" name="s5_nilai_tambahan" min="0" max="100" required></div></div>

    </div>
  </div>
</div>

<!-- SEMESTER 6 -->
<div class="col-md-6">
  <div class="semester-card">
    <h5 class="semester-title">Semester 6</h5>
    <div class="row g-2">

      <div class="col-6"><div class="input-wrapper"><label>Matematika</label><input type="number" name="s6_mtk" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>IPS</label><input type="number" name="s6_ips" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>Bahasa Indonesia</label><input type="number" name="s6_bindo" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>IPA</label><input type="number" name="s6_ipa" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>Bahasa Inggris</label><input type="number" name="s6_bing" min="0" max="100" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label>Mata pelajaran tambahan</label><input type="text" name="s6_mapel_tambahan" placeholder="Bahasa Jepang" required></div></div>
      <div class="col-6"><div class="input-wrapper"><label class="invisible">Nilai Tambahan</label><input type="number" name="s6_nilai_tambahan" min="0" max="100" required></div></div>

    </div>
  </div>
</div>


      <!-- BUTTONS -->
      <div class="text-center mt-4">
        <button type="submit" class="btn btn-submit">Submit Data</button>
        <a href="potensi.php" class="btn btn-cancel">Batal</a>
      </div>

    </div>
  </form>
</section>

<!-- FOOTER -->
<footer class="footer-main">
  <div class="container">
    <div class="row align-items-center py-3">
      <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">
        <img src="gambar/logo.png" alt="MajorPath" height="80">
      </div>
      <div class="col-md-4 text-center mb-3 mb-md-0">
        <p class="footer-text mb-0">Yakin Bersama MajorPath!</p>
        <small class="footer-subtext">Designed by Team A-C</small>
      </div>
      <div class="col-md-4 text-center text-md-end">
        <div class="footer-social d-inline-flex gap-3">
          <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
          <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
        </div>
      </div>
    </div>
  </div>
</footer>

<script src="bootstrap-5.0.0-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>