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

$id = $dataSiswa['id'];

// Ambil riwayat absensi
$riwayat = mysqli_query($conn, "
SELECT * FROM absensi
WHERE siswa_id='$id'
ORDER BY tanggal DESC, jam DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Riwayat Kehadiran</title>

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

.badge{
padding:6px 12px;
border-radius:20px;
font-size:13px;
font-weight:600;
display:inline-block;
}

.hadir{
background:#dcfce7;
color:#166534;
}

.izin{
background:#dbeafe;
color:#1d4ed8;
}

.sakit{
background:#fef3c7;
color:#92400e;
}

.alfa{
background:#fee2e2;
color:#b91c1c;
}

.back{
display:inline-block;
margin-bottom:20px;
text-decoration:none;
color:#4f46e5;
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

<h1>Riwayat Kehadiran</h1>

<table>

<tr>
<th>No</th>
<th>Tanggal</th>
<th>Jam</th>
<th>Status</th>
</tr>

<?php
$no = 1;

while($d = mysqli_fetch_array($riwayat)){

$status = strtolower($d['status']);
?>

<tr>

<td><?= $no++ ?></td>

<td>
<?= date('d-m-Y', strtotime($d['tanggal'])) ?>
</td>

<td><?= $d['jam'] ?></td>

<td>
<span class="badge <?= $status ?>">
<?= $d['status'] ?>
</span>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>