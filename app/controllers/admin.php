<?php
require_once __DIR__ . '/../models/OrderModel.php';
require_once __DIR__ . '/../models/ServiceModel.php';
require_role('admin'); verify_csrf();
$action = $_POST['action'] ?? '';
if ($action === 'update_status') {
    $allowed = ['Pesanan diterima', 'Sedang diproses', 'Siap diambil', 'Selesai', 'Dibatalkan'];
    $id = (int) ($_POST['id'] ?? 0); $status = $_POST['status'] ?? ''; $note = trim($_POST['catatan_admin'] ?? '');
    if ($id > 0 && in_array($status, $allowed, true)) {
        order_update_status($id, $status, $note);
        set_flash('success', 'Status pesanan berhasil diperbarui.');
    } else set_flash('danger', 'Data perubahan status tidak valid.');
    redirect(url('index.php?page=admin_orders'));
}
if ($action === 'save_service') {
    $id = (int) ($_POST['id'] ?? 0); $kode = trim($_POST['kode'] ?? ''); $nama = trim($_POST['nama'] ?? '');
    $harga = (int) ($_POST['harga'] ?? 0); $deskripsi = trim($_POST['deskripsi'] ?? ''); $aktif = isset($_POST['aktif']) ? 1 : 0;
    if ($kode !== '' && $nama !== '' && $harga > 0) {
        service_save($id ?: null, $kode, $nama, $harga, $deskripsi, $aktif);
        set_flash('success', 'Data layanan berhasil disimpan.');
    } else set_flash('danger', 'Kode, nama, dan harga layanan wajib diisi.');
    redirect(url('index.php?page=admin_services'));
}
if ($action === 'delete_service') {
    service_delete((int) ($_POST['id'] ?? 0));
    set_flash('success', 'Layanan berhasil dihapus.');
    redirect(url('index.php?page=admin_services'));
}
redirect(url('index.php?page=admin'));
