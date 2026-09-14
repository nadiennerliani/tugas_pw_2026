<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

$query = "SELECT t.*, p.nama_produk FROM transaksi t JOIN produk p ON t.id_produk = p.id ORDER BY t.tanggal DESC";
$result = mysqli_query($conn, $query);
$total_pendapatan = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - Aplikasi Sembako</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { height: 100vh; background-color: #d63384; color: white; position: fixed; width: 250px; padding-top: 20px; display: flex; flex-direction: column; justify-content: space-between; }
        .sidebar-menu a { color: white; text-decoration: none; display: block; padding: 12px 20px; font-weight: 500; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background-color: #b02a63; }
        .main-content { margin-left: 250px; padding: 30px; }
        @media print {
            .sidebar, .btn-print { display: none; }
            .main-content { margin-left: 0; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-menu">
            <h4 class="text-center mb-4">🛒 Sembako Berkah</h4>
            <a href="index.php">📊 Dashboard</a>
            <a href="produk.php">📦 Data Produk</a>
            <a href="transaksi.php">🛒 Transaksi</a>
            <a href="laporan.php" class="active">📄 Laporan</a>
        </div>
        <div class="p-3"><a href="logout.php" class="btn btn-light w-100 text-danger fw-bold">🚪 Logout</a></div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Laporan Rekapitulasi Penjualan</h2>
            <button onclick="window.print()" class="btn btn-secondary btn-print">🖨️ Cetak Laporan</button>
        </div>
        <hr>

        <div class="card shadow-sm p-4">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Pembeli</th>
                        <th>Produk Sembako</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($result)){ 
                        $total_pendapatan += $row['total_harga'];
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['tanggal']; ?></td>
                        <td><?= $row['nama_pembeli']; ?></td>
                        <td><?= $row['nama_produk']; ?></td>
                        <td><?= $row['jumlah']; ?></td>
                        <td>Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr class="fw-bold table-secondary">
                        <td colspan="5" class="text-end">Total Pendapatan Keseluruhan:</td>
                        <td>Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</body>
</html>