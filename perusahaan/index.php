<?php
include "../config/koneksi.php";

$data = mysqli_query($conn, "SELECT * FROM perusahaan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Perusahaan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="header">
        SISTEM FAKTUR PENJUALAN
    </div>
    <div class="navigation">
        <ul>
            <li><a href="../index.php">Dashboard</a></li>
            <li><a href="index.php">Perusahaan</a></li>
            <li><a href="../customer/index.php">Customer</a></li>
            <li><a href="../produk/index.php">Produk</a></li>
            <li><a href="../faktur/index.php">Penjualan</a></li>
        </ul>
    </div>

    <div class="container">
        <div class="sidebar">
            <ul>
                <li><a href="../index.php">Dashboard</a></li>
                <li><a href="index.php">Perusahaan</a></li>
                <li><a href="../customer/index.php">Customer</a></li>
                <li><a href="../produk/index.php">Produk</a></li>
                <li><a href="../faktur/index.php">Penjualan</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>

<div class="content">
    <div class="card">
<h2>Data Perusahaan</h2>
<hr><br>

<a href="tambah.php" class="btn">+ Tambah Data</a>

<br><br>

<table>

<tr>
<th>ID</th>
<th>Nama Perusahaan</th>
<th>Alamat</th>
<th>No Telepon</th>
<th>Fax</th>
<th>Aksi</th>
</tr>

<?php while($row=mysqli_fetch_assoc($data)){ ?>

<tr>

<td><?= $row['id_perusahaan']; ?></td>

<td><?= $row['nama_perusahaan']; ?></td>

<td><?= $row['alamat']; ?></td>

<td><?= $row['no_telp']; ?></td>

<td><?= $row['fax']; ?></td>

<td>

<a href="edit.php?id=<?= $row['id_perusahaan']; ?>">Edit</a>

|

<a href="hapus.php?id=<?= $row['id_perusahaan']; ?>"
onclick="return confirm('Hapus data?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

<div class="footer">

Copyright © 2026

</div>

</body>
</html>