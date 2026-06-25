<?php
include "../config/koneksi.php";

if (!isset($_GET['no']) || !isset($_GET['id'])) {
    die("Parameter tidak lengkap.");
}

$no = $_GET['no'];
$id = $_GET['id'];

// Ambil data detail faktur
$q = mysqli_query($conn, "
SELECT qty
FROM detail_faktur
WHERE no_faktur='$no'
AND id_produk='$id'
");

if(mysqli_num_rows($q) == 0){
    die("Data tidak ditemukan.");
}

$data = mysqli_fetch_assoc($q);
$qty = $data['qty'];

// Kembalikan stok produk
mysqli_query($conn, "
UPDATE produk
SET stock = stock + $qty
WHERE id_produk='$id'
");

// Hapus detail faktur
mysqli_query($conn, "
DELETE FROM detail_faktur
WHERE no_faktur='$no'
AND id_produk='$id'
");

// Hitung ulang total barang
$qTotal = mysqli_query($conn, "
SELECT SUM(qty * price) AS total
FROM detail_faktur
WHERE no_faktur='$no'
");

$total = mysqli_fetch_assoc($qTotal);
$total_barang = $total['total'];

if($total_barang == NULL){
    $total_barang = 0;
}

// Ambil PPN dan DP
$qFaktur = mysqli_query($conn, "
SELECT ppn, dp
FROM faktur
WHERE no_faktur='$no'
");

$faktur = mysqli_fetch_assoc($qFaktur);

$grand_total = $total_barang + $faktur['ppn'] - $faktur['dp'];

// Update grand total
mysqli_query($conn, "
UPDATE faktur
SET grand_total='$grand_total'
WHERE no_faktur='$no'
");

// Kembali ke detail
header("Location: detail.php?no=".$no);
exit;
?>