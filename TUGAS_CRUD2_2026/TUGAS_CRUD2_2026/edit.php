<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

$nisn_asal = $_GET['nisn'];

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM `crud_sederhana` WHERE nisn='$nisn_asal'"
);

$data = mysqli_fetch_assoc($query);

// Proses Update Data
if (isset($_POST['update'])) {

    $nisn  = $_POST['nisn'];
    $nama  = $_POST['nama'];
    $kelas = $_POST['kelas'];

    $update_query = "UPDATE `crud_sederhana`
                     SET nisn='$nisn',
                         nama='$nama',
                         kelas='$kelas'
                     WHERE nisn='$nisn_asal'";

    mysqli_query($koneksi, $update_query);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Siswa</title>
</head>
<body>

    <h2>Edit Data Siswa</h2>
    <form action="" method="POST">
        <label>NISN:</label><br>
        <input type="text" name="nisn" value="<?= $data['nisn']; ?>" required><br><br>
        
        <label>Nama:</label><br>
        <input type="text" name="nama" value="<?= $data['nama']; ?>" required><br><br>
        
        <label>Kelas:</label><br>
        <input type="text" name="kelas" value="<?= $data['kelas']; ?>" required><br><br>
        
        <button type="submit" name="update">Simpan Perubahan</button>
        <a href="index.php">Batal</a>
    </form>

</body>
</html>