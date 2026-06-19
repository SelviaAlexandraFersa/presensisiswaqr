<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nama'])) {
    header("Location: index.php");
    exit;
}

$nama_guru = $_SESSION['nama'];

$data = mysqli_query($conn,
"SELECT * FROM jadwal
WHERE nama_guru='$nama_guru'
ORDER BY FIELD(hari,
'Senin','Selasa','Rabu','Kamis','Jumat'),
jam_mulai ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Jadwal Mengajar Guru</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    background:
    linear-gradient(135deg,#eef2ff,#ede9fe,#ddd6fe);
    padding:35px;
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

h2{
    margin-bottom:28px;
    font-size:34px;
    font-weight:700;
    background:
    linear-gradient(90deg,#4f46e5,#8b5cf6);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:20px;
    background:white;
}

th{
    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);
    color:white;
    padding:17px;
    text-align:left;
    font-size:15px;
    letter-spacing:0.4px;
}

td{
    padding:17px;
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

td:nth-child(4){
    font-weight:700;
    color:#7c3aed;
}

td:nth-child(5){
    font-weight:600;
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
        padding:22px;
        overflow-x:auto;
    }

    table{
        min-width:700px;
    }

    h2{
        font-size:28px;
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

<div class="container">

<h2>Jadwal Mengajar: <?= $nama_guru ?></h2>

<table>
<tr>
<th>No</th>
<th>Hari</th>
<th>Jam</th>
<th>Kelas</th>
<th>Mapel</th>
</tr>

<?php
$no = 1;
while($d = mysqli_fetch_array($data)){
?>

<tr>
<td><?= $no++ ?></td>
<td><?= $d['hari'] ?></td>
<td><?= $d['jam_mulai'] ?> - <?= $d['jam_selesai'] ?></td>
<td><?= $d['kelas'] ?></td>
<td><?= $d['mapel'] ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>