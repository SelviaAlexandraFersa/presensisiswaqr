<?php
session_start();
include 'koneksi.php';

// Cek login guru
if (!isset($_SESSION['nama'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Ambil data siswa
$siswa = mysqli_query($conn, "
    SELECT *
    FROM siswa
    WHERE id = '$id'
");

$ds = mysqli_fetch_array($siswa);

// Ambil riwayat absensi siswa
$data = mysqli_query($conn, "
    SELECT *
    FROM absensi
    WHERE siswa_id = '$id'
    ORDER BY tanggal DESC, jam DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Absensi</title>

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
    radial-gradient(circle at top left, rgba(139,92,246,0.14), transparent 35%),
    radial-gradient(circle at bottom right, rgba(99,102,241,0.16), transparent 35%),
    linear-gradient(135deg,#f5f3ff,#eef2ff,#e0e7ff);
}

/* Decorative Background */
body::before{
    content:'';
    position:absolute;
    width:320px;
    height:320px;
    background:rgba(139,92,246,0.10);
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
    background:rgba(99,102,241,0.08);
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

    background:rgba(255,255,255,0.72);

    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);

    padding:35px;
    border-radius:35px;

    border:1px solid rgba(255,255,255,0.6);

    box-shadow:
    0 15px 35px rgba(99,102,241,0.12),
    0 5px 15px rgba(139,92,246,0.08);

    overflow:hidden;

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

h2{
    position:relative;
    z-index:2;

    margin-bottom:12px;

    font-size:38px;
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
    margin-bottom:30px;

    font-size:15px;
    line-height:1.8;

    background:rgba(255,255,255,0.7);
    padding:18px;
    border-radius:18px;

    border:1px solid rgba(255,255,255,0.6);

    box-shadow:
    0 5px 15px rgba(99,102,241,0.05);
}

table{
    position:relative;
    z-index:2;

    width:100%;
    border-collapse:collapse;
    overflow:hidden;

    border-radius:24px;
    background:white;
}

th{
    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);

    color:white;

    padding:18px;
    text-align:left;

    font-size:15px;
    letter-spacing:0.4px;
}

td{
    padding:18px;
    border-bottom:1px solid #f1f1f1;
    color:#444;

    transition:0.3s;
}

tr{
    transition:0.3s;
}

tr:hover{
    background:#f5f3ff;
    transform:scale(1.002);
}

tr:last-child td{
    border-bottom:none;
}

td:nth-child(2){
    font-weight:600;
    color:#4f46e5;
}

.badge{
    padding:8px 15px;
    border-radius:30px;
    font-size:13px;
    font-weight:700;
    display:inline-block;

    box-shadow:
    0 5px 12px rgba(0,0,0,0.06);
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
        overflow-x:auto;
    }

    h2{
        font-size:32px;
    }

    table{
        min-width:650px;
    }

}

</style>
</head>
<body>

<a href="javascript:history.back()" class="back">← Kembali</a>

<div class="container">

<h2>Riwayat Absensi</h2>

<p class="info">
Nama: <?= htmlspecialchars($ds['nama']) ?><br>
Kelas: <?= htmlspecialchars($ds['kelas']) ?>
</p>

<table>

<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Jam</th>
    <th>Status</th>
</tr>

<?php
$no = 1;

while($d = mysqli_fetch_array($data)){

    $status = strtolower($d['status']);
?>

<tr>
    <td><?= $no++ ?></td>
    <td><?= date('d-m-Y', strtotime($d['tanggal'])) ?></td>
    <td><?= $d['jam'] ?></td>
    <td>
        <span class="badge <?= $status ?>">
            <?= $d['status'] ?>
        </span>
    </td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>