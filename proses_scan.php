<?php
include 'koneksi.php';

$id = $_GET['id'];

$tanggal = date('Y-m-d');
$jam = date('H:i:s');

// ambil data siswa + kelas
$siswa = mysqli_query($conn, "SELECT * FROM siswa WHERE id='$id'");
$s = mysqli_fetch_array($siswa);

$nama = $s['nama'];
$kelas = $s['kelas'];

// ambil mapel dari jadwal (guru yang mengajar hari ini)
$mapel = "Umum"; // default kalau belum connect jadwal

mysqli_query($conn, "
INSERT INTO absensi (siswa_id, kelas, mapel, tanggal, jam, status)
VALUES ('$id', '$kelas', '$mapel', '$tanggal', '$jam', 'Hadir')
");

echo "
<script>
alert('$nama kelas $kelas telah HADIR pada $jam');
window.location='scan_qr.php';
</script>
";
?>