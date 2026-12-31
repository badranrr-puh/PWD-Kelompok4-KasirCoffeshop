CREATE DATABASE IF NOT EXISTS db_kasircoffeeshop
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE db_kasircoffeeshop;

-- 1. Tabel Petugas: menyimpan data akun kasir
CREATE TABLE petugas (
  id_petugas INT AUTO_INCREMENT PRIMARY KEY,
  nama_petugas VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

-- 2. Tabel Kategori: menyimpan pengelompokan menu (misal: Kopi, Non-Kopi)
CREATE TABLE kategori (
  id_kategori INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(50) NOT NULL
);

-- 3. Tabel Menu: menyimpan daftar produk, harga, dan sisa stok
CREATE TABLE menu (
  id_menu INT AUTO_INCREMENT PRIMARY KEY,
  id_kategori INT NOT NULL,
  nama_menu VARCHAR(100) NOT NULL,
  harga INT NOT NULL,
  stok INT NOT NULL DEFAULT 0,
  FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE CASCADE
);

-- 4. Tabel Transaksi: menyimpan catatan setiap penjualan
CREATE TABLE transaksi (
  id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
  id_petugas INT NOT NULL,
  tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  total_bayar INT NOT NULL,
  FOREIGN KEY (id_petugas) REFERENCES petugas(id_petugas)
);

-- 5. Tabel Detail Transaksi: menyimpan daftar menu apa saja yang dibeli
CREATE TABLE detail_transaksi (
  id_detail INT AUTO_INCREMENT PRIMARY KEY,
  id_transaksi INT NOT NULL,
  id_menu INT NOT NULL,
  jumlah INT NOT NULL,
  subtotal INT NOT NULL,
  FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi) ON DELETE CASCADE,
  FOREIGN KEY (id_menu) REFERENCES menu(id_menu)
);

-- 6. Tabel Pembayaran: menyimpan metode bayar, nominal uang, dan kembalian
CREATE TABLE pembayaran (
  id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
  id_transaksi INT NOT NULL,
  metode_bayar VARCHAR(30) NOT NULL,
  jumlah_uang INT NOT NULL,
  kembalian INT NOT NULL,
  FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi) ON DELETE CASCADE
);

-- Contoh agar aplikasi langsung punya akun kasir dan menu awal
INSERT INTO petugas (nama_petugas, username, password) VALUES 
('Bhadra Kasir', 'admin', 'admin123'),
('Tata', 'kasir1', 'kasir123'),
('Maulia', 'kaisr2', 'kasir456');

INSERT INTO kategori (nama_kategori) VALUES 
('Kopi'), ('Non-Kopi'), ('Makanan Ringan');

INSERT INTO menu (id_kategori, nama_menu, harga, stok) VALUES 
(1, 'Espresso', 15000, 50),
(1, 'Caffe Latte', 22000, 40),
(2, 'Matcha Latte', 24000, 30),
(2, 'Jasmine Tea', 18000, 20),
(3, 'Croissant Butter', 18000, 25),
(3, 'Donuts', 15000, 25);