<?php
/** Kelas induk pembayaran untuk menerapkan abstraction dan inheritance. */
abstract class Pembayaran {
    protected int $total;
    public function __construct(int $total) { $this->total = $total; }
    abstract public function prosesPembayaran(): string;
}
class PembayaranTunai extends Pembayaran {
    public function prosesPembayaran(): string { return 'Pembayaran dilakukan secara tunai sebesar ' . rupiah($this->total) . '.'; }
}
class PembayaranQRIS extends Pembayaran {
    public function prosesPembayaran(): string { return 'Pembayaran menggunakan QRIS (simulasi) sebesar ' . rupiah($this->total) . '.'; }
}
