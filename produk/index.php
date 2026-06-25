<?php
include "../config/koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM produk");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>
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

            <h2>Data Produk</h2>

            <hr><br>

            <a href="tambah.php" class="btn">
                + Tambah Produk
            </a>

            <br><br>

            <table>

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Jenis</th>
                        <th>Stok</th>
                        <th width="150">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                <?php while($row=mysqli_fetch_assoc($data)){ ?>

                    <tr>

                        <td><?= $row['id_produk']; ?></td>

                        <td><?= $row['nama_produk']; ?></td>

                        <td>Rp <?= number_format($row['price']); ?></td>

                        <td><?= $row['jenis']; ?></td>

                        <td><?= $row['stock']; ?></td>

                        <td>

                            <a class="btn-edit"
                            href="edit.php?id=<?= $row['id_produk']; ?>">
                                Edit
                            </a>

                            <a class="btn-hapus"
                            href="hapus.php?id=<?= $row['id_produk']; ?>"
                            onclick="return confirm('Yakin ingin menghapus data?')">
                                Hapus
                            </a>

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