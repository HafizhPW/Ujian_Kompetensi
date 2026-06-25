<?php
include "../config/koneksi.php";

$id = $_GET['id'];

// Cek apakah perusahaan masih dipakai di tabel faktur
$cek = mysqli_query($conn,"
SELECT *
FROM faktur
WHERE id_perusahaan='$id'
");

if(mysqli_num_rows($cek) > 0){

    echo "<script>
    alert('Perusahaan tidak dapat dihapus karena masih digunakan pada data faktur.');
    window.location='index.php';
    </script>";

    exit;
}

// Jika tidak dipakai, baru hapus
mysqli_query($conn,"
DELETE FROM perusahaan
WHERE id_perusahaan='$id'
");

echo "<script>
alert('Data berhasil dihapus');
window.location='index.php';
</script>";
?>