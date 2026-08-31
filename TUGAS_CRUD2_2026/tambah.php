<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location: login.php");
}
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nisn = $_POST['nisn'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];

    mysqli_query($koneksi, "INSERT INTO siswa VALUES('$nisn', '$nama', '$kelas')");
    header("location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 500px;">
        <h2>Tambah Data Siswa</h2>
        <form method="POST" action="">
            <label>NISN</label>
            <input type="text" name="nisn" required>
            
            <label>Nama</label>
            <input type="text" name="nama" required>
            
            <label>Kelas</label>
            <input type="text" name="kelas" required>
            
            <input type="submit" name="simpan" value="Simpan">
            <a href="index.php" class="btn-abu">Batal</a>
        </form>
    </div>
</body>
</html>