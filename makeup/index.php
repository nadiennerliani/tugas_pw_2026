<?php
include 'koneksi.php';
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

// Statistik (Menggunakan ?? 0 untuk mencegah error jika tabel kosong)
$total_produk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM produk"))['total'] ?? 0;
$total_transaksi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi"))['total'] ?? 0;
$pendapatan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_harga) as total FROM transaksi"))['total'] ?? 0;

// Data untuk Diagram Chart.js
$query_chart = mysqli_query($conn, "SELECT p.nama_produk, SUM(t.jumlah) as terjual FROM transaksi t JOIN produk p ON t.id_produk = p.id GROUP BY p.id");
$label_produk = [];
$data_terjual = [];
while($row = mysqli_fetch_assoc($query_chart)){
    $label_produk[] = $row['nama_produk'];
    $data_terjual[] = $row['terjual'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Aplikasi Penjualan Makeup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { height: 100vh; background-color: #d63384; color: white; position: fixed; width: 250px; padding-top: 20px; display: flex; flex-direction: column; justify-content: space-between; }
        .sidebar-menu a { color: white; text-decoration: none; display: block; padding: 12px 20px; font-weight: 500; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background-color: #b02a63; }
        .main-content { margin-left: 250px; padding: 30px; }
        .card-stat { border-left: 5px solid #d63384; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-menu">
            <h4 class="text-center mb-4">💄 GlowUp Store</h4>
            <a href="index.php" class="active">📊 Dashboard</a>
            <a href="produk.php">📦 Data Produk</a>
            <a href="transaksi.php">🛒 Transaksi</a>
            <a href="laporan.php">📄 Laporan</a>
        </div>
        <div class="p-3">
            <a href="logout.php" class="btn btn-light w-100 text-danger fw-bold">🚪 Logout</a>
        </div>
    </div>

    <div class="main-content">
        <h2>Dashboard Penjualan Makeup</h2>
        <p class="text-muted">Halo, <b><?= htmlspecialchars($_SESSION['username']); ?></b></p>
        <hr>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card card-stat shadow-sm p-3">
                    <h5>Total Produk</h5>
                    <h3><?= $total_produk; ?> Jenis</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stat shadow-sm p-3">
                    <h5>Total Transaksi</h5>
                    <h3><?= $total_transaksi; ?> Resi</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stat shadow-sm p-3">
                    <h5>Pendapatan</h5>
                    <h3>Rp <?= number_format($pendapatan, 0, ',', '.'); ?></h3>
                </div>
            </div>
        </div>

        <div class="card shadow-sm p-4">
            <h5 class="mb-3">Grafik Produk Makeup Terjual</h5>
            <div style="width: 100%; max-width: 700px; margin: auto;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($label_produk); ?>,
                datasets: [{
                    label: 'Jumlah Terjual',
                    data: <?= json_encode($data_terjual); ?>,
                    backgroundColor: 'rgba(214, 51, 132, 0.6)',
                    borderColor: 'rgba(214, 51, 132, 1)',
                    borderWidth: 1
                }]
            },
            options: { scales: { y: { beginAtZero: true } } }
        });
    </script>
</body>
</html>