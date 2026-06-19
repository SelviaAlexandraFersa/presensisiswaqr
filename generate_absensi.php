<?php
include 'koneksi.php';

$siswa = mysqli_query($conn,
"SELECT * FROM siswa");

$statusList = [
'Hadir',
'Hadir',
'Hadir',
'Hadir',
'Izin',
'Sakit',
'Alfa'
];

while($s = mysqli_fetch_array($siswa)){

    $siswa_id = $s['id'];

    for($i = 1; $i <= 30; $i++){

        $tanggal = date('Y-m-d', strtotime("2026-05-$i"));

        $status = $statusList[array_rand($statusList)];

        mysqli_query($conn, "INSERT INTO absensi(
            siswa_id,
            tanggal,
            status
        ) VALUES(
            '$siswa_id',
            '$tanggal',
            '$status'
        )");

    }

}

echo "
<script>
alert('Absensi berhasil digenerate!');
window.location='rekap_absensi.php';
</script>
";
?>