<?php
session_start();
include 'config/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data nilai
$query = mysqli_query($conn, "
    SELECT * FROM nilai_potensi 
    WHERE user_id = '$user_id'
    ORDER BY created_at DESC
    LIMIT 1
");

$data = mysqli_fetch_assoc($query);
$ada_data = mysqli_num_rows($query) > 0;
?>

<?php include 'layout/navbar.php'; ?>

<div class="potensi-wrapper">

<?php if (!$ada_data): ?>

    <!-- ================= EMPTY STATE ================= -->
    <div class="empty-state">
        <h2>Duh, Kamu belum input nilaimu ya?</h2>
        <p>Yuk, input nilaimu dulu supaya<br>kita bisa ukur potensimu!</p>
        <a href="input_nilai.php" class="btn-primary">Input Nilai</a>
    </div>

<?php else: ?>

    <!-- ================= HASIL POTENSI ================= -->
    <div class="result-card">
        <h2>Wah! ini dia potensimu!</h2>

        <div class="summary">
            <div class="summary-box">
                <span>Rata-rata Total</span>
                <strong>92.8</strong>
            </div>
            <div class="summary-box">
                <span>Mata Pelajaran Terbaik</span>
                <strong>Matematika</strong>
            </div>
        </div>

        <div class="chart-box">
            <h4>Perkembangan Nilai Semester</h4>
            <div class="chart-placeholder"></div>
        </div>

        <div class="chart-box">
            <h4>Rata-rata Nilai Per Mata Pelajaran</h4>
            <div class="chart-placeholder"></div>
        </div>

        <div class="rekomendasi">
            <h4>Rekomendasi Jurusan</h4>

            <div class="rek-item">
                <span>#1 Teknik Informatika</span>
                <span class="badge">80%</span>
            </div>
            <div class="rek-item">
                <span>#2 Sistem Informasi</span>
                <span class="badge">75%</span>
            </div>
            <div class="rek-item">
                <span>#3 Bisnis Digital</span>
                <span class="badge">70%</span>
            </div>
        </div>
    </div>

<?php endif; ?>

</div>

<?php include 'layout/footer.php'; ?>
