<?php
/**
 * Kelas induk untuk seluruh metode pembayaran.
 */
abstract class Pembayaran {
    protected int $total;

    public function __construct(int $total) {
        $this->total = $total;
    }

    abstract public function prosesPembayaran(): string;
}

/**
 * Implementasi pembayaran tunai.
 */
class PembayaranTunai extends Pembayaran {
    public function prosesPembayaran(): string {
        return 'Pembayaran tunai sebesar ' . rupiah($this->total);
    }
}

/**
 * Implementasi pembayaran QRIS (simulasi).
 */
class PembayaranQRIS extends Pembayaran {
    public function prosesPembayaran(): string {
        return 'Pembayaran QRIS sebesar ' . rupiah($this->total);
    }
}
