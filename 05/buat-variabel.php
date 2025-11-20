<?php

// ini adalah contoh variabel
$nama_barang = "Kopi C++";
$harga = 4000;

// membuat variabel baru
$stok = 40;

// mengisi ulang variabel dengan nilai baru
$stok = 34;

$nama_barang = "Buku PHP";   // <-- menggunakan camelCase
$namaPembeli = "Petani Kode"; 

// tiga variabel ini akan dianggap berbeda karena bersifat case sensitive
$Belajar = "Isi A";
$BELAJAR = "Isi B";
$belajar = "Isi C";

// ------------------------------
// Cara manggil / menampilkan variabel
// ------------------------------

echo "Nama Barang: " . $nama_barang . "<br>";
echo "Harga: " . $harga . "<br>";
echo "Stok: " . $stok . "<br>";
echo "Nama Pembeli: " . $namaPembeli . "<br>";

echo "<hr>";

echo "Belajar 1: " . $Belajar . "<br>";
echo "Belajar 2: " . $BELAJAR . "<br>";
echo "Belajar 3: " . $belajar . "<br>";

?>
