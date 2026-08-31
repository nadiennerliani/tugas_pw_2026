<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location: login.php");
}
include 'koneksi.php';

$nisn_lama = $_GET['nisn'];
$data = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nisn='$nisn_lama'");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
    $nisn_baru = $_POST['nisn'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];

    mysqli_query($koneksi, "UPDATE siswa SET nisn='$nisn_baru', nama='$nama', kelas='$kelas' WHERE nisn='$nisn_lama'");
    header("location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 500px;">
        <h2>Edit Data Siswa</h2>
        <form method="POST" action="">
            <label>NISN</label>
            <input type="text" name="nisn" value="<?php echo $d['nisn']; ?>" required>
            
            <label>Nama</label>
            <input type="text" name="nama" value="<?php echo $d['nama']; ?>" required>
            
            <label>Kelas</label>
            <input type="text" name="kelas" value="<?php echo $d['kelas']; ?>" required>
            
            <input type="submit" name="update" value="Update">
            <a href="index.php" class="btn-abu">Batal</a>
        </form>
    </div>
</body>
</html>