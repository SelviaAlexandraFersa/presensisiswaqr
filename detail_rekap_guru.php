<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['nama'])){
    header("Location: index.php");
    exit;
}

$kelas = $_GET['kelas'];

// Ambil hanya siswa yang punya data absensi
$siswa = mysqli_query($conn, "
SELECT DISTINCT siswa.*
FROM absensi
JOIN siswa
ON absensi.siswa_id = siswa.id
WHERE siswa.kelas='$kelas'
ORDER BY siswa.nama ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Detail Rekap Kehadiran</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Outfit', sans-serif;
}

body{
    min-height:100vh;
    padding:35px;
    position:relative;
    overflow-x:hidden;

    background:
    radial-gradient(circle at top left, rgba(139,92,246,0.14), transparent 35%),
    radial-gradient(circle at bottom right, rgba(99,102,241,0.16), transparent 35%),
    linear-gradient(135deg,#f5f3ff,#eef2ff,#e0e7ff);
}

/* Decorative Blur */
body::before{
    content:'';
    position:absolute;
    width:320px;
    height:320px;
    background:rgba(139,92,246,0.10);
    border-radius:50%;
    top:-120px;
    left:-90px;
    filter:blur(70px);
}

body::after{
    content:'';
    position:absolute;
    width:280px;
    height:280px;
    background:rgba(99,102,241,0.08);
    border-radius:50%;
    bottom:-120px;
    right:-80px;
    filter:blur(70px);
}

.back{
    position:relative;
    z-index:2;

    display:inline-block;
    margin-bottom:25px;

    text-decoration:none;
    color:white;

    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);

    padding:12px 20px;
    border-radius:16px;

    font-weight:600;
    transition:0.3s;

    box-shadow:
    0 10px 20px rgba(99,102,241,0.20);
}

.back:hover{
    transform:translateY(-3px);

    box-shadow:
    0 15px 25px rgba(99,102,241,0.30);
}

.container{
    position:relative;
    z-index:2;

    background:rgba(255,255,255,0.72);

    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    padding:35px;
    border-radius:35px;

    border:1px solid rgba(255,255,255,0.6);

    box-shadow:
    0 15px 35px rgba(99,102,241,0.12),
    0 5px 15px rgba(139,92,246,0.08);

    overflow:hidden;

    animation:fadeIn 0.8s ease;
}

.container::before{
    content:'';
    position:absolute;
    width:150px;
    height:150px;
    background:rgba(139,92,246,0.08);
    border-radius:50%;
    top:-50px;
    right:-50px;
}

.container::after{
    content:'';
    position:absolute;
    width:120px;
    height:120px;
    background:rgba(99,102,241,0.08);
    border-radius:50%;
    bottom:-40px;
    left:-40px;
}

h2{
    position:relative;
    z-index:2;

    margin-bottom:28px;

    font-size:36px;
    font-weight:700;

    background:
    linear-gradient(90deg,#4f46e5,#8b5cf6);

    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

table{
    position:relative;
    z-index:2;

    width:100%;
    border-collapse:collapse;
    overflow:hidden;

    border-radius:24px;
    background:white;
}

th{
    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);

    color:white;

    padding:18px;
    text-align:left;

    font-size:15px;
    letter-spacing:0.4px;
}

td{
    padding:18px;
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

td:nth-child(2){
    font-weight:600;
    color:#4f46e5;
}

td:nth-child(3){
    color:#16a34a;
    font-weight:700;
}

td:nth-child(4){
    color:#f59e0b;
    font-weight:700;
}

td:nth-child(5){
    color:#0ea5e9;
    font-weight:700;
}

td:nth-child(6){
    color:#ef4444;
    font-weight:700;
}

.btn{
    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);

    color:white;
    padding:10px 16px;

    border-radius:14px;

    text-decoration:none;
    font-size:14px;
    font-weight:600;

    display:inline-block;

    transition:0.3s;

    box-shadow:
    0 8px 18px rgba(99,102,241,0.18);
}

.btn:hover{
    transform:translateY(-2px);

    box-shadow:
    0 12px 22px rgba(99,102,241,0.28);
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(30px) scale(0.96);
    }
    to{
        opacity:1;
        transform:translateY(0) scale(1);
    }
}

@media(max-width:768px){

    body{
        padding:20px;
    }

    .container{
        padding:24px;
        overflow-x:auto;
    }

    h2{
        font-size:30px;
    }

    table{
        min-width:760px;
    }

}

</style>
</head>
<body>

<a href="rekap_guru.php" class="back">
← Kembali
</a>

<div class="container">

<h2>Rekap Kehadiran <?= $kelas ?></h2>

<table>

<tr>
<th>No</th>
<th>Nama</th>
<th>Hadir</th>
<th>Izin</th>
<th>Sakit</th>
<th>Alfa</th>
<th>Detail</th>
</tr>

<?php
$no = 1;

while($s = mysqli_fetch_array($siswa)){

$id = $s['id'];

$hadir = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM absensi
WHERE siswa_id='$id'
AND status='Hadir'"));

$izin = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM absensi
WHERE siswa_id='$id'
AND status='Izin'"));

$sakit = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM absensi
WHERE siswa_id='$id'
AND status='Sakit'"));

$alfa = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM absensi
WHERE siswa_id='$id'
AND status='Alfa'"));
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $s['nama'] ?></td>

<td><?= $hadir ?></td>

<td><?= $izin ?></td>

<td><?= $sakit ?></td>

<td><?= $alfa ?></td>

<td>
<a href="riwayat_absensi_guru.php?id=<?= $id ?>" class="btn">
Detail
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>