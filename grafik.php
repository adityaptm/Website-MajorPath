<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_name'])) {
  header("Location: login.php");
  exit();
}

$user = $_SESSION['user_name'];

/* ===== AMBIL USER ID ===== */
$stmt = $conn->prepare("SELECT id FROM users WHERE name = ?");
$stmt->bind_param("s", $user);
$stmt->execute();
$user_data = $stmt->get_result()->fetch_assoc();

if (!$user_data) {
  die("User tidak ditemukan.");
}

$user_id = $user_data['id'];

/* ===== AMBIL DATA NILAI ===== */
$q = $conn->prepare("
  SELECT 
    AVG(mtk) AS mtk,
    AVG(ips) AS ips,
    AVG(bindo) AS bindo,
    AVG(ipa) AS ipa,
    AVG(bing) AS bing
  FROM nilai
  WHERE user_id = ?
");
$q->bind_param("i", $user_id);
$q->execute();
$data = $q->get_result()->fetch_assoc();

$has_nilai = ($data && $data['mtk'] !== null);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Grafik Kemampuan | MajorPath</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="css/home.css">

  <style>
    body {
      background: linear-gradient(135deg, #2C5F7F, #4BC0C0);
      min-height: 100vh;
    }
    .chart-card {
      background: #fff;
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    .chart-title {
      font-weight: 700;
      color: #2C5F7F;
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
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

<!-- CONTENT -->
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-6">

      <div class="chart-card text-center">
        <h3 class="chart-title mb-3">Grafik Kemampuan Akademik</h3>
        <p class="text-muted">Berdasarkan nilai rata-rata kamu</p>

        <?php if ($has_nilai): ?>
          <canvas id="pieChart" height="300"></canvas>
        <?php else: ?>
          <div class="alert alert-warning">
            Kamu belum mengisi data nilai.
            <br>
            <a href="potensi.php" class="btn btn-primary mt-3">
              Isi Nilai Sekarang
            </a>
          </div>
        <?php endif; ?>

        <div class="mt-4">
          <a href="profil.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
          </a>
        </div>
      </div>

    </div>
  </div>
</div>

<script src="bootstrap-5.0.0-dist/js/bootstrap.bundle.min.js"></script>

<?php if ($has_nilai): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('pieChart');

new Chart(ctx, {
  type: 'pie', // ✅ diagram bulat
  data: {
    labels: [
      'Matematika',
      'IPS',
      'Bahasa Indonesia',
      'IPA',
      'Bahasa Inggris'
    ],
    datasets: [{
      data: [
        <?= round($data['mtk'], 1) ?>,
        <?= round($data['ips'], 1) ?>,
        <?= round($data['bindo'], 1) ?>,
        <?= round($data['ipa'], 1) ?>,
        <?= round($data['bing'], 1) ?>
      ],
      backgroundColor: [
        '#36A2EB',
        '#4BC0C0',
        '#FF6384',
        '#FFCE56',
        '#9966FF'
      ],
      borderColor: '#ffffff',
      borderWidth: 3
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: {
        position: 'bottom'
      },
      tooltip: {
        backgroundColor: 'rgba(0,0,0,0.8)',
        padding: 10
      }
    }
  }
});
</script>
<?php endif; ?>
<!-- Footer -->
<footer class="footer-main">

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
