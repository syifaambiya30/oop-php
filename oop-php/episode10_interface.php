<?php

// Interface
interface InfoProduk {
    public function getInfoProduk();
}

// Class utama
abstract class Produk {
    protected $nama, $harga;

    public function __construct($nama, $harga) {
        $this->nama = $nama;
        $this->harga = $harga;
    }

    public function getLabel() {
        return "$this->nama | Rp. $this->harga";
    }
}

// Class turunan implement interface
class Komik extends Produk implements InfoProduk {
    public $halaman;

    public function __construct($nama, $harga, $halaman) {
        parent::__construct($nama, $harga);
        $this->halaman = $halaman;
    }

    public function getInfoProduk() {
        return "Komik: " . $this->getLabel() . " - {$this->halaman} Halaman";
    }
}

class Game extends Produk implements InfoProduk {
    public $jamMain;

    public function __construct($nama, $harga, $jamMain) {
        parent::__construct($nama, $harga);
        $this->jamMain = $jamMain;
    }

    public function getInfoProduk() {
        return "Game: " . $this->getLabel() . " - {$this->jamMain} Jam";
    }
}

// Cetak
$produk1 = new Komik("Doraemon", 35000, 120);
$produk2 = new Game("PUBG", 0, 999);

echo $produk1->getInfoProduk() . "<br>";
echo $produk2->getInfoProduk();
