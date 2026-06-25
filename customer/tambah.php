<?php

include "../config/koneksi.php";

if(isset($_POST['simpan'])){

$nama=$_POST['nama_customer'];
$perusahaan=$_POST['perusahaan_cust'];
$alamat=$_POST['alamat'];

mysqli_query($conn,"INSERT INTO customer
(nama_customer,perusahaan_cust,alamat)
VALUES
('$nama','$perusahaan','$alamat')");

header("Location:index.php");

}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Tambah Customer</title>
        <link rel="stylesheet" href="../assets/css/style.css">
    </head>
    <body>
        <div class="content">
            <div class="card">
                <h2>Tambah Customer</h2>
                <hr><br>
                <form method="POST">
                    <label>Nama Customer</label>
                    <input type="text" name="nama_customer" required>
                    <label>Perusahaan</label>
                    <input type="text" name="perusahaan_cust" required>
                    <label>Alamat</label>
                    <textarea name="alamat" rows="4" required></textarea>
                    <br>
                    <button class="btn" name="simpan">
                        Simpan
                    </button>
                    <a href="index.php" class="btn-batal">Kembali</a>
                </form>
            </div>
        </div>
</body>
</html>