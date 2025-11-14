<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}
include('config/db.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | Absensi RFID</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fc;
    }
    .card-dashboard {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      transition: 0.3s;
    }
    .card-dashboard:hover {
      transform: translateY(-5px);
    }
    .card-dashboard h5 {
      font-weight: 600;
    }
    .btn-absensi {
      font-weight: 500;
      border-radius: 10px;
      padding: 10px 18px;
      transition: 0.3s;
      font-size: 1rem;
    }
    .btn-absensi:hover {
      transform: scale(1.05);
    }
    .btn-save {
      border-radius: 12px;
      padding: 12px 24px;
      font-weight: 600;
      font-size: 1.1rem;
      background-color: #2563eb;
      color: white;
      transition: 0.3s;
    }
    .btn-save:hover {
      background-color: #1e40af;
      transform: scale(1.03);
    }
  </style>
</head>
<body>
  <?php include('includes/navbar.php'); ?>

  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="fw-bold">Dashboard Utama</h3>
      <div class="text-end">
        <span class="fw-semibold">👋 Halo, <?= $_SESSION['fullname'] ?? $_SESSION['nama'] ?? 'User'; ?> (<?= ucfirst($_SESSION['role']); ?>)</span>
      </div>
    </div>

    <div class="row g-4">
      <?php
      $kelas = ['7', '8', '9'];
      foreach ($kelas as $k) {
        $q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students WHERE class='$k'");
        $data = mysqli_fetch_assoc($q);
        echo "
        <div class='col-md-4'>
          <div class='card card-dashboard text-center p-4'>
            <h5>Kelas $k</h5>
            <h2 class='text-primary fw-bold'>{$data['total']}</h2>
            <p class='text-muted'>Total Siswa</p>
            
            <!-- Link ke halaman absensi -->
            <a href='pages/siswa.php?kelas=$k&mode=absensi' class='btn btn-outline-primary btn-absensi mt-2 w-100'>
              🗓️ Absensi Kelas $k
            </a>
          </div>
        </div>
        ";
      }
      ?>

      <?php
      // Hitung total siswa hadir hari ini
      $today = date('Y-m-d');
      $q_absen = mysqli_query($conn, "SELECT COUNT(*) AS hadir FROM absensi WHERE tanggal='$today'");
      $absen = mysqli_fetch_assoc($q_absen);
      ?>
      <div class="col-md-12 mt-4">
        <div class="card card-dashboard p-4 text-center bg-light">
          <h5>Rekap Kehadiran Hari Ini (<?= date('d M Y'); ?>)</h5>
          <h3 class="text-success fw-bold"><?= $absen['hadir']; ?> siswa hadir</h3>
          <p class="text-muted">Data diperbarui otomatis saat siswa men-tap kartu RFID</p>
        </div>
      </div>
    </div>

    <!-- Tombol Simpan Absensi Harian -->
   
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
