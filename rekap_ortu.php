<?php
session_start();
include 'koneksi.php';

$username = $_SESSION['username'];

$siswa = mysqli_query($conn,"
SELECT * FROM siswa
WHERE wali='$username'
");

$data = mysqli_fetch_array($siswa);

$id = $data['id'];

$rekap = mysqli_query($conn,"
SELECT * FROM absensi
WHERE siswa_id='$id'
ORDER BY tanggal DESC,jam DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Rekap Kehadiran</title>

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

</style>
</head>
<body>

<a href="dashboard_ortu.php" class="back-card">
    <span>←</span> Kembali
</a>
<div class="container">

<h2>Rekap Kehadiran Anak</h2>

<table>

<tr>
<th>No</th>
<th>Tanggal</th>
<th>Jam</th>
<th>Status</th>
</tr>

<?php
$no=1;

while($d=mysqli_fetch_array($rekap)){
?>

<tr>

<td><?= $no++ ?></td>

<td>
<?= date('d-m-Y',strtotime($d['tanggal'])) ?>
</td>

<td><?= $d['jam'] ?></td>

<td><?= $d['status'] ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>