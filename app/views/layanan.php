<section class="halaman-layanan" style="position:relative;">
    <h2>Layanan &amp; Harga</h2> 
    <img src="assets/img/mesin digunakan.png" alt="Mesin cuci sedang mencuci"
        class="gambar-layanan"
        style="position:absolute; width:400px; height:auto;
            right:60px; top:60%; bottom:auto;
            transform:translateY(-50%);">
    <img src="assets/img/baju.png" alt="Pakaian bersih"
        style="position:absolute; width:135px; height:auto;
            right:30px; top :65%; bottom:40px;">
    <p>Pilih layanan dan hitung perkiraan biaya laundrymu.</p>

    <ul>
        <li>Cuci Setrika: Rp7.000/kg</li>
        <li>Cuci Kering: Rp5.000/kg</li>
        <li>Setrika Saja: Rp4.000/kg</li>
    </ul>

    <h3>Kalkulator Biaya</h3>

    <form id="kalkulator">
        <p>
            <label for="layanan">Layanan</label><br>
            <select id="layanan">
                <option value="7000">Cuci Setrika</option>
                <option value="5000">Cuci Kering</option>
                <option value="4000">Setrika Saja</option>
            </select>
        </p>

        <p>
            <label for="berat">Perkiraan berat (kg)</label><br>
            <input id="berat" type="number" min="0.1"
                   step="0.1" value="3" required>
        </p>

        <p>
            <label>
                <input id="antar" type="checkbox">
                Antar-jemput (+Rp5.000)
            </label>
        </p>

        <button type="submit">Hitung Biaya</button>
    </form>

    <h3 id="hasil-biaya" aria-live="polite"></h3>
    <p>Biaya akhir mengikuti hasil penimbangan petugas.</p>
</section>
