<?php
session_start();
include 'koneksi.php';

date_default_timezone_set('Asia/Jakarta');

if(!isset($_SESSION['nama'])){
    header("Location: index.php");
    exit;
}

$namaGuru = $_SESSION['nama'];
$today = date('Y-m-d');
$hariIni = date('l');

/* =========================
   KONVERSI HARI
========================= */

$hariIndonesia = [
    'Sunday' => 'Minggu',
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu'
];

$hari = $hariIndonesia[$hariIni];

/* =========================
   JADWAL HARI INI
========================= */

$jadwalHariIni = mysqli_query($conn,"
SELECT * FROM jadwal
WHERE nama_guru='$namaGuru'
AND hari='$hari'
ORDER BY jam_mulai ASC
");

/* =========================
   HITUNG JADWAL HARI INI
========================= */

$totalJadwal = mysqli_num_rows($jadwalHariIni);

/* =========================
   HITUNG KELAS DIAMPU
========================= */

$kelasDiampu = mysqli_num_rows(mysqli_query($conn,"
SELECT DISTINCT kelas
FROM jadwal
WHERE nama_guru='$namaGuru'
"));

/* =========================
   SISWA HADIR HARI INI
========================= */

$siswaHadir = mysqli_num_rows(mysqli_query($conn,"
SELECT absensi.*
FROM absensi
JOIN siswa ON absensi.siswa_id=siswa.id
JOIN jadwal ON siswa.kelas=jadwal.kelas
WHERE jadwal.nama_guru='$namaGuru'
AND absensi.tanggal='$today'
AND LOWER(absensi.status)='hadir'
"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Guru</title>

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
    background:linear-gradient(135deg,#eef2ff,#f5f3ff,#ecfeff);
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
    background:linear-gradient(180deg,#1e1b4b,#312e81,#4f46e5);
    color:white;
    padding:25px;
    position:fixed;
    box-shadow:8px 0 30px rgba(79,70,229,0.25);
    overflow-y:auto;
    animation:slideSidebar 0.8s ease;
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
    font-size:26px;
    font-weight:700;
    margin-bottom:45px;
    line-height:1.3;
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
    transition:0.3s;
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
    background:rgba(255,255,255,0.12);
    transition:0.4s;
}

.menu a:hover::before{
    left:0;
}

.menu a:hover{
    transform:translateX(5px);
    background:rgba(255,255,255,0.10);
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
    background:linear-gradient(to right,#4f46e5,#8b5cf6);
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
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    font-weight:600;
    color:#4f46e5;
    transition:0.3s;
    cursor:pointer;
}

.profile:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 25px rgba(79,70,229,0.2);
}

/* WELCOME */

.welcome{
    background:linear-gradient(135deg,#4f46e5,#6366f1,#8b5cf6);
    color:white;
    padding:38px;
    border-radius:28px;
    margin-bottom:35px;
    position:relative;
    overflow:hidden;
    box-shadow:0 15px 35px rgba(79,70,229,0.35);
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

/* CARDS */

.cards{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:22px;
    margin-bottom:35px;
}

.card{
    background:rgba(255,255,255,0.75);
    backdrop-filter:blur(12px);
    padding:28px;
    border-radius:24px;
    box-shadow:0 10px 25px rgba(0,0,0,0.06);
    transition:0.35s;
    position:relative;
    overflow:hidden;
}

.card::before{
    content:'';
    position:absolute;
    width:100%;
    height:5px;
    left:0;
    top:0;
    background:linear-gradient(to right,#4f46e5,#8b5cf6,#06b6d4);
}

.card:hover{
    transform:translateY(-10px) scale(1.02);
    box-shadow:0 18px 35px rgba(79,70,229,0.18);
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
    box-shadow:0 10px 25px rgba(0,0,0,0.06);
    margin-bottom:30px;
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

.btn{
    display:inline-block;
    background:linear-gradient(to right,#4f46e5,#7c3aed);
    color:white;
    padding:14px 22px;
    border-radius:14px;
    text-decoration:none;
    margin-top:15px;
    font-size:14px;
    transition:0.3s;
}

.btn:hover{
    transform:translateY(-3px);
}

.status{
    padding:7px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:600;
    color:white;
}

.berlangsung{
    background:#22c55e;
}

.datang{
    background:#f59e0b;
}

.selesai{
    background:#6366f1;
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
        Absensi Guru
        <span>SMA N 1 Seputih Mataram</span>
    </div>

    <div class="menu">

        <div class="menu-title">MENU UTAMA</div>

        <a href="#" class="active">Dashboard</a>

        <div class="menu-title">AKADEMIK</div>

        <a href="jadwal_guru.php">Jadwal Mengajar</a>
        <a href="buka_absensi.php">Buka Absensi</a>
        <a href="generate_qr.php">Generate QR</a>
        <a href="scan_qr.php">Scan QR</a>
        <a href="rekap_guru.php">Rekap Kehadiran</a>

        <div class="menu-title">PENGATURAN</div>

        <a href="profil_guru.php">Profil Guru</a>
        <a href="logout.php">Logout</a>

    </div>

</div>

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">

        <h2>Dashboard Guru</h2>

        <div class="profile">
            👨‍🏫 <?= $namaGuru ?>
        </div>

    </div>

    <!-- WELCOME -->
    <div class="welcome">

        <h1>
            Selamat Datang,
            <?= $namaGuru ?> 👋
        </h1>

        <p>
            Kelola absensi siswa dan jadwal mengajar
            dengan mudah dan cepat.
        </p>

    </div>

    <!-- CARDS -->
    <div class="cards">

        <div class="card">
            <h3>Jadwal Hari Ini</h3>
            <h1><?= $totalJadwal ?></h1>
        </div>

        <div class="card">
            <h3>Kelas Diampu</h3>
            <h1><?= $kelasDiampu ?></h1>
        </div>

        <div class="card">
            <h3>Siswa Hadir Hari Ini</h3>
            <h1><?= $siswaHadir ?></h1>
        </div>

    </div>

    <!-- JADWAL -->
    <div class="table-box">

        <h3>Jadwal Mengajar Hari Ini</h3>

        <table>

            <tr>
                <th>Jam</th>
                <th>Kelas</th>
                <th>Mapel</th>
                <th>Status</th>
            </tr>

            <?php
            mysqli_data_seek($jadwalHariIni, 0);

            if(mysqli_num_rows($jadwalHariIni) > 0){

            while($j = mysqli_fetch_array($jadwalHariIni)){

            $jamSekarang = date('H:i:s');

            $status = "Akan Datang";
            $classStatus = "datang";

            if($jamSekarang >= $j['jam_mulai'] && $jamSekarang <= $j['jam_selesai']){
                $status = "Berlangsung";
                $classStatus = "berlangsung";
            }
            elseif($jamSekarang > $j['jam_selesai']){
                $status = "Selesai";
                $classStatus = "selesai";
            }
            ?>

            <tr>

                <td>
                    <?= substr($j['jam_mulai'],0,5) ?>
                    -
                    <?= substr($j['jam_selesai'],0,5) ?>
                </td>

                <td><?= $j['kelas'] ?></td>

                <td><?= $j['mapel'] ?></td>

                <td>
                    <span class="status <?= $classStatus ?>">
                        <?= $status ?>
                    </span>
                </td>

            </tr>

            <?php
            }

            }else{
            ?>

            <tr>
                <td colspan="4" align="center">
                    Tidak ada jadwal hari ini
                </td>
            </tr>

            <?php } ?>

        </table>

    </div>

    <!-- QR ABSENSI -->
    <div class="table-box">

        <h3>Buka Presensi Siswa</h3>

        <p>
            Guru dapat membuka sesi absensi dan
            generate QR untuk siswa.
        </p>

        <a href="generate_qr.php" class="btn">
            Generate QR Absensi
        </a>

    </div>

</div>

</body>
</html>