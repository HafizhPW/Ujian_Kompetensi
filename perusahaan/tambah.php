<?php
include "../config/koneksi.php";

if(isset($_POST['simpan'])){

    $nama   = $_POST['nama_perusahaan'];
    $alamat = $_POST['alamat'];
    $telp   = $_POST['no_telp'];
    $fax    = $_POST['fax'];

    mysqli_query($conn,"INSERT INTO perusahaan
    (nama_perusahaan,alamat,no_telp,fax)
    VALUES
    ('$nama','$alamat','$telp','$fax')");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Perusahaan</title>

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

            <h2>Tambah Data Perusahaan</h2>

            <hr><br>

            <form method="POST">

                <label>Nama Perusahaan</label>

                <input
                    type="text"
                    name="nama_perusahaan"
                    required>

                <label>Alamat</label>

                <textarea
                    name="alamat"
                    rows="4"
                    required></textarea>

                <label>No Telepon</label>

                <input
                    type="text"
                    name="no_telp"
                    required>

                <label>Fax</label>

                <input
                    type="text"
                    name="fax">

                <div style="margin-top:20px;">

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

                </div>

            </form>

        </div>

    </div>

</div>

<div class="footer">

    Copyright © 2026

</div>

</body>
</html>