<?php
require_once __DIR__ . '/../models/UserModel.php';
$customers = user_customers();
?>

<section class="page-heading">
    <span class="eyebrow">CUSTOMER DIRECTORY</span>
    <h1>Data Pelanggan</h1>
    <p>Daftar akun pelanggan yang terdaftar di WashMate.</p>
</section>

<section class="panel">

    <div class="panel-heading">
        <h2>
            Daftar Pelanggan
            <span class="count-badge">
                <?= count($customers) ?>
            </span>
        </h2>
    </div>

    <div class="table-wrap">

        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Nomor HP</th>
                    <th>Terdaftar</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($customers as $c): ?>

                    <tr>
                        <td>
                            <strong><?= e($c['nama']) ?></strong>
                        </td>

                        <td><?= e($c['email']) ?></td>

                        <td><?= e($c['telepon']) ?></td>

                        <td>
                            <?= e(format_tanggal($c['created_at'])) ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>

    </div>

</section>