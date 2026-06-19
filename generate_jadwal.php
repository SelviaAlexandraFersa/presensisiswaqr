<?php
include 'koneksi.php';

$kelasList = [

'X IPA 1','X IPA 2','X IPA 3',
'X IPS 1','X IPS 2','X IPS 3',

'XI IPA 1','XI IPA 2','XI IPA 3',
'XI IPS 1','XI IPS 2','XI IPS 3',

'XII IPA 1','XII IPA 2','XII IPA 3',
'XII IPS 1','XII IPS 2','XII IPS 3'

];

$hariList = [
'Senin',
'Selasa',
'Rabu',
'Kamis',
'Jumat'
];

$mapelIPA = [

['Matematika','Drs. H. Budi Santoso'],
['Fisika','Andi Wijaya, S.Pd'],
['Kimia','Dewi Lestari, S.Pd'],
['Biologi','Joko Susanto, S.Pd'],
['Bahasa Indonesia','Dra. Siti Aminah'],
['Bahasa Inggris','Rina Marlina, S.Pd'],
['Informatika','Lilis Handayani, S.Pd'],
['PJOK','Yudi Pratama, S.Pd'],
['PKN','Doni Saputra, S.Pd'],
['Agama Islam','Rahmat Hidayat, S.Pd']

];

$mapelIPS = [

['Ekonomi','Maya Sari, S.Pd'],
['Geografi','Nita Anggraini, S.Pd'],
['Sosiologi','Hendra Gunawan, S.Pd'],
['Sejarah','Arif Rahman, S.Pd'],
['Bahasa Indonesia','Dra. Siti Aminah'],
['Bahasa Inggris','Rina Marlina, S.Pd'],
['Informatika','Lilis Handayani, S.Pd'],
['PJOK','Yudi Pratama, S.Pd'],
['PKN','Doni Saputra, S.Pd'],
['Agama Islam','Rahmat Hidayat, S.Pd']

];

$jamPelajaran = [

['07:00','08:30'],
['08:30','10:00'],
['10:00','11:30'],
['12:30','14:00']

];

foreach($kelasList as $kelas){

    if(strpos($kelas, 'IPA') !== false){

        $mapelList = $mapelIPA;

    } else {

        $mapelList = $mapelIPS;

    }

    foreach($hariList as $hari){

        shuffle($mapelList);

        for($i = 0; $i < 4; $i++){

            $mapel = $mapelList[$i][0];
            $guru = $mapelList[$i][1];

            $jam_mulai = $jamPelajaran[$i][0];
            $jam_selesai = $jamPelajaran[$i][1];

            mysqli_query($conn, "INSERT INTO jadwal(
                nama_guru,
                mapel,
                kelas,
                hari,
                jam_mulai,
                jam_selesai
            ) VALUES(
                '$guru',
                '$mapel',
                '$kelas',
                '$hari',
                '$jam_mulai',
                '$jam_selesai'
            )");

        }

    }

}

echo "
<script>
alert('Jadwal berhasil digenerate!');
window.location='data_jadwal.php';
</script>
";
?>