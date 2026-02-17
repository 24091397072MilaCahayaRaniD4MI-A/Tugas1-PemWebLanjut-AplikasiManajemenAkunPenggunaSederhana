<?php
// Class pertama
class User {
    public $nama = "Mila";

    public function getNama() {
        return $this->nama;
    }
}

// Class kedua
class Cetak {
    public function tampilkan(User $user) {
        // akses PROPERTY dari class lain
        echo $user->nama . "<br>";

        // akses METHOD dari class lain
        echo $user->getNama();
    }
}

// DI LUAR CLASS
$user = new User();
$cetak = new Cetak();

$cetak->tampilkan($user);
?>
