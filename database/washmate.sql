-- WashMate PBO: database setup and schema
-- Import file ini melalui phpMyAdmin. Database washmate dibuat otomatis.
CREATE DATABASE IF NOT EXISTS `washmate` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `washmate`;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  telepon VARCHAR(20) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','pelanggan') NOT NULL DEFAULT 'pelanggan',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id), UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS layanan (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  kode VARCHAR(40) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  harga INT NOT NULL,
  deskripsi VARCHAR(255) DEFAULT NULL,
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id), UNIQUE KEY uq_layanan_kode (kode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO layanan (kode, nama, harga, deskripsi, aktif) VALUES
('cuci_setrika', 'Cuci Setrika', 7000, 'Pakaian dicuci dan disetrika hingga rapi.', 1),
('cuci_kering', 'Cuci Kering', 5000, 'Pakaian dicuci dan dikeringkan.', 1),
('setrika', 'Setrika Saja', 4000, 'Pakaian disetrika agar siap digunakan.', 1);

CREATE TABLE IF NOT EXISTS pesanan (
  id INT NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED DEFAULT NULL,
  kode_pesanan VARCHAR(20) DEFAULT NULL,
  nama VARCHAR(100) NOT NULL,
  telepon VARCHAR(20) NOT NULL,
  layanan VARCHAR(40) NOT NULL,
  berat DECIMAL(5,1) NOT NULL,
  jemput TINYINT(1) NOT NULL DEFAULT 0,
  alamat TEXT DEFAULT NULL,
  pembayaran VARCHAR(20) DEFAULT NULL,
  total INT DEFAULT NULL,
  status VARCHAR(50) NOT NULL DEFAULT 'Pesanan diterima',
  catatan_admin TEXT DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id), UNIQUE KEY uq_pesanan_kode (kode_pesanan), KEY idx_pesanan_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Kompatibilitas untuk tabel pesanan lama dari template sebelumnya.
-- Jika tabel pesanan sudah ada, tambahkan kolom yang belum tersedia.
-- ALTER TABLE pesanan ADD COLUMN IF NOT EXISTS user_id INT UNSIGNED DEFAULT NULL AFTER id;
-- ALTER TABLE pesanan ADD COLUMN IF NOT EXISTS catatan_admin TEXT DEFAULT NULL AFTER status;
-- ALTER TABLE pesanan ADD COLUMN IF NOT EXISTS created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP;
-- ALTER TABLE pesanan ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;