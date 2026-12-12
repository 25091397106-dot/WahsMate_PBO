<?php $user = current_user(); $pageTitle = $pageTitle ?? 'WashMate'; $flash = get_flash(); ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | WashMate</title>
<link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= e(url('index.php?page=' . ($user ? ($user['role'] === 'admin' ? 'admin' : 'customer') : 'welcome'))) ?>"><span class="brand-mark">W</span><span>Wash<span>Mate</span><small>LAUNDRY CARE</small></span></a>
  <button class="menu-toggle" type="button" aria-label="Buka navigasi" data-menu-toggle>☰</button>
  <nav class="nav" data-nav>
  <?php if (!$user): ?>
    <a href="<?= e(url('index.php?page=welcome')) ?>">Beranda</a><a href="<?= e(url('index.php?page=services')) ?>">Layanan</a><a class="nav-login" href="<?= e(url('index.php?page=login&role=pelanggan')) ?>">Masuk</a>
  <?php elseif ($user['role'] === 'admin'): ?>
    <a href="<?= e(url('index.php?page=admin')) ?>">Dashboard</a><a href="<?= e(url('index.php?page=admin_orders')) ?>">Pesanan</a><a href="<?= e(url('index.php?page=admin_customers')) ?>">Pelanggan</a><a href="<?= e(url('index.php?page=admin_services')) ?>">Layanan</a>
    <form method="post" action="<?= e(url('index.php?action=auth')) ?>" class="nav-logout"><?= csrf_field() ?><input type="hidden" name="action" value="logout"><button>Keluar</button></form>
  <?php else: ?>
    <a href="<?= e(url('index.php?page=customer')) ?>">Beranda</a><a href="<?= e(url('index.php?page=services')) ?>">Layanan</a><a href="<?= e(url('index.php?page=order')) ?>">Pesan Laundry</a><a href="<?= e(url('index.php?page=my_orders')) ?>">Pesanan Saya</a>
    <form method="post" action="<?= e(url('index.php?action=auth')) ?>" class="nav-logout"><?= csrf_field() ?><input type="hidden" name="action" value="logout"><button>Keluar</button></form>
  <?php endif; ?>
  </nav>
</header>
<main class="container">
<?php if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div><?php endif; ?>
