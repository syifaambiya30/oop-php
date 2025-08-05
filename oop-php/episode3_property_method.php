<?php

// Membuat class Produk
class Produk {
    public $nama;
    public $harga;

    public function getLabel() {
        return "$this->nama, Rp. $this->harga";
    }
}

// Membuat object dari class Produk
$produk1 = new Produk();
$produk1->nama = "Laptop ASUS";
$produk1->harga = 15000000;

$produk2 = new Produk();
$produk2->nama = "Mouse Logitech";
$produk2->harga = 350000;

// Menampilkan properti dan method
echo "Produk 1: " . $produk1->getLabel() . "<br>";
echo "Produk 2: " . $produk2->getLabel();
