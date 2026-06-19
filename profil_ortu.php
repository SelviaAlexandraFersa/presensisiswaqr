<?php
session_start();
include 'koneksi.php';

$username = $_SESSION['username'];

$siswa = mysqli_query($conn,"
SELECT * FROM siswa
WHERE wali='$username'
");

$data = mysqli_fetch_array($siswa);
?>

<!DOCTYPE html>
<html>
<head>
<title>Profil Wali</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

body{
font-family:Poppins;
background:#f4f7fe;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.card{
background:white;
padding:40px;
border-radius:20px;
width:450px;
box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.item{
margin-bottom:20px;
}

.label{
font-size:14px;
color:#777;
margin-bottom:5px;
}

.value{
font-size:18px;
font-weight:600;
}

</style>
</head>
<body>

<div class="card">

<h2>Profil Wali</h2>

<br>

<div class="item">
<div class="label">Nama Wali</div>
<div class="value"><?= $_SESSION['nama'] ?></div>
</div>

<div class="item">
<div class="label">Nama Anak</div>
<div class="value"><?= $data['nama'] ?></div>
</div>

<div class="item">
<div class="label">Kelas</div>
<div class="value"><?= $data['kelas'] ?></div>
</div>

<div class="item">
<div class="label">NIS</div>
<div class="value"><?= $data['nis'] ?></div>
</div>

</div>

</body>
</html>