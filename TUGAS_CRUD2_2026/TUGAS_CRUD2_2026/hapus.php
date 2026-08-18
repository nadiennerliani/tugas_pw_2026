<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

if (isset($_GET['nisn'])) {
    $nisn = $_GET['nisn'];

    mysqli_query(
        $koneksi,
        "DELETE FROM `crud_sederhana` WHERE nisn='$nisn'"
    );
}

header("Location: index.php");
exit();
?>