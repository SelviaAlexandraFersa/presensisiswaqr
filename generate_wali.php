<?php
include 'koneksi.php';

$namaDepanAyah = [
    'Budi','Andi','Joko','Rahmat','Agus',
    'Dedi','Rudi','Yanto','Hendra','Fajar',
    'Ridwan','Bagus','Rizal','Taufik','Iqbal',
    'Roni','Asep','Wahyu','Dimas','Reza'
];

$namaDepanIbu = [
    'Siti','Dewi','Lina','Rina','Maya',
    'Wulan','Nita','Sari','Diah','Tika',
    'Fitri','Ayu','Indah','Putri','Lilis',
    'Yuni','Rosa','Ningsih','Desi','Rani'
];

$usedNames = [];

$siswa = mysqli_query($conn,
"SELECT * FROM siswa");

while($s = mysqli_fetch_array($siswa)){

    $nama_siswa = $s['nama'];
    $kelas = $s['kelas'];

    $pecah = explode(' ', $nama_siswa);

    $belakang = end($pecah);

    do{

        if(rand(0,1)){

            $depan = $namaDepanAyah[array_rand($namaDepanAyah)];

            $wali = 'Bapak ' . $depan . ' ' . $belakang;

        } else {

            $depan = $namaDepanIbu[array_rand($namaDepanIbu)];

            $wali = 'Ibu ' . $depan . ' ' . $belakang;

        }

    }while(in_array($wali, $usedNames));

    $usedNames[] = $wali;

    $no_hp = '08' . rand(1111111111,9999999999);

    $alamat = 'Lampung Tengah';

    mysqli_query($conn, "INSERT INTO wali_murid(
        nama,
        no_hp,
        nama_siswa,
        kelas,
        alamat
    ) VALUES(
        '$wali',
        '$no_hp',
        '$nama_siswa',
        '$kelas',
        '$alamat'
    )");

}

echo "
<script>
alert('Semua wali murid berhasil digenerate!');
window.location='data_wali.php';
</script>
";
?>