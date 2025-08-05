<?php

class Produk {
    public $nama, $harga;

    public function __construct($nama, $harga) {
        $this->nama = $nama;
        $this->harga = $harga;
    }

    public function getLabel() {
        return "$this->nama | Rp. $this->harga";
    }
}

class Komik extends Produk {
    public $halaman;

    public function __construct($nama, $harga, $halaman) {
        parent::__construct($nama, $harga);
        $this->halaman = $halaman;
    }
}

class Game extends Produk {
    public $jamMain;

    public function __construct($nama, $harga, $jamMain) {
        parent::__construct($nama, $harga);
        $this->jamMain = $jamMain;
    }
}

// Function dengan tipe data parameter = class Produk
function cetakInfo(Produk $produk) {
    return "Info Produk: " . $produk->getLabel();
}

$komik = new Komik("One Piece", 40000, 200);
$game = new Game("Roblox", 600000, 50);

// Kirim object ke function
echo cetakInfo($komik) . "<br>";
echo cetakInfo($game);
