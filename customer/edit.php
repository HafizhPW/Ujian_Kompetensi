<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM customer WHERE id_customer='$id'");
$row = mysqli_fetch_assoc($data);

if (!$row) {
    echo "<script>
            alert('Data customer tidak ditemukan!');
            window.location='index.php';
          </script>";
    exit;
}

if(isset($_POST['update'])){

    $nama        = $_POST['nama_customer'];
    $perusahaan  = $_POST['perusahaan_cust'];
    $alamat      = $_POST['alamat'];

    mysqli_query($conn,"UPDATE customer SET
        nama_customer='$nama',
        perusahaan_cust='$perusahaan',
        alamat='$alamat'
        WHERE id_customer='$id'
    ");

    echo "<script>
            alert('Data customer berhasil diubah!');
            window.location='index.php';
          </script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Customer</title>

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
        <li><a href="index.php">Customer</a></li>
        <li><a href="../produk/index.php">Produk</a></li>
        <li><a href="../faktur/index.php">Penjualan</a></li>
    </ul>
</div>

<div class="container">

    <div class="sidebar">

        <ul>

            <li><a href="../index.php">Dashboard</a></li>
            <li><a href="../perusahaan/index.php">Perusahaan</a></li>
            <li><a href="index.php">Customer</a></li>
            <li><a href="../produk/index.php">Produk</a></li>
            <li><a href="../faktur/index.php">Penjualan</a></li>
            <li><a href="../logout.php">Logout</a></li>

        </ul>

    </div>

    <div class="content">

        <div class="card">

            <h2>Edit Data Customer</h2>

            <hr><br>

            <form method="POST">

                <label>Nama Customer</label>

                <input
                    type="text"
                    name="nama_customer"
                    value="<?= $row['nama_customer']; ?>"
                    required>

                <label>Perusahaan</label>

                <input
                    type="text"
                    name="perusahaan_cust"
                    value="<?= $row['perusahaan_cust']; ?>"
                    required>

                <label>Alamat</label>

                <textarea
                    name="alamat"
                    rows="4"
                    required><?= $row['alamat']; ?></textarea>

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