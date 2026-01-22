<?php
session_start();

if (!isset($_SESSION['user_name'])) {
  header("Location: login.php");
  exit();
}

$user = $_SESSION['user_name'];

include 'db.php';

// Ambil data kampus dari database
$query_kampus = "SELECT id, nama_kampus, kota FROM kampus ORDER BY nama_kampus ASC";
$result_kampus = $conn->query($query_kampus);

$kampus_list = [];
while ($row = $result_kampus->fetch_assoc()) {
  $kampus_list[] = $row;
}

// Ambil data jurusan dari database
$query_jurusan = "SELECT id, nama_jurusan, fakultas FROM jurusan ORDER BY nama_jurusan ASC";
$result_jurusan = $conn->query($query_jurusan);

$jurusan_list = [];
while ($row = $result_jurusan->fetch_assoc()) {
  $jurusan_list[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bandingkan Pilihan | MajorPath</title>
  <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="css/home.css">
  <link rel="stylesheet" href="css/bandingkan.css">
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
          <li class="nav-item"><a href="potensi.php" class="nav-link">Cek potensi</a></li>
          <li class="nav-item"><a href="bandingkan.php" class="nav-link active">Bandingkan pilihanmu!</a></li>
          <li class="nav-item"><a href="majorpedia.php" class="nav-link">MajorPedia</a></li>
          <li class="nav-item"><a href="#" class="nav-link">Info Beasiswa</a></li>
          <li class="nav-item">
            <a href="logout.php" class="btn btn-logout ms-3">Log Out</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content Section -->
  <section class="bandingkan-section">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="bandingkan-container">
            
            <!-- Back Navigation -->
            <div class="back-navigation">
              <button class="btn-home" onclick="location.href='home.php'">
                <i class="bi bi-house-fill"></i>
              </button>
            </div>

            <!-- Title -->
            <h1 class="bandingkan-title">Bandingkan Pilihan mu!</h1>
            <p class="bandingkan-subtitle">Bisa Yakin Bersama Majorpath!</p>

            <!-- Form Perbandingan -->
            <form id="formBandingkan" method="POST" action="hasil_bandingkan.php">
              
              <!-- Pilihan 1 -->
              <div class="pilihan-box">
                <h3 class="pilihan-title">Pilihan 1</h3>
                
                <div class="form-group">
                  <label>Kampus Pilihanmu</label>
                  <select name="kampus_1" id="kampus_1" class="form-select" required>
                    <option value="">Select</option>
                    <?php foreach ($kampus_list as $kampus): ?>
                      <option value="<?= $kampus['id'] ?>"><?= htmlspecialchars($kampus['nama_kampus']) ?> - <?= htmlspecialchars($kampus['kota']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="form-group">
                  <label>Jurusan Pilihanmu</label>
                  <select name="jurusan_1" id="jurusan_1" class="form-select" required>
                    <option value="">Select</option>
                    <?php foreach ($jurusan_list as $jurusan): ?>
                      <option value="<?= $jurusan['id'] ?>"><?= htmlspecialchars($jurusan['nama_jurusan']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <!-- Pilihan 2 -->
              <div class="pilihan-box">
                <h3 class="pilihan-title">Pilihan 2</h3>
                
                <div class="form-group">
                  <label>Kampus Pilihanmu</label>
                  <select name="kampus_2" id="kampus_2" class="form-select" required>
                    <option value="">Select</option>
                    <?php foreach ($kampus_list as $kampus): ?>
                      <option value="<?= $kampus['id'] ?>"><?= htmlspecialchars($kampus['nama_kampus']) ?> - <?= htmlspecialchars($kampus['kota']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="form-group">
                  <label>Jurusan Pilihanmu</label>
                  <select name="jurusan_2" id="jurusan_2" class="form-select" required>
                    <option value="">Select</option>
                    <?php foreach ($jurusan_list as $jurusan): ?>
                      <option value="<?= $jurusan['id'] ?>"><?= htmlspecialchars($jurusan['nama_jurusan']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <!-- Button Bandingkan -->
              <div class="text-center mt-4">
                <button type="submit" class="btn-bandingkan">Bandingkan</button>
              </div>

            </form>

          </div>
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