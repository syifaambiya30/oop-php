<?php

// Abstract class
abstract class Produk {
    protected $nama, $harga;

    public function __construct($nama, $harga) {
        $this->nama = $nama;
        $this->harga = $harga;
    }

    // Method biasa
    public function getLabel() {
        return "$this->nama | Rp. $this->harga";
    }

    // Abstract method (harus di-override)
    abstract public function getInfoProduk();
}

// Class turunan Wajib override method abstract
class Komik extends Produk {
    public $halaman;

    public function __construct($nama, $harga, $halaman) {
        parent::__construct($nama, $harga);
        $this->halaman = $halaman;
    }

    public function getInfoProduk() {
        return "Komik: " . $this->getLabel() . " - {$this->halaman} Halaman";
    }
}

class Game extends Produk {
    public $jamMain;

    public function __construct($nama, $harga, $jamMain) {
        parent::__construct($nama, $harga);
        $this->jamMain = $jamMain;
    }

    public function getInfoProduk() {
        return "Game: " . $this->getLabel() . " - {$this->jamMain} Jam";
    }
}

// Buat object dari class turunan
$produk1 = new Komik("One Piece", 50000, 300);
$produk2 = new Game("Mobile Legends", 0, 500);

echo $produk1->getInfoProduk() . "<br>";
echo $produk2->getInfoProduk();
