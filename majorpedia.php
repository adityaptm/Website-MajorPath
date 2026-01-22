<?php
session_start();

if (!isset($_SESSION['user_name'])) {
  header("Location: login.php");
  exit();
}

$user = $_SESSION['user_name'];

include 'db.php';

// Ambil semua data info
$query = "SELECT * FROM info ORDER BY kategori, judul ASC";
$result = $conn->query($query);

$info_list = [];
while ($row = $result->fetch_assoc()) {
  $info_list[] = $row;
}

// List universitas untuk filter
$universitas_list = [
  'Universitas Indonesia', 
  'Institut Teknologi Bandung', 
  'Universitas Gadjah Mada', 
  'Institut Pertanian Bogor'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MajorPedia | MajorPath</title>
  <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="css/home.css">
  <link rel="stylesheet" href="css/majorpedia.css">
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
          <li class="nav-item"><a href="bandingkan.php" class="nav-link">Bandingkan pilihanmu!</a></li>
          <li class="nav-item"><a href="majorpedia.php" class="nav-link active">MajorPedia</a></li>
          <li class="nav-item"><a href="beasiswa.php" class="nav-link">Info Beasiswa</a></li>
          <li class="nav-item">
            <a href="logout.php" class="btn btn-logout ms-3">Log Out</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content Section -->
  <section class="majorpedia-section">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="majorpedia-container">
            
      <div class="back-navigation">
  <button class="btn-home" onclick="location.href='home.php'">
    <i class="bi bi-house-fill"></i>
  </button>

  <button class="btn-back" onclick="history.back()">
    <i class="bi bi-arrow-left"></i>
  </button>
</div>


            <!-- Search Bar -->
            <div class="search-container">
              <div class="search-wrapper">
                <input type="text" id="searchInput" class="search-input" placeholder="Search">
                <i class="bi bi-search search-icon"></i>
              </div>
              <button class="btn-filter" id="filterToggle">
                Filter
              </button>
            </div>

            <!-- Filter Panel -->
            <div class="filter-panel" id="filterPanel">
              
              <!-- Filter Kampus -->
              <div class="filter-item">
                <div class="filter-header" data-target="filterKampus">
                  <span>kampus</span>
                  <i class="bi bi-chevron-right"></i>
                </div>
                <div class="filter-options" id="filterKampus">
                  <?php foreach ($universitas_list as $univ): ?>
                    <label>
                      <input type="checkbox" value="<?= htmlspecialchars($univ) ?>" data-filter="universitas">
                      <?= htmlspecialchars($univ) ?>
                    </label>
                  <?php endforeach; ?>
                </div>
              </div>

              <!-- Filter Jurusan -->
              <div class="filter-item">
                <div class="filter-header" data-target="filterJurusan">
                  <span>Jurusan</span>
                  <i class="bi bi-chevron-right"></i>
                </div>
                <div class="filter-options" id="filterJurusan">
                  <label>
                    <input type="checkbox" value="Jurusan" data-filter="kategori">
                    Jurusan
                  </label>
                </div>
              </div>

              <!-- Filter Profesi -->
              <div class="filter-item">
                <div class="filter-header" data-target="filterProfesi">
                  <span>Profesi</span>
                  <i class="bi bi-chevron-right"></i>
                </div>
                <div class="filter-options" id="filterProfesi">
                  <label>
                    <input type="checkbox" value="Profesi" data-filter="kategori">
                    Profesi
                  </label>
                </div>
              </div>

            </div>

            <!-- Info List -->
            <div class="info-list" id="infoList">
              <?php foreach ($info_list as $info): ?>
                <div class="info-card" 
                     data-kategori="<?= htmlspecialchars($info['kategori']) ?>"
                     data-universitas="<?= htmlspecialchars($info['universitas'] ?? '') ?>"
                     data-judul="<?= strtolower(htmlspecialchars($info['judul'])) ?>">
                  
                  <div class="info-image">
                    <img src="gambar/info/<?= htmlspecialchars($info['gambar']) ?>" 
                         alt="<?= htmlspecialchars($info['judul']) ?>"
                         onerror="this.src='gambar/info_default.jpg'">
                  </div>
                  
                  <div class="info-content">
                    <h3 class="info-title"><?= htmlspecialchars($info['judul']) ?></h3>
                    <p class="info-source">source : <?= htmlspecialchars($info['source']) ?></p>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

            <!-- No Results Message -->
            <div class="no-results" id="noResults" style="display: none;">
              <i class="bi bi-search"></i>
              <p>Tidak ada informasi yang sesuai dengan pencarian Anda</p>
            </div>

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
  <script src="js/majorpedia.js"></script>

</body>
</html>