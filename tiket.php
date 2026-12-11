<?php
class Tiket {
    private $harga;
    private $jumlah;

    public function __construct($harga, $jumlah) {
        $this->harga = $harga;
        $this->jumlah = $jumlah;
    }

    public function hitungTotal() {
        return $this->harga * $this->jumlah;
    }

    public function getStatus($jumlah) {
        if ($jumlah > 0) {
            return "Tersedia";
        } else {
            return "Tidak tersedia";
        }
    }
}
?>