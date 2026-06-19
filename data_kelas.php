<?php
include 'koneksi.php';

$data = mysqli_query($conn,
"SELECT * FROM kelas ORDER BY nama_kelas ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Kelas</title>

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
    background:
    linear-gradient(135deg,#f5f3ff,#eef2ff,#e0e7ff);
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

h1{
    margin-bottom:28px;
    font-size:36px;
    font-weight:700;
    background:linear-gradient(90deg,#4f46e5,#7c3aed);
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

th, td{
    padding:18px;
    text-align:left;
}

th{
    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);
    color:white;
    font-size:15px;
    letter-spacing:0.4px;
}

td{
    border-bottom:1px solid #f1f1f1;
    color:#444;
    transition:0.3s;
}

tr{
    transition:0.3s;
}

tr:hover{
    background:#f6f3ff;
    transform:scale(1.002);
}

tr:last-child td{
    border-bottom:none;
}

a{
    text-decoration:none;
    color:white;
    background:linear-gradient(135deg,#6366f1,#8b5cf6);
    padding:9px 16px;
    border-radius:10px;
    font-weight:600;
    font-size:14px;
    transition:0.3s;
    display:inline-block;
    box-shadow:0 5px 12px rgba(99,102,241,0.25);
}

a:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 16px rgba(99,102,241,0.35);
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

    h1{
        font-size:28px;
    }

}

</style>
</head>
<body>

<a href="dashboard_admin.php" class="back-card">
    <span>←</span> Kembali
</a>

<div class="container">

<h1>Data Kelas</h1>

<table>

<tr>
<th>No</th>
<th>Nama Kelas</th>
<th>Wali Kelas</th>
<th>Ruangan</th>
<th>Aksi</th>
</tr>

<?php
$no = 1;

while($d = mysqli_fetch_array($data)){
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d['nama_kelas'] ?></td>

<td><?= $d['wali_kelas'] ?></td>

<td><?= $d['ruangan'] ?></td>

<td>

<a href="edit_kelas.php?id=<?= $d['id'] ?>">
Edit
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>