<?php

class ContohStatic {
    public static $angka = 1;

    public static function halo() {
        return "Halo! Ini angka ke-" . self::$angka++;
    }
}

// Panggil tanpa objek
echo ContohStatic::halo() . "<br>";
echo ContohStatic::halo() . "<br>";
echo ContohStatic::halo();
