<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: ../login.php");
  exit;
}
include('../config/db.php');

$kelas = isset($_GET['kelas']) ? $_GET['kelas'] : '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = $_POST['nama'];         // sesuaikan kolom name
  $nis = $_POST['nis'];
  $rfid_uid = $_POST['rfid_uid'];
  $class = $_POST['kelas'];       // sesuaikan kolom class

  // --- Upload foto ---
  $foto_name = $_FILES['foto']['name'];
  $foto_tmp = $_FILES['foto']['tmp_name'];
  $foto_folder = "../uploads/";

  if (!file_exists($foto_folder)) {
    mkdir($foto_folder, 0777, true);
  }

  if ($foto_name != '') {
    $ext = pathinfo($foto_name, PATHINFO_EXTENSION);
    $foto_new = uniqid('siswa_') . '.' . $ext;
    move_uploaded_file($foto_tmp, $foto_folder . $foto_new);
  } else {
    $foto_new = 'default.png'; // default jika tidak upload
  }

  // Simpan ke database → gunakan tabel students dan sesuaikan kolom
  $query = mysqli_query($conn, "INSERT INTO students (name, nis, rfid_uid, class, photo, created_at) 
                                VALUES ('$name', '$nis', '$rfid_uid', '$class', '$foto_new', NOW())");

  if ($query) {
    header("Location: siswa.php?kelas=$class");
    exit;
  } else {
    echo "<div class='alert alert-danger text-center'>Gagal menambahkan siswa: " . mysqli_error($conn) . "</div>";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; background-color: #f8f9fc; }
    .form-container { max-width: 600px; margin: 40px auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    .preview { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; display: block; margin: 10px auto; border: 3px solid #ddd; }
  </style>
</head>
<body>
  <?php include('../includes/navbar.php'); ?>

  <div class="container">
    <div class="form-container">
      <h4 class="fw-bold mb-3 text-center">➕ Tambah Siswa Baru</h4>

      <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Nama Siswa</label>
          <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">NIS</label>
          <input type="text" name="nis" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">RFID UID</label>
          <input type="text" name="rfid_uid" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Kelas</label>
          <select name="kelas" class="form-select" required>
            <option value="">-- Pilih Kelas --</option>
            <option value="7" <?= $kelas=='7'?'selected':'' ?>>7</option>
            <option value="8" <?= $kelas=='8'?'selected':'' ?>>8</option>
            <option value="9" <?= $kelas=='9'?'selected':'' ?>>9</option>
          </select>
        </div>

        <div class="mb-3 text-center">
          <label class="form-label d-block">Foto Siswa</label>
          <img id="preview" class="preview" src="../uploads/default.png" alt="Preview Foto">
          <input type="file" name="foto" accept="image/*" class="form-control mt-2" onchange="previewImage(event)">
        </div>

        <button type="submit" class="btn btn-success w-100">💾 Simpan Data</button>
        <a href="siswa.php?kelas=<?= $kelas; ?>" class="btn btn-secondary w-100 mt-2">⬅ Kembali</a>
      </form>
    </div>
  </div>

  <script>
    function previewImage(event) {
      const reader = new FileReader();
      reader.onload = function(){
        const output = document.getElementById('preview');
        output.src = reader.result;
      }
      reader.readAsDataURL(event.target.files[0]);
    }
  </script>
</body>
</html>
