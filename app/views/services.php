<?php
require_once __DIR__ . '/../models/ServiceModel.php';
$serviceList = services_active();
?>

<div class="customer-page customer-services">

    <section class="customer-page-hero">
        <span class="customer-eyebrow">WASHMATE SERVICES</span>
        <h1>Perawatan terbaik untuk pakaianmu.</h1>
        <p>
            Temukan layanan laundry yang sesuai dengan kebutuhanmu.
            Praktis, bersih, dan nyaman.
        </p>
    </section>

    <section class="customer-section">
        <div class="customer-section-heading">
            <div>
                <span class="customer-eyebrow">OUR COLLECTION</span>
                <h2>Pilih layanan laundry</h2>
                <p>Kami siap membantu merawat pakaian kesayanganmu.</p>
            </div>
        </div>

        <?php if (!$serviceList): ?>

            <div class="customer-empty">
                <span>🧺</span>
                <h3>Belum ada layanan tersedia</h3>
                <p>Silakan hubungi admin untuk informasi lebih lanjut.</p>
            </div>

        <?php else: ?>

            <div class="customer-service-grid customer-service-grid-large">

                <?php foreach ($serviceList as $index => $service): ?>

                    <article class="customer-service-card customer-service-detail">

                        <div class="customer-service-icon">
                            <?= ['🧺', '👕', '✨'][$index % 3] ?>
                        </div>

                        <span class="customer-service-number">
                            SERVICE 0<?= $index + 1 ?>
                        </span>

                        <h3><?= e($service['nama']) ?></h3>

                        <p><?= e($service['deskripsi']) ?></p>

                        <div class="customer-service-bottom">
                            <div>
                                <small>Harga mulai dari</small>
                                <strong>
                                    <?= e(rupiah($service['harga'])) ?>
                                    <small>/kg</small>
                                </strong>
                            </div>

                            <a href="<?= e(url('index.php?page=order')) ?>"
                               class="customer-service-arrow"
                               aria-label="Pesan layanan">
                                →
                            </a>
                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>
    </section>

    <section class="customer-info-banner">
        <div class="customer-info-icon">🚚</div>

        <div>
            <h3>Butuh layanan antar-jemput?</h3>
            <p>
                Kami menyediakan layanan penjemputan pakaian
                dengan tambahan biaya Rp5.000 per pesanan.
            </p>
        </div>

        <a href="<?= e(url('index.php?page=order')) ?>"
           class="customer-btn customer-btn-primary">
            Pesan Sekarang
        </a>
    </section>

</div>
