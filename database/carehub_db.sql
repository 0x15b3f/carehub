-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: 127.0.0.1    Database: carehub_db
-- ------------------------------------------------------
-- Server version	8.0.46-0ubuntu0.22.04.5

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
-- Table structure for table `booking_status_history`
--

DROP TABLE IF EXISTS `booking_status_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `booking_status_history` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `entity_type` enum('service','lab','pharmacy','emergency','complaint') COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_id` bigint unsigned NOT NULL,
  `old_status` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `new_status` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `changed_by` bigint unsigned DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_status_changed_by` (`changed_by`),
  KEY `idx_status_history_entity` (`entity_type`,`entity_id`,`created_at`),
  CONSTRAINT `fk_status_changed_by` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `booking_status_history`
--

LOCK TABLES `booking_status_history` WRITE;
/*!40000 ALTER TABLE `booking_status_history` DISABLE KEYS */;
/*!40000 ALTER TABLE `booking_status_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `complaints`
--

DROP TABLE IF EXISTS `complaints`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `complaints` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `complaint_code` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `related_service_booking_id` bigint unsigned DEFAULT NULL,
  `related_lab_booking_id` bigint unsigned DEFAULT NULL,
  `related_pharmacy_order_id` bigint unsigned DEFAULT NULL,
  `complaint_type` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('new','under_review','answered','closed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `response` text COLLATE utf8mb4_unicode_ci,
  `handled_by` bigint unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `complaints_complaint_code_unique` (`complaint_code`),
  KEY `fk_complaint_customer` (`customer_id`),
  KEY `fk_complaint_service` (`related_service_booking_id`),
  KEY `fk_complaint_lab` (`related_lab_booking_id`),
  KEY `fk_complaint_pharmacy` (`related_pharmacy_order_id`),
  KEY `fk_complaint_handler` (`handled_by`),
  KEY `idx_complaint_status` (`status`,`created_at`),
  CONSTRAINT `fk_complaint_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_complaint_handler` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_complaint_lab` FOREIGN KEY (`related_lab_booking_id`) REFERENCES `lab_bookings` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_complaint_pharmacy` FOREIGN KEY (`related_pharmacy_order_id`) REFERENCES `pharmacy_orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_complaint_service` FOREIGN KEY (`related_service_booking_id`) REFERENCES `service_bookings` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `complaints`
--

LOCK TABLES `complaints` WRITE;
/*!40000 ALTER TABLE `complaints` DISABLE KEYS */;
INSERT INTO `complaints` VALUES (1,'CMP-6001',2,1,NULL,NULL,'عدم الالتزام بالموعد','تأخرت بداية الخدمة عن الموعد المتفق عليه.','under_review',NULL,NULL,'2026-12-09 01:20:10','2026-12-09 01:20:10');
/*!40000 ALTER TABLE `complaints` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer_favorites`
--

DROP TABLE IF EXISTS `customer_favorites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer_favorites` (
  `customer_id` bigint unsigned NOT NULL,
  `provider_user_id` bigint unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`customer_id`,`provider_user_id`),
  KEY `fk_favorite_provider` (`provider_user_id`),
  CONSTRAINT `fk_favorite_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_favorite_provider` FOREIGN KEY (`provider_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_favorites`
--

LOCK TABLES `customer_favorites` WRITE;
/*!40000 ALTER TABLE `customer_favorites` DISABLE KEYS */;
INSERT INTO `customer_favorites` VALUES (2,4,'2026-12-09 03:20:10'),(2,6,'2026-12-09 03:20:10');
/*!40000 ALTER TABLE `customer_favorites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `emergency_requests`
--

DROP TABLE IF EXISTS `emergency_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `emergency_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `request_code` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `service_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `route_type` enum('provider','lab','pharmacy') COLLATE utf8mb4_unicode_ci NOT NULL,
  `linked_service_booking_id` bigint unsigned DEFAULT NULL,
  `linked_lab_booking_id` bigint unsigned DEFAULT NULL,
  `linked_pharmacy_order_id` bigint unsigned DEFAULT NULL,
  `assigned_user_id` bigint unsigned DEFAULT NULL,
  `full_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `governorate` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `area` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `request_details` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'بانتظار مراجعة الجهة المختصة',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `emergency_requests_request_code_unique` (`request_code`),
  KEY `fk_emergency_customer` (`customer_id`),
  KEY `fk_emergency_assignee` (`assigned_user_id`),
  KEY `fk_emergency_service` (`linked_service_booking_id`),
  KEY `fk_emergency_lab` (`linked_lab_booking_id`),
  KEY `fk_emergency_pharmacy` (`linked_pharmacy_order_id`),
  KEY `idx_emergency_tracking` (`request_code`,`phone`),
  KEY `idx_emergency_dispatch` (`route_type`,`status`,`assigned_user_id`),
  CONSTRAINT `fk_emergency_assignee` FOREIGN KEY (`assigned_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_emergency_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_emergency_lab` FOREIGN KEY (`linked_lab_booking_id`) REFERENCES `lab_bookings` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_emergency_pharmacy` FOREIGN KEY (`linked_pharmacy_order_id`) REFERENCES `pharmacy_orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_emergency_service` FOREIGN KEY (`linked_service_booking_id`) REFERENCES `service_bookings` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `emergency_requests`
--

LOCK TABLES `emergency_requests` WRITE;
/*!40000 ALTER TABLE `emergency_requests` DISABLE KEYS */;
INSERT INTO `emergency_requests` VALUES (1,'EM-5001',2,'تمريض منزلي عاجل','provider',1,NULL,NULL,4,'سارة أحمد محمود','01012345678','الدقهلية','المنصورة','المنصورة','شارع الجمهورية - المنصورة','مطلوب تمريض منزلي عاجل لحالة ارتفاع ضغط.','قيد التنفيذ','2026-12-09 01:20:10','2026-12-09 01:20:10'),(2,'EM-5002',3,'طلب دواء عاجل','pharmacy',NULL,NULL,NULL,12,'محمد إبراهيم علي','01112345678','الدقهلية','طلخا','طلخا','شارع البحر - طلخا','دواء ضغط عاجل.','بانتظار مراجعة الجهة المختصة','2026-12-09 01:20:10','2026-12-09 01:20:10');
/*!40000 ALTER TABLE `emergency_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lab_booking_tests`
--

DROP TABLE IF EXISTS `lab_booking_tests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lab_booking_tests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lab_booking_id` bigint unsigned NOT NULL,
  `test_name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `fk_lab_test_booking` (`lab_booking_id`),
  KEY `idx_lab_test_name` (`test_name`),
  CONSTRAINT `fk_lab_test_booking` FOREIGN KEY (`lab_booking_id`) REFERENCES `lab_bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lab_booking_tests`
--

LOCK TABLES `lab_booking_tests` WRITE;
/*!40000 ALTER TABLE `lab_booking_tests` DISABLE KEYS */;
INSERT INTO `lab_booking_tests` VALUES (1,1,'صورة دم كاملة',NULL),(2,1,'سكر صائم',NULL);
/*!40000 ALTER TABLE `lab_booking_tests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lab_bookings`
--

DROP TABLE IF EXISTS `lab_bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lab_bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `lab_user_id` bigint unsigned DEFAULT NULL,
  `source_emergency_id` bigint unsigned DEFAULT NULL,
  `patient_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `service_type` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `governorate` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `area` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `appointment_date` date DEFAULT NULL,
  `appointment_time` time DEFAULT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'بانتظار موافقة المعمل',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(10,2) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lab_bookings_booking_code_unique` (`booking_code`),
  KEY `idx_lab_booking_customer` (`customer_id`,`created_at`),
  KEY `idx_lab_booking_lab_status` (`lab_user_id`,`status`),
  KEY `idx_lab_booking_dispatch` (`status`,`lab_user_id`,`appointment_date`),
  CONSTRAINT `fk_lab_booking_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_lab_booking_lab` FOREIGN KEY (`lab_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lab_bookings`
--

LOCK TABLES `lab_bookings` WRITE;
/*!40000 ALTER TABLE `lab_bookings` DISABLE KEYS */;
INSERT INTO `lab_bookings` VALUES (1,'LAB-2001',2,8,NULL,'سارة أحمد محمود','01012345678','سحب عينة من المنزل','شارع الجمهورية - المنصورة','الدقهلية','المنصورة','المنصورة','2026-12-10','08:30:00','تم سحب العينة',NULL,260.00,'2026-12-09 01:20:10','2026-12-09 01:20:10'),(2,'LAB-2002',3,9,NULL,'محمد إبراهيم علي','01112345678','زيارة المعمل','شارع البحر - طلخا','الدقهلية','طلخا','طلخا','2026-12-11','11:00:00','بانتظار تأكيد المعمل',NULL,130.00,'2026-12-09 01:20:10','2026-12-09 01:20:10');
/*!40000 ALTER TABLE `lab_bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lab_profiles`
--

DROP TABLE IF EXISTS `lab_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lab_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `organization_name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `license_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lab_address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `governorate` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'الدقهلية',
  `city` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'المنصورة',
  `area` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_email` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service_description` text COLLATE utf8mb4_unicode_ci,
  `home_visit_available` tinyint(1) NOT NULL DEFAULT '1',
  `starting_price` decimal(10,2) DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lab_profiles_user_id_unique` (`user_id`),
  KEY `idx_lab_directory` (`is_verified`,`home_visit_available`,`city`),
  CONSTRAINT `fk_lab_profile_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lab_profiles`
--

LOCK TABLES `lab_profiles` WRITE;
/*!40000 ALTER TABLE `lab_profiles` DISABLE KEYS */;
INSERT INTO `lab_profiles` VALUES (1,8,'معمل النور الطبي','LAB-0021','شارع الجيش - المنصورة','الدقهلية','المنصورة','المنصورة','01234567890','alnour-lab@carehub.local','سحب عينات منزلية، صورة دم كاملة، سكر صائم، وظائف كبد وكلى',1,150.00,1,'2026-12-09 01:20:10'),(2,9,'معمل السلام للتحاليل','LAB-0022','شارع قناة السويس - طلخا','الدقهلية','طلخا','طلخا','01534567890','alsalam-lab@carehub.local','تحاليل منزلية، هرمونات، فيتامين د',1,130.00,1,'2026-12-09 01:20:10'),(3,10,'معمل الشفاء','LAB-0023','ميدان المحطة - المنصورة','الدقهلية','المنصورة','المنصورة','01034567890','alshifa-lab@carehub.local','تحاليل منزلية',1,140.00,0,'2026-12-09 01:20:10');
/*!40000 ALTER TABLE `lab_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lab_results`
--

DROP TABLE IF EXISTS `lab_results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lab_results` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `result_code` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lab_booking_id` bigint unsigned NOT NULL,
  `lab_user_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `test_name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `result_text` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `result_file_path` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `result_date` date NOT NULL,
  `entered_by` bigint unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_one_result_per_booking` (`lab_booking_id`),
  UNIQUE KEY `lab_results_result_code_unique` (`result_code`),
  KEY `fk_result_entered_by` (`entered_by`),
  KEY `idx_result_customer` (`customer_id`,`result_date`),
  KEY `idx_result_lab` (`lab_user_id`,`result_date`),
  CONSTRAINT `fk_result_booking` FOREIGN KEY (`lab_booking_id`) REFERENCES `lab_bookings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_result_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_result_entered_by` FOREIGN KEY (`entered_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_result_lab` FOREIGN KEY (`lab_user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lab_results`
--

LOCK TABLES `lab_results` WRITE;
/*!40000 ALTER TABLE `lab_results` DISABLE KEYS */;
INSERT INTO `lab_results` VALUES (1,'RES-3001',1,8,2,'صورة دم كاملة','الهيموجلوبين 12.8 جم/دل - كرات الدم البيضاء 7200 - الصفائح 250000. النتيجة داخل المعدل الطبيعي.',NULL,'2026-12-09',8,'2026-12-09 01:20:10');
/*!40000 ALTER TABLE `lab_results` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026_12_06_000001_create_carehub_v77_schema',1),(2,'2026_12_09_000002_create_password_reset_tokens_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `title` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `related_type` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `related_code` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notifications_user_read` (`user_id`,`is_read`,`created_at`),
  CONSTRAINT `fk_notification_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,2,'تم قبول طلبك','تم قبول الطلب CH-1001 من مقدم الخدمة أمل حسن إبراهيم.','service','CH-1001',0,'2026-12-09 01:20:10'),(2,2,'نتيجة تحليل جديدة','تم إصدار نتيجة تحليل صورة دم كاملة للحجز LAB-2001.','lab','LAB-2001',0,'2026-12-09 01:20:10'),(3,2,'طلب الدواء قيد التجهيز','طلبك PHR-4001 قيد التجهيز في صيدلية العزبي.','pharmacy','PHR-4001',1,'2026-12-09 01:20:10');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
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
-- Table structure for table `pharmacy_order_items`
--

DROP TABLE IF EXISTS `pharmacy_order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pharmacy_order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pharmacy_order_id` bigint unsigned NOT NULL,
  `medicine_name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `strength` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `unit_price` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pharmacy_item_order` (`pharmacy_order_id`),
  CONSTRAINT `fk_pharmacy_item_order` FOREIGN KEY (`pharmacy_order_id`) REFERENCES `pharmacy_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pharmacy_order_items`
--

LOCK TABLES `pharmacy_order_items` WRITE;
/*!40000 ALTER TABLE `pharmacy_order_items` DISABLE KEYS */;
INSERT INTO `pharmacy_order_items` VALUES (1,1,'باراسيتامول','500 مجم','2 علبة',NULL,45.00),(2,1,'فيتامين د','50000 وحدة','1 علبة',NULL,125.00);
/*!40000 ALTER TABLE `pharmacy_order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pharmacy_orders`
--

DROP TABLE IF EXISTS `pharmacy_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pharmacy_orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_code` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `pharmacy_user_id` bigint unsigned DEFAULT NULL,
  `source_emergency_id` bigint unsigned DEFAULT NULL,
  `patient_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `governorate` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `area` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prescription_path` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'طلب جديد - بانتظار مراجعة الصيدلية',
  `pharmacist_note` text COLLATE utf8mb4_unicode_ci,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `delivery_fee` decimal(10,2) DEFAULT NULL,
  `is_urgent` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pharmacy_orders_order_code_unique` (`order_code`),
  KEY `idx_pharmacy_order_customer` (`customer_id`,`created_at`),
  KEY `idx_pharmacy_order_pharmacy_status` (`pharmacy_user_id`,`status`),
  KEY `idx_pharmacy_order_dispatch` (`status`,`pharmacy_user_id`,`is_urgent`),
  CONSTRAINT `fk_pharmacy_order_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_pharmacy_order_pharmacy` FOREIGN KEY (`pharmacy_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pharmacy_orders`
--

LOCK TABLES `pharmacy_orders` WRITE;
/*!40000 ALTER TABLE `pharmacy_orders` DISABLE KEYS */;
INSERT INTO `pharmacy_orders` VALUES (1,'PHR-4001',2,11,NULL,'سارة أحمد محمود','01012345678','شارع الجمهورية - المنصورة','الدقهلية','المنصورة','المنصورة',NULL,'قيد التجهيز',NULL,185.00,15.00,0,'2026-12-09 01:20:10','2026-12-09 01:20:10'),(2,'PHR-4002',3,12,NULL,'محمد إبراهيم علي','01112345678','شارع البحر - طلخا','الدقهلية','طلخا','طلخا',NULL,'طلب جديد - بانتظار مراجعة الصيدلية',NULL,90.00,NULL,1,'2026-12-09 01:20:10','2026-12-09 01:20:10');
/*!40000 ALTER TABLE `pharmacy_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pharmacy_profiles`
--

DROP TABLE IF EXISTS `pharmacy_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pharmacy_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `organization_name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `license_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pharmacy_address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `governorate` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'الدقهلية',
  `city` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'المنصورة',
  `area` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_email` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_available` tinyint(1) NOT NULL DEFAULT '1',
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pharmacy_profiles_user_id_unique` (`user_id`),
  KEY `idx_pharmacy_directory` (`is_verified`,`delivery_available`,`city`),
  CONSTRAINT `fk_pharmacy_profile_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pharmacy_profiles`
--

LOCK TABLES `pharmacy_profiles` WRITE;
/*!40000 ALTER TABLE `pharmacy_profiles` DISABLE KEYS */;
INSERT INTO `pharmacy_profiles` VALUES (1,11,'صيدلية العزبي','PH-0031','شارع الجمهورية - المنصورة','الدقهلية','المنصورة','المنصورة','01277777777','ezaby@carehub.local',1,1,'2026-12-09 01:20:10'),(2,12,'صيدلية مصر','PH-0032','شارع الترعة - طلخا','الدقهلية','طلخا','طلخا','01577777777','misr-ph@carehub.local',1,1,'2026-12-09 01:20:10'),(3,13,'صيدلية الرحمة','PH-0033','شارع المديرية - المنصورة','الدقهلية','المنصورة','المنصورة','01077777777','rahma-ph@carehub.local',1,0,'2026-12-09 01:20:10');
/*!40000 ALTER TABLE `pharmacy_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `provider_availability`
--

DROP TABLE IF EXISTS `provider_availability`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `provider_availability` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `provider_user_id` bigint unsigned NOT NULL,
  `available_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `slot_status` enum('available','reserved','blocked') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_provider_slot` (`provider_user_id`,`available_date`,`start_time`),
  KEY `idx_availability_date` (`available_date`,`slot_status`),
  CONSTRAINT `fk_availability_provider` FOREIGN KEY (`provider_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `provider_availability`
--

LOCK TABLES `provider_availability` WRITE;
/*!40000 ALTER TABLE `provider_availability` DISABLE KEYS */;
INSERT INTO `provider_availability` VALUES (1,4,'2026-12-10','09:00:00','11:00:00','available','2026-12-09 01:20:10'),(2,4,'2026-12-10','11:00:00','13:00:00','available','2026-12-09 01:20:10'),(3,5,'2026-12-10','10:00:00','12:00:00','available','2026-12-09 01:20:10');
/*!40000 ALTER TABLE `provider_availability` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `provider_profiles`
--

DROP TABLE IF EXISTS `provider_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `provider_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `service_name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `service_category` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `qualification` varchar(180) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `university` varchar(180) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `experience_years` smallint unsigned NOT NULL DEFAULT '0',
  `price` decimal(10,2) DEFAULT NULL,
  `price_unit` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `certificates` text COLLATE utf8mb4_unicode_ci,
  `verified` tinyint(1) NOT NULL DEFAULT '0',
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `average_rating` decimal(3,2) NOT NULL DEFAULT '0.00',
  `review_count` int unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `provider_profiles_user_id_unique` (`user_id`),
  KEY `idx_provider_category_available` (`service_category`,`is_available`,`verified`),
  CONSTRAINT `fk_provider_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `provider_profiles`
--

LOCK TABLES `provider_profiles` WRITE;
/*!40000 ALTER TABLE `provider_profiles` DISABLE KEYS */;
INSERT INTO `provider_profiles` VALUES (1,4,'رعاية كبار السن','الرعاية المنزلية','بكالوريوس تمريض','جامعة المنصورة',6,350.00,'للساعة','خبرة في رعاية كبار السن والمرافقة المنزلية ومتابعة الحالات داخل المنزل.','دورة إسعافات أولية - دورة رعاية مسنين',1,1,4.60,12),(2,5,'مرافق منزلي','الرعاية المنزلية','دبلوم تمريض','معهد فني صحي',4,300.00,'للزيارة','خبرة في رعاية كبار السن والمرافقة المنزلية ومتابعة الحالات داخل المنزل.','دورة إسعافات أولية - دورة رعاية مسنين',1,1,4.20,7),(3,6,'رعاية كبار السن','الرعاية المنزلية','مؤهل متوسط','التعليم الفني',3,280.00,'لليوم','خبرة في رعاية كبار السن والمرافقة المنزلية ومتابعة الحالات داخل المنزل.','دورة إسعافات أولية - دورة رعاية مسنين',1,1,4.80,3),(4,7,'مرافق منزلي','الرعاية المنزلية','بكالوريوس تمريض','جامعة طنطا',2,250.00,'للزيارة','خبرة في رعاية كبار السن والمرافقة المنزلية ومتابعة الحالات داخل المنزل.','دورة إسعافات أولية - دورة رعاية مسنين',0,1,0.00,0);
/*!40000 ALTER TABLE `provider_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned DEFAULT NULL,
  `provider_user_id` bigint unsigned DEFAULT NULL,
  `service_booking_id` bigint unsigned DEFAULT NULL,
  `lab_booking_id` bigint unsigned DEFAULT NULL,
  `rating` tinyint unsigned NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_review_service` (`service_booking_id`),
  UNIQUE KEY `uq_review_lab` (`lab_booking_id`),
  KEY `fk_review_customer` (`customer_id`),
  KEY `idx_reviews_provider` (`provider_user_id`,`created_at`),
  CONSTRAINT `fk_review_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_review_lab` FOREIGN KEY (`lab_booking_id`) REFERENCES `lab_bookings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_review_provider` FOREIGN KEY (`provider_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_review_service` FOREIGN KEY (`service_booking_id`) REFERENCES `service_bookings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_review_rating` CHECK ((`rating` between 1 and 5)),
  CONSTRAINT `chk_review_target` CHECK ((((`service_booking_id` is not null) and (`lab_booking_id` is null)) or ((`service_booking_id` is null) and (`lab_booking_id` is not null))))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,2,4,2,NULL,5,'متعاونة ومحترمة ومحترفة في التعامل.','2026-12-09 01:20:10');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_bookings`
--

DROP TABLE IF EXISTS `service_bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned DEFAULT NULL,
  `provider_user_id` bigint unsigned DEFAULT NULL,
  `service_id` bigint unsigned DEFAULT NULL,
  `service_name_snapshot` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `governorate` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `area` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `booking_date` date DEFAULT NULL,
  `booking_time` time DEFAULT NULL,
  `is_urgent` tinyint(1) NOT NULL DEFAULT '0',
  `price` decimal(10,2) DEFAULT NULL,
  `price_unit` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'بانتظار موافقة مقدم الخدمة',
  `last_rejected_by` bigint unsigned DEFAULT NULL,
  `accepted_at` datetime DEFAULT NULL,
  `started_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `service_bookings_booking_code_unique` (`booking_code`),
  KEY `fk_service_catalog` (`service_id`),
  KEY `fk_service_last_reject` (`last_rejected_by`),
  KEY `idx_service_customer` (`customer_id`,`created_at`),
  KEY `idx_service_provider_status` (`provider_user_id`,`status`),
  KEY `idx_service_dispatch` (`status`,`is_urgent`,`city`,`area`),
  CONSTRAINT `fk_service_catalog` FOREIGN KEY (`service_id`) REFERENCES `service_catalog` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_service_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_service_last_reject` FOREIGN KEY (`last_rejected_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_service_provider` FOREIGN KEY (`provider_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_bookings`
--

LOCK TABLES `service_bookings` WRITE;
/*!40000 ALTER TABLE `service_bookings` DISABLE KEYS */;
INSERT INTO `service_bookings` VALUES (1,'CH-1001',2,4,1,'رعاية كبار السن','سارة أحمد محمود','01012345678','الدقهلية','المنصورة','المنصورة','شارع الجمهورية - المنصورة','2026-12-11','10:00:00',0,350.00,'للساعة',NULL,'قيد التنفيذ',NULL,'2026-12-08 01:20:10',NULL,NULL,'2026-12-09 01:20:10','2026-12-09 01:20:10'),(2,'CH-1002',2,4,1,'رعاية كبار السن','سارة أحمد محمود','01012345678','الدقهلية','المنصورة','المنصورة','شارع الجمهورية - المنصورة','2026-12-03','09:00:00',0,350.00,'للساعة',NULL,'مكتمل',NULL,'2026-12-02 01:20:10',NULL,'2026-12-03 01:20:10','2026-12-09 01:20:10','2026-12-09 01:20:10'),(3,'CH-1003',3,5,2,'مرافق ورعاية منزلية','محمد إبراهيم علي','01112345678','الدقهلية','طلخا','طلخا','شارع البحر - طلخا','2026-12-12','16:00:00',1,300.00,'للزيارة',NULL,'بانتظار موافقة مقدم الخدمة',NULL,NULL,NULL,NULL,'2026-12-09 01:20:10','2026-12-09 01:20:10');
/*!40000 ALTER TABLE `service_bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_catalog`
--

DROP TABLE IF EXISTS `service_catalog`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_catalog` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `service_name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `default_price` decimal(10,2) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `idx_service_category_active` (`category`,`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_catalog`
--

LOCK TABLES `service_catalog` WRITE;
/*!40000 ALTER TABLE `service_catalog` DISABLE KEYS */;
INSERT INTO `service_catalog` VALUES (1,'رعاية كبار السن','الرعاية المنزلية','رعاية ومرافقة يومية داخل المنزل وفق احتياجات الأسرة',350.00,1),(2,'مرافق ورعاية منزلية','الرعاية المنزلية','مساعدة في الأنشطة اليومية داخل المنزل',300.00,1),(3,'سحب عينات وتحاليل منزلية','الخدمات الطبية','حجز سحب العينات من المنزل مع معمل طبي',150.00,1),(4,'طلب الأدوية والتوصيل','الخدمات الصيدلية','إرسال طلب الدواء والوصفة ومتابعة التجهيز والتوصيل',45.00,1);
/*!40000 ALTER TABLE `service_catalog` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `public_id` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('customer','provider','lab','pharmacy','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `status` enum('pending','approved','active','suspended','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `gender` enum('male','female','other','not_specified') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `governorate` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'الدقهلية',
  `city` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'المنصورة',
  `area` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo_path` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_public_id_unique` (`public_id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `idx_users_role_status` (`role`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'CH-ADMIN-001','إدارة CareHub','admin@carehub.local','01000000001','$2y$12$xt93ih6ig.4VZ7G7e0Sb7.aZqYTN2xUwk6CQu60zuof4pxT4QeO0e','admin','active',NULL,'الدقهلية','المنصورة',NULL,NULL,NULL,'2026-12-09 01:20:10','2026-12-09 01:20:10'),(2,'CHU-00000001','سارة أحمد محمود','sara@carehub.local','01012345678','$2y$12$xt93ih6ig.4VZ7G7e0Sb7.aZqYTN2xUwk6CQu60zuof4pxT4QeO0e','customer','active','female','الدقهلية','المنصورة','المنصورة','شارع الجمهورية - المنصورة',NULL,'2026-12-09 01:20:10','2026-12-09 01:20:10'),(3,'CHU-00000002','محمد إبراهيم علي','mohamed@carehub.local','01112345678','$2y$12$xt93ih6ig.4VZ7G7e0Sb7.aZqYTN2xUwk6CQu60zuof4pxT4QeO0e','customer','active','male','الدقهلية','المنصورة','طلخا','شارع البحر - طلخا',NULL,'2026-12-09 01:20:10','2026-12-09 01:20:10'),(4,'CHU-00000011','أمل حسن إبراهيم','amal@carehub.local','01212345678','$2y$12$xt93ih6ig.4VZ7G7e0Sb7.aZqYTN2xUwk6CQu60zuof4pxT4QeO0e','provider','approved','female','الدقهلية','المنصورة','المنصورة',NULL,NULL,'2026-12-09 01:20:10','2026-12-09 01:20:10'),(5,'CHU-00000012','محمود عبد الله سعيد','mahmoud@carehub.local','01512345678','$2y$12$xt93ih6ig.4VZ7G7e0Sb7.aZqYTN2xUwk6CQu60zuof4pxT4QeO0e','provider','approved','male','الدقهلية','المنصورة','طلخا',NULL,NULL,'2026-12-09 01:20:10','2026-12-09 01:20:10'),(6,'CHU-00000013','هدى سمير فؤاد','hoda@carehub.local','01098765432','$2y$12$xt93ih6ig.4VZ7G7e0Sb7.aZqYTN2xUwk6CQu60zuof4pxT4QeO0e','provider','approved','female','الدقهلية','المنصورة','القاهرة',NULL,NULL,'2026-12-09 01:20:10','2026-12-09 01:20:10'),(7,'CHU-00000014','كريم مصطفى كامل','karim@carehub.local','01198765432','$2y$12$xt93ih6ig.4VZ7G7e0Sb7.aZqYTN2xUwk6CQu60zuof4pxT4QeO0e','provider','pending','male','الدقهلية','المنصورة','المنصورة',NULL,NULL,'2026-12-09 01:20:10','2026-12-09 01:20:10'),(8,'CHU-00000021','معمل النور الطبي','alnour-lab@carehub.local','01234567890','$2y$12$xt93ih6ig.4VZ7G7e0Sb7.aZqYTN2xUwk6CQu60zuof4pxT4QeO0e','lab','approved',NULL,'الدقهلية','المنصورة','المنصورة','شارع الجيش - المنصورة',NULL,'2026-12-09 01:20:10','2026-12-09 01:20:10'),(9,'CHU-00000022','معمل السلام للتحاليل','alsalam-lab@carehub.local','01534567890','$2y$12$xt93ih6ig.4VZ7G7e0Sb7.aZqYTN2xUwk6CQu60zuof4pxT4QeO0e','lab','approved',NULL,'الدقهلية','المنصورة','طلخا','شارع قناة السويس - طلخا',NULL,'2026-12-09 01:20:10','2026-12-09 01:20:10'),(10,'CHU-00000023','معمل الشفاء','alshifa-lab@carehub.local','01034567890','$2y$12$xt93ih6ig.4VZ7G7e0Sb7.aZqYTN2xUwk6CQu60zuof4pxT4QeO0e','lab','pending',NULL,'الدقهلية','المنصورة','المنصورة','ميدان المحطة - المنصورة',NULL,'2026-12-09 01:20:10','2026-12-09 01:20:10'),(11,'CHU-00000031','صيدلية العزبي','ezaby@carehub.local','01277777777','$2y$12$xt93ih6ig.4VZ7G7e0Sb7.aZqYTN2xUwk6CQu60zuof4pxT4QeO0e','pharmacy','approved',NULL,'الدقهلية','المنصورة','المنصورة','شارع الجمهورية - المنصورة',NULL,'2026-12-09 01:20:10','2026-12-09 01:20:10'),(12,'CHU-00000032','صيدلية مصر','misr-ph@carehub.local','01577777777','$2y$12$xt93ih6ig.4VZ7G7e0Sb7.aZqYTN2xUwk6CQu60zuof4pxT4QeO0e','pharmacy','approved',NULL,'الدقهلية','المنصورة','طلخا','شارع الترعة - طلخا',NULL,'2026-12-09 01:20:10','2026-12-09 01:20:10'),(13,'CHU-00000033','صيدلية الرحمة','rahma-ph@carehub.local','01077777777','$2y$12$xt93ih6ig.4VZ7G7e0Sb7.aZqYTN2xUwk6CQu60zuof4pxT4QeO0e','pharmacy','pending',NULL,'الدقهلية','المنصورة','المنصورة','شارع المديرية - المنصورة',NULL,'2026-12-09 01:20:10','2026-12-09 01:20:10');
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

-- Dump completed on 2026-12-09  3:20:10
