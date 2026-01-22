<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_name']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
  header("Location: kelola_akun.php");
  exit();
}

$new_name = trim($_POST['nama']);
$old_name = $_SESSION['user_name'];

// Update nama di database
$stmt = $conn->prepare("UPDATE users SET name = ? WHERE name = ?");
$stmt->bind_param("ss", $new_name, $old_name);

if ($stmt->execute()) {
  // Update session
  $_SESSION['user_name'] = $new_name;
  header("Location: kelola_akun.php?success=updated");
} else {
  header("Location: kelola_akun.php?error=failed");
}
exit();
?>