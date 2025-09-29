<?php
// 1. buat sebuah variabel array 
$mahasiswa = [
    "nama" => "Naufal",
    "umur" => 20,
    "kota" => "Semarang",
    "aktif" => "Aktif"
];

echo json_encode($mahasiswa);
?>