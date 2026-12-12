<?php
require_once __DIR__ . '/../db.php';

/**
 * Menyimpan pesanan baru dan membuat kode pesanan otomatis.
 */
function pesanan_tambah(array $data): string {
    $koneksi = db();
    $status = 'Pesanan diterima';

    $stmt = $koneksi->prepare(
        'INSERT INTO pesanan
        (kode_pesanan, nama, telepon, layanan, berat, jemput, alamat, pembayaran, total, status)
        VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );

    $nama = $data['nama'];
    $telepon = $data['telepon'];
    $layanan = $data['layanan'];
    $berat = (float) $data['berat'];
    $jemput = (int) $data['jemput'];
    $alamat = $data['alamat'];
    $pembayaran = $data['pembayaran'];
    $total = (int) $data['total'];

    $stmt->bind_param(
        'sssdissis',
        $nama,
        $telepon,
        $layanan,
        $berat,
        $jemput,
        $alamat,
        $pembayaran,
        $total,
        $status
    );
    $stmt->execute();

    $id = $koneksi->insert_id;
    $kode = 'WM' . str_pad((string) $id, 3, '0', STR_PAD_LEFT);

    $update = $koneksi->prepare('UPDATE pesanan SET kode_pesanan = ? WHERE id = ?');
    $update->bind_param('si', $kode, $id);
    $update->execute();

    return $kode;
}

/**
 * Mengambil status pesanan berdasarkan kode.
 */
function pesanan_status(string $kode): ?string {
    $stmt = db()->prepare('SELECT status FROM pesanan WHERE kode_pesanan = ?');
    $stmt->bind_param('s', $kode);
    $stmt->execute();
    $stmt->bind_result($status);

    return $stmt->fetch() ? $status : null;
}
