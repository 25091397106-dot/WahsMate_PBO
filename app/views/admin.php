<?php
require_once __DIR__ . '/../models/OrderModel.php';
require_once __DIR__ . '/../models/UserModel.php';

$counts = order_counts();
$orders = array_slice(orders_all(), 0, 6);
$customers = user_customers();
?>

<!-- Header Dashboard Admin -->
<section class="welcome-line">

    <div>
        <span class="eyebrow">ADMIN CONTROL CENTER</span>

        <h1>Dashboard Admin</h1>

        <p>
            Selamat bekerja, <?= e(current_user()['nama']) ?>.
            Berikut ringkasan operasional WashMate.
        </p>
    </div>

    <a class="btn btn-primary"
       href="<?= e(url('index.php?page=admin_orders')) ?>">
        Kelola pesanan →
    </a>

</section>

<!-- Ringkasan statistik -->
<div class="stat-grid">

    <article class="stat-card">
        <span>Total pesanan</span>
        <strong><?= (int)($counts['total'] ?? 0) ?></strong>
        <small>Semua pesanan masuk</small>
    </article>

    <article class="stat-card">
        <span>Pesanan baru</span>
        <strong><?= (int)($counts['baru'] ?? 0) ?></strong>
        <small>Perlu ditinjau</small>
    </article>

    <article class="stat-card">
        <span>Sedang diproses</span>
        <strong><?= (int)($counts['proses'] ?? 0) ?></strong>
        <small>Dalam pengerjaan</small>
    </article>

    <article class="stat-card">
        <span>Pelanggan</span>
        <strong><?= count($customers) ?></strong>
        <small>Akun terdaftar</small>
    </article>

</div>

<!-- Daftar pesanan terbaru -->
<section class="panel">

    <div class="panel-heading">

        <div>
            <span class="eyebrow">LATEST ORDERS</span>
            <h2>Pesanan terbaru</h2>
        </div>

        <a class="text-link"
           href="<?= e(url('index.php?page=admin_orders')) ?>">
            Lihat semua →
        </a>

    </div>

    <?php if (!$orders): ?>

        <!-- Tampilan ketika belum ada pesanan -->
        <div class="empty-state">

            <div>📋</div>

            <h3>Belum ada pesanan masuk</h3>

            <p>Pesanan pelanggan akan muncul di halaman ini.</p>

        </div>

    <?php else: ?>

        <!-- Tabel pesanan terbaru -->
        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($orders as $o): ?>

                        <tr>

                            <td>
                                <strong>
                                    <?= e($o['kode_pesanan']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= e($o['nama']) ?>

                                <small class="table-note">
                                    <?= e($o['email'] ?? '') ?>
                                </small>
                            </td>

                            <td>
                                <?= e($o['layanan']) ?>
                            </td>

                            <td>
                                <?= e(rupiah($o['total'])) ?>
                            </td>

                            <td>
                                <span class="status-pill">
                                    <?= e($o['status']) ?>
                                </span>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</section>