<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location: login.php");
}
include 'koneksi.php';

$nisn = $_GET['nisn'];
mysqli_query($koneksi, "DELETE FROM siswa WHERE nisn='$nisn'");
header("location: index.php");
?>