<?php

include "koneksi.php";

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM mahasiswa WHERE id='$id'");

$d=mysqli_fetch_array($data);

if(isset($_POST['update'])){

$nim=$_POST['nim'];
$nama=$_POST['nama'];
$jurusan=$_POST['jurusan'];

mysqli_query($conn,"UPDATE mahasiswa SET
nim='$nim',
nama='$nama',
jurusan='$jurusan'
WHERE id='$id'");

header("Location:index.php");

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Edit Mahasiswa</title>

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

<div class="card-header bg-warning">

<h3>Edit Mahasiswa</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>NIM</label>

<input type="text" name="nim" class="form-control" value="<?= $d['nim']; ?>">

</div>

<div class="mb-3">

<label>Nama</label>

<input type="text" name="nama" class="form-control" value="<?= $d['nama']; ?>">

</div>

<div class="mb-3">

<label>Jurusan</label>

<input type="text" name="jurusan" class="form-control" value="<?= $d['jurusan']; ?>">

</div>

<button class="btn btn-warning" name="update">

Update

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