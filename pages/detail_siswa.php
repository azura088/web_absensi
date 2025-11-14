<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: ../login.php");
  exit;
}
include('../config/db.php');

$id = $_GET['id'] ?? '';
$kelas = $_GET['kelas'] ?? '';

if ($id == '' || $kelas == '' || !in_array($kelas, ['7','8','9'])) {
  header("Location: ../index.php");
  exit;
}

// Ambil data siswa berdasarkan ID dan kelas
$query = mysqli_query($conn, "SELECT * FROM students WHERE id='$id' AND class='$kelas'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
  echo "<div class='alert alert-danger text-center mt-4'>Data siswa tidak ditemukan!</div>";
  exit;
}

// Siapkan path foto
$fotoPath = "../uploads/" . ($data['photo'] ?: 'default.png');
if (!file_exists($fotoPath) || $data['photo'] == '') {
  $fotoPath = "../uploads/default.png";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Detail Siswa | <?= htmlspecialchars($data['name']); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fc;
    }
    .card {
      max-width: 700px;
      margin: 40px auto;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    .card img {
      width: 180px;
      height: 180px;
      border-radius: 50%;
      object-fit: cover;
      margin-top: 20px;
      border: 4px solid #2563eb;
    }
    .info-label {
      font-weight: 600;
      color: #2563eb;
    }
  </style>
</head>
<body>
  <?php include('../includes/navbar.php'); ?>

  <div class="container py-4">
    <div class="card text-center bg-white">
      <div class="card-body">
        <img src="<?= $fotoPath; ?>" alt="Foto <?= htmlspecialchars($data['name']); ?>">
        <h3 class="fw-bold mt-3"><?= htmlspecialchars($data['name']); ?></h3>
        <p class="text-muted mb-4">Kelas <?= htmlspecialchars($data['class']); ?></p>

        <div class="table-responsive">
          <table class="table table-borderless text-start mx-auto" style="max-width:500px;">
            <tr>
              <td class="info-label" width="35%">NIS</td>
              <td>: <?= htmlspecialchars($data['nis']); ?></td>
            </tr>
            <tr>
              <td class="info-label">RFID UID</td>
              <td>: <?= htmlspecialchars($data['rfid_uid']); ?></td>
            </tr>
            <tr>
              <td class="info-label">Kelas</td>
              <td>: <?= htmlspecialchars($data['class']); ?></td>
            </tr>
            <tr>
              <td class="info-label">Tanggal Ditambahkan</td>
              <td>: <?= htmlspecialchars($data['created_at'] ?? '-'); ?></td>
            </tr>
          </table>
        </div>

        <div class="mt-4">
          <a href="edit_siswa.php?id=<?= $data['id']; ?>&kelas=<?= $kelas; ?>" class="btn btn-warning">✏️ Edit</a>
          <a href="siswa.php?kelas=<?= $kelas; ?>" class="btn btn-secondary">⬅ Kembali</a>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
