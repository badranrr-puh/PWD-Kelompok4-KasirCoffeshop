
CREATE DATABASE coffee_pos;
USE coffee_pos;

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
    nama_kategori VARCHAR(100) NOT NULL
);

-- 3. TABEL MENU
CREATE TABLE menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_menu VARCHAR(100) NOT NULL,
    kategori_id INT NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id)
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
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id),
    FOREIGN KEY (menu_id) REFERENCES menu(id)
);

-- 6. TABEL PEMBAYARAN
CREATE TABLE pembayaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT NOT NULL,
    metode VARCHAR(30) NOT NULL,
    jumlah_bayar INT NOT NULL,
    kembalian INT DEFAULT 0,
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id)
);

-- AKUN PETUGAS DEMO
INSERT INTO petugas (nama, username, password)
VALUES ('Admin CoffeePOS', 'admin', MD5('admin123'));

-- KATEGORI
INSERT INTO kategori (nama_kategori) VALUES
('Coffee'),
('Non Coffee'),
('Food');

-- DATA MENU
INSERT INTO menu (nama_menu, kategori_id, harga, stok) VALUES
('Americano', 1, 15000, 30),
('Cafe Latte', 1, 20000, 25),
('Cappuccino', 1, 22000, 20),
('Matcha Latte', 2, 22000, 20),
('Chocolate', 2, 18000, 20),
('Croissant', 3, 17000, 15);
