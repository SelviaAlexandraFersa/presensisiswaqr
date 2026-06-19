<?php
include 'koneksi.php';

$kelasList = [

    'X IPA 1',
    'X IPA 2',
    'X IPA 3',

    'X IPS 1',
    'X IPS 2',
    'X IPS 3',

    'XI IPA 1',
    'XI IPA 2',
    'XI IPA 3',

    'XI IPS 1',
    'XI IPS 2',
    'XI IPS 3',

    'XII IPA 1',
    'XII IPA 2',
    'XII IPA 3',

    'XII IPS 1',
    'XII IPS 2',
    'XII IPS 3'
];

$namaDepan = [
    'Ahmad',
    'Aisyah',
    'Bintang',
    'Citra',
    'Daffa',
    'Eka',
    'Fajar',
    'Gina',
    'Hafiz',
    'Intan',
    'Joko',
    'Kartika',
    'Lutfi',
    'Maya',
    'Nanda',
    'Olivia',
    'Putra',
    'Qori',
    'Rizky',
    'Salsa',
    'Tegar',
    'Ulfa',
    'Vino',
    'Wulan',
    'Yoga',
    'Zahra'
];

$namaBelakang = [
    'Saputra',
    'Wijaya',
    'Pratama',
    'Ramadhan',
    'Permata',
    'Lestari',
    'Maulana',
    'Ananda',
    'Firmansyah',
    'Aulia',
    'Hidayat',
    'Rahman',
    'Nugroho',
    'Putri',
    'Bella',
    'Anggraini'
];

$alamatList = [
    'Seputih Mataram',
    'Lampung Tengah',
    'Bandar Jaya',
    'Terbanggi Besar',
    'Gunung Sugih'
];

$nis = 1001;

foreach($kelasList as $kelas){

    for($i = 1; $i <= 20; $i++){

        $nama = $namaDepan[array_rand($namaDepan)] . ' ' .
                $namaBelakang[array_rand($namaBelakang)];

        $jk = rand(0,1) ? 'Laki-laki' : 'Perempuan';

        $alamat = $alamatList[array_rand($alamatList)];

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

        $nis++;
    }
}

echo "
<script>
alert('Semua siswa berhasil digenerate!');
window.location='data_siswa.php';
</script>
";
?>