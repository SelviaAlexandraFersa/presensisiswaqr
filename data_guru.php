<?php
include 'koneksi.php';

$data = mysqli_query($conn,
"SELECT * FROM guru ORDER BY nama ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Guru</title>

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
    linear-gradient(135deg,#eef2ff,#e0e7ff,#ede9fe);
    padding:35px;
}

.container{
    background:rgba(255,255,255,0.75);
    backdrop-filter:blur(10px);
    -webkit-backdrop-filter:blur(10px);
    padding:35px;
    border-radius:28px;
    box-shadow:
    0 10px 30px rgba(79,70,229,0.15),
    0 5px 15px rgba(139,92,246,0.1);
    border:1px solid rgba(255,255,255,0.6);
    animation:fadeIn 0.8s ease;
}

h1{
    font-size:34px;
    font-weight:700;
    margin-bottom:25px;
    background:linear-gradient(90deg,#4f46e5,#7c3aed);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.btn{
    display:inline-block;
    padding:13px 22px;
    background:linear-gradient(135deg,#6366f1,#8b5cf6);
    color:white;
    text-decoration:none;
    border-radius:14px;
    margin-bottom:25px;
    font-weight:600;
    transition:0.3s;
    box-shadow:0 8px 18px rgba(99,102,241,0.3);
}

.btn:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 22px rgba(99,102,241,0.4);
}

table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:20px;
    background:white;
}

th{
    background:linear-gradient(135deg,#6366f1,#8b5cf6);
    color:white;
    padding:16px;
    text-align:left;
    font-size:15px;
}

td{
    padding:16px;
    border-bottom:1px solid #f1f1f1;
    color:#444;
    transition:0.3s;
}

tr{
    transition:0.3s;
}

tr:hover{
    background:#f5f3ff;
    transform:scale(1.003);
}

td a{
    text-decoration:none;
    font-weight:600;
    margin:0 5px;
    transition:0.3s;
}

td a:first-child{
    color:#4f46e5;
}

td a:last-child{
    color:#dc2626;
}

td a:hover{
    opacity:0.7;
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(20px);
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
        padding:20px;
        overflow-x:auto;
    }

    table{
        min-width:700px;
    }

    h1{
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

<a href="dashboard_admin.php" class="back-card">
    <span>←</span> Kembali
</a>

<div class="container">

<h1>Data Guru</h1>

<a href="tambah_guru.php" class="btn">
+ Tambah Guru
</a>

<table>

<tr>
<th>No</th>
<th>NIP</th>
<th>Nama Guru</th>
<th>Mapel</th>
<th>No HP</th>
<th>Aksi</th>
</tr>

<?php
$no = 1;

while($d = mysqli_fetch_array($data)){
?>

<tr>

<td><?= $no++ ?></td>
<td><?= $d['nip'] ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['mapel'] ?></td>
<td><?= $d['no_hp'] ?></td>

<td>

<a href="edit_guru.php?id=<?= $d['id'] ?>">
Edit
</a>

|

<a href="hapus_guru.php?id=<?= $d['id'] ?>">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>