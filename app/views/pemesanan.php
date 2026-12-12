<section class="halaman-pesanan">
    <h2>Pesanan Laundry</h2>
    <p>Isi data pelanggan dan pilih layanan yang dibutuhkan.</p>

    <form id="form-pesanan" action="index.php?action=pesan" method="post">
        <p>
            <label for="nama">Nama pelanggan</label><br>
            <input id="nama" name="nama" minlength="2"
                   maxlength="100" autocomplete="name" required>
        </p>

        <p>
            <label for="telepon">Nomor HP</label><br>
            <input id="telepon" name="telepon" type="tel"
                   pattern="[0-9]{10,15}" placeholder="08xxxxxxxxxx"
                   autocomplete="tel" required>
        </p>

        <p>
            <label for="jenis">Layanan</label><br>
            <select id="jenis" name="layanan" required>
                <option value="">Pilih layanan</option>
                <option value="cuci_setrika">Cuci Setrika</option>
                <option value="cuci_kering">Cuci Kering</option>
                <option value="setrika">Setrika Saja</option>
            </select>
        </p>

        <p>
            <label for="berat-pesanan">Perkiraan berat (kg)</label><br>
            <input id="berat-pesanan" name="berat" type="number"
                   min="0.1" step="0.1" required>
        </p>

        <p>
            <label>
                <input id="jemput" name="jemput" type="checkbox" value="1">
                Antar-jemput (+Rp5.000)
            </label>
        </p>

        <p id="bagian-alamat" hidden>
            <label for="alamat">Alamat penjemputan</label><br>
            <textarea id="alamat" name="alamat" rows="3"
                maxlength="500"
                placeholder="Isi alamat lengkap penjemputan"></textarea>
</p>
        <p>
            <label for="pembayaran">Metode pembayaran</label><br>
            <select id="pembayaran" name="pembayaran">
                <option value="tunai">Tunai</option>
                <option value="qris">QRIS</option>
            </select>
        </p>

        <p id="estimasi-pesanan" aria-live="polite">
            Pilih layanan dan isi berat untuk melihat estimasi.
        </p>
        <p>Tagihan final mengikuti hasil penimbangan petugas.</p>

        <button type="submit">Buat Pesanan</button>
    </form>

    <div id="hasil-pesanan" aria-live="polite"></div>
    <img src="assets/img/toko washmate.png" alt="Ilustrasi toko laundry WashMate"
        class="gambar-toko">
    <img src="assets/img/kurir washmate.png" alt="Kurir membawa tas laundry WashMate"
        class="gambar-kurir">
</section>
