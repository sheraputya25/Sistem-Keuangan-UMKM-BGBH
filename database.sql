-- Salinan skema BGBH (opsional). Aplikasi membuat database & tabel ini otomatis
-- saat pertama dibuka, jadi file ini TIDAK wajib di-import.
CREATE DATABASE IF NOT EXISTS bgbh_keuangan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bgbh_keuangan;

-- Akun pertama dibuat otomatis oleh aplikasi menggunakan initial_admin_password
-- dari includes/config.local.php.
CREATE TABLE IF NOT EXISTS admin_account (
  id TINYINT UNSIGNED NOT NULL, nama VARCHAR(80) NOT NULL,
  password_hash VARCHAR(255) NOT NULL, foto VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS produk (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT, kode VARCHAR(30) NOT NULL, nama VARCHAR(150) NOT NULL,
  kategori VARCHAR(30) NOT NULL, harga INT UNSIGNED NOT NULL, gambar VARCHAR(255) DEFAULT NULL,
  urutan INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id), UNIQUE KEY uk_kode (kode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS penjualan (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT, tanggal DATE NOT NULL, jam TIME NOT NULL,
  metode VARCHAR(20) NOT NULL, total INT UNSIGNED NOT NULL DEFAULT 0,
  dibuat TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id), KEY idx_tanggal (tanggal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS penjualan_item (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT, penjualan_id INT UNSIGNED NOT NULL, nama VARCHAR(150) NOT NULL,
  harga INT UNSIGNED NOT NULL, qty INT UNSIGNED NOT NULL, subtotal INT UNSIGNED NOT NULL,
  PRIMARY KEY (id), KEY idx_pj (penjualan_id),
  CONSTRAINT fk_item_pj FOREIGN KEY (penjualan_id) REFERENCES penjualan (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pengeluaran (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT, tanggal DATE NOT NULL, kategori VARCHAR(50) NOT NULL,
  keterangan VARCHAR(255) NOT NULL, jumlah INT UNSIGNED NOT NULL,
  dibuat TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id), KEY idx_tanggal (tanggal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS modal (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT, tanggal DATE NOT NULL, jenis VARCHAR(20) NOT NULL DEFAULT 'tambahan',
  keterangan VARCHAR(255) NOT NULL, jumlah INT UNSIGNED NOT NULL,
  dibuat TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id), KEY idx_tanggal (tanggal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
