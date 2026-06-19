<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM siswa WHERE id='$id'");

$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $jk = $_POST['jk'];
    $kelas = $_POST['kelas'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn, "UPDATE siswa SET
        nis='$nis',
        nama='$nama',
        jk='$jk',
        kelas='$kelas',
        alamat='$alamat'
        WHERE id='$id'
    ");

    echo "
    <script>
        alert('Data berhasil diupdate!');
        window.location='data_siswa.php';
    </script>
    ";

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Siswa</title>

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
    background:linear-gradient(135deg,#4f46e5,#7c3aed,#9333ea);
    padding:30px;
}

.container{
    width:600px;
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(15px);
    -webkit-backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.2);
    padding:40px;
    border-radius:25px;
    box-shadow:0 15px 35px rgba(0,0,0,0.25);
    animation:fadeIn 0.8s ease;
}

h2{
    text-align:center;
    color:white;
    margin-bottom:30px;
    font-size:32px;
    font-weight:700;
    letter-spacing:1px;
}

form{
    display:flex;
    flex-direction:column;
    gap:18px;
}

input,
select,
textarea{
    width:100%;
    padding:15px 18px;
    border:none;
    outline:none;
    border-radius:15px;
    background:rgba(255,255,255,0.2);
    color:white;
    font-size:15px;
    transition:0.3s;
    border:2px solid transparent;
}

input::placeholder,
textarea::placeholder{
    color:#eee;
}

input:focus,
select:focus,
textarea:focus{
    border:2px solid #fff;
    background:rgba(255,255,255,0.28);
    transform:scale(1.02);
    box-shadow:0 0 15px rgba(255,255,255,0.3);
}

textarea{
    resize:none;
    height:120px;
}

select option{
    color:black;
}

button{
    width:100%;
    padding:16px;
    border:none;
    border-radius:15px;
    background:linear-gradient(135deg,#ffffff,#e0e7ff);
    color:#4f46e5;
    font-size:17px;
    font-weight:700;
    cursor:pointer;
    transition:0.3s;
    box-shadow:0 10px 20px rgba(0,0,0,0.15);
}

button:hover{
    transform:translateY(-3px) scale(1.02);
    background:white;
    box-shadow:0 15px 25px rgba(0,0,0,0.25);
}

button:active{
    transform:scale(0.98);
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(30px);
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
        font-size:26px;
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

<h2>Edit Data Siswa</h2>

<form method="POST">

<input type="text" name="nis" value="<?= $d['nis'] ?>">

<input type="text" name="nama" value="<?= $d['nama'] ?>">

<select name="jk">

<option><?= $d['jk'] ?></option>
<option>Laki-laki</option>
<option>Perempuan</option>

</select>

<input type="text" name="kelas" value="<?= $d['kelas'] ?>">

<textarea name="alamat"><?= $d['alamat'] ?></textarea>

<button type="submit" name="update">
Update Data
</button>

</form>

</div>

</body>
</html>