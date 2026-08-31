<?php
include 'koneksi.php';
if(!isset($_SESSION['role'])){ header("location:login.php"); exit; }

if(isset($_POST['proses'])){
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_produk = $_POST['id_produk'];
    $jumlah = $_POST['jumlah'];
    $status = $_POST['status'];
    $id_user = $_SESSION['id_user'];
    $invoice = "INV-" . date('ymdHis');

    $q_prod = mysqli_query($koneksi, "SELECT harga, stok FROM produk WHERE id_produk='$id_produk'");
    $d_prod = mysqli_fetch_assoc($q_prod);

    if($d_prod['stok'] >= $jumlah){
        $subtotal = $d_prod['harga'] * $jumlah;

        // Simpan transaksi utama
        mysqli_query($koneksi, "INSERT INTO transaksi (no_invoice, id_user, id_pelanggan, total_belanja, status) 
                                VALUES ('$invoice', '$id_user', '$id_pelanggan', '$subtotal', '$status')");
        $id_transaksi = mysqli_insert_id($koneksi);

        // Simpan detail transaksi
        mysqli_query($koneksi, "INSERT INTO detail_transaksi (id_transaksi, id_produk, jumlah, subtotal) 
                                VALUES ('$id_transaksi', '$id_produk', '$jumlah', '$subtotal')");

        // Kurangi stok produk secara otomatis
        $sisa_stok = $d_prod['stok'] - $jumlah;
        mysqli_query($koneksi, "UPDATE produk SET stok='$sisa_stok' WHERE id_produk='$id_produk'");

        echo "<script>alert('Transaksi Berhasil Disimpan! Total: Rp " . number_format($subtotal, 0, ',', '.') . "'); window.location='transaksi.php';</script>";
    } else {
        echo "<script>alert('Gagal! Stok produk tidak mencukupi.');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Transaksi Penjualan - Toko Makeup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
        body { background-color: #f8f9fa; font-family: 'Poppins', sans-serif; color: #4a4a4a; }
        .card, form { border-radius: 12px; border: none; box-shadow: 0 4px 20px rgba(181, 101, 118, 0.08); }
        h2 { color: #b56576; font-weight: 600; }
        .btn-pink { background-color: #b56576; color: white; border-radius: 8px; }
        .btn-pink:hover { background-color: #9c5565; color: white; }
        .btn-secondary { background-color: #8d99ae; border-radius: 8px; border: none; }
        .form-control, .form-select { border: 1px solid #d1d5db; border-radius: 8px; padding: 10px; }
        .form-control:focus, .form-select:focus { border-color: #b56576; box-shadow: 0 0 0 0.25rem rgba(181, 101, 118, 0.2); }
    </style>
</head>
<body class="container py-5">
    <a href="dashboard.php" class="btn btn-secondary mb-3">&larr; Kembali ke Dashboard</a>
    <h2>Form Transaksi Penjualan Makeup</h2>

    <form method="POST" class="p-4 bg-white my-4 row g-3">
        <div class="col-md-4">
            <label class="form-label">Pilih Pelanggan</label>
            <select name="id_pelanggan" class="form-select" required>
                <option value="">-- Pilih Pelanggan --</option>
                <?php 
                $pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
                while($p = mysqli_fetch_assoc($pelanggan)){
                    echo "<option value='{$p['id_pelanggan']}'>{$p['nama_pelanggan']} ({$p['no_hp']})</option>";
                }
                ?>
            </select>
        </div>
        
        <div class="col-md-4">
            <label class="form-label">Nama Produk & Harga</label>
            <select name="id_produk" class="form-select" required>
                <option value="">-- Pilih Produk & Harga --</option>
                <?php 
                $produk = mysqli_query($koneksi, "SELECT * FROM produk WHERE stok > 0");
                while($pr = mysqli_fetch_assoc($produk)){

                    echo "<option value='{$pr['id_produk']}'>{$pr['nama_produk']} - Rp " . number_format($pr['harga'],0,',','.') . " (Stok: {$pr['stok']})</option>";
                }
                ?>
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Jumlah Beli</label>
            <input type="number" name="jumlah" class="form-control" min="1" placeholder="Qty" required>
        </div>

        <div class="col-md-2">
            <label class="form-label">Penyelesaian</label>
            <select name="status" class="form-select">
                <option value="Lunas">Lunas</option>
                <option value="Belum Lunas">Belum Lunas</option>
            </select>
        </div>

        <div class="col-12 mt-4">
            <button type="submit" name="proses" class="btn btn-pink w-100 py-2">Proses Transaksi & Kurangi Stok Otomatis</button>
        </div>
    </form>
</body>
</html>