<?php
/**
 * Kelas induk pembayaran.
 * Menerapkan abstraction dan encapsulation.
 */
abstract class Pembayaran
{
    protected int $total;

    public function __construct(int $total)
    {
        $this->total = $total;
    }

    abstract public function prosesPembayaran(): string;
}

/**
 * Kelas pembayaran tunai.
 * Menerapkan inheritance dan polymorphism.
 */
class PembayaranTunai extends Pembayaran
{
    public function prosesPembayaran(): string
    {
        return 'Pembayaran dilakukan secara tunai sebesar '
            . rupiah($this->total) . '.';
    }
}

/**
 * Kelas pembayaran QRIS.
 * Menerapkan inheritance dan polymorphism.
 */
class PembayaranQRIS extends Pembayaran
{
    public function prosesPembayaran(): string
    {
        return 'Pembayaran menggunakan QRIS (simulasi) sebesar '
            . rupiah($this->total) . '.';
    }
}