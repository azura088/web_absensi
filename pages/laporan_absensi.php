<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: ../login.php");
  exit;
}
include('../config/db.php');

// Ambil filter dari URL
$kelas = isset($_GET['kelas']) ? $_GET['kelas'] : '';
$mode = isset($_GET['mode']) ? $_GET['mode'] : 'harian';
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';
$semester = isset($_GET['semester']) ? $_GET['semester'] : '';

// Tentukan periode tanggal berdasarkan pilihan
$today = date('Y-m-d');
$year = date('Y');

if ($mode == 'semester') {
  if ($semester == '1') {
    $tanggal_awal = "$year-01-01";
    $tanggal_akhir = "$year-06-30";
  } else {
    $tanggal_awal = "$year-07-01";
    $tanggal_akhir = "$year-12-31";
  }
} elseif ($mode == '6bulan') {
  $tanggal_awal = date('Y-m-d', strtotime('-6 months'));
  $tanggal_akhir = $today;
} elseif ($mode == 'harian' && $tanggal != '') {
  $tanggal_awal = $tanggal_akhir = $tanggal;
} else {
  $tanggal_awal = $tanggal_akhir = $today;
}

// Ambil data siswa dan absensi
$siswa = [];
if ($kelas != '') {
  $q = mysqli_query($conn, "SELECT * FROM students WHERE class='$kelas' ORDER BY name ASC");
  while ($row = mysqli_fetch_assoc($q)) {
    $id = $row['id'];
    $qAbs = mysqli_query($conn, "
      SELECT
        SUM(status='M') AS m,
        SUM(status='S') AS s,
        SUM(status='I') AS i,
        SUM(status='A') AS a
      FROM absensi
      WHERE siswa_id='$id' AND tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'
    ");
    $abs = mysqli_fetch_assoc($qAbs);

    $siswa[] = [
      'name' => $row['name'],
      'nis' => $row['nis'],
      'm' => $abs['m'] ?? 0,
      's' => $abs['s'] ?? 0,
      'i' => $abs['i'] ?? 0,
      'a' => $abs['a'] ?? 0
    ];
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Absensi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fc;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .table th {
      background-color: #2563eb;
      color: white;
    }
  </style>
</head>
<body>
  <?php include('../includes/navbar.php'); ?>

  <div class="container py-4">
    <h3 class="fw-bold mb-4">📊 Laporan Absensi Siswa</h3>

    <!-- Form Filter -->
    <form method="GET" class="card p-3 mb-4">
      <div class="row g-3 align-items-end">
        <div class="col-md-3">
          <label class="form-label">Pilih Kelas</label>
          <select name="kelas" class="form-select" required>
            <option value="">-- Pilih Kelas --</option>
            <option value="7" <?= $kelas=='7'?'selected':''; ?>>Kelas 7</option>
            <option value="8" <?= $kelas=='8'?'selected':''; ?>>Kelas 8</option>
            <option value="9" <?= $kelas=='9'?'selected':''; ?>>Kelas 9</option>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label">Mode Laporan</label>
          <select name="mode" id="modeSelect" class="form-select">
            <option value="harian" <?= $mode=='harian'?'selected':''; ?>>Per Tanggal</option>
            <option value="6bulan" <?= $mode=='6bulan'?'selected':''; ?>>6 Bulan Terakhir</option>
            <option value="semester" <?= $mode=='semester'?'selected':''; ?>>Rekap Semester</option>
          </select>
        </div>

        <div class="col-md-3 mode-harian" style="<?= $mode!='harian'?'display:none;':'' ?>">
          <label class="form-label">Tanggal</label>
          <input type="date" name="tanggal" value="<?= $tanggal; ?>" class="form-control">
        </div>

        <div class="col-md-3 mode-semester" style="<?= $mode!='semester'?'display:none;':'' ?>">
          <label class="form-label">Pilih Semester</label>
          <select name="semester" class="form-select">
            <option value="1" <?= $semester=='1'?'selected':''; ?>>Semester 1 (Jun–Des)</option>
            <option value="2" <?= $semester=='2'?'selected':''; ?>>Semester 2 (Jan–Jun)</option>
          </select>
        </div>

        <div class="col-md-3">
          <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
        </div>
      </div>
    </form>

    <!-- Tabel Laporan -->
    <?php if ($kelas != ''): ?>
    <div class="card p-3">
      <h5 class="mb-3 fw-semibold">
        Kelas <?= $kelas; ?> | 
        Periode: <?= date('d M Y', strtotime($tanggal_awal)); ?> – <?= date('d M Y', strtotime($tanggal_akhir)); ?>
      </h5>
      <table class="table table-bordered text-center align-middle">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIS</th>
            <th>Masuk (M)</th>
            <th>Sakit (S)</th>
            <th>Izin (I)</th>
            <th>Alfa (A)</th>
            <th>Total Kehadiran</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (count($siswa) > 0) {
            $no = 1;
            foreach ($siswa as $s) {
              $total = $s['m'] + $s['s'] + $s['i'] + $s['a'];
              echo "
              <tr>
                <td>$no</td>
                <td>{$s['name']}</td>
                <td>{$s['nis']}</td>
                <td class='text-success fw-semibold'>{$s['m']}</td>
                <td class='text-warning fw-semibold'>{$s['s']}</td>
                <td class='text-info fw-semibold'>{$s['i']}</td>
                <td class='text-danger fw-semibold'>{$s['a']}</td>
                <td class='fw-bold'>$total</td>
              </tr>
              ";
              $no++;
            }
          } else {
            echo "<tr><td colspan='8' class='text-muted'>Tidak ada data absensi untuk periode ini.</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>

    <a href="../index.php" class="btn btn-secondary mt-4">⬅ Kembali ke Dashboard</a>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Tampilkan / sembunyikan input sesuai mode
    document.getElementById('modeSelect').addEventListener('change', function() {
      const mode = this.value;
      document.querySelector('.mode-harian').style.display = (mode === 'harian') ? 'block' : 'none';
      document.querySelector('.mode-semester').style.display = (mode === 'semester') ? 'block' : 'none';
    });
  </script>
</body>
</html>
