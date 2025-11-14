<?php
session_start();
include('config/db.php');

// Ambil data dari form
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
  header("Location: login.php?error=Username dan password harus diisi!");
  exit;
}

// Cari user berdasarkan username
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
  $user = $result->fetch_assoc();

  // Cek apakah password_hash pakai password_hash() atau MD5 lama
  if (
    password_verify($password, $user['password_hash']) ||
    md5($password) === $user['password_hash']
  ) {
    // Simpan data user ke session
    $_SESSION['username'] = $user['username'];
    $_SESSION['fullname'] = $user['fullname'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['user_id'] = $user['id'];

    header("Location: index.php");
    exit;
  } else {
    header("Location: login.php?error=Password salah!");
    exit;
  }
}

?>
