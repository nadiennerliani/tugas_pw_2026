<?php
$host ="localhost";
$user ="root";
$pw = "";
$db = "aplikasi_makeup";

$koneksi = mysqli_connect("localhost", "root", "", "aplikasi_makeup");
if (mysqli_connect_errno()) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
if (!session_id()) {
    session_start();
}
?>