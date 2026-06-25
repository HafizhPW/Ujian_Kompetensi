<?php

include "../config/koneksi.php";

$id=$_GET['id'];

mysqli_query($conn,"DELETE FROM customer WHERE id_customer='$id'");

header("Location:index.php");

?>