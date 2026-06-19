<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Siswa</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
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
    padding:35px;
    overflow-x:hidden;

    background:
    radial-gradient(circle at top left,#c4b5fd 0%,transparent 25%),
    radial-gradient(circle at bottom right,#67e8f9 0%,transparent 25%),
    linear-gradient(135deg,#eef2ff,#f5f3ff,#ecfeff);

    position:relative;
}

/* BACKGROUND GLOW */

body::before{
    content:'';
    position:fixed;
    width:350px;
    height:350px;
    background:rgba(139,92,246,0.12);
    border-radius:50%;
    top:-100px;
    right:-100px;
    filter:blur(40px);
    animation:float1 8s ease-in-out infinite;
}

body::after{
    content:'';
    position:fixed;
    width:300px;
    height:300px;
    background:rgba(6,182,212,0.10);
    border-radius:50%;
    bottom:-100px;
    left:-100px;
    filter:blur(40px);
    animation:float2 10s ease-in-out infinite;
}

@keyframes float1{
    0%,100%{
        transform:translateY(0px);
    }
    50%{
        transform:translateY(25px);
    }
}

@keyframes float2{
    0%,100%{
        transform:translateY(0px);
    }
    50%{
        transform:translateY(-25px);
    }
}

/* JUDUL */

h1{
    font-size:42px;
    font-weight:800;
    color:#1e1b4b;
    margin-bottom:35px;
    position:relative;
    display:inline-block;
    animation:fadeDown 1s ease;
}

h1::after{
    content:'';
    width:70%;
    height:5px;
    border-radius:20px;
    background:linear-gradient(to right,#4f46e5,#8b5cf6,#06b6d4);
    position:absolute;
    left:0;
    bottom:-10px;
}

@keyframes fadeDown{
    from{
        opacity:0;
        transform:translateY(-20px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* JUDUL KELAS */

.judul-kelas{
    margin:45px 0 20px;
    font-size:30px;
    font-weight:700;
    color:#4338ca;
    position:relative;
    padding-left:18px;
}

.judul-kelas::before{
    content:'';
    width:6px;
    height:80%;
    border-radius:20px;
    background:linear-gradient(#4f46e5,#8b5cf6);
    position:absolute;
    left:0;
    top:50%;
    transform:translateY(-50%);
}

/* GRID */

.grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:24px;
    margin-bottom:25px;
}

/* CARD */

.card{
    position:relative;
    overflow:hidden;

    background:
    linear-gradient(135deg,
    rgba(79,70,229,0.95),
    rgba(139,92,246,0.92));

    backdrop-filter:blur(12px);

    border-radius:28px;
    padding:30px;
    text-decoration:none;
    color:white;

    box-shadow:
    0 12px 30px rgba(79,70,229,0.22);

    transition:0.4s;

    animation:cardFade 1s ease;
}

/* GLOW */

.card::before{
    content:'';
    position:absolute;
    width:150px;
    height:150px;
    background:rgba(255,255,255,0.10);
    border-radius:50%;
    top:-40px;
    right:-40px;
}

.card::after{
    content:'';
    position:absolute;
    width:100px;
    height:100px;
    background:rgba(255,255,255,0.06);
    border-radius:50%;
    bottom:-30px;
    left:-30px;
}

/* ANIMASI MASUK */

@keyframes cardFade{
    from{
        opacity:0;
        transform:translateY(25px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* HOVER */

.card:hover{
    transform:
    translateY(-12px)
    scale(1.03);

    box-shadow:
    0 20px 40px rgba(79,70,229,0.30);
}

/* JUDUL CARD */

.card h2{
    font-size:28px;
    margin-bottom:12px;
    font-weight:700;
    position:relative;
    z-index:2;
}

/* TEXT */

.card p{
    font-size:14px;
    opacity:0.92;
    line-height:1.7;
    position:relative;
    z-index:2;
}

/* EFEK PANAH */

.card span{
    display:inline-block;
    margin-top:18px;
    font-size:14px;
    font-weight:600;
    position:relative;
    z-index:2;
    transition:0.3s;
}

.card:hover span{
    transform:translateX(6px);
}

/* RESPONSIVE */

@media(max-width:1000px){

    .grid{
        grid-template-columns:repeat(2,1fr);
    }

}

@media(max-width:700px){

    body{
        padding:20px;
    }

    .grid{
        grid-template-columns:1fr;
    }

    h1{
        font-size:34px;
    }

    .judul-kelas{
        font-size:24px;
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

.back-icon{
    font-size:18px;
}

</style>
</head>
<body>

<a href="dashboard_admin.php" class="back-card">
    <span class="back-icon">←</span>
    Kembali
</a>

<h1>Data Siswa</h1>

<!-- KELAS X -->
<h2 class="judul-kelas">Kelas X</h2>

<div class="grid">

<?php

$kelasX = [
"X IPA 1",
"X IPA 2",
"X IPA 3",

"X IPS 1",
"X IPS 2",
"X IPS 3"
];

foreach($kelasX as $k){

?>

<a href="detail_kelas.php?kelas=<?= urlencode($k) ?>" class="card">

    <h2><?= $k ?></h2>

    <p>Lihat daftar siswa</p>

</a>

<?php } ?>

</div>


<!-- KELAS XI -->
<h2 class="judul-kelas">Kelas XI</h2>

<div class="grid">

<?php

$kelasXI = [
"XI IPA 1",
"XI IPA 2",
"XI IPA 3",

"XI IPS 1",
"XI IPS 2",
"XI IPS 3"
];

foreach($kelasXI as $k){

?>

<a href="detail_kelas.php?kelas=<?= urlencode($k) ?>" class="card">

    <h2><?= $k ?></h2>

    <p>Lihat daftar siswa</p>

</a>

<?php } ?>

</div>


<!-- KELAS XII -->
<h2 class="judul-kelas">Kelas XII</h2>

<div class="grid">

<?php

$kelasXII = [
"XII IPA 1",
"XII IPA 2",
"XII IPA 3",

"XII IPS 1",
"XII IPS 2",
"XII IPS 3"
];

foreach($kelasXII as $k){

?>

<a href="detail_kelas.php?kelas=<?= urlencode($k) ?>" class="card">

    <h2><?= $k ?></h2>

    <p>Lihat daftar siswa</p>

</a>

<?php } ?>

</div>

</body>
</html>