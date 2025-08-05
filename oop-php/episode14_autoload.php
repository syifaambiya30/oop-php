<?php

// Autoloading class
spl_autoload_register(function($class) {
    require_once __DIR__ . "/App/$class.php";
});

// Langsung pakai class tanpa include
$komik = new Komik("Naruto", 35000, 100);
$game = new Game("GTA", 60000, 200);

echo $komik->getInfoProduk() . "<br>";
echo $game->getInfoProduk();
