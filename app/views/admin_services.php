<?php
require_once __DIR__ . '/../models/ServiceModel.php';
$services = services_all();
?>

<section class="page-heading">
    <span class="eyebrow">SERVICE MANAGEMENT</span>
    <h1>Kelola Layanan</h1>
    <p>Kelola jenis layanan, tarif, deskripsi, dan ketersediaan layanan laundry.</p>
</section>

<div class="two-column">

    <!-- Form tambah layanan -->
    <section class="panel">

        <div class="panel-heading">
            <h2>Tambah Layanan</h2>
        </div>

        <form method="post"
              action="<?= e(url('index.php?action=admin')) ?>"
              class="form-stack">

            <?= csrf_field() ?>

            <input type="hidden" name="action" value="save_service">

            <label>
                Kode layanan
                <input name="kode"
                       placeholder="contoh: cuci_setrika"
                       required>
            </label>

            <label>
                Nama layanan
                <input name="nama" required>
            </label>

            <label>
                Harga per kg
                <input type="number"
                       name="harga"
                       min="1"
                       required>
            </label>

            <label>
                Deskripsi
                <textarea name="deskripsi" rows="3"></textarea>
            </label>

            <label class="check-row">
                <input type="checkbox" name="aktif" checked>
                Aktif
            </label>

            <button class="btn btn-primary">
                Simpan layanan
            </button>

        </form>

    </section>

    <!-- Daftar layanan -->
    <section class="panel">

        <div class="panel-heading">
            <h2>Daftar Layanan</h2>
        </div>

        <?php foreach ($services as $s): ?>

            <article class="service-admin-row">

                <div>
                    <strong><?= e($s['nama']) ?></strong>

                    <small>
                        <?= e($s['kode']) ?> ·
                        <?= e(rupiah($s['harga'])) ?>/kg ·
                        <?= $s['aktif'] ? 'Aktif' : 'Nonaktif' ?>
                    </small>

                    <p><?= e($s['deskripsi']) ?></p>
                </div>

                <form method="post"
                      action="<?= e(url('index.php?action=admin')) ?>"
                      data-confirm="Hapus layanan ini?">

                    <?= csrf_field() ?>

                    <input type="hidden"
                           name="action"
                           value="delete_service">

                    <input type="hidden"
                           name="id"
                           value="<?= (int)$s['id'] ?>">

                    <button class="btn btn-danger btn-small">
                        Hapus
                    </button>

                </form>

            </article>

        <?php endforeach; ?>

    </section>

</div>