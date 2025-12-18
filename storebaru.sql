-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for storebaru
CREATE DATABASE IF NOT EXISTS `storebaru` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `storebaru`;

-- Dumping structure for table storebaru.barang
CREATE TABLE IF NOT EXISTS `barang` (
  `idbarang` int NOT NULL AUTO_INCREMENT,
  `jenis` char(1) NOT NULL,
  `nama` varchar(45) NOT NULL,
  `idsatuan` int NOT NULL,
  `STATUS` int NOT NULL,
  `harga` int NOT NULL,
  PRIMARY KEY (`idbarang`),
  KEY `fk_barangsatuan` (`idsatuan`),
  CONSTRAINT `fk_barangsatuan` FOREIGN KEY (`idsatuan`) REFERENCES `satuan` (`idsatuan`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=latin1;

-- Dumping data for table storebaru.barang: ~17 rows (approximately)
INSERT INTO `barang` (`idbarang`, `jenis`, `nama`, `idsatuan`, `STATUS`, `harga`) VALUES
	(1, '1', 'Buku Tulis', 1, 1, 5000),
	(2, '1', 'Pensil 2B', 1, 1, 2000),
	(3, '1', 'Kertas HVS A4', 9, 1, 35000),
	(4, '1', 'Pulpen Hitam', 1, 1, 3000),
	(5, '1', 'Map Plastik', 1, 1, 2500),
	(6, '2', 'Minyak Goreng', 4, 1, 22000),
	(7, '2', 'Gula', 3, 1, 18000),
	(8, '2', 'Garam', 1, 1, 5000),
	(9, '2', 'Beras', 3, 1, 14000),
	(10, '2', 'Tepung Terigu', 3, 1, 13000),
	(11, '3', 'Panci', 1, 1, 60000),
	(12, '3', 'Wajan', 1, 1, 60000),
	(13, '4', 'Masker', 2, 1, 20000),
	(14, '4', 'Sikat Gigi', 1, 1, 12000),
	(15, '3', 'Piring', 1, 1, 15000),
	(16, '4', 'Tisu', 5, 1, 5000),
	(17, '3', 'Magicom', 1, 1, 120000),
	(19, '4', 'kapas', 1, 1, 6000),
	(20, '3', 'Sendok Plastik', 5, 1, 10000),
	(21, '3', 'Pisau', 1, 1, 37000);

-- Dumping structure for table storebaru.detail_penerimaan
CREATE TABLE IF NOT EXISTS `detail_penerimaan` (
  `iddetail_penerimaan` int NOT NULL AUTO_INCREMENT,
  `idpenerimaan` int NOT NULL,
  `barang_idbarang` int NOT NULL,
  `jumlah_terima` int NOT NULL,
  `harga_satuan_terima` int NOT NULL,
  `sub_total_terima` int DEFAULT NULL,
  PRIMARY KEY (`iddetail_penerimaan`),
  KEY `fk_detpenerimaan` (`idpenerimaan`),
  KEY `fk_detpenerimaanbarang` (`barang_idbarang`),
  CONSTRAINT `fk_detpenerimaan` FOREIGN KEY (`idpenerimaan`) REFERENCES `penerimaan` (`idpenerimaan`),
  CONSTRAINT `fk_detpenerimaanbarang` FOREIGN KEY (`barang_idbarang`) REFERENCES `barang` (`idbarang`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=latin1;

-- Dumping data for table storebaru.detail_penerimaan: ~28 rows (approximately)
INSERT INTO `detail_penerimaan` (`iddetail_penerimaan`, `idpenerimaan`, `barang_idbarang`, `jumlah_terima`, `harga_satuan_terima`, `sub_total_terima`) VALUES
	(1, 1, 1, 200, 5000, 1000000),
	(2, 2, 2, 250, 2000, 500000),
	(3, 3, 5, 100, 2500, 250000),
	(4, 4, 16, 80, 5000, 400000),
	(5, 5, 3, 21, 35000, 735000),
	(6, 5, 1, 3, 5000, 15000),
	(7, 6, 11, 2, 60000, 120000),
	(8, 6, 12, 2, 90000, 180000),
	(9, 9, 5, 12, 3000, 36000),
	(10, 13, 10, 16, 13000, 208000),
	(11, 14, 16, 12, 5000, 60000),
	(15, 19, 4, 50, 3000, 150000),
	(16, 20, 4, 50, 3000, 150000),
	(17, 21, 4, 50, 3000, 150000),
	(18, 22, 15, 50, 15000, 750000),
	(19, 22, 11, 5, 60000, 300000),
	(20, 23, 6, 8, 22000, 176000),
	(21, 26, 8, 24, 5000, 120000),
	(22, 26, 7, 10, 18000, 180000),
	(23, 27, 14, 70, 12000, 840000),
	(24, 28, 13, 4, 20000, 80000),
	(25, 31, 3, 2, 35000, 70000),
	(26, 31, 2, 2, 2000, 4000),
	(27, 31, 1, 6, 5000, 30000),
	(28, 32, 19, 7, 6000, 42000),
	(29, 32, 16, 1, 5000, 5000),
	(30, 33, 15, 50, 15000, 750000),
	(31, 33, 6, 30, 22000, 660000),
	(32, 34, 15, 50, 15000, 750000),
	(33, 34, 6, 30, 22000, 660000),
	(34, 35, 15, 50, 15000, 750000),
	(35, 35, 17, 40, 120000, 4800000);

-- Dumping structure for table storebaru.detail_pengadaan
CREATE TABLE IF NOT EXISTS `detail_pengadaan` (
  `iddetail_pengadaan` int NOT NULL AUTO_INCREMENT,
  `harga_satuan` int NOT NULL,
  `jumlah` int NOT NULL,
  `sub_total` int DEFAULT NULL,
  `idbarang` int NOT NULL,
  `idpengadaan` int NOT NULL,
  PRIMARY KEY (`iddetail_pengadaan`),
  KEY `fk_detpengbarang` (`idbarang`),
  KEY `fk_detailpengadaan` (`idpengadaan`),
  CONSTRAINT `fk_detailpengadaan` FOREIGN KEY (`idpengadaan`) REFERENCES `pengadaan` (`idpengadaan`),
  CONSTRAINT `fk_detpengbarang` FOREIGN KEY (`idbarang`) REFERENCES `barang` (`idbarang`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=latin1;

-- Dumping data for table storebaru.detail_pengadaan: ~29 rows (approximately)
INSERT INTO `detail_pengadaan` (`iddetail_pengadaan`, `harga_satuan`, `jumlah`, `sub_total`, `idbarang`, `idpengadaan`) VALUES
	(1, 5000, 200, 1000000, 1, 1),
	(2, 2000, 250, 500000, 2, 2),
	(3, 2500, 100, 250000, 5, 3),
	(4, 5000, 80, 400000, 16, 4),
	(5, 35000, 21, 735000, 3, 5),
	(6, 5000, 3, 15000, 1, 5),
	(7, 60000, 2, 120000, 11, 6),
	(8, 90000, 2, 180000, 12, 6),
	(10, 13000, 16, 208000, 10, 19),
	(11, 5000, 12, 60000, 16, 21),
	(13, 3000, 50, 150000, 4, 23),
	(14, 15000, 50, 750000, 15, 24),
	(15, 60000, 5, 300000, 11, 24),
	(16, 22000, 8, 176000, 6, 25),
	(17, 5000, 24, 120000, 8, 26),
	(18, 18000, 10, 180000, 7, 26),
	(19, 12000, 70, 840000, 14, 30),
	(20, 20000, 4, 80000, 13, 31),
	(21, 2000, 2, 4000, 2, 32),
	(22, 35000, 2, 70000, 3, 32),
	(23, 5000, 6, 30000, 1, 32),
	(24, 6000, 7, 42000, 19, 33),
	(25, 5000, 1, 5000, 16, 33),
	(26, 15000, 100, 1500000, 15, 34),
	(27, 120000, 40, 4800000, 17, 34),
	(28, 22000, 30, 660000, 6, 34),
	(29, 22000, 30, 660000, 6, 35),
	(30, 15000, 100, 1500000, 15, 35),
	(31, 120000, 40, 4800000, 17, 35);

-- Dumping structure for table storebaru.detail_penjualan
CREATE TABLE IF NOT EXISTS `detail_penjualan` (
  `iddetail_penjualan` int NOT NULL AUTO_INCREMENT,
  `harga_satuan` int NOT NULL,
  `jumlah` int NOT NULL,
  `subtotal` int NOT NULL,
  `penjualan_idpenjualan` int NOT NULL,
  `idbarang` int NOT NULL,
  PRIMARY KEY (`iddetail_penjualan`),
  KEY `fk_detailpenjualan` (`penjualan_idpenjualan`),
  KEY `fk_detpenjualanbarang` (`idbarang`),
  CONSTRAINT `fk_detailpenjualan` FOREIGN KEY (`penjualan_idpenjualan`) REFERENCES `penjualan` (`idpenjualan`),
  CONSTRAINT `fk_detpenjualanbarang` FOREIGN KEY (`idbarang`) REFERENCES `barang` (`idbarang`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=latin1;

-- Dumping data for table storebaru.detail_penjualan: ~25 rows (approximately)
INSERT INTO `detail_penjualan` (`iddetail_penjualan`, `harga_satuan`, `jumlah`, `subtotal`, `penjualan_idpenjualan`, `idbarang`) VALUES
	(1, 5500, 10, 55000, 1, 1),
	(2, 25300, 5, 126500, 2, 6),
	(3, 72000, 2, 144000, 3, 11),
	(4, 21000, 3, 63000, 4, 13),
	(5, 39200, 2, 78400, 5, 3),
	(6, 3360, 4, 13440, 5, 4),
	(7, 66000, 1, 66000, 8, 12),
	(8, 2675, 9, 24075, 10, 5),
	(9, 3210, 4, 12840, 9, 4),
	(10, 12960, 2, 25920, 11, 14),
	(11, 21600, 2, 43200, 11, 13),
	(12, 5400, 4, 21600, 11, 16),
	(13, 14040, 4, 56160, 12, 10),
	(14, 5400, 5, 27000, 13, 8),
	(15, 19440, 1, 19440, 13, 7),
	(16, 16200, 5, 81000, 14, 15),
	(17, 64800, 1, 64800, 14, 12),
	(18, 64800, 1, 64800, 14, 11),
	(19, 2700, 1, 2700, 15, 5),
	(20, 5400, 6, 32400, 15, 1),
	(21, 3240, 2, 6480, 15, 4),
	(22, 23760, 4, 95040, 16, 6),
	(23, 19440, 4, 77760, 16, 7),
	(24, 16200, 5, 81000, 17, 15),
	(25, 2160, 50, 108000, 17, 2);

-- Dumping structure for table storebaru.detail_retur
CREATE TABLE IF NOT EXISTS `detail_retur` (
  `iddetail_retur` int NOT NULL AUTO_INCREMENT,
  `jumlah` int NOT NULL,
  `alasan` varchar(200) DEFAULT NULL,
  `idretur` int NOT NULL,
  `iddetail_penerimaan` int NOT NULL,
  PRIMARY KEY (`iddetail_retur`),
  KEY `fk_detailretur` (`idretur`),
  KEY `fk_detreturdetpenerimaan` (`iddetail_penerimaan`),
  CONSTRAINT `fk_detailretur` FOREIGN KEY (`idretur`) REFERENCES `retur` (`idretur`),
  CONSTRAINT `fk_detreturdetpenerimaan` FOREIGN KEY (`iddetail_penerimaan`) REFERENCES `detail_penerimaan` (`iddetail_penerimaan`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

-- Dumping data for table storebaru.detail_retur: ~5 rows (approximately)
INSERT INTO `detail_retur` (`iddetail_retur`, `jumlah`, `alasan`, `idretur`, `iddetail_penerimaan`) VALUES
	(1, 10, 'Rusak saat pengiriman', 1, 2),
	(2, 5, 'Kualitas tidak sesuai', 2, 3),
	(3, 2, 'Kondisi penyok', 3, 4),
	(4, 1, 'Kwitansi salah kirim', 4, 6),
	(5, 3, 'Expired label', 5, 5);

-- Dumping structure for function storebaru.fn_get_stock
DELIMITER //
CREATE FUNCTION `fn_get_stock`(
    p_idbarang INT
) RETURNS int
    DETERMINISTIC
BEGIN
    DECLARE v_stock INT;
    SELECT IFNULL(SUM(masuk) - SUM(keluar),0) INTO v_stock
    FROM kartu_stok
    WHERE idbarang = p_idbarang;
    RETURN v_stock;
END//
DELIMITER ;

-- Dumping structure for function storebaru.fn_hitung_harga_jual
DELIMITER //
CREATE FUNCTION `fn_hitung_harga_jual`(
    p_idbarang INT
) RETURNS int
    DETERMINISTIC
BEGIN
    DECLARE v_harga_barang INT;
    DECLARE v_margin DOUBLE;
    DECLARE v_harga_jual INT;

    -- ambil harga barang
    SELECT harga INTO v_harga_barang
    FROM barang
    WHERE idbarang = p_idbarang;

    -- ambil margin aktif (hanya satu yang status=1)
    SELECT persen INTO v_margin
    FROM margin_penjualan
    WHERE status = 1
    LIMIT 1;

    -- hitung harga jual
    SET v_harga_jual = v_harga_barang + ROUND(v_harga_barang * (v_margin / 100));

    RETURN v_harga_jual;
END//
DELIMITER ;

-- Dumping structure for function storebaru.fn_hitung_ppn
DELIMITER //
CREATE FUNCTION `fn_hitung_ppn`(
    p_subtotal INT
) RETURNS int
    DETERMINISTIC
BEGIN
    RETURN ROUND(p_subtotal * 0.10);
END//
DELIMITER ;

-- Dumping structure for function storebaru.fn_hitung_subtotal
DELIMITER //
CREATE FUNCTION `fn_hitung_subtotal`(
    p_harga INT,
    p_jumlah INT
) RETURNS int
    DETERMINISTIC
BEGIN
    RETURN p_harga * p_jumlah;
END//
DELIMITER ;

-- Dumping structure for table storebaru.kartu_stok
CREATE TABLE IF NOT EXISTS `kartu_stok` (
  `idkartu_stok` int NOT NULL AUTO_INCREMENT,
  `jenis_transaksi` char(1) NOT NULL,
  `masuk` int NOT NULL,
  `keluar` int NOT NULL,
  `stock` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `idtransaksi` int NOT NULL,
  `idbarang` int NOT NULL,
  PRIMARY KEY (`idkartu_stok`),
  KEY `fk_karstokbarang` (`idbarang`),
  CONSTRAINT `fk_karstokbarang` FOREIGN KEY (`idbarang`) REFERENCES `barang` (`idbarang`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=latin1;

-- Dumping data for table storebaru.kartu_stok: ~47 rows (approximately)
INSERT INTO `kartu_stok` (`idkartu_stok`, `jenis_transaksi`, `masuk`, `keluar`, `stock`, `created_at`, `idtransaksi`, `idbarang`) VALUES
	(1, '1', 200, 0, 200, '2025-01-07 01:00:00', 1, 1),
	(2, '1', 250, 0, 250, '2025-02-14 02:00:00', 2, 2),
	(3, '1', 100, 0, 100, '2025-02-28 03:00:00', 3, 5),
	(4, '1', 80, 0, 80, '2025-03-17 04:00:00', 4, 16),
	(5, '1', 21, 0, 21, '2025-04-03 05:00:00', 5, 3),
	(6, '1', 3, 0, 3, '2025-04-03 05:00:00', 5, 1),
	(7, '1', 2, 0, 2, '2025-05-12 06:00:00', 6, 11),
	(8, '1', 2, 0, 2, '2025-05-12 06:00:00', 6, 12),
	(9, '1', 12, 0, 112, '2025-11-22 17:37:38', 9, 5),
	(10, '2', 0, 1, 1, '2025-11-22 18:33:04', 8, 12),
	(11, '1', 16, 0, 16, '2025-11-22 19:24:46', 13, 10),
	(12, '1', 12, 0, 92, '2025-11-26 04:29:58', 14, 16),
	(13, '1', 2, 0, 4, '2025-11-26 05:38:35', 17, 11),
	(14, '1', 1, 0, 5, '2025-11-26 05:38:55', 17, 11),
	(15, '1', 4, 0, 9, '2025-11-26 05:45:03', 17, 11),
	(16, '2', 0, 9, 103, '2025-11-26 06:12:04', 10, 5),
	(18, '1', 50, 0, 50, '2025-11-26 13:26:12', 19, 4),
	(19, '1', 50, 0, 100, '2025-11-26 13:58:20', 20, 4),
	(20, '1', 50, 0, 150, '2025-11-26 14:01:59', 21, 4),
	(21, '1', 50, 0, 50, '2025-11-26 14:55:11', 22, 15),
	(22, '1', 5, 0, 14, '2025-11-26 14:55:56', 22, 11),
	(23, '1', 8, 0, 8, '2025-11-26 15:02:52', 23, 6),
	(24, '1', 24, 0, 24, '2025-11-26 15:10:39', 26, 8),
	(25, '1', 10, 0, 10, '2025-11-26 15:55:24', 26, 7),
	(26, '1', 70, 0, 70, '2025-11-26 16:51:11', 27, 14),
	(27, '1', 4, 0, 4, '2025-11-26 17:02:34', 28, 13),
	(28, '1', 2, 0, 23, '2025-11-26 17:59:16', 31, 3),
	(29, '1', 2, 0, 252, '2025-11-26 18:28:26', 31, 2),
	(30, '1', 6, 0, 209, '2025-11-26 18:30:10', 31, 1),
	(31, '2', 0, 2, 68, '2025-11-26 18:34:49', 11, 14),
	(32, '2', 0, 2, 2, '2025-11-26 18:35:05', 11, 13),
	(33, '2', 0, 4, 88, '2025-11-26 18:35:31', 11, 16),
	(34, '2', 0, 4, 12, '2025-11-26 18:53:27', 12, 10),
	(35, '2', 0, 5, 19, '2025-11-26 19:13:50', 13, 8),
	(36, '2', 0, 1, 9, '2025-11-26 19:14:07', 13, 7),
	(37, '2', 0, 5, 45, '2025-11-26 20:43:40', 14, 15),
	(38, '2', 0, 1, 0, '2025-11-26 20:43:51', 14, 12),
	(39, '2', 0, 1, 13, '2025-11-26 20:43:58', 14, 11),
	(40, '2', 0, 1, 102, '2025-11-26 20:44:46', 15, 5),
	(41, '2', 0, 6, 203, '2025-11-26 20:44:56', 15, 1),
	(42, '2', 0, 2, 148, '2025-11-26 20:45:09', 15, 4),
	(43, '1', 7, 0, 7, '2025-11-27 01:09:56', 32, 19),
	(44, '1', 1, 0, 89, '2025-11-27 01:10:04', 32, 16),
	(45, '2', 0, 4, 4, '2025-11-27 01:11:23', 16, 6),
	(46, '2', 0, 4, 5, '2025-11-27 01:11:42', 16, 7),
	(47, '1', 50, 0, 95, '2025-11-27 02:06:22', 33, 15),
	(48, '1', 30, 0, 34, '2025-11-27 02:06:43', 33, 6),
	(49, '1', 50, 0, 145, '2025-11-27 02:08:10', 34, 15),
	(50, '1', 30, 0, 64, '2025-11-27 02:08:20', 34, 6),
	(51, '1', 50, 0, 195, '2025-11-27 02:09:34', 35, 15),
	(52, '1', 40, 0, 40, '2025-11-27 02:09:43', 35, 17),
	(53, '2', 0, 5, 190, '2025-11-27 02:11:58', 17, 15),
	(54, '2', 0, 50, 202, '2025-11-27 02:12:16', 17, 2);

-- Dumping structure for table storebaru.margin_penjualan
CREATE TABLE IF NOT EXISTS `margin_penjualan` (
  `idmargin_penjualan` int NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `persen` double NOT NULL,
  `status` int NOT NULL,
  `iduser` int NOT NULL,
  `update_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`idmargin_penjualan`),
  KEY `fk_marginuser` (`iduser`),
  CONSTRAINT `fk_marginuser` FOREIGN KEY (`iduser`) REFERENCES `user` (`iduser`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=latin1;

-- Dumping data for table storebaru.margin_penjualan: ~12 rows (approximately)
INSERT INTO `margin_penjualan` (`idmargin_penjualan`, `created_at`, `persen`, `status`, `iduser`, `update_at`) VALUES
	(1, '2025-01-05 02:00:00', 10, 0, 2, '2025-01-05 02:00:00'),
	(2, '2025-01-10 03:30:00', 10, 0, 1, '2025-01-10 03:30:00'),
	(3, '2025-02-01 01:00:00', 10, 0, 6, '2025-02-01 01:00:00'),
	(4, '2025-03-12 04:15:00', 10, 0, 3, '2025-03-12 04:15:00'),
	(5, '2025-04-20 07:00:00', 10, 0, 4, '2025-11-22 18:13:54'),
	(6, '2025-11-22 18:13:54', 15, 0, 1, '2025-11-22 18:14:51'),
	(7, '2025-11-22 18:14:51', 15, 0, 1, '2025-11-22 18:16:30'),
	(8, '2025-11-22 18:16:30', 15, 0, 1, '2025-11-22 18:17:16'),
	(9, '2025-11-22 18:17:16', 15, 0, 1, '2025-11-22 18:17:46'),
	(10, '2025-11-22 18:17:46', 10, 0, 1, '2025-11-22 18:18:24'),
	(11, '2025-11-22 18:18:24', 10, 0, 1, '2025-11-22 18:18:38'),
	(12, '2025-11-22 18:18:38', 11, 0, 1, '2025-11-22 18:19:56'),
	(13, '2025-11-22 18:19:56', 7, 0, 1, '2025-11-26 13:43:35'),
	(14, '2025-11-26 13:43:35', 8, 1, 1, '2025-11-26 13:43:35');

-- Dumping structure for table storebaru.penerimaan
CREATE TABLE IF NOT EXISTS `penerimaan` (
  `idpenerimaan` int NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` char(1) NOT NULL,
  `idpengadaan` int NOT NULL,
  `iduser` int NOT NULL,
  PRIMARY KEY (`idpenerimaan`),
  KEY `fk_penerimaanpengadaan` (`idpengadaan`),
  KEY `fk_penerimaanuser` (`iduser`),
  CONSTRAINT `fk_penerimaanpengadaan` FOREIGN KEY (`idpengadaan`) REFERENCES `pengadaan` (`idpengadaan`),
  CONSTRAINT `fk_penerimaanuser` FOREIGN KEY (`iduser`) REFERENCES `user` (`iduser`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=latin1;

-- Dumping data for table storebaru.penerimaan: ~34 rows (approximately)
INSERT INTO `penerimaan` (`idpenerimaan`, `created_at`, `status`, `idpengadaan`, `iduser`) VALUES
	(1, '2025-01-07 01:00:00', '1', 1, 2),
	(2, '2025-02-14 02:00:00', '1', 2, 3),
	(3, '2025-02-28 03:00:00', '1', 3, 4),
	(4, '2025-03-17 04:00:00', '1', 4, 5),
	(5, '2025-04-03 05:00:00', '1', 5, 6),
	(6, '2025-05-12 06:00:00', '1', 6, 7),
	(7, '2025-11-22 17:06:01', '0', 18, 1),
	(8, '2025-11-22 17:29:18', '0', 18, 1),
	(9, '2025-11-22 17:29:56', '1', 18, 1),
	(10, '2025-11-22 18:25:34', '0', 18, 1),
	(11, '2025-11-22 18:27:43', '0', 18, 1),
	(12, '2025-11-22 19:22:06', '0', 19, 1),
	(13, '2025-11-22 19:22:59', '1', 19, 1),
	(14, '2025-11-26 04:29:44', '1', 21, 7),
	(15, '2025-11-26 05:18:54', '0', 22, 7),
	(16, '2025-11-26 05:22:11', '0', 22, 7),
	(17, '2025-11-26 05:34:11', '1', 22, 7),
	(18, '2025-11-26 06:22:41', '0', 23, 1),
	(19, '2025-11-26 13:26:01', '1', 23, 1),
	(20, '2025-11-26 13:58:11', '1', 23, 1),
	(21, '2025-11-26 13:59:51', '1', 23, 1),
	(22, '2025-11-26 14:54:59', '1', 24, 1),
	(23, '2025-11-26 15:02:26', '1', 25, 4),
	(24, '2025-11-26 15:05:19', '0', 26, 4),
	(25, '2025-11-26 15:07:53', '0', 26, 4),
	(26, '2025-11-26 15:10:00', '1', 26, 4),
	(27, '2025-11-26 16:50:52', '1', 30, 1),
	(28, '2025-11-26 17:02:22', '1', 31, 1),
	(29, '2025-11-26 17:57:51', '0', 32, 1),
	(30, '2025-11-26 17:57:59', '0', 32, 1),
	(31, '2025-11-26 17:59:06', '1', 32, 1),
	(32, '2025-11-27 01:09:46', '1', 33, 5),
	(33, '2025-11-27 02:06:07', '1', 34, 5),
	(34, '2025-11-27 02:08:02', '1', 35, 5),
	(35, '2025-11-27 02:09:24', '1', 35, 5);

-- Dumping structure for table storebaru.pengadaan
CREATE TABLE IF NOT EXISTS `pengadaan` (
  `idpengadaan` int NOT NULL AUTO_INCREMENT,
  `timestamp` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `user_iduser` int NOT NULL,
  `status` char(1) NOT NULL,
  `vendor_idvendor` int NOT NULL,
  `subtotal_nilai` int NOT NULL,
  `ppn` int DEFAULT NULL,
  `total_nilai` int NOT NULL,
  PRIMARY KEY (`idpengadaan`),
  KEY `fk_pengadaanuser` (`user_iduser`),
  KEY `fk_pengadaanvendor` (`vendor_idvendor`),
  CONSTRAINT `fk_pengadaanuser` FOREIGN KEY (`user_iduser`) REFERENCES `user` (`iduser`),
  CONSTRAINT `fk_pengadaanvendor` FOREIGN KEY (`vendor_idvendor`) REFERENCES `vendor` (`idvendor`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=latin1;

-- Dumping data for table storebaru.pengadaan: ~24 rows (approximately)
INSERT INTO `pengadaan` (`idpengadaan`, `timestamp`, `user_iduser`, `status`, `vendor_idvendor`, `subtotal_nilai`, `ppn`, `total_nilai`) VALUES
	(1, '2025-01-05 01:30:00', 2, '1', 1, 1000000, 100000, 1100000),
	(2, '2025-02-10 02:15:00', 3, '1', 2, 500000, 50000, 550000),
	(3, '2025-02-25 03:20:00', 4, '1', 3, 250000, 25000, 275000),
	(4, '2025-03-16 04:00:00', 5, '1', 4, 400000, 40000, 440000),
	(5, '2025-04-02 05:45:00', 6, '1', 5, 750000, 75000, 825000),
	(6, '2025-05-10 06:30:00', 7, '1', 6, 300000, 30000, 330000),
	(18, '2025-11-22 17:00:34', 1, '0', 2, 30000, 3000, 33000),
	(19, '2025-11-22 19:21:29', 1, '1', 6, 208000, 20800, 228800),
	(20, '2025-11-26 03:57:46', 7, '0', 1, 0, 0, 0),
	(21, '2025-11-26 04:28:34', 7, '1', 6, 60000, 6000, 66000),
	(22, '2025-11-26 05:18:16', 7, '0', 2, 1800000, 180000, 1980000),
	(23, '2025-11-26 06:22:06', 1, '1', 6, 150000, 15000, 165000),
	(24, '2025-11-26 14:49:06', 1, '1', 1, 1050000, 105000, 1155000),
	(25, '2025-11-26 15:01:08', 4, '1', 8, 176000, 17600, 193600),
	(26, '2025-11-26 15:04:33', 4, '1', 8, 300000, 30000, 330000),
	(27, '2025-11-26 15:54:11', 4, '0', 1, 0, 0, 0),
	(28, '2025-11-26 16:19:27', 1, '0', 1, 0, 0, 0),
	(29, '2025-11-26 16:37:37', 1, '0', 1, 0, 0, 0),
	(30, '2025-11-26 16:48:56', 1, '1', 11, 840000, 84000, 924000),
	(31, '2025-11-26 17:01:06', 1, '1', 11, 80000, 8000, 88000),
	(32, '2025-11-26 17:56:36', 1, '1', 3, 104000, 10400, 114400),
	(33, '2025-11-27 01:07:16', 5, '1', 8, 47000, 4700, 51700),
	(34, '2025-11-27 02:04:12', 5, '1', 6, 6960000, 696000, 7656000),
	(35, '2025-11-27 02:07:09', 5, '1', 6, 6960000, 696000, 7656000);

-- Dumping structure for table storebaru.penjualan
CREATE TABLE IF NOT EXISTS `penjualan` (
  `idpenjualan` int NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `subtotal_nilai` int NOT NULL,
  `ppn` int DEFAULT NULL,
  `total_nilai` int NOT NULL,
  `iduser` int NOT NULL,
  `idmargin_penjualan` int NOT NULL,
  PRIMARY KEY (`idpenjualan`),
  KEY `fk_jualuser` (`iduser`),
  KEY `fk_jualmargin` (`idmargin_penjualan`),
  CONSTRAINT `fk_jualmargin` FOREIGN KEY (`idmargin_penjualan`) REFERENCES `margin_penjualan` (`idmargin_penjualan`),
  CONSTRAINT `fk_jualuser` FOREIGN KEY (`iduser`) REFERENCES `user` (`iduser`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=latin1;

-- Dumping data for table storebaru.penjualan: ~17 rows (approximately)
INSERT INTO `penjualan` (`idpenjualan`, `created_at`, `subtotal_nilai`, `ppn`, `total_nilai`, `iduser`, `idmargin_penjualan`) VALUES
	(1, '2025-05-01 02:00:00', 55000, 5500, 66000, 2, 1),
	(2, '2025-06-10 08:20:00', 126500, 12650, 151800, 4, 2),
	(3, '2025-06-15 04:00:00', 144000, 14400, 172800, 7, 4),
	(4, '2025-05-20 03:10:00', 63000, 6300, 75600, 3, 3),
	(5, '2025-06-20 07:45:00', 91840, 9184, 110208, 5, 5),
	(6, '2025-11-13 03:09:39', 0, 0, 0, 1, 5),
	(7, '2025-11-22 18:20:26', 0, 0, 0, 1, 13),
	(8, '2025-11-22 18:31:24', 66000, 6600, 72600, 1, 13),
	(9, '2025-11-26 03:09:48', 12840, 1284, 14124, 1, 13),
	(10, '2025-11-26 06:11:48', 24075, 2408, 26483, 1, 13),
	(11, '2025-11-26 18:34:32', 90720, 9072, 99792, 1, 14),
	(12, '2025-11-26 18:53:14', 56160, 5616, 61776, 1, 14),
	(13, '2025-11-26 19:13:20', 46440, 4644, 51084, 1, 14),
	(14, '2025-11-26 20:37:33', 210600, 21060, 231660, 1, 14),
	(15, '2025-11-26 20:44:37', 41580, 4158, 45738, 4, 14),
	(16, '2025-11-27 01:11:10', 172800, 17280, 190080, 5, 14),
	(17, '2025-11-27 02:11:44', 189000, 18900, 207900, 5, 14);

-- Dumping structure for table storebaru.retur
CREATE TABLE IF NOT EXISTS `retur` (
  `idretur` int NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `idpenerimaan` int NOT NULL,
  `iduser` int NOT NULL,
  PRIMARY KEY (`idretur`),
  KEY `fk_returpenerimaan` (`idpenerimaan`),
  KEY `fk_returuser` (`iduser`),
  CONSTRAINT `fk_returpenerimaan` FOREIGN KEY (`idpenerimaan`) REFERENCES `penerimaan` (`idpenerimaan`),
  CONSTRAINT `fk_returuser` FOREIGN KEY (`iduser`) REFERENCES `user` (`iduser`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

-- Dumping data for table storebaru.retur: ~5 rows (approximately)
INSERT INTO `retur` (`idretur`, `created_at`, `idpenerimaan`, `iduser`) VALUES
	(1, '2025-02-20 07:30:00', 2, 3),
	(2, '2025-03-25 03:00:00', 3, 4),
	(3, '2025-04-10 02:30:00', 4, 5),
	(4, '2025-05-20 09:00:00', 5, 6),
	(5, '2025-06-01 01:15:00', 6, 7);

-- Dumping structure for table storebaru.role
CREATE TABLE IF NOT EXISTS `role` (
  `idrole` int NOT NULL AUTO_INCREMENT,
  `nama_role` varchar(100) NOT NULL,
  PRIMARY KEY (`idrole`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

-- Dumping data for table storebaru.role: ~2 rows (approximately)
INSERT INTO `role` (`idrole`, `nama_role`) VALUES
	(1, 'Super_Admin'),
	(2, 'Admin');

-- Dumping structure for table storebaru.satuan
CREATE TABLE IF NOT EXISTS `satuan` (
  `idsatuan` int NOT NULL AUTO_INCREMENT,
  `nama_satuan` varchar(45) NOT NULL,
  `status` int NOT NULL,
  PRIMARY KEY (`idsatuan`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

-- Dumping data for table storebaru.satuan: ~9 rows (approximately)
INSERT INTO `satuan` (`idsatuan`, `nama_satuan`, `status`) VALUES
	(1, 'Pcs', 1),
	(2, 'Box', 1),
	(3, 'Kg', 1),
	(4, 'Liter', 1),
	(5, 'Pack', 1),
	(6, 'Unit', 1),
	(7, 'Roll', 0),
	(8, 'Meter', 1),
	(9, 'Rim', 1);

-- Dumping structure for procedure storebaru.sp_barang_pengadaan
DELIMITER //
CREATE PROCEDURE `sp_barang_pengadaan`(IN p_idpengadaan INT)
BEGIN
  SELECT 
    dp.idbarang,
    b.nama AS nama_barang,
    b.jenis,
    b.idsatuan,
    b.harga,
    dp.jumlah AS jumlah_dipesan,
    dp.sub_total
  FROM detail_pengadaan dp
  JOIN barang b ON dp.idbarang = b.idbarang
  WHERE dp.idpengadaan = p_idpengadaan;
END//
DELIMITER ;

-- Dumping structure for procedure storebaru.sp_insert_detail_pengadaan
DELIMITER //
CREATE PROCEDURE `sp_insert_detail_pengadaan`(
    IN p_idpengadaan INT,
    IN p_idbarang INT,
    IN p_jumlah INT
)
BEGIN
    DECLARE v_harga INT;
    DECLARE v_subtotal INT;

    -- ambil harga barang
    SELECT harga INTO v_harga FROM barang WHERE idbarang = p_idbarang;

    -- hitung subtotal pakai function
    SET v_subtotal = fn_hitung_subtotal(v_harga, p_jumlah);

    -- insert detail
    INSERT INTO detail_pengadaan (idpengadaan, idbarang, harga_satuan, jumlah, sub_total)
    VALUES (p_idpengadaan, p_idbarang, v_harga, p_jumlah, v_subtotal);

    -- update subtotal & total pengadaan
    UPDATE pengadaan
    SET subtotal_nilai = (SELECT SUM(sub_total) FROM detail_pengadaan WHERE idpengadaan = p_idpengadaan),
        ppn = (SELECT fn_hitung_ppn(subtotal_nilai)),
        total_nilai = subtotal_nilai + ppn
    WHERE idpengadaan = p_idpengadaan;
END//
DELIMITER ;

-- Dumping structure for procedure storebaru.sp_insert_detail_penjualan
DELIMITER //
CREATE PROCEDURE `sp_insert_detail_penjualan`(
    IN p_idpenjualan INT,
    IN p_idbarang INT,
    IN p_jumlah INT
)
BEGIN
    DECLARE v_harga_jual INT;
    DECLARE v_subtotal INT;

    -- ambil harga jual (harga barang + margin aktif)
    SET v_harga_jual = fn_hitung_harga_jual(p_idbarang);

    -- hitung subtotal
    SET v_subtotal = fn_hitung_subtotal(v_harga_jual, p_jumlah);

    -- insert detail
    INSERT INTO detail_penjualan (penjualan_idpenjualan, idbarang, harga_satuan, jumlah, subtotal)
    VALUES (p_idpenjualan, p_idbarang, v_harga_jual, p_jumlah, v_subtotal);

    -- update subtotal & total penjualan
    UPDATE penjualan
    SET subtotal_nilai = (SELECT SUM(subtotal) FROM detail_penjualan WHERE penjualan_idpenjualan = p_idpenjualan),
        ppn = (SELECT fn_hitung_ppn(subtotal_nilai)),
        total_nilai = subtotal_nilai + ppn
    WHERE idpenjualan = p_idpenjualan;
END//
DELIMITER ;

-- Dumping structure for procedure storebaru.sp_insert_margin
DELIMITER //
CREATE PROCEDURE `sp_insert_margin`(IN p_persen INT, IN p_user INT)
BEGIN
    UPDATE margin_penjualan SET status=0 WHERE status=1;
    INSERT INTO margin_penjualan(persen, iduser, status, created_at)
    VALUES(p_persen, p_user, 1, NOW());
END//
DELIMITER ;

-- Dumping structure for procedure storebaru.sp_insert_penerimaan
DELIMITER //
CREATE PROCEDURE `sp_insert_penerimaan`(
    IN p_idpengadaan INT,
    IN p_user_id INT
)
BEGIN
    INSERT INTO penerimaan (idpengadaan, iduser, status)
    VALUES (p_idpengadaan, p_user_id, '0'); -- status default pending
END//
DELIMITER ;

-- Dumping structure for procedure storebaru.sp_insert_pengadaan
DELIMITER //
CREATE PROCEDURE `sp_insert_pengadaan`(
    IN p_vendor_id INT,
    IN p_user_id INT
)
BEGIN
    INSERT INTO pengadaan (vendor_idvendor, user_iduser, status, subtotal_nilai, ppn, total_nilai)
    VALUES (p_vendor_id, p_user_id, '0', 0, 0, 0); -- status default pending
END//
DELIMITER ;

-- Dumping structure for procedure storebaru.sp_insert_penjualan
DELIMITER //
CREATE PROCEDURE `sp_insert_penjualan`(
    IN p_user_id INT,
    IN p_margin_id INT
)
BEGIN
    INSERT INTO penjualan (iduser, idmargin_penjualan, subtotal_nilai, ppn, total_nilai)
    VALUES (p_user_id, p_margin_id, 0, 0, 0);
END//
DELIMITER ;

-- Dumping structure for procedure storebaru.sp_search_user
DELIMITER //
CREATE PROCEDURE `sp_search_user`(IN p_name VARCHAR(45))
BEGIN
    SELECT u.iduser, u.username, r.nama_role
    FROM user u
    JOIN role r ON u.idrole = r.idrole
    WHERE u.username LIKE CONCAT('%', p_name, '%');
END//
DELIMITER ;

-- Dumping structure for table storebaru.user
CREATE TABLE IF NOT EXISTS `user` (
  `iduser` int NOT NULL AUTO_INCREMENT,
  `username` varchar(45) NOT NULL,
  `password` varchar(100) NOT NULL,
  `idrole` int NOT NULL,
  PRIMARY KEY (`iduser`),
  KEY `fk_userrole` (`idrole`),
  CONSTRAINT `fk_userrole` FOREIGN KEY (`idrole`) REFERENCES `role` (`idrole`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;

-- Dumping data for table storebaru.user: ~7 rows (approximately)
INSERT INTO `user` (`iduser`, `username`, `password`, `idrole`) VALUES
	(1, 'superadmin', 'adminsuper123', 1),
	(2, 'admin_gudang', 'gudang456', 2),
	(3, 'lailiaja', 'akumanager225', 2),
	(4, 'jujiasam', 'purchasing45', 2),
	(5, 'sudahtua', 'auditme10', 1),
	(6, 'wonutampan', 'butuhakuntan99', 2),
	(7, 'mingsoker', 'masihbaru', 2);

-- Dumping structure for table storebaru.vendor
CREATE TABLE IF NOT EXISTS `vendor` (
  `idvendor` int NOT NULL AUTO_INCREMENT,
  `nama_vendor` varchar(100) NOT NULL,
  `badan_hukum` char(1) NOT NULL,
  `status` char(1) NOT NULL,
  PRIMARY KEY (`idvendor`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;

-- Dumping data for table storebaru.vendor: ~9 rows (approximately)
INSERT INTO `vendor` (`idvendor`, `nama_vendor`, `badan_hukum`, `status`) VALUES
	(1, 'PT Sumber Makmur', 'Y', '1'),
	(2, 'CV Maju Jaya', 'Y', '1'),
	(3, 'UD Bakti Kami', 'T', '1'),
	(4, 'Berkah Barokah', 'T', '0'),
	(5, 'PT Nusantara', 'Y', '0'),
	(6, 'CV Karya Indah', 'Y', '1'),
	(7, 'UD Sejahtera', 'T', '0'),
	(8, 'PT Damar Sentana', 'Y', '1'),
	(11, 'UD Ibnu Sina', 'Y', '1');

-- Dumping structure for view storebaru.v_barang
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_barang` (
	`idbarang` INT NOT NULL,
	`nama` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`jenis` CHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`nama_satuan` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`status` INT NOT NULL,
	`harga` INT NOT NULL
) ENGINE=MyISAM;

-- Dumping structure for view storebaru.v_barang_aktif
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_barang_aktif` (
	`idbarang` INT NOT NULL,
	`nama` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`jenis` CHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`nama_satuan` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`harga` INT NOT NULL
) ENGINE=MyISAM;

-- Dumping structure for view storebaru.v_kartu_barang
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_kartu_barang` (
	`idkartu_stok` INT NOT NULL,
	`nama_barang` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`jenis_transaksi` CHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`masuk` INT NOT NULL,
	`keluar` INT NOT NULL,
	`stock` INT NOT NULL,
	`created_at` TIMESTAMP NULL
) ENGINE=MyISAM;

-- Dumping structure for view storebaru.v_margin
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_margin` (
	`idmargin_penjualan` INT NOT NULL,
	`persen` DOUBLE NOT NULL,
	`status` INT NOT NULL,
	`iduser` INT NOT NULL,
	`username` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`idrole` INT NOT NULL,
	`created_at` TIMESTAMP NULL,
	`update_at` TIMESTAMP NULL
) ENGINE=MyISAM;

-- Dumping structure for view storebaru.v_margin_aktif
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_margin_aktif` (
	`idmargin_penjualan` INT NOT NULL,
	`persen` DOUBLE NOT NULL,
	`iduser` INT NOT NULL,
	`username` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`idrole` INT NOT NULL,
	`created_at` TIMESTAMP NULL,
	`update_at` TIMESTAMP NULL,
	`status` INT NOT NULL
) ENGINE=MyISAM;

-- Dumping structure for view storebaru.v_penerimaan_detail
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_penerimaan_detail` (
	`idpenerimaan` INT NOT NULL,
	`created_at` TIMESTAMP NULL,
	`status` CHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`iduser` INT NOT NULL,
	`username` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`idpengadaan` INT NOT NULL,
	`nama_vendor` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`nama_barang` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`nama_satuan` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`jumlah_terima` INT NOT NULL,
	`harga_satuan_terima` INT NOT NULL,
	`sub_total_terima` INT NULL,
	`total_nilai` INT NOT NULL
) ENGINE=MyISAM;

-- Dumping structure for view storebaru.v_pengadaan_aktif
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_pengadaan_aktif` (
	`idpengadaan` INT NOT NULL,
	`nama_vendor` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci'
) ENGINE=MyISAM;

-- Dumping structure for view storebaru.v_pengadaan_detail
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_pengadaan_detail` (
	`idpengadaan` INT NOT NULL,
	`user_iduser` INT NOT NULL,
	`nama_vendor` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`username` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`iddetail_pengadaan` INT NOT NULL,
	`nama_barang` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`jumlah` INT NOT NULL,
	`harga_satuan` INT NOT NULL,
	`sub_total` INT NULL,
	`subtotal_nilai` INT NOT NULL,
	`ppn` INT NULL,
	`total_nilai` INT NOT NULL,
	`status` CHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`timestamp` TIMESTAMP NULL
) ENGINE=MyISAM;

-- Dumping structure for view storebaru.v_penjualan_detail
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_penjualan_detail` (
	`idpenjualan` INT NOT NULL,
	`created_at` TIMESTAMP NULL,
	`iduser` INT NOT NULL,
	`username` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`nama_barang` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`jumlah` INT NOT NULL,
	`harga_satuan` INT NOT NULL,
	`subtotal` INT NOT NULL,
	`total_nilai` INT NOT NULL,
	`margin` DOUBLE NOT NULL
) ENGINE=MyISAM;

-- Dumping structure for view storebaru.v_role
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_role` (
	`idrole` INT NOT NULL,
	`nama_role` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci'
) ENGINE=MyISAM;

-- Dumping structure for view storebaru.v_satuan
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_satuan` (
	`idsatuan` INT NOT NULL,
	`nama_satuan` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`status` INT NOT NULL
) ENGINE=MyISAM;

-- Dumping structure for view storebaru.v_satuan_aktif
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_satuan_aktif` (
	`idsatuan` INT NOT NULL,
	`nama_satuan` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci'
) ENGINE=MyISAM;

-- Dumping structure for view storebaru.v_user
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_user` (
	`iduser` INT NOT NULL,
	`username` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`password` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`nama_role` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci'
) ENGINE=MyISAM;

-- Dumping structure for view storebaru.v_vendor
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_vendor` (
	`idvendor` INT NOT NULL,
	`nama_vendor` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`badan_hukum` CHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`status` CHAR(1) NOT NULL COLLATE 'latin1_swedish_ci'
) ENGINE=MyISAM;

-- Dumping structure for view storebaru.v_vendor_aktif
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_vendor_aktif` (
	`idvendor` INT NOT NULL,
	`nama_vendor` VARCHAR(1) NOT NULL COLLATE 'latin1_swedish_ci',
	`badan_hukum` CHAR(1) NOT NULL COLLATE 'latin1_swedish_ci'
) ENGINE=MyISAM;

-- Dumping structure for trigger storebaru.trg_detail_pengadaan_after_insert
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `trg_detail_pengadaan_after_insert` AFTER INSERT ON `detail_pengadaan` FOR EACH ROW BEGIN
    UPDATE pengadaan
    SET subtotal_nilai = (SELECT SUM(sub_total) FROM detail_pengadaan WHERE idpengadaan = NEW.idpengadaan),
        ppn = fn_hitung_ppn(subtotal_nilai),
        total_nilai = subtotal_nilai + ppn
    WHERE idpengadaan = NEW.idpengadaan;
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger storebaru.trg_detail_penjualan_after_insert
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `trg_detail_penjualan_after_insert` AFTER INSERT ON `detail_penjualan` FOR EACH ROW BEGIN
    DECLARE v_stok_lama INT;

    -- hitung stok lama
    SELECT IFNULL(SUM(masuk) - SUM(keluar),0)
    INTO v_stok_lama
    FROM kartu_stok
    WHERE idbarang = NEW.idbarang;

    -- update subtotal & total penjualan
    UPDATE penjualan
    SET subtotal_nilai = (SELECT SUM(subtotal) FROM detail_penjualan WHERE penjualan_idpenjualan = NEW.penjualan_idpenjualan),
        ppn = fn_hitung_ppn(subtotal_nilai),
        total_nilai = subtotal_nilai + ppn
    WHERE idpenjualan = NEW.penjualan_idpenjualan;

    -- insert kartu stok keluar
    INSERT INTO kartu_stok (jenis_transaksi, masuk, keluar, stock, idtransaksi, idbarang)
    VALUES ('2', 0, NEW.jumlah, v_stok_lama - NEW.jumlah, NEW.penjualan_idpenjualan, NEW.idbarang);
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger storebaru.trg_penerimaan_after_update
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `trg_penerimaan_after_update` AFTER UPDATE ON `detail_penerimaan` FOR EACH ROW BEGIN
    DECLARE v_total_pengadaan INT;
    DECLARE v_total_terima INT;

    -- total barang di pengadaan
    SELECT SUM(jumlah) INTO v_total_pengadaan
    FROM detail_pengadaan
    WHERE idpengadaan = (SELECT idpengadaan FROM penerimaan WHERE idpenerimaan = NEW.idpenerimaan);

    -- total barang diterima
    SELECT SUM(jumlah_terima) INTO v_total_terima
    FROM detail_penerimaan
    WHERE idpenerimaan = NEW.idpenerimaan;

    -- jika sudah sama, update status pengadaan selesai
    IF v_total_pengadaan = v_total_terima THEN
        UPDATE pengadaan
        SET status = '1' -- selesai
        WHERE idpengadaan = (SELECT idpengadaan FROM penerimaan WHERE idpenerimaan = NEW.idpenerimaan);
    END IF;
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger storebaru.trg_penerimaan_after_update_status
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `trg_penerimaan_after_update_status` AFTER UPDATE ON `penerimaan` FOR EACH ROW BEGIN
    -- Jika status penerimaan berubah jadi selesai (1)
    IF NEW.status = '1' THEN
        UPDATE pengadaan
        SET status = '1'
        WHERE idpengadaan = NEW.idpengadaan;
    END IF;
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger storebaru.trg_penerimaan_to_stock
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `trg_penerimaan_to_stock` AFTER INSERT ON `detail_penerimaan` FOR EACH ROW BEGIN
   INSERT INTO kartu_stok(jenis_transaksi, masuk, keluar, stock, idtransaksi, idbarang)
   VALUES
   ('1', NEW.jumlah_terima, 0, fn_get_stock(NEW.barang_idbarang) + NEW.jumlah_terima,
   NEW.idpenerimaan, NEW.barang_idbarang);
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_barang`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_barang` AS select `b`.`idbarang` AS `idbarang`,`b`.`nama` AS `nama`,`b`.`jenis` AS `jenis`,`s`.`nama_satuan` AS `nama_satuan`,`b`.`STATUS` AS `status`,`b`.`harga` AS `harga` from (`barang` `b` join `satuan` `s` on((`b`.`idsatuan` = `s`.`idsatuan`)));

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_barang_aktif`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_barang_aktif` AS select `b`.`idbarang` AS `idbarang`,`b`.`nama` AS `nama`,`b`.`jenis` AS `jenis`,`s`.`nama_satuan` AS `nama_satuan`,`b`.`harga` AS `harga` from (`barang` `b` join `satuan` `s` on((`b`.`idsatuan` = `s`.`idsatuan`))) where (`b`.`STATUS` = 1);

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_kartu_barang`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_kartu_barang` AS select `ks`.`idkartu_stok` AS `idkartu_stok`,`b`.`nama` AS `nama_barang`,`ks`.`jenis_transaksi` AS `jenis_transaksi`,`ks`.`masuk` AS `masuk`,`ks`.`keluar` AS `keluar`,`ks`.`stock` AS `stock`,`ks`.`created_at` AS `created_at` from (`kartu_stok` `ks` join `barang` `b` on((`ks`.`idbarang` = `b`.`idbarang`)));

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_margin`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_margin` AS select `m`.`idmargin_penjualan` AS `idmargin_penjualan`,`m`.`persen` AS `persen`,`m`.`status` AS `status`,`m`.`iduser` AS `iduser`,`u`.`username` AS `username`,`u`.`idrole` AS `idrole`,`m`.`created_at` AS `created_at`,`m`.`update_at` AS `update_at` from (`margin_penjualan` `m` join `user` `u` on((`m`.`iduser` = `u`.`iduser`)));

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_margin_aktif`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_margin_aktif` AS select `m`.`idmargin_penjualan` AS `idmargin_penjualan`,`m`.`persen` AS `persen`,`m`.`iduser` AS `iduser`,`u`.`username` AS `username`,`u`.`idrole` AS `idrole`,`m`.`created_at` AS `created_at`,`m`.`update_at` AS `update_at`,`m`.`status` AS `status` from (`margin_penjualan` `m` join `user` `u` on((`m`.`iduser` = `u`.`iduser`))) where (`m`.`status` = 1);

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_penerimaan_detail`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_penerimaan_detail` AS select `pr`.`idpenerimaan` AS `idpenerimaan`,`pr`.`created_at` AS `created_at`,`pr`.`status` AS `status`,`pr`.`iduser` AS `iduser`,`u`.`username` AS `username`,`p`.`idpengadaan` AS `idpengadaan`,`v`.`nama_vendor` AS `nama_vendor`,`b`.`nama` AS `nama_barang`,`s`.`nama_satuan` AS `nama_satuan`,`dp`.`jumlah_terima` AS `jumlah_terima`,`dp`.`harga_satuan_terima` AS `harga_satuan_terima`,`dp`.`sub_total_terima` AS `sub_total_terima`,`p`.`total_nilai` AS `total_nilai` from ((((((`penerimaan` `pr` join `pengadaan` `p` on((`pr`.`idpengadaan` = `p`.`idpengadaan`))) join `vendor` `v` on((`p`.`vendor_idvendor` = `v`.`idvendor`))) join `user` `u` on((`pr`.`iduser` = `u`.`iduser`))) join `detail_penerimaan` `dp` on((`pr`.`idpenerimaan` = `dp`.`idpenerimaan`))) join `barang` `b` on((`dp`.`barang_idbarang` = `b`.`idbarang`))) join `satuan` `s` on((`b`.`idsatuan` = `s`.`idsatuan`)));

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_pengadaan_aktif`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_pengadaan_aktif` AS select `p`.`idpengadaan` AS `idpengadaan`,`v`.`nama_vendor` AS `nama_vendor` from (`pengadaan` `p` join `vendor` `v` on((`p`.`vendor_idvendor` = `v`.`idvendor`))) where (`p`.`status` = '0') order by `p`.`idpengadaan` desc;

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_pengadaan_detail`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_pengadaan_detail` AS select `p`.`idpengadaan` AS `idpengadaan`,`p`.`user_iduser` AS `user_iduser`,`v`.`nama_vendor` AS `nama_vendor`,`u`.`username` AS `username`,`d`.`iddetail_pengadaan` AS `iddetail_pengadaan`,`b`.`nama` AS `nama_barang`,`d`.`jumlah` AS `jumlah`,`d`.`harga_satuan` AS `harga_satuan`,`d`.`sub_total` AS `sub_total`,`p`.`subtotal_nilai` AS `subtotal_nilai`,`p`.`ppn` AS `ppn`,`p`.`total_nilai` AS `total_nilai`,`p`.`status` AS `status`,`p`.`timestamp` AS `timestamp` from ((((`pengadaan` `p` join `vendor` `v` on((`p`.`vendor_idvendor` = `v`.`idvendor`))) join `detail_pengadaan` `d` on((`p`.`idpengadaan` = `d`.`idpengadaan`))) join `barang` `b` on((`d`.`idbarang` = `b`.`idbarang`))) join `user` `u` on((`u`.`iduser` = `p`.`user_iduser`)));

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_penjualan_detail`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_penjualan_detail` AS select `pj`.`idpenjualan` AS `idpenjualan`,`pj`.`created_at` AS `created_at`,`pj`.`iduser` AS `iduser`,`u`.`username` AS `username`,`b`.`nama` AS `nama_barang`,`dp`.`jumlah` AS `jumlah`,`dp`.`harga_satuan` AS `harga_satuan`,`dp`.`subtotal` AS `subtotal`,`pj`.`total_nilai` AS `total_nilai`,`m`.`persen` AS `margin` from ((((`penjualan` `pj` join `user` `u` on((`pj`.`iduser` = `u`.`iduser`))) join `detail_penjualan` `dp` on((`pj`.`idpenjualan` = `dp`.`penjualan_idpenjualan`))) join `barang` `b` on((`dp`.`idbarang` = `b`.`idbarang`))) join `margin_penjualan` `m` on((`pj`.`idmargin_penjualan` = `m`.`idmargin_penjualan`)));

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_role`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_role` AS select `role`.`idrole` AS `idrole`,`role`.`nama_role` AS `nama_role` from `role`;

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_satuan`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_satuan` AS select `satuan`.`idsatuan` AS `idsatuan`,`satuan`.`nama_satuan` AS `nama_satuan`,`satuan`.`status` AS `status` from `satuan`;

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_satuan_aktif`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_satuan_aktif` AS select `satuan`.`idsatuan` AS `idsatuan`,`satuan`.`nama_satuan` AS `nama_satuan` from `satuan` where (`satuan`.`status` = 1);

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_user`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_user` AS select `u`.`iduser` AS `iduser`,`u`.`username` AS `username`,`u`.`password` AS `password`,`r`.`nama_role` AS `nama_role` from (`user` `u` join `role` `r` on((`u`.`idrole` = `r`.`idrole`)));

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_vendor`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_vendor` AS select `vendor`.`idvendor` AS `idvendor`,`vendor`.`nama_vendor` AS `nama_vendor`,`vendor`.`badan_hukum` AS `badan_hukum`,`vendor`.`status` AS `status` from `vendor`;

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_vendor_aktif`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_vendor_aktif` AS select `vendor`.`idvendor` AS `idvendor`,`vendor`.`nama_vendor` AS `nama_vendor`,`vendor`.`badan_hukum` AS `badan_hukum` from `vendor` where (`vendor`.`status` = '1');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
