-- =======================================================
-- DATABASE & TABEL UNTUK SISTEM KEUANGAN CELENGAN SEDEKAH SUBUH
-- =======================================================

CREATE DATABASE IF NOT EXISTS `db_sedekah_subuh` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_sedekah_subuh`;

-- --------------------------------------------------------
-- 1. Tabel Pengaturan Sistem & Saldo Awal
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tb_pengaturan`;
CREATE TABLE `tb_pengaturan` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_aplikasi` VARCHAR(150) NOT NULL DEFAULT 'LAPORAN CELENGAN SEDEKAH SHUBUH',
  `nama_masjid` VARCHAR(150) NOT NULL DEFAULT 'DKM / Majelis Ta\'lim',
  `alamat` VARCHAR(255) DEFAULT 'Jl. Masjid No. 1',
  `saldo_awal` DECIMAL(15,2) NOT NULL DEFAULT '4695000.00',
  `keterangan_saldo_awal` VARCHAR(255) DEFAULT 'Saldo Awal Sebelum Januari 2026',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tb_pengaturan` (`id`, `nama_aplikasi`, `nama_masjid`, `alamat`, `saldo_awal`, `keterangan_saldo_awal`) VALUES
(1, 'LAPORAN CELENGAN SEDEKAH SHUBUH', 'Celengan Sedekah Subuh Jamaah', 'DKM / Majelis Ta\'lim', 4695000.00, 'Saldo Awal Kas Celengan Periode 2025/2026');

-- --------------------------------------------------------
-- 2. Tabel Kategori Transaksi
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tb_kategori`;
CREATE TABLE `tb_kategori` (
  `id_kategori` INT(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` VARCHAR(100) NOT NULL,
  `jenis` ENUM('pemasukan','pengeluaran') NOT NULL,
  `warna_badge` VARCHAR(20) DEFAULT 'success',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tb_kategori` (`id_kategori`, `nama_kategori`, `jenis`, `warna_badge`) VALUES
(1, 'Pemasukan Celengan Subuh', 'pemasukan', 'success'),
(2, 'Infaq / Donasi Khusus', 'pemasukan', 'primary'),
(3, 'Support Beras Dhuafa', 'pengeluaran', 'warning'),
(4, 'Santunan & Support Yatim', 'pengeluaran', 'info'),
(5, 'Konsumsi Acara / Pengajian / Takziah', 'pengeluaran', 'secondary'),
(6, 'Bisaroh & Honor Qori/Narasumber', 'pengeluaran', 'danger'),
(7, 'Sarana, Perlengkapan & Celengan', 'pengeluaran', 'dark'),
(8, 'Kegiatan PHBI & Pelatihan', 'pengeluaran', 'primary'),
(9, 'Bantuan Sosial & Kemanusiaan', 'pengeluaran', 'warning');

-- --------------------------------------------------------
-- 3. Tabel Transaksi Keuangan
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tb_transaksi`;
CREATE TABLE `tb_transaksi` (
  `id_transaksi` INT(11) NOT NULL AUTO_INCREMENT,
  `tanggal` DATE NOT NULL,
  `bulan_periode` VARCHAR(30) NOT NULL,
  `jenis` ENUM('pemasukan','pengeluaran') NOT NULL,
  `id_kategori` INT(11) DEFAULT NULL,
  `keterangan` VARCHAR(255) NOT NULL,
  `nominal` DECIMAL(15,2) NOT NULL,
  `catatan` TEXT DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_transaksi`),
  KEY `fk_transaksi_kategori` (`id_kategori`),
  CONSTRAINT `fk_transaksi_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `tb_kategori` (`id_kategori`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 4. Sample Data Transaksi Sesuai Foto Excel (Januari - Juli 2026)
-- --------------------------------------------------------
INSERT INTO `tb_transaksi` (`id_transaksi`, `tanggal`, `bulan_periode`, `jenis`, `id_kategori`, `keterangan`, `nominal`) VALUES
-- JANUARI '26
(1, '2026-01-01', 'JANUARI \'26', 'pemasukan', 1, 'PEMASUKAN BULAN JANUARI', 7085000.00),
(2, '2026-01-05', 'JANUARI \'26', 'pengeluaran', 3, 'SUPPORT BERAS DHUAFA', 3143000.00),
(3, '2026-01-08', 'JANUARI \'26', 'pengeluaran', 7, 'BELI PLASTIK', 11000.00),
(4, '2026-01-12', 'JANUARI \'26', 'pengeluaran', 4, 'SUPPORT YATIM', 498000.00),
(5, '2026-01-16', 'JANUARI \'26', 'pengeluaran', 5, 'KONSUMSI PEMILIHAN KETUA MT', 3570000.00),
(6, '2026-01-16', 'JANUARI \'26', 'pengeluaran', 6, 'QORI PEMILIHAN KETUA MT', 50000.00),
(7, '2026-01-20', 'JANUARI \'26', 'pengeluaran', 8, 'SUPPORT ISRA\' MI\'RAJ', 2833500.00),
(8, '2026-01-25', 'JANUARI \'26', 'pengeluaran', 5, 'KONSUMSI KHATAMAN KE 12', 1080000.00),
(9, '2026-01-28', 'JANUARI \'26', 'pengeluaran', 7, 'STIKER CELENGAN', 30000.00),

-- FEBRUARI '26
(10, '2026-02-01', 'FEBRUARI \'26', 'pemasukan', 1, 'PEMASUKAN BULAN FEBRUARI', 6674000.00),
(11, '2026-02-07', 'FEBRUARI \'26', 'pengeluaran', 3, 'SUPPORT BERAS DHUAFA', 1134000.00),
(12, '2026-02-14', 'FEBRUARI \'26', 'pengeluaran', 4, 'SUPPORT IFTOR JAMAI & SANTUNAN ANAK YATIM', 2412000.00),
(13, '2026-02-22', 'FEBRUARI \'26', 'pengeluaran', 7, 'BELI CELENGAN 6 PCS', 30000.00),

-- MARET '26
(14, '2026-03-01', 'MARET \'26', 'pemasukan', 1, 'PEMASUKAN BULAN MARET', 5582000.00),
(15, '2026-03-09', 'MARET \'26', 'pengeluaran', 3, 'SUPPORT BERAS DHUAFA', 3177000.00),
(16, '2026-03-15', 'MARET \'26', 'pengeluaran', 7, 'BELI PLASTIK', 11000.00),

-- APRIL '26
(17, '2026-04-01', 'APRIL \'26', 'pemasukan', 1, 'PEMASUKAN BULAN APRIL', 6390000.00),
(18, '2026-04-10', 'APRIL \'26', 'pengeluaran', 3, 'SUPPORT BERAS DHUAFA', 2960000.00),
(19, '2026-04-18', 'APRIL \'26', 'pengeluaran', 5, 'KONSUMSI PEMBUKAAN PENGAJIAN + HALBIL', 1200000.00),

-- MEI '26
(20, '2026-05-01', 'MEI \'26', 'pemasukan', 1, 'PEMASUKAN BULAN MEI', 7280000.00),
(21, '2026-05-08', 'MEI \'26', 'pengeluaran', 3, 'SUPPORT BERAS DHUAFA', 1701000.00),
(22, '2026-05-20', 'MEI \'26', 'pengeluaran', 8, 'SUPPORT KHATAMAN KE 13', 958000.00),

-- JUNI '26
(23, '2026-06-01', 'JUNI \'26', 'pemasukan', 1, 'PEMASUKAN BULAN JUNI', 6248000.00),
(24, '2026-06-05', 'JUNI \'26', 'pengeluaran', 3, 'SUPPORT BERAS DHUAFA', 1327000.00),
(25, '2026-06-10', 'JUNI \'26', 'pengeluaran', 6, 'BISAROH MARBOT + SARANA PENUNJANG', 509000.00),
(26, '2026-06-15', 'JUNI \'26', 'pengeluaran', 4, 'SUPPORT YATIM', 367000.00),
(27, '2026-06-22', 'JUNI \'26', 'pengeluaran', 5, 'SUPPORT KONSUMSI SEMARAK MUHAROM', 1241000.00),
(28, '2026-06-28', 'JUNI \'26', 'pengeluaran', 5, 'SUPPORT KONSUMSI 7 HARI ALM UST DEDI', 4667000.00),

-- JULI '26
(29, '2026-07-01', 'JULI \'26', 'pemasukan', 1, 'PEMASUKAN BULAN JULI', 5979500.00),
(30, '2026-07-06', 'JULI \'26', 'pengeluaran', 5, 'KONSUMSI SANTUNAN ANAK YATIM', 978000.00),
(31, '2026-07-10', 'JULI \'26', 'pengeluaran', 3, 'SUPPORT BERAS DHUAFA', 894000.00),
(32, '2026-07-14', 'JULI \'26', 'pengeluaran', 7, 'AKOMODASI CELENGAN SEDEKAH SUBUH', 103000.00),
(33, '2026-07-18', 'JULI \'26', 'pengeluaran', 5, 'SUPPORT KONSUMSI 7 HARI ALM ORANG TUA PAK DKM', 2400000.00),
(34, '2026-07-22', 'JULI \'26', 'pengeluaran', 6, 'BISAROH MARBOT', 400000.00),
(35, '2026-07-26', 'JULI \'26', 'pengeluaran', 8, 'SUPPORT PELATIHAN JANAIZ MT ALMUHAJIRIN', 500000.00),
(36, '2026-07-30', 'JULI \'26', 'pengeluaran', 9, 'PENGGALANGAN DANA SEDEKAH AIR BERSIH BERSAMA SAHABAT KEMANUSIAAN', 923000.00);
