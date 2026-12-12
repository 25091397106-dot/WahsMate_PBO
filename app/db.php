<?php
require_once __DIR__ . '/../config/config.php';

function db(): mysqli {
    static $koneksi = null;

    if ($koneksi === null) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $koneksi = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $koneksi->set_charset('utf8mb4');
    }

    return $koneksi;
}
