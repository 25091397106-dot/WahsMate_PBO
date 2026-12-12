<?php
// Konfigurasi koneksi database untuk WashMate PBO.
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'washmate');

// Base URL otomatis mengikuti nama folder proyek di htdocs.
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/WashMate_PBO_Baru/public/index.php'));
define('BASE_URL', rtrim($scriptDir, '/') . '/');
