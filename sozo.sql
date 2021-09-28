-- MySQL dump 10.13  Distrib 8.0.14, for macos10.14 (x86_64)
--
-- Host: localhost    Database: sozo-financial-master
-- ------------------------------------------------------
-- Server version	8.0.14

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
 SET NAMES utf8mb4 ;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `business`
--

DROP TABLE IF EXISTS `business`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `business` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone2` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `registration_number` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tax_payers_no` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `about` text COLLATE utf8mb4_unicode_ci,
  `country` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `town` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','suspended','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `post_box` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `business_type` int(11) NOT NULL,
  `logged_by` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `business`
--

LOCK TABLES `business` WRITE;
/*!40000 ALTER TABLE `business` DISABLE KEYS */;
INSERT INTO `business` VALUES (1,'Laravel','Laravel','http://localhost','admin@gmail.com','67777777',NULL,'Molyko Buea',NULL,NULL,'http://localhost/assets/images/logo-light.png','$2y$10$4tjNzZKqp5EUdRGaGsFiteAAr6ZuMDTh3uw0A.G.0ZyYivpo9Ny',NULL,NULL,NULL,NULL,'active',NULL,1,1,'2006-10-09 00:11:49','2021-09-17 15:19:26'),(2,'Kingsly Group of Businesses',NULL,'asdfasfkaj.caom','kingsly@gmail.com','343434343','322323232','Cameroon','223kk23','lask444','VmoRj2asvj24DXCpx1ynOL736ulBOWngeASgYiK0.png','$2y$10$GKI87wgwHhc0qWWjnzCeakRF3ClGX1TzJTbttoe6AM3Th30Ux0a',NULL,NULL,NULL,NULL,'active',NULL,1,2,'2021-09-17 15:05:23','2021-09-17 15:19:37'),(3,'Another Organization','Aorg','asdjklfdsfas.sad','aksdjk2asldk@lasd.sad','34343434','2334232323','bueatown','asdlkf22','laksdj333','iybU2iDXMT0rquSIZwkFGRKN70rbHpfO4v4DsV8U.png','$2y$10$Ih03KDoFGYiCmhXuIZm6e8RXKdlv3QkzknMZYgGjCJphE1yjmta','klaejdsfkjadfasdlas lasdfklasdfklsaflk',NULL,NULL,NULL,'active',NULL,1,2,'2021-09-17 15:17:15','2021-09-17 15:19:44'),(4,'POS organisation','posorgt','kasjdfks.acs','jklasdjfl@aldskfal.ssd','34342334','23223343243','jdsakjflkads ad buea','djafksd4443s','lskad444','r66V7TWX9gE1EWWzTV6KmjlKQ4PPwSSzMm9M6pOL.png','$2y$10$lWc.EdiFabkfDKj5zNwT7uQ.5hwE7apEjm5yprMWgAforw8F.l5Ii','laksdfjklasjflksd',NULL,NULL,NULL,'active',NULL,2,2,'2021-09-17 15:18:48','2021-09-24 10:33:54');
/*!40000 ALTER TABLE `business` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `business_types`
--

DROP TABLE IF EXISTS `business_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `business_types` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logged_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `business_types`
--

LOCK TABLES `business_types` WRITE;
/*!40000 ALTER TABLE `business_types` DISABLE KEYS */;
INSERT INTO `business_types` VALUES (1,'Organisation',1,'2006-04-17 07:21:44','1970-02-13 07:53:50'),(2,'Shop',1,'1977-10-27 09:29:13','1984-06-10 01:21:20');
/*!40000 ALTER TABLE `business_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `business_users`
--

DROP TABLE IF EXISTS `business_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `business_users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `business_id` int(11) NOT NULL,
  `status` enum('active','suspended','unconfirmed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `logged_by` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `business_users`
--

LOCK TABLES `business_users` WRITE;
/*!40000 ALTER TABLE `business_users` DISABLE KEYS */;
INSERT INTO `business_users` VALUES (1,1,1,'active',1,'2008-02-07 03:55:47','1989-12-28 02:26:47'),(2,2,2,'active',NULL,'2021-09-17 15:05:23','2021-09-17 15:05:23'),(3,2,3,'active',NULL,'2021-09-17 15:17:15','2021-09-17 15:17:15'),(4,2,4,'active',NULL,'2021-09-17 15:18:48','2021-09-17 15:18:48');
/*!40000 ALTER TABLE `business_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `business_users_role`
--

DROP TABLE IF EXISTS `business_users_role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `business_users_role` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `business_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `business_users_role`
--

LOCK TABLES `business_users_role` WRITE;
/*!40000 ALTER TABLE `business_users_role` DISABLE KEYS */;
INSERT INTO `business_users_role` VALUES (1,1,1,1,NULL,NULL),(2,2,2,3,'2021-09-17 15:05:23','2021-09-17 15:05:23'),(3,2,3,4,'2021-09-17 15:17:15','2021-09-17 15:17:15'),(4,2,4,5,'2021-09-17 15:18:48','2021-09-17 15:18:48');
/*!40000 ALTER TABLE `business_users_role` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_fr` text COLLATE utf8mb4_unicode_ci,
  `description_fr` text COLLATE utf8mb4_unicode_ci,
  `business_id` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `type` enum('income','expense','product') COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logged_by` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'computers',NULL,NULL,'4','$2y$10$57KLczoQA3fbgbNxQVW65ebnYyELatoARG00U84rAMblyBGqQQS2',NULL,'product',NULL,2,'2021-09-17 15:31:49','2021-09-17 15:31:49'),(2,'Beans',NULL,NULL,'4','$2y$10$tvV7Ixq0dsFFd4j07AjTp.X1AEumZy1lSlfSGMPieha5PvdEQXi8a',NULL,'product',NULL,2,'2021-09-17 15:33:06','2021-09-17 15:33:06');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `defects`
--

DROP TABLE IF EXISTS `defects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `defects` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `shop_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `defects`
--

LOCK TABLES `defects` WRITE;
/*!40000 ALTER TABLE `defects` DISABLE KEYS */;
INSERT INTO `defects` VALUES (1,4,2,'$2y$10$rVKoRez38VS2QVNAK2hLiO85dHlD92ZEGPFXr12qw3mPcY3nfL4y',600,'2021-09-21 04:03:35','2021-09-21 04:03:35');
/*!40000 ALTER TABLE `defects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `defects_products`
--

DROP TABLE IF EXISTS `defects_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `defects_products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `defect_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `defects_products`
--

LOCK TABLES `defects_products` WRITE;
/*!40000 ALTER TABLE `defects_products` DISABLE KEYS */;
INSERT INTO `defects_products` VALUES (1,1,1,1,600,'2021-09-21 04:03:35','2021-09-21 04:03:35');
/*!40000 ALTER TABLE `defects_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `expenses`
--

DROP TABLE IF EXISTS `expenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `expenses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `expenses_category` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `business_id` int(11) NOT NULL,
  `logged_by` int(11) NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('spent','cancelled','pending','suspended') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'spent',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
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
 SET character_set_client = utf8mb4 ;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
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
-- Table structure for table `income`
--

DROP TABLE IF EXISTS `income`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `income` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `income_category` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `business_id` int(11) NOT NULL,
  `logged_by` int(11) NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `income`
--

LOCK TABLES `income` WRITE;
/*!40000 ALTER TABLE `income` DISABLE KEYS */;
/*!40000 ALTER TABLE `income` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invitations`
--

DROP TABLE IF EXISTS `invitations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `invitations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `sender_id` int(10) unsigned NOT NULL,
  `business_id` int(10) unsigned NOT NULL,
  `role_id` int(10) unsigned NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invitations`
--

LOCK TABLES `invitations` WRITE;
/*!40000 ALTER TABLE `invitations` DISABLE KEYS */;
/*!40000 ALTER TABLE `invitations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2019_08_03_075823_sales',1),(4,'2019_08_03_075852_purchase',1),(5,'2019_08_03_075950_categories',1),(6,'2019_08_03_080000_shop_products',1),(7,'2019_08_03_103215_sales-item',1),(8,'2019_08_03_103341_purchase-item',1),(9,'2019_08_19_000000_create_failed_jobs_table',1),(10,'2020_04_17_092407_create_buisness_table',1),(11,'2020_04_17_092501_create_buisness_types_table',1),(12,'2020_04_17_092521_create_buisness_users_table',1),(13,'2020_04_17_092543_create_buisness_users_role_table',1),(14,'2020_04_17_092708_create_income_table',1),(15,'2020_04_17_092750_create_expenses_table',1),(16,'2020_04_17_093015_create_permission_table',1),(17,'2020_04_17_093106_create_permission_group_table',1),(18,'2020_04_17_093201_create_user_activation_table',1),(19,'2020_04_17_093230_create_roles_table',1),(20,'2020_04_17_093255_create_role_permission_table',1),(21,'2020_05_03_011516_create_users_permissions_table',1),(22,'2020_05_11_000057_create_invitations_table',1),(23,'2020_05_27_075217_create_transaction_types_table',1),(24,'2020_05_27_075240_create_transactions_table',1),(25,'2020_06_17_143127_create_product_types_table',1),(26,'2020_10_27_060558_create_defects_table',1),(27,'2020_10_27_060638_create_defects_products_table',1),(28,'2021_01_20_234839_update_income_expenses_table',1),(32,'2021_09_21_121732_create_notifications_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint(20) unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES ('0ba6175e-e3a6-48d2-8c2a-c35925796d78','App\\Notifications\\ProductFinish','App\\User',2,'{\"notification_type\":\"finish\",\"message_content\":\"koki bean from POS organisation is left with 0 Please Re-Purchase\",\"link\":\"http:\\/\\/192.168.43.57:8000\\/pos\\/products\\/$2y$10$riX7QxhYL6FRfWdTRprKpu5smTrQeLw1sCcBvFoM48QJvTRujm4XC\"}','2021-09-27 15:34:16','2021-09-24 11:12:02','2021-09-27 15:34:16'),('147d19d1-6ad7-4413-98cf-2536619f1504','App\\Notifications\\ProductFinish','App\\User',2,'{\"notification_type\":\"finish\",\"message_content\":\"White Bean from POS organisation is left with 1 Please Re-Purchase\",\"link\":\"http:\\/\\/192.168.43.57:8000\\/pos\\/products\\/$2y$10$ELydqrrJSfUcdby7hve84ewWfpAfOsCJulIC71KOnrOtNQdl903li\"}','2021-09-27 15:34:16','2021-09-24 11:04:33','2021-09-27 15:34:16'),('328c58a4-35a3-4de7-aab4-b265006359fc','App\\Notifications\\ProductExpired','App\\User',2,'{\"notification_type\":\"expired\",\"message_content\":\"koki bean expires 1 week from now on the 10\\/05\\/2021 belonging to POS organisation POS\",\"link\":\"http:\\/\\/localhost:8000\\/pos\\/products\\/$2y$10$riX7QxhYL6FRfWdTRprKpu5smTrQeLw1sCcBvFoM48QJvTRujm4XC\"}','2021-09-22 15:09:41','2021-09-22 15:00:11','2021-09-22 15:09:41'),('341a7fbc-0665-439e-a5e1-ccfdb6e01178','App\\Notifications\\ProductFinish','App\\User',2,'{\"notification_type\":\"finish\",\"message_content\":\"nice beans from POS organisation is left with 0 Please Re-Purchase\",\"link\":\"http:\\/\\/localhost\\/pos\\/products\\/$2y$10$Jw6fgLjNCfIm5FdTIf6SWOW1bvZX4g726LF.cLLdTUS534mNh0PDi\"}','2021-09-22 15:09:41','2021-09-22 14:06:12','2021-09-22 15:09:41'),('4de66022-da99-4a52-9c16-3d0db9b15c9c','App\\Notifications\\ProductFinish','App\\User',2,'{\"notification_type\":\"finish\",\"message_content\":\"White Bean from POS organisation is left with 1 Please Re-Purchase\",\"link\":\"http:\\/\\/192.168.43.57:8000\\/pos\\/products\\/$2y$10$ELydqrrJSfUcdby7hve84ewWfpAfOsCJulIC71KOnrOtNQdl903li\"}','2021-09-27 15:34:16','2021-09-24 11:11:47','2021-09-27 15:34:16'),('689bc3e5-60ca-40cf-8180-a5ef32dad734','App\\Notifications\\ProductExpired','App\\User',2,'{\"notification_type\":\"expired\",\"message_content\":\"koki bean expires 1 week from now on the 10\\/05\\/2021 belonging to POS organisation POS\",\"link\":\"http:\\/\\/localhost:8000\\/pos\\/products\\/$2y$10$riX7QxhYL6FRfWdTRprKpu5smTrQeLw1sCcBvFoM48QJvTRujm4XC\"}','2021-09-22 14:52:54','2021-09-22 14:41:13','2021-09-22 14:52:54'),('793bca6d-b85b-4b32-8cb2-baf558118d87','App\\Notifications\\ProductExpired','App\\User',2,'{\"notification_type\":\"expired\",\"message_content\":\"koki bean expires 1 week from now on the 10\\/05\\/2021 belonging to POS organisation POS\",\"link\":\"http:\\/\\/localhost:8000\\/pos\\/products\\/$2y$10$riX7QxhYL6FRfWdTRprKpu5smTrQeLw1sCcBvFoM48QJvTRujm4XC\"}','2021-09-22 15:26:30','2021-09-22 15:25:44','2021-09-22 15:26:30'),('8bfe026e-d55d-4fae-9203-2df419670328','App\\Notifications\\ProductFinish','App\\User',2,'{\"notification_type\":\"finish\",\"message_content\":\"nice beans from POS organisation is left with 0 Please Re-Purchase\",\"link\":\"http:\\/\\/localhost:8000\\/pos\\/products\\/$2y$10$Jw6fgLjNCfIm5FdTIf6SWOW1bvZX4g726LF.cLLdTUS534mNh0PDi\"}','2021-09-22 15:26:28','2021-09-22 15:25:40','2021-09-22 15:26:28'),('a8b5416f-4d61-4191-9a3f-872d26357930','App\\Notifications\\ProductExpired','App\\User',2,'{\"notification_type\":\"expired\",\"message_content\":\"koki bean expires 1 week from now on the 10\\/05\\/2021 belonging to POS organisation POS\",\"link\":\"http:\\/\\/192.168.43.57:8000\\/pos\\/products\\/$2y$10$riX7QxhYL6FRfWdTRprKpu5smTrQeLw1sCcBvFoM48QJvTRujm4XC\"}','2021-09-27 15:34:04','2021-09-24 11:12:10','2021-09-27 15:34:04'),('bab82c31-bccd-48b4-8027-3d253a2a6992','App\\Notifications\\ProductFinish','App\\User',2,'{\"notification_type\":\"finish\",\"message_content\":\"nice beans from POS organisation is left with 0 Please Re-Purchase\",\"link\":\"http:\\/\\/192.168.43.57:8000\\/pos\\/products\\/$2y$10$Jw6fgLjNCfIm5FdTIf6SWOW1bvZX4g726LF.cLLdTUS534mNh0PDi\"}','2021-09-27 15:34:16','2021-09-24 11:11:56','2021-09-27 15:34:16'),('dd753afc-8931-40f3-999b-e180dc81fced','App\\Notifications\\ProductFinish','App\\User',2,'{\"notification_type\":\"finish\",\"message_content\":\"nice beans from POS organisation is left with 0 Please Re-Purchase\",\"link\":\"http:\\/\\/localhost:8000\\/pos\\/products\\/$2y$10$Jw6fgLjNCfIm5FdTIf6SWOW1bvZX4g726LF.cLLdTUS534mNh0PDi\"}','2021-09-22 14:53:46','2021-09-22 14:07:35','2021-09-22 14:53:46'),('ed1d0fb3-44c8-48a1-9447-d32258849be0','App\\Notifications\\ProductExpired','App\\User',2,'{\"notification_type\":\"expired\",\"message_content\":\"koki bean expires 1 week from now on the 10\\/05\\/2021 belonging to POS organisation POS\",\"link\":\"http:\\/\\/localhost:8000\\/pos\\/products\\/$2y$10$riX7QxhYL6FRfWdTRprKpu5smTrQeLw1sCcBvFoM48QJvTRujm4XC\"}','2021-09-22 15:16:34','2021-09-22 15:15:09','2021-09-22 15:16:34'),('fbe809d5-e6d5-4848-b731-1103cac1001c','App\\Notifications\\ProductExpired','App\\User',2,'{\"notification_type\":\"expired\",\"message_content\":\"koki bean expires 1 week from now on the 10\\/05\\/2021 belonging to POS organisation POS\",\"link\":\"http:\\/\\/localhost:8000\\/pos\\/products\\/$2y$10$riX7QxhYL6FRfWdTRprKpu5smTrQeLw1sCcBvFoM48QJvTRujm4XC\"}','2021-09-22 15:14:48','2021-09-22 15:10:28','2021-09-22 15:14:48');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permission`
--

DROP TABLE IF EXISTS `permission`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `permission` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `permission_group_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permission`
--

LOCK TABLES `permission` WRITE;
/*!40000 ALTER TABLE `permission` DISABLE KEYS */;
INSERT INTO `permission` VALUES (1,'See Users','see_users',1,NULL,NULL),(2,'Create Users','create_users',1,NULL,NULL),(3,'Update Users','update_users',1,NULL,NULL),(4,'Delete Users','delete_users',1,NULL,NULL),(5,'Suspend Users','suspend_users',1,NULL,NULL),(6,'Activate Users','activate_users',1,NULL,NULL),(7,'See Shops','see_shops',2,NULL,NULL),(8,'Create Shops','create_shops',2,NULL,NULL),(9,'Update Shops','update_shops',2,NULL,NULL),(10,'Delete Shops','delete_shops',2,NULL,NULL),(11,'Suspend Shops','suspend_shops',2,NULL,NULL),(12,'Activate Shops','activate_shops',2,NULL,NULL),(13,'See Products','see_products',3,NULL,NULL),(14,'Create Products','create_products',3,NULL,NULL),(15,'Update Products','update_products',3,NULL,NULL),(16,'Delete Products','delete_products',3,NULL,NULL),(17,'Suspend Products','suspend_products',3,NULL,NULL),(18,'Activate Products','activate_products',3,NULL,NULL),(19,'See Categories','see_categories',4,NULL,NULL),(20,'Create Categories','create_categories',4,NULL,NULL),(21,'Update Categories','update_categories',4,NULL,NULL),(22,'Delete Categories','delete_categories',4,NULL,NULL),(23,'Suspend Categories','suspend_categories',4,NULL,NULL),(24,'Activate Categories','activate_categories',4,NULL,NULL),(25,'See Sales','see_sales',5,NULL,NULL),(26,'Create Sales','create_sales',5,NULL,NULL),(27,'Update Sales','update_sales',5,NULL,NULL),(28,'Delete Sales','delete_sales',5,NULL,NULL),(29,'Suspend Sales','suspend_sales',5,NULL,NULL),(30,'Activate Sales','activate_sales',5,NULL,NULL),(31,'See Organisation','see_organisation',6,NULL,NULL),(32,'Create Organisation','create_organisation',6,NULL,NULL),(33,'Update Organisation','update_organisation',6,NULL,NULL),(34,'Delete Organisation','delete_organisation',6,NULL,NULL),(35,'Suspend Organisation','suspend_organisation',6,NULL,NULL),(36,'Activate Organisation','activate_organisation',6,NULL,NULL),(37,'See Roles','see_roles',7,NULL,NULL),(38,'Create Roles','create_roles',7,NULL,NULL),(39,'Update Roles','update_roles',7,NULL,NULL),(40,'Delete Roles','delete_roles',7,NULL,NULL),(41,'See Expenses','see_expenses',8,NULL,NULL),(42,'Create Expenses','create_expenses',8,NULL,NULL),(43,'Update Expenses','update_expenses',8,NULL,NULL),(44,'Delete Expenses','delete_expenses',8,NULL,NULL),(45,'See Income','see_income',9,NULL,NULL),(46,'Create Income','create_income',9,NULL,NULL),(47,'Update Income','update_income',9,NULL,NULL),(48,'Delete Income','delete_income',9,NULL,NULL),(49,'See Purchases','see_purchases',10,NULL,NULL),(50,'Create Purchases','create_purchases',10,NULL,NULL),(51,'Update Purchases','update_purchases',10,NULL,NULL),(52,'Delete Purchases','delete_purchases',10,NULL,NULL),(53,'See Defects','see_defects',11,NULL,NULL),(54,'Create Defects','create_defects',11,NULL,NULL),(55,'Update Defects','update_defects',11,NULL,NULL),(56,'Delete Defects','delete_defects',11,NULL,NULL);
/*!40000 ALTER TABLE `permission` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permission_group`
--

DROP TABLE IF EXISTS `permission_group`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `permission_group` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permission_group`
--

LOCK TABLES `permission_group` WRITE;
/*!40000 ALTER TABLE `permission_group` DISABLE KEYS */;
INSERT INTO `permission_group` VALUES (1,'Users',NULL,NULL),(2,'Shops',NULL,NULL),(3,'Products',NULL,NULL),(4,'Categories',NULL,NULL),(5,'Sales',NULL,NULL),(6,'Organisation',NULL,NULL),(7,'Roles',NULL,NULL),(8,'Expenses',NULL,NULL),(9,'Income',NULL,NULL),(10,'Purchases',NULL,NULL),(11,'Defects',NULL,NULL);
/*!40000 ALTER TABLE `permission_group` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_types`
--

DROP TABLE IF EXISTS `product_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `product_types` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `property` enum('color','size','quality','others') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'others',
  `value` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_types`
--

LOCK TABLES `product_types` WRITE;
/*!40000 ALTER TABLE `product_types` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `requires_stock` int(11) NOT NULL DEFAULT '0',
  `image` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whole_sale_qty` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whole_sale_price` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shop_id` int(11) NOT NULL,
  `logged_by` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `min` int(11) DEFAULT NULL,
  `signal` enum('21','14','5','3','1') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expires_on` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'White Bean',600,2,NULL,'This is the white beans we know','$2y$10$ELydqrrJSfUcdby7hve84ewWfpAfOsCJulIC71KOnrOtNQdl903li',0,'8msazP6rQlpe2pCfzV7AWr64iBOEmuQiMkMDdZpB.png',NULL,NULL,NULL,4,2,'2021-08-17 15:35:04','2021-09-23 04:05:35',4,'',NULL),(2,'Red Beans',900,2,NULL,'this is the red beans from Binka','$2y$10$iqDZAGXszmJ4m1D7xcsZ8uHbsgAMpDoVSEa9LjLFybC6BmKrC0Or2',0,'Fu9ba4FepJlYg0eudEoRBTgJsOGS99p0V6aW5xLc.png',NULL,NULL,NULL,4,2,'2021-09-18 03:17:42','2021-09-18 03:17:42',NULL,NULL,NULL),(4,'nice beans',900,2,NULL,'beans for nice','$2y$10$Jw6fgLjNCfIm5FdTIf6SWOW1bvZX4g726LF.cLLdTUS534mNh0PDi',0,'pb4HqaEBgMGPHHUPPxF2Fqu4RtLZBs4bJSsbvkka.png',NULL,NULL,NULL,4,2,'2021-09-19 07:36:12','2021-09-22 11:55:34',6,'',NULL),(6,'koki bean',900,2,NULL,'koki beans boy','$2y$10$riX7QxhYL6FRfWdTRprKpu5smTrQeLw1sCcBvFoM48QJvTRujm4XC',0,'WriqV23mvR1lJMsZ6a1QJC7IIdpvK7l94w6DMt9p.png',NULL,NULL,NULL,4,2,'2021-09-22 05:02:55','2021-09-22 14:41:06',4,'21','10/05/2021');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_product`
--

DROP TABLE IF EXISTS `purchase_product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `purchase_product` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `purchase_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_product`
--

LOCK TABLES `purchase_product` WRITE;
/*!40000 ALTER TABLE `purchase_product` DISABLE KEYS */;
INSERT INTO `purchase_product` VALUES (2,2,1,1,600,'2021-09-17 15:56:20','2021-09-17 15:56:20'),(3,3,1,10,600,'2021-09-17 17:32:44','2021-09-17 17:32:44'),(4,4,2,8,650,'2021-09-18 03:18:33','2021-09-18 03:18:33'),(5,5,2,4,900,'2021-09-22 10:29:59','2021-09-22 10:29:59'),(6,5,6,10,900,'2021-09-22 10:29:59','2021-09-22 10:29:59'),(7,6,6,3,900,'2021-09-24 09:31:56','2021-09-24 09:31:56'),(8,7,6,1,1000,'2021-09-24 09:35:37','2021-09-24 09:35:37'),(11,10,1,3,1000,'2021-09-24 10:00:03','2021-09-24 10:00:03');
/*!40000 ALTER TABLE `purchase_product` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchases`
--

DROP TABLE IF EXISTS `purchases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `purchases` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `shop_id` int(11) NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` int(11) NOT NULL,
  `seller_id` int(11) DEFAULT NULL,
  `supplier` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Default Supplier',
  `status` enum('Paid','Awaiting Authorization','Payment failed','Cash On Delivery','Fulfilled','Unfulfilled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Paid',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchases`
--

LOCK TABLES `purchases` WRITE;
/*!40000 ALTER TABLE `purchases` DISABLE KEYS */;
INSERT INTO `purchases` VALUES (2,4,'$2y$10$1kTO1W2RRYeow8l8GXDLfOh1JZo4R0qxpDreaKl8vMj.42M4etfa',600,2,'Default Supplier','Paid','2021-09-17 15:56:20','2021-09-17 15:56:20'),(3,4,'$2y$10$bXf1dxL2djBOdVEwK.GreONWTO0YZxgZx7N1ZbQTh8hroB00GBKW',6000,2,'Default Supplier','Paid','2021-09-17 17:32:44','2021-09-17 17:32:44'),(4,4,'$2y$10$YYN73x9Y1g8eHSS178P1TOCCToqjhFScQo6SSTMfqpsy7x19vmz6',5200,2,'Default Supplier','Paid','2021-09-18 03:18:33','2021-09-18 03:18:33'),(5,4,'$2y$10$FM7Vy8iyLYu029og9Nhvl.d8mhVVauQHjGhzVSATglyiPh7vQbOm',12600,2,'Default Supplier','Paid','2021-09-22 10:29:59','2021-09-22 10:29:59'),(6,4,'$2y$10$QKZyfBwJwh0i3b8vve1RlO3okNOXHJEMbaV8HazHMSPj280gQIzku',2700,2,'Default Supplier','Paid','2021-09-24 09:31:56','2021-09-24 09:31:56'),(7,4,'$2y$10$5.Z3ol2F5bdVUXg0L9uoqu9nz2BNXCQDrKEOikyfmBVWT32Gjvcm',1000,2,'Default Supplier','Paid','2021-09-24 09:35:37','2021-09-24 09:35:37'),(10,4,'$2y$10$c8dAZTKJmRnghQ8NmSjW4OMyz.OzNrGP1cIV3mnaORyl2iblKOPbi',3000,2,'Default Supplier','Paid','2021-09-24 10:00:03','2021-09-24 10:00:03');
/*!40000 ALTER TABLE `purchases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_permission`
--

DROP TABLE IF EXISTS `role_permission`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `role_permission` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  `business_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=232 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_permission`
--

LOCK TABLES `role_permission` WRITE;
/*!40000 ALTER TABLE `role_permission` DISABLE KEYS */;
INSERT INTO `role_permission` VALUES (1,1,1,1,NULL,NULL),(2,1,2,1,NULL,NULL),(3,1,3,1,NULL,NULL),(4,1,4,1,NULL,NULL),(5,1,5,1,NULL,NULL),(6,1,6,1,NULL,NULL),(7,1,7,1,NULL,NULL),(8,1,8,1,NULL,NULL),(9,1,9,1,NULL,NULL),(10,1,10,1,NULL,NULL),(11,1,11,1,NULL,NULL),(12,1,12,1,NULL,NULL),(13,1,13,1,NULL,NULL),(14,1,14,1,NULL,NULL),(15,1,15,1,NULL,NULL),(16,1,16,1,NULL,NULL),(17,1,17,1,NULL,NULL),(18,1,18,1,NULL,NULL),(19,1,19,1,NULL,NULL),(20,1,20,1,NULL,NULL),(21,1,21,1,NULL,NULL),(22,1,22,1,NULL,NULL),(23,1,23,1,NULL,NULL),(24,1,24,1,NULL,NULL),(25,1,25,1,NULL,NULL),(26,1,26,1,NULL,NULL),(27,1,27,1,NULL,NULL),(28,1,28,1,NULL,NULL),(29,1,29,1,NULL,NULL),(30,1,30,1,NULL,NULL),(31,1,31,1,NULL,NULL),(32,1,32,1,NULL,NULL),(33,1,33,1,NULL,NULL),(34,1,34,1,NULL,NULL),(35,1,35,1,NULL,NULL),(36,1,36,1,NULL,NULL),(37,1,37,1,NULL,NULL),(38,1,38,1,NULL,NULL),(39,1,39,1,NULL,NULL),(40,1,40,1,NULL,NULL),(41,1,41,1,NULL,NULL),(42,1,42,1,NULL,NULL),(43,1,43,1,NULL,NULL),(44,1,44,1,NULL,NULL),(45,1,45,1,NULL,NULL),(46,1,46,1,NULL,NULL),(47,1,47,1,NULL,NULL),(48,1,48,1,NULL,NULL),(49,1,49,1,NULL,NULL),(50,1,50,1,NULL,NULL),(51,1,51,1,NULL,NULL),(52,1,52,1,NULL,NULL),(53,1,53,1,NULL,NULL),(54,1,54,1,NULL,NULL),(55,1,55,1,NULL,NULL),(56,1,56,1,NULL,NULL),(57,3,1,2,NULL,NULL),(58,3,2,2,NULL,NULL),(59,3,3,2,NULL,NULL),(60,3,4,2,NULL,NULL),(61,3,5,2,NULL,NULL),(62,3,6,2,NULL,NULL),(63,3,7,2,NULL,NULL),(64,3,8,2,NULL,NULL),(65,3,9,2,NULL,NULL),(66,3,10,2,NULL,NULL),(67,3,11,2,NULL,NULL),(68,3,12,2,NULL,NULL),(69,3,13,2,NULL,NULL),(70,3,14,2,NULL,NULL),(71,3,15,2,NULL,NULL),(72,3,16,2,NULL,NULL),(73,3,17,2,NULL,NULL),(74,3,18,2,NULL,NULL),(75,3,19,2,NULL,NULL),(76,3,20,2,NULL,NULL),(77,3,21,2,NULL,NULL),(78,3,22,2,NULL,NULL),(79,3,23,2,NULL,NULL),(80,3,24,2,NULL,NULL),(81,3,25,2,NULL,NULL),(82,3,26,2,NULL,NULL),(83,3,27,2,NULL,NULL),(84,3,28,2,NULL,NULL),(85,3,29,2,NULL,NULL),(86,3,30,2,NULL,NULL),(87,3,31,2,NULL,NULL),(88,3,32,2,NULL,NULL),(89,3,33,2,NULL,NULL),(90,3,34,2,NULL,NULL),(91,3,35,2,NULL,NULL),(92,3,36,2,NULL,NULL),(93,3,37,2,NULL,NULL),(94,3,38,2,NULL,NULL),(95,3,39,2,NULL,NULL),(96,3,40,2,NULL,NULL),(97,3,41,2,NULL,NULL),(98,3,42,2,NULL,NULL),(99,3,43,2,NULL,NULL),(100,3,44,2,NULL,NULL),(101,3,45,2,NULL,NULL),(102,3,46,2,NULL,NULL),(103,3,47,2,NULL,NULL),(104,3,48,2,NULL,NULL),(105,3,49,2,NULL,NULL),(106,3,50,2,NULL,NULL),(107,3,51,2,NULL,NULL),(108,3,52,2,NULL,NULL),(109,3,53,2,NULL,NULL),(110,3,54,2,NULL,NULL),(111,3,55,2,NULL,NULL),(112,3,56,2,NULL,NULL),(113,4,1,3,NULL,NULL),(114,4,2,3,NULL,NULL),(115,4,3,3,NULL,NULL),(116,4,4,3,NULL,NULL),(117,4,5,3,NULL,NULL),(118,4,6,3,NULL,NULL),(119,4,7,3,NULL,NULL),(120,4,8,3,NULL,NULL),(121,4,9,3,NULL,NULL),(122,4,10,3,NULL,NULL),(123,4,11,3,NULL,NULL),(124,4,12,3,NULL,NULL),(125,4,13,3,NULL,NULL),(126,4,14,3,NULL,NULL),(127,4,15,3,NULL,NULL),(128,4,16,3,NULL,NULL),(129,4,17,3,NULL,NULL),(130,4,18,3,NULL,NULL),(131,4,19,3,NULL,NULL),(132,4,20,3,NULL,NULL),(133,4,21,3,NULL,NULL),(134,4,22,3,NULL,NULL),(135,4,23,3,NULL,NULL),(136,4,24,3,NULL,NULL),(137,4,25,3,NULL,NULL),(138,4,26,3,NULL,NULL),(139,4,27,3,NULL,NULL),(140,4,28,3,NULL,NULL),(141,4,29,3,NULL,NULL),(142,4,30,3,NULL,NULL),(143,4,31,3,NULL,NULL),(144,4,32,3,NULL,NULL),(145,4,33,3,NULL,NULL),(146,4,34,3,NULL,NULL),(147,4,35,3,NULL,NULL),(148,4,36,3,NULL,NULL),(149,4,37,3,NULL,NULL),(150,4,38,3,NULL,NULL),(151,4,39,3,NULL,NULL),(152,4,40,3,NULL,NULL),(153,4,41,3,NULL,NULL),(154,4,42,3,NULL,NULL),(155,4,43,3,NULL,NULL),(156,4,44,3,NULL,NULL),(157,4,45,3,NULL,NULL),(158,4,46,3,NULL,NULL),(159,4,47,3,NULL,NULL),(160,4,48,3,NULL,NULL),(161,4,49,3,NULL,NULL),(162,4,50,3,NULL,NULL),(163,4,51,3,NULL,NULL),(164,4,52,3,NULL,NULL),(165,4,53,3,NULL,NULL),(166,4,54,3,NULL,NULL),(167,4,55,3,NULL,NULL),(168,4,56,3,NULL,NULL),(169,5,1,4,NULL,NULL),(170,5,2,4,NULL,NULL),(171,5,3,4,NULL,NULL),(172,5,4,4,NULL,NULL),(173,5,5,4,NULL,NULL),(174,5,6,4,NULL,NULL),(175,5,7,4,NULL,NULL),(176,5,8,4,NULL,NULL),(177,5,9,4,NULL,NULL),(178,5,10,4,NULL,NULL),(179,5,11,4,NULL,NULL),(180,5,12,4,NULL,NULL),(181,5,13,4,NULL,NULL),(182,5,14,4,NULL,NULL),(183,5,15,4,NULL,NULL),(184,5,16,4,NULL,NULL),(185,5,17,4,NULL,NULL),(186,5,18,4,NULL,NULL),(187,5,19,4,NULL,NULL),(188,5,20,4,NULL,NULL),(189,5,21,4,NULL,NULL),(190,5,22,4,NULL,NULL),(191,5,23,4,NULL,NULL),(192,5,24,4,NULL,NULL),(193,5,25,4,NULL,NULL),(194,5,26,4,NULL,NULL),(195,5,27,4,NULL,NULL),(196,5,28,4,NULL,NULL),(197,5,29,4,NULL,NULL),(198,5,30,4,NULL,NULL),(199,5,31,4,NULL,NULL),(200,5,32,4,NULL,NULL),(201,5,33,4,NULL,NULL),(202,5,34,4,NULL,NULL),(203,5,35,4,NULL,NULL),(204,5,36,4,NULL,NULL),(205,5,37,4,NULL,NULL),(206,5,38,4,NULL,NULL),(207,5,39,4,NULL,NULL),(208,5,40,4,NULL,NULL),(209,5,41,4,NULL,NULL),(210,5,42,4,NULL,NULL),(211,5,43,4,NULL,NULL),(212,5,44,4,NULL,NULL),(213,5,45,4,NULL,NULL),(214,5,46,4,NULL,NULL),(215,5,47,4,NULL,NULL),(216,5,48,4,NULL,NULL),(217,5,49,4,NULL,NULL),(218,5,50,4,NULL,NULL),(219,5,51,4,NULL,NULL),(220,5,52,4,NULL,NULL),(221,5,53,4,NULL,NULL),(222,5,54,4,NULL,NULL),(223,5,55,4,NULL,NULL),(224,5,56,4,NULL,NULL),(225,6,1,4,NULL,NULL),(226,6,7,4,NULL,NULL),(227,6,9,4,NULL,NULL),(228,6,13,4,NULL,NULL),(229,6,17,4,NULL,NULL),(230,6,19,4,NULL,NULL),(231,6,21,4,NULL,NULL);
/*!40000 ALTER TABLE `role_permission` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logged_by` int(11) NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `business_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Admin',NULL,1,'admin',1,NULL,NULL),(2,'ShopAdmin',NULL,1,'shopadmin',1,NULL,NULL),(3,'Admin',NULL,2,'admin',2,'2021-09-17 15:05:23','2021-09-17 15:05:23'),(4,'Admin',NULL,2,'admin',3,'2021-09-17 15:17:15','2021-09-17 15:17:15'),(5,'Admin',NULL,2,'admin',4,'2021-09-17 15:18:48','2021-09-17 15:18:48'),(6,'manager','to manage a POS',2,'manager',4,'2021-09-21 04:13:36','2021-09-21 04:13:36');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sales`
--

DROP TABLE IF EXISTS `sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `sales` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `shop_id` int(11) NOT NULL,
  `agent_id` int(11) NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_id` int(11) DEFAULT NULL,
  `client_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Default Client',
  `amount` int(11) NOT NULL,
  `status` enum('Paid','Awaiting Authorization','Payment failed','Cash On Delivery','Fulfilled','Unfulfilled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Paid',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sales`
--

LOCK TABLES `sales` WRITE;
/*!40000 ALTER TABLE `sales` DISABLE KEYS */;
INSERT INTO `sales` VALUES (2,4,2,'$2y$10$w4ky7HFGe8Ckkg2YlFAwOW4j9ynYK4sgIplCfIeMGBwmyFvPx5FK',NULL,'Default Client',400,'Paid','2021-09-17 16:02:27','2021-09-17 16:02:27'),(3,4,2,'$2y$10$cDVEv2KesDBSlI8N6aZYF.X4Afk2SCCfiK0HPfWU6xjbCcPl3j0vO',NULL,'Default Client',600,'Paid','2021-08-17 17:32:59','2021-09-17 17:32:59'),(4,4,2,'$2y$10$VRVxv5iyKN01EMIAPxU2OZphmPdURHNa.GyZ71oTFIeHVNpLov8y',NULL,'Default Client',600,'Paid','2021-09-16 23:40:12','2021-09-16 23:40:12'),(5,4,2,'$2y$10$d9ty2iy7a1XSzbKCtI1THuHk7roZhqswFnvB0JZB6ZiEq0jF1z9zO',NULL,'Default Client',700,'Paid','2021-09-18 02:43:53','2021-09-18 02:43:53'),(6,4,2,'$2y$10$exGXxJIBrEeRgQZ1Hl6UmOyiBwgfdroqdA9rjivsH2Yj2WASy.XW',NULL,'Default Client',900,'Paid','2021-09-18 03:19:22','2021-09-18 03:19:22'),(7,4,2,'$2y$10$2bk7breqb2a4DRC0n0pJiewGkTcmKZXGWSM74YnLN5AGGgAdzoz8S',NULL,'Default Client',1000,'Paid','2021-09-18 04:20:04','2021-09-18 04:20:04'),(8,4,2,'$2y$10$KHTQALE2svZWSXwjlACk6ObZHVw9ICViWzR.5BSnysRJZRRPnIN.',NULL,'Default Client',800,'Paid','2021-09-18 06:10:49','2021-09-18 06:10:49'),(9,4,2,'$2y$10$5opnenOuNZ3C308KSAIkteKauoSmd1KDALsv61xynjeEhl8hOeO',NULL,'Default Client',500,'Paid','2021-09-18 11:37:46','2021-09-18 11:37:46'),(10,4,2,'$2y$10$2tLaOH1J4RlbhZwfGXYAP.bBaRkISpWZgK23LmLHN5DEPv.liqTNe',NULL,'Default Client',6600,'Paid','2021-09-24 09:34:14','2021-09-24 09:34:14'),(11,4,2,'$2y$10$LekAycGXzRNOM9KCoiIn9OP3gHx7MKl0MQ7GgPkjGl8.t7PKZxdWa',NULL,'Default Client',3000,'Paid','2021-09-24 09:36:54','2021-09-24 09:36:54'),(12,4,2,'$2y$10$8RrdpuJPe8oYRK2umiPoe.uWN35SsIzhr3z.Z7kDXw2apzgAYqBA2',NULL,'Default Client',4000,'Paid','2021-09-24 09:48:57','2021-09-24 09:48:57'),(13,4,2,'$2y$10$VLb3RBa9qHW6Xd4vmGAOLDCaKRhxNowLPp3nhHx6eG4utiDvFi',NULL,'Default Client',2850,'Paid','2021-09-24 09:51:54','2021-09-24 09:51:54'),(14,4,2,'$2y$10$4V3DJd62UWg2IcKgMOsZl.Sz7DAOZJfJhZSKmlCf0o1ONLUodqEBS',NULL,'Default Client',1200,'Paid','2021-09-24 10:00:38','2021-09-24 10:00:38'),(15,4,2,'$2y$10$xK8wJ51PaFL.STsAzphke.vozvm1MZb0cqbcaAyI.n6qPc9dskCDi',NULL,'Default Client',3600,'Paid','2021-09-24 10:01:21','2021-09-24 10:01:21'),(16,4,2,'$2y$10$ESztAjVkYY9ImsK4D.s4.1A9qRnM3ZlshhcStO5nHWBlKlEqImi',NULL,'Default Client',1200,'Paid','2021-09-25 08:08:09','2021-09-25 08:08:09');
/*!40000 ALTER TABLE `sales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sales_product`
--

DROP TABLE IF EXISTS `sales_product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `sales_product` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sales_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sales_product`
--

LOCK TABLES `sales_product` WRITE;
/*!40000 ALTER TABLE `sales_product` DISABLE KEYS */;
INSERT INTO `sales_product` VALUES (2,2,1,1,400,'2021-09-17 16:02:27','2021-09-17 16:02:27'),(3,3,1,1,600,'2021-09-17 17:32:59','2021-09-17 17:32:59'),(4,4,1,1,600,'2021-09-17 23:40:12','2021-09-17 23:40:12'),(5,5,1,2,700,'2021-09-17 02:43:53','2021-09-17 02:43:53'),(6,6,2,1,900,'2021-09-18 03:19:22','2021-09-18 03:19:22'),(7,7,2,1,1000,'2021-09-18 04:20:04','2021-09-18 04:20:04'),(8,8,1,1,800,'2021-09-18 06:10:49','2021-09-18 06:10:49'),(9,9,2,1,500,'2021-09-18 11:37:46','2021-09-18 11:37:46'),(10,10,6,5,900,'2021-09-24 09:34:14','2021-09-24 09:34:14'),(11,10,1,2,600,'2021-09-24 09:34:14','2021-09-24 09:34:14'),(12,10,2,1,900,'2021-09-24 09:34:14','2021-09-24 09:34:14'),(13,11,6,2,1500,'2021-09-24 09:36:54','2021-09-24 09:36:54'),(14,12,6,4,1000,'2021-09-24 09:48:57','2021-09-24 09:48:57'),(15,13,6,3,950,'2021-09-24 09:51:54','2021-09-24 09:51:54'),(16,14,1,1,1200,'2021-09-24 10:00:38','2021-09-24 10:00:38'),(17,15,1,3,1200,'2021-09-24 10:01:21','2021-09-24 10:01:21'),(18,16,1,1,1200,'2021-09-25 08:08:09','2021-09-25 08:08:09');
/*!40000 ALTER TABLE `sales_product` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transaction_types`
--

DROP TABLE IF EXISTS `transaction_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `transaction_types` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transaction_types`
--

LOCK TABLES `transaction_types` WRITE;
/*!40000 ALTER TABLE `transaction_types` DISABLE KEYS */;
INSERT INTO `transaction_types` VALUES (1,'Sales','1990-03-20 02:40:31','1988-10-13 01:12:05'),(2,'Purchase','2019-04-01 08:26:15','1998-06-16 03:56:54'),(3,'Expense','2010-12-20 11:44:35','1995-11-24 00:25:11'),(4,'Income','1988-07-21 11:29:16','2017-04-19 04:22:03'),(5,'Defect','1976-10-16 11:11:00','2012-02-04 00:12:35');
/*!40000 ALTER TABLE `transaction_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `type_id` int(11) NOT NULL,
  `business_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `logged_by` int(11) NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transactions`
--

LOCK TABLES `transactions` WRITE;
/*!40000 ALTER TABLE `transactions` DISABLE KEYS */;
INSERT INTO `transactions` VALUES (1,2,4,1500,2,'$2y$10$DWPwtGuu3LsCbS65GrXlLu71EnbyVGo6TZSYTmBfffkaXpnxj4Ge','2021-09-17 15:38:01','2021-09-17 15:38:01'),(2,1,4,500,2,'$2y$10$NbCKyeMGRqcbGXcGKCdPeTPxQTCJQA2DhzJVH.16AiidcyXfCS','2021-09-17 15:52:34','2021-09-17 15:52:34'),(3,2,4,600,2,'$2y$10$1kTO1W2RRYeow8l8GXDLfOh1JZo4R0qxpDreaKl8vMj.42M4etfa','2021-09-17 15:56:20','2021-09-17 15:56:20'),(4,1,4,400,2,'$2y$10$w4ky7HFGe8Ckkg2YlFAwOW4j9ynYK4sgIplCfIeMGBwmyFvPx5FK','2021-09-17 16:02:27','2021-09-17 16:02:27'),(5,2,4,6000,2,'$2y$10$bXf1dxL2djBOdVEwK.GreONWTO0YZxgZx7N1ZbQTh8hroB00GBKW','2021-09-17 17:32:44','2021-09-17 17:32:44'),(6,1,4,600,2,'$2y$10$cDVEv2KesDBSlI8N6aZYF.X4Afk2SCCfiK0HPfWU6xjbCcPl3j0vO','2021-09-17 17:32:59','2021-09-17 17:32:59'),(7,1,4,600,2,'$2y$10$VRVxv5iyKN01EMIAPxU2OZphmPdURHNa.GyZ71oTFIeHVNpLov8y','2021-09-17 23:40:12','2021-09-17 23:40:12'),(8,1,4,700,2,'$2y$10$d9ty2iy7a1XSzbKCtI1THuHk7roZhqswFnvB0JZB6ZiEq0jF1z9zO','2021-09-18 02:43:53','2021-09-18 02:43:53'),(9,2,4,5200,2,'$2y$10$YYN73x9Y1g8eHSS178P1TOCCToqjhFScQo6SSTMfqpsy7x19vmz6','2021-09-18 03:18:33','2021-09-18 03:18:33'),(10,1,4,900,2,'$2y$10$exGXxJIBrEeRgQZ1Hl6UmOyiBwgfdroqdA9rjivsH2Yj2WASy.XW','2021-09-18 03:19:22','2021-09-18 03:19:22'),(11,1,4,1000,2,'$2y$10$2bk7breqb2a4DRC0n0pJiewGkTcmKZXGWSM74YnLN5AGGgAdzoz8S','2021-09-18 04:20:04','2021-09-18 04:20:04'),(12,1,4,800,2,'$2y$10$KHTQALE2svZWSXwjlACk6ObZHVw9ICViWzR.5BSnysRJZRRPnIN.','2021-09-18 06:10:49','2021-09-18 06:10:49'),(13,1,4,500,2,'$2y$10$5opnenOuNZ3C308KSAIkteKauoSmd1KDALsv61xynjeEhl8hOeO','2021-09-18 11:37:46','2021-09-18 11:37:46'),(14,5,4,600,2,'$2y$10$rVKoRez38VS2QVNAK2hLiO85dHlD92ZEGPFXr12qw3mPcY3nfL4y','2021-09-21 04:03:35','2021-09-21 04:03:35'),(15,2,4,12600,2,'$2y$10$FM7Vy8iyLYu029og9Nhvl.d8mhVVauQHjGhzVSATglyiPh7vQbOm','2021-09-22 10:29:59','2021-09-22 10:29:59'),(16,2,4,2700,2,'$2y$10$QKZyfBwJwh0i3b8vve1RlO3okNOXHJEMbaV8HazHMSPj280gQIzku','2021-09-24 09:31:56','2021-09-24 09:31:56'),(17,1,4,6600,2,'$2y$10$2tLaOH1J4RlbhZwfGXYAP.bBaRkISpWZgK23LmLHN5DEPv.liqTNe','2021-09-24 09:34:14','2021-09-24 09:34:14'),(18,2,4,1000,2,'$2y$10$5.Z3ol2F5bdVUXg0L9uoqu9nz2BNXCQDrKEOikyfmBVWT32Gjvcm','2021-09-24 09:35:37','2021-09-24 09:35:37'),(19,1,4,3000,2,'$2y$10$LekAycGXzRNOM9KCoiIn9OP3gHx7MKl0MQ7GgPkjGl8.t7PKZxdWa','2021-09-24 09:36:54','2021-09-24 09:36:54'),(20,1,4,4000,2,'$2y$10$8RrdpuJPe8oYRK2umiPoe.uWN35SsIzhr3z.Z7kDXw2apzgAYqBA2','2021-09-24 09:48:57','2021-09-24 09:48:57'),(21,2,4,2850,2,'$2y$10$HeQQ6z2zfDBj6y45QbbORr4WK3h4FLNnSZfwWcT3YgHSIzouWCO','2021-09-24 09:49:50','2021-09-24 09:49:50'),(22,1,4,2850,2,'$2y$10$VLb3RBa9qHW6Xd4vmGAOLDCaKRhxNowLPp3nhHx6eG4utiDvFi','2021-09-24 09:51:54','2021-09-24 09:51:54'),(23,2,4,2100,2,'$2y$10$ct0ByXoew.mu7.xh1p2.4pO3guQ7UxhQ39qL0HPc8npKbO3D2C','2021-09-24 09:58:06','2021-09-24 09:58:06'),(24,2,4,3000,2,'$2y$10$c8dAZTKJmRnghQ8NmSjW4OMyz.OzNrGP1cIV3mnaORyl2iblKOPbi','2021-09-24 10:00:03','2021-09-24 10:00:03'),(25,1,4,1200,2,'$2y$10$4V3DJd62UWg2IcKgMOsZl.Sz7DAOZJfJhZSKmlCf0o1ONLUodqEBS','2021-09-24 10:00:38','2021-09-24 10:00:38'),(26,1,4,3600,2,'$2y$10$xK8wJ51PaFL.STsAzphke.vozvm1MZb0cqbcaAyI.n6qPc9dskCDi','2021-09-24 10:01:21','2021-09-24 10:01:21'),(27,1,4,1200,2,'$2y$10$ESztAjVkYY9ImsK4D.s4.1A9qRnM3ZlshhcStO5nHWBlKlEqImi','2021-09-25 08:08:09','2021-09-25 08:08:09');
/*!40000 ALTER TABLE `transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_activation`
--

DROP TABLE IF EXISTS `user_activation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `user_activation` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_activation`
--

LOCK TABLES `user_activation` WRITE;
/*!40000 ALTER TABLE `user_activation` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_activation` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dob` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logged_by` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `root` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `status` enum('active','suspended','unconfirmed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unconfirmed',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'John','Doe','admin@gmail.com','$2y$10$bn04kd5kSKpZ.OVSKs/dQOog4C6jK1dcifT62qk4d0WDAYRi4M6b6','2021-09-17 15:01:23','$2y$10$cvgxqb0qiGs8Z8r9mFEXbu6twJG7gZlL.Ma9Np8cfijOxbCTG64ym',NULL,NULL,'67777777','NY 12345, Street 7','default.png',NULL,'s_admin','active',NULL,'1999-06-16 01:53:47','2021-09-17 15:01:23'),(2,'mick','lawry','nsaghakingsly@gmail.com','$2y$10$RfYDTbD6k0TBb3Kr45XFOWjgjdPbHLw.0kXCN2r6jjljkeCatJ26','2021-09-17 15:03:44','$2y$10$C30BSg7f.oOxhCUzTPUjE.ExpjePQpgSJvCF/5vUUG/VKvz2r359O',NULL,NULL,'949594949',NULL,'default.png',NULL,'','unconfirmed',NULL,'2021-09-17 15:03:13','2021-09-17 15:03:44');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users_permissions`
--

DROP TABLE IF EXISTS `users_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
 SET character_set_client = utf8mb4 ;
CREATE TABLE `users_permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `permission_id` int(10) unsigned NOT NULL,
  `business_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users_permissions`
--

LOCK TABLES `users_permissions` WRITE;
/*!40000 ALTER TABLE `users_permissions` DISABLE KEYS */;
INSERT INTO `users_permissions` VALUES (1,1,1,1),(2,1,2,1),(3,1,3,1),(4,1,4,1),(5,1,5,1),(6,1,6,1),(7,1,7,1),(8,1,8,1),(9,1,9,1),(10,1,10,1),(11,1,11,1),(12,1,12,1),(13,1,13,1),(14,1,14,1),(15,1,15,1),(16,1,16,1),(17,1,17,1),(18,1,18,1),(19,1,19,1),(20,1,20,1),(21,1,21,1),(22,1,22,1),(23,1,23,1),(24,1,24,1),(25,1,25,1),(26,1,26,1),(27,1,27,1),(28,1,28,1),(29,1,29,1),(30,1,30,1),(31,1,31,1),(32,1,32,1),(33,1,33,1),(34,1,34,1),(35,1,35,1),(36,1,36,1),(37,1,37,1),(38,1,38,1),(39,1,39,1),(40,1,40,1),(41,1,41,1),(42,1,42,1),(43,1,43,1),(44,1,44,1),(45,1,45,1),(46,1,46,1),(47,1,47,1),(48,1,48,1),(49,1,49,1),(50,1,50,1),(51,1,51,1),(52,1,52,1),(53,1,53,1),(54,1,54,1),(55,1,55,1),(56,1,56,1);
/*!40000 ALTER TABLE `users_permissions` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2021-09-28  4:19:06
