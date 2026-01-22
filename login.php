<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST['email']);
  $password = trim($_POST['password']);

  $stmt = $conn->prepare(
    "SELECT id, name, email, password FROM users WHERE email = ?"
  );
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
      $_SESSION['user_id']   = $row['id'];
      $_SESSION['user_name'] = $row['name'];
      $_SESSION['email']     = $row['email'];
      header("Location: home.php");
      exit();
    } else {
      $error = "Password salah";
    }
  } else {
    $error = "Email tidak ditemukan";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | MajorPath</title>
  <link rel="stylesheet" href="css/login.css">
  <link rel="icon" href="logo.png" type="image/png">
</head>
<body>

<div class="login-container">
  <!-- Left Side - Image -->
  <div class="login-image">
    <img src="gambar/Group 1.png" alt="Login Illustration">
  </div>

  <!-- Right Side - Form -->
  <div class="login-form-section">
    <div class="login-form-container">
      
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

      <!-- Login Form -->
      <form method="POST" class="login-form">
        
        <div class="form-group">
          <label for="email">Email</label>
          <input 
            type="email" 
            id="email" 
            name="email" 
            placeholder=""
            required
            autocomplete="email">
        </div>

        <div class="form-group">
          <label for="password">Kata Sandi</label>
          <input 
            type="password" 
            id="password" 
            name="password" 
            placeholder=""
            required
            autocomplete="current-password">
        </div>

        <button type="submit" class="btn-login">Masuk</button>

      </form>

      <!-- Sign Up Link -->
      <p class="signup-text">
        Belum bergabung dengan MajorPath? <a href="signup.php">Sign up disini!</a>
      </p>

    </div>
  </div>
</div>

</body>
</html>