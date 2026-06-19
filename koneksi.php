<?php
$conn = mysqli_connect("localhost", "root", "@selvia151024", "db_presensisiswa");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>