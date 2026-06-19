<?php
session_start();
include 'koneksi.php';

// Cek login guru
if (!isset($_SESSION['nama'])) {
    header("Location: index.php");
    exit;
}

$nama_guru = $_SESSION['nama'];

/*
Ambil daftar kelas yang diajar guru
*/
$kelas_query = mysqli_query($conn, "
    SELECT DISTINCT kelas
    FROM jadwal
    WHERE nama_guru = '$nama_guru'
    ORDER BY kelas ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Generate QR Siswa</title>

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
    padding:35px;
}

.back{
    display:inline-block;
    margin-bottom:24px;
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

h1{
    margin-bottom:12px;
    font-size:36px;
    font-weight:700;
    background:
    linear-gradient(90deg,#4f46e5,#8b5cf6);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.info{
    color:#6b7280;
    margin-bottom:35px;
    font-size:15px;
    line-height:1.8;
}

.kelas-grid{
    display:grid;
    grid-template-columns:
    repeat(auto-fit,minmax(240px,1fr));
    gap:25px;
}

.kelas-card{
    position:relative;
    display:block;
    background:rgba(255,255,255,0.7);
    border:1px solid rgba(255,255,255,0.5);
    padding:30px;
    border-radius:28px;
    text-decoration:none;
    color:#222;
    transition:0.35s;
    overflow:hidden;
    text-align:center;
    backdrop-filter:blur(10px);
    -webkit-backdrop-filter:blur(10px);
    box-shadow:
    0 10px 25px rgba(99,102,241,0.08),
    0 5px 12px rgba(139,92,246,0.05);
}

.kelas-card::before{
    content:'';
    position:absolute;
    top:-45px;
    right:-45px;
    width:120px;
    height:120px;
    background:rgba(139,92,246,0.12);
    border-radius:50%;
}

.kelas-card::after{
    content:'';
    position:absolute;
    bottom:-40px;
    left:-40px;
    width:110px;
    height:110px;
    background:rgba(99,102,241,0.1);
    border-radius:50%;
}

.kelas-card:hover{
    transform:translateY(-8px) scale(1.02);
    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);
    color:white;
    box-shadow:
    0 18px 35px rgba(99,102,241,0.25);
}

.kelas-card h2{
    position:relative;
    z-index:2;
    font-size:32px;
    margin-bottom:10px;
    font-weight:700;
}

.kelas-card p{
    position:relative;
    z-index:2;
    font-size:14px;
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
        padding:20px;
    }

    .container{
        padding:24px;
    }

    h1{
        font-size:30px;
    }

    .kelas-grid{
        grid-template-columns:1fr;
    }

    .kelas-card{
        padding:25px;
    }

}

</style>
</head>
<body>

<a href="dashboard_guru.php" class="back">← Kembali ke Dashboard</a>

<div class="container">

<h1>Generate QR Siswa</h1>
<p class="info">
Guru: <?= $nama_guru ?><br>
Pilih kelas untuk melihat QR Code siswa.
</p>

<div class="kelas-grid">

<?php while($k = mysqli_fetch_array($kelas_query)) { ?>

<a
    href="detail_qr.php?kelas=<?= urlencode($k['kelas']) ?>"
    class="kelas-card"
>
    <h2><?= $k['kelas'] ?></h2>
    <p>Lihat QR Code Siswa</p>
</a>

<?php } ?>

</div>

</div>

</body>
</html>