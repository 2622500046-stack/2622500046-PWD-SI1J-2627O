-- Basis data P12 - Muhammad Ramadhani
-- Import file ini melalui phpMyAdmin.
CREATE DATABASE IF NOT EXISTS `db_pwd_2622500046`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_pwd_2622500046`;

CREATE TABLE IF NOT EXISTS `tbl_kontak_2622500046` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `semester` tinyint NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_pesan` varchar(20) NOT NULL,
  `minat` varchar(50) NOT NULL,
  `prodi` varchar(2) NOT NULL,
  `pesan` varchar(300) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel sengaja dibuat kosong. Data akan masuk melalui formulir P12.
-- Setelah pengujian, ekspor ulang database dari phpMyAdmin agar dump
-- memuat struktur tabel dan data praktikum terbaru.
