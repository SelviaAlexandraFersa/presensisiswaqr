<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nama'])) {
    header("Location: index.php");
    exit;
}

$kelas = $_GET['kelas'];

$tanggal = date('Y-m-d');
$jam = date('H:i:s');

/*
Simpan absensi
*/
if (isset($_POST['simpan'])) {

    foreach ($_POST['status'] as $siswa_id => $status) {

        // Skip jika kosong
        if ($status == '') {
            continue;
        }

        // Hapus absensi lama pada tanggal yang sama
        mysqli_query($conn, "
        DELETE FROM absensi
        WHERE siswa_id='$siswa_id'
        AND tanggal='$tanggal'
        ");

        // Simpan absensi baru
        mysqli_query($conn, "
        INSERT INTO absensi (
            siswa_id,
            tanggal,
            jam,
            status
        ) VALUES (
            '$siswa_id',
            '$tanggal',
            '$jam',
            '$status'
        )
        ");
    }

    echo "
    <script>
        alert('Absensi berhasil disimpan!');
        window.location='buka_absensi.php';
    </script>
    ";
    exit;
}

/*
Ambil daftar siswa sesuai kelas
*/
$siswa = mysqli_query($conn, "
SELECT * FROM siswa
WHERE kelas='$kelas'
ORDER BY nama ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Input Absensi</title>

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
    linear-gradient(135deg,#eef2ff,#ede9fe,#ddd6fe);
    padding:35px;
}

.container{
    background:rgba(255,255,255,0.78);
    backdrop-filter:blur(14px);
    -webkit-backdrop-filter:blur(14px);
    padding:35px;
    border-radius:30px;
    border:1px solid rgba(255,255,255,0.6);
    box-shadow:
    0 12px 30px rgba(99,102,241,0.12),
    0 5px 15px rgba(139,92,246,0.08);
    animation:fadeIn 0.8s ease;
}

.back{
    display:inline-block;
    margin-bottom:22px;
    text-decoration:none;
    color:white;
    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);
    padding:12px 20px;
    border-radius:14px;
    font-weight:600;
    transition:0.3s;
    box-shadow:0 8px 18px rgba(99,102,241,0.25);
}

.back:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 22px rgba(99,102,241,0.35);
}

h1{
    margin-bottom:10px;
    font-size:34px;
    font-weight:700;
    background:
    linear-gradient(90deg,#4f46e5,#8b5cf6);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.info{
    margin-bottom:25px;
    color:#6b7280;
    font-size:15px;
    font-weight:500;
}

.note{
    background:
    linear-gradient(135deg,#fef3c7,#fde68a);
    padding:18px;
    border-radius:18px;
    margin-bottom:25px;
    color:#92400e;
    font-size:14px;
    line-height:1.7;
    box-shadow:0 5px 12px rgba(245,158,11,0.15);
}

table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:20px;
    background:white;
    margin-bottom:25px;
}

th{
    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);
    color:white;
    padding:17px;
    text-align:left;
    font-size:15px;
    letter-spacing:0.4px;
}

td{
    padding:17px;
    border-bottom:1px solid #f1f1f1;
    color:#444;
    transition:0.3s;
}

tr{
    transition:0.3s;
}

tr:hover{
    background:#f5f3ff;
    transform:scale(1.002);
}

tr:last-child td{
    border-bottom:none;
}

td:nth-child(2){
    font-weight:600;
    color:#4f46e5;
}

select{
    width:100%;
    padding:12px 14px;
    border:none;
    outline:none;
    border-radius:12px;
    background:#f5f3ff;
    color:#444;
    font-weight:500;
    transition:0.3s;
    border:2px solid transparent;
}

select:focus{
    border:2px solid #8b5cf6;
    background:white;
    box-shadow:0 6px 15px rgba(139,92,246,0.15);
}

button{
    width:100%;
    padding:17px;
    background:
    linear-gradient(135deg,#6366f1,#8b5cf6);
    color:white;
    border:none;
    border-radius:16px;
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

@media(max-width:768px){

    body{
        padding:20px;
    }

    .container{
        padding:22px;
        overflow-x:auto;
    }

    table{
        min-width:700px;
    }

    h1{
        font-size:28px;
    }

}

</style>
</head>
<body>

<a href="buka_absensi.php" class="back">
← Kembali
</a>

<div class="container">

<h1>Input Absensi <?= $kelas ?></h1>

<p class="info">
Tanggal: <?= date('d-m-Y') ?>
</p>

<div class="note">
QR Scan digunakan untuk siswa HADIR.<br>
Form ini hanya untuk siswa Izin, Sakit, atau Alfa.
</div>

<form method="POST">

<table>

<tr>
<th>No</th>
<th>Nama Siswa</th>
<th>Status</th>
</tr>

<?php
$no = 1;

while($s = mysqli_fetch_array($siswa)) {
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $s['nama'] ?></td>

<td>

<select name="status[<?= $s['id'] ?>]">

<option value="">-- Pilih Status --</option>

<option value="Izin">
Izin
</option>

<option value="Sakit">
Sakit
</option>

<option value="Alfa">
Alfa
</option>

</select>

</td>

</tr>

<?php } ?>

</table>

<button type="submit" name="simpan">
Simpan Absensi
</button>

</form>

</div>

</body>
</html>