<?php
// Variabel JSON
$jsonString = '{"nama":"Budi","umur":30,"kota":"Bandung"}';

// Decode ke bentuk PHP Object
$obj = json_decode($jsonString);
echo "Akses nilai dari Object:\n";
echo "Nama: " . $obj->nama . "\n";
echo "Umur: " . $obj->umur . "\n";
echo "Kota: " . $obj->kota . "\n";

// Decode ke bentuk PHP Array (menggunakan argumen true)
$arr = json_decode($jsonString, true);
echo "Akses nilai dari Array:\n";
echo "Nama: " . $arr["nama"] . "\n";
echo "Umur: " . $arr["umur"] . "\n";
echo "Kota: " . $arr["kota"] . "\n";
?>