<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nip = $_POST['nip'];
    $nama = $_POST['nama'];
    $mapel = $_POST['mapel'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn, "INSERT INTO guru(
        nip,
        nama,
        mapel,
        no_hp,
        alamat
    ) VALUES(
        '$nip',
        '$nama',
        '$mapel',
        '$no_hp',
        '$alamat'
    )");

    echo "
    <script>
        alert('Data guru berhasil ditambahkan!');
        window.location='data_guru.php';
    </script>
    ";

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Guru</title>

<style>

body{
    font-family:Poppins;
    background:#f4f7fe;
    padding:30px;
}

.container{
    width:600px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:20px;
}

input, textarea{
    width:100%;
    padding:12px;
    margin-bottom:15px;
}

button{
    width:100%;
    padding:15px;
    background:#4f46e5;
    color:white;
    border:none;
    border-radius:10px;
}

</style>

</head>
<body>

<div class="container">

<h2>Tambah Data Guru</h2>

<form method="POST">

<input type="text" name="nip" placeholder="NIP">

<input type="text" name="nama" placeholder="Nama Guru">

<input type="text" name="mapel" placeholder="Mata Pelajaran">

<input type="text" name="no_hp" placeholder="No HP">

<textarea name="alamat" placeholder="Alamat"></textarea>

<button type="submit" name="simpan">
Simpan Data
</button>

</form>

</div>

</body>
</html>