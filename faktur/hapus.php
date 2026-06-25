<?php
include "../config/koneksi.php";

$no = $_GET['no'];

// Ambil semua detail faktur
$detail = mysqli_query($conn,"
SELECT id_produk, qty
FROM detail_faktur
WHERE no_faktur='$no'
");

// Kembalikan stok setiap produk
while($d = mysqli_fetch_assoc($detail)){

    mysqli_query($conn,"
    UPDATE produk
    SET stock = stock + ".$d['qty']."
    WHERE id_produk = ".$d['id_produk']."
    ");

}

// Hapus detail faktur
mysqli_query($conn,"
DELETE FROM detail_faktur
WHERE no_faktur='$no'
");

// Hapus faktur
mysqli_query($conn,"
DELETE FROM faktur
WHERE no_faktur='$no'
");

echo "<script>
alert('Faktur berhasil dihapus');
window.location='index.php';
</script>";
?>