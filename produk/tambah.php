<?php

include "../config/koneksi.php";

if(isset($_POST['simpan'])){

    $nama=$_POST['nama_produk'];
    $price=$_POST['price'];
    $jenis=$_POST['jenis'];
    $stock=$_POST['stock'];

    mysqli_query($conn,"INSERT INTO produk
    (nama_produk,price,jenis,stock)
    VALUES
    ('$nama','$price','$jenis','$stock')");

    header("Location:index.php");

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Tambah Produk</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="content">

<div class="card">

<h2>Tambah Produk</h2>

<hr><br>

<form method="POST">

<label>Nama Produk</label>

<input
type="text"
name="nama_produk"
required>

<label>Harga</label>

<input
type="number"
name="price"
required>

<label>Jenis</label>

<input
type="text"
name="jenis"
required>

<label>Stok</label>

<input
type="number"
name="stock"
required>

<br>

<button
class="btn"
name="simpan">

Simpan

</button>

<a
href="index.php"
class="btn-batal">

Kembali

</a>

</form>

</div>

</div>

</body>
</html>