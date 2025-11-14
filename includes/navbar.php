<?php
// Deteksi lokasi file untuk menentukan path yang benar
$base_path = (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'pages/' : '../pages/';
$logout_path = (basename($_SERVER['PHP_SELF']) == 'index.php') ? '' : '../';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= $logout_path; ?>index.php">📘 Sistem Absensi</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <!-- Dashboard -->
        <li class="nav-item">
          <a class="nav-link" href="<?= $logout_path; ?>index.php">Dashboard</a>
        </li>

        <!-- Data Siswa -->
        <li class="nav-item">
          <a class="nav-link" href="<?= $base_path; ?>data_siswa.php">Data Siswa</a>
        </li>

        <!-- Laporan Absensi -->
        <li class="nav-item">
          <a class="nav-link" href="<?= $base_path; ?>laporan_absensi.php">Laporan Absensi</a>
        </li>

        <!-- Logout -->
        <li class="nav-item">
          <a class="btn btn-danger btn-sm ms-2" href="<?= $logout_path; ?>logout.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
