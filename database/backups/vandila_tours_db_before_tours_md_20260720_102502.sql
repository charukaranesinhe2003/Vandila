-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: vandila_tours_db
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
-- Table structure for table `app_seed_status`
--

DROP TABLE IF EXISTS `app_seed_status`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `app_seed_status` (
  `seed_name` varchar(100) NOT NULL,
  `seeded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`seed_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `app_seed_status`
--

LOCK TABLES `app_seed_status` WRITE;
/*!40000 ALTER TABLE `app_seed_status` DISABLE KEYS */;
INSERT INTO `app_seed_status` VALUES ('destinations','2026-07-20 03:02:29'),('gallery','2026-07-20 03:28:58'),('tours','2026-07-20 03:20:09');
/*!40000 ALTER TABLE `app_seed_status` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_ref` varchar(50) NOT NULL,
  `client_id` int(11) NOT NULL,
  `quote_id` int(11) DEFAULT NULL,
  `tour_id` int(11) DEFAULT NULL,
  `tour_name` varchar(255) NOT NULL,
  `travel_date` date NOT NULL,
  `adults` int(11) DEFAULT 1,
  `children` int(11) DEFAULT 0,
  `total_guests` int(11) DEFAULT 1,
  `pickup_location` varchar(255) DEFAULT NULL,
  `pickup_time` varchar(100) DEFAULT NULL,
  `emergency_contact` varchar(255) DEFAULT NULL,
  `special_requests` text DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT 0.00,
  `payment_status` enum('Pending','Partial','Paid') DEFAULT 'Pending',
  `booking_status` enum('Draft','Pending','Confirmed','Cancelled') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `booking_ref` (`booking_ref`),
  KEY `client_id` (`client_id`),
  KEY `quote_id` (`quote_id`),
  KEY `tour_id` (`tour_id`),
  CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`quote_id`) REFERENCES `quotes` (`id`) ON DELETE SET NULL,
  CONSTRAINT `bookings_ibfk_3` FOREIGN KEY (`tour_id`) REFERENCES `tours` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `client_experience_photos`
--

DROP TABLE IF EXISTS `client_experience_photos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `client_experience_photos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `experience_id` int(11) NOT NULL,
  `photo_path` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_cover` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_experience_photos_experience` (`experience_id`),
  CONSTRAINT `fk_experience_photos_experience` FOREIGN KEY (`experience_id`) REFERENCES `client_experiences` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `client_experience_photos`
--

LOCK TABLES `client_experience_photos` WRITE;
/*!40000 ALTER TABLE `client_experience_photos` DISABLE KEYS */;
/*!40000 ALTER TABLE `client_experience_photos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `client_experiences`
--

DROP TABLE IF EXISTS `client_experiences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `client_experiences` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(190) DEFAULT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `country` varchar(120) NOT NULL,
  `destination` varchar(255) NOT NULL,
  `trip_date` date DEFAULT NULL,
  `rating` tinyint(4) NOT NULL DEFAULT 5,
  `title` varchar(255) NOT NULL,
  `story` text NOT NULL,
  `highlight` varchar(500) DEFAULT NULL,
  `trip_type` varchar(120) DEFAULT 'Solo Trip',
  `photo_path` varchar(255) DEFAULT NULL,
  `status` enum('PENDING','APPROVED','REJECTED','FEATURED','ARCHIVED') NOT NULL DEFAULT 'PENDING',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `moderation_note` text DEFAULT NULL,
  `consent_given` tinyint(1) NOT NULL DEFAULT 0,
  `privacy_consent` tinyint(1) NOT NULL DEFAULT 0,
  `ip_hash` char(64) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_experience_public` (`status`,`is_featured`,`created_at`),
  KEY `idx_experience_destination` (`destination`),
  KEY `idx_experience_rating` (`rating`),
  KEY `idx_experience_slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `client_experiences`
--

LOCK TABLES `client_experiences` WRITE;
/*!40000 ALTER TABLE `client_experiences` DISABLE KEYS */;
INSERT INTO `client_experiences` VALUES (1,NULL,'John Smith','client@example.com',NULL,'UK','Sigiriya & Kandy','2026-05-10',5,'Incredible Journey!','We stayed at the Water Garden Sigiriya and it was breathtaking! Vandila organized everything perfectly.',NULL,'Solo Trip',NULL,'APPROVED',0,NULL,0,0,NULL,NULL,NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(2,NULL,'Anna Müller','client@example.com',NULL,'Germany','Mirissa & Yala','2026-05-10',5,'Amazing Wildlife','The leopard safari in Yala was unforgettable. We ended our trip relaxing at Tangerine Beach.',NULL,'Solo Trip',NULL,'APPROVED',0,NULL,0,0,NULL,NULL,NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(3,NULL,'Robert Chen','client@example.com',NULL,'Australia','Ella','2026-05-10',4,'Beautiful Scenery','The train ride to Ella was magical. The tea plantations are a must-see.',NULL,'Solo Trip',NULL,'APPROVED',0,NULL,0,0,NULL,NULL,NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(4,NULL,'Emma Wilson','client@example.com',NULL,'USA','Cultural Triangle','2026-05-10',5,'Fascinating History','We loved exploring the ancient ruins. Staying at Amaya Lake made the trip even more special.',NULL,'Solo Trip',NULL,'APPROVED',0,NULL,0,0,NULL,NULL,NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46');
/*!40000 ALTER TABLE `client_experiences` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `currency_rates`
--

DROP TABLE IF EXISTS `currency_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `currency_rates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `base_currency` varchar(3) NOT NULL,
  `rates_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`rates_json`)),
  `fetched_at` datetime NOT NULL,
  `source` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `base_currency` (`base_currency`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `currency_rates`
--

LOCK TABLES `currency_rates` WRITE;
/*!40000 ALTER TABLE `currency_rates` DISABLE KEYS */;
INSERT INTO `currency_rates` VALUES (1,'LKR','{\"LKR\":1,\"USD\":0.002974,\"EUR\":0.002603,\"GBP\":0.002214,\"AUD\":0.00427,\"CAD\":0.004173,\"INR\":0.286157,\"CNY\":0.020147,\"JPY\":0.483197,\"CHF\":0.002406}','2026-07-20 09:06:05','https://open.er-api.com/v6/latest/LKR','2026-07-16 03:30:18','2026-07-20 03:36:05');
/*!40000 ALTER TABLE `currency_rates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `custom_tour_requests`
--

DROP TABLE IF EXISTS `custom_tour_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `custom_tour_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) DEFAULT NULL,
  `full_name` varchar(160) DEFAULT NULL,
  `email` varchar(190) DEFAULT NULL,
  `phone_code` varchar(20) DEFAULT NULL,
  `phone` varchar(80) DEFAULT NULL,
  `country` varchar(120) DEFAULT NULL,
  `destination` varchar(255) NOT NULL,
  `route` varchar(255) DEFAULT NULL,
  `tour_category` varchar(100) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `duration_days` int(11) NOT NULL,
  `flexible_dates` tinyint(1) NOT NULL DEFAULT 0,
  `adults` int(11) NOT NULL,
  `children` int(11) NOT NULL,
  `flights_booked` varchar(20) DEFAULT NULL,
  `children_ages` varchar(120) DEFAULT NULL,
  `hotel_category` varchar(100) DEFAULT NULL,
  `room_type` varchar(100) DEFAULT NULL,
  `transport_preference` varchar(100) DEFAULT NULL,
  `meal_plan` varchar(100) DEFAULT NULL,
  `preferred_language` varchar(50) DEFAULT NULL,
  `pickup_location` varchar(255) DEFAULT NULL,
  `arrival_time` varchar(40) DEFAULT NULL,
  `departure_time` varchar(40) DEFAULT NULL,
  `activities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`activities`)),
  `interests_json` longtext DEFAULT NULL,
  `dietary_json` longtext DEFAULT NULL,
  `mobility_restrictions` varchar(20) DEFAULT NULL,
  `accessibility_details` text DEFAULT NULL,
  `trip_purpose` varchar(120) DEFAULT NULL,
  `allergies` text DEFAULT NULL,
  `budget_min` decimal(10,2) DEFAULT NULL,
  `budget_max` decimal(10,2) DEFAULT NULL,
  `budget_tier` varchar(80) DEFAULT NULL,
  `pace` varchar(80) DEFAULT NULL,
  `special_requests` text DEFAULT NULL,
  `agree_contact` tinyint(1) NOT NULL DEFAULT 0,
  `message_summary` text DEFAULT NULL,
  `uploaded_document` varchar(255) DEFAULT NULL,
  `status` enum('PENDING_REVIEW','QUOTE_DRAFTED','AWAITING_CONFIRMATION','CONFIRMED') DEFAULT 'PENDING_REVIEW',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `client_id` (`client_id`),
  CONSTRAINT `custom_tour_requests_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `custom_tour_requests`
--

LOCK TABLES `custom_tour_requests` WRITE;
/*!40000 ALTER TABLE `custom_tour_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `custom_tour_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `destination_photos`
--

DROP TABLE IF EXISTS `destination_photos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `destination_photos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `destination_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `aspect_ratio` decimal(5,2) NOT NULL DEFAULT 1.00,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_destination_photos_destination` (`destination_id`),
  CONSTRAINT `fk_destination_photos_destination` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=136 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `destination_photos`
--

LOCK TABLES `destination_photos` WRITE;
/*!40000 ALTER TABLE `destination_photos` DISABLE KEYS */;
/*!40000 ALTER TABLE `destination_photos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `destination_tours`
--

DROP TABLE IF EXISTS `destination_tours`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `destination_tours` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `destination_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(120) NOT NULL,
  `duration` varchar(80) NOT NULL,
  `route` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price_label` varchar(120) NOT NULL,
  `cover_image` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_destination_tours_destination` (`destination_id`),
  CONSTRAINT `fk_destination_tours_destination` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `destination_tours`
--

LOCK TABLES `destination_tours` WRITE;
/*!40000 ALTER TABLE `destination_tours` DISABLE KEYS */;
/*!40000 ALTER TABLE `destination_tours` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `destinations`
--

DROP TABLE IF EXISTS `destinations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `destinations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(180) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `header_text` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `region` varchar(160) DEFAULT NULL,
  `district` varchar(120) DEFAULT NULL,
  `province` varchar(120) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `category` varchar(120) DEFAULT NULL,
  `best_for` varchar(255) DEFAULT NULL,
  `best_season` varchar(255) DEFAULT NULL,
  `traveler_types` varchar(255) DEFAULT NULL,
  `accessibility_notes` text DEFAULT NULL,
  `environmental_notes` text DEFAULT NULL,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_description` varchar(500) DEFAULT NULL,
  `seo_keywords` varchar(500) DEFAULT NULL,
  `verification_status` enum('pending','internet_verified','pdf_verified') NOT NULL DEFAULT 'pending',
  `source_url` varchar(500) DEFAULT NULL,
  `seed_key` varchar(190) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `hero_image` varchar(255) DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `quote_text` text DEFAULT NULL,
  `quote_credit` varchar(255) DEFAULT NULL,
  `quote_image` varchar(255) DEFAULT NULL,
  `spotlight_title` varchar(255) DEFAULT NULL,
  `spotlight_description` text DEFAULT NULL,
  `stat_one_value` varchar(80) DEFAULT NULL,
  `stat_one_label` varchar(120) DEFAULT NULL,
  `stat_two_value` varchar(80) DEFAULT NULL,
  `stat_two_label` varchar(120) DEFAULT NULL,
  `stat_three_value` varchar(80) DEFAULT NULL,
  `stat_three_label` varchar(120) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `booking_count` int(11) DEFAULT 0,
  `selected_tours` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`selected_tours`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_destinations_slug` (`slug`),
  UNIQUE KEY `uq_destinations_seed_key` (`seed_key`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `destinations`
--

LOCK TABLES `destinations` WRITE;
/*!40000 ALTER TABLE `destinations` DISABLE KEYS */;
/*!40000 ALTER TABLE `destinations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `feedbacks`
--

DROP TABLE IF EXISTS `feedbacks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `feedbacks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `feedbacks`
--

LOCK TABLES `feedbacks` WRITE;
/*!40000 ALTER TABLE `feedbacks` DISABLE KEYS */;
/*!40000 ALTER TABLE `feedbacks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gallery_images`
--

DROP TABLE IF EXISTS `gallery_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `gallery_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `story_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `location` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `aspect_ratio` decimal(5,2) NOT NULL DEFAULT 1.00,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_gallery_category` (`category`),
  KEY `idx_gallery_story` (`story_id`),
  CONSTRAINT `fk_gallery_story` FOREIGN KEY (`story_id`) REFERENCES `gallery_stories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gallery_images`
--

LOCK TABLES `gallery_images` WRITE;
/*!40000 ALTER TABLE `gallery_images` DISABLE KEYS */;
INSERT INTO `gallery_images` VALUES (1,NULL,'Mirissa Palm Bay','Beaches','Mirissa','A bright tropical bay framed by palms, soft white sand, and calm blue water.','assets/images/contact-lighthouse-hero.png',1.78,1,'2026-07-16 03:29:50'),(2,NULL,'Galle Lighthouse Coast','Landscapes','Galle Fort','Ocean cliffs, colonial lighthouse views, and sunset waves along the southern coast.','assets/images/contact-lighthouse-hero.png',1.12,2,'2026-07-16 03:29:50'),(3,NULL,'Palm Shore Walk','Beaches','Tangalle','A quiet golden beach lined with palms and warm afternoon light.','assets/images/home-vertical.webp',0.72,3,'2026-07-16 03:29:50'),(4,NULL,'Sigiriya Rock Fortress','Culture','Central Province','The iconic rock fortress rising from Sri Lanka’s green heart.','assets/images/home.webp',1.48,4,'2026-07-16 03:29:50'),(5,NULL,'Leopard in the Wild','Wildlife','Yala','A rare leopard sighting among forest rocks during a morning safari.','assets/images/tours/srilanka.jpg',0.82,5,'2026-07-16 03:29:50'),(6,NULL,'Kandyan Dancers','Culture','Kandy','Traditional dancers in a glowing temple hall, carrying rhythm and ritual.','assets/images/cricket.jpg',0.78,6,'2026-07-16 03:29:50'),(7,NULL,'Nuwara Eliya Tea Country','Tea Country','Hill Country','Rolling tea gardens layered across cool misty hills.','assets/images/about.jpg',1.18,7,'2026-07-16 03:29:50'),(8,NULL,'Kitulgala Rafting','Adventure','Kitulgala','White-water rafting through lush jungle river scenery.','assets/images/dashboard-hero.jpg',1.05,8,'2026-07-16 03:29:50'),(9,NULL,'Ella Train Journey','Tea Country','Ella','A blue train winding through emerald tea fields and mountain valleys.','assets/images/train-photo.png',1.65,9,'2026-07-16 03:29:50'),(10,NULL,'Elephant Gathering','Wildlife','Minneriya','Elephants crossing shallow water under warm evening skies.','assets/images/dashboard-hero-new.png',1.18,10,'2026-07-16 03:29:50'),(11,NULL,'Temple at Sunset','Culture','Anuradhapura','A white stupa glowing softly as the day fades.','assets/images/srilanka.jpg',1.00,11,'2026-07-16 03:29:50'),(12,NULL,'Southern Coastal Road','Landscapes','Weligama','A scenic road tracing the edge of a blue ocean coastline.','assets/images/1about.jpg',0.62,12,'2026-07-16 03:29:50'),(13,NULL,'Mountain Viewpoint','Landscapes','Haputale','Highland ridges, clouds, and distant blue valleys.','assets/images/nepal.jpg',0.78,13,'2026-07-16 03:29:50'),(14,NULL,'Ancient Cave Art','Culture','Dambulla','Stone-carved history and quiet cave temple details.','assets/images/india.jpg',1.34,14,'2026-07-16 03:29:50'),(15,NULL,'Sunset Stilt Fishermen','Sunsets','Koggala','Silhouetted fishermen balancing above the sea at sunset.','assets/images/malaysia.jpg',0.80,15,'2026-07-16 03:29:50'),(16,NULL,'River Adventure','Adventure','Kitulgala','Friends paddling through rapids surrounded by rainforest.','assets/images/singapore.jpg',1.00,16,'2026-07-16 03:29:50'),(17,NULL,'Temple of the Tooth','Culture','Kandy','A sacred evening view of Sri Lanka’s most revered temple.','assets/images/srilanka.jpg',1.20,101,'2026-07-16 03:29:50'),(18,NULL,'Dambulla Cave Temple','Culture','Dambulla','Golden statues and painted ceilings inside ancient cave chambers.','assets/images/india.jpg',0.78,102,'2026-07-16 03:29:50'),(19,NULL,'Kandy Esala Spirit','Culture','Kandy','Festival lights, drums, dancers, and living devotion.','assets/images/cricket.jpg',1.00,103,'2026-07-16 03:29:50'),(20,NULL,'Ruwanwelisaya Stupa','Culture','Anuradhapura','A white sacred stupa under dramatic skies.','assets/images/srilanka.jpg',0.72,104,'2026-07-16 03:29:50'),(21,NULL,'Temple Craftsmanship','Culture','Kandy','A local artisan preserving delicate heritage details.','assets/images/1about.jpg',1.18,105,'2026-07-16 03:29:50'),(22,NULL,'Safari Road Encounter','Wildlife','Yala','A quiet jeep trail through wild forest habitat.','assets/images/dashboard-hero.jpg',1.28,101,'2026-07-16 03:29:50'),(23,NULL,'Forest Giant','Wildlife','Udawalawe','An elephant moving through green forest shade.','assets/images/dashboard-hero-new.png',0.82,102,'2026-07-16 03:29:50'),(24,NULL,'Highland Nature Trail','Wildlife','Knuckles','Mist and green ridges on a nature trail.','assets/images/about.jpg',1.25,103,'2026-07-16 03:29:50'),(25,NULL,'Coastal Sunset','Sunsets','Koggala','Warm sunset silhouettes along the southern sea.','assets/images/malaysia.jpg',0.84,101,'2026-07-16 03:29:50'),(26,NULL,'Blue Bay Escape','Beaches','Mirissa','Soft sand, palms, and bright island water.','assets/images/home-vertical.webp',0.74,102,'2026-07-16 03:29:50'),(27,NULL,'Lighthouse Headland','Landscapes','Galle','A lighthouse watching over a rugged blue coastline.','assets/images/contact-lighthouse-hero.png',1.55,103,'2026-07-16 03:29:50'),(28,NULL,'Coastal Sunset','Sunsets','Koggala','Warm sunset silhouettes along the southern sea.','assets/images/malaysia.webp',0.84,101,'2026-07-20 02:30:37'),(29,NULL,'Blue Bay Escape','Beaches','Mirissa','Soft sand, palms, and bright island water.','assets/images/home-vertical.webp',0.74,102,'2026-07-20 02:30:37'),(30,NULL,'Lighthouse Headland','Landscapes','Galle','A lighthouse watching over a rugged blue coastline.','assets/images/contact-lighthouse-hero.webp',1.55,103,'2026-07-20 02:30:37'),(31,NULL,'Coastal Sunset','Sunsets','Koggala','Warm sunset silhouettes along the southern sea.','assets/images/malaysia.webp',0.84,101,'2026-07-20 02:30:41'),(32,NULL,'Blue Bay Escape','Beaches','Mirissa','Soft sand, palms, and bright island water.','assets/images/home-vertical.webp',0.74,102,'2026-07-20 02:30:41'),(33,NULL,'Lighthouse Headland','Landscapes','Galle','A lighthouse watching over a rugged blue coastline.','assets/images/contact-lighthouse-hero.webp',1.55,103,'2026-07-20 02:30:41'),(34,NULL,'Safari Road Encounter','Wildlife','Yala','A quiet jeep trail through wild forest habitat.','assets/images/dashboard-hero.webp',1.28,101,'2026-07-20 02:30:47'),(35,NULL,'Forest Giant','Wildlife','Udawalawe','An elephant moving through green forest shade.','assets/images/dashboard-hero-new.webp',0.82,102,'2026-07-20 02:30:47'),(36,NULL,'Highland Nature Trail','Wildlife','Knuckles','Mist and green ridges on a nature trail.','assets/images/about.webp',1.25,103,'2026-07-20 02:30:47'),(37,NULL,'Temple of the Tooth','Culture','Kandy','A sacred evening view of Sri Lanka’s most revered temple.','assets/images/srilanka.webp',1.20,101,'2026-07-20 02:30:50'),(38,NULL,'Dambulla Cave Temple','Culture','Dambulla','Golden statues and painted ceilings inside ancient cave chambers.','assets/images/india.webp',0.78,102,'2026-07-20 02:30:50'),(39,NULL,'Kandy Esala Spirit','Culture','Kandy','Festival lights, drums, dancers, and living devotion.','assets/images/cricket.webp',1.00,103,'2026-07-20 02:30:50'),(40,NULL,'Ruwanwelisaya Stupa','Culture','Anuradhapura','A white sacred stupa under dramatic skies.','assets/images/srilanka.webp',0.72,104,'2026-07-20 02:30:50'),(41,NULL,'Temple Craftsmanship','Culture','Kandy','A local artisan preserving delicate heritage details.','assets/images/1about.webp',1.18,105,'2026-07-20 02:30:50'),(42,NULL,'Coastal Sunset','Sunsets','Koggala','Warm sunset silhouettes along the southern sea.','assets/images/malaysia.webp',0.84,101,'2026-07-20 02:31:01'),(43,NULL,'Blue Bay Escape','Beaches','Mirissa','Soft sand, palms, and bright island water.','assets/images/home-vertical.webp',0.74,102,'2026-07-20 02:31:01'),(44,NULL,'Lighthouse Headland','Landscapes','Galle','A lighthouse watching over a rugged blue coastline.','assets/images/contact-lighthouse-hero.webp',1.55,103,'2026-07-20 02:31:01'),(45,NULL,'Coastal Sunset','Sunsets','Koggala','Warm sunset silhouettes along the southern sea.','assets/images/malaysia.webp',0.84,101,'2026-07-20 02:42:30'),(46,NULL,'Blue Bay Escape','Beaches','Mirissa','Soft sand, palms, and bright island water.','assets/images/home-vertical.webp',0.74,102,'2026-07-20 02:42:30'),(47,NULL,'Lighthouse Headland','Landscapes','Galle','A lighthouse watching over a rugged blue coastline.','assets/images/contact-lighthouse-hero.webp',1.55,103,'2026-07-20 02:42:30'),(48,NULL,'Coastal Sunset','Sunsets','Koggala','Warm sunset silhouettes along the southern sea.','assets/images/malaysia.webp',0.84,101,'2026-07-20 02:42:41'),(49,NULL,'Blue Bay Escape','Beaches','Mirissa','Soft sand, palms, and bright island water.','assets/images/home-vertical.webp',0.74,102,'2026-07-20 02:42:41'),(50,NULL,'Lighthouse Headland','Landscapes','Galle','A lighthouse watching over a rugged blue coastline.','assets/images/contact-lighthouse-hero.webp',1.55,103,'2026-07-20 02:42:41'),(51,NULL,'Coastal Sunset','Sunsets','Koggala','Warm sunset silhouettes along the southern sea.','assets/images/malaysia.webp',0.84,101,'2026-07-20 02:47:22'),(52,NULL,'Blue Bay Escape','Beaches','Mirissa','Soft sand, palms, and bright island water.','assets/images/home-vertical.webp',0.74,102,'2026-07-20 02:47:22'),(53,NULL,'Lighthouse Headland','Landscapes','Galle','A lighthouse watching over a rugged blue coastline.','assets/images/contact-lighthouse-hero.webp',1.55,103,'2026-07-20 02:47:22');
/*!40000 ALTER TABLE `gallery_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gallery_stories`
--

DROP TABLE IF EXISTS `gallery_stories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `gallery_stories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(160) NOT NULL,
  `topic` varchar(255) NOT NULL,
  `subtitle` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `best_for` varchar(255) NOT NULL,
  `cover_image` varchar(255) NOT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `intro_title` varchar(255) DEFAULT NULL,
  `intro_body` text DEFAULT NULL,
  `quote_text` text DEFAULT NULL,
  `quote_image` varchar(255) DEFAULT NULL,
  `cta_label` varchar(255) DEFAULT NULL,
  `cta_image` varchar(255) DEFAULT NULL,
  `photo_count` int(11) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gallery_stories`
--

LOCK TABLES `gallery_stories` WRITE;
/*!40000 ALTER TABLE `gallery_stories` DISABLE KEYS */;
/*!40000 ALTER TABLE `gallery_stories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gallery_story_tours`
--

DROP TABLE IF EXISTS `gallery_story_tours`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `gallery_story_tours` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `story_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `duration` varchar(80) NOT NULL,
  `route` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `visits` text NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `cover_image` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_story_tours_story` (`story_id`),
  CONSTRAINT `fk_gallery_story_tour_story` FOREIGN KEY (`story_id`) REFERENCES `gallery_stories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gallery_story_tours`
--

LOCK TABLES `gallery_story_tours` WRITE;
/*!40000 ALTER TABLE `gallery_story_tours` DISABLE KEYS */;
/*!40000 ALTER TABLE `gallery_story_tours` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotel_offer_rates`
--

DROP TABLE IF EXISTS `hotel_offer_rates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hotel_offer_rates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `rate_key` varchar(190) NOT NULL,
  `hotel_offer_id` bigint(20) unsigned NOT NULL,
  `hotel_room_id` int(11) NOT NULL,
  `source_page` int(10) unsigned NOT NULL,
  `season_start` date NOT NULL,
  `season_end` date NOT NULL,
  `occupancy_basis` enum('single','double','triple','quad','per_room','per_person','other') NOT NULL,
  `meal_plan` varchar(100) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency` char(3) NOT NULL,
  `rate_basis` varchar(120) NOT NULL,
  `taxes_included` tinyint(1) DEFAULT NULL,
  `raw_source_text` text NOT NULL,
  `verification_status` enum('pdf_verified','pending_review','conflict') NOT NULL DEFAULT 'pdf_verified',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_hotel_offer_rates_key` (`rate_key`),
  KEY `idx_hotel_offer_rates_dates` (`season_start`,`season_end`),
  KEY `fk_hotel_offer_rates_offer` (`hotel_offer_id`),
  KEY `fk_hotel_offer_rates_room` (`hotel_room_id`),
  CONSTRAINT `fk_hotel_offer_rates_offer` FOREIGN KEY (`hotel_offer_id`) REFERENCES `hotel_offers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_hotel_offer_rates_room` FOREIGN KEY (`hotel_room_id`) REFERENCES `hotel_rooms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1276 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotel_offer_rates`
--

LOCK TABLES `hotel_offer_rates` WRITE;
/*!40000 ALTER TABLE `hotel_offer_rates` DISABLE KEYS */;
INSERT INTO `hotel_offer_rates` VALUES (256,'water-garden-summer-2026-water-garden-deluxe-villa-2026-05-01-half-board-single',18,44,2,'2026-05-01','2026-07-15','single','Half Board',435.00,'USD','per room per night',1,'water-garden-deluxe-villa | 2026-05-01 to 2026-07-15 | Half Board single | USD 435.00','pdf_verified',1),(257,'water-garden-summer-2026-water-garden-deluxe-villa-2026-05-01-half-board-double',18,44,2,'2026-05-01','2026-07-15','double','Half Board',475.00,'USD','per room per night',1,'water-garden-deluxe-villa | 2026-05-01 to 2026-07-15 | Half Board double | USD 475.00','pdf_verified',1),(258,'water-garden-summer-2026-water-garden-deluxe-villa-2026-05-01-half-board-triple',18,44,2,'2026-05-01','2026-07-15','triple','Half Board',570.00,'USD','per room per night',1,'water-garden-deluxe-villa | 2026-05-01 to 2026-07-15 | Half Board triple | USD 570.00','pdf_verified',1),(259,'water-garden-summer-2026-water-garden-deluxe-villa-2025-07-16-half-board-single',18,44,2,'2025-07-16','2026-08-31','single','Half Board',560.00,'USD','per room per night',1,'water-garden-deluxe-villa | 2025-07-16 to 2026-08-31 | Half Board single | USD 560.00','conflict',0),(260,'water-garden-summer-2026-water-garden-deluxe-villa-2025-07-16-half-board-double',18,44,2,'2025-07-16','2026-08-31','double','Half Board',600.00,'USD','per room per night',1,'water-garden-deluxe-villa | 2025-07-16 to 2026-08-31 | Half Board double | USD 600.00','conflict',0),(261,'water-garden-summer-2026-water-garden-deluxe-villa-2025-07-16-half-board-triple',18,44,2,'2025-07-16','2026-08-31','triple','Half Board',695.00,'USD','per room per night',1,'water-garden-deluxe-villa | 2025-07-16 to 2026-08-31 | Half Board triple | USD 695.00','conflict',0),(262,'water-garden-summer-2026-water-garden-deluxe-villa-2025-09-01-half-board-single',18,44,2,'2025-09-01','2026-10-31','single','Half Board',435.00,'USD','per room per night',1,'water-garden-deluxe-villa | 2025-09-01 to 2026-10-31 | Half Board single | USD 435.00','conflict',0),(263,'water-garden-summer-2026-water-garden-deluxe-villa-2025-09-01-half-board-double',18,44,2,'2025-09-01','2026-10-31','double','Half Board',475.00,'USD','per room per night',1,'water-garden-deluxe-villa | 2025-09-01 to 2026-10-31 | Half Board double | USD 475.00','conflict',0),(264,'water-garden-summer-2026-water-garden-deluxe-villa-2025-09-01-half-board-triple',18,44,2,'2025-09-01','2026-10-31','triple','Half Board',570.00,'USD','per room per night',1,'water-garden-deluxe-villa | 2025-09-01 to 2026-10-31 | Half Board triple | USD 570.00','conflict',0),(265,'water-garden-summer-2026-water-garden-superior-deluxe-pool-2025-05-01-half-board-single',18,45,2,'2025-05-01','2025-07-15','single','Half Board',530.00,'USD','per room per night',1,'water-garden-superior-deluxe-pool | 2025-05-01 to 2025-07-15 | Half Board single | USD 530.00','conflict',0),(266,'water-garden-summer-2026-water-garden-superior-deluxe-pool-2025-05-01-half-board-double',18,45,2,'2025-05-01','2025-07-15','double','Half Board',575.00,'USD','per room per night',1,'water-garden-superior-deluxe-pool | 2025-05-01 to 2025-07-15 | Half Board double | USD 575.00','conflict',0),(267,'water-garden-summer-2026-water-garden-superior-deluxe-pool-2025-05-01-half-board-triple',18,45,2,'2025-05-01','2025-07-15','triple','Half Board',695.00,'USD','per room per night',1,'water-garden-superior-deluxe-pool | 2025-05-01 to 2025-07-15 | Half Board triple | USD 695.00','conflict',0),(268,'water-garden-summer-2026-water-garden-superior-deluxe-pool-2025-07-16-half-board-single',18,45,2,'2025-07-16','2025-08-31','single','Half Board',675.00,'USD','per room per night',1,'water-garden-superior-deluxe-pool | 2025-07-16 to 2025-08-31 | Half Board single | USD 675.00','conflict',0),(269,'water-garden-summer-2026-water-garden-superior-deluxe-pool-2025-07-16-half-board-double',18,45,2,'2025-07-16','2025-08-31','double','Half Board',715.00,'USD','per room per night',1,'water-garden-superior-deluxe-pool | 2025-07-16 to 2025-08-31 | Half Board double | USD 715.00','conflict',0),(270,'water-garden-summer-2026-water-garden-superior-deluxe-pool-2025-07-16-half-board-triple',18,45,2,'2025-07-16','2025-08-31','triple','Half Board',810.00,'USD','per room per night',1,'water-garden-superior-deluxe-pool | 2025-07-16 to 2025-08-31 | Half Board triple | USD 810.00','conflict',0),(271,'water-garden-summer-2026-water-garden-superior-deluxe-pool-2025-09-01-half-board-single',18,45,2,'2025-09-01','2025-10-31','single','Half Board',530.00,'USD','per room per night',1,'water-garden-superior-deluxe-pool | 2025-09-01 to 2025-10-31 | Half Board single | USD 530.00','conflict',0),(272,'water-garden-summer-2026-water-garden-superior-deluxe-pool-2025-09-01-half-board-double',18,45,2,'2025-09-01','2025-10-31','double','Half Board',575.00,'USD','per room per night',1,'water-garden-superior-deluxe-pool | 2025-09-01 to 2025-10-31 | Half Board double | USD 575.00','conflict',0),(273,'water-garden-summer-2026-water-garden-superior-deluxe-pool-2025-09-01-half-board-triple',18,45,2,'2025-09-01','2025-10-31','triple','Half Board',695.00,'USD','per room per night',1,'water-garden-superior-deluxe-pool | 2025-09-01 to 2025-10-31 | Half Board triple | USD 695.00','conflict',0),(274,'water-garden-summer-2026-water-garden-duplex-pool-2025-05-01-half-board-quad',18,46,2,'2025-05-01','2025-07-15','quad','Half Board',885.00,'USD','per room per night',1,'water-garden-duplex-pool | 2025-05-01 to 2025-07-15 | Half Board quad | USD 885.00','conflict',0),(275,'water-garden-summer-2026-water-garden-duplex-pool-2025-07-16-half-board-quad',18,46,2,'2025-07-16','2025-08-31','quad','Half Board',1050.00,'USD','per room per night',1,'water-garden-duplex-pool | 2025-07-16 to 2025-08-31 | Half Board quad | USD 1050.00','conflict',0),(276,'water-garden-summer-2026-water-garden-duplex-pool-2025-09-01-half-board-quad',18,46,2,'2025-09-01','2025-10-31','quad','Half Board',885.00,'USD','per room per night',1,'water-garden-duplex-pool | 2025-09-01 to 2025-10-31 | Half Board quad | USD 885.00','conflict',0),(277,'water-garden-winter-2026-27-water-garden-deluxe-villa-2026-11-01-half-board-single',19,44,2,'2026-11-01','2026-12-19','single','Half Board',540.00,'USD','per room per night',1,'water-garden-deluxe-villa | 2026-11-01 to 2026-12-19 | Half Board single | USD 540.00','pdf_verified',1),(278,'water-garden-winter-2026-27-water-garden-deluxe-villa-2026-11-01-half-board-double',19,44,2,'2026-11-01','2026-12-19','double','Half Board',600.00,'USD','per room per night',1,'water-garden-deluxe-villa | 2026-11-01 to 2026-12-19 | Half Board double | USD 600.00','pdf_verified',1),(279,'water-garden-winter-2026-27-water-garden-deluxe-villa-2026-11-01-half-board-triple',19,44,2,'2026-11-01','2026-12-19','triple','Half Board',695.00,'USD','per room per night',1,'water-garden-deluxe-villa | 2026-11-01 to 2026-12-19 | Half Board triple | USD 695.00','pdf_verified',1),(280,'water-garden-winter-2026-27-water-garden-deluxe-villa-2026-12-20-half-board-single',19,44,2,'2026-12-20','2027-01-10','single','Half Board',725.00,'USD','per room per night',1,'water-garden-deluxe-villa | 2026-12-20 to 2027-01-10 | Half Board single | USD 725.00','pdf_verified',1),(281,'water-garden-winter-2026-27-water-garden-deluxe-villa-2026-12-20-half-board-double',19,44,2,'2026-12-20','2027-01-10','double','Half Board',775.00,'USD','per room per night',1,'water-garden-deluxe-villa | 2026-12-20 to 2027-01-10 | Half Board double | USD 775.00','pdf_verified',1),(282,'water-garden-winter-2026-27-water-garden-deluxe-villa-2026-12-20-half-board-triple',19,44,2,'2026-12-20','2027-01-10','triple','Half Board',895.00,'USD','per room per night',1,'water-garden-deluxe-villa | 2026-12-20 to 2027-01-10 | Half Board triple | USD 895.00','pdf_verified',1),(283,'water-garden-winter-2026-27-water-garden-deluxe-villa-2027-01-11-half-board-single',19,44,2,'2027-01-11','2027-04-30','single','Half Board',600.00,'USD','per room per night',1,'water-garden-deluxe-villa | 2027-01-11 to 2027-04-30 | Half Board single | USD 600.00','pdf_verified',1),(284,'water-garden-winter-2026-27-water-garden-deluxe-villa-2027-01-11-half-board-double',19,44,2,'2027-01-11','2027-04-30','double','Half Board',650.00,'USD','per room per night',1,'water-garden-deluxe-villa | 2027-01-11 to 2027-04-30 | Half Board double | USD 650.00','pdf_verified',1),(285,'water-garden-winter-2026-27-water-garden-deluxe-villa-2027-01-11-half-board-triple',19,44,2,'2027-01-11','2027-04-30','triple','Half Board',750.00,'USD','per room per night',1,'water-garden-deluxe-villa | 2027-01-11 to 2027-04-30 | Half Board triple | USD 750.00','pdf_verified',1),(286,'water-garden-winter-2026-27-water-garden-superior-deluxe-pool-2026-11-01-half-board-single',19,45,2,'2026-11-01','2026-12-19','single','Half Board',715.00,'USD','per room per night',1,'water-garden-superior-deluxe-pool | 2026-11-01 to 2026-12-19 | Half Board single | USD 715.00','pdf_verified',1),(287,'water-garden-winter-2026-27-water-garden-superior-deluxe-pool-2026-11-01-half-board-double',19,45,2,'2026-11-01','2026-12-19','double','Half Board',775.00,'USD','per room per night',1,'water-garden-superior-deluxe-pool | 2026-11-01 to 2026-12-19 | Half Board double | USD 775.00','pdf_verified',1),(288,'water-garden-winter-2026-27-water-garden-superior-deluxe-pool-2026-11-01-half-board-triple',19,45,2,'2026-11-01','2026-12-19','triple','Half Board',870.00,'USD','per room per night',1,'water-garden-superior-deluxe-pool | 2026-11-01 to 2026-12-19 | Half Board triple | USD 870.00','pdf_verified',1),(289,'water-garden-winter-2026-27-water-garden-superior-deluxe-pool-2026-12-20-half-board-single',19,45,2,'2026-12-20','2027-01-10','single','Half Board',880.00,'USD','per room per night',1,'water-garden-superior-deluxe-pool | 2026-12-20 to 2027-01-10 | Half Board single | USD 880.00','pdf_verified',1),(290,'water-garden-winter-2026-27-water-garden-superior-deluxe-pool-2026-12-20-half-board-double',19,45,2,'2026-12-20','2027-01-10','double','Half Board',930.00,'USD','per room per night',1,'water-garden-superior-deluxe-pool | 2026-12-20 to 2027-01-10 | Half Board double | USD 930.00','pdf_verified',1),(291,'water-garden-winter-2026-27-water-garden-superior-deluxe-pool-2026-12-20-half-board-triple',19,45,2,'2026-12-20','2027-01-10','triple','Half Board',1050.00,'USD','per room per night',1,'water-garden-superior-deluxe-pool | 2026-12-20 to 2027-01-10 | Half Board triple | USD 1050.00','pdf_verified',1),(292,'water-garden-winter-2026-27-water-garden-superior-deluxe-pool-2027-01-11-half-board-single',19,45,2,'2027-01-11','2027-04-30','single','Half Board',775.00,'USD','per room per night',1,'water-garden-superior-deluxe-pool | 2027-01-11 to 2027-04-30 | Half Board single | USD 775.00','pdf_verified',1),(293,'water-garden-winter-2026-27-water-garden-superior-deluxe-pool-2027-01-11-half-board-double',19,45,2,'2027-01-11','2027-04-30','double','Half Board',825.00,'USD','per room per night',1,'water-garden-superior-deluxe-pool | 2027-01-11 to 2027-04-30 | Half Board double | USD 825.00','pdf_verified',1),(294,'water-garden-winter-2026-27-water-garden-superior-deluxe-pool-2027-01-11-half-board-triple',19,45,2,'2027-01-11','2027-04-30','triple','Half Board',925.00,'USD','per room per night',1,'water-garden-superior-deluxe-pool | 2027-01-11 to 2027-04-30 | Half Board triple | USD 925.00','pdf_verified',1),(295,'water-garden-winter-2026-27-water-garden-duplex-pool-2026-11-01-half-board-quad',19,46,2,'2026-11-01','2026-12-19','quad','Half Board',1100.00,'USD','per room per night',1,'water-garden-duplex-pool | 2026-11-01 to 2026-12-19 | Half Board quad | USD 1100.00','pdf_verified',1),(296,'water-garden-winter-2026-27-water-garden-duplex-pool-2026-12-20-half-board-quad',19,46,2,'2026-12-20','2027-01-10','quad','Half Board',1300.00,'USD','per room per night',1,'water-garden-duplex-pool | 2026-12-20 to 2027-01-10 | Half Board quad | USD 1300.00','pdf_verified',1),(297,'water-garden-winter-2026-27-water-garden-duplex-pool-2027-01-11-half-board-quad',19,46,2,'2027-01-11','2027-04-30','quad','Half Board',1200.00,'USD','per room per night',1,'water-garden-duplex-pool | 2027-01-11 to 2027-04-30 | Half Board quad | USD 1200.00','pdf_verified',1),(298,'glenross-2026-27-glenross-admiral-manor-suite-2026-05-01-half-board-single',20,47,2,'2026-05-01','2026-10-31','single','Half Board',270.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2026-05-01 to 2026-10-31 | Half Board single | USD 270.00','pdf_verified',1),(299,'glenross-2026-27-glenross-admiral-manor-suite-2026-05-01-half-board-double',20,47,2,'2026-05-01','2026-10-31','double','Half Board',310.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2026-05-01 to 2026-10-31 | Half Board double | USD 310.00','pdf_verified',1),(300,'glenross-2026-27-glenross-admiral-manor-suite-2026-05-01-half-board-triple',20,47,2,'2026-05-01','2026-10-31','triple','Half Board',370.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2026-05-01 to 2026-10-31 | Half Board triple | USD 370.00','pdf_verified',1),(301,'glenross-2026-27-glenross-admiral-manor-suite-2026-11-01-half-board-single',20,47,2,'2026-11-01','2026-12-19','single','Half Board',300.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2026-11-01 to 2026-12-19 | Half Board single | USD 300.00','pdf_verified',1),(302,'glenross-2026-27-glenross-admiral-manor-suite-2026-11-01-half-board-double',20,47,2,'2026-11-01','2026-12-19','double','Half Board',345.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2026-11-01 to 2026-12-19 | Half Board double | USD 345.00','pdf_verified',1),(303,'glenross-2026-27-glenross-admiral-manor-suite-2026-11-01-half-board-triple',20,47,2,'2026-11-01','2026-12-19','triple','Half Board',425.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2026-11-01 to 2026-12-19 | Half Board triple | USD 425.00','pdf_verified',1),(304,'glenross-2026-27-glenross-admiral-manor-suite-2026-12-20-half-board-single',20,47,2,'2026-12-20','2027-01-10','single','Half Board',415.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2026-12-20 to 2027-01-10 | Half Board single | USD 415.00','pdf_verified',1),(305,'glenross-2026-27-glenross-admiral-manor-suite-2026-12-20-half-board-double',20,47,2,'2026-12-20','2027-01-10','double','Half Board',445.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2026-12-20 to 2027-01-10 | Half Board double | USD 445.00','pdf_verified',1),(306,'glenross-2026-27-glenross-admiral-manor-suite-2026-12-20-half-board-triple',20,47,2,'2026-12-20','2027-01-10','triple','Half Board',510.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2026-12-20 to 2027-01-10 | Half Board triple | USD 510.00','pdf_verified',1),(307,'glenross-2026-27-glenross-admiral-manor-suite-2027-01-11-half-board-single',20,47,2,'2027-01-11','2027-04-30','single','Half Board',345.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2027-01-11 to 2027-04-30 | Half Board single | USD 345.00','pdf_verified',1),(308,'glenross-2026-27-glenross-admiral-manor-suite-2027-01-11-half-board-double',20,47,2,'2027-01-11','2027-04-30','double','Half Board',375.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2027-01-11 to 2027-04-30 | Half Board double | USD 375.00','pdf_verified',1),(309,'glenross-2026-27-glenross-admiral-manor-suite-2027-01-11-half-board-triple',20,47,2,'2027-01-11','2027-04-30','triple','Half Board',445.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2027-01-11 to 2027-04-30 | Half Board triple | USD 445.00','pdf_verified',1),(310,'glenross-2026-27-glenross-cinnamon-forest-pool-villa-2026-05-01-half-board-single',20,48,2,'2026-05-01','2026-10-31','single','Half Board',395.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2026-05-01 to 2026-10-31 | Half Board single | USD 395.00','pdf_verified',1),(311,'glenross-2026-27-glenross-cinnamon-forest-pool-villa-2026-05-01-half-board-double',20,48,2,'2026-05-01','2026-10-31','double','Half Board',420.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2026-05-01 to 2026-10-31 | Half Board double | USD 420.00','pdf_verified',1),(312,'glenross-2026-27-glenross-cinnamon-forest-pool-villa-2026-05-01-half-board-triple',20,48,2,'2026-05-01','2026-10-31','triple','Half Board',495.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2026-05-01 to 2026-10-31 | Half Board triple | USD 495.00','pdf_verified',1),(313,'glenross-2026-27-glenross-cinnamon-forest-pool-villa-2026-11-01-half-board-single',20,48,2,'2026-11-01','2026-12-19','single','Half Board',450.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2026-11-01 to 2026-12-19 | Half Board single | USD 450.00','pdf_verified',1),(314,'glenross-2026-27-glenross-cinnamon-forest-pool-villa-2026-11-01-half-board-double',20,48,2,'2026-11-01','2026-12-19','double','Half Board',500.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2026-11-01 to 2026-12-19 | Half Board double | USD 500.00','pdf_verified',1),(315,'glenross-2026-27-glenross-cinnamon-forest-pool-villa-2026-11-01-half-board-triple',20,48,2,'2026-11-01','2026-12-19','triple','Half Board',545.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2026-11-01 to 2026-12-19 | Half Board triple | USD 545.00','pdf_verified',1),(316,'glenross-2026-27-glenross-cinnamon-forest-pool-villa-2026-12-20-half-board-single',20,48,2,'2026-12-20','2027-01-10','single','Half Board',615.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2026-12-20 to 2027-01-10 | Half Board single | USD 615.00','pdf_verified',1),(317,'glenross-2026-27-glenross-cinnamon-forest-pool-villa-2026-12-20-half-board-double',20,48,2,'2026-12-20','2027-01-10','double','Half Board',650.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2026-12-20 to 2027-01-10 | Half Board double | USD 650.00','pdf_verified',1),(318,'glenross-2026-27-glenross-cinnamon-forest-pool-villa-2026-12-20-half-board-triple',20,48,2,'2026-12-20','2027-01-10','triple','Half Board',725.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2026-12-20 to 2027-01-10 | Half Board triple | USD 725.00','pdf_verified',1),(319,'glenross-2026-27-glenross-cinnamon-forest-pool-villa-2027-01-11-half-board-single',20,48,2,'2027-01-11','2027-04-30','single','Half Board',490.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2027-01-11 to 2027-04-30 | Half Board single | USD 490.00','pdf_verified',1),(320,'glenross-2026-27-glenross-cinnamon-forest-pool-villa-2027-01-11-half-board-double',20,48,2,'2027-01-11','2027-04-30','double','Half Board',515.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2027-01-11 to 2027-04-30 | Half Board double | USD 515.00','pdf_verified',1),(321,'glenross-2026-27-glenross-cinnamon-forest-pool-villa-2027-01-11-half-board-triple',20,48,2,'2027-01-11','2027-04-30','triple','Half Board',585.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2027-01-11 to 2027-04-30 | Half Board triple | USD 585.00','pdf_verified',1),(322,'glenross-2027-28-glenross-admiral-manor-suite-2027-05-01-half-board-single',21,47,2,'2027-05-01','2027-10-31','single','Half Board',300.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2027-05-01 to 2027-10-31 | Half Board single | USD 300.00','pdf_verified',1),(323,'glenross-2027-28-glenross-admiral-manor-suite-2027-05-01-half-board-double',21,47,2,'2027-05-01','2027-10-31','double','Half Board',345.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2027-05-01 to 2027-10-31 | Half Board double | USD 345.00','pdf_verified',1),(324,'glenross-2027-28-glenross-admiral-manor-suite-2027-05-01-half-board-triple',21,47,2,'2027-05-01','2027-10-31','triple','Half Board',410.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2027-05-01 to 2027-10-31 | Half Board triple | USD 410.00','pdf_verified',1),(325,'glenross-2027-28-glenross-admiral-manor-suite-2027-11-01-half-board-single',21,47,2,'2027-11-01','2027-12-19','single','Half Board',330.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2027-11-01 to 2027-12-19 | Half Board single | USD 330.00','pdf_verified',1),(326,'glenross-2027-28-glenross-admiral-manor-suite-2027-11-01-half-board-double',21,47,2,'2027-11-01','2027-12-19','double','Half Board',380.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2027-11-01 to 2027-12-19 | Half Board double | USD 380.00','pdf_verified',1),(327,'glenross-2027-28-glenross-admiral-manor-suite-2027-11-01-half-board-triple',21,47,2,'2027-11-01','2027-12-19','triple','Half Board',470.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2027-11-01 to 2027-12-19 | Half Board triple | USD 470.00','pdf_verified',1),(328,'glenross-2027-28-glenross-admiral-manor-suite-2027-12-20-half-board-single',21,47,2,'2027-12-20','2028-01-10','single','Half Board',460.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2027-12-20 to 2028-01-10 | Half Board single | USD 460.00','pdf_verified',1),(329,'glenross-2027-28-glenross-admiral-manor-suite-2027-12-20-half-board-double',21,47,2,'2027-12-20','2028-01-10','double','Half Board',490.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2027-12-20 to 2028-01-10 | Half Board double | USD 490.00','pdf_verified',1),(330,'glenross-2027-28-glenross-admiral-manor-suite-2027-12-20-half-board-triple',21,47,2,'2027-12-20','2028-01-10','triple','Half Board',565.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2027-12-20 to 2028-01-10 | Half Board triple | USD 565.00','pdf_verified',1),(331,'glenross-2027-28-glenross-admiral-manor-suite-2028-01-11-half-board-single',21,47,2,'2028-01-11','2028-04-30','single','Half Board',380.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2028-01-11 to 2028-04-30 | Half Board single | USD 380.00','pdf_verified',1),(332,'glenross-2027-28-glenross-admiral-manor-suite-2028-01-11-half-board-double',21,47,2,'2028-01-11','2028-04-30','double','Half Board',415.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2028-01-11 to 2028-04-30 | Half Board double | USD 415.00','pdf_verified',1),(333,'glenross-2027-28-glenross-admiral-manor-suite-2028-01-11-half-board-triple',21,47,2,'2028-01-11','2028-04-30','triple','Half Board',490.00,'USD','per room per night',1,'glenross-admiral-manor-suite | 2028-01-11 to 2028-04-30 | Half Board triple | USD 490.00','pdf_verified',1),(334,'glenross-2027-28-glenross-cinnamon-forest-pool-villa-2027-05-01-half-board-single',21,48,2,'2027-05-01','2027-10-31','single','Half Board',435.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2027-05-01 to 2027-10-31 | Half Board single | USD 435.00','pdf_verified',1),(335,'glenross-2027-28-glenross-cinnamon-forest-pool-villa-2027-05-01-half-board-double',21,48,2,'2027-05-01','2027-10-31','double','Half Board',465.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2027-05-01 to 2027-10-31 | Half Board double | USD 465.00','pdf_verified',1),(336,'glenross-2027-28-glenross-cinnamon-forest-pool-villa-2027-05-01-half-board-triple',21,48,2,'2027-05-01','2027-10-31','triple','Half Board',545.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2027-05-01 to 2027-10-31 | Half Board triple | USD 545.00','pdf_verified',1),(337,'glenross-2027-28-glenross-cinnamon-forest-pool-villa-2027-11-01-half-board-single',21,48,2,'2027-11-01','2027-12-19','single','Half Board',495.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2027-11-01 to 2027-12-19 | Half Board single | USD 495.00','pdf_verified',1),(338,'glenross-2027-28-glenross-cinnamon-forest-pool-villa-2027-11-01-half-board-double',21,48,2,'2027-11-01','2027-12-19','double','Half Board',550.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2027-11-01 to 2027-12-19 | Half Board double | USD 550.00','pdf_verified',1),(339,'glenross-2027-28-glenross-cinnamon-forest-pool-villa-2027-11-01-half-board-triple',21,48,2,'2027-11-01','2027-12-19','triple','Half Board',600.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2027-11-01 to 2027-12-19 | Half Board triple | USD 600.00','pdf_verified',1),(340,'glenross-2027-28-glenross-cinnamon-forest-pool-villa-2027-12-20-half-board-single',21,48,2,'2027-12-20','2028-01-10','single','Half Board',680.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2027-12-20 to 2028-01-10 | Half Board single | USD 680.00','pdf_verified',1),(341,'glenross-2027-28-glenross-cinnamon-forest-pool-villa-2027-12-20-half-board-double',21,48,2,'2027-12-20','2028-01-10','double','Half Board',715.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2027-12-20 to 2028-01-10 | Half Board double | USD 715.00','pdf_verified',1),(342,'glenross-2027-28-glenross-cinnamon-forest-pool-villa-2027-12-20-half-board-triple',21,48,2,'2027-12-20','2028-01-10','triple','Half Board',800.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2027-12-20 to 2028-01-10 | Half Board triple | USD 800.00','pdf_verified',1),(343,'glenross-2027-28-glenross-cinnamon-forest-pool-villa-2028-01-11-half-board-single',21,48,2,'2028-01-11','2028-04-30','single','Half Board',540.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2028-01-11 to 2028-04-30 | Half Board single | USD 540.00','pdf_verified',1),(344,'glenross-2027-28-glenross-cinnamon-forest-pool-villa-2028-01-11-half-board-double',21,48,2,'2028-01-11','2028-04-30','double','Half Board',570.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2028-01-11 to 2028-04-30 | Half Board double | USD 570.00','pdf_verified',1),(345,'glenross-2027-28-glenross-cinnamon-forest-pool-villa-2028-01-11-half-board-triple',21,48,2,'2028-01-11','2028-04-30','triple','Half Board',645.00,'USD','per room per night',1,'glenross-cinnamon-forest-pool-villa | 2028-01-11 to 2028-04-30 | Half Board triple | USD 645.00','pdf_verified',1),(346,'grand-hotel-2026-27-grand-deluxe-room-2026-11-01-bed-&-breakfast-single',22,49,1,'2026-11-01','2026-12-21','single','Bed & Breakfast',230.00,'USD','per room per night',1,'grand-deluxe-room | 2026-11-01 to 2026-12-21 | Bed & Breakfast single | USD 230.00','pdf_verified',1),(347,'grand-hotel-2026-27-grand-deluxe-room-2026-11-01-bed-&-breakfast-double',22,49,1,'2026-11-01','2026-12-21','double','Bed & Breakfast',240.00,'USD','per room per night',1,'grand-deluxe-room | 2026-11-01 to 2026-12-21 | Bed & Breakfast double | USD 240.00','pdf_verified',1),(348,'grand-hotel-2026-27-grand-deluxe-room-2026-11-01-bed-&-breakfast-triple',22,49,1,'2026-11-01','2026-12-21','triple','Bed & Breakfast',285.00,'USD','per room per night',1,'grand-deluxe-room | 2026-11-01 to 2026-12-21 | Bed & Breakfast triple | USD 285.00','pdf_verified',1),(349,'grand-hotel-2026-27-grand-deluxe-room-2026-12-22-bed-&-breakfast-single',22,49,1,'2026-12-22','2026-12-28','single','Bed & Breakfast',245.00,'USD','per room per night',1,'grand-deluxe-room | 2026-12-22 to 2026-12-28 | Bed & Breakfast single | USD 245.00','pdf_verified',1),(350,'grand-hotel-2026-27-grand-deluxe-room-2026-12-22-bed-&-breakfast-double',22,49,1,'2026-12-22','2026-12-28','double','Bed & Breakfast',255.00,'USD','per room per night',1,'grand-deluxe-room | 2026-12-22 to 2026-12-28 | Bed & Breakfast double | USD 255.00','pdf_verified',1),(351,'grand-hotel-2026-27-grand-deluxe-room-2026-12-22-bed-&-breakfast-triple',22,49,1,'2026-12-22','2026-12-28','triple','Bed & Breakfast',300.00,'USD','per room per night',1,'grand-deluxe-room | 2026-12-22 to 2026-12-28 | Bed & Breakfast triple | USD 300.00','pdf_verified',1),(352,'grand-hotel-2026-27-grand-deluxe-room-2026-12-29-bed-&-breakfast-single',22,49,1,'2026-12-29','2027-06-30','single','Bed & Breakfast',230.00,'USD','per room per night',1,'grand-deluxe-room | 2026-12-29 to 2027-06-30 | Bed & Breakfast single | USD 230.00','pdf_verified',1),(353,'grand-hotel-2026-27-grand-deluxe-room-2026-12-29-bed-&-breakfast-double',22,49,1,'2026-12-29','2027-06-30','double','Bed & Breakfast',240.00,'USD','per room per night',1,'grand-deluxe-room | 2026-12-29 to 2027-06-30 | Bed & Breakfast double | USD 240.00','pdf_verified',1),(354,'grand-hotel-2026-27-grand-deluxe-room-2026-12-29-bed-&-breakfast-triple',22,49,1,'2026-12-29','2027-06-30','triple','Bed & Breakfast',285.00,'USD','per room per night',1,'grand-deluxe-room | 2026-12-29 to 2027-06-30 | Bed & Breakfast triple | USD 285.00','pdf_verified',1),(355,'grand-hotel-2026-27-grand-deluxe-room-2027-07-01-bed-&-breakfast-single',22,49,1,'2027-07-01','2027-08-31','single','Bed & Breakfast',255.00,'USD','per room per night',1,'grand-deluxe-room | 2027-07-01 to 2027-08-31 | Bed & Breakfast single | USD 255.00','pdf_verified',1),(356,'grand-hotel-2026-27-grand-deluxe-room-2027-07-01-bed-&-breakfast-double',22,49,1,'2027-07-01','2027-08-31','double','Bed & Breakfast',265.00,'USD','per room per night',1,'grand-deluxe-room | 2027-07-01 to 2027-08-31 | Bed & Breakfast double | USD 265.00','pdf_verified',1),(357,'grand-hotel-2026-27-grand-deluxe-room-2027-07-01-bed-&-breakfast-triple',22,49,1,'2027-07-01','2027-08-31','triple','Bed & Breakfast',310.00,'USD','per room per night',1,'grand-deluxe-room | 2027-07-01 to 2027-08-31 | Bed & Breakfast triple | USD 310.00','pdf_verified',1),(358,'grand-hotel-2026-27-grand-deluxe-room-2027-09-01-bed-&-breakfast-single',22,49,1,'2027-09-01','2027-10-31','single','Bed & Breakfast',230.00,'USD','per room per night',1,'grand-deluxe-room | 2027-09-01 to 2027-10-31 | Bed & Breakfast single | USD 230.00','pdf_verified',1),(359,'grand-hotel-2026-27-grand-deluxe-room-2027-09-01-bed-&-breakfast-double',22,49,1,'2027-09-01','2027-10-31','double','Bed & Breakfast',240.00,'USD','per room per night',1,'grand-deluxe-room | 2027-09-01 to 2027-10-31 | Bed & Breakfast double | USD 240.00','pdf_verified',1),(360,'grand-hotel-2026-27-grand-deluxe-room-2027-09-01-bed-&-breakfast-triple',22,49,1,'2027-09-01','2027-10-31','triple','Bed & Breakfast',285.00,'USD','per room per night',1,'grand-deluxe-room | 2027-09-01 to 2027-10-31 | Bed & Breakfast triple | USD 285.00','pdf_verified',1),(361,'nilaveli-winter-2026-27-nilaveli-standard-2026-11-01-bed-&-breakfast-single',23,53,1,'2026-11-01','2026-12-15','single','Bed & Breakfast',80.00,'USD','per room per night',1,'nilaveli-standard | 2026-11-01 to 2026-12-15 | Bed & Breakfast single | USD 80.00','pdf_verified',1),(362,'nilaveli-winter-2026-27-nilaveli-standard-2026-11-01-bed-&-breakfast-double',23,53,1,'2026-11-01','2026-12-15','double','Bed & Breakfast',90.00,'USD','per room per night',1,'nilaveli-standard | 2026-11-01 to 2026-12-15 | Bed & Breakfast double | USD 90.00','pdf_verified',1),(363,'nilaveli-winter-2026-27-nilaveli-standard-2026-11-01-bed-&-breakfast-triple',23,53,1,'2026-11-01','2026-12-15','triple','Bed & Breakfast',115.00,'USD','per room per night',1,'nilaveli-standard | 2026-11-01 to 2026-12-15 | Bed & Breakfast triple | USD 115.00','pdf_verified',1),(364,'nilaveli-winter-2026-27-nilaveli-standard-2026-11-01-half-board-single',23,53,1,'2026-11-01','2026-12-15','single','Half Board',95.00,'USD','per room per night',1,'nilaveli-standard | 2026-11-01 to 2026-12-15 | Half Board single | USD 95.00','pdf_verified',1),(365,'nilaveli-winter-2026-27-nilaveli-standard-2026-11-01-half-board-double',23,53,1,'2026-11-01','2026-12-15','double','Half Board',120.00,'USD','per room per night',1,'nilaveli-standard | 2026-11-01 to 2026-12-15 | Half Board double | USD 120.00','pdf_verified',1),(366,'nilaveli-winter-2026-27-nilaveli-standard-2026-11-01-half-board-triple',23,53,1,'2026-11-01','2026-12-15','triple','Half Board',165.00,'USD','per room per night',1,'nilaveli-standard | 2026-11-01 to 2026-12-15 | Half Board triple | USD 165.00','pdf_verified',1),(367,'nilaveli-winter-2026-27-nilaveli-standard-2026-11-01-full-board-single',23,53,1,'2026-11-01','2026-12-15','single','Full Board',125.00,'USD','per room per night',1,'nilaveli-standard | 2026-11-01 to 2026-12-15 | Full Board single | USD 125.00','pdf_verified',1),(368,'nilaveli-winter-2026-27-nilaveli-standard-2026-11-01-full-board-double',23,53,1,'2026-11-01','2026-12-15','double','Full Board',180.00,'USD','per room per night',1,'nilaveli-standard | 2026-11-01 to 2026-12-15 | Full Board double | USD 180.00','pdf_verified',1),(369,'nilaveli-winter-2026-27-nilaveli-standard-2026-11-01-full-board-triple',23,53,1,'2026-11-01','2026-12-15','triple','Full Board',255.00,'USD','per room per night',1,'nilaveli-standard | 2026-11-01 to 2026-12-15 | Full Board triple | USD 255.00','pdf_verified',1),(370,'nilaveli-winter-2026-27-nilaveli-standard-2026-12-16-bed-&-breakfast-single',23,53,1,'2026-12-16','2027-01-15','single','Bed & Breakfast',100.00,'USD','per room per night',1,'nilaveli-standard | 2026-12-16 to 2027-01-15 | Bed & Breakfast single | USD 100.00','pdf_verified',1),(371,'nilaveli-winter-2026-27-nilaveli-standard-2026-12-16-bed-&-breakfast-double',23,53,1,'2026-12-16','2027-01-15','double','Bed & Breakfast',110.00,'USD','per room per night',1,'nilaveli-standard | 2026-12-16 to 2027-01-15 | Bed & Breakfast double | USD 110.00','pdf_verified',1),(372,'nilaveli-winter-2026-27-nilaveli-standard-2026-12-16-bed-&-breakfast-triple',23,53,1,'2026-12-16','2027-01-15','triple','Bed & Breakfast',135.00,'USD','per room per night',1,'nilaveli-standard | 2026-12-16 to 2027-01-15 | Bed & Breakfast triple | USD 135.00','pdf_verified',1),(373,'nilaveli-winter-2026-27-nilaveli-standard-2026-12-16-half-board-single',23,53,1,'2026-12-16','2027-01-15','single','Half Board',115.00,'USD','per room per night',1,'nilaveli-standard | 2026-12-16 to 2027-01-15 | Half Board single | USD 115.00','pdf_verified',1),(374,'nilaveli-winter-2026-27-nilaveli-standard-2026-12-16-half-board-double',23,53,1,'2026-12-16','2027-01-15','double','Half Board',140.00,'USD','per room per night',1,'nilaveli-standard | 2026-12-16 to 2027-01-15 | Half Board double | USD 140.00','pdf_verified',1),(375,'nilaveli-winter-2026-27-nilaveli-standard-2026-12-16-half-board-triple',23,53,1,'2026-12-16','2027-01-15','triple','Half Board',185.00,'USD','per room per night',1,'nilaveli-standard | 2026-12-16 to 2027-01-15 | Half Board triple | USD 185.00','pdf_verified',1),(376,'nilaveli-winter-2026-27-nilaveli-standard-2026-12-16-full-board-single',23,53,1,'2026-12-16','2027-01-15','single','Full Board',145.00,'USD','per room per night',1,'nilaveli-standard | 2026-12-16 to 2027-01-15 | Full Board single | USD 145.00','pdf_verified',1),(377,'nilaveli-winter-2026-27-nilaveli-standard-2026-12-16-full-board-double',23,53,1,'2026-12-16','2027-01-15','double','Full Board',200.00,'USD','per room per night',1,'nilaveli-standard | 2026-12-16 to 2027-01-15 | Full Board double | USD 200.00','pdf_verified',1),(378,'nilaveli-winter-2026-27-nilaveli-standard-2026-12-16-full-board-triple',23,53,1,'2026-12-16','2027-01-15','triple','Full Board',275.00,'USD','per room per night',1,'nilaveli-standard | 2026-12-16 to 2027-01-15 | Full Board triple | USD 275.00','pdf_verified',1),(379,'nilaveli-winter-2026-27-nilaveli-standard-2027-01-16-bed-&-breakfast-single',23,53,1,'2027-01-16','2027-03-31','single','Bed & Breakfast',90.00,'USD','per room per night',1,'nilaveli-standard | 2027-01-16 to 2027-03-31 | Bed & Breakfast single | USD 90.00','pdf_verified',1),(380,'nilaveli-winter-2026-27-nilaveli-standard-2027-01-16-bed-&-breakfast-double',23,53,1,'2027-01-16','2027-03-31','double','Bed & Breakfast',100.00,'USD','per room per night',1,'nilaveli-standard | 2027-01-16 to 2027-03-31 | Bed & Breakfast double | USD 100.00','pdf_verified',1),(381,'nilaveli-winter-2026-27-nilaveli-standard-2027-01-16-bed-&-breakfast-triple',23,53,1,'2027-01-16','2027-03-31','triple','Bed & Breakfast',125.00,'USD','per room per night',1,'nilaveli-standard | 2027-01-16 to 2027-03-31 | Bed & Breakfast triple | USD 125.00','pdf_verified',1),(382,'nilaveli-winter-2026-27-nilaveli-standard-2027-01-16-half-board-single',23,53,1,'2027-01-16','2027-03-31','single','Half Board',105.00,'USD','per room per night',1,'nilaveli-standard | 2027-01-16 to 2027-03-31 | Half Board single | USD 105.00','pdf_verified',1),(383,'nilaveli-winter-2026-27-nilaveli-standard-2027-01-16-half-board-double',23,53,1,'2027-01-16','2027-03-31','double','Half Board',130.00,'USD','per room per night',1,'nilaveli-standard | 2027-01-16 to 2027-03-31 | Half Board double | USD 130.00','pdf_verified',1),(384,'nilaveli-winter-2026-27-nilaveli-standard-2027-01-16-half-board-triple',23,53,1,'2027-01-16','2027-03-31','triple','Half Board',175.00,'USD','per room per night',1,'nilaveli-standard | 2027-01-16 to 2027-03-31 | Half Board triple | USD 175.00','pdf_verified',1),(385,'nilaveli-winter-2026-27-nilaveli-standard-2027-01-16-full-board-single',23,53,1,'2027-01-16','2027-03-31','single','Full Board',135.00,'USD','per room per night',1,'nilaveli-standard | 2027-01-16 to 2027-03-31 | Full Board single | USD 135.00','pdf_verified',1),(386,'nilaveli-winter-2026-27-nilaveli-standard-2027-01-16-full-board-double',23,53,1,'2027-01-16','2027-03-31','double','Full Board',190.00,'USD','per room per night',1,'nilaveli-standard | 2027-01-16 to 2027-03-31 | Full Board double | USD 190.00','pdf_verified',1),(387,'nilaveli-winter-2026-27-nilaveli-standard-2027-01-16-full-board-triple',23,53,1,'2027-01-16','2027-03-31','triple','Full Board',265.00,'USD','per room per night',1,'nilaveli-standard | 2027-01-16 to 2027-03-31 | Full Board triple | USD 265.00','pdf_verified',1),(388,'nilaveli-winter-2026-27-nilaveli-standard-2027-04-01-bed-&-breakfast-single',23,53,1,'2027-04-01','2027-04-30','single','Bed & Breakfast',100.00,'USD','per room per night',1,'nilaveli-standard | 2027-04-01 to 2027-04-30 | Bed & Breakfast single | USD 100.00','pdf_verified',1),(389,'nilaveli-winter-2026-27-nilaveli-standard-2027-04-01-bed-&-breakfast-double',23,53,1,'2027-04-01','2027-04-30','double','Bed & Breakfast',110.00,'USD','per room per night',1,'nilaveli-standard | 2027-04-01 to 2027-04-30 | Bed & Breakfast double | USD 110.00','pdf_verified',1),(390,'nilaveli-winter-2026-27-nilaveli-standard-2027-04-01-bed-&-breakfast-triple',23,53,1,'2027-04-01','2027-04-30','triple','Bed & Breakfast',135.00,'USD','per room per night',1,'nilaveli-standard | 2027-04-01 to 2027-04-30 | Bed & Breakfast triple | USD 135.00','pdf_verified',1),(391,'nilaveli-winter-2026-27-nilaveli-standard-2027-04-01-half-board-single',23,53,1,'2027-04-01','2027-04-30','single','Half Board',115.00,'USD','per room per night',1,'nilaveli-standard | 2027-04-01 to 2027-04-30 | Half Board single | USD 115.00','pdf_verified',1),(392,'nilaveli-winter-2026-27-nilaveli-standard-2027-04-01-half-board-double',23,53,1,'2027-04-01','2027-04-30','double','Half Board',140.00,'USD','per room per night',1,'nilaveli-standard | 2027-04-01 to 2027-04-30 | Half Board double | USD 140.00','pdf_verified',1),(393,'nilaveli-winter-2026-27-nilaveli-standard-2027-04-01-half-board-triple',23,53,1,'2027-04-01','2027-04-30','triple','Half Board',185.00,'USD','per room per night',1,'nilaveli-standard | 2027-04-01 to 2027-04-30 | Half Board triple | USD 185.00','pdf_verified',1),(394,'nilaveli-winter-2026-27-nilaveli-standard-2027-04-01-full-board-single',23,53,1,'2027-04-01','2027-04-30','single','Full Board',145.00,'USD','per room per night',1,'nilaveli-standard | 2027-04-01 to 2027-04-30 | Full Board single | USD 145.00','pdf_verified',1),(395,'nilaveli-winter-2026-27-nilaveli-standard-2027-04-01-full-board-double',23,53,1,'2027-04-01','2027-04-30','double','Full Board',200.00,'USD','per room per night',1,'nilaveli-standard | 2027-04-01 to 2027-04-30 | Full Board double | USD 200.00','pdf_verified',1),(396,'nilaveli-winter-2026-27-nilaveli-standard-2027-04-01-full-board-triple',23,53,1,'2027-04-01','2027-04-30','triple','Full Board',275.00,'USD','per room per night',1,'nilaveli-standard | 2027-04-01 to 2027-04-30 | Full Board triple | USD 275.00','pdf_verified',1),(397,'blue-water-summer-2026-blue-water-deluxe-2026-05-01-half-board-single',24,57,4,'2026-05-01','2026-06-30','single','Half Board',110.00,'USD','per room per night',1,'blue-water-deluxe | 2026-05-01 to 2026-06-30 | Half Board single | USD 110.00','pdf_verified',1),(398,'blue-water-summer-2026-blue-water-deluxe-2026-05-01-half-board-double',24,57,4,'2026-05-01','2026-06-30','double','Half Board',120.00,'USD','per room per night',1,'blue-water-deluxe | 2026-05-01 to 2026-06-30 | Half Board double | USD 120.00','pdf_verified',1),(399,'blue-water-summer-2026-blue-water-deluxe-2026-05-01-half-board-triple',24,57,4,'2026-05-01','2026-06-30','triple','Half Board',150.00,'USD','per room per night',1,'blue-water-deluxe | 2026-05-01 to 2026-06-30 | Half Board triple | USD 150.00','pdf_verified',1),(400,'blue-water-summer-2026-blue-water-deluxe-2026-07-01-half-board-single',24,57,4,'2026-07-01','2026-08-31','single','Half Board',130.00,'USD','per room per night',1,'blue-water-deluxe | 2026-07-01 to 2026-08-31 | Half Board single | USD 130.00','pdf_verified',1),(401,'blue-water-summer-2026-blue-water-deluxe-2026-07-01-half-board-double',24,57,4,'2026-07-01','2026-08-31','double','Half Board',140.00,'USD','per room per night',1,'blue-water-deluxe | 2026-07-01 to 2026-08-31 | Half Board double | USD 140.00','pdf_verified',1),(402,'blue-water-summer-2026-blue-water-deluxe-2026-07-01-half-board-triple',24,57,4,'2026-07-01','2026-08-31','triple','Half Board',170.00,'USD','per room per night',1,'blue-water-deluxe | 2026-07-01 to 2026-08-31 | Half Board triple | USD 170.00','pdf_verified',1),(403,'blue-water-summer-2026-blue-water-deluxe-2026-09-01-half-board-single',24,57,4,'2026-09-01','2026-10-31','single','Half Board',110.00,'USD','per room per night',1,'blue-water-deluxe | 2026-09-01 to 2026-10-31 | Half Board single | USD 110.00','pdf_verified',1),(404,'blue-water-summer-2026-blue-water-deluxe-2026-09-01-half-board-double',24,57,4,'2026-09-01','2026-10-31','double','Half Board',120.00,'USD','per room per night',1,'blue-water-deluxe | 2026-09-01 to 2026-10-31 | Half Board double | USD 120.00','pdf_verified',1),(405,'blue-water-summer-2026-blue-water-deluxe-2026-09-01-half-board-triple',24,57,4,'2026-09-01','2026-10-31','triple','Half Board',150.00,'USD','per room per night',1,'blue-water-deluxe | 2026-09-01 to 2026-10-31 | Half Board triple | USD 150.00','pdf_verified',1),(406,'blue-water-winter-2026-27-blue-water-deluxe-2026-11-01-half-board-single',25,57,4,'2026-11-01','2026-12-19','single','Half Board',155.00,'USD','per room per night',1,'blue-water-deluxe | 2026-11-01 to 2026-12-19 | Half Board single | USD 155.00','pdf_verified',1),(407,'blue-water-winter-2026-27-blue-water-deluxe-2026-11-01-half-board-double',25,57,4,'2026-11-01','2026-12-19','double','Half Board',165.00,'USD','per room per night',1,'blue-water-deluxe | 2026-11-01 to 2026-12-19 | Half Board double | USD 165.00','pdf_verified',1),(408,'blue-water-winter-2026-27-blue-water-deluxe-2026-11-01-half-board-triple',25,57,4,'2026-11-01','2026-12-19','triple','Half Board',195.00,'USD','per room per night',1,'blue-water-deluxe | 2026-11-01 to 2026-12-19 | Half Board triple | USD 195.00','pdf_verified',1),(409,'blue-water-winter-2026-27-blue-water-deluxe-2026-12-20-half-board-single',25,57,4,'2026-12-20','2027-01-10','single','Half Board',185.00,'USD','per room per night',1,'blue-water-deluxe | 2026-12-20 to 2027-01-10 | Half Board single | USD 185.00','pdf_verified',1),(410,'blue-water-winter-2026-27-blue-water-deluxe-2026-12-20-half-board-double',25,57,4,'2026-12-20','2027-01-10','double','Half Board',195.00,'USD','per room per night',1,'blue-water-deluxe | 2026-12-20 to 2027-01-10 | Half Board double | USD 195.00','pdf_verified',1),(411,'blue-water-winter-2026-27-blue-water-deluxe-2026-12-20-half-board-triple',25,57,4,'2026-12-20','2027-01-10','triple','Half Board',225.00,'USD','per room per night',1,'blue-water-deluxe | 2026-12-20 to 2027-01-10 | Half Board triple | USD 225.00','pdf_verified',1),(412,'blue-water-winter-2026-27-blue-water-deluxe-2027-01-11-half-board-single',25,57,4,'2027-01-11','2027-03-31','single','Half Board',160.00,'USD','per room per night',1,'blue-water-deluxe | 2027-01-11 to 2027-03-31 | Half Board single | USD 160.00','pdf_verified',1),(413,'blue-water-winter-2026-27-blue-water-deluxe-2027-01-11-half-board-double',25,57,4,'2027-01-11','2027-03-31','double','Half Board',170.00,'USD','per room per night',1,'blue-water-deluxe | 2027-01-11 to 2027-03-31 | Half Board double | USD 170.00','pdf_verified',1),(414,'blue-water-winter-2026-27-blue-water-deluxe-2027-01-11-half-board-triple',25,57,4,'2027-01-11','2027-03-31','triple','Half Board',200.00,'USD','per room per night',1,'blue-water-deluxe | 2027-01-11 to 2027-03-31 | Half Board triple | USD 200.00','pdf_verified',1),(415,'blue-water-winter-2026-27-blue-water-deluxe-2027-04-01-half-board-single',25,57,4,'2027-04-01','2027-04-30','single','Half Board',145.00,'USD','per room per night',1,'blue-water-deluxe | 2027-04-01 to 2027-04-30 | Half Board single | USD 145.00','pdf_verified',1),(416,'blue-water-winter-2026-27-blue-water-deluxe-2027-04-01-half-board-double',25,57,4,'2027-04-01','2027-04-30','double','Half Board',155.00,'USD','per room per night',1,'blue-water-deluxe | 2027-04-01 to 2027-04-30 | Half Board double | USD 155.00','pdf_verified',1),(417,'blue-water-winter-2026-27-blue-water-deluxe-2027-04-01-half-board-triple',25,57,4,'2027-04-01','2027-04-30','triple','Half Board',185.00,'USD','per room per night',1,'blue-water-deluxe | 2027-04-01 to 2027-04-30 | Half Board triple | USD 185.00','pdf_verified',1),(418,'amaya-lake-summer-2026-amaya-lake-standard-villa-2026-05-01-half-board-single',26,61,1,'2026-05-01','2026-06-30','single','Half Board',80.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2026-05-01 to 2026-06-30 | Half Board single | USD 80.00','pdf_verified',1),(419,'amaya-lake-summer-2026-amaya-lake-standard-villa-2026-05-01-half-board-double',26,61,1,'2026-05-01','2026-06-30','double','Half Board',85.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2026-05-01 to 2026-06-30 | Half Board double | USD 85.00','pdf_verified',1),(420,'amaya-lake-summer-2026-amaya-lake-standard-villa-2026-05-01-half-board-triple',26,61,1,'2026-05-01','2026-06-30','triple','Half Board',125.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2026-05-01 to 2026-06-30 | Half Board triple | USD 125.00','pdf_verified',1),(421,'amaya-lake-summer-2026-amaya-lake-standard-villa-2026-07-01-half-board-single',26,61,1,'2026-07-01','2026-08-31','single','Half Board',95.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2026-07-01 to 2026-08-31 | Half Board single | USD 95.00','pdf_verified',1),(422,'amaya-lake-summer-2026-amaya-lake-standard-villa-2026-07-01-half-board-double',26,61,1,'2026-07-01','2026-08-31','double','Half Board',100.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2026-07-01 to 2026-08-31 | Half Board double | USD 100.00','pdf_verified',1),(423,'amaya-lake-summer-2026-amaya-lake-standard-villa-2026-07-01-half-board-triple',26,61,1,'2026-07-01','2026-08-31','triple','Half Board',140.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2026-07-01 to 2026-08-31 | Half Board triple | USD 140.00','pdf_verified',1),(424,'amaya-lake-summer-2026-amaya-lake-standard-villa-2026-09-01-half-board-single',26,61,1,'2026-09-01','2026-10-31','single','Half Board',80.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2026-09-01 to 2026-10-31 | Half Board single | USD 80.00','pdf_verified',1),(425,'amaya-lake-summer-2026-amaya-lake-standard-villa-2026-09-01-half-board-double',26,61,1,'2026-09-01','2026-10-31','double','Half Board',85.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2026-09-01 to 2026-10-31 | Half Board double | USD 85.00','pdf_verified',1),(426,'amaya-lake-summer-2026-amaya-lake-standard-villa-2026-09-01-half-board-triple',26,61,1,'2026-09-01','2026-10-31','triple','Half Board',125.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2026-09-01 to 2026-10-31 | Half Board triple | USD 125.00','pdf_verified',1),(427,'amaya-lake-winter-2026-27-amaya-lake-standard-villa-2026-11-01-half-board-single',27,61,1,'2026-11-01','2026-11-30','single','Half Board',125.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2026-11-01 to 2026-11-30 | Half Board single | USD 125.00','pdf_verified',1),(428,'amaya-lake-winter-2026-27-amaya-lake-standard-villa-2026-11-01-half-board-double',27,61,1,'2026-11-01','2026-11-30','double','Half Board',130.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2026-11-01 to 2026-11-30 | Half Board double | USD 130.00','pdf_verified',1),(429,'amaya-lake-winter-2026-27-amaya-lake-standard-villa-2026-11-01-half-board-triple',27,61,1,'2026-11-01','2026-11-30','triple','Half Board',170.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2026-11-01 to 2026-11-30 | Half Board triple | USD 170.00','pdf_verified',1),(430,'amaya-lake-winter-2026-27-amaya-lake-standard-villa-2026-12-01-half-board-single',27,61,1,'2026-12-01','2026-12-19','single','Half Board',135.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2026-12-01 to 2026-12-19 | Half Board single | USD 135.00','pdf_verified',1),(431,'amaya-lake-winter-2026-27-amaya-lake-standard-villa-2026-12-01-half-board-double',27,61,1,'2026-12-01','2026-12-19','double','Half Board',140.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2026-12-01 to 2026-12-19 | Half Board double | USD 140.00','pdf_verified',1),(432,'amaya-lake-winter-2026-27-amaya-lake-standard-villa-2026-12-01-half-board-triple',27,61,1,'2026-12-01','2026-12-19','triple','Half Board',180.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2026-12-01 to 2026-12-19 | Half Board triple | USD 180.00','pdf_verified',1),(433,'amaya-lake-winter-2026-27-amaya-lake-standard-villa-2026-12-20-half-board-single',27,61,1,'2026-12-20','2027-01-10','single','Half Board',195.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2026-12-20 to 2027-01-10 | Half Board single | USD 195.00','pdf_verified',1),(434,'amaya-lake-winter-2026-27-amaya-lake-standard-villa-2026-12-20-half-board-double',27,61,1,'2026-12-20','2027-01-10','double','Half Board',200.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2026-12-20 to 2027-01-10 | Half Board double | USD 200.00','pdf_verified',1),(435,'amaya-lake-winter-2026-27-amaya-lake-standard-villa-2026-12-20-half-board-triple',27,61,1,'2026-12-20','2027-01-10','triple','Half Board',240.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2026-12-20 to 2027-01-10 | Half Board triple | USD 240.00','pdf_verified',1),(436,'amaya-lake-winter-2026-27-amaya-lake-standard-villa-2027-01-11-half-board-single',27,61,1,'2027-01-11','2027-03-31','single','Half Board',145.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2027-01-11 to 2027-03-31 | Half Board single | USD 145.00','pdf_verified',1),(437,'amaya-lake-winter-2026-27-amaya-lake-standard-villa-2027-01-11-half-board-double',27,61,1,'2027-01-11','2027-03-31','double','Half Board',150.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2027-01-11 to 2027-03-31 | Half Board double | USD 150.00','pdf_verified',1),(438,'amaya-lake-winter-2026-27-amaya-lake-standard-villa-2027-01-11-half-board-triple',27,61,1,'2027-01-11','2027-03-31','triple','Half Board',190.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2027-01-11 to 2027-03-31 | Half Board triple | USD 190.00','pdf_verified',1),(439,'amaya-lake-winter-2026-27-amaya-lake-standard-villa-2027-04-01-half-board-single',27,61,1,'2027-04-01','2027-04-30','single','Half Board',115.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2027-04-01 to 2027-04-30 | Half Board single | USD 115.00','pdf_verified',1),(440,'amaya-lake-winter-2026-27-amaya-lake-standard-villa-2027-04-01-half-board-double',27,61,1,'2027-04-01','2027-04-30','double','Half Board',120.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2027-04-01 to 2027-04-30 | Half Board double | USD 120.00','pdf_verified',1),(441,'amaya-lake-winter-2026-27-amaya-lake-standard-villa-2027-04-01-half-board-triple',27,61,1,'2027-04-01','2027-04-30','triple','Half Board',160.00,'USD','per room per night',1,'amaya-lake-standard-villa | 2027-04-01 to 2027-04-30 | Half Board triple | USD 160.00','pdf_verified',1),(442,'amaya-hills-summer-2026-amaya-hills-deluxe-2026-05-01-half-board-single',28,67,1,'2026-05-01','2026-06-30','single','Half Board',80.00,'USD','per room per night',1,'amaya-hills-deluxe | 2026-05-01 to 2026-06-30 | Half Board single | USD 80.00','pdf_verified',1),(443,'amaya-hills-summer-2026-amaya-hills-deluxe-2026-05-01-half-board-double',28,67,1,'2026-05-01','2026-06-30','double','Half Board',85.00,'USD','per room per night',1,'amaya-hills-deluxe | 2026-05-01 to 2026-06-30 | Half Board double | USD 85.00','pdf_verified',1),(444,'amaya-hills-summer-2026-amaya-hills-deluxe-2026-05-01-half-board-triple',28,67,1,'2026-05-01','2026-06-30','triple','Half Board',125.00,'USD','per room per night',1,'amaya-hills-deluxe | 2026-05-01 to 2026-06-30 | Half Board triple | USD 125.00','pdf_verified',1),(445,'amaya-hills-summer-2026-amaya-hills-deluxe-2026-07-01-half-board-single',28,67,1,'2026-07-01','2026-08-31','single','Half Board',95.00,'USD','per room per night',1,'amaya-hills-deluxe | 2026-07-01 to 2026-08-31 | Half Board single | USD 95.00','pdf_verified',1),(446,'amaya-hills-summer-2026-amaya-hills-deluxe-2026-07-01-half-board-double',28,67,1,'2026-07-01','2026-08-31','double','Half Board',100.00,'USD','per room per night',1,'amaya-hills-deluxe | 2026-07-01 to 2026-08-31 | Half Board double | USD 100.00','pdf_verified',1),(447,'amaya-hills-summer-2026-amaya-hills-deluxe-2026-07-01-half-board-triple',28,67,1,'2026-07-01','2026-08-31','triple','Half Board',140.00,'USD','per room per night',1,'amaya-hills-deluxe | 2026-07-01 to 2026-08-31 | Half Board triple | USD 140.00','pdf_verified',1),(448,'amaya-hills-summer-2026-amaya-hills-deluxe-2026-09-01-half-board-single',28,67,1,'2026-09-01','2026-10-31','single','Half Board',80.00,'USD','per room per night',1,'amaya-hills-deluxe | 2026-09-01 to 2026-10-31 | Half Board single | USD 80.00','pdf_verified',1),(449,'amaya-hills-summer-2026-amaya-hills-deluxe-2026-09-01-half-board-double',28,67,1,'2026-09-01','2026-10-31','double','Half Board',85.00,'USD','per room per night',1,'amaya-hills-deluxe | 2026-09-01 to 2026-10-31 | Half Board double | USD 85.00','pdf_verified',1),(450,'amaya-hills-summer-2026-amaya-hills-deluxe-2026-09-01-half-board-triple',28,67,1,'2026-09-01','2026-10-31','triple','Half Board',125.00,'USD','per room per night',1,'amaya-hills-deluxe | 2026-09-01 to 2026-10-31 | Half Board triple | USD 125.00','pdf_verified',1),(451,'amaya-hills-winter-2026-27-amaya-hills-deluxe-2026-11-01-half-board-single',29,67,1,'2026-11-01','2026-11-30','single','Half Board',125.00,'USD','per room per night',1,'amaya-hills-deluxe | 2026-11-01 to 2026-11-30 | Half Board single | USD 125.00','pdf_verified',1),(452,'amaya-hills-winter-2026-27-amaya-hills-deluxe-2026-11-01-half-board-double',29,67,1,'2026-11-01','2026-11-30','double','Half Board',130.00,'USD','per room per night',1,'amaya-hills-deluxe | 2026-11-01 to 2026-11-30 | Half Board double | USD 130.00','pdf_verified',1),(453,'amaya-hills-winter-2026-27-amaya-hills-deluxe-2026-11-01-half-board-triple',29,67,1,'2026-11-01','2026-11-30','triple','Half Board',170.00,'USD','per room per night',1,'amaya-hills-deluxe | 2026-11-01 to 2026-11-30 | Half Board triple | USD 170.00','pdf_verified',1),(454,'amaya-hills-winter-2026-27-amaya-hills-deluxe-2026-12-01-half-board-single',29,67,1,'2026-12-01','2026-12-19','single','Half Board',135.00,'USD','per room per night',1,'amaya-hills-deluxe | 2026-12-01 to 2026-12-19 | Half Board single | USD 135.00','pdf_verified',1),(455,'amaya-hills-winter-2026-27-amaya-hills-deluxe-2026-12-01-half-board-double',29,67,1,'2026-12-01','2026-12-19','double','Half Board',140.00,'USD','per room per night',1,'amaya-hills-deluxe | 2026-12-01 to 2026-12-19 | Half Board double | USD 140.00','pdf_verified',1),(456,'amaya-hills-winter-2026-27-amaya-hills-deluxe-2026-12-01-half-board-triple',29,67,1,'2026-12-01','2026-12-19','triple','Half Board',180.00,'USD','per room per night',1,'amaya-hills-deluxe | 2026-12-01 to 2026-12-19 | Half Board triple | USD 180.00','pdf_verified',1),(457,'amaya-hills-winter-2026-27-amaya-hills-deluxe-2026-12-20-half-board-single',29,67,1,'2026-12-20','2027-01-10','single','Half Board',195.00,'USD','per room per night',1,'amaya-hills-deluxe | 2026-12-20 to 2027-01-10 | Half Board single | USD 195.00','pdf_verified',1),(458,'amaya-hills-winter-2026-27-amaya-hills-deluxe-2026-12-20-half-board-double',29,67,1,'2026-12-20','2027-01-10','double','Half Board',200.00,'USD','per room per night',1,'amaya-hills-deluxe | 2026-12-20 to 2027-01-10 | Half Board double | USD 200.00','pdf_verified',1),(459,'amaya-hills-winter-2026-27-amaya-hills-deluxe-2026-12-20-half-board-triple',29,67,1,'2026-12-20','2027-01-10','triple','Half Board',240.00,'USD','per room per night',1,'amaya-hills-deluxe | 2026-12-20 to 2027-01-10 | Half Board triple | USD 240.00','pdf_verified',1),(460,'amaya-hills-winter-2026-27-amaya-hills-deluxe-2027-01-11-half-board-single',29,67,1,'2027-01-11','2027-03-31','single','Half Board',145.00,'USD','per room per night',1,'amaya-hills-deluxe | 2027-01-11 to 2027-03-31 | Half Board single | USD 145.00','pdf_verified',1),(461,'amaya-hills-winter-2026-27-amaya-hills-deluxe-2027-01-11-half-board-double',29,67,1,'2027-01-11','2027-03-31','double','Half Board',150.00,'USD','per room per night',1,'amaya-hills-deluxe | 2027-01-11 to 2027-03-31 | Half Board double | USD 150.00','pdf_verified',1),(462,'amaya-hills-winter-2026-27-amaya-hills-deluxe-2027-01-11-half-board-triple',29,67,1,'2027-01-11','2027-03-31','triple','Half Board',190.00,'USD','per room per night',1,'amaya-hills-deluxe | 2027-01-11 to 2027-03-31 | Half Board triple | USD 190.00','pdf_verified',1),(463,'amaya-hills-winter-2026-27-amaya-hills-deluxe-2027-04-01-half-board-single',29,67,1,'2027-04-01','2027-04-30','single','Half Board',115.00,'USD','per room per night',1,'amaya-hills-deluxe | 2027-04-01 to 2027-04-30 | Half Board single | USD 115.00','pdf_verified',1),(464,'amaya-hills-winter-2026-27-amaya-hills-deluxe-2027-04-01-half-board-double',29,67,1,'2027-04-01','2027-04-30','double','Half Board',120.00,'USD','per room per night',1,'amaya-hills-deluxe | 2027-04-01 to 2027-04-30 | Half Board double | USD 120.00','pdf_verified',1),(465,'amaya-hills-winter-2026-27-amaya-hills-deluxe-2027-04-01-half-board-triple',29,67,1,'2027-04-01','2027-04-30','triple','Half Board',160.00,'USD','per room per night',1,'amaya-hills-deluxe | 2027-04-01 to 2027-04-30 | Half Board triple | USD 160.00','pdf_verified',1),(466,'amaya-beach-summer-2026-amaya-beach-standard-2026-05-01-half-board-single',30,71,1,'2026-05-01','2026-06-30','single','Half Board',105.00,'USD','per room per night',1,'amaya-beach-standard | 2026-05-01 to 2026-06-30 | Half Board single | USD 105.00','pdf_verified',1),(467,'amaya-beach-summer-2026-amaya-beach-standard-2026-05-01-half-board-double',30,71,1,'2026-05-01','2026-06-30','double','Half Board',110.00,'USD','per room per night',1,'amaya-beach-standard | 2026-05-01 to 2026-06-30 | Half Board double | USD 110.00','pdf_verified',1),(468,'amaya-beach-summer-2026-amaya-beach-standard-2026-05-01-half-board-triple',30,71,1,'2026-05-01','2026-06-30','triple','Half Board',150.00,'USD','per room per night',1,'amaya-beach-standard | 2026-05-01 to 2026-06-30 | Half Board triple | USD 150.00','pdf_verified',1),(469,'amaya-beach-summer-2026-amaya-beach-standard-2026-07-01-half-board-single',30,71,1,'2026-07-01','2026-08-31','single','Half Board',295.00,'USD','per room per night',1,'amaya-beach-standard | 2026-07-01 to 2026-08-31 | Half Board single | USD 295.00','pdf_verified',1),(470,'amaya-beach-summer-2026-amaya-beach-standard-2026-07-01-half-board-double',30,71,1,'2026-07-01','2026-08-31','double','Half Board',300.00,'USD','per room per night',1,'amaya-beach-standard | 2026-07-01 to 2026-08-31 | Half Board double | USD 300.00','pdf_verified',1),(471,'amaya-beach-summer-2026-amaya-beach-standard-2026-07-01-half-board-triple',30,71,1,'2026-07-01','2026-08-31','triple','Half Board',340.00,'USD','per room per night',1,'amaya-beach-standard | 2026-07-01 to 2026-08-31 | Half Board triple | USD 340.00','pdf_verified',1),(472,'amaya-beach-summer-2026-amaya-beach-standard-2026-09-01-half-board-single',30,71,1,'2026-09-01','2026-10-31','single','Half Board',105.00,'USD','per room per night',1,'amaya-beach-standard | 2026-09-01 to 2026-10-31 | Half Board single | USD 105.00','pdf_verified',1),(473,'amaya-beach-summer-2026-amaya-beach-standard-2026-09-01-half-board-double',30,71,1,'2026-09-01','2026-10-31','double','Half Board',110.00,'USD','per room per night',1,'amaya-beach-standard | 2026-09-01 to 2026-10-31 | Half Board double | USD 110.00','pdf_verified',1),(474,'amaya-beach-summer-2026-amaya-beach-standard-2026-09-01-half-board-triple',30,71,1,'2026-09-01','2026-10-31','triple','Half Board',150.00,'USD','per room per night',1,'amaya-beach-standard | 2026-09-01 to 2026-10-31 | Half Board triple | USD 150.00','pdf_verified',1),(475,'amaya-beach-winter-2026-27-amaya-beach-standard-2026-11-01-half-board-single',31,71,2,'2026-11-01','2027-04-30','single','Half Board',100.00,'USD','per room per night',1,'amaya-beach-standard | 2026-11-01 to 2027-04-30 | Half Board single | USD 100.00','pdf_verified',1),(476,'amaya-beach-winter-2026-27-amaya-beach-standard-2026-11-01-half-board-double',31,71,2,'2026-11-01','2027-04-30','double','Half Board',105.00,'USD','per room per night',1,'amaya-beach-standard | 2026-11-01 to 2027-04-30 | Half Board double | USD 105.00','pdf_verified',1),(477,'amaya-beach-winter-2026-27-amaya-beach-standard-2026-11-01-half-board-triple',31,71,2,'2026-11-01','2027-04-30','triple','Half Board',145.00,'USD','per room per night',1,'amaya-beach-standard | 2026-11-01 to 2027-04-30 | Half Board triple | USD 145.00','pdf_verified',1),(478,'fairview-2026-27-fairview-standard-2026-11-01-bed-&-breakfast-single',32,77,1,'2026-11-01','2027-10-31','single','Bed & Breakfast',65.00,'USD','per room per night',1,'fairview-standard | 2026-11-01 to 2027-10-31 | Bed & Breakfast single | USD 65.00','pdf_verified',1),(479,'fairview-2026-27-fairview-standard-2026-11-01-bed-&-breakfast-double',32,77,1,'2026-11-01','2027-10-31','double','Bed & Breakfast',65.00,'USD','per room per night',1,'fairview-standard | 2026-11-01 to 2027-10-31 | Bed & Breakfast double | USD 65.00','pdf_verified',1),(480,'fairview-2026-27-fairview-standard-2026-11-01-bed-&-breakfast-triple',32,77,1,'2026-11-01','2027-10-31','triple','Bed & Breakfast',85.00,'USD','per room per night',1,'fairview-standard | 2026-11-01 to 2027-10-31 | Bed & Breakfast triple | USD 85.00','pdf_verified',1),(481,'royal-palms-winter-2026-27-royal-palms-standard-2026-11-01-bed-&-breakfast-single',33,78,1,'2026-11-01','2026-12-23','single','Bed & Breakfast',110.00,'USD','per room per night',1,'royal-palms-standard | 2026-11-01 to 2026-12-23 | Bed & Breakfast single | USD 110.00','pdf_verified',1),(482,'royal-palms-winter-2026-27-royal-palms-standard-2026-11-01-bed-&-breakfast-double',33,78,1,'2026-11-01','2026-12-23','double','Bed & Breakfast',130.00,'USD','per room per night',1,'royal-palms-standard | 2026-11-01 to 2026-12-23 | Bed & Breakfast double | USD 130.00','pdf_verified',1),(483,'royal-palms-winter-2026-27-royal-palms-standard-2026-11-01-bed-&-breakfast-triple',33,78,1,'2026-11-01','2026-12-23','triple','Bed & Breakfast',165.00,'USD','per room per night',1,'royal-palms-standard | 2026-11-01 to 2026-12-23 | Bed & Breakfast triple | USD 165.00','pdf_verified',1),(484,'royal-palms-winter-2026-27-royal-palms-standard-2026-12-24-bed-&-breakfast-single',33,78,1,'2026-12-24','2026-12-29','single','Bed & Breakfast',150.00,'USD','per room per night',1,'royal-palms-standard | 2026-12-24 to 2026-12-29 | Bed & Breakfast single | USD 150.00','pdf_verified',1),(485,'royal-palms-winter-2026-27-royal-palms-standard-2026-12-24-bed-&-breakfast-double',33,78,1,'2026-12-24','2026-12-29','double','Bed & Breakfast',170.00,'USD','per room per night',1,'royal-palms-standard | 2026-12-24 to 2026-12-29 | Bed & Breakfast double | USD 170.00','pdf_verified',1),(486,'royal-palms-winter-2026-27-royal-palms-standard-2026-12-24-bed-&-breakfast-triple',33,78,1,'2026-12-24','2026-12-29','triple','Bed & Breakfast',205.00,'USD','per room per night',1,'royal-palms-standard | 2026-12-24 to 2026-12-29 | Bed & Breakfast triple | USD 205.00','pdf_verified',1),(487,'royal-palms-winter-2026-27-royal-palms-standard-2026-12-30-bed-&-breakfast-single',33,78,1,'2026-12-30','2027-01-07','single','Bed & Breakfast',180.00,'USD','per room per night',1,'royal-palms-standard | 2026-12-30 to 2027-01-07 | Bed & Breakfast single | USD 180.00','pdf_verified',1),(488,'royal-palms-winter-2026-27-royal-palms-standard-2026-12-30-bed-&-breakfast-double',33,78,1,'2026-12-30','2027-01-07','double','Bed & Breakfast',200.00,'USD','per room per night',1,'royal-palms-standard | 2026-12-30 to 2027-01-07 | Bed & Breakfast double | USD 200.00','pdf_verified',1),(489,'royal-palms-winter-2026-27-royal-palms-standard-2026-12-30-bed-&-breakfast-triple',33,78,1,'2026-12-30','2027-01-07','triple','Bed & Breakfast',235.00,'USD','per room per night',1,'royal-palms-standard | 2026-12-30 to 2027-01-07 | Bed & Breakfast triple | USD 235.00','pdf_verified',1),(490,'royal-palms-winter-2026-27-royal-palms-standard-2027-01-08-bed-&-breakfast-single',33,78,1,'2027-01-08','2027-03-31','single','Bed & Breakfast',140.00,'USD','per room per night',1,'royal-palms-standard | 2027-01-08 to 2027-03-31 | Bed & Breakfast single | USD 140.00','pdf_verified',1),(491,'royal-palms-winter-2026-27-royal-palms-standard-2027-01-08-bed-&-breakfast-double',33,78,1,'2027-01-08','2027-03-31','double','Bed & Breakfast',160.00,'USD','per room per night',1,'royal-palms-standard | 2027-01-08 to 2027-03-31 | Bed & Breakfast double | USD 160.00','pdf_verified',1),(492,'royal-palms-winter-2026-27-royal-palms-standard-2027-01-08-bed-&-breakfast-triple',33,78,1,'2027-01-08','2027-03-31','triple','Bed & Breakfast',195.00,'USD','per room per night',1,'royal-palms-standard | 2027-01-08 to 2027-03-31 | Bed & Breakfast triple | USD 195.00','pdf_verified',1),(493,'royal-palms-winter-2026-27-royal-palms-standard-2027-04-01-bed-&-breakfast-single',33,78,1,'2027-04-01','2027-04-30','single','Bed & Breakfast',110.00,'USD','per room per night',1,'royal-palms-standard | 2027-04-01 to 2027-04-30 | Bed & Breakfast single | USD 110.00','pdf_verified',1),(494,'royal-palms-winter-2026-27-royal-palms-standard-2027-04-01-bed-&-breakfast-double',33,78,1,'2027-04-01','2027-04-30','double','Bed & Breakfast',130.00,'USD','per room per night',1,'royal-palms-standard | 2027-04-01 to 2027-04-30 | Bed & Breakfast double | USD 130.00','pdf_verified',1),(495,'royal-palms-winter-2026-27-royal-palms-standard-2027-04-01-bed-&-breakfast-triple',33,78,1,'2027-04-01','2027-04-30','triple','Bed & Breakfast',165.00,'USD','per room per night',1,'royal-palms-standard | 2027-04-01 to 2027-04-30 | Bed & Breakfast triple | USD 165.00','pdf_verified',1),(496,'tangerine-winter-2026-27-tangerine-standard-2026-11-01-bed-&-breakfast-single',34,82,1,'2026-11-01','2026-12-23','single','Bed & Breakfast',80.00,'USD','per room per night',1,'tangerine-standard | 2026-11-01 to 2026-12-23 | Bed & Breakfast single | USD 80.00','pdf_verified',1),(497,'tangerine-winter-2026-27-tangerine-standard-2026-11-01-bed-&-breakfast-double',34,82,1,'2026-11-01','2026-12-23','double','Bed & Breakfast',95.00,'USD','per room per night',1,'tangerine-standard | 2026-11-01 to 2026-12-23 | Bed & Breakfast double | USD 95.00','pdf_verified',1),(498,'tangerine-winter-2026-27-tangerine-standard-2026-11-01-bed-&-breakfast-triple',34,82,1,'2026-11-01','2026-12-23','triple','Bed & Breakfast',130.00,'USD','per room per night',1,'tangerine-standard | 2026-11-01 to 2026-12-23 | Bed & Breakfast triple | USD 130.00','pdf_verified',1),(499,'tangerine-winter-2026-27-tangerine-standard-2026-12-24-bed-&-breakfast-single',34,82,1,'2026-12-24','2026-12-29','single','Bed & Breakfast',120.00,'USD','per room per night',1,'tangerine-standard | 2026-12-24 to 2026-12-29 | Bed & Breakfast single | USD 120.00','pdf_verified',1),(500,'tangerine-winter-2026-27-tangerine-standard-2026-12-24-bed-&-breakfast-double',34,82,1,'2026-12-24','2026-12-29','double','Bed & Breakfast',140.00,'USD','per room per night',1,'tangerine-standard | 2026-12-24 to 2026-12-29 | Bed & Breakfast double | USD 140.00','pdf_verified',1),(501,'tangerine-winter-2026-27-tangerine-standard-2026-12-24-bed-&-breakfast-triple',34,82,1,'2026-12-24','2026-12-29','triple','Bed & Breakfast',175.00,'USD','per room per night',1,'tangerine-standard | 2026-12-24 to 2026-12-29 | Bed & Breakfast triple | USD 175.00','pdf_verified',1),(502,'tangerine-winter-2026-27-tangerine-standard-2026-12-30-bed-&-breakfast-single',34,82,1,'2026-12-30','2027-01-07','single','Bed & Breakfast',140.00,'USD','per room per night',1,'tangerine-standard | 2026-12-30 to 2027-01-07 | Bed & Breakfast single | USD 140.00','pdf_verified',1),(503,'tangerine-winter-2026-27-tangerine-standard-2026-12-30-bed-&-breakfast-double',34,82,1,'2026-12-30','2027-01-07','double','Bed & Breakfast',160.00,'USD','per room per night',1,'tangerine-standard | 2026-12-30 to 2027-01-07 | Bed & Breakfast double | USD 160.00','pdf_verified',1),(504,'tangerine-winter-2026-27-tangerine-standard-2026-12-30-bed-&-breakfast-triple',34,82,1,'2026-12-30','2027-01-07','triple','Bed & Breakfast',195.00,'USD','per room per night',1,'tangerine-standard | 2026-12-30 to 2027-01-07 | Bed & Breakfast triple | USD 195.00','pdf_verified',1),(505,'tangerine-winter-2026-27-tangerine-standard-2027-01-08-bed-&-breakfast-single',34,82,1,'2027-01-08','2027-03-31','single','Bed & Breakfast',115.00,'USD','per room per night',1,'tangerine-standard | 2027-01-08 to 2027-03-31 | Bed & Breakfast single | USD 115.00','pdf_verified',1),(506,'tangerine-winter-2026-27-tangerine-standard-2027-01-08-bed-&-breakfast-double',34,82,1,'2027-01-08','2027-03-31','double','Bed & Breakfast',130.00,'USD','per room per night',1,'tangerine-standard | 2027-01-08 to 2027-03-31 | Bed & Breakfast double | USD 130.00','pdf_verified',1),(507,'tangerine-winter-2026-27-tangerine-standard-2027-01-08-bed-&-breakfast-triple',34,82,1,'2027-01-08','2027-03-31','triple','Bed & Breakfast',165.00,'USD','per room per night',1,'tangerine-standard | 2027-01-08 to 2027-03-31 | Bed & Breakfast triple | USD 165.00','pdf_verified',1),(508,'tangerine-winter-2026-27-tangerine-standard-2027-04-01-bed-&-breakfast-single',34,82,1,'2027-04-01','2027-04-30','single','Bed & Breakfast',90.00,'USD','per room per night',1,'tangerine-standard | 2027-04-01 to 2027-04-30 | Bed & Breakfast single | USD 90.00','pdf_verified',1),(509,'tangerine-winter-2026-27-tangerine-standard-2027-04-01-bed-&-breakfast-double',34,82,1,'2027-04-01','2027-04-30','double','Bed & Breakfast',105.00,'USD','per room per night',1,'tangerine-standard | 2027-04-01 to 2027-04-30 | Bed & Breakfast double | USD 105.00','pdf_verified',1),(510,'tangerine-winter-2026-27-tangerine-standard-2027-04-01-bed-&-breakfast-triple',34,82,1,'2027-04-01','2027-04-30','triple','Bed & Breakfast',140.00,'USD','per room per night',1,'tangerine-standard | 2027-04-01 to 2027-04-30 | Bed & Breakfast triple | USD 140.00','pdf_verified',1);
/*!40000 ALTER TABLE `hotel_offer_rates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotel_offer_supplements`
--

DROP TABLE IF EXISTS `hotel_offer_supplements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hotel_offer_supplements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `supplement_key` varchar(190) NOT NULL,
  `hotel_offer_id` bigint(20) unsigned NOT NULL,
  `source_page` int(10) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `amount` decimal(12,2) DEFAULT NULL,
  `currency` char(3) DEFAULT NULL,
  `charge_basis` varchar(120) DEFAULT NULL,
  `applicable_start` date DEFAULT NULL,
  `applicable_end` date DEFAULT NULL,
  `child_rule` varchar(255) DEFAULT NULL,
  `raw_source_text` text NOT NULL,
  `verification_status` enum('pdf_verified','pending_review','conflict') NOT NULL DEFAULT 'pdf_verified',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_hotel_offer_supplements_key` (`supplement_key`),
  KEY `fk_hotel_offer_supplements_offer` (`hotel_offer_id`),
  CONSTRAINT `fk_hotel_offer_supplements_offer` FOREIGN KEY (`hotel_offer_id`) REFERENCES `hotel_offers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=531 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotel_offer_supplements`
--

LOCK TABLES `hotel_offer_supplements` WRITE;
/*!40000 ALTER TABLE `hotel_offer_supplements` DISABLE KEYS */;
INSERT INTO `hotel_offer_supplements` VALUES (107,'water-garden-summer-2026-1-free-night-offer',18,3,'Free night offer',NULL,NULL,'Stay 4 nights and receive the 4th night complimentary on Half Board','2026-05-01','2026-07-15',NULL,'Stay for 04 nights and receive the 4th night complimentary on Half Board; also valid 01 September–31 October 2026.','pdf_verified',1),(108,'water-garden-summer-2026-2-early-bird-discount',18,3,'Early bird discount',10.00,NULL,'percent discount when confirmed 45 days before arrival; not combinable with free night','2026-05-01','2026-10-31',NULL,'10% discount on basis booked for specified summer periods.','pdf_verified',1),(109,'water-garden-summer-2026-3-lunch',18,4,'Lunch',35.00,'USD','per person',NULL,NULL,'Under 12: 50% discount','Lunch | 35 | per person','pdf_verified',1),(110,'water-garden-summer-2026-4-dinner',18,4,'Dinner',45.00,'USD','per person',NULL,NULL,'Under 12: 50% discount','Dinner | 45 | per person','pdf_verified',1),(111,'water-garden-summer-2026-5-all-inclusive-supplement',18,4,'All Inclusive supplement',100.00,'USD','per person on Half Board rate',NULL,NULL,NULL,'All Inclusive supplement | 100 | per person on Half Board rate','pdf_verified',1),(112,'water-garden-winter-2026-27-1-christmas-eve-gala-bb',19,4,'Christmas Eve gala - BB',125.00,'USD','per adult per event',NULL,NULL,'3–11.99 years: 50% discount','Christmas Eve gala - BB | 125 | per adult per event','pdf_verified',1),(113,'water-garden-winter-2026-27-2-new-year-eve-gala-bb',19,4,'New Year Eve gala - BB',125.00,'USD','per adult per event',NULL,NULL,'3–11.99 years: 50% discount','New Year Eve gala - BB | 125 | per adult per event','pdf_verified',1),(114,'water-garden-winter-2026-27-3-christmas-eve-gala-hb-fb',19,4,'Christmas Eve gala - HB/FB',100.00,'USD','per adult per event',NULL,NULL,'3–11.99 years: 50% discount','Christmas Eve gala - HB/FB | 100 | per adult per event','pdf_verified',1),(115,'water-garden-winter-2026-27-4-new-year-eve-gala-hb-fb',19,4,'New Year Eve gala - HB/FB',100.00,'USD','per adult per event',NULL,NULL,'3–11.99 years: 50% discount','New Year Eve gala - HB/FB | 100 | per adult per event','pdf_verified',1),(116,'water-garden-winter-2026-27-5-lunch',19,4,'Lunch',35.00,'USD','per person',NULL,NULL,'Under 12: 50% discount','Lunch | 35 | per person','pdf_verified',1),(117,'water-garden-winter-2026-27-6-dinner',19,4,'Dinner',45.00,'USD','per person',NULL,NULL,'Under 12: 50% discount','Dinner | 45 | per person','pdf_verified',1),(118,'water-garden-winter-2026-27-7-all-inclusive-supplement',19,4,'All Inclusive supplement',100.00,'USD','per person on Half Board rate',NULL,NULL,NULL,'All Inclusive supplement | 100 | per person on Half Board rate','pdf_verified',1),(119,'glenross-2026-27-1-bed-and-breakfast-reduction',20,2,'Bed and Breakfast reduction',10.00,NULL,'percent reduction from Half Board',NULL,NULL,NULL,'Bed and Breakfast reduction | 10 | percent reduction from Half Board','pdf_verified',1),(120,'glenross-2026-27-2-lunch',20,2,'Lunch',35.00,'USD','per adult per day',NULL,NULL,'USD 17.50 per child','Lunch | 35 | per adult per day','pdf_verified',1),(121,'glenross-2026-27-3-dinner',20,4,'Dinner',45.00,'USD','per person',NULL,NULL,'Under 12: 50% discount','Dinner | 45 | per person','pdf_verified',1),(122,'glenross-2026-27-4-all-inclusive-supplement',20,4,'All Inclusive supplement',100.00,'USD','per person on Half Board rate',NULL,NULL,'Under 12: 50% discount','All Inclusive supplement | 100 | per person on Half Board rate','pdf_verified',1),(123,'glenross-2027-28-1-bed-and-breakfast-reduction',21,2,'Bed and Breakfast reduction',10.00,NULL,'percent reduction from Half Board',NULL,NULL,NULL,'Bed and Breakfast reduction | 10 | percent reduction from Half Board','pdf_verified',1),(124,'glenross-2027-28-2-lunch',21,4,'Lunch',45.00,'USD','per person',NULL,NULL,'Under 12: 50% discount','Lunch | 45 | per person','pdf_verified',1),(125,'glenross-2027-28-3-dinner',21,4,'Dinner',60.00,'USD','per person',NULL,NULL,'Under 12: 50% discount','Dinner | 60 | per person','pdf_verified',1),(126,'glenross-2027-28-4-all-inclusive-supplement',21,4,'All Inclusive supplement',135.00,'USD','per person on Half Board rate',NULL,NULL,'Under 12: 50% discount','All Inclusive supplement | 135 | per person on Half Board rate','pdf_verified',1),(127,'grand-hotel-2026-27-1-breakfast',22,1,'Breakfast',26.00,'USD','per person',NULL,NULL,NULL,'Breakfast | 26 | per person','pdf_verified',1),(128,'grand-hotel-2026-27-2-lunch',22,1,'Lunch',35.00,'USD','per person',NULL,NULL,NULL,'Lunch | 35 | per person','pdf_verified',1),(129,'grand-hotel-2026-27-3-dinner',22,1,'Dinner',35.00,'USD','per person',NULL,NULL,NULL,'Dinner | 35 | per person','pdf_verified',1),(130,'grand-hotel-2026-27-4-christmas-eve-dinner',22,1,'Christmas Eve dinner',150.00,'USD','per person per event on HB/FB',NULL,NULL,NULL,'Christmas Eve dinner | 150 | per person per event on HB/FB','pdf_verified',1),(131,'grand-hotel-2026-27-5-new-year-eve-dinner',22,1,'New Year Eve dinner',150.00,'USD','per person per event on HB/FB',NULL,NULL,NULL,'New Year Eve dinner | 150 | per person per event on HB/FB','pdf_verified',1),(132,'grand-hotel-2026-27-6-junior-suite-supplement',22,2,'Junior Suite supplement',125.00,'USD','per room per day',NULL,NULL,NULL,'Junior Suite supplement | 125 | per room per day','pdf_verified',1),(133,'grand-hotel-2026-27-7-queen-elizabeth-suite-supplement',22,2,'Queen Elizabeth Suite supplement',175.00,'USD','per room per day',NULL,NULL,NULL,'Queen Elizabeth Suite supplement | 175 | per room per day','pdf_verified',1),(134,'grand-hotel-2026-27-8-presidential-suite-supplement',22,2,'Presidential Suite supplement',250.00,'USD','per room per day',NULL,NULL,NULL,'Presidential Suite supplement | 250 | per room per day','pdf_verified',1),(135,'nilaveli-winter-2026-27-1-deluxe-room-supplement',23,2,'Deluxe Room supplement',25.00,'USD','per room per day',NULL,NULL,NULL,'Deluxe Room supplement | 25 | per room per day','pdf_verified',1),(136,'nilaveli-winter-2026-27-2-ocean-premier-room-supplement',23,2,'Ocean Premier Room supplement',50.00,'USD','per room per day',NULL,NULL,NULL,'Ocean Premier Room supplement | 50 | per room per day','pdf_verified',1),(137,'nilaveli-winter-2026-27-3-suite-supplement',23,2,'Suite supplement',70.00,'USD','per room per day',NULL,NULL,NULL,'Suite supplement | 70 | per room per day','pdf_verified',1),(138,'nilaveli-winter-2026-27-4-breakfast',23,2,'Breakfast',20.00,'USD','per person per day',NULL,NULL,NULL,'Breakfast | 20 | per person per day','pdf_verified',1),(139,'nilaveli-winter-2026-27-5-lunch',23,2,'Lunch',25.00,'USD','per person per day',NULL,NULL,NULL,'Lunch | 25 | per person per day','pdf_verified',1),(140,'nilaveli-winter-2026-27-6-dinner',23,2,'Dinner',30.00,'USD','per person per day',NULL,NULL,NULL,'Dinner | 30 | per person per day','pdf_verified',1),(141,'blue-water-summer-2026-1-bed-and-breakfast-reduction',24,4,'Bed and Breakfast reduction',5.00,'USD','per adult per night from Half Board',NULL,NULL,'USD 2.50 per child','Bed and Breakfast reduction | 5 | per adult per night from Half Board','pdf_verified',1),(142,'blue-water-summer-2026-2-full-board-supplement',24,4,'Full Board supplement',25.00,'USD','per adult per night on Half Board',NULL,NULL,'USD 12.50 per child','Full Board supplement | 25 | per adult per night on Half Board','pdf_verified',1),(143,'blue-water-summer-2026-3-all-inclusive-supplement',24,4,'All Inclusive supplement',45.00,'USD','per adult per night on Half Board',NULL,NULL,'USD 22.50 per child','All Inclusive supplement | 45 | per adult per night on Half Board','pdf_verified',1),(144,'blue-water-summer-2026-4-club-suite-supplement',24,4,'Club Suite supplement',40.00,'USD','per room per night',NULL,NULL,NULL,'Club Suite supplement | 40 | per room per night','pdf_verified',1),(145,'blue-water-summer-2026-5-executive-suite-supplement',24,4,'Executive Suite supplement',125.00,'USD','per room per night',NULL,NULL,NULL,'Executive Suite supplement | 125 | per room per night','pdf_verified',1),(146,'blue-water-summer-2026-6-presidential-suite-supplement',24,4,'Presidential Suite supplement',225.00,'USD','per room per night',NULL,NULL,NULL,'Presidential Suite supplement | 225 | per room per night','pdf_verified',1),(147,'blue-water-winter-2026-27-1-christmas-new-year-supplement-bb',25,4,'Christmas / New Year supplement - BB',120.00,'USD','per adult per night',NULL,NULL,'USD 60','Christmas / New Year supplement - BB | 120 | per adult per night','pdf_verified',1),(148,'blue-water-winter-2026-27-2-christmas-new-year-supplement-hb-fb-ai',25,4,'Christmas / New Year supplement - HB/FB/AI',100.00,'USD','per adult per night',NULL,NULL,'USD 50','Christmas / New Year supplement - HB/FB/AI | 100 | per adult per night','pdf_verified',1),(149,'blue-water-winter-2026-27-3-club-suite-supplement',25,4,'Club Suite supplement',50.00,'USD','per room per night',NULL,NULL,NULL,'Club Suite supplement | 50 | per room per night','pdf_verified',1),(150,'blue-water-winter-2026-27-4-executive-suite-supplement',25,4,'Executive Suite supplement',125.00,'USD','per room per night',NULL,NULL,NULL,'Executive Suite supplement | 125 | per room per night','pdf_verified',1),(151,'blue-water-winter-2026-27-5-presidential-suite-supplement',25,4,'Presidential Suite supplement',225.00,'USD','per room per night',NULL,NULL,NULL,'Presidential Suite supplement | 225 | per room per night','pdf_verified',1),(152,'amaya-lake-summer-2026-1-bed-and-breakfast-reduction',26,1,'Bed and Breakfast reduction',5.00,'USD','per person',NULL,NULL,NULL,'Bed and Breakfast reduction | 5 | per person','pdf_verified',1),(153,'amaya-lake-summer-2026-2-lunch',26,1,'Lunch',15.00,'USD','per person',NULL,NULL,'50% discount','Lunch | 15 | per person','pdf_verified',1),(154,'amaya-lake-summer-2026-3-family-villa-supplement',26,1,'Family Villa supplement',40.00,'USD','per room per night',NULL,NULL,NULL,'Family Villa supplement | 40 | per room per night','pdf_verified',1),(155,'amaya-lake-summer-2026-4-deluxe-villa-supplement',26,1,'Deluxe Villa supplement',40.00,'USD','per room per night',NULL,NULL,NULL,'Deluxe Villa supplement | 40 | per room per night','pdf_verified',1),(156,'amaya-lake-summer-2026-5-signature-suite-supplement',26,1,'Signature Suite supplement',80.00,'USD','per room per night',NULL,NULL,NULL,'Signature Suite supplement | 80 | per room per night','pdf_verified',1),(157,'amaya-lake-summer-2026-6-signature-family-suite-supplement',26,1,'Signature Family Suite supplement',100.00,'USD','per room per night',NULL,NULL,NULL,'Signature Family Suite supplement | 100 | per room per night','pdf_verified',1),(158,'amaya-lake-summer-2026-7-deluxe-suite-with-plunge-pool-supplement',26,1,'Deluxe Suite with Plunge Pool supplement',250.00,'USD','per room per night',NULL,NULL,NULL,'Deluxe Suite with Plunge Pool supplement | 250 | per room per night','pdf_verified',1),(159,'amaya-lake-summer-2026-8-extra-bed',26,1,'Extra bed',15.00,'USD','per night',NULL,NULL,NULL,'Extra bed | 15 | per night','pdf_verified',1),(160,'amaya-lake-winter-2026-27-1-family-villa-supplement',27,2,'Family Villa supplement',40.00,'USD','per room per night',NULL,NULL,NULL,'Family Villa supplement | 40 | per room per night','pdf_verified',1),(161,'amaya-lake-winter-2026-27-2-deluxe-villa-supplement',27,2,'Deluxe Villa supplement',40.00,'USD','per room per night',NULL,NULL,NULL,'Deluxe Villa supplement | 40 | per room per night','pdf_verified',1),(162,'amaya-lake-winter-2026-27-3-signature-suite-supplement',27,2,'Signature Suite supplement',80.00,'USD','per room per night',NULL,NULL,NULL,'Signature Suite supplement | 80 | per room per night','pdf_verified',1),(163,'amaya-lake-winter-2026-27-4-signature-family-suite-supplement',27,2,'Signature Family Suite supplement',100.00,'USD','per room per night',NULL,NULL,NULL,'Signature Family Suite supplement | 100 | per room per night','pdf_verified',1),(164,'amaya-lake-winter-2026-27-5-deluxe-suite-with-plunge-pool-supplement',27,2,'Deluxe Suite with Plunge Pool supplement',250.00,'USD','per room per night',NULL,NULL,NULL,'Deluxe Suite with Plunge Pool supplement | 250 | per room per night','pdf_verified',1),(165,'amaya-lake-winter-2026-27-6-christmas-supplement',27,2,'Christmas supplement',70.00,'USD','per person',NULL,NULL,'50% discount','Christmas supplement | 70 | per person','pdf_verified',1),(166,'amaya-lake-winter-2026-27-7-new-year-supplement',27,2,'New Year supplement',95.00,'USD','per person',NULL,NULL,'50% discount','New Year supplement | 95 | per person','pdf_verified',1),(167,'amaya-lake-winter-2026-27-8-extra-bed',27,2,'Extra bed',15.00,'USD','per night',NULL,NULL,NULL,'Extra bed | 15 | per night','pdf_verified',1),(168,'amaya-hills-summer-2026-1-premium-deluxe-supplement',28,2,'Premium Deluxe supplement',40.00,'USD','per room per night',NULL,NULL,NULL,'Premium Deluxe supplement | 40 | per room per night','pdf_verified',1),(169,'amaya-hills-summer-2026-2-junior-mountain-view-suite-supplement',28,2,'Junior Mountain View Suite supplement',100.00,'USD','per room per night',NULL,NULL,NULL,'Junior Mountain View Suite supplement | 100 | per room per night','pdf_verified',1),(170,'amaya-hills-summer-2026-3-family-mountain-view-suite-supplement',28,2,'Family Mountain View Suite supplement',250.00,'USD','per room per night',NULL,NULL,NULL,'Family Mountain View Suite supplement | 250 | per room per night','pdf_verified',1),(171,'amaya-hills-summer-2026-4-extra-bed',28,2,'Extra bed',15.00,'USD','per night',NULL,NULL,NULL,'Extra bed | 15 | per night','pdf_verified',1),(172,'amaya-hills-winter-2026-27-1-premium-deluxe-supplement',29,2,'Premium Deluxe supplement',40.00,'USD','per room per night',NULL,NULL,NULL,'Premium Deluxe supplement | 40 | per room per night','pdf_verified',1),(173,'amaya-hills-winter-2026-27-2-junior-mountain-view-suite-supplement',29,2,'Junior Mountain View Suite supplement',100.00,'USD','per room per night',NULL,NULL,NULL,'Junior Mountain View Suite supplement | 100 | per room per night','pdf_verified',1),(174,'amaya-hills-winter-2026-27-3-family-mountain-view-suite-supplement',29,2,'Family Mountain View Suite supplement',250.00,'USD','per room per night',NULL,NULL,NULL,'Family Mountain View Suite supplement | 250 | per room per night','pdf_verified',1),(175,'amaya-hills-winter-2026-27-4-christmas-supplement',29,2,'Christmas supplement',70.00,'USD','per person',NULL,NULL,'50% discount','Christmas supplement | 70 | per person','pdf_verified',1),(176,'amaya-hills-winter-2026-27-5-new-year-supplement',29,2,'New Year supplement',95.00,'USD','per person',NULL,NULL,'50% discount','New Year supplement | 95 | per person','pdf_verified',1),(177,'amaya-hills-winter-2026-27-6-extra-bed',29,2,'Extra bed',15.00,'USD','per night',NULL,NULL,NULL,'Extra bed | 15 | per night','pdf_verified',1),(178,'amaya-beach-summer-2026-1-bed-and-breakfast-reduction',30,1,'Bed and Breakfast reduction',5.00,'USD','per person',NULL,NULL,NULL,'Bed and Breakfast reduction | 5 | per person','pdf_verified',1),(179,'amaya-beach-summer-2026-2-lunch',30,1,'Lunch',15.00,'USD','per person',NULL,NULL,'50% discount','Lunch | 15 | per person','pdf_verified',1),(180,'amaya-beach-summer-2026-3-deluxe-room-supplement',30,2,'Deluxe Room supplement',30.00,'USD','per room per night',NULL,NULL,NULL,'Deluxe Room supplement | 30 | per room per night','pdf_verified',1),(181,'amaya-beach-summer-2026-4-premium-deluxe-supplement',30,2,'Premium Deluxe supplement',40.00,'USD','per room per night',NULL,NULL,NULL,'Premium Deluxe supplement | 40 | per room per night','pdf_verified',1),(182,'amaya-beach-summer-2026-5-premium-deluxe-suite-supplement',30,2,'Premium Deluxe Suite supplement',50.00,'USD','per room per night',NULL,NULL,NULL,'Premium Deluxe Suite supplement | 50 | per room per night','pdf_verified',1),(183,'amaya-beach-summer-2026-6-premium-family-residence-suite-supplement',30,2,'Premium Family Residence Suite supplement',105.00,'USD','per room per night',NULL,NULL,NULL,'Premium Family Residence Suite supplement | 105 | per room per night','pdf_verified',1),(184,'amaya-beach-summer-2026-7-executive-suite-supplement',30,2,'Executive Suite supplement',160.00,'USD','per room per night',NULL,NULL,NULL,'Executive Suite supplement | 160 | per room per night','pdf_verified',1),(185,'amaya-beach-summer-2026-8-extra-bed',30,2,'Extra bed',15.00,'USD','per night',NULL,NULL,NULL,'Extra bed | 15 | per night','pdf_verified',1),(186,'amaya-beach-winter-2026-27-1-deluxe-room-supplement',31,2,'Deluxe Room supplement',20.00,'USD','per room per night',NULL,NULL,NULL,'Deluxe Room supplement | 20 | per room per night','pdf_verified',1),(187,'amaya-beach-winter-2026-27-2-premium-deluxe-supplement',31,2,'Premium Deluxe supplement',30.00,'USD','per room per night',NULL,NULL,NULL,'Premium Deluxe supplement | 30 | per room per night','pdf_verified',1),(188,'amaya-beach-winter-2026-27-3-premium-deluxe-suite-supplement',31,2,'Premium Deluxe Suite supplement',40.00,'USD','per room per night',NULL,NULL,NULL,'Premium Deluxe Suite supplement | 40 | per room per night','pdf_verified',1),(189,'amaya-beach-winter-2026-27-4-premium-family-residence-suite-supplement',31,2,'Premium Family Residence Suite supplement',95.00,'USD','per room per night',NULL,NULL,NULL,'Premium Family Residence Suite supplement | 95 | per room per night','pdf_verified',1),(190,'amaya-beach-winter-2026-27-5-executive-suite-supplement',31,2,'Executive Suite supplement',150.00,'USD','per room per night',NULL,NULL,NULL,'Executive Suite supplement | 150 | per room per night','pdf_verified',1),(191,'amaya-beach-winter-2026-27-6-christmas-supplement',31,2,'Christmas supplement',70.00,'USD','per person',NULL,NULL,'50% discount','Christmas supplement | 70 | per person','pdf_verified',1),(192,'amaya-beach-winter-2026-27-7-new-year-supplement',31,2,'New Year supplement',70.00,'USD','per person',NULL,NULL,'50% discount','New Year supplement | 70 | per person','pdf_verified',1),(193,'amaya-beach-winter-2026-27-8-extra-bed',31,2,'Extra bed',15.00,'USD','per night',NULL,NULL,NULL,'Extra bed | 15 | per night','pdf_verified',1),(194,'fairview-2026-27-1-dinner',32,1,'Dinner',15.00,'USD','per person',NULL,NULL,NULL,'Dinner | 15 | per person','pdf_verified',1),(195,'fairview-2026-27-2-additional-breakfast',32,1,'Additional breakfast',10.00,'USD','per person',NULL,NULL,NULL,'Additional breakfast | 10 | per person','pdf_verified',1),(196,'fairview-2026-27-3-extra-bed',32,1,'Extra bed',10.00,'USD','per day',NULL,NULL,NULL,'Extra bed | 10 | per day','pdf_verified',1),(197,'fairview-2026-27-4-child-breakfast',32,1,'Child breakfast',5.00,'USD','per day',NULL,NULL,NULL,'Child breakfast | 5 | per day','pdf_verified',1),(198,'royal-palms-winter-2026-27-1-breakfast',33,1,'Breakfast',20.00,'USD','per person per day',NULL,NULL,NULL,'Breakfast | 20 | per person per day','pdf_verified',1),(199,'royal-palms-winter-2026-27-2-lunch',33,1,'Lunch',24.00,'USD','per person per day',NULL,NULL,NULL,'Lunch | 24 | per person per day','pdf_verified',1),(200,'royal-palms-winter-2026-27-3-dinner',33,1,'Dinner',26.00,'USD','per person per day',NULL,NULL,NULL,'Dinner | 26 | per person per day','pdf_verified',1),(201,'royal-palms-winter-2026-27-4-all-inclusive',33,1,'All Inclusive',75.00,'USD','per person on BB',NULL,NULL,NULL,'All Inclusive | 75 | per person on BB','pdf_verified',1),(202,'royal-palms-winter-2026-27-5-junior-suite-supplement',33,1,'Junior Suite supplement',175.00,'USD','per room per day',NULL,NULL,NULL,'Junior Suite supplement | 175 | per room per day','pdf_verified',1),(203,'royal-palms-winter-2026-27-6-studio-penthouse-supplement',33,1,'Studio / Penthouse supplement',150.00,'USD','per room per day',NULL,NULL,NULL,'Studio / Penthouse supplement | 150 | per room per day','pdf_verified',1),(204,'royal-palms-winter-2026-27-7-royal-rajasthan-suite-supplement',33,1,'Royal / Rajasthan Suite supplement',300.00,'USD','per room per day',NULL,NULL,NULL,'Royal / Rajasthan Suite supplement | 300 | per room per day','pdf_verified',1),(205,'tangerine-winter-2026-27-1-breakfast',34,1,'Breakfast',18.00,'USD','per person per day',NULL,NULL,NULL,'Breakfast | 18 | per person per day','pdf_verified',1),(206,'tangerine-winter-2026-27-2-lunch',34,1,'Lunch',22.00,'USD','per person per day',NULL,NULL,NULL,'Lunch | 22 | per person per day','pdf_verified',1),(207,'tangerine-winter-2026-27-3-dinner',34,1,'Dinner',24.00,'USD','per person per day',NULL,NULL,NULL,'Dinner | 24 | per person per day','pdf_verified',1),(208,'tangerine-winter-2026-27-4-all-inclusive',34,1,'All Inclusive',60.00,'USD','per person on BB',NULL,NULL,NULL,'All Inclusive | 60 | per person on BB','pdf_verified',1),(209,'tangerine-winter-2026-27-5-deluxe-room-supplement',34,1,'Deluxe Room supplement',10.00,'USD','per room per day',NULL,NULL,NULL,'Deluxe Room supplement | 10 | per room per day','pdf_verified',1),(210,'tangerine-winter-2026-27-6-junior-suite-supplement',34,1,'Junior Suite supplement',60.00,'USD','per room per day',NULL,NULL,NULL,'Junior Suite supplement | 60 | per room per day','pdf_verified',1),(211,'tangerine-winter-2026-27-7-executive-suite-supplement',34,1,'Executive Suite supplement',100.00,'USD','per room per day',NULL,NULL,NULL,'Executive Suite supplement | 100 | per room per day','pdf_verified',1),(212,'tangerine-winter-2026-27-8-luxury-suite-supplement',34,1,'Luxury Suite supplement',150.00,'USD','per room per day',NULL,NULL,NULL,'Luxury Suite supplement | 150 | per room per day','pdf_verified',1);
/*!40000 ALTER TABLE `hotel_offer_supplements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotel_offers`
--

DROP TABLE IF EXISTS `hotel_offers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hotel_offers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `offer_key` varchar(190) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `source_document_id` bigint(20) unsigned NOT NULL,
  `offer_name` varchar(255) NOT NULL,
  `offer_code` varchar(120) DEFAULT NULL,
  `market` varchar(160) DEFAULT NULL,
  `validity_start` date NOT NULL,
  `validity_end` date NOT NULL,
  `currency` char(3) NOT NULL,
  `meal_basis` varchar(100) DEFAULT NULL,
  `tax_status` varchar(255) DEFAULT NULL,
  `commission_status` varchar(120) DEFAULT NULL,
  `payment_conditions` text DEFAULT NULL,
  `cancellation_policy` text DEFAULT NULL,
  `child_policy` text DEFAULT NULL,
  `restrictions_text` text DEFAULT NULL,
  `original_rate_wording` longtext DEFAULT NULL,
  `verification_status` enum('pdf_verified','pending_review','conflict') NOT NULL DEFAULT 'pdf_verified',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_hotel_offers_key` (`offer_key`),
  KEY `idx_hotel_offers_hotel_dates` (`hotel_id`,`validity_start`,`validity_end`),
  KEY `fk_hotel_offers_document` (`source_document_id`),
  CONSTRAINT `fk_hotel_offers_document` FOREIGN KEY (`source_document_id`) REFERENCES `source_documents` (`id`),
  CONSTRAINT `fk_hotel_offers_hotel` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=86 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotel_offers`
--

LOCK TABLES `hotel_offers` WRITE;
/*!40000 ALTER TABLE `hotel_offers` DISABLE KEYS */;
INSERT INTO `hotel_offers` VALUES (18,'water-garden-summer-2026',12,14,'Agent Rate Agreement Summer 2026',NULL,'Foreign DMC / all market; domestic market excluded','2026-05-01','2026-10-31','USD','Half Board','Inclusive of applicable taxes and service charge; future government changes reserved','Non-commissionable','Full payment by the stipulated date. Festive bookings require 100% prepayment 60 days before arrival.','FIT: 50% within 45 days and 100% within 30 days. Group policy for seven villas and above: 40% at 60 days, 40% at 30 days, balance before arrival.','0–2.99 years complimentary sharing; 3–11.99 years: USD 40 BB, USD 45 HB, USD 62.50 FB including extra bed.','Contract is binding only after signed acceptance. Printed rate-table years conflict with the stated Summer 2026 validity; conflicting rows are preserved inactive for review.','Agent Rate Agreement Summer 2026 | 2026-05-01 to 2026-10-31 | Half Board | Foreign DMC / all market; domestic market excluded','pending_review',0,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(19,'water-garden-winter-2026-27',12,15,'Agent Rate Agreement Winter 2026/27',NULL,'Foreign DMC / all market; domestic market excluded','2026-11-01','2027-04-30','USD','Half Board','Inclusive of applicable taxes and service charge; future government changes reserved','Non-commissionable','Full payment by stipulated date; festive bookings require 100% prepayment 60 days before arrival.','FIT cancellation varies by season: 50% at 30 or 45 days, 100% at 21, 30 or 45 days. Group policy applies from seven villas.','0–2.99 years complimentary sharing; 3–11.99 years: USD 40 BB, USD 45 HB, USD 62.50 FB including extra bed.','Rates may not be applied to the domestic market; contract binding only after signed acceptance.','Agent Rate Agreement Winter 2026/27 | 2026-11-01 to 2027-04-30 | Half Board | Foreign DMC / all market; domestic market excluded','pdf_verified',0,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(20,'glenross-2026-27',13,16,'Agent Rate Agreement 2026/27',NULL,'Foreign DMC / all market; domestic market excluded','2026-05-01','2027-04-30','USD','Half Board','Inclusive of applicable taxes and service charge; future government changes reserved','Non-commissionable','Festive period requires 100% prepayment 60 days before arrival.','FIT: 50% within 45 days and 100% within 30 days; festive period 100% within 45 days. Group policy applies from five rooms.','0–2.99 complimentary; 3–11.99: USD 40 BB, USD 45 HB, USD 62.50 FB including extra bed.','Domestic market excluded. Early bird and free-night offers are not combinable.','Agent Rate Agreement 2026/27 | 2026-05-01 to 2027-04-30 | Half Board | Foreign DMC / all market; domestic market excluded','pdf_verified',0,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(21,'glenross-2027-28',13,17,'Agent Rate Agreement 2027/28',NULL,'Foreign DMC / all market; domestic market excluded','2027-05-01','2028-04-30','USD','Half Board','Inclusive of applicable taxes and service charge; future government changes reserved','Non-commissionable','Festive period requires 100% prepayment 60 days before arrival.','FIT: 50% within 45 days and 100% within 30 days; festive period 100% within 45 days. Group policy applies from five rooms.','0–2.99 complimentary; 3–11.99: USD 50 BB, USD 60 HB, USD 75 FB including extra bed.','Domestic market excluded. Early bird and free-night offers are not combinable.','Agent Rate Agreement 2027/28 | 2027-05-01 to 2028-04-30 | Half Board | Foreign DMC / all market; domestic market excluded','pdf_verified',0,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(22,'grand-hotel-2026-27',14,18,'Winter 2026/27 & Summer 2027 GIT and FIT Rates',NULL,'GIT and FIT','2026-11-01','2027-10-31','USD','Bed & Breakfast','Subject to immediate change if government taxes increase','Net and non-commissionable','Advance payment may be requested during peak periods.','Hotel must be notified 7 days before arrival or 50% of booking charged.','0–5 free sharing without extra bed; 6–12: USD 25 BB or USD 40 FB with extra bed; extra bed USD 15 per day.','Presidential Suite sold as two bedrooms; limited quadruple inventory requires availability confirmation.','Winter 2026/27 & Summer 2027 GIT and FIT Rates | 2026-11-01 to 2027-10-31 | Bed & Breakfast | GIT and FIT','pdf_verified',0,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(23,'nilaveli-winter-2026-27',15,19,'Winter 2026/27 GIT / FIT Rates',NULL,'GIT / FIT','2026-11-01','2027-04-30','USD','Multiple meal plans','Subject to government tax changes and hotel operational energy cost','Not stated','All payments prior to arrival in cash; cheque deposit three working days before arrival.','7 working days notice or one night charged during validity; early departure may incur one night plus 50% of total booking when full.','Up to 5 free sharing without extra bed; 6–12 with extra bed: USD 22 BB, USD 35 HB, USD 45 FB. Extra bed USD 10 per day.','10% discount applies only to Standard room rates, not meals, gala dinners, child or guide rates.','Winter 2026/27 GIT / FIT Rates | 2026-11-01 to 2027-04-30 | Multiple meal plans | GIT / FIT','pdf_verified',0,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(24,'blue-water-summer-2026',16,20,'All Market DMC Contract Summer 2026',NULL,'All market; excludes domestic Sri Lankan market','2026-05-01','2026-10-31','USD','Half Board','Inclusive of service charge and government taxes','Non-commissionable','Full payment within 7 days before travel; group advance payment rules apply.','Within 14 days: 100% cancellation. Group allotments released 14 days before travel; amendments within 7 days charged 100%.','0–4.99 complimentary sharing; child with bed USD 30 on Half Board.','Rates may not be published online or applied to domestic market; voucher must include rate and market code.','All Market DMC Contract Summer 2026 | 2026-05-01 to 2026-10-31 | Half Board | All market; excludes domestic Sri Lankan market','pdf_verified',0,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(25,'blue-water-winter-2026-27',16,26,'All Market DMC Contract Winter 2026–2027',NULL,'All market; excludes domestic Sri Lankan market','2026-11-01','2027-04-30','USD','Half Board','Inclusive of taxes','Non-commissionable','Full payment within 30 days before travel; group advance payment rules apply.','45–30 days: 50%; within 30 days: 100%. Festive bookings finalized 45 days before arrival.','0–4.99 complimentary sharing; child with bed USD 30 on Half Board.','Rates may not be published online or applied to domestic market; voucher must include rate and market code.','All Market DMC Contract Winter 2026–2027 | 2026-11-01 to 2027-04-30 | Half Board | All market; excludes domestic Sri Lankan market','pdf_verified',0,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(26,'amaya-lake-summer-2026',17,21,'Amaya Resorts Summer 2026 - Amaya Lake',NULL,'All market','2026-05-01','2026-10-31','USD','Half Board','Inclusive of government taxes and services','Net and non-commissionable','Not stated in document.','FIT: no fee at 21+ days; 50% at 15–20 days; 100% at 14 days or less. GIT: 50% at 21–30 days; 100% at 20 days or less.','Below 2.99 free; 3–11.99 sharing parents room USD 30 per child, maximum two children, extra bed on request.','Rates cannot be published on web/online channels; all-market use only.','Amaya Resorts Summer 2026 - Amaya Lake | 2026-05-01 to 2026-10-31 | Half Board | All market','pdf_verified',0,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(27,'amaya-lake-winter-2026-27',17,22,'Amaya Resorts Winter 2026/27 - Amaya Lake',NULL,'All market','2026-11-01','2027-04-30','USD','Half Board','Inclusive of government taxes and services','Net and non-commissionable','Not stated in document.','FIT: no fee at 21+ days; 50% at 15–20 days; 100% at 14 days or less. GIT: 50% at 21–30 days; 100% at 20 days or less.','Below 2.99 free; 3–11.99 sharing parents room USD 30 per child, maximum two children, extra bed on request.','Document subject says Winter 2025/26, while issue date, validity and all rate tables state 2026/27; retained pending review.','Amaya Resorts Winter 2026/27 - Amaya Lake | 2026-11-01 to 2027-04-30 | Half Board | All market','pending_review',0,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(28,'amaya-hills-summer-2026',18,21,'Amaya Resorts Summer 2026 - Amaya Hills',NULL,'All market','2026-05-01','2026-10-31','USD','Half Board','Inclusive of government taxes and services','Net and non-commissionable','Not stated in document.','FIT: no fee at 21+ days; 50% at 15–20 days; 100% at 14 days or less. GIT: 50% at 21–30 days; 100% at 20 days or less.','Below 2.99 free; 3–11.99 sharing parents room USD 30 per child, maximum two children, extra bed on request.','Rates cannot be published on web/online channels; all-market use only.','Amaya Resorts Summer 2026 - Amaya Hills | 2026-05-01 to 2026-10-31 | Half Board | All market','pdf_verified',0,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(29,'amaya-hills-winter-2026-27',18,22,'Amaya Resorts Winter 2026/27 - Amaya Hills',NULL,'All market','2026-11-01','2027-04-30','USD','Half Board','Inclusive of government taxes and services','Net and non-commissionable','Not stated in document.','FIT: no fee at 21+ days; 50% at 15–20 days; 100% at 14 days or less. GIT: 50% at 21–30 days; 100% at 20 days or less.','Below 2.99 free; 3–11.99 sharing parents room USD 30 per child, maximum two children, extra bed on request.','Document subject says Winter 2025/26, while issue date, validity and all rate tables state 2026/27; retained pending review.','Amaya Resorts Winter 2026/27 - Amaya Hills | 2026-11-01 to 2027-04-30 | Half Board | All market','pending_review',0,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(30,'amaya-beach-summer-2026',19,21,'Amaya Resorts Summer 2026 - Amaya Beach',NULL,'All market','2026-05-01','2026-10-31','USD','Half Board','Inclusive of government taxes and services','Net and non-commissionable','Not stated in document.','FIT: no fee at 21+ days; 50% at 15–20 days; 100% at 14 days or less. GIT: 50% at 21–30 days; 100% at 20 days or less.','Below 2.99 free; 3–11.99 sharing parents room USD 30 per child, maximum two children, extra bed on request.','Rates cannot be published on web/online channels; all-market use only.','Amaya Resorts Summer 2026 - Amaya Beach | 2026-05-01 to 2026-10-31 | Half Board | All market','pdf_verified',0,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(31,'amaya-beach-winter-2026-27',19,22,'Amaya Resorts Winter 2026/27 - Amaya Beach',NULL,'All market','2026-11-01','2027-04-30','USD','Half Board','Inclusive of government taxes and services','Net and non-commissionable','Not stated in document.','FIT: no fee at 21+ days; 50% at 15–20 days; 100% at 14 days or less. GIT: 50% at 21–30 days; 100% at 20 days or less.','Below 2.99 free; 3–11.99 sharing parents room USD 30 per child, maximum two children, extra bed on request.','Document subject says Winter 2025/26, while issue date, validity and all rate tables state 2026/27; retained pending review.','Amaya Resorts Winter 2026/27 - Amaya Beach | 2026-11-01 to 2027-04-30 | Half Board | All market','pending_review',0,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(32,'fairview-2026-27',20,23,'Winter 2026/27 & Summer 2027 Rates for GIT & FIT',NULL,'GIT and FIT','2026-11-01','2027-10-31','USD','Bed & Breakfast','Inclusive of government taxes and service charges','Non-commissionable','All payments prior to arrival.','Not stated in document.','0–5.99 free sharing; 6–11.99 on BB USD 5 per day.','Rates per room per day; government tax changes may be added.','Winter 2026/27 & Summer 2027 Rates for GIT & FIT | 2026-11-01 to 2027-10-31 | Bed & Breakfast | GIT and FIT','pdf_verified',0,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(33,'royal-palms-winter-2026-27',21,24,'Winter 2026/27 Rates for All Markets',NULL,'All markets excluding Russia','2026-11-01','2027-04-30','USD','Bed & Breakfast','Subject to government tax changes','Net and non-commissionable','Payment before arrival to hotel or head office.','14 working days notice or one night charged; when hotel full, 21 working days notice or 100% cancellation.','0–5 free sharing without extra bed; 6–12 with extra bed: USD 20 BB, USD 32 HB, USD 45 FB, USD 54 AI.','Not for websites or online travel agents; per room per day basis.','Winter 2026/27 Rates for All Markets | 2026-11-01 to 2027-04-30 | Bed & Breakfast | All markets excluding Russia','pdf_verified',0,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(34,'tangerine-winter-2026-27',22,25,'Winter 2026/27 Rates for All Markets',NULL,'All markets excluding Russian market','2026-11-01','2027-04-30','USD','Bed & Breakfast','Subject to government tax changes','Net and non-commissionable','Payment before arrival to hotel or head office.','14 working days notice or one night charged; when hotel full, 21 working days notice or 100% cancellation.','0–5 free sharing without extra bed; 6–12 with extra bed: USD 20 BB, USD 26 HB, USD 36 FB, USD 40 AI.','Not for websites or online travel agents; per room per day basis.','Winter 2026/27 Rates for All Markets | 2026-11-01 to 2027-04-30 | Bed & Breakfast | All markets excluding Russian market','pdf_verified',0,'2026-07-16 12:01:28','2026-07-16 12:23:36');
/*!40000 ALTER TABLE `hotel_offers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotel_rooms`
--

DROP TABLE IF EXISTS `hotel_rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hotel_rooms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `hotel_id` int(11) NOT NULL,
  `room_name` varchar(255) NOT NULL,
  `room_type` varchar(100) DEFAULT NULL,
  `tier` enum('premium','gold','silver','custom') DEFAULT 'gold',
  `short_description` text DEFAULT NULL,
  `full_description` text DEFAULT NULL,
  `capacity_adults` int(11) DEFAULT 2,
  `capacity_children` int(11) DEFAULT 0,
  `max_occupancy` int(11) DEFAULT NULL,
  `bed_count` int(11) NOT NULL DEFAULT 1,
  `bed_types` varchar(255) DEFAULT NULL,
  `rooms_available` int(11) DEFAULT NULL,
  `price_per_night` decimal(10,2) DEFAULT NULL,
  `currency` varchar(10) DEFAULT 'USD',
  `main_image` varchar(255) DEFAULT NULL,
  `gallery_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery_images`)),
  `amenities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`amenities`)),
  `facilities_json` longtext DEFAULT NULL,
  `details_json` longtext DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `source_status` enum('pdf_verified','internet_verified','generated_pending') NOT NULL DEFAULT 'generated_pending',
  `seed_key` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_hotel_rooms_seed_key` (`seed_key`),
  KEY `hotel_id` (`hotel_id`),
  CONSTRAINT `hotel_rooms_ibfk_1` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotel_rooms`
--

LOCK TABLES `hotel_rooms` WRITE;
/*!40000 ALTER TABLE `hotel_rooms` DISABLE KEYS */;
INSERT INTO `hotel_rooms` VALUES (1,1,'Standard A/C',NULL,'gold',NULL,NULL,2,0,NULL,1,NULL,NULL,95.00,'USD',NULL,NULL,NULL,NULL,NULL,1,0,'generated_pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(2,1,'Deluxe Room',NULL,'gold',NULL,NULL,2,0,NULL,1,NULL,NULL,120.00,'USD',NULL,NULL,NULL,NULL,NULL,1,0,'generated_pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(3,1,'Ocean Premier',NULL,'gold',NULL,NULL,2,0,NULL,1,NULL,NULL,145.00,'USD',NULL,NULL,NULL,NULL,NULL,1,0,'generated_pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(4,2,'Deluxe',NULL,'gold',NULL,NULL,2,0,NULL,1,NULL,NULL,120.00,'USD',NULL,NULL,NULL,NULL,NULL,1,0,'generated_pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(5,2,'Club Suite',NULL,'gold',NULL,NULL,2,0,NULL,1,NULL,NULL,160.00,'USD',NULL,NULL,NULL,NULL,NULL,1,0,'generated_pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(6,2,'Presidential Suite',NULL,'gold',NULL,NULL,2,0,NULL,1,NULL,NULL,345.00,'USD',NULL,NULL,NULL,NULL,NULL,1,0,'generated_pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(7,3,'Deluxe Villa',NULL,'gold',NULL,NULL,2,0,NULL,1,NULL,NULL,560.00,'USD',NULL,NULL,NULL,NULL,NULL,1,0,'generated_pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(8,3,'Superior Deluxe Villa with Plunge Pool',NULL,'gold',NULL,NULL,2,0,NULL,1,NULL,NULL,675.00,'USD',NULL,NULL,NULL,NULL,NULL,1,0,'generated_pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(9,3,'Duplex Villa',NULL,'gold',NULL,NULL,2,0,NULL,1,NULL,NULL,1050.00,'USD',NULL,NULL,NULL,NULL,NULL,1,0,'generated_pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(10,4,'Admiral Suite',NULL,'gold',NULL,NULL,2,0,NULL,1,NULL,NULL,415.00,'USD',NULL,NULL,NULL,NULL,NULL,1,0,'generated_pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(11,4,'Pool Villa',NULL,'gold',NULL,NULL,2,0,NULL,1,NULL,NULL,615.00,'USD',NULL,NULL,NULL,NULL,NULL,1,0,'generated_pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(12,5,'Deluxe Room',NULL,'gold',NULL,NULL,2,0,NULL,1,NULL,NULL,240.00,'USD',NULL,NULL,NULL,NULL,NULL,1,0,'generated_pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(13,5,'Junior Suite',NULL,'gold',NULL,NULL,2,0,NULL,1,NULL,NULL,365.00,'USD',NULL,NULL,NULL,NULL,NULL,1,0,'generated_pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(14,6,'Standard Villa',NULL,'gold',NULL,NULL,2,0,NULL,1,NULL,NULL,100.00,'USD',NULL,NULL,NULL,NULL,NULL,1,0,'generated_pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(16,8,'Standard Room',NULL,'gold',NULL,NULL,2,0,NULL,1,NULL,NULL,65.00,'USD',NULL,NULL,NULL,NULL,NULL,1,0,'generated_pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(17,9,'Deluxe Room',NULL,'gold',NULL,NULL,2,0,NULL,1,NULL,NULL,130.00,'USD',NULL,NULL,NULL,NULL,NULL,1,0,'generated_pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(18,9,'Studio',NULL,'gold',NULL,NULL,2,0,NULL,1,NULL,NULL,280.00,'USD',NULL,NULL,NULL,NULL,NULL,1,0,'generated_pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(19,10,'Standard Room',NULL,'gold',NULL,NULL,2,0,NULL,1,NULL,NULL,95.00,'USD',NULL,NULL,NULL,NULL,NULL,1,0,'generated_pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46');
/*!40000 ALTER TABLE `hotel_rooms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotels`
--

DROP TABLE IF EXISTS `hotels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hotels` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `type` enum('hotel','villa','lodge','resort','restaurant','guesthouse','other') DEFAULT 'hotel',
  `tier` enum('premium','gold','silver') DEFAULT 'gold',
  `badge_label` varchar(120) DEFAULT NULL,
  `location_name` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(120) DEFAULT NULL,
  `district` varchar(120) DEFAULT NULL,
  `province` varchar(120) DEFAULT NULL,
  `country` varchar(120) DEFAULT 'Sri Lanka',
  `best_for` varchar(255) DEFAULT NULL,
  `distance_note` varchar(255) DEFAULT NULL,
  `check_in_time` varchar(40) DEFAULT NULL,
  `check_out_time` varchar(40) DEFAULT NULL,
  `meal_plan` varchar(120) DEFAULT NULL,
  `cancellation_policy` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `full_description` text DEFAULT NULL,
  `website_url` varchar(255) DEFAULT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `contact_phone` varchar(50) DEFAULT NULL,
  `main_image` varchar(255) DEFAULT NULL,
  `gallery_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery_images`)),
  `amenities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`amenities`)),
  `detail_highlights` longtext DEFAULT NULL,
  `quick_facts` longtext DEFAULT NULL,
  `dining_json` longtext DEFAULT NULL,
  `map_points_json` longtext DEFAULT NULL,
  `policies_json` longtext DEFAULT NULL,
  `reviews_json` longtext DEFAULT NULL,
  `certifications_json` longtext DEFAULT NULL,
  `gallery_alt_json` longtext DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `publication_status` enum('draft','published','archived') NOT NULL DEFAULT 'draft',
  `verification_status` enum('pending','pdf_verified','internet_verified','pdf_and_internet_verified') NOT NULL DEFAULT 'pending',
  `seed_key` varchar(190) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  UNIQUE KEY `uq_hotels_seed_key` (`seed_key`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotels`
--

LOCK TABLES `hotels` WRITE;
/*!40000 ALTER TABLE `hotels` DISABLE KEYS */;
INSERT INTO `hotels` VALUES (1,'Nilaveli Beach Hotel','nilaveli-beach','hotel','gold',NULL,'Trincomalee',NULL,NULL,NULL,NULL,'Sri Lanka',NULL,NULL,NULL,NULL,NULL,NULL,8.68110000,81.19270000,'Located on the pristine east coast.',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'draft','pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(2,'The Blue Water Hotel & Spa','blue-water','hotel','gold',NULL,'Wadduwa',NULL,NULL,NULL,NULL,'Sri Lanka',NULL,NULL,NULL,NULL,NULL,NULL,6.67150000,79.93120000,'A luxurious coastal retreat by Geoffrey Bawa.',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'draft','pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(3,'Water Garden Sigiriya','water-garden','hotel','gold',NULL,'Sigiriya',NULL,NULL,NULL,NULL,'Sri Lanka',NULL,NULL,NULL,NULL,NULL,NULL,7.94050000,80.72260000,'Boutique resort with views of Sigiriya rock.',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'draft','pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(4,'Glenross Living','glenross','hotel','gold',NULL,'Kalutara',NULL,NULL,NULL,NULL,'Sri Lanka',NULL,NULL,NULL,NULL,NULL,NULL,6.60220000,80.05430000,'Luxury boutique hotel hidden in Neboda.',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'draft','pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(5,'The Grand Hotel Nuwara Eliya','grand-hotel','hotel','gold',NULL,'Nuwara Eliya',NULL,NULL,NULL,NULL,'Sri Lanka',NULL,NULL,NULL,NULL,NULL,NULL,6.97340000,80.76750000,'Heritage colonial architecture in the hills.',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'draft','pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(6,'Amaya Lake','amaya-lake','hotel','gold',NULL,'Sigiriya',NULL,NULL,NULL,NULL,'Sri Lanka',NULL,NULL,NULL,NULL,NULL,NULL,7.89200000,80.70220000,'Rustic resort in Dambulla.',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'draft','pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(7,'Amaya Hills','amaya-hills','hotel','gold','','Kandy','','',NULL,NULL,'Sri Lanka','','','','','','',7.27210000,80.60120000,'Palace in the hills overlooking Kandy.','vbbk','','','','assets/images/hotels/b7d39c828137ab1a23075793eb5ed360.png','[]','[]','[]','[]','[]','[]','[]','[]','[]','[]',1,'draft','pending',NULL,'2026-07-17 11:35:46','2026-07-17 23:43:05'),(8,'Fairview Hotel Colombo','fairview','hotel','gold',NULL,'Colombo',NULL,NULL,NULL,NULL,'Sri Lanka',NULL,NULL,NULL,NULL,NULL,NULL,6.87780000,79.86010000,'City hotel in Colombo 06.',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'draft','pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(9,'Royal Palms Beach Hotel','royal-palms','hotel','gold',NULL,'Kalutara',NULL,NULL,NULL,NULL,'Sri Lanka',NULL,NULL,NULL,NULL,NULL,NULL,6.57460000,79.95750000,'Vibrant beachfront resort.',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'draft','pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(10,'Tangerine Beach Hotel','tangerine','hotel','gold',NULL,'Kalutara',NULL,NULL,NULL,NULL,'Sri Lanka',NULL,NULL,NULL,NULL,NULL,NULL,6.57620000,79.95760000,'Tropical garden beach hotel.',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,'draft','pending',NULL,'2026-07-17 11:35:46','2026-07-17 11:35:46'),(11,'Amaya Beach (Passikudha)','amaya-beach-passikudha','resort','gold','','Amaya Beach Passikudha','Passikudha Coconut Board road area','Batticaloa District / Passikudha',NULL,NULL,'Sri Lanka','','Positioned in the center of the famous, shallow-water Passikudha Bay.','','','Half Board','',7.92542077,81.56951400,'Premium beachfront resort featuring a massive ocean pool along Passikudha Bay.','Amaya Beach provides immediate access to one of the longest shallow coastline bays in the world. Ideal for families and water sports enthusiasts, the hotel has massive suite arrays, a child friendly layout, and open beach access bars.','http://www.amayaresorts.com','sales@amayaresorts.com','','assets/images/hotels/3ef577ed118c10cf113bfa4af058164d.png','[]','[\"Wifi, Massive Pool, Spa, A/C, Beachfront Restaurant, Poolside Bar, Gym, Kids Club\"]','[\"Direct access to safe shallow bay swimming zones; open air beach party spaces.\"]','[]','[{\"title\":\"Reef Cafe\",\"type\":\"Restaurant\",\"description\":\"Beach view culinary layouts serving seafood dining spreads and signature cocktails.\",\"cuisine\":\"\",\"hours\":\"\",\"image\":\"\",\"url\":\"\",\"points\":\"\"}]','[]','[]','[]','[]','[]',1,'draft','pending',NULL,'2026-07-20 03:33:43','2026-07-20 03:34:45');
/*!40000 ALTER TABLE `hotels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `newsletter_subscribers`
--

DROP TABLE IF EXISTS `newsletter_subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `newsletter_subscribers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `subscribed_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `newsletter_subscribers`
--

LOCK TABLES `newsletter_subscribers` WRITE;
/*!40000 ALTER TABLE `newsletter_subscribers` DISABLE KEYS */;
/*!40000 ALTER TABLE `newsletter_subscribers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `user_type` enum('ADMIN','CLIENT') NOT NULL DEFAULT 'CLIENT',
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `page_banners`
--

DROP TABLE IF EXISTS `page_banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `page_banners` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `page_slug` varchar(50) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `mobile_image_path` varchar(255) DEFAULT NULL,
  `focal_x` float DEFAULT 50,
  `focal_y` float DEFAULT 50,
  `mobile_focal_x` float DEFAULT 50,
  `mobile_focal_y` float DEFAULT 50,
  `zoom` float DEFAULT 100,
  `mobile_zoom` float DEFAULT 100,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` text DEFAULT NULL,
  `eyebrow` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_page_slug` (`page_slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `page_banners`
--

LOCK TABLES `page_banners` WRITE;
/*!40000 ALTER TABLE `page_banners` DISABLE KEYS */;
/*!40000 ALTER TABLE `page_banners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `places`
--

DROP TABLE IF EXISTS `places`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `places` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `type` varchar(50) DEFAULT 'visit',
  `place_label` varchar(120) DEFAULT NULL,
  `destination_id` int(11) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `full_description` text DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `estimated_duration` varchar(100) DEFAULT NULL,
  `highlight_label` varchar(120) DEFAULT NULL,
  `main_image` varchar(255) DEFAULT NULL,
  `gallery_images` text DEFAULT NULL,
  `activities` longtext DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `seed_key` varchar(190) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_places_seed_key` (`seed_key`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `places`
--

LOCK TABLES `places` WRITE;
/*!40000 ALTER TABLE `places` DISABLE KEYS */;
/*!40000 ALTER TABLE `places` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quote_line_items`
--

DROP TABLE IF EXISTS `quote_line_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quote_line_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quote_id` int(11) NOT NULL,
  `description` varchar(255) NOT NULL,
  `unit_cost` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `quote_id` (`quote_id`),
  CONSTRAINT `quote_line_items_ibfk_1` FOREIGN KEY (`quote_id`) REFERENCES `quotes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quote_line_items`
--

LOCK TABLES `quote_line_items` WRITE;
/*!40000 ALTER TABLE `quote_line_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `quote_line_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quote_template_items`
--

DROP TABLE IF EXISTS `quote_template_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quote_template_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `template_id` int(11) NOT NULL,
  `description` varchar(255) NOT NULL,
  `default_cost` decimal(10,2) NOT NULL,
  `default_quantity` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `template_id` (`template_id`),
  CONSTRAINT `quote_template_items_ibfk_1` FOREIGN KEY (`template_id`) REFERENCES `quote_templates` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quote_template_items`
--

LOCK TABLES `quote_template_items` WRITE;
/*!40000 ALTER TABLE `quote_template_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `quote_template_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quote_templates`
--

DROP TABLE IF EXISTS `quote_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quote_templates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quote_templates`
--

LOCK TABLES `quote_templates` WRITE;
/*!40000 ALTER TABLE `quote_templates` DISABLE KEYS */;
/*!40000 ALTER TABLE `quote_templates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quotes`
--

DROP TABLE IF EXISTS `quotes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quotes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `request_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `status` enum('DRAFT','PENDING_CLIENT_APPROVAL','ACCEPTED','REJECTED','EXPIRED') DEFAULT 'DRAFT',
  `total_amount` decimal(10,2) DEFAULT 0.00,
  `valid_until` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `request_id` (`request_id`),
  KEY `client_id` (`client_id`),
  CONSTRAINT `quotes_ibfk_1` FOREIGN KEY (`request_id`) REFERENCES `custom_tour_requests` (`id`) ON DELETE CASCADE,
  CONSTRAINT `quotes_ibfk_2` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quotes`
--

LOCK TABLES `quotes` WRITE;
/*!40000 ALTER TABLE `quotes` DISABLE KEYS */;
/*!40000 ALTER TABLE `quotes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `seed_import_batches`
--

DROP TABLE IF EXISTS `seed_import_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `seed_import_batches` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `batch_key` varchar(190) NOT NULL,
  `started_at` datetime NOT NULL,
  `completed_at` datetime DEFAULT NULL,
  `status` enum('running','completed','failed','rolled_back') NOT NULL DEFAULT 'running',
  `source_directory` varchar(255) NOT NULL,
  `summary_json` longtext DEFAULT NULL,
  `error_message` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_seed_import_batches_key` (`batch_key`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seed_import_batches`
--

LOCK TABLES `seed_import_batches` WRITE;
/*!40000 ALTER TABLE `seed_import_batches` DISABLE KEYS */;
INSERT INTO `seed_import_batches` VALUES (2,'vandila-production-2026-07-16-v1','2026-07-16 17:53:35','2026-07-16 17:53:36','completed','tours','{\"inserted\":0,\"updated\":32,\"skipped\":35,\"failed\":0,\"destinations_created\":0,\"hotels_created\":0,\"rooms_created\":0,\"rooms_updated\":43,\"offers_created\":0,\"offers_updated\":17,\"rates_created\":0,\"rates_updated\":255,\"supplements_created\":0,\"supplements_updated\":106,\"tours_created\":0,\"tours_updated\":21,\"itinerary_days_created\":178,\"hotel_assignments_created\":77}',NULL);
/*!40000 ALTER TABLE `seed_import_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `seeded_entities`
--

DROP TABLE IF EXISTS `seeded_entities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `seeded_entities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `seed_namespace` varchar(100) NOT NULL,
  `entity_type` varchar(100) NOT NULL,
  `entity_key` varchar(190) NOT NULL,
  `table_name` varchar(100) NOT NULL,
  `record_id` bigint(20) unsigned NOT NULL,
  `import_batch_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_seeded_entities_identity` (`seed_namespace`,`entity_type`,`entity_key`),
  KEY `fk_seeded_entities_batch` (`import_batch_id`),
  CONSTRAINT `fk_seeded_entities_batch` FOREIGN KEY (`import_batch_id`) REFERENCES `seed_import_batches` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2851 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seeded_entities`
--

LOCK TABLES `seeded_entities` WRITE;
/*!40000 ALTER TABLE `seeded_entities` DISABLE KEYS */;
INSERT INTO `seeded_entities` VALUES (510,'vandila-production-v1','source_document','pdf_01','source_documents',14,2,'2026-07-16 12:01:27','2026-07-16 12:23:35'),(511,'vandila-production-v1','source_document','pdf_02','source_documents',15,2,'2026-07-16 12:01:27','2026-07-16 12:23:35'),(512,'vandila-production-v1','source_document','pdf_03','source_documents',16,2,'2026-07-16 12:01:27','2026-07-16 12:23:35'),(513,'vandila-production-v1','source_document','pdf_04','source_documents',17,2,'2026-07-16 12:01:27','2026-07-16 12:23:35'),(514,'vandila-production-v1','source_document','pdf_05','source_documents',18,2,'2026-07-16 12:01:27','2026-07-16 12:23:35'),(515,'vandila-production-v1','source_document','pdf_06','source_documents',19,2,'2026-07-16 12:01:27','2026-07-16 12:23:35'),(516,'vandila-production-v1','source_document','pdf_07','source_documents',20,2,'2026-07-16 12:01:27','2026-07-16 12:23:35'),(517,'vandila-production-v1','source_document','pdf_08','source_documents',21,2,'2026-07-16 12:01:27','2026-07-16 12:23:35'),(518,'vandila-production-v1','source_document','pdf_09','source_documents',22,2,'2026-07-16 12:01:27','2026-07-16 12:23:35'),(519,'vandila-production-v1','source_document','pdf_10','source_documents',23,2,'2026-07-16 12:01:27','2026-07-16 12:23:35'),(520,'vandila-production-v1','source_document','pdf_11','source_documents',24,2,'2026-07-16 12:01:27','2026-07-16 12:23:35'),(521,'vandila-production-v1','source_document','pdf_12','source_documents',25,2,'2026-07-16 12:01:27','2026-07-16 12:23:35'),(522,'vandila-production-v1','source_document','pdf_13','source_documents',26,2,'2026-07-16 12:01:27','2026-07-16 12:23:35'),(523,'vandila-production-v1','destination','colombo','destinations',42,2,'2026-07-16 12:01:27','2026-07-16 12:01:27'),(524,'vandila-production-v1','place','colombo','places',36,2,'2026-07-16 12:01:27','2026-07-16 12:23:35'),(525,'vandila-production-v1','destination','negombo','destinations',43,2,'2026-07-16 12:01:27','2026-07-16 12:01:27'),(526,'vandila-production-v1','place','negombo','places',37,2,'2026-07-16 12:01:27','2026-07-16 12:23:35'),(527,'vandila-production-v1','place','galle','places',38,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(528,'vandila-production-v1','destination','unawatuna','destinations',44,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(529,'vandila-production-v1','place','unawatuna','places',39,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(530,'vandila-production-v1','place','mirissa','places',40,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(531,'vandila-production-v1','destination','weligama','destinations',45,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(532,'vandila-production-v1','place','weligama','places',41,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(533,'vandila-production-v1','destination','bentota','destinations',46,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(534,'vandila-production-v1','place','bentota','places',42,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(535,'vandila-production-v1','destination','hikkaduwa','destinations',47,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(536,'vandila-production-v1','place','hikkaduwa','places',43,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(537,'vandila-production-v1','destination','wadduwa','destinations',48,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(538,'vandila-production-v1','place','wadduwa','places',44,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(539,'vandila-production-v1','destination','kalutara','destinations',49,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(540,'vandila-production-v1','place','kalutara','places',45,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(541,'vandila-production-v1','place','yala-national-park','places',46,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(542,'vandila-production-v1','destination','tissamaharama','destinations',50,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(543,'vandila-production-v1','place','tissamaharama','places',47,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(544,'vandila-production-v1','destination','udawalawe-national-park','destinations',51,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(545,'vandila-production-v1','place','udawalawe-national-park','places',48,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(546,'vandila-production-v1','place','ella','places',49,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(547,'vandila-production-v1','destination','haputale','destinations',52,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(548,'vandila-production-v1','place','haputale','places',50,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(549,'vandila-production-v1','destination','nuwara-eliya','destinations',53,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(550,'vandila-production-v1','place','nuwara-eliya','places',51,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(551,'vandila-production-v1','place','kandy','places',52,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(552,'vandila-production-v1','place','sigiriya','places',53,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(553,'vandila-production-v1','destination','dambulla','destinations',54,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(554,'vandila-production-v1','place','dambulla','places',54,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(555,'vandila-production-v1','destination','habarana','destinations',55,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(556,'vandila-production-v1','place','habarana','places',55,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(557,'vandila-production-v1','destination','polonnaruwa','destinations',56,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(558,'vandila-production-v1','place','polonnaruwa','places',56,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(559,'vandila-production-v1','destination','anuradhapura','destinations',57,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(560,'vandila-production-v1','place','anuradhapura','places',57,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(561,'vandila-production-v1','destination','trincomalee','destinations',58,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(562,'vandila-production-v1','place','trincomalee','places',58,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(563,'vandila-production-v1','destination','nilaveli','destinations',59,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(564,'vandila-production-v1','place','nilaveli','places',59,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(565,'vandila-production-v1','destination','pasikudah','destinations',60,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(566,'vandila-production-v1','place','pasikudah','places',60,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(567,'vandila-production-v1','destination','arugam-bay','destinations',61,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(568,'vandila-production-v1','place','arugam-bay','places',61,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(569,'vandila-production-v1','destination','jaffna','destinations',62,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(570,'vandila-production-v1','place','jaffna','places',62,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(571,'vandila-production-v1','destination','kalpitiya','destinations',63,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(572,'vandila-production-v1','place','kalpitiya','places',63,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(573,'vandila-production-v1','destination','wilpattu-national-park','destinations',64,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(574,'vandila-production-v1','place','wilpattu-national-park','places',64,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(575,'vandila-production-v1','destination','sinharaja','destinations',65,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(576,'vandila-production-v1','place','sinharaja','places',65,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(577,'vandila-production-v1','destination','kitulgala','destinations',66,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(578,'vandila-production-v1','place','kitulgala','places',66,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(579,'vandila-production-v1','destination','ratnapura','destinations',67,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(580,'vandila-production-v1','place','ratnapura','places',67,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(581,'vandila-production-v1','destination','horton-plains','destinations',68,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(582,'vandila-production-v1','place','horton-plains','places',68,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(583,'vandila-production-v1','destination','matale','destinations',69,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(584,'vandila-production-v1','place','matale','places',69,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(585,'vandila-production-v1','destination','neboda','destinations',70,2,'2026-07-16 12:01:28','2026-07-16 12:01:28'),(586,'vandila-production-v1','place','neboda','places',70,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(587,'vandila-production-v1','hotel','water-garden-sigiriya','hotels',12,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(588,'vandila-production-v1','room','water-garden-deluxe-villa','hotel_rooms',44,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(589,'vandila-production-v1','room','water-garden-superior-deluxe-pool','hotel_rooms',45,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(590,'vandila-production-v1','room','water-garden-duplex-pool','hotel_rooms',46,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(591,'vandila-production-v1','hotel','glenross-living','hotels',13,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(592,'vandila-production-v1','room','glenross-admiral-manor-suite','hotel_rooms',47,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(593,'vandila-production-v1','room','glenross-cinnamon-forest-pool-villa','hotel_rooms',48,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(594,'vandila-production-v1','hotel','grand-hotel-nuwara-eliya','hotels',14,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(595,'vandila-production-v1','room','grand-deluxe-room','hotel_rooms',49,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(596,'vandila-production-v1','room','grand-junior-suite','hotel_rooms',50,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(597,'vandila-production-v1','room','grand-queen-elizabeth-suite','hotel_rooms',51,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(598,'vandila-production-v1','room','grand-presidential-suite','hotel_rooms',52,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(599,'vandila-production-v1','hotel','nilaveli-beach-hotel','hotels',15,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(600,'vandila-production-v1','room','nilaveli-standard','hotel_rooms',53,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(601,'vandila-production-v1','room','nilaveli-deluxe','hotel_rooms',54,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(602,'vandila-production-v1','room','nilaveli-ocean-premier','hotel_rooms',55,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(603,'vandila-production-v1','room','nilaveli-suite','hotel_rooms',56,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(604,'vandila-production-v1','hotel','the-blue-water-hotel-spa','hotels',16,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(605,'vandila-production-v1','room','blue-water-deluxe','hotel_rooms',57,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(606,'vandila-production-v1','room','blue-water-club-suite','hotel_rooms',58,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(607,'vandila-production-v1','room','blue-water-executive-suite','hotel_rooms',59,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(608,'vandila-production-v1','room','blue-water-presidential-suite','hotel_rooms',60,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(609,'vandila-production-v1','hotel','amaya-lake-dambulla','hotels',17,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(610,'vandila-production-v1','room','amaya-lake-standard-villa','hotel_rooms',61,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(611,'vandila-production-v1','room','amaya-lake-family-villa','hotel_rooms',62,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(612,'vandila-production-v1','room','amaya-lake-deluxe-villa','hotel_rooms',63,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(613,'vandila-production-v1','room','amaya-lake-signature-suite','hotel_rooms',64,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(614,'vandila-production-v1','room','amaya-lake-signature-family-suite','hotel_rooms',65,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(615,'vandila-production-v1','room','amaya-lake-deluxe-pool-suite','hotel_rooms',66,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(616,'vandila-production-v1','hotel','amaya-hills-kandy','hotels',18,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(617,'vandila-production-v1','room','amaya-hills-deluxe','hotel_rooms',67,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(618,'vandila-production-v1','room','amaya-hills-premium-deluxe','hotel_rooms',68,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(619,'vandila-production-v1','room','amaya-hills-junior-mountain-suite','hotel_rooms',69,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(620,'vandila-production-v1','room','amaya-hills-family-mountain-suite','hotel_rooms',70,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(621,'vandila-production-v1','hotel','amaya-beach-pasikudah','hotels',19,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(622,'vandila-production-v1','room','amaya-beach-standard','hotel_rooms',71,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(623,'vandila-production-v1','room','amaya-beach-deluxe','hotel_rooms',72,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(624,'vandila-production-v1','room','amaya-beach-premium-deluxe','hotel_rooms',73,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(625,'vandila-production-v1','room','amaya-beach-premium-deluxe-suite','hotel_rooms',74,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(626,'vandila-production-v1','room','amaya-beach-family-residence','hotel_rooms',75,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(627,'vandila-production-v1','room','amaya-beach-executive-suite','hotel_rooms',76,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(628,'vandila-production-v1','hotel','fairview-hotel-colombo','hotels',20,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(629,'vandila-production-v1','room','fairview-standard','hotel_rooms',77,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(630,'vandila-production-v1','hotel','royal-palms-beach-hotel','hotels',21,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(631,'vandila-production-v1','room','royal-palms-standard','hotel_rooms',78,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(632,'vandila-production-v1','room','royal-palms-junior-suite','hotel_rooms',79,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(633,'vandila-production-v1','room','royal-palms-studio-penthouse','hotel_rooms',80,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(634,'vandila-production-v1','room','royal-palms-royal-rajasthan-suite','hotel_rooms',81,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(635,'vandila-production-v1','hotel','tangerine-beach-hotel','hotels',22,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(636,'vandila-production-v1','room','tangerine-standard','hotel_rooms',82,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(637,'vandila-production-v1','room','tangerine-deluxe','hotel_rooms',83,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(638,'vandila-production-v1','room','tangerine-junior-suite','hotel_rooms',84,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(639,'vandila-production-v1','room','tangerine-executive-suite','hotel_rooms',85,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(640,'vandila-production-v1','room','tangerine-luxury-suite','hotel_rooms',86,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(641,'vandila-production-v1','hotel_offer','water-garden-summer-2026','hotel_offers',18,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(642,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-deluxe-villa-2026-05-01-half-board-single','hotel_offer_rates',256,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(643,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-deluxe-villa-2026-05-01-half-board-double','hotel_offer_rates',257,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(644,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-deluxe-villa-2026-05-01-half-board-triple','hotel_offer_rates',258,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(645,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-deluxe-villa-2025-07-16-half-board-single','hotel_offer_rates',259,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(646,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-deluxe-villa-2025-07-16-half-board-double','hotel_offer_rates',260,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(647,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-deluxe-villa-2025-07-16-half-board-triple','hotel_offer_rates',261,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(648,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-deluxe-villa-2025-09-01-half-board-single','hotel_offer_rates',262,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(649,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-deluxe-villa-2025-09-01-half-board-double','hotel_offer_rates',263,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(650,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-deluxe-villa-2025-09-01-half-board-triple','hotel_offer_rates',264,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(651,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-superior-deluxe-pool-2025-05-01-half-board-single','hotel_offer_rates',265,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(652,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-superior-deluxe-pool-2025-05-01-half-board-double','hotel_offer_rates',266,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(653,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-superior-deluxe-pool-2025-05-01-half-board-triple','hotel_offer_rates',267,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(654,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-superior-deluxe-pool-2025-07-16-half-board-single','hotel_offer_rates',268,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(655,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-superior-deluxe-pool-2025-07-16-half-board-double','hotel_offer_rates',269,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(656,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-superior-deluxe-pool-2025-07-16-half-board-triple','hotel_offer_rates',270,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(657,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-superior-deluxe-pool-2025-09-01-half-board-single','hotel_offer_rates',271,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(658,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-superior-deluxe-pool-2025-09-01-half-board-double','hotel_offer_rates',272,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(659,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-superior-deluxe-pool-2025-09-01-half-board-triple','hotel_offer_rates',273,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(660,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-duplex-pool-2025-05-01-half-board-quad','hotel_offer_rates',274,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(661,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-duplex-pool-2025-07-16-half-board-quad','hotel_offer_rates',275,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(662,'vandila-production-v1','hotel_offer_rate','water-garden-summer-2026-water-garden-duplex-pool-2025-09-01-half-board-quad','hotel_offer_rates',276,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(663,'vandila-production-v1','hotel_offer_supplement','water-garden-summer-2026-1-free-night-offer','hotel_offer_supplements',107,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(664,'vandila-production-v1','hotel_offer_supplement','water-garden-summer-2026-2-early-bird-discount','hotel_offer_supplements',108,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(665,'vandila-production-v1','hotel_offer_supplement','water-garden-summer-2026-3-lunch','hotel_offer_supplements',109,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(666,'vandila-production-v1','hotel_offer_supplement','water-garden-summer-2026-4-dinner','hotel_offer_supplements',110,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(667,'vandila-production-v1','hotel_offer_supplement','water-garden-summer-2026-5-all-inclusive-supplement','hotel_offer_supplements',111,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(668,'vandila-production-v1','hotel_offer','water-garden-winter-2026-27','hotel_offers',19,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(669,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-deluxe-villa-2026-11-01-half-board-single','hotel_offer_rates',277,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(670,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-deluxe-villa-2026-11-01-half-board-double','hotel_offer_rates',278,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(671,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-deluxe-villa-2026-11-01-half-board-triple','hotel_offer_rates',279,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(672,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-deluxe-villa-2026-12-20-half-board-single','hotel_offer_rates',280,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(673,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-deluxe-villa-2026-12-20-half-board-double','hotel_offer_rates',281,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(674,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-deluxe-villa-2026-12-20-half-board-triple','hotel_offer_rates',282,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(675,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-deluxe-villa-2027-01-11-half-board-single','hotel_offer_rates',283,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(676,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-deluxe-villa-2027-01-11-half-board-double','hotel_offer_rates',284,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(677,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-deluxe-villa-2027-01-11-half-board-triple','hotel_offer_rates',285,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(678,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-superior-deluxe-pool-2026-11-01-half-board-single','hotel_offer_rates',286,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(679,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-superior-deluxe-pool-2026-11-01-half-board-double','hotel_offer_rates',287,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(680,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-superior-deluxe-pool-2026-11-01-half-board-triple','hotel_offer_rates',288,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(681,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-superior-deluxe-pool-2026-12-20-half-board-single','hotel_offer_rates',289,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(682,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-superior-deluxe-pool-2026-12-20-half-board-double','hotel_offer_rates',290,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(683,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-superior-deluxe-pool-2026-12-20-half-board-triple','hotel_offer_rates',291,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(684,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-superior-deluxe-pool-2027-01-11-half-board-single','hotel_offer_rates',292,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(685,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-superior-deluxe-pool-2027-01-11-half-board-double','hotel_offer_rates',293,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(686,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-superior-deluxe-pool-2027-01-11-half-board-triple','hotel_offer_rates',294,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(687,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-duplex-pool-2026-11-01-half-board-quad','hotel_offer_rates',295,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(688,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-duplex-pool-2026-12-20-half-board-quad','hotel_offer_rates',296,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(689,'vandila-production-v1','hotel_offer_rate','water-garden-winter-2026-27-water-garden-duplex-pool-2027-01-11-half-board-quad','hotel_offer_rates',297,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(690,'vandila-production-v1','hotel_offer_supplement','water-garden-winter-2026-27-1-christmas-eve-gala-bb','hotel_offer_supplements',112,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(691,'vandila-production-v1','hotel_offer_supplement','water-garden-winter-2026-27-2-new-year-eve-gala-bb','hotel_offer_supplements',113,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(692,'vandila-production-v1','hotel_offer_supplement','water-garden-winter-2026-27-3-christmas-eve-gala-hb-fb','hotel_offer_supplements',114,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(693,'vandila-production-v1','hotel_offer_supplement','water-garden-winter-2026-27-4-new-year-eve-gala-hb-fb','hotel_offer_supplements',115,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(694,'vandila-production-v1','hotel_offer_supplement','water-garden-winter-2026-27-5-lunch','hotel_offer_supplements',116,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(695,'vandila-production-v1','hotel_offer_supplement','water-garden-winter-2026-27-6-dinner','hotel_offer_supplements',117,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(696,'vandila-production-v1','hotel_offer_supplement','water-garden-winter-2026-27-7-all-inclusive-supplement','hotel_offer_supplements',118,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(697,'vandila-production-v1','hotel_offer','glenross-2026-27','hotel_offers',20,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(698,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-admiral-manor-suite-2026-05-01-half-board-single','hotel_offer_rates',298,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(699,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-admiral-manor-suite-2026-05-01-half-board-double','hotel_offer_rates',299,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(700,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-admiral-manor-suite-2026-05-01-half-board-triple','hotel_offer_rates',300,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(701,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-admiral-manor-suite-2026-11-01-half-board-single','hotel_offer_rates',301,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(702,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-admiral-manor-suite-2026-11-01-half-board-double','hotel_offer_rates',302,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(703,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-admiral-manor-suite-2026-11-01-half-board-triple','hotel_offer_rates',303,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(704,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-admiral-manor-suite-2026-12-20-half-board-single','hotel_offer_rates',304,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(705,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-admiral-manor-suite-2026-12-20-half-board-double','hotel_offer_rates',305,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(706,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-admiral-manor-suite-2026-12-20-half-board-triple','hotel_offer_rates',306,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(707,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-admiral-manor-suite-2027-01-11-half-board-single','hotel_offer_rates',307,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(708,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-admiral-manor-suite-2027-01-11-half-board-double','hotel_offer_rates',308,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(709,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-admiral-manor-suite-2027-01-11-half-board-triple','hotel_offer_rates',309,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(710,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-cinnamon-forest-pool-villa-2026-05-01-half-board-single','hotel_offer_rates',310,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(711,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-cinnamon-forest-pool-villa-2026-05-01-half-board-double','hotel_offer_rates',311,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(712,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-cinnamon-forest-pool-villa-2026-05-01-half-board-triple','hotel_offer_rates',312,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(713,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-cinnamon-forest-pool-villa-2026-11-01-half-board-single','hotel_offer_rates',313,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(714,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-cinnamon-forest-pool-villa-2026-11-01-half-board-double','hotel_offer_rates',314,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(715,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-cinnamon-forest-pool-villa-2026-11-01-half-board-triple','hotel_offer_rates',315,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(716,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-cinnamon-forest-pool-villa-2026-12-20-half-board-single','hotel_offer_rates',316,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(717,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-cinnamon-forest-pool-villa-2026-12-20-half-board-double','hotel_offer_rates',317,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(718,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-cinnamon-forest-pool-villa-2026-12-20-half-board-triple','hotel_offer_rates',318,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(719,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-cinnamon-forest-pool-villa-2027-01-11-half-board-single','hotel_offer_rates',319,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(720,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-cinnamon-forest-pool-villa-2027-01-11-half-board-double','hotel_offer_rates',320,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(721,'vandila-production-v1','hotel_offer_rate','glenross-2026-27-glenross-cinnamon-forest-pool-villa-2027-01-11-half-board-triple','hotel_offer_rates',321,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(722,'vandila-production-v1','hotel_offer_supplement','glenross-2026-27-1-bed-and-breakfast-reduction','hotel_offer_supplements',119,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(723,'vandila-production-v1','hotel_offer_supplement','glenross-2026-27-2-lunch','hotel_offer_supplements',120,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(724,'vandila-production-v1','hotel_offer_supplement','glenross-2026-27-3-dinner','hotel_offer_supplements',121,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(725,'vandila-production-v1','hotel_offer_supplement','glenross-2026-27-4-all-inclusive-supplement','hotel_offer_supplements',122,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(726,'vandila-production-v1','hotel_offer','glenross-2027-28','hotel_offers',21,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(727,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-admiral-manor-suite-2027-05-01-half-board-single','hotel_offer_rates',322,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(728,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-admiral-manor-suite-2027-05-01-half-board-double','hotel_offer_rates',323,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(729,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-admiral-manor-suite-2027-05-01-half-board-triple','hotel_offer_rates',324,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(730,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-admiral-manor-suite-2027-11-01-half-board-single','hotel_offer_rates',325,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(731,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-admiral-manor-suite-2027-11-01-half-board-double','hotel_offer_rates',326,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(732,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-admiral-manor-suite-2027-11-01-half-board-triple','hotel_offer_rates',327,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(733,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-admiral-manor-suite-2027-12-20-half-board-single','hotel_offer_rates',328,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(734,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-admiral-manor-suite-2027-12-20-half-board-double','hotel_offer_rates',329,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(735,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-admiral-manor-suite-2027-12-20-half-board-triple','hotel_offer_rates',330,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(736,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-admiral-manor-suite-2028-01-11-half-board-single','hotel_offer_rates',331,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(737,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-admiral-manor-suite-2028-01-11-half-board-double','hotel_offer_rates',332,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(738,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-admiral-manor-suite-2028-01-11-half-board-triple','hotel_offer_rates',333,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(739,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-cinnamon-forest-pool-villa-2027-05-01-half-board-single','hotel_offer_rates',334,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(740,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-cinnamon-forest-pool-villa-2027-05-01-half-board-double','hotel_offer_rates',335,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(741,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-cinnamon-forest-pool-villa-2027-05-01-half-board-triple','hotel_offer_rates',336,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(742,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-cinnamon-forest-pool-villa-2027-11-01-half-board-single','hotel_offer_rates',337,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(743,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-cinnamon-forest-pool-villa-2027-11-01-half-board-double','hotel_offer_rates',338,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(744,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-cinnamon-forest-pool-villa-2027-11-01-half-board-triple','hotel_offer_rates',339,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(745,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-cinnamon-forest-pool-villa-2027-12-20-half-board-single','hotel_offer_rates',340,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(746,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-cinnamon-forest-pool-villa-2027-12-20-half-board-double','hotel_offer_rates',341,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(747,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-cinnamon-forest-pool-villa-2027-12-20-half-board-triple','hotel_offer_rates',342,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(748,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-cinnamon-forest-pool-villa-2028-01-11-half-board-single','hotel_offer_rates',343,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(749,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-cinnamon-forest-pool-villa-2028-01-11-half-board-double','hotel_offer_rates',344,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(750,'vandila-production-v1','hotel_offer_rate','glenross-2027-28-glenross-cinnamon-forest-pool-villa-2028-01-11-half-board-triple','hotel_offer_rates',345,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(751,'vandila-production-v1','hotel_offer_supplement','glenross-2027-28-1-bed-and-breakfast-reduction','hotel_offer_supplements',123,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(752,'vandila-production-v1','hotel_offer_supplement','glenross-2027-28-2-lunch','hotel_offer_supplements',124,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(753,'vandila-production-v1','hotel_offer_supplement','glenross-2027-28-3-dinner','hotel_offer_supplements',125,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(754,'vandila-production-v1','hotel_offer_supplement','glenross-2027-28-4-all-inclusive-supplement','hotel_offer_supplements',126,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(755,'vandila-production-v1','hotel_offer','grand-hotel-2026-27','hotel_offers',22,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(756,'vandila-production-v1','hotel_offer_rate','grand-hotel-2026-27-grand-deluxe-room-2026-11-01-bed-&-breakfast-single','hotel_offer_rates',346,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(757,'vandila-production-v1','hotel_offer_rate','grand-hotel-2026-27-grand-deluxe-room-2026-11-01-bed-&-breakfast-double','hotel_offer_rates',347,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(758,'vandila-production-v1','hotel_offer_rate','grand-hotel-2026-27-grand-deluxe-room-2026-11-01-bed-&-breakfast-triple','hotel_offer_rates',348,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(759,'vandila-production-v1','hotel_offer_rate','grand-hotel-2026-27-grand-deluxe-room-2026-12-22-bed-&-breakfast-single','hotel_offer_rates',349,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(760,'vandila-production-v1','hotel_offer_rate','grand-hotel-2026-27-grand-deluxe-room-2026-12-22-bed-&-breakfast-double','hotel_offer_rates',350,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(761,'vandila-production-v1','hotel_offer_rate','grand-hotel-2026-27-grand-deluxe-room-2026-12-22-bed-&-breakfast-triple','hotel_offer_rates',351,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(762,'vandila-production-v1','hotel_offer_rate','grand-hotel-2026-27-grand-deluxe-room-2026-12-29-bed-&-breakfast-single','hotel_offer_rates',352,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(763,'vandila-production-v1','hotel_offer_rate','grand-hotel-2026-27-grand-deluxe-room-2026-12-29-bed-&-breakfast-double','hotel_offer_rates',353,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(764,'vandila-production-v1','hotel_offer_rate','grand-hotel-2026-27-grand-deluxe-room-2026-12-29-bed-&-breakfast-triple','hotel_offer_rates',354,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(765,'vandila-production-v1','hotel_offer_rate','grand-hotel-2026-27-grand-deluxe-room-2027-07-01-bed-&-breakfast-single','hotel_offer_rates',355,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(766,'vandila-production-v1','hotel_offer_rate','grand-hotel-2026-27-grand-deluxe-room-2027-07-01-bed-&-breakfast-double','hotel_offer_rates',356,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(767,'vandila-production-v1','hotel_offer_rate','grand-hotel-2026-27-grand-deluxe-room-2027-07-01-bed-&-breakfast-triple','hotel_offer_rates',357,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(768,'vandila-production-v1','hotel_offer_rate','grand-hotel-2026-27-grand-deluxe-room-2027-09-01-bed-&-breakfast-single','hotel_offer_rates',358,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(769,'vandila-production-v1','hotel_offer_rate','grand-hotel-2026-27-grand-deluxe-room-2027-09-01-bed-&-breakfast-double','hotel_offer_rates',359,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(770,'vandila-production-v1','hotel_offer_rate','grand-hotel-2026-27-grand-deluxe-room-2027-09-01-bed-&-breakfast-triple','hotel_offer_rates',360,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(771,'vandila-production-v1','hotel_offer_supplement','grand-hotel-2026-27-1-breakfast','hotel_offer_supplements',127,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(772,'vandila-production-v1','hotel_offer_supplement','grand-hotel-2026-27-2-lunch','hotel_offer_supplements',128,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(773,'vandila-production-v1','hotel_offer_supplement','grand-hotel-2026-27-3-dinner','hotel_offer_supplements',129,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(774,'vandila-production-v1','hotel_offer_supplement','grand-hotel-2026-27-4-christmas-eve-dinner','hotel_offer_supplements',130,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(775,'vandila-production-v1','hotel_offer_supplement','grand-hotel-2026-27-5-new-year-eve-dinner','hotel_offer_supplements',131,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(776,'vandila-production-v1','hotel_offer_supplement','grand-hotel-2026-27-6-junior-suite-supplement','hotel_offer_supplements',132,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(777,'vandila-production-v1','hotel_offer_supplement','grand-hotel-2026-27-7-queen-elizabeth-suite-supplement','hotel_offer_supplements',133,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(778,'vandila-production-v1','hotel_offer_supplement','grand-hotel-2026-27-8-presidential-suite-supplement','hotel_offer_supplements',134,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(779,'vandila-production-v1','hotel_offer','nilaveli-winter-2026-27','hotel_offers',23,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(780,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2026-11-01-bed-&-breakfast-single','hotel_offer_rates',361,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(781,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2026-11-01-bed-&-breakfast-double','hotel_offer_rates',362,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(782,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2026-11-01-bed-&-breakfast-triple','hotel_offer_rates',363,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(783,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2026-11-01-half-board-single','hotel_offer_rates',364,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(784,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2026-11-01-half-board-double','hotel_offer_rates',365,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(785,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2026-11-01-half-board-triple','hotel_offer_rates',366,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(786,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2026-11-01-full-board-single','hotel_offer_rates',367,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(787,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2026-11-01-full-board-double','hotel_offer_rates',368,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(788,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2026-11-01-full-board-triple','hotel_offer_rates',369,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(789,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2026-12-16-bed-&-breakfast-single','hotel_offer_rates',370,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(790,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2026-12-16-bed-&-breakfast-double','hotel_offer_rates',371,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(791,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2026-12-16-bed-&-breakfast-triple','hotel_offer_rates',372,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(792,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2026-12-16-half-board-single','hotel_offer_rates',373,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(793,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2026-12-16-half-board-double','hotel_offer_rates',374,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(794,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2026-12-16-half-board-triple','hotel_offer_rates',375,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(795,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2026-12-16-full-board-single','hotel_offer_rates',376,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(796,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2026-12-16-full-board-double','hotel_offer_rates',377,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(797,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2026-12-16-full-board-triple','hotel_offer_rates',378,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(798,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2027-01-16-bed-&-breakfast-single','hotel_offer_rates',379,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(799,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2027-01-16-bed-&-breakfast-double','hotel_offer_rates',380,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(800,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2027-01-16-bed-&-breakfast-triple','hotel_offer_rates',381,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(801,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2027-01-16-half-board-single','hotel_offer_rates',382,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(802,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2027-01-16-half-board-double','hotel_offer_rates',383,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(803,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2027-01-16-half-board-triple','hotel_offer_rates',384,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(804,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2027-01-16-full-board-single','hotel_offer_rates',385,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(805,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2027-01-16-full-board-double','hotel_offer_rates',386,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(806,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2027-01-16-full-board-triple','hotel_offer_rates',387,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(807,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2027-04-01-bed-&-breakfast-single','hotel_offer_rates',388,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(808,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2027-04-01-bed-&-breakfast-double','hotel_offer_rates',389,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(809,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2027-04-01-bed-&-breakfast-triple','hotel_offer_rates',390,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(810,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2027-04-01-half-board-single','hotel_offer_rates',391,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(811,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2027-04-01-half-board-double','hotel_offer_rates',392,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(812,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2027-04-01-half-board-triple','hotel_offer_rates',393,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(813,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2027-04-01-full-board-single','hotel_offer_rates',394,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(814,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2027-04-01-full-board-double','hotel_offer_rates',395,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(815,'vandila-production-v1','hotel_offer_rate','nilaveli-winter-2026-27-nilaveli-standard-2027-04-01-full-board-triple','hotel_offer_rates',396,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(816,'vandila-production-v1','hotel_offer_supplement','nilaveli-winter-2026-27-1-deluxe-room-supplement','hotel_offer_supplements',135,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(817,'vandila-production-v1','hotel_offer_supplement','nilaveli-winter-2026-27-2-ocean-premier-room-supplement','hotel_offer_supplements',136,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(818,'vandila-production-v1','hotel_offer_supplement','nilaveli-winter-2026-27-3-suite-supplement','hotel_offer_supplements',137,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(819,'vandila-production-v1','hotel_offer_supplement','nilaveli-winter-2026-27-4-breakfast','hotel_offer_supplements',138,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(820,'vandila-production-v1','hotel_offer_supplement','nilaveli-winter-2026-27-5-lunch','hotel_offer_supplements',139,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(821,'vandila-production-v1','hotel_offer_supplement','nilaveli-winter-2026-27-6-dinner','hotel_offer_supplements',140,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(822,'vandila-production-v1','hotel_offer','blue-water-summer-2026','hotel_offers',24,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(823,'vandila-production-v1','hotel_offer_rate','blue-water-summer-2026-blue-water-deluxe-2026-05-01-half-board-single','hotel_offer_rates',397,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(824,'vandila-production-v1','hotel_offer_rate','blue-water-summer-2026-blue-water-deluxe-2026-05-01-half-board-double','hotel_offer_rates',398,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(825,'vandila-production-v1','hotel_offer_rate','blue-water-summer-2026-blue-water-deluxe-2026-05-01-half-board-triple','hotel_offer_rates',399,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(826,'vandila-production-v1','hotel_offer_rate','blue-water-summer-2026-blue-water-deluxe-2026-07-01-half-board-single','hotel_offer_rates',400,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(827,'vandila-production-v1','hotel_offer_rate','blue-water-summer-2026-blue-water-deluxe-2026-07-01-half-board-double','hotel_offer_rates',401,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(828,'vandila-production-v1','hotel_offer_rate','blue-water-summer-2026-blue-water-deluxe-2026-07-01-half-board-triple','hotel_offer_rates',402,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(829,'vandila-production-v1','hotel_offer_rate','blue-water-summer-2026-blue-water-deluxe-2026-09-01-half-board-single','hotel_offer_rates',403,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(830,'vandila-production-v1','hotel_offer_rate','blue-water-summer-2026-blue-water-deluxe-2026-09-01-half-board-double','hotel_offer_rates',404,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(831,'vandila-production-v1','hotel_offer_rate','blue-water-summer-2026-blue-water-deluxe-2026-09-01-half-board-triple','hotel_offer_rates',405,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(832,'vandila-production-v1','hotel_offer_supplement','blue-water-summer-2026-1-bed-and-breakfast-reduction','hotel_offer_supplements',141,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(833,'vandila-production-v1','hotel_offer_supplement','blue-water-summer-2026-2-full-board-supplement','hotel_offer_supplements',142,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(834,'vandila-production-v1','hotel_offer_supplement','blue-water-summer-2026-3-all-inclusive-supplement','hotel_offer_supplements',143,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(835,'vandila-production-v1','hotel_offer_supplement','blue-water-summer-2026-4-club-suite-supplement','hotel_offer_supplements',144,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(836,'vandila-production-v1','hotel_offer_supplement','blue-water-summer-2026-5-executive-suite-supplement','hotel_offer_supplements',145,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(837,'vandila-production-v1','hotel_offer_supplement','blue-water-summer-2026-6-presidential-suite-supplement','hotel_offer_supplements',146,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(838,'vandila-production-v1','hotel_offer','blue-water-winter-2026-27','hotel_offers',25,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(839,'vandila-production-v1','hotel_offer_rate','blue-water-winter-2026-27-blue-water-deluxe-2026-11-01-half-board-single','hotel_offer_rates',406,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(840,'vandila-production-v1','hotel_offer_rate','blue-water-winter-2026-27-blue-water-deluxe-2026-11-01-half-board-double','hotel_offer_rates',407,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(841,'vandila-production-v1','hotel_offer_rate','blue-water-winter-2026-27-blue-water-deluxe-2026-11-01-half-board-triple','hotel_offer_rates',408,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(842,'vandila-production-v1','hotel_offer_rate','blue-water-winter-2026-27-blue-water-deluxe-2026-12-20-half-board-single','hotel_offer_rates',409,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(843,'vandila-production-v1','hotel_offer_rate','blue-water-winter-2026-27-blue-water-deluxe-2026-12-20-half-board-double','hotel_offer_rates',410,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(844,'vandila-production-v1','hotel_offer_rate','blue-water-winter-2026-27-blue-water-deluxe-2026-12-20-half-board-triple','hotel_offer_rates',411,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(845,'vandila-production-v1','hotel_offer_rate','blue-water-winter-2026-27-blue-water-deluxe-2027-01-11-half-board-single','hotel_offer_rates',412,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(846,'vandila-production-v1','hotel_offer_rate','blue-water-winter-2026-27-blue-water-deluxe-2027-01-11-half-board-double','hotel_offer_rates',413,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(847,'vandila-production-v1','hotel_offer_rate','blue-water-winter-2026-27-blue-water-deluxe-2027-01-11-half-board-triple','hotel_offer_rates',414,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(848,'vandila-production-v1','hotel_offer_rate','blue-water-winter-2026-27-blue-water-deluxe-2027-04-01-half-board-single','hotel_offer_rates',415,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(849,'vandila-production-v1','hotel_offer_rate','blue-water-winter-2026-27-blue-water-deluxe-2027-04-01-half-board-double','hotel_offer_rates',416,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(850,'vandila-production-v1','hotel_offer_rate','blue-water-winter-2026-27-blue-water-deluxe-2027-04-01-half-board-triple','hotel_offer_rates',417,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(851,'vandila-production-v1','hotel_offer_supplement','blue-water-winter-2026-27-1-christmas-new-year-supplement-bb','hotel_offer_supplements',147,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(852,'vandila-production-v1','hotel_offer_supplement','blue-water-winter-2026-27-2-christmas-new-year-supplement-hb-fb-ai','hotel_offer_supplements',148,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(853,'vandila-production-v1','hotel_offer_supplement','blue-water-winter-2026-27-3-club-suite-supplement','hotel_offer_supplements',149,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(854,'vandila-production-v1','hotel_offer_supplement','blue-water-winter-2026-27-4-executive-suite-supplement','hotel_offer_supplements',150,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(855,'vandila-production-v1','hotel_offer_supplement','blue-water-winter-2026-27-5-presidential-suite-supplement','hotel_offer_supplements',151,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(856,'vandila-production-v1','hotel_offer','amaya-lake-summer-2026','hotel_offers',26,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(857,'vandila-production-v1','hotel_offer_rate','amaya-lake-summer-2026-amaya-lake-standard-villa-2026-05-01-half-board-single','hotel_offer_rates',418,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(858,'vandila-production-v1','hotel_offer_rate','amaya-lake-summer-2026-amaya-lake-standard-villa-2026-05-01-half-board-double','hotel_offer_rates',419,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(859,'vandila-production-v1','hotel_offer_rate','amaya-lake-summer-2026-amaya-lake-standard-villa-2026-05-01-half-board-triple','hotel_offer_rates',420,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(860,'vandila-production-v1','hotel_offer_rate','amaya-lake-summer-2026-amaya-lake-standard-villa-2026-07-01-half-board-single','hotel_offer_rates',421,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(861,'vandila-production-v1','hotel_offer_rate','amaya-lake-summer-2026-amaya-lake-standard-villa-2026-07-01-half-board-double','hotel_offer_rates',422,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(862,'vandila-production-v1','hotel_offer_rate','amaya-lake-summer-2026-amaya-lake-standard-villa-2026-07-01-half-board-triple','hotel_offer_rates',423,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(863,'vandila-production-v1','hotel_offer_rate','amaya-lake-summer-2026-amaya-lake-standard-villa-2026-09-01-half-board-single','hotel_offer_rates',424,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(864,'vandila-production-v1','hotel_offer_rate','amaya-lake-summer-2026-amaya-lake-standard-villa-2026-09-01-half-board-double','hotel_offer_rates',425,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(865,'vandila-production-v1','hotel_offer_rate','amaya-lake-summer-2026-amaya-lake-standard-villa-2026-09-01-half-board-triple','hotel_offer_rates',426,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(866,'vandila-production-v1','hotel_offer_supplement','amaya-lake-summer-2026-1-bed-and-breakfast-reduction','hotel_offer_supplements',152,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(867,'vandila-production-v1','hotel_offer_supplement','amaya-lake-summer-2026-2-lunch','hotel_offer_supplements',153,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(868,'vandila-production-v1','hotel_offer_supplement','amaya-lake-summer-2026-3-family-villa-supplement','hotel_offer_supplements',154,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(869,'vandila-production-v1','hotel_offer_supplement','amaya-lake-summer-2026-4-deluxe-villa-supplement','hotel_offer_supplements',155,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(870,'vandila-production-v1','hotel_offer_supplement','amaya-lake-summer-2026-5-signature-suite-supplement','hotel_offer_supplements',156,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(871,'vandila-production-v1','hotel_offer_supplement','amaya-lake-summer-2026-6-signature-family-suite-supplement','hotel_offer_supplements',157,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(872,'vandila-production-v1','hotel_offer_supplement','amaya-lake-summer-2026-7-deluxe-suite-with-plunge-pool-supplement','hotel_offer_supplements',158,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(873,'vandila-production-v1','hotel_offer_supplement','amaya-lake-summer-2026-8-extra-bed','hotel_offer_supplements',159,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(874,'vandila-production-v1','hotel_offer','amaya-lake-winter-2026-27','hotel_offers',27,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(875,'vandila-production-v1','hotel_offer_rate','amaya-lake-winter-2026-27-amaya-lake-standard-villa-2026-11-01-half-board-single','hotel_offer_rates',427,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(876,'vandila-production-v1','hotel_offer_rate','amaya-lake-winter-2026-27-amaya-lake-standard-villa-2026-11-01-half-board-double','hotel_offer_rates',428,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(877,'vandila-production-v1','hotel_offer_rate','amaya-lake-winter-2026-27-amaya-lake-standard-villa-2026-11-01-half-board-triple','hotel_offer_rates',429,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(878,'vandila-production-v1','hotel_offer_rate','amaya-lake-winter-2026-27-amaya-lake-standard-villa-2026-12-01-half-board-single','hotel_offer_rates',430,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(879,'vandila-production-v1','hotel_offer_rate','amaya-lake-winter-2026-27-amaya-lake-standard-villa-2026-12-01-half-board-double','hotel_offer_rates',431,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(880,'vandila-production-v1','hotel_offer_rate','amaya-lake-winter-2026-27-amaya-lake-standard-villa-2026-12-01-half-board-triple','hotel_offer_rates',432,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(881,'vandila-production-v1','hotel_offer_rate','amaya-lake-winter-2026-27-amaya-lake-standard-villa-2026-12-20-half-board-single','hotel_offer_rates',433,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(882,'vandila-production-v1','hotel_offer_rate','amaya-lake-winter-2026-27-amaya-lake-standard-villa-2026-12-20-half-board-double','hotel_offer_rates',434,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(883,'vandila-production-v1','hotel_offer_rate','amaya-lake-winter-2026-27-amaya-lake-standard-villa-2026-12-20-half-board-triple','hotel_offer_rates',435,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(884,'vandila-production-v1','hotel_offer_rate','amaya-lake-winter-2026-27-amaya-lake-standard-villa-2027-01-11-half-board-single','hotel_offer_rates',436,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(885,'vandila-production-v1','hotel_offer_rate','amaya-lake-winter-2026-27-amaya-lake-standard-villa-2027-01-11-half-board-double','hotel_offer_rates',437,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(886,'vandila-production-v1','hotel_offer_rate','amaya-lake-winter-2026-27-amaya-lake-standard-villa-2027-01-11-half-board-triple','hotel_offer_rates',438,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(887,'vandila-production-v1','hotel_offer_rate','amaya-lake-winter-2026-27-amaya-lake-standard-villa-2027-04-01-half-board-single','hotel_offer_rates',439,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(888,'vandila-production-v1','hotel_offer_rate','amaya-lake-winter-2026-27-amaya-lake-standard-villa-2027-04-01-half-board-double','hotel_offer_rates',440,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(889,'vandila-production-v1','hotel_offer_rate','amaya-lake-winter-2026-27-amaya-lake-standard-villa-2027-04-01-half-board-triple','hotel_offer_rates',441,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(890,'vandila-production-v1','hotel_offer_supplement','amaya-lake-winter-2026-27-1-family-villa-supplement','hotel_offer_supplements',160,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(891,'vandila-production-v1','hotel_offer_supplement','amaya-lake-winter-2026-27-2-deluxe-villa-supplement','hotel_offer_supplements',161,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(892,'vandila-production-v1','hotel_offer_supplement','amaya-lake-winter-2026-27-3-signature-suite-supplement','hotel_offer_supplements',162,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(893,'vandila-production-v1','hotel_offer_supplement','amaya-lake-winter-2026-27-4-signature-family-suite-supplement','hotel_offer_supplements',163,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(894,'vandila-production-v1','hotel_offer_supplement','amaya-lake-winter-2026-27-5-deluxe-suite-with-plunge-pool-supplement','hotel_offer_supplements',164,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(895,'vandila-production-v1','hotel_offer_supplement','amaya-lake-winter-2026-27-6-christmas-supplement','hotel_offer_supplements',165,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(896,'vandila-production-v1','hotel_offer_supplement','amaya-lake-winter-2026-27-7-new-year-supplement','hotel_offer_supplements',166,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(897,'vandila-production-v1','hotel_offer_supplement','amaya-lake-winter-2026-27-8-extra-bed','hotel_offer_supplements',167,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(898,'vandila-production-v1','hotel_offer','amaya-hills-summer-2026','hotel_offers',28,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(899,'vandila-production-v1','hotel_offer_rate','amaya-hills-summer-2026-amaya-hills-deluxe-2026-05-01-half-board-single','hotel_offer_rates',442,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(900,'vandila-production-v1','hotel_offer_rate','amaya-hills-summer-2026-amaya-hills-deluxe-2026-05-01-half-board-double','hotel_offer_rates',443,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(901,'vandila-production-v1','hotel_offer_rate','amaya-hills-summer-2026-amaya-hills-deluxe-2026-05-01-half-board-triple','hotel_offer_rates',444,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(902,'vandila-production-v1','hotel_offer_rate','amaya-hills-summer-2026-amaya-hills-deluxe-2026-07-01-half-board-single','hotel_offer_rates',445,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(903,'vandila-production-v1','hotel_offer_rate','amaya-hills-summer-2026-amaya-hills-deluxe-2026-07-01-half-board-double','hotel_offer_rates',446,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(904,'vandila-production-v1','hotel_offer_rate','amaya-hills-summer-2026-amaya-hills-deluxe-2026-07-01-half-board-triple','hotel_offer_rates',447,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(905,'vandila-production-v1','hotel_offer_rate','amaya-hills-summer-2026-amaya-hills-deluxe-2026-09-01-half-board-single','hotel_offer_rates',448,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(906,'vandila-production-v1','hotel_offer_rate','amaya-hills-summer-2026-amaya-hills-deluxe-2026-09-01-half-board-double','hotel_offer_rates',449,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(907,'vandila-production-v1','hotel_offer_rate','amaya-hills-summer-2026-amaya-hills-deluxe-2026-09-01-half-board-triple','hotel_offer_rates',450,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(908,'vandila-production-v1','hotel_offer_supplement','amaya-hills-summer-2026-1-premium-deluxe-supplement','hotel_offer_supplements',168,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(909,'vandila-production-v1','hotel_offer_supplement','amaya-hills-summer-2026-2-junior-mountain-view-suite-supplement','hotel_offer_supplements',169,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(910,'vandila-production-v1','hotel_offer_supplement','amaya-hills-summer-2026-3-family-mountain-view-suite-supplement','hotel_offer_supplements',170,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(911,'vandila-production-v1','hotel_offer_supplement','amaya-hills-summer-2026-4-extra-bed','hotel_offer_supplements',171,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(912,'vandila-production-v1','hotel_offer','amaya-hills-winter-2026-27','hotel_offers',29,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(913,'vandila-production-v1','hotel_offer_rate','amaya-hills-winter-2026-27-amaya-hills-deluxe-2026-11-01-half-board-single','hotel_offer_rates',451,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(914,'vandila-production-v1','hotel_offer_rate','amaya-hills-winter-2026-27-amaya-hills-deluxe-2026-11-01-half-board-double','hotel_offer_rates',452,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(915,'vandila-production-v1','hotel_offer_rate','amaya-hills-winter-2026-27-amaya-hills-deluxe-2026-11-01-half-board-triple','hotel_offer_rates',453,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(916,'vandila-production-v1','hotel_offer_rate','amaya-hills-winter-2026-27-amaya-hills-deluxe-2026-12-01-half-board-single','hotel_offer_rates',454,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(917,'vandila-production-v1','hotel_offer_rate','amaya-hills-winter-2026-27-amaya-hills-deluxe-2026-12-01-half-board-double','hotel_offer_rates',455,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(918,'vandila-production-v1','hotel_offer_rate','amaya-hills-winter-2026-27-amaya-hills-deluxe-2026-12-01-half-board-triple','hotel_offer_rates',456,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(919,'vandila-production-v1','hotel_offer_rate','amaya-hills-winter-2026-27-amaya-hills-deluxe-2026-12-20-half-board-single','hotel_offer_rates',457,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(920,'vandila-production-v1','hotel_offer_rate','amaya-hills-winter-2026-27-amaya-hills-deluxe-2026-12-20-half-board-double','hotel_offer_rates',458,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(921,'vandila-production-v1','hotel_offer_rate','amaya-hills-winter-2026-27-amaya-hills-deluxe-2026-12-20-half-board-triple','hotel_offer_rates',459,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(922,'vandila-production-v1','hotel_offer_rate','amaya-hills-winter-2026-27-amaya-hills-deluxe-2027-01-11-half-board-single','hotel_offer_rates',460,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(923,'vandila-production-v1','hotel_offer_rate','amaya-hills-winter-2026-27-amaya-hills-deluxe-2027-01-11-half-board-double','hotel_offer_rates',461,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(924,'vandila-production-v1','hotel_offer_rate','amaya-hills-winter-2026-27-amaya-hills-deluxe-2027-01-11-half-board-triple','hotel_offer_rates',462,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(925,'vandila-production-v1','hotel_offer_rate','amaya-hills-winter-2026-27-amaya-hills-deluxe-2027-04-01-half-board-single','hotel_offer_rates',463,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(926,'vandila-production-v1','hotel_offer_rate','amaya-hills-winter-2026-27-amaya-hills-deluxe-2027-04-01-half-board-double','hotel_offer_rates',464,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(927,'vandila-production-v1','hotel_offer_rate','amaya-hills-winter-2026-27-amaya-hills-deluxe-2027-04-01-half-board-triple','hotel_offer_rates',465,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(928,'vandila-production-v1','hotel_offer_supplement','amaya-hills-winter-2026-27-1-premium-deluxe-supplement','hotel_offer_supplements',172,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(929,'vandila-production-v1','hotel_offer_supplement','amaya-hills-winter-2026-27-2-junior-mountain-view-suite-supplement','hotel_offer_supplements',173,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(930,'vandila-production-v1','hotel_offer_supplement','amaya-hills-winter-2026-27-3-family-mountain-view-suite-supplement','hotel_offer_supplements',174,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(931,'vandila-production-v1','hotel_offer_supplement','amaya-hills-winter-2026-27-4-christmas-supplement','hotel_offer_supplements',175,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(932,'vandila-production-v1','hotel_offer_supplement','amaya-hills-winter-2026-27-5-new-year-supplement','hotel_offer_supplements',176,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(933,'vandila-production-v1','hotel_offer_supplement','amaya-hills-winter-2026-27-6-extra-bed','hotel_offer_supplements',177,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(934,'vandila-production-v1','hotel_offer','amaya-beach-summer-2026','hotel_offers',30,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(935,'vandila-production-v1','hotel_offer_rate','amaya-beach-summer-2026-amaya-beach-standard-2026-05-01-half-board-single','hotel_offer_rates',466,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(936,'vandila-production-v1','hotel_offer_rate','amaya-beach-summer-2026-amaya-beach-standard-2026-05-01-half-board-double','hotel_offer_rates',467,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(937,'vandila-production-v1','hotel_offer_rate','amaya-beach-summer-2026-amaya-beach-standard-2026-05-01-half-board-triple','hotel_offer_rates',468,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(938,'vandila-production-v1','hotel_offer_rate','amaya-beach-summer-2026-amaya-beach-standard-2026-07-01-half-board-single','hotel_offer_rates',469,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(939,'vandila-production-v1','hotel_offer_rate','amaya-beach-summer-2026-amaya-beach-standard-2026-07-01-half-board-double','hotel_offer_rates',470,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(940,'vandila-production-v1','hotel_offer_rate','amaya-beach-summer-2026-amaya-beach-standard-2026-07-01-half-board-triple','hotel_offer_rates',471,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(941,'vandila-production-v1','hotel_offer_rate','amaya-beach-summer-2026-amaya-beach-standard-2026-09-01-half-board-single','hotel_offer_rates',472,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(942,'vandila-production-v1','hotel_offer_rate','amaya-beach-summer-2026-amaya-beach-standard-2026-09-01-half-board-double','hotel_offer_rates',473,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(943,'vandila-production-v1','hotel_offer_rate','amaya-beach-summer-2026-amaya-beach-standard-2026-09-01-half-board-triple','hotel_offer_rates',474,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(944,'vandila-production-v1','hotel_offer_supplement','amaya-beach-summer-2026-1-bed-and-breakfast-reduction','hotel_offer_supplements',178,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(945,'vandila-production-v1','hotel_offer_supplement','amaya-beach-summer-2026-2-lunch','hotel_offer_supplements',179,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(946,'vandila-production-v1','hotel_offer_supplement','amaya-beach-summer-2026-3-deluxe-room-supplement','hotel_offer_supplements',180,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(947,'vandila-production-v1','hotel_offer_supplement','amaya-beach-summer-2026-4-premium-deluxe-supplement','hotel_offer_supplements',181,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(948,'vandila-production-v1','hotel_offer_supplement','amaya-beach-summer-2026-5-premium-deluxe-suite-supplement','hotel_offer_supplements',182,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(949,'vandila-production-v1','hotel_offer_supplement','amaya-beach-summer-2026-6-premium-family-residence-suite-supplement','hotel_offer_supplements',183,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(950,'vandila-production-v1','hotel_offer_supplement','amaya-beach-summer-2026-7-executive-suite-supplement','hotel_offer_supplements',184,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(951,'vandila-production-v1','hotel_offer_supplement','amaya-beach-summer-2026-8-extra-bed','hotel_offer_supplements',185,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(952,'vandila-production-v1','hotel_offer','amaya-beach-winter-2026-27','hotel_offers',31,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(953,'vandila-production-v1','hotel_offer_rate','amaya-beach-winter-2026-27-amaya-beach-standard-2026-11-01-half-board-single','hotel_offer_rates',475,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(954,'vandila-production-v1','hotel_offer_rate','amaya-beach-winter-2026-27-amaya-beach-standard-2026-11-01-half-board-double','hotel_offer_rates',476,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(955,'vandila-production-v1','hotel_offer_rate','amaya-beach-winter-2026-27-amaya-beach-standard-2026-11-01-half-board-triple','hotel_offer_rates',477,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(956,'vandila-production-v1','hotel_offer_supplement','amaya-beach-winter-2026-27-1-deluxe-room-supplement','hotel_offer_supplements',186,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(957,'vandila-production-v1','hotel_offer_supplement','amaya-beach-winter-2026-27-2-premium-deluxe-supplement','hotel_offer_supplements',187,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(958,'vandila-production-v1','hotel_offer_supplement','amaya-beach-winter-2026-27-3-premium-deluxe-suite-supplement','hotel_offer_supplements',188,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(959,'vandila-production-v1','hotel_offer_supplement','amaya-beach-winter-2026-27-4-premium-family-residence-suite-supplement','hotel_offer_supplements',189,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(960,'vandila-production-v1','hotel_offer_supplement','amaya-beach-winter-2026-27-5-executive-suite-supplement','hotel_offer_supplements',190,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(961,'vandila-production-v1','hotel_offer_supplement','amaya-beach-winter-2026-27-6-christmas-supplement','hotel_offer_supplements',191,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(962,'vandila-production-v1','hotel_offer_supplement','amaya-beach-winter-2026-27-7-new-year-supplement','hotel_offer_supplements',192,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(963,'vandila-production-v1','hotel_offer_supplement','amaya-beach-winter-2026-27-8-extra-bed','hotel_offer_supplements',193,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(964,'vandila-production-v1','hotel_offer','fairview-2026-27','hotel_offers',32,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(965,'vandila-production-v1','hotel_offer_rate','fairview-2026-27-fairview-standard-2026-11-01-bed-&-breakfast-single','hotel_offer_rates',478,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(966,'vandila-production-v1','hotel_offer_rate','fairview-2026-27-fairview-standard-2026-11-01-bed-&-breakfast-double','hotel_offer_rates',479,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(967,'vandila-production-v1','hotel_offer_rate','fairview-2026-27-fairview-standard-2026-11-01-bed-&-breakfast-triple','hotel_offer_rates',480,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(968,'vandila-production-v1','hotel_offer_supplement','fairview-2026-27-1-dinner','hotel_offer_supplements',194,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(969,'vandila-production-v1','hotel_offer_supplement','fairview-2026-27-2-additional-breakfast','hotel_offer_supplements',195,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(970,'vandila-production-v1','hotel_offer_supplement','fairview-2026-27-3-extra-bed','hotel_offer_supplements',196,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(971,'vandila-production-v1','hotel_offer_supplement','fairview-2026-27-4-child-breakfast','hotel_offer_supplements',197,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(972,'vandila-production-v1','hotel_offer','royal-palms-winter-2026-27','hotel_offers',33,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(973,'vandila-production-v1','hotel_offer_rate','royal-palms-winter-2026-27-royal-palms-standard-2026-11-01-bed-&-breakfast-single','hotel_offer_rates',481,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(974,'vandila-production-v1','hotel_offer_rate','royal-palms-winter-2026-27-royal-palms-standard-2026-11-01-bed-&-breakfast-double','hotel_offer_rates',482,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(975,'vandila-production-v1','hotel_offer_rate','royal-palms-winter-2026-27-royal-palms-standard-2026-11-01-bed-&-breakfast-triple','hotel_offer_rates',483,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(976,'vandila-production-v1','hotel_offer_rate','royal-palms-winter-2026-27-royal-palms-standard-2026-12-24-bed-&-breakfast-single','hotel_offer_rates',484,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(977,'vandila-production-v1','hotel_offer_rate','royal-palms-winter-2026-27-royal-palms-standard-2026-12-24-bed-&-breakfast-double','hotel_offer_rates',485,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(978,'vandila-production-v1','hotel_offer_rate','royal-palms-winter-2026-27-royal-palms-standard-2026-12-24-bed-&-breakfast-triple','hotel_offer_rates',486,2,'2026-07-16 12:01:28','2026-07-16 12:23:35'),(979,'vandila-production-v1','hotel_offer_rate','royal-palms-winter-2026-27-royal-palms-standard-2026-12-30-bed-&-breakfast-single','hotel_offer_rates',487,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(980,'vandila-production-v1','hotel_offer_rate','royal-palms-winter-2026-27-royal-palms-standard-2026-12-30-bed-&-breakfast-double','hotel_offer_rates',488,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(981,'vandila-production-v1','hotel_offer_rate','royal-palms-winter-2026-27-royal-palms-standard-2026-12-30-bed-&-breakfast-triple','hotel_offer_rates',489,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(982,'vandila-production-v1','hotel_offer_rate','royal-palms-winter-2026-27-royal-palms-standard-2027-01-08-bed-&-breakfast-single','hotel_offer_rates',490,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(983,'vandila-production-v1','hotel_offer_rate','royal-palms-winter-2026-27-royal-palms-standard-2027-01-08-bed-&-breakfast-double','hotel_offer_rates',491,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(984,'vandila-production-v1','hotel_offer_rate','royal-palms-winter-2026-27-royal-palms-standard-2027-01-08-bed-&-breakfast-triple','hotel_offer_rates',492,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(985,'vandila-production-v1','hotel_offer_rate','royal-palms-winter-2026-27-royal-palms-standard-2027-04-01-bed-&-breakfast-single','hotel_offer_rates',493,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(986,'vandila-production-v1','hotel_offer_rate','royal-palms-winter-2026-27-royal-palms-standard-2027-04-01-bed-&-breakfast-double','hotel_offer_rates',494,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(987,'vandila-production-v1','hotel_offer_rate','royal-palms-winter-2026-27-royal-palms-standard-2027-04-01-bed-&-breakfast-triple','hotel_offer_rates',495,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(988,'vandila-production-v1','hotel_offer_supplement','royal-palms-winter-2026-27-1-breakfast','hotel_offer_supplements',198,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(989,'vandila-production-v1','hotel_offer_supplement','royal-palms-winter-2026-27-2-lunch','hotel_offer_supplements',199,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(990,'vandila-production-v1','hotel_offer_supplement','royal-palms-winter-2026-27-3-dinner','hotel_offer_supplements',200,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(991,'vandila-production-v1','hotel_offer_supplement','royal-palms-winter-2026-27-4-all-inclusive','hotel_offer_supplements',201,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(992,'vandila-production-v1','hotel_offer_supplement','royal-palms-winter-2026-27-5-junior-suite-supplement','hotel_offer_supplements',202,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(993,'vandila-production-v1','hotel_offer_supplement','royal-palms-winter-2026-27-6-studio-penthouse-supplement','hotel_offer_supplements',203,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(994,'vandila-production-v1','hotel_offer_supplement','royal-palms-winter-2026-27-7-royal-rajasthan-suite-supplement','hotel_offer_supplements',204,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(995,'vandila-production-v1','hotel_offer','tangerine-winter-2026-27','hotel_offers',34,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(996,'vandila-production-v1','hotel_offer_rate','tangerine-winter-2026-27-tangerine-standard-2026-11-01-bed-&-breakfast-single','hotel_offer_rates',496,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(997,'vandila-production-v1','hotel_offer_rate','tangerine-winter-2026-27-tangerine-standard-2026-11-01-bed-&-breakfast-double','hotel_offer_rates',497,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(998,'vandila-production-v1','hotel_offer_rate','tangerine-winter-2026-27-tangerine-standard-2026-11-01-bed-&-breakfast-triple','hotel_offer_rates',498,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(999,'vandila-production-v1','hotel_offer_rate','tangerine-winter-2026-27-tangerine-standard-2026-12-24-bed-&-breakfast-single','hotel_offer_rates',499,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1000,'vandila-production-v1','hotel_offer_rate','tangerine-winter-2026-27-tangerine-standard-2026-12-24-bed-&-breakfast-double','hotel_offer_rates',500,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1001,'vandila-production-v1','hotel_offer_rate','tangerine-winter-2026-27-tangerine-standard-2026-12-24-bed-&-breakfast-triple','hotel_offer_rates',501,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1002,'vandila-production-v1','hotel_offer_rate','tangerine-winter-2026-27-tangerine-standard-2026-12-30-bed-&-breakfast-single','hotel_offer_rates',502,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1003,'vandila-production-v1','hotel_offer_rate','tangerine-winter-2026-27-tangerine-standard-2026-12-30-bed-&-breakfast-double','hotel_offer_rates',503,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1004,'vandila-production-v1','hotel_offer_rate','tangerine-winter-2026-27-tangerine-standard-2026-12-30-bed-&-breakfast-triple','hotel_offer_rates',504,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1005,'vandila-production-v1','hotel_offer_rate','tangerine-winter-2026-27-tangerine-standard-2027-01-08-bed-&-breakfast-single','hotel_offer_rates',505,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1006,'vandila-production-v1','hotel_offer_rate','tangerine-winter-2026-27-tangerine-standard-2027-01-08-bed-&-breakfast-double','hotel_offer_rates',506,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1007,'vandila-production-v1','hotel_offer_rate','tangerine-winter-2026-27-tangerine-standard-2027-01-08-bed-&-breakfast-triple','hotel_offer_rates',507,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1008,'vandila-production-v1','hotel_offer_rate','tangerine-winter-2026-27-tangerine-standard-2027-04-01-bed-&-breakfast-single','hotel_offer_rates',508,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1009,'vandila-production-v1','hotel_offer_rate','tangerine-winter-2026-27-tangerine-standard-2027-04-01-bed-&-breakfast-double','hotel_offer_rates',509,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1010,'vandila-production-v1','hotel_offer_rate','tangerine-winter-2026-27-tangerine-standard-2027-04-01-bed-&-breakfast-triple','hotel_offer_rates',510,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1011,'vandila-production-v1','hotel_offer_supplement','tangerine-winter-2026-27-1-breakfast','hotel_offer_supplements',205,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1012,'vandila-production-v1','hotel_offer_supplement','tangerine-winter-2026-27-2-lunch','hotel_offer_supplements',206,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1013,'vandila-production-v1','hotel_offer_supplement','tangerine-winter-2026-27-3-dinner','hotel_offer_supplements',207,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1014,'vandila-production-v1','hotel_offer_supplement','tangerine-winter-2026-27-4-all-inclusive','hotel_offer_supplements',208,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1015,'vandila-production-v1','hotel_offer_supplement','tangerine-winter-2026-27-5-deluxe-room-supplement','hotel_offer_supplements',209,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1016,'vandila-production-v1','hotel_offer_supplement','tangerine-winter-2026-27-6-junior-suite-supplement','hotel_offer_supplements',210,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1017,'vandila-production-v1','hotel_offer_supplement','tangerine-winter-2026-27-7-executive-suite-supplement','hotel_offer_supplements',211,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1018,'vandila-production-v1','hotel_offer_supplement','tangerine-winter-2026-27-8-luxury-suite-supplement','hotel_offer_supplements',212,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1019,'vandila-production-v1','tour','cultural-triangle-essentials','tours',13,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1020,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:cultural-triangle-essentials:2:amaya-lake-dambulla','tour_hotel_options',232,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1021,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:cultural-triangle-essentials:3:water-garden-sigiriya','tour_hotel_options',233,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1022,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:cultural-triangle-essentials:5:amaya-hills-kandy','tour_hotel_options',234,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1023,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:cultural-triangle-essentials:6:fairview-hotel-colombo','tour_hotel_options',235,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1024,'vandila-production-v1','tour','grand-heritage-island-route','tours',14,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1025,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:grand-heritage-island-route:3:water-garden-sigiriya','tour_hotel_options',236,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1026,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:grand-heritage-island-route:5:amaya-lake-dambulla','tour_hotel_options',237,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1027,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:grand-heritage-island-route:6:amaya-hills-kandy','tour_hotel_options',238,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1028,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:grand-heritage-island-route:7:grand-hotel-nuwara-eliya','tour_hotel_options',239,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1029,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:grand-heritage-island-route:9:fairview-hotel-colombo','tour_hotel_options',240,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1030,'vandila-production-v1','tour','hill-country-rail-and-tea','tours',15,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1031,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:hill-country-rail-and-tea:1:amaya-hills-kandy','tour_hotel_options',241,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1032,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:hill-country-rail-and-tea:2:grand-hotel-nuwara-eliya','tour_hotel_options',242,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1033,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:hill-country-rail-and-tea:6:fairview-hotel-colombo','tour_hotel_options',243,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1034,'vandila-production-v1','tour','tea-country-and-southern-fort','tours',16,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1035,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:tea-country-and-southern-fort:2:amaya-hills-kandy','tour_hotel_options',244,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1036,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:tea-country-and-southern-fort:3:grand-hotel-nuwara-eliya','tour_hotel_options',245,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1037,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:tea-country-and-southern-fort:7:fairview-hotel-colombo','tour_hotel_options',246,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1038,'vandila-production-v1','tour','southern-wildlife-and-coast','tours',17,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1039,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:southern-wildlife-and-coast:1:fairview-hotel-colombo','tour_hotel_options',247,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1040,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:southern-wildlife-and-coast:7:fairview-hotel-colombo','tour_hotel_options',248,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1041,'vandila-production-v1','tour','rainforest-and-birding-trail','tours',18,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1042,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:rainforest-and-birding-trail:1:fairview-hotel-colombo','tour_hotel_options',249,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1043,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:rainforest-and-birding-trail:7:fairview-hotel-colombo','tour_hotel_options',250,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1044,'vandila-production-v1','tour','south-coast-beach-journey','tours',19,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1045,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:south-coast-beach-journey:1:the-blue-water-hotel-spa','tour_hotel_options',251,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1046,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:south-coast-beach-journey:8:fairview-hotel-colombo','tour_hotel_options',252,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1047,'vandila-production-v1','tour','east-coast-cultural-beaches','tours',20,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1048,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:east-coast-cultural-beaches:1:water-garden-sigiriya','tour_hotel_options',253,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1049,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:east-coast-cultural-beaches:2:water-garden-sigiriya','tour_hotel_options',254,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1050,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:east-coast-cultural-beaches:4:nilaveli-beach-hotel','tour_hotel_options',255,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1051,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:east-coast-cultural-beaches:5:nilaveli-beach-hotel','tour_hotel_options',256,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1052,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:east-coast-cultural-beaches:6:amaya-beach-pasikudah','tour_hotel_options',257,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1053,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:east-coast-cultural-beaches:7:amaya-beach-pasikudah','tour_hotel_options',258,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1054,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:east-coast-cultural-beaches:8:fairview-hotel-colombo','tour_hotel_options',259,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1055,'vandila-production-v1','tour','two-coast-surf-adventure','tours',21,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1056,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:two-coast-surf-adventure:1:fairview-hotel-colombo','tour_hotel_options',260,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1057,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:two-coast-surf-adventure:8:fairview-hotel-colombo','tour_hotel_options',261,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1058,'vandila-production-v1','tour','northern-peninsula-discovery','tours',22,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1059,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:northern-peninsula-discovery:7:water-garden-sigiriya','tour_hotel_options',262,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1060,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:northern-peninsula-discovery:8:fairview-hotel-colombo','tour_hotel_options',263,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1061,'vandila-production-v1','tour','family-island-discovery','tours',23,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1062,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:family-island-discovery:2:amaya-lake-dambulla','tour_hotel_options',264,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1063,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:family-island-discovery:3:water-garden-sigiriya','tour_hotel_options',265,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1064,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:family-island-discovery:5:amaya-hills-kandy','tour_hotel_options',266,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1065,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:family-island-discovery:8:fairview-hotel-colombo','tour_hotel_options',267,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1066,'vandila-production-v1','tour','highland-coast-honeymoon','tours',24,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1067,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:highland-coast-honeymoon:1:the-blue-water-hotel-spa','tour_hotel_options',268,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1068,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:highland-coast-honeymoon:2:amaya-hills-kandy','tour_hotel_options',269,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1069,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:highland-coast-honeymoon:3:grand-hotel-nuwara-eliya','tour_hotel_options',270,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1070,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:highland-coast-honeymoon:8:fairview-hotel-colombo','tour_hotel_options',271,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1071,'vandila-production-v1','tour','signature-villas-and-estates','tours',25,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1072,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:signature-villas-and-estates:1:the-blue-water-hotel-spa','tour_hotel_options',272,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1073,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:signature-villas-and-estates:2:glenross-living','tour_hotel_options',273,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1074,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:signature-villas-and-estates:3:water-garden-sigiriya','tour_hotel_options',274,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1075,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:signature-villas-and-estates:4:water-garden-sigiriya','tour_hotel_options',275,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1076,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:signature-villas-and-estates:5:amaya-hills-kandy','tour_hotel_options',276,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1077,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:signature-villas-and-estates:6:grand-hotel-nuwara-eliya','tour_hotel_options',277,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1078,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:signature-villas-and-estates:7:fairview-hotel-colombo','tour_hotel_options',278,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1079,'vandila-production-v1','tour','west-coast-wellness-retreat','tours',26,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1080,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:west-coast-wellness-retreat:1:the-blue-water-hotel-spa','tour_hotel_options',279,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1081,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:west-coast-wellness-retreat:2:the-blue-water-hotel-spa','tour_hotel_options',280,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1082,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:west-coast-wellness-retreat:3:glenross-living','tour_hotel_options',281,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1083,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:west-coast-wellness-retreat:4:glenross-living','tour_hotel_options',282,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1084,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:west-coast-wellness-retreat:7:fairview-hotel-colombo','tour_hotel_options',283,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1085,'vandila-production-v1','tour','colombo-stopover-three-days','tours',27,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1086,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:colombo-stopover-three-days:2:fairview-hotel-colombo','tour_hotel_options',284,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1087,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:colombo-stopover-three-days:3:the-blue-water-hotel-spa','tour_hotel_options',285,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1088,'vandila-production-v1','tour','east-coast-family-escape','tours',28,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1089,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:east-coast-family-escape:1:amaya-lake-dambulla','tour_hotel_options',286,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1090,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:east-coast-family-escape:2:water-garden-sigiriya','tour_hotel_options',287,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1091,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:east-coast-family-escape:4:nilaveli-beach-hotel','tour_hotel_options',288,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1092,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:east-coast-family-escape:5:nilaveli-beach-hotel','tour_hotel_options',289,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1093,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:east-coast-family-escape:6:amaya-beach-pasikudah','tour_hotel_options',290,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1094,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:east-coast-family-escape:7:amaya-beach-pasikudah','tour_hotel_options',291,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1095,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:east-coast-family-escape:8:fairview-hotel-colombo','tour_hotel_options',292,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1096,'vandila-production-v1','tour','ancient-capitals-loop','tours',29,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1097,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:ancient-capitals-loop:4:water-garden-sigiriya','tour_hotel_options',293,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1098,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:ancient-capitals-loop:5:amaya-lake-dambulla','tour_hotel_options',294,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1099,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:ancient-capitals-loop:6:amaya-hills-kandy','tour_hotel_options',295,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1100,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:ancient-capitals-loop:7:fairview-hotel-colombo','tour_hotel_options',296,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1101,'vandila-production-v1','tour','sri-lanka-photography-journey','tours',30,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1102,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:sri-lanka-photography-journey:1:fairview-hotel-colombo','tour_hotel_options',297,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1103,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:sri-lanka-photography-journey:2:water-garden-sigiriya','tour_hotel_options',298,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1104,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:sri-lanka-photography-journey:4:amaya-hills-kandy','tour_hotel_options',299,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1105,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:sri-lanka-photography-journey:5:grand-hotel-nuwara-eliya','tour_hotel_options',300,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1106,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:sri-lanka-photography-journey:8:fairview-hotel-colombo','tour_hotel_options',301,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1107,'vandila-production-v1','tour','highland-adventure-trail','tours',31,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1108,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:highland-adventure-trail:2:grand-hotel-nuwara-eliya','tour_hotel_options',302,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1109,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:highland-adventure-trail:7:fairview-hotel-colombo','tour_hotel_options',303,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1110,'vandila-production-v1','tour','island-highlights-fourteen-days','tours',32,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1111,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:island-highlights-fourteen-days:3:water-garden-sigiriya','tour_hotel_options',304,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1112,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:island-highlights-fourteen-days:5:amaya-hills-kandy','tour_hotel_options',305,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1113,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:island-highlights-fourteen-days:6:grand-hotel-nuwara-eliya','tour_hotel_options',306,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1114,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:island-highlights-fourteen-days:14:fairview-hotel-colombo','tour_hotel_options',307,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1115,'vandila-production-v1','tour','kalpitiya-wilpattu-northwest','tours',33,2,'2026-07-16 12:01:28','2026-07-16 12:23:36'),(1116,'vandila-production-v1','tour_hotel_option','vandila-production-v1:hotel-option:kalpitiya-wilpattu-northwest:6:fairview-hotel-colombo','tour_hotel_options',308,2,'2026-07-16 12:01:28','2026-07-16 12:23:36');
/*!40000 ALTER TABLE `seeded_entities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `site_settings`
--

DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `site_settings` (
  `setting_key` varchar(120) NOT NULL,
  `setting_value` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `site_settings`
--

LOCK TABLES `site_settings` WRITE;
/*!40000 ALTER TABLE `site_settings` DISABLE KEYS */;
INSERT INTO `site_settings` VALUES ('experience_approval_required','1','2026-07-16 03:29:38');
/*!40000 ALTER TABLE `site_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `source_documents`
--

DROP TABLE IF EXISTS `source_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `source_documents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `document_key` varchar(80) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `relative_path` varchar(500) NOT NULL,
  `file_size_bytes` bigint(20) unsigned NOT NULL,
  `page_count` int(10) unsigned NOT NULL,
  `content_sha256` char(64) NOT NULL,
  `normalized_text_sha256` char(64) DEFAULT NULL,
  `document_date` date DEFAULT NULL,
  `validity_start` date DEFAULT NULL,
  `validity_end` date DEFAULT NULL,
  `extraction_method` varchar(120) NOT NULL,
  `processing_status` enum('Successfully processed','Partially processed','Duplicate','Unsupported','Failed') NOT NULL,
  `verification_status` enum('pending','visually_verified','manual_review') NOT NULL DEFAULT 'pending',
  `extraction_notes` text DEFAULT NULL,
  `imported_at` datetime NOT NULL,
  `import_batch_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_source_documents_key` (`document_key`),
  UNIQUE KEY `uq_source_documents_hash` (`content_sha256`),
  KEY `fk_source_documents_batch` (`import_batch_id`),
  CONSTRAINT `fk_source_documents_batch` FOREIGN KEY (`import_batch_id`) REFERENCES `seed_import_batches` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `source_documents`
--

LOCK TABLES `source_documents` WRITE;
/*!40000 ALTER TABLE `source_documents` DISABLE KEYS */;
INSERT INTO `source_documents` VALUES (14,'pdf_01','DMC rate sheet for Summer 26 - Water Garden Sigiriya.pdf','DMC rate sheet for Summer 26 - Water Garden Sigiriya.pdf',997569,7,'b5cc08abdb73cd7367d04f697bd2abd0dc88426e131f4cabbd23ab213ac29760','cb6611187d96f6ff827d3f21ac6266a7ebbea5e66407773d47a62c4b5a5b0019',NULL,'2026-05-01','2026-10-31','pdfplumber text/table extraction plus full-page visual verification','Successfully processed','visually_verified','Visually verified. Rate-table year labels conflict with contract validity; affected rows retained inactive for review. Hotel: Water Garden Sigiriya; location: Sigiriya; offer: Summer 2026.','2026-07-16 17:53:35',2),(15,'pdf_02','DMC rate sheet for Winter 26.27 - Water Garden Sigiriya.pdf','DMC rate sheet for Winter 26.27 - Water Garden Sigiriya.pdf',1021900,8,'5867075c203639eb95b7a30701e8bc91b6f2d38bb2424e0dcbb778509f11e84e','2c4b75d5a965b35c02d955f2992fa14a0db5f3de98201d71ae72131896b8ff4f',NULL,'2026-11-01','2027-04-30','pdfplumber text/table extraction plus full-page visual verification','Successfully processed','visually_verified','Visually verified on all eight pages. Hotel: Water Garden Sigiriya; location: Sigiriya; offer: Winter 2026/27.','2026-07-16 17:53:35',2),(16,'pdf_03','DMC_Rate_Sheet_for_Summer_26_&_Winter_26_27_Glenross_Living.pdf','DMC_Rate_Sheet_for_Summer_26_&_Winter_26_27_Glenross_Living.pdf',1185855,8,'0649de54dab7b63003ba2631ccf0b059c55ea19e38294945998ded9715c22198','6488638e973b1a47f3d1fc5af55eb606058a42ec86401915ef07e5d84f9ac554',NULL,'2026-05-01','2027-04-30','pdfplumber text/table extraction plus full-page visual verification','Successfully processed','visually_verified','Visually verified on all eight pages. Hotel: Glenross Living; location: Neboda; offer: 2026/27 Contract.','2026-07-16 17:53:35',2),(17,'pdf_04','DMC_Rate_Sheet_for_Summer_27_&_Winter_27_28_Glenross_Living.pdf','DMC_Rate_Sheet_for_Summer_27_&_Winter_27_28_Glenross_Living.pdf',1186151,8,'0abe6f9351f5fdafc68bba477c0571a0ec4894e8d3aee6bb2202cc2078c4479a','ce0793deff73e644c9d02afd2089df83faf9f5532cb6223c164a906b51e20009',NULL,'2027-05-01','2028-04-30','pdfplumber text/table extraction plus full-page visual verification','Successfully processed','visually_verified','Visually verified on all eight pages. Hotel: Glenross Living; location: Neboda; offer: 2027/28 Contract.','2026-07-16 17:53:35',2),(18,'pdf_05','Grand Hotel - Winter 26-27 and summer 2027.pdf','Grand Hotel - Winter 26-27 and summer 2027.pdf',803037,2,'9be15215b8867a0ff89164689977135a91087d426ff689b036271c6f71d87fc3','3d0f1cc729536599aa424ef1974b1969647b80e3545cfbaf6b2a5f7bece14a73','2026-02-16','2026-11-01','2027-10-31','visual transcription from rendered pages; text-layer cross-check','Successfully processed','visually_verified','Scanned two-page letter; manually transcribed after visual verification. Hotel: The Grand Hotel Nuwara Eliya; location: Nuwara Eliya; offer: Winter 2026/27 & Summer 2027.','2026-07-16 17:53:35',2),(19,'pdf_06','Nilaveli winter 26,-27.pdf','Nilaveli winter 26,-27.pdf',1061765,3,'e6fdfe0d74d1ce572aac1ba695253290aa9480a8b20d19e07c678dec07d0d3d4','c0febf3880a2fddf138c2da7165027496a45e3188627e194865e8130296a4279','2026-05-19','2026-11-01','2027-04-30','visual transcription from rendered pages; text-layer cross-check','Successfully processed','visually_verified','Scanned three-page letter; manually transcribed after visual verification. Hotel: Nilaveli Beach Hotel; location: Nilaveli; offer: Winter 2026/27.','2026-07-16 17:53:35',2),(20,'pdf_07','Summer_2026_ALL_MARKET_DMC_CONTRACT_THE_BLUE_WATER_HOTEL_&_SPA.pdf','Summer_2026_ALL_MARKET_DMC_CONTRACT_THE_BLUE_WATER_HOTEL_&_SPA.pdf',531704,8,'d683a752e63b1327d533c80923d43ea9cbb6ea88a97e69a74fc0dbbad9164e30','5b9e2d4d983c7d163ab23916b0ee54ea6978c628a5e06dd15e8fd8ab7416351f',NULL,'2026-05-01','2026-10-31','pdfplumber text/table extraction plus full-page visual verification','Successfully processed','visually_verified','Visually verified on all eight pages. Hotel: The Blue Water Hotel & Spa; location: Wadduwa; offer: Summer 2026.','2026-07-16 17:53:35',2),(21,'pdf_08','Vandila Tours - Summer.pdf','Vandila Tours - Summer.pdf',321622,3,'7b8b6a4b67b7d27b6dc53af29843a2593f05550f7333d7e5ad566e18ed6dd69c','1fbd401b3e0d9d331dc4153f93c3aa07e9608cdfbd362c6e69549892b9c73113','2026-07-10','2026-05-01','2026-10-31','pdfplumber text/table extraction plus full-page visual verification','Successfully processed','visually_verified','Visually verified on all three pages. Hotel: Amaya Lake, Amaya Hills, Amaya Beach; location: Dambulla, Kandy, Pasikudah; offer: Summer 2026.','2026-07-16 17:53:35',2),(22,'pdf_09','Vandila Tours - Winter.pdf','Vandila Tours - Winter.pdf',310277,4,'853cbcfc44b016d6e1ddfef2f9dad2032748d8cbdcaa633c017a77eb33f9b313','e9e94b8388652c1f28ccf5a47d241aa908c9bf54e0e36fa075b9ad753f635204','2026-07-10','2026-11-01','2027-04-30','pdfplumber text/table extraction plus full-page visual verification','Successfully processed','visually_verified','Subject line says Winter 2025/26 but issue date, validity and tables say 2026/27; imported pending review. Hotel: Amaya Lake, Amaya Hills, Amaya Beach; location: Dambulla, Kandy, Pasikudah; offer: Winter 2026/27.','2026-07-16 17:53:35',2),(23,'pdf_10','winter 26-27 All Market rates - Fairview Hotel.pdf','winter 26-27 All Market rates - Fairview Hotel.pdf',245776,1,'bec7cf39806175d971d1353ef4f2c469266479f53c7c91ff68c7ff62f61df195','47514ba2a91ef8f8c6baff1c19dde4ecd3c924dc4d16d28e43defdb162065511','2026-03-17','2026-11-01','2027-10-31','pdfplumber text/table extraction plus full-page visual verification','Successfully processed','visually_verified','Single page visually verified. Hotel: Fairview Hotel Colombo; location: Colombo; offer: Winter 2026/27 & Summer 2027.','2026-07-16 17:53:35',2),(24,'pdf_11','winter 26-27 All Market rates - Royal Palms Beach Hotel.pdf','winter 26-27 All Market rates - Royal Palms Beach Hotel.pdf',340146,1,'ba933bcc176b5aab6ae4ff8cdf5d68c4aa9006532eaa1db23579cc56fc5ec380','0a87cc9b076bdd535671aabfa8ab430fddd4265f03e5b6e447dfe608c2d5de56','2026-03-16','2026-11-01','2027-04-30','pdfplumber text/table extraction plus full-page visual verification','Successfully processed','visually_verified','Single page visually verified. Hotel: Royal Palms Beach Hotel; location: Kalutara; offer: Winter 2026/27.','2026-07-16 17:53:35',2),(25,'pdf_12','winter 26-27 All Market rates - TangerineBeach Hotel.pdf','winter 26-27 All Market rates - TangerineBeach Hotel.pdf',346486,1,'5679f66dfc20f54c59bbeed32840673f03f48eabb2b5a26f8983445131dc5201','76d8e069a5b4855cc6e261392d61feabdac970ae7f49d51bec587d54dc3b667a','2026-03-16','2026-11-01','2027-04-30','pdfplumber text/table extraction plus full-page visual verification','Successfully processed','visually_verified','Single page visually verified. Hotel: Tangerine Beach Hotel; location: Kalutara; offer: Winter 2026/27.','2026-07-16 17:53:35',2),(26,'pdf_13','Winter_2026_2027_ALL_MARKET_DMC_CONTRACT_THE_BLUE_WATER_HOTEL_&.pdf','Winter_2026_2027_ALL_MARKET_DMC_CONTRACT_THE_BLUE_WATER_HOTEL_&.pdf',630674,9,'e451a34484e3399bf5c2e307feeef7d36e5bf04755f112514640d6745348700a','3b4e7134c804493733988fee1d4d162336de9fe1ba58a878b1fcb71b506dd31f',NULL,'2026-11-01','2027-04-30','pdfplumber text/table extraction plus full-page visual verification','Successfully processed','visually_verified','Visually verified on all nine pages. Hotel: The Blue Water Hotel & Spa; location: Wadduwa; offer: Winter 2026/27.','2026-07-16 17:53:35',2);
/*!40000 ALTER TABLE `source_documents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `review_text` text NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `status` enum('PENDING','APPROVED') DEFAULT 'PENDING',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `client_id` (`client_id`),
  CONSTRAINT `testimonials_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tour_categories`
--

DROP TABLE IF EXISTS `tour_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tour_categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `icon_class` varchar(80) NOT NULL DEFAULT 'fa-map-marked-alt',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tour_categories_name` (`name`),
  UNIQUE KEY `uq_tour_categories_slug` (`slug`),
  KEY `idx_tour_categories_public` (`is_active`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tour_categories`
--

LOCK TABLES `tour_categories` WRITE;
/*!40000 ALTER TABLE `tour_categories` DISABLE KEYS */;
INSERT INTO `tour_categories` VALUES (1,'Adventure','adventure','fas fa-mountain',10,1,'2026-07-17 11:35:55','2026-07-17 11:35:55'),(2,'Wildlife','wildlife','fas fa-paw',20,1,'2026-07-17 11:35:55','2026-07-17 11:35:55'),(3,'Culture','culture','fas fa-landmark',30,1,'2026-07-17 11:35:55','2026-07-17 11:35:55'),(4,'Luxury','luxury','fas fa-gem',40,1,'2026-07-17 11:35:55','2026-07-17 11:35:55'),(5,'Family','family','fas fa-users',50,1,'2026-07-17 11:35:55','2026-07-17 11:35:55'),(6,'Beach','beach','fas fa-umbrella-beach',60,1,'2026-07-17 11:35:55','2026-07-17 11:35:55'),(7,'Cultural','cultural','fas fa-map-marked-alt',70,1,'2026-07-17 11:35:55','2026-07-17 11:35:55');
/*!40000 ALTER TABLE `tour_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tour_destinations`
--

DROP TABLE IF EXISTS `tour_destinations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tour_destinations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tour_id` int(11) NOT NULL,
  `destination_id` int(11) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `tour_id` (`tour_id`),
  KEY `destination_id` (`destination_id`),
  CONSTRAINT `tour_destinations_ibfk_1` FOREIGN KEY (`tour_id`) REFERENCES `tours` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tour_destinations_ibfk_2` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tour_destinations`
--

LOCK TABLES `tour_destinations` WRITE;
/*!40000 ALTER TABLE `tour_destinations` DISABLE KEYS */;
/*!40000 ALTER TABLE `tour_destinations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tour_destinations_link`
--

DROP TABLE IF EXISTS `tour_destinations_link`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tour_destinations_link` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tour_id` int(11) NOT NULL,
  `destination_id` int(11) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `tour_id` (`tour_id`),
  KEY `destination_id` (`destination_id`),
  CONSTRAINT `tour_destinations_link_ibfk_1` FOREIGN KEY (`tour_id`) REFERENCES `tours` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tour_destinations_link_ibfk_2` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=552 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tour_destinations_link`
--

LOCK TABLES `tour_destinations_link` WRITE;
/*!40000 ALTER TABLE `tour_destinations_link` DISABLE KEYS */;
INSERT INTO `tour_destinations_link` VALUES (488,26,48,0,'2026-07-16 12:23:36'),(489,26,70,1,'2026-07-16 12:23:36'),(490,26,46,2,'2026-07-16 12:23:36'),(492,26,42,4,'2026-07-16 12:23:36'),(493,27,43,0,'2026-07-16 12:23:36'),(494,27,42,1,'2026-07-16 12:23:36'),(495,27,48,2,'2026-07-16 12:23:36'),(496,28,54,0,'2026-07-16 12:23:36'),(498,28,58,2,'2026-07-16 12:23:36'),(499,28,59,3,'2026-07-16 12:23:36'),(500,28,60,4,'2026-07-16 12:23:36'),(501,28,42,5,'2026-07-16 12:23:36'),(502,29,43,0,'2026-07-16 12:23:36'),(503,29,57,1,'2026-07-16 12:23:36'),(504,29,56,2,'2026-07-16 12:23:36'),(506,29,54,4,'2026-07-16 12:23:36'),(508,29,42,6,'2026-07-16 12:23:36'),(509,30,42,0,'2026-07-16 12:23:36'),(511,30,56,2,'2026-07-16 12:23:36'),(513,30,53,4,'2026-07-16 12:23:36'),(516,31,66,0,'2026-07-16 12:23:36'),(517,31,53,1,'2026-07-16 12:23:36'),(518,31,68,2,'2026-07-16 12:23:36'),(519,31,52,3,'2026-07-16 12:23:36'),(521,31,51,5,'2026-07-16 12:23:36'),(522,31,42,6,'2026-07-16 12:23:36'),(523,32,43,0,'2026-07-16 12:23:36'),(524,32,57,1,'2026-07-16 12:23:36'),(526,32,56,3,'2026-07-16 12:23:36'),(528,32,53,5,'2026-07-16 12:23:36'),(530,32,50,7,'2026-07-16 12:23:36'),(534,32,46,11,'2026-07-16 12:23:36'),(535,32,42,12,'2026-07-16 12:23:36'),(536,33,43,0,'2026-07-16 12:23:36'),(537,33,63,1,'2026-07-16 12:23:36'),(538,33,64,2,'2026-07-16 12:23:36'),(539,33,57,3,'2026-07-16 12:23:36'),(540,33,42,4,'2026-07-16 12:23:36');
/*!40000 ALTER TABLE `tour_destinations_link` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tour_hotel_options`
--

DROP TABLE IF EXISTS `tour_hotel_options`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tour_hotel_options` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tour_id` int(11) NOT NULL,
  `tour_place_id` int(11) DEFAULT NULL,
  `destination_id` int(11) DEFAULT NULL,
  `hotel_id` int(11) NOT NULL,
  `room_id` int(11) DEFAULT NULL,
  `day_number` int(11) DEFAULT NULL,
  `nights` int(11) NOT NULL DEFAULT 1,
  `meal_plan` varchar(100) DEFAULT NULL,
  `hotel_offer_rate_id` bigint(20) unsigned DEFAULT NULL,
  `contract_rate` decimal(12,2) DEFAULT NULL,
  `contract_currency` char(3) DEFAULT NULL,
  `validity_start` date DEFAULT NULL,
  `validity_end` date DEFAULT NULL,
  `seed_key` varchar(190) DEFAULT NULL,
  `option_label` varchar(255) DEFAULT NULL,
  `tier` enum('premium','gold','silver','custom') DEFAULT 'gold',
  `sort_order` int(11) DEFAULT 0,
  `is_default` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tour_hotel_options_seed_key` (`seed_key`),
  KEY `tour_id` (`tour_id`),
  KEY `hotel_id` (`hotel_id`),
  KEY `room_id` (`room_id`),
  KEY `fk_tour_hotel_options_dest` (`destination_id`),
  KEY `fk_tour_hotel_options_offer_rate` (`hotel_offer_rate_id`),
  CONSTRAINT `fk_tour_hotel_options_dest` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_tour_hotel_options_offer_rate` FOREIGN KEY (`hotel_offer_rate_id`) REFERENCES `hotel_offer_rates` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tour_hotel_options_ibfk_1` FOREIGN KEY (`tour_id`) REFERENCES `tours` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tour_hotel_options_ibfk_2` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tour_hotel_options_ibfk_3` FOREIGN KEY (`room_id`) REFERENCES `hotel_rooms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tour_hotel_options_ibfk_4` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tour_hotel_options`
--

LOCK TABLES `tour_hotel_options` WRITE;
/*!40000 ALTER TABLE `tour_hotel_options` DISABLE KEYS */;
/*!40000 ALTER TABLE `tour_hotel_options` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tour_places`
--

DROP TABLE IF EXISTS `tour_places`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tour_places` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tour_id` int(11) NOT NULL,
  `destination_id` int(11) DEFAULT NULL,
  `place_id` int(11) DEFAULT NULL,
  `place_name` varchar(255) NOT NULL,
  `place_type` enum('visit','activity','viewpoint','temple','beach','wildlife','cultural','food','hotel','other') DEFAULT 'visit',
  `short_description` text DEFAULT NULL,
  `full_description` text DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `day_number` int(11) DEFAULT 1,
  `nights` int(11) NOT NULL DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `estimated_duration` varchar(100) DEFAULT NULL,
  `main_image` varchar(255) DEFAULT NULL,
  `gallery_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery_images`)),
  `activities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`activities`)),
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `tour_id` (`tour_id`),
  KEY `destination_id` (`destination_id`),
  KEY `place_id` (`place_id`),
  CONSTRAINT `tour_places_ibfk_1` FOREIGN KEY (`tour_id`) REFERENCES `tours` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tour_places_ibfk_2` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tour_places_ibfk_3` FOREIGN KEY (`place_id`) REFERENCES `places` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tour_places`
--

LOCK TABLES `tour_places` WRITE;
/*!40000 ALTER TABLE `tour_places` DISABLE KEYS */;
/*!40000 ALTER TABLE `tour_places` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tour_reviews`
--

DROP TABLE IF EXISTS `tour_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tour_reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tour_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_tour_review` (`user_id`,`tour_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tour_reviews`
--

LOCK TABLES `tour_reviews` WRITE;
/*!40000 ALTER TABLE `tour_reviews` DISABLE KEYS */;
/*!40000 ALTER TABLE `tour_reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tours`
--

DROP TABLE IF EXISTS `tours`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tours` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(190) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `currency` char(3) NOT NULL DEFAULT 'LKR',
  `pricing_status` enum('confirmed','estimated_inactive','quote_required') NOT NULL DEFAULT 'confirmed',
  `child_price` decimal(10,2) DEFAULT NULL,
  `child_price_same_as_adult` tinyint(1) DEFAULT 1,
  `special_offer` varchar(255) DEFAULT NULL,
  `group_size` varchar(100) DEFAULT NULL,
  `start_end_location` varchar(255) DEFAULT NULL,
  `transport` varchar(255) DEFAULT NULL,
  `best_time_to_visit` varchar(255) DEFAULT NULL,
  `duration` varchar(100) DEFAULT NULL,
  `nights` varchar(80) DEFAULT NULL,
  `overview` text DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `gallery_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery_images`)),
  `highlights` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`highlights`)),
  `itinerary` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`itinerary`)),
  `inclusions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`inclusions`)),
  `exclusions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`exclusions`)),
  `important_info` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`important_info`)),
  `feature_points` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`feature_points`)),
  `reviews_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`reviews_json`)),
  `legal_notes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`legal_notes`)),
  `category` varchar(100) DEFAULT NULL,
  `category_id` int(10) unsigned DEFAULT NULL,
  `tour_type` varchar(120) DEFAULT NULL,
  `badge_label` varchar(80) DEFAULT NULL,
  `publication_status` enum('draft','published','archived') NOT NULL DEFAULT 'published',
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_description` varchar(500) DEFAULT NULL,
  `seo_keywords` varchar(500) DEFAULT NULL,
  `seed_key` varchar(190) DEFAULT NULL,
  `seeded_at` datetime DEFAULT NULL,
  `is_popular` tinyint(1) DEFAULT 0,
  `is_best_seller` tinyint(1) DEFAULT 0,
  `default_pickup_location` varchar(255) DEFAULT NULL,
  `fixed_dates` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`fixed_dates`)),
  `whatsapp_number` varchar(50) DEFAULT NULL,
  `wechat_id` varchar(100) DEFAULT NULL,
  `whatsapp_qr` varchar(255) DEFAULT NULL,
  `wechat_qr` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tours_slug` (`slug`),
  UNIQUE KEY `uq_tours_seed_key` (`seed_key`),
  KEY `idx_tours_category_id` (`category_id`),
  CONSTRAINT `fk_tours_category` FOREIGN KEY (`category_id`) REFERENCES `tour_categories` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tours`
--

LOCK TABLES `tours` WRITE;
/*!40000 ALTER TABLE `tours` DISABLE KEYS */;
/*!40000 ALTER TABLE `tours` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(50) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('CLIENT','ADMIN') DEFAULT 'CLIENT',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `oauth_provider` varchar(50) DEFAULT NULL,
  `oauth_uid` varchar(100) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `status` enum('ACTIVE','DISABLED') NOT NULL DEFAULT 'ACTIVE',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin','admin@vandilatours.com','0771234567','Sri Lanka','$2y$10$VizdtHCoykqbqm4VLpqqruZe8HRgv0KKq83NgQsTFPkdTFOApeDue','ADMIN','2026-07-17 11:35:46',NULL,NULL,NULL,'ACTIVE');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlists`
--

DROP TABLE IF EXISTS `wishlists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wishlists` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `tour_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_tour` (`user_id`,`tour_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlists`
--

LOCK TABLES `wishlists` WRITE;
/*!40000 ALTER TABLE `wishlists` DISABLE KEYS */;
/*!40000 ALTER TABLE `wishlists` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'vandila_tours_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-07-20 10:25:03
