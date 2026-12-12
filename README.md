# WashMate PBO — Sistem Pengelolaan Laundry

WashMate adalah aplikasi web pengelolaan laundry berbasis PHP 8, MySQL/MariaDB, dan OOP. Aplikasi memiliki dua jenis akun: **Admin** dan **Pelanggan**.

## Fitur

### Pelanggan
- Registrasi akun dan login.
- Melihat layanan laundry.
- Membuat pesanan menggunakan data akun.
- Memilih layanan antar-jemput dan metode pembayaran (QRIS masih simulasi).
- Melihat riwayat dan status pesanan sendiri.

### Admin
- Login admin.
- Dashboard ringkasan pesanan dan pelanggan.
- Melihat semua pesanan pelanggan.
- Memperbarui status pesanan dan memberi catatan.
- Melihat daftar pelanggan.
- Menambah dan menghapus layanan.

## Struktur Folder

```text
WashMate_MVC/
├── app/
│   ├── classes/       # Class OOP: Pesanan, LayananLaundry, Pembayaran
│   ├── controllers/   # Proses autentikasi, pesanan, dan admin
│   ├── models/        # Query database
│   ├── views/         # Halaman pelanggan, admin, login, dan registrasi
│   ├── db.php
│   └── helpers.php
├── config/config.php
├── database/washmate.sql
└── public/
    ├── assets/css/
    ├── assets/js/
    └── index.php
```

## Konsep OOP yang ditunjukkan

- **Encapsulation:** atribut pada class `Pesanan` dan `LayananLaundry` dibuat `private`, sedangkan akses dilakukan melalui method publik.
- **Inheritance:** `PembayaranTunai` dan `PembayaranQRIS` mewarisi class abstrak `Pembayaran`.
- **Polymorphism:** kedua class pembayaran mengimplementasikan `prosesPembayaran()` dengan perilaku yang berbeda.

## Cara Menjalankan di XAMPP

1. Ekstrak folder `WashMate_MVC` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL di XAMPP.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih **Import** dari halaman utama phpMyAdmin, lalu impor `database/washmate.sql`. File akan membuat/menggunakan database `washmate`.
5. Periksa `config/config.php`. Default XAMPP: host `localhost`, user `root`, password kosong, database `washmate`.
6. Buka `http://localhost/WashMate_MVC/public/`.

## Akun demo admin

- Email: `admin@washmate.test`
- Password: `Admin123!`

Akun admin demo dibuat otomatis ketika aplikasi pertama kali dibuka. Untuk demo lokal perkuliahan, ganti password sebelum aplikasi digunakan secara publik. Registrasi melalui aplikasi hanya membuat akun pelanggan.

## Catatan penting

- Pastikan nama database untuk UAS PBO adalah `washmate`. Database tugas lain `db_washmate` tidak disentuh.
- QRIS pada aplikasi ini merupakan simulasi, bukan pembayaran sungguhan.
- Proyek ini ditujukan untuk demonstrasi pembelajaran. Sebelum deployment publik, perlu tambahan hardening keamanan, validasi operasional, dan pengaturan kredensial.
- Jika sebelumnya sudah ada tabel `pesanan` dari template lama, file SQL mencoba menambahkan kolom kompatibilitas yang diperlukan. Sebaiknya ekspor/backup database sebelum impor ulang.
