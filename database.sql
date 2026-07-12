-- =========================================================
-- Database: toko_inventaris
-- Aplikasi Manajemen Toko & Inventaris Barang
-- =========================================================

CREATE DATABASE IF NOT EXISTS toko_inventaris;
USE toko_inventaris;

-- 1. Tabel users (login admin/kasir)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('admin','kasir') NOT NULL DEFAULT 'kasir',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabel kategori
CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    keterangan VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Tabel supplier
CREATE TABLE supplier (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_supplier VARCHAR(100) NOT NULL,
    alamat VARCHAR(255),
    no_telepon VARCHAR(30),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Tabel produk
CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_produk VARCHAR(30) NOT NULL UNIQUE,
    nama_produk VARCHAR(150) NOT NULL,
    kategori_id INT,
    supplier_id INT,
    harga_beli DECIMAL(12,2) NOT NULL DEFAULT 0,
    harga_jual DECIMAL(12,2) NOT NULL DEFAULT 0,
    stok INT NOT NULL DEFAULT 0,
    stok_minimum INT NOT NULL DEFAULT 5,
    foto VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL,
    FOREIGN KEY (supplier_id) REFERENCES supplier(id) ON DELETE SET NULL
);

-- 5. Tabel transaksi (header penjualan)
CREATE TABLE transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_transaksi VARCHAR(30) NOT NULL UNIQUE,
    tanggal DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    user_id INT,
    total_bayar DECIMAL(12,2) NOT NULL DEFAULT 0,
    uang_bayar DECIMAL(12,2) NOT NULL DEFAULT 0,
    kembalian DECIMAL(12,2) NOT NULL DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- 6. Tabel detail_transaksi (isi/detail penjualan)
CREATE TABLE detail_transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT NOT NULL,
    produk_id INT,
    nama_produk_snapshot VARCHAR(150) NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE SET NULL
);

-- =========================================================
-- Data awal (sample data)
-- =========================================================

-- Password untuk kedua user di bawah adalah: password123
-- (hash dibuat dengan password_hash('password123', PASSWORD_DEFAULT))
INSERT INTO users (username, password, nama_lengkap, role) VALUES
('admin', '$2b$12$Wmk8xK.0MRallMSKJtsY6ehJH36IpIAVjON9ykfgG3.OSCIu5NYXe', 'Administrator', 'admin'),
('kasir1', '$2b$12$Wmk8xK.0MRallMSKJtsY6ehJH36IpIAVjON9ykfgG3.OSCIu5NYXe', 'Budi Kasir', 'kasir');

INSERT INTO kategori (nama_kategori, keterangan) VALUES
('Sembako', 'Kebutuhan pokok sehari-hari'),
('Minuman', 'Minuman kemasan dan botol'),
('Alat Tulis', 'Perlengkapan kantor dan sekolah'),
('Kebersihan', 'Produk kebersihan rumah tangga');

INSERT INTO supplier (nama_supplier, alamat, no_telepon) VALUES
('CV Sumber Rejeki', 'Jl. Sudirman No. 12, Pekanbaru', '0761-123456'),
('PT Aneka Distribusi', 'Jl. Riau No. 45, Pekanbaru', '0761-654321'),
('Toko Grosir Makmur', 'Jl. Tuanku Tambusai No. 8, Pekanbaru', '0761-999888');

INSERT INTO produk (kode_produk, nama_produk, kategori_id, supplier_id, harga_beli, harga_jual, stok, stok_minimum) VALUES
('BRG001', 'Beras Premium 5kg', 1, 1, 55000, 65000, 40, 10),
('BRG002', 'Minyak Goreng 2L', 1, 1, 28000, 33000, 25, 10),
('BRG003', 'Air Mineral 600ml (dus)', 2, 2, 35000, 42000, 60, 15),
('BRG004', 'Teh Botol 350ml (dus)', 2, 2, 45000, 54000, 30, 10),
('BRG005', 'Pulpen Standard (box)', 3, 3, 15000, 20000, 50, 10),
('BRG006', 'Buku Tulis 58 Lembar (pack)', 3, 3, 22000, 28000, 45, 10),
('BRG007', 'Sabun Cuci Piring 800ml', 4, 2, 12000, 16000, 8, 10),
('BRG008', 'Deterjen Bubuk 1kg', 4, 3, 18000, 23000, 4, 10);
