<?php
include 'koneksi.php';
if(!isset($_SESSION['role'])){ header("location:login.php"); exit; }

$total_produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM produk"))['total'];
$total_pelanggan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pelanggan"))['total'];
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_belanja) as total FROM transaksi WHERE status='Lunas'"))['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Toko Makeup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
        body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; color: #4a4a4a; }
        .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 20px rgba(181, 101, 118, 0.08); }
        h2, h4 { color: #b56576; font-weight: 600; }
        .btn-pink { background-color: #b56576; color: white; border-radius: 8px; }
        .btn-pink:hover { background-color: #9c5565; color: white; }
        .btn-gray { background-color: #8d99ae; color: white; border-radius: 8px; }
        .btn-gray:hover { background-color: #727e93; color: white; }
    </style>
</head>
<body class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Dashboard Toko Makeup</h2>
            <p class="text-muted mb-0">Selamat datang kembali, <b><?= $_SESSION['username']; ?></b> (<?= $_SESSION['role']; ?>)</p>
        </div>
        <a href="logout.php" class="btn btn-gray">Logout</a>
    </div>

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card card-custom p-4 bg-white border-start border-4 border-pink">
                <h6 class="text-muted">Total Produk Makeup</h6>
                <h3><?= $total_produk; ?> Item</h3>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card card-custom p-4 bg-white border-start border-4 border-secondary">
                <h6 class="text-muted">Total Pelanggan</h6>
                <h3><?= $total_pelanggan; ?> Orang</h3>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card card-custom p-4 bg-white border-start border-4 border-success">
                <h6 class="text-muted">Pendapatan (Lunas)</h6>
                <h3>Rp <?= number_format($total_pendapatan ?? 0, 0, ',', '.'); ?></h3>
            </div>
        </div>
    </div>

    <div class="card card-custom p-4">
        <h4 class="mb-3">Menu Navigasi Sistem</h4>
        <div class="d-flex flex-wrap gap-2">
            <?php if($_SESSION['role'] == 'Admin'){ ?>
                <a href="produk.php" class="btn btn-pink">Kelola Produk (CRUD Utama)</a>
                <a href="pelanggan.php" class="btn btn-gray">Kelola Pelanggan (CRUD Pendukung)</a>
            <?php } ?>
            <a href="transaksi.php" class="btn btn-pink">Form Transaksi Penjualan</a>
            <button onclick="window.print()" class="btn btn-outline-secondary">Cetak Laporan / PDF</button>
        </div>
    </div>
</body>
</html>