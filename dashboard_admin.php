<?php
include 'koneksi.php';

date_default_timezone_set('Asia/Jakarta');

$today = date('Y-m-d');

/* =========================
   TOTAL SISWA
========================= */
$totalSiswa = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM siswa"));

/* =========================
   TOTAL GURU
========================= */
$totalGuru = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM guru"));

/* =========================
   TOTAL KELAS
========================= */
$totalKelas = mysqli_num_rows(mysqli_query($conn,
"SELECT DISTINCT kelas FROM siswa"));

/* =========================
   HADIR HARI INI
========================= */
$hadirHariIni = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM absensi
WHERE tanggal='$today'
AND LOWER(status)='hadir'"));

/* =========================
   ABSENSI TERBARU
========================= */

$absensiTerbaru = mysqli_query($conn,"
SELECT absensi.*, siswa.nama, siswa.kelas
FROM absensi
JOIN siswa ON absensi.siswa_id=siswa.id
WHERE absensi.tanggal='$today'
ORDER BY absensi.id DESC
LIMIT 5
");

/* =========================
   AKTIVITAS HARI INI
========================= */
$aktivitas = mysqli_query($conn,"
SELECT absensi.*, siswa.nama
FROM absensi
JOIN siswa ON absensi.siswa_id=siswa.id
WHERE DATE(absensi.tanggal)='$today'
ORDER BY absensi.jam DESC
LIMIT 3
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background:
    radial-gradient(circle at top left,#c4b5fd 0%,transparent 25%),
    radial-gradient(circle at bottom right,#67e8f9 0%,transparent 25%),
    linear-gradient(135deg,#eef2ff,#f5f3ff,#ecfeff);
    display:flex;
    overflow-x:hidden;
    min-height:100vh;
    position:relative;
}

/* ANIMASI BACKGROUND */

body::before{
    content:'';
    position:fixed;
    width:500px;
    height:500px;
    background:rgba(139,92,246,0.12);
    border-radius:50%;
    top:-200px;
    right:-120px;
    filter:blur(40px);
    animation:float1 8s ease-in-out infinite;
}

body::after{
    content:'';
    position:fixed;
    width:400px;
    height:400px;
    background:rgba(6,182,212,0.10);
    border-radius:50%;
    bottom:-180px;
    left:-100px;
    filter:blur(40px);
    animation:float2 10s ease-in-out infinite;
}

@keyframes float1{
    0%,100%{
        transform:translateY(0px);
    }
    50%{
        transform:translateY(30px);
    }
}

@keyframes float2{
    0%,100%{
        transform:translateY(0px);
    }
    50%{
        transform:translateY(-30px);
    }
}

/* SCROLLBAR */

::-webkit-scrollbar{
    width:8px;
}

::-webkit-scrollbar-thumb{
    background:linear-gradient(#8b5cf6,#4f46e5);
    border-radius:20px;
}

/* SIDEBAR */

.sidebar{
    width:270px;
    height:100vh;
    background:
    linear-gradient(180deg,
    rgba(30,27,75,0.97),
    rgba(49,46,129,0.97),
    rgba(79,70,229,0.97));
    color:white;
    padding:28px 22px;
    position:fixed;
    overflow-y:auto;
    box-shadow:10px 0 35px rgba(79,70,229,0.25);
    backdrop-filter:blur(14px);
    z-index:999;
    animation:sidebarShow 1s ease;
}

.sidebar::before{
    content:'';
    position:absolute;
    width:230px;
    height:230px;
    background:rgba(255,255,255,0.06);
    border-radius:50%;
    top:-100px;
    left:-70px;
}

.sidebar::after{
    content:'';
    position:absolute;
    width:180px;
    height:180px;
    background:rgba(255,255,255,0.04);
    border-radius:50%;
    bottom:-60px;
    right:-60px;
}

@keyframes sidebarShow{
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
    font-size:34px;
    font-weight:800;
    margin-bottom:45px;
    line-height:1.1;
    position:relative;
    z-index:2;
}

.logo span{
    display:block;
    font-size:13px;
    font-weight:500;
    opacity:0.8;
    margin-top:8px;
    letter-spacing:0.5px;
}

.menu-title{
    font-size:11px;
    opacity:0.6;
    margin:28px 0 12px;
    letter-spacing:1px;
    text-transform:uppercase;
    position:relative;
    z-index:2;
}

.menu a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:15px 18px;
    color:white;
    text-decoration:none;
    border-radius:16px;
    margin-bottom:10px;
    transition:0.35s;
    font-size:14px;
    font-weight:500;
    position:relative;
    overflow:hidden;
    z-index:2;
}

.menu a::before{
    content:'';
    position:absolute;
    width:0%;
    height:100%;
    left:0;
    top:0;
    background:linear-gradient(to right,
    rgba(255,255,255,0.18),
    rgba(255,255,255,0.05));
    transition:0.4s;
}

.menu a:hover::before{
    width:100%;
}

.menu a:hover{
    transform:translateX(6px);
}

.active{
    background:rgba(255,255,255,0.14);
    box-shadow:0 8px 20px rgba(0,0,0,0.18);
}

/* MAIN */

.main{
    margin-left:270px;
    width:100%;
    padding:35px;
    animation:fadeMain 1s ease;
}

@keyframes fadeMain{
    from{
        opacity:0;
        transform:translateY(25px);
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
    font-size:38px;
    color:#1e1b4b;
    font-weight:800;
    position:relative;
}

.topbar h2::after{
    content:'';
    width:85px;
    height:5px;
    border-radius:20px;
    background:linear-gradient(to right,#4f46e5,#8b5cf6,#06b6d4);
    position:absolute;
    left:0;
    bottom:-12px;
}

.profile{
    background:rgba(255,255,255,0.7);
    backdrop-filter:blur(15px);
    padding:14px 22px;
    border-radius:18px;
    font-weight:700;
    color:#4f46e5;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    transition:0.35s;
    cursor:pointer;
}

.profile:hover{
    transform:translateY(-4px);
    box-shadow:0 18px 30px rgba(79,70,229,0.22);
}

/* WELCOME */

.welcome{
    background:
    linear-gradient(135deg,#4f46e5,#6366f1,#8b5cf6);
    color:white;
    padding:40px;
    border-radius:30px;
    margin-bottom:35px;
    position:relative;
    overflow:hidden;
    box-shadow:0 18px 40px rgba(79,70,229,0.35);
    animation:welcomeAnim 1s ease;
}

@keyframes welcomeAnim{
    from{
        opacity:0;
        transform:translateY(30px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.welcome::before{
    content:'';
    position:absolute;
    width:280px;
    height:280px;
    border-radius:50%;
    background:rgba(255,255,255,0.08);
    top:-120px;
    right:-70px;
}

.welcome::after{
    content:'';
    position:absolute;
    width:200px;
    height:200px;
    border-radius:50%;
    background:rgba(255,255,255,0.06);
    bottom:-100px;
    left:-50px;
}

.welcome h1{
    font-size:40px;
    margin-bottom:12px;
    position:relative;
    z-index:2;
}

.welcome p{
    font-size:15px;
    opacity:0.92;
    line-height:1.8;
    position:relative;
    z-index:2;
}

/* QUICK STATS */

.quick-info{
    display:grid;
    grid-template-columns:2fr 1fr;
    gap:22px;
    margin-bottom:30px;
}

.activity-box,
.clock-box{
    background:rgba(255,255,255,0.72);
    backdrop-filter:blur(14px);
    border-radius:26px;
    padding:28px;
    box-shadow:0 12px 30px rgba(0,0,0,0.06);
    position:relative;
    overflow:hidden;
}

.activity-box::before,
.clock-box::before{
    content:'';
    position:absolute;
    width:120px;
    height:120px;
    background:rgba(99,102,241,0.08);
    border-radius:50%;
    right:-30px;
    top:-30px;
}

.activity-box h3,
.clock-box h3{
    color:#4338ca;
    margin-bottom:16px;
}

.activity-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:14px 0;
    border-bottom:1px solid #eee;
    font-size:14px;
}

.activity-item:last-child{
    border-bottom:none;
}

.dot{
    width:12px;
    height:12px;
    border-radius:50%;
    background:#22c55e;
    box-shadow:0 0 10px #22c55e;
}

.clock{
    font-size:42px;
    font-weight:700;
    color:#1e1b4b;
    margin-top:10px;
}

.date{
    color:#666;
    margin-top:10px;
    font-size:14px;
}

/* CARDS */

.cards{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:22px;
    margin-bottom:35px;
}

.card{
    background:rgba(255,255,255,0.72);
    backdrop-filter:blur(15px);
    padding:30px;
    border-radius:28px;
    box-shadow:0 10px 30px rgba(0,0,0,0.06);
    transition:0.4s;
    position:relative;
    overflow:hidden;
    animation:cardFade 1s ease;
}

.card:nth-child(2){
    animation-delay:0.2s;
}

.card:nth-child(3){
    animation-delay:0.4s;
}

.card:nth-child(4){
    animation-delay:0.6s;
}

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

.card::before{
    content:'';
    position:absolute;
    width:100%;
    height:6px;
    left:0;
    top:0;
    background:linear-gradient(to right,#4f46e5,#8b5cf6,#06b6d4);
}

.card::after{
    content:'';
    position:absolute;
    width:120px;
    height:120px;
    background:rgba(79,70,229,0.06);
    border-radius:50%;
    bottom:-50px;
    right:-40px;
}

.card:hover{
    transform:translateY(-12px) scale(1.03);
    box-shadow:0 20px 40px rgba(79,70,229,0.18);
}

.card h3{
    font-size:14px;
    color:#6b7280;
    margin-bottom:14px;
    font-weight:500;
}

.card h1{
    font-size:46px;
    color:#1e1b4b;
    font-weight:800;
}

/* TABLE */

.table-box{
    background:rgba(255,255,255,0.72);
    backdrop-filter:blur(15px);
    padding:28px;
    border-radius:28px;
    box-shadow:0 12px 30px rgba(0,0,0,0.06);
}

.table-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.table-box h3{
    color:#1e1b4b;
    font-size:22px;
}

.btn-view{
    background:linear-gradient(to right,#4f46e5,#8b5cf6);
    color:white;
    padding:10px 18px;
    border-radius:12px;
    text-decoration:none;
    font-size:13px;
    font-weight:600;
    transition:0.3s;
}

.btn-view:hover{
    transform:translateY(-3px);
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#eef2ff;
    padding:16px;
    text-align:left;
    font-size:14px;
    color:#4338ca;
}

table td{
    padding:16px;
    border-bottom:1px solid #eee;
    font-size:14px;
    color:#444;
}

table tr{
    transition:0.3s;
}

table tr:hover{
    background:#f8faff;
}

.status{
    background:#dcfce7;
    color:#166534;
    padding:7px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:600;
}

.back-btn{
    display:inline-flex;
    align-items:center;
    gap:8px;

    padding:12px 20px;

    background:linear-gradient(135deg,#4f46e5,#7c3aed);
    color:white;

    text-decoration:none;
    border-radius:12px;

    font-weight:600;

    margin-bottom:20px;

    box-shadow:0 8px 20px rgba(79,70,229,.2);

    transition:.3s;
}

.back-btn:hover{
    transform:translateY(-2px);
}

/* RESPONSIVE */

@media(max-width:1200px){

    .cards{
        grid-template-columns:repeat(2,1fr);
    }

    .quick-info{
        grid-template-columns:1fr;
    }

}

@media(max-width:768px){

    .sidebar{
        width:220px;
    }

    .main{
        margin-left:220px;
        padding:22px;
    }

    .cards{
        grid-template-columns:1fr;
    }

    .welcome h1{
        font-size:30px;
    }

    .topbar h2{
        font-size:30px;
    }

}

</style>
</head>
<body>

<a href="dashboard_admin.php" class="back-btn">
    ← Kembali
</a>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">
        Absensi Siswa
        <span>SMA N 1 Seputih Mataram</span>
    </div>

    <div class="menu">

        <div class="menu-title">MENU UTAMA</div>

        <a href="#" class="active">
            Dashboard
        </a>

        <div class="menu-title">DATA MASTER</div>

<a href="data_siswa.php">Data Siswa</a>
<a href="data_guru.php">Data Guru</a>
<a href="data_wali.php">Data Wali Murid</a>
<a href="data_kelas.php">Data Kelas</a>
<a href="data_jadwal.php">Jadwal Pelajaran</a>

        <div class="menu-title">PRESENSI</div>

        <a href="rekap_absensi.php">Rekap Absensi</a>

<div class="menu-title">PENGATURAN</div>

<a href="manajemen_user.php">Manajemen User</a>
<a href="logout.php">Logout</a>

    </div>

</div>

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">

        <h2>Dashboard Admin</h2>

<div class="profile">
    Admin
</div>

    </div>

    <!-- WELCOME -->
    <div class="welcome">

        <h1>Selamat Datang, Admin 👋</h1>

        <p>
            Sistem Informasi Absensi Siswa SMA Negeri 1 Seputih Mataram.
            Kelola data siswa, guru, kelas, dan monitoring absensi secara realtime.
        </p>

    </div>

    <!-- QUICK INFO -->
    <div class="quick-info">

        <div class="activity-box">

    <h3>Aktivitas Hari Ini</h3>

    <?php while($a = mysqli_fetch_array($aktivitas)){ ?>

    <div class="activity-item">

        <span>
            <?= $a['nama'] ?> berhasil absensi
        </span>

        <div class="dot"></div>

    </div>

    <?php } ?>

</div>

        <div class="clock-box">

            <h3>Jam Sekarang</h3>

            <div class="clock" id="jam"></div>

            <div class="date" id="tanggal"></div>

        </div>

    </div>

    <!-- CARDS -->
<div class="cards">

    <div class="card">
        <h3>Total Siswa</h3>
        <h1><?= $totalSiswa ?></h1>
    </div>

    <div class="card">
        <h3>Total Guru</h3>
        <h1><?= $totalGuru ?></h1>
    </div>

    <div class="card">
        <h3>Total Kelas</h3>
        <h1><?= $totalKelas ?></h1>
    </div>

    <div class="card">
        <h3>Hadir Hari Ini</h3>
        <h1><?= $hadirHariIni ?></h1>
    </div>

</div>

    <!-- TABLE -->
    <div class="table-box">

        <div class="table-header">
            <h3>Absensi Terbaru</h3>

            <a href="#" class="btn-view">
                Lihat Semua
            </a>
        </div>

        <table>

<tr>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Jam</th>
    <th>Status</th>
</tr>

<?php while($d = mysqli_fetch_array($absensiTerbaru)){ ?>

<tr>

    <td><?= $d['nama'] ?></td>

    <td><?= $d['kelas'] ?></td>

    <td><?= $d['jam'] ?></td>

    <td>
        <span class="status">
            <?= $d['status'] ?>
        </span>
    </td>

</tr>

<?php } ?>

</table>
    </div>

</div>

<script>

function updateClock(){

    const now = new Date();

    const jam =
    String(now.getHours()).padStart(2,'0') + ':' +
    String(now.getMinutes()).padStart(2,'0') + ':' +
    String(now.getSeconds()).padStart(2,'0');

    document.getElementById('jam').innerHTML = jam;

    const tanggal = now.toLocaleDateString('id-ID',{
        weekday:'long',
        year:'numeric',
        month:'long',
        day:'numeric'
    });

    document.getElementById('tanggal').innerHTML = tanggal;

}

setInterval(updateClock,1000);
updateClock();

</script>

</body>
</html>