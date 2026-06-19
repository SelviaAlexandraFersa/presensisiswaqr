<?php
include 'koneksi.php';

$kelas = $_GET['kelas'];

$data = mysqli_query($conn,
"SELECT * FROM wali_murid
WHERE kelas='$kelas'
ORDER BY nama_siswa ASC");

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Detail Wali Murid</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    min-height:100vh;
    background:
    linear-gradient(135deg,#eef2ff,#f5f3ff,#ede9fe);
    padding:35px;
}

.container{
    background:rgba(255,255,255,0.75);
    backdrop-filter:blur(12px);
    -webkit-backdrop-filter:blur(12px);
    padding:35px;
    border-radius:28px;
    border:1px solid rgba(255,255,255,0.6);
    box-shadow:
    0 10px 30px rgba(99,102,241,0.12),
    0 6px 18px rgba(139,92,246,0.08);
    animation:fadeIn 0.7s ease;
}

h1{
    margin-bottom:28px;
    font-size:34px;
    font-weight:700;
    background:linear-gradient(90deg,#4f46e5,#8b5cf6);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.back{
    display:inline-block;
    margin-bottom:22px;
    text-decoration:none;
    color:white;
    background:linear-gradient(135deg,#6366f1,#8b5cf6);
    padding:12px 20px;
    border-radius:14px;
    font-weight:600;
    transition:0.3s;
    box-shadow:0 8px 18px rgba(99,102,241,0.25);
}

.back:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 22px rgba(99,102,241,0.35);
}

table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:20px;
    background:white;
}

table th{
    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);
    color:white;
    padding:17px;
    text-align:left;
    font-size:15px;
    letter-spacing:0.5px;
}

table td{
    padding:17px;
    border-bottom:1px solid #f1f1f1;
    color:#444;
    transition:0.3s;
}

tr{
    transition:0.3s;
}

tr:hover{
    background:#f5f3ff;
    transform:scale(1.002);
}

tr:last-child td{
    border-bottom:none;
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(25px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

@media(max-width:768px){

    body{
        padding:20px;
    }

    .container{
        padding:22px;
        overflow-x:auto;
    }

    table{
        min-width:700px;
    }

    h1{
        font-size:28px;
    }

}

</style>
</head>
<body>

<a href="data_wali.php" class="back">
← Kembali
</a>

<div class="container">

<h1>
Data Wali Murid <?= $kelas ?>
</h1>

<table>

<tr>
    <th>No</th>
    <th>Nama Siswa</th>
    <th>Nama Wali</th>
    <th>No HP</th>
    <th>Alamat</th>
</tr>

<?php

$no = 1;

while($d = mysqli_fetch_array($data)){

?>

<tr>

    <td><?= $no++ ?></td>

    <td><?= $d['nama_siswa'] ?></td>

    <td><?= $d['nama'] ?></td>

    <td><?= $d['no_hp'] ?></td>

    <td><?= $d['alamat'] ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>