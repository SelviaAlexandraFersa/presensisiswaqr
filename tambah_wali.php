<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $no_hp = $_POST['no_hp'];
    $nama_siswa = $_POST['nama_siswa'];
    $kelas = $_POST['kelas'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn, "INSERT INTO wali_murid(
        nama,
        no_hp,
        nama_siswa,
        kelas,
        alamat
    ) VALUES(
        '$nama',
        '$no_hp',
        '$nama_siswa',
        '$kelas',
        '$alamat'
    )");

    echo "
    <script>
        alert('Data wali murid berhasil ditambahkan!');
        window.location='data_wali.php';
    </script>
    ";

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Wali Murid</title>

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

<h2>Tambah Data Wali Murid</h2>

<form method="POST">

<input type="text" name="nama" placeholder="Nama Wali">

<input type="text" name="no_hp" placeholder="Nomor HP / WA">

<input type="text" name="nama_siswa" placeholder="Nama Siswa">

<input type="text" name="kelas" placeholder="Kelas">

<textarea name="alamat" placeholder="Alamat"></textarea>

<button type="submit" name="simpan">
Simpan Data
</button>

</form>

</div>

</body>
</html>