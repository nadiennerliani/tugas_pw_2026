<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CRUD Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
}

.card{
    border:none;
    border-radius:15px;
}

.table th{
    background:#0d6efd;
    color:white;
    text-align:center;
}

.table td{
    vertical-align:middle;
}

h2{
    font-weight:bold;
}
</style>

</head>

<body>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<div class="d-flex justify-content-between align-items-center">

<h3>📚 Data Mahasiswa</h3>

<a href="tambah.php" class="btn btn-light">
+ Tambah Data
</a>

</div>

</div>

<div class="card-body">

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>No</th>
<th>NIM</th>
<th>Nama</th>
<th>Jurusan</th>
<th width="180">Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

$data=mysqli_query($conn,"SELECT * FROM mahasiswa");

while($d=mysqli_fetch_array($data)){
?>

<tr>

<td align="center"><?= $no++; ?></td>

<td><?= $d['nim']; ?></td>

<td><?= $d['nama']; ?></td>

<td><?= $d['jurusan']; ?></td>

<td align="center">

<a href="edit.php?id=<?= $d['id']; ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a href="hapus.php?id=<?= $d['id']; ?>" onclick="return confirm('Yakin ingin menghapus data?')" class="btn btn-danger btn-sm">
Hapus
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>