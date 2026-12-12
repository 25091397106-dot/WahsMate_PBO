<?php
require_once __DIR__ . '/../models/OrderModel.php';
require_once __DIR__ . '/../models/ServiceModel.php';
require_once __DIR__ . '/../classes/Pesanan.php';
require_once __DIR__ . '/../classes/Pembayaran.php';
require_role('pelanggan'); verify_csrf();
$user = current_user();
$layanan = $_POST['layanan'] ?? ''; $berat = (float) ($_POST['berat'] ?? 0);
$jemput = isset($_POST['jemput']); $alamat = trim($_POST['alamat'] ?? '');
$pembayaran = $_POST['pembayaran'] ?? 'tunai';
$service = service_by_code($layanan);
if (!$service || $berat <= 0 || $berat > 100 || ($jemput && $alamat === '') || !in_array($pembayaran, ['tunai', 'qris'], true)) {
    set_flash('danger', 'Data pesanan tidak valid. Periksa layanan, berat, alamat, dan pembayaran.');
    redirect(url('index.php?page=order'));
}
$pesanan = new Pesanan($user['nama'], $layanan, $berat, $jemput, (int) $service['harga']);
$total = $pesanan->getTotal();
$payment = $pembayaran === 'tunai' ? new PembayaranTunai($total) : new PembayaranQRIS($total);
$code = order_create([
    'user_id' => (int) $user['id'], 'nama' => $user['nama'], 'telepon' => $user['telepon'],
    'layanan' => $layanan, 'berat' => $berat, 'jemput' => $jemput ? 1 : 0,
    'alamat' => $alamat, 'pembayaran' => $pembayaran, 'total' => $total
]);
set_flash('success', 'Pesanan berhasil dibuat dengan kode ' . $code . '. ' . $payment->prosesPembayaran());
redirect(url('index.php?page=my_orders'));
