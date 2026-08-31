<?php
include 'koneksi.php';
// Validasi Hak Akses: Hanya Admin yang boleh menambah produk
if(!isset($_SESSION['role']) || $_SESSION['role'] != "Admin"){ 
    echo "<script>alert('Akses Ditolak! Hanya Admin yang dapat menambah produk.'); window.location='dashboard.php';</script>";
    exit;
}

// Proses saat tombol simpan ditekan
if(isset($_POST['simpan_produk'])){
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $kategori    = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $harga       = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $stok        = mysqli_real_escape_string($koneksi, $_POST['stok']);
    
    // Simpan ke database
    $query = mysqli_query($koneksi, "INSERT INTO produk (nama_produk, kategori, harga, stok) VALUES ('$nama_produk', '$kategori', '$harga', '$stok')");
    
    if($query){
        echo "<script>alert('Produk makeup baru berhasil ditambahkan!'); window.location='produk.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan produk.');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk Makeup - Toko Makeup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
        body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; color: #4a4a4a; }
        .card, form { background-color: #ffffff; border-radius: 12px; border: none; box-shadow: 0 4px 20px rgba(181, 101, 118, 0.08); }
        h2 { color: #b56576; font-weight: 600; }
        .btn-pink { background-color: #b56576; color: white; border-radius: 8px; border: none; }
        .btn-pink:hover { background-color: #9c5565; color: white; }
        .btn-secondary { background-color: #8d99ae; border: none; border-radius: 8px; }
        .form-control, .form-select { border: 1px solid #d1d5db; border-radius: 8px; padding: 10px; }
        .form-control:focus, .form-select:focus { border-color: #b56576; box-shadow: 0 0 0 0.25rem rgba(181, 101, 118, 0.2); }
    </style>
</head>
<body class="container py-5" style="max-width: 700px;">
    <a href="produk.php" class="btn btn-secondary mb-3">&larr; Kembali ke Daftar Produk</a>
    
    <div class="card p-4">
        <h2 class="mb-4">✨ Tambah Produk Makeup Baru</h2>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Produk Makeup</label>
                <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Lipstick Matte Velvet, Cushion Glow, dll." required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Bibir">Bibir (Lipstick, Lip Tint, Lip Gloss)</option>
                    <option value="Wajah">Wajah (Foundation, Cushion, Powder, Blush)</option>
                    <option value="Mata">Mata (Eyeshadow, Mascara, Eyeliner)</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" placeholder="Contoh: 85000" min="0" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok Awal</label>
                    <input type="number" name="stok" class="form-control" placeholder="Contoh: 50" min="0" required>
                </div>
            </div>
            
            <button type="submit" name="simpan_produk" class="btn btn-pink w-100 py-2 mt-3">Simpan Produk Makeup</button>
        </form>
    </div>
</body>
</html>