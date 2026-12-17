<!-- Halaman utama WashMate -->
<section class="hero hero-welcome">

    <div class="hero-copy">

        <span class="eyebrow">
            LAUNDRY CARE MADE SIMPLE
        </span>

        <h1>
            Cucian beres.<br>
            <em>Hari lebih santai.</em>
        </h1>

        <p>
            Pesan layanan laundry, pantau proses cucian,
            dan nikmati waktu untuk hal yang lebih penting
            bersama WashMate.
        </p>

        <div class="hero-actions">

            <a class="btn btn-primary"
               href="<?= e(url('index.php?page=login&role=pelanggan')) ?>">
                Masuk sebagai pelanggan
            </a>

            <a class="btn btn-outline"
               href="<?= e(url('index.php?page=services')) ?>">
                Lihat layanan
            </a>

        </div>

        <div class="hero-note">
            Belum punya akun?

            <a href="<?= e(url('index.php?page=register')) ?>">
                Daftar pelanggan
            </a>
        </div>

    </div>

    <!-- Ilustrasi mesin cuci -->
    <div class="hero-art">

        <img src="<?= e(url('assets/img/mesin cuci.png')) ?>"
             alt="Ilustrasi mesin cuci WashMate">

        <div class="floating-card">

            <span class="dot"></span>

            <div>
                <strong>Fresh & clean</strong>
                <small>Pakaian lebih terawat</small>
            </div>

        </div>

    </div>

</section>

<!-- Pemilihan akses pengguna -->
<section class="role-section">

    <div class="section-heading">

        <span class="eyebrow">PILIH AKSES</span>

        <h2>Selamat datang di WashMate</h2>

        <p>
            Masuk sesuai peran untuk menggunakan fitur yang tersedia.
        </p>

    </div>

    <div class="role-grid">

        <!-- Akses pelanggan -->
        <article class="role-card role-customer">

            <div class="role-icon">♧</div>

            <span class="eyebrow">UNTUK PELANGGAN</span>

            <h3>Kelola kebutuhan laundrymu</h3>

            <p>
                Buat pesanan, pilih layanan,
                dan pantau status cucian dari satu tempat.
            </p>

            <a class="btn btn-primary"
               href="<?= e(url('index.php?page=login&role=pelanggan')) ?>">
                Login Pelanggan <span>→</span>
            </a>

            <a class="text-link"
               href="<?= e(url('index.php?page=register')) ?>">
                Belum terdaftar? Buat akun
            </a>

        </article>

        <!-- Akses admin -->
        <article class="role-card role-admin">

            <div class="role-icon">▦</div>

            <span class="eyebrow">UNTUK PENGELOLA</span>

            <h3>Kelola operasional laundry</h3>

            <p>
                Pantau pesanan masuk, perbarui status cucian,
                dan atur layanan laundry.
            </p>

            <a class="btn btn-dark"
               href="<?= e(url('index.php?page=login&role=admin')) ?>">
                Login Admin <span>→</span>
            </a>

            <small class="muted">
                Akses khusus pengelola WashMate.
            </small>

        </article>

    </div>

</section>