<?php

include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM wali_murid WHERE id='$id'");

header("Location:data_wali.php");

?>