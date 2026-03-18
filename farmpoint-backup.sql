-- MySQL dump 10.13  Distrib 8.4.8, for Linux (x86_64)
--
-- Host: localhost    Database: farmpoint
-- ------------------------------------------------------
-- Server version	8.4.8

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
INSERT INTO `cache` VALUES ('farmpoint-cache-40df9b06439caee594b9f52bf8df319c','i:1;',1773762075),('farmpoint-cache-40df9b06439caee594b9f52bf8df319c:timer','i:1773762075;',1773762075),('farmpoint-cache-88eee4bbffe399ab0c80828a21c857a9','i:1;',1773765475),('farmpoint-cache-88eee4bbffe399ab0c80828a21c857a9:timer','i:1773765475;',1773765475),('farmpoint-cache-admin@gmail.com|172.18.0.1','i:1;',1773762075),('farmpoint-cache-admin@gmail.com|172.18.0.1:timer','i:1773762075;',1773762075);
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
-- Table structure for table `farms`
--

DROP TABLE IF EXISTS `farms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `farms` (
  `farmId` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `userId` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`farmId`),
  KEY `farms_userid_foreign` (`userId`),
  CONSTRAINT `farms_userid_foreign` FOREIGN KEY (`userId`) REFERENCES `users` (`userId`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=121 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `farms`
--

LOCK TABLES `farms` WRITE;
/*!40000 ALTER TABLE `farms` DISABLE KEYS */;
INSERT INTO `farms` VALUES (106,'Farm 1','Seeded farm #1','/storage/pictures/farm.jpg',128,'2026-03-17 18:38:24','2026-03-17 18:38:24'),(107,'Farm 2','Seeded farm #2','/storage/pictures/farm.jpg',128,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(108,'Farm 3','Seeded farm #3','/storage/pictures/farm.jpg',133,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(109,'Farm 4','Seeded farm #4','/storage/pictures/farm.jpg',133,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(110,'Farm 5','Seeded farm #5','/storage/pictures/farm.jpg',128,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(111,'Farm 6','Seeded farm #6','/storage/pictures/farm.jpg',133,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(112,'Farm 7','Seeded farm #7','/storage/pictures/farm.jpg',133,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(113,'Farm 8','Seeded farm #8','/storage/pictures/farm.jpg',133,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(114,'Farm 9','Seeded farm #9','/storage/pictures/farm.jpg',132,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(115,'Farm 10','Seeded farm #10','/storage/pictures/farm.jpg',128,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(116,'Farm 11','Seeded farm #11','/storage/pictures/farm.jpg',132,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(117,'Farm 12','Seeded farm #12','/storage/pictures/farm.jpg',133,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(118,'Farm 13','Seeded farm #13','/storage/pictures/farm.jpg',128,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(119,'Farm 14','Seeded farm #14','/storage/pictures/farm.jpg',128,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(120,'Farm 15','Seeded farm #15','/storage/pictures/farm.jpg',132,'2026-03-17 18:38:25','2026-03-17 18:38:25');
/*!40000 ALTER TABLE `farms` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2025_08_14_170933_add_two_factor_columns_to_users_table',1),(5,'2026_03_17_080622_create_user_products_table',1),(6,'2026_03_17_080630_create_farms_table',1),(7,'2026_03_17_080637_create_products_table',1),(8,'2026_03_17_080647_create_ware_houses_table',1),(9,'2026_03_17_080659_create_product_types_table',1),(10,'2026_03_17_120000_add_cashier_columns_to_users_table',1),(11,'2026_03_17_210000_add_image_to_products_table',1),(12,'2026_03_17_210100_add_image_to_farms_table',1),(13,'2026_03_17_220200_add_inventory_foreign_keys',1),(14,'2026_03_17_125158_create_telegram_logs_table',2),(15,'2026_03_17_140829_telegram_orders_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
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
-- Table structure for table `product_types`
--

DROP TABLE IF EXISTS `product_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_types` (
  `productTypeId` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`productTypeId`)
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_types`
--

LOCK TABLES `product_types` WRITE;
/*!40000 ALTER TABLE `product_types` DISABLE KEYS */;
INSERT INTO `product_types` VALUES (1,'Wheat',NULL,'https://t3.ftcdn.net/jpg/06/15/58/00/360_F_615580094_pnLjKlDbEWinIV6fGsx2HfXYpcS5HjrH.jpg','2026-03-17 15:46:42','2026-03-17 15:46:42'),(2,'Cucumber',NULL,'https://img.freepik.com/premium-photo/cucumber-vegetable-isolated-white-background_42033-135.jpg','2026-03-17 15:46:42','2026-03-17 15:46:42'),(3,'Tomato',NULL,'https://t3.ftcdn.net/jpg/04/07/93/00/360_F_407930079_cUaIKu2X9rTstokJ1ohsIgkYsimvZnp1.jpg','2026-03-17 15:46:42','2026-03-17 15:46:42'),(4,'Corn',NULL,'https://media.istockphoto.com/id/841408966/photo/corn-on-the-cob-kernels-peeled-isolated-on-white-background.jpg?s=612x612&w=0&k=20&c=v76mGkmlRYhLo98AMVQbpCpYwDc-1OGv7pI96aHc8zA=','2026-03-17 15:46:42','2026-03-17 15:46:42'),(5,'Carrot',NULL,'https://t3.ftcdn.net/jpg/02/99/43/48/360_F_299434842_UF1e0k44KUpkdtAEu0XbbPVnTHFuRwAm.jpg','2026-03-17 15:46:42','2026-03-17 15:46:42'),(6,'Potato',NULL,'https://img.freepik.com/premium-photo/fresh-potatoes-isolated-white-background_33736-2512.jpg?w=360','2026-03-17 15:46:42','2026-03-17 15:46:42'),(7,'Lettuce',NULL,'https://img.freepik.com/premium-photo/green-oak-lettuce-white-background_403166-1772.jpg','2026-03-17 15:46:42','2026-03-17 15:46:42'),(8,'Spinach',NULL,'https://t3.ftcdn.net/jpg/02/32/37/90/360_F_232379006_tKm2eDwZJ2RQ8bq6AGlAjPa6FZy1GmN0.jpg','2026-03-17 15:46:42','2026-03-17 15:46:42'),(9,'Onion',NULL,'https://upload.wikimedia.org/wikipedia/commons/4/4d/Onion_white_background.jpg','2026-03-17 15:46:42','2026-03-17 15:46:42'),(10,'Pepper',NULL,'https://img.freepik.com/premium-photo/yellow-red-green-fresh-bell-pepper-white-background_36860-138.jpg','2026-03-17 15:46:42','2026-03-17 15:46:42'),(11,'Wheat',NULL,'https://t3.ftcdn.net/jpg/06/15/58/00/360_F_615580094_pnLjKlDbEWinIV6fGsx2HfXYpcS5HjrH.jpg','2026-03-17 16:24:18','2026-03-17 16:24:18'),(12,'Cucumber',NULL,'https://img.freepik.com/premium-photo/cucumber-vegetable-isolated-white-background_42033-135.jpg','2026-03-17 16:24:18','2026-03-17 16:24:18'),(13,'Tomato',NULL,'https://t3.ftcdn.net/jpg/04/07/93/00/360_F_407930079_cUaIKu2X9rTstokJ1ohsIgkYsimvZnp1.jpg','2026-03-17 16:24:18','2026-03-17 16:24:18'),(14,'Corn',NULL,'https://media.istockphoto.com/id/841408966/photo/corn-on-the-cob-kernels-peeled-isolated-on-white-background.jpg?s=612x612&w=0&k=20&c=v76mGkmlRYhLo98AMVQbpCpYwDc-1OGv7pI96aHc8zA=','2026-03-17 16:24:18','2026-03-17 16:24:18'),(15,'Carrot',NULL,'https://t3.ftcdn.net/jpg/02/99/43/48/360_F_299434842_UF1e0k44KUpkdtAEu0XbbPVnTHFuRwAm.jpg','2026-03-17 16:24:18','2026-03-17 16:24:18'),(16,'Potato',NULL,'https://img.freepik.com/premium-photo/fresh-potatoes-isolated-white-background_33736-2512.jpg?w=360','2026-03-17 16:24:18','2026-03-17 16:24:18'),(17,'Lettuce',NULL,'https://img.freepik.com/premium-photo/green-oak-lettuce-white-background_403166-1772.jpg','2026-03-17 16:24:18','2026-03-17 16:24:18'),(18,'Spinach',NULL,'https://t3.ftcdn.net/jpg/02/32/37/90/360_F_232379006_tKm2eDwZJ2RQ8bq6AGlAjPa6FZy1GmN0.jpg','2026-03-17 16:24:18','2026-03-17 16:24:18'),(19,'Onion',NULL,'https://upload.wikimedia.org/wikipedia/commons/4/4d/Onion_white_background.jpg','2026-03-17 16:24:18','2026-03-17 16:24:18'),(20,'Pepper',NULL,'https://img.freepik.com/premium-photo/yellow-red-green-fresh-bell-pepper-white-background_36860-138.jpg','2026-03-17 16:24:18','2026-03-17 16:24:18'),(21,'Wheat',NULL,'https://t3.ftcdn.net/jpg/06/15/58/00/360_F_615580094_pnLjKlDbEWinIV6fGsx2HfXYpcS5HjrH.jpg','2026-03-17 16:27:52','2026-03-17 16:27:52'),(22,'Cucumber',NULL,'https://img.freepik.com/premium-photo/cucumber-vegetable-isolated-white-background_42033-135.jpg','2026-03-17 16:27:52','2026-03-17 16:27:52'),(23,'Tomato',NULL,'https://t3.ftcdn.net/jpg/04/07/93/00/360_F_407930079_cUaIKu2X9rTstokJ1ohsIgkYsimvZnp1.jpg','2026-03-17 16:27:52','2026-03-17 16:27:52'),(24,'Corn',NULL,'https://media.istockphoto.com/id/841408966/photo/corn-on-the-cob-kernels-peeled-isolated-on-white-background.jpg?s=612x612&w=0&k=20&c=v76mGkmlRYhLo98AMVQbpCpYwDc-1OGv7pI96aHc8zA=','2026-03-17 16:27:52','2026-03-17 16:27:52'),(25,'Carrot',NULL,'https://t3.ftcdn.net/jpg/02/99/43/48/360_F_299434842_UF1e0k44KUpkdtAEu0XbbPVnTHFuRwAm.jpg','2026-03-17 16:27:52','2026-03-17 16:27:52'),(26,'Potato',NULL,'https://img.freepik.com/premium-photo/fresh-potatoes-isolated-white-background_33736-2512.jpg?w=360','2026-03-17 16:27:52','2026-03-17 16:27:52'),(27,'Lettuce',NULL,'https://img.freepik.com/premium-photo/green-oak-lettuce-white-background_403166-1772.jpg','2026-03-17 16:27:52','2026-03-17 16:27:52'),(28,'Spinach',NULL,'https://t3.ftcdn.net/jpg/02/32/37/90/360_F_232379006_tKm2eDwZJ2RQ8bq6AGlAjPa6FZy1GmN0.jpg','2026-03-17 16:27:52','2026-03-17 16:27:52'),(29,'Onion',NULL,'https://upload.wikimedia.org/wikipedia/commons/4/4d/Onion_white_background.jpg','2026-03-17 16:27:52','2026-03-17 16:27:52'),(30,'Pepper',NULL,'https://img.freepik.com/premium-photo/yellow-red-green-fresh-bell-pepper-white-background_36860-138.jpg','2026-03-17 16:27:52','2026-03-17 16:27:52'),(31,'Wheat',NULL,'https://t3.ftcdn.net/jpg/06/15/58/00/360_F_615580094_pnLjKlDbEWinIV6fGsx2HfXYpcS5HjrH.jpg','2026-03-17 16:31:07','2026-03-17 16:31:07'),(32,'Cucumber',NULL,'https://img.freepik.com/premium-photo/cucumber-vegetable-isolated-white-background_42033-135.jpg','2026-03-17 16:31:07','2026-03-17 16:31:07'),(33,'Tomato',NULL,'https://t3.ftcdn.net/jpg/04/07/93/00/360_F_407930079_cUaIKu2X9rTstokJ1ohsIgkYsimvZnp1.jpg','2026-03-17 16:31:07','2026-03-17 16:31:07'),(34,'Corn',NULL,'https://media.istockphoto.com/id/841408966/photo/corn-on-the-cob-kernels-peeled-isolated-on-white-background.jpg?s=612x612&w=0&k=20&c=v76mGkmlRYhLo98AMVQbpCpYwDc-1OGv7pI96aHc8zA=','2026-03-17 16:31:07','2026-03-17 16:31:07'),(35,'Carrot',NULL,'https://t3.ftcdn.net/jpg/02/99/43/48/360_F_299434842_UF1e0k44KUpkdtAEu0XbbPVnTHFuRwAm.jpg','2026-03-17 16:31:07','2026-03-17 16:31:07'),(36,'Potato',NULL,'https://img.freepik.com/premium-photo/fresh-potatoes-isolated-white-background_33736-2512.jpg?w=360','2026-03-17 16:31:07','2026-03-17 16:31:07'),(37,'Lettuce',NULL,'https://img.freepik.com/premium-photo/green-oak-lettuce-white-background_403166-1772.jpg','2026-03-17 16:31:07','2026-03-17 16:31:07'),(38,'Spinach',NULL,'https://t3.ftcdn.net/jpg/02/32/37/90/360_F_232379006_tKm2eDwZJ2RQ8bq6AGlAjPa6FZy1GmN0.jpg','2026-03-17 16:31:07','2026-03-17 16:31:07'),(39,'Onion',NULL,'https://upload.wikimedia.org/wikipedia/commons/4/4d/Onion_white_background.jpg','2026-03-17 16:31:07','2026-03-17 16:31:07'),(40,'Pepper',NULL,'https://img.freepik.com/premium-photo/yellow-red-green-fresh-bell-pepper-white-background_36860-138.jpg','2026-03-17 16:31:07','2026-03-17 16:31:07'),(41,'Wheat',NULL,'https://t3.ftcdn.net/jpg/06/15/58/00/360_F_615580094_pnLjKlDbEWinIV6fGsx2HfXYpcS5HjrH.jpg','2026-03-17 18:38:12','2026-03-17 18:38:12'),(42,'Cucumber',NULL,'https://img.freepik.com/premium-photo/cucumber-vegetable-isolated-white-background_42033-135.jpg','2026-03-17 18:38:12','2026-03-17 18:38:12'),(43,'Tomato',NULL,'https://t3.ftcdn.net/jpg/04/07/93/00/360_F_407930079_cUaIKu2X9rTstokJ1ohsIgkYsimvZnp1.jpg','2026-03-17 18:38:12','2026-03-17 18:38:12'),(44,'Corn',NULL,'https://media.istockphoto.com/id/841408966/photo/corn-on-the-cob-kernels-peeled-isolated-on-white-background.jpg?s=612x612&w=0&k=20&c=v76mGkmlRYhLo98AMVQbpCpYwDc-1OGv7pI96aHc8zA=','2026-03-17 18:38:12','2026-03-17 18:38:12'),(45,'Carrot',NULL,'https://t3.ftcdn.net/jpg/02/99/43/48/360_F_299434842_UF1e0k44KUpkdtAEu0XbbPVnTHFuRwAm.jpg','2026-03-17 18:38:12','2026-03-17 18:38:12'),(46,'Potato',NULL,'https://img.freepik.com/premium-photo/fresh-potatoes-isolated-white-background_33736-2512.jpg?w=360','2026-03-17 18:38:12','2026-03-17 18:38:12'),(47,'Lettuce',NULL,'https://img.freepik.com/premium-photo/green-oak-lettuce-white-background_403166-1772.jpg','2026-03-17 18:38:12','2026-03-17 18:38:12'),(48,'Spinach',NULL,'https://t3.ftcdn.net/jpg/02/32/37/90/360_F_232379006_tKm2eDwZJ2RQ8bq6AGlAjPa6FZy1GmN0.jpg','2026-03-17 18:38:12','2026-03-17 18:38:12'),(49,'Onion',NULL,'https://upload.wikimedia.org/wikipedia/commons/4/4d/Onion_white_background.jpg','2026-03-17 18:38:12','2026-03-17 18:38:12'),(50,'Pepper',NULL,'https://img.freepik.com/premium-photo/yellow-red-green-fresh-bell-pepper-white-background_36860-138.jpg','2026-03-17 18:38:12','2026-03-17 18:38:12'),(51,'Wheat',NULL,'https://t3.ftcdn.net/jpg/06/15/58/00/360_F_615580094_pnLjKlDbEWinIV6fGsx2HfXYpcS5HjrH.jpg','2026-03-17 18:38:24','2026-03-17 18:38:24'),(52,'Cucumber',NULL,'https://img.freepik.com/premium-photo/cucumber-vegetable-isolated-white-background_42033-135.jpg','2026-03-17 18:38:24','2026-03-17 18:38:24'),(53,'Tomato',NULL,'https://t3.ftcdn.net/jpg/04/07/93/00/360_F_407930079_cUaIKu2X9rTstokJ1ohsIgkYsimvZnp1.jpg','2026-03-17 18:38:24','2026-03-17 18:38:24'),(54,'Corn',NULL,'https://media.istockphoto.com/id/841408966/photo/corn-on-the-cob-kernels-peeled-isolated-on-white-background.jpg?s=612x612&w=0&k=20&c=v76mGkmlRYhLo98AMVQbpCpYwDc-1OGv7pI96aHc8zA=','2026-03-17 18:38:24','2026-03-17 18:38:24'),(55,'Carrot',NULL,'https://t3.ftcdn.net/jpg/02/99/43/48/360_F_299434842_UF1e0k44KUpkdtAEu0XbbPVnTHFuRwAm.jpg','2026-03-17 18:38:24','2026-03-17 18:38:24'),(56,'Potato',NULL,'https://img.freepik.com/premium-photo/fresh-potatoes-isolated-white-background_33736-2512.jpg?w=360','2026-03-17 18:38:24','2026-03-17 18:38:24'),(57,'Lettuce',NULL,'https://img.freepik.com/premium-photo/green-oak-lettuce-white-background_403166-1772.jpg','2026-03-17 18:38:24','2026-03-17 18:38:24'),(58,'Spinach',NULL,'https://t3.ftcdn.net/jpg/02/32/37/90/360_F_232379006_tKm2eDwZJ2RQ8bq6AGlAjPa6FZy1GmN0.jpg','2026-03-17 18:38:24','2026-03-17 18:38:24'),(59,'Onion',NULL,'https://upload.wikimedia.org/wikipedia/commons/4/4d/Onion_white_background.jpg','2026-03-17 18:38:24','2026-03-17 18:38:24'),(60,'Pepper',NULL,'https://img.freepik.com/premium-photo/yellow-red-green-fresh-bell-pepper-white-background_36860-138.jpg','2026-03-17 18:38:24','2026-03-17 18:38:24');
/*!40000 ALTER TABLE `product_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `productId` bigint unsigned NOT NULL AUTO_INCREMENT,
  `price` double NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dateBoughtIn` datetime DEFAULT NULL,
  `expiryDate` date DEFAULT NULL,
  `productTypeId` bigint unsigned NOT NULL,
  `wareHouseId` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`productId`),
  KEY `products_producttypeid_index` (`productTypeId`),
  KEY `products_warehouseid_index` (`wareHouseId`),
  CONSTRAINT `products_producttypeid_foreign` FOREIGN KEY (`productTypeId`) REFERENCES `product_types` (`productTypeId`) ON DELETE RESTRICT,
  CONSTRAINT `products_warehouseid_foreign` FOREIGN KEY (`wareHouseId`) REFERENCES `warehouses` (`wareHouseId`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (51,25,'Seeded product #1',NULL,'2026-03-16 18:38:25','2026-04-21',22,7,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(52,12,'Seeded product #2',NULL,'2026-03-15 18:38:25','2026-04-26',47,12,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(53,27,'Seeded product #3',NULL,'2026-03-14 18:38:25','2026-05-01',24,1,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(54,38,'Seeded product #4',NULL,'2026-03-13 18:38:25','2026-05-06',35,7,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(55,39,'Seeded product #5',NULL,'2026-03-12 18:38:25','2026-05-11',35,10,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(56,24,'Seeded product #6',NULL,'2026-03-11 18:38:25','2026-05-16',1,5,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(57,21,'Seeded product #7',NULL,'2026-03-10 18:38:25','2026-05-21',13,6,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(58,16,'Seeded product #8',NULL,'2026-03-09 18:38:25','2026-05-26',24,4,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(59,17,'Seeded product #9',NULL,'2026-03-08 18:38:25','2026-05-31',27,1,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(60,9,'Seeded product #10',NULL,'2026-03-07 18:38:25','2026-06-05',7,10,'2026-03-17 18:38:25','2026-03-17 18:38:25');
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
INSERT INTO `sessions` VALUES ('4HMeQvgpGQjylAT7RhsxhA59lUlfuHvW2CY2rBU3',NULL,'172.18.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; nl-BE) WindowsPowerShell/5.1.26100.7920','YTozOntzOjY6Il90b2tlbiI7czo0MDoiOFF5ZEk5SlVneDR4SHk0d2VTTlBYcjI0MVdGTWtyU0FZcjN6ZVg3MyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly9sb2NhbGhvc3QiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1773762553),('7V0Act93YCyZwh77W488ex8xkNG6rbnLcvqHo0fY',NULL,'172.18.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; nl-BE) WindowsPowerShell/5.1.26100.7920','YTozOntzOjY6Il90b2tlbiI7czo0MDoic2pXOTNVNDk1bWpFRHpkMEg1QnVIT0Z3WTZ0enh1R2RnMVI5NW4zSCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly9sb2NhbGhvc3QiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1773761891),('C2LX3zlGYYEeUb3sQ1naafU0zlBBSG3b4AYZnmTw',NULL,'172.18.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; nl-BE) WindowsPowerShell/5.1.26100.7920','YTozOntzOjY6Il90b2tlbiI7czo0MDoiWDN1R0VSelFNUWRxZ0RkTEFyV2J2ZERHR0thV0NGdzRkVGNNcmg1dCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly9sb2NhbGhvc3QiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1773763888),('cby3Ou1E0Nn6kAiOFDuoYnvpVw7fyKkjFLfasNRh',NULL,'172.18.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; nl-BE) WindowsPowerShell/5.1.26100.7920','YTozOntzOjY6Il90b2tlbiI7czo0MDoic0VYYk05aWtzam5yNGRRbmtmVlNVYjM1a3hwUHFxUkxMSEEzT0hkQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly9sb2NhbGhvc3QiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1773761814),('FUY9WbSOHBexqSU5l3vPV5xdjETZnFe5oizYR79T',NULL,'127.0.0.1','curl/8.14.1','YTozOntzOjY6Il90b2tlbiI7czo0MDoiZThGUW5ib1hXQ29CN2xaUXRxRTNjdXVmZW1xUHhaVE56ZEdUWkpKMCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly8xMjcuMC4wLjEiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1773761800),('kVJZyRE4JVRF27s74KxojqEGxUTtnyb94sIJjY5F',NULL,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:148.0) Gecko/20100101 Firefox/148.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiZm1MMHJ1b0N3V2VFa0xpV1dMOG5zWk9WU1MybE9HUm9zM05NYUk5WCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly9sb2NhbGhvc3QiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1773772721),('rdhcejtsLFjZbhJU7HcYOd4SvnSAXxMEP4VBHYlJ',NULL,'172.18.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; nl-BE) WindowsPowerShell/5.1.26100.7920','YTozOntzOjY6Il90b2tlbiI7czo0MDoiYVg3dUI2VjlJejJrWVhGY0MxRnlDWGs5aVJRRmZINWNmVkgxQ2FYRyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly9sb2NhbGhvc3QiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1773762404),('vT0BT5Y3bgVFJQuYQWdnWfQjzfdcFOuufHaXXpl7',NULL,'172.18.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; nl-BE) WindowsPowerShell/5.1.26100.7920','YTozOntzOjY6Il90b2tlbiI7czo0MDoiM0VaVkQwTTFONnViUzlXazRDSkJXTjEwVmtGaWQ0ejRlMWkzN0JtViI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly9sb2NhbGhvc3QiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1773763800),('Yilo2Wzkvd1KDzbHtoMs88cqPytNIUefBAkAxXq5',113,'172.18.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:148.0) Gecko/20100101 Firefox/148.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoidnc3WU5aczI5dEVlMHpYTFhKQWk1V0FsSVJaamc2NWFFODl2S1U0NyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MTY6Imh0dHA6Ly9sb2NhbGhvc3QiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjExMzt9',1773765470);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `telegram_logs`
--

DROP TABLE IF EXISTS `telegram_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `telegram_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `telegram_logs`
--

LOCK TABLES `telegram_logs` WRITE;
/*!40000 ALTER TABLE `telegram_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `telegram_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `telegram_orders`
--

DROP TABLE IF EXISTS `telegram_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `telegram_orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `telegram_user_id` bigint unsigned DEFAULT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `item` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `command` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'buy',
  `chat_id` bigint unsigned DEFAULT NULL,
  `message_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `telegram_orders_item_index` (`item`),
  KEY `telegram_orders_telegram_user_id_index` (`telegram_user_id`),
  KEY `telegram_orders_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `telegram_orders`
--

LOCK TABLES `telegram_orders` WRITE;
/*!40000 ALTER TABLE `telegram_orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `telegram_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_products`
--

DROP TABLE IF EXISTS `user_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_products` (
  `userProductId` bigint unsigned NOT NULL AUTO_INCREMENT,
  `purchaseDate` date DEFAULT NULL,
  `isPurchase` tinyint(1) NOT NULL DEFAULT '0',
  `userId` bigint unsigned NOT NULL,
  `productId` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`userProductId`),
  KEY `user_products_userid_foreign` (`userId`),
  KEY `user_products_productid_index` (`productId`),
  CONSTRAINT `user_products_productid_foreign` FOREIGN KEY (`productId`) REFERENCES `products` (`productId`) ON DELETE SET NULL,
  CONSTRAINT `user_products_userid_foreign` FOREIGN KEY (`userId`) REFERENCES `users` (`userId`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=91 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_products`
--

LOCK TABLES `user_products` WRITE;
/*!40000 ALTER TABLE `user_products` DISABLE KEYS */;
INSERT INTO `user_products` VALUES (76,NULL,0,128,51,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(77,NULL,0,133,52,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(78,NULL,0,132,53,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(79,NULL,0,128,54,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(80,NULL,0,133,55,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(81,NULL,0,132,56,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(82,NULL,0,128,57,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(83,NULL,0,132,58,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(84,NULL,0,133,59,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(85,NULL,0,128,60,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(86,'2026-03-17',1,127,55,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(87,'2026-03-17',1,129,51,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(88,'2026-03-17',1,129,57,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(89,'2026-03-17',1,130,52,'2026-03-17 18:38:25','2026-03-17 18:38:25'),(90,'2026-03-17',1,127,58,'2026-03-17 18:38:25','2026-03-17 18:38:25');
/*!40000 ALTER TABLE `user_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `userId` bigint unsigned NOT NULL AUTO_INCREMENT,
  `userName` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `isAdmin` tinyint(1) NOT NULL DEFAULT '0',
  `isFarmer` tinyint(1) NOT NULL DEFAULT '0',
  `phoneNumber` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `userNameTelegram` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `stripe_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pm_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pm_last_four` varchar(4) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trial_ends_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`userId`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_stripe_id_index` (`stripe_id`)
) ENGINE=InnoDB AUTO_INCREMENT=134 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (127,'Admin','admin@example.com','$2y$12$93suje0pkUoSH7.JM2eC2O1G/tqRf1qGHflKT5O3Tj/LZCxrBxsy6',NULL,NULL,NULL,1,0,'0123456789','@admin_farmpoint',NULL,NULL,'2026-03-17 18:38:24','2026-03-17 18:38:24',NULL,NULL,NULL,NULL),(128,'Seller',NULL,NULL,NULL,NULL,NULL,0,1,'0123456788','@seller_farmpoint',NULL,NULL,'2026-03-17 18:38:24','2026-03-17 18:38:24',NULL,NULL,NULL,NULL),(129,'User','user@example.com','$2y$12$AU8qFkrczaxtYw3kbAL6w.IIQtXYSseJAdqoxU1mjJoynN9em4mOG',NULL,NULL,NULL,0,0,'0123456788',NULL,NULL,NULL,'2026-03-17 18:38:24','2026-03-17 18:38:24',NULL,NULL,NULL,NULL),(130,'Buyer One','buyer1@example.com','$2y$12$z1aCCSOrWPdUkCDKXcu52Ojj2slWPgMvlIKLOQnEaefmNXpfarTme',NULL,NULL,NULL,0,0,'0123456701',NULL,NULL,NULL,'2026-03-17 18:38:24','2026-03-17 18:38:24',NULL,NULL,NULL,NULL),(131,'Buyer Two','buyer2@example.com','$2y$12$IqPruhA3fYQQ.fG/OriSruapARrkdd1aZwyDQnu1/nBkhk6qwSoG.',NULL,NULL,NULL,0,0,'0123456702',NULL,NULL,NULL,'2026-03-17 18:38:24','2026-03-17 18:38:24',NULL,NULL,NULL,NULL),(132,'Farmer One',NULL,NULL,NULL,NULL,NULL,0,1,NULL,'@farmer_one',NULL,NULL,'2026-03-17 18:38:24','2026-03-17 18:38:24',NULL,NULL,NULL,NULL),(133,'Farmer Two',NULL,NULL,NULL,NULL,NULL,0,1,NULL,'@farmer_two',NULL,NULL,'2026-03-17 18:38:24','2026-03-17 18:38:24',NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `warehouses`
--

DROP TABLE IF EXISTS `warehouses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `warehouses` (
  `wareHouseId` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`wareHouseId`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `warehouses`
--

LOCK TABLES `warehouses` WRITE;
/*!40000 ALTER TABLE `warehouses` DISABLE KEYS */;
INSERT INTO `warehouses` VALUES (1,'Main Warehouse Kigali','Primary storage facility','Kigali','2026-03-17 15:46:42','2026-03-17 15:46:42'),(2,'Secondary Warehouse Nairobi','Secondary storage facility','Nairobi','2026-03-17 15:46:42','2026-03-17 15:46:42'),(3,'Main Warehouse Kigali','Primary storage facility','Kigali','2026-03-17 16:24:18','2026-03-17 16:24:18'),(4,'Secondary Warehouse Nairobi','Secondary storage facility','Nairobi','2026-03-17 16:24:18','2026-03-17 16:24:18'),(5,'Main Warehouse Kigali','Primary storage facility','Kigali','2026-03-17 16:27:52','2026-03-17 16:27:52'),(6,'Secondary Warehouse Nairobi','Secondary storage facility','Nairobi','2026-03-17 16:27:52','2026-03-17 16:27:52'),(7,'Main Warehouse Kigali','Primary storage facility','Kigali','2026-03-17 16:31:07','2026-03-17 16:31:07'),(8,'Secondary Warehouse Nairobi','Secondary storage facility','Nairobi','2026-03-17 16:31:07','2026-03-17 16:31:07'),(9,'Main Warehouse Kigali','Primary storage facility','Kigali','2026-03-17 18:38:12','2026-03-17 18:38:12'),(10,'Secondary Warehouse Nairobi','Secondary storage facility','Nairobi','2026-03-17 18:38:12','2026-03-17 18:38:12'),(11,'Main Warehouse Kigali','Primary storage facility','Kigali','2026-03-17 18:38:24','2026-03-17 18:38:24'),(12,'Secondary Warehouse Nairobi','Secondary storage facility','Nairobi','2026-03-17 18:38:24','2026-03-17 18:38:24');
/*!40000 ALTER TABLE `warehouses` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-03-18 15:39:42
