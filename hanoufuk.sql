/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.8.6-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: u409866864_hanoufuk
-- ------------------------------------------------------
-- Server version	11.8.6-MariaDB-log

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `about_us`
--

DROP TABLE IF EXISTS `about_us`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `about_us` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `about_us` text DEFAULT NULL,
  `title` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `about_us`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `about_us` WRITE;
/*!40000 ALTER TABLE `about_us` DISABLE KEYS */;
/*!40000 ALTER TABLE `about_us` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `accreditation_institute`
--

DROP TABLE IF EXISTS `accreditation_institute`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `accreditation_institute` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `institute_id` bigint(20) unsigned NOT NULL,
  `accreditation_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `accreditation_institute_institute_id_foreign` (`institute_id`),
  KEY `accreditation_institute_accreditation_id_foreign` (`accreditation_id`)
) ENGINE=InnoDB AUTO_INCREMENT=134 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accreditation_institute`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `accreditation_institute` WRITE;
/*!40000 ALTER TABLE `accreditation_institute` DISABLE KEYS */;
INSERT INTO `accreditation_institute` VALUES
(1,1,1,'2025-11-17 16:01:44','2025-11-17 16:01:44'),
(2,2,1,NULL,NULL),
(3,3,1,NULL,NULL),
(4,4,1,NULL,NULL),
(5,5,4,NULL,NULL),
(6,8,4,NULL,NULL),
(7,9,4,NULL,NULL),
(8,11,3,NULL,NULL),
(9,11,5,NULL,NULL),
(10,11,4,NULL,NULL),
(11,11,9,NULL,NULL),
(12,11,22,NULL,NULL),
(13,11,25,NULL,NULL),
(16,12,3,NULL,NULL),
(17,12,9,NULL,NULL),
(18,12,10,NULL,NULL),
(19,12,11,NULL,NULL),
(20,12,12,NULL,NULL),
(21,12,13,NULL,NULL),
(22,12,14,NULL,NULL),
(23,12,15,NULL,NULL),
(24,12,16,NULL,NULL),
(25,12,17,NULL,NULL),
(26,13,3,NULL,NULL),
(27,13,4,NULL,NULL),
(28,13,5,NULL,NULL),
(29,13,6,NULL,NULL),
(30,13,7,NULL,NULL),
(31,13,8,NULL,NULL),
(32,14,3,NULL,NULL),
(33,14,9,NULL,NULL),
(34,14,18,NULL,NULL),
(35,14,19,NULL,NULL),
(36,14,20,NULL,NULL),
(37,14,21,NULL,NULL),
(38,15,3,NULL,NULL),
(39,15,9,NULL,NULL),
(40,15,13,NULL,NULL),
(41,16,3,NULL,NULL),
(42,16,9,NULL,NULL),
(43,16,22,NULL,NULL),
(44,16,23,NULL,NULL),
(45,16,24,NULL,NULL),
(46,16,25,NULL,NULL),
(47,17,3,NULL,NULL),
(48,17,9,NULL,NULL),
(52,19,3,NULL,NULL),
(55,20,3,NULL,NULL),
(56,20,9,NULL,NULL),
(59,21,3,NULL,NULL),
(60,21,10,NULL,NULL),
(61,21,28,NULL,NULL),
(62,21,30,NULL,NULL),
(63,23,3,NULL,NULL),
(65,24,3,NULL,NULL),
(66,24,9,NULL,NULL),
(67,24,15,NULL,NULL),
(68,25,3,NULL,NULL),
(69,25,9,NULL,NULL),
(71,26,3,NULL,NULL),
(72,26,9,NULL,NULL),
(74,27,3,NULL,NULL),
(75,27,9,NULL,NULL),
(76,27,20,NULL,NULL),
(77,18,3,NULL,NULL),
(78,18,4,NULL,NULL),
(79,18,5,NULL,NULL),
(80,18,9,NULL,NULL),
(81,18,22,NULL,NULL),
(82,18,25,NULL,NULL),
(83,18,26,NULL,NULL),
(84,18,27,NULL,NULL),
(85,19,4,NULL,NULL),
(86,19,5,NULL,NULL),
(87,19,6,NULL,NULL),
(88,19,9,NULL,NULL),
(89,22,3,NULL,NULL),
(90,22,5,NULL,NULL),
(91,22,7,NULL,NULL),
(92,22,8,NULL,NULL),
(93,22,9,NULL,NULL),
(94,22,11,NULL,NULL),
(95,22,20,NULL,NULL),
(96,22,23,NULL,NULL),
(97,22,25,NULL,NULL),
(98,23,11,NULL,NULL),
(99,23,20,NULL,NULL),
(100,25,4,NULL,NULL),
(101,25,5,NULL,NULL),
(102,25,6,NULL,NULL),
(103,26,4,NULL,NULL),
(104,26,22,NULL,NULL),
(105,26,26,NULL,NULL),
(106,28,3,NULL,NULL),
(107,28,9,NULL,NULL),
(108,29,3,NULL,NULL),
(109,29,9,NULL,NULL),
(110,30,3,NULL,NULL),
(111,30,4,NULL,NULL),
(112,30,5,NULL,NULL),
(113,30,9,NULL,NULL),
(114,30,22,NULL,NULL),
(115,30,25,NULL,NULL),
(116,30,26,NULL,NULL),
(117,30,27,NULL,NULL),
(118,31,3,NULL,NULL),
(119,31,4,NULL,NULL),
(120,31,9,NULL,NULL),
(121,31,22,NULL,NULL),
(122,31,26,NULL,NULL),
(123,32,3,NULL,NULL),
(124,32,4,NULL,NULL),
(125,32,5,NULL,NULL),
(126,32,9,NULL,NULL),
(127,32,10,NULL,NULL),
(128,32,11,NULL,NULL),
(129,32,18,NULL,NULL),
(130,32,19,NULL,NULL),
(131,32,22,NULL,NULL),
(132,32,26,NULL,NULL),
(133,32,29,NULL,NULL);
/*!40000 ALTER TABLE `accreditation_institute` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `accreditations`
--

DROP TABLE IF EXISTS `accreditations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `accreditations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`name`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `accreditations`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `accreditations` WRITE;
/*!40000 ALTER TABLE `accreditations` DISABLE KEYS */;
INSERT INTO `accreditations` VALUES
(3,'{\"en\":\"BRITISHCOUNCIL\",\"ar\":\"المجلس الثقافي البريطاني\"}','2026-02-16 15:30:37','2026-02-16 15:30:37'),
(4,'{\"en\":\"ACELS\",\"ar\":\"المجلس الاستشاري لمدارس اللغة الإنجليزية\"}','2026-02-16 15:31:33','2026-02-16 15:31:33'),
(5,'{\"en\":\"LANGUAGES CANADA\",\"ar\":\"لغات كندا\"}','2026-02-16 15:34:00','2026-02-16 15:34:00'),
(6,'{\"en\":\"ENGLISH AUSTRALIA\",\"ar\":\"الإنجليزية في أستراليا\"}','2026-02-16 15:35:27','2026-02-16 15:35:27'),
(7,'{\"en\":\"ACCET\",\"ar\":\"مجلس اعتماد التعليم والتدريب المستمر\"}','2026-02-16 15:36:39','2026-02-16 15:36:39'),
(8,'{\"en\":\"ENGLISH NEW ZEALAND\",\"ar\":\"اللغة الإنجليزية في نيوزيلندا\"}','2026-02-16 15:37:53','2026-02-16 15:37:53'),
(9,'{\"en\":\"ENGLISH UK MEMBER\",\"ar\":\"عضو في إنجلش يو كيه\"}','2026-02-16 15:40:54','2026-02-16 15:40:54'),
(10,'{\"en\":\"IELTS\",\"ar\":\"نظام اختبار اللغة الإنجليزية الدولي\"}','2026-02-16 15:42:00','2026-02-16 15:42:00'),
(11,'{\"en\":\"PRIVATE FURTHER EDUCATION\",\"ar\":\"التعليم الخاص المتقدم\"}','2026-02-16 15:43:14','2026-02-16 15:43:14'),
(12,'{\"en\":\"RALSA\",\"ar\":\"جمعية المدارس الإقليمية المعتمدة للغات\"}','2026-02-16 15:47:01','2026-02-16 15:47:01'),
(13,'{\"en\":\"TRINITY COLLEGE LONDON\",\"ar\":\"كلية ترينيتي لندن\"}','2026-02-16 15:48:23','2026-02-16 15:48:23'),
(14,'{\"en\":\"ATHENA TEACHER TRAINING\",\"ar\":\"أثينا لتدريب المعلمين\"}','2026-02-16 15:49:26','2026-02-16 15:49:26'),
(15,'{\"en\":\"ENGLISH UK SOUTH\",\"ar\":\"إنجلش يو كيه الجنوب\"}','2026-02-16 15:50:28','2026-02-16 15:50:28'),
(16,'{\"en\":\"LCCI\",\"ar\":\"غرفة تجارة وصناعة لندن\"}','2026-02-16 15:51:35','2026-02-16 15:51:35'),
(17,'{\"en\":\"BOURNEMOUTH UNIVERSITY\",\"ar\":\"جامعة بورنموث\"}','2026-02-16 15:52:40','2026-02-16 15:52:40'),
(18,'{\"en\":\"IALC\",\"ar\":\"الجمعية الدولية لمراكز اللغة\"}','2026-02-16 15:53:45','2026-02-16 15:53:45'),
(19,'{\"en\":\"OET\",\"ar\":\"اختبار اللغة الإنجليزية المهني\"}','2026-02-16 15:54:21','2026-02-16 15:54:21'),
(20,'{\"en\":\"CAMRIDGE ENGLISH\",\"ar\":\"كامبريدج للغة الإنجليزية\"}','2026-02-16 15:55:12','2026-02-16 15:55:12'),
(21,'{\"en\":\"TRINITY\",\"ar\":\"ترينيتي\"}','2026-02-16 15:55:57','2026-02-16 15:55:57'),
(22,'{\"en\":\"ALTO\",\"ar\":\"منظمة تدريب لغوي معتمدة\"}','2026-02-16 15:57:21','2026-02-16 15:57:21'),
(23,'{\"en\":\"ENGLISH US\",\"ar\":\"الإنجليزية – الولايات المتحدة\"}','2026-02-16 15:58:22','2026-02-16 15:58:22'),
(24,'{\"en\":\"CEA\",\"ar\":\"لجنة اعتماد برامج اللغة الإنجليزية\"}','2026-02-16 15:59:03','2026-02-16 15:59:03'),
(25,'{\"en\":\"BPPE\",\"ar\":\"مكتب التعليم الخاص بعد الثانوي\"}','2026-02-16 15:59:45','2026-02-16 15:59:45'),
(26,'{\"en\":\"marketing english in irland\",\"ar\":\"تسويق اللغة الإنجليزية في أيرلندا\"}','2026-02-18 23:49:06','2026-02-18 23:49:06'),
(27,'{\"en\":\"ptib\",\"ar\":\"فرع مؤسسات التدريب الخاصة\"}','2026-02-18 23:50:01','2026-02-18 23:50:01'),
(28,'{\"en\":\"ASIC\",\"ar\":\"هيئة اعتماد المدارس والكليات والجامعات الدولية\"}','2026-03-07 13:30:16','2026-03-07 13:30:16'),
(29,'{\"en\":\"LanguageCert\",\"ar\":\"شهادات وامتحانات اللغة الإنجليزية الدولية لانجويتش سيرت\"}','2026-03-07 13:30:49','2026-03-07 13:30:49'),
(30,'{\"en\":\"UKRLP\",\"ar\":\"سجل مقدمي التعليم في المملكة المتحدة\"}','2026-03-07 13:31:09','2026-03-07 13:31:09'),
(31,'{\"en\":\"Accredited English Language School in the UK\",\"ar\":\"مدرسة لغة إنجليزية معتمدة في المملكة المتحدة\"}','2026-03-08 14:27:44','2026-03-08 14:27:44'),
(32,'{\"en\":\"Approved English Language Institute\",\"ar\":\"معهد لغة إنجليزية معتمد\"}','2026-03-08 14:28:24','2026-03-08 14:28:24');
/*!40000 ALTER TABLE `accreditations` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `areas`
--

DROP TABLE IF EXISTS `areas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `areas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`name`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `areas`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `areas` WRITE;
/*!40000 ALTER TABLE `areas` DISABLE KEYS */;
/*!40000 ALTER TABLE `areas` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `banners` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`title`)),
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `active` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banners`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
INSERT INTO `banners` VALUES
(2,'{\"ar\":\"mada1ertyh56\",\"en\":\"mada1s@gmail.comdsvsd\"}','{\"en\":\"للل\",\"ar\":\"للل\"}','2025-11-04 21:13:49','2026-01-26 13:26:47',NULL);
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `bookings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `extra_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`extra_data`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(4) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=131 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES
(105,13,9,NULL,NULL,NULL,'{\"extra_data\":{\"institutes_id\":\"4\",\"offer_id\":\"4\"}}','2026-02-06 13:10:20','2026-03-02 11:58:48',2),
(106,13,9,NULL,NULL,NULL,'{\"extra_data\":{\"institutes_id\":\"1\",\"courses\":[{\"id\":\"2\",\"title\":\"\\u062f\\u0648\\u0631\\u0629 \\u0642\\u0635\\u064a\\u0631\\u0629\",\"hours\":\"5\",\"price\":\"50.00\",\"is_new\":\"true\",\"description\":null,\"duration_weeks\":null,\"image_url\":\"https:\\/\\/admin.hanoufuk.io\\/storage\\/40\\/clotes.jpg\",\"created_at\":\"2025-12-23\",\"isChoosen\":\"true\",\"durationWeeksCourses\":{\"id\":\"1\",\"name\":\"1 \\u0627\\u0633\\u0628\\u0648\\u0639\"}}],\"housings\":null,\"airport_pickups\":[{\"id\":\"1\",\"title\":\"hhh\",\"description\":\"hhh\",\"price\":\"50.00\",\"isChoosen\":\"1\"}],\"insurances\":[{\"id\":\"1\",\"title\":\"\\u062a\\u0623\\u0645\\u064a\\u0646 \\u0635\\u062d\\u064a\",\"description\":\"\\u0648\\u0635\\u0641 \\u0627\\u0644\\u062a\\u0623\\u0645\\u064a\\u0646\",\"price\":\"200.00\",\"duration_weeks\":\"12\",\"isChoosen\":\"1\"}],\"total\":\"300.0\",\"total_courses\":\"50.0\",\"total_housings\":\"0\",\"total_airport_pickups\":\"50.0\",\"total_insurances\":\"200.0\"}}','2026-02-06 14:33:52','2026-03-02 10:58:36',2),
(107,16,9,'zaki zaki zaki','+966123456789','zaki20@gmail.com','{\"extra_data\":{\"country_id\":\"1\",\"gpa_id\":\"4\",\"wayPay_id\":\"1\",\"englishCourse_id\":\"1\",\"preferredTime_id\":\"2\",\"nationality_id\":\"1\",\"Study_request\":\"enginregging\"}}','2026-02-08 16:11:11','2026-03-02 11:54:07',2),
(108,9,9,'zaki zaki zaki','+966123456789','zaki20@gmail.com','{\"extra_data\":{\"description\":\"zaki zaki zaki zaki zaki\"}}','2026-02-17 19:59:42','2026-03-02 00:20:51',2),
(109,2,9,'اتمنابسبتننن','+966123365856','zaki_online@gmail.com','{\"extra_data\":{\"description\":\"hjktsdukjgssgjkjfdd\"}}','2026-02-17 20:17:44','2026-03-05 13:59:08',1),
(110,13,9,NULL,NULL,NULL,'{\"extra_data\":{\"institutes_id\":\"11\",\"courses\":[{\"id\":\"126\",\"title\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"hours\":null,\"price\":\"1285.00\",\"is_new\":\"false\",\"description\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 \\u0639\\u0634\\u0631\\u064a\\u0646 \\u062f\\u0631\\u0633 \\u0641\\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639  45 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633  \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 15 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"duration_weeks\":null,\"image_url\":null,\"created_at\":\"2026-02-20\",\"isChoosen\":\"true\"}],\"housings\":[{\"id\":\"5\",\"title\":\"\\u0627\\u0642\\u0627\\u0645\\u0647 \\u0645\\u0639 \\u0639\\u0627\\u0626\\u0644\\u0647\",\"description\":\"\\u063a\\u0631\\u0641\\u0629 \\u062e\\u0627\\u0635\\u0647+\\u062d\\u0645\\u0627\\u0645 \\u0645\\u0634\\u062a\\u0631\\u0643+\\u0628\\u062f\\u0648\\u0646 \\u0648\\u062c\\u0628\\u0627\\u062a\",\"price\":\"1159.00\",\"duration_weeks\":\"1\",\"isChoosen\":\"true\"}],\"airport_pickups\":[{\"id\":\"2\",\"title\":\"\\u0628\\u062f\\u0648\\u0646 \\u0627\\u0633\\u062a\\u0642\\u0628\\u0627\\u0644\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u0627\\u0633\\u062a\\u0642\\u0628\\u0627\\u0644 \\u0627\\u0644\\u0645\\u0637\\u0627\\u0631\",\"price\":\"0.00\",\"isChoosen\":\"1\"}],\"insurances\":[{\"id\":\"3\",\"title\":\"\\u0628\\u062f\\u0648\\u0646 \\u0627\\u0644\\u062a\\u0627\\u0645\\u064a\\u0646 \\u0627\\u0644\\u062f\\u0631\\u0627\\u0633\\u064a\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u0627\\u0644\\u062a\\u0627\\u0645\\u064a\\u0646 \\u0627\\u0644\\u062f\\u0631\\u0627\\u0633\\u064a\",\"price\":\"0.00\",\"duration_weeks\":null,\"isChoosen\":\"1\"}],\"total\":\"12724.0\",\"total_courses\":\"11565.0\",\"total_housings\":\"1159.0\",\"total_airport_pickups\":\"0.0\",\"total_insurances\":\"0.0\"}}','2026-02-25 00:45:45','2026-03-02 11:53:38',2),
(111,17,9,'dgjljfdsdhk','+966122877865','zaki_online@gmail.com','{\"extra_data\":{\"description\":\"fhklhdsdhkk\"}}','2026-03-01 15:41:53','2026-03-03 22:45:06',2),
(112,16,9,'cvhjkjhfsdf','+966122345669','zaki_online@gmail.com','{\"extra_data\":{\"country_id\":\"1\",\"gpa_id\":\"2\",\"wayPay_id\":\"1\",\"englishCourse_id\":\"1\",\"preferredTime_id\":\"2\",\"nationality_id\":\"1\",\"Study_request\":\"njjhfddgh\"}}','2026-03-05 14:30:11','2026-03-05 14:30:11',0),
(113,13,9,NULL,NULL,NULL,'{\"extra_data\":{\"institutes_id\":\"12\",\"courses\":[{\"id\":\"166\",\"title\":\"General Course\",\"hours\":null,\"price\":\"1037.00\",\"is_new\":\"false\",\"description\":\"It consists of 20 lessons per week, each lesson 45 minutes, totaling 15 hours per week.\",\"duration_weeks\":null,\"image_url\":null,\"created_at\":\"2026-03-04\",\"isChoosen\":\"true\"}],\"housings\":[{\"id\":\"4\",\"title\":\"I don\'t need to book accommodation\",\"description\":\"I don\'t need to book accommodation\",\"price\":\"0.00\",\"duration_weeks\":\"0\",\"isChoosen\":\"true\"}],\"airport_pickups\":[{\"id\":\"2\",\"title\":\"Without airport pickup\",\"description\":\"I do not need airport pickup\",\"price\":\"0.00\",\"isChoosen\":\"1\"}],\"insurances\":null,\"total\":\"1037.0\",\"total_courses\":\"1037.0\",\"total_housings\":\"0.0\",\"total_airport_pickups\":\"0.0\",\"total_insurances\":\"0.0\"}}','2026-03-10 07:00:46','2026-03-10 07:00:46',0),
(114,13,9,NULL,NULL,NULL,'{\"extra_data\":{\"institutes_id\":\"12\",\"courses\":[{\"id\":\"166\",\"title\":\"General Course\",\"hours\":null,\"price\":\"1037.00\",\"is_new\":\"false\",\"description\":\"It consists of 20 lessons per week, each lesson 45 minutes, totaling 15 hours per week.\",\"duration_weeks\":null,\"image_url\":null,\"created_at\":\"2026-03-04\",\"isChoosen\":\"true\"}],\"housings\":[{\"id\":\"4\",\"title\":\"I don\'t need to book accommodation\",\"description\":\"I don\'t need to book accommodation\",\"price\":\"0.00\",\"duration_weeks\":\"0\",\"isChoosen\":\"true\"}],\"airport_pickups\":[{\"id\":\"2\",\"title\":\"Without airport pickup\",\"description\":\"I do not need airport pickup\",\"price\":\"0.00\",\"isChoosen\":\"1\"}],\"insurances\":null,\"total\":\"1037.0\",\"total_courses\":\"1037.0\",\"total_housings\":\"0.0\",\"total_airport_pickups\":\"0.0\",\"total_insurances\":\"0.0\"}}','2026-03-10 07:00:54','2026-03-10 07:00:54',0),
(115,13,14,NULL,NULL,NULL,'{\"extra_data\":{\"institutes_id\":\"13\",\"courses\":null,\"housings\":[{\"id\":\"4\",\"title\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u062d\\u062c\\u0632 \\u0633\\u0643\\u0646\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u062d\\u062c\\u0632 \\u0633\\u0643\\u0646\",\"price\":\"0.00\",\"duration_weeks\":\"0\",\"isChoosen\":\"true\"}],\"airport_pickups\":[{\"id\":\"2\",\"title\":\"\\u0628\\u062f\\u0648\\u0646 \\u0627\\u0633\\u062a\\u0642\\u0628\\u0627\\u0644\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u0627\\u0633\\u062a\\u0642\\u0628\\u0627\\u0644 \\u0627\\u0644\\u0645\\u0637\\u0627\\u0631\",\"price\":\"0.00\",\"isChoosen\":\"1\"}],\"insurances\":[{\"id\":\"3\",\"title\":\"\\u0628\\u062f\\u0648\\u0646 \\u0627\\u0644\\u062a\\u0627\\u0645\\u064a\\u0646 \\u0627\\u0644\\u062f\\u0631\\u0627\\u0633\\u064a\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u0627\\u0644\\u062a\\u0627\\u0645\\u064a\\u0646 \\u0627\\u0644\\u062f\\u0631\\u0627\\u0633\\u064a\",\"price\":\"0.00\",\"duration_weeks\":null,\"isChoosen\":\"1\"}],\"total\":\"0.0\",\"total_courses\":\"0.0\",\"total_housings\":\"0.0\",\"total_airport_pickups\":\"0.0\",\"total_insurances\":\"0.0\"}}','2026-04-24 19:25:08','2026-04-24 19:25:08',0),
(116,13,14,NULL,NULL,NULL,'{\"extra_data\":{\"institutes_id\":\"11\",\"courses\":[{\"id\":\"161\",\"title\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"hours\":null,\"price\":\"1285.00\",\"is_new\":\"false\",\"description\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 \\u0639\\u0634\\u0631\\u064a\\u0646 \\u062f\\u0631\\u0633 \\u0641\\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639  45 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633  \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 15 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"duration_weeks\":null,\"image_url\":null,\"created_at\":\"2026-03-04\",\"isChoosen\":\"true\"}],\"housings\":[{\"id\":\"4\",\"title\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u062d\\u062c\\u0632 \\u0633\\u0643\\u0646\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u062d\\u062c\\u0632 \\u0633\\u0643\\u0646\",\"price\":\"0.00\",\"duration_weeks\":\"0\",\"isChoosen\":\"true\"}],\"airport_pickups\":[{\"id\":\"2\",\"title\":\"\\u0628\\u062f\\u0648\\u0646 \\u0627\\u0633\\u062a\\u0642\\u0628\\u0627\\u0644\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u0627\\u0633\\u062a\\u0642\\u0628\\u0627\\u0644 \\u0627\\u0644\\u0645\\u0637\\u0627\\u0631\",\"price\":\"0.00\",\"isChoosen\":\"1\"}],\"insurances\":[{\"id\":\"3\",\"title\":\"\\u0628\\u062f\\u0648\\u0646 \\u0627\\u0644\\u062a\\u0627\\u0645\\u064a\\u0646 \\u0627\\u0644\\u062f\\u0631\\u0627\\u0633\\u064a\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u0627\\u0644\\u062a\\u0627\\u0645\\u064a\\u0646 \\u0627\\u0644\\u062f\\u0631\\u0627\\u0633\\u064a\",\"price\":\"0.00\",\"duration_weeks\":null,\"isChoosen\":\"1\"}],\"total\":\"1285.0\",\"total_courses\":\"1285.0\",\"total_housings\":\"0.0\",\"total_airport_pickups\":\"0.0\",\"total_insurances\":\"0.0\"}}','2026-04-24 19:25:54','2026-04-24 19:25:54',0),
(117,13,14,NULL,NULL,NULL,'{\"extra_data\":{\"institutes_id\":\"11\",\"courses\":[{\"id\":\"161\",\"title\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"hours\":null,\"price\":\"1285.00\",\"is_new\":\"false\",\"description\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 \\u0639\\u0634\\u0631\\u064a\\u0646 \\u062f\\u0631\\u0633 \\u0641\\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639  45 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633  \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 15 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"duration_weeks\":null,\"image_url\":null,\"created_at\":\"2026-03-04\",\"isChoosen\":\"true\"}],\"housings\":[{\"id\":\"4\",\"title\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u062d\\u062c\\u0632 \\u0633\\u0643\\u0646\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u062d\\u062c\\u0632 \\u0633\\u0643\\u0646\",\"price\":\"0.00\",\"duration_weeks\":\"0\",\"isChoosen\":\"true\"}],\"airport_pickups\":[{\"id\":\"2\",\"title\":\"\\u0628\\u062f\\u0648\\u0646 \\u0627\\u0633\\u062a\\u0642\\u0628\\u0627\\u0644\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u0627\\u0633\\u062a\\u0642\\u0628\\u0627\\u0644 \\u0627\\u0644\\u0645\\u0637\\u0627\\u0631\",\"price\":\"0.00\",\"isChoosen\":\"1\"}],\"insurances\":[{\"id\":\"3\",\"title\":\"\\u0628\\u062f\\u0648\\u0646 \\u0627\\u0644\\u062a\\u0627\\u0645\\u064a\\u0646 \\u0627\\u0644\\u062f\\u0631\\u0627\\u0633\\u064a\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u0627\\u0644\\u062a\\u0627\\u0645\\u064a\\u0646 \\u0627\\u0644\\u062f\\u0631\\u0627\\u0633\\u064a\",\"price\":\"0.00\",\"duration_weeks\":null,\"isChoosen\":\"1\"}],\"total\":\"1285.0\",\"total_courses\":\"1285.0\",\"total_housings\":\"0.0\",\"total_airport_pickups\":\"0.0\",\"total_insurances\":\"0.0\"}}','2026-04-24 19:26:28','2026-04-24 19:26:28',0),
(118,13,14,NULL,NULL,NULL,'{\"extra_data\":{\"institutes_id\":\"12\",\"courses\":[{\"id\":\"166\",\"title\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"hours\":null,\"price\":\"1037.00\",\"is_new\":\"false\",\"description\":\"\\u0639\\u0628\\u0627\\u0631\\u0647 \\u0639\\u0646 20 \\u062f\\u0631\\u0633 \\u0641\\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 45 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 15 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"duration_weeks\":null,\"image_url\":null,\"created_at\":\"2026-03-04\",\"isChoosen\":\"true\"}],\"housings\":[{\"id\":\"4\",\"title\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u062d\\u062c\\u0632 \\u0633\\u0643\\u0646\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u062d\\u062c\\u0632 \\u0633\\u0643\\u0646\",\"price\":\"0.00\",\"duration_weeks\":\"0\",\"isChoosen\":\"true\"}],\"airport_pickups\":[{\"id\":\"2\",\"title\":\"\\u0628\\u062f\\u0648\\u0646 \\u0627\\u0633\\u062a\\u0642\\u0628\\u0627\\u0644\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u0627\\u0633\\u062a\\u0642\\u0628\\u0627\\u0644 \\u0627\\u0644\\u0645\\u0637\\u0627\\u0631\",\"price\":\"0.00\",\"isChoosen\":\"1\"}],\"insurances\":null,\"total\":\"1037.0\",\"total_courses\":\"1037.0\",\"total_housings\":\"0.0\",\"total_airport_pickups\":\"0.0\",\"total_insurances\":\"0.0\"}}','2026-04-24 19:26:56','2026-04-24 19:26:56',0),
(119,13,14,NULL,NULL,NULL,'{\"extra_data\":{\"institutes_id\":\"13\",\"courses\":null,\"housings\":[{\"id\":\"4\",\"title\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u062d\\u062c\\u0632 \\u0633\\u0643\\u0646\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u062d\\u062c\\u0632 \\u0633\\u0643\\u0646\",\"price\":\"0.00\",\"duration_weeks\":\"0\",\"isChoosen\":\"true\"}],\"airport_pickups\":[{\"id\":\"2\",\"title\":\"\\u0628\\u062f\\u0648\\u0646 \\u0627\\u0633\\u062a\\u0642\\u0628\\u0627\\u0644\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u0627\\u0633\\u062a\\u0642\\u0628\\u0627\\u0644 \\u0627\\u0644\\u0645\\u0637\\u0627\\u0631\",\"price\":\"0.00\",\"isChoosen\":\"1\"}],\"insurances\":[{\"id\":\"3\",\"title\":\"\\u0628\\u062f\\u0648\\u0646 \\u0627\\u0644\\u062a\\u0627\\u0645\\u064a\\u0646 \\u0627\\u0644\\u062f\\u0631\\u0627\\u0633\\u064a\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u0627\\u0644\\u062a\\u0627\\u0645\\u064a\\u0646 \\u0627\\u0644\\u062f\\u0631\\u0627\\u0633\\u064a\",\"price\":\"0.00\",\"duration_weeks\":null,\"isChoosen\":\"1\"}],\"total\":\"0.0\",\"total_courses\":\"0.0\",\"total_housings\":\"0.0\",\"total_airport_pickups\":\"0.0\",\"total_insurances\":\"0.0\"}}','2026-04-24 19:27:29','2026-04-24 19:27:29',0),
(120,9,12,'ggg',NULL,NULL,'[]','2026-04-26 12:41:13','2026-04-26 12:41:13',0),
(121,9,12,'ggg',NULL,NULL,'[]','2026-04-26 12:42:01','2026-04-26 12:42:01',0),
(122,9,12,'ggg',NULL,NULL,'[]','2026-04-26 12:43:32','2026-04-26 12:43:32',0),
(123,9,12,'ggg',NULL,NULL,'[]','2026-04-26 12:44:25','2026-04-26 12:44:25',0),
(124,9,12,'ggg',NULL,NULL,'[]','2026-04-26 12:45:38','2026-04-26 12:45:38',0),
(125,9,12,'ggg',NULL,NULL,'[]','2026-04-26 12:45:57','2026-04-26 12:45:57',0),
(126,9,12,'ggg',NULL,NULL,'[]','2026-04-26 12:47:58','2026-04-26 12:47:58',0),
(127,9,12,'ggg',NULL,NULL,'[]','2026-04-26 12:48:09','2026-04-26 12:48:09',0),
(128,13,14,NULL,NULL,NULL,'{\"extra_data\":{\"institutes_id\":\"11\",\"courses\":[{\"id\":\"161\",\"title\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"hours\":null,\"price\":\"1285.00\",\"is_new\":\"false\",\"description\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 \\u0639\\u0634\\u0631\\u064a\\u0646 \\u062f\\u0631\\u0633 \\u0641\\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639  45 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633  \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 15 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"duration_weeks\":null,\"image_url\":null,\"created_at\":\"2026-03-04\",\"isChoosen\":\"true\"}],\"housings\":[{\"id\":\"4\",\"title\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u062d\\u062c\\u0632 \\u0633\\u0643\\u0646\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u062d\\u062c\\u0632 \\u0633\\u0643\\u0646\",\"price\":\"0.00\",\"duration_weeks\":\"0\",\"isChoosen\":\"true\"}],\"airport_pickups\":[{\"id\":\"2\",\"title\":\"\\u0628\\u062f\\u0648\\u0646 \\u0627\\u0633\\u062a\\u0642\\u0628\\u0627\\u0644\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u0627\\u0633\\u062a\\u0642\\u0628\\u0627\\u0644 \\u0627\\u0644\\u0645\\u0637\\u0627\\u0631\",\"price\":\"0.00\",\"isChoosen\":\"1\"}],\"insurances\":[{\"id\":\"3\",\"title\":\"\\u0628\\u062f\\u0648\\u0646 \\u0627\\u0644\\u062a\\u0627\\u0645\\u064a\\u0646 \\u0627\\u0644\\u062f\\u0631\\u0627\\u0633\\u064a\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u0627\\u0644\\u062a\\u0627\\u0645\\u064a\\u0646 \\u0627\\u0644\\u062f\\u0631\\u0627\\u0633\\u064a\",\"price\":\"0.00\",\"duration_weeks\":null,\"isChoosen\":\"1\"}],\"total\":\"1285.0\",\"total_courses\":\"1285.0\",\"total_housings\":\"0.0\",\"total_airport_pickups\":\"0.0\",\"total_insurances\":\"0.0\"}}','2026-04-29 04:26:36','2026-04-29 04:26:36',0),
(129,13,14,NULL,NULL,NULL,'{\"extra_data\":{\"institutes_id\":\"13\",\"courses\":null,\"housings\":[{\"id\":\"4\",\"title\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u062d\\u062c\\u0632 \\u0633\\u0643\\u0646\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u062d\\u062c\\u0632 \\u0633\\u0643\\u0646\",\"price\":\"0.00\",\"duration_weeks\":\"0\",\"isChoosen\":\"true\"}],\"airport_pickups\":[{\"id\":\"2\",\"title\":\"\\u0628\\u062f\\u0648\\u0646 \\u0627\\u0633\\u062a\\u0642\\u0628\\u0627\\u0644\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u0627\\u0633\\u062a\\u0642\\u0628\\u0627\\u0644 \\u0627\\u0644\\u0645\\u0637\\u0627\\u0631\",\"price\":\"0.00\",\"isChoosen\":\"1\"}],\"insurances\":[{\"id\":\"3\",\"title\":\"\\u0628\\u062f\\u0648\\u0646 \\u0627\\u0644\\u062a\\u0627\\u0645\\u064a\\u0646 \\u0627\\u0644\\u062f\\u0631\\u0627\\u0633\\u064a\",\"description\":\"\\u0644\\u0627 \\u0627\\u062d\\u062a\\u0627\\u062c \\u0627\\u0644\\u062a\\u0627\\u0645\\u064a\\u0646 \\u0627\\u0644\\u062f\\u0631\\u0627\\u0633\\u064a\",\"price\":\"0.00\",\"duration_weeks\":null,\"isChoosen\":\"1\"}],\"total\":\"0.0\",\"total_courses\":\"0.0\",\"total_housings\":\"0.0\",\"total_airport_pickups\":\"0.0\",\"total_insurances\":\"0.0\"}}','2026-04-29 04:27:02','2026-04-29 04:27:02',0),
(130,13,14,NULL,NULL,NULL,'{\"extra_data\":{\"institutes_id\":\"25\",\"courses\":[{\"id\":\"269\",\"title\":\"General Course\",\"hours\":null,\"price\":\"6596.00\",\"is_new\":\"false\",\"description\":\"General course consisting of 20 lessons per week. Each lesson is 50 minutes, equivalent to 3 hours and 30 minutes per day.\",\"duration_weeks\":null,\"image_url\":null,\"created_at\":\"2026-03-09\",\"isChoosen\":\"true\"}],\"housings\":[{\"id\":\"4\",\"title\":\"I don\'t need to book accommodation\",\"description\":\"I don\'t need to book accommodation\",\"price\":\"0.00\",\"duration_weeks\":\"0\",\"isChoosen\":\"true\"}],\"airport_pickups\":[{\"id\":\"2\",\"title\":\"Without airport pickup\",\"description\":\"I do not need airport pickup\",\"price\":\"0.00\",\"isChoosen\":\"1\"}],\"insurances\":[{\"id\":\"3\",\"title\":\"Without educational insurance\",\"description\":\"I don\'t need student insurance\",\"price\":\"0.00\",\"duration_weeks\":null,\"isChoosen\":\"1\"}],\"total\":\"6596.0\",\"total_courses\":\"6596.0\",\"total_housings\":\"0.0\",\"total_airport_pickups\":\"0.0\",\"total_insurances\":\"0.0\"}}','2026-05-14 21:24:04','2026-05-14 21:24:04',0);
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES
('laravel_cache_spatie.permission.cache','a:3:{s:5:\"alias\";a:0:{}s:11:\"permissions\";a:0:{}s:5:\"roles\";a:0:{}}',1769441732);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`title`)),
  `active` tinyint(4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `type` tinyint(4) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES
(1,'{\"ar\":\"تامين ممتلكات\",\"en\":\"تامين ممتلكات\"}',NULL,'2025-11-06 13:26:08','2025-11-06 13:26:08',12),
(2,'{\"ar\":\"دورات IELTS\",\"en\":\"دورات IELTS\"}',NULL,'2025-11-06 13:30:01','2025-11-06 13:30:01',11),
(3,'{\"ar\":\"رحلات بريطانيا\",\"en\":\"رحلات بريطانيا\"}',NULL,'2025-11-06 13:32:40','2025-11-06 13:32:40',10),
(5,'{\"ar\":\"IELT,UKVI حجز اختبارات\",\"en\":\"IELT,UKVI حجز اختبارات\"}',NULL,'2025-11-06 13:34:55','2025-11-06 13:34:55',9),
(6,'{\"ar\":\"الريف الانجليزى\",\"en\":\"الريف الانجليزى\"}',NULL,'2025-11-06 13:36:54','2025-11-06 13:36:54',8),
(7,'{\"ar\":\"دورات اونلاين\",\"en\":\"دورات اونلاين\"}',NULL,'2025-11-06 13:37:41','2025-11-06 13:37:41',7),
(8,'{\"ar\":\"مخيمات صيفيه\",\"en\":\"مخيمات صيفيه\"}',NULL,'2025-11-06 13:38:27','2025-11-06 13:38:27',6),
(9,'{\"ar\":\"دورات قصيره\",\"en\":\"دورات قصيره\"}',NULL,'2025-11-06 13:39:19','2025-11-06 13:39:19',5),
(10,'{\"ar\":\"ترجمة مستندات\",\"en\":\"ترجمة مستندات\"}',NULL,'2025-11-06 13:40:43','2025-11-06 13:40:43',4),
(11,'{\"ar\":\"تاسيس شركات\",\"en\":\"تاسيس شركات\"}',NULL,'2025-11-06 13:41:05','2025-11-06 13:41:05',3),
(12,'{\"ar\":\"شراء الممتلكات\",\"en\":\"شراء الممتلكات\"}',NULL,'2025-11-06 13:41:36','2025-11-06 13:41:36',2),
(13,'{\"ar\":\"قبولات معاهد اللغة\",\"en\":\"قبولات معاهد اللغة\"}',NULL,'2025-11-06 13:42:14','2025-11-06 13:42:14',1),
(16,'{\"ar\":\"القبولات الجامعيه\",\"en\":\"University offer\"}',NULL,'2025-11-10 13:11:40','2026-02-04 12:56:28',0),
(17,'{\"ar\":\"رحلات إلى أمريكا ودول أخرى\",\"en\":\"Travel United States and other\"}',NULL,'2025-11-10 13:11:40','2026-03-01 15:24:19',13);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `ch_favorites`
--

DROP TABLE IF EXISTS `ch_favorites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ch_favorites` (
  `id` char(36) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `favorite_id` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ch_favorites`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `ch_favorites` WRITE;
/*!40000 ALTER TABLE `ch_favorites` DISABLE KEYS */;
/*!40000 ALTER TABLE `ch_favorites` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `ch_messages`
--

DROP TABLE IF EXISTS `ch_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ch_messages` (
  `id` char(36) NOT NULL,
  `from_id` bigint(20) NOT NULL,
  `to_id` bigint(20) NOT NULL,
  `body` varchar(5000) DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `seen` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ch_messages`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `ch_messages` WRITE;
/*!40000 ALTER TABLE `ch_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `ch_messages` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `cities`
--

DROP TABLE IF EXISTS `cities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`name`)),
  `state_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cities`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `cities` WRITE;
/*!40000 ALTER TABLE `cities` DISABLE KEYS */;
INSERT INTO `cities` VALUES
(29,'{\"en\":\"Riyadh\",\"ar\":\"الرياض\"}',1565,'2026-02-10 16:05:51','2026-02-10 16:05:51'),
(30,'{\"en\":\"Makkah\",\"ar\":\"مكة المكرمة\"}',1572,'2026-02-10 16:06:35','2026-02-10 16:06:35'),
(31,'{\"en\":\"Madinah\",\"ar\":\"المدينة المنورة\"}',1578,'2026-02-10 16:07:12','2026-02-10 16:07:12'),
(32,'{\"en\":\"Eastern Province\",\"ar\":\"المنطقة الشرقية\"}',1582,'2026-02-10 16:08:06','2026-02-10 16:08:06'),
(33,'{\"en\":\"Asir\",\"ar\":\"عسير\"}',1590,'2026-02-10 16:09:36','2026-02-10 16:09:36'),
(34,'{\"en\":\"jazan\",\"ar\":\"جازان\"}',1597,'2026-02-10 16:10:47','2026-02-10 16:10:47'),
(35,'{\"en\":\"Najran\",\"ar\":\"نجران\"}',1600,'2026-02-10 16:11:12','2026-02-10 16:11:12'),
(36,'{\"en\":\"Al Baha\",\"ar\":\"الباحة\"}',1602,'2026-02-10 16:11:53','2026-02-10 16:11:53'),
(37,'{\"en\":\"Tabuk\",\"ar\":\"تبوك\"}',1604,'2026-02-10 16:12:30','2026-02-10 16:12:30'),
(38,'{\"en\":\"Hail\",\"ar\":\"حائل\"}',1607,'2026-02-10 16:14:16','2026-02-10 16:14:16'),
(39,'{\"en\":\"Al Jouf Region\",\"ar\":\"منطقة الجوف\"}',1609,'2026-02-10 16:14:48','2026-02-10 16:14:48'),
(40,'{\"en\":\"Northern Borders Region\",\"ar\":\"منطقة الحدود الشمالية\"}',1612,'2026-02-10 16:15:22','2026-02-10 16:15:22'),
(41,'{\"en\":\"Al-Qassim\",\"ar\":\"القصيم\"}',1614,'2026-02-10 22:16:31','2026-02-10 22:16:31'),
(42,'{\"en\":\"Brighton\",\"ar\":\"برايتون\"}',1616,'2026-03-04 01:14:09','2026-03-04 01:14:09'),
(43,'{\"en\":\"Bournemouth\",\"ar\":\"بورنموث\"}',1617,'2026-03-04 01:19:49','2026-03-04 01:19:49'),
(44,'{\"en\":\"Edinburgh\",\"ar\":\"إدنبرة\"}',1618,'2026-03-04 01:23:10','2026-03-04 01:23:10'),
(45,'{\"en\":\"Cardiff\",\"ar\":\"كارديف\"}',1619,'2026-03-04 01:27:17','2026-03-04 01:27:17'),
(46,'{\"en\":\"Cambridge\",\"ar\":\"كامبردج\"}',1620,'2026-03-04 01:30:41','2026-03-04 01:30:41'),
(47,'{\"en\":\"Oxford\",\"ar\":\"أكسفورد\"}',1621,'2026-03-04 01:33:53','2026-03-04 01:33:53'),
(48,'{\"en\":\"Liverpool\",\"ar\":\"ليفربول\"}',1622,'2026-03-04 01:36:16','2026-03-04 01:36:16'),
(49,'{\"en\":\"London\",\"ar\":\"لندن\"}',1576,'2026-03-07 13:42:15','2026-03-07 13:42:15'),
(50,'{\"en\":\"Manshester\",\"ar\":\"مانشستر\"}',1575,'2026-03-09 14:04:48','2026-03-09 14:04:48'),
(51,'{\"en\":\"**Dublin**\",\"ar\":\"دبلن\"}',1575,'2026-03-09 14:22:41','2026-03-09 14:22:41');
/*!40000 ALTER TABLE `cities` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `contact_us`
--

DROP TABLE IF EXISTS `contact_us`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_us` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `full_name` text DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `subject` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_us`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `contact_us` WRITE;
/*!40000 ALTER TABLE `contact_us` DISABLE KEYS */;
INSERT INTO `contact_us` VALUES
(1,NULL,NULL,'mada1s@gmail.comdsvsd',NULL,'2025-11-07 13:45:02','2025-11-07 13:45:02',NULL),
(2,'1','1','mada1s@gmail.comdsvsd','5','2025-11-07 13:45:37','2025-11-07 13:45:37',NULL),
(3,'dsfsfsddfsdd',NULL,'sfdsdfsdds@gmail.com','dsfsdfsdfsdfsdf','2025-11-07 15:42:40','2025-11-07 15:42:40','dfsdfsdfsd'),
(4,'zaki zaki',NULL,'zaki10@gmail.com','dfhjkljghkljjhhkllllkkkkokhgfdd','2025-11-07 16:11:30','2025-11-07 16:11:30','fgjjgfddhkkjhgfdfjkjgfdgjkj');
/*!40000 ALTER TABLE `contact_us` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `countries`
--

DROP TABLE IF EXISTS `countries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `countries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) DEFAULT NULL,
  `name` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`name`)),
  `phonecode` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=198 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `countries`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `countries` WRITE;
/*!40000 ALTER TABLE `countries` DISABLE KEYS */;
INSERT INTO `countries` VALUES
(1,NULL,'{\"en\": \"Saudi Arabia\", \"ar\": \"المملكة العربية السعودية\"}',966,NULL,NULL),
(2,NULL,'{\"en\":\"Afghanistan\",\"ar\":\"أفغانستان\"}',NULL,'2026-03-02 00:14:03','2026-03-02 00:14:03'),
(3,NULL,'{\"en\":\"Armenia\",\"ar\":\"أرمينيا\"}',NULL,'2026-03-02 00:14:46','2026-03-02 00:14:46'),
(4,NULL,'{\"en\":\"Azerbaijan\",\"ar\":\"أذربيجان\"}',NULL,'2026-03-02 00:16:33','2026-03-02 00:16:33'),
(5,NULL,'{\"en\":\"Bahrain\",\"ar\":\"البحرين\"}',NULL,'2026-03-02 00:17:11','2026-03-02 00:17:11'),
(6,NULL,'{\"en\":\"Bangladesh\",\"ar\":\"بنغلاديش\"}',NULL,'2026-03-02 00:17:59','2026-03-02 00:17:59'),
(7,NULL,'{\"en\":\"Bhutan\",\"ar\":\"بوتان\"}',NULL,'2026-03-02 00:18:33','2026-03-02 00:18:33'),
(8,NULL,'{\"en\":\"Brunei\",\"ar\":\"بروناي\"}',NULL,'2026-03-02 00:19:36','2026-03-02 00:19:36'),
(9,NULL,'{\"en\":\"Cambodia\",\"ar\":\"كمبوديا\"}',NULL,'2026-03-02 00:19:59','2026-03-02 00:19:59'),
(10,NULL,'{\"en\":\"China\",\"ar\":\"الصين\"}',NULL,'2026-03-02 00:20:32','2026-03-02 00:20:32'),
(11,NULL,'{\"en\":\"Cyprus\",\"ar\":\"قبرص\"}',NULL,'2026-03-02 00:21:13','2026-03-02 00:21:13'),
(12,NULL,'{\"en\":\"Georgia\",\"ar\":\"جورجيا\"}',NULL,'2026-03-02 00:21:39','2026-03-02 00:21:39'),
(13,NULL,'{\"en\":\"India\",\"ar\":\"الهند\"}',NULL,'2026-03-02 00:22:05','2026-03-02 00:22:05'),
(14,NULL,'{\"en\":\"Indonesia\",\"ar\":\"إندونيسيا\"}',NULL,'2026-03-02 00:22:34','2026-03-02 00:22:34'),
(15,NULL,'{\"en\":\"Iran\",\"ar\":\"إيران\"}',NULL,'2026-03-02 00:23:00','2026-03-02 00:23:00'),
(16,NULL,'{\"en\":\"Iraq\",\"ar\":\"العراق\"}',NULL,'2026-03-02 00:23:25','2026-03-02 00:23:25'),
(17,NULL,'{\"en\":\"Israel\",\"ar\":\"إسرائيل\"}',NULL,'2026-03-02 00:23:54','2026-03-02 00:23:54'),
(18,NULL,'{\"en\":\"Japan\",\"ar\":\"اليابان\"}',NULL,'2026-03-02 00:24:18','2026-03-02 00:24:18'),
(19,NULL,'{\"en\":\"Jordan\",\"ar\":\"الأردن\"}',NULL,'2026-03-02 00:24:51','2026-03-02 00:24:51'),
(20,NULL,'{\"en\":\"Kazakhstan\",\"ar\":\"كازاخستان\"}',NULL,'2026-03-02 00:25:33','2026-03-02 00:25:33'),
(21,NULL,'{\"en\":\"Kuwait\",\"ar\":\"الكويت\"}',NULL,'2026-03-02 00:26:15','2026-03-02 00:26:15'),
(22,NULL,'{\"en\":\"Kyrgyzstan\",\"ar\":\"قرغيزستان\"}',NULL,'2026-03-02 00:26:49','2026-03-02 00:26:49'),
(23,NULL,'{\"en\":\"Laos\",\"ar\":\"لاوس\"}',NULL,'2026-03-02 00:27:24','2026-03-02 00:27:24'),
(24,NULL,'{\"en\":\"Lebanon\",\"ar\":\"لبنان\"}',NULL,'2026-03-02 00:27:58','2026-03-02 00:27:58'),
(25,NULL,'{\"en\":\"Malaysia\",\"ar\":\"ماليزيا\"}',NULL,'2026-03-02 00:28:24','2026-03-02 00:28:24'),
(26,NULL,'{\"en\":\"Maldives\",\"ar\":\"جزر المالديف\"}',NULL,'2026-03-02 00:29:03','2026-03-02 00:29:03'),
(27,NULL,'{\"en\":\"Mongolia\",\"ar\":\"منغوليا\"}',NULL,'2026-03-02 00:29:24','2026-03-02 00:29:24'),
(28,NULL,'{\"en\":\"Myanmar\",\"ar\":\"ميانمار\"}',NULL,'2026-03-02 00:30:02','2026-03-02 00:30:02'),
(29,NULL,'{\"en\":\"Nepal\",\"ar\":\"نيبال\"}',NULL,'2026-03-02 00:30:31','2026-03-02 00:30:31'),
(30,NULL,'{\"en\":\"North Korea\",\"ar\":\"كوريا الشمالية\"}',NULL,'2026-03-02 00:30:56','2026-03-02 00:30:56'),
(31,NULL,'{\"en\":\"Oman\",\"ar\":\"عُمان\"}',NULL,'2026-03-02 00:31:17','2026-03-02 00:31:17'),
(32,NULL,'{\"en\":\"Pakistan\",\"ar\":\"باكستان\"}',NULL,'2026-03-02 00:31:58','2026-03-02 00:31:58'),
(33,NULL,'{\"en\":\"Philippines\",\"ar\":\"الفلبين\"}',NULL,'2026-03-02 00:32:22','2026-03-02 00:32:22'),
(34,NULL,'{\"en\":\"Qatar\",\"ar\":\"قطر\"}',NULL,'2026-03-02 00:32:51','2026-03-02 00:32:51'),
(35,NULL,'{\"en\":\"Singapore\",\"ar\":\"سنغافورة\"}',NULL,'2026-03-02 00:33:16','2026-03-02 00:33:16'),
(36,NULL,'{\"en\":\"South Korea\",\"ar\":\"كوريا الجنوبية\"}',NULL,'2026-03-02 00:33:44','2026-03-02 00:33:44'),
(37,NULL,'{\"en\":\"Sri Lanka\",\"ar\":\"سريلانكا\"}',NULL,'2026-03-02 00:34:09','2026-03-02 00:34:09'),
(38,NULL,'{\"en\":\"Syria\",\"ar\":\"سوريا\"}',NULL,'2026-03-02 00:34:31','2026-03-02 00:34:31'),
(39,NULL,'{\"en\":\"Tajikistan\",\"ar\":\"طاجيكستان\"}',NULL,'2026-03-02 00:35:20','2026-03-02 00:35:20'),
(40,NULL,'{\"en\":\"Thailand\",\"ar\":\"تايلاند\"}',NULL,'2026-03-02 00:35:42','2026-03-02 00:35:42'),
(41,NULL,'{\"en\":\"Timor-Leste\",\"ar\":\"تيمور الشرقية\"}',NULL,'2026-03-02 00:36:05','2026-03-02 00:36:05'),
(42,NULL,'{\"en\":\"Turkey\",\"ar\":\"تركيا\"}',NULL,'2026-03-02 00:36:26','2026-03-02 00:36:26'),
(43,NULL,'{\"en\":\"Turkmenistan\",\"ar\":\"تركمانستان\"}',NULL,'2026-03-02 00:36:51','2026-03-02 00:36:51'),
(44,NULL,'{\"en\":\"United Arab Emirates\",\"ar\":\"الإمارات العربية المتحدة\"}',NULL,'2026-03-02 00:37:15','2026-03-02 00:37:15'),
(45,NULL,'{\"en\":\"Uzbekistan\",\"ar\":\"أوزبكستان\"}',NULL,'2026-03-02 00:37:38','2026-03-02 00:37:38'),
(46,NULL,'{\"en\":\"Vietnam\",\"ar\":\"فيتنام\"}',NULL,'2026-03-02 00:37:55','2026-03-02 00:37:55'),
(47,NULL,'{\"en\":\"Yemen\",\"ar\":\"اليمن\"}',NULL,'2026-03-02 00:38:21','2026-03-02 00:38:21'),
(48,NULL,'{\"en\":\"Algeria\",\"ar\":\"الجزائر\"}',NULL,'2026-03-02 11:39:04','2026-03-02 11:39:04'),
(49,NULL,'{\"en\":\"Angola\",\"ar\":\"أنغولا\"}',NULL,'2026-03-02 11:40:11','2026-03-02 11:40:11'),
(50,NULL,'{\"en\":\"Benin\",\"ar\":\"بنين\"}',NULL,'2026-03-02 11:41:04','2026-03-02 11:41:04'),
(51,NULL,'{\"en\":\"Botswana\",\"ar\":\"بوتسوانا\"}',NULL,'2026-03-02 11:41:58','2026-03-02 11:41:58'),
(52,NULL,'{\"en\":\"Burkina Faso\",\"ar\":\"بوركينا فاسو\"}',NULL,'2026-03-02 11:44:10','2026-03-02 11:44:10'),
(53,NULL,'{\"en\":\"Burundi\",\"ar\":\"بوروندي\"}',NULL,'2026-03-02 11:44:31','2026-03-02 11:44:31'),
(54,NULL,'{\"en\":\"Cape Verde\",\"ar\":\"الرأس الأخضر\"}',NULL,'2026-03-02 11:45:14','2026-03-02 11:45:14'),
(55,NULL,'{\"en\":\"Cameroon\",\"ar\":\"الكاميرون\"}',NULL,'2026-03-02 11:45:39','2026-03-02 11:45:39'),
(56,NULL,'{\"en\":\"Central African Republic\",\"ar\":\"أفريقيا الوسطى\"}',NULL,'2026-03-02 11:46:08','2026-03-02 11:46:08'),
(57,NULL,'{\"en\":\"Chad\",\"ar\":\"تشاد\"}',NULL,'2026-03-02 11:46:38','2026-03-02 11:46:38'),
(58,NULL,'{\"en\":\"Comoros\",\"ar\":\"جزر القمر\"}',NULL,'2026-03-02 11:46:58','2026-03-02 11:46:58'),
(59,NULL,'{\"en\":\"DR Congo\",\"ar\":\"جمهورية الكونغو الديمقراطية\"}',NULL,'2026-03-02 11:47:28','2026-03-02 11:47:28'),
(60,NULL,'{\"en\":\"Republic of the Congo\",\"ar\":\"جمهورية الكونغو\"}',NULL,'2026-03-02 11:48:35','2026-03-02 11:48:35'),
(61,NULL,'{\"en\":\"Djibouti\",\"ar\":\"جيبوتي\"}',NULL,'2026-03-02 11:49:01','2026-03-02 11:49:01'),
(62,NULL,'{\"en\":\"Egypt\",\"ar\":\"مصر\"}',NULL,'2026-03-02 11:49:30','2026-03-02 11:49:30'),
(63,NULL,'{\"en\":\"Equatorial Guinea\",\"ar\":\"غينيا الاستوائية\"}',NULL,'2026-03-02 11:50:10','2026-03-02 11:50:10'),
(64,NULL,'{\"en\":\"Eritrea\",\"ar\":\"إريتريا\"}',NULL,'2026-03-02 11:50:40','2026-03-02 11:50:40'),
(65,NULL,'{\"en\":\"Eswatini\",\"ar\":\"إسواتيني\"}',NULL,'2026-03-02 11:51:01','2026-03-02 11:51:01'),
(66,NULL,'{\"en\":\"Ethiopia\",\"ar\":\"إثيوبيا\"}',NULL,'2026-03-02 11:54:15','2026-03-02 11:54:50'),
(67,NULL,'{\"en\":\"Gabon\",\"ar\":\"الغابون\"}',NULL,'2026-03-02 11:55:26','2026-03-02 11:55:26'),
(68,NULL,'{\"en\":\"Gambia\",\"ar\":\"غامبيا\"}',NULL,'2026-03-02 11:56:10','2026-03-02 11:56:10'),
(69,NULL,'{\"en\":\"Ghana\",\"ar\":\"غانا\"}',NULL,'2026-03-02 11:56:33','2026-03-02 11:56:33'),
(70,NULL,'{\"en\":\"Guinea\",\"ar\":\"غينيا\"}',NULL,'2026-03-02 11:57:28','2026-03-02 11:57:28'),
(71,NULL,'{\"en\":\"Guinea-Bissau\",\"ar\":\"غينيا بيساو\"}',NULL,'2026-03-02 11:57:50','2026-03-02 11:57:50'),
(72,NULL,'{\"en\":\"Côte d’Ivoire\",\"ar\":\"ساحل العاج\"}',NULL,'2026-03-02 11:59:12','2026-03-02 11:59:12'),
(73,NULL,'{\"en\":\"Kenya\",\"ar\":\"كينيا\"}',NULL,'2026-03-02 11:59:35','2026-03-02 11:59:35'),
(74,NULL,'{\"en\":\"Lesotho\",\"ar\":\"ليسوتو\"}',NULL,'2026-03-02 12:00:23','2026-03-02 12:00:23'),
(75,NULL,'{\"en\":\"Liberia\",\"ar\":\"ليبيريا\"}',NULL,'2026-03-02 12:01:49','2026-03-02 12:01:49'),
(76,NULL,'{\"en\":\"Libya\",\"ar\":\"ليبيا\"}',NULL,'2026-03-02 12:02:15','2026-03-02 12:02:15'),
(77,NULL,'{\"en\":\"Madagascar\",\"ar\":\"مدغشقر\"}',NULL,'2026-03-02 12:02:45','2026-03-02 12:02:45'),
(78,NULL,'{\"en\":\"Malawi\",\"ar\":\"ملاوي\"}',NULL,'2026-03-02 12:03:10','2026-03-02 12:03:10'),
(79,NULL,'{\"en\":\"Mali\",\"ar\":\"مالي\"}',NULL,'2026-03-02 12:03:34','2026-03-02 12:03:34'),
(80,NULL,'{\"en\":\"Mauritania\",\"ar\":\"موريتانيا\"}',NULL,'2026-03-02 12:04:01','2026-03-02 12:04:01'),
(81,NULL,'{\"en\":\"Mauritius\",\"ar\":\"موريشيوس\"}',NULL,'2026-03-02 12:05:32','2026-03-02 12:05:32'),
(82,NULL,'{\"en\":\"Morocco\",\"ar\":\"المغرب\"}',NULL,'2026-03-02 12:06:49','2026-03-02 12:06:49'),
(83,NULL,'{\"en\":\"Mozambique\",\"ar\":\"موزمبيق\"}',NULL,'2026-03-02 12:08:32','2026-03-02 12:08:32'),
(84,NULL,'{\"en\":\"Namibia\",\"ar\":\"ناميبيا\"}',NULL,'2026-03-02 12:08:54','2026-03-02 12:08:54'),
(85,NULL,'{\"en\":\"Niger\",\"ar\":\"النيجر\"}',NULL,'2026-03-02 12:09:25','2026-03-02 12:09:25'),
(86,NULL,'{\"en\":\"Nigeria\",\"ar\":\"نيجيريا\"}',NULL,'2026-03-02 12:10:10','2026-03-02 12:10:10'),
(87,NULL,'{\"en\":\"Rwanda\",\"ar\":\"رواندا\"}',NULL,'2026-03-02 12:13:17','2026-03-02 12:13:17'),
(88,NULL,'{\"en\":\"São Tomé and Príncipe\",\"ar\":\"ساو تومي وبرينسيب\"}',NULL,'2026-03-02 12:15:00','2026-03-02 12:15:00'),
(89,NULL,'{\"en\":\"Senegal\",\"ar\":\"السنغال\"}',NULL,'2026-03-02 12:15:45','2026-03-02 12:15:45'),
(90,NULL,'{\"en\":\"Seychelles\",\"ar\":\"سيشل\"}',NULL,'2026-03-02 12:16:09','2026-03-02 12:16:09'),
(91,NULL,'{\"en\":\"Sierra Leone\",\"ar\":\"سيراليون\"}',NULL,'2026-03-02 12:16:51','2026-03-02 12:16:51'),
(92,NULL,'{\"en\":\"Somalia\",\"ar\":\"الصومال\"}',NULL,'2026-03-02 12:17:24','2026-03-02 12:17:24'),
(93,NULL,'{\"en\":\"South Africa\",\"ar\":\"جنوب أفريقيا\"}',NULL,'2026-03-02 12:18:02','2026-03-02 12:18:02'),
(94,NULL,'{\"en\":\"South Sudan\",\"ar\":\"جنوب السودان\"}',NULL,'2026-03-02 12:18:27','2026-03-02 12:18:27'),
(95,NULL,'{\"en\":\"Sudan\",\"ar\":\"السودان\"}',NULL,'2026-03-02 12:20:25','2026-03-02 12:20:25'),
(96,NULL,'{\"en\":\"Tanzania\",\"ar\":\"تنزانيا\"}',NULL,'2026-03-02 12:20:53','2026-03-02 12:20:53'),
(97,NULL,'{\"en\":\"Togo\",\"ar\":\"توغو\"}',NULL,'2026-03-02 12:21:17','2026-03-02 12:21:17'),
(98,NULL,'{\"en\":\"Tunisia\",\"ar\":\"تونس\"}',NULL,'2026-03-02 12:21:41','2026-03-02 12:21:41'),
(99,NULL,'{\"en\":\"Uganda\",\"ar\":\"أوغندا\"}',NULL,'2026-03-02 12:22:22','2026-03-02 12:22:22'),
(100,NULL,'{\"en\":\"Zambia\",\"ar\":\"زامبيا\"}',NULL,'2026-03-02 12:23:08','2026-03-02 12:23:08'),
(101,NULL,'{\"en\":\"Zimbabwe\",\"ar\":\"زيمبابوي\"}',NULL,'2026-03-02 12:24:02','2026-03-02 12:24:02'),
(102,NULL,'{\"en\":\"Albania\",\"ar\":\"ألبانيا\"}',NULL,'2026-03-02 12:27:34','2026-03-02 12:27:34'),
(103,NULL,'{\"en\":\"Andorra\",\"ar\":\"أندورا\"}',NULL,'2026-03-02 12:28:00','2026-03-02 12:28:00'),
(104,NULL,'{\"en\":\"Austria\",\"ar\":\"النمسا\"}',NULL,'2026-03-02 12:28:28','2026-03-02 12:28:28'),
(105,NULL,'{\"en\":\"Belarus\",\"ar\":\"بيلاروس\"}',NULL,'2026-03-02 12:29:04','2026-03-02 12:29:04'),
(106,NULL,'{\"en\":\"Belarus\",\"ar\":\"بيلاروس\"}',NULL,'2026-03-02 12:30:03','2026-03-02 12:30:03'),
(107,NULL,'{\"en\":\"Belgium\",\"ar\":\"بلجيكا\"}',NULL,'2026-03-02 12:30:42','2026-03-02 12:30:42'),
(108,NULL,'{\"en\":\"Bosnia and Herzegovina\",\"ar\":\"البوسنة والهرسك\"}',NULL,'2026-03-02 12:31:08','2026-03-02 12:31:08'),
(109,NULL,'{\"en\":\"Bulgaria\",\"ar\":\"بلغاريا\"}',NULL,'2026-03-02 12:31:39','2026-03-02 12:31:39'),
(110,NULL,'{\"en\":\"Croatia\",\"ar\":\"كرواتيا\"}',NULL,'2026-03-02 12:32:15','2026-03-02 12:32:15'),
(111,NULL,'{\"en\":\"Czech Republic\",\"ar\":\"التشيك\"}',NULL,'2026-03-02 12:32:43','2026-03-02 12:32:43'),
(112,NULL,'{\"en\":\"Denmark\",\"ar\":\"الدنمارك\"}',NULL,'2026-03-02 12:33:10','2026-03-02 12:33:10'),
(113,NULL,'{\"en\":\"Estonia\",\"ar\":\"إستونيا\"}',NULL,'2026-03-02 12:33:32','2026-03-02 12:33:32'),
(114,NULL,'{\"en\":\"Finland\",\"ar\":\"فنلندا\"}',NULL,'2026-03-02 12:34:01','2026-03-02 12:34:01'),
(115,NULL,'{\"en\":\"France\",\"ar\":\"فرنسا\"}',NULL,'2026-03-02 12:34:22','2026-03-02 12:34:22'),
(116,NULL,'{\"en\":\"Germany\",\"ar\":\"ألمانيا\"}',NULL,'2026-03-02 12:35:42','2026-03-02 12:35:42'),
(117,NULL,'{\"en\":\"Greece\",\"ar\":\"اليونان\"}',NULL,'2026-03-02 12:36:05','2026-03-02 12:36:05'),
(118,NULL,'{\"en\":\"Hungary\",\"ar\":\"المجر\"}',NULL,'2026-03-02 12:36:30','2026-03-02 12:36:30'),
(119,NULL,'{\"en\":\"Iceland\",\"ar\":\"آيسلندا\"}',NULL,'2026-03-02 12:36:53','2026-03-02 12:36:53'),
(120,NULL,'{\"en\":\"Ireland\",\"ar\":\"أيرلندا\"}',NULL,'2026-03-02 12:37:14','2026-03-02 12:37:14'),
(121,NULL,'{\"en\":\"Italy\",\"ar\":\"إيطاليا\"}',NULL,'2026-03-02 12:37:36','2026-03-02 12:37:36'),
(122,NULL,'{\"en\":\"Kosovo\",\"ar\":\"كوسوفو\"}',NULL,'2026-03-02 12:39:39','2026-03-02 12:39:39'),
(123,NULL,'{\"en\":\"Latvia\",\"ar\":\"لاتفيا\"}',NULL,'2026-03-02 12:40:02','2026-03-02 12:40:02'),
(124,NULL,'{\"en\":\"Liechtenstein\",\"ar\":\"ليختنشتاين\"}',NULL,'2026-03-02 12:40:28','2026-03-02 12:40:28'),
(125,NULL,'{\"en\":\"Lithuania\",\"ar\":\"ليتوانيا\"}',NULL,'2026-03-02 12:40:54','2026-03-02 12:40:54'),
(126,NULL,'{\"en\":\"Luxembourg\",\"ar\":\"لوكسمبورغ\"}',NULL,'2026-03-02 12:41:26','2026-03-02 12:41:26'),
(127,NULL,'{\"en\":\"Malta\",\"ar\":\"مالطا\"}',NULL,'2026-03-02 12:41:53','2026-03-02 12:41:53'),
(128,NULL,'{\"en\":\"Moldova\",\"ar\":\"مولدوفا\"}',NULL,'2026-03-02 12:42:27','2026-03-02 12:42:27'),
(129,NULL,'{\"en\":\"Monaco\",\"ar\":\"موناكو\"}',NULL,'2026-03-02 12:45:00','2026-03-02 12:45:00'),
(130,NULL,'{\"en\":\"Montenegro\",\"ar\":\"الجبل الأسود\"}',NULL,'2026-03-02 12:45:27','2026-03-02 12:45:27'),
(131,NULL,'{\"en\":\"Netherlands\",\"ar\":\"هولندا\"}',NULL,'2026-03-02 12:46:55','2026-03-02 12:46:55'),
(132,NULL,'{\"en\":\"North Macedonia\",\"ar\":\"مقدونيا الشمالية\"}',NULL,'2026-03-02 12:47:38','2026-03-02 12:47:38'),
(133,NULL,'{\"en\":\"Norway\",\"ar\":\"النرويج\"}',NULL,'2026-03-02 12:48:00','2026-03-02 12:48:00'),
(134,NULL,'{\"en\":\"Poland\",\"ar\":\"بولندا\"}',NULL,'2026-03-02 12:48:30','2026-03-02 12:48:30'),
(135,NULL,'{\"en\":\"Portugal\",\"ar\":\"البرتغال\"}',NULL,'2026-03-02 12:48:54','2026-03-02 12:48:54'),
(136,NULL,'{\"en\":\"Romania\",\"ar\":\"رومانيا\"}',NULL,'2026-03-02 12:49:24','2026-03-02 12:49:24'),
(137,NULL,'{\"en\":\"Russia\",\"ar\":\"روسيا\"}',NULL,'2026-03-02 12:49:47','2026-03-02 12:49:47'),
(138,NULL,'{\"en\":\"San Marino\",\"ar\":\"سان مارينو\"}',NULL,'2026-03-02 12:50:11','2026-03-02 12:50:11'),
(139,NULL,'{\"en\":\"Serbia\",\"ar\":\"صربيا\"}',NULL,'2026-03-02 12:50:38','2026-03-02 12:50:38'),
(140,NULL,'{\"en\":\"Slovakia\",\"ar\":\"سلوفاكيا\"}',NULL,'2026-03-02 12:52:32','2026-03-02 12:52:32'),
(141,NULL,'{\"en\":\"Spain\",\"ar\":\"إسبانيا\"}',NULL,'2026-03-02 12:54:59','2026-03-02 12:54:59'),
(142,NULL,'{\"en\":\"Sweden\",\"ar\":\"السويد\"}',NULL,'2026-03-02 12:59:23','2026-03-02 12:59:23'),
(143,NULL,'{\"en\":\"Switzerland\",\"ar\":\"سويسرا\"}',NULL,'2026-03-02 12:59:44','2026-03-02 12:59:44'),
(144,NULL,'{\"en\":\"Ukraine\",\"ar\":\"أوكرانيا\"}',NULL,'2026-03-02 13:00:15','2026-03-02 13:00:15'),
(145,NULL,'{\"en\":\"United Kingdom\",\"ar\":\"المملكة المتحدة\"}',NULL,'2026-03-02 13:00:36','2026-03-02 13:00:36'),
(146,NULL,'{\"en\":\"Vatican City\",\"ar\":\"الفاتيكان\"}',NULL,'2026-03-02 13:01:00','2026-03-02 13:01:00'),
(147,NULL,'{\"en\":\"Antigua and Barbuda\",\"ar\":\"أنتيغوا وبربودا\"}',NULL,'2026-03-02 13:02:53','2026-03-02 13:02:53'),
(148,NULL,'{\"en\":\"Bahamas\",\"ar\":\"الباهاما\"}',NULL,'2026-03-02 13:05:00','2026-03-02 13:05:00'),
(149,NULL,'{\"en\":\"Barbados\",\"ar\":\"بربادوس\"}',NULL,'2026-03-02 13:05:24','2026-03-02 13:05:24'),
(150,NULL,'{\"en\":\"Belize\",\"ar\":\"بليز\"}',NULL,'2026-03-02 13:05:48','2026-03-02 13:05:48'),
(151,NULL,'{\"en\":\"Canada\",\"ar\":\"كندا\"}',NULL,'2026-03-02 13:06:11','2026-03-02 13:06:11'),
(152,NULL,'{\"en\":\"Costa Rica\",\"ar\":\"كوستاريكا\"}',NULL,'2026-03-02 13:07:50','2026-03-02 13:07:50'),
(153,NULL,'{\"en\":\"Cuba\",\"ar\":\"كوبا\"}',NULL,'2026-03-02 13:08:29','2026-03-02 13:08:29'),
(154,NULL,'{\"en\":\"Dominica\",\"ar\":\"دومينيكا\"}',NULL,'2026-03-02 13:08:50','2026-03-02 13:08:50'),
(155,NULL,'{\"en\":\"Dominican Republic\",\"ar\":\"جمهورية الدومينيكان\"}',NULL,'2026-03-02 13:09:15','2026-03-02 13:09:15'),
(156,NULL,'{\"en\":\"El Salvador\",\"ar\":\"السلفادور\"}',NULL,'2026-03-02 13:09:53','2026-03-02 13:09:53'),
(157,NULL,'{\"en\":\"Grenada\",\"ar\":\"غرينادا\"}',NULL,'2026-03-02 13:10:14','2026-03-02 13:10:14'),
(158,NULL,'{\"en\":\"Guatemala\",\"ar\":\"غواتيمالا\"}',NULL,'2026-03-02 13:10:45','2026-03-02 13:10:45'),
(159,NULL,'{\"en\":\"Haiti\",\"ar\":\"هايتي\"}',NULL,'2026-03-02 13:11:21','2026-03-02 13:11:21'),
(160,NULL,'{\"en\":\"Honduras\",\"ar\":\"هندوراس\"}',NULL,'2026-03-02 13:11:45','2026-03-02 13:11:45'),
(161,NULL,'{\"en\":\"Jamaica\",\"ar\":\"جامايكا\"}',NULL,'2026-03-02 13:12:08','2026-03-02 13:12:08'),
(162,NULL,'{\"en\":\"Jamaica\",\"ar\":\"جامايكا\"}',NULL,'2026-03-02 13:13:09','2026-03-02 13:13:09'),
(163,NULL,'{\"en\":\"Mexico\",\"ar\":\"المكسيك\"}',NULL,'2026-03-02 13:13:30','2026-03-02 13:13:30'),
(164,NULL,'{\"en\":\"Nicaragua\",\"ar\":\"نيكاراغوا\"}',NULL,'2026-03-02 13:13:59','2026-03-02 13:13:59'),
(165,NULL,'{\"en\":\"Panama\",\"ar\":\"بنما\"}',NULL,'2026-03-02 13:14:27','2026-03-02 13:14:27'),
(166,NULL,'{\"en\":\"Saint Kitts and Nevis\",\"ar\":\"سانت كيتس ونيفيس\"}',NULL,'2026-03-02 13:14:57','2026-03-02 13:14:57'),
(167,NULL,'{\"en\":\"Saint Lucia\",\"ar\":\"سانت لوسيا\"}',NULL,'2026-03-02 13:15:22','2026-03-02 13:15:22'),
(168,NULL,'{\"en\":\"Saint Vincent and the Grenadines\",\"ar\":\"سانت فنسنت والغرينادين\"}',NULL,'2026-03-02 13:15:47','2026-03-02 13:15:47'),
(169,NULL,'{\"en\":\"United States\",\"ar\":\"الولايات المتحدة\"}',NULL,'2026-03-02 13:16:08','2026-03-02 13:16:08'),
(170,NULL,'{\"en\":\"Argentina\",\"ar\":\"الأرجنتين\"}',NULL,'2026-03-02 13:17:31','2026-03-02 13:17:31'),
(171,NULL,'{\"en\":\"Bolivia\",\"ar\":\"بوليفيا\"}',NULL,'2026-03-02 13:17:50','2026-03-02 13:17:50'),
(172,NULL,'{\"en\":\"Brazil\",\"ar\":\"البرازيل\"}',NULL,'2026-03-02 13:18:10','2026-03-02 13:18:10'),
(173,NULL,'{\"en\":\"Chile\",\"ar\":\"تشيلي\"}',NULL,'2026-03-02 13:18:30','2026-03-02 13:18:30'),
(174,NULL,'{\"en\":\"Colombia\",\"ar\":\"كولومبيا\"}',NULL,'2026-03-02 13:18:49','2026-03-02 13:18:49'),
(175,NULL,'{\"en\":\"Ecuador\",\"ar\":\"الإكوادور\"}',NULL,'2026-03-02 13:19:10','2026-03-02 13:19:10'),
(176,NULL,'{\"en\":\"Guyana\",\"ar\":\"غيانا\"}',NULL,'2026-03-02 13:19:30','2026-03-02 13:19:30'),
(177,NULL,'{\"en\":\"Paraguay\",\"ar\":\"باراغواي\"}',NULL,'2026-03-02 13:19:48','2026-03-02 13:19:48'),
(178,NULL,'{\"en\":\"Peru\",\"ar\":\"بيرو\"}',NULL,'2026-03-02 13:20:15','2026-03-02 13:20:15'),
(179,NULL,'{\"en\":\"Suriname\",\"ar\":\"سورينام\"}',NULL,'2026-03-02 13:20:36','2026-03-02 13:20:36'),
(180,NULL,'{\"en\":\"Uruguay\",\"ar\":\"أوروغواي\"}',NULL,'2026-03-02 13:20:58','2026-03-02 13:20:58'),
(181,NULL,'{\"en\":\"Venezuela\",\"ar\":\"فنزويلا\"}',NULL,'2026-03-02 13:21:19','2026-03-02 13:21:19'),
(182,NULL,'{\"en\":\"Australia\",\"ar\":\"أستراليا\"}',NULL,'2026-03-02 13:21:43','2026-03-02 13:21:43'),
(183,NULL,'{\"en\":\"Fiji\",\"ar\":\"فيجي\"}',NULL,'2026-03-02 13:22:07','2026-03-02 13:22:07'),
(184,NULL,'{\"en\":\"Kiribati\",\"ar\":\"كيريباتي\"}',NULL,'2026-03-02 13:22:29','2026-03-02 13:22:29'),
(185,NULL,'{\"en\":\"Marshall Islands\",\"ar\":\"جزر مارشال\"}',NULL,'2026-03-02 13:22:47','2026-03-02 13:22:47'),
(186,NULL,'{\"en\":\"Micronesia\",\"ar\":\"ميكرونيزيا\"}',NULL,'2026-03-02 13:23:02','2026-03-02 13:23:30'),
(187,NULL,'{\"en\":\"Nauru\",\"ar\":\"ناورو\"}',NULL,'2026-03-02 13:23:55','2026-03-02 13:23:55'),
(188,NULL,'{\"en\":\"New Zealand\",\"ar\":\"نيوزيلندا\"}',NULL,'2026-03-02 13:24:17','2026-03-02 13:24:17'),
(189,NULL,'{\"en\":\"Palau\",\"ar\":\"بالاو\"}',NULL,'2026-03-02 13:24:34','2026-03-02 13:24:34'),
(190,NULL,'{\"en\":\"Papua New Guinea\",\"ar\":\"بابوا غينيا الجديدة\"}',NULL,'2026-03-02 13:24:56','2026-03-02 13:24:56'),
(191,NULL,'{\"en\":\"Samoa\",\"ar\":\"ساموا\"}',NULL,'2026-03-02 13:25:16','2026-03-02 13:25:16'),
(192,NULL,'{\"en\":\"Solomon Islands\",\"ar\":\"جزر سليمان\"}',NULL,'2026-03-02 13:25:40','2026-03-02 13:25:40'),
(193,NULL,'{\"en\":\"Tonga\",\"ar\":\"تونغا\"}',NULL,'2026-03-02 13:25:59','2026-03-02 13:25:59'),
(194,NULL,'{\"en\":\"Tuvalu\",\"ar\":\"توفالو\"}',NULL,'2026-03-02 13:26:41','2026-03-02 13:26:41'),
(195,NULL,'{\"en\":\"Vanuatu\",\"ar\":\"فانواتو\"}',NULL,'2026-03-02 13:27:26','2026-03-02 13:27:26'),
(196,NULL,'{\"en\":\"Britain\",\"ar\":\"بريطانيا\"}',NULL,'2026-03-04 01:12:34','2026-03-04 01:12:34'),
(197,NULL,'{\"en\":\"irland\",\"ar\":\"ايرلندا\"}',NULL,'2026-03-09 14:40:34','2026-03-09 14:40:34');
/*!40000 ALTER TABLE `countries` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `course_institute_offer`
--

DROP TABLE IF EXISTS `course_institute_offer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `course_institute_offer` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `course_id` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL,
  `institute_offer_id` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `course_institute_offer`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `course_institute_offer` WRITE;
/*!40000 ALTER TABLE `course_institute_offer` DISABLE KEYS */;
/*!40000 ALTER TABLE `course_institute_offer` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `courses`
--

DROP TABLE IF EXISTS `courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `courses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`title`)),
  `hours` int(11) NOT NULL DEFAULT 0,
  `price` decimal(10,2) NOT NULL,
  `is_new` tinyint(1) NOT NULL DEFAULT 0,
  `type` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courses`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `courses` WRITE;
/*!40000 ALTER TABLE `courses` DISABLE KEYS */;
/*!40000 ALTER TABLE `courses` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `degree_studies`
--

DROP TABLE IF EXISTS `degree_studies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `degree_studies` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`title`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `degree_studies`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `degree_studies` WRITE;
/*!40000 ALTER TABLE `degree_studies` DISABLE KEYS */;
INSERT INTO `degree_studies` VALUES
(1,'{\"ar\": \"المرحلة الابتدائية\", \"en\": \"Primary\"}','2025-11-23 23:44:23','2025-11-23 23:44:23'),
(2,'{\"ar\": \"المرحلة المتوسطة\", \"en\": \"Middle School\"}','2025-11-23 23:44:23','2025-11-23 23:44:23'),
(3,'{\"ar\": \"المرحلة الثانوية\", \"en\": \"High School\"}','2025-11-23 23:44:23','2025-11-23 23:44:23'),
(4,'{\"ar\": \"البكالوريوس\", \"en\": \"Bachelor\"}','2025-11-23 23:44:23','2025-11-23 23:44:23'),
(5,'{\"ar\": \"الماجستير\", \"en\": \"Master\"}','2025-11-23 23:44:23','2025-11-23 23:44:23'),
(6,'{\"ar\": \"الدكتوراه\", \"en\": \"PhD\"}','2025-11-23 23:44:23','2025-11-23 23:44:23');
/*!40000 ALTER TABLE `degree_studies` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `educational_consultations`
--

DROP TABLE IF EXISTS `educational_consultations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `educational_consultations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`title`)),
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description`)),
  `specialist_name` varchar(255) DEFAULT NULL,
  `specialist_job_title` varchar(255) DEFAULT NULL,
  `is_free` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `educational_consultations`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `educational_consultations` WRITE;
/*!40000 ALTER TABLE `educational_consultations` DISABLE KEYS */;
/*!40000 ALTER TABLE `educational_consultations` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `educational_courses`
--

DROP TABLE IF EXISTS `educational_courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `educational_courses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`title`)),
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description`)),
  `price` decimal(10,2) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `is_new` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `educational_courses`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `educational_courses` WRITE;
/*!40000 ALTER TABLE `educational_courses` DISABLE KEYS */;
/*!40000 ALTER TABLE `educational_courses` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `educational_offers`
--

DROP TABLE IF EXISTS `educational_offers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `educational_offers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`title`)),
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description`)),
  `price` decimal(10,2) DEFAULT NULL,
  `discount` int(11) DEFAULT NULL,
  `is_new` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `educational_offers`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `educational_offers` WRITE;
/*!40000 ALTER TABLE `educational_offers` DISABLE KEYS */;
INSERT INTO `educational_offers` VALUES
(1,'{\"ar\":\"شهادة معتمدة\",\"en\":\"Accredited Certificate\"}','{\"ar\":\"شهادة معتمدة\",\"en\":\"Accredited Certificate\"}',10.00,2,0,NULL,NULL);
/*!40000 ALTER TABLE `educational_offers` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `educational_trips`
--

DROP TABLE IF EXISTS `educational_trips`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `educational_trips` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`title`)),
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description`)),
  `location` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `is_new` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `educational_trips`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `educational_trips` WRITE;
/*!40000 ALTER TABLE `educational_trips` DISABLE KEYS */;
INSERT INTO `educational_trips` VALUES
(1,'{\"ar\":\"الريف البريطانى والطبيعه الساحره\",\"en\":\"الريف البريطانى والطبيعه الساحره\"}','{\"ar\":\"الريف البريطانى والطبيعه الساحره\",\"en\":\"الريف البريطانى والطبيعه الساحره\"}',NULL,NULL,0,NULL,NULL);
/*!40000 ALTER TABLE `educational_trips` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `english_countrysides`
--

DROP TABLE IF EXISTS `english_countrysides`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `english_countrysides` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`name`)),
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description`)),
  `category_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_countryside_category` (`category_id`),
  CONSTRAINT `fk_countryside_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `english_countrysides`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `english_countrysides` WRITE;
/*!40000 ALTER TABLE `english_countrysides` DISABLE KEYS */;
INSERT INTO `english_countrysides` VALUES
(5,'{\"ar\":\"1111\",\"en\":\"ggg\"}',NULL,NULL,'2026-04-15 11:13:59','2026-04-15 11:13:59');
/*!40000 ALTER TABLE `english_countrysides` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `failed_jobs`
--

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

--
-- Dumping data for table `failed_jobs`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `faqs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faqs`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `faqs` WRITE;
/*!40000 ALTER TABLE `faqs` DISABLE KEYS */;
INSERT INTO `faqs` VALUES
(1,'{\"ar\":\"كيف يمكنني إنشاء حساب؟\",\"en\":\"How can I create an account?\"}','{\"ar\":\"يمكنك إنشاء حساب عن طريق الضغط على زر التسجيل وملء البيانات المطلوبة.\",\"en\":\"You can create an account by clicking the signup button and filling in the required information.\"}','2025-11-06 12:24:45','2025-11-06 12:24:45'),
(2,'{\"ar\":\"كيف يمكنني استعادة كلمة المرور؟\",\"en\":\"How can I recover my password?\"}','{\"ar\":\"اضغط على نسيت كلمة المرور، ثم أدخل بريدك الإلكتروني لاستعادة كلمة المرور.\",\"en\":\"Click “Forgot password”, then enter your email to reset your password.\"}','2025-11-06 12:24:45','2025-11-06 12:24:45'),
(3,'{\"ar\":\"هل يمكنني تغيير رقم الجوال؟\",\"en\":\"Can I change my phone number?\"}','{\"ar\":\"نعم، يمكنك تغيير رقم الجوال من صفحة الإعدادات.\",\"en\":\"Yes, you can update your phone number from the settings page.\"}','2025-11-06 12:24:45','2025-11-06 12:24:45'),
(4,'{\"ar\":\"هل البيانات الخاصة بي آمنة؟\",\"en\":\"Is my data secure?\"}','{\"ar\":\"نحن نستخدم أحدث تقنيات الحماية لضمان أمن بياناتك.\",\"en\":\"We use the latest security technologies to ensure your data is safe.\"}','2025-11-06 12:24:45','2025-11-06 12:24:45');
/*!40000 ALTER TABLE `faqs` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `feature_institute`
--

DROP TABLE IF EXISTS `feature_institute`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `feature_institute` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `institute_id` bigint(20) unsigned NOT NULL,
  `feature_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `feature_institute_institute_id_foreign` (`institute_id`),
  KEY `feature_institute_feature_id_foreign` (`feature_id`)
) ENGINE=InnoDB AUTO_INCREMENT=239 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `feature_institute`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `feature_institute` WRITE;
/*!40000 ALTER TABLE `feature_institute` DISABLE KEYS */;
INSERT INTO `feature_institute` VALUES
(1,1,1,'2025-11-17 16:02:53','2025-11-17 16:02:53'),
(2,1,1,'2025-11-17 16:03:05','2025-11-17 16:03:05'),
(3,2,2,NULL,NULL),
(4,3,3,NULL,NULL),
(5,4,1,NULL,NULL),
(6,4,2,NULL,NULL),
(7,5,6,NULL,NULL),
(8,9,6,NULL,NULL),
(9,10,7,NULL,NULL),
(18,11,8,NULL,NULL),
(19,11,9,NULL,NULL),
(20,11,10,NULL,NULL),
(21,11,11,NULL,NULL),
(22,11,12,NULL,NULL),
(23,11,13,NULL,NULL),
(24,11,14,NULL,NULL),
(25,11,15,NULL,NULL),
(26,11,16,NULL,NULL),
(27,11,17,NULL,NULL),
(28,12,8,NULL,NULL),
(29,12,9,NULL,NULL),
(30,12,10,NULL,NULL),
(31,12,11,NULL,NULL),
(32,12,13,NULL,NULL),
(33,12,15,NULL,NULL),
(34,12,16,NULL,NULL),
(35,13,8,NULL,NULL),
(36,13,9,NULL,NULL),
(37,13,11,NULL,NULL),
(38,13,13,NULL,NULL),
(39,13,14,NULL,NULL),
(40,13,15,NULL,NULL),
(41,13,16,NULL,NULL),
(42,13,17,NULL,NULL),
(43,14,8,NULL,NULL),
(44,14,9,NULL,NULL),
(45,14,10,NULL,NULL),
(46,14,11,NULL,NULL),
(47,14,12,NULL,NULL),
(48,14,13,NULL,NULL),
(49,14,14,NULL,NULL),
(50,14,17,NULL,NULL),
(51,14,18,NULL,NULL),
(52,14,19,NULL,NULL),
(53,16,8,NULL,NULL),
(54,16,9,NULL,NULL),
(55,16,20,NULL,NULL),
(56,16,21,NULL,NULL),
(57,16,22,NULL,NULL),
(58,17,8,NULL,NULL),
(59,17,9,NULL,NULL),
(60,17,10,NULL,NULL),
(61,17,11,NULL,NULL),
(62,17,14,NULL,NULL),
(63,17,15,NULL,NULL),
(64,17,17,NULL,NULL),
(65,17,18,NULL,NULL),
(66,17,20,NULL,NULL),
(67,17,21,NULL,NULL),
(68,17,22,NULL,NULL),
(69,17,23,NULL,NULL),
(70,17,24,NULL,NULL),
(71,17,25,NULL,NULL),
(72,17,26,NULL,NULL),
(73,17,27,NULL,NULL),
(74,18,8,NULL,NULL),
(75,18,9,NULL,NULL),
(76,18,10,NULL,NULL),
(77,18,11,NULL,NULL),
(78,18,14,NULL,NULL),
(79,18,16,NULL,NULL),
(86,19,8,NULL,NULL),
(87,19,9,NULL,NULL),
(88,19,10,NULL,NULL),
(89,19,11,NULL,NULL),
(90,19,12,NULL,NULL),
(91,19,14,NULL,NULL),
(92,19,16,NULL,NULL),
(97,19,22,NULL,NULL),
(98,19,23,NULL,NULL),
(101,20,8,NULL,NULL),
(102,20,9,NULL,NULL),
(104,20,11,NULL,NULL),
(105,20,12,NULL,NULL),
(106,20,13,NULL,NULL),
(107,20,16,NULL,NULL),
(114,21,8,NULL,NULL),
(115,21,9,NULL,NULL),
(116,21,13,NULL,NULL),
(117,21,14,NULL,NULL),
(118,21,16,NULL,NULL),
(119,21,18,NULL,NULL),
(120,21,19,NULL,NULL),
(121,21,20,NULL,NULL),
(122,21,21,NULL,NULL),
(123,21,22,NULL,NULL),
(124,21,25,NULL,NULL),
(125,21,26,NULL,NULL),
(126,21,27,NULL,NULL),
(127,22,8,NULL,NULL),
(128,22,9,NULL,NULL),
(130,22,11,NULL,NULL),
(131,22,12,NULL,NULL),
(132,22,13,NULL,NULL),
(135,22,16,NULL,NULL),
(139,23,20,NULL,NULL),
(141,23,22,NULL,NULL),
(147,24,8,NULL,NULL),
(148,24,9,NULL,NULL),
(149,24,10,NULL,NULL),
(150,24,11,NULL,NULL),
(151,24,12,NULL,NULL),
(152,24,13,NULL,NULL),
(153,24,16,NULL,NULL),
(154,24,21,NULL,NULL),
(155,24,22,NULL,NULL),
(156,24,23,NULL,NULL),
(157,24,25,NULL,NULL),
(158,25,8,NULL,NULL),
(159,25,9,NULL,NULL),
(160,25,10,NULL,NULL),
(161,25,11,NULL,NULL),
(163,25,13,NULL,NULL),
(164,25,14,NULL,NULL),
(165,25,15,NULL,NULL),
(166,25,16,NULL,NULL),
(167,25,17,NULL,NULL),
(178,27,8,NULL,NULL),
(179,27,9,NULL,NULL),
(180,27,10,NULL,NULL),
(181,27,11,NULL,NULL),
(182,27,13,NULL,NULL),
(183,27,14,NULL,NULL),
(184,27,23,NULL,NULL),
(185,18,12,NULL,NULL),
(186,18,13,NULL,NULL),
(187,18,17,NULL,NULL),
(188,19,13,NULL,NULL),
(189,19,15,NULL,NULL),
(190,19,17,NULL,NULL),
(191,20,14,NULL,NULL),
(192,20,15,NULL,NULL),
(193,20,17,NULL,NULL),
(194,20,22,NULL,NULL),
(195,22,22,NULL,NULL),
(196,23,8,NULL,NULL),
(197,23,10,NULL,NULL),
(198,23,11,NULL,NULL),
(199,23,14,NULL,NULL),
(200,23,16,NULL,NULL),
(201,25,23,NULL,NULL),
(202,28,8,NULL,NULL),
(203,28,9,NULL,NULL),
(204,28,10,NULL,NULL),
(205,28,11,NULL,NULL),
(206,28,13,NULL,NULL),
(207,28,16,NULL,NULL),
(208,28,23,NULL,NULL),
(209,29,8,NULL,NULL),
(210,29,9,NULL,NULL),
(211,29,10,NULL,NULL),
(212,29,11,NULL,NULL),
(213,29,12,NULL,NULL),
(214,29,13,NULL,NULL),
(215,29,23,NULL,NULL),
(216,30,8,NULL,NULL),
(217,30,9,NULL,NULL),
(218,30,10,NULL,NULL),
(219,30,11,NULL,NULL),
(220,30,12,NULL,NULL),
(221,30,13,NULL,NULL),
(222,30,14,NULL,NULL),
(223,30,15,NULL,NULL),
(224,30,16,NULL,NULL),
(225,30,17,NULL,NULL),
(226,31,8,NULL,NULL),
(227,31,9,NULL,NULL),
(228,31,11,NULL,NULL),
(229,31,13,NULL,NULL),
(230,31,15,NULL,NULL),
(231,31,23,NULL,NULL),
(232,32,8,NULL,NULL),
(233,32,9,NULL,NULL),
(234,32,10,NULL,NULL),
(235,32,11,NULL,NULL),
(236,32,13,NULL,NULL),
(237,32,16,NULL,NULL),
(238,32,22,NULL,NULL);
/*!40000 ALTER TABLE `feature_institute` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `feature_institute_offer`
--

DROP TABLE IF EXISTS `feature_institute_offer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `feature_institute_offer` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `institute_offer_id` bigint(20) DEFAULT NULL,
  `feature_id` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `feature_institute_offer`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `feature_institute_offer` WRITE;
/*!40000 ALTER TABLE `feature_institute_offer` DISABLE KEYS */;
/*!40000 ALTER TABLE `feature_institute_offer` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `features`
--

DROP TABLE IF EXISTS `features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `features` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`name`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `features`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `features` WRITE;
/*!40000 ALTER TABLE `features` DISABLE KEYS */;
INSERT INTO `features` VALUES
(8,'{\"en\":\"Prime location\",\"ar\":\"موقع مميز\"}','2026-02-20 13:09:21','2026-02-20 13:09:44'),
(9,'{\"en\":\"free internet\",\"ar\":\"انترنت مجاني\"}','2026-02-20 13:10:24','2026-02-20 13:10:24'),
(10,'{\"en\":\"library\",\"ar\":\"مكتبه\"}','2026-02-20 13:10:55','2026-02-20 13:10:55'),
(11,'{\"en\":\"student lounge\",\"ar\":\"استراحه للطلاب\"}','2026-02-20 13:11:43','2026-02-20 13:11:43'),
(12,'{\"en\":\"recreational hall\",\"ar\":\"صاله ترفيهيه\"}','2026-02-20 13:12:24','2026-02-20 13:12:24'),
(13,'{\"en\":\"computer lab\",\"ar\":\"معمل كمبيوتر\"}','2026-02-20 13:12:57','2026-02-20 13:12:57'),
(14,'{\"en\":\"outdoor activities\",\"ar\":\"انشطه خارجيه\"}','2026-02-20 13:13:27','2026-02-20 13:13:27'),
(15,'{\"en\":\"close to the beach\",\"ar\":\"قريب من البحر\"}','2026-02-20 13:13:56','2026-02-20 13:13:56'),
(16,'{\"en\":\"restaurant\",\"ar\":\"مطعم\"}','2026-02-20 13:14:16','2026-02-20 13:14:16'),
(17,'{\"en\":\"interactive screens\",\"ar\":\"شاشات تفاعليه\"}','2026-02-20 13:14:40','2026-02-20 13:14:40'),
(18,'{\"en\":\"Extra classrooms\",\"ar\":\"فصول اضافيه\"}','2026-02-20 13:15:31','2026-02-20 13:15:31'),
(19,'{\"en\":\"free water\",\"ar\":\"مياه مجانيه\"}','2026-02-20 13:16:09','2026-02-20 13:16:09'),
(20,'{\"en\":\"homestay accommodation\",\"ar\":\"سكن عائله\"}','2026-02-20 13:16:45','2026-02-20 13:16:45'),
(21,'{\"en\":\"meals\",\"ar\":\"وجبات\"}','2026-02-20 13:17:15','2026-02-20 13:17:15'),
(22,'{\"en\":\"airport pickup\",\"ar\":\"استقبال مطار\"}','2026-02-20 13:17:48','2026-02-20 13:17:48'),
(23,'{\"en\":\"fully equipped classrooms\",\"ar\":\"فصول مجهزه\"}','2026-02-20 13:18:19','2026-02-20 13:18:19'),
(24,'{\"en\":\"visa assistance\",\"ar\":\"تاشيره\"}','2026-02-20 13:18:48','2026-02-20 13:18:48'),
(25,'{\"en\":\"language institute\",\"ar\":\"معهد لغه\"}','2026-02-20 13:19:18','2026-02-20 13:19:18'),
(26,'{\"en\":\"breakfast\",\"ar\":\"وجبة الافطار\"}','2026-02-20 13:19:48','2026-02-20 13:19:48'),
(27,'{\"en\":\"medical insurance\",\"ar\":\"تامين طبي\"}','2026-02-20 13:20:10','2026-02-20 13:20:10');
/*!40000 ALTER TABLE `features` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `institute_airport_pickups`
--

DROP TABLE IF EXISTS `institute_airport_pickups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `institute_airport_pickups` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `institute_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `institute_airport_pickups_institute_id_foreign` (`institute_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institute_airport_pickups`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `institute_airport_pickups` WRITE;
/*!40000 ALTER TABLE `institute_airport_pickups` DISABLE KEYS */;
INSERT INTO `institute_airport_pickups` VALUES
(2,NULL,'{\"en\":\"Without airport pickup\",\"ar\":\"بدون استقبال\"}','{\"en\":\"I do not need airport pickup\",\"ar\":\"لا احتاج استقبال المطار\"}',0.00,'2026-02-17 00:00:42','2026-02-17 00:00:42'),
(3,NULL,'{\"en\":\"Heathrow International Airport\",\"ar\":\"مطار هيثرو الدولي\"}','{\"en\":\"Pickup only\",\"ar\":\"استقبال فقط\"}',1079.00,'2026-02-17 00:02:53','2026-02-17 00:02:53'),
(4,NULL,'{\"en\":\"Gatwick International Airport\",\"ar\":\"مطار جاتويك الدولي\"}','{\"en\":\"Pickup only\",\"ar\":\"استقبال فقط\"}',684.00,'2026-02-17 00:04:42','2026-02-17 00:04:42'),
(5,NULL,'{\"en\":\"Luton International Airport\",\"ar\":\"مطار لوتن الدولي\"}','{\"en\":\"Pickup only\",\"ar\":\"استقبال فقط\"}',1631.00,'2026-02-17 00:06:21','2026-02-17 00:06:21'),
(6,NULL,'{\"en\":\"Edinburgh International Airport\",\"ar\":\"مطار ادنبرة الدولي\"}','{\"en\":\"Pickup only\",\"ar\":\"استقبال فقط\"}',579.00,'2026-02-17 00:08:22','2026-02-17 00:08:22'),
(7,NULL,'{\"en\":\"Bristol Airport\",\"ar\":\"مطار بريستول\"}','{\"en\":\"Pickup only\",\"ar\":\"استقبال فقط\"}',710.00,'2026-02-17 00:10:16','2026-02-17 00:10:16'),
(8,NULL,'{\"en\":\"London City Airport\",\"ar\":\"مطار لندن سيتي الدولي\"}','{\"en\":\"Pickup only\",\"ar\":\"استقبال فقط\"}',789.00,'2026-02-17 00:12:12','2026-02-17 00:12:12'),
(9,NULL,'{\"en\":\"Manchester International Airport\",\"ar\":\"مطار مانشستر الدولي\"}','{\"en\":\"Pickup only\",\"ar\":\"استقبال فقط\"}',631.00,'2026-02-17 00:14:16','2026-02-17 00:14:16'),
(10,NULL,'{\"en\":\"Luton Airport Pickup\",\"ar\":\"مطار ستانستيد الدولي\"}','{\"ar\":\"\"}',215.00,'2026-03-07 13:33:52','2026-03-07 13:33:52'),
(11,NULL,'{\"en\":\"Bournemouth Airport Pickup\",\"ar\":\"مطار بورنموث\"}','{\"en\":\"Pickup Only\",\"ar\":\"استقبال فقط\"}',87.00,'2026-03-08 14:31:19','2026-03-08 14:42:18'),
(12,NULL,'{\"en\":\"Bournemouth Airport Pickup\",\"ar\":\"مطار بورنموث\"}','{\"en\":\"Pickup and Return\",\"ar\":\"استقبال وعوده\"}',175.00,'2026-03-08 14:43:52','2026-03-08 14:43:52'),
(13,NULL,'{\"en\":\"Dublin Airport Pickup\",\"ar\":\"مطار دبلن الدولي\"}','{\"en\":\"Arrival transfer only\",\"ar\":\"استقبال فقط\"}',521.00,'2026-03-09 14:24:45','2026-03-09 14:24:45');
/*!40000 ALTER TABLE `institute_airport_pickups` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `institute_courses`
--

DROP TABLE IF EXISTS `institute_courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `institute_courses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `institute_id` bigint(20) unsigned NOT NULL,
  `title` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description`)),
  `price` decimal(10,2) DEFAULT NULL,
  `duration_weeks` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `course_id` bigint(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `institute_courses_institute_id_foreign` (`institute_id`)
) ENGINE=InnoDB AUTO_INCREMENT=314 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institute_courses`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `institute_courses` WRITE;
/*!40000 ALTER TABLE `institute_courses` DISABLE KEYS */;
INSERT INTO `institute_courses` VALUES
(1,1,'{\"ar\":\"دورة اللغة\",\"en\":\"Language Course\"}','{\"ar\":\"وصف الدورة\",\"en\":\"Course description\"}',1000.00,12,'2025-11-17 16:00:25','2025-11-17 16:00:25',NULL),
(10,1,'{\"ar\":\"لغة إنجليزية عامة\",\"en\":\"General English\"}',NULL,0.00,NULL,'2025-12-17 14:31:39','2025-12-17 14:31:39',NULL),
(11,1,'{\"ar\":\"تحضير IELTS\",\"en\":\"IELTS Preparation\"}',NULL,0.00,NULL,'2025-12-17 14:31:39','2025-12-17 14:31:39',NULL),
(13,2,NULL,NULL,NULL,NULL,NULL,NULL,1),
(15,3,NULL,NULL,NULL,NULL,NULL,NULL,2),
(16,3,NULL,NULL,NULL,NULL,NULL,NULL,4),
(17,4,NULL,NULL,NULL,NULL,NULL,NULL,2),
(18,4,NULL,NULL,NULL,NULL,NULL,NULL,6),
(19,4,NULL,NULL,NULL,NULL,NULL,NULL,7),
(20,1,NULL,NULL,NULL,NULL,NULL,NULL,2),
(21,1,NULL,NULL,NULL,NULL,NULL,NULL,4),
(23,5,'{\"ar\":\"444\",\"en\":\"4444\"}',NULL,56.00,NULL,'2026-02-17 12:18:21','2026-02-17 12:18:21',NULL),
(24,9,'{\"ar\":\"444\",\"en\":\"444\"}',NULL,3.98,NULL,'2026-02-17 12:22:29','2026-02-17 12:22:29',NULL),
(27,10,'{\"ar\":\"6666\",\"en\":\"66\"}',NULL,1.00,NULL,'2026-02-17 12:27:26','2026-02-17 12:27:26',NULL),
(161,11,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"en\":\"General Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 \\u0639\\u0634\\u0631\\u064a\\u0646 \\u062f\\u0631\\u0633 \\u0641\\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639  45 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633  \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 15 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"It consists of twenty lessons per week, each lesson 45 minutes, totaling 15 hours per week.\"}',1285.00,NULL,'2026-03-04 01:17:23','2026-03-04 01:17:23',NULL),
(162,11,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0644\\u063a\\u0629 \\u0627\\u0646\\u062c\\u0644\\u064a\\u0632\\u064a\\u0647 \\u0627\\u0643\\u0627\\u062f\\u064a\\u0645\\u064a\\u0647\",\"en\":\"Academic English Course\"}','{\"ar\":\"\\u062a\\u0639\\u0644\\u0645 \\u0645\\u0647\\u0627\\u0631\\u0627\\u062a \\u0627\\u0644\\u0644\\u063a\\u0647 \\u0627\\u0644\\u0627\\u0646\\u062c\\u0644\\u064a\\u0632\\u064a\\u0647 \\u0627\\u0644\\u0627\\u0643\\u0627\\u062f\\u064a\\u0645\\u064a\\u0647 \\u0644\\u062a\\u062a\\u0627\\u0647\\u0644 \\u0644\\u0628\\u062f\\u0627 \\u0627\\u0644\\u062f\\u0631\\u0627\\u0633\\u0647 \\u0641\\u0627\\u0644\\u0645\\u062f\\u0631\\u0627\\u0633 \\u0648\\u0627\\u0644\\u062c\\u0627\\u0645\\u0639\\u0627\\u062a \\u0648\\u0627\\u0644\\u0643\\u0644\\u064a\\u0627\\u062a \\u0648\\u0647\\u064a \\u0639\\u0628\\u0627\\u0631\\u0647 \\u0639\\u0646 15 \\u0633\\u0627\\u0639\\u0647 \\u064820 \\u062f\\u0631\\u0633 \\u0627\\u0633\\u0628\\u0648\\u0639\\u064a\\u0627 \\u0648\\u0627\\u0642\\u0644 \\u0645\\u062f\\u0647 \\u0644\\u0644\\u062f\\u0631\\u0627\\u0633\\u0647 24 \\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"Learn academic English skills to prepare for studying in schools, universities, and colleges. The course consists of 15 hours and 20 lessons per week, with a minimum study duration of 24 weeks.\"}',938.00,NULL,'2026-03-04 01:17:23','2026-03-04 01:17:23',NULL),
(163,11,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u062a\\u062d\\u0636\\u064a\\u0631\\u064a\\u0647 \\u0644\\u0627\\u062e\\u062a\\u0628\\u0627\\u0631\\u0627\\u062a \\u0627\\u064a\\u0644\\u064a\\u062a\\u0633\",\"en\":\"IELTS Preparation Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 15 \\u0633\\u0627\\u0639\\u0647 \\u064820 \\u062f\\u0631\\u0633 \\u0627\\u0633\\u0628\\u0648\\u0639\\u064a\\u0627 \\u0627\\u0642\\u0644 \\u0645\\u062f\\u0647 \\u0644\\u0644\\u062f\\u0631\\u0627\\u0633\\u0647 4 \\u0627\\u0633\\u0627\\u0628\\u064a\\u0639\",\"en\":\"It consists of 15 hours and 20 lessons per week, with a minimum study duration of 4 weeks.\"}',1606.00,NULL,'2026-03-04 01:17:23','2026-03-04 01:17:23',NULL),
(164,11,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Intensive Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0647 \\u0639\\u0646 22.5 \\u0633\\u0627\\u0639\\u0647 30 \\u062f\\u0631\\u0633 \\u0627\\u0633\\u0628\\u0648\\u0639\\u064a\\u0627\",\"en\":\"It consists of 22.5 hours and 30 lessons per week.\"}',2023.00,NULL,'2026-03-04 01:17:23','2026-03-04 01:17:23',NULL),
(165,11,'{\"ar\":\"\\u0644\\u063a\\u0647 \\u0627\\u0646\\u062c\\u0644\\u064a\\u0632\\u064a\\u0647 \\u0644\\u0644\\u0627\\u0639\\u0645\\u0627\\u0644\",\"en\":\"Business English\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 30 \\u062f\\u0631\\u0633 \\u0645\\u0642\\u0633\\u0645 \\u0627\\u0644\\u064a 20 \\u062f\\u0631\\u0633 \\u0639\\u0627\\u0645+ 10 \\u062f\\u0631\\u0648\\u0633 \\u062e\\u0627\\u0635\\u0647 \\u0628\\u0627\\u0644\\u0627\\u0639\\u0645\\u0627\\u0644\",\"en\":\"It consists of 30 lessons divided into 20 general English lessons and 10 business English lessons.\"}',2023.00,NULL,'2026-03-04 01:17:23','2026-03-04 01:17:23',NULL),
(166,12,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"en\":\"General Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0647 \\u0639\\u0646 20 \\u062f\\u0631\\u0633 \\u0641\\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 45 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 15 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"It consists of 20 lessons per week, each lesson 45 minutes, totaling 15 hours per week.\"}',1037.00,NULL,'2026-03-04 01:21:24','2026-03-04 01:21:24',NULL),
(167,12,'{\"ar\":\"\\u0627\\u0644\\u062f\\u0648\\u0631\\u0629 \\u0627\\u0644\\u062a\\u062d\\u0636\\u064a\\u0631\\u064a\\u0647 \\u0644\\u0627\\u062e\\u062a\\u0628\\u0627\\u0631 \\u0627\\u0644\\u0627\\u064a\\u0644\\u064a\\u062a\\u0633\",\"en\":\"IELTS Preparation Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 20 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 45 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 15 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 \\u0627\\u0644\\u062f\\u0648\\u0631\\u0629 \\u0628\\u062a\\u0643\\u0648\\u0646 \\u0645\\u0633\\u0627\\u0626\\u064a\\u0647 \\u0645\\u0646 \\u0634\\u0647\\u0631 \\u064a\\u0648\\u0646\\u064a\\u0648 \\u0627\\u0644\\u064a \\u0627\\u063a\\u0633\\u0637\\u0633\",\"en\":\"It consists of 20 lessons per week, each lesson 45 minutes, totaling 15 hours per week. The course is held in the evening from June to August.\"}',1199.00,NULL,'2026-03-04 01:21:24','2026-03-04 01:21:24',NULL),
(168,12,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Intensive Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 24 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 45 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 18 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"It consists of 24 lessons per week, each lesson 45 minutes, totaling 18 hours per week.\"}',1355.00,NULL,'2026-03-04 01:21:24','2026-03-04 01:21:24',NULL),
(169,12,'{\"ar\":\"\\u0627\\u0644\\u062f\\u0648\\u0631\\u0629 \\u0627\\u0644\\u062a\\u062d\\u0636\\u064a\\u0631\\u064a\\u0647 \\u0627\\u0644\\u0645\\u0643\\u062b\\u0641\\u0647 \\u0644\\u0627\\u062e\\u062a\\u0628\\u0627\\u0631 \\u0627\\u0644\\u0627\\u064a\\u0644\\u064a\\u062a\\u0633\",\"en\":\"Intensive IELTS Preparation Course\"}','{\"ar\":\"\\u062a\\u062a\\u0643\\u0648\\u0646 \\u0645\\u0646 24 \\u062f\\u0631\\u0633 \\u0627\\u0633\\u0628\\u0648\\u0639\\u064a\\u0627 \\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 18 \\u0633\\u0627\\u0639\\u0647 \\u0645\\u0646 \\u062f\\u0631\\u0648\\u0633 \\u0627\\u0644\\u062a\\u062d\\u0636\\u064a\\u0631\\u064a\\u0647 \\u0644\\u0627\\u062e\\u062a\\u0628\\u0627\\u0631 \\u0627\\u0644\\u0627\\u064a\\u0644\\u064a\\u062a\\u0633 \\u0627\\u0644\\u062f\\u0648\\u0631\\u0629 \\u0628\\u062a\\u0643\\u0648\\u0646 \\u0645\\u0633\\u0627\\u0626\\u064a\\u0647 \\u0645\\u0646 \\u0634\\u0647\\u0631 \\u064a\\u0648\\u0646\\u064a\\u0648 \\u0627\\u0644\\u064a \\u0627\\u063a\\u0633\\u0637\\u0633\",\"en\":\"It consists of 24 lessons per week, totaling 18 hours of IELTS preparation lessons. The course is held in the evening from June to August.\"}',1355.00,NULL,'2026-03-04 01:21:24','2026-03-04 01:21:24',NULL),
(170,12,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u0644\\u0644\\u063a\\u0627\\u064a\\u0647\",\"en\":\"Extremely Intensive Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 28 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 45 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 21 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"It consists of 28 lessons per week, each lesson 45 minutes, totaling 21 hours per week.\"}',1511.00,NULL,'2026-03-04 01:21:24','2026-03-04 01:21:24',NULL),
(171,14,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"en\":\"General Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647 \\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 20 \\u062f\\u0631\\u0633(15 \\u0633\\u0627\\u0639\\u0647) \\u0641\\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"The General English Course consists of 20 lessons (15 hours) per week.\"}',1616.00,NULL,'2026-03-04 01:28:27','2026-03-04 01:28:27',NULL),
(172,14,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0634\\u0628\\u0647 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Semi-Intensive Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0634\\u0628\\u0647 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 28 \\u062f\\u0631\\u0633 (21 \\u0633\\u0627\\u0639\\u0647) \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"The Semi-Intensive Course consists of 28 lessons (21 hours) per week.\"}',2006.00,NULL,'2026-03-04 01:28:27','2026-03-04 01:28:27',NULL),
(173,14,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u062a\\u062d\\u0636\\u064a\\u0631\\u064a\\u0647 \\u0644\\u0627\\u062e\\u062a\\u0628\\u0627\\u0631\\u0627\\u062a \\u0627\\u064a\\u0644\\u064a\\u062a\\u0633\",\"en\":\"IELTS Preparation Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u062a\\u062d\\u0636\\u064a\\u0631\\u064a\\u0647 \\u0644\\u0627\\u062e\\u062a\\u0628\\u0627\\u0631\\u0627\\u062a \\u0627\\u064a\\u0644\\u064a\\u062a\\u0633 \\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 20 \\u062f\\u0631\\u0633(15 \\u0633\\u0627\\u0639\\u0647) \\u0641\\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"The IELTS Preparation Course consists of 20 lessons (15 hours) per week.\"}',2006.00,NULL,'2026-03-04 01:28:27','2026-03-04 01:28:27',NULL),
(174,14,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Intensive Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u0639\\u0628\\u0627\\u0631\\u0629 40 \\u062f\\u0631\\u0633 (30 \\u0633\\u0627\\u0639\\u0647) \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"The Intensive Course consists of 40 lessons (30 hours) per week\"}',2528.00,NULL,'2026-03-04 01:28:27','2026-03-04 01:28:27',NULL),
(175,15,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"en\":\"General Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647 \\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 15 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639  20 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639  \\u062a\\u0631\\u062c\\u0645\",\"en\":\"General course consisting of 15 hours per week, 20 lessons per week.\"}',1458.00,NULL,'2026-03-04 01:32:13','2026-03-04 01:32:13',NULL),
(176,15,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Intensive Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647 \\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 30 \\u062f\\u0631\\u0633  \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639  22 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639  \\u062a\\u0631\\u062c\\u0645\",\"en\":\"General course consisting of 30 lessons per week, totaling 22 hours per week.\"}',1796.00,NULL,'2026-03-04 01:32:13','2026-03-04 01:32:13',NULL),
(177,17,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"en\":\"General Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647 \\u062a\\u062a\\u0643\\u0648\\u0646 \\u0645\\u0646 20 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 \\u0628\\u0645\\u0627 \\u064a\\u0639\\u0627\\u062f\\u0644 15 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"The General English Course consists of 20 lessons per week, totaling 15 hours per week.\"}',1484.00,NULL,'2026-03-04 01:37:18','2026-03-04 01:37:18',NULL),
(178,17,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Intensive Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u062a\\u062a\\u0643\\u0648\\u0646 \\u0645\\u0646 25 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 \\u0628\\u0645\\u0627 \\u064a\\u0639\\u0627\\u062f\\u0644 18.75 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"The Intensive Course consists of 25 lessons per week, totaling 18.75 hours per week.\"}',1640.00,NULL,'2026-03-04 01:37:18','2026-03-04 01:37:18',NULL),
(179,17,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u0644\\u0644\\u063a\\u0627\\u064a\\u0647\",\"en\":\"Super Intensive Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0647 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u062a\\u062a\\u0643\\u0648\\u0646 \\u0645\\u0646 30 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 \\u0628\\u0645\\u0627 \\u064a\\u0639\\u0627\\u062f\\u0644 22.5 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"The Intensive Course consists of 30 lessons per week, totaling 22.5 hours per week.\"}',1848.00,NULL,'2026-03-04 01:37:18','2026-03-04 01:37:18',NULL),
(216,24,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"en\":\"General Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647 \\u062a\\u062a\\u0643\\u0648\\u0646 \\u0645\\u0646 20 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 \\u0627\\u0644\\u062f\\u0631\\u0633 \\u0627\\u0644\\u0648\\u0627\\u062d\\u062f 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0628\\u0645\\u0627 \\u064a\\u0639\\u0627\\u062f\\u0644 4 \\u062f\\u0631\\u0648\\u0633 3 \\u0633\\u0627\\u0639\\u0627\\u062a \\u0648\\u0646\\u0635\\u0641 \\u064a\\u0648\\u0645\\u064a\\u0627\",\"en\":\"**General course consisting of 20 lessons per week. Each lesson is 50 minutes, equivalent to 4 lessons or 3 hours and 30 minutes per day.**\"}',6596.00,NULL,'2026-03-09 03:11:21','2026-03-09 03:11:21',NULL),
(217,24,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Intensive Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0634\\u0628\\u0647 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u062a\\u062a\\u0643\\u0648\\u0646 \\u0645\\u0646 25 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 \\u0627\\u0644\\u062f\\u0631\\u0633 \\u0627\\u0644\\u0648\\u0627\\u062d\\u062f 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0628\\u0645\\u0627 \\u064a\\u0639\\u0627\\u062f\\u0644 5 \\u062f\\u0631\\u0648\\u0633 4 \\u0633\\u0627\\u0639\\u0627\\u062a \\u064a\\u0648\\u0645\\u064a\\u0627\",\"en\":\"Semi-Intensive course consisting of 25 lessons per week. Each lesson is 50 minutes, equivalent to 5 lessons or 4 hours per day.\"}',7421.00,NULL,'2026-03-09 03:11:21','2026-03-09 03:11:21',NULL),
(218,24,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u0644\\u0644\\u063a\\u0627\\u064a\\u0647\",\"en\":\"Super Intensive Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647 \\u062a\\u062a\\u0643\\u0648\\u0646 \\u0645\\u0646 30 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 \\u0627\\u0644\\u062f\\u0631\\u0633 \\u0627\\u0644\\u0648\\u0627\\u062d\\u062f 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0628\\u0645\\u0627 \\u064a\\u0639\\u0627\\u062f\\u0644  6 \\u062f\\u0631\\u0648\\u0633 5 \\u0633\\u0627\\u0639\\u0627\\u062a \\u064a\\u0648\\u0645\\u064a\\u0627\",\"en\":\"Intensive course consisting of 30 lessons per week. Each lesson is 50 minutes, equivalent to 6 lessons or 5 hours per day.\"}',8452.00,NULL,'2026-03-09 03:11:21','2026-03-09 03:11:21',NULL),
(234,18,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"en\":\"General Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 20 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 45 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 15 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"A 20-lesson-per-week course, with each lesson lasting 45 minutes, totaling 15 hours per week\"}',4071.00,NULL,'2026-03-09 13:16:37','2026-03-09 13:16:37',NULL),
(235,18,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647 24 \\u062f\\u0631\\u0633\",\"en\":\"Intensive Course \\u2013 24 lessons per week\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0647 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 24 \\u062f\\u0631\\u0633 \\u0627\\u0633\\u0628\\u0648\\u0639\\u064a\\u0627\",\"en\":\"An intensive course consisting of 24 lessons per week.\"}',4329.00,NULL,'2026-03-09 13:16:37','2026-03-09 13:16:37',NULL),
(236,18,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647 26 \\u062f\\u0631\\u0633\",\"en\":\"Intensive Course \\u2013 26 lessons per week\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 26 \\u062f\\u0631\\u0633 \\u0627\\u0633\\u0628\\u0648\\u0639\\u064a\\u0627\",\"en\":\"An intensive course consisting of26 lessons per week.\"}',4586.00,NULL,'2026-03-09 13:16:37','2026-03-09 13:16:37',NULL),
(237,18,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647 30 \\u062f\\u0631\\u0633\",\"en\":\"Intensive Course \\u2013 30 lessons per week\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 30 \\u062f\\u0631\\u0633 \\u0627\\u0633\\u0628\\u0648\\u0639\\u064a\\u0627\",\"en\":\"An intensive course consisting of30 lessons per week.\"}',4947.00,NULL,'2026-03-09 13:16:37','2026-03-09 13:16:37',NULL),
(238,18,'{\"ar\":\"\\u0644\\u063a\\u0647 \\u0627\\u0646\\u062c\\u0644\\u064a\\u0632\\u064a\\u0647 \\u0627\\u062f\\u0627\\u0631\\u0629 \\u0627\\u0639\\u0645\\u0627\\u0644\",\"en\":\"Business English\"}','{\"ar\":\"\\u0627\\u0644\\u062d\\u062f \\u0627\\u0644\\u0627\\u062f\\u0646\\u064a \\u0644\\u0644\\u0645\\u0633\\u062a\\u0648\\u064a(\\u0641\\u0648\\u0642 \\u0627\\u0644\\u0645\\u062a\\u0648\\u0633\\u0637)--upper\\r\\nintermidate \\u0648\\u0647\\u0648 \\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 15 \\u0633\\u0627\\u0639\\u0647 20 \\u062f\\u0631\\u0633 \\u0627\\u0633\\u0628\\u0648\\u0639\\u064a\\u0627\",\"en\":\"Minimum Level: Upper-Intermediate \\u2013 15 hours per week, 20 lessons per week\"}',4947.00,NULL,'2026-03-09 13:16:37','2026-03-09 13:16:37',NULL),
(245,19,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"en\":\"General Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647 \\u062a\\u062a\\u0643\\u0648\\u0646 \\u0645\\u0646 20 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 \\u0627\\u0644\\u062f\\u0631\\u0633 \\u0627\\u0644\\u0648\\u0627\\u062d\\u062f 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0628\\u0645\\u0627 \\u064a\\u0639\\u0627\\u062f\\u0644 4 \\u062f\\u0631\\u0648\\u0633 3 \\u0633\\u0627\\u0639\\u0627\\u062a \\u0648\\u0646\\u0635\\u0641 \\u064a\\u0648\\u0645\\u064a\\u0627\",\"en\":\"**General course consisting of 20 lessons per week. Each lesson is 50 minutes, equivalent to 4 lessons per day (3 hours and 30 minutes daily).**\"}',2834.00,NULL,'2026-03-09 13:23:27','2026-03-09 13:23:27',NULL),
(246,19,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Intensive Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0634\\u0628\\u0647 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u062a\\u062a\\u0643\\u0648\\u0646 \\u0645\\u0646 25 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 \\u0627\\u0644\\u062f\\u0631\\u0633 \\u0627\\u0644\\u0648\\u0627\\u062d\\u062f 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0628\\u0645\\u0627 \\u064a\\u0639\\u0627\\u062f\\u0644 5 \\u062f\\u0631\\u0648\\u0633 4 \\u0633\\u0627\\u0639\\u0627\\u062a \\u064a\\u0648\\u0645\\u064a\\u0627\",\"en\":\"**Semi-intensive course consisting of 25 lessons per week. Each lesson is 50 minutes, equivalent to 5 lessons per day (4 hours daily).**\"}',3143.00,NULL,'2026-03-09 13:23:27','2026-03-09 13:23:27',NULL),
(247,19,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u0644\\u0644\\u063a\\u0627\\u064a\\u0647\",\"en\":\"Super Intensive Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u062a\\u062a\\u0643\\u0648\\u0646 \\u0645\\u0646 30 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 \\u0627\\u0644\\u062f\\u0631\\u0633 \\u0627\\u0644\\u0648\\u0627\\u062d\\u062f 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0628\\u0645\\u0627 \\u064a\\u0639\\u0627\\u062f\\u0644 6 \\u062f\\u0631\\u0648\\u0633 5 \\u0633\\u0627\\u0639\\u0627\\u062a \\u064a\\u0648\\u0645\\u064a\\u0627\",\"en\":\"**Intensive course consisting of 30 lessons per week. Each lesson is 50 minutes, equivalent to 6 lessons per day (5 hours daily).**\"}',3556.00,NULL,'2026-03-09 13:23:27','2026-03-09 13:23:27',NULL),
(250,20,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"en\":\"General Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647 \\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 20 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"**General course consisting of 20 lessons per week.**\"}',3968.00,NULL,'2026-03-09 13:30:28','2026-03-09 13:30:28',NULL),
(251,20,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Intensive Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u062a\\u062a\\u0643\\u0648\\u0646 \\u0645\\u0646 30 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 \\u0627\\u0644\\u062f\\u0631\\u0633 \\u0627\\u0644\\u0648\\u0627\\u062d\\u062f 45 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0628\\u0645\\u0627 \\u064a\\u0639\\u0627\\u062f\\u0644 6 \\u062f\\u0631\\u0648\\u0633 4 \\u0633\\u0627\\u0639\\u0627\\u062a \\u0648\\u0646\\u0635\\u0641 \\u064a\\u0648\\u0645\\u064a\\u0627\",\"en\":\"**Intensive course consisting of 30 lessons per week. Each lesson is 45 minutes, equivalent to 6 lessons per day (4 hours and 30 minutes daily).**\"}',5153.00,NULL,'2026-03-09 13:30:28','2026-03-09 13:30:28',NULL),
(256,22,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"en\":\"General Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 20 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 16 \\u0633\\u0627\\u0639\\u0647 \\u0648 40 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"**Consists of 20 lessons per week. Each lesson is 50 minutes, for a total of 16 hours and 40 minutes per week.**\"}',6906.00,NULL,'2026-03-09 13:38:22','2026-03-09 13:38:22',NULL),
(257,22,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0634\\u0628\\u0647 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"**Semi-Intensive Course**\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 24 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633\",\"en\":\"**Consists of 24 lessons per week. Each lesson is 50 minutes.**\"}',7833.00,NULL,'2026-03-09 13:38:22','2026-03-09 13:38:22',NULL),
(258,22,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0627\\u0644\\u0644\\u063a\\u0647 \\u0627\\u0644\\u0627\\u0646\\u062c\\u0644\\u064a\\u0632\\u064a\\u0647 \\u0644\\u0644\\u0627\\u0639\\u0645\\u0627\\u0644\",\"en\":\"**Business English Course**\"}','{\"ar\":\"\\u0645\\u062f\\u0629 \\u0627\\u0644\\u062f\\u0648\\u0631\\u0629 \\u0643\\u0627\\u0645\\u0644\\u0647 23 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"**The course duration consists of 23 lessons per week.**\"}',8452.00,NULL,'2026-03-09 13:38:22','2026-03-09 13:38:22',NULL),
(259,22,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Intensive Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 30 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 25 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 30 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 25 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\"}',8452.00,NULL,'2026-03-09 13:38:22','2026-03-09 13:38:22',NULL),
(263,23,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"en\":\"General Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647 \\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 15 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"**General course consisting of 15 hours per week.**\"}',3700.00,NULL,'2026-03-09 13:44:59','2026-03-09 13:44:59',NULL),
(264,23,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0634\\u0628\\u0647 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Semi-Intensive Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0634\\u0628\\u0647 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 20 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"**Semi-Intensive course consisting of 20 lessons per week.**\"}',4648.00,NULL,'2026-03-09 13:44:59','2026-03-09 13:44:59',NULL),
(265,23,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Intensive Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 25 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"**Intensive course consisting of 25 lessons per week.**\"}',5535.00,NULL,'2026-03-09 13:44:59','2026-03-09 13:44:59',NULL),
(269,25,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"en\":\"General Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647 \\u062a\\u062a\\u0643\\u0648\\u0646 \\u0645\\u0646 20 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 \\u0627\\u0644\\u062f\\u0631\\u0633 \\u0627\\u0644\\u0648\\u0627\\u062d\\u062f 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0628\\u0645\\u0627 \\u064a\\u0639\\u0627\\u062f\\u0644 4 \\u062f\\u0631\\u0648\\u0633 3 \\u0633\\u0627\\u0639\\u0627\\u062a \\u0648\\u0646\\u0635\\u0641 \\u064a\\u0648\\u0645\\u064a\\u0627\",\"en\":\"General course consisting of 20 lessons per week. Each lesson is 50 minutes, equivalent to 3 hours and 30 minutes per day.\"}',6596.00,NULL,'2026-03-09 13:48:37','2026-03-09 13:48:37',NULL),
(270,25,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Intensive Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0634\\u0628\\u0647 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u062a\\u062a\\u0643\\u0648\\u0646 \\u0645\\u0646 25 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 \\u0627\\u0644\\u062f\\u0631\\u0633 \\u0627\\u0644\\u0648\\u0627\\u062d\\u062f 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0628\\u0645\\u0627 \\u064a\\u0639\\u0627\\u062f\\u06445 \\u062f\\u0631\\u0648\\u0633  4\\u0633\\u0627\\u0639\\u0627\\u062a \\u064a\\u0648\\u0645\\u064a\\u0627\",\"en\":\"Semi-Intensive course consisting of 25 lessons per week. Each lesson is 50 minutes, equivalent to 5 lessons or 4 hours per day.\"}',7421.00,NULL,'2026-03-09 13:48:37','2026-03-09 13:48:37',NULL),
(271,25,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u0644\\u0644\\u063a\\u0627\\u064a\\u0647\",\"en\":\"Super Intensive Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u062a\\u062a\\u0643\\u0648\\u0646 \\u0645\\u0646 30 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 \\u0627\\u0644\\u062f\\u0631\\u0633 \\u0627\\u0644\\u0648\\u0627\\u062d\\u062f 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0628\\u0645\\u0627 \\u064a\\u0639\\u0627\\u062f\\u06446 \\u062f\\u0631\\u0648\\u0633  5 \\u0633\\u0627\\u0639\\u0627\\u062a \\u064a\\u0648\\u0645\\u064a\\u0627\",\"en\":\"Intensive course consisting of 30 lessons per week. Each lesson is 50 minutes, equivalent to 6 lessons or 5 hours per day.\"}',8452.00,NULL,'2026-03-09 13:48:37','2026-03-09 13:48:37',NULL),
(282,28,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"en\":\"General Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 20 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 45 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 15 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"It consists of 20 lessons per week, each lesson lasting 45 minutes, with a total of 15 hours per week.\"}',5359.00,NULL,'2026-03-09 14:05:10','2026-03-09 14:05:10',NULL),
(283,28,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Intensive Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 24 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 20 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"It consists of24 lessons per week, each lesson lasting50 minutes, with a total of 20 hours per week.\"}',6390.00,NULL,'2026-03-09 14:05:10','2026-03-09 14:05:10',NULL),
(284,28,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u0644\\u0644\\u063a\\u0627\\u064a\\u0647\",\"en\":\"Super Intensive Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 30 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 25 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"It consists of30 lessons per week, each lesson lasting50 minutes, with a total of 25 hours per week.\"}',7215.00,NULL,'2026-03-09 14:05:10','2026-03-09 14:05:10',NULL),
(285,27,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"en\":\"General Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 20 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 20 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"It consists of 20 lessons per week, each lesson lasting 50 minutes, with a total of 20 hours per week.\"}',5236.00,NULL,'2026-03-09 14:05:28','2026-03-09 14:05:28',NULL),
(286,27,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Intensive Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 30 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633\",\"en\":\"It consists of 30 lessons per week, with each lesson lasting 50 minutes.\"}',7854.00,NULL,'2026-03-09 14:05:28','2026-03-09 14:05:28',NULL),
(287,26,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"en\":\"General Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647 \\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 20 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"General course consisting of 20 lessons per week.\"}',7833.00,NULL,'2026-03-09 14:05:45','2026-03-09 14:05:45',NULL),
(288,26,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0634\\u0628\\u0647 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Semi-Intensive Course\"}','{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647 \\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 27\\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"General course consisting of 27 lessons per week.\"}',8967.00,NULL,'2026-03-09 14:05:45','2026-03-09 14:05:45',NULL),
(289,29,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"en\":\"General Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 20 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 45 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 15 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"It consists of 20 lessons per week, each lesson lasting 45 minutes, with a total of 15 hours per week.\"}',5463.00,NULL,'2026-03-09 14:21:45','2026-03-09 14:21:45',NULL),
(290,29,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Intensive Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 24 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 21\\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"It consists of 24 lessons per week, each lesson lasting 50 minutes, with a total of 21 hours per week.\"}',6596.00,NULL,'2026-03-09 14:21:45','2026-03-09 14:21:45',NULL),
(291,29,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647 \\u0644\\u0644\\u063a\\u0627\\u064a\\u0647\",\"en\":\"Super Intensive Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 30 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 25\\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"It consists of 30 lessons per week, each lesson lasting 50 minutes, with a total of 25 hours per week.\"}',7215.00,NULL,'2026-03-09 14:21:45','2026-03-09 14:21:45',NULL),
(300,30,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"en\":\"General Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 20 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 45 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 15 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"It consists of 20 lessons per week, each lesson lasting 45 minutes, with a total of 15 hours per week.\"}',4692.00,NULL,'2026-03-09 14:38:05','2026-03-09 14:38:05',NULL),
(301,30,'{\"ar\":\"\\u0627\\u0644\\u062f\\u0648\\u0631\\u0629 \\u0627\\u0644\\u062a\\u062d\\u0636\\u064a\\u0631\\u064a\\u0647 \\u0644\\u0627\\u062e\\u062a\\u0628\\u0627\\u0631 \\u0627\\u0644\\u0627\\u064a\\u0644\\u064a\\u062a\\u0633\",\"en\":\"**IELTS Preparation Course**\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 30 \\u062f\\u0631\\u0633 \\u0627\\u0633\\u0628\\u0648\\u0639\\u064a\\u0627 22.5 \\u0633\\u0627\\u0639\\u0647 \\u0627\\u0642\\u0644 \\u0645\\u062f\\u0647 \\u0644\\u0644\\u062f\\u0631\\u0627\\u0633\\u0647 4 \\u0627\\u0633\\u0627\\u0628\\u064a\\u0639\",\"en\":\"It consists of 30 lessons per week, totaling 22.5 hours, with a minimum study duration of 4 weeks.\"}',4692.00,NULL,'2026-03-09 14:38:05','2026-03-09 14:38:05',NULL),
(302,30,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Intensive Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 22.5 \\u0633\\u0627\\u0639\\u0647 30 \\u062f\\u0631\\u0633 \\u0627\\u0633\\u0628\\u0648\\u0639\\u064a\\u0627\",\"en\":\"It consists of 30 lessons per week, totaling 22.5 hours.\"}',5496.00,NULL,'2026-03-09 14:38:05','2026-03-09 14:38:05',NULL),
(303,30,'{\"ar\":\"\\u0644\\u063a\\u0629 \\u0627\\u0646\\u062c\\u0644\\u064a\\u0632\\u064a\\u0647 \\u0644\\u0644\\u0627\\u0639\\u0645\\u0627\\u0644\",\"en\":\"Business English\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 30 \\u062f\\u0631\\u0633 \\u0645\\u0642\\u0633\\u0645 \\u0627\\u0644\\u064a 20 \\u062f\\u0631\\u0633 \\u0639\\u0627\\u0645 +10 \\u062f\\u0631\\u0648\\u0633 \\u062e\\u0627\\u0635\\u0647 \\u0644\\u0644\\u0627\\u0639\\u0645\\u0627\\u0644\",\"en\":\"It consists of 30 lessons per week, divided into 20 General English lessons and 10 Business English lessons.\"}',5496.00,NULL,'2026-03-09 14:38:05','2026-03-09 14:38:05',NULL),
(306,31,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"en\":\"General Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 20 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 45 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 15 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"It consists of 20 lessons per week, each lesson lasting 45 minutes, with a total of 15 hours per week.\"}',5094.00,NULL,'2026-03-09 14:54:51','2026-03-09 14:54:51',NULL),
(307,31,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Intensive Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 24 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 50 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 20\\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"It consists of 24lessons per week, each lesson lasting50 minutes, with a total of 20 hours per week.\"}',5898.00,NULL,'2026-03-09 14:54:51','2026-03-09 14:54:51',NULL),
(311,32,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0639\\u0627\\u0645\\u0647\",\"en\":\"General Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 20 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 55 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 18 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"It consists of 20 lessons per week, each lesson lasting 55 minutes, with a total of 18 hours per week.\"}',4759.00,NULL,'2026-03-09 15:06:31','2026-03-09 15:06:31',NULL),
(312,32,'{\"ar\":\"\\u0627\\u0644\\u062f\\u0648\\u0631\\u0629 \\u0627\\u0644\\u062a\\u062d\\u0636\\u064a\\u0631\\u064a\\u0647 \\u0644\\u0644\\u0627\\u064a\\u0644\\u064a\\u062a\\u0633\",\"en\":\"IELTS Preparation Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 20 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 55 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u0639 18 \\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"It consists of 20 lessons per week, each lesson lasting 55 minutes, with a total of 18 hours per week.\"}',4759.00,NULL,'2026-03-09 15:06:31','2026-03-09 15:06:31',NULL),
(313,32,'{\"ar\":\"\\u062f\\u0648\\u0631\\u0629 \\u0645\\u0643\\u062b\\u0641\\u0647\",\"en\":\"Intensive Course\"}','{\"ar\":\"\\u0639\\u0628\\u0627\\u0631\\u0629 \\u0639\\u0646 26 \\u062f\\u0631\\u0633 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639 55 \\u062f\\u0642\\u064a\\u0642\\u0647 \\u0643\\u0644 \\u062f\\u0631\\u0633 \\u0628\\u0645\\u062c\\u0645\\u0648\\u063924\\u0633\\u0627\\u0639\\u0647 \\u0641\\u064a \\u0627\\u0644\\u0627\\u0633\\u0628\\u0648\\u0639\",\"en\":\"It consists of 26 lessons per week, each lesson lasting 55 minutes, with a total of 24 hours per week.\"}',5697.00,NULL,'2026-03-09 15:06:31','2026-03-09 15:06:31',NULL);
/*!40000 ALTER TABLE `institute_courses` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `institute_housing_institute`
--

DROP TABLE IF EXISTS `institute_housing_institute`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `institute_housing_institute` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `institute_housing_id` bigint(20) unsigned NOT NULL,
  `institute_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=111 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institute_housing_institute`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `institute_housing_institute` WRITE;
/*!40000 ALTER TABLE `institute_housing_institute` DISABLE KEYS */;
INSERT INTO `institute_housing_institute` VALUES
(1,1,1),
(5,1,2),
(6,1,3),
(7,1,4),
(8,5,5),
(9,6,8),
(10,5,9),
(11,5,10),
(12,4,11),
(13,5,11),
(14,6,11),
(15,7,11),
(16,8,11),
(17,9,11),
(18,4,12),
(19,5,12),
(20,6,12),
(21,9,12),
(22,10,12),
(23,4,13),
(24,5,13),
(25,6,13),
(26,9,13),
(27,4,14),
(28,5,14),
(29,6,14),
(30,9,14),
(31,10,14),
(32,4,15),
(33,5,15),
(34,6,15),
(35,8,15),
(36,4,16),
(37,12,16),
(38,14,16),
(39,4,17),
(40,7,17),
(41,8,17),
(42,14,17),
(43,5,18),
(44,6,18),
(45,7,18),
(47,12,18),
(48,5,19),
(49,8,19),
(50,9,19),
(53,4,20),
(54,5,20),
(55,6,20),
(56,4,19),
(57,4,18),
(58,5,21),
(59,6,21),
(60,4,22),
(61,5,22),
(62,6,22),
(64,9,22),
(65,4,23),
(66,5,23),
(68,9,23),
(69,4,24),
(70,6,24),
(71,7,24),
(72,11,24),
(73,4,25),
(74,5,25),
(75,6,25),
(76,9,25),
(77,4,26),
(78,5,26),
(79,7,26),
(80,9,26),
(81,4,27),
(82,5,27),
(83,6,27),
(84,7,27),
(85,9,27),
(86,8,18),
(87,6,19),
(88,10,22),
(89,5,28),
(90,6,28),
(91,7,28),
(92,9,28),
(93,4,28),
(94,4,29),
(95,5,29),
(96,6,29),
(97,10,29),
(98,4,30),
(99,5,30),
(100,7,30),
(101,9,30),
(102,4,31),
(103,5,31),
(104,6,31),
(105,7,31),
(106,8,31),
(107,4,32),
(108,6,32),
(109,9,32),
(110,10,32);
/*!40000 ALTER TABLE `institute_housing_institute` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `institute_housings`
--

DROP TABLE IF EXISTS `institute_housings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `institute_housings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `institute_id` bigint(20) unsigned DEFAULT NULL,
  `title` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`title`)),
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description`)),
  `price` decimal(10,2) NOT NULL,
  `duration_weeks` int(11) DEFAULT NULL,
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `institute_housings_institute_id_foreign` (`institute_id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institute_housings`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `institute_housings` WRITE;
/*!40000 ALTER TABLE `institute_housings` DISABLE KEYS */;
INSERT INTO `institute_housings` VALUES
(4,NULL,'{\"en\":\"I don\'t need to book accommodation\",\"ar\":\"لا احتاج حجز سكن\"}','{\"en\":\"I don\'t need to book accommodation\",\"ar\":\"لا احتاج حجز سكن\"}',0.00,0,'[]','2026-02-16 14:46:48','2026-02-16 14:46:48'),
(5,NULL,'{\"en\":\"Staying with a family\",\"ar\":\"اقامه مع عائله\"}','{\"en\":\"Private room + shared bathroom + no meals\",\"ar\":\"غرفة خاصه+حمام مشترك+بدون وجبات\"}',1159.00,1,'[]','2026-02-16 14:49:24','2026-02-16 14:49:24'),
(6,NULL,'{\"en\":\"Staying with a family\",\"ar\":\"اقامه مع عائله\"}','{\"en\":\"Private room + shared bathroom + breakfast and dinner\",\"ar\":\"غرفة خاصه+حمام مشترك+افطار مع عشاء\"}',1449.00,1,'[]','2026-02-16 14:50:56','2026-02-16 14:50:56'),
(7,NULL,'{\"en\":\"Staying with a family\",\"ar\":\"اقامه مع عائله\"}','{\"en\":\"Shared room + shared bathroom + breakfast and dinner\",\"ar\":\"غرفة مشتركه+حمام مشترك+افطار مع عشاء\"}',1264.00,1,'[]','2026-02-16 14:52:14','2026-02-16 14:52:14'),
(8,NULL,'{\"en\":\"Staying with a family\",\"ar\":\"اقامه مع عائله\"}','{\"en\":\"Private room + private bathroom + breakfast and dinner\",\"ar\":\"غرفة خاصه+حمام خاص+افطار مع عشاء\"}',1923.00,1,'[]','2026-02-16 14:53:48','2026-02-16 14:53:48'),
(9,NULL,'{\"en\":\"Student housing\",\"ar\":\"سكن طلاب\"}','{\"en\":\"Private room + en-suite bathroom + no meals\",\"ar\":\"غرفة خاصه+حمام داخل الغرفه+بدون وجبات\"}',2055.00,1,'[]','2026-02-16 14:55:17','2026-02-16 14:55:17'),
(10,NULL,'{\"en\":\"Student housing\",\"ar\":\"سكن طلاب\"}','{\"en\":\"Shared room + shared bathroom + no en-suite bathroom\",\"ar\":\"غرفة مشتركه+حمام مشترك+بدون جبات\"}',817.00,1,'[]','2026-02-16 15:01:06','2026-02-16 15:03:00'),
(11,NULL,'{\"en\":\"Student housing\",\"ar\":\"سكن طلاب\"}','{\"en\":\"Private room + shared bathroom + no meals\",\"ar\":\"غرفة خاصه+حمام مشترك+بدون وجبات\"}',1054.00,1,'[]','2026-02-16 15:02:47','2026-02-16 15:02:47'),
(12,NULL,'{\"en\":\"Student housing\",\"ar\":\"سكن طلاب\"}','{\"en\":\"Private room + private bathroom + no meals\",\"ar\":\"غرفة خاصه+حمام خاص+بدون وجبات\"}',1895.00,1,'[]','2026-02-16 15:05:26','2026-02-16 15:05:26'),
(13,NULL,'{\"en\":\"Student housing\",\"ar\":\"سكن طلاب\"}','{\"en\":\"Private studio room + private bathroom + no meals\",\"ar\":\"غرفة استوديو خاصه+حمام خاص+بدون وجبات\"}',1526.00,1,'[]','2026-02-16 15:08:16','2026-02-16 15:08:16'),
(14,NULL,'{\"en\":\"Staying with a family\",\"ar\":\"اقامه مع عائله\"}','{\"en\":\"Private room + shared bathroom + breakfast only\",\"ar\":\"غرفة خاصه+حمام مشترك+افطار فقط\"}',947.00,1,'[]','2026-02-16 15:10:07','2026-02-16 15:10:07');
/*!40000 ALTER TABLE `institute_housings` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `institute_insurance_institute`
--

DROP TABLE IF EXISTS `institute_insurance_institute`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `institute_insurance_institute` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `institute_insurance_id` bigint(20) unsigned NOT NULL,
  `institute_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institute_insurance_institute`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `institute_insurance_institute` WRITE;
/*!40000 ALTER TABLE `institute_insurance_institute` DISABLE KEYS */;
INSERT INTO `institute_insurance_institute` VALUES
(1,1,1),
(2,1,2),
(3,1,3),
(4,1,4),
(5,3,5),
(6,4,8),
(7,4,9),
(8,4,10),
(9,3,11),
(10,4,11),
(12,3,13),
(13,4,13),
(14,3,14),
(15,4,14),
(16,3,17),
(17,4,17),
(18,3,18),
(19,4,18),
(20,3,19),
(21,4,19),
(22,3,20),
(23,4,20),
(24,3,21),
(25,4,21),
(26,3,22),
(27,4,22),
(28,3,23),
(29,4,23),
(30,3,24),
(31,4,24),
(32,3,25),
(33,4,25),
(34,3,26),
(35,4,26),
(36,3,27),
(37,4,27),
(38,3,28),
(39,4,28),
(40,3,29),
(41,4,29),
(42,3,30),
(43,4,30),
(44,3,31),
(45,4,31),
(46,3,32),
(47,4,32);
/*!40000 ALTER TABLE `institute_insurance_institute` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `institute_insurances`
--

DROP TABLE IF EXISTS `institute_insurances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `institute_insurances` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `institute_id` bigint(20) unsigned DEFAULT NULL,
  `title` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`title`)),
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description`)),
  `price` decimal(10,2) NOT NULL,
  `duration_weeks` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `institute_insurances_institute_id_foreign` (`institute_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institute_insurances`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `institute_insurances` WRITE;
/*!40000 ALTER TABLE `institute_insurances` DISABLE KEYS */;
INSERT INTO `institute_insurances` VALUES
(3,NULL,'{\"en\":\"Without educational insurance\",\"ar\":\"بدون التامين الدراسي\"}','{\"en\":\"I don\'t need student insurance\",\"ar\":\"لا احتاج التامين الدراسي\"}',0.00,NULL,'2026-02-16 15:18:48','2026-02-16 15:18:48'),
(4,NULL,'{\"en\":\"With educational insurance\",\"ar\":\"مع التامين الدراسي\"}','{\"ar\":\"\"}',53.00,NULL,'2026-02-16 15:19:32','2026-02-16 15:19:32');
/*!40000 ALTER TABLE `institute_insurances` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `institute_offer_courses`
--

DROP TABLE IF EXISTS `institute_offer_courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `institute_offer_courses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `institute_offer_id` bigint(20) unsigned NOT NULL,
  `course_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `offer_course_unique` (`institute_offer_id`,`course_id`),
  KEY `fk_offer_course_course` (`course_id`),
  CONSTRAINT `fk_offer_course_course` FOREIGN KEY (`course_id`) REFERENCES `institute_courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_offer_course_offer` FOREIGN KEY (`institute_offer_id`) REFERENCES `institute_offers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institute_offer_courses`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `institute_offer_courses` WRITE;
/*!40000 ALTER TABLE `institute_offer_courses` DISABLE KEYS */;
/*!40000 ALTER TABLE `institute_offer_courses` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `institute_offer_feature`
--

DROP TABLE IF EXISTS `institute_offer_feature`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `institute_offer_feature` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `institute_offer_id` bigint(20) unsigned NOT NULL,
  `feature_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `offer_feature_unique` (`institute_offer_id`,`feature_id`),
  KEY `fk_offer_feature_feature` (`feature_id`),
  CONSTRAINT `fk_offer_feature_feature` FOREIGN KEY (`feature_id`) REFERENCES `features` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_offer_feature_offer` FOREIGN KEY (`institute_offer_id`) REFERENCES `institute_offers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institute_offer_feature`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `institute_offer_feature` WRITE;
/*!40000 ALTER TABLE `institute_offer_feature` DISABLE KEYS */;
/*!40000 ALTER TABLE `institute_offer_feature` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `institute_offers`
--

DROP TABLE IF EXISTS `institute_offers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `institute_offers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `institute_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `new_price` decimal(10,2) NOT NULL,
  `duration_weeks` int(11) DEFAULT NULL,
  `hours_per_week` int(11) DEFAULT NULL,
  `course_type` varchar(100) DEFAULT NULL,
  `housing_type` varchar(100) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_offer_institute` (`institute_id`),
  CONSTRAINT `fk_offer_institute` FOREIGN KEY (`institute_id`) REFERENCES `institutes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institute_offers`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `institute_offers` WRITE;
/*!40000 ALTER TABLE `institute_offers` DISABLE KEYS */;
/*!40000 ALTER TABLE `institute_offers` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `institute_pickup_institute`
--

DROP TABLE IF EXISTS `institute_pickup_institute`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `institute_pickup_institute` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `institute_airport_pickup_id` bigint(20) unsigned NOT NULL,
  `institute_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `institute_id` (`institute_id`)
) ENGINE=InnoDB AUTO_INCREMENT=100 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institute_pickup_institute`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `institute_pickup_institute` WRITE;
/*!40000 ALTER TABLE `institute_pickup_institute` DISABLE KEYS */;
INSERT INTO `institute_pickup_institute` VALUES
(3,2,7),
(4,1,1),
(5,1,2),
(6,1,3),
(7,1,4),
(8,3,9),
(9,3,10),
(10,2,11),
(11,3,11),
(12,4,11),
(13,5,11),
(14,2,12),
(15,3,12),
(16,4,12),
(17,5,12),
(18,2,13),
(19,6,13),
(20,2,14),
(21,3,14),
(22,4,14),
(23,7,14),
(24,2,15),
(25,3,15),
(26,5,15),
(27,8,15),
(28,2,16),
(29,3,16),
(30,2,17),
(31,9,17),
(32,3,18),
(33,4,18),
(34,5,18),
(35,8,18),
(37,2,19),
(38,3,19),
(39,4,19),
(40,5,19),
(42,11,19),
(43,2,20),
(44,3,20),
(45,4,20),
(47,8,20),
(50,2,18),
(51,2,21),
(52,3,21),
(53,4,21),
(54,5,21),
(55,8,21),
(56,10,21),
(57,2,22),
(58,3,22),
(59,4,22),
(60,5,22),
(62,2,23),
(63,3,23),
(66,8,23),
(68,2,24),
(69,3,24),
(70,4,24),
(71,5,24),
(72,8,24),
(73,10,24),
(74,2,25),
(75,3,25),
(76,4,25),
(77,5,25),
(78,8,25),
(80,2,26),
(81,3,26),
(82,9,26),
(83,2,27),
(84,3,27),
(85,4,27),
(86,5,27),
(87,8,27),
(88,9,27),
(89,5,20),
(90,9,28),
(91,2,28),
(92,2,29),
(93,9,29),
(94,2,30),
(95,13,30),
(96,2,31),
(97,13,31),
(98,2,32),
(99,13,32);
/*!40000 ALTER TABLE `institute_pickup_institute` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `institutes`
--

DROP TABLE IF EXISTS `institutes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `institutes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`name`)),
  `country_id` bigint(20) DEFAULT NULL,
  `city_id` bigint(20) DEFAULT NULL,
  `about` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`about`)),
  `about_country` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`about_country`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `category_id` bigint(20) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `study_duration` text DEFAULT NULL,
  `price` double DEFAULT NULL,
  `offer_price` double DEFAULT NULL,
  `offer_desc` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `institutes`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `institutes` WRITE;
/*!40000 ALTER TABLE `institutes` DISABLE KEYS */;
INSERT INTO `institutes` VALUES
(11,'{\"ar\":\"اي سي برايتون\",\"en\":\"A.C. Brighton\"}',1,42,'{\"ar\":\"EC Brighton هو معهد متخصص في تعليم اللغة الإنجليزية، موجود في مدينة برايتون الساحلية في إنجلترا.\\r\\n\\r\\n📍 الموقع\\r\\n\\r\\nيقع في قلب مدينة برايتون بالقرب من البحر.\\r\\n\\r\\nالمنطقة حيوية وقريبة من المطاعم والكافيهات والمواصلات.\\r\\n\\r\\n📚 الكورسات المتاحة\\r\\n\\r\\nإنجليزي عام (General English)\\r\\n\\r\\nإنجليزي مكثف\\r\\n\\r\\nالتحضير لاختبار IELTS\\r\\n\\r\\nإنجليزي للأعمال\\r\\n\\r\\nكورسات صيفية للطلبة الصغار\\r\\n\\r\\nسنة دراسية كاملة لتطوير اللغة\\r\\n\\r\\n🎓 المميزات\\r\\n\\r\\nفصول حديثة ومجهزة.\\r\\n\\r\\nطلاب من جنسيات مختلفة (بيئة دولية).\\r\\n\\r\\nأنشطة ترفيهية ورحلات داخل بريطانيا.\\r\\n\\r\\nسكن طلابي أو إقامة مع عائلة بريطانية.\\r\\n\\r\\n🏫 مستوى التعليم\\r\\n\\r\\nالمعهد بيقبل من مستوى مبتدئ لحد متقدم، وبيعمل اختبار تحديد مستوى قبل بداية الدراسة.\\r\\n\\r\\n🌊 ليه برايتون؟\\r\\n\\r\\nمدينة آمنة وشبابية.\\r\\n\\r\\nقريبة من لندن (حوالي ساعة بالقطار).\\r\\n\\r\\nمشهورة بالشاطئ والأجواء المريحة.\\r\\n\\r\\nلو ناوي تدرس لغة في بريطانيا، المعهد ده من الاختيارات القوية خصوصًا للناس اللي بتحب مدينة هادية على البحر وفي نفس الوقت قريبة من لندن.\",\"en\":\"EC Brighton is an institute specialized in teaching the English language, located in the coastal city of Brighton in England.\\r\\n\\r\\nLocation\\r\\n\\r\\nIt is situated in the heart of Brighton, close to the sea.\\r\\nThe area is lively and near restaurants, cafés, and public transportation.\\r\\n\\r\\nAvailable Courses\\r\\n\\r\\nGeneral English\\r\\n\\r\\nIntensive English\\r\\n\\r\\nIELTS preparation\\r\\n\\r\\nBusiness English\\r\\n\\r\\nSummer courses for young learners\\r\\n\\r\\nFull academic year program to develop language skills\\r\\n\\r\\nFeatures\\r\\n\\r\\nModern, well-equipped classrooms.\\r\\n\\r\\nStudents from different nationalities (international environment).\\r\\n\\r\\nSocial activities and trips داخل the UK.\\r\\n\\r\\nStudent accommodation or homestay with a British family.\\r\\n\\r\\nLevel of Study\\r\\n\\r\\nThe institute accepts students from beginner to advanced levels and provides a placement test before starting the course.\\r\\n\\r\\nWhy Brighton?\\r\\n\\r\\nBrighton is a safe and youthful city.\\r\\nIt is close to London (about one hour by train).\\r\\nIt is famous for its beach and relaxed atmosphere.\\r\\n\\r\\nIf you are planning to study English in the UK, this institute is a strong option, especially for those who prefer a calm seaside city that is still close to London.\"}','{\"ar\":\"بريطانيا تُعرف رسميًا باسم المملكة المتحدة لبريطانيا العظمى وأيرلندا الشمالية. تقع في شمال غرب قارة أوروبا، وتتكون من أربع دول هي: إنجلترا، اسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، وهي من أقوى الدول اقتصاديًا وسياسيًا في العالم، وتتميز بتاريخ عريق وثقافة مؤثرة عالميًا.\",\"en\":\"Britain is officially called the United Kingdom of Great Britain and Northern Ireland. It is located in northwestern Europe and consists of four countries: England, Scotland, Wales, and Northern Ireland. Its capital city is London. The UK is one of the world’s leading economic and political powers, with a rich history and strong global cultural influence.\"}','2026-02-18 23:40:51','2026-03-04 01:17:23',13,'2026-02-19','1',1111,NULL,'{\"en\":null}'),
(12,'{\"ar\":\"اي تي سي بورنموث\",\"en\":\"ATC Bournemouth\"}',1,43,'{\"ar\":\"الموقع\\r\\n\\r\\nالمعهد يقع في مدينة بورنموث في جنوب إنجلترا، وهي مدينة ساحلية جميلة وقريبة من البحر. المنطقة حيوية وقريبة من المطاعم والكافيهات ووسائل المواصلات، مما يوفر بيئة مناسبة للدراسة والمعيشة.\\r\\n\\r\\nالهدف من المعهد\\r\\n\\r\\nالمعهد يهدف إلى تعليم اللغة الإنجليزية للطلاب الدوليين وتطوير مهاراتهم في اللغة، بما يشمل الاستماع، التحدث، القراءة، والكتابة.\\r\\n\\r\\nالدورات المتاحة\\r\\n\\r\\nالإنجليزية العامة (General English)\\r\\n\\r\\nالإنجليزية المكثفة (Intensive English)\\r\\n\\r\\nالتحضير لاختبارات IELTS\\r\\n\\r\\nالإنجليزية للأعمال (Business English)\\r\\n\\r\\nكورسات صيفية للطلاب الصغار\\r\\n\\r\\nبرامج كاملة للسنة الدراسية لتطوير اللغة\\r\\n\\r\\nالبيئة الدراسية\\r\\n\\r\\nالفصول مجهزة بأحدث الأدوات التعليمية، ويوفر المعهد بيئة تفاعلية تشجع على التعلم. موقعه القريب من الشاطئ والمرافق الحيوية في المدينة يجعل تجربة الدراسة مريحة وممتعة.\\r\\n\\r\\nالاعتمادات\\r\\n\\r\\nالمعهد معروف بجودة التدريس، ومعتمد من مؤسسات تعليم اللغة الإنجليزية في بريطانيا مثل:\\r\\n\\r\\nالمجلس الثقافي البريطاني (British Council)\\r\\n\\r\\nعضو في English UK\\r\\n\\r\\nالطلاب\\r\\n\\r\\nالطلاب من جنسيات مختلفة، ما يوفر بيئة دولية حقيقية وفرصة للتعرف على ثقافات متعددة أثناء الدراسة.\\r\\n\\r\\nالمناهج\\r\\n\\r\\nتركز المناهج على تطوير المهارات الأربع الأساسية في اللغة الإنجليزية: الاستماع، التحدث، القراءة، والكتابة بأسلوب تفاعلي وعلمي.\\r\\n\\r\\nالمستويات\\r\\n\\r\\nالمعهد يقبل الطلاب من جميع المستويات، من المبتدئين حتى المتقدمين، ويقوم بعمل اختبار تحديد مستوى قبل بداية الدراسة.\",\"en\":\"Location\\r\\n\\r\\nThe institute is located in Bournemouth in southern England, a beautiful coastal city near the sea. The area is lively and close to restaurants, cafés, and transportation, providing a suitable environment for studying and living.\\r\\n\\r\\nInstitute Goal\\r\\n\\r\\nThe institute aims to teach English to international students and improve their language skills, including listening, speaking, reading, and writing.\\r\\n\\r\\nAvailable Courses\\r\\n\\r\\nGeneral English\\r\\n\\r\\nIntensive English\\r\\n\\r\\nIELTS Preparation\\r\\n\\r\\nBusiness English\\r\\n\\r\\nSummer courses for young learners\\r\\n\\r\\nFull academic year programs to develop language skills\\r\\n\\r\\nLearning Environment\\r\\n\\r\\nThe classrooms are equipped with modern learning tools, and the institute provides an interactive environment that encourages learning. Its location near the beach and city facilities makes the study experience comfortable and enjoyable.\\r\\n\\r\\nAccreditations\\r\\n\\r\\nThe institute is known for quality teaching and is accredited by recognised English education organisations in the UK, including:\\r\\n\\r\\nBritish Council\\r\\n\\r\\nMember of English UK\\r\\n\\r\\nStudents\\r\\n\\r\\nStudents come from various nationalities, providing a truly international environment and the opportunity to learn about different cultures while studying.\\r\\n\\r\\nCurriculum\\r\\n\\r\\nThe curriculum focuses on developing the four essential English language skills: listening, speaking, reading, and writing, in an interactive and academic manner.\\r\\n\\r\\nLevels\\r\\n\\r\\nThe institute accepts students of all levels, from beginners to advanced, and conducts a placement test before starting the course.\"}','{\"ar\":\"بريطانيا تُعرف رسميًا باسم المملكة المتحدة لبريطانيا العظمى وأيرلندا الشمالية. تقع في شمال غرب قارة أوروبا، وتتكون من أربع دول هي: إنجلترا، اسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، وهي من أقوى الدول اقتصاديًا وسياسيًا في العالم، وتتميز بتاريخ عريق وثقافة مؤثرة عالميًا.\",\"en\":\"Britain is officially called the United Kingdom of Great Britain and Northern Ireland. It is located in northwestern Europe and consists of four countries: England, Scotland, Wales, and Northern Ireland. Its capital city is London. The UK is one of the world’s leading economic and political powers, with a rich history and strong global cultural influence.\"}','2026-02-19 01:04:48','2026-03-04 01:21:24',13,'2026-02-01','1',11,NULL,'{\"en\":null}'),
(13,'{\"ar\":\"كابلان ادنبرة\",\"en\":\"Kaplan Edinburgh\"}',1,44,'{\"ar\":\"يقع المعهد في قلب مدينة إدنبرة، بالقرب من شارع برينسيس ستريت ومناطق الجذب السياحي والمواصلات، مما يسهّل على الطلاب الوصول إلى الفصول وأماكن المدينة بسهولة.\\r\\n\\r\\nالهدف من المعهد\\r\\n\\r\\nيهدف المعهد إلى تعليم اللغة الإنجليزية وتطوير مهارات الطلاب في القراءة والكتابة والاستماع والمحادثة، في بيئة تفاعلية ومناسبة للطلاب من مختلف الدول.\\r\\n\\r\\nالدورات المتاحة\\r\\n\\r\\nمن الدورات التي يقدمها المعهد:\\r\\n\\r\\nاللغة الإنجليزية العامة\\r\\n\\r\\nاللغة الإنجليزية المكثّفة\\r\\n\\r\\nالتحضير لاختبارات مثل IELTS\\r\\n\\r\\nدورات نصف مكثّفة\\r\\n\\r\\nبرامج عام أكاديمي في الخارج\\r\\nوالدورات يمكن أن تكون قصيرة أو تمتد لفترات أطول حسب رغبة الطالب.\\r\\n\\r\\nالمستويات والقبول\\r\\n\\r\\nالمعهد يقبل الطلاب من مستويات مختلفة من المبتدئ إلى المتقدم. الحد الأدنى للعمر غالبًا هو 16 سنة.\\r\\n\\r\\nالبيئة الدراسية\\r\\n\\r\\nالفصول مزوّدة بأدوات تعليم حديثة، ويوجد مركز للدراسة، صالة للطلاب، واي فاي، ومساحات للاسترخاء. كما يتم تنظيم أنشطة اجتماعية ورحلات في عطلات نهاية الأسبوع لتعزيز التجربة الطلابية.\\r\\n\\r\\nاعتمادات\\r\\n\\r\\nالمعهد معتمد من جهات تعليم اللغة الإنجليزية في بريطانيا مثل المجلس الثقافي البريطاني وعضو في English UK، ما يدل على جودة التعليم وإدارة المدرسة.\",\"en\":\"Location\\r\\n\\r\\nThe school is located in the heart of Edinburgh, near Princes Street and many city attractions and transportation options, making it easy for students to access classrooms and explore the city.\\r\\n\\r\\nInstitute Goal\\r\\n\\r\\nThe institute aims to teach English and develop students’ language skills in reading, writing, listening, and speaking in an interactive, student-friendly environment.\\r\\n\\r\\nAvailable Courses\\r\\n\\r\\nThe school offers a range of courses such as:\\r\\n\\r\\nGeneral English\\r\\n\\r\\nIntensive English\\r\\n\\r\\nIELTS Preparation\\r\\n\\r\\nSemi-Intensive programs\\r\\n\\r\\nFull academic year abroad programs\\r\\nCourses can vary in length from short-term to long-term based on student needs.\\r\\n\\r\\nLevels and Entry\\r\\n\\r\\nThe institute accepts students from elementary to advanced levels. The minimum age for most programs is 16 years old.\\r\\n\\r\\nLearning Environment\\r\\n\\r\\nClassrooms are equipped with modern teaching tools. Facilities include study centres, student lounges, Wi‑Fi access, and leisure areas. The school also runs social activities and weekend trips to enhance the student experience.\\r\\n\\r\\nAccreditations\\r\\n\\r\\nThe school is accredited by recognised English language education bodies in the UK, such as the British Council and is a member of English UK, ensuring quality and standards.\"}','{\"ar\":\"بريطانيا تُعرف رسميًا باسم المملكة المتحدة لبريطانيا العظمى وأيرلندا الشمالية. تقع في شمال غرب قارة أوروبا، وتتكون من أربع دول هي: إنجلترا، اسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، وهي من أقوى الدول اقتصاديًا وسياسيًا في العالم، وتتميز بتاريخ عريق وثقافة مؤثرة عالميًا.\",\"en\":\"Britain is officially called the United Kingdom of Great Britain and Northern Ireland. It is located in northwestern Europe and consists of four countries: England, Scotland, Wales, and Northern Ireland. Its capital city is London. The UK is one of the world’s leading economic and political powers, with a rich history and strong global cultural influence\"}','2026-02-19 01:19:26','2026-03-04 01:24:23',13,'2026-02-02','1',11,NULL,'{\"en\":null}'),
(14,'{\"ar\":\"كيلتك اكاديمي كارديف\",\"en\":\"Keltic Academy Cardiff\"}',1,45,'{\"ar\":\"الموقع:\\r\\nتقع الأكاديمية في وسط مدينة كارديف، بالقرب من محطات المواصلات والمرافق الحيوية والمعالم مثل قلعة كارديف وحديقة بيوت بارك.\\r\\n\\r\\nالهدف:\\r\\nتقدم دورات لغة إنجليزية عالية الجودة تساعد الطلاب على تحسين مهاراتهم في الاستماع، التحدث، القراءة، والكتابة وتطوير مستواهم في اللغة.\\r\\n\\r\\nالدورات المتاحة:\\r\\n\\r\\nالإنجليزية العامة\\r\\n\\r\\nالإنجليزية للأعمال\\r\\n\\r\\nالتحضير لاختبارات مثل IELTS و Cambridge\\r\\n\\r\\nبرامج خاصة للصيف ولطلاب مختلف الأعمار\\r\\nويمكن الجمع بين برامج مختلفة حسب احتياجات الطالب.\\r\\n\\r\\nالمستويات والمعلومات العامة:\\r\\n\\r\\nيقبل المعهد الطلاب من كل المستويات من المبتدئ حتى المتقدم.\\r\\n\\r\\nالفصول صغيرة (حتى 10 طلاب تقريبًا)، ما يساعد على التعليم الفردي الفعّال.\\r\\n\\r\\nيوجد دعم للطلاب طوال فترة الدراسة.\\r\\n\\r\\nالاعتمادات:\\r\\nالأكاديمية معتمدة من المجلس الثقافي البريطاني (British Council)، وعضو في English UK، مما يعني أنها تلتزم بمعايير جودة عالية في تعليم اللغة الإنجليزية.\\r\\n\\r\\nالبيئة الدراسية:\\r\\nالأكاديمية تقع في مبانٍ قريبة من مركز المدينة، وتوفر مرافق مثل غرف الدراسة الحديثة، وصالات للطلاب، وتدعم الطلاب بأنشطة اجتماعية ورحلات لتعزيز التجربة التعليمية.\\r\\n\\r\\nالطلاب:\\r\\nطلاب من مختلف دول العالم يدرسون في الأكاديمية، ما يوفر بيئة دولية يلتقي فيها الطلاب بثقافات مختلفة أثناء التعلم.\",\"en\":\"Location:\\r\\nThe academy is situated in the heart of Cardiff, close to transport links, city facilities, Cardiff Castle, and Bute Park.\\r\\n\\r\\nInstitute Goal:\\r\\nIt offers high-quality English courses that help students improve their listening, speaking, reading, and writing skills and develop their overall language proficiency.\\r\\n\\r\\nAvailable Courses:\\r\\n\\r\\nGeneral English\\r\\n\\r\\nBusiness English\\r\\n\\r\\nPreparation for exams like IELTS and Cambridge English\\r\\n\\r\\nSummer programs and specialised courses for students of different ages\\r\\nCourses can be combined to match student goals and needs.\\r\\n\\r\\nLevels and General Info:\\r\\n\\r\\nThe academy accepts students of all levels, from beginner to advanced.\\r\\n\\r\\nClass sizes are small (around up to 10 students), which helps personalised learning.\\r\\n\\r\\nStudents receive support throughout their studies.\\r\\n\\r\\nAccreditations:\\r\\nThe academy is accredited by the British Council and is a member of English UK, meaning it meets recognised quality standards for English language education.\\r\\n\\r\\nLearning Environment:\\r\\nThe school is in central Cardiff with modern classrooms, student lounges, and social activities and trips to enhance the learning experience.\\r\\n\\r\\nStudents:\\r\\nStudents from all over the world study at the academy, offering a diverse international environment for learning.\"}','{\"ar\":\"بريطانيا تُعرف رسميًا باسم المملكة المتحدة لبريطانيا العظمى وأيرلندا الشمالية. تقع في شمال غرب قارة أوروبا، وتتكون من أربع دول هي: إنجلترا، اسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، وهي من أقوى الدول اقتصاديًا وسياسيًا في العالم، وتتميز بتاريخ عريق وثقافة مؤثرة عالميًا.\",\"en\":\"Britain is officially called the United Kingdom of Great Britain and Northern Ireland. It is located in northwestern Europe and consists of four countries: England, Scotland, Wales, and Northern Ireland. Its capital city is London. The UK is one of the world’s leading economic and political powers, with a rich history and strong global cultural influence.\"}','2026-02-19 01:44:47','2026-03-04 01:28:27',13,'2026-02-04','1',11,NULL,'{\"en\":null}'),
(15,'{\"ar\":\"اي ال سي كامبردج\",\"en\":\"ILC Cambridge\"}',1,46,'{\"ar\":\"الموقع:\\r\\nيقع المعهد في مدينة كامبريدج في المملكة المتحدة، وهي مدينة تاريخية مشهورة بجامعتها العريقة وقريبة من لندن.\\r\\n\\r\\nالهدف من المعهد:\\r\\nيهدف المعهد إلى تعليم اللغة الإنجليزية وتطوير مهارات الطلاب في الاستماع، التحدث، القراءة، والكتابة في بيئة تعليمية مريحة وتفاعلية.\\r\\n\\r\\nالدورات المتاحة:\\r\\n\\r\\nدورة اللغة الإنجليزية العامة\\r\\n\\r\\nدورة مكثفة للغة الإنجليزية\\r\\n\\r\\nدورة التحضير لاختبارات IELTS\\r\\n\\r\\nدورة التحضير لاختبارات Cambridge English\\r\\n\\r\\nدروس فردية (One-to-One)\\r\\n\\r\\nدورات أونلاين عن بُعد\\r\\n\\r\\nالمستويات:\\r\\nالمعهد يقبل الطلاب من جميع المستويات من المبتدئ حتى المتقدم.\\r\\n\\r\\nالاعتمادات:\\r\\nالمعهد معتمد من المجلس الثقافي البريطاني (British Council)، مما يعني أنه يتبع معايير جودة في التعليم والتدريس.\\r\\n\\r\\nالبيئة الدراسية:\\r\\nالفصول الدراسية صغيرة نسبيًا ومدرّسون معظمهم من الناطقين باللغة الإنجليزية، ويوجد دعم طلابي شامل.\\r\\n\\r\\nالسكن:\\r\\nيوفر المعهد خيارات سكن مثل:\\r\\n\\r\\nالسكن مع عائلة مضيفة (Homestay)\\r\\n\\r\\nالسكن الطلابي\\r\\n\\r\\nالطلاب والبيئة الدولية:\\r\\nالمعهد يستقبل طلابًا من دول مختلفة، مما يوفر بيئة دولية ومتنوعة أثناء الدراسة.\",\"en\":\"Location:\\r\\nThe institute is located in Cambridge, United Kingdom — a historic university city known for its prestigious colleges and cultural heritage, and not far from London.\\r\\n\\r\\nInstitute Goal:\\r\\nThe institute aims to teach English and improve students’ skills in listening, speaking, reading, and writing in a supportive and interactive learning environment.\\r\\n\\r\\nAvailable Courses:\\r\\n\\r\\nGeneral English Course\\r\\n\\r\\nIntensive English Course\\r\\n\\r\\nIELTS Preparation Course\\r\\n\\r\\nCambridge English Exam Preparation\\r\\n\\r\\nOne-to-One lessons\\r\\n\\r\\nOnline courses\\r\\n\\r\\nLevels:\\r\\nThe school accepts students of all levels, from beginner to advanced.\\r\\n\\r\\nAccreditations:\\r\\nThe institute is accredited by the British Council, which ensures recognized quality standards in English language teaching.\\r\\n\\r\\nLearning Environment:\\r\\nClasses are relatively small and teachers are primarily native English speakers, with full student support available.\\r\\n\\r\\nAccommodation:\\r\\nThe school offers accommodation options such as:\\r\\n\\r\\nHomestay with a host family\\r\\n\\r\\nStudent residence\\r\\n\\r\\nStudents and International Environment:\\r\\nILC Cambridge welcomes students from many countries, providing a diverse international environment for learning.\"}','{\"ar\":\"بريطانيا تُعرف رسميًا باسم المملكة المتحدة لبريطانيا العظمى وأيرلندا الشمالية. تقع في شمال غرب قارة أوروبا، وتتكون من أربع دول هي: إنجلترا، اسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، وهي من أقوى الدول اقتصاديًا وسياسيًا في العالم، وتتميز بتاريخ عريق وثقافة مؤثرة عالميًا.\",\"en\":\"Britain is officially called the United Kingdom of Great Britain and Northern Ireland. It is located in northwestern Europe and consists of four countries: England, Scotland, Wales, and Northern Ireland. Its capital city is London. The UK is one of the world’s leading economic and political powers, with a rich history and strong global cultural influence.\"}','2026-02-21 12:51:52','2026-03-04 01:32:13',13,'2026-02-13','1',11,NULL,'{\"en\":null}'),
(16,'{\"ar\":\"اكسفورد انترناشونال اكسفورد\",\"en\":\"Oxford International Oxford\"}',1,47,'{\"ar\":\"الموقع\\r\\n\\r\\nالمعهد موجود في أكسفورد في وسط المدينة في بريطانيا، وهي مدينة معروفة بتاريخها العريق وجامعتها العالمية.\\r\\n\\r\\nالهدف من المعهد\\r\\n\\r\\nالهدف هو تعليم اللغة الإنجليزية بجودة عالية للطلاب الدوليين، مع التركيز على تحسين مهارات التحدث، الاستماع، القراءة، والكتابة.\\r\\n\\r\\nالدورات المتاحة\\r\\n\\r\\nالمعهد يقدم مجموعة من الدورات في اللغة الإنجليزية مثل:\\r\\n\\r\\nالإنجليزية العامة\\r\\n\\r\\nالتحضير لاختبارات مثل IELTS\\r\\n\\r\\nالإنجليزية للأعمال\\r\\n\\r\\nدورات صيفية وبرامج أخرى حسب احتياج الطالب\\r\\n\\r\\nالبيئة الدراسية\\r\\n\\r\\nالمدرسة توفر فصولًا حديثة، مجموعة اجتماعية من النشاطات الأسبوعية، ومعلمين مؤهلين لمساعدة الطلاب في التطور بسرعة داخل الصف وخارجه.\\r\\n\\r\\nالاعتمادات\\r\\n\\r\\nالمدارس ضمن شبكة Oxford International معروفة بتقديم تعليم بجودة عالية ومعايير تعليم معترف بها في بريطانيا وغيرها من الدول.\\r\\n\\r\\nالطلاب\\r\\n\\r\\nالمدرسة تستقبل طلابًا من دول مختلفة حول العالم، ما يوفر بيئة تعليمية دولية متنوعة.\",\"en\":\"Location\\r\\n\\r\\nThe school is situated in the heart of Oxford, a historic and globally known university city in the UK.\\r\\n\\r\\nInstitute Goal\\r\\n\\r\\nThe institute aims to deliver high-quality English language education to international students, helping them improve skills in speaking, listening, reading, and writing.\\r\\n\\r\\nAvailable Courses\\r\\n\\r\\nOxford International offers a range of English language courses, such as:\\r\\n\\r\\nGeneral English\\r\\n\\r\\nIELTS preparation\\r\\n\\r\\nBusiness English\\r\\n\\r\\nSummer and other specialised programmes depending on student needs\\r\\n\\r\\nLearning Environment\\r\\n\\r\\nThe school provides modern classrooms, a weekly social activities programme, and qualified teachers to support students in and out of the classroom.\\r\\n\\r\\nAccreditations\\r\\n\\r\\nSchools in the Oxford International network are recognised for high educational standards across the UK and other countries.\\r\\n\\r\\nStudents\\r\\n\\r\\nThe school welcomes students from many countries, creating a diverse international learning environment.\"}','{\"ar\":\"بريطانيا تُعرف رسميًا باسم المملكة المتحدة لبريطانيا العظمى وأيرلندا الشمالية. تقع في شمال غرب قارة أوروبا، وتتكون من أربع دول هي: إنجلترا، اسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، وهي من أقوى الدول اقتصاديًا وسياسيًا في العالم، وتتميز بتاريخ عريق وثقافة مؤثرة عالميًا.\",\"en\":\"Britain is officially called the United Kingdom of Great Britain and Northern Ireland. It is located in northwestern Europe and consists of four countries: England, Scotland, Wales, and Northern Ireland. Its capital city is London. The UK is one of the world’s leading economic and political powers, with a rich history and strong global cultural influence.\"}','2026-02-21 13:12:37','2026-03-04 01:34:57',13,'2026-02-17','1',11,NULL,'{\"en\":null}'),
(17,'{\"ar\":\"بايزووتر ليفربول\",\"en\":\"Bayswater Liverpool\"}',1,48,'{\"ar\":\"الموقع:\\r\\nيقع المعهد في مدينة ليفربول في المملكة المتحدة، وهي مدينة تاريخية مشهورة بثقافتها الغنية وبموسيقى البيتلز ومناظرها البحرية.\\r\\n\\r\\nالهدف من المعهد:\\r\\nيهدف المعهد إلى تعليم اللغة الإنجليزية وتطوير مهارات الطلاب في الاستماع، التحدث، القراءة، والكتابة في بيئة تعليمية تفاعلية.\\r\\n\\r\\nالدورات المتاحة:\\r\\nالمعهد يقدم دورات مثل:\\r\\n\\r\\nدورة اللغة الإنجليزية العامة\\r\\n\\r\\nدورات مكثفة\\r\\n\\r\\nدورات التحضير لاختبارات مثل IELTS\\r\\n\\r\\nدورات خاصة للأعمال\\r\\n\\r\\nبرامج صيفية ودورات قصيرة\\r\\n\\r\\nالمستويات:\\r\\nالمعهد يقبل الطلاب في مختلف المستويات من المبتدئ حتى المتقدم.\\r\\n\\r\\nالاعتمادات:\\r\\nالمعهد غالبًا معتمد من جهات رسمية في تعليم اللغة الإنجليزية في بريطانيا مثل المجلس الثقافي البريطاني أو منظمات مشابهة، ما يدل على جودة التعليم والتدريس.\\r\\n\\r\\nالبيئة الدراسية:\\r\\nالفصول الدراسية مجهزة جيدًا والمدرسون لديهم خبرة في تعليم اللغة، ويوجد دعم للطلاب خلال فترة الدراسة.\\r\\n\\r\\nالسكن:\\r\\nيوفر المعهد خيارات سكن مثل:\\r\\n\\r\\nالإقامة مع عائلة مضيفة\\r\\n\\r\\nالسكن الطلابي\\r\\n\\r\\nالطلاب والبيئة الدولية:\\r\\nالطلاب من دول مختلفة يدرسون في المعهد ما يوفر بيئة دولية متنوعة وتبادل ثقافي أثناء التعلم.\",\"en\":\"Location:\\r\\nThe institute is located in Liverpool, United Kingdom, a historic city renowned for its rich culture, the Beatles music legacy, and waterfront areas.\\r\\n\\r\\nInstitute Goal:\\r\\nThe school aims to teach English language skills and help students improve in listening, speaking, reading, and writing in an interactive learning environment.\\r\\n\\r\\nAvailable Courses:\\r\\nThe institute offers courses such as:\\r\\n\\r\\nGeneral English Course\\r\\n\\r\\nIntensive English Programs\\r\\n\\r\\nIELTS Preparation\\r\\n\\r\\nBusiness English\\r\\n\\r\\nSummer and short‑term programs\\r\\n\\r\\nLevels:\\r\\nThe institute accepts students at all levels, from beginner to advanced.\\r\\n\\r\\nAccreditations:\\r\\nThe school is typically accredited by recognised English teaching organisations in the UK, such as the British Council or similar associations, indicating quality education and standards.\\r\\n\\r\\nLearning Environment:\\r\\nClassrooms are well equipped, and teachers are experienced in English language instruction. Student support is provided throughout the course.\\r\\n\\r\\nAccommodation:\\r\\nThe institute offers accommodation options such as:\\r\\n\\r\\nHomestay with local families\\r\\n\\r\\nStudent residence\\r\\n\\r\\nStudents and International Environment:\\r\\nStudents from various countries study at Bayswater Liverpool, creating a diverse and international learning atmosphere.\"}','{\"ar\":\"بريطانيا تُعرف رسميًا باسم المملكة المتحدة لبريطانيا العظمى وأيرلندا الشمالية. تقع في شمال غرب قارة أوروبا، وتتكون من أربع دول هي: إنجلترا، اسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، وهي من أقوى الدول اقتصاديًا وسياسيًا في العالم، وتتميز بتاريخ عريق وثقافة مؤثرة عالميًا.\",\"en\":\"Britain is officially called the United Kingdom of Great Britain and Northern Ireland. It is located in northwestern Europe and consists of four countries: England, Scotland, Wales, and Northern Ireland. Its capital city is London. The UK is one of the world’s leading economic and political powers, with a rich history and strong global cultural influence.\"}','2026-02-21 14:01:36','2026-03-04 01:37:18',13,'2026-02-12','1',11,NULL,'{\"en\":null}'),
(18,'{\"ar\":\"اي سي لندن+30\",\"en\":\"A.C London +30\"}',196,49,'{\"ar\":\"معهد أي سي لندن هو معهد لتعليم اللغة الإنجليزية للطلاب الدوليين في لندن – المملكة المتحدة، ويقدم دورات مختلفة لتعلم اللغة الإنجليزية للطلاب من جميع أنحاء العالم.\",\"en\":\"A.C London School is an English language school for international students located in London, United Kingdom. It offers a variety of courses for learners of all levels from around the world.\"}','{\"ar\":\"هي دولة تقع في شمال غرب أوروبا، وتتكون من أربع دول: إنجلترا، أسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، واللغة الرسمية هي الإنجليزية.\",\"en\":\"is a country located in northwestern Europe, consisting of four nations: England, Scotland, Wales, and Northern Ireland. Its capital is London, and the official language is English.\"}','2026-03-07 14:04:04','2026-03-07 14:04:04',13,'2026-04-08','1',11,NULL,'{\"en\":null}'),
(19,'{\"ar\":\"بايزووتر بورنموث\",\"en\":\"Bayswater Bournemouth\"}',196,43,'{\"ar\":\"معهد بايزووتر بورنموث (Bayswater Bournemouth) هو معهد دولي لتعليم اللغة الإنجليزية يقع في مدينة بورنموث – المملكة المتحدة، وهي مدينة ساحلية معروفة بشواطئها الجميلة وبيئتها الهادئة المناسبة للدراسة.\\r\\n\\r\\nيقع المعهد في وسط المدينة وعلى بعد حوالي 15 دقيقة سيرًا على الأقدام من الشاطئ، كما أنه قريب من وسائل المواصلات ومحطة القطار.\\r\\n\\r\\nيقدم المعهد دورات مختلفة لتعلم اللغة الإنجليزية للطلاب الدوليين\",\"en\":\"Bayswater Bournemouth is a well-known English language school located in the city centre of Bournemouth, United Kingdom. The school offers a modern learning environment for international students who want to improve their English while experiencing life in a coastal British city.\\r\\n\\r\\nThe institute is within walking distance of the town centre and only about 15 minutes from Bournemouth’s famous beach, making it an attractive place for students who want to combine studying with seaside living.\"}','{\"ar\":\"هي دولة تقع في شمال غرب أوروبا، وتتكون من أربع دول: إنجلترا، أسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، واللغة الرسمية هي الإنجليزية.\",\"en\":\"is a country located in northwestern Europe, consisting of four nations: England, Scotland, Wales, and Northern Ireland. Its capital is London, and the official language is English.\"}','2026-03-08 15:13:42','2026-03-08 15:13:42',13,'2026-03-19','1',11,NULL,'{\"en\":null}'),
(20,'{\"ar\":\"انجلو كونتنينتال بورنموث\",\"en\":\"**Anglo-Continental Bournemouth**\"}',196,43,'{\"ar\":\"يُعد معهد Anglo-Continental Bournemouth واحدًا من أقدم معاهد اللغة الإنجليزية في المملكة المتحدة، ويقع في قلب مدينة بورنموث الساحلية الحيوية. يقدم المعهد دورات عالية الجودة للطلاب الدوليين، بما في ذلك اللغة الإنجليزية العامة، التحضير للامتحانات (IELTS، كامبريدج)، الإنجليزية للأعمال، والبرامج الأكاديمية طويلة الأجل.\",\"en\":\"Anglo-Continental Bournemouth is one of the most established English language schools in the UK, located in the heart of Bournemouth, a vibrant coastal city. The school offers high-quality English courses for international students, including General English, Exam Preparation (IELTS, Cambridge), Business English, and Long-term Academic Programs.\"}','{\"ar\":\"هي دولة تقع في شمال غرب أوروبا، وتتكون من أربع دول: إنجلترا، أسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، واللغة الرسمية هي الإنجليزية.\",\"en\":\"is a country located in northwestern Europe, consisting of four nations: England, Scotland, Wales, and Northern Ireland. Its capital is London, and the official language is English.\"}','2026-03-08 16:04:29','2026-03-08 16:04:29',13,'2026-03-14','1',11,NULL,'{\"en\":null}'),
(21,'{\"ar\":\"تايم فور لندن\",\"en\":\"Time 4 London\"}',196,49,'{\"ar\":\"معهد Time 4 London هو معهد لتعليم اللغة الإنجليزية يقع في لندن، بريطانيا في منطقة Whitechapel High Street.\",\"en\":\"Time 4 London is an English language school located at 102‑105 Whitechapel High Street, London E1, UK. The school offers a range of English courses for international students including general English, speaking classes, and online English programs.\"}','{\"ar\":\"هي دولة تقع في شمال غرب أوروبا، وتتكون من أربع دول: إنجلترا، أسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، واللغة الرسمية هي الإنجليزية.\",\"en\":\"is a country located in northwestern Europe, consisting of four nations: England, Scotland, Wales, and Northern Ireland. Its capital is London, and the official language is English.\"}','2026-03-09 02:11:53','2026-03-09 02:11:53',13,'2026-03-18','1',11,NULL,'{\"en\":null}'),
(22,'{\"ar\":\"ال اس اي برايتون\",\"en\":\"LSI Brighton\"}',196,49,'{\"ar\":\"يُعد معهد LSI برايتون (Language Studies International) من المعاهد المعروفة لتعليم اللغة الإنجليزية في مدينة برايتون في المملكة المتحدة، ويقع تحديدًا في منطقة Hove على شارع Portland Road. تم افتتاح المعهد عام 1979 ويستقبل طلابًا دوليين من مختلف دول العالم.\",\"en\":\"LSI Brighton (Language Studies International Brighton) is a well-known English language school located in Brighton, United Kingdom, specifically in the Hove area at 55-61 Portland Road. The school was opened in 1979 and has welcomed international students for many years.\"}','{\"ar\":\"هي دولة تقع في شمال غرب أوروبا، وتتكون من أربع دول: إنجلترا، أسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، واللغة الرسمية هي الإنجليزية.\",\"en\":\"is a country located in northwestern Europe, consisting of four nations: England, Scotland, Wales, and Northern Ireland. Its capital is London, and the official language is English.\"}','2026-03-09 02:34:25','2026-03-09 02:34:25',13,'2026-03-21','1',11,NULL,'{\"en\":null}'),
(23,'{\"ar\":\"انترناشونال هاوس لندن\",\"en\":\"International House London\"}',196,49,'{\"ar\":\"معهد International House London (المعروف أيضًا بـ IH London) هو من أشهر معاهد اللغة الإنجليزية في لندن بالمملكة المتحدة. تأسس المعهد عام 1953 وله تاريخ طويل في تعليم اللغة الإنجليزية وتدريب المعلمين، وهو جزء من شبكة International House World Organisation العالمية.\",\"en\":\"International House London (often called IH London) is a well‑established and highly respected English language school located in the heart of Covent Garden, London, UK. It has been teaching English and training teachers since 1953 and is part of the International House World Organisation, one of the largest global networks of language schools.\"}','{\"ar\":\"هي دولة تقع في شمال غرب أوروبا، وتتكون من أربع دول: إنجلترا، أسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، واللغة الرسمية هي الإنجليزية.\",\"en\":\"is a country located in northwestern Europe, consisting of four nations: England, Scotland, Wales, and Northern Ireland. Its capital is London, and the official language is English.\"}','2026-03-09 02:50:01','2026-03-09 02:50:01',13,'2026-03-06','1',11,NULL,'{\"en\":null}'),
(24,'{\"ar\":\"بايزوتر لندن\",\"en\":\"Bayswater London\"}',196,49,'{\"ar\":\"معهد Bayswater London هو مدرسة لتعليم اللغة الإنجليزية تقع في وسط لندن – المملكة المتحدة في عنوان 167 Queensway, Bayswater, London W2 4SB. وهو جزء من مجموعة معاهد Bayswater العالمية التي تقدم دورات لغة إنجليزية وبرامج مهنية.\",\"en\":\"Bayswater London is an English language school located in central London, United Kingdom at 167 Queensway, Bayswater, London W2 4SB. It is part of the Bayswater network of international schools offering English language courses and professional programmes.\"}','{\"ar\":\"هي دولة تقع في شمال غرب أوروبا، وتتكون من أربع دول: إنجلترا، أسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، واللغة الرسمية هي الإنجليزية.\",\"en\":\"is a country located in northwestern Europe, consisting of four nations: England, Scotland, Wales, and Northern Ireland. Its capital is London, and the official language is English.\"}','2026-03-09 03:09:24','2026-03-09 03:09:24',13,'2026-03-06','1',11,NULL,'{\"en\":null}'),
(25,'{\"ar\":\"بايزووتر برايتون\",\"en\":\"Bayswater Brighton\"}',196,42,'{\"ar\":\"معهد Bayswater Brighton هو مدرسة لتعليم اللغة الإنجليزية تقع في مدينة برايتون بالمملكة المتحدة. وهو جزء من شبكة Bayswater العالمية للمعاهد التي تقدم دورات لغة إنجليزية للطلاب من مختلف البلدان، ويتميز بقربه من واجهة البحر ومركز المدينة.\",\"en\":\"Bayswater Brighton is an English language school located in Brighton, United Kingdom. It is part of the Bayswater group of international language schools that offer English courses to students from around the world. The school provides a friendly learning environment close to the seafront and city centre.\"}','{\"ar\":\"هي دولة تقع في شمال غرب أوروبا، وتتكون من أربع دول: إنجلترا، أسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، واللغة الرسمية هي الإنجليزية.\",\"en\":\"is a country located in northwestern Europe, consisting of four nations: England, Scotland, Wales, and Northern Ireland. Its capital is London, and the official language is English.\"}','2026-03-09 03:27:17','2026-03-09 03:27:17',13,'2026-03-13','1',11,NULL,'{\"en\":null}'),
(26,'{\"ar\":\"مسار الانجليزي في مانشستر\",\"en\":\"English Path in Manchester\"}',196,50,'{\"ar\":\"معهد English Path في مانشستر هو مدرسة لتعليم اللغة الإنجليزية تقع في مدينة مانشستر – المملكة المتحدة. يقدم المعهد مجموعة من برامج اللغة الإنجليزية للطلاب الدوليين، تهدف إلى تطوير الطلاقة، مهارات التواصل، وفهم اللغة الإنجليزية في سياقات الحياة اليومية.\",\"en\":\"English Path in Manchester is an English language school located in Manchester, United Kingdom. The school offers a range of English language courses for international students, designed to improve fluency, communication, and understanding of English in real‑life contexts.\"}','{\"ar\":\"هي دولة تقع في شمال غرب أوروبا، وتتكون من أربع دول: إنجلترا، أسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، واللغة الرسمية هي الإنجليزية.\",\"en\":\"is a country located in northwestern Europe, consisting of four nations: England, Scotland, Wales, and Northern Ireland. Its capital is London, and the official language is English.\"}','2026-03-09 03:50:33','2026-03-09 14:05:45',13,'2026-03-19','1',11,NULL,'{\"en\":null}'),
(27,'{\"ar\":\"بي اي ايه مانشستر\",\"en\":\"BEA Manchester\"}',196,50,'{\"ar\":\"Britannia English Academy (BEA) هو معهد لتعليم اللغة الإنجليزية يقع في وسط مدينة مانشستر في المملكة المتحدة، ويعد من المدارس المستقلة التي تقدم برامج تعليم اللغة الإنجليزية للطلاب الدوليين من مختلف أنحاء العالم.\",\"en\":\"BEA (or BAE) Manchester is a language institute located in Manchester, United Kingdom, offering English language courses for international students who want to improve their English for study, work, or daily communication.\"}','{\"ar\":\"هي دولة تقع في شمال غرب أوروبا، وتتكون من أربع دول: إنجلترا، أسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، واللغة الرسمية هي الإنجليزية.\",\"en\":\"is a country located in northwestern Europe, consisting of four nations: England, Scotland, Wales, and Northern Ireland. Its capital is London, and the official language is English.\"}','2026-03-09 13:08:05','2026-03-09 14:05:28',13,'2026-03-26','1',11,NULL,'{\"en\":null}'),
(28,'{\"ar\":\"بيرلتز مانشستر\",\"en\":\"Berlitz Manchester\"}',196,50,'{\"ar\":\"يتميز معهد بيرلتز بموقعه الرائع الذي يتوسط مدينة مانشستر التي يعتبرها الكثيرون العاصمة الثانية لبريطانيا. مما يتيح لطلابه الإستمتاع والخروج في المدينة وممارسة اللغة بشكل طبيعي وإكتساب الثقافة مع تكوين الصداقات. كما يعود تاريخ تأسيس المعهد لعام 1878 مما يجعله من أعرق وأقدم المعاهد ومنذ تأسيسه وهو يحافظ علي تقديم جودة وقيمة تعليمية عالية لطلابه عن طريق تقديم دورات عديدة ومختلفة وإنتقاء مدرسين علي مستوى عال.\",\"en\":\"Berlitz Institute is distinguished by its excellent location in the heart of Manchester, which many consider the second capital of the UK. This allows its students to enjoy the city, go out, practice the language naturally, experience the culture, and make new friends. The institute was founded in 1878, making it one of the oldest and most prestigious language schools. Since its establishment, it has maintained high-quality education by offering a variety of courses and selecting teachers of a high professional standard.\"}','{\"ar\":\"هي دولة تقع في شمال غرب أوروبا، وتتكون من أربع دول: إنجلترا، أسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، واللغة الرسمية هي الإنجليزية.\",\"en\":\"is a country located in northwestern Europe, consisting of four nations: England, Scotland, Wales, and Northern Ireland. Its capital is London, and the official language is English.\"}','2026-03-09 14:01:49','2026-03-09 14:05:10',13,'2026-03-13','1',11,NULL,'{\"en\":null}'),
(29,'{\"ar\":\"نيو كوليج قروب مانشستر\",\"en\":\"New College Group Manchester\"}',196,50,'{\"ar\":\"يقع معهد نيو كوليج قروب في مدينة مانشستر التي يعتبرها الكثير المدينة الثانية في بريطانيا. ويتميز المعهد بالدورات المتنوعة التي يقدمها للطلاب والجودة التعليمية العالية التي يستطيع من خلالها أن يرتقي بمستوى الطلاب في اللغة في مدة قصيرة وبشكل سهل وممتع. ويستمتع الطلاب الدارسون بالمعهد في مانشستر بالأحداث الرياضية المختلفة التي تحدث في المدينة والتي تساعد على التعرف على الثقافات المختلفة وتكوين الصداقات، كما تساعد على ممارسة اللغة بشكل طبيعي في الحياة اليومية.\",\"en\":\"New College Group is located in the city of Manchester, which many consider the second city of the UK. The institute is distinguished by the variety of courses it offers and the high quality of education, enabling students to improve their language skills in a short time in an easy and enjoyable way. Students at the institute enjoy the various sporting events happening in Manchester, which help them learn about different cultures, make friends, and practice the language naturally in everyday life.\"}','{\"ar\":\"هي دولة تقع في شمال غرب أوروبا، وتتكون من أربع دول: إنجلترا، أسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، واللغة الرسمية هي الإنجليزية.\",\"en\":\"is a country located in northwestern Europe, consisting of four nations: England, Scotland, Wales, and Northern Ireland. Its capital is London, and the official language is English.\"}','2026-03-09 14:13:22','2026-03-09 14:13:22',13,'2026-03-12','1',11,NULL,'{\"en\":null}'),
(30,'{\"ar\":\"اي سي دبلن\",\"en\":\"EC Dublin\"}',196,42,'{\"ar\":\"EC Dublin – أيرلندا يقدّم EC Dublin دورات لغة إنجليزية للطلاب من جميع الأعمار، الجنسيات، والمستويات. تشمل البرامج الإنجليزية للأعمال، الإنجليزية الأكاديمية، التحضير للامتحانات، والإنجليزية العامة، مع بدء الدورات كل يوم اثنين. يقدّم المعهد أيضًا ورش عمل وأنشطة مجانية ومدفوعة لجميع الطلاب، بما في ذلك مدرسة EC Dublin 30+ الخاصة بالبالغين الناضجين. يُعد المعهد جزءًا من شبكة مدارس EC English العالمية، التي لديها فروع في الولايات المتحدة الأمريكية، كندا، المملكة المتحدة، أيرلندا، مالطا، وجنوب أفريقيا، ويتميّز بالالتزام بتقديم تجربة تعليمية شاملة وداعمة لجميع الطلاب.\",\"en\":\"**EC Dublin – Ireland**\\r\\n\\r\\nEC Dublin offers English language courses for students of all ages, nationalities, and levels. Programs include **Business English**, **Academic English**, **Exam Preparation**, and **General English**, with courses starting every Monday. The institute also provides free and paid workshops and activities for all students, including the **EC Dublin 30+ school** for mature adults.\\r\\n\\r\\nThe institute is part of the **global EC English network**, which has branches in the **USA, Canada, UK, Ireland, Malta, and South Africa**, and is committed to providing a **comprehensive and supportive learning experience** for all students.\"}','{\"ar\":\"هي دولة تقع في شمال غرب أوروبا، وتتكون من أربع دول: إنجلترا، أسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، واللغة الرسمية هي الإنجليزية.\",\"en\":\"is a country located in northwestern Europe, consisting of four nations: England, Scotland, Wales, and Northern Ireland. Its capital is London, and the official language is English.\"}','2026-03-09 14:17:47','2026-03-09 14:17:47',13,'2026-03-18','1',11,NULL,'{\"en\":null}'),
(31,'{\"ar\":\"انجلش باث دبلن\",\"en\":\"English Path Dublin\"}',196,51,'{\"ar\":\"يقع English Path Dublin في قلب مدينة دبلن الحيوية، العاصمة التاريخية والثقافية لأيرلندا، والتي تُعرف بمزيجها المميز من التاريخ العريق والحداثة والابتكار. توفر المدينة بيئة مثالية للطلاب لتعلم اللغة الإنجليزية والانغماس في الثقافة الأيرلندية من خلال زيارة المعالم التاريخية والمتاحف والمقاهي والمكتبات، بالإضافة إلى الاستمتاع بالحياة الليلية النابضة بالحياة. يقدم English Path Dublin مجموعة متنوعة من دورات اللغة الإنجليزية لجميع المستويات، بما في ذلك الإنجليزية العامة، والتحضير لاختبارات IELTS، والإنجليزية للأعمال والأغراض الأكاديمية. تعتمد المدرسة على أساليب تعليمية حديثة تركز على التفاعل العملي والتواصل اليومي لضمان تقدم ملموس في مهارات اللغة المختلفة. تتميز المدرسة بمرافق تعليمية حديثة، وقاعات دراسية مجهزة بأحدث التقنيات، ومساحات للدراسة الذاتية والاستراحة، إضافة إلى أنشطة اجتماعية وثقافية تساعد الطلاب على ممارسة اللغة الإنجليزية في مواقف واقعية واستكشاف المدينة الغنية بالمعالم والمتاحف والمهرجانات. يشرف على التدريس فريق من المدرّسين المؤهلين وذوي الخبرة، الذين يقدمون الدعم الأكاديمي والشخصي للطلاب لضمان تحقيق أقصى استفادة من تجربتهم التعليمية. بفضل برامجها التعليمية المتنوعة وموقعها المركزي في دبلن، تعتبر English Path Dublin وجهة مثالية للطلاب الذين يسعون إلى تطوير مهاراتهم في اللغة الإنجليزية والانخراط في تجربة ثقافية وتعليمية غنية وممتعة.\",\"en\":\"**English Path Dublin** is located in the heart of vibrant Dublin, the historic and cultural capital of Ireland, known for its unique blend of rich history, modernity, and innovation. The city provides an ideal environment for students to learn English and immerse themselves in Irish culture through visits to historic landmarks, museums, cafés, and libraries, as well as enjoying the lively nightlife.\\r\\n\\r\\nEnglish Path Dublin offers a wide range of English courses for all levels, including **General English**, **IELTS Preparation**, **Business English**, and **Academic English**. The school uses modern teaching methods focused on practical interaction and daily communication to ensure tangible progress in language skills.\\r\\n\\r\\nThe school features modern educational facilities, classrooms equipped with the latest technology, self-study and relaxation areas, and social and cultural activities that help students practice English in real-life situations while exploring the city’s rich landmarks, museums, and festivals.\\r\\n\\r\\nTeaching is overseen by a team of qualified and experienced instructors who provide academic and personal support to ensure students gain the maximum benefit from their learning experience.\\r\\n\\r\\nWith its diverse educational programs and central location in Dublin, **English Path Dublin** is an ideal destination for students seeking to develop their English skills and engage in a rich, enjoyable cultural and educational experience.\"}','{\"ar\":\"هي دولة تقع في شمال غرب أوروبا، وتتكون من أربع دول: إنجلترا، أسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، واللغة الرسمية هي الإنجليزية.\",\"en\":\"is a country located in northwestern Europe, consisting of four nations: England, Scotland, Wales, and Northern Ireland. Its capital is London, and the official language is English.\"}','2026-03-09 14:53:49','2026-03-09 14:53:49',13,'2026-03-14','1',11,NULL,'{\"en\":null}'),
(32,'{\"ar\":\"سي اي اس دبلن\",\"en\":\"CES Dublin\"}',196,51,'{\"ar\":\"يقع CES Dublin في وسط مدينة دبلن، على بعد دقائق قليلة سيرًا من المعالم الثقافية الرئيسية مثل The Spire وDublin Castle. يشتهر المعهد بسمعته الممتازة بين الطلاب لمستوى المدرسين وجودة التعليم، فضلاً عن الأجواء الودية والداعمة. يقدّم المعهد بيئة تعليمية تشجع الطلاب على تحسين مهاراتهم في اللغة الإنجليزية والانغماس في الثقافة المحلية، مما يجعل تجربة التعلم في عاصمة أيرلندا ممتعة وفعّالة.\",\"en\":\"CES Dublin is located in the center of Dublin, just a few minutes’ walk from major cultural landmarks such as The Spire and Dublin Castle. The institute is renowned among students for its excellent reputation, the high quality of its teachers, and the standard of education, as well as its friendly and supportive atmosphere. It provides a learning environment that encourages students to improve their English skills and immerse themselves in the local culture, making the learning experience in Ireland’s capital both enjoyable and effective.\"}','{\"ar\":\"هي دولة تقع في شمال غرب أوروبا، وتتكون من أربع دول: إنجلترا، أسكتلندا، ويلز، وأيرلندا الشمالية. عاصمتها لندن، واللغة الرسمية هي الإنجليزية.\",\"en\":\"is a country located in northwestern Europe, consisting of four nations: England, Scotland, Wales, and Northern Ireland. Its capital is London, and the official language is English.\"}','2026-03-09 15:04:11','2026-03-09 15:04:11',13,'2026-03-12','1',11,NULL,'{\"en\":null}');
/*!40000 ALTER TABLE `institutes` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `job_batches`
--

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

--
-- Dumping data for table `job_batches`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `jobs`
--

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

--
-- Dumping data for table `jobs`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `media` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  `uuid` char(36) DEFAULT NULL,
  `collection_name` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `mime_type` varchar(255) DEFAULT NULL,
  `disk` varchar(255) NOT NULL,
  `conversions_disk` varchar(255) DEFAULT NULL,
  `size` bigint(20) unsigned NOT NULL,
  `manipulations` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `custom_properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `generated_conversions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `responsive_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `order_column` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `media_uuid_unique` (`uuid`),
  KEY `media_model_type_model_id_index` (`model_type`,`model_id`),
  KEY `media_order_column_index` (`order_column`)
) ENGINE=InnoDB AUTO_INCREMENT=418 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `media` WRITE;
/*!40000 ALTER TABLE `media` DISABLE KEYS */;
INSERT INTO `media` VALUES
(1,'App\\Models\\User',6,'7550bd25-be0f-4a20-bcb4-98588805d447','profile','1000016988','1000016988.jpg','image/jpeg','public','public',40750,'[]','[]','[]','[]',1,'2025-11-03 20:38:14','2025-11-03 20:38:14'),
(2,'App\\Models\\Banner',1,'404c7eaa-6e92-4e27-8e7b-8730e22a9dc5','banners','ad (1)','ad-(1).png','image/png','public','public',76103,'[]','[]','[]','[]',1,'2025-11-04 21:09:38','2025-11-04 21:09:38'),
(3,'App\\Models\\Banner',2,'53482d8d-63b4-4bb5-afa8-f2fc16ac08c0','banners','ad (1)','ad-(1).png','image/png','public','public',76103,'[]','[]','[]','[]',1,'2025-11-04 21:13:49','2025-11-04 21:13:49'),
(5,'App\\Models\\Category',1,'6f31c86b-26de-40fb-b66c-b8d13fadb2b6','categories','Frame 1321314945 (11)','Frame-1321314945-(11).png','image/png','public','public',1617,'[]','[]','[]','[]',1,'2025-11-06 13:26:08','2025-11-06 13:26:08'),
(6,'App\\Models\\Category',2,'b6d3c671-9792-4f7c-bc9b-52a9de03392a','categories','Frame 1321314945 (10)','Frame-1321314945-(10).png','image/png','public','public',1439,'[]','[]','[]','[]',1,'2025-11-06 13:30:01','2025-11-06 13:30:01'),
(7,'App\\Models\\Category',3,'19b10f1e-6fbb-4c61-bc22-3d89cbdb7ca5','categories','Frame 1321314945 (9)','Frame-1321314945-(9).png','image/png','public','public',1685,'[]','[]','[]','[]',1,'2025-11-06 13:32:40','2025-11-06 13:32:40'),
(8,'App\\Models\\Category',4,'b662c3cb-25e7-4333-8132-c9c128af0abe','categories','Frame 1321314945 (9)','Frame-1321314945-(9).png','image/png','public','public',1685,'[]','[]','[]','[]',1,'2025-11-06 13:34:10','2025-11-06 13:34:10'),
(9,'App\\Models\\Category',5,'78d94afa-60f0-4124-991f-b3907a69b44f','categories','Frame 1321314945 (8)','Frame-1321314945-(8).png','image/png','public','public',1931,'[]','[]','[]','[]',1,'2025-11-06 13:34:55','2025-11-06 13:34:55'),
(10,'App\\Models\\Category',6,'38e108c8-a62c-4959-aee9-82c14e46e7cb','categories','Frame 1321314945 (7)','Frame-1321314945-(7).png','image/png','public','public',1595,'[]','[]','[]','[]',1,'2025-11-06 13:36:54','2025-11-06 13:36:54'),
(11,'App\\Models\\Category',7,'84834c91-9e35-4616-ab61-6f274bcef381','categories','Frame 1321314945 (6)','Frame-1321314945-(6).png','image/png','public','public',1641,'[]','[]','[]','[]',1,'2025-11-06 13:37:41','2025-11-06 13:37:41'),
(12,'App\\Models\\Category',8,'a356fd74-ffb8-4d0b-b9af-04eec0ab63fe','categories','Frame 1321314946','Frame-1321314946.png','image/png','public','public',1634,'[]','[]','[]','[]',1,'2025-11-06 13:38:27','2025-11-06 13:38:27'),
(13,'App\\Models\\Category',9,'b68f2e45-28ba-4d0c-a3be-68a0409e6e35','categories','Frame 1321314945 (5)','Frame-1321314945-(5).png','image/png','public','public',1986,'[]','[]','[]','[]',1,'2025-11-06 13:39:19','2025-11-06 13:39:19'),
(14,'App\\Models\\Category',10,'876be7cb-f00a-4def-8963-3b1a8daf65d8','categories','Frame 1321314945 (4)','Frame-1321314945-(4).png','image/png','public','public',1377,'[]','[]','[]','[]',1,'2025-11-06 13:40:43','2025-11-06 13:40:43'),
(15,'App\\Models\\Category',11,'9a880328-2fae-4c22-8f17-b654a41b3c1d','categories','buildings','buildings.png','image/png','public','public',1876,'[]','[]','[]','[]',1,'2025-11-06 13:41:05','2025-11-06 13:41:05'),
(16,'App\\Models\\Category',12,'2ccc36eb-40c4-48d8-8717-0a5a59c86561','categories','Frame 1321314945 (3)','Frame-1321314945-(3).png','image/png','public','public',1805,'[]','[]','[]','[]',1,'2025-11-06 13:41:36','2025-11-06 13:41:36'),
(17,'App\\Models\\Category',13,'484546e5-201d-4ffb-9a69-e8bc8a4b932f','categories','Frame 1321314945 (2)','Frame-1321314945-(2).png','image/png','public','public',1566,'[]','[]','[]','[]',1,'2025-11-06 13:42:14','2025-11-06 13:42:14'),
(18,'App\\Models\\Category',14,'7b96f216-6bb8-4c13-b0d0-c3361e1674f4','banners','bank','bank.png','image/png','public','public',1794,'[]','[]','[]','[]',1,'2025-11-10 13:08:32','2025-11-10 13:08:32'),
(19,'App\\Models\\Category',15,'35ff8d20-b5f2-4168-9621-9d32418dc8fc','banners','bank','bank.png','image/png','public','public',1794,'[]','[]','[]','[]',1,'2025-11-10 13:10:27','2025-11-10 13:10:27'),
(20,'App\\Models\\Category',16,'1b318553-2261-492c-a7e1-98b7f43b8878','categories','bank','bank.png','image/png','public','public',1794,'[]','[]','[]','[]',1,'2025-11-10 13:11:40','2025-11-10 13:11:40'),
(21,'App\\Models\\Trip',1,'8c507a50-3601-4e13-b696-88129c62aa8b','trip','sheep-field-covered-greenery-surrounded-by-hills-cloudy-sky-uk-optimized','sheep-field-covered-greenery-surrounded-by-hills-cloudy-sky-uk-optimized.jpg','image/jpeg','public','public',264884,'[]','{\"title\":{\"ar\":null,\"en\":null}}','[]','[]',1,'2025-11-14 15:06:38','2025-11-14 15:06:38'),
(22,'App\\Models\\Trip',2,'0980bcbc-0e60-460f-90a2-f5d2038501b0','trip','sheep-field-covered-greenery-surrounded-by-hills-cloudy-sky-uk-optimized','sheep-field-covered-greenery-surrounded-by-hills-cloudy-sky-uk-optimized.jpg','image/jpeg','public','public',264884,'[]','[]','[]','[]',1,'2025-11-14 15:07:04','2025-11-14 15:07:04'),
(23,'App\\Models\\Trip',3,'21c5e0cd-0ec5-4fb9-860f-a9867115c427','trip','sheep-field-covered-greenery-surrounded-by-hills-cloudy-sky-uk-optimized','sheep-field-covered-greenery-surrounded-by-hills-cloudy-sky-uk-optimized.jpg','image/jpeg','public','public',264884,'[]','[]','[]','[]',1,'2025-11-14 15:07:18','2025-11-14 15:07:18'),
(36,'App\\Models\\Booking',24,'257a7731-f27f-49a5-aebd-9bb34dd68263','booking_file','tasks-1','tasks-1.doc','application/msword','public','public',23040,'[]','[]','[]','[]',1,'2025-12-14 12:54:35','2025-12-14 12:54:35'),
(37,'App\\Models\\Booking',25,'48ee0a1a-8c39-455f-9a15-e7e4104316b7','booking_file','السجل التجاري يلو شب','السجل-التجاري-يلو-شب.pdf','application/pdf','public','public',1432311,'[]','[]','[]','[]',1,'2025-12-14 22:26:42','2025-12-14 22:26:42'),
(38,'App\\Models\\InstituteOffer',1,'6269b88f-db55-11f0-a75c-d479def01aae','gallery','gallery_1','offer-1.jpg','image/jpeg','public',NULL,180000,'{}','{}','{}','{}',NULL,'2025-12-17 14:33:41','2025-12-17 14:33:41'),
(39,'App\\Models\\InstituteOffer',1,'6269cabb-db55-11f0-a75c-d479def01aae','gallery','gallery_2','offer-2.jpg','image/jpeg','public',NULL,190000,'{}','{}','{}','{}',NULL,'2025-12-17 14:33:41','2025-12-17 14:33:41'),
(53,'App\\Models\\TripItem',1,'03368e6c-6f5c-4fcf-b45d-f5ab906ee5ec','trip_item','Screenshot from 2026-01-20 08-55-44-20260120-135544','Screenshot-from-2026-01-20-08-55-44-20260120-135544.png','image/png','public','public',760614,'[]','[]','[]','[]',1,'2026-01-21 15:58:52','2026-01-21 15:58:52'),
(78,'App\\Models\\TripItem',13,'20a3cd6c-12e7-441d-9ec2-0d8dd6dbb4c4','trip_item','images','images.jpg','image/jpeg','public','public',7575,'[]','[]','[]','[]',1,'2026-01-28 11:48:38','2026-01-28 11:48:38'),
(80,'App\\Models\\Booking',62,'5d3a7c7d-4457-4c3e-be8c-99524f8467d7','booking_file','Abeer-Raafat-Thabet-FlowCV-Resume-20260124','Abeer-Raafat-Thabet-FlowCV-Resume-20260124.pdf','application/pdf','public','public',142026,'[]','[]','[]','[]',1,'2026-01-28 15:01:30','2026-01-28 15:01:30'),
(81,'App\\Models\\Booking',71,'c4b632df-6858-4d17-b509-0a1dee73b0d6','booking_file','IMG-20260128-WA0027','IMG-20260128-WA0027.jpeg','image/jpeg','public','public',2061182,'[]','[]','[]','[]',1,'2026-01-28 15:21:49','2026-01-28 15:21:49'),
(89,'App\\Models\\Trip',12,'cae86bb4-16a7-4d64-9034-5bc8d1027442','trip','الطبيعه الساحره','الطبيعه-الساحره.jpg','image/jpeg','public','public',69053,'[]','[]','[]','[]',1,'2026-02-10 23:48:51','2026-02-10 23:48:51'),
(90,'App\\Models\\Trip',13,'619bc344-1f18-47cd-90f5-72a3fda83ec3','trip','images','images.jpg','image/jpeg','public','public',5465,'[]','[]','[]','[]',1,'2026-02-11 00:00:31','2026-02-11 00:00:31'),
(91,'App\\Models\\Trip',14,'5afa4b68-a39f-4f23-830c-3b4daccea64d','trip','shutterstock_1210000891_0.jpg','shutterstock_1210000891_0.jpg.webp','image/webp','public','public',57682,'[]','[]','[]','[]',1,'2026-02-11 00:03:04','2026-02-11 00:03:04'),
(92,'App\\Models\\Trip',15,'6aa0120e-e026-4517-b0b7-813ebf78c021','trip','143-173929-most-beautiful-6-tourist-islands-uae-4','143-173929-most-beautiful-6-tourist-islands-uae-4.jpeg','image/jpeg','public','public',92148,'[]','[]','[]','[]',1,'2026-02-11 00:06:10','2026-02-11 00:06:10'),
(93,'App\\Models\\Trip',16,'5673f73d-26aa-4d8a-8f12-692b3acaad01','trip','pngtree-beachside-wedding-photocall-with-blush-floral-decor-image_17232457','pngtree-beachside-wedding-photocall-with-blush-floral-decor-image_17232457.jpg','image/jpeg','public','public',34246,'[]','[]','[]','[]',1,'2026-02-11 00:09:07','2026-02-11 00:09:07'),
(94,'App\\Models\\Trip',17,'aabc3b7f-541a-471a-9a90-4cf1aa047839','trip','images (1)','images-(1).jpg','image/jpeg','public','public',15104,'[]','[]','[]','[]',1,'2026-02-11 00:11:38','2026-02-11 00:11:38'),
(95,'App\\Models\\Trip',18,'9aa92bdb-0ad8-426a-a055-181a93653c70','trip','images (2)','images-(2).jpg','image/jpeg','public','public',10669,'[]','[]','[]','[]',1,'2026-02-11 00:14:16','2026-02-11 00:14:16'),
(96,'App\\Models\\Trip',19,'ec16ed8a-fe4f-40d9-a6cf-1b159adb6d42','trip','4966409','4966409.jpeg','image/jpeg','public','public',112308,'[]','[]','[]','[]',1,'2026-02-11 00:20:42','2026-02-11 00:20:42'),
(97,'App\\Models\\Trip',20,'e1c8136b-4449-4049-b1cd-900d689aee15','trip','images (3)','images-(3).jpg','image/jpeg','public','public',7111,'[]','[]','[]','[]',1,'2026-02-11 00:23:21','2026-02-11 00:23:21'),
(98,'App\\Models\\Trip',21,'43339b5e-073c-49cb-b412-cf923e439c66','trip','marafy_3_2x_6bda045682','marafy_3_2x_6bda045682.webp','image/webp','public','public',585546,'[]','[]','[]','[]',1,'2026-02-11 00:26:35','2026-02-11 00:26:35'),
(99,'App\\Models\\Trip',22,'dd5eab61-d5f3-47c0-a5f8-54cd87ebccf6','trip','images (4)','images-(4).jpg','image/jpeg','public','public',8203,'[]','[]','[]','[]',1,'2026-02-11 00:30:58','2026-02-11 00:30:58'),
(100,'App\\Models\\Trip',23,'55824de8-ce80-4f38-900c-9c6467b1b6ad','trip','images (5)','images-(5).jpg','image/jpeg','public','public',12224,'[]','[]','[]','[]',1,'2026-02-11 00:35:08','2026-02-11 00:35:08'),
(101,'App\\Models\\Trip',24,'cd622ffb-d967-4dc5-838a-107eac207c9a','trip','pngtree-beachside-wedding-photocall-with-blush-floral-decor-image_17232457','pngtree-beachside-wedding-photocall-with-blush-floral-decor-image_17232457.jpg','image/jpeg','public','public',13089,'[]','[]','[]','[]',1,'2026-02-11 00:38:29','2026-02-11 00:38:29'),
(102,'App\\Models\\Trip',25,'852e8543-e756-448d-b83a-26b8014462cb','trip','62-133939-how-backpacking-through-europe-was-30-years-ago_700x400','62-133939-how-backpacking-through-europe-was-30-years-ago_700x400.jpg','image/jpeg','public','public',82089,'[]','[]','[]','[]',1,'2026-02-11 00:41:23','2026-02-11 00:41:23'),
(110,'App\\Models\\Institute',11,NULL,'galary','F2GNYBlkPJZRgOKLDdlufEeplfMlDzjgFSduscuf.webp','F2GNYBlkPJZRgOKLDdlufEeplfMlDzjgFSduscuf.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(112,'App\\Models\\Institute',11,NULL,'galary','kaBA9YipLjcr46Vg5DeRJ8AHkS5pvYQmsRmVVFaW.webp','kaBA9YipLjcr46Vg5DeRJ8AHkS5pvYQmsRmVVFaW.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(114,'App\\Models\\Institute',11,NULL,'galary','xdCKkugS3AkUh6Ud8aL7CDM9X0NJLTooTE9A8S1c.webp','xdCKkugS3AkUh6Ud8aL7CDM9X0NJLTooTE9A8S1c.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(115,'App\\Models\\Institute',11,NULL,'galary','kyD9t3kBm7fIcfMOPY5jISXP6kMe8BOdese8uZS9.webp','kyD9t3kBm7fIcfMOPY5jISXP6kMe8BOdese8uZS9.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(116,'App\\Models\\Institute',11,NULL,'galary','YsmQTe8rKQsf4A50mMpSyYatC8vHcTU8vKXsmHrv.webp','YsmQTe8rKQsf4A50mMpSyYatC8vHcTU8vKXsmHrv.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(117,'App\\Models\\Institute',11,'01c7fd56-3876-4d2a-b1b6-47d455e48d9b','main_image','Students-Happy-Classroom-EC-Brighton','Students-Happy-Classroom-EC-Brighton.png','image/webp','public','public',112502,'[]','[]','[]','[]',1,'2026-02-18 23:43:13','2026-02-18 23:43:13'),
(118,'App\\Models\\Institute',12,'3fa19a16-26da-4b12-bcdb-211da16acc1f','main_image','ETC-International-College-1-1','ETC-International-College-1-1.png','image/webp','public','public',80188,'[]','[]','[]','[]',1,'2026-02-19 01:04:48','2026-02-19 01:04:48'),
(119,'App\\Models\\Institute',12,NULL,'galary','kejkhzM4bagW6ANPWinQggpnvk819CCeYz7FIMkf.webp','kejkhzM4bagW6ANPWinQggpnvk819CCeYz7FIMkf.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(120,'App\\Models\\Institute',12,NULL,'galary','7fYhN4XFWzp60McXC7IikeZhdf4JNVAmqM7RK1RP.webp','7fYhN4XFWzp60McXC7IikeZhdf4JNVAmqM7RK1RP.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(121,'App\\Models\\Institute',12,NULL,'galary','G5qpPctj91Ts6r6MGnRZjP6Q0FC4O6AMtJPAprhH.webp','G5qpPctj91Ts6r6MGnRZjP6Q0FC4O6AMtJPAprhH.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(122,'App\\Models\\Institute',13,'961727b3-f340-4ba2-bb4e-ffe6a7efca32','main_image','271793-kaplan-international-oxford','271793-kaplan-international-oxford.png','image/jpeg','public','public',90426,'[]','[]','[]','[]',1,'2026-02-19 01:19:26','2026-02-19 01:19:26'),
(123,'App\\Models\\Institute',13,NULL,'galary','v96BC0e0BJMkZlDSnOQWdL0h67exp1LhzooGW5Eg.jpg','v96BC0e0BJMkZlDSnOQWdL0h67exp1LhzooGW5Eg.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(124,'App\\Models\\Institute',13,NULL,'galary','uMyonZVbpYsP2eL1pMbQVv9IIpCclx40yHd66YPX.jpg','uMyonZVbpYsP2eL1pMbQVv9IIpCclx40yHd66YPX.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(125,'App\\Models\\Institute',13,NULL,'galary','7qTyiaCLd6qd0EfvEKzh7BvcS69Pmlpp7U8P9EEm.jpg','7qTyiaCLd6qd0EfvEKzh7BvcS69Pmlpp7U8P9EEm.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(132,'App\\Models\\Institute',14,'b1b7d3db-cae2-45fc-b112-e7ad0c69c3ab','main_image','download','download.png','image/png','public','public',5378,'[]','[]','[]','[]',1,'2026-02-20 00:39:43','2026-02-20 00:39:43'),
(134,'App\\Models\\Institute',14,NULL,'galary','UReiH8r7lzm9otYz3p4Zi7A6JdYq5KNVX6t7aFdD.jpg','UReiH8r7lzm9otYz3p4Zi7A6JdYq5KNVX6t7aFdD.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,'2026-02-20 00:39:44','2026-02-20 00:39:44'),
(135,'App\\Models\\Institute',14,NULL,'galary','ss4xJh66eRh9hojXLgfHlHCgMU8ytuKRKnvH2uxn.jpg','ss4xJh66eRh9hojXLgfHlHCgMU8ytuKRKnvH2uxn.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,'2026-02-20 00:39:44','2026-02-20 00:39:44'),
(136,'App\\Models\\Institute',15,'843df3c6-7371-4ed8-8dba-1ade032f767a','main_image','16953751919965','16953751919965.png','image/jpeg','public','public',463548,'[]','[]','[]','[]',1,'2026-02-21 12:51:52','2026-02-21 12:51:52'),
(137,'App\\Models\\Institute',15,NULL,'galary','AwQK3en78N5MlsJOITBCFpatdtRPhDkU2jNy73Lq.webp','AwQK3en78N5MlsJOITBCFpatdtRPhDkU2jNy73Lq.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(138,'App\\Models\\Institute',15,NULL,'galary','WGTO9814eVMlKQtg1NM7kjEKpAnYoOx2fDlE0qke.jpg','WGTO9814eVMlKQtg1NM7kjEKpAnYoOx2fDlE0qke.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(140,'App\\Models\\Institute',16,'6847ebd7-8a50-4810-bf2a-d5d3bef5593e','main_image','20210315174551','20210315174551.png','image/jpeg','public','public',38138,'[]','[]','[]','[]',1,'2026-02-21 13:23:35','2026-02-21 13:23:35'),
(141,'App\\Models\\Institute',16,NULL,'galary','ZLZDVW3bI2BwEKHW8sDCvo1s5XLWSRenRPsejNrI.jpg','ZLZDVW3bI2BwEKHW8sDCvo1s5XLWSRenRPsejNrI.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,'2026-02-21 13:23:35','2026-02-21 13:23:35'),
(142,'App\\Models\\Institute',16,NULL,'galary','yPULofRxtbH5Imki2yPnT3fc7hlfNpPKwkbTu1FR.avif','yPULofRxtbH5Imki2yPnT3fc7hlfNpPKwkbTu1FR.avif',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,'2026-02-21 13:23:35','2026-02-21 13:23:35'),
(143,'App\\Models\\Institute',17,'98e09592-8bab-47cb-80bf-da39f0bd01a3','main_image','20231124030356','20231124030356.png','image/png','public','public',14937,'[]','[]','[]','[]',1,'2026-02-21 14:01:36','2026-02-21 14:01:36'),
(144,'App\\Models\\Institute',17,NULL,'galary','Or3NQvszHgW3IFkpQlnmiERSCXr44ATyiLcDEonk.jpg','Or3NQvszHgW3IFkpQlnmiERSCXr44ATyiLcDEonk.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,'2026-02-21 14:04:46','2026-02-21 14:04:46'),
(145,'App\\Models\\Institute',17,NULL,'galary','9mF1xx6jggQ5SaOUCSP1sjj11sbl1eDdUVzsuo4x.jpg','9mF1xx6jggQ5SaOUCSP1sjj11sbl1eDdUVzsuo4x.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,'2026-02-21 14:04:47','2026-02-21 14:04:47'),
(146,'App\\Models\\Institute',17,NULL,'galary','O5XPIStn0Z6jcBdkNvl1k3N7gwEN0tuAZxp0ahrH.jpg','O5XPIStn0Z6jcBdkNvl1k3N7gwEN0tuAZxp0ahrH.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,'2026-02-21 14:05:37','2026-02-21 14:05:37'),
(147,'App\\Models\\Country',2,'f8f31772-8d1e-4d86-9240-63e72f30c964','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:14:03','2026-03-02 00:14:03'),
(148,'App\\Models\\Country',3,'d1b1f901-4688-4ef4-ad23-48a09ee9062b','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:14:46','2026-03-02 00:14:46'),
(149,'App\\Models\\Country',4,'929e6588-cf31-4eda-834f-30df271934be','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:16:33','2026-03-02 00:16:33'),
(150,'App\\Models\\Country',5,'026bc486-1c99-41c0-8878-51360e2c17ba','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:17:11','2026-03-02 00:17:11'),
(151,'App\\Models\\Country',6,'c102520c-be3a-4cb4-946a-21692e93cf74','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:17:59','2026-03-02 00:17:59'),
(152,'App\\Models\\Country',7,'31d1c879-451c-4fed-843f-eafd8885faa1','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:18:33','2026-03-02 00:18:33'),
(153,'App\\Models\\Country',8,'f4bce974-1be9-476c-b7a6-d6cce93093e8','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:19:36','2026-03-02 00:19:36'),
(154,'App\\Models\\Country',9,'760567e2-07b4-4130-a887-db9e1f2cf205','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:19:59','2026-03-02 00:19:59'),
(155,'App\\Models\\Country',10,'48e8558a-797b-4c7e-b729-c170c20d791b','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:20:32','2026-03-02 00:20:32'),
(156,'App\\Models\\Country',11,'c4c1e56e-bb55-4c28-8ce3-b97cb7eec667','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:21:13','2026-03-02 00:21:13'),
(157,'App\\Models\\Country',12,'52fd878b-854e-4e85-8f1f-d9278bfef14d','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:21:39','2026-03-02 00:21:39'),
(158,'App\\Models\\Country',13,'caa9d5af-abc8-4b6d-a9f3-35c58c9b88ee','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:22:05','2026-03-02 00:22:05'),
(159,'App\\Models\\Country',14,'0a45d102-3512-4c9d-a2b3-c41cefbb0444','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:22:34','2026-03-02 00:22:34'),
(160,'App\\Models\\Country',15,'6ea93140-4abd-40a0-9e2a-63012548851c','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:23:00','2026-03-02 00:23:00'),
(161,'App\\Models\\Country',16,'6916eb1e-8d73-4e82-92bf-15d1648eb611','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:23:25','2026-03-02 00:23:25'),
(162,'App\\Models\\Country',17,'dae5d36a-20a1-4839-9774-db25719d0c26','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:23:54','2026-03-02 00:23:54'),
(163,'App\\Models\\Country',18,'b20adc39-49da-4171-8ded-cd3c16dd8312','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:24:18','2026-03-02 00:24:18'),
(164,'App\\Models\\Country',19,'b3ccbe6c-5f3f-45be-b27b-da99a05afd7c','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:24:51','2026-03-02 00:24:51'),
(165,'App\\Models\\Country',20,'38146c62-f040-4f38-8ca6-344ce512e74d','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:25:33','2026-03-02 00:25:33'),
(166,'App\\Models\\Country',21,'709ba031-df9a-423f-bd1b-823f47db6835','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:26:15','2026-03-02 00:26:15'),
(167,'App\\Models\\Country',22,'39fd5b91-84d6-4bfa-973d-f66e59a98f47','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:26:49','2026-03-02 00:26:49'),
(168,'App\\Models\\Country',23,'400f3a7b-bd1c-4f6b-bef9-84c6470a20ea','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:27:24','2026-03-02 00:27:24'),
(169,'App\\Models\\Country',24,'b0fe40d1-09ec-43e4-b7d5-b3c01d8b542f','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:27:59','2026-03-02 00:27:59'),
(170,'App\\Models\\Country',25,'27603340-fdeb-4907-8128-1fd3d1004ac2','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:28:24','2026-03-02 00:28:24'),
(171,'App\\Models\\Country',26,'3ab5b49c-ef23-4084-a4db-30228c4e0862','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:29:03','2026-03-02 00:29:03'),
(172,'App\\Models\\Country',27,'6d93520c-a09f-4575-99fd-e451e3a1bc1f','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:29:24','2026-03-02 00:29:24'),
(173,'App\\Models\\Country',28,'ce46e0e1-d15c-4635-951b-95cab08e58fd','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:30:02','2026-03-02 00:30:02'),
(174,'App\\Models\\Country',29,'8a2ae210-8bd3-46b0-be3f-bc527fa29f7a','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:30:31','2026-03-02 00:30:31'),
(175,'App\\Models\\Country',30,'8cf82311-79e4-40df-a813-ee5c50eebf84','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:30:56','2026-03-02 00:30:56'),
(176,'App\\Models\\Country',31,'81b11ab7-8733-4628-a261-b808816ace3b','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:31:17','2026-03-02 00:31:17'),
(177,'App\\Models\\Country',32,'888d0c51-6f9d-490c-a475-06b686a2bb4f','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:31:58','2026-03-02 00:31:58'),
(178,'App\\Models\\Country',33,'f3f284a3-e5d8-432b-abbc-6ca176179799','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:32:22','2026-03-02 00:32:22'),
(179,'App\\Models\\Country',34,'b2f42823-5ac4-4fab-b554-67745903dcc0','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:32:51','2026-03-02 00:32:51'),
(180,'App\\Models\\Country',35,'4f49184d-e96d-4036-b46c-6cd8613dae8f','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:33:16','2026-03-02 00:33:16'),
(181,'App\\Models\\Country',36,'20fef90f-1f09-4348-83c0-07d1223e10b0','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:33:44','2026-03-02 00:33:44'),
(182,'App\\Models\\Country',37,'880bf505-479e-43c4-8f28-9abcbf4a3b18','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:34:09','2026-03-02 00:34:09'),
(183,'App\\Models\\Country',38,'5a92667d-a838-4f49-b3d2-ade8840c8504','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:34:31','2026-03-02 00:34:31'),
(184,'App\\Models\\Country',39,'7ff1c7ed-e9b7-4386-bee9-b474462790f5','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:35:20','2026-03-02 00:35:20'),
(185,'App\\Models\\Country',40,'1f735075-f088-46a8-89aa-08eb02677564','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:35:42','2026-03-02 00:35:42'),
(186,'App\\Models\\Country',41,'34d8f1ce-4cb9-4c63-a9a9-7c1f60d61e8f','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:36:05','2026-03-02 00:36:05'),
(187,'App\\Models\\Country',42,'98b1f8f8-165c-45a7-a8af-849ad1b4020c','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:36:26','2026-03-02 00:36:26'),
(188,'App\\Models\\Country',43,'ec72a9f9-69b2-4d4a-a4e1-d8e0d4179979','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:36:51','2026-03-02 00:36:51'),
(189,'App\\Models\\Country',44,'ea9a0da0-5b74-4ffe-9a53-b67f10a60597','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:37:15','2026-03-02 00:37:15'),
(190,'App\\Models\\Country',45,'1bc040b5-9421-43a5-9140-0224a54efdc0','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:37:38','2026-03-02 00:37:38'),
(191,'App\\Models\\Country',46,'a70461bd-b7fc-4606-8529-fe8683845308','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:37:55','2026-03-02 00:37:55'),
(192,'App\\Models\\Country',47,'a72e914a-8107-4c51-8ae9-c470925f7e50','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:38:21','2026-03-02 00:38:21'),
(193,'App\\Models\\Country',1,'7362caf0-7c05-4356-a725-856e96836c46','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 00:39:01','2026-03-02 00:39:01'),
(194,'App\\Models\\Country',48,'f2338805-e1fd-402d-9fea-b79028a8bccb','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:39:04','2026-03-02 11:39:04'),
(195,'App\\Models\\Country',49,'7f21109d-2517-456c-a360-42c980f9b2cf','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:40:11','2026-03-02 11:40:11'),
(196,'App\\Models\\Country',50,'59f3c6ab-5e7d-4fd4-b90f-ace12bbdd790','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:41:04','2026-03-02 11:41:04'),
(197,'App\\Models\\Country',51,'beb5b589-8e62-4a73-af6d-4561887ca3c9','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:41:58','2026-03-02 11:41:58'),
(198,'App\\Models\\Country',52,'5ec2c089-1cc0-4d41-ba95-34a4ec492fa6','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:44:10','2026-03-02 11:44:10'),
(199,'App\\Models\\Country',53,'26548b3e-e30d-4dd6-af6f-936895fceda7','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:44:31','2026-03-02 11:44:31'),
(200,'App\\Models\\Country',54,'1f2ef867-17cc-4970-8a32-7d98eed8e96a','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:45:14','2026-03-02 11:45:14'),
(201,'App\\Models\\Country',55,'7d854455-fa05-4cac-902a-742381aacd29','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:45:39','2026-03-02 11:45:39'),
(202,'App\\Models\\Country',56,'8f9b6ce9-4046-4110-b6ec-e758128854a2','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:46:08','2026-03-02 11:46:08'),
(203,'App\\Models\\Country',57,'4a2ce919-aec9-4134-85fa-20451084aab2','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:46:38','2026-03-02 11:46:38'),
(204,'App\\Models\\Country',58,'3ae72e0b-d1ea-48a6-8f8d-cf8eed7ce5d7','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:46:58','2026-03-02 11:46:58'),
(205,'App\\Models\\Country',59,'01d455b4-5b9c-4984-87d3-0ddcadbf3f88','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:47:28','2026-03-02 11:47:28'),
(206,'App\\Models\\Country',60,'b4842b9f-1d3d-4515-9c2a-e817ffbcdd4b','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:48:35','2026-03-02 11:48:35'),
(207,'App\\Models\\Country',61,'c7ed1319-b105-467f-85b2-070e82f9cd73','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:49:01','2026-03-02 11:49:01'),
(208,'App\\Models\\Country',62,'e64b7be0-2d7e-4eb7-a620-ff812f4d51d3','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:49:30','2026-03-02 11:49:30'),
(209,'App\\Models\\Country',63,'e82d281e-5eaf-4631-b4ee-43a3603fb88f','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:50:10','2026-03-02 11:50:10'),
(210,'App\\Models\\Country',64,'46d7558a-e9ef-4d87-bf20-58d28824effe','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:50:40','2026-03-02 11:50:40'),
(211,'App\\Models\\Country',65,'164351f7-28c0-44db-95c5-dff72aa9984a','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:51:01','2026-03-02 11:51:01'),
(212,'App\\Models\\Country',66,'87bfaa2b-928d-40cf-96da-408853702057','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:54:15','2026-03-02 11:54:15'),
(213,'App\\Models\\Country',67,'1d97b721-b45d-443f-9b63-709f13cb0b58','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:55:26','2026-03-02 11:55:26'),
(214,'App\\Models\\Country',68,'9c75c19a-7803-4c3b-8902-5ce8b001b78f','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:56:10','2026-03-02 11:56:10'),
(215,'App\\Models\\Country',69,'adfcdedb-3729-4eab-bbac-1e31bbb27e74','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:56:33','2026-03-02 11:56:33'),
(216,'App\\Models\\Country',70,'a184e10e-e33b-47b8-8ab1-5c23cba68beb','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:57:28','2026-03-02 11:57:28'),
(217,'App\\Models\\Country',71,'ef857117-4b87-4b46-9ec8-11d8e974f675','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:57:50','2026-03-02 11:57:50'),
(218,'App\\Models\\Country',72,'d08d4dd8-bc02-4644-b6b7-91155ff48faa','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:59:12','2026-03-02 11:59:12'),
(219,'App\\Models\\Country',73,'7eb9f5e8-b773-460f-8f61-e92bcbc0aabd','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 11:59:35','2026-03-02 11:59:35'),
(220,'App\\Models\\Country',74,'43ed308b-a451-4c5e-8c56-e10a71e391da','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:00:23','2026-03-02 12:00:23'),
(221,'App\\Models\\Country',75,'95d8035d-9909-426c-b69c-53da88eea3e0','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:01:49','2026-03-02 12:01:49'),
(222,'App\\Models\\Country',76,'f4e520d7-e131-42d8-aeb0-8abe15386b73','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:02:15','2026-03-02 12:02:15'),
(223,'App\\Models\\Country',77,'f748f64f-4916-4a55-805c-5539f5f5bdf8','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:02:45','2026-03-02 12:02:45'),
(224,'App\\Models\\Country',78,'20f36455-8ce4-40da-a078-7f344259135e','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:03:10','2026-03-02 12:03:10'),
(225,'App\\Models\\Country',79,'802bd492-b609-47a8-ae3f-aead0f9b0c11','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:03:34','2026-03-02 12:03:34'),
(226,'App\\Models\\Country',80,'119d2ad7-6e0f-4276-ac10-b778ad6ed6a9','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:04:01','2026-03-02 12:04:01'),
(227,'App\\Models\\Country',81,'2d587128-2f1c-43fa-8ae1-32bd74749157','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:05:32','2026-03-02 12:05:32'),
(228,'App\\Models\\Country',82,'ce00fa94-aee6-488a-ab38-797a2e301b43','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:06:49','2026-03-02 12:06:49'),
(229,'App\\Models\\Country',83,'f39c54ad-54ea-47f6-a87a-bed7513405e2','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:08:32','2026-03-02 12:08:32'),
(230,'App\\Models\\Country',84,'831d235e-fc3c-4e73-9650-b9ad058b1ac5','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:08:54','2026-03-02 12:08:54'),
(231,'App\\Models\\Country',85,'8aa96581-a670-42e4-a5c7-382455afdaa8','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:09:25','2026-03-02 12:09:25'),
(232,'App\\Models\\Country',86,'9e890eaf-b57b-4273-b24d-1103ed8466b1','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:10:10','2026-03-02 12:10:10'),
(233,'App\\Models\\Country',87,'3be805d2-1d46-4aa9-8b53-dbbc2fb44e58','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:13:17','2026-03-02 12:13:17'),
(234,'App\\Models\\Country',88,'69607da0-a2f7-4724-9b35-73b5e2aa5f36','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:15:00','2026-03-02 12:15:00'),
(235,'App\\Models\\Country',89,'480b399f-7b09-48a4-8ff2-0158071f0daa','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:15:45','2026-03-02 12:15:45'),
(236,'App\\Models\\Country',90,'0f58cd26-1379-41a7-b3b9-fb16698a7ea6','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:16:09','2026-03-02 12:16:09'),
(237,'App\\Models\\Country',91,'8fa8d61d-fde9-4144-9b35-781b7a28273f','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:16:51','2026-03-02 12:16:51'),
(238,'App\\Models\\Country',92,'46d9668f-fabb-4d68-99fc-72f23be778be','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:17:24','2026-03-02 12:17:24'),
(239,'App\\Models\\Country',93,'9790c9a1-d860-48c2-9a4e-06e5c244e5ce','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:18:02','2026-03-02 12:18:02'),
(240,'App\\Models\\Country',94,'dab029b9-d621-410f-b91a-1508ca36cc5c','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:18:27','2026-03-02 12:18:27'),
(241,'App\\Models\\Country',95,'ac562a46-f3ed-4d5d-86c2-058fe6a39340','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:20:25','2026-03-02 12:20:25'),
(242,'App\\Models\\Country',96,'def839f9-09e2-406a-a7d8-da8f782eb1af','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:20:53','2026-03-02 12:20:53'),
(243,'App\\Models\\Country',97,'03bb9247-626e-4a5b-9235-4d5055d281c7','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:21:17','2026-03-02 12:21:17'),
(244,'App\\Models\\Country',98,'3fd205f7-8954-4318-bab6-4952494076d1','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:21:41','2026-03-02 12:21:41'),
(245,'App\\Models\\Country',99,'8f2932d7-dd4a-4ca5-aaf5-c4773af58c93','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:22:22','2026-03-02 12:22:22'),
(246,'App\\Models\\Country',100,'4c29343d-8a7d-4173-bd58-447c31cd2393','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:23:08','2026-03-02 12:23:08'),
(247,'App\\Models\\Country',101,'afe4eb74-9b32-4ab8-bb98-64dbdde86e32','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:24:02','2026-03-02 12:24:02'),
(248,'App\\Models\\Country',102,'f899db9f-fe19-4638-a649-b29e1b171c6b','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:27:34','2026-03-02 12:27:34'),
(249,'App\\Models\\Country',103,'762ca044-51ba-4e2d-b109-ed9554579c87','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:28:00','2026-03-02 12:28:00'),
(250,'App\\Models\\Country',104,'f8ed96d3-2634-4a80-8c24-3dccdd5f40d1','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:28:28','2026-03-02 12:28:28'),
(251,'App\\Models\\Country',105,'e897029f-00dd-4d62-9ed1-75820957972a','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:29:04','2026-03-02 12:29:04'),
(252,'App\\Models\\Country',106,'3d6fd8f6-eadb-44ca-af3c-efe885cb76a0','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:30:03','2026-03-02 12:30:03'),
(253,'App\\Models\\Country',107,'c3b7f5bf-3380-462c-923d-1ed501062553','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:30:42','2026-03-02 12:30:42'),
(254,'App\\Models\\Country',108,'1f6c1c5f-c9ff-43f3-ab7a-2cf1ad1e3823','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:31:08','2026-03-02 12:31:08'),
(255,'App\\Models\\Country',109,'7c25bc5d-4b35-4bb1-85bc-ab3ab0d3a479','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:31:39','2026-03-02 12:31:39'),
(256,'App\\Models\\Country',110,'1ae207f6-5e8f-43b2-ae78-22a71fee753c','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:32:15','2026-03-02 12:32:15'),
(257,'App\\Models\\Country',111,'06e9802e-44c9-4562-9702-c67fbd6cdeab','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:32:43','2026-03-02 12:32:43'),
(258,'App\\Models\\Country',112,'05534f75-7e9f-491f-b0b4-d98b329d2798','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:33:10','2026-03-02 12:33:10'),
(259,'App\\Models\\Country',113,'ffaadaef-bc05-4fdb-ac01-d6c8a7cc1261','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:33:32','2026-03-02 12:33:32'),
(260,'App\\Models\\Country',114,'b866a085-f650-4057-a7ad-ed23135c0036','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:34:01','2026-03-02 12:34:01'),
(261,'App\\Models\\Country',115,'add055f0-38a5-4fd1-8efd-e70b0fc2530c','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:34:22','2026-03-02 12:34:22'),
(262,'App\\Models\\Country',116,'92258451-cbb3-4c6b-af67-c7928cb9d8c6','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:35:42','2026-03-02 12:35:42'),
(263,'App\\Models\\Country',117,'efdd9636-9f3a-4d60-ba67-91214f109af5','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:36:05','2026-03-02 12:36:05'),
(264,'App\\Models\\Country',118,'c130b6c3-05a8-4bab-8b65-c2f0e823ba7f','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:36:30','2026-03-02 12:36:30'),
(265,'App\\Models\\Country',119,'6d1323ad-7257-4eb3-b65d-bf7bf40ec080','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:36:53','2026-03-02 12:36:53'),
(266,'App\\Models\\Country',120,'f70bac9a-5f35-4e34-9b1c-35589e986271','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:37:14','2026-03-02 12:37:14'),
(267,'App\\Models\\Country',121,'db14a6ce-64a0-45c5-9694-44558c534fbf','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:37:36','2026-03-02 12:37:36'),
(268,'App\\Models\\Country',122,'136e6d8b-f2c7-484b-aa3b-4bcf8448014f','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:39:39','2026-03-02 12:39:39'),
(269,'App\\Models\\Country',123,'3df08bc9-3038-4b99-9123-12d7bfacbacb','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:40:02','2026-03-02 12:40:02'),
(270,'App\\Models\\Country',124,'aa413648-fc9f-46eb-af1a-ef784510f944','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:40:28','2026-03-02 12:40:28'),
(271,'App\\Models\\Country',125,'aace3c7e-5075-4ccd-8d69-3e0bac1daee4','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:40:54','2026-03-02 12:40:54'),
(272,'App\\Models\\Country',126,'2b68d05f-bb3b-4799-a842-d825c98da0ce','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:41:26','2026-03-02 12:41:26'),
(273,'App\\Models\\Country',127,'f169af2c-92a3-4c91-92da-f7d67bafd86d','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:41:53','2026-03-02 12:41:53'),
(274,'App\\Models\\Country',128,'50a9cfbc-9d41-4f84-be55-52a7ef6b00e1','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:42:27','2026-03-02 12:42:27'),
(275,'App\\Models\\Country',129,'372bf999-71a2-4337-9b89-fed87d2d47a3','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:45:01','2026-03-02 12:45:01'),
(276,'App\\Models\\Country',130,'c0cc79b4-1a39-4eba-a8de-873f1656f88c','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:45:27','2026-03-02 12:45:27'),
(277,'App\\Models\\Country',131,'5ec85e9e-32ab-4430-b235-c4a768cd521a','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:46:55','2026-03-02 12:46:55'),
(278,'App\\Models\\Country',132,'5bb0736c-ad22-4adc-b27a-400fd57f2ac7','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:47:38','2026-03-02 12:47:38'),
(279,'App\\Models\\Country',133,'47fa60aa-c54a-45dd-90ea-f2cc296cb290','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:48:00','2026-03-02 12:48:00'),
(280,'App\\Models\\Country',134,'542dddbb-17c8-4dc9-bbad-ba64fc50df69','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:48:30','2026-03-02 12:48:30'),
(281,'App\\Models\\Country',135,'6778b18a-ea3e-47d3-b2b7-1ce3f8383a12','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:48:54','2026-03-02 12:48:54'),
(282,'App\\Models\\Country',136,'1793e93c-61c2-4c7d-a6bc-4ce16889215c','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:49:24','2026-03-02 12:49:24'),
(283,'App\\Models\\Country',137,'36a14b16-c8d4-4152-a2c3-4fa0cfa42186','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:49:47','2026-03-02 12:49:47'),
(284,'App\\Models\\Country',138,'1e0a368b-d244-49ee-9905-eb2df8a77aac','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:50:11','2026-03-02 12:50:11'),
(285,'App\\Models\\Country',139,'4e3985fb-8f3b-464b-9acc-68c3a213c4a1','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:50:38','2026-03-02 12:50:38'),
(286,'App\\Models\\Country',140,'c9c6f153-9978-4c54-8ca9-29d69dd4a386','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:52:32','2026-03-02 12:52:32'),
(287,'App\\Models\\Country',141,'f2841438-97b0-4bc8-b157-15c0bd709d08','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:54:59','2026-03-02 12:54:59'),
(288,'App\\Models\\Country',142,'e715407b-f28b-44a9-b264-6c537508a21e','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:59:23','2026-03-02 12:59:23'),
(289,'App\\Models\\Country',143,'beb85dba-c81a-47a6-8dcf-ad664282fdae','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 12:59:44','2026-03-02 12:59:44'),
(290,'App\\Models\\Country',144,'f98b8c7e-3a95-4c79-bc5c-2a750d6fcb37','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:00:15','2026-03-02 13:00:15'),
(291,'App\\Models\\Country',145,'f37fb186-1945-4c4d-b374-df15fd9e0d7d','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:00:36','2026-03-02 13:00:36'),
(292,'App\\Models\\Country',146,'5d07beb6-8d47-41a5-819f-158c5458b685','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:01:00','2026-03-02 13:01:00'),
(293,'App\\Models\\Country',147,'d8bfef83-03dd-4405-ac78-54f1d4842635','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:02:53','2026-03-02 13:02:53'),
(294,'App\\Models\\Country',148,'eb20b311-b847-4ea8-aa21-467e97df797d','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:05:00','2026-03-02 13:05:00'),
(295,'App\\Models\\Country',149,'a291e59e-76be-49d3-9fb1-0ff244ee5587','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:05:24','2026-03-02 13:05:24'),
(296,'App\\Models\\Country',150,'5795d13d-8cf9-4017-891d-98a07cf1ba57','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:05:48','2026-03-02 13:05:48'),
(297,'App\\Models\\Country',151,'5cc20821-4b4c-467d-a9ec-f44194922c22','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:06:11','2026-03-02 13:06:11'),
(298,'App\\Models\\Country',152,'091cb2ef-76f1-4c5e-9b08-dc040393034b','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:07:50','2026-03-02 13:07:50'),
(299,'App\\Models\\Country',153,'6e247e66-91ad-4e4f-8219-949f112a66a7','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:08:29','2026-03-02 13:08:29'),
(300,'App\\Models\\Country',154,'7097cbef-d05a-4e49-9c52-f3e7f056da7e','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:08:50','2026-03-02 13:08:50'),
(301,'App\\Models\\Country',155,'d743f170-5667-4518-a74b-821f121a2b53','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:09:15','2026-03-02 13:09:15'),
(302,'App\\Models\\Country',156,'d47dcec3-ffda-4949-a77f-918d99d267c8','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:09:53','2026-03-02 13:09:53'),
(303,'App\\Models\\Country',157,'fe5cfe39-689a-4115-8be2-64bc46875001','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:10:14','2026-03-02 13:10:14'),
(304,'App\\Models\\Country',158,'7a479ccc-c3da-4075-b163-183638c5c7ff','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:10:45','2026-03-02 13:10:45'),
(305,'App\\Models\\Country',159,'3fe63206-6f90-4336-b65f-f471c6c78946','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:11:21','2026-03-02 13:11:21'),
(306,'App\\Models\\Country',160,'13e86d35-bc80-461c-bf56-58be492efd8f','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:11:45','2026-03-02 13:11:45'),
(307,'App\\Models\\Country',161,'a566e0ea-4213-4b90-99b9-bbf589fe1346','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:12:08','2026-03-02 13:12:08'),
(308,'App\\Models\\Country',162,'a7adabf6-20d0-43e8-8bd7-b62db64f2158','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:13:09','2026-03-02 13:13:09'),
(309,'App\\Models\\Country',163,'8479a9b2-c0a1-4866-afd5-378170df2b84','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:13:30','2026-03-02 13:13:30'),
(310,'App\\Models\\Country',164,'db5d33d4-579c-465e-8468-fc398663a0c9','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:13:59','2026-03-02 13:13:59'),
(311,'App\\Models\\Country',165,'84637bd8-c666-4183-b6f4-bb52623e9a32','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:14:27','2026-03-02 13:14:27'),
(312,'App\\Models\\Country',166,'bdf530f0-3aba-46cf-aa71-7cb742e48cfd','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:14:57','2026-03-02 13:14:57'),
(313,'App\\Models\\Country',167,'1658bc29-2769-4a88-bdfe-e650516d7180','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:15:22','2026-03-02 13:15:22'),
(314,'App\\Models\\Country',168,'f20bc789-2eee-4415-9211-afe7b81cebb3','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:15:47','2026-03-02 13:15:47'),
(315,'App\\Models\\Country',169,'ba62b82a-0470-418d-827b-27613b79d802','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:16:08','2026-03-02 13:16:08'),
(316,'App\\Models\\Country',170,'2fce4842-6918-4d05-ad63-3772090abbb5','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:17:31','2026-03-02 13:17:31'),
(317,'App\\Models\\Country',171,'2a4197a5-7616-449f-a15f-bec2703a30a7','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:17:50','2026-03-02 13:17:50'),
(318,'App\\Models\\Country',172,'9ecb1d08-d7c8-499f-8f24-5652f5c3f893','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:18:10','2026-03-02 13:18:10'),
(319,'App\\Models\\Country',173,'040f89e1-4052-46d8-aa9d-63016672fa1f','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:18:30','2026-03-02 13:18:30'),
(320,'App\\Models\\Country',174,'cb0a06fd-73ef-44d8-aaa5-bf036e0b8c62','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:18:49','2026-03-02 13:18:49'),
(321,'App\\Models\\Country',175,'e36ee45e-aaf0-44f9-a3df-0d16bbdc0376','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:19:10','2026-03-02 13:19:10'),
(322,'App\\Models\\Country',176,'8141b93e-7970-4c9a-a73a-db406eb462e3','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:19:30','2026-03-02 13:19:30'),
(323,'App\\Models\\Country',177,'a341b1a9-c671-4351-939c-0cb9764d9961','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:19:48','2026-03-02 13:19:48'),
(324,'App\\Models\\Country',178,'b145c6ec-3f18-42dc-bb7c-0576949603c8','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:20:15','2026-03-02 13:20:15'),
(325,'App\\Models\\Country',179,'8bf406b0-7ffc-4da8-ba0e-0cde73ddbd86','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:20:36','2026-03-02 13:20:36'),
(326,'App\\Models\\Country',180,'19d62a24-32c3-4094-83e0-5833d0d3195d','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:20:58','2026-03-02 13:20:58'),
(327,'App\\Models\\Country',181,'82887126-aa0a-46c7-bd4b-20d0ae4b8490','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:21:19','2026-03-02 13:21:19'),
(328,'App\\Models\\Country',182,'dcc193ba-9d40-4d2b-aade-0ad16e5a29f9','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:21:43','2026-03-02 13:21:43'),
(329,'App\\Models\\Country',183,'7f459a4e-37a9-48e3-9f8e-b22d7019e782','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:22:07','2026-03-02 13:22:07'),
(330,'App\\Models\\Country',184,'11ea06d6-a688-43fb-b0f4-b823508a7b10','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:22:29','2026-03-02 13:22:29'),
(331,'App\\Models\\Country',185,'3383ea14-396d-4251-a2d2-0ac8800803d6','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:22:47','2026-03-02 13:22:47'),
(332,'App\\Models\\Country',186,'7dac8167-ff35-44fc-a08d-55998c7e13b4','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:23:02','2026-03-02 13:23:02'),
(333,'App\\Models\\Country',187,'5af8404d-04d0-401e-b18f-1378555984b2','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:23:55','2026-03-02 13:23:55'),
(334,'App\\Models\\Country',188,'878c3aed-eb68-4adf-b55e-03e2b060474a','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:24:17','2026-03-02 13:24:17'),
(335,'App\\Models\\Country',189,'46102c15-e31e-4db4-af53-ac9aeb9c9446','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:24:34','2026-03-02 13:24:34'),
(336,'App\\Models\\Country',190,'50d1fef7-5754-408d-97f3-1df6b744c147','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:24:56','2026-03-02 13:24:56'),
(337,'App\\Models\\Country',191,'4d17bfeb-6843-4459-bbec-bc169ef25560','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:25:16','2026-03-02 13:25:16'),
(338,'App\\Models\\Country',192,'7c624944-454c-4727-ac1e-897eb255cbd9','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:25:40','2026-03-02 13:25:40'),
(339,'App\\Models\\Country',193,'1f47f229-a752-4270-a3b1-735b32a7cdaa','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:25:59','2026-03-02 13:25:59'),
(340,'App\\Models\\Country',194,'8bbeaa39-dfc7-4770-8126-b7c2cc339e63','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:26:41','2026-03-02 13:26:41'),
(341,'App\\Models\\Country',195,'f502f435-7ef9-429a-a6d3-0dbb801c2c02','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-02 13:27:26','2026-03-02 13:27:26'),
(346,'App\\Models\\Category',17,'f49c5431-26d0-4e44-a0fe-eeb35f56c921','categories','Frame 1321314945 (1)','Frame-1321314945-(1).png','image/png','public','public',1323,'[]','[]','[]','[]',1,'2026-03-03 01:21:20','2026-03-03 01:21:20'),
(347,'App\\Models\\Country',196,'969c1bee-c2cb-478a-ac42-cbf8fdc16463','countries','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000','pngtree-saudi-arab-flag-background-independence-day-picture-image_1220000.png','image/png','public','public',147753,'[]','[]','[]','[]',1,'2026-03-04 01:12:34','2026-03-04 01:12:34'),
(348,'App\\Models\\Institute',18,'74551c7f-e219-4d26-a432-c3c0362236d2','main_image','825_585_smapse-es-english-language-school-v-londone-12','825_585_smapse-es-english-language-school-v-londone-12.png','image/jpeg','public','public',125135,'[]','[]','[]','[]',1,'2026-03-07 14:04:04','2026-03-07 14:04:04'),
(349,'App\\Models\\Institute',18,NULL,'galary','3RQUH6tntlq0XcwrHnVfCiaAsyL8QDGm5pDSjhyF.jpg','3RQUH6tntlq0XcwrHnVfCiaAsyL8QDGm5pDSjhyF.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(350,'App\\Models\\Institute',18,NULL,'galary','bAAGqqMFgYtV9jY8OizzgUPLZxAOczRnIRZf4JTp.jpg','bAAGqqMFgYtV9jY8OizzgUPLZxAOczRnIRZf4JTp.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(351,'App\\Models\\Institute',18,NULL,'galary','t7j3hpS7O8rmjXMQH1adkT7DdnF0vS5I2n31IYA5.jpg','t7j3hpS7O8rmjXMQH1adkT7DdnF0vS5I2n31IYA5.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(352,'App\\Models\\Institute',19,'c2dffb8f-f7bd-463b-8e92-030bdfafe48d','main_image','bayswater-bournemouth_17327266961078','bayswater-bournemouth_17327266961078.png','image/webp','public','public',64100,'[]','[]','[]','[]',1,'2026-03-08 15:13:42','2026-03-08 15:13:42'),
(353,'App\\Models\\Institute',19,NULL,'galary','5JWYYAjSWDwhzOpfSvCLoM8ZEMrLp3gGNuX8KtXB.jpg','5JWYYAjSWDwhzOpfSvCLoM8ZEMrLp3gGNuX8KtXB.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,'2026-03-08 15:39:29','2026-03-08 15:39:29'),
(354,'App\\Models\\Institute',19,NULL,'galary','eiYujn7ri54rWREVGldgERpf4MYgPtzCYFAmh5TZ.jpg','eiYujn7ri54rWREVGldgERpf4MYgPtzCYFAmh5TZ.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,'2026-03-08 15:39:29','2026-03-08 15:39:29'),
(355,'App\\Models\\Institute',19,NULL,'galary','qsHR6YSmg6lpHxJbUBroZ5HZCEERYjoPg5cCsrra.jpg','qsHR6YSmg6lpHxJbUBroZ5HZCEERYjoPg5cCsrra.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,'2026-03-08 15:39:31','2026-03-08 15:39:31'),
(356,'App\\Models\\Institute',20,'7729cdb8-166d-4cd8-9a51-475c08690bb8','main_image','unnamed','unnamed.png','image/webp','public','public',62308,'[]','[]','[]','[]',1,'2026-03-08 16:04:29','2026-03-08 16:04:29'),
(357,'App\\Models\\Institute',20,NULL,'galary','AzRzfFz2Rz2Ip4IFohfIjG8ZgkUKOOStojrkjxre.webp','AzRzfFz2Rz2Ip4IFohfIjG8ZgkUKOOStojrkjxre.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(358,'App\\Models\\Institute',20,NULL,'galary','2Bt7KOdLiqFr1ssXKEssaqdjKjESfyxTUsheArgN.webp','2Bt7KOdLiqFr1ssXKEssaqdjKjESfyxTUsheArgN.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(359,'App\\Models\\Institute',20,NULL,'galary','RymRIvjZCxNesWCbYtb5MAmnKp4HPYWI4bq7GJj4.webp','RymRIvjZCxNesWCbYtb5MAmnKp4HPYWI4bq7GJj4.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(360,'App\\Models\\Institute',20,NULL,'galary','WPb6Ji3oIyLy1qs0xX2uFm7xb3OpdSVQq5gN6qyI.webp','WPb6Ji3oIyLy1qs0xX2uFm7xb3OpdSVQq5gN6qyI.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(361,'App\\Models\\Institute',21,'f405797b-5153-4dbd-b776-ad4f7d0d2aa6','main_image','Time4London_logo_T4L-Primary_Logo-1-1536x523','Time4London_logo_T4L-Primary_Logo-1-1536x523.png','image/webp','public','public',36902,'[]','[]','[]','[]',1,'2026-03-09 02:11:53','2026-03-09 02:11:53'),
(362,'App\\Models\\Institute',21,NULL,'galary','S50IJex8Hooqkp6Z6DJCvEfQT8GhO9i9z0DpQQXp.jpg','S50IJex8Hooqkp6Z6DJCvEfQT8GhO9i9z0DpQQXp.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(363,'App\\Models\\Institute',21,NULL,'galary','Tia40ikqCgK4gJHQ4N7D5KlyedSVszt3RyQzguan.webp','Tia40ikqCgK4gJHQ4N7D5KlyedSVszt3RyQzguan.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(364,'App\\Models\\Institute',21,NULL,'galary','KaHW73vDX7V7HOzrfAilwiy19MHk2XwSbgwz69gX.webp','KaHW73vDX7V7HOzrfAilwiy19MHk2XwSbgwz69gX.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(365,'App\\Models\\Institute',21,NULL,'galary','U1sXvOzzD09VcauQrPNx3sqTbLiDeqJ4zDXgm6z7.webp','U1sXvOzzD09VcauQrPNx3sqTbLiDeqJ4zDXgm6z7.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(366,'App\\Models\\Institute',22,'d789d80a-ab85-4c85-a90b-811f512fee32','main_image','lsi---language-studies-international-brighton_1739369077438','lsi---language-studies-international-brighton_1739369077438.png','image/webp','public','public',101816,'[]','[]','[]','[]',1,'2026-03-09 02:34:25','2026-03-09 02:34:25'),
(367,'App\\Models\\Institute',22,NULL,'galary','GVnVSZvt7iEEHNs4bqSyIlmE6HvlLmnBfkYNUPQy.jpg','GVnVSZvt7iEEHNs4bqSyIlmE6HvlLmnBfkYNUPQy.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(368,'App\\Models\\Institute',22,NULL,'galary','WmpMIs45JKcfZeNT8UWpA3vO5DxEYmAYcZvo1mFE.jpg','WmpMIs45JKcfZeNT8UWpA3vO5DxEYmAYcZvo1mFE.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(369,'App\\Models\\Institute',22,NULL,'galary','XznobEkZJ8uH5gLaOiHSpLjYsJ5mlhbOSSReqjAL.webp','XznobEkZJ8uH5gLaOiHSpLjYsJ5mlhbOSSReqjAL.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(370,'App\\Models\\Institute',22,NULL,'galary','8VC1SUw70g5gp2zAHbgspmxHYqYIt8o9fiUm03yA.webp','8VC1SUw70g5gp2zAHbgspmxHYqYIt8o9fiUm03yA.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(371,'App\\Models\\Institute',22,NULL,'galary','cYoEUEtWn8XzqlZPuvpUFneqS9EI2WfaUceicY0U.webp','cYoEUEtWn8XzqlZPuvpUFneqS9EI2WfaUceicY0U.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(372,'App\\Models\\Institute',23,'a183769b-4089-4187-9f29-0f687440bc7d','main_image','IH London Classic','IH-London-Classic.png','image/webp','public','public',1836,'[]','[]','[]','[]',1,'2026-03-09 02:50:01','2026-03-09 02:50:01'),
(373,'App\\Models\\Institute',23,NULL,'galary','JhTMbbQGPbXIWfwB4Z7PrOYM2ggVnnsIvGx3UWKR.webp','JhTMbbQGPbXIWfwB4Z7PrOYM2ggVnnsIvGx3UWKR.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(374,'App\\Models\\Institute',23,NULL,'galary','jrdweMnmL4ZejvCkVzCxlBuAXIryupPHNVxu4wt7.webp','jrdweMnmL4ZejvCkVzCxlBuAXIryupPHNVxu4wt7.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(375,'App\\Models\\Institute',24,'01a0968e-6d73-441b-8a4f-b1037f75fd5b','main_image','c36a7971-7d3a-460b-a90b-351f2c0a729b','c36a7971-7d3a-460b-a90b-351f2c0a729b.png','image/webp','public','public',80712,'[]','[]','[]','[]',1,'2026-03-09 03:09:24','2026-03-09 03:09:24'),
(376,'App\\Models\\Institute',24,NULL,'galary','vDDG40TuFlTD3BEOeKVgbAFqSKWt2WNBaOsBKE0X.webp','vDDG40TuFlTD3BEOeKVgbAFqSKWt2WNBaOsBKE0X.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(377,'App\\Models\\Institute',24,NULL,'galary','JXeO6FCiAAwnYSceYgwI5YiYnH36yAoM9fg2514X.webp','JXeO6FCiAAwnYSceYgwI5YiYnH36yAoM9fg2514X.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(378,'App\\Models\\Institute',24,NULL,'galary','c6IH8p3WTRdqB6uAXyRi7Ix3l78Lb0yImSOS1rRg.webp','c6IH8p3WTRdqB6uAXyRi7Ix3l78Lb0yImSOS1rRg.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(379,'App\\Models\\Institute',24,NULL,'galary','HHyn5AOmuxqkoLiivBJJq2MppkcrEPdAtU6gXjFY.webp','HHyn5AOmuxqkoLiivBJJq2MppkcrEPdAtU6gXjFY.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(380,'App\\Models\\Institute',25,'5c980f08-42f4-4e24-8fbd-3594dea95d5d','main_image','16158257281','16158257281.png','image/png','public','public',364377,'[]','[]','[]','[]',1,'2026-03-09 03:27:17','2026-03-09 03:27:17'),
(381,'App\\Models\\Institute',25,NULL,'galary','Hxk6gg0MfumjwLrY7GLcQZH6HINqICsXJxh4lF7m.png','Hxk6gg0MfumjwLrY7GLcQZH6HINqICsXJxh4lF7m.png',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(382,'App\\Models\\Institute',25,NULL,'galary','Wskf84UAZTHka5VYZYsTNzotJEWswa8RRGajr5qH.png','Wskf84UAZTHka5VYZYsTNzotJEWswa8RRGajr5qH.png',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(383,'App\\Models\\Institute',25,NULL,'galary','y1UUlIJmoTn9h5gelQi4rMRagBB0l9QzelXAWJIU.png','y1UUlIJmoTn9h5gelQi4rMRagBB0l9QzelXAWJIU.png',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(384,'App\\Models\\Institute',25,NULL,'galary','JwrSBIjuQxCLjdVmnjSlsj12BdxrzMx3PIKR6g9g.png','JwrSBIjuQxCLjdVmnjSlsj12BdxrzMx3PIKR6g9g.png',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(385,'App\\Models\\Institute',26,'be53bdf7-f40b-47dc-b1be-2f2a2be85641','main_image','manchester-campus-outdoors-may-2021-2','manchester-campus-outdoors-may-2021-2.png','image/png','public','public',1612579,'[]','[]','[]','[]',1,'2026-03-09 03:50:33','2026-03-09 03:50:33'),
(386,'App\\Models\\Institute',26,NULL,'galary','gZ3s5zZDOHXA3qypxD1IwY0NPiMXmXUrmr8Z9iyc.webp','gZ3s5zZDOHXA3qypxD1IwY0NPiMXmXUrmr8Z9iyc.webp',NULL,'public',NULL,45,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(387,'App\\Models\\Institute',27,'a5d9875e-2d3c-4609-980d-c9cc7d2510b5','main_image','298828393_450388153769320_2061562752107954893_n','298828393_450388153769320_2061562752107954893_n.png','image/png','public','public',53808,'[]','[]','[]','[]',1,'2026-03-09 13:08:05','2026-03-09 13:08:05'),
(388,'App\\Models\\Institute',27,NULL,'galary','W6SEhtoa5Xe3FTmOctzboq4HVpVO6zpfYXb7eJAO.png','W6SEhtoa5Xe3FTmOctzboq4HVpVO6zpfYXb7eJAO.png',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(389,'App\\Models\\Institute',27,NULL,'galary','u4WZpErSWHRpPKupIC8qdCIiFcuWYQ9xyL0MlrgN.jpg','u4WZpErSWHRpPKupIC8qdCIiFcuWYQ9xyL0MlrgN.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(390,'App\\Models\\Institute',27,NULL,'galary','pVzIzZstWjpYMp4kyZupPJ1VwgoEN4rtztySACsW.jpg','pVzIzZstWjpYMp4kyZupPJ1VwgoEN4rtztySACsW.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(391,'App\\Models\\Institute',28,'0071ce1c-5848-428c-bb24-63e2f5f4237c','main_image','QpptZ5WFy1hK0Tcjx7DzvX8x3hGRbNVhgtxzJmO3','QpptZ5WFy1hK0Tcjx7DzvX8x3hGRbNVhgtxzJmO3.png','image/jpeg','public','public',58287,'[]','[]','[]','[]',1,'2026-03-09 14:01:49','2026-03-09 14:01:49'),
(392,'App\\Models\\Institute',28,NULL,'galary','lEWs6VGO00vBGrAZnv774QsKs2u14dwmrDvpnazi.jpg','lEWs6VGO00vBGrAZnv774QsKs2u14dwmrDvpnazi.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(393,'App\\Models\\Institute',28,NULL,'galary','8THgUR83VfUAOJUjYh54rwQdwNZYCpAK0eJlnaZn.jpg','8THgUR83VfUAOJUjYh54rwQdwNZYCpAK0eJlnaZn.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(394,'App\\Models\\Institute',28,NULL,'galary','Dv3fNDEHOycOWe2h8nw8M1D88NDK35ES80adeC55.jpg','Dv3fNDEHOycOWe2h8nw8M1D88NDK35ES80adeC55.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(395,'App\\Models\\Institute',29,'f25b6acb-a5f9-4498-9647-816fb0abdbcb','main_image','rz4d57LsgHxmvdb7Q16KWJEcQ1bPdOIUXf4dxiYw','rz4d57LsgHxmvdb7Q16KWJEcQ1bPdOIUXf4dxiYw.png','image/jpeg','public','public',102407,'[]','[]','[]','[]',1,'2026-03-09 14:13:22','2026-03-09 14:13:22'),
(396,'App\\Models\\Institute',29,NULL,'galary','askoyVq2NbO6BghLdpO76sueLAwab2Ks9884FtRQ.jpg','askoyVq2NbO6BghLdpO76sueLAwab2Ks9884FtRQ.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(397,'App\\Models\\Institute',29,NULL,'galary','GwRb28f1NzoxjxzADCgPkqloUuEfnyp3FBzEzuJ8.jpg','GwRb28f1NzoxjxzADCgPkqloUuEfnyp3FBzEzuJ8.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(398,'App\\Models\\Institute',29,NULL,'galary','a4cxSXLdk28bHaW1BXfO5RFV5Ws6gx2BZSkruJZe.jpg','a4cxSXLdk28bHaW1BXfO5RFV5Ws6gx2BZSkruJZe.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(399,'App\\Models\\Institute',29,NULL,'galary','e17Lt2cKaNL0XAc04iAJdjAkqmyFkNjk0iB2s9VT.jpg','e17Lt2cKaNL0XAc04iAJdjAkqmyFkNjk0iB2s9VT.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(400,'App\\Models\\Institute',29,NULL,'galary','5feyO5sFsSJjXbo0UeFS7MZJiZrorxmK7ah144yi.jpg','5feyO5sFsSJjXbo0UeFS7MZJiZrorxmK7ah144yi.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(401,'App\\Models\\Institute',29,NULL,'galary','zLxq2qJCg0vUSZaW2EABgye1Qnpk3Po6M2OrTnAK.jpg','zLxq2qJCg0vUSZaW2EABgye1Qnpk3Po6M2OrTnAK.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(402,'App\\Models\\Institute',30,'3dbea30d-c6a2-44bd-826e-cc0a24113b8b','main_image','RoL11ekXRnIG67EE44EGDhuh9fqiSFH6nl8By4sv','RoL11ekXRnIG67EE44EGDhuh9fqiSFH6nl8By4sv.png','image/jpeg','public','public',124995,'[]','[]','[]','[]',1,'2026-03-09 14:34:16','2026-03-09 14:34:16'),
(403,'App\\Models\\Institute',30,NULL,'galary','g0UXnFtViwxmwlfiok97rtChvfb0EWeupGRPMNyy.jpg','g0UXnFtViwxmwlfiok97rtChvfb0EWeupGRPMNyy.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,'2026-03-09 14:34:17','2026-03-09 14:34:17'),
(404,'App\\Models\\Institute',30,NULL,'galary','6cQE9PChujhE6SpmCgB5i7IQtiPltJykFhtGpey3.jpg','6cQE9PChujhE6SpmCgB5i7IQtiPltJykFhtGpey3.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,'2026-03-09 14:34:20','2026-03-09 14:34:20'),
(405,'App\\Models\\Institute',30,NULL,'galary','UpoYuam2qtfK4UuNDdXPAInNwzfs9TZuJUWGNB0y.jpg','UpoYuam2qtfK4UuNDdXPAInNwzfs9TZuJUWGNB0y.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,'2026-03-09 14:34:22','2026-03-09 14:34:22'),
(406,'App\\Models\\Institute',30,NULL,'galary','ajMBNFBhVh2DWcnPh4colMFnIT69b46xdOW9jlCe.jpg','ajMBNFBhVh2DWcnPh4colMFnIT69b46xdOW9jlCe.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,'2026-03-09 14:34:24','2026-03-09 14:34:24'),
(407,'App\\Models\\Country',197,'fe4378d7-9770-47d5-a32b-75ec56e14da4','countries','RoL11ekXRnIG67EE44EGDhuh9fqiSFH6nl8By4sv','RoL11ekXRnIG67EE44EGDhuh9fqiSFH6nl8By4sv.png','image/jpeg','public','public',124995,'[]','[]','[]','[]',1,'2026-03-09 14:40:34','2026-03-09 14:40:34'),
(408,'App\\Models\\Institute',31,'0c67c652-5278-4329-9a71-5e35e5b1dffe','main_image','Fg4xYkxPSWar9gKH4Ilwd8KXLaezm3O0qELQQj2Z','Fg4xYkxPSWar9gKH4Ilwd8KXLaezm3O0qELQQj2Z.png','image/jpeg','public','public',74353,'[]','[]','[]','[]',1,'2026-03-09 14:53:49','2026-03-09 14:53:49'),
(409,'App\\Models\\Institute',31,NULL,'galary','pPiLPUBRZuGiTJ7RTl6A0CJsYAlJ9qIzpsNiWvQF.jpg','pPiLPUBRZuGiTJ7RTl6A0CJsYAlJ9qIzpsNiWvQF.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(410,'App\\Models\\Institute',31,NULL,'galary','sHbVhUmuVrx3cjRl0S0MIxbdpndXaqChpbtax6LW.jpg','sHbVhUmuVrx3cjRl0S0MIxbdpndXaqChpbtax6LW.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(411,'App\\Models\\Institute',31,NULL,'galary','j3kMkIIytW2EpIOFNl1GjgV8CHmNHmQj9WbjHMlp.jpg','j3kMkIIytW2EpIOFNl1GjgV8CHmNHmQj9WbjHMlp.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(412,'App\\Models\\Institute',31,NULL,'galary','bysjYOaiqGC6auFeUJD9JRi49WpDxatM89rXZoJg.jpg','bysjYOaiqGC6auFeUJD9JRi49WpDxatM89rXZoJg.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(413,'App\\Models\\Institute',31,NULL,'galary','J7me4b5R5VkF3NeYicChPXqGU6LdgawEDFN85XTM.jpg','J7me4b5R5VkF3NeYicChPXqGU6LdgawEDFN85XTM.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(414,'App\\Models\\Institute',32,'8f514214-3dcf-49df-8846-e20eb4bf1f21','main_image','vfOSN4g0iU1fWiIgCNSp3vXlqlPxyTA0FgRbUDF6','vfOSN4g0iU1fWiIgCNSp3vXlqlPxyTA0FgRbUDF6.png','image/jpeg','public','public',91387,'[]','[]','[]','[]',1,'2026-03-09 15:04:11','2026-03-09 15:04:11'),
(415,'App\\Models\\Institute',32,NULL,'galary','YlpsVikkxrszX14PPdMs1BG1oDXTZ0dnxAKVLPZ9.jpg','YlpsVikkxrszX14PPdMs1BG1oDXTZ0dnxAKVLPZ9.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(416,'App\\Models\\Institute',32,NULL,'galary','qXwW7Q09ijmtGhBJsI1vNZAynSAPNQfWuP5532BR.jpg','qXwW7Q09ijmtGhBJsI1vNZAynSAPNQfWuP5532BR.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(417,'App\\Models\\Institute',32,NULL,'galary','eGXpqAXyDM4KQFGozvPNLmHvQnh63EnhLys0MKxh.jpg','eGXpqAXyDM4KQFGozvPNLmHvQnh63EnhLys0MKxh.jpg',NULL,'public',NULL,44,NULL,NULL,NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `media` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'0001_01_01_000001_create_cache_table',1),
(3,'0001_01_01_000002_create_jobs_table',1),
(4,'2022_07_29_153802_create_categories_table',1),
(5,'2023_03_06_114913_create_countries_table',1),
(6,'2023_03_06_114926_create_cities_table',1),
(7,'2023_03_06_114938_create_states_table',1),
(8,'2023_07_29_153809_create_banners_table',1),
(9,'2024_06_11_999999_add_messenger_color_to_users',1),
(10,'2024_06_11_999999_create_chatify_favorites_table',1),
(11,'2024_06_11_999999_create_chatify_messages_table',1),
(12,'2024_10_02_210929_create_contact_us_table',1),
(13,'2024_10_03_160604_create_settings_table',1),
(14,'2024_12_02_164124_create_about_us_table',1),
(15,'2025_04_27_161054_create_personal_access_tokens_table',1),
(16,'2025_04_27_161123_create_media_table',1),
(17,'2025_05_04_203514_create_permission_tables',1),
(18,'2025_05_13_130727_add_fcm_token_to_users_table',1),
(19,'2025_05_19_170956_create_areas_table',1),
(20,'2025_10_20_132624_create_educational_consultations_table',1),
(21,'2025_10_20_132624_create_educational_courses_table',1),
(22,'2025_10_20_132624_create_educational_offers_table',1),
(23,'2025_10_20_133849_create_educational_trips_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_permissions`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `model_has_permissions` WRITE;
/*!40000 ALTER TABLE `model_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `model_has_roles`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `model_has_roles` WRITE;
/*!40000 ALTER TABLE `model_has_roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `model_has_roles` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) unsigned NOT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`data`)),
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

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES
('005ab2db-4c64-4191-90f3-51bf63098ee6','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 109 \\u0625\\u0644\\u0649 \\u062a\\u0645 \\u0627\\u0644\\u0642\\u0628\\u0648\\u0644\",\"type\":\"booking\",\"booking_id\":109,\"action\":\"\\/bookings\\/109\"}',NULL,'2026-03-01 23:20:27','2026-03-01 23:20:27'),
('0651dd25-f4e1-4fb1-a27d-6d87648f6c90','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 106 \\u0625\\u0644\\u0649 \\u0645\\u0646\\u062a\\u0647\\u064a\",\"type\":\"booking\",\"booking_id\":106,\"action\":\"\\/bookings\\/106\"}',NULL,'2026-03-02 00:43:36','2026-03-02 00:43:36'),
('0707c802-6a0c-404f-801e-892cfd1fa518','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 111 \\u0625\\u0644\\u0649 \\u062a\\u0645 \\u0627\\u0644\\u0642\\u0628\\u0648\\u0644\",\"type\":\"booking\",\"booking_id\":111,\"action\":\"\\/bookings\\/111\"}',NULL,'2026-03-01 23:18:10','2026-03-01 23:18:10'),
('146f8172-43de-4c0c-96ee-6b6f23839d03','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 111 \\u0625\\u0644\\u0649 \\u0645\\u0643\\u062a\\u0645\\u0644\",\"type\":\"booking\",\"booking_id\":111,\"action\":\"\\/bookings\\/111\"}',NULL,'2026-03-02 00:15:41','2026-03-02 00:15:41'),
('16c04f1b-cf3f-4a27-b75e-667c5b75c60f','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 109 \\u0625\\u0644\\u0649 \\u0642\\u064a\\u062f \\u0627\\u0644\\u0627\\u0646\\u062a\\u0638\\u0627\\u0631\",\"type\":\"booking\",\"booking_id\":109,\"action\":\"\\/bookings\\/109\"}',NULL,'2026-03-05 13:45:40','2026-03-05 13:45:40'),
('1a84011b-4c3d-4087-9440-7ac9a264c9ee','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 106 \\u0625\\u0644\\u0649 \\u0645\\u0643\\u062a\\u0645\\u0644\",\"type\":\"booking\",\"booking_id\":106,\"action\":\"\\/bookings\\/106\"}',NULL,'2026-03-02 00:28:20','2026-03-02 00:28:20'),
('207e7c62-5850-473d-862d-06a8d5e88713','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 110 \\u0625\\u0644\\u0649 \\u0645\\u0643\\u062a\\u0645\\u0644\",\"type\":\"booking\",\"booking_id\":110,\"action\":\"\\/bookings\\/110\"}',NULL,'2026-03-02 00:15:16','2026-03-02 00:15:16'),
('22ea547e-053a-4478-816f-b67d2d30f1ea','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 110 \\u0625\\u0644\\u0649 \\u0645\\u0631\\u0641\\u0648\\u0636\",\"type\":\"booking\",\"booking_id\":110,\"action\":\"\\/bookings\\/110\"}',NULL,'2026-03-02 10:59:37','2026-03-02 10:59:37'),
('27ba3893-ec44-4471-a2b9-c7734c9cb93b','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 105 \\u0625\\u0644\\u0649 \\u0645\\u0643\\u062a\\u0645\\u0644\",\"type\":\"booking\",\"booking_id\":105,\"action\":\"\\/bookings\\/105\"}',NULL,'2026-03-02 11:58:48','2026-03-02 11:58:48'),
('284345e5-f561-459e-98d1-a9faa3b175cb','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 109 \\u0625\\u0644\\u0649 \\u062a\\u0645 \\u0627\\u0644\\u0642\\u0628\\u0648\\u0644\",\"type\":\"booking\",\"booking_id\":109,\"action\":\"\\/bookings\\/109\"}',NULL,'2026-03-05 13:59:09','2026-03-05 13:59:09'),
('297fbde3-717f-4b3e-9fb2-d599efb65210','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 108 \\u0625\\u0644\\u0649 \\u0645\\u0643\\u062a\\u0645\\u0644\",\"type\":\"booking\",\"booking_id\":108,\"action\":\"\\/bookings\\/108\"}',NULL,'2026-03-02 00:20:51','2026-03-02 00:20:51'),
('39220a38-0c23-485d-9e01-1acf6c5d950e','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 109 \\u0625\\u0644\\u0649 \\u062a\\u0645 \\u0627\\u0644\\u0642\\u0628\\u0648\\u0644\",\"type\":\"booking\",\"booking_id\":109,\"action\":\"\\/bookings\\/109\"}',NULL,'2026-03-05 13:56:51','2026-03-05 13:56:51'),
('48440589-9b1d-4094-87ff-4a9a7971d34f','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 107 \\u0625\\u0644\\u0649 \\u0645\\u0643\\u062a\\u0645\\u0644\",\"type\":\"booking\",\"booking_id\":107,\"action\":\"\\/bookings\\/107\"}',NULL,'2026-03-02 11:54:07','2026-03-02 11:54:07'),
('71a4a271-d408-4d91-b492-f9a7f1356776','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 109 \\u0625\\u0644\\u0649 \\u0645\\u0643\\u062a\\u0645\\u0644\",\"type\":\"booking\",\"booking_id\":109,\"action\":\"\\/bookings\\/109\"}',NULL,'2026-03-05 13:58:28','2026-03-05 13:58:28'),
('7584d412-0347-4529-bcfd-fd57fd50a86a','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 107 \\u0625\\u0644\\u0649 \\u062a\\u0645 \\u0627\\u0644\\u0642\\u0628\\u0648\\u0644\",\"type\":\"booking\",\"booking_id\":107,\"action\":\"\\/bookings\\/107\"}',NULL,'2026-03-02 11:50:28','2026-03-02 11:50:28'),
('82bd00a0-d29b-4019-a253-12bcff2d16cd','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"Booking Status Updated\",\"message\":\"Your booking #110 status changed to Accepted\",\"type\":\"booking\",\"booking_id\":110,\"action\":\"\\/bookings\\/110\"}',NULL,'2026-02-28 00:51:28','2026-02-28 00:51:28'),
('8c9b4168-15ea-4188-a546-102f011ff5d3','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 106 \\u0625\\u0644\\u0649 \\u0645\\u0643\\u062a\\u0645\\u0644\",\"type\":\"booking\",\"booking_id\":106,\"action\":\"\\/bookings\\/106\"}',NULL,'2026-03-02 10:58:36','2026-03-02 10:58:36'),
('9724f81a-e71e-47d3-9e61-736bcb78acb8','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 110 \\u0625\\u0644\\u0649 \\u0645\\u0643\\u062a\\u0645\\u0644\",\"type\":\"booking\",\"booking_id\":110,\"action\":\"\\/bookings\\/110\"}',NULL,'2026-03-02 11:53:39','2026-03-02 11:53:39'),
('9cddb681-15fe-4e26-8022-245ad97da19b','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 105 \\u0625\\u0644\\u0649 \\u062a\\u0645 \\u0627\\u0644\\u0642\\u0628\\u0648\\u0644\",\"type\":\"booking\",\"booking_id\":105,\"action\":\"\\/bookings\\/105\"}',NULL,'2026-03-02 00:13:06','2026-03-02 00:13:06'),
('b45e2b93-ec51-4895-b3f5-9d5fe06cb09f','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 109 \\u0625\\u0644\\u0649 \\u0645\\u0643\\u062a\\u0645\\u0644\",\"type\":\"booking\",\"booking_id\":109,\"action\":\"\\/bookings\\/109\"}',NULL,'2026-03-02 00:16:30','2026-03-02 00:16:30'),
('b65e5f12-338d-48c0-be86-57d0110324a8','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 105 \\u0625\\u0644\\u0649 \\u0645\\u0646\\u062a\\u0647\\u064a\",\"type\":\"booking\",\"booking_id\":105,\"action\":\"\\/bookings\\/105\"}',NULL,'2026-03-02 00:40:33','2026-03-02 00:40:33'),
('b943ce76-836d-4dbd-a2c0-64e9622e0207','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 109 \\u0625\\u0644\\u0649 \\u062a\\u0645 \\u0627\\u0644\\u0642\\u0628\\u0648\\u0644\",\"type\":\"booking\",\"booking_id\":109,\"action\":\"\\/bookings\\/109\"}',NULL,'2026-03-05 13:58:17','2026-03-05 13:58:17'),
('bbc6346a-2c4e-4837-a13c-82f901affa48','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 107 \\u0625\\u0644\\u0649 \\u0645\\u0643\\u062a\\u0645\\u0644\",\"type\":\"booking\",\"booking_id\":107,\"action\":\"\\/bookings\\/107\"}',NULL,'2026-03-02 00:27:49','2026-03-02 00:27:49'),
('c5ed0371-09ef-4c71-8f30-f1e3b460db3e','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 106 \\u0625\\u0644\\u0649 \\u062a\\u0645 \\u0627\\u0644\\u0642\\u0628\\u0648\\u0644\",\"type\":\"booking\",\"booking_id\":106,\"action\":\"\\/bookings\\/106\"}',NULL,'2026-03-02 00:14:19','2026-03-02 00:14:19'),
('dd53028f-2f42-4ccb-b044-9b8c9e22be50','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 108 \\u0625\\u0644\\u0649 \\u062a\\u0645 \\u0627\\u0644\\u0642\\u0628\\u0648\\u0644\",\"type\":\"booking\",\"booking_id\":108,\"action\":\"\\/bookings\\/108\"}',NULL,'2026-03-02 00:02:55','2026-03-02 00:02:55'),
('dd7914e4-f760-44af-84e0-ba68f35cdd40','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 109 \\u0625\\u0644\\u0649 \\u062a\\u0645 \\u0627\\u0644\\u0642\\u0628\\u0648\\u0644\",\"type\":\"booking\",\"booking_id\":109,\"action\":\"\\/bookings\\/109\"}',NULL,'2026-03-05 13:44:09','2026-03-05 13:44:09'),
('e95b1f42-d118-45c3-8dae-5212595f38d9','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 109 \\u0625\\u0644\\u0649 \\u0645\\u0643\\u062a\\u0645\\u0644\",\"type\":\"booking\",\"booking_id\":109,\"action\":\"\\/bookings\\/109\"}',NULL,'2026-03-05 13:57:28','2026-03-05 13:57:28'),
('ec39ef99-e053-438c-93a1-aa69360fe077','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 111 \\u0625\\u0644\\u0649 \\u0645\\u0643\\u062a\\u0645\\u0644\",\"type\":\"booking\",\"booking_id\":111,\"action\":\"\\/bookings\\/111\"}',NULL,'2026-03-03 22:45:06','2026-03-03 22:45:06'),
('f7ac7f67-b103-4379-ab57-b8fa59608bf8','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 106 \\u0625\\u0644\\u0649 \\u0645\\u0631\\u0641\\u0648\\u0636\",\"type\":\"booking\",\"booking_id\":106,\"action\":\"\\/bookings\\/106\"}',NULL,'2026-03-02 00:30:06','2026-03-02 00:30:06'),
('f9e672e1-4e56-490e-a3ff-a4834c2000ac','App\\Notifications\\BookingStatusChangedNotification','App\\Models\\User',9,'{\"title\":\"\\u062a\\u0645 \\u062a\\u062d\\u062f\\u064a\\u062b \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632\",\"message\":\"\\u062a\\u0645 \\u062a\\u063a\\u064a\\u064a\\u0631 \\u062d\\u0627\\u0644\\u0629 \\u0627\\u0644\\u062d\\u062c\\u0632 \\u0631\\u0642\\u0645 111 \\u0625\\u0644\\u0649 \\u062a\\u0645 \\u0627\\u0644\\u0642\\u0628\\u0648\\u0644\",\"type\":\"booking\",\"booking_id\":111,\"action\":\"\\/bookings\\/111\"}',NULL,'2026-03-02 12:00:38','2026-03-02 12:00:38');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `password_reset_tokens`
--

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

--
-- Dumping data for table `password_reset_tokens`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `payment_methods`
--

DROP TABLE IF EXISTS `payment_methods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_methods` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`title`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_methods`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `payment_methods` WRITE;
/*!40000 ALTER TABLE `payment_methods` DISABLE KEYS */;
INSERT INTO `payment_methods` VALUES
(1,'{\"ar\": \"نقدي\", \"en\": \"Cash\"}','2025-11-23 19:58:34','2025-11-23 19:58:34');
/*!40000 ALTER TABLE `payment_methods` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB AUTO_INCREMENT=118 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
INSERT INTO `personal_access_tokens` VALUES
(1,'App\\Models\\User',1,'authToken','21a7ecccc6e7c1c58ece261485a4e6a7cd1fdf93805c5b8965fa7429c710053e','[\"*\"]',NULL,NULL,'2025-10-30 15:16:13','2025-10-30 15:16:13'),
(2,'App\\Models\\User',1,'authToken','b2410fc0a6f5b607eede42b67106379220131ebaf2617f55bc6f117a63428d72','[\"*\"]',NULL,NULL,'2025-11-01 10:49:35','2025-11-01 10:49:35'),
(3,'App\\Models\\User',1,'authToken','bc8dffd402298f556d392735f5751c9509b13d5444a287fb523d4ed6f29acccf','[\"*\"]',NULL,NULL,'2025-11-03 10:08:16','2025-11-03 10:08:16'),
(4,'App\\Models\\User',4,'authToken','0d33d99fa244605dbfe3722e667b4833bd7aec3dbaedac140a0a938836af9b04','[\"*\"]',NULL,NULL,'2025-11-03 10:49:44','2025-11-03 10:49:44'),
(5,'App\\Models\\User',4,'authToken','35b3b75edcc073b990bde281e956352a3e458e2c350cff786e2b98e85f2257b5','[\"*\"]',NULL,NULL,'2025-11-03 10:51:57','2025-11-03 10:51:57'),
(6,'App\\Models\\User',4,'authToken','a70fff7e2cd15345a601bef48401552a0e948c1af26de00fc276bf6bd6c0851f','[\"*\"]','2025-11-03 19:07:13',NULL,'2025-11-03 10:52:03','2025-11-03 19:07:13'),
(8,'App\\Models\\User',6,'authToken','a18fb199c3c2fa1f2aff52e59a208ef1272a55daa827b8888d23b9a5f535c7e6','[\"*\"]',NULL,NULL,'2025-11-03 13:28:18','2025-11-03 13:28:18'),
(9,'App\\Models\\User',6,'authToken','ed2994e91b2844fbc9eb2c76ff10bbe57e09a3e00a07793ec983b1390e0d0259','[\"*\"]',NULL,NULL,'2025-11-03 13:28:42','2025-11-03 13:28:42'),
(10,'App\\Models\\User',6,'authToken','4ca0ca924ea30a51e626284398266d28a00157da666a64a322e50719e0dcd6af','[\"*\"]',NULL,NULL,'2025-11-03 13:33:07','2025-11-03 13:33:07'),
(11,'App\\Models\\User',6,'authToken','690744483c0bdc745b448df5dd568078c99bdca71cbe3313bf1d3f8f83f33451','[\"*\"]',NULL,NULL,'2025-11-03 13:33:29','2025-11-03 13:33:29'),
(12,'App\\Models\\User',6,'authToken','919ce4bf568c391958e50e2f358bc0b90ffe395e6d7d93f6e85dd63d13246aaf','[\"*\"]',NULL,NULL,'2025-11-03 14:30:40','2025-11-03 14:30:40'),
(13,'App\\Models\\User',6,'authToken','2840a0a0f5887939a7e4ec98f4c5e36141430b81e67c942988b82387b91a2be6','[\"*\"]','2025-11-03 14:30:50',NULL,'2025-11-03 14:30:48','2025-11-03 14:30:50'),
(14,'App\\Models\\User',6,'authToken','fd673d9329b81ea79497167bbf3ea5479e8e2d7f3b2effb197df5af6a327915d','[\"*\"]',NULL,NULL,'2025-11-03 14:36:02','2025-11-03 14:36:02'),
(15,'App\\Models\\User',6,'authToken','ad5b4c3603664e69a64c4c10dae19fdfe16186ec68d4f94a2fbf3b6f85420054','[\"*\"]',NULL,NULL,'2025-11-03 14:40:16','2025-11-03 14:40:16'),
(16,'App\\Models\\User',6,'authToken','9ed63b7cbc5867e02d167d93726a09698088ad498e7b83cce834aa0447b44cec','[\"*\"]','2025-11-03 14:48:41',NULL,'2025-11-03 14:48:15','2025-11-03 14:48:41'),
(17,'App\\Models\\User',6,'authToken','b1de6dc09386e6e50c7ba5f09a825fdeae02e1bf2a30cc7f0e7e423a0a9cd65a','[\"*\"]',NULL,NULL,'2025-11-03 19:10:44','2025-11-03 19:10:44'),
(19,'App\\Models\\User',6,'authToken','69c2e491aa21a5256539578b4ecfb130b51c81fc9109b2dd18f48aff2744df4f','[\"*\"]',NULL,NULL,'2025-11-03 19:14:24','2025-11-03 19:14:24'),
(20,'App\\Models\\User',6,'authToken','f9f42dd129e96597cc17ac30310c07ade46cb4bf3b8a165024ed3fa4630fb09d','[\"*\"]','2025-11-03 19:14:30',NULL,'2025-11-03 19:14:29','2025-11-03 19:14:30'),
(21,'App\\Models\\User',6,'authToken','79906ac9330535dcfbdcf3ce196f63afe8e356a3372068f9e79ba337c1acc941','[\"*\"]',NULL,NULL,'2025-11-03 19:19:24','2025-11-03 19:19:24'),
(23,'App\\Models\\User',6,'authToken','a86b6bcfe47b22aaa4dedff194ba5c53ce658136800d53205b9819d9c545d92a','[\"*\"]',NULL,NULL,'2025-11-03 19:21:17','2025-11-03 19:21:17'),
(25,'App\\Models\\User',6,'authToken','f00d882ec31b4ee04e8d6b1c20e0b5eeb8b82268606568c9782987c75cfbebab','[\"*\"]',NULL,NULL,'2025-11-03 19:21:46','2025-11-03 19:21:46'),
(27,'App\\Models\\User',6,'authToken','8b9071353a830852e01f46a52583f9abcb2e6971cff435685b57fd7e03007674','[\"*\"]',NULL,NULL,'2025-11-04 23:09:55','2025-11-04 23:09:55'),
(28,'App\\Models\\User',6,'authToken','b9c23ba9bde042891ee095b966eeef5026f0e4080a5926ba314697cbca63b750','[\"*\"]','2025-11-04 23:30:35',NULL,'2025-11-04 23:10:00','2025-11-04 23:30:35'),
(29,'App\\Models\\User',6,'authToken','dcbce313c1da36c66792b169371387f21aa16e95d157dbb88a767c4cf70fca46','[\"*\"]',NULL,NULL,'2025-11-04 23:31:07','2025-11-04 23:31:07'),
(30,'App\\Models\\User',6,'authToken','6e2e3b8480c9023ce384bd545c2ee372c2a5802dae377d6a4bbb1e5171abc274','[\"*\"]','2025-11-04 23:31:35',NULL,'2025-11-04 23:31:22','2025-11-04 23:31:35'),
(31,'App\\Models\\User',6,'authToken','53d15130b253e1242cc7d65125e0c85714f631e5611450d2ddbc1b3c80fb26e7','[\"*\"]',NULL,NULL,'2025-11-05 10:18:01','2025-11-05 10:18:01'),
(33,'App\\Models\\User',7,'authToken','1e17b67fb1579d09e746435a8c265cc55a0e5fde0603da606b83eb89f93577be','[\"*\"]','2025-12-13 13:14:27',NULL,'2025-11-06 13:05:43','2025-12-13 13:14:27'),
(34,'App\\Models\\User',1,'authToken','bd559a697c97c8e260603a2e2d7c1864da6c62facad35e6c9ea2a10cd828a7ad','[\"*\"]',NULL,NULL,'2025-11-10 13:46:13','2025-11-10 13:46:13'),
(35,'App\\Models\\User',1,'authToken','25954e5134670699cc0afd23b9e6ed1263d23ab44edc162cc6afff9fe1ed7fd0','[\"*\"]',NULL,NULL,'2025-12-14 12:49:45','2025-12-14 12:49:45'),
(36,'App\\Models\\User',7,'authToken','d53732ece89f3e0158ed1d16e2da056adfef155913288f3500e6bb800abacd32','[\"*\"]',NULL,NULL,'2025-12-14 12:50:12','2025-12-14 12:50:12'),
(37,'App\\Models\\User',6,'authToken','cfb26b571ef7345951e0e2f621544be29babf5e0981603c7a05dedc04d3542ed','[\"*\"]',NULL,NULL,'2025-12-14 12:50:21','2025-12-14 12:50:21'),
(38,'App\\Models\\User',6,'authToken','d45c2d92224faac0bbd43e5e3c0f78632ede2d356069371daf1995100f5a3966','[\"*\"]',NULL,NULL,'2025-12-14 12:50:37','2025-12-14 12:50:37'),
(39,'App\\Models\\User',6,'authToken','b9fc849ca73b84cc73161f18c96dd397ca5af7a0b4c481eb7694624d49a0a4e3','[\"*\"]',NULL,NULL,'2025-12-14 12:51:23','2025-12-14 12:51:23'),
(40,'App\\Models\\User',6,'authToken','2ed20fad970474b49f7071a6d6c040602583c58eb10476e24bf4300deb572547','[\"*\"]',NULL,NULL,'2025-12-14 12:52:20','2025-12-14 12:52:20'),
(41,'App\\Models\\User',6,'authToken','818912f74506cbf3272e8d5b1cb3cd706de9ae52f4c5bb3bc2df7e0518dd1d0a','[\"*\"]',NULL,NULL,'2025-12-14 12:53:10','2025-12-14 12:53:10'),
(42,'App\\Models\\User',6,'authToken','856e5cf29ac2a06b12deadeb8b93289f298ac17d9961d89103d49112002bea7d','[\"*\"]',NULL,NULL,'2025-12-14 13:00:17','2025-12-14 13:00:17'),
(43,'App\\Models\\User',6,'authToken','a94dc6b43ad9d7d7c147af18cdd42ad0804e1504202df7c2ed7fa9371e7c772b','[\"*\"]','2025-12-14 13:00:22',NULL,'2025-12-14 13:00:21','2025-12-14 13:00:22'),
(44,'App\\Models\\User',6,'authToken','6483ff3b196deae086ea1bc975839d25cc9c7e0315c408d7e174cccbd189d0ea','[\"*\"]',NULL,NULL,'2025-12-14 22:28:17','2025-12-14 22:28:17'),
(46,'App\\Models\\User',8,'authToken','603e793613cac0b610aaf8becfec377a5a6728ab70c5f383e903d55b32a38954','[\"*\"]','2026-01-08 10:58:18',NULL,'2025-12-16 15:45:26','2026-01-08 10:58:18'),
(47,'App\\Models\\User',9,'authToken','b6fe7ff7ab266392559fc3c3822f3c7e13cea6eff1456aa485348a83aecb0dd6','[\"*\"]','2025-12-16 17:02:07',NULL,'2025-12-16 16:56:47','2025-12-16 17:02:07'),
(48,'App\\Models\\User',8,'authToken','78610675b2ce96a7e1ae632ee59bdbeef47cc843ae36a782e1849157f491e6c8','[\"*\"]',NULL,NULL,'2025-12-22 13:25:28','2025-12-22 13:25:28'),
(49,'App\\Models\\User',8,'authToken','b8aef316d82ee4ab1c1636962ab9dec41866e798f4476247271379029fcb1014','[\"*\"]','2025-12-22 13:26:19',NULL,'2025-12-22 13:25:50','2025-12-22 13:26:19'),
(50,'App\\Models\\User',9,'authToken','bbd85b55f5226a4eb8ba452f4e2978498114f90ac9417a60968d83a2120fea68','[\"*\"]',NULL,NULL,'2026-01-08 16:27:20','2026-01-08 16:27:20'),
(52,'App\\Models\\User',9,'authToken','0ced2c14d270bb0820cfd206164da7185debba6af7ac952332772dd9dee9fb06','[\"*\"]',NULL,NULL,'2026-01-11 12:48:19','2026-01-11 12:48:19'),
(54,'App\\Models\\User',9,'authToken','dc6991afc63eb0ac8205ba20e778edc6702fc0672dafd8c48b780321535771fe','[\"*\"]',NULL,NULL,'2026-01-15 12:53:39','2026-01-15 12:53:39'),
(55,'App\\Models\\User',9,'authToken','c48a22063627f1fc4bab0c5b18afaa6b44658bf9c8eff177c915d0b941d9f4ca','[\"*\"]','2026-04-23 13:14:46',NULL,'2026-01-15 12:53:45','2026-04-23 13:14:46'),
(56,'App\\Models\\User',9,'authToken','fe7cb094e5d5db2501bd39d6277a963b088d1ba7a9f149529b3a9482ace96f02','[\"*\"]',NULL,NULL,'2026-01-16 14:39:46','2026-01-16 14:39:46'),
(58,'App\\Models\\User',9,'authToken','04759d2cc8b82b3cec7cdb7b72d94ef64407675af87d2ff3d45a49a9060512df','[\"*\"]',NULL,NULL,'2026-01-19 16:12:30','2026-01-19 16:12:30'),
(60,'App\\Models\\User',7,'authToken','4344c7e60acc3c3acff23b353658aa555e9f410e722b26295bf5735e4494af80','[\"*\"]',NULL,NULL,'2026-01-22 17:37:17','2026-01-22 17:37:17'),
(61,'App\\Models\\User',7,'authToken','8fd6f09def727a120e4a85c62297a4ee36fc63595f4dc6b0171744d3521ebd0c','[\"*\"]','2026-02-04 14:51:14',NULL,'2026-01-22 17:37:31','2026-02-04 14:51:14'),
(62,'App\\Models\\User',9,'authToken','97fdc8c1ca061eb7867adbf3e969f3495b07d5315c13716e9a428f21510bbfbc','[\"*\"]',NULL,NULL,'2026-01-29 15:18:38','2026-01-29 15:18:38'),
(64,'App\\Models\\User',9,'authToken','2e901931c95ca5db615ad05a08bb00e15fd9417ca5601413059915237a80f9aa','[\"*\"]',NULL,NULL,'2026-02-19 22:54:30','2026-02-19 22:54:30'),
(65,'App\\Models\\User',9,'authToken','3250f798825cb884b248eaafd58f5e2f1946ff38de3e0d669dc02998954e8669','[\"*\"]','2026-02-21 14:21:17',NULL,'2026-02-19 22:56:13','2026-02-21 14:21:17'),
(66,'App\\Models\\User',9,'authToken','f9d779c14fcb0e6a17ebb1ce9f1d43965b3f18b0255e9ad282bd58fad7bd1e2a','[\"*\"]',NULL,NULL,'2026-03-01 23:20:07','2026-03-01 23:20:07'),
(67,'App\\Models\\User',9,'authToken','8a980b9ad0ffb69095ca789b8638d1274e235f1a455fe13afe7dcccb183881d0','[\"*\"]','2026-03-02 00:45:16',NULL,'2026-03-01 23:20:12','2026-03-02 00:45:16'),
(68,'App\\Models\\User',9,'authToken','92c316c099e5ed374cac1066b3fbd7c4b5464fb8c395aa2dc5452741dbfeb9a1','[\"*\"]',NULL,NULL,'2026-03-02 10:58:22','2026-03-02 10:58:22'),
(70,'App\\Models\\User',9,'authToken','55b7b159bf30fb6f3607de2cd7a0838be154a943c150f0e2b914afa2a5fdf21d','[\"*\"]',NULL,NULL,'2026-03-08 08:55:54','2026-03-08 08:55:54'),
(71,'App\\Models\\User',9,'authToken','355c002fbc53f797c49b5076f027b89e301c8e8448f852a7ba12f5122da4a891','[\"*\"]',NULL,NULL,'2026-03-08 08:56:13','2026-03-08 08:56:13'),
(72,'App\\Models\\User',9,'authToken','e97b41a5b11c401e808a18f0e78442c4676bcfac95e0dd705e49a3abde59a576','[\"*\"]',NULL,NULL,'2026-03-08 08:58:08','2026-03-08 08:58:08'),
(73,'App\\Models\\User',9,'authToken','a488054e5afcfcf8c50aceee610cd76d31c96bedc6219cd227d9dd8d2a174ac0','[\"*\"]',NULL,NULL,'2026-03-08 08:58:29','2026-03-08 08:58:29'),
(74,'App\\Models\\User',9,'authToken','c320f639978cfa22a44f84386d24db202c8a7e394e1bca939fdeda5460666f4d','[\"*\"]',NULL,NULL,'2026-03-08 09:00:35','2026-03-08 09:00:35'),
(75,'App\\Models\\User',9,'authToken','b6ae5a68baa7e92be89dd20df451b63b12e8d8f79ff6fc6a97fe645967cfdbf7','[\"*\"]',NULL,NULL,'2026-03-08 09:01:09','2026-03-08 09:01:09'),
(76,'App\\Models\\User',9,'authToken','e788b2f6053ea5564b7390b003a56713280371ed08c12373ccdf76b338597974','[\"*\"]',NULL,NULL,'2026-03-08 09:03:23','2026-03-08 09:03:23'),
(77,'App\\Models\\User',9,'authToken','ad094a3ae6777279bd327470e97cb09f8485d2fa627ef1e9b1da2dad9630f924','[\"*\"]',NULL,NULL,'2026-03-10 06:59:14','2026-03-10 06:59:14'),
(78,'App\\Models\\User',9,'authToken','0fbd6635b0563c8d3671677ad1a957779d3dd8348c8a0668a33c4f24f3401204','[\"*\"]',NULL,NULL,'2026-03-10 06:59:18','2026-03-10 06:59:18'),
(79,'App\\Models\\User',9,'authToken','7d5356e59d9ed2f5765eb5a001f99683f8d3599567a536c0b91a34b00e76aa6e','[\"*\"]',NULL,NULL,'2026-03-10 06:59:22','2026-03-10 06:59:22'),
(80,'App\\Models\\User',9,'authToken','0b0782c11fc11a17a18d9c26c3989ed67683f6a26aeef20b88f1ce6b38ef191a','[\"*\"]','2026-03-10 07:01:14',NULL,'2026-03-10 06:59:32','2026-03-10 07:01:14'),
(81,'App\\Models\\User',9,'authToken','e338c9e2226aaef0c3d9504079b92e737d60b67fd54bb98d56f6b1529f5d240b','[\"*\"]',NULL,NULL,'2026-03-10 11:23:04','2026-03-10 11:23:04'),
(82,'App\\Models\\User',9,'authToken','f25ae817999fad94884cc9d5e82448db733eca5a7495c1f6d25f8d905579c3b9','[\"*\"]',NULL,NULL,'2026-03-10 11:23:29','2026-03-10 11:23:29'),
(83,'App\\Models\\User',9,'authToken','328d1a353351a97f2b8aa95ed8f8ac845ac6433753dda50b940015e941d13182','[\"*\"]',NULL,NULL,'2026-03-10 13:33:37','2026-03-10 13:33:37'),
(84,'App\\Models\\User',9,'authToken','bf26f5e772a7b01de0e79a25c95d143a59c66bad1641ada2fdb67217d55ba1dc','[\"*\"]','2026-03-10 13:33:42',NULL,'2026-03-10 13:33:41','2026-03-10 13:33:42'),
(85,'App\\Models\\User',9,'authToken','a47edc2e5dacf6207a3e916fc281cd4aab6956b4ac033817748a10091594e541','[\"*\"]',NULL,NULL,'2026-03-24 04:00:23','2026-03-24 04:00:23'),
(86,'App\\Models\\User',9,'authToken','e69df1242e032704e82a064dbe167e1bc18003e1f87fe4f5466d998fd84f91e6','[\"*\"]','2026-03-25 02:23:15',NULL,'2026-03-24 04:00:27','2026-03-25 02:23:15'),
(87,'App\\Models\\User',9,'authToken','0bd0ad5e181f443c90875a833b04c672725bde882a9e4435f9471c5102c00cf3','[\"*\"]',NULL,NULL,'2026-04-01 12:53:39','2026-04-01 12:53:39'),
(89,'App\\Models\\User',9,'authToken','e6cd984e76a4527e18b766316d81d397f85ccedb21ce67107479ddf66bb5b098','[\"*\"]',NULL,NULL,'2026-04-01 22:19:17','2026-04-01 22:19:17'),
(90,'App\\Models\\User',9,'authToken','a583716dc8d741a7c35186c88ab6d01ff9c3e04302f3c0b4c2b82e1dc9853448','[\"*\"]',NULL,NULL,'2026-04-01 22:19:38','2026-04-01 22:19:38'),
(91,'App\\Models\\User',9,'authToken','edfa9c2f7cf51516e346cdc336453668e0e23e88f03e21ffa4923d8bc8e715c7','[\"*\"]',NULL,NULL,'2026-04-01 22:19:42','2026-04-01 22:19:42'),
(92,'App\\Models\\User',9,'authToken','fbbb77f2d65abef06e0ba71c69570126d064a6e992dc769e7d0d5534f8b4b10e','[\"*\"]',NULL,NULL,'2026-04-01 22:20:01','2026-04-01 22:20:01'),
(93,'App\\Models\\User',9,'authToken','d90f734b62f77defb488800c79faffb2feeb78d7e55c3ce8b0eb517e3804ebd9','[\"*\"]',NULL,NULL,'2026-04-02 20:51:33','2026-04-02 20:51:33'),
(94,'App\\Models\\User',9,'authToken','6e7bb51b0e1b704bc6a2859505dcc9cea13022889b36076a027b48eeeec308fd','[\"*\"]','2026-04-02 20:51:42',NULL,'2026-04-02 20:51:41','2026-04-02 20:51:42'),
(95,'App\\Models\\User',9,'authToken','2028044bb390455e0abaef53fe9ad37880144f1b30f7293fb59cdb28879db01f','[\"*\"]',NULL,NULL,'2026-04-03 19:33:39','2026-04-03 19:33:39'),
(97,'App\\Models\\User',9,'authToken','8e7878fe9de5de6b1982586d3bf2e7a2c9f1ecd64c18352289a8f749347e74dd','[\"*\"]',NULL,NULL,'2026-04-03 20:42:28','2026-04-03 20:42:28'),
(98,'App\\Models\\User',9,'authToken','b71927ebbcf33861303b110db3272da23f53580f01c02dec43f5da1f2167a009','[\"*\"]',NULL,NULL,'2026-04-03 20:42:51','2026-04-03 20:42:51'),
(99,'App\\Models\\User',9,'authToken','10c8111f3fbc44b4573a4083eb615a3a337178ab5c9bd247b58ceb2b49017ecf','[\"*\"]',NULL,NULL,'2026-04-03 20:45:40','2026-04-03 20:45:40'),
(100,'App\\Models\\User',9,'authToken','6b00a5076cbdb30a01e428fb7a35512c53566ee91818148ba82dbe14eb8a9d02','[\"*\"]',NULL,NULL,'2026-04-03 20:46:06','2026-04-03 20:46:06'),
(101,'App\\Models\\User',9,'authToken','4736ac3abb69c4d880edfda55b8527e9c0a67cc06aea7df95cad1f972ff559ce','[\"*\"]',NULL,NULL,'2026-04-04 03:48:10','2026-04-04 03:48:10'),
(102,'App\\Models\\User',9,'authToken','0579851c0c32f4ee8372e763e13bed35532f6fb9d2561088f8121070a25df60b','[\"*\"]',NULL,NULL,'2026-04-04 03:51:08','2026-04-04 03:51:08'),
(103,'App\\Models\\User',9,'authToken','9967150e93a58fd6eae5866f604ae105e640d700f420d28babc8ff76d244baec','[\"*\"]',NULL,NULL,'2026-04-06 20:04:48','2026-04-06 20:04:48'),
(104,'App\\Models\\User',9,'authToken','f7ef654b7edab9e7dc424400b84ed30c5ba85bbd9412a125c7d73aff10e66dde','[\"*\"]',NULL,NULL,'2026-04-08 06:08:52','2026-04-08 06:08:52'),
(105,'App\\Models\\User',9,'authToken','9a9aa3f7b97b77f04ad017f7b8b93005c535b0ba83f850ffbd62fb63aa89b6f6','[\"*\"]','2026-04-08 06:09:34',NULL,'2026-04-08 06:08:56','2026-04-08 06:09:34'),
(106,'App\\Models\\User',12,'authToken','d94eb1f278296ea7bef2e4fb701dd5e852b82aa1cf95b2c53247d80e645aca8e','[\"*\"]',NULL,NULL,'2026-04-24 13:08:25','2026-04-24 13:08:25'),
(107,'App\\Models\\User',12,'authToken','05d9ebe64db514724ac5e8f46819b9be2c1c5e8202ebd52f7d6130fcfdefd84f','[\"*\"]',NULL,NULL,'2026-04-24 13:08:38','2026-04-24 13:08:38'),
(108,'App\\Models\\User',12,'authToken','c1fba72db4cfeaff923df2384a3dff7228da22352eca1494bffedae6695348e8','[\"*\"]',NULL,NULL,'2026-04-24 13:09:09','2026-04-24 13:09:09'),
(109,'App\\Models\\User',12,'authToken','4fe65c1f69865d2dd3258d563cb9aaff7a66436927123427eef89eaead1c2f18','[\"*\"]',NULL,NULL,'2026-04-24 13:09:34','2026-04-24 13:09:34'),
(111,'App\\Models\\User',13,'authToken','27edbe4740a13b168243c4ca2ca402cfa7a40acbe44610887d6b095f112a95ac','[\"*\"]','2026-04-24 13:55:49',NULL,'2026-04-24 13:54:47','2026-04-24 13:55:49'),
(113,'App\\Models\\User',14,'authToken','3520de857f64ffd5ae5ea366ed70472508f38b79bd4eb69eb70fa757dc959655','[\"*\"]','2026-04-24 18:00:08',NULL,'2026-04-24 18:00:08','2026-04-24 18:00:08'),
(114,'App\\Models\\User',14,'authToken','d242102df0aa4b9a577957cd78b9b310432902b8e6afcb06420e954031379fa6','[\"*\"]','2026-04-24 19:27:39',NULL,'2026-04-24 19:24:33','2026-04-24 19:27:39'),
(115,'App\\Models\\User',12,'authToken','09af7d73d4711e619fb1e67104cf983f2dd2d0e75d1a79097653d12b77c2953d','[\"*\"]','2026-04-26 12:48:09',NULL,'2026-04-26 12:38:07','2026-04-26 12:48:09'),
(116,'App\\Models\\User',14,'authToken','67fac8fa238820463575be0737a76c95fbe8d790a4f0d3e3c4618a436c222236','[\"*\"]','2026-04-29 04:27:18',NULL,'2026-04-29 04:26:11','2026-04-29 04:27:18'),
(117,'App\\Models\\User',14,'authToken','8d3655a53b109351b72e0b48ac12d9e4084b512c82c9bb54863d4d7e264bd695','[\"*\"]','2026-05-14 21:24:04',NULL,'2026-05-14 21:23:15','2026-05-14 21:24:04');
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `preferred_times`
--

DROP TABLE IF EXISTS `preferred_times`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `preferred_times` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `from` time NOT NULL,
  `to` time NOT NULL,
  `from_label` varchar(50) DEFAULT NULL,
  `to_label` varchar(50) DEFAULT NULL,
  `label` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `preferred_times`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `preferred_times` WRITE;
/*!40000 ALTER TABLE `preferred_times` DISABLE KEYS */;
INSERT INTO `preferred_times` VALUES
(1,'10:00:00','14:00:00','10 صباحًا','2 مساءً','10 صباحًا - 2 مساءً',NULL,NULL),
(2,'14:00:00','18:00:00','2 مساءً','6 مساءً','2 مساءً - 6 مساءً',NULL,NULL),
(3,'18:00:00','22:00:00','6 مساءً','10 مساءً','6 مساءً - 10 مساءً',NULL,NULL);
/*!40000 ALTER TABLE `preferred_times` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) unsigned NOT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_has_permissions`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `role_has_permissions` WRITE;
/*!40000 ALTER TABLE `role_has_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `role_has_permissions` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `sessions`
--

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

--
-- Dumping data for table `sessions`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES
('0DruQOVzi1igeYN38bw0UyrbGfT30CRKknHaFPBT',NULL,'98.85.57.215','Mozilla/5.0 AppleWebKit/605.1.15 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/605.1.15','YTo0OntzOjY6Il90b2tlbiI7czo0MDoieDRMSzBuYkdYVDkwUjRQZ3FWcURITWIwOXZodm9CVnFURkQ5OU1ucCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0NDoiaHR0cHM6Ly9hZG1pbi5oYW5vdWZ1ay5pby9lbi9wYXltZW50LW1ldGhvZHMiO31zOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czo0NDoiaHR0cHM6Ly9hZG1pbi5oYW5vdWZ1ay5pby9lbi9wYXltZW50LW1ldGhvZHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778696212),
('3cdhyXEHm2vph31IRdiH1Jg5NzBTlvJKE8BUnaBw',NULL,'2606:65c0:20:43d:a16b:57fd:233b:4fe6','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoidnFUbmIyaEtibU41WVUyYnhUOUZ6N2E5QkZhRHNSZWlReWZpWFVuRiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778715194),
('3kKKHQKXsZd0z7t4SIbhqCinvJpfFYXhrs53LiJN',NULL,'129.226.155.16','Mozilla/5.0 (Linux; Android 10; LIO-AN00 Build/HUAWEILIO-AN00; wv) MicroMessenger Weixin QQ AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/78.0.3904.62 XWEB/2692 MMWEBSDK/200901 Mobile Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ1FVRW84SDJTb01FZHREZjZXWXVVVlNXNXlHTFpOeW5ZazhlY2xsViI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778497147),
('5kbEUs3jlMNaLqCj6tsgwyHaP3dxBgfqXpkOnjJt',NULL,'44.223.115.10','Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; Amazonbot/0.1; +https://developer.amazon.com/support/amazonbot) Chrome/119.0.6045.214 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiY1NFR1MzSUtoSHEyWlR6SGJuRjZsU1BrU0I5b0ZHaFRsTk81dnNjNiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0NDoiaHR0cHM6Ly9hZG1pbi5oYW5vdWZ1ay5pby9lbi9wYXltZW50LW1ldGhvZHMiO31zOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czo0NDoiaHR0cHM6Ly9hZG1pbi5oYW5vdWZ1ay5pby9lbi9wYXltZW50LW1ldGhvZHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778684212),
('6Cb7y6uX7SqLF9z5xnWzROzxvigst9nWc7PC82a8',NULL,'23.27.145.254','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiMnlSUEdOUGVLMW1vMkpVSVhPOVpocHROWHJSVWVHNUd1dzdmdjA3MCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778793397),
('8EfpfwTe1EcldO4KZoF4Xsx60LV3MQ2uasEF1ZqR',NULL,'2a02:4780:40:c0de::2a','Go-http-client/2.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoibERiNzd2V2Q3UmdwQVg3MHhOSnNMYXpFMVI3TFhrRGpzQnA0MktrZyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778717532),
('8MhdB3W53a4G14hAUKWZRrN54yRBxkhMJjkNWkb1',NULL,'54.174.113.36','Mozilla/5.0 AppleWebKit/605.1.15 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/605.1.15','YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ212RktoRng5dGxrZWRsRGdpOHgwRzRRWFhnbXRJU3BWMDRDRWhxaiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778696212),
('bWnRo7bnJ5vCWiOYnxiMt6VMnWhzu3rxzJHqUcqb',NULL,'2606:65c0:20:43d:a16b:57fd:233b:4fe6','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSWpYdk1NMlpldVJhdVZtaE5BRUg5c0tOVGRGaExDYUZjYktUWlpSQSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778715194),
('DcNdIzppFQCOKo5vwqnw8D4TjqJxtcGR7pPCGiCJ',NULL,'129.226.155.16','Mozilla/5.0 (Linux; Android 10; LIO-AN00 Build/HUAWEILIO-AN00; wv) MicroMessenger Weixin QQ AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/78.0.3904.62 XWEB/2692 MMWEBSDK/200901 Mobile Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiWE9kUkZUSnQ1a252NXBrY3JBb1dZV3dGR2h0cllsdVpiSXVaY1dsSSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778497158),
('DYR8nbc4H710Hp6wgIR8el2lHMkiCSwY8WzLswii',NULL,'54.170.205.131','Mozilla/5.0 (compatible; NetcraftSurveyAgent/1.0; +info@netcraft.com)','YTozOntzOjY6Il90b2tlbiI7czo0MDoiWDBoWldWZjJ6Z1ozWjFlcEZMelVHZlI1QnpiNGZIamd3cmNBeGVDWiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778686706),
('eSP34gXxbWlF1Ne4olceXBUfxBQ9KUpt6JZGjXXi',NULL,'2a02:4780:40:c0de::2a','Go-http-client/2.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoibHpkSzlYVnRZYkdYTjdPSzdQZ2lkd2FZNjd2dUVvb0ZxVXA3VGJGcyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778558019),
('F99zFJbDNXSMnCYRJVtjB8fPq1YZhZdTuByGD1Rv',NULL,'35.204.17.50','Scrapy/2.13.4 (+https://scrapy.org)','YTozOntzOjY6Il90b2tlbiI7czo0MDoiT0F6NUpNNVdyNll4R21TYjN0QXBGMTFXOThOM3UzZzYxNzlKSWpyQSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778723495),
('Fo5CNVBjLOP3e3NHwbnhrYt4bqTjiU88nfzVWHLO',NULL,'129.226.155.16','Mozilla/5.0 (Linux; Android 10; LIO-AN00 Build/HUAWEILIO-AN00; wv) MicroMessenger Weixin QQ AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/78.0.3904.62 XWEB/2692 MMWEBSDK/200901 Mobile Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoidERmbFZ2MUtUOW1FWnVlbjdPQ1VDaGZWYnp4WndpTERJM2N2S2pxRyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778497158),
('gKsAj1LGmyS4DfKfkhw3yhm9DmH9HCqiCT1Erf83',NULL,'2a02:4780:40:c0de::2a','Go-http-client/2.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiTUZNZldOUlZXZmloaTJZWE9jSjNFdnhJVWFpaFhYMktlVzJBZ01IdiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778633860),
('HosmpQbZYVFz0AHwemsCj8z4MB1kK5DV4Pn7ZUuM',NULL,'44.244.17.154','Mozilla/5.0 (compatible; wpbot/1.4; +https://forms.gle/ajBaxygz9jSR8p8G9)','YTozOntzOjY6Il90b2tlbiI7czo0MDoic1VQQUI0b0Q3ZHhsdVl0YXl4RklZS1VNandHQ1FrMkZuOVVCY0JuRSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778704019),
('jKNMhv5Cx9p9cyfzrMq9EqOB166LT7ZblbdFpgOe',NULL,'2a02:4780:40:c0de::2a','Go-http-client/2.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiazVMWVBHQXBXSGVCdm92amIwN2hNRHpwZzY1cmZZMmNSM1NlWnFnOCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778812483),
('K6DrR7ehMYM2W9v7KqFbK68oynaD03ERUbnW7HGd',NULL,'2a02:4780:40:c0de::2a','Go-http-client/2.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoicTRpSW1sQTA5dGxSSkU4OTNWTHNXOEtLTXRUYm5RUWNMOHlqOFRtMiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778558019),
('mjwo4tf0LuBTPE3l15dWT3uqVzYxEOAWTIKMUGjN',NULL,'149.57.180.2','Mozilla/5.0 (X11; Linux i686; rv:109.0) Gecko/20100101 Firefox/120.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiUmg3OGlyS1gwOWZ2VkI4YjI2ZWhHNTJiVmdVS3ZrTklqdWtDSGJ0RyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778787944),
('nmC0cPosRgIWEM9qGh5JI6vCD25D2ieJOkV92UXg',NULL,'2a02:4780:40:c0de::2a','Go-http-client/2.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoieUE3eERjVFQ1SldkaTdVRWdBak9HR2pLbkxIeG1iMnRyWFdSWW1qSCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778478169),
('nTXorhdfjm1gYtd9NBaoWiAPblQTt7aqqCht0kxC',NULL,'2a02:4780:40:c0de::2a','Go-http-client/2.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiT0syeWFwVEZrQmRzOHJMdlQ5c3RYMG1JbDJMRGxWWkxRV2l4eWVRdCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778812482),
('QX8Xr0KmvoQLXcqpJ3QAUIc5lnDPI86rHBHGSqDw',NULL,'52.2.4.213','Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; Amazonbot/0.1; +https://developer.amazon.com/support/amazonbot) Chrome/119.0.6045.214 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoibXY4U1FrbmROdGZtQzFmUGZSSlJtY3RaaDNPQ2tNY1VFOUdUMlU2bCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0NDoiaHR0cHM6Ly9hZG1pbi5oYW5vdWZ1ay5pby9lbi9wYXltZW50LW1ldGhvZHMiO31zOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czo0NDoiaHR0cHM6Ly9hZG1pbi5oYW5vdWZ1ay5pby9lbi9wYXltZW50LW1ldGhvZHMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778695267),
('RogHvgQXZTaZ69xgU5EhJ3xfwBpC0b1QdljmHli8',NULL,'2a02:4780:40:c0de::2a','Go-http-client/2.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoidnhvQm1MUU9peUZ5a1RZclRqcWNlRHJTSkJMQ3ZUNkg1dVZIcEYxSSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778893850),
('sMq1hLX1AJGnoiTo1mJ7tIomjMJY0t0N9tluPE2R',NULL,'178.62.213.162','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiVmdjT1FRc2RBYnl5bFppQTZuV0hSNzNIVDZ3OWNNVHZNd2NROHY1ZSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778751503),
('Spt7H5GRTeYQxjSUF4RoNKwiQJCs5dFlXMsql4DM',NULL,'2a02:4780:40:c0de::2a','Go-http-client/2.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiamUzMU1kN1kwdDV1SUtFNEFwVmozUTUzY0FEeTFSaFB6Q1ZMNzV6cSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778478168),
('VkOQmwzlCFRSmHZFlIjDT0K4WKUKNwD66YzRfgQE',NULL,'2a02:4780:40:c0de::2a','Go-http-client/2.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiVzJVaW9ia1NEUFRpMm41Yk9pUkJnYUlSaWJDeGZ3bk9lVzgwM3JUNyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778893851),
('w2o4RInsTQCXVgl2SuMw6uVLNrR6Z4GGV3hU8GK8',NULL,'2a02:4780:40:c0de::2a','Go-http-client/2.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiUjEzRDdMUjN0dVRDWlZwSHROSTNyYUF4TEp0Tk5PT3habnFZT0JXdiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778633859),
('y2fqZTZhoJsH0KHhDJZpR46R1DljGd0mRSVOB2zD',NULL,'102.40.115.240','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiUUN6VWhrRzd0Y0hTU2tWZERCaThMblA3WHdiamhXc1hRSW1FU1ZlaSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8vbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778942577),
('yfcqJYP1WvixcPueIX258w5IK9CFoF1cp1YQuojn',NULL,'2a02:4780:40:c0de::2a','Go-http-client/2.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiZFprSWRwYzkzZ0h5ZlhJWEZ2UUtiOURHM0NnVjhWZE1iVjNKVFFoRCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjU6Imh0dHBzOi8vYWRtaW4uaGFub3VmdWsuaW8iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1778717531);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`value`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES
(1,'facebook_link','{\"ar\":\"https:\\/\\/facebook.com\",\"en\":\"https:\\/\\/facebook.com\"}','2025-11-06 12:08:15','2026-02-10 12:35:28'),
(2,'instagram_link','{\"ar\":\"https:\\/\\/instagram.com\",\"en\":\"https:\\/\\/instagram.com\"}','2025-11-06 12:08:15','2026-02-10 12:35:28'),
(3,'whatsapp_number','{\"ar\":\"https:\\/\\/wa.me\\/+447508083383\",\"en\":\"https:\\/\\/wa.me\\/+447508083383\"}','2025-11-06 12:08:15','2026-02-10 12:35:28'),
(4,'terms','{\"ar\":\"\\u0647\\u0646\\u0627 \\u0634\\u0631\\u0648\\u0637 \\u0627\\u0644\\u0627\\u0633\\u062a\\u062e\\u062f\\u0627\\u0645 \\u0628\\u0627\\u0644\\u0644\\u063a\\u0629 \\u0627\\u0644\\u0639\\u0631\\u0628\\u064a\\u0629\",\"en\":\"Here are the terms of use in English\"}','2025-11-06 12:08:15','2026-02-10 12:35:28'),
(5,'about_us','{\"ar\":\"\\u0646\\u0628\\u0630\\u0629 \\u0639\\u0646 \\u0627\\u0644\\u0645\\u0648\\u0642\\u0639 \\u0628\\u0627\\u0644\\u0644\\u063a\\u0629 \\u0627\\u0644\\u0639\\u0631\\u0628\\u064a\\u0629\",\"en\":\"About the website in English\"}','2025-11-06 12:08:15','2026-02-10 12:35:28'),
(6,'privacy','{\"ar\":\"\\u0633\\u064a\\u0627\\u0633\\u0629 \\u0627\\u0644\\u062e\\u0635\\u0648\\u0635\\u064a\\u0629 \\u0628\\u0627\\u0644\\u0644\\u063a\\u0629 \\u0627\\u0644\\u0639\\u0631\\u0628\\u064a\\u0629\",\"en\":\"Privacy policy in English\"}','2025-11-06 12:08:15','2026-02-10 12:35:28'),
(7,'why_hanouf','{\"ar\":\"لماذا هنفوك؟ هنفوك توفر منصة سهلة وسريعة لتجربة مميزة.\",\"en\":\"Why Hanouf? Hanouf provides an easy and fast platform for a great experience.\"}','2025-11-07 13:41:49','2025-11-07 13:41:49');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `states`
--

DROP TABLE IF EXISTS `states`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `states` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`name`)),
  `country_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1623 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `states`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `states` WRITE;
/*!40000 ALTER TABLE `states` DISABLE KEYS */;
INSERT INTO `states` VALUES
(1565,'{\"en\":\"Al Kharj\",\"ar\":\"الخرج\"}',1,'2026-02-09 15:45:05','2026-02-09 15:45:05'),
(1566,'{\"en\":\"Ad Dawadimi\",\"ar\":\"الدوادمي\"}',1,'2026-02-09 15:46:28','2026-02-09 15:46:28'),
(1567,'{\"en\":\"Al Majma\'ah\",\"ar\":\"المجمعة\"}',1,'2026-02-09 15:47:11','2026-02-09 15:47:11'),
(1568,'{\"en\":\"Az Zulfi\",\"ar\":\"الزلفي\"}',1,'2026-02-09 15:48:14','2026-02-09 15:48:14'),
(1569,'{\"en\":\"Shaqra\",\"ar\":\"شقراء\"}',1,'2026-02-09 15:48:50','2026-02-09 15:48:50'),
(1570,'{\"en\":\"Wadi Ad Dawasir\",\"ar\":\"وادي الدواسر\"}',1,'2026-02-09 15:49:50','2026-02-09 15:49:50'),
(1571,'{\"en\":\"Afif\",\"ar\":\"عفيف\"}',1,'2026-02-09 15:50:22','2026-02-09 15:50:22'),
(1572,'{\"en\":\"Jeddah\",\"ar\":\"جدة\"}',1,'2026-02-09 15:50:58','2026-02-09 15:50:58'),
(1573,'{\"en\":\"Taif\",\"ar\":\"الطائف\"}',1,'2026-02-09 15:51:31','2026-02-09 15:51:31'),
(1574,'{\"en\":\"Al Qunfudhah\",\"ar\":\"القنفذة\"}',1,'2026-02-09 15:51:58','2026-02-09 15:51:58'),
(1575,'{\"en\":\"Al Lith\",\"ar\":\"الليث\"}',1,'2026-02-09 15:52:28','2026-02-09 15:52:28'),
(1576,'{\"en\":\"Rabigh\",\"ar\":\"رابغ\"}',1,'2026-02-09 15:52:57','2026-02-09 15:52:57'),
(1577,'{\"en\":\"Al Jumum\",\"ar\":\"الجموم\"}',1,'2026-02-09 15:53:29','2026-02-09 15:53:29'),
(1578,'{\"en\":\"Yanbu\",\"ar\":\"ينبع\"}',1,'2026-02-09 15:54:01','2026-02-09 15:54:01'),
(1579,'{\"en\":\"Al Ula\",\"ar\":\"العلا\"}',1,'2026-02-09 15:54:30','2026-02-09 15:54:30'),
(1580,'{\"en\":\"Al Mahd\",\"ar\":\"المهد\"}',1,'2026-02-09 15:54:57','2026-02-09 15:54:57'),
(1581,'{\"en\":\"Badr\",\"ar\":\"بدر\"}',1,'2026-02-09 15:55:22','2026-02-09 15:55:22'),
(1582,'{\"en\":\"Dammam\",\"ar\":\"الدمام\"}',1,'2026-02-09 15:56:02','2026-02-09 15:56:02'),
(1583,'{\"en\":\"Khobar\",\"ar\":\"الخبر\"}',1,'2026-02-09 15:56:38','2026-02-09 15:56:38'),
(1584,'{\"en\":\"Dhahran\",\"ar\":\"الظهران\"}',1,'2026-02-09 15:57:58','2026-02-09 15:57:58'),
(1585,'{\"en\":\"Al Ahsa\",\"ar\":\"الأحساء\"}',1,'2026-02-09 15:58:48','2026-02-09 15:58:48'),
(1586,'{\"en\":\"Qatif\",\"ar\":\"القطيف\"}',1,'2026-02-09 15:59:14','2026-02-09 15:59:14'),
(1587,'{\"en\":\"Jubail\",\"ar\":\"الجبيل\"}',1,'2026-02-09 15:59:49','2026-02-09 15:59:49'),
(1588,'{\"en\":\"Ras Tanura\",\"ar\":\"رأس تنورة\"}',1,'2026-02-09 16:00:21','2026-02-09 16:00:21'),
(1589,'{\"en\":\"Buqayq\",\"ar\":\"بقيق\"}',1,'2026-02-09 16:00:54','2026-02-09 16:00:54'),
(1590,'{\"en\":\"Abha\",\"ar\":\"أبها\"}',1,'2026-02-09 16:01:41','2026-02-09 16:01:41'),
(1591,'{\"en\":\"Khamis Mushait\",\"ar\":\"خميس مشيط\"}',1,'2026-02-09 16:02:55','2026-02-09 16:02:55'),
(1592,'{\"en\":\"Bisha\",\"ar\":\"بيشة\"}',1,'2026-02-09 16:03:33','2026-02-09 16:03:33'),
(1593,'{\"en\":\"Bisha\",\"ar\":\"بيشة\"}',1,'2026-02-09 16:04:39','2026-02-09 16:04:39'),
(1594,'{\"en\":\"Mahayel Aseer\",\"ar\":\"محايل عسير\"}',1,'2026-02-09 16:06:04','2026-02-09 16:06:04'),
(1595,'{\"en\":\"Sarat Abidah\",\"ar\":\"سراة عبيدة\"}',1,'2026-02-09 16:06:28','2026-02-09 16:06:28'),
(1596,'{\"en\":\"Sabya\",\"ar\":\"صبيا\"}',1,'2026-02-09 16:07:12','2026-02-09 16:07:12'),
(1597,'{\"en\":\"Abu Arish\",\"ar\":\"أبو عريش\"}',1,'2026-02-09 16:09:05','2026-02-09 16:09:05'),
(1598,'{\"en\":\"Fifa\",\"ar\":\"فيفا\"}',1,'2026-02-09 16:09:40','2026-02-09 16:09:40'),
(1599,'{\"en\":\"Ad Darb\",\"ar\":\"الدرب\"}',1,'2026-02-09 16:10:11','2026-02-09 16:10:11'),
(1600,'{\"en\":\"Sharurah\",\"ar\":\"شرورة\"}',1,'2026-02-09 16:10:52','2026-02-09 16:10:52'),
(1601,'{\"en\":\"Hubuna\",\"ar\":\"حبونا\"}',1,'2026-02-09 16:11:23','2026-02-09 16:11:23'),
(1602,'{\"en\":\"Baljurashi\",\"ar\":\"بلجرشي\"}',1,'2026-02-09 16:12:35','2026-02-09 16:12:35'),
(1603,'{\"en\":\"Al Mandaq\",\"ar\":\"المندق\"}',1,'2026-02-09 16:13:05','2026-02-09 16:13:05'),
(1604,'{\"en\":\"Duba\",\"ar\":\"ضباء\"}',1,'2026-02-09 16:13:37','2026-02-09 16:13:37'),
(1605,'{\"en\":\"Al Wajh\",\"ar\":\"الوجه\"}',1,'2026-02-09 16:14:07','2026-02-09 16:14:07'),
(1606,'{\"en\":\"Umluj\",\"ar\":\"أملج\"}',1,'2026-02-09 16:14:30','2026-02-09 16:14:30'),
(1607,'{\"en\":\"Baqaa\",\"ar\":\"بقعاء\"}',1,'2026-02-09 16:15:01','2026-02-09 16:15:01'),
(1608,'{\"en\":\"Ash Shinan\",\"ar\":\"الشنان\"}',1,'2026-02-09 16:15:34','2026-02-09 16:15:34'),
(1609,'{\"en\":\"Sakaka\",\"ar\":\"سكاكا\"}',1,'2026-02-09 16:16:01','2026-02-09 16:16:01'),
(1610,'{\"en\":\"Al Qurayyat\",\"ar\":\"القريات\"}',1,'2026-02-09 16:16:26','2026-02-09 16:16:26'),
(1611,'{\"en\":\"Dumat Al Jandal\",\"ar\":\"دومة الجندل\"}',1,'2026-02-09 16:16:52','2026-02-09 16:16:52'),
(1612,'{\"en\":\"Arar\",\"ar\":\"عرعر\"}',1,'2026-02-09 16:17:19','2026-02-09 16:17:19'),
(1613,'{\"en\":\"Rafha\",\"ar\":\"رفحاء\"}',1,'2026-02-09 16:17:39','2026-02-09 16:17:39'),
(1614,'{\"en\":\"Turaif\",\"ar\":\"طريف\"}',1,'2026-02-09 16:17:58','2026-02-09 16:17:58'),
(1616,'{\"en\":\"East Sussex\",\"ar\":\"شرق ساسكس\"}',196,'2026-03-04 01:13:15','2026-03-04 01:13:15'),
(1617,'{\"en\":\"Dorset\",\"ar\":\"دورست\"}',196,'2026-03-04 01:18:36','2026-03-04 01:19:07'),
(1618,'{\"en\":\"Scotland\",\"ar\":\"اسكتلندا\"}',196,'2026-03-04 01:22:35','2026-03-04 01:22:35'),
(1619,'{\"en\":\"Wales\",\"ar\":\"ويلز\"}',196,'2026-03-04 01:26:17','2026-03-04 01:26:17'),
(1620,'{\"en\":\"Cambridgeshire\",\"ar\":\"كامبريدجشير\"}',196,'2026-03-04 01:29:53','2026-03-04 01:29:53'),
(1621,'{\"en\":\"Oxfordshire\",\"ar\":\"أكسفوردشاير\"}',196,'2026-03-04 01:33:29','2026-03-04 01:33:29'),
(1622,'{\"en\":\"Merseyside\",\"ar\":\"ميرسيسايد\"}',196,'2026-03-04 01:35:48','2026-03-04 01:35:48');
/*!40000 ALTER TABLE `states` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `trip_categories`
--

DROP TABLE IF EXISTS `trip_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `trip_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`name`)),
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trip_categories`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `trip_categories` WRITE;
/*!40000 ALTER TABLE `trip_categories` DISABLE KEYS */;
INSERT INTO `trip_categories` VALUES
(2,'{\"ar\":\"الطبيعيه الساحره\",\"en\":\"الطبيعيه الساحره\"}','{\"ar\":\"الطبيعيه الساحره\",\"en\":\"الطبيعيه الساحره\"}','2025-11-14 15:17:25','2025-11-14 15:17:25'),
(3,'{\"ar\":\"مدن التسوق\",\"en\":\"مدن التسوق\"}','{\"ar\":\"مدن التسوق\",\"en\":\"مدن التسوق\"}','2025-11-14 15:17:36','2025-11-14 15:17:36'),
(4,'{\"en\":\"new\",\"ar\":\"جديد\"}',NULL,'2026-01-28 11:49:06','2026-01-28 11:49:06');
/*!40000 ALTER TABLE `trip_categories` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `trip_item_trip`
--

DROP TABLE IF EXISTS `trip_item_trip`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `trip_item_trip` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `trip_id` bigint(20) unsigned NOT NULL,
  `trip_item_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `trip_item_trip_trip_id_foreign` (`trip_id`),
  KEY `trip_item_trip_trip_item_id_foreign` (`trip_item_id`),
  CONSTRAINT `trip_item_trip_trip_id_foreign` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`) ON DELETE CASCADE,
  CONSTRAINT `trip_item_trip_trip_item_id_foreign` FOREIGN KEY (`trip_item_id`) REFERENCES `trip_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trip_item_trip`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `trip_item_trip` WRITE;
/*!40000 ALTER TABLE `trip_item_trip` DISABLE KEYS */;
/*!40000 ALTER TABLE `trip_item_trip` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `trip_items`
--

DROP TABLE IF EXISTS `trip_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `trip_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `trip_category_id` bigint(20) unsigned NOT NULL,
  `title` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`title`)),
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description`)),
  `from_day` text DEFAULT NULL,
  `to_day` text DEFAULT NULL,
  `month` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tagline` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`tagline`)),
  `days_from` text DEFAULT NULL,
  `days_to` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `trip_items_trip_category_id_foreign` (`trip_category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trip_items`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `trip_items` WRITE;
/*!40000 ALTER TABLE `trip_items` DISABLE KEYS */;
INSERT INTO `trip_items` VALUES
(1,2,'{\"ar\":\"مدن\",\"en\":\"مدن\"}','{\"ar\":\"مدن التسوق\",\"en\":\"مدن التسوقf\"}',NULL,NULL,'5',10.00,'active','2025-11-14 15:36:17','2026-01-28 12:38:25','{\"ar\":\"لندن اندر مانشستر ليفربول\",\"en\":\"لندن اندر مانشستر ليفربول\"}','11','15'),
(13,4,'{\"en\":\"London English Academy\",\"ar\":\"أكاديمية لندن للغة الإنجليزية\"}','{\"en\":\"London English Academy\",\"ar\":\"أكاديمية لندن للغة الإنجليزية\"}',NULL,NULL,'1',100000.00,'active','2026-01-28 11:48:38','2026-01-28 11:52:07','{\"en\":\"dsfdsfsdf\",\"ar\":\"يسبسيبسيب\"}','2','6');
/*!40000 ALTER TABLE `trip_items` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `trips`
--

DROP TABLE IF EXISTS `trips`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `trips` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`name`)),
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`description`)),
  `country_id` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trips`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `trips` WRITE;
/*!40000 ALTER TABLE `trips` DISABLE KEYS */;
INSERT INTO `trips` VALUES
(12,'{\"en\":\"The enchanting nature and the countryside\",\"ar\":\"الطبيعه الساحره والريف\"}','{\"ar\":\"\"}',NULL,'2026-02-10 23:48:51','2026-02-10 23:48:51'),
(13,'{\"en\":\"Honeymoon\",\"ar\":\"شهر العسل\"}','{\"ar\":\"\"}',NULL,'2026-02-11 00:00:30','2026-02-11 00:00:30'),
(14,'{\"en\":\"Family trip\",\"ar\":\"رحلة عائليه\"}','{\"ar\":\"\"}',NULL,'2026-02-11 00:03:04','2026-02-11 00:03:04'),
(15,'{\"en\":\"Nature and relaxation islands\",\"ar\":\"جزر طبيعه واستجمام\"}','{\"ar\":\"\"}',NULL,'2026-02-11 00:06:10','2026-02-11 00:06:10'),
(16,'{\"en\":\"Wedding anniversary\",\"ar\":\"زكري زواج\"}','{\"ar\":\"\"}',NULL,'2026-02-11 00:09:07','2026-02-11 00:09:07'),
(17,'{\"en\":\"Trip with friends\",\"ar\":\"رحلة مع الاصدقاء\"}','{\"ar\":\"\"}',NULL,'2026-02-11 00:11:38','2026-02-11 00:11:38'),
(18,'{\"en\":\"Long weekend\",\"ar\":\"نهاية اسبوع مطوله\"}','{\"ar\":\"\"}',NULL,'2026-02-11 00:14:16','2026-02-11 00:14:16'),
(19,'{\"en\":\"Luxury shopping cities.\",\"ar\":\"مدن التسوق الفاخر\"}','{\"ar\":\"\"}',NULL,'2026-02-11 00:20:42','2026-02-11 00:20:42'),
(20,'{\"en\":\"North Light Night\",\"ar\":\"ليل الشمال المضئ\"}','{\"ar\":\"\"}',NULL,'2026-02-11 00:23:21','2026-02-11 00:23:21'),
(21,'{\"en\":\"Luxury ports\",\"ar\":\"مرافئ الرفاهيه\"}','{\"ar\":\"\"}',NULL,'2026-02-11 00:26:35','2026-02-11 00:26:35'),
(22,'{\"en\":\"Safaris and nature reserves.\",\"ar\":\"رحلات سفاري ومحميات طبيعيه\"}','{\"ar\":\"\"}',NULL,'2026-02-11 00:30:58','2026-02-11 00:30:58'),
(23,'{\"en\":\"Unique exploration Tours.\",\"ar\":\"جولات استكشافيه فريده\"}','{\"ar\":\"\"}',NULL,'2026-02-11 00:35:08','2026-02-11 00:35:08'),
(24,'{\"en\":\"Snow and winter experiences\",\"ar\":\"ثلوج وتجارب شتويه\"}','{\"ar\":\"\"}',NULL,'2026-02-11 00:38:29','2026-02-11 00:38:29'),
(25,'{\"en\":\"An economic excursion.\",\"ar\":\"رحله اقتصاديه\"}','{\"ar\":\"\"}',NULL,'2026-02-11 00:41:23','2026-02-11 00:41:23');
/*!40000 ALTER TABLE `trips` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `fullname` varchar(255) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `is_verify` tinyint(4) NOT NULL DEFAULT 0,
  `is_active` tinyint(4) NOT NULL DEFAULT 0,
  `phone` varchar(255) DEFAULT NULL,
  `phone_code` varchar(255) NOT NULL,
  `pin_code` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `messenger_color` varchar(255) DEFAULT NULL,
  `fcm_token` text DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_phone_unique` (`phone`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'dffdfgf',NULL,1,0,'01123431046','+966','1111',NULL,'$2y$12$K1aAjZYhbfXEW.tx8tOO4uGLixaqUREdZTolCH.jnxwHfV3RRf44C',NULL,'2025-10-30 15:15:57','2025-10-30 15:16:13',NULL,NULL,NULL),
(2,'zaki zaki',NULL,0,0,'01069220500','+20','1111',NULL,'$2y$12$dHSTR7PkdWv7QvcP3P/vruCTp7SbdCcBNx/UTg4UXjtqgNYEJ/V4O',NULL,'2025-10-31 22:54:21','2025-10-31 22:54:21',NULL,NULL,NULL),
(3,'zaki zaki one',NULL,0,0,'201069220506','+20','1111',NULL,'$2y$12$gCTejZc7aH02o8L6yW8OruWb7Xa.vKjmvJDPnXIqy5z4/No0f40Uq',NULL,'2025-11-02 23:33:58','2025-11-02 23:33:58',NULL,NULL,NULL),
(4,'ah zaki',NULL,1,0,'201069220509','+20','1111',NULL,'$2y$12$2jfVOjEXo.QQsLM.RjlXHe1VPFMQXFFq4/I2b4o92WR.ga48B94au',NULL,'2025-11-02 23:37:21','2025-11-03 10:52:03',NULL,NULL,NULL),
(5,'zaki two',NULL,0,0,'201069220503','+20','1111',NULL,'$2y$12$mm8pHhGx27.EDuAp1ZmXZedTkMSAgOeJ6nBacSJHLVofUuTecSlwC',NULL,'2025-11-03 13:26:35','2025-11-03 13:26:35',NULL,NULL,NULL),
(6,'zaki zaki 4',NULL,1,1,'201069220504','+20','1111',NULL,'$2y$12$jb7o4WB69JMwhsDqbc1Qv.9EpPPObOFhXHEJE76S.ZQAaPcmgIT72',NULL,'2025-11-03 13:27:51','2026-01-15 17:23:19',NULL,NULL,NULL),
(7,'محمد',NULL,1,0,'966555555555','+966','1111',NULL,'$2y$12$7OZVi3S.V3n7x226NyGb/ef5ZrKZ.t1vP/cS23XjuXWP5KQ1hhRk2',NULL,'2025-11-06 13:05:38','2026-01-22 17:37:31',NULL,'fmxAEPm5QgmHrNDRT2e87H:APA91bGQ5XsVuVszfEam_tq7kwpZohrDzLOSw8XE-FcMsz0X2_fSeAjHTFcbeZB6VacBv_88sBYw8DWJHQLS31Bg111h-d0aPYD5rQScTW-XBGFXdT96yoA',NULL),
(8,'عبير رافت',NULL,1,0,'966123345678','+966','1111',NULL,'$2y$12$sWIyIWCtfJav64VDbiLITeilnNLJAdOOD2yz0VMQQjIPCi/HW9vm.',NULL,'2025-12-16 15:45:19','2025-12-16 15:45:26',NULL,NULL,NULL),
(9,'abeer',NULL,1,1,'966123456789','+966','1111',NULL,'$2y$12$jCHqF8C3ynHfkQtMPX1.ves5BNJMR2VUC9GTmbV8EZ31kXIA7Drey',NULL,'2025-12-16 16:56:42','2026-04-08 06:08:56',NULL,'fsf_IJGXGkZXlgIDGVbXUE:APA91bG0lvPdCWjdVf0odQOFNE-hH-rDil5NUII-J0STs8E82pwiwwQqg2rxR-Ml2kB5s7wGIZ4sbIGDLGbNuCq1timvCEe7YS8H_YeIHtyo7OOdxN2sNmY',NULL),
(12,'zaki zaki 20',NULL,0,0,'106922502','+20','1111',NULL,'$2y$12$.WrDzaHSt/bwl4hyixE0x.svQQAc0nUMzIyBSx1LQJFNzj9.BRBxK',NULL,'2026-04-24 13:08:25','2026-04-26 12:38:07',NULL,NULL,'zaki120@gmail.com'),
(13,'zaki zaki23',NULL,0,0,'966123456788','+966','1111',NULL,'$2y$12$qaa8.fDh8y41b97liXiARedqx8eHSVMC6JcrZEY7kSiyd0DsQaE4u',NULL,'2026-04-24 13:54:47','2026-04-24 13:54:47',NULL,'dYRS9wUuRseeTW7uCfq8Sw:APA91bHogLdAFxUepPPAhlzXmMVsTQrhNtL-mROJf7fGssEZ8HMVR_WJPlegFts-8pkinxGCXB2uHj0m67UEf2vqy8jMEuVXVAowRBoj5ZJxiVqAIEVtug8','zaki100@gmail.com'),
(14,'Ahmed sobhi zaki',NULL,0,0,'966123456778','+966','1111',NULL,'$2y$12$VK8JElkhnuAivRBSuwkdhOWsrwwRcKTCnxH6UFURYFd5FcqijN606',NULL,'2026-04-24 18:00:08','2026-05-14 21:23:15',NULL,'eEy4j2f1Zkklrcyfoo8zVZ:APA91bEQTD15T97rWYn2xyHlzHD9Yma7ryHCM-rK0gmF1M0MjOuBd2IEKUnWIhp0jp6ilXdHGL1jAc_APMSVlHE-ZPlHYrRihV1rLcAf5kMa4bFHxbMRFXs','zaki10@gmail.com');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-05-16 14:47:31
