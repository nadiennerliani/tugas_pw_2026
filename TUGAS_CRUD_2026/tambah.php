<?php
include "koneksi.php";

if(isset($_POST['simpan'])){

$nim=$_POST['nim'];
$nama=$_POST['nama'];
$jurusan=$_POST['jurusan'];

mysqli_query($conn,"INSERT INTO mahasiswa(nim,nama,jurusan)
VALUES('$nim','$nama','$jurusan')");

header("Location:index.php");

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Tambah Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#eef2f7;
}

.card{
border:none;
border-radius:15px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header bg-success text-white">

<h3>Tambah Mahasiswa</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>NIM</label>

<input type="text" name="nim" class="form-control" required>

</div>

<div class="mb-3">

<label>Nama</label>

<input type="text" name="nama" class="form-control" required>

</div>

<div class="mb-3">

<label>Jurusan</label>

<input type="text" name="jurusan" class="form-control" required>

</div>

<button class="btn btn-success" name="simpan">

Simpan

</button>

<a href="index.php" class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>