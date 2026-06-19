<?php
session_start();
include 'koneksi.php';

// Cek login guru
if (!isset($_SESSION['nama'])) {
    header("Location: index.php");
    exit;
}

$nama_guru = $_SESSION['nama'];

// Ambil kelas yang diajar guru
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
<title>Rekap Kehadiran Guru</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Outfit', sans-serif;
}

body{
    min-height:100vh;
    padding:35px;
    position:relative;
    overflow-x:hidden;

    background:
    radial-gradient(circle at top left, rgba(139,92,246,0.15), transparent 35%),
    radial-gradient(circle at bottom right, rgba(99,102,241,0.18), transparent 35%),
    linear-gradient(135deg,#f5f3ff,#eef2ff,#e0e7ff);
}

/* Background Decoration */
body::before{
    content:'';
    position:absolute;
    width:320px;
    height:320px;
    background:rgba(139,92,246,0.12);
    border-radius:50%;
    top:-120px;
    left:-90px;
    filter:blur(70px);
}

body::after{
    content:'';
    position:absolute;
    width:280px;
    height:280px;
    background:rgba(99,102,241,0.10);
    border-radius:50%;
    bottom:-120px;
    right:-80px;
    filter:blur(70px);
}

.back{
    position:relative;
    z-index:2;

    display:inline-block;
    margin-bottom:25px;

    text-decoration:none;
    color:white;

    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);

    padding:12px 20px;
    border-radius:16px;

    font-weight:600;
    transition:0.3s;

    box-shadow:
    0 10px 20px rgba(99,102,241,0.20);
}

.back:hover{
    transform:translateY(-3px);
    box-shadow:
    0 15px 25px rgba(99,102,241,0.30);
}

.container{
    position:relative;
    z-index:2;

    background:rgba(255,255,255,0.7);
    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    padding:35px;
    border-radius:35px;

    border:1px solid rgba(255,255,255,0.6);

    box-shadow:
    0 15px 35px rgba(99,102,241,0.12),
    0 5px 15px rgba(139,92,246,0.08);

    animation:fadeIn 0.8s ease;
}

.container::before{
    content:'';
    position:absolute;
    width:150px;
    height:150px;
    background:rgba(139,92,246,0.08);
    border-radius:50%;
    top:-50px;
    right:-50px;
}

.container::after{
    content:'';
    position:absolute;
    width:120px;
    height:120px;
    background:rgba(99,102,241,0.08);
    border-radius:50%;
    bottom:-40px;
    left:-40px;
}

h1{
    position:relative;
    z-index:2;

    margin-bottom:12px;

    font-size:40px;
    font-weight:700;

    background:
    linear-gradient(90deg,#4f46e5,#8b5cf6);

    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.info{
    position:relative;
    z-index:2;

    color:#6b7280;
    margin-bottom:35px;

    font-size:15px;
    line-height:1.8;
}

.grid{
    position:relative;
    z-index:2;

    display:grid;
    grid-template-columns:
    repeat(auto-fit,minmax(240px,1fr));

    gap:25px;
}

.card{
    position:relative;

    display:block;

    background:rgba(255,255,255,0.65);

    border:1px solid rgba(255,255,255,0.5);

    padding:30px;
    border-radius:28px;

    text-decoration:none;
    color:#222;

    transition:0.35s;
    overflow:hidden;
    text-align:center;

    box-shadow:
    0 10px 25px rgba(99,102,241,0.08);
}

.card::before{
    content:'';
    position:absolute;
    top:-40px;
    right:-40px;
    width:120px;
    height:120px;
    background:rgba(139,92,246,0.10);
    border-radius:50%;
}

.card::after{
    content:'';
    position:absolute;
    bottom:-35px;
    left:-35px;
    width:100px;
    height:100px;
    background:rgba(99,102,241,0.08);
    border-radius:50%;
}

.card:hover{
    transform:translateY(-8px) scale(1.02);

    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);

    color:white;

    box-shadow:
    0 18px 35px rgba(99,102,241,0.22);
}

.card h2{
    position:relative;
    z-index:2;

    font-size:30px;
    margin-bottom:10px;
    font-weight:700;
}

.card p{
    position:relative;
    z-index:2;

    font-size:14px;
    opacity:0.9;
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(30px) scale(0.96);
    }
    to{
        opacity:1;
        transform:translateY(0) scale(1);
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
        font-size:32px;
    }

    .grid{
        grid-template-columns:1fr;
    }

}

</style>
</head>
<body>

<a href="dashboard_guru.php" class="back">← Kembali ke Dashboard</a>

<div class="container">

<h1>Rekap Kehadiran</h1>

<p class="info">
Guru: <?= htmlspecialchars($nama_guru) ?><br>
Pilih kelas untuk melihat rekap kehadiran siswa.
</p>

<div class="grid">

<?php while($k = mysqli_fetch_array($kelas_query)) { ?>

<a
    href="detail_rekap_guru.php?kelas=<?= urlencode($k['kelas']) ?>"
    class="card"
>
    <h2><?= htmlspecialchars($k['kelas']) ?></h2>
    <p>Lihat Rekap Kehadiran</p>
</a>

<?php } ?>

</div>

</div>

</body>
</html>