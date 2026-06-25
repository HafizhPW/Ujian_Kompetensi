<?php
include "../config/koneksi.php";

$customer = mysqli_query($conn,"SELECT * FROM customer");
$perusahaan = mysqli_query($conn,"SELECT * FROM perusahaan");

$no = $_GET['no'];

$data = mysqli_query($conn,"
SELECT *
FROM faktur
WHERE no_faktur='$no'
");

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $tgl_faktur    = $_POST['tgl_faktur'];
    $due_date      = $_POST['due_date'];
    $metode_bayar  = $_POST['metode_bayar'];
    $ppn           = $_POST['ppn'];
    $dp            = $_POST['dp'];
    $user          = $_POST['user'];
    $id_customer   = $_POST['id_customer'];
    $id_perusahaan = $_POST['id_perusahaan'];

    $detail = mysqli_query($conn,"
    SELECT qty,price
    FROM detail_faktur
    WHERE no_faktur='$no'
    ");

    $total = 0;

    while($d=mysqli_fetch_assoc($detail)){
        $total += $d['qty'] * $d['price'];
    }

    $grand_total = $total + $ppn - $dp;

    if($grand_total < 0){
        $grand_total = 0;
    }

    mysqli_query($conn,"
    UPDATE faktur SET

    tgl_faktur='$tgl_faktur',
    due_date='$due_date',
    metode_bayar='$metode_bayar',
    ppn='$ppn',
    dp='$dp',
    grand_total='$grand_total',
    user='$user',
    id_customer='$id_customer',
    id_perusahaan='$id_perusahaan'

    WHERE no_faktur='$no'
    ");

    echo "<script>
    alert('Data berhasil diubah');
    window.location='index.php';
    </script>";

}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Edit Faktur</title>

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

<h2>Edit Faktur</h2>

<hr><br>

<form method="POST">

<label>No Faktur</label>

<input
type="text"
value="<?= $row['no_faktur']; ?>"
readonly>

<label>Tanggal Faktur</label>

<input
type="date"
name="tgl_faktur"
value="<?= $row['tgl_faktur']; ?>"
required>

<label>Due Date</label>

<input
type="date"
name="due_date"
value="<?= $row['due_date']; ?>">

<label>Customer</label>

<select name="id_customer">

<?php while($c=mysqli_fetch_assoc($customer)){ ?>

<option
value="<?= $c['id_customer']; ?>"
<?=($c['id_customer']==$row['id_customer'])?'selected':'';?>>

<?= $c['nama_customer']; ?>

</option>

<?php } ?>

</select>

<label>Perusahaan</label>

<select name="id_perusahaan">

<?php while($p=mysqli_fetch_assoc($perusahaan)){ ?>

<option
value="<?= $p['id_perusahaan']; ?>"
<?=($p['id_perusahaan']==$row['id_perusahaan'])?'selected':'';?>>

<?= $p['nama_perusahaan']; ?>

</option>

<?php } ?>

</select>

<label>Metode Bayar</label>

<select name="metode_bayar">

<option <?=($row['metode_bayar']=="Tunai")?"selected":"";?>>
Tunai
</option>

<option <?=($row['metode_bayar']=="Transfer")?"selected":"";?>>
Transfer
</option>

<option <?=($row['metode_bayar']=="QRIS")?"selected":"";?>>
QRIS
</option>

</select>

<label>PPN</label>

<input
type="number"
name="ppn"
value="<?= $row['ppn']; ?>">

<label>DP</label>

<input
type="number"
name="dp"
value="<?= $row['dp']; ?>">

<label>User</label>

<input
type="text"
name="user"
value="<?= $row['user']; ?>">

<br><br>

<button
class="btn"
name="update">

Update

</button>

<a
href="index.php"
class="btn-hapus">

Batal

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