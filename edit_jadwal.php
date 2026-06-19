<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM jadwal WHERE id='$id'");

$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $nama_guru = $_POST['nama_guru'];
    $mapel = $_POST['mapel'];
    $kelas = $_POST['kelas'];
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];

    mysqli_query($conn, "UPDATE jadwal SET
        nama_guru='$nama_guru',
        mapel='$mapel',
        kelas='$kelas',
        hari='$hari',
        jam_mulai='$jam_mulai',
        jam_selesai='$jam_selesai'
        WHERE id='$id'
    ");

    echo "
    <script>
        alert('Jadwal berhasil diupdate!');
        window.location='data_jadwal.php';
    </script>
    ";

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Jadwal</title>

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

<h2>Edit Jadwal</h2>

<form method="POST">

<input type="text" name="nama_guru" value="<?= $d['nama_guru'] ?>">

<input type="text" name="mapel" value="<?= $d['mapel'] ?>">

<input type="text" name="kelas" value="<?= $d['kelas'] ?>">

<input type="text" name="hari" value="<?= $d['hari'] ?>">


<label>Jam Mulai</label>
<input type="time" name="jam_mulai" value="<?= $d['jam_mulai'] ?>">

<label>Jam Selesai</label>
<input type="time" name="jam_selesai" value="<?= $d['jam_selesai'] ?>">

<button type="submit" name="update">
Update Jadwal
</button>

</form>

</div>

</body>
</html>