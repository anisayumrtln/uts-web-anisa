-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: db_minimarket
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'kasir',
  `email` varchar(100) DEFAULT NULL,
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_token_expiry` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin','$2y$10$pxqOvwdCRhEUKrxkhr43heT8kiIDIZZAkuWMgGx35dvx5GWQJjzr.','admin',NULL,NULL,NULL),(2,'Anisa','$2y$10$4gxyc6fpwepyZ6MVK9eoQeiGNw3d0gS9beNXWWt8xGy9uHSyzScie','kasir',NULL,NULL,NULL),(3,'Ayu','$2y$10$LU/t6yujiWPNDPuEmM9qF.rT0az0PjFXRXDWamaQlnc.Mf7WBEH0m','kasir','anisaayumartalina@gmail.com','41de1d5d3d7a82800c2989cb0378dd39ab13fa1023a107874e0f915b0319b9c1','2026-07-17 07:35:06');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produk`
--

DROP TABLE IF EXISTS `produk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `produk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_barang` varchar(100) NOT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=91 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produk`
--

LOCK TABLES `produk` WRITE;
/*!40000 ALTER TABLE `produk` DISABLE KEYS */;
INSERT INTO `produk` VALUES (1,'Indomie Goreng','Makanan',3500,500),(2,'Aqua 600ml','Minuman',3500,185),(3,'Gula Pasir Gulaku 1kg','Kebutuhan Pokok',19000,100),(4,'Susu Ultra Milk 1L','Minuman',19500,50),(5,'Tissue Paseo 250 sheets','Kebutuhan Pokok',12000,84),(6,'Wardah Scentsation Body Mist','Kosmetik',32000,95),(7,'Rexona Women Deodorant','Kosmetik',19500,65),(8,'Viva Face Tonic Bengkuang','Kosmetik',8500,72),(10,'Eskulin Cologne Gel Monday','Kosmetik',15500,42),(13,'Telur Ayam 1kg','Kebutuhan Pokok',27000,299),(16,'Minyak Goreng Sania 2L','Kebutuhan Pokok',34000,45),(17,'Tepung Terigu Segitiga Biru 1kg','Kebutuhan Pokok',15000,49),(18,'Chitato Sapi Panggang','Makanan',10500,49),(19,'Sari Roti Tawar','Makanan',12500,249),(20,'Silverqueen Almond 52gr','Makanan',16000,29),(21,'Teh Pucuk Harum 350ml','Minuman',4000,23),(22,'Pocari Sweat 500ml','Minuman',8500,399),(23,'Coca Cola 390ml','Minuman',6000,20),(24,'Garnier Micellar Water','Kosmetik',32000,298),(25,'Sosis Ayam So Nice (isi 3)','Makanan',12000,390),(26,'Taro 32 gram','Makanan',5000,99),(27,'Body Lotion Marina 185ml','Kosmetik',15000,90),(28,'Floridina Orange 350ml','Minuman',3500,30),(85,'Paket Sembako Hemat','Kebutuhan Pokok',120000,27),(86,'Kecap Bango 700 gram','Kebutuhan Pokok',30000,100),(87,'Teh Celup Sariwangi isi 25','Kebutuhan Pokok',10000,49);
/*!40000 ALTER TABLE `produk` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transaksi`
--

DROP TABLE IF EXISTS `transaksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL AUTO_INCREMENT,
  `kode_transaksi` varchar(30) DEFAULT NULL,
  `tgl_transaksi` datetime NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `nama_barang` varchar(100) DEFAULT NULL,
  `harga_satuan` int(11) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `total_harga` int(11) NOT NULL,
  `metode_bayar` varchar(20) NOT NULL DEFAULT 'Tunai',
  `uang_bayar` int(11) NOT NULL DEFAULT 0,
  `kembalian` int(11) NOT NULL DEFAULT 0,
  `status` varchar(20) NOT NULL DEFAULT 'SUKSES',
  `diskon_persen` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_transaksi`),
  KEY `id_user` (`id_user`),
  KEY `id_produk` (`id_produk`),
  CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transaksi`
--

LOCK TABLES `transaksi` WRITE;
/*!40000 ALTER TABLE `transaksi` DISABLE KEYS */;
INSERT INTO `transaksi` VALUES (1,'TRX-20260705132317-403','2026-07-05 13:23:17',2,2,'Aqua 600ml',3500,3,10500,'Tunai',50000,7500,'SUKSES',0),(2,'TRX-20260705132317-403','2026-07-05 13:23:17',2,6,'Wardah Scentsation Body Mist',32000,1,32000,'Tunai',50000,7500,'SUKSES',0),(3,'TRX-20260705132431-555','2026-07-05 13:24:31',2,27,'Body Lotion Marina 185ml',15000,4,60000,'QRIS',60000,0,'SUKSES',0),(4,'TRX-20260705132444-800','2026-07-05 13:24:44',2,27,'Body Lotion Marina 185ml',15000,4,60000,'Transfer',0,-60000,'SUKSES',0),(5,'TRX-20260705132643-823','2026-07-05 13:26:43',2,17,'Tepung Terigu Segitiga Biru 1kg',13000,1,13000,'Tunai',0,-13000,'SUKSES',0),(6,'TRX-20260705132711-720','2026-07-05 13:27:11',2,22,'Pocari Sweat 500ml',8500,1,8500,'Tunai',20000,11500,'SUKSES',0),(7,'TRX-20260705132750-521','2026-07-05 13:27:50',2,6,'Wardah Scentsation Body Mist',32000,1,32000,'QRIS',32000,0,'SUKSES',0),(8,'TRX-20260705141009-778','2026-07-05 14:10:09',2,10,'Eskulin Cologne Gel Monday',15500,2,31000,'Tunai',300000,20000,'SUKSES',0),(9,'TRX-20260705141009-778','2026-07-05 14:10:09',2,24,'Garnier Micellar Water',32000,2,64000,'Tunai',300000,20000,'SUKSES',0),(10,'TRX-20260705141009-778','2026-07-05 14:10:09',2,3,'Gula Pasir Gulaku 1kg',18500,10,185000,'Tunai',300000,20000,'SUKSES',0),(11,'TRX-20260705213242-832','2026-07-05 21:32:42',2,2,'Aqua 600ml',3500,2,7000,'Tunai',10000,3000,'SUKSES',0),(12,'TRX-20260705213315-166','2026-07-05 21:33:15',2,5,'Tissue Paseo 250 sheets',12000,1,12000,'QRIS',12000,0,'SUKSES',0),(13,'TRX-20260705213336-794','2026-07-05 21:33:36',2,17,'Tepung Terigu Segitiga Biru 1kg',13000,1,13000,'Transfer',0,-13000,'SUKSES',0),(14,'TRX-20260705215026-590','2026-07-05 21:50:26',2,6,'Wardah Scentsation Body Mist',32000,1,32000,'Tunai',0,-32000,'SUKSES',0),(15,'TRX-20260705215327-382','2026-07-05 21:53:27',2,8,'Viva Face Tonic Bengkuang',8500,1,8500,'QRIS',8500,0,'SUKSES',0),(16,'TRX-20260706132834-806','2026-07-06 13:28:34',2,25,'Sosis Ayam So Nice (isi 3)',12000,5,60000,'Tunai',100000,40000,'SUKSES',0),(17,'TRX-20260706132852-785','2026-07-06 13:28:52',2,25,'Sosis Ayam So Nice (isi 3)',12000,5,60000,'QRIS',60000,0,'DIBATALKAN',0),(18,'TRX-20260706132908-115','2026-07-06 13:29:08',2,25,'Sosis Ayam So Nice (isi 3)',12000,5,60000,'Transfer',0,-60000,'SUKSES',0),(19,'TRX-20260706140156-153','2026-07-06 14:01:56',2,85,'Paket Sembako Hemat',150000,1,135000,'Tunai',0,-135000,'SUKSES',10),(20,'TRX-20260706140232-865','2026-07-06 14:02:32',2,85,'Paket Sembako Hemat',150000,1,142500,'Tunai',0,-163500,'SUKSES',5),(21,'TRX-20260706140232-865','2026-07-06 14:02:32',2,22,'Pocari Sweat 500ml',8500,1,8500,'Tunai',0,-163500,'SUKSES',0),(22,'TRX-20260706140232-865','2026-07-06 14:02:32',2,19,'Sari Roti Tawar',12500,1,12500,'Tunai',0,-163500,'SUKSES',0),(23,'TRX-20260706140251-155','2026-07-06 14:02:51',2,85,'Paket Sembako Hemat',150000,1,142500,'Tunai',200000,36500,'DIBATALKAN',5),(24,'TRX-20260706140251-155','2026-07-06 14:02:51',2,22,'Pocari Sweat 500ml',8500,1,8500,'Tunai',200000,36500,'DIBATALKAN',0),(25,'TRX-20260706140251-155','2026-07-06 14:02:51',2,19,'Sari Roti Tawar',12500,1,12500,'Tunai',200000,36500,'DIBATALKAN',0),(26,'TRX-20260708142852-883','2026-07-08 14:28:52',2,2,'Aqua 600ml',3500,5,17500,'Tunai',150000,9500,'SUKSES',0),(27,'TRX-20260708142852-883','2026-07-08 14:28:52',2,27,'Body Lotion Marina 185ml',15000,1,15000,'Tunai',150000,9500,'SUKSES',0),(28,'TRX-20260708142852-883','2026-07-08 14:28:52',2,85,'Paket Sembako Hemat',120000,1,108000,'Tunai',150000,9500,'SUKSES',10),(29,'TRX-20260708142916-184','2026-07-08 14:29:16',2,8,'Viva Face Tonic Bengkuang',8500,1,8500,'QRIS',40500,0,'SUKSES',0),(30,'TRX-20260708142916-184','2026-07-08 14:29:16',2,6,'Wardah Scentsation Body Mist',32000,1,32000,'QRIS',40500,0,'SUKSES',0),(31,'TRX-20260708142950-718','2026-07-08 14:29:50',2,17,'Tepung Terigu Segitiga Biru 1kg',15000,1,15000,'Transfer',0,-27000,'DIBATALKAN',0),(32,'TRX-20260708142950-718','2026-07-08 14:29:50',2,5,'Tissue Paseo 250 sheets',12000,1,12000,'Transfer',0,-27000,'DIBATALKAN',0),(33,'TRX-20260715104431-518','2026-07-15 10:44:31',2,27,'Body Lotion Marina 185ml',15000,1,15000,'Tunai',30000,4500,'SUKSES',0),(34,'TRX-20260715104431-518','2026-07-15 10:44:31',2,18,'Chitato Sapi Panggang',10500,1,10500,'Tunai',30000,4500,'SUKSES',0),(35,'TRX-20260715104450-800','2026-07-15 10:44:50',2,21,'Teh Pucuk Harum 350ml',4000,1,4000,'QRIS',4000,0,'SUKSES',0),(36,'TRX-20260715104508-154','2026-07-15 10:45:08',2,6,'Wardah Scentsation Body Mist',32000,1,32000,'Transfer',0,-32000,'SUKSES',0),(37,'TRX-20260715110650-725','2026-07-15 11:06:50',2,2,'Aqua 600ml',3500,5,15750,'Transfer',0,-15750,'SUKSES',10),(38,'TRX-20260715110944-827','2026-07-15 11:09:44',1,8,'Viva Face Tonic Bengkuang',8500,1,8500,'Tunai',10000,1500,'SUKSES',0),(39,'TRX-20260717115714-167','2026-07-17 11:57:14',1,21,'Teh Pucuk Harum 350ml',4000,1,4000,'Tunai',50000,19000,'SUKSES',0),(40,'TRX-20260717115714-167','2026-07-17 11:57:14',1,13,'Telur Ayam 1kg',27000,1,27000,'Tunai',50000,19000,'SUKSES',0),(41,'TRX-20260717115846-218','2026-07-17 11:58:46',2,26,'Taro 32 gram',5000,1,5000,'QRIS',15000,0,'SUKSES',0),(42,'TRX-20260717115846-218','2026-07-17 11:58:46',2,87,'Teh Celup Sariwangi isi 25',10000,1,10000,'QRIS',15000,0,'SUKSES',0);
/*!40000 ALTER TABLE `transaksi` ENABLE KEYS */;
UNLOCK TABLES;


/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-07-17 12:12:00
