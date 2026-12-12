<?php
require_once __DIR__ . '/../models/PesananModel.php';

header('Content-Type: text/plain; charset=utf-8');

$kode = strtoupper(trim($_GET['kode'] ?? ''));
$status = $kode !== '' ? pesanan_status($kode) : null;

echo $status ?? 'Kode pesanan tidak ditemukan.';
