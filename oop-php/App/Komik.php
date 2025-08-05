<?php

namespace App;

use App\Produk\Produk;

class Komik extends Produk {
    public $halaman;

    public function __construct($nama, $harga, $halaman) {
        parent::__construct($nama, $harga);
        $this->halaman = $halaman;
    }

    public function getInfoProduk(): string {
        return "Komik: " . $this->getLabel() . " - {$this->halaman} Halaman";
    }
}
