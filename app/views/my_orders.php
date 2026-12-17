<?php
require_once __DIR__ . '/../models/OrderModel.php';

$orders = orders_for_customer((int) current_user()['id']);

$stepsByService = [
    'cuci_setrika' => [
        'Pesanan diterima',
        'Sedang dicuci',
        'Sedang dikeringkan',
        'Sedang disetrika',
        'Siap diambil',
        'Selesai'
    ],

    'cuci_kering' => [
        'Pesanan diterima',
        'Sedang dicuci',
        'Sedang dikeringkan',
        'Siap diambil',
        'Selesai'
    ],

    'setrika' => [
        'Pesanan diterima',
        'Sedang disetrika',
        'Siap diambil',
        'Selesai'
    ]
];

$statusDescriptions = [
    'Pesanan diterima' => 'Pesanan berhasil diterima dan menunggu pengerjaan.',
    'Sedang dicuci' => 'Pakaianmu sedang dicuci oleh petugas laundry.',
    'Sedang dikeringkan' => 'Pakaian sedang melalui proses pengeringan.',
    'Sedang disetrika' => 'Pakaian sedang disetrika agar lebih rapi.',
    'Sedang diproses' => 'Pesananmu sedang dikerjakan oleh petugas.',
    'Siap diambil' => 'Pakaian sudah bersih dan siap diambil.',
    'Selesai' => 'Pesanan sudah selesai.',
    'Dibatalkan' => 'Pesanan telah dibatalkan.'
];
?>

<div class="customer-page customer-history">

    <section class="customer-page-hero">
        <span class="customer-eyebrow">YOUR ORDER HISTORY</span>
        <h1>Pesanan saya.</h1>
        <p>
            Pantau setiap tahap pengerjaan laundrymu
            dengan mudah melalui WashMate.
        </p>
    </section>

    <section class="customer-section">

        <div class="customer-section-heading">
            <div>
                <span class="customer-eyebrow">ORDER TRACKING</span>
                <h2>Riwayat laundry</h2>
                <p>Semua pesananmu tersimpan di sini.</p>
            </div>

            <a href="<?= e(url('index.php?page=order')) ?>"
               class="customer-btn customer-btn-primary">
                + Pesanan Baru
            </a>
        </div>

        <?php if (!$orders): ?>

            <div class="customer-empty">
                <span>🧺</span>
                <h3>Belum ada riwayat pesanan</h3>
                <p>Pesan laundry pertamamu sekarang.</p>

                <a href="<?= e(url('index.php?page=order')) ?>"
                   class="customer-btn customer-btn-primary">
                    Buat Pesanan
                </a>
            </div>

        <?php else: ?>

            <div class="customer-history-list">

                <?php foreach ($orders as $o): ?>

                    <?php
                    $serviceCode = strtolower($o['layanan'] ?? '');

                    $steps = $stepsByService[$serviceCode]
                        ?? $stepsByService['cuci_setrika'];

                    $status = $o['status'] ?? 'Pesanan diterima';

                    $currentIndex = array_search($status, $steps, true);

                    if ($status === 'Sedang diproses') {
                        $currentIndex = 1;
                    }

                    $isCancelled = $status === 'Dibatalkan';

                    $description = $statusDescriptions[$status]
                        ?? 'Status pesanan sedang diperbarui.';

                    if ($currentIndex === false) {
                        $currentIndex = -1;
                    }
                    ?>

                    <article class="customer-history-card">

                        <div class="customer-history-top">

                            <div class="customer-history-code">
                                <div class="customer-order-icon">🧺</div>

                                <div>
                                    <strong><?= e($o['kode_pesanan']) ?></strong>
                                    <small>
                                        <?= e(format_tanggal($o['created_at'] ?? null)) ?>
                                    </small>
                                </div>
                            </div>

                            <span class="customer-status-pill <?= $isCancelled ? 'status-cancelled' : '' ?>">
                                <?= e($status) ?>
                            </span>

                        </div>

                        <div class="customer-history-details">

                            <div>
                                <small>Jenis layanan</small>
                                <strong>
                                    <?= e(ucwords(str_replace('_', ' ', $o['layanan']))) ?>
                                </strong>
                            </div>

                            <div>
                                <small>Berat pakaian</small>
                                <strong><?= e($o['berat']) ?> kg</strong>
                            </div>

                            <div>
                                <small>Pembayaran</small>
                                <strong><?= e(strtoupper($o['pembayaran'])) ?></strong>
                            </div>

                            <div>
                                <small>Total pembayaran</small>
                                <strong><?= e(rupiah($o['total'])) ?></strong>
                            </div>

                        </div>

                        <div class="customer-progress-info">
                            <strong>Perkembangan pesanan</strong>
                            <p><?= e($description) ?></p>
                        </div>

                        <?php if ($isCancelled): ?>

                            <div class="customer-cancelled-note">
                                Pesanan ini tidak dilanjutkan.
                            </div>

                        <?php else: ?>

                            <div class="customer-progress">

                                <?php foreach ($steps as $index => $step): ?>

                                    <?php
                                    $stepClass = '';

                                    if ($index < $currentIndex) {
                                        $stepClass = 'is-done';
                                    } elseif ($index === $currentIndex) {
                                        $stepClass = 'is-current';
                                    } elseif ($status === 'Selesai') {
                                        $stepClass = 'is-done';
                                    }
                                    ?>

                                    <div class="customer-progress-step <?= e($stepClass) ?>">
                                        <span class="customer-progress-dot"></span>
                                        <small><?= e($step) ?></small>
                                    </div>

                                <?php endforeach; ?>

                            </div>

                        <?php endif; ?>

                        <?php if (!empty($o['catatan_admin'])): ?>
                            <div class="customer-admin-note">
                                <strong>Catatan dari admin</strong>
                                <p><?= e($o['catatan_admin']) ?></p>
                            </div>
                        <?php endif; ?>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

</div>
