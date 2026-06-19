<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM wali_murid WHERE id='$id'");

$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $no_hp = $_POST['no_hp'];
    $nama_siswa = $_POST['nama_siswa'];
    $kelas = $_POST['kelas'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn, "UPDATE wali_murid SET
        nama='$nama',
        no_hp='$no_hp',
        nama_siswa='$nama_siswa',
        alamat='$alamat'
        WHERE id='$id'
    ");

    echo "
    <script>
        alert('Data berhasil diupdate!');
        window.location='data_wali.php';
    </script>
    ";

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Wali Murid</title>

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

<h2>Edit Data Wali Murid</h2>

<form method="POST">

<input type="text" name="nama" value="<?= $d['nama'] ?>">

<input type="text" name="no_hp" value="<?= $d['no_hp'] ?>">

<input type="text" name="nama_siswa" value="<?= $d['nama_siswa'] ?>">

<textarea name="alamat"><?= $d['alamat'] ?></textarea>

<button type="submit" name="update">
Update Data
</button>

</form>

</div>

</body>
</html>