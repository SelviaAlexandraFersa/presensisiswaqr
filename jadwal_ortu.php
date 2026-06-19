<?php
session_start();
include 'koneksi.php';

$username = $_SESSION['username'];

$siswa = mysqli_query($conn,"
SELECT * FROM siswa
WHERE wali='$username'
");

$data = mysqli_fetch_array($siswa);

$kelas = $data['kelas'];

$jadwal = mysqli_query($conn,"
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
<html>
<head>
<title>Jadwal Anak</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

body{
font-family:Poppins;
background:#f4f7fe;
padding:30px;
}

.container{
background:white;
padding:30px;
border-radius:20px;
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#4f46e5;
color:white;
padding:15px;
}

td{
padding:15px;
border-bottom:1px solid #eee;
}

.back-btn{
display:inline-block;
margin-bottom:20px;

padding:12px 22px;

background:linear-gradient(135deg,#4f46e5,#7c3aed);
color:white;

text-decoration:none;
font-weight:600;

border-radius:12px;

box-shadow:0 8px 20px rgba(79,70,229,.2);

transition:.3s;
}

.back-btn:hover{
transform:translateY(-3px);

box-shadow:0 12px 25px rgba(79,70,229,.3);
}
</style>
</head>
<body>

<div class="container">

<a href="dashboard_ortu.php" class="back-btn">
← Kembali
</a>

<h2>Jadwal Pelajaran Anak</h2>

<table>

<tr>
<th>Hari</th>
<th>Jam</th>
<th>Mapel</th>
<th>Guru</th>
</tr>

<?php while($j=mysqli_fetch_array($jadwal)){ ?>

<tr>

<td><?= $j['hari'] ?></td>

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