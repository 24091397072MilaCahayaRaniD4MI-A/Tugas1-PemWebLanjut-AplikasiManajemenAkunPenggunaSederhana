<?php
class Pesan {
    public $teks = "Halo";

    public function tampilPesan() {
        return $this->teks . " " . $this->tambahan();
    }

    public function tambahan() {
        return "Dunia";
    }
}

$p = new Pesan();
echo $p->tampilPesan();
?>
