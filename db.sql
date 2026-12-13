mysqldump: [Warning] Using a password on the command line interface can be insecure.
mysqldump: Error: 'Access denied; you need (at least one of) the PROCESS privilege(s) for this operation' when trying to dump tablespaces
-- MySQL dump 10.13  Distrib 8.4.13, for Linux (x86_64)
--
-- Host: localhost    Database: hmx_marine
-- ------------------------------------------------------
-- Server version	8.4.13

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
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('hmx-marine-cache-a75f3f172bfb296f2e10cbfc6dfc1883','i:2;',1797164219),('hmx-marine-cache-a75f3f172bfb296f2e10cbfc6dfc1883:timer','i:1797164219;',1797164219),('hmx-marine-cache-api.site.v1','a:4:{s:8:\"settings\";a:18:{s:12:\"company_name\";s:28:\"Humaex Shipping Services LLC\";s:13:\"company_brand\";s:10:\"HMX Marine\";s:13:\"company_email\";s:18:\"Info@hmxmarine.com\";s:13:\"company_phone\";s:12:\"971568177357\";s:21:\"company_phone_display\";s:17:\"+971-56 81 77 357\";s:15:\"office_location\";s:20:\"United Arab Emirates\";s:12:\"service_area\";s:18:\"UAE & Global Ports\";s:15:\"port_desk_hours\";s:14:\"24/7 Port Desk\";s:16:\"whatsapp_enabled\";b:1;s:21:\"whatsapp_phone_number\";s:12:\"971568177357\";s:24:\"whatsapp_default_message\";s:63:\"Hello HMX Marine, I need assistance for vessel ___ at port ___.\";s:21:\"whatsapp_button_label\";s:23:\"24/7 Port & Marine Desk\";s:8:\"site_url\";s:21:\"https://hmxmarine.com\";s:9:\"site_name\";s:10:\"HMX Marine\";s:24:\"default_meta_description\";s:179:\"HMX Marine (Humaex Shipping Services LLC) — marine electrical & automation, Pre-AMSA / Pre-USCG vessel inspection, and marine spare parts & ship stores for UAE and global ports.\";s:18:\"theme_primary_navy\";s:7:\"#a23510\";s:19:\"theme_accent_orange\";s:7:\"#35eaed\";s:16:\"theme_hull_green\";s:7:\"#fe06f6\";}s:10:\"navigation\";a:6:{i:0;a:3:{s:4:\"slug\";s:4:\"home\";s:4:\"path\";s:1:\"/\";s:5:\"label\";s:4:\"Home\";}i:1;a:3:{s:4:\"slug\";s:5:\"about\";s:4:\"path\";s:6:\"/about\";s:5:\"label\";s:5:\"About\";}i:2;a:3:{s:4:\"slug\";s:21:\"electrical-automation\";s:4:\"path\";s:22:\"/electrical-automation\";s:5:\"label\";s:23:\"Electrical & Automation\";}i:3;a:3:{s:4:\"slug\";s:17:\"vessel-inspection\";s:4:\"path\";s:18:\"/vessel-inspection\";s:5:\"label\";s:17:\"Vessel Inspection\";}i:4;a:3:{s:4:\"slug\";s:18:\"spare-parts-stores\";s:4:\"path\";s:19:\"/spare-parts-stores\";s:5:\"label\";s:20:\"Spare Parts & Stores\";}i:5;a:3:{s:4:\"slug\";s:7:\"contact\";s:4:\"path\";s:8:\"/contact\";s:5:\"label\";s:7:\"Contact\";}}s:9:\"divisions\";a:3:{i:0;a:4:{s:4:\"slug\";s:28:\"marine-electrical-automation\";s:4:\"code\";s:2:\"01\";s:4:\"name\";s:31:\"Marine Electricals & Automation\";s:9:\"page_slug\";s:21:\"electrical-automation\";}i:1;a:4:{s:4:\"slug\";s:24:\"vessel-inspection-survey\";s:4:\"code\";s:2:\"02\";s:4:\"name\";s:26:\"Vessel Inspection & Survey\";s:9:\"page_slug\";s:17:\"vessel-inspection\";}i:2;a:4:{s:4:\"slug\";s:30:\"marine-spare-parts-ship-stores\";s:4:\"code\";s:2:\"03\";s:4:\"name\";s:32:\"Marine Spare Parts & Ship Stores\";s:9:\"page_slug\";s:18:\"spare-parts-stores\";}}s:10:\"compliance\";a:6:{i:0;a:3:{s:4:\"code\";s:4:\"AMSA\";s:4:\"name\";s:36:\"Australian Maritime Safety Authority\";s:11:\"description\";s:87:\"Port state control inspections for foreign-flagged vessels calling at Australian ports.\";}i:1;a:3:{s:4:\"code\";s:4:\"USCG\";s:4:\"name\";s:25:\"United States Coast Guard\";s:11:\"description\";s:75:\"Port state control examinations for foreign vessels operating in US waters.\";}i:2;a:3:{s:4:\"code\";s:9:\"PARIS-MOU\";s:4:\"name\";s:31:\"Paris MoU on Port State Control\";s:11:\"description\";s:80:\"Harmonised port state control regime covering European and North Atlantic ports.\";}i:3;a:3:{s:4:\"code\";s:3:\"PSC\";s:4:\"name\";s:18:\"Port State Control\";s:11:\"description\";s:100:\"Inspection of foreign ships in national ports to verify compliance with SOLAS, MARPOL, STCW and MLC.\";}i:4;a:3:{s:4:\"code\";s:3:\"ISM\";s:4:\"name\";s:36:\"International Safety Management Code\";s:11:\"description\";s:73:\"SOLAS Chapter IX standard for the safe management and operation of ships.\";}i:5;a:3:{s:4:\"code\";s:8:\"MEPC-108\";s:4:\"name\";s:21:\"MEPC.108(49) — ODME\";s:11:\"description\";s:98:\"IMO guidelines and specifications for oil discharge monitoring and control systems on oil tankers.\";}}}',1797164759),('hmx-marine-cache-hmx.global_settings','a:20:{s:12:\"company_name\";s:28:\"Humaex Shipping Services LLC\";s:13:\"company_brand\";s:10:\"HMX Marine\";s:13:\"company_email\";s:18:\"Info@hmxmarine.com\";s:13:\"company_phone\";s:12:\"971568177357\";s:21:\"company_phone_display\";s:17:\"+971-56 81 77 357\";s:15:\"office_location\";s:20:\"United Arab Emirates\";s:12:\"service_area\";s:18:\"UAE & Global Ports\";s:15:\"port_desk_hours\";s:14:\"24/7 Port Desk\";s:16:\"whatsapp_enabled\";b:1;s:21:\"whatsapp_phone_number\";s:12:\"971568177357\";s:24:\"whatsapp_default_message\";s:63:\"Hello HMX Marine, I need assistance for vessel ___ at port ___.\";s:21:\"whatsapp_button_label\";s:23:\"24/7 Port & Marine Desk\";s:15:\"rfq_alert_email\";s:18:\"Info@hmxmarine.com\";s:23:\"rfq_client_confirmation\";b:1;s:8:\"site_url\";s:21:\"https://hmxmarine.com\";s:9:\"site_name\";s:10:\"HMX Marine\";s:24:\"default_meta_description\";s:179:\"HMX Marine (Humaex Shipping Services LLC) — marine electrical & automation, Pre-AMSA / Pre-USCG vessel inspection, and marine spare parts & ship stores for UAE and global ports.\";s:18:\"theme_primary_navy\";s:7:\"#a23510\";s:19:\"theme_accent_orange\";s:7:\"#35eaed\";s:16:\"theme_hull_green\";s:7:\"#fe06f6\";}',2112524159);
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
  `expiration` bigint NOT NULL,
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
-- Table structure for table `compliance_standards`
--

DROP TABLE IF EXISTS `compliance_standards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `compliance_standards` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `compliance_standards_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `compliance_standards`
--

LOCK TABLES `compliance_standards` WRITE;
/*!40000 ALTER TABLE `compliance_standards` DISABLE KEYS */;
INSERT INTO `compliance_standards` VALUES (1,'AMSA','Australian Maritime Safety Authority','Port state control inspections for foreign-flagged vessels calling at Australian ports.',1,'2026-12-12 13:26:08','2026-12-12 13:26:08'),(2,'USCG','United States Coast Guard','Port state control examinations for foreign vessels operating in US waters.',2,'2026-12-12 13:26:08','2026-12-12 13:26:08'),(3,'PARIS-MOU','Paris MoU on Port State Control','Harmonised port state control regime covering European and North Atlantic ports.',3,'2026-12-12 13:26:08','2026-12-12 13:26:08'),(4,'PSC','Port State Control','Inspection of foreign ships in national ports to verify compliance with SOLAS, MARPOL, STCW and MLC.',4,'2026-12-12 13:26:08','2026-12-12 13:26:08'),(5,'ISM','International Safety Management Code','SOLAS Chapter IX standard for the safe management and operation of ships.',5,'2026-12-12 13:26:08','2026-12-12 13:26:08'),(6,'MEPC-108','MEPC.108(49) — ODME','IMO guidelines and specifications for oil discharge monitoring and control systems on oil tankers.',6,'2026-12-12 13:26:08','2026-12-12 13:26:08');
/*!40000 ALTER TABLE `compliance_standards` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `divisions`
--

DROP TABLE IF EXISTS `divisions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `divisions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tagline` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `summary` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `page_slug` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `divisions_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `divisions`
--

LOCK TABLES `divisions` WRITE;
/*!40000 ALTER TABLE `divisions` DISABLE KEYS */;
INSERT INTO `divisions` VALUES (1,'marine-electrical-automation','01','Marine Electricals & Automation','Vessels in service and newbuild projects — from troubleshooting and retrofit to design and commissioning.','Shipboard electrical and automation work across the wheel house, engine room and cargo control room — switchboards, VAMS, fire detection, tank gauging, ODME, ICCP and MGPS — plus newbuild electrical & automation design, supply, installation and commissioning for shipyards and owners.','electrical-automation',1,'2026-12-12 13:26:08','2026-12-12 13:26:08'),(2,'vessel-inspection-survey','02','Vessel Inspection & Survey','Pre-AMSA, Pre-USCG and ISM readiness before the port state inspector boards.','Pre-inspection preparation for AMSA and USCG port state control, safety and ISM survey inspection reports, and individual machinery troubleshooting with written findings.','vessel-inspection',2,'2026-12-12 13:26:08','2026-12-12 13:26:08'),(3,'marine-spare-parts-ship-stores','03','Marine Spare Parts & Ship Stores','Engine, electrical, navigation and safety spares with just-in-time port delivery.','Supply of engine, electrical, navigation and safety spares together with provisions, bonded, deck, engine and cabin stores — delivered to the vessel with customs clearance handled.','spare-parts-stores',3,'2026-12-12 13:26:08','2026-12-12 13:26:08');
/*!40000 ALTER TABLE `divisions` ENABLE KEYS */;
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
-- Table structure for table `global_settings`
--

DROP TABLE IF EXISTS `global_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `global_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'string',
  `group` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `label` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `help` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `global_settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `global_settings`
--

LOCK TABLES `global_settings` WRITE;
/*!40000 ALTER TABLE `global_settings` DISABLE KEYS */;
INSERT INTO `global_settings` VALUES (1,'company_name','Humaex Shipping Services LLC','string','company','Legal company name',NULL,0,'2026-12-12 13:26:07','2026-12-12 13:26:07'),(2,'company_brand','HMX Marine','string','company','Brand name',NULL,1,'2026-12-12 13:26:07','2026-12-12 13:26:07'),(3,'company_email','Info@hmxmarine.com','email','company','Primary email',NULL,2,'2026-12-12 13:26:07','2026-12-12 13:26:07'),(4,'company_phone','971568177357','phone','company','Primary phone (international digits, no +)',NULL,3,'2026-12-12 13:26:07','2026-12-12 13:26:07'),(5,'company_phone_display','+971-56 81 77 357','string','company','Phone as displayed',NULL,4,'2026-12-12 13:26:07','2026-12-12 13:26:07'),(6,'office_location','United Arab Emirates','string','company','Office location / address',NULL,5,'2026-12-12 13:26:07','2026-12-12 13:26:07'),(7,'service_area','UAE & Global Ports','string','company','Service coverage line',NULL,6,'2026-12-12 13:26:07','2026-12-12 13:26:07'),(8,'port_desk_hours','24/7 Port Desk','string','company','Port desk availability',NULL,7,'2026-12-12 13:26:07','2026-12-12 13:26:07'),(9,'whatsapp_enabled','1','bool','whatsapp','Show floating WhatsApp button',NULL,8,'2026-12-12 13:26:07','2026-12-12 13:26:07'),(10,'whatsapp_phone_number','971568177357','phone','whatsapp','WhatsApp number (international digits, no + or spaces)',NULL,9,'2026-12-12 13:26:07','2026-12-12 13:26:07'),(11,'whatsapp_default_message','Hello HMX Marine, I need assistance for vessel ___ at port ___.','text','whatsapp','Pre-filled message',NULL,10,'2026-12-12 13:26:08','2026-12-12 13:26:08'),(12,'whatsapp_button_label','24/7 Port & Marine Desk','string','whatsapp','Button label',NULL,11,'2026-12-12 13:26:08','2026-12-12 13:26:08'),(13,'rfq_alert_email','Info@hmxmarine.com','email','notifications','Internal RFQ alert recipient',NULL,12,'2026-12-12 13:26:08','2026-12-12 13:26:08'),(14,'rfq_client_confirmation','1','bool','notifications','Email clients a ticket confirmation',NULL,13,'2026-12-12 13:26:08','2026-12-12 13:26:08'),(15,'site_url','https://hmxmarine.com','url','seo','Canonical site URL',NULL,14,'2026-12-12 13:26:08','2026-12-12 13:26:08'),(16,'site_name','HMX Marine','string','seo','Site name (OG / JSON-LD)',NULL,15,'2026-12-12 13:26:08','2026-12-12 13:26:08'),(17,'default_meta_description','HMX Marine (Humaex Shipping Services LLC) — marine electrical & automation, Pre-AMSA / Pre-USCG vessel inspection, and marine spare parts & ship stores for UAE and global ports.','text','seo','Fallback meta description',NULL,16,'2026-12-12 13:26:08','2026-12-12 13:26:08'),(18,'theme_primary_navy','#a23510','color','theme','Primary navy (backgrounds, headers, footers)',NULL,17,'2026-12-13 10:56:31','2026-12-13 12:15:44'),(19,'theme_accent_orange','#35eaed','color','theme','Signal orange (CTAs, accents, urgent port calls)',NULL,18,'2026-12-13 10:56:31','2026-12-13 12:15:45'),(20,'theme_hull_green','#fe06f6','color','theme','Hull green (compliance marks, logo — light surfaces only)',NULL,19,'2026-12-13 10:56:31','2026-12-13 12:15:45');
/*!40000 ALTER TABLE `global_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inquiries`
--

DROP TABLE IF EXISTS `inquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inquiries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ticket_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vessel_name` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `imo_number` varchar(7) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `port_of_call` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `eta` date DEFAULT NULL,
  `urgency` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'standard',
  `category` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `service_id` bigint unsigned DEFAULT NULL,
  `items` json DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachment_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attachment_original_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attachment_mime` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new_rfq',
  `assigned_to` bigint unsigned DEFAULT NULL,
  `status_changed_at` timestamp NULL DEFAULT NULL,
  `source` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'website',
  `source_page` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_notified_at` timestamp NULL DEFAULT NULL,
  `team_notified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `inquiries_ticket_id_unique` (`ticket_id`),
  KEY `inquiries_service_id_foreign` (`service_id`),
  KEY `inquiries_assigned_to_foreign` (`assigned_to`),
  KEY `inquiries_status_created_at_index` (`status`,`created_at`),
  KEY `inquiries_urgency_status_index` (`urgency`,`status`),
  KEY `inquiries_vessel_name_index` (`vessel_name`),
  KEY `inquiries_imo_number_index` (`imo_number`),
  CONSTRAINT `inquiries_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `inquiries_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inquiries`
--

LOCK TABLES `inquiries` WRITE;
/*!40000 ALTER TABLE `inquiries` DISABLE KEYS */;
/*!40000 ALTER TABLE `inquiries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inquiry_activities`
--

DROP TABLE IF EXISTS `inquiry_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inquiry_activities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `inquiry_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `from_status` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_status` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `client_notified` tinyint(1) NOT NULL DEFAULT '0',
  `meta` json DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `inquiry_activities_user_id_foreign` (`user_id`),
  KEY `inquiry_activities_inquiry_id_created_at_index` (`inquiry_id`,`created_at`),
  CONSTRAINT `inquiry_activities_inquiry_id_foreign` FOREIGN KEY (`inquiry_id`) REFERENCES `inquiries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inquiry_activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inquiry_activities`
--

LOCK TABLES `inquiry_activities` WRITE;
/*!40000 ALTER TABLE `inquiry_activities` DISABLE KEYS */;
/*!40000 ALTER TABLE `inquiry_activities` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
INSERT INTO `jobs` VALUES (1,'default','{\"uuid\":\"4c3ded81-feed-4821-8a28-8ce8292d5311\",\"displayName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":5,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":\"10,30,60,180\",\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\RevalidateFrontendJob\\\":1:{s:4:\\\"tags\\\";a:62:{i:0;s:8:\\\"settings\\\";i:1;s:8:\\\"workflow\\\";i:2;s:10:\\\"compliance\\\";i:3;s:9:\\\"divisions\\\";i:4;s:8:\\\"services\\\";i:5;s:27:\\\"service:wheel-house-systems\\\";i:6;s:28:\\\"service:navigation-equipment\\\";i:7;s:41:\\\"service:engine-room-electrical-automation\\\";i:8;s:43:\\\"service:vessel-alarm-monitoring-system-vams\\\";i:9;s:31:\\\"service:fuel-management-systems\\\";i:10;s:52:\\\"service:pressure-temperature-transmitter-calibration\\\";i:11;s:34:\\\"service:cargo-control-room-systems\\\";i:12;s:28:\\\"service:remote-valve-control\\\";i:13;s:36:\\\"service:wbt-cargo-tank-level-gauging\\\";i:14;s:21:\\\"service:odme-mepc-108\\\";i:15;s:47:\\\"service:conventional-addressable-fire-detection\\\";i:16;s:25:\\\"service:ffe-lfa-equipment\\\";i:17;s:64:\\\"service:main-emergency-switchboard-testing-modification-retrofit\\\";i:18;s:28:\\\"service:iccp-hull-protection\\\";i:19;s:24:\\\"service:mgps-antifouling\\\";i:20;s:35:\\\"service:newbuild-engineering-design\\\";i:21;s:37:\\\"service:electrical-power-distribution\\\";i:22;s:41:\\\"service:integrated-automation-ias-ams-pms\\\";i:23;s:37:\\\"service:instrumentation-fluid-systems\\\";i:24;s:37:\\\"service:bridge-safety-vessel-networks\\\";i:25;s:40:\\\"service:procurement-onboard-installation\\\";i:26;s:30:\\\"service:commissioning-handover\\\";i:27;s:39:\\\"service:ai-powered-cctv-fire-monitoring\\\";i:28;s:39:\\\"service:pre-amsa-preparation-assistance\\\";i:29;s:39:\\\"service:pre-uscg-preparation-assistance\\\";i:30;s:44:\\\"service:safety-ism-survey-inspection-reports\\\";i:31;s:54:\\\"service:individual-machinery-troubleshooting-reporting\\\";i:32;s:33:\\\"service:engine-spare-parts-supply\\\";i:33;s:37:\\\"service:electrical-spare-parts-supply\\\";i:34;s:42:\\\"service:navigation-safety-equipment-supply\\\";i:35;s:30:\\\"service:ship-stores-provisions\\\";i:36;s:52:\\\"service:just-in-time-port-delivery-customs-clearance\\\";i:37;s:5:\\\"pages\\\";i:38;s:9:\\\"page:home\\\";i:39;s:10:\\\"page:about\\\";i:40;s:26:\\\"page:electrical-automation\\\";i:41;s:22:\\\"page:vessel-inspection\\\";i:42;s:23:\\\"page:spare-parts-stores\\\";i:43;s:12:\\\"page:contact\\\";i:44;s:7:\\\"catalog\\\";i:45;s:31:\\\"product:main-engine-spare-parts\\\";i:46;s:36:\\\"product:auxiliary-engine-spare-parts\\\";i:47;s:29:\\\"product:generator-spare-parts\\\";i:48;s:24:\\\"product:marine-batteries\\\";i:49;s:24:\\\"product:circuit-breakers\\\";i:50;s:21:\\\"product:marine-cables\\\";i:51;s:26:\\\"product:radar-units-spares\\\";i:52;s:21:\\\"product:gps-receivers\\\";i:53;s:24:\\\"product:ais-transponders\\\";i:54;s:18:\\\"product:life-rafts\\\";i:55;s:41:\\\"product:personal-protective-equipment-ppe\\\";i:56;s:43:\\\"product:fire-fighting-life-saving-equipment\\\";i:57;s:18:\\\"product:provisions\\\";i:58;s:21:\\\"product:bonded-stores\\\";i:59;s:26:\\\"product:deck-engine-stores\\\";i:60;s:20:\\\"product:cabin-stores\\\";i:61;s:5:\\\"media\\\";}}\",\"batchId\":null},\"createdAt\":1797081987,\"delay\":null}',0,NULL,1797081987,1797081987),(2,'default','{\"uuid\":\"fb5e90c3-c9c1-4e87-b24e-80fdea6fdd15\",\"displayName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":5,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":\"10,30,60,180\",\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\RevalidateFrontendJob\\\":1:{s:4:\\\"tags\\\";a:2:{i:0;s:5:\\\"pages\\\";i:1;s:9:\\\"page:home\\\";}}\",\"batchId\":null},\"createdAt\":1797084439,\"delay\":null}',0,NULL,1797084439,1797084439),(3,'default','{\"uuid\":\"de733804-0263-4842-aa2c-04b46ab71744\",\"displayName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":5,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":\"10,30,60,180\",\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\RevalidateFrontendJob\\\":1:{s:4:\\\"tags\\\";a:3:{i:0;s:5:\\\"pages\\\";i:1;s:9:\\\"page:home\\\";i:2;s:5:\\\"media\\\";}}\",\"batchId\":null},\"createdAt\":1797084952,\"delay\":null}',0,NULL,1797084952,1797084952),(4,'default','{\"uuid\":\"5be77580-42cf-4b78-ae75-be1cb9fa217e\",\"displayName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":5,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":\"10,30,60,180\",\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\RevalidateFrontendJob\\\":1:{s:4:\\\"tags\\\";a:3:{i:0;s:5:\\\"pages\\\";i:1;s:9:\\\"page:home\\\";i:2;s:5:\\\"media\\\";}}\",\"batchId\":null},\"createdAt\":1797084966,\"delay\":null}',0,NULL,1797084966,1797084966),(5,'default','{\"uuid\":\"e4d40807-c993-4db3-b025-b7337aff2b3d\",\"displayName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":5,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":\"10,30,60,180\",\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\RevalidateFrontendJob\\\":1:{s:4:\\\"tags\\\";a:3:{i:0;s:5:\\\"pages\\\";i:1;s:9:\\\"page:home\\\";i:2;s:5:\\\"media\\\";}}\",\"batchId\":null},\"createdAt\":1797085456,\"delay\":null}',0,NULL,1797085456,1797085456),(6,'default','{\"uuid\":\"ab2641a9-167d-4711-93a6-bcf4079fb01c\",\"displayName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":5,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":\"10,30,60,180\",\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\RevalidateFrontendJob\\\":1:{s:4:\\\"tags\\\";a:3:{i:0;s:5:\\\"pages\\\";i:1;s:9:\\\"page:home\\\";i:2;s:5:\\\"media\\\";}}\",\"batchId\":null},\"createdAt\":1797085457,\"delay\":null}',0,NULL,1797085457,1797085457),(7,'default','{\"uuid\":\"25a2361f-b99f-428b-a710-8b0c6ffb3a3b\",\"displayName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":5,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":\"10,30,60,180\",\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\RevalidateFrontendJob\\\":1:{s:4:\\\"tags\\\";a:3:{i:0;s:5:\\\"pages\\\";i:1;s:9:\\\"page:home\\\";i:2;s:5:\\\"media\\\";}}\",\"batchId\":null},\"createdAt\":1797085459,\"delay\":null}',0,NULL,1797085459,1797085459),(8,'default','{\"uuid\":\"97eb765f-6c58-4906-b4b4-57b1986b6629\",\"displayName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":5,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":\"10,30,60,180\",\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\RevalidateFrontendJob\\\":1:{s:4:\\\"tags\\\";a:3:{i:0;s:5:\\\"pages\\\";i:1;s:9:\\\"page:home\\\";i:2;s:5:\\\"media\\\";}}\",\"batchId\":null},\"createdAt\":1797085511,\"delay\":null}',0,NULL,1797085511,1797085511),(9,'default','{\"uuid\":\"ad6ab582-50ea-4068-b7d2-636354ec2a1f\",\"displayName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":5,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":\"10,30,60,180\",\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\RevalidateFrontendJob\\\":1:{s:4:\\\"tags\\\";a:3:{i:0;s:5:\\\"pages\\\";i:1;s:9:\\\"page:home\\\";i:2;s:5:\\\"media\\\";}}\",\"batchId\":null},\"createdAt\":1797085544,\"delay\":null}',0,NULL,1797085544,1797085544),(10,'default','{\"uuid\":\"3740f8e1-fb44-437a-82fe-517158e07814\",\"displayName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":5,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":\"10,30,60,180\",\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\RevalidateFrontendJob\\\":1:{s:4:\\\"tags\\\";a:3:{i:0;s:5:\\\"pages\\\";i:1;s:10:\\\"page:about\\\";i:2;s:5:\\\"media\\\";}}\",\"batchId\":null},\"createdAt\":1797086699,\"delay\":null}',0,NULL,1797086699,1797086699),(11,'default','{\"uuid\":\"243b0a9b-586c-47d9-90b7-cf76c68467d5\",\"displayName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":5,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":\"10,30,60,180\",\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\RevalidateFrontendJob\\\":1:{s:4:\\\"tags\\\";a:3:{i:0;s:5:\\\"pages\\\";i:1;s:9:\\\"page:home\\\";i:2;s:5:\\\"media\\\";}}\",\"batchId\":null},\"createdAt\":1797088565,\"delay\":null}',0,NULL,1797088565,1797088565),(12,'default','{\"uuid\":\"f1de7d26-9327-450a-891f-9a2e6872d33f\",\"displayName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":5,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":\"10,30,60,180\",\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\RevalidateFrontendJob\\\":1:{s:4:\\\"tags\\\";a:3:{i:0;s:5:\\\"pages\\\";i:1;s:9:\\\"page:home\\\";i:2;s:5:\\\"media\\\";}}\",\"batchId\":null},\"createdAt\":1797088573,\"delay\":null}',0,NULL,1797088573,1797088573),(13,'default','{\"uuid\":\"ac3db6e9-9583-4fe1-aa60-ecd83900bc99\",\"displayName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":5,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":\"10,30,60,180\",\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\RevalidateFrontendJob\\\":1:{s:4:\\\"tags\\\";a:62:{i:0;s:8:\\\"settings\\\";i:1;s:8:\\\"workflow\\\";i:2;s:10:\\\"compliance\\\";i:3;s:9:\\\"divisions\\\";i:4;s:8:\\\"services\\\";i:5;s:27:\\\"service:wheel-house-systems\\\";i:6;s:28:\\\"service:navigation-equipment\\\";i:7;s:41:\\\"service:engine-room-electrical-automation\\\";i:8;s:43:\\\"service:vessel-alarm-monitoring-system-vams\\\";i:9;s:31:\\\"service:fuel-management-systems\\\";i:10;s:52:\\\"service:pressure-temperature-transmitter-calibration\\\";i:11;s:34:\\\"service:cargo-control-room-systems\\\";i:12;s:28:\\\"service:remote-valve-control\\\";i:13;s:36:\\\"service:wbt-cargo-tank-level-gauging\\\";i:14;s:21:\\\"service:odme-mepc-108\\\";i:15;s:47:\\\"service:conventional-addressable-fire-detection\\\";i:16;s:25:\\\"service:ffe-lfa-equipment\\\";i:17;s:64:\\\"service:main-emergency-switchboard-testing-modification-retrofit\\\";i:18;s:28:\\\"service:iccp-hull-protection\\\";i:19;s:24:\\\"service:mgps-antifouling\\\";i:20;s:35:\\\"service:newbuild-engineering-design\\\";i:21;s:37:\\\"service:electrical-power-distribution\\\";i:22;s:41:\\\"service:integrated-automation-ias-ams-pms\\\";i:23;s:37:\\\"service:instrumentation-fluid-systems\\\";i:24;s:37:\\\"service:bridge-safety-vessel-networks\\\";i:25;s:40:\\\"service:procurement-onboard-installation\\\";i:26;s:30:\\\"service:commissioning-handover\\\";i:27;s:39:\\\"service:ai-powered-cctv-fire-monitoring\\\";i:28;s:39:\\\"service:pre-amsa-preparation-assistance\\\";i:29;s:39:\\\"service:pre-uscg-preparation-assistance\\\";i:30;s:44:\\\"service:safety-ism-survey-inspection-reports\\\";i:31;s:54:\\\"service:individual-machinery-troubleshooting-reporting\\\";i:32;s:33:\\\"service:engine-spare-parts-supply\\\";i:33;s:37:\\\"service:electrical-spare-parts-supply\\\";i:34;s:42:\\\"service:navigation-safety-equipment-supply\\\";i:35;s:30:\\\"service:ship-stores-provisions\\\";i:36;s:52:\\\"service:just-in-time-port-delivery-customs-clearance\\\";i:37;s:5:\\\"pages\\\";i:38;s:9:\\\"page:home\\\";i:39;s:10:\\\"page:about\\\";i:40;s:26:\\\"page:electrical-automation\\\";i:41;s:22:\\\"page:vessel-inspection\\\";i:42;s:23:\\\"page:spare-parts-stores\\\";i:43;s:12:\\\"page:contact\\\";i:44;s:7:\\\"catalog\\\";i:45;s:31:\\\"product:main-engine-spare-parts\\\";i:46;s:36:\\\"product:auxiliary-engine-spare-parts\\\";i:47;s:29:\\\"product:generator-spare-parts\\\";i:48;s:24:\\\"product:marine-batteries\\\";i:49;s:24:\\\"product:circuit-breakers\\\";i:50;s:21:\\\"product:marine-cables\\\";i:51;s:26:\\\"product:radar-units-spares\\\";i:52;s:21:\\\"product:gps-receivers\\\";i:53;s:24:\\\"product:ais-transponders\\\";i:54;s:18:\\\"product:life-rafts\\\";i:55;s:41:\\\"product:personal-protective-equipment-ppe\\\";i:56;s:43:\\\"product:fire-fighting-life-saving-equipment\\\";i:57;s:18:\\\"product:provisions\\\";i:58;s:21:\\\"product:bonded-stores\\\";i:59;s:26:\\\"product:deck-engine-stores\\\";i:60;s:20:\\\"product:cabin-stores\\\";i:61;s:5:\\\"media\\\";}}\",\"batchId\":null},\"createdAt\":1797154724,\"delay\":null}',0,NULL,1797154724,1797154724),(14,'default','{\"uuid\":\"5354b2f0-6462-496c-b33e-c494237645c7\",\"displayName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":5,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":\"10,30,60,180\",\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\RevalidateFrontendJob\\\":1:{s:4:\\\"tags\\\";a:1:{i:0;s:8:\\\"settings\\\";}}\",\"batchId\":null},\"createdAt\":1797159392,\"delay\":null}',0,NULL,1797159392,1797159392),(15,'default','{\"uuid\":\"adb422cc-ece6-436f-92e3-0626bef4b7ae\",\"displayName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":5,\"maxExceptions\":null,\"failOnTimeout\":false,\"countCrashesAsExceptions\":false,\"backoff\":\"10,30,60,180\",\"timeout\":null,\"retryUntil\":null,\"deleteWhenMissingModels\":false,\"data\":{\"commandName\":\"App\\\\Jobs\\\\RevalidateFrontendJob\",\"command\":\"O:30:\\\"App\\\\Jobs\\\\RevalidateFrontendJob\\\":1:{s:4:\\\"tags\\\";a:1:{i:0;s:8:\\\"settings\\\";}}\",\"batchId\":null},\"createdAt\":1797164145,\"delay\":null}',0,NULL,1797164145,1797164145);
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `media` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `mediable_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mediable_id` bigint unsigned DEFAULT NULL,
  `collection` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'gallery',
  `kind` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'image',
  `disk` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'public',
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `variants` json DEFAULT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mime_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `size_bytes` int unsigned NOT NULL DEFAULT '0',
  `width` smallint unsigned DEFAULT NULL,
  `height` smallint unsigned DEFAULT NULL,
  `alt` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `caption` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `uploaded_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `media_mediable_type_mediable_id_index` (`mediable_type`,`mediable_id`),
  KEY `media_uploaded_by_foreign` (`uploaded_by`),
  KEY `media_owner_collection_idx` (`mediable_type`,`mediable_id`,`collection`,`sort_order`),
  CONSTRAINT `media_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media`
--

LOCK TABLES `media` WRITE;
/*!40000 ALTER TABLE `media` DISABLE KEYS */;
INSERT INTO `media` VALUES (1,'page',3,'downloads','document','public','documents/2026/12/001ccd50-aaee-4721-80d3-7274972a37f3.pdf',NULL,'HMX_Marine_Shipbuilding_Brochure.pdf','application/pdf',11390936,NULL,NULL,'HMX Marine — Shipbuilding Electrical & Automation Brochure (PDF)',NULL,1,NULL,'2026-12-12 13:26:16','2026-12-12 13:26:16'),(4,'page',2,'background','image','public','media/2026/12/0c40d29b-1a9f-4f01-9c52-e4ea9302c4e2-552.webp','{\"480\": \"media/2026/12/0c40d29b-1a9f-4f01-9c52-e4ea9302c4e2-480.webp\", \"552\": \"media/2026/12/0c40d29b-1a9f-4f01-9c52-e4ea9302c4e2-552.webp\"}','design-drawings.jpg','image/webp',19092,552,261,'','Illustrative imagery',1,NULL,'2026-12-12 13:26:22','2026-12-12 13:26:22'),(5,'page',2,'background','image','public','media/2026/12/d7f1f28e-1bd7-4b28-9f8f-65c7fc9edcf1-552.webp','{\"480\": \"media/2026/12/d7f1f28e-1bd7-4b28-9f8f-65c7fc9edcf1-480.webp\", \"552\": \"media/2026/12/d7f1f28e-1bd7-4b28-9f8f-65c7fc9edcf1-552.webp\"}','engineer-inspection.jpg','image/webp',22454,552,261,'','Illustrative imagery',2,NULL,'2026-12-12 13:26:22','2026-12-12 13:26:22'),(6,'page',3,'background','image','public','media/2026/12/b6e672c9-3b35-445e-8a69-32241c71bdf7-551.webp','{\"480\": \"media/2026/12/b6e672c9-3b35-445e-8a69-32241c71bdf7-480.webp\", \"551\": \"media/2026/12/b6e672c9-3b35-445e-8a69-32241c71bdf7-551.webp\"}','switchboard-room.jpg','image/webp',33766,551,926,'','Illustrative imagery',1,NULL,'2026-12-12 13:26:22','2026-12-12 13:26:22'),(7,'page',3,'background','image','public','media/2026/12/3a8d5c03-5d8d-4506-8615-9cec9d9a4440-551.webp','{\"480\": \"media/2026/12/3a8d5c03-5d8d-4506-8615-9cec9d9a4440-480.webp\", \"551\": \"media/2026/12/3a8d5c03-5d8d-4506-8615-9cec9d9a4440-551.webp\"}','engine-control-room.jpg','image/webp',30586,551,261,'','Illustrative imagery',2,NULL,'2026-12-12 13:26:23','2026-12-12 13:26:23'),(8,'page',3,'background','image','public','media/2026/12/ccf9ce25-e619-48eb-9707-61d6a64c930b-1024.webp','{\"480\": \"media/2026/12/ccf9ce25-e619-48eb-9707-61d6a64c930b-480.webp\", \"960\": \"media/2026/12/ccf9ce25-e619-48eb-9707-61d6a64c930b-960.webp\", \"1024\": \"media/2026/12/ccf9ce25-e619-48eb-9707-61d6a64c930b-1024.webp\"}','newbuild-dry-dock.jpg','image/webp',180044,1024,1448,'','Illustrative imagery',3,NULL,'2026-12-12 13:26:24','2026-12-12 13:26:24'),(9,'page',4,'background','image','public','media/2026/12/e4c88f5d-b94e-4e8a-8431-a3972885f9d1-552.webp','{\"480\": \"media/2026/12/e4c88f5d-b94e-4e8a-8431-a3972885f9d1-480.webp\", \"552\": \"media/2026/12/e4c88f5d-b94e-4e8a-8431-a3972885f9d1-552.webp\"}','engineer-inspection.jpg','image/webp',22454,552,261,'','Illustrative imagery',1,NULL,'2026-12-12 13:26:24','2026-12-12 13:26:24'),(10,'page',4,'background','image','public','media/2026/12/f813ca42-3061-48da-9c5c-d6db885f4c7f-551.webp','{\"480\": \"media/2026/12/f813ca42-3061-48da-9c5c-d6db885f4c7f-480.webp\", \"551\": \"media/2026/12/f813ca42-3061-48da-9c5c-d6db885f4c7f-551.webp\"}','bridge-console.jpg','image/webp',23112,551,261,'','Illustrative imagery',2,NULL,'2026-12-12 13:26:24','2026-12-12 13:26:24'),(11,'page',5,'background','image','public','media/2026/12/6c9943c9-3ce6-4220-b87d-b8fdb047bc73-552.webp','{\"480\": \"media/2026/12/6c9943c9-3ce6-4220-b87d-b8fdb047bc73-480.webp\", \"552\": \"media/2026/12/6c9943c9-3ce6-4220-b87d-b8fdb047bc73-552.webp\"}','pipework-valves.jpg','image/webp',33072,552,928,'','Illustrative imagery',1,NULL,'2026-12-12 13:26:25','2026-12-12 13:26:25'),(12,'page',5,'background','image','public','media/2026/12/0fec92de-e4de-4c41-9d73-d9beb4b0f0ee-551.webp','{\"480\": \"media/2026/12/0fec92de-e4de-4c41-9d73-d9beb4b0f0ee-480.webp\", \"551\": \"media/2026/12/0fec92de-e4de-4c41-9d73-d9beb4b0f0ee-551.webp\"}','ship-at-sea.jpg','image/webp',28372,551,316,'','Illustrative imagery',2,NULL,'2026-12-12 13:26:25','2026-12-12 13:26:25'),(13,'page',6,'background','image','public','media/2026/12/9554f92f-0f78-4e6d-be32-914f7899cb96-551.webp','{\"480\": \"media/2026/12/9554f92f-0f78-4e6d-be32-914f7899cb96-480.webp\", \"551\": \"media/2026/12/9554f92f-0f78-4e6d-be32-914f7899cb96-551.webp\"}','bridge-console.jpg','image/webp',23112,551,261,'','Illustrative imagery',1,NULL,'2026-12-12 13:26:25','2026-12-12 13:26:25'),(16,'page',2,'gallery','image','public','media/2026/12/c4a31889-8d2d-41a0-88a3-6f98ef1089fb-1600.webp','{\"480\": \"media/2026/12/c4a31889-8d2d-41a0-88a3-6f98ef1089fb-480.webp\", \"960\": \"media/2026/12/c4a31889-8d2d-41a0-88a3-6f98ef1089fb-960.webp\", \"1600\": \"media/2026/12/c4a31889-8d2d-41a0-88a3-6f98ef1089fb-1600.webp\", \"1672\": \"media/2026/12/c4a31889-8d2d-41a0-88a3-6f98ef1089fb-1672.webp\"}','Building Scalable Laravel Architecture.png','image/webp',71586,1600,900,NULL,NULL,1,1,'2026-12-12 14:44:59','2026-12-12 14:44:59'),(17,'page',1,'background','image','public','media/2026/12/b195bf5b-0ca9-4783-95da-2aa5352da888-551.webp','{\"480\": \"media/2026/12/b195bf5b-0ca9-4783-95da-2aa5352da888-480.webp\", \"551\": \"media/2026/12/b195bf5b-0ca9-4783-95da-2aa5352da888-551.webp\"}','ship-at-sea.jpg','image/webp',28372,551,316,'','Illustrative imagery',1,NULL,'2026-12-13 09:38:41','2026-12-13 09:38:41'),(18,'page',1,'background','image','public','media/2026/12/309386c5-21b5-4a08-b960-b2e811554653-551.webp','{\"480\": \"media/2026/12/309386c5-21b5-4a08-b960-b2e811554653-480.webp\", \"551\": \"media/2026/12/309386c5-21b5-4a08-b960-b2e811554653-551.webp\"}','engine-control-room.jpg','image/webp',30586,551,261,'','Illustrative imagery',2,NULL,'2026-12-13 09:38:42','2026-12-13 09:38:42');
/*!40000 ALTER TABLE `media` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_10_063936_create_personal_access_tokens_table',1),(5,'2026_12_10_100001_create_hmx_cms_tables',1),(6,'2026_12_10_100002_create_hmx_catalog_tables',1),(7,'2026_12_10_100003_create_hmx_crm_tables',1),(8,'2026_12_10_100004_add_track_to_services_table',1),(9,'2026_12_10_100005_preserve_page_sections_key_order',1),(10,'2026_12_10_100006_allow_general_enquiries_on_inquiries',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `route_path` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nav_label` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `eyebrow` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lead` text COLLATE utf8mb4_unicode_ci,
  `body` longtext COLLATE utf8mb4_unicode_ci,
  `sections` longtext COLLATE utf8mb4_unicode_ci,
  `meta_title` varchar(70) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(170) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `canonical_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `robots_index` tinyint(1) NOT NULL DEFAULT '1',
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pages_slug_unique` (`slug`),
  UNIQUE KEY `pages_route_path_unique` (`route_path`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (1,'home','/','Home','Marine Electrical, Vessel Inspection & Ship Supply for UAE and Global Ports','Humaex Shipping Services LLC','Shipboard electrical and automation repairs, Pre-AMSA and Pre-USCG inspection readiness, and spare parts & ship stores delivered to the vessel — run by marine engineers from a 24/7 port desk.',NULL,'{\"hero\":{\"primary_cta\":\"Request an Engineer\",\"secondary_cta\":\"Send Requisition\"},\"urgent\":{\"title\":\"24\\/7 Urgent Port Call\",\"text\":\"Vessel alongside or at anchor with a fault before sailing or inspection? Call or WhatsApp the port desk with the vessel name, port and ETA.\"},\"divisions\":{\"title\":\"Three divisions. One point of contact onboard.\"},\"workflow\":{\"title\":\"Execution methodology\"},\"compliance\":{\"title\":\"Inspection & regulatory frameworks we prepare vessels for\"},\"featured\":{\"title\":\"Frequently requested systems\"},\"quick_rfq\":{\"title\":\"Quick RFQ\",\"text\":\"Vessel name, port of call and what you need \\u2014 the port desk replies with a ticket ID.\"}}','HMX Marine | Marine Electrical, Vessel Inspection & Ship Supply UAE','Marine electrical & automation repairs, Pre-AMSA / Pre-USCG inspection readiness and marine spare parts & ship stores for UAE and global ports. 24/7 port desk.',NULL,1,1,1,'2026-12-12 13:26:09','2026-12-13 09:38:31'),(2,'about','/about','About','About HMX Marine','About HMX Marine','Humaex Shipping Services LLC is a UAE marine services company providing electrical & automation engineering, vessel inspection & survey, and marine supply to ship owners, managers and superintendents.',NULL,'{\"objective\":{\"title\":\"Objective\",\"text\":\"To keep vessels operational, compliant and on schedule by resolving electrical, automation and machinery faults during the port stay and supplying the parts and stores the vessel needs.\"},\"vision\":{\"title\":\"Vision\",\"text\":\"To be the marine engineering partner superintendents call first in UAE and global ports for onboard technical support and inspection readiness.\"},\"mission\":{\"title\":\"Mission\",\"text\":\"To attend vessels promptly, diagnose accurately, repair to class and port state requirements, test before handover, and report clearly to the owner and Chief Engineer.\"},\"leadership\":{\"title\":\"Chief Engineers & Master Mariners\",\"text\":\"HMX Marine\\u2019s technical work is led by seagoing professionals \\u2014 Chief Engineers and Master Mariners \\u2014 who have run engine rooms and bridges themselves and understand what a port state inspector checks.\",\"roles\":[{\"role\":\"Chief Engineers\",\"focus\":\"Machinery, electrical and automation diagnostics; repair planning and supervision.\"},{\"role\":\"Master Mariners\",\"focus\":\"Navigation, safety and ISM readiness; Pre-AMSA \\/ Pre-USCG inspections.\"},{\"role\":\"Electro-Technical Engineers\",\"focus\":\"Switchboards, VAMS, fire detection, ICCP \\/ MGPS and instrumentation calibration.\"}]},\"quality\":{\"title\":\"Quality Assurance\",\"items\":[\"Every job follows the Assessment \\u2192 Planning \\u2192 Repairing \\u2192 Testing sequence.\",\"Systems are function-tested and results recorded before handover.\",\"Written service and inspection reports issued to the owner \\/ superintendent.\",\"Work planned against applicable SOLAS, MARPOL, ISM and port state requirements.\"]},\"gallery\":{\"title\":\"Onboard & facility\"}}','About HMX Marine | Humaex Shipping Services LLC','Humaex Shipping Services LLC (HMX Marine) — UAE marine engineering led by Chief Engineers and Master Mariners. Objective, vision, mission and quality assurance.',NULL,1,1,2,'2026-12-12 13:26:09','2026-12-12 13:26:09'),(3,'electrical-automation','/electrical-automation','Electrical & Automation','Marine Electrical & Automation','Division 01','Troubleshooting, testing, calibration and retrofit for vessels in service — and electrical & automation design, supply, installation and commissioning for newbuild projects.',NULL,'{\"in_service\":{\"title\":\"Vessels in Service\",\"text\":\"Wheel house, engine room and cargo control room systems \\u2014 from main and emergency switchboards to VAMS, ODME, ICCP and MGPS \\u2014 attended during the port stay.\"},\"newbuild\":{\"title\":\"Newbuild Projects\",\"audience\":\"For shipyards, vessel owners and naval architects\",\"text\":\"Design, supply, installation and commissioning of the vessel\\u2019s electrical and automation systems, planned with the shipyard and OEMs through sea trials and handover.\",\"brief_title\":\"Let\\u2019s scope your next newbuild.\",\"brief_text\":\"We can develop the electrical and automation scope, identify shipyard and OEM interfaces, and plan the work through sea trials and handover.\",\"brief_items\":[\"Vessel particulars\",\"General arrangement\",\"Owner\\u2019s technical specification\",\"Class and flag\",\"Planned delivery date\"],\"cta\":\"Scope a Newbuild\",\"brochure_label\":\"Download Shipbuilding Brochure (PDF)\"},\"request\":{\"label\":\"Request Engineer\"}}','Marine Electrical & Automation | Retrofit & Newbuild | HMX Marine','Switchboard testing & retrofit, VAMS, ODME (MEPC 108), ICCP, MGPS for vessels in service, plus newbuild electrical & automation design to commissioning.',NULL,1,1,3,'2026-12-12 13:26:09','2026-12-12 13:26:09'),(4,'vessel-inspection','/vessel-inspection','Vessel Inspection','Vessel Inspection & Survey','Division 02','Pre-AMSA and Pre-USCG preparation, safety and ISM survey inspection reports, and individual machinery troubleshooting — so deficiencies are closed before the port state inspector boards.',NULL,'{\"services\":{\"title\":\"Inspection & survey services\"},\"checklist\":{\"title\":\"Pre-inspection checklist\",\"text\":\"Download the HMX Marine pre-inspection checklist to review common deficiency areas with your crew before arrival.\"},\"booking\":{\"title\":\"Book an urgent survey\",\"text\":\"Give us the vessel name, IMO number, port and ETA. We confirm attendance and inspector availability.\"}}','Pre-AMSA & Pre-USCG Inspection, ISM Survey | HMX Marine','Pre-AMSA and Pre-USCG preparation assistance, safety & ISM survey inspection reports and machinery troubleshooting reports for vessels in UAE and global ports.',NULL,1,1,4,'2026-12-12 13:26:09','2026-12-12 13:26:09'),(5,'spare-parts-stores','/spare-parts-stores','Spare Parts & Stores','Marine Spare Parts & Ship Stores','Division 03','Engine, electrical, navigation and safety spares with provisions, bonded, deck, engine and cabin stores — delivered just in time to the vessel with customs clearance handled.',NULL,'{\"catalog\":{\"title\":\"Supply catalog\"},\"delivery\":{\"title\":\"Worldwide just-in-time port delivery\",\"text\":\"Supply timed to the vessel\\u2019s ETA, with customs clearance arranged for delivery alongside or at anchorage.\"}}','Marine Spare Parts & Ship Stores Supply | HMX Marine','Marine engine, electrical, navigation and safety spares, provisions and bonded stores — just-in-time delivery and customs clearance for UAE and worldwide ports.',NULL,1,1,5,'2026-12-12 13:26:09','2026-12-12 13:26:09'),(6,'contact','/contact','Contact','Contact & 24/7 Port Desk','24/7 Port Desk','Send an RFQ with vessel and port details, attach your requisition, or reach the port desk directly on phone or WhatsApp.',NULL,'{\"form\":{\"title\":\"Maritime RFQ\"},\"coverage\":{\"title\":\"Port coverage\",\"items\":[{\"label\":\"UAE ports\",\"text\":\"Engineer attendance and supply delivery.\"},{\"label\":\"Worldwide ports\",\"text\":\"Just-in-time spare parts and stores delivery with customs clearance.\"}]}}','Contact HMX Marine | 24/7 Port Desk & RFQ','Contact HMX Marine’s 24/7 port desk: +971-56 81 77 357, Info@hmxmarine.com. Send an RFQ with vessel name, IMO number, port of call and ETA.',NULL,1,1,6,'2026-12-12 13:26:09','2026-12-12 13:26:09');
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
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
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_categories`
--

DROP TABLE IF EXISTS `product_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_categories`
--

LOCK TABLES `product_categories` WRITE;
/*!40000 ALTER TABLE `product_categories` DISABLE KEYS */;
INSERT INTO `product_categories` VALUES (1,'engine','Engine Parts','Spares for main engines, auxiliary engines and generators.',1,'2026-12-12 13:26:09','2026-12-12 13:26:09'),(2,'electrical','Electrical Parts','Batteries, breakers and marine cables for shipboard electrical systems.',2,'2026-12-12 13:26:10','2026-12-12 13:26:10'),(3,'navigation','Navigation Equipment','Bridge navigation equipment and spares.',3,'2026-12-12 13:26:10','2026-12-12 13:26:10'),(4,'safety','Safety, FFE & LFA','Life-saving appliances, fire-fighting equipment and PPE.',4,'2026-12-12 13:26:10','2026-12-12 13:26:10'),(5,'ship-stores','Ship Stores','Provisions, bonded, deck, engine and cabin stores.',5,'2026-12-12 13:26:10','2026-12-12 13:26:10');
/*!40000 ALTER TABLE `product_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_category_id` bigint unsigned NOT NULL,
  `slug` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `part_number` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `manufacturer` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `summary` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `specs` json DEFAULT NULL,
  `unit` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `meta_title` varchar(70) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(170) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_product_category_id_is_active_sort_order_index` (`product_category_id`,`is_active`,`sort_order`),
  FULLTEXT KEY `products_name_summary_part_number_manufacturer_fulltext` (`name`,`summary`,`part_number`,`manufacturer`),
  CONSTRAINT `products_product_category_id_foreign` FOREIGN KEY (`product_category_id`) REFERENCES `product_categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,1,'main-engine-spare-parts','Main Engine Spare Parts',NULL,NULL,'Spares for main propulsion engines supplied against maker part numbers.',NULL,'[{\"label\": \"Category\", \"value\": \"Engine Parts\"}, {\"label\": \"Quote requires\", \"value\": \"Engine maker, model, serial no., part no. / drawing ref.\"}, {\"label\": \"Delivery\", \"value\": \"Just-in-time to vessel — UAE & worldwide ports\"}, {\"label\": \"Customs\", \"value\": \"Clearance handled by HMX Marine\"}]','lot',1,1,1,'Main Engine Spare Parts — Marine Supply | HMX Marine','Spares for main propulsion engines supplied against maker part numbers. Request a quote from HMX Marine for delivery to UAE and global ports.','2026-12-12 13:26:09','2026-12-12 13:26:09'),(2,1,'auxiliary-engine-spare-parts','Auxiliary Engine Spare Parts',NULL,NULL,'Spares for auxiliary engines supplied against maker part numbers.',NULL,'[{\"label\": \"Category\", \"value\": \"Engine Parts\"}, {\"label\": \"Quote requires\", \"value\": \"Engine maker, model, serial no., part no. / drawing ref.\"}, {\"label\": \"Delivery\", \"value\": \"Just-in-time to vessel — UAE & worldwide ports\"}, {\"label\": \"Customs\", \"value\": \"Clearance handled by HMX Marine\"}]','lot',0,1,2,'Auxiliary Engine Spare Parts — Marine Supply | HMX Marine','Spares for auxiliary engines supplied against maker part numbers. Request a quote from HMX Marine for delivery to UAE and global ports.','2026-12-12 13:26:10','2026-12-12 13:26:10'),(3,1,'generator-spare-parts','Generator Spare Parts',NULL,NULL,'Spares for shipboard generators and alternators.',NULL,'[{\"label\": \"Category\", \"value\": \"Engine Parts\"}, {\"label\": \"Quote requires\", \"value\": \"Generator maker, model, rating, part no.\"}, {\"label\": \"Delivery\", \"value\": \"Just-in-time to vessel — UAE & worldwide ports\"}, {\"label\": \"Customs\", \"value\": \"Clearance handled by HMX Marine\"}]','lot',0,1,3,'Generator Spare Parts — Marine Supply | HMX Marine','Spares for shipboard generators and alternators. Request a quote from HMX Marine for delivery to UAE and global ports.','2026-12-12 13:26:10','2026-12-12 13:26:10'),(4,2,'marine-batteries','Marine Batteries',NULL,NULL,'Batteries for emergency, starting and equipment supply.',NULL,'[{\"label\": \"Category\", \"value\": \"Electrical Parts\"}, {\"label\": \"Quote requires\", \"value\": \"Type, voltage, capacity (Ah), dimensions, application\"}, {\"label\": \"Delivery\", \"value\": \"Just-in-time to vessel — UAE & worldwide ports\"}, {\"label\": \"Customs\", \"value\": \"Clearance handled by HMX Marine\"}]','lot',1,1,1,'Marine Batteries — Marine Supply | HMX Marine','Batteries for emergency, starting and equipment supply. Request a quote from HMX Marine for delivery to UAE and global ports.','2026-12-12 13:26:10','2026-12-12 13:26:10'),(5,2,'circuit-breakers','Circuit Breakers',NULL,NULL,'Breakers for main and emergency switchboards and distribution panels.',NULL,'[{\"label\": \"Category\", \"value\": \"Electrical Parts\"}, {\"label\": \"Quote requires\", \"value\": \"Maker, model, frame / rated current, poles, trip unit\"}, {\"label\": \"Delivery\", \"value\": \"Just-in-time to vessel — UAE & worldwide ports\"}, {\"label\": \"Customs\", \"value\": \"Clearance handled by HMX Marine\"}]','lot',0,1,2,'Circuit Breakers — Marine Supply | HMX Marine','Breakers for main and emergency switchboards and distribution panels. Request a quote from HMX Marine for delivery to UAE and global ports.','2026-12-12 13:26:10','2026-12-12 13:26:10'),(6,2,'marine-cables','Marine Cables',NULL,NULL,'Marine-grade power, control and signal cables.',NULL,'[{\"label\": \"Category\", \"value\": \"Electrical Parts\"}, {\"label\": \"Quote requires\", \"value\": \"Cable type, cores × size, length, application\"}, {\"label\": \"Delivery\", \"value\": \"Just-in-time to vessel — UAE & worldwide ports\"}, {\"label\": \"Customs\", \"value\": \"Clearance handled by HMX Marine\"}]','lot',0,1,3,'Marine Cables — Marine Supply | HMX Marine','Marine-grade power, control and signal cables. Request a quote from HMX Marine for delivery to UAE and global ports.','2026-12-12 13:26:10','2026-12-12 13:26:10'),(7,3,'radar-units-spares','Radar Units & Spares',NULL,NULL,'Radar units and spares for bridge navigation.',NULL,'[{\"label\": \"Category\", \"value\": \"Navigation Equipment\"}, {\"label\": \"Quote requires\", \"value\": \"Maker, model, band (X / S), part no.\"}, {\"label\": \"Delivery\", \"value\": \"Just-in-time to vessel — UAE & worldwide ports\"}, {\"label\": \"Customs\", \"value\": \"Clearance handled by HMX Marine\"}]','lot',1,1,1,'Radar Units & Spares — Marine Supply | HMX Marine','Radar units and spares for bridge navigation. Request a quote from HMX Marine for delivery to UAE and global ports.','2026-12-12 13:26:10','2026-12-12 13:26:10'),(8,3,'gps-receivers','GPS Receivers',NULL,NULL,'GPS receivers and antennas.',NULL,'[{\"label\": \"Category\", \"value\": \"Navigation Equipment\"}, {\"label\": \"Quote requires\", \"value\": \"Maker, model, interface requirements\"}, {\"label\": \"Delivery\", \"value\": \"Just-in-time to vessel — UAE & worldwide ports\"}, {\"label\": \"Customs\", \"value\": \"Clearance handled by HMX Marine\"}]','lot',0,1,2,'GPS Receivers — Marine Supply | HMX Marine','GPS receivers and antennas. Request a quote from HMX Marine for delivery to UAE and global ports.','2026-12-12 13:26:10','2026-12-12 13:26:10'),(9,3,'ais-transponders','AIS Transponders',NULL,NULL,'AIS transponders and spares.',NULL,'[{\"label\": \"Category\", \"value\": \"Navigation Equipment\"}, {\"label\": \"Quote requires\", \"value\": \"Maker, model, class, part no.\"}, {\"label\": \"Delivery\", \"value\": \"Just-in-time to vessel — UAE & worldwide ports\"}, {\"label\": \"Customs\", \"value\": \"Clearance handled by HMX Marine\"}]','lot',0,1,3,'AIS Transponders — Marine Supply | HMX Marine','AIS transponders and spares. Request a quote from HMX Marine for delivery to UAE and global ports.','2026-12-12 13:26:10','2026-12-12 13:26:10'),(10,4,'life-rafts','Life Rafts',NULL,NULL,'Life rafts supplied to the vessel.',NULL,'[{\"label\": \"Category\", \"value\": \"Safety, FFE & LFA\"}, {\"label\": \"Quote requires\", \"value\": \"Capacity (persons), launching type, flag requirements\"}, {\"label\": \"Delivery\", \"value\": \"Just-in-time to vessel — UAE & worldwide ports\"}, {\"label\": \"Customs\", \"value\": \"Clearance handled by HMX Marine\"}]','lot',1,1,1,'Life Rafts — Marine Supply | HMX Marine','Life rafts supplied to the vessel. Request a quote from HMX Marine for delivery to UAE and global ports.','2026-12-12 13:26:10','2026-12-12 13:26:10'),(11,4,'personal-protective-equipment-ppe','Personal Protective Equipment (PPE)',NULL,NULL,'PPE for deck and engine crew.',NULL,'[{\"label\": \"Category\", \"value\": \"Safety, FFE & LFA\"}, {\"label\": \"Quote requires\", \"value\": \"Item, size breakdown, quantity\"}, {\"label\": \"Delivery\", \"value\": \"Just-in-time to vessel — UAE & worldwide ports\"}, {\"label\": \"Customs\", \"value\": \"Clearance handled by HMX Marine\"}]','lot',0,1,2,'Personal Protective Equipment (PPE) — Marine Supply | HMX Marine','PPE for deck and engine crew. Request a quote from HMX Marine for delivery to UAE and global ports.','2026-12-12 13:26:10','2026-12-12 13:26:10'),(12,4,'fire-fighting-life-saving-equipment','Fire-Fighting & Life-Saving Equipment',NULL,NULL,'FFE and LFA items supplied against requisition.',NULL,'[{\"label\": \"Category\", \"value\": \"Safety, FFE & LFA\"}, {\"label\": \"Quote requires\", \"value\": \"Item, specification, approval requirements, quantity\"}, {\"label\": \"Delivery\", \"value\": \"Just-in-time to vessel — UAE & worldwide ports\"}, {\"label\": \"Customs\", \"value\": \"Clearance handled by HMX Marine\"}]','lot',0,1,3,'Fire-Fighting & Life-Saving Equipment — Marine Supply | HMX Marine','FFE and LFA items supplied against requisition. Request a quote from HMX Marine for delivery to UAE and global ports.','2026-12-12 13:26:10','2026-12-12 13:26:10'),(13,5,'provisions','Provisions',NULL,NULL,'Fresh, frozen and dry provisions delivered to the vessel.',NULL,'[{\"label\": \"Category\", \"value\": \"Ship Stores\"}, {\"label\": \"Quote requires\", \"value\": \"Requisition list, crew count, delivery date\"}, {\"label\": \"Delivery\", \"value\": \"Just-in-time to vessel — UAE & worldwide ports\"}, {\"label\": \"Customs\", \"value\": \"Clearance handled by HMX Marine\"}]','lot',1,1,1,'Provisions — Marine Supply | HMX Marine','Fresh, frozen and dry provisions delivered to the vessel. Request a quote from HMX Marine for delivery to UAE and global ports.','2026-12-12 13:26:10','2026-12-12 13:26:10'),(14,5,'bonded-stores','Bonded Stores',NULL,NULL,'Bonded stores supplied under customs control.',NULL,'[{\"label\": \"Category\", \"value\": \"Ship Stores\"}, {\"label\": \"Quote requires\", \"value\": \"Requisition list, port, ETA\"}, {\"label\": \"Delivery\", \"value\": \"Just-in-time to vessel — UAE & worldwide ports\"}, {\"label\": \"Customs\", \"value\": \"Clearance handled by HMX Marine\"}]','lot',0,1,2,'Bonded Stores — Marine Supply | HMX Marine','Bonded stores supplied under customs control. Request a quote from HMX Marine for delivery to UAE and global ports.','2026-12-12 13:26:10','2026-12-12 13:26:10'),(15,5,'deck-engine-stores','Deck & Engine Stores',NULL,NULL,'Consumables for deck and engine departments.',NULL,'[{\"label\": \"Category\", \"value\": \"Ship Stores\"}, {\"label\": \"Quote requires\", \"value\": \"Requisition list (IMPA codes where available)\"}, {\"label\": \"Delivery\", \"value\": \"Just-in-time to vessel — UAE & worldwide ports\"}, {\"label\": \"Customs\", \"value\": \"Clearance handled by HMX Marine\"}]','lot',0,1,3,'Deck & Engine Stores — Marine Supply | HMX Marine','Consumables for deck and engine departments. Request a quote from HMX Marine for delivery to UAE and global ports.','2026-12-12 13:26:10','2026-12-12 13:26:10'),(16,5,'cabin-stores','Cabin Stores',NULL,NULL,'Cabin and hotel consumables.',NULL,'[{\"label\": \"Category\", \"value\": \"Ship Stores\"}, {\"label\": \"Quote requires\", \"value\": \"Requisition list, quantities\"}, {\"label\": \"Delivery\", \"value\": \"Just-in-time to vessel — UAE & worldwide ports\"}, {\"label\": \"Customs\", \"value\": \"Clearance handled by HMX Marine\"}]','lot',0,1,4,'Cabin Stores — Marine Supply | HMX Marine','Cabin and hotel consumables. Request a quote from HMX Marine for delivery to UAE and global ports.','2026-12-12 13:26:10','2026-12-12 13:26:10');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `division_id` bigint unsigned NOT NULL,
  `track` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'in_service',
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `headline` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `system_group` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `summary` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` longtext COLLATE utf8mb4_unicode_ci,
  `scope` json DEFAULT NULL,
  `standards` json DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `meta_title` varchar(70) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(170) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `services_slug_unique` (`slug`),
  KEY `services_division_id_is_active_sort_order_index` (`division_id`,`is_active`,`sort_order`),
  KEY `services_division_id_track_sort_order_index` (`division_id`,`track`,`sort_order`),
  CONSTRAINT `services_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,1,'in_service','wheel-house-systems','Wheel House Systems',NULL,'Wheel House','Fault-finding and repair of bridge electrical and automation systems, consoles, alarm panels and associated wiring.',NULL,'[{\"text\": null, \"title\": \"Bridge console power supplies and distribution\"}, {\"text\": null, \"title\": \"Alarm and indication panels\"}, {\"text\": null, \"title\": \"Bridge equipment interfacing and wiring faults\"}]','[]',1,1,1,'Wheel House Systems | HMX Marine','Fault-finding and repair of bridge electrical and automation systems, consoles, alarm panels and associated wiring.','2026-12-12 13:26:08','2026-12-13 09:38:30'),(2,1,'in_service','navigation-equipment','Navigation Equipment',NULL,'Wheel House','Troubleshooting and repair support for bridge navigation equipment ahead of sailing and inspection.',NULL,'[{\"text\": null, \"title\": \"Radar, GPS and AIS fault diagnosis\"}, {\"text\": null, \"title\": \"Gyro and sensor interfacing\"}, {\"text\": null, \"title\": \"Power supply and signal checks\"}]','[\"SOLAS Ch. V\"]',0,1,2,'Navigation Equipment | HMX Marine','Troubleshooting and repair support for bridge navigation equipment ahead of sailing and inspection.','2026-12-12 13:26:08','2026-12-13 09:38:30'),(3,1,'in_service','engine-room-electrical-automation','Engine Room Electrical & Automation',NULL,'Engine Room','Electrical and control faults in the engine room — motors, starters, control circuits and automation loops.',NULL,'[{\"text\": null, \"title\": \"Motor and starter troubleshooting\"}, {\"text\": null, \"title\": \"Control circuit and interlock faults\"}, {\"text\": null, \"title\": \"Automation loop checks\"}]','[]',1,1,3,'Engine Room Electrical & Automation | HMX Marine','Electrical and control faults in the engine room — motors, starters, control circuits and automation loops.','2026-12-12 13:26:08','2026-12-13 09:38:30'),(4,1,'in_service','vessel-alarm-monitoring-system-vams','Vessel Alarm Monitoring System (VAMS)',NULL,'Engine Room','Testing, fault-finding and channel verification on vessel alarm monitoring systems.',NULL,'[{\"text\": null, \"title\": \"Channel-by-channel alarm verification\"}, {\"text\": null, \"title\": \"Sensor and I/O module faults\"}, {\"text\": null, \"title\": \"Extension alarm panel checks\"}]','[]',1,1,4,'Vessel Alarm Monitoring System (VAMS) | HMX Marine','Testing, fault-finding and channel verification on vessel alarm monitoring systems.','2026-12-12 13:26:08','2026-12-13 09:38:30'),(5,1,'in_service','fuel-management-systems','Fuel Management Systems',NULL,'Engine Room','Service and troubleshooting of fuel management system instrumentation and controls.',NULL,'[{\"text\": null, \"title\": \"Flow and level instrumentation checks\"}, {\"text\": null, \"title\": \"Control and display faults\"}]','[]',0,1,5,'Fuel Management Systems | HMX Marine','Service and troubleshooting of fuel management system instrumentation and controls.','2026-12-12 13:26:08','2026-12-13 09:38:30'),(6,1,'in_service','pressure-temperature-transmitter-calibration','Pressure & Temperature Transmitter Calibration',NULL,'Instrumentation','Calibration of pressure and temperature transmitters with recorded as-found / as-left results.',NULL,'[{\"text\": null, \"title\": \"Pressure transmitter calibration\"}, {\"text\": null, \"title\": \"Temperature sensor and transmitter calibration\"}, {\"text\": null, \"title\": \"Calibration records for class and PSC review\"}]','[]',0,1,6,'Pressure & Temperature Transmitter Calibration | HMX Marine','Calibration of pressure and temperature transmitters with recorded as-found / as-left results.','2026-12-12 13:26:08','2026-12-13 09:38:30'),(7,1,'in_service','cargo-control-room-systems','Cargo Control Room Systems',NULL,'Cargo Control Room','Electrical and automation work on cargo control room consoles, mimic panels and associated control systems.',NULL,'[{\"text\": null, \"title\": \"Console and mimic panel faults\"}, {\"text\": null, \"title\": \"Cargo pump and valve control interfaces\"}]','[]',0,1,7,'Cargo Control Room Systems | HMX Marine','Electrical and automation work on cargo control room consoles, mimic panels and associated control systems.','2026-12-12 13:26:08','2026-12-13 09:38:30'),(8,1,'in_service','remote-valve-control','Remote Valve Control',NULL,'Cargo Control Room','Troubleshooting of remote valve control systems, position indication and control panels.',NULL,'[{\"text\": null, \"title\": \"Valve position indication faults\"}, {\"text\": null, \"title\": \"Control panel and solenoid checks\"}]','[]',0,1,8,'Remote Valve Control | HMX Marine','Troubleshooting of remote valve control systems, position indication and control panels.','2026-12-12 13:26:08','2026-12-13 09:38:30'),(9,1,'in_service','wbt-cargo-tank-level-gauging','WBT & Cargo Tank Level Gauging',NULL,'Cargo Control Room','Water ballast tank and cargo tank level gauging — sensor checks, calibration and display faults.',NULL,'[{\"text\": null, \"title\": \"Level sensor checks and calibration\"}, {\"text\": null, \"title\": \"Gauging display and alarm faults\"}]','[]',0,1,9,'WBT & Cargo Tank Level Gauging | HMX Marine','Water ballast tank and cargo tank level gauging — sensor checks, calibration and display faults.','2026-12-12 13:26:08','2026-12-13 09:38:30'),(10,1,'in_service','odme-mepc-108','ODME (MEPC 108)',NULL,'Cargo Control Room','Oil Discharge Monitoring Equipment testing and troubleshooting to MEPC.108(49) requirements.',NULL,'[{\"text\": null, \"title\": \"ODME functional testing\"}, {\"text\": null, \"title\": \"Sensor, flow meter and recorder faults\"}, {\"text\": null, \"title\": \"Pre-inspection readiness checks\"}]','[\"MEPC.108(49)\", \"MARPOL Annex I\"]',1,1,10,'ODME (MEPC 108) | HMX Marine','Oil Discharge Monitoring Equipment testing and troubleshooting to MEPC.108(49) requirements.','2026-12-12 13:26:08','2026-12-13 09:38:30'),(11,1,'in_service','conventional-addressable-fire-detection','Conventional & Addressable Fire Detection',NULL,'Safety Systems','Testing and fault-finding on conventional and addressable fire detection systems.',NULL,'[{\"text\": null, \"title\": \"Detector and loop testing\"}, {\"text\": null, \"title\": \"Panel fault diagnosis\"}, {\"text\": null, \"title\": \"Zone and address verification\"}]','[\"SOLAS Ch. II-2\", \"FSS Code\"]',1,1,11,'Conventional & Addressable Fire Detection | HMX Marine','Testing and fault-finding on conventional and addressable fire detection systems.','2026-12-12 13:26:09','2026-12-13 09:38:30'),(12,1,'in_service','ffe-lfa-equipment','FFE / LFA Equipment',NULL,'Safety Systems','Fire-fighting equipment and life-saving appliance electrical checks and support ahead of surveys.',NULL,'[{\"text\": null, \"title\": \"Electrical checks on FFE / LFA equipment\"}, {\"text\": null, \"title\": \"Pre-survey readiness support\"}]','[\"SOLAS Ch. II-2\", \"SOLAS Ch. III\"]',0,1,12,'FFE / LFA Equipment | HMX Marine','Fire-fighting equipment and life-saving appliance electrical checks and support ahead of surveys.','2026-12-12 13:26:09','2026-12-13 09:38:30'),(13,1,'in_service','main-emergency-switchboard-testing-modification-retrofit','Main & Emergency Switchboard Testing, Modification & Retrofit',NULL,'Switchboards & Power','Testing, modification and retrofit of main and emergency switchboards, breakers and protection devices.',NULL,'[{\"text\": null, \"title\": \"Breaker and protection relay testing\"}, {\"text\": null, \"title\": \"Insulation resistance checks\"}, {\"text\": null, \"title\": \"Switchboard modification and retrofit works\"}]','[]',1,1,13,'Main & Emergency Switchboard Testing, Modification & Retrofit | HMX Ma','Testing, modification and retrofit of main and emergency switchboards, breakers and protection devices.','2026-12-12 13:26:09','2026-12-13 09:38:30'),(14,1,'in_service','iccp-hull-protection','ICCP Hull Protection',NULL,'Hull & Antifouling','Impressed Current Cathodic Protection system testing, troubleshooting and reference electrode checks.',NULL,'[{\"text\": null, \"title\": \"Controller and power unit faults\"}, {\"text\": null, \"title\": \"Anode and reference electrode checks\"}, {\"text\": null, \"title\": \"Output and protection level verification\"}]','[]',1,1,14,'ICCP Hull Protection | HMX Marine','Impressed Current Cathodic Protection system testing, troubleshooting and reference electrode checks.','2026-12-12 13:26:09','2026-12-13 09:38:30'),(15,1,'in_service','mgps-antifouling','MGPS Antifouling',NULL,'Hull & Antifouling','Marine Growth Prevention System checks, controller faults and anode current verification.',NULL,'[{\"text\": null, \"title\": \"Controller fault diagnosis\"}, {\"text\": null, \"title\": \"Anode current verification\"}]','[]',0,1,15,'MGPS Antifouling | HMX Marine','Marine Growth Prevention System checks, controller faults and anode current verification.','2026-12-12 13:26:09','2026-12-13 09:38:30'),(16,1,'newbuild','newbuild-engineering-design','Newbuild Engineering & Design','Design the vessel as one system.','Engineering & Design','Set the electrical and automation design basis early so the shipyard and equipment makers can engineer to the same interfaces.',NULL,'[{\"text\": \"Electrical load balance for normal and emergency operation, short-circuit calculations, voltage drop, and protection coordination.\", \"title\": \"Power studies\"}, {\"text\": \"Control narratives, network architecture, instrument index, I/O and alarm lists, and cause-and-effect matrices.\", \"title\": \"Automation engineering\"}, {\"text\": \"Single-line diagrams, cable routes and schedules, equipment layouts, termination drawings, and material take-offs.\", \"title\": \"Drawings and schedules\"}, {\"text\": \"Submission register, vendor drawing review, responsibility matrix, and tracking of comments through approval.\", \"title\": \"Class and yard coordination\"}]','[]',1,1,101,'Newbuild Engineering & Design — Newbuild | HMX Marine','Set the electrical and automation design basis early so the shipyard and equipment makers can engineer to the same interfaces.','2026-12-12 13:26:09','2026-12-13 09:38:30'),(17,1,'newbuild','electrical-power-distribution','Electrical Power & Distribution','Power for every operating mode.','Power & Distribution','Engineer and integrate the power systems that serve propulsion, machinery, accommodation, and emergency loads.',NULL,'[{\"text\": \"Main and emergency generator interfaces, main and emergency switchboards, transformers, distribution boards, and shore connection.\", \"title\": \"Generation and distribution\"}, {\"text\": \"Protection settings, metering, earth-fault and insulation monitoring, UPS, battery chargers, and DC supplies.\", \"title\": \"Protection and control power\"}, {\"text\": \"Motor control centres, starters, VFDs, and local controls for pumps, fans, compressors, winches, and other auxiliaries.\", \"title\": \"Motor feeders and drives\"}, {\"text\": \"Normal, emergency, deck, and navigation lighting, sockets, and their distribution and monitoring.\", \"title\": \"Lighting and small power\"}]','[]',0,1,102,'Electrical Power & Distribution — Newbuild | HMX Marine','Engineer and integrate the power systems that serve propulsion, machinery, accommodation, and emergency loads.','2026-12-12 13:26:09','2026-12-13 09:38:30'),(18,1,'newbuild','integrated-automation-ias-ams-pms','Integrated Automation (IAS, AMS & PMS)','Control, alarms and power management.','Integrated Automation','Bring machinery signals, alarms, and power management into the ship’s operating stations, with interfaces defined for each OEM package.',NULL,'[{\"text\": \"PLC and remote I/O, engine control room and bridge HMIs, alarm history, event logging, trends, and engineer call where specified.\", \"title\": \"IAS, AMS and SCADA\"}, {\"text\": \"Generator sequencing, synchronization, load sharing, load shedding, and blackout recovery, coordinated with OEM controls.\", \"title\": \"Power Management System\"}, {\"text\": \"Interfaces for main engine control, CPP, thrusters, steering gear, rudder angle, and local and remote stations.\", \"title\": \"Propulsion and steering\"}, {\"text\": \"Control and monitoring for pumps, boilers, compressors, HVAC, refrigeration, freshwater, and waste treatment packages.\", \"title\": \"Machinery auxiliaries\"}]','[]',1,1,103,'Integrated Automation (IAS, AMS & PMS) — Newbuild | HMX Marine','Bring machinery signals, alarms, and power management into the ship’s operating stations, with interfaces defined for each OEM package.','2026-12-12 13:26:09','2026-12-13 09:38:31'),(19,1,'newbuild','instrumentation-fluid-systems','Instrumentation & Fluid Systems','Measure the tank. Confirm the valve.','Instrumentation','Give operators a clear view of levels, flow paths, pump status, and valve position from the relevant local and remote stations.',NULL,'[{\"text\": \"Level, pressure, and temperature instrumentation, tank volume indication, and high-level or overfill alarm interfaces as specified.\", \"title\": \"Tank gauging\"}, {\"text\": \"Actuator and solenoid interfaces, open and closed feedback, local and remote selection, and pump and valve interlocks.\", \"title\": \"Valve remote control\"}, {\"text\": \"Pump and valve sequencing, bilge alarm points, ballast water treatment interfaces, and vessel-specific cargo monitoring.\", \"title\": \"Bilge, ballast and cargo\"}, {\"text\": \"Instrument range and scaling, loop checks, and documented verification from the field device to the operator display.\", \"title\": \"Calibration and loop records\"}]','[]',0,1,104,'Instrumentation & Fluid Systems — Newbuild | HMX Marine','Give operators a clear view of levels, flow paths, pump status, and valve position from the relevant local and remote stations.','2026-12-12 13:26:09','2026-12-13 09:38:31'),(20,1,'newbuild','bridge-safety-vessel-networks','Bridge, Safety & Vessel Networks','Connect the bridge and engine room.','Bridge & Networks','Coordinate equipment power, cabling, and data interfaces with the shipyard and specialist system makers.',NULL,'[{\"text\": \"Radar, ECDIS, AIS, GMDSS, VDR, navigation sensors, autopilot, PA and general alarm, talkback, and CCTV interfaces.\", \"title\": \"Navigation and communications\"}, {\"text\": \"Fire and gas detection, fixed firefighting status, emergency stops, ventilation shutdowns, and cargo ESD where applicable. Preserve required safety independence.\", \"title\": \"Safety system interfaces\"}, {\"text\": \"Hazardous-area equipment for tankers, redundant power and control for DP vessels, or battery and propulsion interfaces for hybrid vessels.\", \"title\": \"Vessel-specific engineering\"}, {\"text\": \"Network segregation, controlled access, backup and recovery planning, and class cyber requirements where applicable.\", \"title\": \"Operational technology networks\"}]','[]',0,1,105,'Bridge, Safety & Vessel Networks — Newbuild | HMX Marine','Coordinate equipment power, cabling, and data interfaces with the shipyard and specialist system makers.','2026-12-12 13:26:09','2026-12-13 09:38:31'),(21,1,'newbuild','procurement-onboard-installation','Procurement & Onboard Installation','From equipment selection to fit-out.','Procurement & Installation','Coordinate fabrication, material deliveries, and onboard access with the vessel’s build sequence.',NULL,'[{\"text\": \"Vendor specifications, certificate review where required, panel fabrication, labelling, and factory acceptance testing.\", \"title\": \"Equipment and panel supply\"}, {\"text\": \"Cable trays and ladders, supports, glands, junction boxes, and transits. Coordinate penetrations and segregation with the yard.\", \"title\": \"Cable infrastructure\"}, {\"text\": \"Equipment mounting, cable pulling and dressing, power and instrument terminations, fibre, earthing, and bonding.\", \"title\": \"Installation and termination\"}, {\"text\": \"Track cable and equipment IDs, inspections, drawing revisions, and outstanding work before energization.\", \"title\": \"Inspection records\"}]','[]',0,1,106,'Procurement & Onboard Installation — Newbuild | HMX Marine','Coordinate fabrication, material deliveries, and onboard access with the vessel’s build sequence.','2026-12-12 13:26:09','2026-12-13 09:38:31'),(22,1,'newbuild','commissioning-handover','Commissioning & Handover','Prove the systems before delivery.','Commissioning','Verify individual equipment first, then test the integrated vessel functions against agreed procedures with the yard and OEMs.',NULL,'[{\"text\": \"Continuity, insulation resistance, point-to-point and loop checks, instrument calibration, and protection setting verification.\", \"title\": \"Pre-commissioning\"}, {\"text\": \"Synchronizing and load sharing, emergency power transfer, blackout recovery, alarm and shutdown tests, and applicable redundancy checks.\", \"title\": \"Dock and sea trials\"}, {\"text\": \"Coordinate witness points and record results against approved procedures. Track punch-list items and retests.\", \"title\": \"Class and owner witnessing\"}, {\"text\": \"As-built drawings, test records, software backups and licences, operating manuals, spares lists, and crew familiarization.\", \"title\": \"Handover and support\"}]','[]',1,1,107,'Commissioning & Handover — Newbuild | HMX Marine','Verify individual equipment first, then test the integrated vessel functions against agreed procedures with the yard and OEMs.','2026-12-12 13:26:09','2026-12-13 09:38:31'),(23,1,'newbuild','ai-powered-cctv-fire-monitoring','AI-Powered CCTV Fire Monitoring','Optional newbuild package.','Optional Package','Monitor selected onboard camera views for visible signs of smoke or flame and prompt the crew to investigate. Supplementary monitoring alongside the vessel’s required fire detection and alarm system.',NULL,'[{\"text\": \"The onboard AI server analyses supported live camera streams from the network video recorder (NVR) or directly from compatible cameras.\", \"title\": \"Video analysis\"}, {\"text\": \"A visual alert identifies the camera and monitored area so the crew can review the live view. An audible alert can be provided at agreed locations.\", \"title\": \"Crew alerts\"}, {\"text\": \"Candidate areas include machinery spaces, pump rooms and workshops. Camera selection and placement depend on lighting, field of view and area classification.\", \"title\": \"Coverage planning\"}, {\"text\": \"Verify supported streams, detection performance and alert routing onboard. Assess steam, glare and obstructions that can affect video detection.\", \"title\": \"Testing and integration\"}]','[]',0,1,108,'AI-Powered CCTV Fire Monitoring — Newbuild | HMX Marine','Monitor selected onboard camera views for visible signs of smoke or flame and prompt the crew to investigate. Supplementary monitoring alongside the vessel’s require...','2026-12-12 13:26:09','2026-12-13 09:38:31'),(24,2,'in_service','pre-amsa-preparation-assistance','Pre-AMSA Preparation Assistance',NULL,'Port State Readiness','Onboard pre-inspection to prepare vessels for Australian Maritime Safety Authority port state control before arrival in Australian ports.',NULL,'[{\"text\": null, \"title\": \"Walk-through against common AMSA deficiency areas\"}, {\"text\": null, \"title\": \"Written findings with rectification list\"}, {\"text\": null, \"title\": \"Close-out support before arrival\"}]','[\"AMSA\", \"PSC\"]',1,1,1,'Pre-AMSA Preparation Assistance | HMX Marine','Onboard pre-inspection to prepare vessels for Australian Maritime Safety Authority port state control before arrival in Australian ports.','2026-12-12 13:26:09','2026-12-13 09:38:31'),(25,2,'in_service','pre-uscg-preparation-assistance','Pre-USCG Preparation Assistance',NULL,'Port State Readiness','Onboard pre-inspection to prepare vessels for United States Coast Guard port state control examinations.',NULL,'[{\"text\": null, \"title\": \"Walk-through against USCG examination focus areas\"}, {\"text\": null, \"title\": \"Written findings with rectification list\"}, {\"text\": null, \"title\": \"Close-out support before arrival\"}]','[\"USCG\", \"PSC\"]',1,1,2,'Pre-USCG Preparation Assistance | HMX Marine','Onboard pre-inspection to prepare vessels for United States Coast Guard port state control examinations.','2026-12-12 13:26:09','2026-12-13 09:38:31'),(26,2,'in_service','safety-ism-survey-inspection-reports','Safety & ISM Survey Inspection Reports',NULL,'Safety Management','Safety and ISM survey inspections with formal reports for owners, managers and superintendents.',NULL,'[{\"text\": null, \"title\": \"Safety equipment and documentation review\"}, {\"text\": null, \"title\": \"ISM / SMS implementation checks\"}, {\"text\": null, \"title\": \"Formal inspection report\"}]','[\"ISM Code\", \"SOLAS Ch. IX\"]',1,1,3,'Safety & ISM Survey Inspection Reports | HMX Marine','Safety and ISM survey inspections with formal reports for owners, managers and superintendents.','2026-12-12 13:26:09','2026-12-13 09:38:31'),(27,2,'in_service','individual-machinery-troubleshooting-reporting','Individual Machinery Troubleshooting & Reporting',NULL,'Machinery Diagnostics','Diagnosis of individual machinery faults with a written troubleshooting report and recommended repairs.',NULL,'[{\"text\": null, \"title\": \"On-site fault diagnosis\"}, {\"text\": null, \"title\": \"Root cause findings\"}, {\"text\": null, \"title\": \"Repair recommendations and report\"}]','[]',0,1,4,'Individual Machinery Troubleshooting & Reporting | HMX Marine','Diagnosis of individual machinery faults with a written troubleshooting report and recommended repairs.','2026-12-12 13:26:09','2026-12-13 09:38:31'),(28,3,'in_service','engine-spare-parts-supply','Engine Spare Parts Supply',NULL,'Spare Parts','Spares for main engines, auxiliary engines and generators against maker part numbers.',NULL,'[{\"text\": null, \"title\": \"Main engine spares\"}, {\"text\": null, \"title\": \"Auxiliary engine spares\"}, {\"text\": null, \"title\": \"Generator spares\"}]','[]',0,1,1,'Engine Spare Parts Supply | HMX Marine','Spares for main engines, auxiliary engines and generators against maker part numbers.','2026-12-12 13:26:09','2026-12-13 09:38:31'),(29,3,'in_service','electrical-spare-parts-supply','Electrical Spare Parts Supply',NULL,'Spare Parts','Marine batteries, circuit breakers and marine cables supplied against requisition.',NULL,'[{\"text\": null, \"title\": \"Batteries\"}, {\"text\": null, \"title\": \"Breakers\"}, {\"text\": null, \"title\": \"Marine cables\"}]','[]',0,1,2,'Electrical Spare Parts Supply | HMX Marine','Marine batteries, circuit breakers and marine cables supplied against requisition.','2026-12-12 13:26:09','2026-12-13 09:38:31'),(30,3,'in_service','navigation-safety-equipment-supply','Navigation & Safety Equipment Supply',NULL,'Spare Parts','Radar, GPS, AIS, life rafts and PPE supplied to the vessel.',NULL,'[{\"text\": null, \"title\": \"Radar, GPS, AIS\"}, {\"text\": null, \"title\": \"Life rafts\"}, {\"text\": null, \"title\": \"PPE\"}]','[]',0,1,3,'Navigation & Safety Equipment Supply | HMX Marine','Radar, GPS, AIS, life rafts and PPE supplied to the vessel.','2026-12-12 13:26:09','2026-12-13 09:38:31'),(31,3,'in_service','ship-stores-provisions','Ship Stores & Provisions',NULL,'Ship Stores','Provisions, bonded stores, deck and engine stores, and cabin stores.',NULL,'[{\"text\": null, \"title\": \"Provisions\"}, {\"text\": null, \"title\": \"Bonded stores\"}, {\"text\": null, \"title\": \"Deck & engine stores\"}, {\"text\": null, \"title\": \"Cabin stores\"}]','[]',0,1,4,'Ship Stores & Provisions | HMX Marine','Provisions, bonded stores, deck and engine stores, and cabin stores.','2026-12-12 13:26:09','2026-12-13 09:38:31'),(32,3,'in_service','just-in-time-port-delivery-customs-clearance','Just-in-Time Port Delivery & Customs Clearance',NULL,'Logistics','Worldwide just-in-time delivery to the vessel at port, with customs clearance handled.',NULL,'[{\"text\": null, \"title\": \"Delivery timed to vessel ETA\"}, {\"text\": null, \"title\": \"Customs clearance\"}]','[]',1,1,5,'Just-in-Time Port Delivery & Customs Clearance | HMX Marine','Worldwide just-in-time delivery to the vessel at port, with customs clearance handled.','2026-12-12 13:26:09','2026-12-13 09:38:31');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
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
INSERT INTO `sessions` VALUES ('8r4SbVZzEjcTXKZxGadSzrWwI0WTKjTaPxOVvtbx',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','ZXlKcGRpSTZJakE0YkVGeFRIWnBhVXd6WldOalYxVkdUWEJTWTNjOVBTSXNJblpoYkhWbElqb2labVpaVUZwVWRHWkZjM2gzY214dmFVSk5ObE5NTlZWcVdqZGlkMEZzY2t0b1FtdzVZVGhtUkRKUk1YQldNRTVVVG5wUWNHUlJXVWR0TWxCRE1XWXlSVFZxUTBKTE5FUm5ibnBJTjBSbWMwMUlPWGRzTVU1eVZXRlZUakI0Vm5jMmVsRjJRWFIxZEdKRWNWZzFTRXBQWjFwRU1VZHJSVU5SWmtOQlRFaFdaMnhQVFVsUU9GZzNkMHhrUjA0eU9WQXpVQzlyWmpsblNqQkZWVWRwTUhOWVkySkVkRWRZVjFZdmFIQkdVblZhWTJJMmMzVjBXazh5VEVKM1VIVkxiVGRHVm1SUWQzRlJWMnRDYjI5b1ZVcERSV0p5Um5WME9TdEZXbXgyVlVOdVNtTXdRbEYxVFRCQ2RqbE9hMFpsTVM4dmN6Rnlaek13TkVoVFNYSm9hV0ZuY1RSU0wxZE5ORkpMV21ObVYzZDRRV1U1U0ZaMEsxaHBia0Y2ZG1VM1lXOUtXbTlOY3pWU1ozQlNOalpTZDBGQ1FtUmpkSEF5UTJsUE4xVTFkR3RSY2xSSlJFcHVabEpPTjFkbEwzRkZSVlV5Y2tWclRDc3ZRbFZQWnpoM2FEZHlVbFpJYWtKUFpGazFjVTVWU0ZSVWNXTmlkQzhyWmxWRFJGY3dNbWx3YTBWYVl6ZDVhVTFTVkhNMFpHVkRTVE50VVdobmIyRllSMk5GZFhOeVVqaHRaazlRU1daMlpGaDNPVlJ2YkVsdFZ6bHlZblpOYldSQkx6ZzROemgzVjNSaGVpSXNJbTFoWXlJNkltUmpaVEE1WlRGak5tVTBNamt5WlRSall6Y3lZemN3TkRVM1pEUm1aak5oWTJGaFpEVXlNalJrTmpBNVkyRm1NbVJpT1RCaU1URTJNMlEwTVdJNU1HSWlMQ0owWVdjaU9pSWlmUT09',1797164252),('UkgvDJMV5uDtOKDhjIl0RZAup2Iq2d3fm1JfYMbO',NULL,'127.0.0.1','curl/7.87.0','ZXlKcGRpSTZJamhxT0UxaWNsZDBVVTE1TTJ4TE1WQmtSRXRFYjNjOVBTSXNJblpoYkhWbElqb2laSGxoZFVNMmJITjJNelJZVTBsdGRqZHRWVzRyWlZkV1QyYzJUa2c1VTNKV1IyVXZZVnBhY210NlRHRnhia0kzTmk5MVZVaDJSMmRQYmxRemJrc3pZa1JET1ZNeE5qRkhUalJZZDFZMEwzRkxjVElyUjB4V1VXdEdSbE5qVGtWV1RIbzNiMFl2WldobmNqRXdPSFZvWjFOTlVXVnlaMVpLVlRoVU5rNWxaak5QYlZJck5tZElSMGhzYldsbWFYWjRhMDQ0VjNSWWFGUlNhVTQ0TjBKd01HVnZXa3hDZDJ0eFVrZENXbUZvTUZwdVRqaHNaWE5hWkhKMFRHSnFjRWxqZDBOclZWSkthR3c0VjJWMmNHTTBUVTVDTTJveWVGSkJlVU5WU1hKS2EzaExXV0paWW5SWWJIRklRVDBpTENKdFlXTWlPaUkwTmpnMVpXSTRNRFE0TW1JMlpEVm1PVEJpWlRoa01EQTROV1V5TkRrM09UUXhOV0V4T1RSaVkyTmxNREU1TW1Kak0yVmlNbVZrWkRneVpEVm1ORGRqSWl3aWRHRm5Jam9pSW4wPQ==',1797154841);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ticket_sequences`
--

DROP TABLE IF EXISTS `ticket_sequences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ticket_sequences` (
  `year` smallint unsigned NOT NULL,
  `last_number` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ticket_sequences`
--

LOCK TABLES `ticket_sequences` WRITE;
/*!40000 ALTER TABLE `ticket_sequences` DISABLE KEYS */;
/*!40000 ALTER TABLE `ticket_sequences` ENABLE KEYS */;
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
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'editor',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'HMX Administrator','admin@hmxmarine.com','2026-12-12 13:26:07','$2y$12$lTlrXTwjUbwl.4jCOGr1mOTeiar6/gFo41QhEFm9uJdbvgHSDMbg2','admin',1,'2026-12-13 10:48:27',NULL,'2026-12-12 13:26:07','2026-12-13 10:48:27');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `workflow_steps`
--

DROP TABLE IF EXISTS `workflow_steps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `workflow_steps` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `number` varchar(4) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `workflow_steps`
--

LOCK TABLES `workflow_steps` WRITE;
/*!40000 ALTER TABLE `workflow_steps` DISABLE KEYS */;
INSERT INTO `workflow_steps` VALUES (1,'01','Assessment','Engineer attends onboard or reviews the requisition to establish the fault, scope and class / PSC requirements.',1,'2026-12-12 13:26:08','2026-12-12 13:26:08'),(2,'02','Planning','Scope, spares, manpower and attendance are planned around the vessel’s port stay and ETA.',2,'2026-12-12 13:26:08','2026-12-12 13:26:08'),(3,'03','Repairing','Repairs, modifications or supply are executed onboard by qualified marine engineers.',3,'2026-12-12 13:26:08','2026-12-12 13:26:08'),(4,'04','Testing','Systems are function-tested and results recorded before handover to the Chief Engineer.',4,'2026-12-12 13:26:08','2026-12-12 13:26:08');
/*!40000 ALTER TABLE `workflow_steps` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'hmx_marine'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-13 12:36:53
