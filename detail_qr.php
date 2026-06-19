<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nama'])) {
    header("Location: index.php");
    exit;
}

$kelas = $_GET['kelas'];

$data = mysqli_query($conn, "
    SELECT * FROM siswa
    WHERE kelas = '$kelas'
    ORDER BY nama ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>QR Siswa <?= $kelas ?></title>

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

h1{
    margin-bottom:35px;
    text-align:center;
    font-size:38px;
    font-weight:700;
    background:
    linear-gradient(90deg,#4f46e5,#8b5cf6);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.grid{
    display:grid;
    grid-template-columns:
    repeat(auto-fit,minmax(240px,1fr));
    gap:28px;
}

.card{
    position:relative;
    background:rgba(255,255,255,0.78);
    backdrop-filter:blur(14px);
    -webkit-backdrop-filter:blur(14px);
    padding:28px;
    border-radius:30px;
    text-align:center;
    border:1px solid rgba(255,255,255,0.6);
    overflow:hidden;
    transition:0.35s;
    box-shadow:
    0 12px 30px rgba(99,102,241,0.12),
    0 5px 15px rgba(139,92,246,0.08);
    animation:fadeIn 0.7s ease;
}

.card::before{
    content:'';
    position:absolute;
    top:-45px;
    right:-45px;
    width:120px;
    height:120px;
    background:rgba(139,92,246,0.12);
    border-radius:50%;
}

.card::after{
    content:'';
    position:absolute;
    bottom:-40px;
    left:-40px;
    width:110px;
    height:110px;
    background:rgba(99,102,241,0.1);
    border-radius:50%;
}

.card:hover{
    transform:translateY(-8px) scale(1.02);
    box-shadow:
    0 18px 35px rgba(99,102,241,0.22);
}

.card img{
    width:190px;
    height:190px;
    background:white;
    padding:12px;
    border-radius:22px;
    position:relative;
    z-index:2;
    box-shadow:0 8px 18px rgba(0,0,0,0.08);
}

.nama{
    position:relative;
    z-index:2;
    font-weight:700;
    margin-top:18px;
    color:#4f46e5;
    font-size:20px;
}

.kelas{
    position:relative;
    z-index:2;
    color:#6b7280;
    font-size:14px;
    margin-top:6px;
    font-weight:500;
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

    h1{
        font-size:30px;
    }

    .grid{
        grid-template-columns:1fr;
    }

    .card{
        padding:24px;
    }

    .card img{
        width:170px;
        height:170px;
    }

}

</style>
</head>
<body>

<a href="generate_qr.php" class="back">← Kembali</a>

<h1>QR Code Siswa <?= $kelas ?></h1>

<div class="grid">

<?php while($s = mysqli_fetch_array($data)) { ?>

<div class="card">
    <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=<?= $s['id'] ?>">
    <div class="nama"><?= $s['nama'] ?></div>
    <div class="kelas"><?= $s['kelas'] ?></div>
</div>

<?php } ?>

</div>

</body>
</html>