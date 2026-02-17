<?php

//prosedural.php
$panjang1 = 10;
$lebar1 = 5;
$tinggi1 = 5;

function hitungVolume($p, $l, $t) {
    return $p * $l * $t;
}

echo "Volume Balok 1: " . hitungVolume($panjang1, $lebar1, $tinggi1);
?>