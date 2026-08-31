<?php
include 'koneksi.php';
if(!isset($_SESSION['role']) || $_SESSION['role'] != "Admin"){ 
    echo "<script>alert('Akses khusus Admin!'); window.location='dashboard.php';</script>"; 
    exit; 
}

if(isset($_POST['simpan_pelanggan'])){
    $nama_pelanggan = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $no_hp          = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat         = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    
    $query = mysqli_query($koneksi, "INSERT INTO pelanggan (nama_pelanggan, no_hp, alamat) VALUES ('$nama_pelanggan', '$no_hp', '$alamat')");
    
    if($query){
        echo "<script>alert('Data pelanggan berhasil ditambahkan!'); window.location='pelanggan.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan pelanggan.');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pelanggan - Toko Makeup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
        body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; color: #4a4a4a; }
        .card, form { background-color: #ffffff; border-radius: 12px; border: none; box-shadow: 0 4px 20px rgba(181, 101, 118, 0.08); }
        h2 { color: #b56576; font-weight: 600; }
        .btn-pink { background-color: #b56576; color: white; border-radius: 8px; border: none; }
        .btn-pink:hover { background-color: #9c5565; color: white; }
        .btn-secondary { background-color: #8d99ae; border: none; border-radius: 8px; }
        .form-control { border: 1px solid #d1d5db; border-radius: 8px; padding: 10px; }
        .form-control:focus { border-color: #b56576; box-shadow: 0 0 0 0.25rem rgba(181, 101, 118, 0.2); }
    </style>
</head>
<body class="container py-5" style="max-width: 700px;">
    <a href="pelanggan.php" class="btn btn-secondary mb-3">&larr; Kembali ke Daftar Pelanggan</a>
    
    <div class="card p-4">
        <h2 class="mb-4">✨ Tambah Data Pelanggan Baru</h2>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Lengkap Pelanggan</label>
                <input type="text" name="nama_pelanggan" class="form-control" placeholder="Contoh: Siska Melati" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Nomor WhatsApp / HP</label>
                <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 081234567890" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap pelanggan..." required></textarea>
            </div>
            
            <button type="submit" name="simpan_pelanggan" class="btn btn-pink w-100 py-2 mt-3">Simpan Data Pelanggan</button>
        </form>
    </div>
</body>
</html>