<?php

spl_autoload_register(function($class) {
    $path = __DIR__ . DIRECTORY_SEPARATOR . str_replace('\\', DIRECTORY_SEPARATOR, $class) . '.php';

    if (file_exists($path)) {
        require_once $path;
    } else {
        echo "Class not found: $path";
    }
});

use App\Komik;
use App\Game;

$komik = new Komik("Bleach", 40000, 120);
$game = new Game("Free Fire", 0, 999);

echo $komik->getInfoProduk() . "<br>";
echo $game->getInfoProduk();
