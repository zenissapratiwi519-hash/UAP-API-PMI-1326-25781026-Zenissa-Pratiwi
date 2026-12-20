CREATE DATABASE IF NOT EXISTS laundry_uap
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE laundry_uap;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pelanggan (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(100) NOT NULL,
  no_hp VARCHAR(20) NOT NULL UNIQUE,
  alamat TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_pelanggan_nama (nama)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pesanan (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  pelanggan_id INT UNSIGNED NOT NULL,
  berat_kg DECIMAL(8,2) NOT NULL,
  paket ENUM('reguler','kilat') NOT NULL,
  catatan TEXT NULL,
  kategori_ai ENUM('biasa','noda','rawan_luntur') NOT NULL DEFAULT 'biasa',
  saran_ai TEXT NULL,
  status ENUM('diterima','dicuci','disetrika','siap','diambil','batal') NOT NULL DEFAULT 'diterima',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_pesanan_pelanggan (pelanggan_id),
  INDEX idx_pesanan_antrean (status, paket, created_at),
  CONSTRAINT fk_pesanan_pelanggan
    FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,
  CONSTRAINT chk_berat CHECK (berat_kg > 0)
) ENGINE=InnoDB;

-- Seed 4 akun petugas internal (password seluruh akun: petugas123, hash bcrypt password_hash)
INSERT INTO users (username, password, nama) VALUES
('petugas1', '$2y$10$touWATWDyYIcNXCnS5OxYeorjlW7yWRM7qYZWmYOJBAPeTRw8lPtq', 'Petugas Satu'),
('petugas2', '$2y$10$touWATWDyYIcNXCnS5OxYeorjlW7yWRM7qYZWmYOJBAPeTRw8lPtq', 'Petugas Dua'),
('petugas3', '$2y$10$touWATWDyYIcNXCnS5OxYeorjlW7yWRM7qYZWmYOJBAPeTRw8lPtq', 'Petugas Tiga'),
('petugas4', '$2y$10$touWATWDyYIcNXCnS5OxYeorjlW7yWRM7qYZWmYOJBAPeTRw8lPtq', 'Petugas Empat')
ON DUPLICATE KEY UPDATE nama = VALUES(nama);
