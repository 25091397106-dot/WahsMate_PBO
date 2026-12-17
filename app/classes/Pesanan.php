<?php
require_once __DIR__ . '/LayananLaundry.php';
/**
 * Kelas Pesanan menerapkan konsep encapsulation.
 */
class Pesanan
{
    private string $nama;
    private string $layanan;
    private float $berat;
    private bool $jemput;
    private int $tarif;

    // Constructor untuk menginisialisasi data pesanan
    public function __construct(
        string $nama,
        string $layanan,
        float $berat,
        bool $jemput,
        int $tarif = 0
    ) {
        $this->nama = $nama;
        $this->layanan = $layanan;
        $this->berat = $berat;
        $this->jemput = $jemput;
        $this->tarif = $tarif;
    }

    // Mengambil nama pelanggan
    public function getNama(): string
    {
        return $this->nama;
    }

    // Mengambil jenis layanan
    public function getLayanan(): string
    {
        return $this->layanan;
    }

    // Mengambil berat laundry
    public function getBerat(): float
    {
        return $this->berat;
    }

    // Menghitung total biaya pesanan
    public function getTotal(): int
    {
        $tarif = $this->tarif > 0
            ? [$this->layanan => $this->tarif]
            : null;

        return (new LayananLaundry($tarif))->hitungBiaya(
            $this->layanan,
            $this->berat,
            $this->jemput
        );
    }
}