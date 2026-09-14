<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

if(isset($_POST['tambah'])){
    $nama     = $_POST['nama_produk'];
    $kategori = $_POST['kategori'];
    $harga    = $_POST['harga'];
    $stok     = $_POST['stok'];

    mysqli_query($conn, "INSERT INTO produk (nama_produk, kategori, harga, stok) VALUES ('$nama', '$kategori', '$harga', '$stok')");
    header("Location: produk.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produk - Aplikasi Sembako</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { height: 100vh; background-color: #d63384; color: white; position: fixed; width: 250px; padding-top: 20px; display: flex; flex-direction: column; justify-content: space-between; }
        .sidebar-menu a { color: white; text-decoration: none; display: block; padding: 12px 20px; font-weight: 500; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background-color: #b02a63; }
        .main-content { margin-left: 250px; padding: 30px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-menu">
            <h4 class="text-center mb-4">🛒 Sembako Berkah</h4>
            <a href="index.php">📊 Dashboard</a>
            <a href="produk.php" class="active">📦 Data Produk</a>
            <a href="transaksi.php">🛒 Transaksi</a>
            <a href="laporan.php">📄 Laporan</a>
        </div>
        <div class="p-3"><a href="logout.php" class="btn btn-light w-100 text-danger fw-bold">🚪 Logout</a></div>
    </div>

    <div class="main-content">
        <h2>Kelola Data Produk Sembako</h2>
        <hr>
        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm p-3">
                    <h5>Tambah Produk</h5>
                    <form method="POST">
                        <div class="mb-3"><label>Nama Produk</label><input type="text" name="nama_produk" class="form-control" placeholder="Cth: Beras Pandan Wangi 5kg" required></div>
                        <div class="mb-3"><label>Kategori</label><input type="text" name="kategori" class="form-control" placeholder="Cth: Beras / Minyak Goreng / Telur" required></div>
                        <div class="mb-3"><label>Harga (Rp)</label><input type="number" name="harga" class="form-control" required></div>
                        <div class="mb-3"><label>Stok</label><input type="number" name="stok" class="form-control" required></div>
                        <button type="submit" name="tambah" class="btn btn-dark w-100">Simpan</button>
                    </form>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card shadow-sm p-3">
                    <h5>Daftar Produk</h5>
                    <table class="table table-striped mt-2">
                        <thead><tr><th>No</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th></tr></thead>
                        <tbody>
                            <?php $no=1; $q=mysqli_query($conn, "SELECT * FROM produk"); while($d=mysqli_fetch_assoc($q)){ ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $d['nama_produk']; ?></td>
                                <td><?= $d['kategori']; ?></td>
                                <td>Rp <?= number_format($d['harga'], 0, ',', '.'); ?></td>
                                <td><?= $d['stok']; ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>