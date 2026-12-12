<?php
/**
 * Mengelola tarif dan perhitungan biaya layanan laundry.
 */
class LayananLaundry {
    private array $tarif = [
        'cuci_setrika' => 7000,
        'cuci_kering'  => 5000,
        'setrika'      => 4000
    ];

    public function hitungBiaya(string $layanan, float $berat, bool $jemput): int {
        if (!isset($this->tarif[$layanan]) || $berat <= 0) {
            throw new InvalidArgumentException('Layanan atau berat tidak valid.');
        }

        $biayaJemput = $jemput ? 5000 : 0;
        return (int) round($this->tarif[$layanan] * $berat + $biayaJemput);
    }
}
