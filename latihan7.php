<?php
// Abstract class
abstract class Kendaraan {
    abstract public function bergerak();
}

// Class turunan
class Motor extends Kendaraan {
    public function bergerak() {
        return "Motor bergerak menggunakan mesin";
    }
}

// Penggunaan
$motor = new Motor();
echo $motor->bergerak();
?>
