<?php
require_once __DIR__ . '/../models/ServiceModel.php';
$activeServices = services_active();
?>

<div class="customer-page customer-order">

    <section class="customer-page-hero">
        <span class="customer-eyebrow">NEW LAUNDRY ORDER</span>
        <h1>Yuk, buat pesanan laundry!</h1>
        <p>
            Isi detail pesananmu dan biarkan WashMate
            membantu merawat pakaian kesayanganmu.
        </p>
    </section>

    <div class="customer-order-layout">

        <section class="customer-form-card">

            <div class="customer-form-heading">
                <span class="customer-eyebrow">ORDER INFORMATION</span>
                <h2>Detail pesanan</h2>
                <p>Lengkapi informasi berikut dengan benar.</p>
            </div>

            <form method="post"
                  action="<?= e(url('index.php?action=create_order')) ?>"
                  class="form-grid customer-form">

                <?= csrf_field() ?>

                <div class="form-full customer-profile-box">
                    <div class="customer-profile-icon">👤</div>

                    <div>
                        <strong><?= e(current_user()['nama']) ?></strong>
                        <span><?= e(current_user()['telepon']) ?></span>
                        <small>Data pelanggan sesuai akun yang sedang login.</small>
                    </div>
                </div>

                <label class="form-full">
                    Jenis layanan

                    <select name="layanan" id="service-select" required>
                        <option value="">Pilih layanan laundry</option>

                        <?php foreach ($activeServices as $service): ?>
                            <option
                                value="<?= e($service['kode']) ?>"
                                data-price="<?= (int) $service['harga'] ?>"
                            >
                                <?= e($service['nama']) ?>
                                — <?= e(rupiah($service['harga'])) ?>/kg
                            </option>
                        <?php endforeach; ?>

                    </select>
                </label>

                <label>
                    Berat pakaian (kg)

                    <input
                        type="number"
                        name="berat"
                        id="weight-input"
                        min="0.1"
                        max="100"
                        step="0.1"
                        placeholder="Contoh: 3"
                        required
                    >
                </label>

                <label>
                    Metode pembayaran

                    <select name="pembayaran" required>
                        <option value="tunai">Tunai</option>
                        <option value="qris">QRIS (simulasi)</option>
                    </select>
                </label>

                <label class="form-full customer-pickup-option">
                    <input
                        type="checkbox"
                        name="jemput"
                        value="1"
                        id="pickup-check"
                    >

                    <span>
                        <strong>Saya membutuhkan layanan antar-jemput</strong>
                        <small>Tambahan biaya Rp5.000 per pesanan.</small>
                    </span>
                </label>

                <label class="form-full" id="address-wrap" hidden>
                    Alamat penjemputan

                    <textarea
                        name="alamat"
                        rows="3"
                        placeholder="Masukkan alamat lengkap penjemputan"
                    ></textarea>
                </label>

                <div class="estimate form-full customer-estimate">
                    <span>Estimasi total pembayaran</span>
                    <strong id="estimate-value">Rp0</strong>
                    <small>
                        Tagihan akhir mengikuti hasil penimbangan
                        petugas laundry.
                    </small>
                </div>

                <div class="form-full">
                    <button type="submit"
                            class="btn btn-primary customer-submit-btn">
                        Kirim Pesanan →
                    </button>
                </div>

            </form>
        </section>

        <aside class="customer-order-aside">

            <div class="customer-aside-card">
                <div class="customer-aside-icon">🫧</div>
                <h3>Proses laundry mudah</h3>
                <p>
                    Pilih layanan, masukkan berat pakaian,
                    lalu kirim pesananmu.
                </p>
            </div>

            <div class="customer-aside-card">
                <div class="customer-aside-icon">📦</div>
                <h3>Pantau pesanan</h3>
                <p>
                    Periksa perkembangan proses pencucian
                    melalui menu Pesanan Saya.
                </p>
            </div>

            <div class="customer-aside-card customer-help-card">
                <h3>Butuh bantuan?</h3>
                <p>Hubungi admin WashMate untuk informasi layanan.</p>
            </div>

        </aside>

    </div>

</div>
