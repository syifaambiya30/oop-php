<?php

// Class Induk
class Produk {
    public $nama, $harga;

    public function __construct($nama, $harga) {
        $this->nama = $nama;
        $this->harga = $harga;
    }

    public function getLabel() {
        return "$this->nama, Rp. $this->harga";
    }
}

// Class Anak
class Komik extends Produk {
    public $jumlahHalaman;

    public function __construct($nama, $harga, $jumlahHalaman) {
        // panggil constructor parent
        parent::__construct($nama, $harga);
        $this->jumlahHalaman = $jumlahHalaman;
    }

    public function getInfoKomik() {
        return $this->getLabel() . " - {$this->jumlahHalaman} Halaman";
    }
}

// Membuat object dari class Komik (anak)
$komik1 = new Komik("Bara", 50000, 150);
echo $komik1->getInfoKomik();
