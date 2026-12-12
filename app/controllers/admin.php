
<?php
require_once __DIR__ . '/../models/OrderModel.php';
require_once __DIR__ . '/../models/ServiceModel.php';

require_role('admin');
verify_csrf();

$action = $_POST['action'] ?? '';

if ($action === 'update_status') {

    $id = (int) ($_POST['id'] ?? 0);
    $status = trim($_POST['status'] ?? '');
    $note = trim($_POST['catatan_admin'] ?? '');

    $order = $id > 0 ? order_by_id($id) : null;

    if (!$order) {
        set_flash('danger', 'Pesanan tidak ditemukan.');
        redirect(url('index.php?page=admin_orders'));
    }

    $allowed = order_status_options($order['layanan']);

    // Mempertahankan status lama agar tetap bisa diperbarui.
    if (($order['status'] ?? '') === 'Sedang diproses') {
        $allowed[] = 'Sedang diproses';
    }

    if (in_array($status, $allowed, true)) {
        order_update_status($id, $status, $note);

        set_flash(
            'success',
            'Status pesanan berhasil diperbarui.'
        );
    } else {
        set_flash(
            'danger',
            'Status tidak sesuai dengan jenis layanan pesanan.'
        );
    }

    redirect(url('index.php?page=admin_orders'));
}

if ($action === 'save_service') {

    $id = (int) ($_POST['id'] ?? 0);
    $kode = trim($_POST['kode'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $harga = (int) ($_POST['harga'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $aktif = isset($_POST['aktif']) ? 1 : 0;

    if ($kode !== '' && $nama !== '' && $harga > 0) {

        service_save(
            $id ?: null,
            $kode,
            $nama,
            $harga,
            $deskripsi,
            $aktif
        );

        set_flash('success', 'Data layanan berhasil disimpan.');

    } else {
        set_flash(
            'danger',
            'Kode, nama, dan harga layanan wajib diisi.'
        );
    }

    redirect(url('index.php?page=admin_services'));
}

if ($action === 'delete_service') {

    service_delete((int) ($_POST['id'] ?? 0));

    set_flash('success', 'Layanan berhasil dihapus.');

    redirect(url('index.php?page=admin_services'));
}

redirect(url('index.php?page=admin'));