<?php

class Produk {
    public $nama;
    private $harga; // hanya bisa diakses dari dalam class

    public function __construct($nama, $harga) {
        $this->nama = $nama;
        $this->harga = $harga;
    }

    // Method ini bisa mengakses property private
    public function getHarga() {
        return "Rp. " . $this->harga;
    }
}

$produk1 = new Produk("Laptop ASUS", 15000000);

echo "Nama Produk: " . $produk1->nama . "<br>";
// echo "Harga: " . $produk1->harga; // ❌ ERROR: Cannot access private property
echo "Harga: " . $produk1->getHarga(); // ✅ Aman lewat method public
