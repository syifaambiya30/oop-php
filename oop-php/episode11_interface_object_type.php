<?php

// Interface
interface InfoProduk {
    public function getInfoProduk();
}

// Class dasar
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

// Class turunan yang implement interface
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

// Gunakan interface sebagai type hint
class CetakInfoProduk {
    public function cetak(InfoProduk $produk) {
        return $produk->getInfoProduk();
    }
}

// Uji coba
$komik = new Komik("Detective Conan", 40000, 250);
$game = new Game("Valorant", 0, 300);

$cetak = new CetakInfoProduk();
echo $cetak->cetak($komik) . "<br>";
echo $cetak->cetak($game);
