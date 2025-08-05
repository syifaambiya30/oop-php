<?php

// Membuat class Mahasiswa
class Mahasiswa {
    // property (data)
    public $nama;
    public $nim;

    // method (perilaku)
    public function tampilkanNama() {
        return "Halo, nama saya " . $this->nama;
    }
}

// Membuat object dari class Mahasiswa
$mahasiswa1 = new Mahasiswa();
$mahasiswa1->nama = "Reva";
$mahasiswa1->nim = "123456";

$mahasiswa2 = new Mahasiswa();
$mahasiswa2->nama = "Bara";
$mahasiswa2->nim = "654321";

// Menampilkan data object
echo $mahasiswa1->tampilkanNama() . "<br>";
echo $mahasiswa2->tampilkanNama();
