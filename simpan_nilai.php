<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_name'])) {
  header("Location: login.php");
  exit();
}

/* ===== AMBIL USER ID ===== */
$stmt = $conn->prepare("SELECT id FROM users WHERE name = ?");
$stmt->bind_param("s", $_SESSION['user_name']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
  die("User tidak ditemukan");
}

$user_id = $user['id'];

/* ===== SIMPAN PER SEMESTER ===== */
$sql = "INSERT INTO nilai 
(user_id, semester, mtk, ips, bindo, ipa, bing, mapel_tambahan, nilai_tambahan)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

for ($s = 1; $s <= 6; $s++) {
  $stmt->bind_param(
    "iiiiiiisi",
    $user_id,
    $s,
    $_POST["s{$s}_mtk"],
    $_POST["s{$s}_ips"],
    $_POST["s{$s}_bindo"],
    $_POST["s{$s}_ipa"],
    $_POST["s{$s}_bing"],
    $_POST["s{$s}_mapel_tambahan"],
    $_POST["s{$s}_nilai_tambahan"]
  );
  $stmt->execute();
}

/* ===== REDIRECT KE HALAMAN HASIL ===== */
header("Location: hasil.php");
exit();
