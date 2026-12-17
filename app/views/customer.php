<?php
echo '<h1>TES BERANDA BARU</h1>';
$user = current_user();

// Isi nomor WhatsApp laundry dengan format 628xxxxxxxxxx.
$nomorWA = '6281234567788';
?>

<div class="customer-home">

    <!-- Beranda pelanggan -->
    <section class="wm-hero">
        <div class="wm-hero-content">

            <p class="wm-greeting">
                Halo, <?= e($user['nama']) ?>! 👋
            </p>

            <h1>
                Cucian beres.<br>
                Hari lebih santai.
            </h1>

            <p>
                Percayakan pakaian kesayanganmu kepada WashMate.
                Nikmati layanan laundry yang praktis dan nyaman.
            </p>

            <a href="<?= e(url('index.php?page=order')) ?>"
               class="wm-button">
                Pesan Laundry →
            </a>

        </div>

        <div class="wm-hero-image">
            <img src="<?= e(url('assets/img/mesin cuci.png')) ?>"
                 alt="Mesin cuci WashMate">
        </div>
    </section>

    <div class="wm-info-grid">

        <!-- Jadwal operasional -->
        <section class="wm-info-card">

            <div class="wm-icon">🕒</div>

            <h2>Jam Operasional</h2>
            <p>Kami siap melayani kebutuhan laundrymu.</p>

            <div class="wm-schedule">
                <div>
                    <span>Senin – Jumat</span>
                    <strong>08.00 – 21.30 WIB</strong>
                </div>

                <div>
                    <span>Sabtu – Minggu</span>
                    <strong>09.30 – 20.30 WIB</strong>
                </div>
            </div>

        </section>

        <!-- Call center -->
        <section class="wm-info-card">

            <div class="wm-icon">🎧</div>

            <h2>Butuh Bantuan?</h2>

            <p>
                Punya pertanyaan mengenai layanan,
                pembayaran, atau pesanan laundry?
                Hubungi kami melalui WhatsApp.
            </p>

            <?php if ($nomorWA !== ''): ?>

                <a href="https://wa.me/<?= e($nomorWA) ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="wm-whatsapp">
                    Hubungi WhatsApp →
                </a>

                <small class="wm-phone">
                    +<?= e($nomorWA) ?>
                </small>

            <?php else: ?>

                <p>Nomor layanan pelanggan belum tersedia.</p>

            <?php endif; ?>

        </section>

    </div>

</div>