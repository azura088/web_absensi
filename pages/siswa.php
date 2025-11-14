<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}
include('../config/db.php');

// Ambil kelas dan mode dari URL
$kelas = isset($_GET['kelas']) ? mysqli_real_escape_string($conn, $_GET['kelas']) : '';
$mode = isset($_GET['mode']) ? $_GET['mode'] : 'data';

if ($kelas == '' || !in_array($kelas, ['7', '8', '9'])) {
    header("Location: ../index.php");
    exit;
}

// Ambil data siswa dari tabel students
$stmt = $conn->prepare("SELECT * FROM students WHERE class=? ORDER BY name ASC");
$stmt->bind_param("s", $kelas);
$stmt->execute();
$result = $stmt->get_result();
$siswaList = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Siswa Kelas <?= htmlspecialchars($kelas); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; background-color: #f8f9fc; }
    .card { border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
    .table th { background-color: #2563eb; color: white; }
    img.foto-siswa { width: 60px; height: 60px; border-radius: 50%; object-fit: cover; border: 2px solid #ddd; }
    .btn-status { width: 45px; font-weight: 600; transition: 0.3s; border-radius: 8px !important; }
    .btn-check:checked + .btn-status.btn-outline-success { background-color: #22c55e; color: white; }
    .btn-check:checked + .btn-status.btn-outline-warning { background-color: #facc15; color: white; }
    .btn-check:checked + .btn-status.btn-outline-info { background-color: #3b82f6; color: white; }
    .btn-check:checked + .btn-status.btn-outline-danger { background-color: #ef4444; color: white; }
  </style>
</head>
<body>
  <?php include('../includes/navbar.php'); ?>

  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="fw-bold">👨‍🎓 Data Siswa Kelas <?= htmlspecialchars($kelas); ?></h3>
      <?php if ($mode == 'data'): ?>
        <a href="tambah_siswa.php?kelas=<?= htmlspecialchars($kelas); ?>" class="btn btn-primary">+ Tambah Siswa</a>
      <?php endif; ?>
    </div>

    <div class="card p-3">
      <?php if ($mode == 'absensi'): ?>
      <form action="proses_absensi.php" method="POST">
        <input type="hidden" name="kelas" value="<?= htmlspecialchars($kelas); ?>">

        <table class="table table-striped align-middle text-center">
          <thead>
            <tr>
              <th>No</th>
              <th>Foto</th>
              <th>Nama</th>
              <th>NIS</th>
              <th>RFID UID</th>
              <th>Absensi Hari Ini</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if (count($siswaList) == 0) {
                echo "<tr><td colspan='6' class='text-muted'>Belum ada siswa di kelas ini.</td></tr>";
            } else {
                $no = 1;
                foreach ($siswaList as $row):
                    $fotoPath = "../uploads/" . ($row['photo'] ?? 'default.png');
                    if (!file_exists($fotoPath) || $row['photo'] == '') {
                        $fotoPath = "../uploads/default.png";
                    }
            ?>
            <tr>
              <td><?= $no; ?></td>
              <td><img src="<?= $fotoPath; ?>" class="foto-siswa" alt="Foto <?= htmlspecialchars($row['name']); ?>"></td>
              <td><?= htmlspecialchars($row['name']); ?></td>
              <td><?= htmlspecialchars($row['nis']); ?></td>
              <td><?= htmlspecialchars($row['rfid_uid']); ?></td>
              <td>
                <div class="btn-group status-group" role="group">
                  <input type="radio" class="btn-check" name="absensi[<?= $row['id']; ?>]" id="m<?= $row['id']; ?>" value="M" required>
                  <label class="btn btn-status btn-outline-success" for="m<?= $row['id']; ?>">M</label>

                  <input type="radio" class="btn-check" name="absensi[<?= $row['id']; ?>]" id="s<?= $row['id']; ?>" value="S">
                  <label class="btn btn-status btn-outline-warning" for="s<?= $row['id']; ?>">S</label>

                  <input type="radio" class="btn-check" name="absensi[<?= $row['id']; ?>]" id="i<?= $row['id']; ?>" value="I">
                  <label class="btn btn-status btn-outline-info" for="i<?= $row['id']; ?>">I</label>

                  <input type="radio" class="btn-check" name="absensi[<?= $row['id']; ?>]" id="a<?= $row['id']; ?>" value="A">
                  <label class="btn btn-status btn-outline-danger" for="a<?= $row['id']; ?>">A</label>
                </div>
              </td>
            </tr>
            <?php $no++; endforeach; } ?>
          </tbody>
        </table>

        <div class="text-center mt-4">
          <button type="submit" class="btn btn-primary px-4 py-2 fw-bold shadow">
            💾 Simpan Absensi Hari Ini
          </button>
        </div>
      </form>
      <?php else: ?>
        <table class="table table-striped align-middle text-center">
          <thead>
            <tr>
              <th>No</th>
              <th>Foto</th>
              <th>Nama</th>
              <th>NIS</th>
              <th>RFID UID</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if (count($siswaList) == 0) {
                echo "<tr><td colspan='6' class='text-muted'>Belum ada siswa di kelas ini.</td></tr>";
            } else {
                $no = 1;
                foreach ($siswaList as $row):
                    $fotoPath = "../uploads/" . ($row['photo'] ?? 'default.png');
                    if (!file_exists($fotoPath) || $row['photo'] == '') {
                        $fotoPath = "../uploads/default.png";
                    }
            ?>
            <tr>
              <td><?= $no; ?></td>
              <td><img src="<?= $fotoPath; ?>" class="foto-siswa" alt="Foto <?= htmlspecialchars($row['name']); ?>"></td>
              <td><?= htmlspecialchars($row['name']); ?></td>
              <td><?= htmlspecialchars($row['nis']); ?></td>
              <td><?= htmlspecialchars($row['rfid_uid']); ?></td>
              <td>
                <a href='detail_siswa.php?id=<?= $row['id']; ?>&kelas=<?= $kelas; ?>' class='btn btn-info btn-sm'>Detail</a>
                <a href='edit_siswa.php?id=<?= $row['id']; ?>&kelas=<?= $kelas; ?>' class='btn btn-warning btn-sm'>Edit</a>
                <a href='hapus_siswa.php?id=<?= $row['id']; ?>&kelas=<?= $kelas; ?>' onclick='return confirm("Yakin ingin menghapus data ini?")' class='btn btn-danger btn-sm'>Hapus</a>
              </td>
            </tr>
            <?php $no++; endforeach; } ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>

    <a href="../index.php" class="btn btn-secondary mt-3">⬅ Kembali ke Dashboard</a>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
