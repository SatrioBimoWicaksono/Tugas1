<?php

$json_nama = '{"nama":"Naufal","umur":20,"kota":"Semarang"}';


$obj = json_decode($json_nama);


echo "<h3>Hasil Decode ke Object</h3>";
echo "Nama: " . $obj->nama . "<br>";
echo "Kota: " . $obj->kota . "<br>";


$arr = json_decode($json_nama, true);

 
echo "<h3>Hasil Decode ke Array</h3>";
echo "Nama: " . $arr['nama'] . "<br>";
echo "Umur: " . $arr['umur'] . "<br>";
?>