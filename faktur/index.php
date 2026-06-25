<?php
session_start();
include "../config/koneksi.php";

$query = mysqli_query($conn,"
SELECT
faktur.no_faktur,
faktur.tgl_faktur,
faktur.metode_bayar,
faktur.ppn,
faktur.dp,
faktur.grand_total,
faktur.user,
customer.nama_customer,
perusahaan.nama_perusahaan

FROM faktur

INNER JOIN customer
ON faktur.id_customer=customer.id_customer

INNER JOIN perusahaan
ON faktur.id_perusahaan=perusahaan.id_perusahaan

ORDER BY faktur.no_faktur DESC
");

if(!$query){
    die("Query Error : ".mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Data Penjualan</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="header">

SISTEM FAKTUR APOTEK

</div>

<div class="navigation">

<ul>

<li><a href="../index.php">Dashboard</a></li>

<li><a href="../perusahaan/index.php">Perusahaan</a></li>

<li><a href="../customer/index.php">Customer</a></li>

<li><a href="../produk/index.php">Produk</a></li>

<li><a href="index.php">Penjualan</a></li>

</ul>

</div>

<div class="container">

<div class="sidebar">

<ul>

<li><a href="../index.php">Dashboard</a></li>

<li><a href="../perusahaan/index.php">Perusahaan</a></li>

<li><a href="../customer/index.php">Customer</a></li>

<li><a href="../produk/index.php">Produk</a></li>

<li><a href="index.php">Penjualan</a></li>

<li><a href="../logout.php">Logout</a></li>

</ul>

</div>

<div class="content">

<div class="card">

<h2>Data Penjualan</h2>

<hr><br>
<a href="tambah.php" class="btn">
    + Tambah Penjualan
</a>
<br><br>

<table>

<tr>

<th>No Faktur</th>

<th>Tanggal</th>

<th>Customer</th>

<th>Perusahaan</th>

<th>Metode</th>

<th>PPN</th>

<th>DP</th>

<th>Grand Total</th>

<th>User</th>

<th>Aksi</th>

</tr>

<?php

if(mysqli_num_rows($query)>0){

while($row=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $row['no_faktur']; ?></td>

<td><?= date('d-m-Y',strtotime($row['tgl_faktur'])); ?></td>

<td><?= $row['nama_customer']; ?></td>

<td><?= $row['nama_perusahaan']; ?></td>

<td><?= $row['metode_bayar']; ?></td>

<td>Rp <?= number_format($row['ppn'],0,',','.'); ?></td>

<td>Rp <?= number_format($row['dp'],0,',','.'); ?></td>

<td>Rp <?= number_format($row['grand_total'],0,',','.'); ?></td>

<td><?= $row['user']; ?></td>

<td>

<a class="btn-edit"
href="edit.php?no=<?= $row['no_faktur']; ?>">

Edit

</a>

<a class="btn-hapus"
href="hapus.php?no=<?= $row['no_faktur']; ?>"
onclick="return confirm('Yakin ingin menghapus data?')">

Hapus

</a>

<a class="btn"
href="cetak.php?no=<?= $row['no_faktur']; ?>">

Cetak

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="10" align="center">

Belum ada data penjualan.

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