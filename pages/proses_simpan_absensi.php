<?php
session_start();
include('../config/db.php'); // pastikan file koneksi menggunakan $conn

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    date_default_timezone_set('Asia/Jakarta'); // biar jam sesuai lokal

    $tanggal = date('Y-m-d');
    $jam = date('H:i:s');

    foreach ($_POST['absensi'] as $id_siswa => $status) {
        // Cek apakah siswa sudah absen hari ini
        $cek = mysqli_query($conn, "SELECT * FROM absensi WHERE id_siswa='$id_siswa' AND tanggal='$tanggal'");

        if (mysqli_num_rows($cek) > 0) {
            // Update data jika sudah ada
            mysqli_query($conn, "UPDATE absensi SET status='$status', jam='$jam' 
                                 WHERE id_siswa='$id_siswa' AND tanggal='$tanggal'");
        } else {
            // Simpan data baru
            mysqli_query($conn, "INSERT INTO absensi (id_siswa, tanggal, jam, status) 
                                 VALUES ('$id_siswa', '$tanggal', '$jam', '$status')");
        }
    }

    echo "<script>
        alert('✅ Data absensi berhasil disimpan!');
        window.location='siswa.php?mode=absensi';
    </script>";
}
?>
