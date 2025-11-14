<?php
include('../config/db.php');
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM siswa WHERE id='$id'");
header("Location: siswa.php");
exit;
?>
