<?php
include "../config/koneksi.php";

if(!isset($_GET['no'])){
    die("No Faktur tidak ditemukan");
}

$no = $_GET['no'];

$faktur = mysqli_query($conn,"
SELECT
    faktur.*,
    customer.nama_customer,
    customer.alamat,
    perusahaan.nama_perusahaan
FROM faktur
LEFT JOIN customer
ON faktur.id_customer=customer.id_customer
LEFT JOIN perusahaan
ON faktur.id_perusahaan=perusahaan.id_perusahaan
WHERE no_faktur='$no'
");

$data = mysqli_fetch_assoc($faktur);

$detail = mysqli_query($conn,"
SELECT
    detail_faktur.*,
    produk.nama_produk
FROM detail_faktur
JOIN produk
ON detail_faktur.id_produk=produk.id_produk
WHERE no_faktur='$no'
");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Cetak Faktur</title>

<style>

body{

font-family:Arial;

margin:30px;

}

table{

width:100%;

border-collapse:collapse;

}

table,tr,th,td{

border:1px solid black;

padding:8px;

}

.header{

text-align:center;

margin-bottom:20px;

}

.info{

margin-bottom:20px;

}

.right{

text-align:right;

}

</style>

</head>

<body onload="window.print()">

<div class="header">

<h2>APOTEK DEMO</h2>

Jl. Contoh No.123<br>

Telp : 08123456789

<hr>

<h2>FAKTUR PENJUALAN</h2>

</div>
<table class="info" border="0">

<tr>

<td width="150">No Faktur</td>

<td>: <?= $data['no_faktur']; ?></td>

</tr>

<tr>

<td>Tanggal</td>

<td>: <?= date('d-m-Y',strtotime($data['tgl_faktur'])); ?></td>

</tr>

<tr>

<td>Customer</td>

<td>: <?= $data['nama_customer']; ?></td>

</tr>

<tr>

<td>Alamat</td>

<td>: <?= $data['alamat']; ?></td>

</tr>

<tr>

<td>Kasir</td>

<td>: <?= $data['user']; ?></td>

</tr>

</table>

<br>
<table>

<tr>

<th>No</th>

<th>Nama Barang</th>

<th>Harga</th>

<th>Qty</th>

<th>Subtotal</th>

</tr>

<?php

$no_urut=1;
$total=0;

while($d=mysqli_fetch_assoc($detail)){

$subtotal=$d['price']*$d['qty'];

$total+=$subtotal;

?>

<tr>

<td align="center">

<?= $no_urut++; ?>

</td>

<td>

<?= $d['nama_produk']; ?>

</td>

<td class="right">

<?= number_format($d['price'],0,',','.'); ?>

</td>

<td align="center">

<?= $d['qty']; ?>

</td>

<td class="right">

<?= number_format($subtotal,0,',','.'); ?>

</td>

</tr>

<?php } ?>

</table>

<br>

<table>

<tr>

<td width="80%">

Total Barang

</td>

<td class="right">

<?= number_format($total,0,',','.'); ?>

</td>

</tr>

<tr>

<td>

PPN

</td>

<td class="right">

<?= number_format($data['ppn'],0,',','.'); ?>

</td>

</tr>

<tr>

<td>

DP

</td>

<td class="right">

<?= number_format($data['dp'],0,',','.'); ?>

</td>

</tr>

<tr>

<th>

GRAND TOTAL

</th>

<th class="right">

<?= number_format($data['grand_total'],0,',','.'); ?>

</th>

</tr>

</table>

<br><br>

<div align="right">

Kasir

<br><br><br><br>

<b>

<?= $data['user']; ?>

</b>

</div>

</body>

</html>