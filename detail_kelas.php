<?php
include 'koneksi.php';

$kelas = $_GET['kelas'];

$data = mysqli_query($conn,
"SELECT * FROM siswa 
WHERE kelas='$kelas'
ORDER BY nama ASC");

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= $kelas ?></title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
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

/* BACKGROUND ANIMATION */

body::before{
    content:'';
    position:fixed;
    width:380px;
    height:380px;
    background:rgba(139,92,246,0.14);
    border-radius:50%;
    top:-120px;
    right:-120px;
    filter:blur(50px);
    animation:float1 10s ease-in-out infinite;
}

body::after{
    content:'';
    position:fixed;
    width:320px;
    height:320px;
    background:rgba(6,182,212,0.12);
    border-radius:50%;
    bottom:-120px;
    left:-120px;
    filter:blur(50px);
    animation:float2 12s ease-in-out infinite;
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

/* CONTAINER */

.container{
    background:rgba(255,255,255,0.72);
    backdrop-filter:blur(18px);
    border-radius:32px;
    padding:38px;
    box-shadow:
    0 15px 40px rgba(0,0,0,0.08);

    position:relative;
    overflow:hidden;

    animation:fadeUp 1s ease;
}

.container::before{
    content:'';
    position:absolute;
    width:250px;
    height:250px;
    background:rgba(99,102,241,0.08);
    border-radius:50%;
    top:-100px;
    right:-100px;
}

.container::after{
    content:'';
    position:absolute;
    width:200px;
    height:200px;
    background:rgba(6,182,212,0.05);
    border-radius:50%;
    bottom:-80px;
    left:-80px;
}

@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(25px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* TITLE */

h1{
    font-size:42px;
    font-weight:800;
    color:#1e1b4b;
    margin-bottom:12px;
    position:relative;
    display:inline-block;
}

h1::after{
    content:'';
    position:absolute;
    width:75%;
    height:5px;
    border-radius:20px;

    background:
    linear-gradient(to right,
    #4f46e5,
    #8b5cf6,
    #06b6d4);

    left:0;
    bottom:-10px;
}

/* BUTTON TAMBAH */

.btn{
    display:inline-flex;
    align-items:center;
    gap:10px;

    padding:15px 24px;
    border-radius:18px;
    text-decoration:none;
    color:white;
    font-size:14px;
    font-weight:600;

    background:
    linear-gradient(to right,
    #4f46e5,
    #8b5cf6);

    box-shadow:
    0 10px 25px rgba(79,70,229,0.28);

    transition:0.35s;

    margin-top:25px;
    position:relative;
    overflow:hidden;
}

.btn::before{
    content:'';
    position:absolute;
    width:100%;
    height:100%;
    top:0;
    left:-100%;

    background:
    linear-gradient(to right,
    transparent,
    rgba(255,255,255,0.25),
    transparent);

    transition:0.5s;
}

.btn:hover::before{
    left:100%;
}

.btn:hover{
    transform:translateY(-5px);
    box-shadow:
    0 18px 35px rgba(79,70,229,0.35);
}

/* TABLE */

table{
    width:100%;
    border-collapse:separate;
    border-spacing:0 12px;
    margin-top:35px;
}

/* HEADER */

th{
    background:#eef2ff;
    color:#4338ca;
    padding:18px;
    text-align:left;
    font-size:14px;
    font-weight:700;
}

th:first-child{
    border-top-left-radius:16px;
    border-bottom-left-radius:16px;
}

th:last-child{
    border-top-right-radius:16px;
    border-bottom-right-radius:16px;
}

/* ROW */

tr{
    transition:0.35s;
}

tbody tr{
    background:rgba(255,255,255,0.75);
    backdrop-filter:blur(10px);

    box-shadow:
    0 8px 20px rgba(0,0,0,0.04);
}

tbody tr:hover{
    transform:translateY(-4px) scale(1.01);
    box-shadow:
    0 18px 35px rgba(79,70,229,0.12);
}

/* CELL */

td{
    padding:20px 18px;
    font-size:14px;
    color:#444;
}

td:first-child{
    border-top-left-radius:18px;
    border-bottom-left-radius:18px;
}

td:last-child{
    border-top-right-radius:18px;
    border-bottom-right-radius:18px;
}

/* NOMOR */

td:nth-child(1){
    font-weight:700;
    color:#4f46e5;
}

/* NAMA */

td:nth-child(3){
    font-weight:600;
    color:#1e1b4b;
}

/* BADGE JK */

.badge{
    display:inline-block;
    padding:8px 16px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
}

.l{
    background:#dbeafe;
    color:#1d4ed8;
}

.p{
    background:#fce7f3;
    color:#be185d;
}

/* AKSI */

.aksi{
    display:flex;
    gap:12px;
    align-items:center;
}

/* EDIT */

.edit{
    text-decoration:none;
    padding:10px 16px;
    border-radius:14px;

    background:
    linear-gradient(to right,
    #dbeafe,
    #bfdbfe);

    color:#1d4ed8;
    font-size:12px;
    font-weight:700;

    transition:0.3s;
}

/* HAPUS */

.hapus{
    text-decoration:none;
    padding:10px 16px;
    border-radius:14px;

    background:
    linear-gradient(to right,
    #fee2e2,
    #fecaca);

    color:#b91c1c;
    font-size:12px;
    font-weight:700;

    transition:0.3s;
}

/* HOVER ACTION */

.edit:hover{
    transform:translateY(-4px);
    box-shadow:
    0 10px 20px rgba(29,78,216,0.18);
}

.hapus:hover{
    transform:translateY(-4px);
    box-shadow:
    0 10px 20px rgba(185,28,28,0.18);
}

/* SCROLL */

::-webkit-scrollbar{
    width:8px;
}

::-webkit-scrollbar-thumb{
    background:
    linear-gradient(#8b5cf6,#4f46e5);

    border-radius:20px;
}

/* RESPONSIVE */

@media(max-width:1000px){

    .container{
        overflow-x:auto;
    }

    table{
        min-width:900px;
    }

}

@media(max-width:700px){

    body{
        padding:20px;
    }

    h1{
        font-size:34px;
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

<a href="data_siswa.php" class="back-card">
    <span class="back-icon">←</span>
    Kembali
</a>

<div class="container">

<h1><?= $kelas ?></h1>

<br>

<a href="tambah_siswa.php?kelas=<?= urlencode($kelas) ?>" class="btn">
+ Tambah Siswa
</a>

<table>

<tr>
<th>No</th>
<th>NIS</th>
<th>Nama</th>
<th>JK</th>
<th>Alamat</th>
<th>Aksi</th>
</tr>

<?php
$no = 1;

while($d = mysqli_fetch_array($data)){
?>

<tr>

<td><?= $no++ ?></td>
<td><?= $d['nis'] ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['jk'] ?></td>
<td><?= $d['alamat'] ?></td>

<td>

<a href="edit_siswa.php?id=<?= $d['id'] ?>">
Edit
</a>

|

<a href="hapus_siswa.php?id=<?= $d['id'] ?>">
Hapus
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>