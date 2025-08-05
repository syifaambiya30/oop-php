<?php

namespace App\Produk;

class CetakInfoProduk {
    public function cetak(Produk $produk): string {
        return $produk->getInfoProduk();
    }
}
