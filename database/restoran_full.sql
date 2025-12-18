-- Database: restoran (Full Schema)
-- Drop dan buat ulang database
DROP DATABASE IF EXISTS restoran;
CREATE DATABASE restoran;
USE restoran;

-- 1. Tabel Users
CREATE TABLE users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'kasir', 'manajer') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Tabel User (Extended)
CREATE TABLE tbl_user (
    id_user INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100),
    role ENUM('admin', 'kasir', 'manajer') NOT NULL,
    reset_token VARCHAR(100),
    reset_expires INT(11),
    email VARCHAR(150)
) ENGINE=InnoDB;

-- 3. Tabel Supplier
CREATE TABLE tbl_supplier (
    id_supplier INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_supplier VARCHAR(100) NOT NULL,
    kontak VARCHAR(100),
    alamat TEXT
) ENGINE=InnoDB;

-- 4. Tabel Bahan Baku
CREATE TABLE tbl_bahan_baku (
    id_bahan INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_bahan VARCHAR(100) NOT NULL,
    stok_awal INT(11) DEFAULT 0,
    stok_sisa INT(11) DEFAULT 0,
    harga_satuan DECIMAL(10,2) DEFAULT 0,
    id_supplier INT(11),
    FOREIGN KEY (id_supplier) REFERENCES tbl_supplier(id_supplier) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. Tabel Menu
CREATE TABLE tbl_menu (
    id_menu INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_menu VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga_jual DECIMAL(10,2) NOT NULL,
    id_bahan INT(11),
    FOREIGN KEY (id_bahan) REFERENCES tbl_bahan_baku(id_bahan) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 6. Tabel Stok
CREATE TABLE tbl_stok (
    id_stok INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_bahan INT(11) NOT NULL,
    tanggal DATE NOT NULL,
    jumlah_masuk INT(11) DEFAULT 0,
    jumlah_keluar INT(11) DEFAULT 0,
    stok_akhir INT(11) DEFAULT 0,
    FOREIGN KEY (id_bahan) REFERENCES tbl_bahan_baku(id_bahan) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 7. Tabel Pembelian
CREATE TABLE tbl_pembelian (
    id_pembelian INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_supplier INT(11),
    tanggal_pembelian DATE NOT NULL,
    total_harga DECIMAL(10,2) DEFAULT 0,
    keterangan TEXT,
    FOREIGN KEY (id_supplier) REFERENCES tbl_supplier(id_supplier) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 8. Tabel Penjualan
CREATE TABLE tbl_penjualan (
    id_penjualan INT(11) AUTO_INCREMENT PRIMARY KEY,
    tanggal_penjualan DATE NOT NULL,
    total_penjualan DECIMAL(10,2) DEFAULT 0,
    metode_pembayaran VARCHAR(50) NOT NULL,
    id_user INT(11),
    FOREIGN KEY (id_user) REFERENCES tbl_user(id_user) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 9. Tabel Detail Penjualan
CREATE TABLE tbl_detail_penjualan (
    id_detail INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_penjualan INT(11) NOT NULL,
    id_menu INT(11) NOT NULL,
    jumlah INT(11) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_penjualan) REFERENCES tbl_penjualan(id_penjualan) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_menu) REFERENCES tbl_menu(id_menu) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =====================
-- INSERT DATA AWAL
-- =====================

-- Insert Users (password: password)
INSERT INTO users (username, password, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('kasir', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'kasir'),
('manajer', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'manajer');

-- Insert tbl_user (password: password)
INSERT INTO tbl_user (username, password, nama_lengkap, role, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin', 'admin@resto.com'),
('kasir', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kasir Utama', 'kasir', 'kasir@resto.com'),
('manajer', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Manajer Resto', 'manajer', 'manajer@resto.com');

-- Insert Supplier
INSERT INTO tbl_supplier (nama_supplier, kontak, alamat) VALUES
('PT Bahan Segar', '081234567890', 'Jl. Pasar Baru No. 10, Jakarta'),
('CV Sayur Makmur', '082345678901', 'Jl. Kebun Raya No. 5, Bogor'),
('UD Daging Prima', '083456789012', 'Jl. Industri No. 20, Bandung');

-- Insert Bahan Baku
INSERT INTO tbl_bahan_baku (nama_bahan, stok_awal, stok_sisa, harga_satuan, id_supplier) VALUES
('Beras', 100, 100, 15000.00, 1),
('Mie Kering', 50, 50, 5000.00, 1),
('Ayam', 30, 30, 35000.00, 3),
('Daging Sapi', 20, 20, 120000.00, 3),
('Sayur Kangkung', 40, 40, 5000.00, 2),
('Telur', 100, 100, 2500.00, 1),
('Teh', 50, 50, 3000.00, 1),
('Gula', 30, 30, 14000.00, 1);

-- Insert Menu
INSERT INTO tbl_menu (nama_menu, kategori, harga_jual, id_bahan) VALUES
('Nasi Goreng', 'Makanan', 25000.00, 1),
('Mie Goreng', 'Makanan', 22000.00, 2),
('Ayam Goreng', 'Makanan', 30000.00, 3),
('Steak Sapi', 'Makanan', 75000.00, 4),
('Cah Kangkung', 'Makanan', 15000.00, 5),
('Telur Dadar', 'Makanan', 10000.00, 6),
('Es Teh Manis', 'Minuman', 5000.00, 7),
('Teh Hangat', 'Minuman', 4000.00, 7);

-- Insert Sample Stok
INSERT INTO tbl_stok (id_bahan, tanggal, jumlah_masuk, jumlah_keluar, stok_akhir) VALUES
(1, CURDATE(), 100, 0, 100),
(2, CURDATE(), 50, 0, 50),
(3, CURDATE(), 30, 0, 30),
(4, CURDATE(), 20, 0, 20);
