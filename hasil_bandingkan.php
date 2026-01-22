<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_name'])) {
  header("Location: login.php");
  exit();
}

$user = $_SESSION['user_name'];

// Cek apakah form sudah disubmit
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: bandingkan.php");
  exit();
}

// Ambil data dari form
$kampus_1_id = $_POST['kampus_1'] ?? 0;
$kampus_2_id = $_POST['kampus_2'] ?? 0;
$jurusan_1_id = $_POST['jurusan_1'] ?? 0;
$jurusan_2_id = $_POST['jurusan_2'] ?? 0;

// Query data kampus 1
$stmt1 = $conn->prepare("SELECT * FROM kampus WHERE id = ?");
$stmt1->bind_param("i", $kampus_1_id);
$stmt1->execute();
$kampus_1 = $stmt1->get_result()->fetch_assoc();

// Query data kampus 2
$stmt2 = $conn->prepare("SELECT * FROM kampus WHERE id = ?");
$stmt2->bind_param("i", $kampus_2_id);
$stmt2->execute();
$kampus_2 = $stmt2->get_result()->fetch_assoc();

// Query data jurusan 1
$stmt3 = $conn->prepare("SELECT * FROM jurusan WHERE id = ?");
$stmt3->bind_param("i", $jurusan_1_id);
$stmt3->execute();
$jurusan_1 = $stmt3->get_result()->fetch_assoc();

// Query data jurusan 2
$stmt4 = $conn->prepare("SELECT * FROM jurusan WHERE id = ?");
$stmt4->bind_param("i", $jurusan_2_id);
$stmt4->execute();
$jurusan_2 = $stmt4->get_result()->fetch_assoc();

// Validasi data
if (!$kampus_1 || !$kampus_2 || !$jurusan_1 || !$jurusan_2) {
  header("Location: bandingkan.php");
  exit();
}

// Function untuk get logo path
function getLogoPath($logo_file) {
  // Cek di folder logo_kampus
  if (!empty($logo_file) && file_exists("gambar/logo_kampus/" . $logo_file)) {
    return "gambar/logo_kampus/" . $logo_file;
  }
  // Cek di folder gambar langsung
  if (!empty($logo_file) && file_exists("gambar/" . $logo_file)) {
    return "gambar/" . $logo_file;
  }
  // Default logo
  return "gambar/logo.png";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hasil Perbandingan | MajorPath</title>
  <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="css/home.css">
  <link rel="stylesheet" href="css/banding2.css">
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
          <li class="nav-item"><a href="#" class="nav-link">MajorPedia</a></li>
          <li class="nav-item"><a href="#" class="nav-link">Info Beasiswa</a></li>
          <li class="nav-item">
            <a href="logout.php" class="btn btn-logout ms-3">Log Out</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content Section -->
  <section class="hasil-bandingkan-section">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="hasil-bandingkan-container">
            
            <!-- Back Navigation -->
            <div class="back-navigation">
              <button class="btn-back" onclick="history.back()">
                <i class="bi bi-arrow-left"></i>
              </button>
              <button class="btn-home" onclick="location.href='home.php'">
                <i class="bi bi-house-fill"></i>
              </button>
            </div>

            <!-- Title -->
            <h1 class="hasil-bandingkan-title">Bandingkan Pilihan mu!</h1>
            <p class="hasil-bandingkan-subtitle">Bisa Yakin Bersama Majorpath!</p>

            <!-- Comparison Cards -->
            <div class="comparison-grid">
              
              <!-- Card Pilihan 1 -->
              <div class="comparison-card">
                <div class="kampus-logo-container">
                  <img src="<?= getLogoPath($kampus_1['logo']) ?>" 
                       alt="<?= htmlspecialchars($kampus_1['nama_kampus']) ?>" 
                       class="kampus-logo"
                       onerror="this.src='gambar/logo.png'">
                </div>
                <div class="kampus-info">
                  <p class="kampus-label">Akreditasi</p>
                  <h3 class="kampus-name"><?= htmlspecialchars($kampus_1['nama_kampus']) ?></h3>
                  <p class="kampus-akreditasi"><?= htmlspecialchars($kampus_1['akreditasi']) ?></p>
                </div>
                <div class="kampus-stats">
                  <div class="stat-item">
                    <p class="stat-label">Prodi</p>
                    <p class="stat-value"><?= htmlspecialchars($jurusan_1['nama_jurusan']) ?></p>
                  </div>
                  <div class="stat-item">
                    <p class="stat-label">Passing Grade</p>
                    <p class="stat-value"><?= htmlspecialchars($kampus_1['passing_grade']) ?></p>
                  </div>
                </div>
              </div>

              <!-- Card Pilihan 2 -->
              <div class="comparison-card">
                <div class="kampus-logo-container">
                  <img src="<?= getLogoPath($kampus_2['logo']) ?>" 
                       alt="<?= htmlspecialchars($kampus_2['nama_kampus']) ?>" 
                       class="kampus-logo"
                       onerror="this.src='gambar/logo.png'">
                </div>
                <div class="kampus-info">
                  <p class="kampus-label">Akreditasi</p>
                  <h3 class="kampus-name"><?= htmlspecialchars($kampus_2['nama_kampus']) ?></h3>
                  <p class="kampus-akreditasi"><?= htmlspecialchars($kampus_2['akreditasi']) ?></p>
                </div>
                <div class="kampus-stats">
                  <div class="stat-item">
                    <p class="stat-label">Prodi</p>
                    <p class="stat-value"><?= htmlspecialchars($jurusan_2['nama_jurusan']) ?></p>
                  </div>
                  <div class="stat-item">
                    <p class="stat-label">Passing Grade</p>
                    <p class="stat-value"><?= htmlspecialchars($kampus_2['passing_grade']) ?></p>
                  </div>
                </div>
              </div>

            </div>

            <!-- Detail Comparison Sections -->
            
            <!-- Peminat Section -->
            <div class="detail-section">
              <h3 class="section-title">Peminat</h3>
              <div class="detail-content">
                <div class="detail-grid">
                  <div class="detail-item">
                    <p class="detail-kampus"><?= htmlspecialchars($kampus_1['nama_kampus']) ?></p>
                    <p class="detail-value"><?= number_format($kampus_1['peminat']) ?> Peminat</p>
                  </div>
                  <div class="detail-item">
                    <p class="detail-kampus"><?= htmlspecialchars($kampus_2['nama_kampus']) ?></p>
                    <p class="detail-value"><?= number_format($kampus_2['peminat']) ?> Peminat</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Daya Tampung Section -->
            <div class="detail-section">
              <h3 class="section-title">Daya Tampung</h3>
              <div class="detail-content">
                <div class="detail-grid">
                  <div class="detail-item">
                    <p class="detail-kampus"><?= htmlspecialchars($kampus_1['nama_kampus']) ?></p>
                    <p class="detail-value"><?= number_format($kampus_1['daya_tampung']) ?> Mahasiswa</p>
                  </div>
                  <div class="detail-item">
                    <p class="detail-kampus"><?= htmlspecialchars($kampus_2['nama_kampus']) ?></p>
                    <p class="detail-value"><?= number_format($kampus_2['daya_tampung']) ?> Mahasiswa</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Button Kembali -->
            <div class="text-center mt-4">
              <button onclick="location.href='bandingkan.php'" class="btn-kembali">
                Bandingkan Lagi
              </button>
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

</body>
</html>