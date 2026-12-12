<?php
session_start();

require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/helpers.php';

// Endpoint untuk proses pemesanan dan pengecekan status.
$action = $_GET['action'] ?? '';
if ($action === 'pesan' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/../app/controllers/pesanan.php';
    exit;
}
if ($action === 'cek_status') {
    require __DIR__ . '/../app/controllers/cek_status.php';
    exit;
}

// Daftar halaman yang boleh diakses.
$halamanDiizinkan = ['beranda', 'layanan', 'pemesanan', 'jadwal', 'status'];
$halaman = $_GET['page'] ?? 'beranda';

if (!in_array($halaman, $halamanDiizinkan, true)) {
    $halaman = 'beranda';
}

$fileView = __DIR__ . '/../app/views/' . $halaman . '.php';

if (isset($_GET['partial']) && $_GET['partial'] === '1') {
    require $fileView;
    exit;
}

require __DIR__ . '/../app/views/layout/header.php';
require $fileView;
require __DIR__ . '/../app/views/layout/footer.php';
