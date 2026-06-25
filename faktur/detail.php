<?php
session_start();
include "../config/koneksi.php";

if (!isset($_GET['no'])) {
    header("Location:index.php");
    exit;
}

$no = $_GET['no'];

/* ===========================
   AMBIL DATA FAKTUR
=========================== */

$faktur = mysqli_query($conn,"
SELECT
    faktur.*,
    customer.nama_customer,
    perusahaan.nama_perusahaan
FROM faktur
LEFT JOIN customer
ON faktur.id_customer=customer.id_customer
LEFT JOIN perusahaan
ON faktur.id_perusahaan=perusahaan.id_perusahaan
WHERE no_faktur='$no'
");

$data = mysqli_fetch_assoc($faktur);

/* ===========================
   AMBIL DATA PRODUK
=========================== */

$produk=mysqli_query($conn,"
SELECT *
FROM produk
WHERE stock > 0
ORDER BY nama_produk
");

/* ===========================
   TAMBAH PRODUK
=========================== */

if(isset($_POST['tambah'])){

    $id_produk = $_POST['id_produk'];
$qty = $_POST['qty'];

if($qty <= 0){

    echo "<script>
    alert('Qty harus lebih dari 0');
    window.location='detail.php?no=$no';
    </script>";

    exit;
}

$p = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT *
FROM produk
WHERE id_produk='$id_produk'
"));

$price = $p['price'];
$stok  = $p['stock'];

// Cek stok
if($qty > $stok){

    echo "<script>
    alert('Stok tidak mencukupi!');
    window.location='detail.php?no=$no';
    </script>";

    exit;
}

// Cek apakah produk sudah ada di detail faktur
$cek = mysqli_query($conn,"
SELECT *
FROM detail_faktur
WHERE no_faktur='$no'
AND id_produk='$id_produk'
");

if(mysqli_num_rows($cek)>0){

    mysqli_query($conn,"
    UPDATE detail_faktur
    SET qty = qty + $qty
    WHERE no_faktur='$no'
    AND id_produk='$id_produk'
    ");

}else{

    mysqli_query($conn,"
    INSERT INTO detail_faktur
    (
        id_produk,
        no_faktur,
        qty,
        price
    )
    VALUES
    (
        '$id_produk',
        '$no',
        '$qty',
        '$price'
    )
    ");

}

// Kurangi stok
mysqli_query($conn,"
UPDATE produk
SET stock=stock-$qty
WHERE id_produk='$id_produk'
");

echo "<script>
alert('Produk berhasil ditambahkan');
window.location='detail.php?no=$no';
</script>";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Detail Faktur</title>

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

<h2>Detail Faktur</h2>

<hr><br>

<table>

<tr>

<td width="180">No Faktur</td>

<td><?= $data['no_faktur']; ?></td>

</tr>

<tr>

<td>Tanggal</td>

<td><?= date('d-m-Y',strtotime($data['tgl_faktur'])); ?></td>

</tr>

<tr>

<td>Customer</td>

<td><?= $data['nama_customer']; ?></td>

</tr>

<tr>

<td>Perusahaan</td>

<td><?= $data['nama_perusahaan']; ?></td>

</tr>

</table>

<br>

<form method="POST">

<label>Produk</label>

<select name="id_produk" required>

<option value="">-- Pilih Produk --</option>

<?php while($pr=mysqli_fetch_assoc($produk)){ ?>

<option value="<?= $pr['id_produk']; ?>">

<?= $pr['nama_produk']; ?>

(Stok : <?= $pr['stock']; ?>)

</option>

<?php } ?>

</select>

<label>Qty</label>

<input
type="number"
name="qty"
min="1"
placeholder="Jumlah"
required>

<br><br>

<button
type="submit"
name="tambah"
class="btn">

Tambah Produk

</button>

</form>

<br><hr><br>

<h3>Daftar Produk</h3>

<table>

<tr>
    <th>No</th>
    <th>Nama Produk</th>
    <th>Harga</th>
    <th>Qty</th>
    <th>Subtotal</th>
    <th>Aksi</th>
</tr>

<?php

$detail = mysqli_query($conn,"
SELECT
    detail_faktur.*,
    produk.nama_produk
FROM detail_faktur
JOIN produk
ON detail_faktur.id_produk = produk.id_produk
WHERE no_faktur='$no'
");

$no_urut = 1;
$total = 0;

while($d = mysqli_fetch_assoc($detail)){

    $subtotal = $d['qty'] * $d['price'];
    $total += $subtotal;

?>

<tr>

<td><?= $no_urut++; ?></td>

<td><?= $d['nama_produk']; ?></td>

<td>
Rp <?= number_format($d['price'],0,',','.'); ?>
</td>

<td><?= $d['qty']; ?></td>

<td>
Rp <?= number_format($subtotal,0,',','.'); ?>
</td>

<td>

<a class="btn-hapus"
href="hapus_detail.php?no=<?= $no; ?>&id=<?= $d['id_produk']; ?>"
onclick="return confirm('Hapus produk ini?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

<br>

<?php

$ppn = $data['ppn'];
$dp  = $data['dp'];

$grand_total = $total + $ppn - $dp;
if($grand_total < 0){

    $grand_total = 0;

}

// Update grand total ke tabel faktur
mysqli_query($conn,"
UPDATE faktur
SET grand_total='$grand_total'
WHERE no_faktur='$no'
");

?>

<table>

<tr>

<td width="200"><b>Total Barang</b></td>

<td>

Rp <?= number_format($total,0,',','.'); ?>

</td>

</tr>

<tr>

<td><b>PPN</b></td>

<td>

Rp <?= number_format($ppn,0,',','.'); ?>

</td>

</tr>

<tr>

<td><b>DP</b></td>

<td>

Rp <?= number_format($dp,0,',','.'); ?>

</td>

</tr>

<tr>

<td>

<h3>Grand Total</h3>

</td>

<td>

<h3>

Rp <?= number_format($grand_total,0,',','.'); ?>

</h3>

</td>

</tr>

</table>

<br>

<br><br>

<a href="cetak.php?no=<?= $no; ?>" class="btn">

🖨 Cetak Faktur

</a>

<a href="index.php" class="btn-edit">

✔ Selesai

</a>

</div>

</div>

</div>

<div class="footer">

Copyright © 2026 | Sistem Faktur Apotek

</div>

</body>

</html>