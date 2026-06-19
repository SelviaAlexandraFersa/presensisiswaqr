<?php
include 'koneksi.php';

$guru = [

['19800101', 'Drs. H. Budi Santoso', 'Matematika'],
['19800102', 'Dra. Siti Aminah', 'Bahasa Indonesia'],
['19800103', 'Rina Marlina, S.Pd', 'Bahasa Inggris'],
['19800104', 'Andi Wijaya, S.Pd', 'Fisika'],
['19800105', 'Dewi Lestari, S.Pd', 'Kimia'],

['19800106', 'Joko Susanto, S.Pd', 'Biologi'],
['19800107', 'Maya Sari, S.Pd', 'Ekonomi'],
['19800108', 'Arif Rahman, S.Pd', 'Sejarah'],
['19800109', 'Nita Anggraini, S.Pd', 'Geografi'],
['19800110', 'Hendra Gunawan, S.Pd', 'Sosiologi'],

['19800111', 'Lilis Handayani, S.Pd', 'Informatika'],
['19800112', 'Yudi Pratama, S.Pd', 'PJOK'],
['19800113', 'Sari Wulandari, S.Pd', 'Seni Budaya'],
['19800114', 'Doni Saputra, S.Pd', 'PKN'],
['19800115', 'Tika Ramadhani, S.Pd', 'Bahasa Arab'],

['19800116', 'Rahmat Hidayat, S.Pd', 'Agama Islam'],
['19800117', 'Wulan Puspita, S.Pd', 'BK'],
['19800118', 'Fajar Nugroho, S.Pd', 'Matematika'],
['19800119', 'Rizky Firmansyah, S.Pd', 'Bahasa Inggris'],
['19800120', 'Aulia Rahman, S.Pd', 'Biologi'],

['19800121', 'Putri Amelia, S.Pd', 'Kimia'],
['19800122', 'Yoga Saputra, S.Pd', 'Fisika'],
['19800123', 'Citra Lestari, S.Pd', 'Ekonomi'],
['19800124', 'Nanda Prakoso, S.Pd', 'Sejarah'],
['19800125', 'Olivia Ananda, S.Pd', 'Geografi'],

['19800126', 'Kartika Dewi, S.Pd', 'Sosiologi'],
['19800127', 'Ahmad Fauzan, S.Pd', 'Informatika'],
['19800128', 'Gina Aprilia, S.Pd', 'PJOK'],
['19800129', 'Hafiz Pratama, S.Pd', 'BK'],
['19800130', 'Intan Permata, S.Pd', 'Bahasa Indonesia']

];

foreach($guru as $g){

    $nip = $g[0];
    $nama = $g[1];
    $mapel = $g[2];

    $no_hp = '08' . rand(1111111111,9999999999);

    $alamat = 'Lampung Tengah';

    mysqli_query($conn, "INSERT INTO guru(
        nip,
        nama,
        mapel,
        no_hp,
        alamat
    ) VALUES(
        '$nip',
        '$nama',
        '$mapel',
        '$no_hp',
        '$alamat'
    )");

}

echo "
<script>
alert('30 data guru berhasil digenerate!');
window.location='data_guru.php';
</script>
";
?>