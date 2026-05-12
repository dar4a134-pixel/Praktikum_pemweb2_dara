<?php
$ar_buah = ["Pepaya", "Mangga", "Pisang", "Jambu"];
//ganti sebuah element 
$ar_buah[2] = "jeruk";
//hapus sebuah element
unset($ar_buah[3]);
//nambah
$ar_buah[] = "Stoberry";
$ar_buah[] = "Jambu Air";
echo "=====CETAK DATA SAJA=====";
foreach($ar_buah as $buah){
    echo "<br/>buah " .$buah;
}
echo "<br/>=====CETAK KEY DAN VALUE=====";
foreach($ar_buah as $id => $buah){
    echo "<br/>buah " .$id. " = " .$buah;
}
