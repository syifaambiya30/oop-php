<?php

require_once 'App/Produk/Produk.php';

use App\Produk\Produk;

$produk1 = new Produk("Naruto", 50000);

// Mengubah nama menggunakan setter
$produk1->setNama("One Piece");

// Menampilkan nama menggunakan getter
echo $produk1->getNama(); // Output: One Piece

echo "<br>";

echo $produk1->getLabel(); // Output: One Piece | Rp. 50000
