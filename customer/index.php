<?php
include "../config/koneksi.php";

$data = mysqli_query($conn, "SELECT * FROM customer");
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Data Customer</title>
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
            <h2>Data Customer</h2>
            <hr><br>
            <a href="tambah.php" class="btn">+ Tambah Data</a>
            <br><br>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Customer</th>
                        <th>Perusahaan</th>
                        <th>Alamat</th>
                        <th width="150">Aksi</th>
                    </tr>
            </thead>
            <tbody>
<?php while($row=mysqli_fetch_assoc($data)){ ?>
<tr>
    <td><?= $row['id_customer']; ?></td>
    <td><?= $row['nama_customer']; ?></td>
    <td><?= $row['perusahaan_cust']; ?></td>
    <td><?= $row['alamat']; ?></td>
    <td><a class="btn-edit" href="edit.php?id=<?= $row['id_customer']; ?>">Edit</a>
    <a class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data?')" href="hapus.php?id=<?= $row['id_customer']; ?>">Hapus</a>
    </td>

</tr>

<?php } ?>
            </tbody>
            </table>
        </div>
    </div>
</div>
<div class="footer">
    Copyright © 2026
</div>
</body>
</html>