<?php
// ==============================
// KONFIGURASI DATABASE
// ==============================

// Ganti sesuai pengaturan server lokal kamu
$host = "localhost";     // biasanya: localhost
$user = "root";          // default di XAMPP: root
$pass = "";              // kosong (jika belum diatur password)
$db   = "rfid_attendance";  // nama database yang sudah kamu buat

// ==============================
// MEMBUAT KONEKSI
// ==============================
$conn = mysqli_connect($host, $user, $pass, $db);

// CEK KONEKSI
if (!$conn) {
    die("<h3 style='color:red;'>Koneksi ke database gagal: " . mysqli_connect_error() . "</h3>");
}

// Optional: tampilkan pesan saat berhasil (bisa dihapus di production)
# echo "<p style='color:green;'>Koneksi ke database berhasil!</p>";
?>
