<?php

namespace App\Produk;

class Produk {
    public $judul;
    public $harga;

    // static property
    public static $jumlahProduk = 0;

    public function __construct($judul, $harga) {
        $this->judul = $judul;
        $this->harga = $harga;
        self::$jumlahProduk++; // setiap kali produk dibuat, increment
    }

    public function getInfoProduk(): string {
        return "$this->judul | Rp. $this->harga";
    }

    // static method
    public static function getJumlahProduk(): int {
        return self::$jumlahProduk;
    }
}
