-- ============================================================
-- Coffee Catalog API - FINAL DATABASE SETUP
-- Versi: 1.0.0  |  Tanggal: 2026-07-22
-- ============================================================
-- CARA PENGGUNAAN DI VPS:
--   1. Login ke MySQL: mysql -u root -p
--   2. Jalankan file ini: source /var/www/html/coffee-catalog-api/sql/coffee_catalog_final.sql
--   atau:
--   mysql -u root -p < /var/www/html/coffee-catalog-api/sql/coffee_catalog_final.sql
-- ============================================================

-- [1] Buat dan pilih database
-- (Sudah dibuat oleh admin, tidak perlu dijalankan lagi)
-- CREATE DATABASE IF NOT EXISTS coffee_catalog
--     CHARACTER SET utf8mb4
--     COLLATE utf8mb4_unicode_ci;
-- USE coffee_catalog;

-- ============================================================
-- TABEL 1: users
-- Menyimpan data akun pengguna aplikasi CoCa
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  UNIQUE NOT NULL,
    password   VARCHAR(255) NOT NULL,              -- Hashed dengan password_hash()
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABEL 2: terjemahan_kopi
-- Menyimpan terjemahan nama & deskripsi kopi (Indonesia)
-- Sinkron dengan ID dari Sample Coffee APIs:
--   Hot Coffee : id_api 1-9
--   Iced Coffee: id_api 10001-10009 (offset +10000 di Flutter)
-- ============================================================
CREATE TABLE IF NOT EXISTS terjemahan_kopi (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    id_api      INT          NOT NULL,
    nama_asli   VARCHAR(255) NOT NULL,
    deskripsi_id TEXT,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_id_api (id_api)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Index untuk mempercepat lookup berdasarkan id_api
CREATE INDEX IF NOT EXISTS idx_terjemahan_id_api ON terjemahan_kopi(id_api);

-- ============================================================
-- TABEL 3: favorit
-- Menyimpan daftar kopi favorit tiap pengguna
-- ============================================================
CREATE TABLE IF NOT EXISTS favorit (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT          NOT NULL DEFAULT 0,
    id_api     INT          NOT NULL,
    nama       VARCHAR(255) NOT NULL,
    image      VARCHAR(500),
    catatan    TEXT         NULL,
    rating     INT          NULL CHECK (rating BETWEEN 1 AND 5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    -- Mencegah satu user menyimpan kopi yang sama dua kali
    UNIQUE KEY uq_user_kopi (user_id, id_api)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Index untuk query favorit by user
CREATE INDEX IF NOT EXISTS idx_favorit_user_id ON favorit(user_id);

-- ============================================================
-- DATA AWAL (SEEDING) - Terjemahan Kopi
-- Hot Coffee (id_api 1-9)
-- ============================================================
INSERT IGNORE INTO terjemahan_kopi (id_api, nama_asli, deskripsi_id) VALUES
(1,  'Black',       'Kopi hitam murni tanpa campuran susu atau pemanis tambahan. Cocok untuk pencinta rasa kopi sejati.'),
(2,  'Latte',       'Espresso dengan tambahan susu panas yang lembut dan sedikit busa susu di atasnya. Rasa ringan dan creamy.'),
(3,  'Cappuccino',  'Kopi espresso yang dicampur susu panas dan busa susu tebal. Kombinasi sempurna antara espresso dan susu berbusa.'),
(4,  'Americano',   'Espresso yang diencerkan dengan air panas, menghasilkan rasa lebih ringan namun tetap kaya aroma kopi.'),
(5,  'Espresso',    'Kopi pekat yang diseduh dengan tekanan tinggi. Disajikan dalam porsi kecil dengan rasa kuat dan aroma tajam.'),
(6,  'Flat White',  'Mirip latte tetapi dengan lapisan susu lebih tipis dan rasa espresso yang lebih dominan. Favorit di Australia.'),
(7,  'Mocha',       'Perpaduan espresso, susu panas, dan sirup cokelat yang manis dan kaya rasa. Sempurna untuk pencinta cokelat.'),
(8,  'Macchiato',   'Espresso dengan sedikit sentuhan susu berbusa di atasnya. Nama "macchiato" artinya "bernoda" dalam bahasa Italia.'),
(9,  'Irish',       'Kopi panas yang dicampur dengan whiskey Irlandia dan krim kocok di atasnya. Minuman kopi beralkohol klasik.');

-- ============================================================
-- DATA AWAL - Iced Coffee (id_api 10001-10009)
-- Catatan: Flutter menggunakan offset +10000 untuk iced coffee
-- ============================================================
INSERT IGNORE INTO terjemahan_kopi (id_api, nama_asli, deskripsi_id) VALUES
(10001, 'Iced Black',       'Kopi hitam pekat yang disajikan dingin di atas es batu. Menyegarkan dan tanpa kalori tambahan.'),
(10002, 'Iced Latte',       'Espresso dan susu segar yang disajikan dingin dengan es batu. Pilihan tepat di hari yang terik.'),
(10003, 'Iced Cappuccino',  'Cappuccino versi dingin dengan es, susu, dan busa susu yang tetap menggiurkan.'),
(10004, 'Iced Americano',   'Americano yang disajikan dingin dan sangat menyegarkan. Alternatif sehat pengganti minuman ringan.'),
(10005, 'Iced Espresso',    'Espresso kuat yang disajikan langsung di atas es batu. Rasa intens dalam kesegaran.'),
(10006, 'Iced Flat White',  'Flat white versi dingin yang creamy dan smooth. Sempurna untuk penikmat kopi mild.'),
(10007, 'Iced Mocha',       'Mocha dingin yang manis dengan perpaduan harmonis antara cokelat dan kopi. Dessert dalam gelas.'),
(10008, 'Iced Macchiato',   'Macchiato dingin dengan lapisan susu dan espresso yang cantik dan menggoda.'),
(10009, 'Iced Irish',       'Irish coffee versi dingin yang menyegarkan. Perpaduan unik kopi dan whiskey di atas es.');

-- ============================================================
-- VERIFIKASI: Tampilkan hasil setup
-- ============================================================
SELECT 'Setup berhasil!' AS status;
SELECT TABLE_NAME, TABLE_ROWS
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = 'coffee_catalog';
