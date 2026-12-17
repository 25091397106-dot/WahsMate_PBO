<?php
$role = ($_GET['role'] ?? 'pelanggan') === 'admin'
    ? 'admin'
    : 'pelanggan';
?>

<section class="auth-wrap">

    <!-- Ilustrasi dan informasi login -->
    <div class="auth-aside">

        <span class="eyebrow">WASHMATE ACCOUNT</span>

        <h1>
            <?= $role === 'admin'
                ? 'Selamat datang kembali, Admin.'
                : 'Senang bertemu denganmu.' ?>
        </h1>

        <p>
            <?= $role === 'admin'
                ? 'Masuk untuk mengelola pesanan dan operasional laundry.'
                : 'Masuk untuk membuat pesanan dan memantau cucianmu.' ?>
        </p>

        <img src="<?= e(url('assets/img/baju.png')) ?>"
             alt="Ilustrasi pakaian bersih">

    </div>

    <!-- Form login -->
    <div class="auth-card">

        <a class="back-link"
           href="<?= e(url('index.php?page=welcome')) ?>">
            ← Kembali
        </a>

        <span class="eyebrow">
            LOGIN <?= strtoupper($role) ?>
        </span>

        <h2>Masuk ke WashMate</h2>

        <p class="muted">
            Gunakan email dan password akunmu.
        </p>

        <form method="post"
              action="<?= e(url('index.php?action=auth')) ?>"
              class="form-stack">

            <?= csrf_field() ?>

            <input type="hidden" name="action" value="login">

            <input type="hidden"
                   name="role"
                   value="<?= e($role) ?>">

            <label>
                Email
                <input type="email"
                       name="email"
                       autocomplete="username"
                       placeholder="nama@email.com"
                       required>
            </label>

            <label>
                Password
                <input type="password"
                       name="password"
                       autocomplete="current-password"
                       placeholder="Masukkan password"
                       required>
            </label>

            <button class="btn btn-primary btn-full">
                Login
            </button>

        </form>

        <!-- Navigasi berdasarkan peran pengguna -->
        <?php if ($role === 'pelanggan'): ?>

            <p class="auth-switch">
                Belum punya akun?

                <a href="<?= e(url('index.php?page=register')) ?>">
                    Daftar sekarang
                </a>
            </p>

        <?php else: ?>

            <p class="auth-switch">
                Login khusus admin.

                <a href="<?= e(url('index.php?page=login&role=pelanggan')) ?>">
                    Masuk sebagai pelanggan
                </a>
            </p>

        <?php endif; ?>

    </div>

</section>