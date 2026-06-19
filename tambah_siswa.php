<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $jk = $_POST['jk'];
    $kelas = $_POST['kelas'];
    $alamat = $_POST['alamat'];

mysqli_query($conn, "INSERT INTO siswa(
    nis,
    nama,
    jk,
    kelas,
    alamat
) VALUES(
    '$nis',
    '$nama',
    '$jk',
    '$kelas',
    '$alamat'
)");

    echo "
    <script>
        alert('Data siswa berhasil ditambahkan!');
        window.location='data_siswa.php';
    </script>
    ";

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Siswa</title>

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
    background:#f4f7fe;
    padding:30px;
}

.container{
    width:600px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

h1{
    margin-bottom:25px;
    color:#222;
}

.input-group{
    margin-bottom:20px;
}

.input-group label{
    display:block;
    margin-bottom:8px;
    font-size:14px;
    font-weight:600;
}

.input-group input,
.input-group select,
.input-group textarea{
    width:100%;
    padding:14px;
    border:1px solid #ddd;
    border-radius:12px;
    outline:none;
}

.btn{
    width:100%;
    padding:15px;
    border:none;
    background:#4f46e5;
    color:white;
    border-radius:12px;
    cursor:pointer;
    font-size:15px;
}

</style>
</head>
<body>

<div class="container">

    <h1>Tambah Data Siswa</h1>

    <form method="POST">

        <div class="input-group">
            <label>NIS</label>
            <input type="text" name="nis" required>
        </div>

        <div class="input-group">
            <label>Nama Siswa</label>
            <input type="text" name="nama" required>
        </div>

        <div class="input-group">
            <label>Jenis Kelamin</label>

            <select name="jk" required>
                <option value="">-- Pilih --</option>
                <option>Laki-laki</option>
                <option>Perempuan</option>
            </select>
        </div>

        <div class="input-group">
            <label>Kelas</label>
            <input type="text" name="kelas" required>
        </div>

        <div class="input-group">
            <label>Alamat</label>
            <textarea name="alamat"></textarea>
        </div>

        <button type="submit" name="simpan" class="btn">
            Simpan Data
        </button>

    </form>

</div>

</body>
</html>