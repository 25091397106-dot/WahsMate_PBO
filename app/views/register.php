<section class="auth-wrap">

    <!-- Ilustrasi dan informasi registrasi -->
    <div class="auth-aside">

        <span class="eyebrow">JOIN WASHMATE</span>

        <h1>Mulai rawat pakaian dengan lebih mudah.</h1>

        <p>
            Buat akun pelanggan untuk memesan layanan
            dan memantau status cucianmu.
        </p>

        <img src="<?= e(url('assets/img/kurir washmate.png')) ?>"
             alt="Kurir WashMate">

    </div>

    <!-- Form registrasi pelanggan -->
    <div class="auth-card">

        <a class="back-link"
           href="<?= e(url('index.php?page=welcome')) ?>">
            ← Kembali
        </a>

        <span class="eyebrow">REGISTRASI PELANGGAN</span>

        <h2>Buat akun baru</h2>

        <form method="post"
              action="<?= e(url('index.php?action=auth')) ?>"
              class="form-stack">

            <?= csrf_field() ?>

            <input type="hidden" name="action" value="register">

            <!-- Nama lengkap -->
            <label>
                Nama lengkap

                <input name="nama"
                       maxlength="100"
                       autocomplete="name"
                       required>
            </label>

            <!-- Alamat email -->
            <label>
                Email

                <input type="email"
                       name="email"
                       autocomplete="email"
                       required>
            </label>

            <!-- Nomor telepon -->
            <label>
                Nomor HP

                <input name="telepon"
                       type="tel"
                       pattern="[0-9]{10,15}"
                       placeholder="08xxxxxxxxxx"
                       required>
            </label>

            <!-- Password akun -->
            <label>
                Password

                <input type="password"
                       name="password"
                       minlength="8"
                       autocomplete="new-password"
                       required>

                <small>Minimal 8 karakter.</small>
            </label>

            <button class="btn btn-primary btn-full">
                Daftar sebagai pelanggan
            </button>

        </form>

        <!-- Navigasi menuju login -->
        <p class="auth-switch">
            Sudah punya akun?

            <a href="<?= e(url('index.php?page=login&role=pelanggan')) ?>">
                Login
            </a>
        </p>

    </div>

</section>