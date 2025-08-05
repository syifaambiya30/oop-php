<?php

class Produk {
    public $nama;
    public $harga;

    // Constructor otomatis dijalankan saat objek dibuat
    public function __construct($nama, $harga) {
        $this->nama = $nama;
        $this->harga = $harga;
    }

    public function getLabel() {
        return "$this->nama, Rp. $this->harga";
    }
}

// Buat object, langsung isi data lewat constructor
$produk1 = new Produk("Laptop ASUS", 15000000);
$produk2 = new Produk("Mouse Logitech", 350000);

echo "Produk 1: " . $produk1->getLabel() . "<br>";
echo "Produk 2: " . $produk2->getLabel();
