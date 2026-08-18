<?php
$host     = "localhost";
$user     = "root";
$password = ""; // sesuaikan jika database kamu menggunakan password
$db       = "crud";

$koneksi = mysqli_connect($host, $user, $password, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>