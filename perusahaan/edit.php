<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM perusahaan WHERE id_perusahaan='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $nama    = $_POST['nama_perusahaan'];
    $alamat  = $_POST['alamat'];
    $telp    = $_POST['no_telp'];
    $fax     = $_POST['fax'];

    mysqli_query($conn,"
    UPDATE perusahaan SET
        nama_perusahaan='$nama',
        alamat='$alamat',
        no_telp='$telp',
        fax='$fax'
    WHERE id_perusahaan='$id'
    ");

    echo "<script>
        alert('Data berhasil diubah');
        window.location='index.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Perusahaan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="header">
    SISTEM FAKTUR APOTEK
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

            <h2>Edit Perusahaan</h2>

            <hr><br>

            <form method="POST">

                <label>Nama Perusahaan</label>

                <input
                type="text"
                name="nama_perusahaan"
                value="<?= $row['nama_perusahaan']; ?>"
                required>

                <label>Alamat</label>

                <textarea
                name="alamat"
                required><?= $row['alamat']; ?></textarea>

                <label>No Telepon</label>

                <input
                type="text"
                name="no_telp"
                value="<?= $row['no_telp']; ?>"
                required>

                <label>Fax</label>

                <input
                type="text"
                name="fax"
                value="<?= $row['fax']; ?>">

                <br><br>

                <button
                type="submit"
                name="update"
                class="btn">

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