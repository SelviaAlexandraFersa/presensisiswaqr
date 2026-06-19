<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nama_guru = $_POST['nama_guru'];
    $mapel = $_POST['mapel'];
    $kelas = $_POST['kelas'];
    $hari = $_POST['hari'];
    $tanggal = $_POST['tanggal'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    mysqli_query($conn, "INSERT INTO jadwal(
        nama_guru,
        mapel,
        kelas,
        hari,
        tanggal,
        jam_mulai,
        jam_selesai
    ) VALUES(
        '$nama_guru',
        '$mapel',
        '$kelas',
        '$hari',
        '$tanggal',
        '$jam_mulai',
        '$jam_selesai'
    )");

    echo "
    <script>
        alert('Jadwal berhasil ditambahkan!');
        window.location='data_jadwal.php';
    </script>
    ";

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Jadwal</title>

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

input, select{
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

<h2>Tambah Jadwal Pelajaran</h2>

<form method="POST">

<input type="text" name="nama_guru" placeholder="Nama Guru">

<input type="text" name="mapel" placeholder="Mata Pelajaran">

<input type="text" name="kelas" placeholder="Kelas">

<select name="hari">

<option>Senin</option>
<option>Selasa</option>
<option>Rabu</option>
<option>Kamis</option>
<option>Jumat</option>
<option>Sabtu</option>

</select>

<input type="date" name="tanggal">

<label>Jam Mulai</label>
<input type="time" name="jam_mulai">

<label>Jam Selesai</label>
<input type="time" name="jam_selesai">

<button type="submit" name="simpan">
Simpan Jadwal
</button>

</form>

</div>

</body>
</html>