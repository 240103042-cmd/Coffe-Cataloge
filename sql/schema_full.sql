-- ==========================================================
-- Coffee Catalog API - Full Database Schema untuk VPS
-- Jalankan file ini SATU KALI saat pertama setup di VPS
-- 
-- Cara: mysql -u root -p coffee_catalog < schema_full.sql
-- ==========================================================

-- Buat database (jalankan ini dulu jika belum ada)
-- CREATE DATABASE IF NOT EXISTS coffee_catalog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE coffee_catalog;

-- ----------------------------------------------------------
-- Tabel 1: users (untuk autentikasi login & register)
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50) UNIQUE NOT NULL,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ----------------------------------------------------------
-- Tabel 2: terjemahan_kopi (terjemahan nama & deskripsi kopi)
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS terjemahan_kopi (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    id_api     INT NOT NULL,
    nama_asli  VARCHAR(255) NOT NULL,
    deskripsi_id TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ----------------------------------------------------------
-- Tabel 3: favorit (daftar kopi favorit tiap user)
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS favorit (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL DEFAULT 0,
    id_api     INT NOT NULL,
    nama       VARCHAR(255) NOT NULL,
    image      VARCHAR(500),
    catatan    TEXT NULL,
    rating     INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ----------------------------------------------------------
-- Data Awal (Seeding) - Terjemahan Kopi
-- ----------------------------------------------------------
INSERT IGNORE INTO terjemahan_kopi (id_api, nama_asli, deskripsi_id) VALUES 
(1,  'Black',           'Kopi hitam murni tanpa campuran susu atau pemanis tambahan.'),
(2,  'Latte',           'Espresso dengan tambahan susu panas dan sedikit busa susu di atasnya.'),
(3,  'Cappuccino',      'Kopi espresso yang dicampur susu panas dan busa susu tebal di bagian atas.'),
(4,  'Americano',       'Espresso yang diencerkan dengan air panas, menghasilkan rasa lebih ringan.'),
(5,  'Espresso',        'Kopi pekat yang diseduh dengan tekanan tinggi, disajikan dalam porsi kecil.'),
(6,  'Flat White',      'Mirip latte tetapi dengan lapisan susu yang lebih tipis dan rasa espresso lebih kuat.'),
(7,  'Mocha',           'Perpaduan espresso, susu panas, dan sirup cokelat yang manis dan kaya rasa.'),
(8,  'Macchiato',       'Espresso dengan sedikit sentuhan susu berbusa di atasnya.'),
(9,  'Irish',           'Kopi panas yang dicampur dengan whiskey Irlandia dan krim kocok di atasnya.'),
(10, 'Iced Black',      'Kopi hitam pekat yang disajikan dingin di atas es batu.'),
(11, 'Iced Latte',      'Espresso dan susu segar yang disajikan dingin dengan es batu.'),
(12, 'Iced Cappuccino', 'Cappuccino versi dingin dengan es, susu, dan busa susu.'),
(13, 'Iced Americano',  'Americano yang disajikan dingin dan menyegarkan.'),
(14, 'Iced Espresso',   'Espresso kuat yang disajikan langsung di atas es batu.'),
(15, 'Iced Flat White', 'Flat white versi dingin yang creamy dan smooth.'),
(16, 'Iced Mocha',      'Mocha dingin yang manis dengan perpaduan cokelat dan kopi.'),
(17, 'Iced Macchiato',  'Macchiato dingin dengan lapisan susu dan espresso yang indah.'),
(18, 'Iced Irish',      'Irish coffee versi dingin yang menyegarkan.');
