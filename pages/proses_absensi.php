<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

include('../config/db.php'); // pastikan $conn terhubung ke database rfid_attendance

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request method.');
}

if (!isset($_POST['absensi']) || !is_array($_POST['absensi']) || count($_POST['absensi']) === 0) {
    $_SESSION['error'] = "Tidak ada data absensi dikirim.";
    header("Location: siswa.php?mode=absensi");
    exit;
}

// Set timezone & tanggal
date_default_timezone_set('Asia/Jakarta');
$tanggal = date('Y-m-d');

$errors = [];
$successCount = 0;

// Prepared statements
// 1) Cek apakah siswa valid
$stmtSiswa = $conn->prepare("SELECT class FROM students WHERE id = ?");
if (!$stmtSiswa) {
    die("Prepare siswa check failed: " . $conn->error);
}

// 2) Cek absensi hari ini
$stmtCheck = $conn->prepare("SELECT id FROM absensi WHERE siswa_id = ? AND tanggal = ?");
if (!$stmtCheck) {
    die("Prepare check failed: " . $conn->error);
}

// 3) Update absensi (hanya status)
$stmtUpdate = $conn->prepare("UPDATE absensi SET status = ? WHERE siswa_id = ? AND tanggal = ?");
if (!$stmtUpdate) {
    die("Prepare update failed: " . $conn->error);
}

// 4) Insert absensi
$stmtInsert = $conn->prepare("INSERT INTO absensi (siswa_id, kelas, tanggal, status, created_at) VALUES (?, ?, ?, ?, NOW())");
if (!$stmtInsert) {
    die("Prepare insert failed: " . $conn->error);
}

foreach ($_POST['absensi'] as $id_siswa => $status) {
    $id_siswa = intval($id_siswa);
    $status = trim($status);

    if ($id_siswa <= 0) {
        $errors[] = "ID siswa tidak valid: $id_siswa";
        continue;
    }

    // Ambil kelas siswa
    $stmtSiswa->bind_param("i", $id_siswa);
    if (!$stmtSiswa->execute()) {
        $errors[] = "Exec siswa check gagal untuk ID $id_siswa: " . $stmtSiswa->error;
        continue;
    }
    $resS = $stmtSiswa->get_result();
    if ($resS->num_rows === 0) {
        $errors[] = "Gagal: ID siswa $id_siswa tidak ditemukan.";
        continue;
    }
    $row = $resS->fetch_assoc();
    $kelas = $row['class'];

    // Cek apakah absensi hari ini sudah ada
    $stmtCheck->bind_param("is", $id_siswa, $tanggal);
    if (!$stmtCheck->execute()) {
        $errors[] = "Exec check gagal (ID $id_siswa): " . $stmtCheck->error;
        continue;
    }
    $res = $stmtCheck->get_result();

    if ($res->num_rows > 0) {
        // Update status
        $stmtUpdate->bind_param("sis", $status, $id_siswa, $tanggal);
        if (!$stmtUpdate->execute()) {
            $errors[] = "Gagal update untuk ID $id_siswa: " . $stmtUpdate->error;
            continue;
        } else {
            $successCount++;
        }
    } else {
        // Insert baru
        $stmtInsert->bind_param("isss", $id_siswa, $kelas, $tanggal, $status);
        if (!$stmtInsert->execute()) {
            $errors[] = "Gagal insert untuk ID $id_siswa: " . $stmtInsert->error;
            continue;
        } else {
            $successCount++;
        }
    }
}

// Tutup statement
$stmtSiswa->close();
$stmtCheck->close();
$stmtUpdate->close();
$stmtInsert->close();

// Simpan pesan di session
if (count($errors) > 0) {
    $_SESSION['error'] = implode("<br>", $errors);
}
$_SESSION['success'] = "$successCount data absensi berhasil diproses.";

header("Location: siswa.php?mode=absensi");
exit;
?>
