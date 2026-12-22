-- Basis data P14 - Muhammad Ramadhani
-- Struktur mengikuti database P13; data yang ada akan tetap dipertahankan saat ekspor aktual dari phpMyAdmin.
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

-- Baseline P13 yang diserahkan berisi struktur tabel tanpa INSERT data.
-- Setelah menjalankan proyek dan menguji CREATE/UPDATE, ekspor ulang database
-- melalui phpMyAdmin (Structure + Data) agar file pengumpulan memuat data aktual.
