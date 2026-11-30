-- Vanspor Store demo veritabanı (MySQL/MariaDB). 58 ürün, 16 kategori, 6 koleksiyon, 3 banner, 6 örnek sipariş.
-- Yönetici hesabı içermez: kurulum sihirbazı (install.php) yönetici hesabını oluşturur.
/*M!999999\- enable the sandbox mode */ 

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
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `must_change_password` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

/*M!999999\- enable the sandbox mode */ 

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
DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `banners` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `eyebrow` varchar(120) DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `subtitle` varchar(400) DEFAULT NULL,
  `button_text` varchar(60) DEFAULT NULL,
  `button_url` varchar(300) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `theme` varchar(20) NOT NULL DEFAULT 'dark',
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
INSERT INTO `banners` VALUES
(1,'YENİ SEZON · DEMO KOLEKSİYON','BU ŞEHRİN HİKÂYESİ, BİR TAKIMIN ÖTESİNDE.','Van Gölü\'nden tribünlere uzanan özgün tasarımlar. Taraftarın tutkusu, şehrin ruhu.','Koleksiyonu Keşfet','/magaza','images/banners/lake.svg','dark',0,1,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(2,'TRİBÜN KÜLTÜRÜ','OMUZ OMUZA, SES SESE.','Meşalelerin rengini taşıyan hoodie, atkı ve eşofmanlar.','Tribün Serisi','/koleksiyon/tribun-kulturu','images/banners/tribune.svg','dark',1,1,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(3,'TARİHİ VAN','SURLARDAN SOKAĞA.','Kale, ada ve şehir silüetinden doğan streetwear.','Tarihi Van Serisi','/koleksiyon/tarihi-van','images/banners/castle.svg','dark',2,1,'2026-11-30 01:47:12','2026-11-30 01:47:12');
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `slug` varchar(140) NOT NULL,
  `description` varchar(500) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(1,'Tişört','tisort','Günlük kullanım için yumuşak penye, Van temalı özgün baskılar.','images/categories/tisort.svg',0,1,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(2,'Oversize Tişört','oversize-tisort','Düşük omuz, bol kalıp streetwear kesimler.','images/categories/oversize-tisort.svg',1,1,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(3,'Hoodie','hoodie','Kapüşonlu, şardonlu, tribün soğuğuna hazır.','images/categories/hoodie.svg',2,1,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(4,'Sweatshirt','sweatshirt','Bisiklet yaka, ribanalı klasik sweatshirt.','images/categories/sweatshirt.svg',3,1,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(5,'Atkı','atki','Tribünün vazgeçilmezi örme atkılar.','images/categories/atki.svg',4,1,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(6,'Şapka','sapka','Nakışlı, ayarlanabilir kep ve şapkalar.','images/categories/sapka.svg',5,1,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(7,'Eşofman','esofman','Fermuarlı üst ve şeritli alttan oluşan takımlar.','images/categories/esofman.svg',6,1,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(8,'Bez Çanta','bez-canta','Kalın kanvas, her güne bir Van hikâyesi.','images/categories/bez-canta.svg',7,1,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(9,'Kupa','kupa','Sabah çayından maç gecesine seramik kupalar.','images/categories/kupa.svg',8,1,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(10,'Anahtarlık','anahtarlik','Akrilik, hafif ve dayanıklı anahtarlıklar.','images/categories/anahtarlik.svg',9,1,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(11,'Telefon Kılıfı','telefon-kilifi','Darbe emici kenarlı, mat baskılı kılıflar.','images/categories/telefon-kilifi.svg',10,1,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(12,'Sticker','sticker','Suya dayanıklı vinil sticker ve setler.','images/categories/sticker.svg',11,1,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(13,'Poster','poster','Mat kuşe, duvarına şehir ruhu.','images/categories/poster.svg',12,1,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(14,'Rozet','rozet','Çantana, ceketine, atkına iğneli rozetler.','images/categories/rozet.svg',13,1,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(15,'Özel Koleksiyon','ozel-koleksiyon','Sınırlı sayıda üretilecek özel tasarımlar.','images/categories/ozel-koleksiyon.svg',14,1,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(16,'Memleket Kutusu','memleket-kutusu','Gurbetteki Vanlılara özenle hazırlanmış hediye kutuları.','images/categories/memleket-kutusu.svg',15,1,'2026-11-30 01:47:12','2026-11-30 01:47:12');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `collection_product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `collection_product` (
  `collection_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`collection_id`,`product_id`),
  KEY `collection_product_product_id_foreign` (`product_id`),
  CONSTRAINT `collection_product_collection_id_foreign` FOREIGN KEY (`collection_id`) REFERENCES `collections` (`id`) ON DELETE CASCADE,
  CONSTRAINT `collection_product_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `collection_product` WRITE;
/*!40000 ALTER TABLE `collection_product` DISABLE KEYS */;
INSERT INTO `collection_product` VALUES
(1,2),
(1,6),
(1,12),
(1,14),
(1,20),
(1,25),
(1,32),
(1,35),
(1,48),
(1,56),
(2,1),
(2,6),
(2,8),
(2,11),
(2,17),
(2,19),
(2,29),
(2,37),
(2,43),
(2,48),
(2,50),
(3,4),
(3,10),
(3,13),
(3,15),
(3,23),
(3,26),
(3,30),
(3,33),
(3,44),
(3,47),
(3,49),
(3,51),
(3,55),
(4,3),
(4,16),
(4,28),
(4,34),
(4,38),
(4,40),
(4,46),
(4,53),
(5,5),
(5,9),
(5,12),
(5,18),
(5,21),
(5,24),
(5,27),
(5,31),
(5,39),
(5,42),
(5,52),
(5,54),
(5,55),
(5,56),
(6,7),
(6,22),
(6,36),
(6,41),
(6,45),
(6,57),
(6,58);
/*!40000 ALTER TABLE `collection_product` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `collections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `collections` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `slug` varchar(140) NOT NULL,
  `tagline` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `theme` varchar(20) NOT NULL DEFAULT 'bordo',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `collections_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `collections` WRITE;
/*!40000 ALTER TABLE `collections` DISABLE KEYS */;
INSERT INTO `collections` VALUES
(1,'Göl Serisi','gol-serisi','Dalgaların ritmi, gün batımının rengi.','Van Gölü\'nün sonsuz maviliğini ve kıyıya vuran dalgalarını minimal grafiklerle taşıyan seri.','images/collections/gol-serisi.svg','bordo',1,1,0,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(2,'Tarihi Van','tarihi-van','Surlardan bugüne uzanan hikâye.','Van Kalesi, Akdamar ve şehrin binlerce yıllık silüetinden ilham alan tasarımlar.','images/collections/tarihi-van.svg','dark',1,1,1,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(3,'Tribün Kültürü','tribun-kulturu','Omuz omuza, ses sese.','Meşaleler, atkılar ve tribün sıralarının enerjisini sokağa taşıyan streetwear seçkisi.','images/collections/tribun-kulturu.svg','red',1,1,2,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(4,'Van Kedisi','van-kedisi','İki göz, tek sevda.','Şehrin en sevimli simgesi Van kedisinin mavi ve kehribar gözlerinden doğan neşeli seri.','images/collections/van-kedisi.svg','light',1,1,3,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(5,'65 Özel Tasarım Serisi','65-serisi','Plakadan doğan imza.','Vanspor Store tasarım ekibinin imzasını taşıyan, numaralı ve sınırlı üretim planlanan özel tasarım koleksiyonu.','images/collections/65-serisi.svg','dark',1,1,4,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(6,'Memleket','memleket','Gurbette bir parça Van.','Van kahvaltısı, çay bardağı ve memleket özlemi üzerine sıcak tasarımlar.','images/collections/memleket.svg','light',0,1,5,'2026-11-30 01:47:12','2026-11-30 01:47:12');
/*!40000 ALTER TABLE `collections` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2026_11_29_000001_create_store_tables',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `newsletter_subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `newsletter_subscribers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(160) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `newsletter_subscribers_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `newsletter_subscribers` WRITE;
/*!40000 ALTER TABLE `newsletter_subscribers` DISABLE KEYS */;
/*!40000 ALTER TABLE `newsletter_subscribers` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned DEFAULT NULL,
  `product_name` varchar(160) NOT NULL,
  `product_code` varchar(40) NOT NULL,
  `color` varchar(60) DEFAULT NULL,
  `size` varchar(20) DEFAULT NULL,
  `quantity` int(10) unsigned NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `line_total` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES
(1,1,4,'Tribün Ateşi Tişört','VS-TS-004','Siyah','S',1,549.00,549.00,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(2,1,54,'65 İmza Varsity Hoodie','VS-OK-001','Siyah','S',1,1699.00,1699.00,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(3,2,13,'Çapraz Atkı Oversize Tişört','VS-OS-005','Bordo','M',2,749.00,1498.00,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(4,2,35,'Göl Silüeti Bez Çanta','VS-BC-003','Siyah','Standart',2,279.00,558.00,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(5,3,20,'Akdamar Sweatshirt','VS-SW-002','Krem','S',1,999.00,999.00,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(6,3,2,'Göl Dalgası Tişört','VS-TS-002','Beyaz','S',1,549.00,549.00,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(7,4,38,'Van Kedisi Kupa','VS-KP-003','Beyaz','330 ml',2,269.00,538.00,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(8,4,47,'Retro Tribün Sticker','VS-ST-003','Siyah','5\'li Set',2,59.00,118.00,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(9,5,9,'Şehrin Ruhu Oversize Tişört','VS-OS-001','Siyah','M',1,749.00,749.00,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(10,5,50,'Van Silüet Poster','VS-PS-003','Bordo','50x70 cm',1,299.00,299.00,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(11,6,55,'Tribün Arşivi Oversize Tişört','VS-OK-002','Krem','M',2,899.00,1798.00,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(12,6,34,'Van Kedisi Bez Çanta','VS-BC-002','Ekru','Standart',2,299.00,598.00,'2026-11-30 01:47:12','2026-11-30 01:47:12');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(30) NOT NULL,
  `customer_name` varchar(120) NOT NULL,
  `customer_email` varchar(160) NOT NULL,
  `customer_phone` varchar(30) NOT NULL,
  `city` varchar(80) NOT NULL,
  `district` varchar(80) DEFAULT NULL,
  `address` varchar(500) NOT NULL,
  `note` varchar(500) DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `shipping` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'beklemede',
  `is_demo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES
(1,'VS-DEMO-ORNEK-001','Ayşe Yılmaz (örnek)','ornek1@example.com','05000000000','Van','İpekyolu','Örnek Mah. Demo Sok. No:1','Örnek veri: gerçek sipariş değildir.',2248.00,0.00,2248.00,'teslim_edildi',1,'2026-11-24 01:47:12','2026-11-30 01:47:12'),
(2,'VS-DEMO-ORNEK-002','Mehmet Demir (örnek)','ornek2@example.com','05000000001','İstanbul','Kadıköy','Örnek Mah. Demo Sok. No:2','Örnek veri: gerçek sipariş değildir.',2056.00,0.00,2056.00,'kargoda',1,'2026-11-24 22:47:12','2026-11-30 01:47:12'),
(3,'VS-DEMO-ORNEK-003','Zeynep Kaya (örnek)','ornek3@example.com','05000000002','Ankara','Çankaya','Örnek Mah. Demo Sok. No:3','Örnek veri: gerçek sipariş değildir.',1548.00,0.00,1548.00,'hazirlaniyor',1,'2026-11-25 19:47:12','2026-11-30 01:47:12'),
(4,'VS-DEMO-ORNEK-004','Ali Şahin (örnek)','ornek4@example.com','05000000003','Van','Tuşba','Örnek Mah. Demo Sok. No:4','Örnek veri: gerçek sipariş değildir.',656.00,79.90,735.90,'beklemede',1,'2026-11-26 16:47:12','2026-11-30 01:47:12'),
(5,'VS-DEMO-ORNEK-005','Elif Arslan (örnek)','ornek5@example.com','05000000004','İzmir','Bornova','Örnek Mah. Demo Sok. No:5','Örnek veri: gerçek sipariş değildir.',1048.00,0.00,1048.00,'teslim_edildi',1,'2026-11-27 13:47:12','2026-11-30 01:47:12'),
(6,'VS-DEMO-ORNEK-006','Burak Çelik (örnek)','ornek6@example.com','05000000005','Van','Edremit','Örnek Mah. Demo Sok. No:6','Örnek veri: gerçek sipariş değildir.',2396.00,0.00,2396.00,'iptal',1,'2026-11-28 10:47:12','2026-11-30 01:47:12');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `code` varchar(40) NOT NULL,
  `name` varchar(160) NOT NULL,
  `slug` varchar(180) NOT NULL,
  `short_description` varchar(300) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `colors` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`colors`)),
  `sizes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`sizes`)),
  `size_info` varchar(300) DEFAULT NULL,
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  `main_image` varchar(255) DEFAULT NULL,
  `design` varchar(40) DEFAULT NULL,
  `stock` int(10) unsigned NOT NULL DEFAULT 0,
  `views` int(10) unsigned NOT NULL DEFAULT 0,
  `sold_count` int(10) unsigned NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_new` tinyint(1) NOT NULL DEFAULT 0,
  `is_bestseller` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(20) NOT NULL DEFAULT 'DEMO',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_code_unique` (`code`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_is_published_category_id_index` (`is_published`,`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES
(1,1,'VS-TS-001','Van Silüet Tişört','van-siluet-tisort','Dağlar, kale ve şehir tek çizgide.','Dağlar, kale ve şehir tek çizgide. Van\'ın dağlarla çevrili silüetini ve kalenin eteğinde uzanan şehir çizgisini sade bir grafikle yorumladık.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Siyah, Beyaz, Bordo.','[\"%100 penye pamuk, 180 g\\/m\\u00b2\",\"Bisiklet yaka, ribanal\\u0131\",\"Su bazl\\u0131 serigrafi bask\\u0131 (temsili)\",\"Ters y\\u00fcz, 30\\u00b0C\'de y\\u0131kama\"]',549.00,649.00,'[{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"},{\"name\":\"Bordo\",\"hex\":\"#7A1428\"}]','[\"XS\",\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Regular kalıp. Manken 1,82 m boyunda ve L beden giyiyor (temsili).','{\"Siyah\":{\"front\":\"images\\/products\\/vs-ts-001\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-ts-001\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-ts-001\\/siyah-detail.svg\"},\"Beyaz\":{\"front\":\"images\\/products\\/vs-ts-001\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-ts-001\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-ts-001\\/beyaz-detail.svg\"},\"Bordo\":{\"front\":\"images\\/products\\/vs-ts-001\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-ts-001\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-ts-001\\/bordo-detail.svg\"}}','images/products/vs-ts-001/siyah-front.svg','silhouette',55,2250,125,1,1,0,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(2,1,'VS-TS-002','Göl Dalgası Tişört','gol-dalgasi-tisort','Van Gölü\'nden bir gün batımı.','Van Gölü\'nden bir gün batımı. Van Gölü\'nün dalgaları ve gün batımı, minimal çizgilerle bu üründe buluşuyor.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Beyaz, Siyah, Açık Gri.','[\"%100 penye pamuk, 180 g\\/m\\u00b2\",\"Bisiklet yaka, ribanal\\u0131\",\"Su bazl\\u0131 serigrafi bask\\u0131 (temsili)\",\"Ters y\\u00fcz, 30\\u00b0C\'de y\\u0131kama\"]',549.00,NULL,'[{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"A\\u00e7\\u0131k Gri\",\"hex\":\"#B9B9B9\"}]','[\"XS\",\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Regular kalıp. Manken 1,82 m boyunda ve L beden giyiyor (temsili).','{\"Beyaz\":{\"front\":\"images\\/products\\/vs-ts-002\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-ts-002\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-ts-002\\/beyaz-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-ts-002\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-ts-002\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-ts-002\\/siyah-detail.svg\"},\"A\\u00e7\\u0131k Gri\":{\"front\":\"images\\/products\\/vs-ts-002\\/acik-gri-front.svg\",\"back\":\"images\\/products\\/vs-ts-002\\/acik-gri-back.svg\",\"detail\":\"images\\/products\\/vs-ts-002\\/acik-gri-detail.svg\"}}','images/products/vs-ts-002/beyaz-front.svg','lake',88,808,199,1,0,0,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(3,1,'VS-TS-003','Van Kedisi Tişört','van-kedisi-tisort','Mavi ve kehribar gözlü sevimli taraftar.','Mavi ve kehribar gözlü sevimli taraftar. İki farklı renkte gözleriyle ünlü Van kedisi bu kez tribünde. Mavi ve kehribar gözler, tek sevda.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Beyaz, Açık Gri, Siyah.','[\"%100 penye pamuk, 180 g\\/m\\u00b2\",\"Bisiklet yaka, ribanal\\u0131\",\"Su bazl\\u0131 serigrafi bask\\u0131 (temsili)\",\"Ters y\\u00fcz, 30\\u00b0C\'de y\\u0131kama\"]',579.00,699.00,'[{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"},{\"name\":\"A\\u00e7\\u0131k Gri\",\"hex\":\"#B9B9B9\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"}]','[\"XS\",\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Regular kalıp. Manken 1,82 m boyunda ve L beden giyiyor (temsili).','{\"Beyaz\":{\"front\":\"images\\/products\\/vs-ts-003\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-ts-003\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-ts-003\\/beyaz-detail.svg\"},\"A\\u00e7\\u0131k Gri\":{\"front\":\"images\\/products\\/vs-ts-003\\/acik-gri-front.svg\",\"back\":\"images\\/products\\/vs-ts-003\\/acik-gri-back.svg\",\"detail\":\"images\\/products\\/vs-ts-003\\/acik-gri-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-ts-003\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-ts-003\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-ts-003\\/siyah-detail.svg\"}}','images/products/vs-ts-003/beyaz-front.svg','cat',106,1325,194,1,1,1,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(4,1,'VS-TS-004','Tribün Ateşi Tişört','tribun-atesi-tisort','Meşaleler yanar, tribün susmaz.','Meşaleler yanar, tribün susmaz. Meşalelerin dumanı ve omuz omuza tribün sıraları; maç günü atmosferini taşıyan grafik.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Siyah, Kırmızı.','[\"%100 penye pamuk, 180 g\\/m\\u00b2\",\"Bisiklet yaka, ribanal\\u0131\",\"Su bazl\\u0131 serigrafi bask\\u0131 (temsili)\",\"Ters y\\u00fcz, 30\\u00b0C\'de y\\u0131kama\"]',549.00,NULL,'[{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"K\\u0131rm\\u0131z\\u0131\",\"hex\":\"#C8102E\"}]','[\"XS\",\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Regular kalıp. Manken 1,82 m boyunda ve L beden giyiyor (temsili).','{\"Siyah\":{\"front\":\"images\\/products\\/vs-ts-004\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-ts-004\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-ts-004\\/siyah-detail.svg\"},\"K\\u0131rm\\u0131z\\u0131\":{\"front\":\"images\\/products\\/vs-ts-004\\/kirmizi-front.svg\",\"back\":\"images\\/products\\/vs-ts-004\\/kirmizi-back.svg\",\"detail\":\"images\\/products\\/vs-ts-004\\/kirmizi-detail.svg\"}}','images/products/vs-ts-004/siyah-front.svg','tribune',30,433,228,1,0,0,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(5,1,'VS-TS-005','65 Plaka Tişört','65-plaka-tisort','Plakandaki gurur göğsünde.','Plakandaki gurur göğsünde. 65 plakasını gururla taşıyanlar için plaka formunda tipografik bir tasarım.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Beyaz, Siyah, Bordo.','[\"%100 penye pamuk, 180 g\\/m\\u00b2\",\"Bisiklet yaka, ribanal\\u0131\",\"Su bazl\\u0131 serigrafi bask\\u0131 (temsili)\",\"Ters y\\u00fcz, 30\\u00b0C\'de y\\u0131kama\"]',499.00,599.00,'[{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"Bordo\",\"hex\":\"#7A1428\"}]','[\"XS\",\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Regular kalıp. Manken 1,82 m boyunda ve L beden giyiyor (temsili).','{\"Beyaz\":{\"front\":\"images\\/products\\/vs-ts-005\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-ts-005\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-ts-005\\/beyaz-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-ts-005\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-ts-005\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-ts-005\\/siyah-detail.svg\"},\"Bordo\":{\"front\":\"images\\/products\\/vs-ts-005\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-ts-005\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-ts-005\\/bordo-detail.svg\"}}','images/products/vs-ts-005/beyaz-front.svg','plate',105,400,6,1,0,0,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(6,1,'VS-TS-006','Akdamar Gün Batımı Tişört','akdamar-gun-batimi-tisort','Ada, güneş ve dalgalar.','Ada, güneş ve dalgalar. Göl ortasındaki Akdamar Adası, gün batımı ve dalgalar; tamamen özgün bir çizim.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Siyah, Krem.','[\"%100 penye pamuk, 180 g\\/m\\u00b2\",\"Bisiklet yaka, ribanal\\u0131\",\"Su bazl\\u0131 serigrafi bask\\u0131 (temsili)\",\"Ters y\\u00fcz, 30\\u00b0C\'de y\\u0131kama\"]',579.00,NULL,'[{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"Krem\",\"hex\":\"#EFE6D8\"}]','[\"XS\",\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Regular kalıp. Manken 1,82 m boyunda ve L beden giyiyor (temsili).','{\"Siyah\":{\"front\":\"images\\/products\\/vs-ts-006\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-ts-006\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-ts-006\\/siyah-detail.svg\"},\"Krem\":{\"front\":\"images\\/products\\/vs-ts-006\\/krem-front.svg\",\"back\":\"images\\/products\\/vs-ts-006\\/krem-back.svg\",\"detail\":\"images\\/products\\/vs-ts-006\\/krem-detail.svg\"}}','images/products/vs-ts-006/siyah-front.svg','island',19,422,43,1,0,1,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(7,1,'VS-TS-007','Kalbim Van\'da Tişört','kalbim-vanda-tisort','Sade, net, içten.','Sade, net, içten. Kalbi Van\'da atanlar için sade ve güçlü bir mesaj.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Beyaz, Açık Gri.','[\"%100 penye pamuk, 180 g\\/m\\u00b2\",\"Bisiklet yaka, ribanal\\u0131\",\"Su bazl\\u0131 serigrafi bask\\u0131 (temsili)\",\"Ters y\\u00fcz, 30\\u00b0C\'de y\\u0131kama\"]',499.00,NULL,'[{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"},{\"name\":\"A\\u00e7\\u0131k Gri\",\"hex\":\"#B9B9B9\"}]','[\"XS\",\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Regular kalıp. Manken 1,82 m boyunda ve L beden giyiyor (temsili).','{\"Beyaz\":{\"front\":\"images\\/products\\/vs-ts-007\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-ts-007\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-ts-007\\/beyaz-detail.svg\"},\"A\\u00e7\\u0131k Gri\":{\"front\":\"images\\/products\\/vs-ts-007\\/acik-gri-front.svg\",\"back\":\"images\\/products\\/vs-ts-007\\/acik-gri-back.svg\",\"detail\":\"images\\/products\\/vs-ts-007\\/acik-gri-detail.svg\"}}','images/products/vs-ts-007/beyaz-front.svg','heart',42,1099,35,1,0,0,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(8,1,'VS-TS-008','Erek Zirvesi Tişört','erek-zirvesi-tisort','Şehrin üzerindeki karlı zirve.','Şehrin üzerindeki karlı zirve. Şehrin üzerinde yükselen Erek Dağı\'nın karlı zirvesinden ilham alan grafik.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Antrasit, Beyaz.','[\"%100 penye pamuk, 180 g\\/m\\u00b2\",\"Bisiklet yaka, ribanal\\u0131\",\"Su bazl\\u0131 serigrafi bask\\u0131 (temsili)\",\"Ters y\\u00fcz, 30\\u00b0C\'de y\\u0131kama\"]',549.00,NULL,'[{\"name\":\"Antrasit\",\"hex\":\"#3A3A3C\"},{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"}]','[\"XS\",\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Regular kalıp. Manken 1,82 m boyunda ve L beden giyiyor (temsili).','{\"Antrasit\":{\"front\":\"images\\/products\\/vs-ts-008\\/antrasit-front.svg\",\"back\":\"images\\/products\\/vs-ts-008\\/antrasit-back.svg\",\"detail\":\"images\\/products\\/vs-ts-008\\/antrasit-detail.svg\"},\"Beyaz\":{\"front\":\"images\\/products\\/vs-ts-008\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-ts-008\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-ts-008\\/beyaz-detail.svg\"}}','images/products/vs-ts-008/antrasit-front.svg','mountain',99,419,10,1,0,1,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(9,2,'VS-OS-001','Şehrin Ruhu Oversize Tişört','sehrin-ruhu-oversize-tisort','Dairesel slogan baskı, ağır gramaj.','Dairesel slogan baskı, ağır gramaj. \"Şehrin Ruhu · Taraftarın Tutkusu\" sözleri dairesel bir rozet kompozisyonunda.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Siyah, Beyaz, Bordo.','[\"%100 pamuk, 220 g\\/m\\u00b2 a\\u011f\\u0131r gramaj\",\"D\\u00fc\\u015f\\u00fck omuz, bol kesim\",\"Kal\\u0131n ribana yaka\",\"\\u00d6n ve s\\u0131rt bask\\u0131\"]',749.00,899.00,'[{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"},{\"name\":\"Bordo\",\"hex\":\"#7A1428\"}]','[\"S\",\"M\",\"L\",\"XL\"]','Oversize kalıp; normal kalıp için bir beden küçük seçin.','{\"Siyah\":{\"front\":\"images\\/products\\/vs-os-001\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-os-001\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-os-001\\/siyah-detail.svg\"},\"Beyaz\":{\"front\":\"images\\/products\\/vs-os-001\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-os-001\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-os-001\\/beyaz-detail.svg\"},\"Bordo\":{\"front\":\"images\\/products\\/vs-os-001\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-os-001\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-os-001\\/bordo-detail.svg\"}}','images/products/vs-os-001/siyah-front.svg','ring',33,2150,224,1,1,1,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(10,2,'VS-OS-002','Retro Tribün Oversize Tişört','retro-tribun-oversize-tisort','70\'ler poster estetiği.','70\'ler poster estetiği. 70\'lerin tribün posterlerinden ilham alan retro güneş ışınları ve kalın tipografi.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Krem, Siyah.','[\"%100 pamuk, 220 g\\/m\\u00b2 a\\u011f\\u0131r gramaj\",\"D\\u00fc\\u015f\\u00fck omuz, bol kesim\",\"Kal\\u0131n ribana yaka\",\"\\u00d6n ve s\\u0131rt bask\\u0131\"]',749.00,NULL,'[{\"name\":\"Krem\",\"hex\":\"#EFE6D8\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"}]','[\"S\",\"M\",\"L\",\"XL\"]','Oversize kalıp; normal kalıp için bir beden küçük seçin.','{\"Krem\":{\"front\":\"images\\/products\\/vs-os-002\\/krem-front.svg\",\"back\":\"images\\/products\\/vs-os-002\\/krem-back.svg\",\"detail\":\"images\\/products\\/vs-os-002\\/krem-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-os-002\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-os-002\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-os-002\\/siyah-detail.svg\"}}','images/products/vs-os-002/krem-front.svg','retro',109,1235,6,1,0,1,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(11,2,'VS-OS-003','Kale Surları Oversize Tişört','kale-surlari-oversize-tisort','Surların gölgesinde streetwear.','Surların gölgesinde streetwear. Binlerce yıllık Van Kalesi surlarından ilham alan özgün çizim; tarihi şehre bir selam.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Antrasit, Beyaz.','[\"%100 pamuk, 220 g\\/m\\u00b2 a\\u011f\\u0131r gramaj\",\"D\\u00fc\\u015f\\u00fck omuz, bol kesim\",\"Kal\\u0131n ribana yaka\",\"\\u00d6n ve s\\u0131rt bask\\u0131\"]',749.00,849.00,'[{\"name\":\"Antrasit\",\"hex\":\"#3A3A3C\"},{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"}]','[\"S\",\"M\",\"L\",\"XL\"]','Oversize kalıp; normal kalıp için bir beden küçük seçin.','{\"Antrasit\":{\"front\":\"images\\/products\\/vs-os-003\\/antrasit-front.svg\",\"back\":\"images\\/products\\/vs-os-003\\/antrasit-back.svg\",\"detail\":\"images\\/products\\/vs-os-003\\/antrasit-detail.svg\"},\"Beyaz\":{\"front\":\"images\\/products\\/vs-os-003\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-os-003\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-os-003\\/beyaz-detail.svg\"}}','images/products/vs-os-003/antrasit-front.svg','castle',98,1361,240,1,0,0,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(12,2,'VS-OS-004','65 Dalga Oversize Tişört','65-dalga-oversize-tisort','Rakamın içinde göl.','Rakamın içinde göl. 65 rakamının içinde Van Gölü\'nün dalgaları; şehir ve göl tek bir formda.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Beyaz, Siyah.','[\"%100 pamuk, 220 g\\/m\\u00b2 a\\u011f\\u0131r gramaj\",\"D\\u00fc\\u015f\\u00fck omuz, bol kesim\",\"Kal\\u0131n ribana yaka\",\"\\u00d6n ve s\\u0131rt bask\\u0131\"]',799.00,NULL,'[{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"}]','[\"S\",\"M\",\"L\",\"XL\"]','Oversize kalıp; normal kalıp için bir beden küçük seçin.','{\"Beyaz\":{\"front\":\"images\\/products\\/vs-os-004\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-os-004\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-os-004\\/beyaz-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-os-004\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-os-004\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-os-004\\/siyah-detail.svg\"}}','images/products/vs-os-004/beyaz-front.svg','wave65',31,1430,19,1,1,0,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(13,2,'VS-OS-005','Çapraz Atkı Oversize Tişört','capraz-atki-oversize-tisort','Tribün atkısından ilham.','Tribün atkısından ilham. Tribün atkılarının çapraz çizgilerinden doğan dinamik grafik.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Bordo, Açık Gri.','[\"%100 pamuk, 220 g\\/m\\u00b2 a\\u011f\\u0131r gramaj\",\"D\\u00fc\\u015f\\u00fck omuz, bol kesim\",\"Kal\\u0131n ribana yaka\",\"\\u00d6n ve s\\u0131rt bask\\u0131\"]',749.00,NULL,'[{\"name\":\"Bordo\",\"hex\":\"#7A1428\"},{\"name\":\"A\\u00e7\\u0131k Gri\",\"hex\":\"#B9B9B9\"}]','[\"S\",\"M\",\"L\",\"XL\"]','Oversize kalıp; normal kalıp için bir beden küçük seçin.','{\"Bordo\":{\"front\":\"images\\/products\\/vs-os-005\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-os-005\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-os-005\\/bordo-detail.svg\"},\"A\\u00e7\\u0131k Gri\":{\"front\":\"images\\/products\\/vs-os-005\\/acik-gri-front.svg\",\"back\":\"images\\/products\\/vs-os-005\\/acik-gri-back.svg\",\"detail\":\"images\\/products\\/vs-os-005\\/acik-gri-detail.svg\"}}','images/products/vs-os-005/bordo-front.svg','stripes',97,1373,23,1,0,0,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(14,3,'VS-HD-001','Van Gölü Hoodie','van-golu-hoodie','Göl esintisine karşı şardonlu konfor.','Göl esintisine karşı şardonlu konfor. Van Gölü\'nün dalgaları ve gün batımı, minimal çizgilerle bu üründe buluşuyor.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Bordo, Siyah, Açık Gri.','[\"%80 pamuk %20 polyester, 3 iplik \\u015fardonlu\",\"\\u00c7ift katl\\u0131 kap\\u00fc\\u015fon, ayarlanabilir ip\",\"Kanguru cep\",\"Ribanal\\u0131 bilek ve etek\"]',1249.00,1499.00,'[{\"name\":\"Bordo\",\"hex\":\"#7A1428\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"A\\u00e7\\u0131k Gri\",\"hex\":\"#B9B9B9\"}]','[\"XS\",\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Rahat kalıp. Göğüs çevresi M beden: 112 cm (temsili).','{\"Bordo\":{\"front\":\"images\\/products\\/vs-hd-001\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-hd-001\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-hd-001\\/bordo-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-hd-001\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-hd-001\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-hd-001\\/siyah-detail.svg\"},\"A\\u00e7\\u0131k Gri\":{\"front\":\"images\\/products\\/vs-hd-001\\/acik-gri-front.svg\",\"back\":\"images\\/products\\/vs-hd-001\\/acik-gri-back.svg\",\"detail\":\"images\\/products\\/vs-hd-001\\/acik-gri-detail.svg\"}}','images/products/vs-hd-001/bordo-front.svg','lake',114,721,84,1,1,0,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(15,3,'VS-HD-002','Tribün Gecesi Hoodie','tribun-gecesi-hoodie','Gece maçlarının resmî olmayan üniforması.','Gece maçlarının resmî olmayan üniforması. Meşalelerin dumanı ve omuz omuza tribün sıraları; maç günü atmosferini taşıyan grafik.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Siyah, Kırmızı.','[\"%80 pamuk %20 polyester, 3 iplik \\u015fardonlu\",\"\\u00c7ift katl\\u0131 kap\\u00fc\\u015fon, ayarlanabilir ip\",\"Kanguru cep\",\"Ribanal\\u0131 bilek ve etek\"]',1249.00,NULL,'[{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"K\\u0131rm\\u0131z\\u0131\",\"hex\":\"#C8102E\"}]','[\"XS\",\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Rahat kalıp. Göğüs çevresi M beden: 112 cm (temsili).','{\"Siyah\":{\"front\":\"images\\/products\\/vs-hd-002\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-hd-002\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-hd-002\\/siyah-detail.svg\"},\"K\\u0131rm\\u0131z\\u0131\":{\"front\":\"images\\/products\\/vs-hd-002\\/kirmizi-front.svg\",\"back\":\"images\\/products\\/vs-hd-002\\/kirmizi-back.svg\",\"detail\":\"images\\/products\\/vs-hd-002\\/kirmizi-detail.svg\"}}','images/products/vs-hd-002/siyah-front.svg','tribune',49,2337,220,1,0,0,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(16,3,'VS-HD-003','Van Kedisi Hoodie','van-kedisi-hoodie','Sıcak, yumuşak, sevimli.','Sıcak, yumuşak, sevimli. İki farklı renkte gözleriyle ünlü Van kedisi bu kez tribünde. Mavi ve kehribar gözler, tek sevda.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Krem, Açık Gri, Siyah.','[\"%80 pamuk %20 polyester, 3 iplik \\u015fardonlu\",\"\\u00c7ift katl\\u0131 kap\\u00fc\\u015fon, ayarlanabilir ip\",\"Kanguru cep\",\"Ribanal\\u0131 bilek ve etek\"]',1299.00,NULL,'[{\"name\":\"Krem\",\"hex\":\"#EFE6D8\"},{\"name\":\"A\\u00e7\\u0131k Gri\",\"hex\":\"#B9B9B9\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"}]','[\"XS\",\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Rahat kalıp. Göğüs çevresi M beden: 112 cm (temsili).','{\"Krem\":{\"front\":\"images\\/products\\/vs-hd-003\\/krem-front.svg\",\"back\":\"images\\/products\\/vs-hd-003\\/krem-back.svg\",\"detail\":\"images\\/products\\/vs-hd-003\\/krem-detail.svg\"},\"A\\u00e7\\u0131k Gri\":{\"front\":\"images\\/products\\/vs-hd-003\\/acik-gri-front.svg\",\"back\":\"images\\/products\\/vs-hd-003\\/acik-gri-back.svg\",\"detail\":\"images\\/products\\/vs-hd-003\\/acik-gri-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-hd-003\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-hd-003\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-hd-003\\/siyah-detail.svg\"}}','images/products/vs-hd-003/krem-front.svg','cat',101,1555,4,1,0,1,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(17,3,'VS-HD-004','Tarihi Van Hoodie','tarihi-van-hoodie','Şehrin silüeti göğsünde.','Şehrin silüeti göğsünde. Van\'ın dağlarla çevrili silüetini ve kalenin eteğinde uzanan şehir çizgisini sade bir grafikle yorumladık.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Antrasit, Bordo.','[\"%80 pamuk %20 polyester, 3 iplik \\u015fardonlu\",\"\\u00c7ift katl\\u0131 kap\\u00fc\\u015fon, ayarlanabilir ip\",\"Kanguru cep\",\"Ribanal\\u0131 bilek ve etek\"]',1249.00,1399.00,'[{\"name\":\"Antrasit\",\"hex\":\"#3A3A3C\"},{\"name\":\"Bordo\",\"hex\":\"#7A1428\"}]','[\"XS\",\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Rahat kalıp. Göğüs çevresi M beden: 112 cm (temsili).','{\"Antrasit\":{\"front\":\"images\\/products\\/vs-hd-004\\/antrasit-front.svg\",\"back\":\"images\\/products\\/vs-hd-004\\/antrasit-back.svg\",\"detail\":\"images\\/products\\/vs-hd-004\\/antrasit-detail.svg\"},\"Bordo\":{\"front\":\"images\\/products\\/vs-hd-004\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-hd-004\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-hd-004\\/bordo-detail.svg\"}}','images/products/vs-hd-004/antrasit-front.svg','silhouette',71,1889,44,1,0,0,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(18,3,'VS-HD-005','VAN Tipografi Hoodie','van-tipografi-hoodie','Dolu ve kontur VAN yazısı.','Dolu ve kontur VAN yazısı. Büyük, cesur ve net: VAN yazısı dolu ve kontur olarak üst üste.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Siyah, Beyaz, Kırmızı.','[\"%80 pamuk %20 polyester, 3 iplik \\u015fardonlu\",\"\\u00c7ift katl\\u0131 kap\\u00fc\\u015fon, ayarlanabilir ip\",\"Kanguru cep\",\"Ribanal\\u0131 bilek ve etek\"]',1199.00,NULL,'[{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"},{\"name\":\"K\\u0131rm\\u0131z\\u0131\",\"hex\":\"#C8102E\"}]','[\"XS\",\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Rahat kalıp. Göğüs çevresi M beden: 112 cm (temsili).','{\"Siyah\":{\"front\":\"images\\/products\\/vs-hd-005\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-hd-005\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-hd-005\\/siyah-detail.svg\"},\"Beyaz\":{\"front\":\"images\\/products\\/vs-hd-005\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-hd-005\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-hd-005\\/beyaz-detail.svg\"},\"K\\u0131rm\\u0131z\\u0131\":{\"front\":\"images\\/products\\/vs-hd-005\\/kirmizi-front.svg\",\"back\":\"images\\/products\\/vs-hd-005\\/kirmizi-back.svg\",\"detail\":\"images\\/products\\/vs-hd-005\\/kirmizi-detail.svg\"}}','images/products/vs-hd-005/siyah-front.svg','type',19,1967,12,1,1,0,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(19,4,'VS-SW-001','Kale Sweatshirt','kale-sweatshirt','Surlardan ilham alan klasik.','Surlardan ilham alan klasik. Binlerce yıllık Van Kalesi surlarından ilham alan özgün çizim; tarihi şehre bir selam.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Kırmızı, Siyah.','[\"%70 pamuk %30 polyester, \\u015fardonlu\",\"Bisiklet yaka\",\"Ribanal\\u0131 bilek ve etek\",\"Nak\\u0131\\u015f ve bask\\u0131 detay\"]',999.00,1149.00,'[{\"name\":\"K\\u0131rm\\u0131z\\u0131\",\"hex\":\"#C8102E\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"}]','[\"XS\",\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Regular kalıp. Kendi bedeninizi seçin.','{\"K\\u0131rm\\u0131z\\u0131\":{\"front\":\"images\\/products\\/vs-sw-001\\/kirmizi-front.svg\",\"back\":\"images\\/products\\/vs-sw-001\\/kirmizi-back.svg\",\"detail\":\"images\\/products\\/vs-sw-001\\/kirmizi-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-sw-001\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-sw-001\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-sw-001\\/siyah-detail.svg\"}}','images/products/vs-sw-001/kirmizi-front.svg','castle',20,2079,112,1,0,0,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(20,4,'VS-SW-002','Akdamar Sweatshirt','akdamar-sweatshirt','Adanın sakin ruhu.','Adanın sakin ruhu. Göl ortasındaki Akdamar Adası, gün batımı ve dalgalar; tamamen özgün bir çizim.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Krem, Bordo.','[\"%70 pamuk %30 polyester, \\u015fardonlu\",\"Bisiklet yaka\",\"Ribanal\\u0131 bilek ve etek\",\"Nak\\u0131\\u015f ve bask\\u0131 detay\"]',999.00,NULL,'[{\"name\":\"Krem\",\"hex\":\"#EFE6D8\"},{\"name\":\"Bordo\",\"hex\":\"#7A1428\"}]','[\"XS\",\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Regular kalıp. Kendi bedeninizi seçin.','{\"Krem\":{\"front\":\"images\\/products\\/vs-sw-002\\/krem-front.svg\",\"back\":\"images\\/products\\/vs-sw-002\\/krem-back.svg\",\"detail\":\"images\\/products\\/vs-sw-002\\/krem-detail.svg\"},\"Bordo\":{\"front\":\"images\\/products\\/vs-sw-002\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-sw-002\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-sw-002\\/bordo-detail.svg\"}}','images/products/vs-sw-002/krem-front.svg','island',84,272,33,1,0,1,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(21,4,'VS-SW-003','65 Plaka Sweatshirt','65-plaka-sweatshirt','Plaka tipografisi, ribanalı yaka.','Plaka tipografisi, ribanalı yaka. 65 plakasını gururla taşıyanlar için plaka formunda tipografik bir tasarım.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Açık Gri, Siyah.','[\"%70 pamuk %30 polyester, \\u015fardonlu\",\"Bisiklet yaka\",\"Ribanal\\u0131 bilek ve etek\",\"Nak\\u0131\\u015f ve bask\\u0131 detay\"]',949.00,NULL,'[{\"name\":\"A\\u00e7\\u0131k Gri\",\"hex\":\"#B9B9B9\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"}]','[\"XS\",\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Regular kalıp. Kendi bedeninizi seçin.','{\"A\\u00e7\\u0131k Gri\":{\"front\":\"images\\/products\\/vs-sw-003\\/acik-gri-front.svg\",\"back\":\"images\\/products\\/vs-sw-003\\/acik-gri-back.svg\",\"detail\":\"images\\/products\\/vs-sw-003\\/acik-gri-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-sw-003\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-sw-003\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-sw-003\\/siyah-detail.svg\"}}','images/products/vs-sw-003/acik-gri-front.svg','plate',20,1888,33,1,0,0,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(22,4,'VS-SW-004','Van Kahvaltısı Sweatshirt','van-kahvaltisi-sweatshirt','Sabahın en güzel hâli.','Sabahın en güzel hâli. Van kahvaltısı olmadan sabah olmaz: ince belli çay bardağı ve memleket sofrası.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Beyaz, Krem.','[\"%70 pamuk %30 polyester, \\u015fardonlu\",\"Bisiklet yaka\",\"Ribanal\\u0131 bilek ve etek\",\"Nak\\u0131\\u015f ve bask\\u0131 detay\"]',999.00,NULL,'[{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"},{\"name\":\"Krem\",\"hex\":\"#EFE6D8\"}]','[\"XS\",\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Regular kalıp. Kendi bedeninizi seçin.','{\"Beyaz\":{\"front\":\"images\\/products\\/vs-sw-004\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-sw-004\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-sw-004\\/beyaz-detail.svg\"},\"Krem\":{\"front\":\"images\\/products\\/vs-sw-004\\/krem-front.svg\",\"back\":\"images\\/products\\/vs-sw-004\\/krem-back.svg\",\"detail\":\"images\\/products\\/vs-sw-004\\/krem-detail.svg\"}}','images/products/vs-sw-004/beyaz-front.svg','tea',94,263,5,1,0,1,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(23,5,'VS-AT-001','Klasik Tribün Atkısı','klasik-tribun-atkisi','Çift taraflı örme, püsküllü.','Çift taraflı örme, püsküllü. Büyük, cesur ve net: VAN yazısı dolu ve kontur olarak üst üste.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Bordo, Kırmızı.','[\"Akrilik \\u00f6rme, \\u00e7ift tarafl\\u0131 desen\",\"P\\u00fcsk\\u00fcll\\u00fc u\\u00e7lar\",\"\\u00d6l\\u00e7\\u00fc: 140 x 18 cm\",\"Elde y\\u0131kama \\u00f6nerilir\"]',449.00,549.00,'[{\"name\":\"Bordo\",\"hex\":\"#7A1428\"},{\"name\":\"K\\u0131rm\\u0131z\\u0131\",\"hex\":\"#C8102E\"}]','[\"Standart\"]','Tek ebat: 140 x 18 cm.','{\"Bordo\":{\"front\":\"images\\/products\\/vs-at-001\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-at-001\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-at-001\\/bordo-detail.svg\"},\"K\\u0131rm\\u0131z\\u0131\":{\"front\":\"images\\/products\\/vs-at-001\\/kirmizi-front.svg\",\"back\":\"images\\/products\\/vs-at-001\\/kirmizi-back.svg\",\"detail\":\"images\\/products\\/vs-at-001\\/kirmizi-detail.svg\"}}','images/products/vs-at-001/bordo-front.svg','type',48,1778,131,1,1,0,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(24,5,'VS-AT-002','Şehrin Ruhu Atkı','sehrin-ruhu-atki','Bir yüzü VAN, bir yüzü slogan.','Bir yüzü VAN, bir yüzü slogan. Büyük, cesur ve net: VAN yazısı dolu ve kontur olarak üst üste.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Siyah, Bordo.','[\"Akrilik \\u00f6rme, \\u00e7ift tarafl\\u0131 desen\",\"P\\u00fcsk\\u00fcll\\u00fc u\\u00e7lar\",\"\\u00d6l\\u00e7\\u00fc: 140 x 18 cm\",\"Elde y\\u0131kama \\u00f6nerilir\"]',449.00,NULL,'[{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"Bordo\",\"hex\":\"#7A1428\"}]','[\"Standart\"]','Tek ebat: 140 x 18 cm.','{\"Siyah\":{\"front\":\"images\\/products\\/vs-at-002\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-at-002\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-at-002\\/siyah-detail.svg\"},\"Bordo\":{\"front\":\"images\\/products\\/vs-at-002\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-at-002\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-at-002\\/bordo-detail.svg\"}}','images/products/vs-at-002/siyah-front.svg','type',34,2103,149,1,0,0,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(25,5,'VS-AT-003','Göl Mavisi Atkı','gol-mavisi-atki','Kış maçları için sıcak örgü.','Kış maçları için sıcak örgü. Büyük, cesur ve net: VAN yazısı dolu ve kontur olarak üst üste.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Antrasit, Beyaz.','[\"Akrilik \\u00f6rme, \\u00e7ift tarafl\\u0131 desen\",\"P\\u00fcsk\\u00fcll\\u00fc u\\u00e7lar\",\"\\u00d6l\\u00e7\\u00fc: 140 x 18 cm\",\"Elde y\\u0131kama \\u00f6nerilir\"]',429.00,NULL,'[{\"name\":\"Antrasit\",\"hex\":\"#3A3A3C\"},{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"}]','[\"Standart\"]','Tek ebat: 140 x 18 cm.','{\"Antrasit\":{\"front\":\"images\\/products\\/vs-at-003\\/antrasit-front.svg\",\"back\":\"images\\/products\\/vs-at-003\\/antrasit-back.svg\",\"detail\":\"images\\/products\\/vs-at-003\\/antrasit-detail.svg\"},\"Beyaz\":{\"front\":\"images\\/products\\/vs-at-003\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-at-003\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-at-003\\/beyaz-detail.svg\"}}','images/products/vs-at-003/antrasit-front.svg','type',60,2075,25,1,0,1,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(26,5,'VS-AT-004','Tribün Bandana Atkı','tribun-bandana-atki','İnce örgü, hafif.','İnce örgü, hafif. Büyük, cesur ve net: VAN yazısı dolu ve kontur olarak üst üste.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Kırmızı, Siyah.','[\"Akrilik \\u00f6rme, \\u00e7ift tarafl\\u0131 desen\",\"P\\u00fcsk\\u00fcll\\u00fc u\\u00e7lar\",\"\\u00d6l\\u00e7\\u00fc: 140 x 18 cm\",\"Elde y\\u0131kama \\u00f6nerilir\"]',399.00,NULL,'[{\"name\":\"K\\u0131rm\\u0131z\\u0131\",\"hex\":\"#C8102E\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"}]','[\"Standart\"]','Tek ebat: 140 x 18 cm.','{\"K\\u0131rm\\u0131z\\u0131\":{\"front\":\"images\\/products\\/vs-at-004\\/kirmizi-front.svg\",\"back\":\"images\\/products\\/vs-at-004\\/kirmizi-back.svg\",\"detail\":\"images\\/products\\/vs-at-004\\/kirmizi-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-at-004\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-at-004\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-at-004\\/siyah-detail.svg\"}}','images/products/vs-at-004/kirmizi-front.svg','type',67,375,19,1,0,0,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(27,6,'VS-SP-001','65 Nakışlı Kep','65-nakisli-kep','Ön panelde plaka nakışı.','Ön panelde plaka nakışı. 65 plakasını gururla taşıyanlar için plaka formunda tipografik bir tasarım.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Siyah, Bordo, Beyaz.','[\"%100 pamuk twill\",\"\\u00d6n panelde 3D nak\\u0131\\u015f\",\"Arkadan ayarlanabilir metal tokal\\u0131\",\"Havaland\\u0131rma delikleri\"]',449.00,NULL,'[{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"Bordo\",\"hex\":\"#7A1428\"},{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"}]','[\"Standart\"]','Ayarlanabilir: 54–60 cm baş çevresi.','{\"Siyah\":{\"front\":\"images\\/products\\/vs-sp-001\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-sp-001\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-sp-001\\/siyah-detail.svg\"},\"Bordo\":{\"front\":\"images\\/products\\/vs-sp-001\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-sp-001\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-sp-001\\/bordo-detail.svg\"},\"Beyaz\":{\"front\":\"images\\/products\\/vs-sp-001\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-sp-001\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-sp-001\\/beyaz-detail.svg\"}}','images/products/vs-sp-001/siyah-front.svg','plate',60,432,60,1,0,0,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(28,6,'VS-SP-002','Van Kedisi Kep','van-kedisi-kep','Neşeli nakış, ayarlanabilir.','Neşeli nakış, ayarlanabilir. İki farklı renkte gözleriyle ünlü Van kedisi bu kez tribünde. Mavi ve kehribar gözler, tek sevda.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Beyaz, Krem.','[\"%100 pamuk twill\",\"\\u00d6n panelde 3D nak\\u0131\\u015f\",\"Arkadan ayarlanabilir metal tokal\\u0131\",\"Havaland\\u0131rma delikleri\"]',479.00,549.00,'[{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"},{\"name\":\"Krem\",\"hex\":\"#EFE6D8\"}]','[\"Standart\"]','Ayarlanabilir: 54–60 cm baş çevresi.','{\"Beyaz\":{\"front\":\"images\\/products\\/vs-sp-002\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-sp-002\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-sp-002\\/beyaz-detail.svg\"},\"Krem\":{\"front\":\"images\\/products\\/vs-sp-002\\/krem-front.svg\",\"back\":\"images\\/products\\/vs-sp-002\\/krem-back.svg\",\"detail\":\"images\\/products\\/vs-sp-002\\/krem-detail.svg\"}}','images/products/vs-sp-002/beyaz-front.svg','cat',72,1648,32,1,0,1,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(29,6,'VS-SP-003','Dağ Silüeti Kep','dag-silueti-kep','Erek zirvesi nakışı.','Erek zirvesi nakışı. Şehrin üzerinde yükselen Erek Dağı\'nın karlı zirvesinden ilham alan grafik.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Antrasit, Kırmızı.','[\"%100 pamuk twill\",\"\\u00d6n panelde 3D nak\\u0131\\u015f\",\"Arkadan ayarlanabilir metal tokal\\u0131\",\"Havaland\\u0131rma delikleri\"]',449.00,NULL,'[{\"name\":\"Antrasit\",\"hex\":\"#3A3A3C\"},{\"name\":\"K\\u0131rm\\u0131z\\u0131\",\"hex\":\"#C8102E\"}]','[\"Standart\"]','Ayarlanabilir: 54–60 cm baş çevresi.','{\"Antrasit\":{\"front\":\"images\\/products\\/vs-sp-003\\/antrasit-front.svg\",\"back\":\"images\\/products\\/vs-sp-003\\/antrasit-back.svg\",\"detail\":\"images\\/products\\/vs-sp-003\\/antrasit-detail.svg\"},\"K\\u0131rm\\u0131z\\u0131\":{\"front\":\"images\\/products\\/vs-sp-003\\/kirmizi-front.svg\",\"back\":\"images\\/products\\/vs-sp-003\\/kirmizi-back.svg\",\"detail\":\"images\\/products\\/vs-sp-003\\/kirmizi-detail.svg\"}}','images/products/vs-sp-003/antrasit-front.svg','mountain',56,1860,43,1,0,0,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(30,7,'VS-ES-001','Tribün Eşofman Takımı','tribun-esofman-takimi','Kontrast şeritli fermuarlı takım.','Kontrast şeritli fermuarlı takım. Büyük, cesur ve net: VAN yazısı dolu ve kontur olarak üst üste.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Siyah, Bordo.','[\"Dalg\\u0131\\u00e7 kuma\\u015f, esnek yap\\u0131\",\"Tam boy fermuarl\\u0131 \\u00fcst\",\"Kol ve pa\\u00e7ada kontrast \\u015ferit\",\"Lastikli, ba\\u011fc\\u0131kl\\u0131 bel\"]',1899.00,2199.00,'[{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"Bordo\",\"hex\":\"#7A1428\"}]','[\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Üst ve alt aynı beden olarak gönderilir.','{\"Siyah\":{\"front\":\"images\\/products\\/vs-es-001\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-es-001\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-es-001\\/siyah-detail.svg\"},\"Bordo\":{\"front\":\"images\\/products\\/vs-es-001\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-es-001\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-es-001\\/bordo-detail.svg\"}}','images/products/vs-es-001/siyah-front.svg','type',13,151,85,1,1,0,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(31,7,'VS-ES-002','Şehir Eşofman Takımı','sehir-esofman-takimi','Günlük kullanıma uygun esnek kumaş.','Günlük kullanıma uygun esnek kumaş. \"Şehrin Ruhu · Taraftarın Tutkusu\" sözleri dairesel bir rozet kompozisyonunda.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Antrasit, Kırmızı.','[\"Dalg\\u0131\\u00e7 kuma\\u015f, esnek yap\\u0131\",\"Tam boy fermuarl\\u0131 \\u00fcst\",\"Kol ve pa\\u00e7ada kontrast \\u015ferit\",\"Lastikli, ba\\u011fc\\u0131kl\\u0131 bel\"]',1899.00,NULL,'[{\"name\":\"Antrasit\",\"hex\":\"#3A3A3C\"},{\"name\":\"K\\u0131rm\\u0131z\\u0131\",\"hex\":\"#C8102E\"}]','[\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Üst ve alt aynı beden olarak gönderilir.','{\"Antrasit\":{\"front\":\"images\\/products\\/vs-es-002\\/antrasit-front.svg\",\"back\":\"images\\/products\\/vs-es-002\\/antrasit-back.svg\",\"detail\":\"images\\/products\\/vs-es-002\\/antrasit-detail.svg\"},\"K\\u0131rm\\u0131z\\u0131\":{\"front\":\"images\\/products\\/vs-es-002\\/kirmizi-front.svg\",\"back\":\"images\\/products\\/vs-es-002\\/kirmizi-back.svg\",\"detail\":\"images\\/products\\/vs-es-002\\/kirmizi-detail.svg\"}}','images/products/vs-es-002/antrasit-front.svg','ring',75,1753,17,1,0,1,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(32,7,'VS-ES-003','Göl Antrenman Takımı','gol-antrenman-takimi','Hafif, nefes alan yapı.','Hafif, nefes alan yapı. Van Gölü\'nün dalgaları ve gün batımı, minimal çizgilerle bu üründe buluşuyor.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Açık Gri, Siyah.','[\"Dalg\\u0131\\u00e7 kuma\\u015f, esnek yap\\u0131\",\"Tam boy fermuarl\\u0131 \\u00fcst\",\"Kol ve pa\\u00e7ada kontrast \\u015ferit\",\"Lastikli, ba\\u011fc\\u0131kl\\u0131 bel\"]',1799.00,NULL,'[{\"name\":\"A\\u00e7\\u0131k Gri\",\"hex\":\"#B9B9B9\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"}]','[\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Üst ve alt aynı beden olarak gönderilir.','{\"A\\u00e7\\u0131k Gri\":{\"front\":\"images\\/products\\/vs-es-003\\/acik-gri-front.svg\",\"back\":\"images\\/products\\/vs-es-003\\/acik-gri-back.svg\",\"detail\":\"images\\/products\\/vs-es-003\\/acik-gri-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-es-003\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-es-003\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-es-003\\/siyah-detail.svg\"}}','images/products/vs-es-003/acik-gri-front.svg','lake',71,1884,26,1,0,0,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(33,8,'VS-BC-001','Tribün Bez Çanta','tribun-bez-canta','Kalın kanvas, uzun sap.','Kalın kanvas, uzun sap. Meşalelerin dumanı ve omuz omuza tribün sıraları; maç günü atmosferini taşıyan grafik.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Ekru, Siyah.','[\"12 oz kal\\u0131n kanvas\",\"Uzun sap, omuzda ta\\u015f\\u0131ma\",\"\\u0130\\u00e7 cep\",\"\\u00d6l\\u00e7\\u00fc: 38 x 42 cm\"]',279.00,NULL,'[{\"name\":\"Ekru\",\"hex\":\"#E9E1D3\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"}]','[\"Standart\"]','Ölçü: 38 x 42 cm, sap boyu 65 cm.','{\"Ekru\":{\"front\":\"images\\/products\\/vs-bc-001\\/ekru-front.svg\",\"back\":\"images\\/products\\/vs-bc-001\\/ekru-back.svg\",\"detail\":\"images\\/products\\/vs-bc-001\\/ekru-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-bc-001\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-bc-001\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-bc-001\\/siyah-detail.svg\"}}','images/products/vs-bc-001/ekru-front.svg','tribune',63,1082,226,1,0,0,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(34,8,'VS-BC-002','Van Kedisi Bez Çanta','van-kedisi-bez-canta','Pazar alışverişinin yıldızı.','Pazar alışverişinin yıldızı. İki farklı renkte gözleriyle ünlü Van kedisi bu kez tribünde. Mavi ve kehribar gözler, tek sevda.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Ekru, Bordo.','[\"12 oz kal\\u0131n kanvas\",\"Uzun sap, omuzda ta\\u015f\\u0131ma\",\"\\u0130\\u00e7 cep\",\"\\u00d6l\\u00e7\\u00fc: 38 x 42 cm\"]',299.00,349.00,'[{\"name\":\"Ekru\",\"hex\":\"#E9E1D3\"},{\"name\":\"Bordo\",\"hex\":\"#7A1428\"}]','[\"Standart\"]','Ölçü: 38 x 42 cm, sap boyu 65 cm.','{\"Ekru\":{\"front\":\"images\\/products\\/vs-bc-002\\/ekru-front.svg\",\"back\":\"images\\/products\\/vs-bc-002\\/ekru-back.svg\",\"detail\":\"images\\/products\\/vs-bc-002\\/ekru-detail.svg\"},\"Bordo\":{\"front\":\"images\\/products\\/vs-bc-002\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-bc-002\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-bc-002\\/bordo-detail.svg\"}}','images/products/vs-bc-002/ekru-front.svg','cat',97,1718,30,1,0,1,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(35,8,'VS-BC-003','Göl Silüeti Bez Çanta','gol-silueti-bez-canta','Minimal göl grafiği.','Minimal göl grafiği. Van Gölü\'nün dalgaları ve gün batımı, minimal çizgilerle bu üründe buluşuyor.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Siyah, Ekru.','[\"12 oz kal\\u0131n kanvas\",\"Uzun sap, omuzda ta\\u015f\\u0131ma\",\"\\u0130\\u00e7 cep\",\"\\u00d6l\\u00e7\\u00fc: 38 x 42 cm\"]',279.00,NULL,'[{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"Ekru\",\"hex\":\"#E9E1D3\"}]','[\"Standart\"]','Ölçü: 38 x 42 cm, sap boyu 65 cm.','{\"Siyah\":{\"front\":\"images\\/products\\/vs-bc-003\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-bc-003\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-bc-003\\/siyah-detail.svg\"},\"Ekru\":{\"front\":\"images\\/products\\/vs-bc-003\\/ekru-front.svg\",\"back\":\"images\\/products\\/vs-bc-003\\/ekru-back.svg\",\"detail\":\"images\\/products\\/vs-bc-003\\/ekru-detail.svg\"}}','images/products/vs-bc-003/siyah-front.svg','lake',92,2192,46,1,0,0,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(36,9,'VS-KP-001','Van Kahvaltısı Kupa','van-kahvaltisi-kupa','Çay da olur, kahve de.','Çay da olur, kahve de. Van kahvaltısı olmadan sabah olmaz: ince belli çay bardağı ve memleket sofrası.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Beyaz, Siyah.','[\"Seramik, 330 ml\",\"Bula\\u015f\\u0131k makinesinde y\\u0131kanabilir\",\"Mikrodalgaya uygun\",\"\\u00c7ift tarafl\\u0131 bask\\u0131\"]',249.00,NULL,'[{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"}]','[\"330 ml\"]','Hacim: 330 ml, yükseklik 9,5 cm.','{\"Beyaz\":{\"front\":\"images\\/products\\/vs-kp-001\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-kp-001\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-kp-001\\/beyaz-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-kp-001\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-kp-001\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-kp-001\\/siyah-detail.svg\"}}','images/products/vs-kp-001/beyaz-front.svg','tea',30,839,76,1,1,0,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(37,9,'VS-KP-002','Kale Kupa','kale-kupa','Masaüstünde tarih.','Masaüstünde tarih. Binlerce yıllık Van Kalesi surlarından ilham alan özgün çizim; tarihi şehre bir selam.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Siyah, Kırmızı.','[\"Seramik, 330 ml\",\"Bula\\u015f\\u0131k makinesinde y\\u0131kanabilir\",\"Mikrodalgaya uygun\",\"\\u00c7ift tarafl\\u0131 bask\\u0131\"]',249.00,299.00,'[{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"K\\u0131rm\\u0131z\\u0131\",\"hex\":\"#C8102E\"}]','[\"330 ml\"]','Hacim: 330 ml, yükseklik 9,5 cm.','{\"Siyah\":{\"front\":\"images\\/products\\/vs-kp-002\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-kp-002\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-kp-002\\/siyah-detail.svg\"},\"K\\u0131rm\\u0131z\\u0131\":{\"front\":\"images\\/products\\/vs-kp-002\\/kirmizi-front.svg\",\"back\":\"images\\/products\\/vs-kp-002\\/kirmizi-back.svg\",\"detail\":\"images\\/products\\/vs-kp-002\\/kirmizi-detail.svg\"}}','images/products/vs-kp-002/siyah-front.svg','castle',75,1237,16,1,0,0,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(38,9,'VS-KP-003','Van Kedisi Kupa','van-kedisi-kupa','Her yudumda iki renkli bakış.','Her yudumda iki renkli bakış. İki farklı renkte gözleriyle ünlü Van kedisi bu kez tribünde. Mavi ve kehribar gözler, tek sevda.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Beyaz, Krem.','[\"Seramik, 330 ml\",\"Bula\\u015f\\u0131k makinesinde y\\u0131kanabilir\",\"Mikrodalgaya uygun\",\"\\u00c7ift tarafl\\u0131 bask\\u0131\"]',269.00,NULL,'[{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"},{\"name\":\"Krem\",\"hex\":\"#EFE6D8\"}]','[\"330 ml\"]','Hacim: 330 ml, yükseklik 9,5 cm.','{\"Beyaz\":{\"front\":\"images\\/products\\/vs-kp-003\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-kp-003\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-kp-003\\/beyaz-detail.svg\"},\"Krem\":{\"front\":\"images\\/products\\/vs-kp-003\\/krem-front.svg\",\"back\":\"images\\/products\\/vs-kp-003\\/krem-back.svg\",\"detail\":\"images\\/products\\/vs-kp-003\\/krem-detail.svg\"}}','images/products/vs-kp-003/beyaz-front.svg','cat',19,1024,16,1,0,1,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(39,10,'VS-AN-001','65 Dalga Anahtarlık','65-dalga-anahtarlik','Çift taraflı akrilik.','Çift taraflı akrilik. 65 rakamının içinde Van Gölü\'nün dalgaları; şehir ve göl tek bir formda.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Kırmızı, Siyah.','[\"5 mm \\u015feffaf akrilik\",\"\\u00c7ift tarafl\\u0131 UV bask\\u0131\",\"Paslanmaz \\u00e7elik halka\",\"\\u00d6l\\u00e7\\u00fc: 4 x 6 cm\"]',129.00,NULL,'[{\"name\":\"K\\u0131rm\\u0131z\\u0131\",\"hex\":\"#C8102E\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"}]','[\"Standart\"]','Ölçü: 4 x 6 cm.','{\"K\\u0131rm\\u0131z\\u0131\":{\"front\":\"images\\/products\\/vs-an-001\\/kirmizi-front.svg\",\"back\":\"images\\/products\\/vs-an-001\\/kirmizi-back.svg\",\"detail\":\"images\\/products\\/vs-an-001\\/kirmizi-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-an-001\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-an-001\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-an-001\\/siyah-detail.svg\"}}','images/products/vs-an-001/kirmizi-front.svg','wave65',44,1376,174,1,0,0,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(40,10,'VS-AN-002','Van Kedisi Anahtarlık','van-kedisi-anahtarlik','Anahtarlarına sevimli bir eşlikçi.','Anahtarlarına sevimli bir eşlikçi. İki farklı renkte gözleriyle ünlü Van kedisi bu kez tribünde. Mavi ve kehribar gözler, tek sevda.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Beyaz, Bordo.','[\"5 mm \\u015feffaf akrilik\",\"\\u00c7ift tarafl\\u0131 UV bask\\u0131\",\"Paslanmaz \\u00e7elik halka\",\"\\u00d6l\\u00e7\\u00fc: 4 x 6 cm\"]',129.00,159.00,'[{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"},{\"name\":\"Bordo\",\"hex\":\"#7A1428\"}]','[\"Standart\"]','Ölçü: 4 x 6 cm.','{\"Beyaz\":{\"front\":\"images\\/products\\/vs-an-002\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-an-002\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-an-002\\/beyaz-detail.svg\"},\"Bordo\":{\"front\":\"images\\/products\\/vs-an-002\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-an-002\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-an-002\\/bordo-detail.svg\"}}','images/products/vs-an-002/beyaz-front.svg','cat',28,1139,14,1,0,1,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(41,10,'VS-AN-003','Kalbim Van\'da Anahtarlık','kalbim-vanda-anahtarlik','Küçük ama anlamlı.','Küçük ama anlamlı. Kalbi Van\'da atanlar için sade ve güçlü bir mesaj.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Beyaz, Siyah.','[\"5 mm \\u015feffaf akrilik\",\"\\u00c7ift tarafl\\u0131 UV bask\\u0131\",\"Paslanmaz \\u00e7elik halka\",\"\\u00d6l\\u00e7\\u00fc: 4 x 6 cm\"]',119.00,NULL,'[{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"}]','[\"Standart\"]','Ölçü: 4 x 6 cm.','{\"Beyaz\":{\"front\":\"images\\/products\\/vs-an-003\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-an-003\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-an-003\\/beyaz-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-an-003\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-an-003\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-an-003\\/siyah-detail.svg\"}}','images/products/vs-an-003/beyaz-front.svg','heart',42,2123,38,1,0,0,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(42,11,'VS-TK-001','Şehrin Ruhu Telefon Kılıfı','sehrin-ruhu-telefon-kilifi','Darbe emici kenar, mat baskı.','Darbe emici kenar, mat baskı. \"Şehrin Ruhu · Taraftarın Tutkusu\" sözleri dairesel bir rozet kompozisyonunda.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Siyah, Bordo.','[\"Darbe emici TPU kenar\",\"Sert PC s\\u0131rt, mat y\\u00fczey\",\"Kamera \\u00e7\\u0131k\\u0131nt\\u0131s\\u0131 korumal\\u0131\",\"Kablosuz \\u015farja uyumlu\"]',349.00,429.00,'[{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"Bordo\",\"hex\":\"#7A1428\"}]','[\"iPhone 15\",\"iPhone 14\",\"iPhone 13\",\"Galaxy S24\",\"Galaxy A55\",\"Redmi Note 13\"]','Model seçimini dikkatli yapınız.','{\"Siyah\":{\"front\":\"images\\/products\\/vs-tk-001\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-tk-001\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-tk-001\\/siyah-detail.svg\"},\"Bordo\":{\"front\":\"images\\/products\\/vs-tk-001\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-tk-001\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-tk-001\\/bordo-detail.svg\"}}','images/products/vs-tk-001/siyah-front.svg','ring',36,382,235,1,0,0,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(43,11,'VS-TK-002','Akdamar Telefon Kılıfı','akdamar-telefon-kilifi','Avucunda gün batımı.','Avucunda gün batımı. Göl ortasındaki Akdamar Adası, gün batımı ve dalgalar; tamamen özgün bir çizim.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Siyah, Krem.','[\"Darbe emici TPU kenar\",\"Sert PC s\\u0131rt, mat y\\u00fczey\",\"Kamera \\u00e7\\u0131k\\u0131nt\\u0131s\\u0131 korumal\\u0131\",\"Kablosuz \\u015farja uyumlu\"]',349.00,NULL,'[{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"Krem\",\"hex\":\"#EFE6D8\"}]','[\"iPhone 15\",\"iPhone 14\",\"iPhone 13\",\"Galaxy S24\",\"Galaxy A55\",\"Redmi Note 13\"]','Model seçimini dikkatli yapınız.','{\"Siyah\":{\"front\":\"images\\/products\\/vs-tk-002\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-tk-002\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-tk-002\\/siyah-detail.svg\"},\"Krem\":{\"front\":\"images\\/products\\/vs-tk-002\\/krem-front.svg\",\"back\":\"images\\/products\\/vs-tk-002\\/krem-back.svg\",\"detail\":\"images\\/products\\/vs-tk-002\\/krem-detail.svg\"}}','images/products/vs-tk-002/siyah-front.svg','island',103,1030,2,1,0,1,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(44,11,'VS-TK-003','Tribün Telefon Kılıfı','tribun-telefon-kilifi','Maç günü modu.','Maç günü modu. Meşalelerin dumanı ve omuz omuza tribün sıraları; maç günü atmosferini taşıyan grafik.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Kırmızı, Siyah.','[\"Darbe emici TPU kenar\",\"Sert PC s\\u0131rt, mat y\\u00fczey\",\"Kamera \\u00e7\\u0131k\\u0131nt\\u0131s\\u0131 korumal\\u0131\",\"Kablosuz \\u015farja uyumlu\"]',349.00,NULL,'[{\"name\":\"K\\u0131rm\\u0131z\\u0131\",\"hex\":\"#C8102E\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"}]','[\"iPhone 15\",\"iPhone 14\",\"iPhone 13\",\"Galaxy S24\",\"Galaxy A55\",\"Redmi Note 13\"]','Model seçimini dikkatli yapınız.','{\"K\\u0131rm\\u0131z\\u0131\":{\"front\":\"images\\/products\\/vs-tk-003\\/kirmizi-front.svg\",\"back\":\"images\\/products\\/vs-tk-003\\/kirmizi-back.svg\",\"detail\":\"images\\/products\\/vs-tk-003\\/kirmizi-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-tk-003\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-tk-003\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-tk-003\\/siyah-detail.svg\"}}','images/products/vs-tk-003/kirmizi-front.svg','tribune',99,1942,16,1,0,0,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(45,12,'VS-ST-001','Van Sticker Seti','van-sticker-seti','Laptopuna Van dokunuşu.','Laptopuna Van dokunuşu. Kalbi Van\'da atanlar için sade ve güçlü bir mesaj.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Bordo, Siyah.','[\"Suya dayan\\u0131kl\\u0131 vinil\",\"Mat laminasyon\",\"Kesim \\u00e7izgili (die-cut)\",\"Laptop, matara, kask i\\u00e7in ideal\"]',99.00,NULL,'[{\"name\":\"Bordo\",\"hex\":\"#7A1428\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"}]','[\"Tekli\",\"5\'li Set\"]','Tekli: 8 cm çap; set A5 tabaka.','{\"Bordo\":{\"front\":\"images\\/products\\/vs-st-001\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-st-001\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-st-001\\/bordo-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-st-001\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-st-001\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-st-001\\/siyah-detail.svg\"}}','images/products/vs-st-001/bordo-front.svg','heart',32,1090,230,1,0,0,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(46,12,'VS-ST-002','Van Kedisi Sticker','van-kedisi-sticker','Suya dayanıklı vinil.','Suya dayanıklı vinil. İki farklı renkte gözleriyle ünlü Van kedisi bu kez tribünde. Mavi ve kehribar gözler, tek sevda.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Beyaz, Kırmızı.','[\"Suya dayan\\u0131kl\\u0131 vinil\",\"Mat laminasyon\",\"Kesim \\u00e7izgili (die-cut)\",\"Laptop, matara, kask i\\u00e7in ideal\"]',59.00,NULL,'[{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"},{\"name\":\"K\\u0131rm\\u0131z\\u0131\",\"hex\":\"#C8102E\"}]','[\"Tekli\",\"5\'li Set\"]','Tekli: 8 cm çap; set A5 tabaka.','{\"Beyaz\":{\"front\":\"images\\/products\\/vs-st-002\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-st-002\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-st-002\\/beyaz-detail.svg\"},\"K\\u0131rm\\u0131z\\u0131\":{\"front\":\"images\\/products\\/vs-st-002\\/kirmizi-front.svg\",\"back\":\"images\\/products\\/vs-st-002\\/kirmizi-back.svg\",\"detail\":\"images\\/products\\/vs-st-002\\/kirmizi-detail.svg\"}}','images/products/vs-st-002/beyaz-front.svg','cat',45,829,21,1,0,1,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(47,12,'VS-ST-003','Retro Tribün Sticker','retro-tribun-sticker','Retro güneş ışınları.','Retro güneş ışınları. 70\'lerin tribün posterlerinden ilham alan retro güneş ışınları ve kalın tipografi.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Siyah, Krem.','[\"Suya dayan\\u0131kl\\u0131 vinil\",\"Mat laminasyon\",\"Kesim \\u00e7izgili (die-cut)\",\"Laptop, matara, kask i\\u00e7in ideal\"]',59.00,NULL,'[{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"Krem\",\"hex\":\"#EFE6D8\"}]','[\"Tekli\",\"5\'li Set\"]','Tekli: 8 cm çap; set A5 tabaka.','{\"Siyah\":{\"front\":\"images\\/products\\/vs-st-003\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-st-003\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-st-003\\/siyah-detail.svg\"},\"Krem\":{\"front\":\"images\\/products\\/vs-st-003\\/krem-front.svg\",\"back\":\"images\\/products\\/vs-st-003\\/krem-back.svg\",\"detail\":\"images\\/products\\/vs-st-003\\/krem-detail.svg\"}}','images/products/vs-st-003/siyah-front.svg','retro',19,1443,28,1,0,0,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(48,13,'VS-PS-001','Akdamar Poster','akdamar-poster','Mat kuşe, iki ebat.','Mat kuşe, iki ebat. Göl ortasındaki Akdamar Adası, gün batımı ve dalgalar; tamamen özgün bir çizim.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Siyah, Bordo.','[\"250 g mat ku\\u015fe k\\u00e2\\u011f\\u0131t\",\"Canl\\u0131 renk, solmaya dayan\\u0131kl\\u0131\",\"\\u00c7er\\u00e7eve dahil de\\u011fildir\",\"Rulo ambalaj\"]',299.00,NULL,'[{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"Bordo\",\"hex\":\"#7A1428\"}]','[\"30x40 cm\",\"50x70 cm\"]','Çerçeve görseli temsilidir.','{\"Siyah\":{\"front\":\"images\\/products\\/vs-ps-001\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-ps-001\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-ps-001\\/siyah-detail.svg\"},\"Bordo\":{\"front\":\"images\\/products\\/vs-ps-001\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-ps-001\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-ps-001\\/bordo-detail.svg\"}}','images/products/vs-ps-001/siyah-front.svg','island',46,670,6,1,1,0,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(49,13,'VS-PS-002','Tribün Posteri','tribun-posteri','Duvarına maç atmosferi.','Duvarına maç atmosferi. Meşalelerin dumanı ve omuz omuza tribün sıraları; maç günü atmosferini taşıyan grafik.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Kırmızı, Siyah.','[\"250 g mat ku\\u015fe k\\u00e2\\u011f\\u0131t\",\"Canl\\u0131 renk, solmaya dayan\\u0131kl\\u0131\",\"\\u00c7er\\u00e7eve dahil de\\u011fildir\",\"Rulo ambalaj\"]',299.00,349.00,'[{\"name\":\"K\\u0131rm\\u0131z\\u0131\",\"hex\":\"#C8102E\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"}]','[\"30x40 cm\",\"50x70 cm\"]','Çerçeve görseli temsilidir.','{\"K\\u0131rm\\u0131z\\u0131\":{\"front\":\"images\\/products\\/vs-ps-002\\/kirmizi-front.svg\",\"back\":\"images\\/products\\/vs-ps-002\\/kirmizi-back.svg\",\"detail\":\"images\\/products\\/vs-ps-002\\/kirmizi-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-ps-002\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-ps-002\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-ps-002\\/siyah-detail.svg\"}}','images/products/vs-ps-002/kirmizi-front.svg','tribune',71,1225,94,1,0,0,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(50,13,'VS-PS-003','Van Silüet Poster','van-siluet-poster','Şehrin çizgisi, salonunda.','Şehrin çizgisi, salonunda. Van\'ın dağlarla çevrili silüetini ve kalenin eteğinde uzanan şehir çizgisini sade bir grafikle yorumladık.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Bordo, Krem.','[\"250 g mat ku\\u015fe k\\u00e2\\u011f\\u0131t\",\"Canl\\u0131 renk, solmaya dayan\\u0131kl\\u0131\",\"\\u00c7er\\u00e7eve dahil de\\u011fildir\",\"Rulo ambalaj\"]',299.00,NULL,'[{\"name\":\"Bordo\",\"hex\":\"#7A1428\"},{\"name\":\"Krem\",\"hex\":\"#EFE6D8\"}]','[\"30x40 cm\",\"50x70 cm\"]','Çerçeve görseli temsilidir.','{\"Bordo\":{\"front\":\"images\\/products\\/vs-ps-003\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-ps-003\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-ps-003\\/bordo-detail.svg\"},\"Krem\":{\"front\":\"images\\/products\\/vs-ps-003\\/krem-front.svg\",\"back\":\"images\\/products\\/vs-ps-003\\/krem-back.svg\",\"detail\":\"images\\/products\\/vs-ps-003\\/krem-detail.svg\"}}','images/products/vs-ps-003/bordo-front.svg','silhouette',8,1293,9,1,0,1,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(51,14,'VS-RZ-001','Retro Tribün Rozet','retro-tribun-rozet','Atkına, ceketine.','Atkına, ceketine. 70\'lerin tribün posterlerinden ilham alan retro güneş ışınları ve kalın tipografi.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Kırmızı, Siyah.','[\"Metal g\\u00f6vde, i\\u011fneli\",\"Parlak laminasyon\",\"Kelebek kilit arka\",\"\\u00c7ap: 44 mm\"]',79.00,NULL,'[{\"name\":\"K\\u0131rm\\u0131z\\u0131\",\"hex\":\"#C8102E\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"}]','[\"44 mm\",\"58 mm\"]','Çap seçeneği seçiniz.','{\"K\\u0131rm\\u0131z\\u0131\":{\"front\":\"images\\/products\\/vs-rz-001\\/kirmizi-front.svg\",\"back\":\"images\\/products\\/vs-rz-001\\/kirmizi-back.svg\",\"detail\":\"images\\/products\\/vs-rz-001\\/kirmizi-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-rz-001\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-rz-001\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-rz-001\\/siyah-detail.svg\"}}','images/products/vs-rz-001/kirmizi-front.svg','retro',59,1615,124,1,0,0,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(52,14,'VS-RZ-002','65 Plaka Rozet','65-plaka-rozet','Parlak laminasyonlu.','Parlak laminasyonlu. 65 plakasını gururla taşıyanlar için plaka formunda tipografik bir tasarım.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Beyaz, Bordo.','[\"Metal g\\u00f6vde, i\\u011fneli\",\"Parlak laminasyon\",\"Kelebek kilit arka\",\"\\u00c7ap: 44 mm\"]',79.00,NULL,'[{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"},{\"name\":\"Bordo\",\"hex\":\"#7A1428\"}]','[\"44 mm\",\"58 mm\"]','Çap seçeneği seçiniz.','{\"Beyaz\":{\"front\":\"images\\/products\\/vs-rz-002\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-rz-002\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-rz-002\\/beyaz-detail.svg\"},\"Bordo\":{\"front\":\"images\\/products\\/vs-rz-002\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-rz-002\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-rz-002\\/bordo-detail.svg\"}}','images/products/vs-rz-002/beyaz-front.svg','plate',93,122,20,1,0,0,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(53,14,'VS-RZ-003','Van Kedisi Rozet','van-kedisi-rozet','Sevimli ve dikkat çekici.','Sevimli ve dikkat çekici. İki farklı renkte gözleriyle ünlü Van kedisi bu kez tribünde. Mavi ve kehribar gözler, tek sevda.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Bordo, Beyaz.','[\"Metal g\\u00f6vde, i\\u011fneli\",\"Parlak laminasyon\",\"Kelebek kilit arka\",\"\\u00c7ap: 44 mm\"]',89.00,NULL,'[{\"name\":\"Bordo\",\"hex\":\"#7A1428\"},{\"name\":\"Beyaz\",\"hex\":\"#F7F5F2\"}]','[\"44 mm\",\"58 mm\"]','Çap seçeneği seçiniz.','{\"Bordo\":{\"front\":\"images\\/products\\/vs-rz-003\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-rz-003\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-rz-003\\/bordo-detail.svg\"},\"Beyaz\":{\"front\":\"images\\/products\\/vs-rz-003\\/beyaz-front.svg\",\"back\":\"images\\/products\\/vs-rz-003\\/beyaz-back.svg\",\"detail\":\"images\\/products\\/vs-rz-003\\/beyaz-detail.svg\"}}','images/products/vs-rz-003/bordo-front.svg','cat',94,225,35,1,0,1,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(54,15,'VS-OK-001','65 İmza Varsity Hoodie','65-imza-varsity-hoodie','Sınırlı üretim planlanan imza hoodie.','Sınırlı üretim planlanan imza hoodie. 65 rakamının içinde Van Gölü\'nün dalgaları; şehir ve göl tek bir formda.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Siyah, Bordo.','[\"%80 pamuk %20 polyester, 3 iplik \\u015fardonlu\",\"\\u00c7ift katl\\u0131 kap\\u00fc\\u015fon, ayarlanabilir ip\",\"Kanguru cep\",\"Ribanal\\u0131 bilek ve etek\"]',1699.00,1999.00,'[{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"Bordo\",\"hex\":\"#7A1428\"}]','[\"XS\",\"S\",\"M\",\"L\",\"XL\",\"XXL\"]','Rahat kalıp. Göğüs çevresi M beden: 112 cm (temsili).','{\"Siyah\":{\"front\":\"images\\/products\\/vs-ok-001\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-ok-001\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-ok-001\\/siyah-detail.svg\"},\"Bordo\":{\"front\":\"images\\/products\\/vs-ok-001\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-ok-001\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-ok-001\\/bordo-detail.svg\"}}','images/products/vs-ok-001/siyah-front.svg','wave65',57,2167,4,1,1,1,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(55,15,'VS-OK-002','Tribün Arşivi Oversize Tişört','tribun-arsivi-oversize-tisort','Numaralı etiketli özel seri.','Numaralı etiketli özel seri. Meşalelerin dumanı ve omuz omuza tribün sıraları; maç günü atmosferini taşıyan grafik.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Krem, Siyah.','[\"%100 pamuk, 220 g\\/m\\u00b2 a\\u011f\\u0131r gramaj\",\"D\\u00fc\\u015f\\u00fck omuz, bol kesim\",\"Kal\\u0131n ribana yaka\",\"\\u00d6n ve s\\u0131rt bask\\u0131\"]',899.00,NULL,'[{\"name\":\"Krem\",\"hex\":\"#EFE6D8\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"}]','[\"S\",\"M\",\"L\",\"XL\"]','Oversize kalıp; normal kalıp için bir beden küçük seçin.','{\"Krem\":{\"front\":\"images\\/products\\/vs-ok-002\\/krem-front.svg\",\"back\":\"images\\/products\\/vs-ok-002\\/krem-back.svg\",\"detail\":\"images\\/products\\/vs-ok-002\\/krem-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-ok-002\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-ok-002\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-ok-002\\/siyah-detail.svg\"}}','images/products/vs-ok-002/krem-front.svg','tribune',33,1492,27,1,1,0,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(56,15,'VS-OK-003','Göl Gecesi Özel Atkı','gol-gecesi-ozel-atki','Jakar örgü, hediye kutusunda.','Jakar örgü, hediye kutusunda. Büyük, cesur ve net: VAN yazısı dolu ve kontur olarak üst üste.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Siyah, Kırmızı.','[\"Akrilik \\u00f6rme, \\u00e7ift tarafl\\u0131 desen\",\"P\\u00fcsk\\u00fcll\\u00fc u\\u00e7lar\",\"\\u00d6l\\u00e7\\u00fc: 140 x 18 cm\",\"Elde y\\u0131kama \\u00f6nerilir\"]',599.00,NULL,'[{\"name\":\"Siyah\",\"hex\":\"#121212\"},{\"name\":\"K\\u0131rm\\u0131z\\u0131\",\"hex\":\"#C8102E\"}]','[\"Standart\"]','Tek ebat: 140 x 18 cm.','{\"Siyah\":{\"front\":\"images\\/products\\/vs-ok-003\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-ok-003\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-ok-003\\/siyah-detail.svg\"},\"K\\u0131rm\\u0131z\\u0131\":{\"front\":\"images\\/products\\/vs-ok-003\\/kirmizi-front.svg\",\"back\":\"images\\/products\\/vs-ok-003\\/kirmizi-back.svg\",\"detail\":\"images\\/products\\/vs-ok-003\\/kirmizi-detail.svg\"}}','images/products/vs-ok-003/siyah-front.svg','type',100,859,22,1,0,1,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(57,16,'VS-MK-001','Memleket Kutusu – Klasik','memleket-kutusu-klasik','Atkı, kupa, sticker ve kartpostal.','Atkı, kupa, sticker ve kartpostal. Şehrin üzerinde yükselen Erek Dağı\'nın karlı zirvesinden ilham alan grafik.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Bordo, Siyah.','[\"Kraft hediye kutusu\",\"\\u0130\\u00e7inde atk\\u0131, kupa, sticker ve kartpostal (temsili)\",\"Ki\\u015fisel not kart\\u0131\",\"Gurbete \\u00f6zel paketleme\"]',899.00,1049.00,'[{\"name\":\"Bordo\",\"hex\":\"#7A1428\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"}]','[\"Standart\",\"B\\u00fcy\\u00fck\"]','Standart: 4 ürün, Büyük: 7 ürün (temsili içerik).','{\"Bordo\":{\"front\":\"images\\/products\\/vs-mk-001\\/bordo-front.svg\",\"back\":\"images\\/products\\/vs-mk-001\\/bordo-back.svg\",\"detail\":\"images\\/products\\/vs-mk-001\\/bordo-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-mk-001\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-mk-001\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-mk-001\\/siyah-detail.svg\"}}','images/products/vs-mk-001/bordo-front.svg','mountain',109,628,209,1,1,0,1,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(58,16,'VS-MK-002','Memleket Kutusu – Kahvaltı','memleket-kutusu-kahvalti','Kupa, çay bardağı seti ve not kartı.','Kupa, çay bardağı seti ve not kartı. Van kahvaltısı olmadan sabah olmaz: ince belli çay bardağı ve memleket sofrası.\n\nBu ürün Vanspor Store demo kataloğu için özgün olarak tasarlanmıştır. Görseller temsilî mockup\'lardır; resmî lisanslı ürün değildir. Renk seçenekleri: Kırmızı, Siyah.','[\"Kraft hediye kutusu\",\"\\u0130\\u00e7inde atk\\u0131, kupa, sticker ve kartpostal (temsili)\",\"Ki\\u015fisel not kart\\u0131\",\"Gurbete \\u00f6zel paketleme\"]',749.00,NULL,'[{\"name\":\"K\\u0131rm\\u0131z\\u0131\",\"hex\":\"#C8102E\"},{\"name\":\"Siyah\",\"hex\":\"#121212\"}]','[\"Standart\",\"B\\u00fcy\\u00fck\"]','Standart: 4 ürün, Büyük: 7 ürün (temsili içerik).','{\"K\\u0131rm\\u0131z\\u0131\":{\"front\":\"images\\/products\\/vs-mk-002\\/kirmizi-front.svg\",\"back\":\"images\\/products\\/vs-mk-002\\/kirmizi-back.svg\",\"detail\":\"images\\/products\\/vs-mk-002\\/kirmizi-detail.svg\"},\"Siyah\":{\"front\":\"images\\/products\\/vs-mk-002\\/siyah-front.svg\",\"back\":\"images\\/products\\/vs-mk-002\\/siyah-back.svg\",\"detail\":\"images\\/products\\/vs-mk-002\\/siyah-detail.svg\"}}','images/products/vs-mk-002/kirmizi-front.svg','tea',32,545,45,1,0,1,0,'DEMO','2026-11-30 01:47:12','2026-11-30 01:47:12');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(80) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES
(1,'store_name','VANSPOR STORE','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(2,'store_tagline','TARAFTARIN TUTKUSU, ŞEHRİN RUHU.','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(3,'hero_slogan','BU ŞEHRİN HİKÂYESİ, BİR TAKIMIN ÖTESİNDE.','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(4,'logo',NULL,'2026-11-30 01:47:12','2026-11-30 01:47:12'),
(5,'announcement','DEMO MAĞAZA · Gerçek satış yapılmaz · 750 TL üzeri siparişlerde kargo ücretsiz (örnek kampanya)','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(6,'contact_email','iletisim@ornek-vansporstore.test','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(7,'contact_phone','+90 432 000 00 00','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(8,'contact_address','İskele Cad. No:65, İpekyolu / Van (temsili adres)','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(9,'instagram','https://instagram.com/','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(10,'x','https://x.com/','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(11,'youtube','https://youtube.com/','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(12,'tiktok','https://tiktok.com/','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(13,'free_shipping_limit','750','2026-11-30 01:47:12','2026-11-30 01:47:12'),
(14,'shipping_fee','79.90','2026-11-30 01:47:12','2026-11-30 01:47:12');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

