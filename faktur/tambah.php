<?php
session_start();
include "../config/koneksi.php";

$customer = mysqli_query($conn,"SELECT * FROM customer");
$perusahaan = mysqli_query($conn,"SELECT * FROM perusahaan");

if(isset($_POST['simpan'])){

    $no_faktur      = $_POST['no_faktur'];
    $tgl_faktur     = $_POST['tgl_faktur'];
    $due_date       = $_POST['due_date'];
    $metode_bayar   = $_POST['metode_bayar'];
    $ppn            = $_POST['ppn'];
    $dp             = $_POST['dp'];
    $grand_total    = 0;
    $user           = $_POST['user'];
    $id_customer    = $_POST['id_customer'];
    $id_perusahaan  = $_POST['id_perusahaan'];

    mysqli_query($conn,"
INSERT INTO faktur
(
no_faktur,
tgl_faktur,
due_date,
metode_bayar,
ppn,
dp,
grand_total,
user,
id_customer,
id_perusahaan
)

VALUES
(
'$no_faktur',
'$tgl_faktur',
'$due_date',
'$metode_bayar',
'$ppn',
'$dp',
'$grand_total',
'$user',
'$id_customer',
'$id_perusahaan'
)");

    echo "<script>
            alert('Data Penjualan Berhasil Disimpan');
            window.location='detail.php?no=$no_faktur';
        </script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<title>Tambah Penjualan</title>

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

<h2>Tambah Data Penjualan</h2>

<hr><br>

<form method="POST">

<label>No Faktur</label>

<?php

$q = mysqli_query($conn,"
SELECT MAX(no_faktur) AS terakhir
FROM faktur
");

$d = mysqli_fetch_assoc($q);

$kode = $d['terakhir'];

if($kode==""){

    $no_faktur="FKT001";

}else{

    $angka=(int)substr($kode,3);

    $angka++;

    $no_faktur="FKT".sprintf("%03d",$angka);

}

?>

<label>No Faktur</label>

<input
type="text"
name="no_faktur"
value="<?= $no_faktur; ?>"
readonly>

<label>Tanggal Faktur</label>

<input
type="date"
name="tgl_faktur"
value="<?= date('Y-m-d'); ?>"
required>

<label>Due Date</label>

<input
type="date"
name="due_date"
value="<?= date('Y-m-d'); ?>">

<label>Customer</label>

<select name="id_customer" required>

<option value="">-- Pilih Customer --</option>

<?php while($c=mysqli_fetch_assoc($customer)){ ?>

<option value="<?= $c['id_customer']; ?>">

<?= $c['nama_customer']; ?>

</option>

<?php } ?>

</select>

<label>Perusahaan</label>

<select name="id_perusahaan" required>

<option value="">-- Pilih Perusahaan --</option>

<?php while($p=mysqli_fetch_assoc($perusahaan)){ ?>

<option value="<?= $p['id_perusahaan']; ?>">

<?= $p['nama_perusahaan']; ?>

</option>

<?php } ?>

</select>

<label>Metode Bayar</label>

<select name="metode_bayar">

<option>Tunai</option>

<option>Transfer</option>

<option>QRIS</option>

</select>

<label>PPN</label>

<input
type="number"
name="ppn"
value="11">

<label>DP</label>

<input type="number"
name="dp"
value="0">

<label>User</label>

<input
type="text"
name="user"
value="<?= $_SESSION['username']; ?>"
readonly>

<br><br>

<button type="submit"
name="simpan"
class="btn">

Simpan

</button>

<a href="index.php"
class="btn-hapus">

Kembali

</a>

</form>

</div>

</div>

</div>

<div class="footer">

Copyright © 2026

</div>

</body>
</html>