<?php

// Class Induk
class Produk {
    public $nama, $harga;

    public function __construct($nama, $harga) {
        $this->nama = $nama;
        $this->harga = $harga;
    }

    public function getInfo() {
        return "$this->nama | Rp. $this->harga";
    }
}

// Class Anak
class Komik extends Produk {
    public $halaman;

    public function __construct($nama, $harga, $halaman) {
        parent::__construct($nama, $harga);
        $this->halaman = $halaman;
    }

    // Overriding method getInfo dari parent
    public function getInfo() {
        return "Komik: {$this->nama} | Rp. {$this->harga} - {$this->halaman} Halaman";
    }
}

class Game extends Produk {
    public $jamMain;

    public function __construct($nama, $harga, $jamMain) {
        parent::__construct($nama, $harga);
        $this->jamMain = $jamMain;
    }

    // Overriding juga
    public function getInfo() {
        return "Game: {$this->nama} | Rp. {$this->harga} - {$this->jamMain} Jam Main";
    }
}

// Objek
$komik1 = new Komik("One Piece", 45000, 200);
$game1 = new Game("Mobile Legends", 0, 100);

echo $komik1->getInfo() . "<br>";
echo $game1->getInfo();
