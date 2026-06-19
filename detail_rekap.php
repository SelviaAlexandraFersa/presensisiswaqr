<?php
include 'koneksi.php';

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

<title>Detail Rekap Absensi</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    background:
    linear-gradient(135deg,#eef2ff,#ede9fe,#ddd6fe);
    padding:35px;
}

.container{
    background:rgba(255,255,255,0.78);
    backdrop-filter:blur(14px);
    -webkit-backdrop-filter:blur(14px);
    padding:35px;
    border-radius:30px;
    border:1px solid rgba(255,255,255,0.6);
    box-shadow:
    0 12px 30px rgba(99,102,241,0.12),
    0 5px 15px rgba(139,92,246,0.08);
    animation:fadeIn 0.8s ease;
}

h2{
    margin-bottom:28px;
    font-size:34px;
    font-weight:700;
    background:
    linear-gradient(90deg,#4f46e5,#8b5cf6);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.back{
    display:inline-block;
    margin-bottom:22px;
    text-decoration:none;
    color:white;
    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);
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

th{
    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);
    color:white;
    padding:17px;
    text-align:left;
    font-size:15px;
    letter-spacing:0.4px;
}

td{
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

td:nth-child(2){
    font-weight:600;
    color:#4f46e5;
}

td:nth-child(3){
    color:#16a34a;
    font-weight:700;
}

td:nth-child(4){
    color:#eab308;
    font-weight:700;
}

td:nth-child(5){
    color:#0ea5e9;
    font-weight:700;
}

td:nth-child(6){
    color:#dc2626;
    font-weight:700;
}

.btn{
    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);
    color:white;
    padding:10px 16px;
    border-radius:12px;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
    display:inline-block;
    transition:0.3s;
    box-shadow:0 6px 15px rgba(99,102,241,0.25);
}

.btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 18px rgba(99,102,241,0.35);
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
        min-width:850px;
    }

    h2{
        font-size:28px;
    }

}

</style>
</head>
<body>

<a href="rekap_absensi.php" class="back">
← Kembali
</a>

<div class="container">

<h2>Rekap Absensi <?= $kelas ?></h2>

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
<a href="riwayat_absensi.php?id=<?= $id ?>" class="btn">
Detail
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>