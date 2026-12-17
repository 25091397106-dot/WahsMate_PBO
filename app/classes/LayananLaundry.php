<?php

/**
 * Kelas untuk mengelola layanan dan biaya laundry.
 * Menerapkan konsep encapsulation dan struktur data array.
 */
class LayananLaundry
{
    private array $tarif;

    // Constructor untuk menginisialisasi tarif layanan
    public function __construct(?array $tarif = null)
    {
        $this->tarif = $tarif ?? [
            'cuci_setrika' => 7000,
            'cuci_kering' => 5000,
            'setrika' => 4000,
        ];
    }

    // Mengambil tarif berdasarkan jenis layanan
    public function getTarif(string $layanan): int
    {
        if (!isset($this->tarif[$layanan])) {
            throw new InvalidArgumentException(
                'Layanan tidak tersedia.'
            );
        }

        return $this->tarif[$layanan];
    }

    // Menghitung total biaya laundry
    public function hitungBiaya(
        string $layanan,
        float $berat,
        bool $jemput
    ): int {
        if ($berat <= 0 || !is_finite($berat)) {
            throw new InvalidArgumentException(
                'Berat harus lebih dari nol.'
            );
        }

        return (int) round(
            $this->getTarif($layanan) * $berat
            + ($jemput ? 5000 : 0)
        );
    }

    // Mengambil daftar layanan laundry
    public function getDaftarLayanan(): array
    {
        $daftar = [];

        foreach ($this->tarif as $kode => $harga) {
            $daftar[$kode] = [
                'nama' => ucwords(str_replace('_', ' ', $kode)),
                'harga' => $harga,
                'deskripsi' => 'Layanan laundry WashMate.'
            ];
        }

        return $daftar;
    }
}