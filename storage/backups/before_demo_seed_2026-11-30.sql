-- MySQL dump 10.13  Distrib 8.0.44, for Linux (x86_64)
--
-- Host: localhost    Database: laravel_db
-- ------------------------------------------------------
-- Server version	8.0.44

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('matcha-and-me-cache-a7865b871c474506e0726a495e3cbe56b929c154','i:2;',1795277551),('matcha-and-me-cache-a7865b871c474506e0726a495e3cbe56b929c154:timer','i:1795277551;',1795277551),('matcha-and-me-cache-da4b9237bacccdf19c0760cab7aec4a8359010b0','i:4;',1795997961),('matcha-and-me-cache-da4b9237bacccdf19c0760cab7aec4a8359010b0:timer','i:1795997961;',1795997961),('matcha-and-me-cache-rajaongkir:dest:349a0fbd58cc48af442dbb61372adb6f','a:15:{i:0;a:6:{s:2:\"id\";s:5:\"54564\";s:5:\"label\";s:61:\"TELANG JAYA, MUARA TELANG, BANYUASIN, SUMATERA SELATAN, 30974\";s:16:\"subdistrict_name\";s:11:\"TELANG JAYA\";s:9:\"city_name\";s:9:\"BANYUASIN\";s:13:\"province_name\";s:16:\"SUMATERA SELATAN\";s:8:\"zip_code\";s:5:\"30974\";}i:1;a:6:{s:2:\"id\";s:5:\"54565\";s:5:\"label\";s:62:\"TELANG KARYA, MUARA TELANG, BANYUASIN, SUMATERA SELATAN, 30974\";s:16:\"subdistrict_name\";s:12:\"TELANG KARYA\";s:9:\"city_name\";s:9:\"BANYUASIN\";s:13:\"province_name\";s:16:\"SUMATERA SELATAN\";s:8:\"zip_code\";s:5:\"30974\";}i:2;a:6:{s:2:\"id\";s:5:\"54566\";s:5:\"label\";s:63:\"TELANG MAKMUR, MUARA TELANG, BANYUASIN, SUMATERA SELATAN, 30974\";s:16:\"subdistrict_name\";s:13:\"TELANG MAKMUR\";s:9:\"city_name\";s:9:\"BANYUASIN\";s:13:\"province_name\";s:16:\"SUMATERA SELATAN\";s:8:\"zip_code\";s:5:\"30974\";}i:3;a:6:{s:2:\"id\";s:5:\"54567\";s:5:\"label\";s:61:\"TELANG REJO, MUARA TELANG, BANYUASIN, SUMATERA SELATAN, 30974\";s:16:\"subdistrict_name\";s:11:\"TELANG REJO\";s:9:\"city_name\";s:9:\"BANYUASIN\";s:13:\"province_name\";s:16:\"SUMATERA SELATAN\";s:8:\"zip_code\";s:5:\"30974\";}i:4;a:6:{s:2:\"id\";s:5:\"54773\";s:5:\"label\";s:69:\"MUARA TELANG, SUMBER MARGA TELANG, BANYUASIN, SUMATERA SELATAN, 30974\";s:16:\"subdistrict_name\";s:12:\"MUARA TELANG\";s:9:\"city_name\";s:9:\"BANYUASIN\";s:13:\"province_name\";s:16:\"SUMATERA SELATAN\";s:8:\"zip_code\";s:5:\"30974\";}i:5;a:6:{s:2:\"id\";s:5:\"54774\";s:5:\"label\";s:81:\"MUARA TELANG MARGA/MARGO, SUMBER MARGA TELANG, BANYUASIN, SUMATERA SELATAN, 30974\";s:16:\"subdistrict_name\";s:24:\"MUARA TELANG MARGA/MARGO\";s:9:\"city_name\";s:9:\"BANYUASIN\";s:13:\"province_name\";s:16:\"SUMATERA SELATAN\";s:8:\"zip_code\";s:5:\"30974\";}i:6;a:6:{s:2:\"id\";s:4:\"2490\";s:5:\"label\";s:72:\"TELANG, BATANG ALAI UTARA, HULU SUNGAI TENGAH, KALIMANTAN SELATAN, 71391\";s:16:\"subdistrict_name\";s:6:\"TELANG\";s:9:\"city_name\";s:18:\"HULU SUNGAI TENGAH\";s:13:\"province_name\";s:18:\"KALIMANTAN SELATAN\";s:8:\"zip_code\";s:5:\"71391\";}i:7;a:6:{s:2:\"id\";s:4:\"4266\";s:5:\"label\";s:62:\"TELANG BARU, PAJU EPAT, BARITO TIMUR, KALIMANTAN TENGAH, 73617\";s:16:\"subdistrict_name\";s:11:\"TELANG BARU\";s:9:\"city_name\";s:12:\"BARITO TIMUR\";s:13:\"province_name\";s:17:\"KALIMANTAN TENGAH\";s:8:\"zip_code\";s:5:\"73617\";}i:8;a:6:{s:2:\"id\";s:4:\"4267\";s:5:\"label\";s:63:\"TELANG SIONG, PAJU EPAT, BARITO TIMUR, KALIMANTAN TENGAH, 73617\";s:16:\"subdistrict_name\";s:12:\"TELANG SIONG\";s:9:\"city_name\";s:12:\"BARITO TIMUR\";s:13:\"province_name\";s:17:\"KALIMANTAN TENGAH\";s:8:\"zip_code\";s:5:\"73617\";}i:9;a:6:{s:2:\"id\";s:4:\"4440\";s:5:\"label\";s:72:\"SEI/SUNGAI TELANG, DUSUN UTARA, BARITO SELATAN, KALIMANTAN TENGAH, 73752\";s:16:\"subdistrict_name\";s:17:\"SEI/SUNGAI TELANG\";s:9:\"city_name\";s:14:\"BARITO SELATAN\";s:13:\"province_name\";s:17:\"KALIMANTAN TENGAH\";s:8:\"zip_code\";s:5:\"73752\";}i:10;a:6:{s:2:\"id\";s:4:\"4484\";s:5:\"label\";s:70:\"TELANG ANDRAU, DUSUN SELATAN, BARITO SELATAN, KALIMANTAN TENGAH, 73713\";s:16:\"subdistrict_name\";s:13:\"TELANG ANDRAU\";s:9:\"city_name\";s:14:\"BARITO SELATAN\";s:13:\"province_name\";s:17:\"KALIMANTAN TENGAH\";s:8:\"zip_code\";s:5:\"73713\";}i:11;a:6:{s:2:\"id\";s:5:\"19976\";s:5:\"label\";s:50:\"SUNGAI TELANG, BATHIN III ULU, BUNGO, JAMBI, 37261\";s:16:\"subdistrict_name\";s:13:\"SUNGAI TELANG\";s:9:\"city_name\";s:5:\"BUNGO\";s:13:\"province_name\";s:5:\"JAMBI\";s:8:\"zip_code\";s:5:\"37261\";}i:12;a:6:{s:2:\"id\";s:5:\"42909\";s:5:\"label\";s:60:\"BULUH TELANG, PADANG TUALANG, LANGKAT, SUMATERA UTARA, 20852\";s:16:\"subdistrict_name\";s:12:\"BULUH TELANG\";s:9:\"city_name\";s:7:\"LANGKAT\";s:13:\"province_name\";s:14:\"SUMATERA UTARA\";s:8:\"zip_code\";s:5:\"20852\";}i:13;a:6:{s:2:\"id\";s:5:\"52793\";s:5:\"label\";s:69:\"RANTAU TELANG, KARANG JAYA, MUSI RAWAS UTARA, SUMATERA SELATAN, 31654\";s:16:\"subdistrict_name\";s:13:\"RANTAU TELANG\";s:9:\"city_name\";s:16:\"MUSI RAWAS UTARA\";s:13:\"province_name\";s:16:\"SUMATERA SELATAN\";s:8:\"zip_code\";s:5:\"31654\";}i:14;a:6:{s:2:\"id\";s:5:\"53406\";s:5:\"label\";s:70:\"MUARA TELANG, TELUK GELAM, OGAN KOMERING ILIR, SUMATERA SELATAN, 30673\";s:16:\"subdistrict_name\";s:12:\"MUARA TELANG\";s:9:\"city_name\";s:18:\"OGAN KOMERING ILIR\";s:13:\"province_name\";s:16:\"SUMATERA SELATAN\";s:8:\"zip_code\";s:5:\"30673\";}}',1795278092),('matcha-and-me-cache-rajaongkir:dest:4317652e7e08e3edc6d6e607122d7500','a:1:{i:0;a:6:{s:2:\"id\";s:5:\"26093\";s:5:\"label\";s:34:\"BAN, KUBU, KARANGASEM, BALI, 80853\";s:16:\"subdistrict_name\";s:3:\"BAN\";s:9:\"city_name\";s:10:\"KARANGASEM\";s:13:\"province_name\";s:4:\"BALI\";s:8:\"zip_code\";s:5:\"80853\";}}',1795355260),('matcha-and-me-cache-rajaongkir:dest:7b750d8eacfee224ab8f1a92759b4094','a:15:{i:0;a:6:{s:2:\"id\";s:4:\"6931\";s:5:\"label\";s:54:\"BANG HAJI, BANG HAJI, BENGKULU TENGAH, BENGKULU, 38372\";s:16:\"subdistrict_name\";s:9:\"BANG HAJI\";s:9:\"city_name\";s:15:\"BENGKULU TENGAH\";s:13:\"province_name\";s:8:\"BENGKULU\";s:8:\"zip_code\";s:5:\"38372\";}i:1;a:6:{s:2:\"id\";s:4:\"6930\";s:5:\"label\";s:54:\"AIR NAPAL, BANG HAJI, BENGKULU TENGAH, BENGKULU, 38372\";s:16:\"subdistrict_name\";s:9:\"AIR NAPAL\";s:9:\"city_name\";s:15:\"BENGKULU TENGAH\";s:13:\"province_name\";s:8:\"BENGKULU\";s:8:\"zip_code\";s:5:\"38372\";}i:2;a:6:{s:2:\"id\";s:4:\"6932\";s:5:\"label\";s:52:\"GENTING, BANG HAJI, BENGKULU TENGAH, BENGKULU, 38372\";s:16:\"subdistrict_name\";s:7:\"GENTING\";s:9:\"city_name\";s:15:\"BENGKULU TENGAH\";s:13:\"province_name\";s:8:\"BENGKULU\";s:8:\"zip_code\";s:5:\"38372\";}i:3;a:6:{s:2:\"id\";s:4:\"6933\";s:5:\"label\";s:58:\"LUBUK LANGKAP, BANG HAJI, BENGKULU TENGAH, BENGKULU, 38372\";s:16:\"subdistrict_name\";s:13:\"LUBUK LANGKAP\";s:9:\"city_name\";s:15:\"BENGKULU TENGAH\";s:13:\"province_name\";s:8:\"BENGKULU\";s:8:\"zip_code\";s:5:\"38372\";}i:4;a:6:{s:2:\"id\";s:4:\"6934\";s:5:\"label\";s:59:\"PADANG BERUNAI, BANG HAJI, BENGKULU TENGAH, BENGKULU, 38372\";s:16:\"subdistrict_name\";s:14:\"PADANG BERUNAI\";s:9:\"city_name\";s:15:\"BENGKULU TENGAH\";s:13:\"province_name\";s:8:\"BENGKULU\";s:8:\"zip_code\";s:5:\"38372\";}i:5;a:6:{s:2:\"id\";s:4:\"6935\";s:5:\"label\";s:52:\"SEKAYUN, BANG HAJI, BENGKULU TENGAH, BENGKULU, 38372\";s:16:\"subdistrict_name\";s:7:\"SEKAYUN\";s:9:\"city_name\";s:15:\"BENGKULU TENGAH\";s:13:\"province_name\";s:8:\"BENGKULU\";s:8:\"zip_code\";s:5:\"38372\";}i:6;a:6:{s:2:\"id\";s:4:\"6936\";s:5:\"label\";s:65:\"SEKAYUN HILIR / ILIR, BANG HAJI, BENGKULU TENGAH, BENGKULU, 38372\";s:16:\"subdistrict_name\";s:20:\"SEKAYUN HILIR / ILIR\";s:9:\"city_name\";s:15:\"BENGKULU TENGAH\";s:13:\"province_name\";s:8:\"BENGKULU\";s:8:\"zip_code\";s:5:\"38372\";}i:7;a:6:{s:2:\"id\";s:4:\"6937\";s:5:\"label\";s:58:\"SEKAYUN MUDIK, BANG HAJI, BENGKULU TENGAH, BENGKULU, 38372\";s:16:\"subdistrict_name\";s:13:\"SEKAYUN MUDIK\";s:9:\"city_name\";s:15:\"BENGKULU TENGAH\";s:13:\"province_name\";s:8:\"BENGKULU\";s:8:\"zip_code\";s:5:\"38372\";}i:8;a:6:{s:2:\"id\";s:4:\"6938\";s:5:\"label\";s:60:\"SUNGKAI BERAYUN, BANG HAJI, BENGKULU TENGAH, BENGKULU, 38372\";s:16:\"subdistrict_name\";s:15:\"SUNGKAI BERAYUN\";s:9:\"city_name\";s:15:\"BENGKULU TENGAH\";s:13:\"province_name\";s:8:\"BENGKULU\";s:8:\"zip_code\";s:5:\"38372\";}i:9;a:6:{s:2:\"id\";s:4:\"6939\";s:5:\"label\";s:56:\"TABA TENGAH, BANG HAJI, BENGKULU TENGAH, BENGKULU, 38372\";s:16:\"subdistrict_name\";s:11:\"TABA TENGAH\";s:9:\"city_name\";s:15:\"BENGKULU TENGAH\";s:13:\"province_name\";s:8:\"BENGKULU\";s:8:\"zip_code\";s:5:\"38372\";}i:10;a:6:{s:2:\"id\";s:4:\"6940\";s:5:\"label\";s:57:\"TALANG DONOK, BANG HAJI, BENGKULU TENGAH, BENGKULU, 38372\";s:16:\"subdistrict_name\";s:12:\"TALANG DONOK\";s:9:\"city_name\";s:15:\"BENGKULU TENGAH\";s:13:\"province_name\";s:8:\"BENGKULU\";s:8:\"zip_code\";s:5:\"38372\";}i:11;a:6:{s:2:\"id\";s:4:\"6941\";s:5:\"label\";s:59:\"TALANG PANJANG, BANG HAJI, BENGKULU TENGAH, BENGKULU, 38372\";s:16:\"subdistrict_name\";s:14:\"TALANG PANJANG\";s:9:\"city_name\";s:15:\"BENGKULU TENGAH\";s:13:\"province_name\";s:8:\"BENGKULU\";s:8:\"zip_code\";s:5:\"38372\";}i:12;a:6:{s:2:\"id\";s:4:\"7127\";s:5:\"label\";s:54:\"AIR BANG, CURUP TENGAH, REJANG LEBONG, BENGKULU, 39125\";s:16:\"subdistrict_name\";s:8:\"AIR BANG\";s:9:\"city_name\";s:13:\"REJANG LEBONG\";s:13:\"province_name\";s:8:\"BENGKULU\";s:8:\"zip_code\";s:5:\"39125\";}i:13;a:6:{s:2:\"id\";s:5:\"76678\";s:5:\"label\";s:61:\"LONG BANG, PESO HILIR/ILIR, BULUNGAN, KALIMANTAN UTARA, 77261\";s:16:\"subdistrict_name\";s:9:\"LONG BANG\";s:9:\"city_name\";s:8:\"BULUNGAN\";s:13:\"province_name\";s:16:\"KALIMANTAN UTARA\";s:8:\"zip_code\";s:5:\"77261\";}i:14;a:6:{s:2:\"id\";s:5:\"76679\";s:5:\"label\";s:66:\"LONG BANG HULU, PESO HILIR/ILIR, BULUNGAN, KALIMANTAN UTARA, 77261\";s:16:\"subdistrict_name\";s:14:\"LONG BANG HULU\";s:9:\"city_name\";s:8:\"BULUNGAN\";s:13:\"province_name\";s:16:\"KALIMANTAN UTARA\";s:8:\"zip_code\";s:5:\"77261\";}}',1795405117),('matcha-and-me-cache-rajaongkir:dest:7e00112eaecc682b95fdb2e7f476e6c8','a:15:{i:0;a:6:{s:2:\"id\";s:3:\"375\";s:5:\"label\";s:74:\"GUNUNG MALANG, PRINGGABAYA, LOMBOK TIMUR, NUSA TENGGARA BARAT (NTB), 83654\";s:16:\"subdistrict_name\";s:13:\"GUNUNG MALANG\";s:9:\"city_name\";s:12:\"LOMBOK TIMUR\";s:13:\"province_name\";s:25:\"NUSA TENGGARA BARAT (NTB)\";s:8:\"zip_code\";s:5:\"83654\";}i:1;a:6:{s:2:\"id\";s:4:\"3249\";s:5:\"label\";s:79:\"SEI/SUNGAI MALANG, AMUNTAI TENGAH, HULU SUNGAI UTARA, KALIMANTAN SELATAN, 71418\";s:16:\"subdistrict_name\";s:17:\"SEI/SUNGAI MALANG\";s:9:\"city_name\";s:17:\"HULU SUNGAI UTARA\";s:13:\"province_name\";s:18:\"KALIMANTAN SELATAN\";s:8:\"zip_code\";s:5:\"71418\";}i:2;a:6:{s:2:\"id\";s:5:\"30878\";s:5:\"label\";s:54:\"GUNUNG MALANG, SUMBER JAMBE, JEMBER, JAWA TIMUR, 68195\";s:16:\"subdistrict_name\";s:13:\"GUNUNG MALANG\";s:9:\"city_name\";s:6:\"JEMBER\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"68195\";}i:3;a:6:{s:2:\"id\";s:5:\"31075\";s:5:\"label\";s:54:\"ALAS MALANG, SINGOJURUH, BANYUWANGI, JAWA TIMUR, 68464\";s:16:\"subdistrict_name\";s:11:\"ALAS MALANG\";s:9:\"city_name\";s:10:\"BANYUWANGI\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"68464\";}i:4;a:6:{s:2:\"id\";s:5:\"40173\";s:5:\"label\";s:44:\"MALANG, MAOSPATI, MAGETAN, JAWA TIMUR, 63392\";s:16:\"subdistrict_name\";s:6:\"MALANG\";s:9:\"city_name\";s:7:\"MAGETAN\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"63392\";}i:5;a:6:{s:2:\"id\";s:5:\"40541\";s:5:\"label\";s:49:\"KARANG MALANG, KASREMAN, NGAWI, JAWA TIMUR, 63281\";s:16:\"subdistrict_name\";s:13:\"KARANG MALANG\";s:9:\"city_name\";s:5:\"NGAWI\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"63281\";}i:6;a:6:{s:2:\"id\";s:5:\"44838\";s:5:\"label\";s:46:\"MALANG, NGOMBOL, PURWOREJO, JAWA TENGAH, 54172\";s:16:\"subdistrict_name\";s:6:\"MALANG\";s:9:\"city_name\";s:9:\"PURWOREJO\";s:13:\"province_name\";s:11:\"JAWA TENGAH\";s:8:\"zip_code\";s:5:\"54172\";}i:7;a:6:{s:2:\"id\";s:5:\"46383\";s:5:\"label\";s:50:\"CURAH MALANG, SUMOBITO, JOMBANG, JAWA TIMUR, 61483\";s:16:\"subdistrict_name\";s:12:\"CURAH MALANG\";s:9:\"city_name\";s:7:\"JOMBANG\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"61483\";}i:8;a:6:{s:2:\"id\";s:5:\"46720\";s:5:\"label\";s:45:\"ARJOSARI, BLIMBING, MALANG, JAWA TIMUR, 65126\";s:16:\"subdistrict_name\";s:8:\"ARJOSARI\";s:9:\"city_name\";s:6:\"MALANG\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"65126\";}i:9;a:6:{s:2:\"id\";s:5:\"46721\";s:5:\"label\";s:49:\"BALEARJOSARI, BLIMBING, MALANG, JAWA TIMUR, 65126\";s:16:\"subdistrict_name\";s:12:\"BALEARJOSARI\";s:9:\"city_name\";s:6:\"MALANG\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"65126\";}i:10;a:6:{s:2:\"id\";s:5:\"46722\";s:5:\"label\";s:45:\"BLIMBING, BLIMBING, MALANG, JAWA TIMUR, 65125\";s:16:\"subdistrict_name\";s:8:\"BLIMBING\";s:9:\"city_name\";s:6:\"MALANG\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"65125\";}i:11;a:6:{s:2:\"id\";s:5:\"46723\";s:5:\"label\";s:46:\"BUNULREJO, BLIMBING, MALANG, JAWA TIMUR, 65123\";s:16:\"subdistrict_name\";s:9:\"BUNULREJO\";s:9:\"city_name\";s:6:\"MALANG\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"65123\";}i:12;a:6:{s:2:\"id\";s:5:\"46724\";s:5:\"label\";s:44:\"JODIPAN, BLIMBING, MALANG, JAWA TIMUR, 65137\";s:16:\"subdistrict_name\";s:7:\"JODIPAN\";s:9:\"city_name\";s:6:\"MALANG\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"65137\";}i:13;a:6:{s:2:\"id\";s:5:\"46725\";s:5:\"label\";s:46:\"KESATRIAN, BLIMBING, MALANG, JAWA TIMUR, 65121\";s:16:\"subdistrict_name\";s:9:\"KESATRIAN\";s:9:\"city_name\";s:6:\"MALANG\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"65121\";}i:14;a:6:{s:2:\"id\";s:5:\"46726\";s:5:\"label\";s:48:\"PANDANWANGI, BLIMBING, MALANG, JAWA TIMUR, 65124\";s:16:\"subdistrict_name\";s:11:\"PANDANWANGI\";s:9:\"city_name\";s:6:\"MALANG\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"65124\";}}',1795276876),('matcha-and-me-cache-rajaongkir:dest:8f72382d96d9e4889cc14e35d423bf44','a:1:{i:0;a:6:{s:2:\"id\";s:5:\"24304\";s:5:\"label\";s:33:\"KWA, GIKA, TOLIKARA, PAPUA, 99569\";s:16:\"subdistrict_name\";s:3:\"KWA\";s:9:\"city_name\";s:8:\"TOLIKARA\";s:13:\"province_name\";s:5:\"PAPUA\";s:8:\"zip_code\";s:5:\"99569\";}}',1795280223),('matcha-and-me-cache-rajaongkir:dest:92ed81bbc6cf959fb02e2b74a5254641','a:15:{i:0;a:6:{s:2:\"id\";s:5:\"70196\";s:5:\"label\";s:49:\"BANCARAN, BANGKALAN, BANGKALAN, JAWA TIMUR, 69112\";s:16:\"subdistrict_name\";s:8:\"BANCARAN\";s:9:\"city_name\";s:9:\"BANGKALAN\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"69112\";}i:1;a:6:{s:2:\"id\";s:5:\"70197\";s:5:\"label\";s:49:\"DEMANGAN, BANGKALAN, BANGKALAN, JAWA TIMUR, 69115\";s:16:\"subdistrict_name\";s:8:\"DEMANGAN\";s:9:\"city_name\";s:9:\"BANGKALAN\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"69115\";}i:2;a:6:{s:2:\"id\";s:5:\"70198\";s:5:\"label\";s:47:\"GEBANG, BANGKALAN, BANGKALAN, JAWA TIMUR, 69114\";s:16:\"subdistrict_name\";s:6:\"GEBANG\";s:9:\"city_name\";s:9:\"BANGKALAN\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"69114\";}i:3;a:6:{s:2:\"id\";s:5:\"70199\";s:5:\"label\";s:50:\"KEMAYORAN, BANGKALAN, BANGKALAN, JAWA TIMUR, 69116\";s:16:\"subdistrict_name\";s:9:\"KEMAYORAN\";s:9:\"city_name\";s:9:\"BANGKALAN\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"69116\";}i:4;a:6:{s:2:\"id\";s:5:\"70200\";s:5:\"label\";s:48:\"KERATON, BANGKALAN, BANGKALAN, JAWA TIMUR, 69119\";s:16:\"subdistrict_name\";s:7:\"KERATON\";s:9:\"city_name\";s:9:\"BANGKALAN\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"69119\";}i:5;a:6:{s:2:\"id\";s:5:\"70201\";s:5:\"label\";s:57:\"KRAMAT (KERAMAT), BANGKALAN, BANGKALAN, JAWA TIMUR, 69119\";s:16:\"subdistrict_name\";s:16:\"KRAMAT (KERAMAT)\";s:9:\"city_name\";s:9:\"BANGKALAN\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"69119\";}i:6;a:6:{s:2:\"id\";s:5:\"70202\";s:5:\"label\";s:64:\"MERTAJASAH (MARTAJASAH), BANGKALAN, BANGKALAN, JAWA TIMUR, 69119\";s:16:\"subdistrict_name\";s:23:\"MERTAJASAH (MARTAJASAH)\";s:9:\"city_name\";s:9:\"BANGKALAN\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"69119\";}i:7;a:6:{s:2:\"id\";s:5:\"70203\";s:5:\"label\";s:47:\"MLAJAH, BANGKALAN, BANGKALAN, JAWA TIMUR, 69116\";s:16:\"subdistrict_name\";s:6:\"MLAJAH\";s:9:\"city_name\";s:9:\"BANGKALAN\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"69116\";}i:8;a:6:{s:2:\"id\";s:5:\"70204\";s:5:\"label\";s:51:\"PANGERANAN, BANGKALAN, BANGKALAN, JAWA TIMUR, 69115\";s:16:\"subdistrict_name\";s:10:\"PANGERANAN\";s:9:\"city_name\";s:9:\"BANGKALAN\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"69115\";}i:9;a:6:{s:2:\"id\";s:5:\"70205\";s:5:\"label\";s:58:\"PEJAGAN (PAJAGAN), BANGKALAN, BANGKALAN, JAWA TIMUR, 69112\";s:16:\"subdistrict_name\";s:17:\"PEJAGAN (PAJAGAN)\";s:9:\"city_name\";s:9:\"BANGKALAN\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"69112\";}i:10;a:6:{s:2:\"id\";s:5:\"70206\";s:5:\"label\";s:48:\"SABIYAN, BANGKALAN, BANGKALAN, JAWA TIMUR, 69113\";s:16:\"subdistrict_name\";s:7:\"SABIYAN\";s:9:\"city_name\";s:9:\"BANGKALAN\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"69113\";}i:11;a:6:{s:2:\"id\";s:5:\"70207\";s:5:\"label\";s:52:\"SEMBILANGAN, BANGKALAN, BANGKALAN, JAWA TIMUR, 69118\";s:16:\"subdistrict_name\";s:11:\"SEMBILANGAN\";s:9:\"city_name\";s:9:\"BANGKALAN\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"69118\";}i:12;a:6:{s:2:\"id\";s:5:\"70208\";s:5:\"label\";s:53:\"UJUNG PIRING, BANGKALAN, BANGKALAN, JAWA TIMUR, 69118\";s:16:\"subdistrict_name\";s:12:\"UJUNG PIRING\";s:9:\"city_name\";s:9:\"BANGKALAN\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"69118\";}i:13;a:6:{s:2:\"id\";s:4:\"2774\";s:5:\"label\";s:79:\"BANGKALAN/BANGKALAAN DAYAK, KELUMPANG HULU, KOTABARU, KALIMANTAN SELATAN, 72162\";s:16:\"subdistrict_name\";s:26:\"BANGKALAN/BANGKALAAN DAYAK\";s:9:\"city_name\";s:8:\"KOTABARU\";s:13:\"province_name\";s:18:\"KALIMANTAN SELATAN\";s:8:\"zip_code\";s:5:\"72162\";}i:14;a:6:{s:2:\"id\";s:4:\"2775\";s:5:\"label\";s:80:\"BANGKALAN/BANGKALAAN MELAYU, KELUMPANG HULU, KOTABARU, KALIMANTAN SELATAN, 72162\";s:16:\"subdistrict_name\";s:27:\"BANGKALAN/BANGKALAAN MELAYU\";s:9:\"city_name\";s:8:\"KOTABARU\";s:13:\"province_name\";s:18:\"KALIMANTAN SELATAN\";s:8:\"zip_code\";s:5:\"72162\";}}',1795405119),('matcha-and-me-cache-rajaongkir:dest:a474c976e912b09ee8caa282a41ae4f0','a:1:{i:0;a:6:{s:2:\"id\";s:5:\"79855\";s:5:\"label\";s:60:\"SAPAN KUA KUA, BUNTAO, TORAJA UTARA, SULAWESI SELATAN, 91853\";s:16:\"subdistrict_name\";s:13:\"SAPAN KUA KUA\";s:9:\"city_name\";s:12:\"TORAJA UTARA\";s:13:\"province_name\";s:16:\"SULAWESI SELATAN\";s:8:\"zip_code\";s:5:\"91853\";}}',1795280228),('matcha-and-me-cache-rajaongkir:dest:aa63b0d5d950361c05012235ab520512','a:15:{i:0;a:6:{s:2:\"id\";s:5:\"70284\";s:5:\"label\";s:42:\"KAMAL, KAMAL, BANGKALAN, JAWA TIMUR, 69162\";s:16:\"subdistrict_name\";s:5:\"KAMAL\";s:9:\"city_name\";s:9:\"BANGKALAN\";s:13:\"province_name\";s:10:\"JAWA TIMUR\";s:8:\"zip_code\";s:5:\"69162\";}i:1;a:6:{s:2:\"id\";s:4:\"1940\";s:5:\"label\";s:55:\"KAMAL, KAIRATU BARAT, SERAM BAGIAN BARAT, MALUKU, 97566\";s:16:\"subdistrict_name\";s:5:\"KAMAL\";s:9:\"city_name\";s:18:\"SERAM BAGIAN BARAT\";s:13:\"province_name\";s:6:\"MALUKU\";s:8:\"zip_code\";s:5:\"97566\";}i:2;a:6:{s:2:\"id\";s:4:\"5541\";s:5:\"label\";s:48:\"KAMAL, TANJUNGMEDAR, SUMEDANG, JAWA BARAT, 45354\";s:16:\"subdistrict_name\";s:5:\"KAMAL\";s:9:\"city_name\";s:8:\"SUMEDANG\";s:13:\"province_name\";s:10:\"JAWA BARAT\";s:8:\"zip_code\";s:5:\"45354\";}i:3;a:6:{s:2:\"id\";s:5:\"10149\";s:5:\"label\";s:75:\"BILUI/BILUY, DARUL KAMAL, ACEH BESAR, NANGGROE ACEH DARUSSALAM (NAD), 23352\";s:16:\"subdistrict_name\";s:11:\"BILUI/BILUY\";s:9:\"city_name\";s:10:\"ACEH BESAR\";s:13:\"province_name\";s:30:\"NANGGROE ACEH DARUSSALAM (NAD)\";s:8:\"zip_code\";s:5:\"23352\";}i:4;a:6:{s:2:\"id\";s:5:\"10150\";s:5:\"label\";s:75:\"BLANG KIREE, DARUL KAMAL, ACEH BESAR, NANGGROE ACEH DARUSSALAM (NAD), 23352\";s:16:\"subdistrict_name\";s:11:\"BLANG KIREE\";s:9:\"city_name\";s:10:\"ACEH BESAR\";s:13:\"province_name\";s:30:\"NANGGROE ACEH DARUSSALAM (NAD)\";s:8:\"zip_code\";s:5:\"23352\";}i:5;a:6:{s:2:\"id\";s:5:\"10151\";s:5:\"label\";s:88:\"EMPETRING (EMPEE TRIENG), DARUL KAMAL, ACEH BESAR, NANGGROE ACEH DARUSSALAM (NAD), 23352\";s:16:\"subdistrict_name\";s:24:\"EMPETRING (EMPEE TRIENG)\";s:9:\"city_name\";s:10:\"ACEH BESAR\";s:13:\"province_name\";s:30:\"NANGGROE ACEH DARUSSALAM (NAD)\";s:8:\"zip_code\";s:5:\"23352\";}i:6;a:6:{s:2:\"id\";s:5:\"10152\";s:5:\"label\";s:73:\"LAM BLEUT, DARUL KAMAL, ACEH BESAR, NANGGROE ACEH DARUSSALAM (NAD), 23352\";s:16:\"subdistrict_name\";s:9:\"LAM BLEUT\";s:9:\"city_name\";s:10:\"ACEH BESAR\";s:13:\"province_name\";s:30:\"NANGGROE ACEH DARUSSALAM (NAD)\";s:8:\"zip_code\";s:5:\"23352\";}i:7;a:6:{s:2:\"id\";s:5:\"10153\";s:5:\"label\";s:77:\"LAMBARO BILUY, DARUL KAMAL, ACEH BESAR, NANGGROE ACEH DARUSSALAM (NAD), 23352\";s:16:\"subdistrict_name\";s:13:\"LAMBARO BILUY\";s:9:\"city_name\";s:10:\"ACEH BESAR\";s:13:\"province_name\";s:30:\"NANGGROE ACEH DARUSSALAM (NAD)\";s:8:\"zip_code\";s:5:\"23352\";}i:8;a:6:{s:2:\"id\";s:5:\"10154\";s:5:\"label\";s:72:\"LAMBATEE, DARUL KAMAL, ACEH BESAR, NANGGROE ACEH DARUSSALAM (NAD), 23352\";s:16:\"subdistrict_name\";s:8:\"LAMBATEE\";s:9:\"city_name\";s:10:\"ACEH BESAR\";s:13:\"province_name\";s:30:\"NANGGROE ACEH DARUSSALAM (NAD)\";s:8:\"zip_code\";s:5:\"23352\";}i:9;a:6:{s:2:\"id\";s:5:\"10155\";s:5:\"label\";s:73:\"LAMKUNYET, DARUL KAMAL, ACEH BESAR, NANGGROE ACEH DARUSSALAM (NAD), 23352\";s:16:\"subdistrict_name\";s:9:\"LAMKUNYET\";s:9:\"city_name\";s:10:\"ACEH BESAR\";s:13:\"province_name\";s:30:\"NANGGROE ACEH DARUSSALAM (NAD)\";s:8:\"zip_code\";s:5:\"23352\";}i:10;a:6:{s:2:\"id\";s:5:\"10156\";s:5:\"label\";s:70:\"LAMSOD, DARUL KAMAL, ACEH BESAR, NANGGROE ACEH DARUSSALAM (NAD), 23352\";s:16:\"subdistrict_name\";s:6:\"LAMSOD\";s:9:\"city_name\";s:10:\"ACEH BESAR\";s:13:\"province_name\";s:30:\"NANGGROE ACEH DARUSSALAM (NAD)\";s:8:\"zip_code\";s:5:\"23352\";}i:11;a:6:{s:2:\"id\";s:5:\"10157\";s:5:\"label\";s:72:\"LAMTADOK, DARUL KAMAL, ACEH BESAR, NANGGROE ACEH DARUSSALAM (NAD), 23352\";s:16:\"subdistrict_name\";s:8:\"LAMTADOK\";s:9:\"city_name\";s:10:\"ACEH BESAR\";s:13:\"province_name\";s:30:\"NANGGROE ACEH DARUSSALAM (NAD)\";s:8:\"zip_code\";s:5:\"23352\";}i:12;a:6:{s:2:\"id\";s:5:\"10158\";s:5:\"label\";s:69:\"LHANG, DARUL KAMAL, ACEH BESAR, NANGGROE ACEH DARUSSALAM (NAD), 23352\";s:16:\"subdistrict_name\";s:5:\"LHANG\";s:9:\"city_name\";s:10:\"ACEH BESAR\";s:13:\"province_name\";s:30:\"NANGGROE ACEH DARUSSALAM (NAD)\";s:8:\"zip_code\";s:5:\"23352\";}i:13;a:6:{s:2:\"id\";s:5:\"10159\";s:5:\"label\";s:75:\"MANEE DAYAH, DARUL KAMAL, ACEH BESAR, NANGGROE ACEH DARUSSALAM (NAD), 23352\";s:16:\"subdistrict_name\";s:11:\"MANEE DAYAH\";s:9:\"city_name\";s:10:\"ACEH BESAR\";s:13:\"province_name\";s:30:\"NANGGROE ACEH DARUSSALAM (NAD)\";s:8:\"zip_code\";s:5:\"23352\";}i:14;a:6:{s:2:\"id\";s:5:\"10160\";s:5:\"label\";s:70:\"NEUSOK, DARUL KAMAL, ACEH BESAR, NANGGROE ACEH DARUSSALAM (NAD), 23352\";s:16:\"subdistrict_name\";s:6:\"NEUSOK\";s:9:\"city_name\";s:10:\"ACEH BESAR\";s:13:\"province_name\";s:30:\"NANGGROE ACEH DARUSSALAM (NAD)\";s:8:\"zip_code\";s:5:\"23352\";}}',1795278136),('matcha-and-me-cache-rajaongkir:dest:b023ec3ef49ccc9a8dd90077cce9a7a7','a:15:{i:0;a:6:{s:2:\"id\";s:5:\"49599\";s:5:\"label\";s:66:\"BANGKA KOTA, SIMPANG RIMBA, BANGKA SELATAN, BANGKA BELITUNG, 33777\";s:16:\"subdistrict_name\";s:11:\"BANGKA KOTA\";s:9:\"city_name\";s:14:\"BANGKA SELATAN\";s:13:\"province_name\";s:15:\"BANGKA BELITUNG\";s:8:\"zip_code\";s:5:\"33777\";}i:1;a:6:{s:2:\"id\";s:5:\"49361\";s:5:\"label\";s:57:\"BUKIT BETUNG, SUNGAI LIAT, BANGKA, BANGKA BELITUNG, 33211\";s:16:\"subdistrict_name\";s:12:\"BUKIT BETUNG\";s:9:\"city_name\";s:6:\"BANGKA\";s:13:\"province_name\";s:15:\"BANGKA BELITUNG\";s:8:\"zip_code\";s:5:\"33211\";}i:2;a:6:{s:2:\"id\";s:5:\"49362\";s:5:\"label\";s:52:\"JELITIK, SUNGAI LIAT, BANGKA, BANGKA BELITUNG, 33211\";s:16:\"subdistrict_name\";s:7:\"JELITIK\";s:9:\"city_name\";s:6:\"BANGKA\";s:13:\"province_name\";s:15:\"BANGKA BELITUNG\";s:8:\"zip_code\";s:5:\"33211\";}i:3;a:6:{s:2:\"id\";s:5:\"49363\";s:5:\"label\";s:52:\"KENANGA, SUNGAI LIAT, BANGKA, BANGKA BELITUNG, 33211\";s:16:\"subdistrict_name\";s:7:\"KENANGA\";s:9:\"city_name\";s:6:\"BANGKA\";s:13:\"province_name\";s:15:\"BANGKA BELITUNG\";s:8:\"zip_code\";s:5:\"33211\";}i:4;a:6:{s:2:\"id\";s:5:\"49364\";s:5:\"label\";s:50:\"KUDAI, SUNGAI LIAT, BANGKA, BANGKA BELITUNG, 33213\";s:16:\"subdistrict_name\";s:5:\"KUDAI\";s:9:\"city_name\";s:6:\"BANGKA\";s:13:\"province_name\";s:15:\"BANGKA BELITUNG\";s:8:\"zip_code\";s:5:\"33213\";}i:5;a:6:{s:2:\"id\";s:5:\"49365\";s:5:\"label\";s:56:\"LUBUK KELIK, SUNGAI LIAT, BANGKA, BANGKA BELITUNG, 33211\";s:16:\"subdistrict_name\";s:11:\"LUBUK KELIK\";s:9:\"city_name\";s:6:\"BANGKA\";s:13:\"province_name\";s:15:\"BANGKA BELITUNG\";s:8:\"zip_code\";s:5:\"33211\";}i:6;a:6:{s:2:\"id\";s:5:\"49366\";s:5:\"label\";s:51:\"MATRAS, SUNGAI LIAT, BANGKA, BANGKA BELITUNG, 33212\";s:16:\"subdistrict_name\";s:6:\"MATRAS\";s:9:\"city_name\";s:6:\"BANGKA\";s:13:\"province_name\";s:15:\"BANGKA BELITUNG\";s:8:\"zip_code\";s:5:\"33212\";}i:7;a:6:{s:2:\"id\";s:5:\"49367\";s:5:\"label\";s:57:\"PARIT PADANG, SUNGAI LIAT, BANGKA, BANGKA BELITUNG, 33215\";s:16:\"subdistrict_name\";s:12:\"PARIT PADANG\";s:9:\"city_name\";s:6:\"BANGKA\";s:13:\"province_name\";s:15:\"BANGKA BELITUNG\";s:8:\"zip_code\";s:5:\"33215\";}i:8;a:6:{s:2:\"id\";s:5:\"49368\";s:5:\"label\";s:49:\"REBO, SUNGAI LIAT, BANGKA, BANGKA BELITUNG, 33211\";s:16:\"subdistrict_name\";s:4:\"REBO\";s:9:\"city_name\";s:6:\"BANGKA\";s:13:\"province_name\";s:15:\"BANGKA BELITUNG\";s:8:\"zip_code\";s:5:\"33211\";}i:9;a:6:{s:2:\"id\";s:5:\"49369\";s:5:\"label\";s:55:\"SINAR BARU, SUNGAI LIAT, BANGKA, BANGKA BELITUNG, 33212\";s:16:\"subdistrict_name\";s:10:\"SINAR BARU\";s:9:\"city_name\";s:6:\"BANGKA\";s:13:\"province_name\";s:15:\"BANGKA BELITUNG\";s:8:\"zip_code\";s:5:\"33212\";}i:10;a:6:{s:2:\"id\";s:5:\"49370\";s:5:\"label\";s:64:\"SINAR JAYA JELUTUNG, SUNGAI LIAT, BANGKA, BANGKA BELITUNG, 33212\";s:16:\"subdistrict_name\";s:19:\"SINAR JAYA JELUTUNG\";s:9:\"city_name\";s:6:\"BANGKA\";s:13:\"province_name\";s:15:\"BANGKA BELITUNG\";s:8:\"zip_code\";s:5:\"33212\";}i:11;a:6:{s:2:\"id\";s:5:\"49371\";s:5:\"label\";s:56:\"SRI MENANTI, SUNGAI LIAT, BANGKA, BANGKA BELITUNG, 33214\";s:16:\"subdistrict_name\";s:11:\"SRI MENANTI\";s:9:\"city_name\";s:6:\"BANGKA\";s:13:\"province_name\";s:15:\"BANGKA BELITUNG\";s:8:\"zip_code\";s:5:\"33214\";}i:12;a:6:{s:2:\"id\";s:5:\"49372\";s:5:\"label\";s:55:\"SUNGAILIAT, SUNGAI LIAT, BANGKA, BANGKA BELITUNG, 33211\";s:16:\"subdistrict_name\";s:10:\"SUNGAILIAT\";s:9:\"city_name\";s:6:\"BANGKA\";s:13:\"province_name\";s:15:\"BANGKA BELITUNG\";s:8:\"zip_code\";s:5:\"33211\";}i:13;a:6:{s:2:\"id\";s:5:\"49373\";s:5:\"label\";s:56:\"SURYA TIMUR, SUNGAI LIAT, BANGKA, BANGKA BELITUNG, 33211\";s:16:\"subdistrict_name\";s:11:\"SURYA TIMUR\";s:9:\"city_name\";s:6:\"BANGKA\";s:13:\"province_name\";s:15:\"BANGKA BELITUNG\";s:8:\"zip_code\";s:5:\"33211\";}i:14;a:6:{s:2:\"id\";s:5:\"49374\";s:5:\"label\";s:51:\"AIR JUKUNG, BELINYU, BANGKA, BANGKA BELITUNG, 33253\";s:16:\"subdistrict_name\";s:10:\"AIR JUKUNG\";s:9:\"city_name\";s:6:\"BANGKA\";s:13:\"province_name\";s:15:\"BANGKA BELITUNG\";s:8:\"zip_code\";s:5:\"33253\";}}',1795933207),('matcha-and-me-cache-rajaongkir:dest:f0b0a66a656f305080166ccea4ba7beb','a:15:{i:0;a:6:{s:2:\"id\";s:5:\"79158\";s:5:\"label\";s:53:\"BANGKALA, MANGGALA, MAKASSAR, SULAWESI SELATAN, 90235\";s:16:\"subdistrict_name\";s:8:\"BANGKALA\";s:9:\"city_name\";s:8:\"MAKASSAR\";s:13:\"province_name\";s:16:\"SULAWESI SELATAN\";s:8:\"zip_code\";s:5:\"90235\";}i:1;a:6:{s:2:\"id\";s:5:\"79562\";s:5:\"label\";s:50:\"BANGKALA, MAIWA, ENREKANG, SULAWESI SELATAN, 91761\";s:16:\"subdistrict_name\";s:8:\"BANGKALA\";s:9:\"city_name\";s:8:\"ENREKANG\";s:13:\"province_name\";s:16:\"SULAWESI SELATAN\";s:8:\"zip_code\";s:5:\"91761\";}i:2;a:6:{s:2:\"id\";s:5:\"79636\";s:5:\"label\";s:53:\"BENTENG, BANGKALA, JENEPONTO, SULAWESI SELATAN, 92352\";s:16:\"subdistrict_name\";s:7:\"BENTENG\";s:9:\"city_name\";s:9:\"JENEPONTO\";s:13:\"province_name\";s:16:\"SULAWESI SELATAN\";s:8:\"zip_code\";s:5:\"92352\";}i:3;a:6:{s:2:\"id\";s:5:\"79637\";s:5:\"label\";s:56:\"BONTOMANAI, BANGKALA, JENEPONTO, SULAWESI SELATAN, 92352\";s:16:\"subdistrict_name\";s:10:\"BONTOMANAI\";s:9:\"city_name\";s:9:\"JENEPONTO\";s:13:\"province_name\";s:16:\"SULAWESI SELATAN\";s:8:\"zip_code\";s:5:\"92352\";}i:4;a:6:{s:2:\"id\";s:5:\"79638\";s:5:\"label\";s:56:\"BONTORANNU, BANGKALA, JENEPONTO, SULAWESI SELATAN, 92352\";s:16:\"subdistrict_name\";s:10:\"BONTORANNU\";s:9:\"city_name\";s:9:\"JENEPONTO\";s:13:\"province_name\";s:16:\"SULAWESI SELATAN\";s:8:\"zip_code\";s:5:\"92352\";}i:5;a:6:{s:2:\"id\";s:5:\"79639\";s:5:\"label\";s:59:\"GUNUNG SILANU, BANGKALA, JENEPONTO, SULAWESI SELATAN, 92352\";s:16:\"subdistrict_name\";s:13:\"GUNUNG SILANU\";s:9:\"city_name\";s:9:\"JENEPONTO\";s:13:\"province_name\";s:16:\"SULAWESI SELATAN\";s:8:\"zip_code\";s:5:\"92352\";}i:6;a:6:{s:2:\"id\";s:5:\"79640\";s:5:\"label\";s:57:\"JENETALLASA, BANGKALA, JENEPONTO, SULAWESI SELATAN, 92352\";s:16:\"subdistrict_name\";s:11:\"JENETALLASA\";s:9:\"city_name\";s:9:\"JENEPONTO\";s:13:\"province_name\";s:16:\"SULAWESI SELATAN\";s:8:\"zip_code\";s:5:\"92352\";}i:7;a:6:{s:2:\"id\";s:5:\"79641\";s:5:\"label\";s:55:\"KALIMPORO, BANGKALA, JENEPONTO, SULAWESI SELATAN, 92352\";s:16:\"subdistrict_name\";s:9:\"KALIMPORO\";s:9:\"city_name\";s:9:\"JENEPONTO\";s:13:\"province_name\";s:16:\"SULAWESI SELATAN\";s:8:\"zip_code\";s:5:\"92352\";}i:8;a:6:{s:2:\"id\";s:5:\"79642\";s:5:\"label\";s:52:\"KAPITA, BANGKALA, JENEPONTO, SULAWESI SELATAN, 92352\";s:16:\"subdistrict_name\";s:6:\"KAPITA\";s:9:\"city_name\";s:9:\"JENEPONTO\";s:13:\"province_name\";s:16:\"SULAWESI SELATAN\";s:8:\"zip_code\";s:5:\"92352\";}i:9;a:6:{s:2:\"id\";s:5:\"79643\";s:5:\"label\";s:55:\"MALLASORO, BANGKALA, JENEPONTO, SULAWESI SELATAN, 92352\";s:16:\"subdistrict_name\";s:9:\"MALLASORO\";s:9:\"city_name\";s:9:\"JENEPONTO\";s:13:\"province_name\";s:16:\"SULAWESI SELATAN\";s:8:\"zip_code\";s:5:\"92352\";}i:10;a:6:{s:2:\"id\";s:5:\"79644\";s:5:\"label\";s:54:\"MARAYOKA, BANGKALA, JENEPONTO, SULAWESI SELATAN, 92352\";s:16:\"subdistrict_name\";s:8:\"MARAYOKA\";s:9:\"city_name\";s:9:\"JENEPONTO\";s:13:\"province_name\";s:16:\"SULAWESI SELATAN\";s:8:\"zip_code\";s:5:\"92352\";}i:11;a:6:{s:2:\"id\";s:5:\"79645\";s:5:\"label\";s:58:\"PALLANTIKANG, BANGKALA, JENEPONTO, SULAWESI SELATAN, 92352\";s:16:\"subdistrict_name\";s:12:\"PALLANTIKANG\";s:9:\"city_name\";s:9:\"JENEPONTO\";s:13:\"province_name\";s:16:\"SULAWESI SELATAN\";s:8:\"zip_code\";s:5:\"92352\";}i:12;a:6:{s:2:\"id\";s:5:\"79646\";s:5:\"label\";s:54:\"PALLENGU, BANGKALA, JENEPONTO, SULAWESI SELATAN, 92352\";s:16:\"subdistrict_name\";s:8:\"PALLENGU\";s:9:\"city_name\";s:9:\"JENEPONTO\";s:13:\"province_name\";s:16:\"SULAWESI SELATAN\";s:8:\"zip_code\";s:5:\"92352\";}i:13;a:6:{s:2:\"id\";s:5:\"79647\";s:5:\"label\";s:59:\"PANTAI BAHARI, BANGKALA, JENEPONTO, SULAWESI SELATAN, 92352\";s:16:\"subdistrict_name\";s:13:\"PANTAI BAHARI\";s:9:\"city_name\";s:9:\"JENEPONTO\";s:13:\"province_name\";s:16:\"SULAWESI SELATAN\";s:8:\"zip_code\";s:5:\"92352\";}i:14;a:6:{s:2:\"id\";s:5:\"79648\";s:5:\"label\";s:54:\"PUNAGAYA, BANGKALA, JENEPONTO, SULAWESI SELATAN, 92352\";s:16:\"subdistrict_name\";s:8:\"PUNAGAYA\";s:9:\"city_name\";s:9:\"JENEPONTO\";s:13:\"province_name\";s:16:\"SULAWESI SELATAN\";s:8:\"zip_code\";s:5:\"92352\";}}',1795283189),('matcha-and-me-cache-rajaongkir:rates:70284:49599:1000:jne:jnt:sicepat','a:4:{i:0;a:6:{s:7:\"courier\";s:3:\"jnt\";s:12:\"courier_name\";s:11:\"J&T Express\";s:7:\"service\";s:2:\"EZ\";s:12:\"service_name\";s:7:\"Reguler\";s:4:\"cost\";i:60000;s:3:\"etd\";s:0:\"\";}i:1;a:6:{s:7:\"courier\";s:3:\"jne\";s:12:\"courier_name\";s:28:\"Jalur Nugraha Ekakurir (JNE)\";s:7:\"service\";s:3:\"JTR\";s:12:\"service_name\";s:12:\"JNE Trucking\";s:4:\"cost\";i:210000;s:3:\"etd\";s:6:\"17 day\";}i:2;a:6:{s:7:\"courier\";s:3:\"jne\";s:12:\"courier_name\";s:28:\"Jalur Nugraha Ekakurir (JNE)\";s:7:\"service\";s:3:\"REG\";s:12:\"service_name\";s:15:\"Layanan Reguler\";s:4:\"cost\";i:78000;s:3:\"etd\";s:5:\"4 day\";}i:3;a:6:{s:7:\"courier\";s:7:\"sicepat\";s:12:\"courier_name\";s:15:\"SiCepat Express\";s:7:\"service\";s:5:\"GOKIL\";s:12:\"service_name\";s:5:\"Kargo\";s:4:\"cost\";i:495000;s:3:\"etd\";s:8:\"7-13 day\";}}',1795933211),('matcha-and-me-cache-rajaongkir:rates:70284:49599:1000:jnt','a:1:{i:0;a:6:{s:7:\"courier\";s:3:\"jnt\";s:12:\"courier_name\";s:11:\"J&T Express\";s:7:\"service\";s:2:\"EZ\";s:12:\"service_name\";s:7:\"Reguler\";s:4:\"cost\";i:60000;s:3:\"etd\";s:0:\"\";}}',1795933218),('matcha-and-me-cache-rajaongkir:rates:70284:49599:500:jne','a:2:{i:0;a:6:{s:7:\"courier\";s:3:\"jne\";s:12:\"courier_name\";s:28:\"Jalur Nugraha Ekakurir (JNE)\";s:7:\"service\";s:3:\"JTR\";s:12:\"service_name\";s:12:\"JNE Trucking\";s:4:\"cost\";i:210000;s:3:\"etd\";s:6:\"17 day\";}i:1;a:6:{s:7:\"courier\";s:3:\"jne\";s:12:\"courier_name\";s:28:\"Jalur Nugraha Ekakurir (JNE)\";s:7:\"service\";s:3:\"REG\";s:12:\"service_name\";s:15:\"Layanan Reguler\";s:4:\"cost\";i:78000;s:3:\"etd\";s:5:\"4 day\";}}',1795933384),('matcha-and-me-cache-rajaongkir:rates:70284:49599:500:jne:jnt:sicepat','a:4:{i:0;a:6:{s:7:\"courier\";s:3:\"jnt\";s:12:\"courier_name\";s:11:\"J&T Express\";s:7:\"service\";s:2:\"EZ\";s:12:\"service_name\";s:7:\"Reguler\";s:4:\"cost\";i:60000;s:3:\"etd\";s:0:\"\";}i:1;a:6:{s:7:\"courier\";s:3:\"jne\";s:12:\"courier_name\";s:28:\"Jalur Nugraha Ekakurir (JNE)\";s:7:\"service\";s:3:\"JTR\";s:12:\"service_name\";s:12:\"JNE Trucking\";s:4:\"cost\";i:210000;s:3:\"etd\";s:6:\"17 day\";}i:2;a:6:{s:7:\"courier\";s:3:\"jne\";s:12:\"courier_name\";s:28:\"Jalur Nugraha Ekakurir (JNE)\";s:7:\"service\";s:3:\"REG\";s:12:\"service_name\";s:15:\"Layanan Reguler\";s:4:\"cost\";i:78000;s:3:\"etd\";s:5:\"4 day\";}i:3;a:6:{s:7:\"courier\";s:7:\"sicepat\";s:12:\"courier_name\";s:15:\"SiCepat Express\";s:7:\"service\";s:5:\"GOKIL\";s:12:\"service_name\";s:5:\"Kargo\";s:4:\"cost\";i:495000;s:3:\"etd\";s:8:\"7-13 day\";}}',1795933374),('matcha-and-me-cache-rajaongkir:rates:70284:70198:500:jne:jnt:sicepat','a:8:{i:0;a:6:{s:7:\"courier\";s:3:\"jnt\";s:12:\"courier_name\";s:11:\"J&T Express\";s:7:\"service\";s:2:\"EZ\";s:12:\"service_name\";s:7:\"Reguler\";s:4:\"cost\";i:5000;s:3:\"etd\";s:0:\"\";}i:1;a:6:{s:7:\"courier\";s:3:\"jne\";s:12:\"courier_name\";s:28:\"Jalur Nugraha Ekakurir (JNE)\";s:7:\"service\";s:3:\"CTC\";s:12:\"service_name\";s:16:\"JNE City Courier\";s:4:\"cost\";i:9000;s:3:\"etd\";s:5:\"3 day\";}i:2;a:6:{s:7:\"courier\";s:3:\"jne\";s:12:\"courier_name\";s:28:\"Jalur Nugraha Ekakurir (JNE)\";s:7:\"service\";s:3:\"JTR\";s:12:\"service_name\";s:12:\"JNE Trucking\";s:4:\"cost\";i:50000;s:3:\"etd\";s:5:\"5 day\";}i:3;a:6:{s:7:\"courier\";s:3:\"jne\";s:12:\"courier_name\";s:28:\"Jalur Nugraha Ekakurir (JNE)\";s:7:\"service\";s:6:\"CTCSPS\";s:12:\"service_name\";s:16:\"JNE City Courier\";s:4:\"cost\";i:25000;s:3:\"etd\";s:5:\"0 day\";}i:4;a:6:{s:7:\"courier\";s:3:\"jne\";s:12:\"courier_name\";s:28:\"Jalur Nugraha Ekakurir (JNE)\";s:7:\"service\";s:7:\"JTR<130\";s:12:\"service_name\";s:12:\"JNE Trucking\";s:4:\"cost\";i:400000;s:3:\"etd\";s:5:\"5 day\";}i:5;a:6:{s:7:\"courier\";s:3:\"jne\";s:12:\"courier_name\";s:28:\"Jalur Nugraha Ekakurir (JNE)\";s:7:\"service\";s:7:\"JTR>130\";s:12:\"service_name\";s:12:\"JNE Trucking\";s:4:\"cost\";i:600000;s:3:\"etd\";s:5:\"5 day\";}i:6;a:6:{s:7:\"courier\";s:3:\"jne\";s:12:\"courier_name\";s:28:\"Jalur Nugraha Ekakurir (JNE)\";s:7:\"service\";s:7:\"JTR>200\";s:12:\"service_name\";s:12:\"JNE Trucking\";s:4:\"cost\";i:800000;s:3:\"etd\";s:5:\"5 day\";}i:7;a:6:{s:7:\"courier\";s:7:\"sicepat\";s:12:\"courier_name\";s:15:\"SiCepat Express\";s:7:\"service\";s:5:\"GOKIL\";s:12:\"service_name\";s:5:\"Kargo\";s:4:\"cost\";i:30000;s:3:\"etd\";s:7:\"1-4 day\";}}',1795280236),('matcha-and-me-cache-rajaongkir:rates:70284:70198:500:jnt','a:1:{i:0;a:6:{s:7:\"courier\";s:3:\"jnt\";s:12:\"courier_name\";s:11:\"J&T Express\";s:7:\"service\";s:2:\"EZ\";s:12:\"service_name\";s:7:\"Reguler\";s:4:\"cost\";i:5000;s:3:\"etd\";s:0:\"\";}}',1795280318),('matcha-and-me-cache-rajaongkir:rates:70284:70200:500:jne:jnt:sicepat','a:8:{i:0;a:6:{s:7:\"courier\";s:3:\"jnt\";s:12:\"courier_name\";s:11:\"J&T Express\";s:7:\"service\";s:2:\"EZ\";s:12:\"service_name\";s:7:\"Reguler\";s:4:\"cost\";i:5000;s:3:\"etd\";s:0:\"\";}i:1;a:6:{s:7:\"courier\";s:3:\"jne\";s:12:\"courier_name\";s:28:\"Jalur Nugraha Ekakurir (JNE)\";s:7:\"service\";s:3:\"CTC\";s:12:\"service_name\";s:16:\"JNE City Courier\";s:4:\"cost\";i:9000;s:3:\"etd\";s:5:\"3 day\";}i:2;a:6:{s:7:\"courier\";s:3:\"jne\";s:12:\"courier_name\";s:28:\"Jalur Nugraha Ekakurir (JNE)\";s:7:\"service\";s:3:\"JTR\";s:12:\"service_name\";s:12:\"JNE Trucking\";s:4:\"cost\";i:50000;s:3:\"etd\";s:5:\"5 day\";}i:3;a:6:{s:7:\"courier\";s:3:\"jne\";s:12:\"courier_name\";s:28:\"Jalur Nugraha Ekakurir (JNE)\";s:7:\"service\";s:6:\"CTCSPS\";s:12:\"service_name\";s:16:\"JNE City Courier\";s:4:\"cost\";i:25000;s:3:\"etd\";s:5:\"0 day\";}i:4;a:6:{s:7:\"courier\";s:3:\"jne\";s:12:\"courier_name\";s:28:\"Jalur Nugraha Ekakurir (JNE)\";s:7:\"service\";s:7:\"JTR<130\";s:12:\"service_name\";s:12:\"JNE Trucking\";s:4:\"cost\";i:400000;s:3:\"etd\";s:5:\"5 day\";}i:5;a:6:{s:7:\"courier\";s:3:\"jne\";s:12:\"courier_name\";s:28:\"Jalur Nugraha Ekakurir (JNE)\";s:7:\"service\";s:7:\"JTR>130\";s:12:\"service_name\";s:12:\"JNE Trucking\";s:4:\"cost\";i:600000;s:3:\"etd\";s:5:\"5 day\";}i:6;a:6:{s:7:\"courier\";s:3:\"jne\";s:12:\"courier_name\";s:28:\"Jalur Nugraha Ekakurir (JNE)\";s:7:\"service\";s:7:\"JTR>200\";s:12:\"service_name\";s:12:\"JNE Trucking\";s:4:\"cost\";i:800000;s:3:\"etd\";s:5:\"5 day\";}i:7;a:6:{s:7:\"courier\";s:7:\"sicepat\";s:12:\"courier_name\";s:15:\"SiCepat Express\";s:7:\"service\";s:5:\"GOKIL\";s:12:\"service_name\";s:5:\"Kargo\";s:4:\"cost\";i:30000;s:3:\"etd\";s:7:\"1-4 day\";}}',1795405126),('matcha-and-me-cache-rajaongkir:rates:70284:70200:500:jnt','a:1:{i:0;a:6:{s:7:\"courier\";s:3:\"jnt\";s:12:\"courier_name\";s:11:\"J&T Express\";s:7:\"service\";s:2:\"EZ\";s:12:\"service_name\";s:7:\"Reguler\";s:4:\"cost\";i:5000;s:3:\"etd\";s:0:\"\";}}',1795405154);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `expenses`
--

DROP TABLE IF EXISTS `expenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `expenses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` bigint NOT NULL,
  `expense_date` date NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `user_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `expenses_user_id_foreign` (`user_id`),
  KEY `expenses_expense_date_index` (`expense_date`),
  KEY `expenses_category_index` (`category`),
  CONSTRAINT `expenses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `expenses`
--

LOCK TABLES `expenses` WRITE;
/*!40000 ALTER TABLE `expenses` DISABLE KEYS */;
/*!40000 ALTER TABLE `expenses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `low_stock_alerts`
--

DROP TABLE IF EXISTS `low_stock_alerts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `low_stock_alerts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `min_threshold` int NOT NULL DEFAULT '5',
  `is_notified` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `low_stock_alerts_product_id_unique` (`product_id`),
  CONSTRAINT `low_stock_alerts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `low_stock_alerts`
--

LOCK TABLES `low_stock_alerts` WRITE;
/*!40000 ALTER TABLE `low_stock_alerts` DISABLE KEYS */;
INSERT INTO `low_stock_alerts` VALUES (1,1,10,0,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(2,2,10,0,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(3,3,10,0,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(4,4,10,0,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(5,5,10,0,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(6,6,10,0,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(7,7,10,0,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(8,8,10,0,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(9,9,10,0,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(10,10,10,0,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(11,11,10,0,'2026-11-30 00:41:46','2026-11-30 00:41:46'),(12,12,10,0,'2026-11-30 00:41:46','2026-11-30 00:41:46'),(13,13,10,0,'2026-11-30 00:41:46','2026-11-30 00:41:46'),(14,14,10,0,'2026-11-30 00:41:46','2026-11-30 00:41:46');
/*!40000 ALTER TABLE `low_stock_alerts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_12_000001_add_role_to_users_table',1),(5,'2026_11_12_000002_create_products_table',1),(6,'2026_11_12_000003_create_product_variants_table',1),(7,'2026_11_12_000004_create_low_stock_alerts_table',1),(8,'2026_11_12_000005_create_orders_table',1),(9,'2026_11_12_000006_create_order_items_table',1),(10,'2026_11_14_034129_add_refactor_columns_to_orders_table',2),(11,'2026_11_14_034416_create_payments_table',2),(12,'2026_11_14_035703_add_sweetness_and_note_to_order_items_table',2),(13,'2026_11_14_040000_add_payment_status_to_payments_table',2),(14,'2026_11_14_050000_add_payment_method_to_orders_table',3),(15,'2026_11_14_000001_add_tag_and_tone_to_products_table',4),(16,'2026_11_21_000001_add_stock_and_checkout_columns_to_orders_table',4),(17,'2026_11_21_153351_add_weight_grams_to_products_table',5),(18,'2026_11_21_153713_add_shipping_fields_to_orders_table',5),(19,'2026_11_22_100000_create_expenses_table',6),(20,'2026_11_29_000001_refactor_shipping_to_distance_based',7),(21,'2026_11_29_000001_add_cost_price_to_order_items_table',8);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `product_variant_id` bigint unsigned DEFAULT NULL,
  `quantity` int NOT NULL,
  `sweetness` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `cost_price` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  KEY `order_items_product_variant_id_foreign` (`product_variant_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `order_items_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,1,1,2,'50%','Less ice',10000.00,0,'2026-11-30 00:41:46','2026-11-30 00:41:46'),(2,2,2,4,2,'50%','Less ice',15000.00,0,'2026-11-30 00:41:46','2026-11-30 00:41:46'),(3,3,3,7,2,'50%','Less ice',18000.00,0,'2026-11-30 00:41:46','2026-11-30 00:41:46'),(4,4,4,10,2,'50%','Less ice',17000.00,0,'2026-11-30 00:41:46','2026-11-30 00:41:46'),(5,5,5,13,2,'50%','Less ice',18000.00,0,'2026-11-30 00:41:46','2026-11-30 00:41:46');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `checkout_token` varchar(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `subtotal` bigint NOT NULL DEFAULT '0',
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_fee` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(10,2) NOT NULL,
  `order_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PROCESSING',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `discount_amount` bigint NOT NULL DEFAULT '0',
  `delivery_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'antar / ambil',
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'UNPAID',
  `paid_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `stock_deducted_at` timestamp NULL DEFAULT NULL,
  `stock_restored_at` timestamp NULL DEFAULT NULL,
  `tracking_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_lat` decimal(10,7) DEFAULT NULL,
  `customer_lng` decimal(10,7) DEFAULT NULL,
  `customer_address_detail` text COLLATE utf8mb4_unicode_ci,
  `distance_km` decimal(6,2) DEFAULT NULL,
  `estimated_minutes` smallint unsigned DEFAULT NULL,
  `delivery_status` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_status_updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  UNIQUE KEY `orders_checkout_token_unique` (`checkout_token`),
  KEY `orders_user_id_foreign` (`user_id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'MATCHA-20261130-P93Y0',NULL,2,20000,'Achmad Fauzan','081234567890','Jl. Melati No. 1, Malang, Jawa Timur',10000.00,30000.00,'PROCESSING','2026-11-30 00:41:46','2026-11-30 00:41:46',0,'antar','CASH','UNPAID',NULL,NULL,NULL,NULL,'Catatan pesanan ke-1',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(2,'MATCHA-20261130-QMINW',NULL,3,30000,'Vanka Rahma','081234567891','Ambil di tempat (Dine-in)',0.00,30000.00,'CANCELLED','2026-11-30 00:41:46','2026-11-30 00:57:00',0,'ambil','QRIS','EXPIRED',NULL,'2026-11-30 00:56:46',NULL,'2026-11-30 00:57:00','Catatan pesanan ke-2',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(3,'MATCHA-20261130-7M7UN',NULL,4,36000,'Muhammad Arfian','081234567892','Jl. Melati No. 3, Malang, Jawa Timur',10000.00,46000.00,'CANCELLED','2026-11-30 00:41:46','2026-11-30 00:57:00',0,'antar','BANK_TRANSFER','EXPIRED',NULL,'2026-11-30 00:56:46',NULL,'2026-11-30 00:57:00','Catatan pesanan ke-3',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(4,'MATCHA-20261130-IHLZQ',NULL,5,34000,'Siti Aminah','081234567893','Ambil di tempat (Dine-in)',0.00,34000.00,'PROCESSING','2026-11-30 00:41:46','2026-11-30 00:41:46',0,'ambil','CASH','PAID','2026-11-30 00:41:46',NULL,NULL,NULL,'Catatan pesanan ke-4',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(5,'MATCHA-20261130-CM5D4',NULL,2,36000,'Achmad Fauzan','081234567894','Jl. Melati No. 5, Malang, Jawa Timur',10000.00,46000.00,'COMPLETED','2026-11-30 00:41:46','2026-11-30 00:41:46',0,'antar','QRIS','PAID','2026-11-30 00:41:46',NULL,'2026-11-30 00:41:46',NULL,'Catatan pesanan ke-5',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `provider` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'midtrans',
  `midtrans_order_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `fraud_status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gross_amount` bigint NOT NULL,
  `snap_token` text COLLATE utf8mb4_unicode_ci,
  `redirect_url` text COLLATE utf8mb4_unicode_ci,
  `raw_response` json DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_order_id_unique` (`order_id`),
  UNIQUE KEY `payments_midtrans_order_id_unique` (`midtrans_order_id`),
  UNIQUE KEY `payments_transaction_id_unique` (`transaction_id`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,2,'midtrans','MID-UXBJYACX',NULL,'expire','EXPIRED',NULL,'qris',30000,'dummy_snap_token_bgcBNuoN3N','https://app.sandbox.midtrans.com/snap/v2/vtweb/dummy','\"{\\\"status_message\\\":\\\"Simulated midtrans response\\\",\\\"status\\\":\\\"UNPAID\\\"}\"',NULL,'2026-11-30 00:56:46','2026-11-30 00:41:46','2026-11-30 00:57:00'),(2,3,'midtrans','MID-ZICD0BQU',NULL,'expire','EXPIRED',NULL,'bank_transfer',46000,'dummy_snap_token_ilYXhknZLP','https://app.sandbox.midtrans.com/snap/v2/vtweb/dummy','\"{\\\"status_message\\\":\\\"Simulated midtrans response\\\",\\\"status\\\":\\\"UNPAID\\\"}\"',NULL,'2026-11-30 00:56:46','2026-11-30 00:41:46','2026-11-30 00:57:00'),(3,5,'midtrans','MID-DWTF1KAL','TRX-625362','settlement','PAID','accept','qris',46000,'dummy_snap_token_noO1HqvrHS','https://app.sandbox.midtrans.com/snap/v2/vtweb/dummy','\"{\\\"status_message\\\":\\\"Simulated midtrans response\\\",\\\"status\\\":\\\"PAID\\\"}\"','2026-11-30 00:41:46',NULL,'2026-11-30 00:41:46','2026-11-30 00:41:46');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_variants`
--

DROP TABLE IF EXISTS `product_variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_variants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `variant_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `additional_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `stock` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_variants_product_id_foreign` (`product_id`),
  CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_variants`
--

LOCK TABLES `product_variants` WRITE;
/*!40000 ALTER TABLE `product_variants` DISABLE KEYS */;
INSERT INTO `product_variants` VALUES (1,1,'Size S',0.00,50,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(2,1,'Size M',3000.00,40,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(3,1,'Size L',6000.00,30,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(4,2,'Size S',0.00,50,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(5,2,'Size M',3000.00,40,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(6,2,'Size L',6000.00,30,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(7,3,'Size S',0.00,50,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(8,3,'Size M',3000.00,40,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(9,3,'Size L',6000.00,30,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(10,4,'Size S',0.00,50,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(11,4,'Size M',3000.00,40,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(12,4,'Size L',6000.00,30,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(13,5,'Size S',0.00,50,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(14,5,'Size M',3000.00,40,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(15,5,'Size L',6000.00,30,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(16,6,'Size S',0.00,50,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(17,6,'Size M',3000.00,40,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(18,6,'Size L',6000.00,30,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(19,7,'Size S',0.00,50,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(20,7,'Size M',3000.00,40,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(21,7,'Size L',6000.00,30,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(22,8,'Size S',0.00,50,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(23,8,'Size M',3000.00,40,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(24,8,'Size L',6000.00,30,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(25,9,'Size S',0.00,50,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(26,9,'Size M',3000.00,40,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(27,9,'Size L',6000.00,30,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(28,10,'Size S',0.00,50,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(29,10,'Size M',3000.00,40,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(30,10,'Size L',6000.00,30,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(31,11,'Size S',0.00,50,'2026-11-30 00:41:46','2026-11-30 00:41:46'),(32,11,'Size M',3000.00,40,'2026-11-30 00:41:46','2026-11-30 00:41:46'),(33,11,'Size L',6000.00,30,'2026-11-30 00:41:46','2026-11-30 00:41:46'),(34,12,'Size S',0.00,50,'2026-11-30 00:41:46','2026-11-30 00:41:46'),(35,12,'Size M',3000.00,40,'2026-11-30 00:41:46','2026-11-30 00:41:46'),(36,12,'Size L',6000.00,30,'2026-11-30 00:41:46','2026-11-30 00:41:46'),(37,13,'Size S',0.00,50,'2026-11-30 00:41:46','2026-11-30 00:41:46'),(38,13,'Size M',3000.00,40,'2026-11-30 00:41:46','2026-11-30 00:41:46'),(39,13,'Size L',6000.00,30,'2026-11-30 00:41:46','2026-11-30 00:41:46'),(40,14,'Size S',0.00,50,'2026-11-30 00:41:46','2026-11-30 00:41:46'),(41,14,'Size M',3000.00,40,'2026-11-30 00:41:46','2026-11-30 00:41:46'),(42,14,'Size L',6000.00,30,'2026-11-30 00:41:46','2026-11-30 00:41:46');
/*!40000 ALTER TABLE `product_variants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `tag` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `base_price` decimal(10,2) NOT NULL,
  `cost_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `weight_grams` int NOT NULL DEFAULT '500',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Original Usucha','Americano-nya matcha. Pahit alami karena hanya pure matcha dan air. Tanpa gula dan susu.','Original','latte',10000.00,0.00,NULL,1,'2026-11-30 00:41:45','2026-11-30 00:41:45',500),(2,'Signature Authentic Matcha Latte','Pure matcha di-cold whisk pakai susu dan gula (optional). Creamy, manis, umami dengan hint pahit.','Signature','latte',15000.00,0.00,NULL,1,'2026-11-30 00:41:45','2026-11-30 00:41:45',500),(3,'Signature Cheezy Matcha Latte','Matcha latte dengan signature cheezy cream.','Signature','milk',18000.00,0.00,NULL,1,'2026-11-30 00:41:45','2026-11-30 00:41:45',500),(4,'Coffe Dirty Matcha','Matcha latte ditabrak dengan coffee-shot blend Arabica dan Robusta khas Mandailing.','Coffee & Matcha','choco',17000.00,0.00,NULL,1,'2026-11-30 00:41:45','2026-11-30 00:41:45',500),(5,'Creamy Pink Matcha','Matcha latte dengan pink cream bunga Sakura yang floral aromatic.','Creamy','berry',18000.00,0.00,NULL,1,'2026-11-30 00:41:45','2026-11-30 00:41:45',500),(6,'Creamy Ubee Matcha','Matcha latte dengan manis dan creamy-nya ubee.','Creamy','latte',18000.00,0.00,NULL,1,'2026-11-30 00:41:45','2026-11-30 00:41:45',500),(7,'Creamy Choco Matcha','Matcha latte dengan rich chocolate.','Creamy','choco',18000.00,0.00,NULL,1,'2026-11-30 00:41:45','2026-11-30 00:41:45',500),(8,'Refreshing Ichigo Matcha','Matcha latte dengan selai buah strawberry asli yang asem, manis dan segar.','Refreshing','berry',18000.00,0.00,NULL,1,'2026-11-30 00:41:45','2026-11-30 00:41:45',500),(9,'Refreshing Pistacio Matcha','Perpaduan creamy pistachio dan matcha autentik, menghadirkan rasa yang lembut, nutty, dan berkelas.','Refreshing','milk',18000.00,0.00,NULL,1,'2026-11-30 00:41:45','2026-11-30 00:41:45',500),(10,'Non Matcha Strawberry Milk','Strawberry Milk dibuat dari selai stroberi pilihan yang menghasilkan rasa creamy dan menyegarkan.','Non Matcha','berry',15000.00,0.00,NULL,1,'2026-11-30 00:41:45','2026-11-30 00:41:45',500),(11,'Non Matcha Ubee Milk','Ube Milk dengan cita rasa ubi ungu yang khas, creamy, manis, dan lembut di setiap tegukan.','Non Matcha','berry',13000.00,0.00,NULL,1,'2026-11-30 00:41:46','2026-11-30 00:41:46',500),(12,'Non Matcha Coklat Milk','Perpaduan cokelat dan susu yang creamy, dengan sensasi cokelat yang hangat dan akrab.','Non Matcha','choco',13000.00,0.00,NULL,1,'2026-11-30 00:41:46','2026-11-30 00:41:46',500),(13,'Non Matcha Kopi Gula Aren','Coffee dengan sentuhan gula aren. Manisnya lembut, pahitnya seimbang, dengan aroma caramel yang bikin nagih.','Non Matcha','choco',10000.00,0.00,NULL,1,'2026-11-30 00:41:46','2026-11-30 00:41:46',500),(14,'Special Series Brown Sugar Matcha','Perpaduan gula aren dan matcha autentik, menghadirkan rasa yang lembut dan berkelas.','Special Series','choco',17000.00,0.00,NULL,1,'2026-11-30 00:41:46','2026-11-30 00:41:46',500);
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('jTAErEgZztUy2oE9MdNG508EThzOKIP1cY37nXIP',NULL,'172.20.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZ0pXaGU2Sk1FYWVLM2FpeFJScnBpRkxQeW5lZDhrRFdacHlYU0NSYyI7czo0OiJjYXJ0IjthOjE6e3M6MzI6IjMxY2NmZDFhZGZkZDMzMjFhNjY4NjQzMWU0MDFjOTM0IjthOjEwOntzOjEwOiJwcm9kdWN0X2lkIjtpOjE7czoxMDoidmFyaWFudF9pZCI7aToxO3M6NDoibmFtZSI7czoyMToiTWF0Y2hhIExhdHRlIE9yaWdpbmFsIjtzOjEyOiJ2YXJpYW50X25hbWUiO3M6MjY6IkN1cCBSZWd1bGVyIChOb3JtYWwgU3VnYXIpIjtzOjQ6InRvbmUiO3M6NToibGF0dGUiO3M6NToiaW1hZ2UiO047czo1OiJzd2VldCI7czozOiI1MCUiO3M6NDoibm90ZSI7czowOiIiO3M6MTA6InVuaXRfcHJpY2UiO2k6MjUwMDA7czozOiJxdHkiO2k6MTt9fXM6MTI6Imd1ZXN0X29yZGVycyI7YTowOnt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMCI7czo1OiJyb3V0ZSI7czo3OiJsYW5kaW5nIjt9fQ==',1795999201),('YDiMZDBzVIgQ4ewxCa83JZJiPRPDp7tPP0SlJZIG',1,'172.20.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiM3BHQ3gxUGQ2QzdVTUFMMUF6WTVQRWxFQXp1azJ0bjFjek52UUhWViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9wcm9kdWsvNC9lZGl0IjtzOjU6InJvdXRlIjtzOjE5OiJhZG1pbi5wcm9kdWN0cy5lZGl0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiMTdlMTY5MDA3ZDM5ZTdhYzc3ZWI4YTE1NzkwM2Y1OGVhZWY3YzkyNTM3YzJlY2VhZjlhMDVmZGZlZDA4NDM1YSI7fQ==',1795999335);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'CUSTOMER',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin Matcha','admin@matcha.com','ADMIN',NULL,'$2y$12$pyfD3kRQ2H.PNFg1VR36ouLwhmLGHRJrV6TH2x.tga/I6mc3nPhZ.',NULL,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(2,'Achmad Fauzan','fauzan@gmail.com','CUSTOMER',NULL,'$2y$12$J9Gqhtw9.Ngi83kgN2HQbeqp103rrtvvXSlgRL5riaA/0e2zxVO1C',NULL,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(3,'Vanka Rahma','vanka@gmail.com','CUSTOMER',NULL,'$2y$12$1TEY9M.bqiQN/oIbvxHhGOaIHpHoIb4WwJnZ3Yu9eqj2gs4C.v.8m',NULL,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(4,'Muhammad Arfian','arfian@gmail.com','CUSTOMER',NULL,'$2y$12$P/GuaF/wxKjNUIIxD5qC9O.BikrN2N4p0bTVCQ0cOMh70hXVjerU6',NULL,'2026-11-30 00:41:45','2026-11-30 00:41:45'),(5,'Siti Aminah','siti@gmail.com','CUSTOMER',NULL,'$2y$12$gMuNep1AFpE0JY65NHP7LOELC1lAwxLSmcYv8shfuL9RtTiTzG0xS',NULL,'2026-11-30 00:41:45','2026-11-30 00:41:45');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-30  0:58:50
