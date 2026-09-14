<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

if(isset($_POST['transaksi'])){
    $nama_pembeli = $_POST['nama_pembeli'];
    $id_produk    = $_POST['id_produk'];
    $jumlah       = $_POST['jumlah'];

    $produk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM produk WHERE id = '$id_produk'"));
    
    if($produk['stok'] >= $jumlah){
        $total_harga = $produk['harga'] * $jumlah;
        mysqli_query($conn, "INSERT INTO transaksi (nama_pembeli, id_produk, jumlah, total_harga) VALUES ('$nama_pembeli', '$id_produk', '$jumlah', '$total_harga')");
        mysqli_query($conn, "UPDATE produk SET stok = stok - $jumlah WHERE id = '$id_produk'");
        echo "<script>alert('Transaksi Berhasil!'); window.location='transaksi.php';</script>";
        exit;
    } else {
        echo "<script>alert('Stok produk tidak mencukupi!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi - Aplikasi Sembako</title>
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
            <a href="produk.php">📦 Data Produk</a>
            <a href="transaksi.php" class="active">🛒 Transaksi</a>
            <a href="laporan.php">📄 Laporan</a>
        </div>
        <div class="p-3"><a href="logout.php" class="btn btn-light w-100 text-danger fw-bold">🚪 Logout</a></div>
    </div>

    <div class="main-content">
        <h2>Form Transaksi Penjualan</h2>
        <hr>
        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm p-3">
                    <h5>Kasir</h5>
                    <form method="POST">
                        <div class="mb-3"><label>Nama Pembeli</label><input type="text" name="nama_pembeli" class="form-control" required></div>
                        <div class="mb-3">
                            <label>Pilih Produk</label>
                            <select name="id_produk" class="form-control" required>
                                <option value="">-- Pilih --</option>
                                <?php $p = mysqli_query($conn, "SELECT * FROM produk WHERE stok > 0"); while($row=mysqli_fetch_assoc($p)){ ?>
                                    <option value="<?= $row['id']; ?>"><?= $row['nama_produk']; ?> (Stok: <?= $row['stok']; ?>)</option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="mb-3"><label>Jumlah</label><input type="number" name="jumlah" class="form-control" min="1" required></div>
                        <button type="submit" name="transaksi" class="btn btn-dark w-100">Proses</button>
                    </form>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card shadow-sm p-3">
                    <h5>Riwayat Transaksi Terakhir</h5>
                    <table class="table table-striped mt-2 text-small">
                        <thead><tr><th>No</th><th>Tanggal</th><th>Pembeli</th><th>Produk</th><th>Jumlah</th><th>Total</th></tr></thead>
                        <tbody>
                            <?php $no=1; $q=mysqli_query($conn, "SELECT t.*, p.nama_produk FROM transaksi t JOIN produk p ON t.id_produk = p.id ORDER BY t.id DESC"); while($d=mysqli_fetch_assoc($q)){ ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $d['tanggal']; ?></td>
                                <td><?= $d['nama_pembeli']; ?></td>
                                <td><?= $d['nama_produk']; ?></td>
                                <td><?= $d['jumlah']; ?></td>
                                <td>Rp <?= number_format($d['total_harga'], 0, ',', '.'); ?></td>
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