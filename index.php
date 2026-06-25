<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
include "config/koneksi.php";
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Sistem Faktur Penjualan</title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body>
        <div class="header">
            SISTEM FAKTUR PENJUALAN
        </div>
        <div class="navigation">
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="perusahaan/index.php">Perusahaan</a></li>
                <li><a href="customer/index.php">Customer</a></li>
                <li><a href="produk/index.php">Produk</a></li>
                <li><a href="faktur/index.php">Penjualan</a></li>
            </ul>
        </div>
        <div class="container">
            <div class="sidebar">
                <ul>
                    <li><a href="index.php">Dashboard</a></li>
                    <li><a href="perusahaan/index.php">Perusahaan</a></li>
                    <li><a href="customer/index.php">Customer</a></li>
                    <li><a href="produk/index.php">Produk</a></li>
                    <li><a href="faktur/index.php">Penjualan</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </div>
            <div class="content">
                <div class="card">
                    <h2>Dashboard</h2>
                    <hr><br>
                    <?php
                    $perusahaan=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM perusahaan"));
                    $customer=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM customer"));
                    $produk=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM produk"));
                    $faktur=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM faktur"));
                    ?>
                    <h3>Total Perusahaan :
                        <?=$perusahaan;?>
                    </h3>
                    <br>
                    <h3>Total Customer :
                        <?=$customer;?>
                    </h3>
                    <br>
                    <h3>Total Produk :
                        <?=$produk;?>
                    </h3>
                    <br>
                    <h3>Total Faktur :
                        <?=$faktur;?>
                    </h3>
                </div>
            </div>
        </div>
        <div class="footer">
            Copyright @ 2026
        </div>
    </body>
</html>