<?php
require_once __DIR__ . '/LayananLaundry.php';

/**
 * Menyimpan informasi pesanan dan menghitung total biayanya.
 */
class Pesanan {
    private string $nama;
    private string $layanan;
    private float $berat;
    private bool $jemput;

    public function __construct(string $nama, string $layanan, float $berat, bool $jemput) {
        $this->nama = $nama;
        $this->layanan = $layanan;
        $this->berat = $berat;
        $this->jemput = $jemput;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function getTotal(): int {
        $laundry = new LayananLaundry();

        return $laundry->hitungBiaya(
            $this->layanan,
            $this->berat,
            $this->jemput
        );
    }
}
