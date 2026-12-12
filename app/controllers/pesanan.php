<?php
require_once __DIR__ . '/../models/PesananModel.php';
require_once __DIR__ . '/../classes/Pesanan.php';
require_once __DIR__ . '/../classes/Pembayaran.php';
require_once __DIR__ . '/../helpers.php';

// Endpoint ini mengembalikan JSON untuk dikonsumsi JavaScript.
header('Content-Type: application/json; charset=utf-8');

try {
    $nama = trim($_POST['nama'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $layanan = $_POST['layanan'] ?? '';
    $berat = (float) ($_POST['berat'] ?? 0);
    $jemput = isset($_POST['jemput']);
    $alamat = trim($_POST['alamat'] ?? '');
    $pembayaran = $_POST['pembayaran'] ?? '';

    $layananValid = ['cuci_setrika', 'cuci_kering', 'setrika'];

    if (
        mb_strlen($nama) < 2 ||
        mb_strlen($nama) > 100 ||
        !preg_match('/^[0-9]{10,15}$/', $telepon) ||
        !in_array($layanan, $layananValid, true) ||
        !is_finite($berat) ||
        $berat <= 0 ||
        ($jemput && $alamat === '') ||
        !in_array($pembayaran, ['tunai', 'qris'], true)
    ) {
        http_response_code(422);
        echo json_encode(['berhasil' => false, 'pesan' => 'Data pesanan tidak valid.']);
        exit;
    }

    $pesanan = new Pesanan($nama, $layanan, $berat, $jemput);
    $total = $pesanan->getTotal();

    // Polymorphism: objek pembayaran menjalankan method yang sama
    // dengan implementasi berbeda sesuai jenis pembayarannya.
    $metodePembayaran = $pembayaran === 'tunai'
        ? new PembayaranTunai($total)
        : new PembayaranQRIS($total);

    $keteranganPembayaran = $metodePembayaran->prosesPembayaran();

    $kode = pesanan_tambah([
        'nama' => $nama,
        'telepon' => $telepon,
        'layanan' => $layanan,
        'berat' => $berat,
        'jemput' => $jemput ? 1 : 0,
        'alamat' => $alamat,
        'pembayaran' => $pembayaran,
        'total' => $total
    ]);

    echo json_encode([
        'berhasil' => true,
        'kode' => $kode,
        'total' => $total,
        'pembayaran' => $pembayaran,
        'keterangan' => $keteranganPembayaran
    ]);
} catch (Throwable $error) {
    http_response_code(500);
    echo json_encode(['berhasil' => false, 'pesan' => 'Terjadi kesalahan saat menyimpan pesanan.']);
}
