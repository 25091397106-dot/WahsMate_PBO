<?php
require_once __DIR__ . '/LayananLaundry.php';
/** Objek pesanan dengan atribut private sebagai contoh encapsulation. */
class Pesanan {
    private string $nama;
    private string $layanan;
    private float $berat;
    private bool $jemput;
    private int $tarif;
    public function __construct(string $nama, string $layanan, float $berat, bool $jemput, int $tarif = 0) {
        $this->nama = $nama; $this->layanan = $layanan; $this->berat = $berat; $this->jemput = $jemput; $this->tarif = $tarif;
    }
    public function getNama(): string { return $this->nama; }
    public function getLayanan(): string { return $this->layanan; }
    public function getBerat(): float { return $this->berat; }
    public function getTotal(): int {
        $tarif = $this->tarif > 0 ? [$this->layanan => $this->tarif] : null;
        return (new LayananLaundry($tarif))->hitungBiaya($this->layanan, $this->berat, $this->jemput);
    }
}
