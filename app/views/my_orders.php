
<?php
require_once __DIR__ . '/../models/OrderModel.php';

$orders = orders_for_customer(
    (int) current_user()['id']
);
?>

<section class="page-heading">
    <span class="eyebrow">ORDER HISTORY</span>
    <h1>Pesanan saya.</h1>
    <p>Pantau perkembangan setiap pesanan laundrymu.</p>
</section>

<section class="panel">

    <div class="panel-heading">
        <h2>Riwayat pesanan</h2>

        <a
            class="btn btn-primary btn-small"
            href="<?= e(url('index.php?page=order')) ?>"
        >
            ＋ Pesanan baru
        </a>
    </div>

    <?php if (!$orders): ?>

        <div class="empty-state">
            <div>🧺</div>
            <h3>Belum ada riwayat pesanan</h3>

            <a
                class="btn btn-primary"
                href="<?= e(url('index.php?page=order')) ?>"
            >
                Buat pesanan
            </a>
        </div>

    <?php else: ?>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Layanan</th>
                        <th>Berat</th>
                        <th>Pembayaran</th>
                        <th>Total</th>
                        <th>Tanggal</th>
                        <th>Status pengerjaan</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($orders as $o): ?>

                        <tr>
                            <td>
                                <strong><?= e($o['kode_pesanan']) ?></strong>
                            </td>

                            <td><?= e($o['layanan']) ?></td>

                            <td><?= e($o['berat']) ?> kg</td>

                            <td>
                                <?= e(strtoupper($o['pembayaran'])) ?>
                            </td>

                            <td><?= e(rupiah($o['total'])) ?></td>

                            <td>
                                <?= e(format_tanggal($o['created_at'] ?? null)) ?>
                            </td>

                            <td>
                                <span class="status-pill">
                                    <?= e($o['status']) ?>
                                </span>

                                <small class="table-note">
                                    <?= e(order_status_description($o['status'] ?? '')) ?>
                                </small>

                                <?php if (!empty($o['catatan_admin'])): ?>
                                    <small class="table-note">
                                        Catatan admin:
                                        <?= e($o['catatan_admin']) ?>
                                    </small>
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>

</section>
