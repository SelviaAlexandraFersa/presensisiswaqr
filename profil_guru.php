<?php
session_start();
include 'koneksi.php';

$nama = $_SESSION['nama'];


$data = mysqli_query($conn,"
SELECT * FROM guru
WHERE nama='$nama'
");

$g = mysqli_fetch_array($data);



$foto = "assets/img/Guru.jpeg";

if($g['nama'] == "Budi Santoso"){
    $foto = "assets/img/Guru.jpeg";
}
elseif($g['nama'] == "Maya Sari, S.Pd"){
    $foto = "assets/img/maya.jpeg";
}
elseif($g['nama'] == "Andi Wijaya, S.Pd"){
    $foto = "assets/img/andi.jpeg";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil Guru</title>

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
    padding:40px;
    overflow-x:hidden;
    position:relative;

    background:
    radial-gradient(circle at top left,
    rgba(99,102,241,.15),
    transparent 30%),

    radial-gradient(circle at bottom right,
    rgba(139,92,246,.15),
    transparent 30%),

    linear-gradient(
    135deg,
    #eef2ff,
    #f5f3ff,
    #f8fafc
    );
}

/* grid background */

body::before{
    content:'';
    position:fixed;
    inset:0;

    background-image:
    linear-gradient(
    rgba(99,102,241,.03) 1px,
    transparent 1px),

    linear-gradient(
    90deg,
    rgba(99,102,241,.03) 1px,
    transparent 1px);

    background-size:40px 40px;
    z-index:-2;
}

body::after{
    content:'';
    position:fixed;

    width:350px;
    height:350px;

    border-radius:50%;

    background:
    rgba(99,102,241,.12);

    filter:blur(90px);

    top:-120px;
    left:-100px;

    z-index:-1;
}

.container{
    max-width:1200px;
    margin:auto;
}

/* tombol kembali */

.back-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;

    text-decoration:none;
    color:white;

    background:
    linear-gradient(
    135deg,
    #6366f1,
    #8b5cf6
    );

    padding:13px 22px;
    border-radius:14px;

    font-weight:600;

    margin-bottom:25px;

    transition:.3s;

    box-shadow:
    0 10px 20px rgba(99,102,241,.20);
}

.back-btn:hover{
    transform:translateY(-3px);

    box-shadow:
    0 15px 25px rgba(99,102,241,.30);
}

/* profile */

.profile-card{
    position:relative;
    overflow:hidden;

    background:
    linear-gradient(
    135deg,
    rgba(238,242,255,.96),
    rgba(245,243,255,.96)
    );

    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    border:1px solid rgba(99,102,241,.10);

    border-radius:35px;

    padding:40px;

    display:flex;
    align-items:center;
    gap:40px;

    box-shadow:
    0 20px 40px rgba(79,70,229,.10),
    0 8px 20px rgba(139,92,246,.08);

    margin-bottom:30px;
}

.profile-card::before{
    content:'';
    position:absolute;

    width:280px;
    height:280px;

    border-radius:50%;

    background:
    rgba(99,102,241,.08);

    top:-120px;
    right:-100px;
}

.profile-card::after{
    content:'';
    position:absolute;

    width:180px;
    height:180px;

    border-radius:50%;

    background:
    rgba(168,85,247,.08);

    bottom:-70px;
    left:-70px;
}

/* foto */

.photo{
    position:relative;
    z-index:2;
}

.photo img{
    width:190px;
    height:190px;

    object-fit:cover;

    border-radius:50%;

    padding:6px;

    background:
    linear-gradient(
    135deg,
    #6366f1,
    #8b5cf6,
    #a855f7
    );

    box-shadow:
    0 15px 35px rgba(99,102,241,.20);
}

/* info */

.info{
    flex:1;
    position:relative;
    z-index:2;
}

.info h1{
    font-size:40px;
    font-weight:700;

    margin-bottom:10px;

    background:
    linear-gradient(
    90deg,
    #4338ca,
    #8b5cf6
    );

    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.role{
    display:inline-block;

    background:
    linear-gradient(
    135deg,
    #6366f1,
    #8b5cf6
    );

    color:white;

    padding:10px 18px;

    border-radius:30px;

    font-size:14px;
    font-weight:600;

    margin-bottom:20px;

    box-shadow:
    0 8px 18px rgba(99,102,241,.20);
}

.bio{
    color:#64748b;
    line-height:1.8;
    margin-bottom:25px;
    max-width:700px;
}

/* detail */

.detail-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:18px;
}

.detail-box{
    background:
    linear-gradient(
    135deg,
    #f8faff,
    #eef2ff
    );

    padding:20px;

    border-radius:18px;

    border:1px solid #dbeafe;

    transition:.3s;
}

.detail-box:hover{
    transform:translateY(-4px);

    box-shadow:
    0 10px 25px rgba(99,102,241,.10);
}

.label{
    font-size:13px;
    color:#94a3b8;
    margin-bottom:6px;
}

.value{
    font-size:16px;
    font-weight:600;
    color:#1e293b;
}

/* statistik */

.stats{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:22px;
}

.stat-card{
    position:relative;
    overflow:hidden;

    background:
    linear-gradient(
    135deg,
    #eef2ff,
    #f5f3ff
    );

    border:1px solid rgba(99,102,241,.10);

    padding:28px;

    border-radius:24px;

    text-align:center;

    box-shadow:
    0 12px 25px rgba(79,70,229,.08);

    transition:.3s;
}

.stat-card::before{
    content:'';
    position:absolute;

    width:120px;
    height:120px;

    border-radius:50%;

    background:
    rgba(99,102,241,.06);

    top:-40px;
    right:-40px;
}

.stat-card:hover{
    transform:translateY(-6px);
}

.stat-card h3{
    font-size:14px;
    color:#64748b;
    margin-bottom:10px;
}

.stat-card h1{
    font-size:40px;
    font-weight:700;

    background:
    linear-gradient(
    135deg,
    #4f46e5,
    #8b5cf6
    );

    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

/* responsive */

@media(max-width:900px){

    .profile-card{
        flex-direction:column;
        text-align:center;
    }

    .detail-grid{
        grid-template-columns:1fr;
    }

    .stats{
        grid-template-columns:1fr;
    }

    .info h1{
        font-size:32px;
    }

    .photo img{
        width:160px;
        height:160px;
    }
}

</style>
</head>
<body>

<div class="container">

<a href="dashboard_guru.php" class="back-btn">
← Kembali
</a>

<div class="profile-card">

<div class="photo">
<img src="<?= $foto ?>">
</div>

<div class="info">

<?php

$foto = "assets/img/Guru.jpeg";

if($g['nama'] == "Budi Santoso"){
    $foto = "assets/img/Guru.jpeg";
}
elseif($g['nama'] == "Maya Putri"){
    $foto = "assets/img/maya.jpeg";
}
elseif($g['nama'] == "Andi Saputra"){
    $foto = "assets/img/andi.jpeg";
}

?>

<div class="info">

<h1><?= $g['nama']; ?></h1>

<div class="role">
Guru <?= $g['mapel']; ?>
</div>

<p class="bio">
Guru pengampu <?= $g['mapel']; ?> di SMA Negeri 1 Seputih Mataram.
Aktif mengajar dan membimbing siswa dalam kegiatan belajar mengajar di sekolah.
</p>

<div class="detail-grid">

<div class="detail-box">
<div class="label">NIP</div>
<div class="value"><?= $g['nip']; ?></div>
</div>

<div class="detail-box">
<div class="label">Mata Pelajaran</div>
<div class="value"><?= $g['mapel']; ?></div>
</div>

<div class="detail-box">
<div class="label">No HP</div>
<div class="value"><?= $g['no_hp']; ?></div>
</div>

<div class="detail-box">
<div class="label">Alamat</div>
<div class="value"><?= $g['alamat']; ?></div>
</div>

</div>
</div>
</div>

<div class="stats">

<div class="stat-card">
<h3>Total Mengajar</h3>
<h1>24</h1>
</div>

<div class="stat-card">
<h3>Kelas Diampu</h3>
<h1>6</h1>
</div>

<div class="stat-card">
<h3>Status</h3>
<h1>Aktif</h1>
</div>

</div>

</div>

</body>
</html>