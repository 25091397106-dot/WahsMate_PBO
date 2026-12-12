<?php
require_once __DIR__ . '/../models/OrderModel.php';

$orders = orders_all();
?>

<section class="page-heading">
    <span class="eyebrow">ORDER MANAGEMENT</span>
    <h1>Kelola pesanan.</h1>
    <p>Periksa data pesanan dan perbarui status sesuai tahapan layanan laundry.</p>
</section>

<section class="panel">
    <div class="panel-heading">
        <h2>
            Semua pesanan
            <span class="count-badge"><?= count($orders) ?></span>
        </h2>
    </div>

    <?php if (!$orders): ?>

        <div class="empty-state">
            <h3>Belum ada pesanan</h3>
        </div>

    <?php else: ?>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Detail</th>
                        <th>Total</th>
                        <th>Perbarui status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($orders as $o): ?>

                        <?php
                        $statuses = order_status_options($o['layanan']);

                        // Mempertahankan status lama.
                        if (
                            ($o['status'] ?? '') === 'Sedang diproses'
                            && !in_array('Sedang diproses', $statuses, true)
                        ) {
                            array_splice(
                                $statuses,
                                1,
                                0,
                                ['Sedang diproses']
                            );
                        }
                        ?>

                        <tr>
                            <td>
                                <strong><?= e($o['kode_pesanan']) ?></strong>
                                <small class="table-note">
                                    <?= e(format_tanggal($o['created_at'] ?? null)) ?>
                                </small>
                            </td>

                            <td>
                                <?= e($o['nama']) ?>
                                <small class="table-note">
                                    <?= e($o['telepon']) ?>
                                </small>
                                <small class="table-note">
                                    <?= e($o['email'] ?? '') ?>
                                </small>
                            </td>

                            <td>
                                <?= e($o['layanan']) ?>
                                <small class="table-note">
                                    <?= e($o['berat']) ?> kg ·
                                    <?= e($o['jemput'] ? 'Antar-jemput' : 'Diantar sendiri') ?>
                                </small>
                                <small class="table-note">
                                    <?= e(strtoupper($o['pembayaran'])) ?>
                                </small>
                            </td>

                            <td>
                                <strong><?= e(rupiah($o['total'])) ?></strong>
                            </td>

                            <td>
                                <form
                                    method="post"
                                    action="<?= e(url('index.php?action=admin')) ?>"
                                    class="status-form"
                                >
                                    <?= csrf_field() ?>

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="update_status"
                                    >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int) $o['id'] ?>"
                                    >

                                    <select
                                        name="status"
                                        aria-label="Status pesanan <?= e($o['kode_pesanan']) ?>"
                                    >
                                        <?php foreach ($statuses as $status): ?>
                                            <option
                                                value="<?= e($status) ?>"
                                                <?= ($o['status'] ?? '') === $status ? 'selected' : '' ?>
                                            >
                                                <?= e($status) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <input
                                        name="catatan_admin"
                                        placeholder="Catatan (opsional)"
                                        value="<?= e($o['catatan_admin'] ?? '') ?>"
                                    >

                                    <button class="btn btn-primary btn-small">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>
</section>
