<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_name'])) {
  header("Location: login.php");
  exit();
}

$user = $_SESSION['user_name'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $old_password = $_POST['old_password'];
  $new_password = $_POST['new_password'];
  $confirm_password = $_POST['confirm_password'];

  // Validasi
  if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
    $error = "Semua field harus diisi";
  } elseif ($new_password !== $confirm_password) {
    $error = "Password baru dan konfirmasi tidak cocok";
  } elseif (strlen($new_password) < 6) {
    $error = "Password baru minimal 6 karakter";
  } else {
    // Cek password lama
    $stmt = $conn->prepare("SELECT password FROM users WHERE name = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if (password_verify($old_password, $result['password'])) {
      // Update password
      $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
      $update = $conn->prepare("UPDATE users SET password = ? WHERE name = ?");
      $update->bind_param("ss", $hashed_password, $user);
      
      if ($update->execute()) {
        $success = "Password berhasil diubah!";
      } else {
        $error = "Terjadi kesalahan, silakan coba lagi";
      }
    } else {
      $error = "Password lama salah";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ganti Password | MajorPath</title>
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

<!-- Ganti Password Section -->
<section class="kelola-akun-section">
  <div class="container">

    <!-- Navigation -->
    <div class="kelola-nav">
      <a href="kelola_akun.php" class="btn-circle">
        <i class="bi bi-arrow-left"></i>
      </a>
      <a href="home.php" class="btn-circle">
        <i class="bi bi-house-fill"></i>
      </a>
    </div>

    <!-- Card -->
    <div class="kelola-card">

      <!-- Header -->
      <div class="kelola-header">
        <div class="kelola-avatar">
          <i class="bi bi-lock-fill"></i>
        </div>
        <div>
          <h3>Ganti Kata Sandimu.</h3>
          <p class="kelola-subtitle">Gunakan kata sandi yang aman dan mudah diingat!</p>
        </div>
      </div>

      <!-- Error Message -->
      <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="bi bi-exclamation-circle-fill me-2"></i>
          <?= htmlspecialchars($error) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <!-- Success Message -->
      <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="bi bi-check-circle-fill me-2"></i>
          <?= htmlspecialchars($success) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <!-- Form -->
      <form method="POST">
        
        <div class="mb-3">
          <label class="form-label">Kata Sandi Baru</label>
          <input
            type="password"
            name="old_password"
            class="form-control"
            placeholder="Masukkan password lama"
            required
          >
        </div>

        <div class="mb-3">
          <label class="form-label">Konfirmasi Kata Sandi Baru</label>
          <input
            type="password"
            name="new_password"
            class="form-control"
            placeholder="Masukkan password baru"
            required
          >
        </div>

        <div class="mb-3">
          <label class="form-label invisible">Konfirmasi</label>
          <input
            type="password"
            name="confirm_password"
            class="form-control"
            placeholder="Konfirmasi password baru"
            required
          >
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