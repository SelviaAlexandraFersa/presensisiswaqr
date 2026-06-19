<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM kelas WHERE id='$id'");

$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $wali_kelas = $_POST['wali_kelas'];
    $ruangan = $_POST['ruangan'];

    mysqli_query($conn, "UPDATE kelas SET
        wali_kelas='$wali_kelas',
        ruangan='$ruangan'
        WHERE id='$id'
    ");

    echo "
    <script>
        alert('Data kelas berhasil diupdate!');
        window.location='data_kelas.php';
    </script>
    ";

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Data Kelas</title>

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
    display:flex;
    justify-content:center;
    align-items:center;
    background:
    linear-gradient(135deg,#eef2ff,#ede9fe,#ddd6fe);
    padding:30px;
}

.container{
    width:600px;
    background:rgba(255,255,255,0.75);
    backdrop-filter:blur(14px);
    -webkit-backdrop-filter:blur(14px);
    padding:40px;
    border-radius:30px;
    border:1px solid rgba(255,255,255,0.6);
    box-shadow:
    0 15px 35px rgba(99,102,241,0.15),
    0 5px 15px rgba(139,92,246,0.1);
    animation:fadeIn 0.8s ease;
}

h2{
    margin-bottom:30px;
    text-align:center;
    font-size:34px;
    font-weight:700;
    background:linear-gradient(90deg,#4f46e5,#8b5cf6);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.input-group{
    margin-bottom:22px;
}

.input-group label{
    display:block;
    margin-bottom:10px;
    font-weight:600;
    color:#4b5563;
    font-size:15px;
}

.input-group input{
    width:100%;
    padding:15px 18px;
    border:none;
    outline:none;
    border-radius:16px;
    background:#f8f7ff;
    border:2px solid transparent;
    font-size:15px;
    color:#444;
    transition:0.3s;
    box-shadow:0 4px 10px rgba(0,0,0,0.03);
}

.input-group input:focus{
    border:2px solid #8b5cf6;
    background:white;
    transform:scale(1.01);
    box-shadow:0 8px 18px rgba(139,92,246,0.15);
}

.input-group input[readonly]{
    background:#ede9fe;
    color:#6b7280;
    cursor:not-allowed;
}

button{
    width:100%;
    padding:16px;
    border:none;
    border-radius:16px;
    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);
    color:white;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
    box-shadow:0 10px 20px rgba(99,102,241,0.25);
}

button:hover{
    transform:translateY(-3px);
    box-shadow:0 15px 28px rgba(99,102,241,0.35);
}

button:active{
    transform:scale(0.98);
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

@media(max-width:700px){

    .container{
        width:100%;
        padding:25px;
    }

    h2{
        font-size:28px;
    }

}

.back-card{
    position:absolute;
    top:25px;
    left:25px;

    display:flex;
    align-items:center;
    gap:8px;

    padding:12px 20px;

    background:rgba(255,255,255,0.18);
    backdrop-filter:blur(10px);

    color:white;
    text-decoration:none;
    font-weight:600;

    border-radius:14px;

    border:1px solid rgba(255,255,255,0.2);

    transition:.3s;
}

.back-card:hover{
    transform:translateY(-3px);

    background:rgba(255,255,255,0.25);

    box-shadow:0 10px 20px rgba(0,0,0,.15);
}

</style>
</head>
<body>

<a href="data_siswa.php" class="back-card">
    <span>←</span> Kembali
</a>

<div class="container">

<h2>Edit Data Kelas</h2>

<form method="POST">

<div class="input-group">
    <label>Nama Kelas</label>
    <input type="text"
    value="<?= $d['nama_kelas'] ?>"
    readonly>
</div>

<div class="input-group">
    <label>Wali Kelas</label>
    <input type="text"
    name="wali_kelas"
    value="<?= $d['wali_kelas'] ?>">
</div>

<div class="input-group">
    <label>Ruangan</label>
    <input type="text"
    name="ruangan"
    value="<?= $d['ruangan'] ?>">
</div>

<button type="submit" name="update">
    Update Data
</button>

</form>

</div>

</body>
</html>