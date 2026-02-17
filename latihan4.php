<?php
class Rekening {
    private $saldo; // Tidak bisa diakses langsung

    public function __construct($saldoAwal) {
        $this->saldo = $saldoAwal;
    }
    public function getSaldo() {
        return "Rp " . number_format($this->saldo);
    }
    public function setor($jumlah) {
        if ($jumlah > 0) $this->saldo += $jumlah;
    }
}

$akun = new Rekening(100000);
// $akun->saldo = 0; // Error jika di-uncomment
$akun->setor(50000);
echo "Saldo Akhir: " . $akun->getSaldo();
?>
