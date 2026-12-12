<?php
session_start();
require_once __DIR__ . '/../app/db.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/models/UserModel.php';

// Membuat akun admin demo satu kali jika belum tersedia.
ensure_default_admin();
$action = $_GET['action'] ?? '';
if ($action === 'auth' && $_SERVER['REQUEST_METHOD'] === 'POST') { require __DIR__ . '/../app/controllers/auth.php'; exit; }
if ($action === 'create_order' && $_SERVER['REQUEST_METHOD'] === 'POST') { require __DIR__ . '/../app/controllers/order.php'; exit; }
if ($action === 'admin' && $_SERVER['REQUEST_METHOD'] === 'POST') { require __DIR__ . '/../app/controllers/admin.php'; exit; }

$user = current_user();
$page = $_GET['page'] ?? ($user ? ($user['role'] === 'admin' ? 'admin' : 'customer') : 'welcome');
$publicPages = ['welcome', 'login', 'register', 'services'];
$customerPages = ['customer', 'order', 'my_orders'];
$adminPages = ['admin', 'admin_orders', 'admin_customers', 'admin_services'];
if (!in_array($page, array_merge($publicPages, $customerPages, $adminPages), true)) $page = 'welcome';
if (in_array($page, $customerPages, true)) require_role('pelanggan');
if (in_array($page, $adminPages, true)) require_role('admin');
if ($user && in_array($page, ['login', 'register', 'welcome'], true)) redirect(url('index.php?page=' . ($user['role'] === 'admin' ? 'admin' : 'customer')));
if ($page === 'login' && !isset($_GET['role'])) $_GET['role'] = 'pelanggan';
$pageTitle = ucwords(str_replace('_', ' ', $page));
require __DIR__ . '/../app/views/layout/header.php';
require __DIR__ . '/../app/views/' . $page . '.php';
require __DIR__ . '/../app/views/layout/footer.php';
