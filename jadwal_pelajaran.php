<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['nama'])){
    header("Location: index.php");
    exit;
}

$nama = $_SESSION['nama'];

// Ambil data siswa
$siswa = mysqli_query($conn, "
SELECT * FROM siswa
WHERE nama='$nama'
");

$dataSiswa = mysqli_fetch_array($siswa);

$kelas = $dataSiswa['kelas'];

// Ambil jadwal sesuai kelas
$jadwal = mysqli_query($conn, "
SELECT * FROM jadwal
WHERE kelas='$kelas'
ORDER BY FIELD(
hari,
'Senin',
'Selasa',
'Rabu',
'Kamis',
'Jumat',
'Sabtu'
),
jam_mulai ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Jadwal Pelajaran</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#f4f7fe;
padding:30px;
}

.container{
background:white;
padding:30px;
border-radius:20px;
box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

h1{
margin-bottom:10px;
color:#222;
}

.info{
color:#666;
margin-bottom:25px;
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#4f46e5;
color:white;
padding:15px;
text-align:left;
}

td{
padding:15px;
border-bottom:1px solid #eee;
}

tr:hover{
background:#f9f9ff;
}

.back{
display:inline-block;
margin-bottom:20px;
text-decoration:none;
color:#4f46e5;
font-weight:600;
}

.badge{
background:#ede9fe;
color:#4f46e5;
padding:6px 12px;
border-radius:20px;
font-size:13px;
font-weight:600;
}
.back-card{
    display:inline-flex;
    align-items:center;
    gap:10px;

    padding:14px 22px;

    background:linear-gradient(135deg,#4f46e5,#7c3aed);
    color:white;

    text-decoration:none;
    border-radius:16px;

    font-weight:600;
    font-size:15px;

    box-shadow:0 10px 25px rgba(79,70,229,.20);

    transition:.3s;

    margin-bottom:25px;
}

.back-card:hover{
    transform:translateY(-3px);

    box-shadow:0 15px 30px rgba(79,70,229,.30);
}

.back-icon{
    font-size:18px;
}

</style>
</head>
<body>

<a href="dashboard_siswa.php" class="back-card">
    <span class="back-icon">←</span>
    Kembali
</a>
<div class="container">

<h1>Jadwal Pelajaran</h1>

<p class="info">
Kelas: <b><?= $kelas ?></b>
</p>

<table>

<tr>
<th>No</th>
<th>Hari</th>
<th>Jam</th>
<th>Mata Pelajaran</th>
<th>Guru</th>
</tr>

<?php
$no = 1;

while($j = mysqli_fetch_array($jadwal)){
?>

<tr>

<td><?= $no++ ?></td>

<td>
<span class="badge">
<?= $j['hari'] ?>
</span>
</td>

<td>
<?= substr($j['jam_mulai'],0,5) ?>
-
<?= substr($j['jam_selesai'],0,5) ?>
</td>

<td><?= $j['mapel'] ?></td>

<td><?= $j['nama_guru'] ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>