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
$stmt->bind_param("s", $_SESSION['user_name']);
$stmt->execute();
$user_data = $stmt->get_result()->fetch_assoc();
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

/* ===== HITUNG RATA-RATA DAN MAPEL TERBAIK ===== */
if ($data && $data['mtk'] !== null) {
  $rata_total = round(array_sum($data) / count($data), 1);
  $mapel_terbaik_key = array_search(max($data), $data);
  
  // Mapping nama mata pelajaran
  $mapel_names = [
    'mtk' => 'Matematika',
    'ips' => 'IPS',
    'bindo' => 'Bahasa Indonesia',
    'ipa' => 'IPA',
    'bing' => 'Bahasa Inggris'
  ];
  $mapel_terbaik = $mapel_names[$mapel_terbaik_key];
  $has_nilai = true;
} else {
  // Jika belum ada data nilai
  $rata_total = 0;
  $mapel_terbaik = '-';
  $has_nilai = false;
}

/* ===== AMBIL DATA PERBANDINGAN TERAKHIR ===== */
// Ambil 2 kampus terakhir yang dibandingkan (simulasi - bisa disesuaikan dengan session)
$kampus_stmt = $conn->prepare("SELECT * FROM kampus ORDER BY id ASC LIMIT 2");
$kampus_stmt->execute();
$kampus_result = $kampus_stmt->get_result();

$kampus_data = [];
while ($row = $kampus_result->fetch_assoc()) {
  $kampus_data[] = $row;
}

// Function untuk get logo path
function getLogoPath($logo_file) {
  if (!empty($logo_file) && file_exists("gambar/logo_kampus/" . $logo_file)) {
    return "gambar/logo_kampus/" . $logo_file;
  }
  if (!empty($logo_file) && file_exists("gambar/" . $logo_file)) {
    return "gambar/" . $logo_file;
  }
  return "gambar/logo.png";
}

/* ===== REKOMENDASI JURUSAN ===== */
$rekomendasi = [
  ['jurusan' => 'Teknik Informatika', 'persentase' => 80],
  ['jurusan' => 'Sistem Informasi', 'persentase' => 75],
  ['jurusan' => 'Bisnis Digital', 'persentase' => 70]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil | MajorPath</title>
  <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="css/home.css">
  <link rel="stylesheet" href="css/profil.css">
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

<!-- PROFIL SECTION -->
<section class="profile-section">
  <div class="container">
    <div class="row">
      
      <!-- LEFT COLUMN -->
      <div class="col-lg-6 mb-4">
        
        <!-- HOME BUTTON -->
        <div class="profile-nav">
          <button class="btn-circle" onclick="location.href='home.php'">
            <i class="bi bi-house-fill"></i>
          </button>
        </div>

        <!-- CARD PROFIL -->
        <div class="profile-card">
          <div class="profile-avatar">
            <i class="bi bi-person-fill"></i>
          </div>

          <h4 class="profile-title">Selamat Datang</h4>
          <h5 class="profile-name">(<?= htmlspecialchars($user) ?>)!</h5>

          <a href="kelola_akun.php" class="btn btn-card mt-2">Kelola Akun</a>
        </div>

        <!-- REKOMENDASI JURUSAN -->
        <div class="rekomendasi-section">
          <h3 class="section-title-white">Rekomendasi Jurusan</h3>
          <div class="rekomendasi-list">
            <?php foreach ($rekomendasi as $index => $item): ?>
              <div class="rekomendasi-item-small">
                <span class="rekomendasi-number">#<?= $index + 1 ?></span>
                <span class="rekomendasi-jurusan"><?= $item['jurusan'] ?></span>
                <span class="rekomendasi-percentage"><?= $item['persentase'] ?>%</span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- PIE CHART & STATS -->
        <?php if ($has_nilai): ?>
        <div class="chart-stats-container">
          <div class="pie-chart-wrapper">
            <canvas id="pieChart"></canvas>
          </div>
          <div class="stats-info">
            <div class="stat-box-small">
              <span class="stat-label-small">Rata-rata Total:</span>
              <strong class="stat-value-small"><?= $rata_total ?></strong>
            </div>
            <div class="stat-box-small">
              <span class="stat-label-small">Mata Pelajaran Terbaik:</span>
              <strong class="stat-value-small"><?= $mapel_terbaik ?></strong>
            </div>
          </div>
        </div>

        <!-- LIHAT GRAFIK KEMAMPUAN -->
        <div class="text-center mt-3">
          <a href="hasil_potensi.php" class="btn btn-grafik">Lihat Grafik Kemampuanmu!</a>
        </div>
        <?php endif; ?>

      </div>

      <!-- RIGHT COLUMN -->
      <div class="col-lg-6">
        
        <!-- PILIHAN 1 & 2 -->
        <?php if (!empty($kampus_data)): ?>
          <?php foreach ($kampus_data as $index => $kampus): ?>
            <div class="pilihan-card">
              <div class="pilihan-header">Pilihan <?= $index + 1 ?></div>
              <div class="pilihan-content">
                <div class="kampus-logo-small">
                  <img src="<?= getLogoPath($kampus['logo']) ?>" 
                       alt="<?= htmlspecialchars($kampus['nama_kampus']) ?>"
                       onerror="this.src='gambar/logo.png'">
                </div>
                <div class="kampus-info-small">
                  <p class="kampus-label-small">Akreditasi</p>
                  <h4 class="kampus-name-small"><?= htmlspecialchars($kampus['nama_kampus']) ?></h4>
                  <p class="kampus-akreditasi-small"><?= htmlspecialchars($kampus['akreditasi']) ?></p>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="alert alert-info">
            Belum ada data perbandingan. <a href="bandingkan.php">Bandingkan kampus</a> sekarang!
          </div>
        <?php endif; ?>

      </div>

    </div>
  </div>
</section>

<!-- FOOTER -->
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
<?php if ($has_nilai): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
  // Pie Chart
  const ctxPie = document.getElementById('pieChart');
  
  new Chart(ctxPie, {
    type: 'pie',
    data: {
      labels: ['Matematika', 'IPS', 'Bahasa Indonesia', 'IPA', 'Bahasa Inggris'],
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
        borderWidth: 3,
        borderColor: '#ffffff'
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: true,
      plugins: {
        legend: {
          display: false
        },
        tooltip: {
          enabled: true,
          backgroundColor: 'rgba(0,0,0,0.8)',
          titleColor: '#fff',
          bodyColor: '#fff',
          padding: 10
        }
      }
    }
  });
</script>
<?php endif; ?>
</body>
</html>