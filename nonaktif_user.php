<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,
"UPDATE users
SET status='nonaktif'
WHERE id='$id'");

header("Location: manajemen_user.php");
?>