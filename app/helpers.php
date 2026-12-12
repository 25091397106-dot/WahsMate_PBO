<?php
// Mengamankan teks sebelum ditampilkan ke halaman HTML.
function e($nilai): string {
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

// Mengubah angka menjadi format Rupiah.
function rupiah($nilai): string {
    return 'Rp' . number_format((float) $nilai, 0, ',', '.');
}
