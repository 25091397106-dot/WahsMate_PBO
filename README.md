# WashMate — Website Layanan Laundry

WashMate adalah aplikasi pemesanan laundry online berbasis PHP dan MySQL. Struktur proyek dirapikan menggunakan pemisahan tanggung jawab seperti pola MVC sederhana, mengikuti referensi struktur proyek SiKlinik.

## Struktur Folder

```text
WashMate/
├── config/
│   └── config.php
├── app/
│   ├── classes/       # Class OOP: Pesanan, LayananLaundry, Pembayaran
│   ├── controllers/   # Pengatur proses pemesanan dan cek status
│   ├── models/        # Interaksi data dengan database
│   ├── views/         # Halaman aplikasi
│   │   └── layout/    # Header dan footer
│   ├── db.php
│   └── helpers.php
├── database/
│   └── washmate.sql
└── public/
    ├── assets/
    │   ├── css/
    │   ├── img/
    │   └── js/
    └── index.php
```

## Konsep OOP

- **Encapsulation:** class `Pesanan` menyimpan atribut `private` dan menyediakan method publik untuk mengambil nama serta menghitung total.
- **Inheritance:** `PembayaranTunai` dan `PembayaranQRIS` mewarisi class abstrak `Pembayaran`.
- **Polymorphism:** kedua class pembayaran mengimplementasikan method `prosesPembayaran()` dengan perilaku masing-masing.

## Fitur

- Beranda WashMate.
- Informasi layanan dan tarif laundry.
- Kalkulator estimasi biaya.
- Form pemesanan dan penyimpanan ke MySQL.
- Kode pesanan otomatis (WM001, WM002, dan seterusnya).
- Pilihan pembayaran tunai dan QRIS simulasi.
- Pelacakan status pesanan.

## Cara Menjalankan

1. Ekstrak ZIP, lalu letakkan folder `WashMate_MVC` di dalam `htdocs` (boleh rename menjadi `WashMate`).
2. Jalankan Apache dan MySQL melalui XAMPP.
3. Buka phpMyAdmin.
4. Buat database bernama `washmate`.
5. Impor `database/washmate.sql`.
6. Periksa konfigurasi database di `config/config.php`.
7. Jika nama folder tetap `WashMate_MVC`, buka `http://localhost/WashMate_MVC/public/`. Jika folder diubah menjadi `WashMate`, buka `http://localhost/WashMate/public/`.

## Catatan

- QRIS pada aplikasi ini hanya simulasi pembelajaran, bukan pembayaran sungguhan.
- Aplikasi membutuhkan PHP 8 atau lebih baru dan ekstensi MySQLi.
