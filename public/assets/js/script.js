const konten = document.getElementById("konten-utama");

const halamanAwal = new URL(window.location.href).searchParams.get("page") || "beranda";
document.querySelectorAll("nav a[data-page]").forEach(menu => {
    if (menu.dataset.page === halamanAwal) menu.setAttribute("aria-current", "page");
});

async function bukaHalaman(page, url, ubahRiwayat = true) {
    try {
        const tujuan = new URL(url || `index.php?page=${page}`, window.location.href);
        tujuan.searchParams.set("page", page);
        tujuan.searchParams.set("partial", "1");

        const respon = await fetch(tujuan.toString());
        if (!respon.ok) throw new Error("Halaman belum tersedia.");

        konten.innerHTML = await respon.text();

        document.querySelectorAll("nav a[data-page]").forEach(menu => {
            menu.removeAttribute("aria-current");
            if (menu.dataset.page === page) menu.setAttribute("aria-current", "page");
        });

        if (ubahRiwayat) {
            const alamat = new URL(url || `index.php?page=${page}`, window.location.href);
            alamat.search = `?page=${page}`;
            window.history.pushState({ page }, "", alamat);
        }
    } catch (error) {
        alert(error.message);
    }
}

document.addEventListener("click", function (e) {
    const link = e.target.closest("a");
    if (!link) return;

    const tujuan = new URL(link.href, window.location.href);
    const page = tujuan.searchParams.get("page");
    if (!page) return;

    e.preventDefault();
    bukaHalaman(page, link.href);
});

window.addEventListener("popstate", function (e) {
    const page = e.state?.page || new URL(window.location.href).searchParams.get("page") || "beranda";
    bukaHalaman(page, window.location.href, false);
});

const tombolMenu = document.getElementById("tombol-menu");
const menuSamping = document.getElementById("menu-samping");
function tutupMenu() {
    menuSamping.hidden = true;
    tombolMenu.setAttribute("aria-expanded", "false");
}
tombolMenu.addEventListener("click", function () {
    menuSamping.hidden = !menuSamping.hidden;
    tombolMenu.setAttribute("aria-expanded", String(!menuSamping.hidden));
});
menuSamping.addEventListener("click", function (e) {
    if (e.target.closest("a")) tutupMenu();
});
document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") tutupMenu();
});
document.addEventListener("submit", function (e) {
    if (e.target.id !== "kalkulator") return;
    e.preventDefault();
    const tarif = Number(document.getElementById("layanan").value);
    const berat = Number(document.getElementById("berat").value);
    const antar = document.getElementById("antar").checked ? 5000 : 0;
    const hasil = document.getElementById("hasil-biaya");
    if (!Number.isFinite(berat) || berat <= 0) {
        hasil.textContent = "Masukkan berat lebih dari 0 kg.";
        return;
    }
    const total = Math.round(tarif * berat + antar);
    hasil.textContent = "Estimasi biaya: Rp" + total.toLocaleString("id-ID");
});
document.addEventListener("input", function (e) {
    const form = e.target.closest("#form-pesanan");
    if (!form) return;
    const tarif = { cuci_setrika: 7000, cuci_kering: 5000, setrika: 4000 };
    const layanan = form.elements.layanan.value;
    const berat = Number(form.elements.berat.value);
    const jemput = form.elements.jemput.checked;
    const hasil = document.getElementById("estimasi-pesanan");
    form.elements.alamat.required = jemput;
    document.getElementById("bagian-alamat").hidden = !jemput;
    if (!tarif[layanan] || !Number.isFinite(berat) || berat <= 0) {
        hasil.textContent = "Pilih layanan dan isi berat yang valid.";
        return;
    }
    const total = Math.round(tarif[layanan] * berat + (jemput ? 5000 : 0));
    hasil.textContent = "Estimasi biaya: Rp" + total.toLocaleString("id-ID");
});
document.addEventListener("submit", async e => {
    if (e.target.id !== "cek-status") return;
    e.preventDefault();
    let kode = document.getElementById("kode-pesanan").value.trim();
    let respon = await fetch("index.php?action=cek_status&kode=" + encodeURIComponent(kode));
    let status = (await respon.text()).trim();
    let tahap = [
        "Pesanan diterima",
        "Menunggu antrean",
        "Sedang dicuci",
        "Sedang disetrika",
        "Siap diambil / diantar",
        "Pesanan selesai"
    ];
    let posisi = tahap.indexOf(status);
    let hasil = document.getElementById("hasil-status");
    hasil.classList.add("aktif");
    if (posisi === -1) {
        hasil.textContent = status;
        return;
    }
   hasil.innerHTML = `
    <button type="button" class="tutup-status" onclick="tutupStatus()">✕</button>
    <h3>Status Pesanan ${kode}</h3>
    ${tahap.map((nama, i) =>
        `<p>${i <= posisi ? "✅" : "⚪"} ${nama}</p>`
    ).join("")}`;
});
document.addEventListener("submit", async e => {
    if (e.target.id !== "form-pesanan") return;
    e.preventDefault();
    let form = e.target;
    let hasil = document.getElementById("hasil-pesanan");
    try {
        let respon = await fetch("index.php?action=pesan", {
            method: "POST",
            body: new FormData(form)
        });
        let data = await respon.json();
        if (!data.berhasil) {
            hasil.textContent = "Pesanan gagal.";
            return;
        }
        let kode = data.kode;
        if (data.pembayaran === "tunai") {
            hasil.innerHTML = `
                <button type="button" class="tutup-pesanan" onclick="tutupPesanan()">✕</button>     
                <p>Kode pesanan kamu:</p>
                <h2>${kode}</h2>
                <button type="button" onclick="navigator.clipboard.writeText('${kode}')">Salin Kode</button>
                <p>Simpan kode ini untuk cek status laundry.</p>
            `;
        } 
        else {
            hasil.innerHTML = `
                <button type="button" class="tutup-status" onclick="tutupPesanan()">✕</button>
                <p>Kode pesanan: ${kode}</p>
                <h2>Rp${Number(data.total).toLocaleString("id-ID")}</h2>
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${encodeURIComponent('WASHMATE SIMULASI | Kode: ' + kode + ' | Total: Rp' + data.total)}"
                    alt="QR simulasi WashMate"
                    style="width:180px; height:180px; margin:15px auto; display:block;"
                >
                <p style="font-size:12px;">QR SIMULASI — Bukan untuk pembayaran asli</p>
                <button type="button" onclick="navigator.clipboard.writeText('${kode}')">Salin Kode</button>`;
        }
        hasil.classList.add("aktif");
    } catch (error) {
        hasil.textContent = "Gagal memproses pesanan.";
    }
});
function unduhStruk(kode, total) {
    let isi = `
        <h2 style="text-align:center">WASHMATE</h2>
        <h3 style="text-align:center">Struk Pemesanan QRIS</h3>
        <hr>
        <p>Kode Pesanan: ${kode}</p>
        <p>Metode: QRIS (Simulasi)</p>
        <h2>Total: Rp${Number(total).toLocaleString("id-ID")}</h2>
        <p>Ini adalah struk pemesanan, bukan bukti pembayaran lunas.</p>
    `;
    let halaman = window.open("", "_blank");
    if (!halaman) {
        alert("Izinkan pop-up browser untuk mengunduh struk.");
        return;
    }
    halaman.document.write(isi);
    halaman.document.close();
    halaman.print();
}
function selesaiBayar(kode, total) {
    let hasil = document.getElementById("hasil-pesanan");

    hasil.innerHTML = `
        <button type="button" class="tutup-status"
            onclick="document.getElementById('hasil-pesanan').classList.remove('aktif')">
            ✕
        </button>
        <h2>✅ Pembayaran Berhasil!</h2>
        <p>Simulasi pembayaran QRIS</p>
        <p>Kode Pesanan: ${kode}</p>
        <h2>Rp${Number(total).toLocaleString("id-ID")}</h2>

        <button type="button" onclick="unduhStruk('${kode}', ${total})">
            Unduh Struk PDF
        </button>
    `;
}
function tutupPesanan() {
    let hasil = document.getElementById("hasil-pesanan");
    if (!hasil) return;

    hasil.classList.remove("aktif");
    hasil.innerHTML = "";
}
function tutupStatus() {
    let hasil = document.getElementById("hasil-status");
    hasil.classList.remove("aktif");
    hasil.innerHTML = "";
}