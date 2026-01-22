<?php
session_start();

// Cek apakah user baru saja register
if (!isset($_SESSION['register_success'])) {
  header("Location: signup.php");
  exit();
}

$email = $_SESSION['register_email'] ?? 'User';

// Hapus session register success
unset($_SESSION['register_success']);
unset($_SESSION['register_email']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrasi Berhasil | MajorPath</title>
  <link rel="stylesheet" href="css/register_sukses.css">
  <link rel="icon" href="gambar/logo2.png" type="image/png">
</head>
<body>

<div class="success-container">
  
  <div class="success-box">
    
    <!-- Logo -->
    <div class="logo-container">
      <img src="gambar/logo2.png" alt="MajorPath" class="logo">
    </div>

    <!-- Success Icon -->
    <div class="success-icon">
      <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
        <circle cx="50" cy="50" r="45" fill="#4ade80" opacity="0.2"/>
        <circle cx="50" cy="50" r="40" fill="none" stroke="#4ade80" stroke-width="3"/>
        <path d="M30 50 L45 65 L70 35" fill="none" stroke="#4ade80" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </div>

    <!-- Success Message -->
    <h1 class="success-title">Yey! Registrasimu berhasil!</h1>
    <p class="success-subtitle">Lihat dan pantau jalur menuju impianmu disini!</p>

    <!-- Button to Login -->
    <button onclick="location.href='login.php'" class="btn-login">
      Kembali ke Log in
    </button>

  </div>

</div>

</body>
</html>