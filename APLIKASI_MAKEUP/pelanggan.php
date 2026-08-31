<?php
include 'koneksi.php';
if(!isset($_SESSION['role']) || $_SESSION['role'] != "Admin"){ 
    echo "<script>alert('Akses khusus Admin!'); window.location='dashboard.php';</script>"; 
    exit; 
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Pelanggan - Toko Makeup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
        body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; color: #4a4a4a; }
        .card { border-radius: 12px; border: none; box-shadow: 0 4px 20px rgba(181, 101, 118, 0.08); }
        h2 { color: #b56576; font-weight: 600; }
        .btn-pink { background-color: #b56576; color: white; border-radius: 8px; }
        .btn-pink:hover { background-color: #9c5565; color: white; }
        .btn-secondary { background-color: #8d99ae; border-radius: 8px; border: none; }
        .table-custom th { background-color: #8d99ae !important; color: white; }
    </style>
</head>
<body class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="dashboard.php" class="btn btn-secondary mb-2">&larr; Kembali ke Dashboard</a>
            <h2>Kelola Data Pelanggan</h2>
        </div>
        <a href="tambah_pelanggan.php" class="btn btn-pink px-4 py-2">+ Tambah Pelanggan Baru</a>
    </div>

    <div class="card p-4 bg-white">
        <table class="table table-hover align-middle">
            <thead class="table-custom">
                <tr>
                    <th>ID</th>
                    <th>Nama Pelanggan</th>
                    <th>No HP / WhatsApp</th>
                    <th>Alamat</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $data = mysqli_query($koneksi, "SELECT * FROM pelanggan"); 
                if(mysqli_num_rows($data) > 0){
                    while($d = mysqli_fetch_assoc($data)){ 
                ?>
                <tr>
                    <td><?= $d['id_pelanggan']; ?></td>
                    <td><b><?= $d['nama_pelanggan']; ?></b></td>
                    <td><?= $d['no_hp']; ?></td>
                    <td><?= $d['alamat']; ?></td>
                </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='4' class='text-center py-3 text-muted'>Belum ada data pelanggan.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>