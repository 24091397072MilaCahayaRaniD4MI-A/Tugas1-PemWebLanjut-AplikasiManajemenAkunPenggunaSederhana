<?php
// Class induk
class Hewan {
    public function suara() {
        return "Hewan bersuara";
    }
}

// Class turunan
class Kucing extends Hewan {
    public function suara() {
        return "Meong";
    }
}

class Anjing extends Hewan {
    public function suara() {
        return "Guk guk";
    }
}

// Penggunaan polymorphism
$daftarHewan = [new Kucing(), new Anjing()];

foreach ($daftarHewan as $hewan) {
    echo $hewan->suara() . "<br>";
}
?>
