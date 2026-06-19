<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['nama'])){
    header("Location: index.php");
    exit;
}

$nama = $_SESSION['nama'];

$siswa = mysqli_query($conn,"
SELECT siswa.*, users.username
FROM siswa
LEFT JOIN users
ON siswa.nama = users.nama
WHERE siswa.nama='$nama'
");

$data = mysqli_fetch_array($siswa);


/* FOTO SISWA */

$foto = "assets/img/default.png";

if($data['nama'] == "Ahmad Fauzi"){
    $foto = "assets/img/ahmad.jpeg";
}
elseif($data['nama'] == "Eka Saputra"){
    $foto = "assets/img/eka.jpeg";
}
elseif($data['nama'] == "Citra Lestari"){
    $foto = "assets/img/citra.jpeg";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Profil Siswa</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Outfit',sans-serif;
}

body{
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
padding:30px;
position:relative;
overflow:hidden;

background:
radial-gradient(circle at top left,
rgba(99,102,241,.15),
transparent 35%),

radial-gradient(circle at bottom right,
rgba(139,92,246,.15),
transparent 35%),

linear-gradient(135deg,#eef2ff,#f5f3ff,#ecfeff);
}

/* blur background decoration */
body::before{
content:'';
position:absolute;
width:350px;
height:350px;
border-radius:50%;
background:rgba(99,102,241,.12);
top:-120px;
left:-100px;
filter:blur(80px);
}

body::after{
content:'';
position:absolute;
width:300px;
height:300px;
border-radius:50%;
background:rgba(168,85,247,.10);
bottom:-120px;
right:-80px;
filter:blur(80px);
}

.card{
width:900px;
max-width:95%;

background:rgba(255,255,255,.75);
backdrop-filter:blur(18px);
-webkit-backdrop-filter:blur(18px);

border-radius:30px;
overflow:hidden;

box-shadow:
0 20px 45px rgba(99,102,241,.15),
0 10px 25px rgba(139,92,246,.10);

animation:fadeIn .8s ease;
position:relative;
z-index:2;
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

/* HEADER */
.header{
background:
linear-gradient(135deg,#4f46e5,#6366f1,#8b5cf6);

padding:40px;
text-align:center;
color:white;
position:relative;
overflow:hidden;
}

.header::before{
content:'';
position:absolute;
width:250px;
height:250px;
background:rgba(255,255,255,.08);
border-radius:50%;
top:-100px;
right:-80px;
}

.header::after{
content:'';
position:absolute;
width:180px;
height:180px;
background:rgba(255,255,255,.06);
border-radius:50%;
bottom:-80px;
left:-60px;
}

.header h1{
font-size:30px;
margin-top:15px;
font-weight:700;
}

.header p{
opacity:.9;
font-size:14px;
}

/* FOTO */
.foto{
width:150px;
height:150px;
margin:auto;
border-radius:50%;
overflow:hidden;

border:6px solid rgba(255,255,255,.4);

box-shadow:
0 15px 35px rgba(0,0,0,.15);
}

.foto img{
width:100%;
height:100%;
object-fit:cover;
}

/* CONTENT */
.content{
padding:35px;
}

/* FIX GRID (biar nggak dobel nested kacau) */
.grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:18px;
}

/* ITEM CARD */
.item{
background:
linear-gradient(135deg,#f8faff,#eef2ff);

padding:18px 20px;

border-radius:18px;

border:1px solid #e0e7ff;

transition:.3s;
}

.item:hover{
transform:translateY(-4px);
box-shadow:0 12px 25px rgba(99,102,241,.10);
}

.label{
font-size:13px;
color:#6b7280;
margin-bottom:6px;
}

.value{
font-size:16px;
font-weight:600;
color:#1e1b4b;
}

/* BUTTON */
.btn{
display:inline-block;
margin-top:25px;

padding:14px 26px;

background:linear-gradient(135deg,#4f46e5,#7c3aed);
color:white;

text-decoration:none;
font-weight:600;

border-radius:14px;

transition:.3s;

box-shadow:0 10px 20px rgba(79,70,229,.20);
}

.btn:hover{
transform:translateY(-3px);
box-shadow:0 15px 25px rgba(79,70,229,.25);
}

.center{
text-align:center;
margin-top:25px;
}

/* RESPONSIVE */
@media(max-width:768px){

.grid{
grid-template-columns:1fr;
}

.header h1{
font-size:24px;
}

}

</style>
</head>
<body>

<div class="card">

    <div class="header">

        <div class="foto">
            <img src="<?= $foto ?>" alt="Foto Siswa">
        </div>

        <h1><?= $data['nama'] ?></h1>

        <p>Siswa SMA N 1 Seputih Mataram</p>

    </div>

    <div class="content">

        <div class="grid">

            <div class="item">
                <div class="label">Nama Lengkap</div>
                <div class="value"><?= $data['nama'] ?></div>
            </div>

            <div class="item">
                <div class="label">NIS</div>
                <div class="value"><?= $data['nis'] ?></div>
            </div>

            <div class="item">
                <div class="label">Kelas</div>
                <div class="value"><?= $data['kelas'] ?></div>
            </div>

            <div class="item">
                <div class="label">Jenis Kelamin</div>
                <div class="value"><?= $data['jk'] ?></div>
            </div>

            <div class="item">
                <div class="label">Alamat</div>
                <div class="value"><?= $data['alamat'] ?></div>
            </div>

            <div class="item">
                <div class="label">Username</div>
                <div class="value"><?= $data['username'] ?></div>
            </div>

        </div>

<div class="center">

<a href="dashboard_siswa.php" class="btn">
← Kembali ke Dashboard
</a>

</div>

</div>

</div>

</body>
</html>