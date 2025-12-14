-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for toko_db
CREATE DATABASE IF NOT EXISTS `toko_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `toko_db`;

-- Dumping structure for table toko_db.barang
CREATE TABLE IF NOT EXISTS `barang` (
  `idbarang` int NOT NULL AUTO_INCREMENT,
  `jenis` char(1) NOT NULL,
  `nama` varchar(45) NOT NULL,
  `idsatuan` int NOT NULL,
  `harga` int DEFAULT NULL,
  `status` tinyint DEFAULT '1',
  PRIMARY KEY (`idbarang`),
  KEY `idsatuan` (`idsatuan`),
  CONSTRAINT `barang_fk_satuan` FOREIGN KEY (`idsatuan`) REFERENCES `satuan` (`idsatuan`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table toko_db.detail_penerimaan
CREATE TABLE IF NOT EXISTS `detail_penerimaan` (
  `iddetail_penerimaan` int NOT NULL AUTO_INCREMENT,
  `idpenerimaan` int NOT NULL,
  `barang_idbarang` int NOT NULL,
  `jumlah_terima` int DEFAULT NULL,
  `harga_satuan_terima` int DEFAULT NULL,
  `sub_total_terima` int DEFAULT NULL,
  PRIMARY KEY (`iddetail_penerimaan`),
  KEY `detail_penerimaan_fk_penerimaan` (`idpenerimaan`),
  KEY `detail_penerimaan_fk_barang` (`barang_idbarang`),
  CONSTRAINT `detail_penerimaan_fk_barang` FOREIGN KEY (`barang_idbarang`) REFERENCES `barang` (`idbarang`),
  CONSTRAINT `detail_penerimaan_fk_penerimaan` FOREIGN KEY (`idpenerimaan`) REFERENCES `penerimaan` (`idpenerimaan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table toko_db.detail_pengadaan
CREATE TABLE IF NOT EXISTS `detail_pengadaan` (
  `iddetail_pengadaan` int NOT NULL AUTO_INCREMENT,
  `harga_satuan` int DEFAULT NULL,
  `jumlah` int DEFAULT NULL,
  `sub_total` int DEFAULT NULL,
  `idbarang` int NOT NULL,
  `idpengadaan` int NOT NULL,
  PRIMARY KEY (`iddetail_pengadaan`),
  KEY `detail_pengadaan_fk_barang` (`idbarang`),
  KEY `detail_pengadaan_fk_pengadaan` (`idpengadaan`),
  CONSTRAINT `detail_pengadaan_fk_barang` FOREIGN KEY (`idbarang`) REFERENCES `barang` (`idbarang`),
  CONSTRAINT `detail_pengadaan_fk_pengadaan` FOREIGN KEY (`idpengadaan`) REFERENCES `pengadaan` (`idpengadaan`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table toko_db.detail_penjualan
CREATE TABLE IF NOT EXISTS `detail_penjualan` (
  `iddetail_penjualan` int NOT NULL AUTO_INCREMENT,
  `harga_satuan` int DEFAULT NULL,
  `jumlah` int DEFAULT NULL,
  `subtotal` int DEFAULT NULL,
  `penjualan_idpenjualan` int NOT NULL,
  `idbarang` int NOT NULL,
  PRIMARY KEY (`iddetail_penjualan`),
  KEY `detail_penjualan_fk_penjualan` (`penjualan_idpenjualan`),
  KEY `detail_penjualan_fk_barang` (`idbarang`),
  CONSTRAINT `detail_penjualan_fk_barang` FOREIGN KEY (`idbarang`) REFERENCES `barang` (`idbarang`),
  CONSTRAINT `detail_penjualan_fk_penjualan` FOREIGN KEY (`penjualan_idpenjualan`) REFERENCES `penjualan` (`idpenjualan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table toko_db.detail_retur
CREATE TABLE IF NOT EXISTS `detail_retur` (
  `iddetail_retur` int NOT NULL AUTO_INCREMENT,
  `jumlah` int DEFAULT NULL,
  `alasan` varchar(200) DEFAULT NULL,
  `idretur` int NOT NULL,
  `iddetail_penerimaan` int NOT NULL,
  PRIMARY KEY (`iddetail_retur`),
  KEY `detail_retur_fk_retur` (`idretur`),
  KEY `detail_retur_fk_detail_terima` (`iddetail_penerimaan`),
  CONSTRAINT `detail_retur_fk_detail_terima` FOREIGN KEY (`iddetail_penerimaan`) REFERENCES `detail_penerimaan` (`iddetail_penerimaan`),
  CONSTRAINT `detail_retur_fk_retur` FOREIGN KEY (`idretur`) REFERENCES `retur` (`idretur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for function toko_db.fn_harga_jual
DELIMITER //
CREATE FUNCTION `fn_harga_jual`(harga_beli INT, margin_persen DOUBLE) RETURNS int
    DETERMINISTIC
BEGIN
  DECLARE harga_jual INT;
  SET harga_jual = ROUND(harga_beli * (1 + IFNULL(margin_persen,0)/100));
  RETURN harga_jual;
END//
DELIMITER ;

-- Dumping structure for function toko_db.get_harga_jual
DELIMITER //
CREATE FUNCTION `get_harga_jual`(harga_beli INT, persen_margin DOUBLE) RETURNS int
    DETERMINISTIC
RETURN harga_beli + CEIL(harga_beli * persen_margin / 100)//
DELIMITER ;

-- Dumping structure for table toko_db.kartu_stok
CREATE TABLE IF NOT EXISTS `kartu_stok` (
  `idkartu_stok` int NOT NULL AUTO_INCREMENT,
  `jenis_transaksi` char(1) DEFAULT NULL,
  `masuk` int DEFAULT NULL,
  `keluar` int DEFAULT NULL,
  `stock` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `idtransaksi` int DEFAULT NULL,
  `idbarang` int NOT NULL,
  PRIMARY KEY (`idkartu_stok`),
  KEY `kartu_stok_fk_barang` (`idbarang`),
  CONSTRAINT `kartu_stok_fk_barang` FOREIGN KEY (`idbarang`) REFERENCES `barang` (`idbarang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table toko_db.margin_penjualan
CREATE TABLE IF NOT EXISTS `margin_penjualan` (
  `idmargin_penjualan` int NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `persen` double DEFAULT NULL,
  `status` tinyint DEFAULT NULL,
  `iduser` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`idmargin_penjualan`),
  KEY `iduser` (`iduser`),
  CONSTRAINT `margin_fk_user` FOREIGN KEY (`iduser`) REFERENCES `user` (`iduser`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table toko_db.penerimaan
CREATE TABLE IF NOT EXISTS `penerimaan` (
  `idpenerimaan` int NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` char(1) DEFAULT NULL,
  `idpengadaan` int NOT NULL,
  `iduser` int NOT NULL,
  PRIMARY KEY (`idpenerimaan`),
  KEY `penerimaan_fk_pengadaan` (`idpengadaan`),
  KEY `penerimaan_fk_user` (`iduser`),
  CONSTRAINT `penerimaan_fk_pengadaan` FOREIGN KEY (`idpengadaan`) REFERENCES `pengadaan` (`idpengadaan`),
  CONSTRAINT `penerimaan_fk_user` FOREIGN KEY (`iduser`) REFERENCES `user` (`iduser`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table toko_db.pengadaan
CREATE TABLE IF NOT EXISTS `pengadaan` (
  `idpengadaan` int NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `user_iduser` int NOT NULL,
  `vendor_idvendor` int NOT NULL,
  `subtotal_nilai` int DEFAULT NULL,
  `ppn` int DEFAULT NULL,
  `total_nilai` int DEFAULT NULL,
  `status` char(1) DEFAULT NULL,
  PRIMARY KEY (`idpengadaan`),
  KEY `pengadaan_fk_user` (`user_iduser`),
  KEY `pengadaan_fk_vendor` (`vendor_idvendor`),
  CONSTRAINT `pengadaan_fk_user` FOREIGN KEY (`user_iduser`) REFERENCES `user` (`iduser`),
  CONSTRAINT `pengadaan_fk_vendor` FOREIGN KEY (`vendor_idvendor`) REFERENCES `vendor` (`idvendor`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table toko_db.penjualan
CREATE TABLE IF NOT EXISTS `penjualan` (
  `idpenjualan` int NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `subtotal_nilai` int DEFAULT NULL,
  `ppn` int DEFAULT NULL,
  `total_nilai` int DEFAULT NULL,
  `status` tinyint DEFAULT NULL,
  `iduser` int NOT NULL,
  `idmargin_penjualan` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`idpenjualan`),
  KEY `penjualan_fk_user` (`iduser`),
  KEY `penjualan_fk_margin` (`idmargin_penjualan`),
  CONSTRAINT `penjualan_fk_margin` FOREIGN KEY (`idmargin_penjualan`) REFERENCES `margin_penjualan` (`idmargin_penjualan`),
  CONSTRAINT `penjualan_fk_user` FOREIGN KEY (`iduser`) REFERENCES `user` (`iduser`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table toko_db.retur
CREATE TABLE IF NOT EXISTS `retur` (
  `idretur` int NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `idpenerimaan` int NOT NULL,
  `iduser` int NOT NULL,
  PRIMARY KEY (`idretur`),
  KEY `retur_fk_penerimaan` (`idpenerimaan`),
  KEY `retur_fk_user` (`iduser`),
  CONSTRAINT `retur_fk_penerimaan` FOREIGN KEY (`idpenerimaan`) REFERENCES `penerimaan` (`idpenerimaan`),
  CONSTRAINT `retur_fk_user` FOREIGN KEY (`iduser`) REFERENCES `user` (`iduser`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table toko_db.role
CREATE TABLE IF NOT EXISTS `role` (
  `idrole` int NOT NULL AUTO_INCREMENT,
  `nama_role` varchar(100) NOT NULL,
  PRIMARY KEY (`idrole`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table toko_db.satuan
CREATE TABLE IF NOT EXISTS `satuan` (
  `idsatuan` int NOT NULL AUTO_INCREMENT,
  `nama_satuan` varchar(45) NOT NULL,
  `status` tinyint DEFAULT '1',
  PRIMARY KEY (`idsatuan`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for procedure toko_db.sp_laporan_penjualan_bulanan
DELIMITER //
CREATE PROCEDURE `sp_laporan_penjualan_bulanan`(IN tahun INT)
BEGIN
    SELECT 
        MONTHNAME(created_at) AS bulan,
        COALESCE(SUM(total_nilai),0) AS total_penjualan
    FROM penjualan
    WHERE YEAR(created_at) = tahun
    GROUP BY MONTH(created_at)
    ORDER BY MONTH(created_at);
END//
DELIMITER ;

-- Dumping structure for procedure toko_db.sp_laporan_stok_barang
DELIMITER //
CREATE PROCEDURE `sp_laporan_stok_barang`()
BEGIN
    SELECT 
        b.idbarang,
        b.nama AS nama_barang,
        COALESCE(SUM(k.masuk),0) AS total_masuk,
        COALESCE(SUM(k.keluar),0) AS total_keluar,
        (COALESCE(SUM(k.masuk),0) - COALESCE(SUM(k.keluar),0)) AS stok_akhir
    FROM barang b
    LEFT JOIN kartu_stok k ON k.idbarang = b.idbarang
    GROUP BY b.idbarang, b.nama
    ORDER BY b.idbarang;
END//
DELIMITER ;

-- Dumping structure for procedure toko_db.sp_rekap_penjualan
DELIMITER //
CREATE PROCEDURE `sp_rekap_penjualan`(IN p_start DATE, IN p_end DATE)
BEGIN
  SELECT
    DATE(p.created_at) AS tanggal,
    COUNT(p.idpenjualan) AS jumlah_transaksi,
    COALESCE(SUM(p.subtotal_nilai),0) AS subtotal,
    COALESCE(SUM(p.ppn),0) AS total_ppn,
    COALESCE(SUM(p.total_nilai),0) AS total_nilai
  FROM penjualan p
  WHERE DATE(p.created_at) BETWEEN p_start AND p_end
  GROUP BY DATE(p.created_at)
  ORDER BY tanggal;
END//
DELIMITER ;

-- Dumping structure for table toko_db.user
CREATE TABLE IF NOT EXISTS `user` (
  `iduser` int NOT NULL AUTO_INCREMENT,
  `username` varchar(45) NOT NULL,
  `password` varchar(100) NOT NULL,
  `idrole` int NOT NULL,
  PRIMARY KEY (`iduser`),
  UNIQUE KEY `username` (`username`),
  KEY `idrole` (`idrole`),
  CONSTRAINT `user_fk_role` FOREIGN KEY (`idrole`) REFERENCES `role` (`idrole`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for table toko_db.vendor
CREATE TABLE IF NOT EXISTS `vendor` (
  `idvendor` int NOT NULL AUTO_INCREMENT,
  `nama_vendor` varchar(100) NOT NULL,
  `badan_hukum` char(1) DEFAULT NULL,
  `status` char(1) DEFAULT NULL,
  PRIMARY KEY (`idvendor`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Data exporting was unselected.

-- Dumping structure for view toko_db.v_barang_harga_jual
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_barang_harga_jual` (
	`idbarang` INT(10) NOT NULL,
	`nama` VARCHAR(45) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`harga_beli` INT(10) NULL,
	`harga_jual` INT(10) NULL
) ENGINE=MyISAM;

-- Dumping structure for view toko_db.v_barang_lengkap
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_barang_lengkap` (
	`idbarang` INT(10) NOT NULL,
	`nama` VARCHAR(45) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`jenis` CHAR(1) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`harga` INT(10) NULL,
	`status` TINYINT(3) NULL,
	`idsatuan` INT(10) NOT NULL,
	`nama_satuan` VARCHAR(45) NULL COLLATE 'utf8mb4_0900_ai_ci'
) ENGINE=MyISAM;

-- Dumping structure for view toko_db.v_detail_penerimaan_lengkap
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_detail_penerimaan_lengkap` (
	`iddetail_penerimaan` INT(10) NOT NULL,
	`idpenerimaan` INT(10) NOT NULL,
	`idbarang` INT(10) NOT NULL,
	`nama_barang` VARCHAR(45) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`jumlah_terima` INT(10) NULL,
	`harga_satuan_terima` INT(10) NULL,
	`sub_total_terima` INT(10) NULL
) ENGINE=MyISAM;

-- Dumping structure for view toko_db.v_detail_pengadaan_lengkap
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_detail_pengadaan_lengkap` (
	`iddetail_pengadaan` INT(10) NOT NULL,
	`idpengadaan` INT(10) NOT NULL,
	`idbarang` INT(10) NOT NULL,
	`nama_barang` VARCHAR(45) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`jumlah` INT(10) NULL,
	`harga_satuan` INT(10) NULL,
	`sub_total` INT(10) NULL
) ENGINE=MyISAM;

-- Dumping structure for view toko_db.v_detail_penjualan_lengkap
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_detail_penjualan_lengkap` (
	`iddetail_penjualan` INT(10) NOT NULL,
	`idpenjualan` INT(10) NOT NULL,
	`idbarang` INT(10) NOT NULL,
	`nama_barang` VARCHAR(45) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`jumlah` INT(10) NULL,
	`harga_satuan` INT(10) NULL,
	`subtotal` INT(10) NULL
) ENGINE=MyISAM;

-- Dumping structure for view toko_db.v_penerimaan_header
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_penerimaan_header` (
	`idpenerimaan` INT(10) NOT NULL,
	`created_at` TIMESTAMP NULL,
	`status` CHAR(1) NULL COLLATE 'utf8mb4_0900_ai_ci',
	`idpengadaan` INT(10) NOT NULL,
	`user` VARCHAR(45) NOT NULL COLLATE 'utf8mb4_0900_ai_ci'
) ENGINE=MyISAM;

-- Dumping structure for view toko_db.v_pengadaan_header
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_pengadaan_header` (
	`idpengadaan` INT(10) NOT NULL,
	`tanggal_pengadaan` TIMESTAMP NULL,
	`user` VARCHAR(45) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`nama_vendor` VARCHAR(100) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`subtotal_nilai` INT(10) NULL,
	`ppn` INT(10) NULL,
	`total_nilai` INT(10) NULL,
	`status` CHAR(1) NULL COLLATE 'utf8mb4_0900_ai_ci'
) ENGINE=MyISAM;

-- Dumping structure for view toko_db.v_penjualan_header
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_penjualan_header` (
	`idpenjualan` INT(10) NOT NULL,
	`created_at` TIMESTAMP NULL,
	`subtotal_nilai` INT(10) NULL,
	`ppn` INT(10) NULL,
	`total_nilai` INT(10) NULL,
	`status` TINYINT(3) NULL,
	`user` VARCHAR(45) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`idmargin_penjualan` INT(10) NOT NULL
) ENGINE=MyISAM;

-- Dumping structure for view toko_db.v_stok_akhir_per_barang
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_stok_akhir_per_barang` (
	`idbarang` INT(10) NOT NULL,
	`nama` VARCHAR(45) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`stok_akhir` DECIMAL(33,0) NOT NULL
) ENGINE=MyISAM;

-- Dumping structure for view toko_db.v_user_dengan_role
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_user_dengan_role` (
	`iduser` INT(10) NOT NULL,
	`username` VARCHAR(45) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`nama_role` VARCHAR(100) NOT NULL COLLATE 'utf8mb4_0900_ai_ci'
) ENGINE=MyISAM;

-- Dumping structure for view toko_db.v_vendor_aktif
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `v_vendor_aktif` (
	`idvendor` INT(10) NOT NULL,
	`nama_vendor` VARCHAR(100) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
	`badan_hukum` CHAR(1) NULL COLLATE 'utf8mb4_0900_ai_ci',
	`status` CHAR(1) NULL COLLATE 'utf8mb4_0900_ai_ci'
) ENGINE=MyISAM;

-- Dumping structure for trigger toko_db.trg_detail_penerimaan_ai
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `trg_detail_penerimaan_ai` AFTER INSERT ON `detail_penerimaan` FOR EACH ROW BEGIN
  DECLARE v_last INT;
  SELECT stock INTO v_last
  FROM kartu_stok
  WHERE idbarang = NEW.barang_idbarang
  ORDER BY created_at DESC, idkartu_stok DESC
  LIMIT 1;
  SET v_last = IFNULL(v_last, 0);

  INSERT INTO kartu_stok(jenis_transaksi, masuk, keluar, stock, idtransaksi, idbarang)
  VALUES('I', NEW.jumlah_terima, 0, v_last + IFNULL(NEW.jumlah_terima,0), NEW.iddetail_penerimaan, NEW.barang_idbarang);
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger toko_db.trg_detail_penjualan_ai
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `trg_detail_penjualan_ai` AFTER INSERT ON `detail_penjualan` FOR EACH ROW BEGIN
  DECLARE v_last INT;
  SELECT stock INTO v_last
  FROM kartu_stok
  WHERE idbarang = NEW.idbarang
  ORDER BY created_at DESC, idkartu_stok DESC
  LIMIT 1;
  SET v_last = IFNULL(v_last, 0);

  INSERT INTO kartu_stok(jenis_transaksi, masuk, keluar, stock, idtransaksi, idbarang)
  VALUES('O', 0, NEW.jumlah, v_last - IFNULL(NEW.jumlah,0), NEW.iddetail_penjualan, NEW.idbarang);
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger toko_db.trg_pengadaan_to_kartustok
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `trg_pengadaan_to_kartustok` AFTER INSERT ON `detail_pengadaan` FOR EACH ROW BEGIN
    INSERT INTO kartu_stok (idbarang, jenis_transaksi, masuk, keluar, stock, idtransaksi)
    VALUES (
        NEW.idbarang,    
        'P',              
        NEW.jumlah,    
        0,             
        NEW.jumlah,       
        NEW.idpengadaan  
    );
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for trigger toko_db.trg_penjualan_to_kartustok
SET @OLDTMP_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
DELIMITER //
CREATE TRIGGER `trg_penjualan_to_kartustok` AFTER INSERT ON `detail_penjualan` FOR EACH ROW BEGIN
    INSERT INTO kartu_stok (idbarang, jenis_transaksi, masuk, keluar, stock, idtransaksi)
    VALUES (
        NEW.idbarang,             
        'J',                      
        0,                      
        NEW.jumlah,             
        0 - NEW.jumlah,           
        NEW.penjualan_idpenjualan  
    );
END//
DELIMITER ;
SET SQL_MODE=@OLDTMP_SQL_MODE;

-- Dumping structure for view toko_db.v_barang_harga_jual
-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_barang_harga_jual`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_barang_harga_jual` AS select `b`.`idbarang` AS `idbarang`,`b`.`nama` AS `nama`,`b`.`harga` AS `harga_beli`,`get_harga_jual`(`b`.`harga`,coalesce((select `margin_penjualan`.`persen` from `margin_penjualan` where (`margin_penjualan`.`status` = 1) order by `margin_penjualan`.`idmargin_penjualan` desc limit 1),0)) AS `harga_jual` from `barang` `b`;

-- Dumping structure for view toko_db.v_barang_lengkap
-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_barang_lengkap`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_barang_lengkap` AS select `b`.`idbarang` AS `idbarang`,`b`.`nama` AS `nama`,`b`.`jenis` AS `jenis`,`b`.`harga` AS `harga`,`b`.`status` AS `status`,`b`.`idsatuan` AS `idsatuan`,`s`.`nama_satuan` AS `nama_satuan` from (`barang` `b` left join `satuan` `s` on((`s`.`idsatuan` = `b`.`idsatuan`)));

-- Dumping structure for view toko_db.v_detail_penerimaan_lengkap
-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_detail_penerimaan_lengkap`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_detail_penerimaan_lengkap` AS select `d`.`iddetail_penerimaan` AS `iddetail_penerimaan`,`d`.`idpenerimaan` AS `idpenerimaan`,`d`.`barang_idbarang` AS `idbarang`,`b`.`nama` AS `nama_barang`,`d`.`jumlah_terima` AS `jumlah_terima`,`d`.`harga_satuan_terima` AS `harga_satuan_terima`,`d`.`sub_total_terima` AS `sub_total_terima` from (`detail_penerimaan` `d` join `barang` `b` on((`b`.`idbarang` = `d`.`barang_idbarang`)));

-- Dumping structure for view toko_db.v_detail_pengadaan_lengkap
-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_detail_pengadaan_lengkap`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_detail_pengadaan_lengkap` AS select `d`.`iddetail_pengadaan` AS `iddetail_pengadaan`,`d`.`idpengadaan` AS `idpengadaan`,`d`.`idbarang` AS `idbarang`,`b`.`nama` AS `nama_barang`,`d`.`jumlah` AS `jumlah`,`d`.`harga_satuan` AS `harga_satuan`,`d`.`sub_total` AS `sub_total` from (`detail_pengadaan` `d` join `barang` `b` on((`b`.`idbarang` = `d`.`idbarang`)));

-- Dumping structure for view toko_db.v_detail_penjualan_lengkap
-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_detail_penjualan_lengkap`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_detail_penjualan_lengkap` AS select `d`.`iddetail_penjualan` AS `iddetail_penjualan`,`d`.`penjualan_idpenjualan` AS `idpenjualan`,`d`.`idbarang` AS `idbarang`,`b`.`nama` AS `nama_barang`,`d`.`jumlah` AS `jumlah`,`d`.`harga_satuan` AS `harga_satuan`,`d`.`subtotal` AS `subtotal` from (`detail_penjualan` `d` join `barang` `b` on((`b`.`idbarang` = `d`.`idbarang`)));

-- Dumping structure for view toko_db.v_penerimaan_header
-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_penerimaan_header`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_penerimaan_header` AS select `pr`.`idpenerimaan` AS `idpenerimaan`,`pr`.`created_at` AS `created_at`,`pr`.`status` AS `status`,`pr`.`idpengadaan` AS `idpengadaan`,`u`.`username` AS `user` from (`penerimaan` `pr` join `user` `u` on((`u`.`iduser` = `pr`.`iduser`)));

-- Dumping structure for view toko_db.v_pengadaan_header
-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_pengadaan_header`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_pengadaan_header` AS select `p`.`idpengadaan` AS `idpengadaan`,`p`.`created_at` AS `tanggal_pengadaan`,`u`.`username` AS `user`,`v`.`nama_vendor` AS `nama_vendor`,`p`.`subtotal_nilai` AS `subtotal_nilai`,`p`.`ppn` AS `ppn`,`p`.`total_nilai` AS `total_nilai`,`p`.`status` AS `status` from ((`pengadaan` `p` join `user` `u` on((`u`.`iduser` = `p`.`user_iduser`))) join `vendor` `v` on((`v`.`idvendor` = `p`.`vendor_idvendor`)));

-- Dumping structure for view toko_db.v_penjualan_header
-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_penjualan_header`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_penjualan_header` AS select `p`.`idpenjualan` AS `idpenjualan`,`p`.`created_at` AS `created_at`,`p`.`subtotal_nilai` AS `subtotal_nilai`,`p`.`ppn` AS `ppn`,`p`.`total_nilai` AS `total_nilai`,`p`.`status` AS `status`,`u`.`username` AS `user`,`p`.`idmargin_penjualan` AS `idmargin_penjualan` from (`penjualan` `p` join `user` `u` on((`u`.`iduser` = `p`.`iduser`)));

-- Dumping structure for view toko_db.v_stok_akhir_per_barang
-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_stok_akhir_per_barang`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_stok_akhir_per_barang` AS select `b`.`idbarang` AS `idbarang`,`b`.`nama` AS `nama`,(coalesce(sum(`k`.`masuk`),0) - coalesce(sum(`k`.`keluar`),0)) AS `stok_akhir` from (`barang` `b` left join `kartu_stok` `k` on((`k`.`idbarang` = `b`.`idbarang`))) group by `b`.`idbarang`,`b`.`nama`;

-- Dumping structure for view toko_db.v_user_dengan_role
-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_user_dengan_role`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_user_dengan_role` AS select `u`.`iduser` AS `iduser`,`u`.`username` AS `username`,`r`.`nama_role` AS `nama_role` from (`user` `u` join `role` `r` on((`r`.`idrole` = `u`.`idrole`)));

-- Dumping structure for view toko_db.v_vendor_aktif
-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `v_vendor_aktif`;
CREATE ALGORITHM=UNDEFINED SQL SECURITY DEFINER VIEW `v_vendor_aktif` AS select `vendor`.`idvendor` AS `idvendor`,`vendor`.`nama_vendor` AS `nama_vendor`,`vendor`.`badan_hukum` AS `badan_hukum`,`vendor`.`status` AS `status` from `vendor` where ((`vendor`.`status` = 'A') or (`vendor`.`status` = 1));

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
