<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_name'])) {
  header("Location: login.php");
  exit();
}

$user = $_SESSION['user_name'];

/* ===== AMBIL DATA USER DARI DATABASE ===== */
$stmt = $conn->prepare("SELECT id, name, email FROM users WHERE name = ?");
$stmt->bind_param("s", $_SESSION['user_name']);
$stmt->execute();
$user_data = $stmt->get_result()->fetch_assoc();

$user_id = $user_data['id'];
$user_name = $user_data['name'];
$user_email = $user_data['email'];

/* ===== AMBIL DATA PILIHAN KAMPUS (2 TERAKHIR) ===== */
$kampus_stmt = $conn->prepare("SELECT * FROM kampus ORDER BY id ASC LIMIT 2");
$kampus_stmt->execute();
$kampus_result = $kampus_stmt->get_result();

$kampus_data = [];
while ($row = $kampus_result->fetch_assoc()) {
  $kampus_data[] = $row;
}

// Success message
$success_msg = $_GET['success'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kelola Akun | MajorPath</title>
  <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="css/home.css">
  <link rel="stylesheet" href="css/kelola_akun.css">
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
        <li class="nav-item"><a href="beasiswa.php" class="nav-link">Info Beasiswa</a></li>
        <li class="nav-item">
          <a href="logout.php" class="btn btn-logout ms-3">Log Out</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Kelola Akun Section -->
<section class="kelola-akun-section">
  <div class="container">

    <!-- Navigation -->
    <div class="kelola-nav">
      <a href="home.php" class="btn-circle">
        <i class="bi bi-arrow-left"></i>
      </a>
      <a href="home.php" class="btn-circle">
        <i class="bi bi-house-fill"></i>
      </a>
    </div>

    <!-- Card -->
    <div class="kelola-card">

      <!-- Success Message -->
      <?php if ($success_msg === 'updated'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="bi bi-check-circle-fill me-2"></i>
          Profil berhasil diperbarui!
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <!-- Header -->
      <div class="kelola-header">
        <div class="kelola-avatar">
          <i class="bi bi-person-fill"></i>
        </div>
        <div>
          <h3>Halo, User!</h3>
          <p class="kelola-subtitle">Kelola informasi akun kamu</p>
        </div>
      </div>

      <!-- Form -->
      <form action="update_profile.php" method="POST">
        <div class="row">
          
          <div class="col-md-6 mb-3">
            <label class="form-label">Nama</label>
            <input
              type="text"
              name="nama"
              class="form-control"
              value="<?= htmlspecialchars($user_name) ?>"
              required
            >
          </div>

          <div class="col-md-6 mb-3">
            <label class="form-label">Email</label>
            <input
              type="email"
              class="form-control"
              value="<?= htmlspecialchars($user_email) ?>"
              readonly
            >
            <small class="text-muted">
              Emailmu sudah terverifikasi.
              <a href="ganti_password.php" class="text-primary">Ingin mengganti password?</a>
            </small>
          </div>

        </div>

        <!-- Pilihan Kampus -->
        <div class="row mt-4">
          <?php if (!empty($kampus_data)): ?>
            <?php foreach ($kampus_data as $index => $kampus): ?>
              <div class="col-md-6 mb-3">
                <div class="pilihan-box">
                  <div class="pilihan-header">Pilihan <?= $index + 1 ?></div>
                  <div class="pilihan-content">
                    <p class="kampus-name-pilihan"><?= htmlspecialchars($kampus['nama_kampus']) ?></p>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-12">
              <div class="alert alert-info">
                Belum ada pilihan kampus. <a href="bandingkan.php">Bandingkan kampus</a> sekarang!
              </div>
            </div>
          <?php endif; ?>
        </div>

        <!-- Button -->
        <div class="text-center mt-4">
          <button type="submit" class="btn btn-simpan">
            Simpan Perubahan
          </button>
        </div>

      </form>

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