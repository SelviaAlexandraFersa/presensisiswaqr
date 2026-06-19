<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['nama'])){
    header("Location: index.php");
    exit;
}

$nama = $_SESSION['nama'];

// Ambil data siswa
$siswa = mysqli_query($conn, "
SELECT * FROM siswa
WHERE nama='$nama'
");

$data = mysqli_fetch_array($siswa);

$id    = $data['id'];
$kelas = $data['kelas'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>QR Saya</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#f4f7fe;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
padding:20px;
}

.card{
background:white;
padding:40px;
border-radius:25px;
width:400px;
text-align:center;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

h1{
margin-bottom:10px;
color:#222;
}

.info{
margin-bottom:25px;
color:#666;
}

#qrcode{
display:flex;
justify-content:center;
margin-bottom:25px;
}

.nama{
font-size:22px;
font-weight:700;
margin-bottom:8px;
}

.kelas{
color:#666;
margin-bottom:20px;
}

.note{
background:#eef2ff;
padding:15px;
border-radius:12px;
font-size:14px;
color:#4f46e5;
line-height:1.6;
}

.back{
display:inline-block;
margin-top:25px;
text-decoration:none;
background:#4f46e5;
color:white;
padding:12px 20px;
border-radius:12px;
font-weight:600;
}

.back:hover{
background:#4338ca;
}
.back-card{
    position:absolute;
    top:25px;
    left:25px;
    z-index:999;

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
}

.back-card:hover{
    transform:translateY(-3px);
    box-shadow:0 15px 30px rgba(79,70,229,.30);
}

</style>
</head>

<body>

<a href="dashboard_siswa.php" class="back-card">
    <span class="back-icon">←</span>
    Kembali
</a>
<div class="card">

<h1>QR Saya</h1>

<p class="info">
Tunjukkan QR ini kepada guru untuk melakukan absensi.
</p>

<div id="qrcode"></div>

<div class="nama">
<?= $data['nama'] ?>
</div>

<div class="kelas">
<?= $kelas ?>
</div>

<div class="note">
QR ini digunakan untuk absensi kehadiran siswa.<br>
Jangan berikan QR kepada siswa lain.
</div>

<a href="dashboard_siswa.php" class="back">
Kembali ke Dashboard
</a>

</div>

<script>

new QRCode(document.getElementById("qrcode"), {
    text: "http://localhost/proyekti/proses_scan.php?id=<?= $id ?>",
    width: 220,
    height: 220
});

</script>

</body>
</html>