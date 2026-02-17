<?php
// Class induk (parent)
class Kendaraan {
    protected $merek;

    public function setMerek($merek) {
        $this->merek = $merek;
    }
}

// Class turunan (child)
class Mobil extends Kendaraan {
    public function info() {
        return "Merek kendaraan: " . $this->merek;
    }
}

// Penggunaan
$mobil = new Mobil();
$mobil->setMerek("Toyota");
echo $mobil->info();
?>
