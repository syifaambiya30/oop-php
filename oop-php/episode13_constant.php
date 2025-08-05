<?php

class Produk {
    const LOKASI_PABRIK = "Bandung";

    public function tampilkanLokasi() {
        return self::LOKASI_PABRIK;
    }
}

// Akses tanpa object
echo Produk::LOKASI_PABRIK . "<br>";

// Akses lewat method
$produk1 = new Produk();
echo $produk1->tampilkanLokasi();
