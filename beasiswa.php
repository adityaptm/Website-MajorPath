<?php
session_start();

if (!isset($_SESSION['user_name'])) {
  header("Location: login.php");
  exit();
}

$user = $_SESSION['user_name'];

include 'db.php';

// Ambil semua data beasiswa
$query = "SELECT * FROM beasiswa ORDER BY lembaga, judul ASC";
$result = $conn->query($query);

$beasiswa_list = [];
while ($row = $result->fetch_assoc()) {
  $beasiswa_list[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Info Beasiswa | MajorPath</title>
  <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="css/home.css">
  <link rel="stylesheet" href="css/beasiswa.css">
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
          <li class="nav-item"><a href="majorpedia.php" class="nav-link">MajorPedia</a></li>
          <li class="nav-item"><a href="beasiswa.php" class="nav-link active">Info Beasiswa</a></li>
          <li class="nav-item">
            <a href="logout.php" class="btn btn-logout ms-3">Log Out</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content Section -->
  <section class="beasiswa-section">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="beasiswa-container">
            
  <div class="back-navigation">
  <button class="btn-home" onclick="location.href='home.php'">
    <i class="bi bi-house-fill"></i>
  </button>

  <button class="btn-back" onclick="history.back()">
    <i class="bi bi-arrow-left"></i>
  </button>
</div>


            <!-- Filter Dropdowns -->
            <div class="filter-dropdowns">
              
              <!-- Filter Lembaga Beasiswa -->
              <div class="filter-dropdown-wrapper">
                <select id="filterLembaga" class="filter-select">
                  <option value="">Pilih Lembaga Beasiswa</option>
                  <option value="Kampus">Kampus</option>
                  <option value="Pemerintah">Pemerintah</option>
                  <option value="Swasta/Organisasi">Swasta/Organisasi</option>
                  <option value="Internasional">Internasional</option>
                </select>
                <i class="bi bi-chevron-down dropdown-icon"></i>
              </div>

              <!-- Filter Kampus Tujuan -->
              <div class="filter-dropdown-wrapper">
                <select id="filterKampusTujuan" class="filter-select">
                  <option value="">Pilih Kampus Tujuan</option>
                  <option value="Dalam Negeri">Dalam Negeri</option>
                  <option value="Luar Negeri">Luar Negeri</option>
                </select>
                <i class="bi bi-chevron-down dropdown-icon"></i>
              </div>

            </div>

            <!-- Beasiswa List -->
            <div class="beasiswa-list" id="beasiswaList">
              <?php foreach ($beasiswa_list as $beasiswa): ?>
                <div class="beasiswa-card" 
                     data-lembaga="<?= htmlspecialchars($beasiswa['lembaga']) ?>"
                     data-kampus-tujuan="<?= htmlspecialchars($beasiswa['kampus_tujuan']) ?>"
                     data-judul="<?= strtolower(htmlspecialchars($beasiswa['judul'])) ?>">
                  
                  <div class="beasiswa-image">
                    <img src="gambar/beasiswa/<?= htmlspecialchars($beasiswa['gambar']) ?>" 
                         alt="<?= htmlspecialchars($beasiswa['judul']) ?>"
                         onerror="this.src='gambar/beasiswa_default.jpg'">
                  </div>
                  
                  <div class="beasiswa-content">
                    <h3 class="beasiswa-title"><?= htmlspecialchars($beasiswa['judul']) ?></h3>
                    <p class="beasiswa-source">source : <?= htmlspecialchars($beasiswa['source']) ?></p>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

            <!-- No Results Message -->
            <div class="no-results" id="noResults" style="display: none;">
              <i class="bi bi-search"></i>
              <p>Tidak ada beasiswa yang sesuai dengan filter Anda</p>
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
  <script src="js/beasiswa.js"></script>

</body>
</html>