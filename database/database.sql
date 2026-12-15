DROP DATABASE IF EXISTS coffee_shop;
DROP DATABASE IF EXISTS coffe_shop;
CREATE DATABASE IF NOT EXISTS coffee_shop;
USE coffee_shop;

<<<<<<< HEAD
CREATE DATABASE kasir_cafe;
USE kasir_cafe;
=======
SET foreign_key_checks = 0;

DROP TABLE IF EXISTS pembayaran;
DROP TABLE IF EXISTS detail_transaksi;
DROP TABLE IF EXISTS transaksi;
DROP TABLE IF EXISTS menu;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS petugas;

SET foreign_key_checks = 1;
>>>>>>> maulia

-- 1. TABEL PETUGAS
CREATE TABLE petugas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- 2. TABEL KATEGORI
CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL UNIQUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 3. TABEL MENU
CREATE TABLE menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_menu VARCHAR(100) NOT NULL,
    kategori_id INT NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE CASCADE
);

-- 4. TABEL TRANSAKSI
CREATE TABLE transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    petugas_id INT NOT NULL,
    total INT NOT NULL,
    FOREIGN KEY (petugas_id) REFERENCES petugas(id)
);

-- 5. TABEL DETAIL TRANSAKSI
CREATE TABLE detail_transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT NOT NULL,
    menu_id INT NOT NULL,
    jumlah INT NOT NULL,
    harga INT NOT NULL,
    subtotal INT NOT NULL,
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES menu(id)
);

-- 6. TABEL PEMBAYARAN
CREATE TABLE pembayaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT NOT NULL,
    metode VARCHAR(30) NOT NULL,
    jumlah_bayar INT NOT NULL,
    kembalian INT DEFAULT 0,
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE
);

<<<<<<< HEAD
-- AKUN PETUGAS DEMO
INSERT INTO petugas (nama, username, password)
VALUES ('Admin KasirCafe', 'admin', MD5('admin123'));
=======
-- ==========================================
-- DATA CONTOH UNTUK LANGSUNG TES
-- ==========================================
>>>>>>> maulia

-- Akun Login Default (Username: admin | Password: password)
INSERT INTO petugas (nama, username, password) VALUES
('Maulia Kasir', 'admin', MD5('admin123')),
('Tata Kasir', 'admin1', MD5('admin567')),
('Badra Kasir', 'admin2', MD5('admin456'));

-- Data Kategori
INSERT INTO kategori (nama_kategori) VALUES
('Coffee'),
('Non Coffee'),
('Pastry & Dessert');

-- Data Menu (kategori_id 1=Coffee, 2=Non Coffee, 3=Pastry & Dessert)
-- DATA MENU LENGKAP
INSERT INTO menu (nama_menu, kategori_id, harga, stok) VALUES
-- Kategori 1: Coffee
('Americano', 1, 15000, 30),
('Cafe Latte', 1, 20000, 25),
('Cappuccino', 1, 22000, 20),
('Caramel Macchiato', 1, 25000, 20),
('Kopi Susu Gula Aren', 1, 18000, 35),

-- Kategori 2: Non Coffee
('Matcha Latte', 2, 22000, 20),
('Chocolate', 2, 18000, 20),
('Red Velvet Latte', 2, 21000, 18),
('Lychee Tea', 2, 16000, 25),
('Lemon Tea', 2, 15000, 25),

-- Kategori 3: Pastry & Dessert
('Butter Croissant', 3, 17000, 15),
('Pain au Chocolat', 3, 19000, 15),
('Cinnamon Roll', 3, 18000, 12),
('Choco Lava Cake', 3, 24000, 10),
('French Fries', 3, 16000, 20);

-- Transaksi 1: Hari ini (Tunai) - Total Rp 52.000
INSERT INTO transaksi (tanggal, petugas_id, total) VALUES
(NOW(), 1, 52000);

INSERT INTO detail_transaksi (transaksi_id, menu_id, jumlah, harga, subtotal) VALUES
(1, 1, 1, 15000, 15000), -- 1x Americano
(1, 6, 1, 17000, 17000), -- 1x Croissant
(1, 2, 1, 20000, 20000); -- 1x Cafe Latte

INSERT INTO pembayaran (transaksi_id, metode, jumlah_bayar, kembalian) VALUES
(1, 'Tunai', 60000, 8000);

-- Transaksi 2: Kemarin (QRIS - Uang Pas) - Total Rp 62.000
INSERT INTO transaksi (tanggal, petugas_id, total) VALUES
(DATE_SUB(NOW(), INTERVAL 1 DAY), 1, 62000);

INSERT INTO detail_transaksi (transaksi_id, menu_id, jumlah, harga, subtotal) VALUES
(2, 4, 2, 22000, 44000), -- 2x Matcha Latte
(2, 5, 1, 18000, 18000); -- 1x Chocolate

INSERT INTO pembayaran (transaksi_id, metode, jumlah_bayar, kembalian) VALUES
(2, 'QRIS', 62000, 0);
