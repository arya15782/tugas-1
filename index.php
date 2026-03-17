<?php
include "Mahasiswa.php";

echo "<h3>Data Mahasiswa:</h3>";

$mahasiswaTI = new Mahasiswa();
$mahasiswaTI->setData('A11.2000.00001', 'Fulan', 'Teknik Informatika');

// Objek kedua
$mahasiswaSI = new Mahasiswa();
$mahasiswaSI->setData('A12.2000.00001', 'Junior', 'Sistem Informasi');

// Objek ketiga
$mahasiswaMI = new Mahasiswa();
$mahasiswaMI->setData('A11.2024.15782', 'Arya Eka', 'Teknik Infromatika');

// Menampilkan data menggunakan method getData() 
echo "<h4>Menggunakan method getData():</h4>";
echo "<pre>";
print_r($mahasiswaTI->getData());
print_r($mahasiswaSI->getData());
print_r($mahasiswaMI->getData());
echo "</pre>";

// Latihan 2: Menampilkan data menggunakan method baru tampilkanData()
echo "<h4>Menggunakan method tampilkanData():</h4>";
$mahasiswaTI->tampilkanData();
$mahasiswaSI->tampilkanData();
$mahasiswaMI->tampilkanData();


?>