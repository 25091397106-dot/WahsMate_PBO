
<?php
require_once __DIR__ . '/../models/OrderModel.php';
require_once __DIR__ . '/../models/ServiceModel.php';

$user = current_user();
$counts = order_counts((int) $user['id']);
$orders = array_slice(orders_for_customer((int) $user['id']), 0, 4);
$services = array_slice(services_active(), 0, 3);

$statusDescriptions = [
    'Pesanan diterima' => 'Pesananmu sudah diterima.',
    'Sedang dicuci' => 'Pakaian sedang dicuci.',
    'Sedang dikeringkan' => 'Pakaian sedang dikeringkan.',
    'Sedang disetrika' => 'Pakaian sedang dirapikan.',
    'Sedang diproses' => 'Pesanan sedang dikerjakan.',
    'Siap diambil' => 'Laundry sudah siap diambil.',
    'Selesai' => 'Pesanan sudah selesai.',
    'Dibatalkan' => 'Pesanan telah dibatalkan.'
];
?>

<div class="customer-page customer-dashboard">

    <section class="customer-hero">
        <div class="customer-hero-content">
            <span class="customer-eyebrow">YOUR LAUNDRY SPACE</span>

            <h1>
                Halo, <?= e($user['nama']) ?>!
                <span>👋</span>
            </h1>

            <p>
                Pakaian bersih, hari lebih ringan.
                Yuk, percayakan urusan laundrymu kepada WashMate.
            </p>

            <div class="customer-hero-actions">
                <a href="<?= e(url('index.php?page=order')) ?>"
                   class="customer-btn customer-btn-primary">
                    + Buat Pesanan
                </a>

                <a href="<?= e(url('index.php?page=services')) ?>"
                   class="customer-btn customer-btn-light">
                    Lihat Layanan
                </a>
            </div>
        </div>

        <div class="customer-hero-visual">
            <div class="customer-visual-circle">
                <span>🧺</span>
            </div>

            <div class="customer-floating-note">
                <span>✨</span>
                <div>
                    <strong>Fresh & Clean</strong>
                    <small>Rawat pakaianmu bersama kami</small>
                </div>
            </div>
        </div>
    </section>

<section class="customer-section">

    <div class="customer-section-heading">
        <div>
            <h2>Informasi Laundry</h2>
        </div>
    </div>

    <div class="customer-information-grid">

        <!-- Jadwal Buka -->
        <div class="customer-information-card">
            <div class="customer-stat-icon icon-teal">🕒</div>

            <h3>Jadwal Buka</h3>

            <div class="customer-schedule">
                <span>Senin - Jumat</span>
                <strong>08.00 - 21.30 WIB</strong>
            </div>

            <div class="customer-schedule">
                <span>Sabtu - Minggu</span>
                <strong>09.30 - 20.30 WIB</strong>
            </div>
        </div>

        <!-- Call Center -->
        <div class="customer-information-card">
            <div class="customer-stat-icon icon-teal">🎧</div>

            <h3>Call Center Laundry</h3>

            <p>Hubungi kami jika ada pertanyaan
            seputar layanan laundry.</p>

            <strong style="font-size: 23px;">
                085123456789
            </strong>

            <a href="https://wa.me/6285123456789"
            target="_blank"
            rel="noopener noreferrer"
            class="customer-btn customer-btn-primary">
                Hubungi via WhatsApp
            </a>
        </div>
    </div>
</section>

    <section class="customer-section">
        <div class="customer-section-heading">
            <div>
                <span class="customer-eyebrow">OUR SERVICES</span>
                <h2>Layanan untukmu</h2>
                <p>Pilih layanan sesuai kebutuhan pakaianmu.</p>
            </div>

            <a href="<?= e(url('index.php?page=services')) ?>"
               class="customer-see-all">
                Lihat semua →
            </a>
        </div>

        <div class="customer-service-grid">

            <?php foreach ($services as $index => $service): ?>
                <article class="customer-service-card">
                    <div class="customer-service-icon">
                        <?= ['🧺', '👕', '✨'][$index % 3] ?>
                    </div>

                    <h3><?= e($service['nama']) ?></h3>

                    <p><?= e($service['deskripsi']) ?></p>

                    <div class="customer-service-bottom">
                        <strong><?= e(rupiah($service['harga'])) ?><small>/kg</small></strong>

                        <a href="<?= e(url('index.php?page=order')) ?>"
                           aria-label="Pesan <?= e($service['nama']) ?>">
                            →
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>

        </div>
    </section>

    <section class="customer-section customer-recent-section">
        <div class="customer-section-heading">
            <div>
                <span class="customer-eyebrow">RECENT ACTIVITY</span>
                <h2>Pesanan terakhirmu</h2>
                <p>Lihat perkembangan laundry yang sedang kamu pesan.</p>
            </div>

            <a href="<?= e(url('index.php?page=my_orders')) ?>"
               class="customer-see-all">
                Lihat semua →
            </a>
        </div>

        <?php if (!$orders): ?>

            <div class="customer-empty">
                <span>🧺</span>
                <h3>Belum ada pesanan</h3>
                <p>Yuk, buat pesanan laundry pertamamu!</p>

                <a href="<?= e(url('index.php?page=order')) ?>"
                   class="customer-btn customer-btn-primary">
                    Pesan Sekarang
                </a>
            </div>

        <?php else: ?>

            <div class="customer-order-list">

                <?php foreach ($orders as $o): ?>
                    <?php
                    $status = $o['status'] ?? 'Pesanan diterima';
                    $description = $statusDescriptions[$status]
                        ?? 'Status pesanan sedang diperbarui.';
                    ?>

                    <article class="customer-order-item">
                        <div class="customer-order-icon">🧺</div>

                        <div class="customer-order-info">
                            <strong><?= e($o['kode_pesanan']) ?></strong>
                            <span><?= e(ucwords(str_replace('_', ' ', $o['layanan']))) ?></span>
                            <small><?= e(format_tanggal($o['created_at'] ?? null)) ?></small>
                        </div>

                        <div class="customer-order-status">
                            <span class="customer-status-pill">
                                <?= e($status) ?>
                            </span>
                            <small><?= e($description) ?></small>
                        </div>

                        <strong class="customer-order-price">
                            <?= e(rupiah($o['total'])) ?>
                        </strong>
                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>
    </section>

    <section class="customer-promo">
        <div>
            <span class="customer-eyebrow">WASHMATE CARE</span>
            <h2>Lebih banyak waktu untuk hal yang kamu suka.</h2>
            <p>Biar WashMate yang mengurus pakaianmu.</p>
        </div>

        <a href="<?= e(url('index.php?page=order')) ?>"
           class="customer-btn customer-btn-light">
            Pesan Laundry →
        </a>
    </section>

</div>