<?php
session_start();
include 'db.php';

$error = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);

  // Validasi
  if (empty($email) || empty($password)) {
    $error = "Semua field harus diisi";
  } elseif (strlen($password) < 6) {
    $error = "Password minimal 6 karakter";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Format email tidak valid";
  } else {
    // Cek apakah email sudah terdaftar
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
      $error = "Email sudah terdaftar";
    } else {
      // Hash password
      $hashed_password = password_hash($password, PASSWORD_DEFAULT);
      
      // Ambil nama dari email (bagian sebelum @)
      $name = explode('@', $email)[0];
      
      // Insert user baru
      $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
      $stmt->bind_param("sss", $name, $email, $hashed_password);
      
      if ($stmt->execute()) {
        $success = true;
        // Set session untuk redirect ke halaman sukses
        $_SESSION['register_success'] = true;
        $_SESSION['register_email'] = $email;
        header("Location: register_sukses.php");
        exit();
      } else {
        $error = "Terjadi kesalahan, silakan coba lagi";
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register | MajorPath</title>
  <link rel="stylesheet" href="css/signup.css">
  <link rel="icon" href="gambar/logo2.png" type="image/png">
</head>
<body>

<div class="register-container">
  
  <div class="register-box">
    
    <!-- Logo -->
    <div class="logo-container">
      <img src="gambar/logo2.png" alt="MajorPath" class="logo">
    </div>

    <!-- Welcome Text -->
    <h1 class="welcome-title">Selamat Datang di Major Path!</h1>
    <p class="welcome-subtitle">Lihat dan pantau jalur menuju impianmu disini!</p>

    <!-- Error Message -->
    <?php if ($error): ?>
      <div class="error-message">
        <i>⚠</i>
        <span><?= htmlspecialchars($error) ?></span>
      </div>
    <?php endif; ?>

    <!-- Register Form -->
    <form method="POST" class="register-form">

      <div class="form-group">
        <label for="email">Email</label>
        <input 
          type="email" 
          id="email" 
          name="email" 
          placeholder=""
          required
          autocomplete="email"
          value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
      </div>

      <div class="form-group">
        <label for="password">Kata Sandi</label>
        <input 
          type="password" 
          id="password" 
          name="password" 
          placeholder=""
          required
          autocomplete="new-password">
      </div>

      <button type="submit" class="btn-register">Buat Akun!</button>

    </form>

    <!-- Login Link -->
    <p class="login-text">
      Sudah punya akun? <a href="login.php">Sign in disini!</a>
    </p>

  </div>

</div>

</body>
</html>