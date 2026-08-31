<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location: login.php");
}
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Data Siswa</h2>
        <p>Halo, <?php echo $_SESSION['username']; ?>! <a href="logout.php" class="btn-abu">Logout</a></p>
        
        <a href="tambah.php">+ Tambah Data</a>
        
        <table>
            <tr>
                <th>NISN</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Aksi</th>
            </tr>
            <?php
            $data = mysqli_query($koneksi, "SELECT * FROM siswa");
            while ($d = mysqli_fetch_array($data)) {
                ?>
                <tr>
                    <td><?php echo $d['nisn']; ?></td>
                    <td><?php echo $d['nama']; ?></td>
                    <td><?php echo $d['kelas']; ?></td>
                    <td>
                        <a href="edit.php?nisn=<?php echo $d['nisn']; ?>">Edit</a>
                        <a href="hapus.php?nisn=<?php echo $d['nisn']; ?>" class="btn-merah" onclick="return confirm('Yakin mau hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php
            }
            ?>
        </table>
    </div>
</body>
</html>