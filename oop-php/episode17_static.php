<?php

require_once 'App/Produk/Produk.php';
require_once 'App/Produk/CetakInfoProduk.php';

use App\Produk\Produk;
use App\Produk\CetakInfoProduk;

// Buat 2 object produk
$produk1 = new Produk("One Piece", 30000);
$produk2 = new Produk("Naruto", 25000);

// Cetak total produk
echo Produk::getJumlahProduk(); // Akan tampil "2"
