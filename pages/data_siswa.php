<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: ../login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fc;
    }
    .card {
      border: none;
      border-radius: 16px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .card:hover {
      transform: scale(1.03);
      box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    }
    .card h4 {
      font-weight: 600;
    }
    .card-icon {
      font-size: 50px;
      color: white;
      border-radius: 12px;
      padding: 18px;
      margin-bottom: 15px;
    }
    .kelas-7 { background-color: #3b82f6; } /* biru */
    .kelas-8 { background-color: #10b981; } /* hijau */
    .kelas-9 { background-color: #f59e0b; } /* kuning */
  </style>
</head>
<body>
  <?php include('../includes/navbar.php'); ?>

  <div class="container py-5">
    <h2 class="fw-bold mb-4 text-center"> Data Siswa</h2>

    <div class="row justify-content-center g-4">
      <!-- Kelas 7 -->
      <div class="col-md-4">
        <div class="card text-center p-4">
          <div class="card-icon kelas-7 mx-auto">7️</div>
          <h4>Kelas 7</h4>
          <p class="text-muted">Lihat dan kelola data siswa kelas 7.</p>
          <a href="siswa.php?kelas=7" class="btn btn-primary mt-2">Buka Data</a>
        </div>
      </div>

      <!-- Kelas 8 -->
      <div class="col-md-4">
        <div class="card text-center p-4">
          <div class="card-icon kelas-8 mx-auto">8</div>
          <h4>Kelas 8</h4>
          <p class="text-muted">Lihat dan kelola data siswa kelas 8.</p>
          <a href="siswa.php?kelas=8" class="btn btn-success mt-2">Buka Data</a>
        </div>
      </div>

      <!-- Kelas 9 -->
      <div class="col-md-4">
        <div class="card text-center p-4">
          <div class="card-icon kelas-9 mx-auto">9</div>
          <h4>Kelas 9</h4>
          <p class="text-muted">Lihat dan kelola data siswa kelas 9.</p>
          <a href="siswa.php?kelas=9" class="btn btn-warning mt-2 text-white">Buka Data</a>
        </div>
      </div>
    </div>

    <div class="text-center mt-5">
      <a href="../index.php" class="btn btn-secondary">⬅ Kembali ke Dashboard</a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
