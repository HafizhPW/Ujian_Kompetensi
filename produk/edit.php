<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk='$id'");
$row = mysqli_fetch_assoc($data);

if (!$row) {
    echo "<script>
            alert('Data produk tidak ditemukan!');
            window.location='index.php';
        </script>";
    exit;
}

if(isset($_POST['update'])){

    $nama   = $_POST['nama_produk'];
    $price  = $_POST['price'];
    $jenis  = $_POST['jenis'];
    $stock  = $_POST['stock'];

    mysqli_query($conn,"UPDATE produk SET
        nama_produk='$nama',
        price='$price',
        jenis='$jenis',
        stock='$stock'
        WHERE id_produk='$id'
    ");

    echo "<script>
            alert('Data produk berhasil diubah!');
            window.location='index.php';
        </script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>

    <link rel="stylesheet" href="../assets/css/style.css">

</head>
<body>

<div class="header">
    SISTEM FAKTUR PENJUALAN
</div>

<div class="navigation">
    <ul>
        <li><a href="../index.php">Dashboard</a></li>
        <li><a href="../perusahaan/index.php">Perusahaan</a></li>
        <li><a href="../customer/index.php">Customer</a></li>
        <li><a href="index.php">Produk</a></li>
        <li><a href="../faktur/index.php">Penjualan</a></li>
    </ul>
</div>

<div class="container">

    <div class="sidebar">

        <ul>

            <li><a href="../index.php">Dashboard</a></li>
            <li><a href="../perusahaan/index.php">Perusahaan</a></li>
            <li><a href="../customer/index.php">Customer</a></li>
            <li><a href="index.php">Produk</a></li>
            <li><a href="../faktur/index.php">Penjualan</a></li>
            <li><a href="../logout.php">Logout</a></li>

        </ul>

    </div>

    <div class="content">

        <div class="card">

            <h2>Edit Data Produk</h2>

            <hr><br>

            <form method="POST">

                <label>Nama Produk</label>

                <input
                    type="text"
                    name="nama_produk"
                    value="<?= $row['nama_produk']; ?>"
                    required>

                <label>Harga</label>

                <input
                    type="number"
                    name="price"
                    value="<?= $row['price']; ?>"
                    required>

                <label>Jenis</label>

                <input
                    type="text"
                    name="jenis"
                    value="<?= $row['jenis']; ?>"
                    required>

                <label>Stok</label>

                <input
                    type="number"
                    name="stock"
                    value="<?= $row['stock']; ?>"
                    required>

                <br>

                <button
                    type="submit"
                    name="update"
                    class="btn">

                    Update

                </button>

                <a
                    href="index.php"
                    class="btn-batal">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

<div class="footer">

    Copyright © 2026 | Sistem Faktur Penjualan

</div>

</body>
</html>