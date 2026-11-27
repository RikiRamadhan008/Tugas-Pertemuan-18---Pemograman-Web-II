CREATE DATABASE IF NOT EXISTS db_persediaan;
USE db_persediaan;

CREATE TABLE IF NOT EXISTS barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100) NOT NULL,
    kategori VARCHAR(30) NOT NULL,
    jumlah_stock INT NOT NULL,
    harga_satuan INT NOT NULL,
    masa_pakai INT NOT NULL,
    lokasi VARCHAR(30) NOT NULL,
    nilai_persediaan BIGINT NOT NULL,
    kode_barang VARCHAR(20) NOT NULL,
    tanggal_expired DATE NOT NULL,
    tanggal_input TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO barang
(nama_barang, kategori, jumlah_stock, harga_satuan, masa_pakai, lokasi,
 nilai_persediaan, kode_barang, tanggal_expired)
VALUES
('Beras', 'Pangan', 10, 15000, 180, 'Lokasi 1', 150000, 'BS-P1-0',
 DATE_ADD(CURDATE(), INTERVAL 180 DAY));
