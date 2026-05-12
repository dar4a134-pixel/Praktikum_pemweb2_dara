<?php
//deklarasi & inisialisasi variabel
$nama_siswa = "Dara";
$berat_badan = 52;
$umur = 19;
//cetakm concatenasi
echo "Nama Siswa : " . $nama_siswa; 
?>
<br/><b>Data Siswa</b><br/>
<ul>
    <li>Nama Siswa : <?= $nama_siswa; ?></li>
    <li>Berat Badan : <?= $berat_badan; ?> kg</li>
    <li>Umur : <?= $umur; ?> tahun</li>
</ul>
