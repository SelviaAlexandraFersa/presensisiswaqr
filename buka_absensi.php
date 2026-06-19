<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nama'])) {
    header("Location: index.php");
    exit;
}

$nama_guru = $_SESSION['nama'];

/*
Ambil daftar kelas yang diajar guru yang login
DISTINCT agar kelas tidak muncul berulang
*/
$data = mysqli_query($conn,
"SELECT DISTINCT kelas
FROM jadwal
WHERE nama_guru='$nama_guru'
ORDER BY kelas ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buka Absensi</title>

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
    linear-gradient(135deg,#eef2ff,#ede9fe,#ddd6fe);
    padding:40px;
}

h1{
    font-size:38px;
    font-weight:700;
    margin-bottom:35px;
    text-align:center;
    background:
    linear-gradient(90deg,#4f46e5,#8b5cf6);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.grid{
    width:100%;
    max-width:1200px;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:25px;
}

.card{
    position:relative;
    background:rgba(255,255,255,0.78);
    backdrop-filter:blur(14px);
    -webkit-backdrop-filter:blur(14px);
    padding:30px;
    border-radius:28px;
    text-decoration:none;
    color:#222;
    border:1px solid rgba(255,255,255,0.6);
    box-shadow:
    0 12px 30px rgba(99,102,241,0.12),
    0 5px 15px rgba(139,92,246,0.08);
    transition:0.35s;
    overflow:hidden;
    animation:fadeIn 0.7s ease;
}

.card::before{
    content:'';
    position:absolute;
    top:-50px;
    right:-50px;
    width:140px;
    height:140px;
    background:rgba(139,92,246,0.12);
    border-radius:50%;
}

.card::after{
    content:'';
    position:absolute;
    bottom:-40px;
    left:-40px;
    width:120px;
    height:120px;
    background:rgba(99,102,241,0.1);
    border-radius:50%;
}

.card:hover{
    transform:translateY(-8px) scale(1.02);
    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);
    color:white;
    box-shadow:
    0 18px 35px rgba(99,102,241,0.25);
}

.card h2{
    position:relative;
    z-index:2;
    margin-bottom:12px;
    font-size:30px;
    font-weight:700;
}

.card p{
    position:relative;
    z-index:2;
    font-size:15px;
    opacity:0.9;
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
        padding:25px;
    }

    h1{
        font-size:30px;
    }

    .grid{
        grid-template-columns:1fr;
    }

    .card{
        padding:25px;
    }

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

<a href="dashboard_guru.php" class="back-card">
    <span class="back-icon">←</span>
    Kembali
</a>

<h1>Buka Absensi</h1>

<div class="grid">

<?php while($d = mysqli_fetch_array($data)) { ?>

<a href="input_absensi.php?kelas=<?= urlencode($d['kelas']) ?>" class="card">
    <h2><?= $d['kelas'] ?></h2>
    <p>Input Kehadiran Siswa</p>
</a>

<?php } ?>

</div>

</body>
</html>