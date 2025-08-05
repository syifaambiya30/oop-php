<?php

namespace App;

use App\Produk\Produk;

class Game extends Produk {
    public $jamMain;

    public function __construct($nama, $harga, $jamMain) {
        parent::__construct($nama, $harga);
        $this->jamMain = $jamMain;
    }

    public function getInfoProduk(): string {
        return "Game: " . $this->getLabel() . " - {$this->jamMain} Jam";
    }
}
