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

// Ambil data siswa dari tabel students
$query = mysqli_query($conn, "SELECT * FROM students WHERE id='$id' AND class='$kelas'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
  echo "<div class='alert alert-danger text-center mt-4'>Data siswa tidak ditemukan!</div>";
  exit;
}

// Proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $nis = $_POST['nis'];
  $rfid_uid = $_POST['rfid_uid'];
  $class = $_POST['class'];

  // --- Upload foto (jika ada file baru) ---
  $foto_name = $_FILES['photo']['name'];
  $foto_tmp = $_FILES['photo']['tmp_name'];
  $foto_folder = "../uploads/";

  if (!file_exists($foto_folder)) {
    mkdir($foto_folder, 0777, true);
  }

  if ($foto_name != '') {
    $ext = pathinfo($foto_name, PATHINFO_EXTENSION);
    $foto_new = uniqid('student_') . '.' . $ext;
    move_uploaded_file($foto_tmp, $foto_folder . $foto_new);

    // hapus foto lama jika bukan default
    if ($data['photo'] && $data['photo'] != 'default.png' && file_exists($foto_folder . $data['photo'])) {
      unlink($foto_folder . $data['photo']);
    }
  } else {
    $foto_new = $data['photo'];
  }

  // update ke database
  $update = mysqli_query($conn, "UPDATE students 
                                SET name='$name', nis='$nis', rfid_uid='$rfid_uid', class='$class', photo='$foto_new' 
                                WHERE id='$id'");

  if ($update) {
    header("Location: detail_siswa.php?id=$id&kelas=$class");
    exit;
  } else {
    echo "<div class='alert alert-danger text-center'>Gagal mengupdate data siswa!</div>";
  }
}

// path foto
$fotoPath = "../uploads/" . ($data['photo'] ?: 'default.png');
if (!file_exists($fotoPath)) {
  $fotoPath = "../uploads/default.png";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fc;
    }
    .form-container {
      max-width: 600px;
      margin: 40px auto;
      background: white;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .preview {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      display: block;
      margin: 10px auto;
      border: 3px solid #ddd;
    }
  </style>
</head>
<body>
  <?php include('../includes/navbar.php'); ?>

  <div class="container">
    <div class="form-container">
      <h4 class="fw-bold mb-3 text-center">✏️ Edit Data Siswa</h4>

      <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Nama Siswa</label>
          <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($data['name']); ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">NIS</label>
          <input type="text" name="nis" class="form-control" value="<?= htmlspecialchars($data['nis']); ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">RFID UID</label>
          <input type="text" name="rfid_uid" class="form-control" value="<?= htmlspecialchars($data['rfid_uid']); ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Kelas</label>
          <select name="class" class="form-select" required>
            <option value="">-- Pilih Kelas --</option>
            <option value="7" <?= $data['class']=='7'?'selected':''; ?>>7</option>
            <option value="8" <?= $data['class']=='8'?'selected':''; ?>>8</option>
            <option value="9" <?= $data['class']=='9'?'selected':''; ?>>9</option>
          </select>
        </div>

        <div class="mb-3 text-center">
          <label class="form-label d-block">Foto Siswa</label>
          <img id="preview" class="preview" src="<?= $fotoPath; ?>" alt="Foto Siswa">
          <input type="file" name="photo" accept="image/*" class="form-control mt-2" onchange="previewImage(event)">
        </div>

        <button type="submit" class="btn btn-primary w-100">💾 Simpan Perubahan</button>
        <a href="detail_siswa.php?id=<?= $data['id']; ?>&kelas=<?= $data['class']; ?>" class="btn btn-secondary w-100 mt-2">⬅ Kembali</a>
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
