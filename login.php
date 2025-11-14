<?php
session_start();
if (isset($_SESSION['username'])) {
  header("Location: index.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Absensi RFID</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #2563eb, #1e40af);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-card {
      background-color: #fff;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      width: 400px;
      padding: 2rem;
      text-align: center;
      transition: 0.3s;
    }
    .login-card:hover {
      transform: translateY(-5px);
    }
    .login-card h4 {
      font-weight: 600;
      margin-bottom: 1.5rem;
    }
    .form-control {
      border-radius: 10px;
      padding: 0.75rem;
    }
    .btn-login {
      background-color: #2563eb;
      border: none;
      border-radius: 10px;
      padding: 0.75rem;
      width: 100%;
      color: white;
      font-weight: 600;
      transition: 0.3s;
    }
    .btn-login:hover {
      background-color: #1e40af;
    }
    .text-small {
      font-size: 0.9rem;
      color: #6b7280;
    }
  </style>
</head>
<body>
  <div class="login-card">
    <h4>👋 Selamat Datang</h4>
    <p class="text-muted mb-4">Silakan login untuk melanjutkan</p>
    <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-danger py-2"><?= htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>
    <form action="login_process.php" method="POST">
      <div class="mb-3 text-start">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
      </div>
      <div class="mb-3 text-start">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
      </div>
      <button type="submit" class="btn-login">Login</button>
    </form>
    <p class="text-small mt-4">© <?= date('Y'); ?> Sistem Absensi RFID</p>
  </div>
</body>
</html>
