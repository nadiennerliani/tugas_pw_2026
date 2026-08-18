<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

include 'koneksi.php';

// Proses Tambah Data
if (isset($_POST['tambah'])) {
    $nisn  = $_POST['nisn'];
    $nama  = $_POST['nama'];
    $kelas = $_POST['kelas'];

    $query = "INSERT INTO `crud_sederhana` (nisn, nama, kelas)
              VALUES ('$nisn', '$nama', '$kelas')";

    mysqli_query($koneksi, $query);

    header("Location: index.php");
    exit();
}
?>
<?php
include 'koneksi.php';

// Proses Tambah Data
if (isset($_POST['tambah'])) {
    $nisn  = $_POST['nisn'];
    $nama  = $_POST['nama'];
    $kelas = $_POST['kelas'];

    $query = "INSERT INTO `crud_sederhana` (nisn, nama, kelas) VALUES ('$nisn', '$nama', '$kelas')";
    mysqli_query($koneksi, $query);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Sederhana</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        table, th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        form { margin-bottom: 20px; }
        input[type="text"] { padding: 5px; margin-right: 10px; }
        button { padding: 5px 10px; cursor: pointer; }
    </style>
</head>
<body>

    <h2>CRUD Sederhana</h2>

    <p>
        Selamat datang, <b><?= $_SESSION['username']; ?></b>
        | <a href="logout.php">Logout</a>
    </p>

    <hr>

    <h2>Tambah Data Siswa</h2>

    <form action="" method="POST">
        <input type="text" name="nisn" placeholder="NISN" required>
        <input type="text" name="nama" placeholder="Nama" required>
        <input type="text" name="kelas" placeholder="Kelas" required>
        <button type="submit" name="tambah">Tambah</button>
    </form>

    <hr>

    <h2>Daftar Siswa</h2>

    <!-- tabel CRUD kamu tetap di sini -->
    <table>
        <tr>
            <th>NISN</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Aksi</th>
        </tr>
        <?php
        $data = mysqli_query($koneksi, "SELECT * FROM `crud_sederhana`");
        while ($row = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
            <td><?= $row['nisn']; ?></td>
            <td><?= $row['nama']; ?></td>
            <td><?= $row['kelas']; ?></td>
            <td>
                <a href="edit.php?nisn=<?= $row['nisn']; ?>">Edit</a> | 
                <a href="hapus.php?nisn=<?= $row['nisn']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</body>
</html>