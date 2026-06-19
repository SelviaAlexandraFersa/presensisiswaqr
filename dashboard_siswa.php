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

$data = mysqli_fetch_array($siswa);

$id    = $data['id'];
$kelas = $data['kelas'];

date_default_timezone_set('Asia/Jakarta');
$today = date('Y-m-d');

// Hitung statistik
$hadir = mysqli_num_rows(mysqli_query($conn, "
SELECT * FROM absensi
WHERE siswa_id='$id'
AND status='Hadir'
"));

$izin = mysqli_num_rows(mysqli_query($conn, "
SELECT * FROM absensi
WHERE siswa_id='$id'
AND status='Izin'
"));

$sakit = mysqli_num_rows(mysqli_query($conn, "
SELECT * FROM absensi
WHERE siswa_id='$id'
AND status='Sakit'
"));

$alfa = mysqli_num_rows(mysqli_query($conn, "
SELECT * FROM absensi
WHERE siswa_id='$id'
AND status='Alfa'
"));

// Riwayat terbaru
$riwayat = mysqli_query($conn, "
SELECT * FROM absensi
WHERE siswa_id='$id'
AND tanggal=CURDATE()
ORDER BY jam DESC
LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Siswa</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:
linear-gradient(135deg,#eef2ff,#f5f3ff,#ecfeff);
display:flex;
overflow-x:hidden;
}

/* SCROLLBAR */

::-webkit-scrollbar{
width:8px;
}

::-webkit-scrollbar-thumb{
background:#4f46e5;
border-radius:20px;
}

/* SIDEBAR */

.sidebar{
width:260px;
height:100vh;

background:
linear-gradient(180deg,#1e1b4b,#312e81,#4f46e5);

color:white;
padding:25px;
position:fixed;
overflow:auto;

box-shadow:
8px 0 30px rgba(79,70,229,0.25);

animation:slideSidebar .8s ease;
}

@keyframes slideSidebar{

from{
transform:translateX(-100%);
opacity:0;
}

to{
transform:translateX(0);
opacity:1;
}

}

.logo{
font-size:24px;
font-weight:700;
margin-bottom:40px;
line-height:1.4;
}

.logo span{
display:block;
font-size:13px;
opacity:0.8;
margin-top:5px;
font-weight:400;
}

.menu-title{
font-size:11px;
opacity:0.6;
margin:28px 0 12px;
letter-spacing:1px;
text-transform:uppercase;
}

.menu a{
display:flex;
align-items:center;
padding:14px 16px;
color:white;
text-decoration:none;
border-radius:14px;
margin-bottom:10px;
transition:.3s;
font-size:14px;
position:relative;
overflow:hidden;
}

.menu a::before{
content:'';
position:absolute;
left:-100%;
top:0;
width:100%;
height:100%;
background:rgba(255,255,255,0.10);
transition:.4s;
}

.menu a:hover::before{
left:0;
}

.menu a:hover{
transform:translateX(5px);
}

.active{
background:rgba(255,255,255,0.15);
box-shadow:0 5px 15px rgba(0,0,0,0.15);
}

/* MAIN */

.main{
margin-left:260px;
width:100%;
padding:35px;

animation:fadeMain 1s ease;
}

@keyframes fadeMain{

from{
opacity:0;
transform:translateY(20px);
}

to{
opacity:1;
transform:translateY(0);
}

}

/* TOPBAR */

.topbar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:35px;
}

.topbar h2{
font-size:34px;
color:#1e1b4b;
font-weight:700;
position:relative;
}

.topbar h2::after{
content:'';
width:70px;
height:5px;

background:
linear-gradient(to right,#4f46e5,#8b5cf6);

position:absolute;
left:0;
bottom:-10px;
border-radius:20px;
}

.profile{
background:rgba(255,255,255,0.75);
backdrop-filter:blur(12px);

padding:12px 22px;
border-radius:16px;

box-shadow:
0 8px 20px rgba(0,0,0,0.08);

font-weight:600;
color:#4f46e5;

transition:.3s;
cursor:pointer;
}

.profile:hover{
transform:translateY(-3px);

box-shadow:
0 12px 25px rgba(79,70,229,0.2);
}

/* WELCOME */

.welcome{
background:
linear-gradient(135deg,#4f46e5,#6366f1,#8b5cf6);

color:white;
padding:38px;
border-radius:28px;
margin-bottom:35px;

position:relative;
overflow:hidden;

box-shadow:
0 15px 35px rgba(79,70,229,0.35);

animation:welcomeAnim 1s ease;
}

@keyframes welcomeAnim{

from{
opacity:0;
transform:translateY(25px);
}

to{
opacity:1;
transform:translateY(0);
}

}

.welcome::before{
content:'';
position:absolute;

width:250px;
height:250px;

background:rgba(255,255,255,0.08);

border-radius:50%;
top:-100px;
right:-80px;
}

.welcome::after{
content:'';
position:absolute;

width:180px;
height:180px;

background:rgba(255,255,255,0.06);

border-radius:50%;
bottom:-80px;
left:-50px;
}

.welcome h1{
margin-bottom:12px;
font-size:34px;
position:relative;
z-index:2;
}

.welcome p{
font-size:15px;
line-height:1.7;
opacity:0.95;
position:relative;
z-index:2;
}

/* INFO BOX */

.info-box{
background:rgba(255,255,255,0.75);
backdrop-filter:blur(12px);

padding:28px;
border-radius:24px;

box-shadow:
0 10px 25px rgba(0,0,0,0.06);

margin-bottom:30px;

animation:fadeBox 1s ease;
}

.info-box p{
margin-bottom:12px;
color:#444;
font-size:15px;
}

/* CARDS */

.cards{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:22px;
margin-bottom:35px;
}

.card{
background:rgba(255,255,255,0.75);
backdrop-filter:blur(12px);

padding:28px;
border-radius:24px;

box-shadow:
0 10px 25px rgba(0,0,0,0.06);

transition:.35s;
position:relative;
overflow:hidden;

animation:cardFade 1s ease;
}

@keyframes cardFade{

from{
opacity:0;
transform:translateY(20px);
}

to{
opacity:1;
transform:translateY(0);
}

}

.card::before{
content:'';
position:absolute;

width:100%;
height:5px;

left:0;
top:0;

background:
linear-gradient(to right,#4f46e5,#8b5cf6,#06b6d4);
}

.card:hover{
transform:translateY(-10px) scale(1.02);

box-shadow:
0 18px 35px rgba(79,70,229,0.18);
}

.card h3{
color:#6b7280;
font-size:14px;
margin-bottom:15px;
font-weight:500;
}

.card h1{
font-size:42px;
color:#1e1b4b;
font-weight:700;
}

/* TABLE */

.table-box{
background:rgba(255,255,255,0.75);
backdrop-filter:blur(12px);

padding:28px;
border-radius:24px;

box-shadow:
0 10px 25px rgba(0,0,0,0.06);

margin-bottom:30px;

animation:fadeBox 1s ease;
}

@keyframes fadeBox{

from{
opacity:0;
transform:translateY(20px);
}

to{
opacity:1;
transform:translateY(0);
}

}

.table-box h3{
margin-bottom:20px;
color:#1e1b4b;
}

table{
width:100%;
border-collapse:collapse;
}

table th{
background:#eef2ff;
padding:15px;
text-align:left;
font-size:14px;
color:#4338ca;
}

table td{
padding:15px;
border-bottom:1px solid #eee;
font-size:14px;
color:#444;
}

table tr:hover{
background:#f8faff;
}

/* BADGES */

.badge{
padding:7px 14px;
border-radius:30px;
font-size:12px;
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

/* RESPONSIVE */

@media(max-width:1200px){

.cards{
grid-template-columns:repeat(2,1fr);
}

}

@media(max-width:768px){

.sidebar{
width:220px;
}

.main{
margin-left:220px;
padding:20px;
}

.cards{
grid-template-columns:1fr;
}

.welcome h1{
font-size:28px;
}

}

</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">

<div class="logo">
Absensi Siswa
<span>SMA N 1 Seputih Mataram</span>
</div>

<div class="menu">

<div class="menu-title">MENU UTAMA</div>

<a href="dashboard_siswa.php" class="active">
Dashboard
</a>

<a href="jadwal_pelajaran.php">
Jadwal Pelajaran
</a>

<a href="riwayat_kehadiran.php">
Riwayat Kehadiran
</a>

<a href="qr_saya.php">
QR Saya
</a>

<div class="menu-title">PENGATURAN</div>

<a href="profil_siswa.php">
Profil Siswa
</a>

<a href="logout.php">Logout</a>
</a>

</div>

</div>

<!-- MAIN -->
<div class="main">

<!-- TOPBAR -->
<div class="topbar">

<h2>Dashboard Siswa</h2>

<div class="profile">
<?= $data['nama'] ?>
</div>

</div>

<!-- WELCOME -->
<div class="welcome">

<h1>Selamat Datang, <?= $data['nama'] ?> 👋</h1>

<p>
Kelas <?= $kelas ?> • Semangat belajar hari ini!
</p>

</div>

<!-- INFO -->
<div class="info-box">

<p><b>Nama:</b> <?= $data['nama'] ?></p>
<p><b>Kelas:</b> <?= $kelas ?></p>
<p><b>NIS:</b> <?= $data['nis'] ?></p>

</div>

<!-- CARDS -->
<div class="cards">

<div class="card">
<h3>Total Hadir</h3>
<h1><?= $hadir ?></h1>
</div>

<div class="card">
<h3>Total Izin</h3>
<h1><?= $izin ?></h1>
</div>

<div class="card">
<h3>Total Sakit</h3>
<h1><?= $sakit ?></h1>
</div>

<div class="card">
<h3>Total Alfa</h3>
<h1><?= $alfa ?></h1>
</div>

</div>

<!-- TABLE -->
<div class="table-box">

<h3>Riwayat Kehadiran Terbaru</h3>

<table>

<tr>
<th>Tanggal</th>
<th>Jam</th>
<th>Status</th>
</tr>

<?php
if(mysqli_num_rows($riwayat) > 0)

while($r = mysqli_fetch_array($riwayat)){

$status = strtolower($r['status']);
?>

<tr>

<td>
<?= date('d-m-Y', strtotime($r['tanggal'])) ?>
</td>

<td><?= $r['jam'] ?></td>

<td>
<span class="badge <?= $status ?>">
<?= $r['status'] ?>
</span>
</td>

</tr>

<?php
}

else{
?>

<tr>
    <td colspan="3" align="center">
        Belum ada absensi hari ini
    </td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>