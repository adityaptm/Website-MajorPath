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

/* ===== AMBIL DATA NILAI PER SEMESTER ===== */
$q_semester = $conn->prepare("
  SELECT 
    semester,
    AVG((mtk + ips + bindo + ipa + bing) / 5) AS rata_rata
  FROM nilai
  WHERE user_id = ?
  GROUP BY semester
  ORDER BY semester ASC
");
$q_semester->bind_param("i", $user_id);
$q_semester->execute();
$result_semester = $q_semester->get_result();

$data_semester = [];
$labels_semester = [];
while ($row = $result_semester->fetch_assoc()) {
  $labels_semester[] = 'Semester ' . $row['semester'];
  $data_semester[] = round($row['rata_rata'], 1);
}

// Jika tidak ada data semester, gunakan data dummy
if (empty($data_semester)) {
  $labels_semester = ['Sem 1', 'Sem 2', 'Sem 3', 'Sem 4'];
  $data_semester = [75, 78, 82, 85];
}

/* ===== HITUNG ===== */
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

/* ===== SIMULASI DATA REKOMENDASI JURUSAN ===== */
$rekomendasi = [
  [
    'jurusan' => 'Teknik Informatika',
    'persentase' => 80,
    'url' => 'https://campus.quipper.com/majors/id-teknik-informatika'
  ],
  [
    'jurusan' => 'Sistem Informasi',
    'persentase' => 75,
    'url' => 'https://campus.quipper.com/majors/id-sistem-informasi'
  ],
  [
    'jurusan' => 'Bisnis Digital',
    'persentase' => 70,
    'url' => 'https://campus.quipper.com/majors/id-bisnis-digital'
  ]
];

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hasil Potensi | MajorPath</title>
  <link href="bootstrap-5.0.0-dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="css/hasil.css">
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

  <!-- Main Content Section -->
  <section class="hasil-section">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="hasil-container">
            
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
            <h1 class="hasil-title">Wah!<br>Ini dia potensimu!</h1>

            <!-- Stats Cards -->
            <div class="stats-container">
              <div class="stat-card">
                <h3>Rata-rata Total:</h3>
                <div class="stat-value"><?= $rata_total ?></div>
              </div>
              <div class="stat-card">
                <h3>Mata Pelajaran<br>Terbaik:<br><span class="mapel-name"><?= $mapel_terbaik ?></span></h3>
              </div>
            </div>

            <!-- Perkembangan Nilai Semester -->
            <div class="section-label">Perkembangan Nilai Semester</div>
            <div class="content-box box-perkembangan">
              <canvas id="lineChart"></canvas>
            </div>

            <!-- Rata-rata Nilai Per Mata Pelajaran -->
            <div class="section-label">Rata-rata Nilai Per Mata Pelajaran</div>
            <div class="content-box box-nilai">
              <table class="table-nilai">
                <tr>
                  <td>Matematika</td>
                  <td class="text-end"><?= round($data['mtk'], 1) ?></td>
                </tr>
                <tr>
                  <td>IPS</td>
                  <td class="text-end"><?= round($data['ips'], 1) ?></td>
                </tr>
                <tr>
                  <td>Bahasa Indonesia</td>
                  <td class="text-end"><?= round($data['bindo'], 1) ?></td>
                </tr>
                <tr>
                  <td>IPA</td>
                  <td class="text-end"><?= round($data['ipa'], 1) ?></td>
                </tr>
                <tr>
                  <td>Bahasa Inggris</td>
                  <td class="text-end"><?= round($data['bing'], 1) ?></td>
                </tr>
              </table>
            </div>

            <!-- Pie Chart Section -->
            <div class="section-label">Perkembangan Nilai Semester</div>
            <div class="chart-box">
              <canvas id="pieChart"></canvas>
            </div>

            <!-- Rekomendasi Jurusan -->
         <div class="rekomendasi-container">
  <?php foreach ($rekomendasi as $index => $item): ?>
    <a 
      href="<?= $item['url'] ?>" 
      target="_blank"
      class="rekomendasi-item text-decoration-none"
    >
      <span class="rekomendasi-number">#<?= $index + 1 ?></span>
      <span class="rekomendasi-jurusan"><?= $item['jurusan'] ?></span>
      <span class="rekomendasi-percentage"><?= $item['persentase'] ?>%</span>
    </a>
  <?php endforeach; ?>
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
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  
  <script>
    // Line Chart - Perkembangan Nilai Semester
    const ctxLine = document.getElementById('lineChart');
    
    new Chart(ctxLine, {
      type: 'line',
      data: {
        labels: <?= json_encode($labels_semester) ?>,
        datasets: [{
          label: 'Rata-rata Nilai',
          data: <?= json_encode($data_semester) ?>,
          borderColor: '#2C5F8D',
          backgroundColor: 'rgba(44, 95, 141, 0.1)',
          borderWidth: 3,
          tension: 0.4,
          fill: true,
          pointRadius: 5,
          pointBackgroundColor: '#2C5F8D',
          pointBorderColor: '#ffffff',
          pointBorderWidth: 2,
          pointHoverRadius: 7
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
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
        },
        scales: {
          y: {
            beginAtZero: true,
            max: 100,
            ticks: {
              color: '#666',
              font: {
                size: 11
              }
            },
            grid: {
              color: 'rgba(0,0,0,0.05)'
            }
          },
          x: {
            ticks: {
              color: '#666',
              font: {
                size: 11
              }
            },
            grid: {
              display: false
            }
          }
        }
      }
    });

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
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              boxWidth: 15,
              padding: 10,
              font: {
                size: 12
              },
              color: '#ffffff'
            }
          },
          tooltip: {
            enabled: true,
            backgroundColor: 'rgba(0,0,0,0.8)',
            titleColor: '#fff',
            bodyColor: '#fff',
            padding: 10,
            displayColors: true
          }
        }
      }
    });
  </script>

</body>
</html>