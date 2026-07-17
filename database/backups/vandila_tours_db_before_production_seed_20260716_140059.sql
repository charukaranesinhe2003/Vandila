-- Vandila Tours local backup created 2026-07-16T14:00:59+02:00
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `bookings`;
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `bookings` (`id`,`booking_ref`,`client_id`,`quote_id`,`tour_id`,`tour_name`,`travel_date`,`adults`,`children`,`total_guests`,`pickup_location`,`pickup_time`,`emergency_contact`,`special_requests`,`total_price`,`payment_status`,`booking_status`,`created_at`,`updated_at`) VALUES ('1','JT-2026-0001','2',NULL,NULL,'Sri Lanka Wildlife Safari','2026-08-15','1','0','1',NULL,NULL,NULL,NULL,'0.00','Paid','Confirmed','2026-06-15 10:30:00','2026-07-16 08:59:39');
INSERT INTO `bookings` (`id`,`booking_ref`,`client_id`,`quote_id`,`tour_id`,`tour_name`,`travel_date`,`adults`,`children`,`total_guests`,`pickup_location`,`pickup_time`,`emergency_contact`,`special_requests`,`total_price`,`payment_status`,`booking_status`,`created_at`,`updated_at`) VALUES ('2','JT-2026-0002','3',NULL,NULL,'Tropical Paradise Retreat','2026-09-01','1','0','1',NULL,NULL,NULL,NULL,'0.00','Partial','Pending','2026-06-20 14:45:00','2026-07-16 08:59:39');
INSERT INTO `bookings` (`id`,`booking_ref`,`client_id`,`quote_id`,`tour_id`,`tour_name`,`travel_date`,`adults`,`children`,`total_guests`,`pickup_location`,`pickup_time`,`emergency_contact`,`special_requests`,`total_price`,`payment_status`,`booking_status`,`created_at`,`updated_at`) VALUES ('3','JT-2026-0003','4',NULL,NULL,'Golden Triangle Tour - India','2026-10-10','1','0','1',NULL,NULL,NULL,NULL,'0.00','Pending','Pending','2026-06-25 09:15:00','2026-07-16 08:59:39');
INSERT INTO `bookings` (`id`,`booking_ref`,`client_id`,`quote_id`,`tour_id`,`tour_name`,`travel_date`,`adults`,`children`,`total_guests`,`pickup_location`,`pickup_time`,`emergency_contact`,`special_requests`,`total_price`,`payment_status`,`booking_status`,`created_at`,`updated_at`) VALUES ('4','JT-2026-0004','5',NULL,NULL,'Himalayan Trekking Adventure','2025-11-10','1','0','1',NULL,NULL,NULL,NULL,'0.00','Paid','Confirmed','2025-08-12 11:00:00','2026-07-16 08:59:39');
INSERT INTO `bookings` (`id`,`booking_ref`,`client_id`,`quote_id`,`tour_id`,`tour_name`,`travel_date`,`adults`,`children`,`total_guests`,`pickup_location`,`pickup_time`,`emergency_contact`,`special_requests`,`total_price`,`payment_status`,`booking_status`,`created_at`,`updated_at`) VALUES ('5','JT-2026-0005','9',NULL,NULL,'Singapore City Explorer','2026-12-10','1','0','1',NULL,NULL,NULL,NULL,'0.00','Paid','Confirmed','2026-07-01 16:20:00','2026-07-16 08:59:39');
INSERT INTO `bookings` (`id`,`booking_ref`,`client_id`,`quote_id`,`tour_id`,`tour_name`,`travel_date`,`adults`,`children`,`total_guests`,`pickup_location`,`pickup_time`,`emergency_contact`,`special_requests`,`total_price`,`payment_status`,`booking_status`,`created_at`,`updated_at`) VALUES ('6','JT-2026-0006','9',NULL,NULL,'India Cricket Tour 2026','2026-03-15','1','0','1',NULL,NULL,NULL,NULL,'0.00','Paid','Confirmed','2025-12-10 10:00:00','2026-07-16 08:59:39');

DROP TABLE IF EXISTS `client_experience_photos`;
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


DROP TABLE IF EXISTS `client_experiences`;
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `client_experiences` (`id`,`slug`,`full_name`,`email`,`phone`,`country`,`destination`,`trip_date`,`rating`,`title`,`story`,`highlight`,`trip_type`,`photo_path`,`status`,`is_featured`,`moderation_note`,`consent_given`,`privacy_consent`,`ip_hash`,`approved_at`,`published_at`,`created_at`,`updated_at`) VALUES ('1',NULL,'Nore Respe','demo4@vandilatours.com',NULL,'Sri Lanka','Kandy','2026-03-25','5','Kandy Temple Visit','A memorable visit to the Temple of the Sacred Tooth Relic, filled with history, devotion, and warm local hospitality.',NULL,'Cultural Trip','assets/images/srilanka.jpg','APPROVED','0',NULL,'1','1',NULL,NULL,NULL,'2026-07-16 08:59:55','2026-07-16 08:59:55');
INSERT INTO `client_experiences` (`id`,`slug`,`full_name`,`email`,`phone`,`country`,`destination`,`trip_date`,`rating`,`title`,`story`,`highlight`,`trip_type`,`photo_path`,`status`,`is_featured`,`moderation_note`,`consent_given`,`privacy_consent`,`ip_hash`,`approved_at`,`published_at`,`created_at`,`updated_at`) VALUES ('2',NULL,'Auth Kitry','demo5@vandilatours.com',NULL,'Australia','Arugam Bay','2026-04-02','5','Arugam Bay Surf Trip was Epic','Catching waves and exploring the coastline on an unforgettable solo trip.',NULL,'Solo Trip','assets/images/contact-lighthouse-hero.png','APPROVED','0',NULL,'1','1',NULL,NULL,NULL,'2026-07-16 08:59:55','2026-07-16 08:59:55');
INSERT INTO `client_experiences` (`id`,`slug`,`full_name`,`email`,`phone`,`country`,`destination`,`trip_date`,`rating`,`title`,`story`,`highlight`,`trip_type`,`photo_path`,`status`,`is_featured`,`moderation_note`,`consent_given`,`privacy_consent`,`ip_hash`,`approved_at`,`published_at`,`created_at`,`updated_at`) VALUES ('3',NULL,'Tie Taps','demo6@vandilatours.com',NULL,'France','Ella','2026-04-15','5','Ella Hiking and Tea Gardens','Exploring the hills, tea estates, and a scenic train journey through the heart of the country.',NULL,'Couple Holiday','assets/images/summary-train.jpg','APPROVED','0',NULL,'1','1',NULL,NULL,NULL,'2026-07-16 08:59:55','2026-07-16 08:59:55');
INSERT INTO `client_experiences` (`id`,`slug`,`full_name`,`email`,`phone`,`country`,`destination`,`trip_date`,`rating`,`title`,`story`,`highlight`,`trip_type`,`photo_path`,`status`,`is_featured`,`moderation_note`,`consent_given`,`privacy_consent`,`ip_hash`,`approved_at`,`published_at`,`created_at`,`updated_at`) VALUES ('4',NULL,'Sophie Trip','demo7@vandilatours.com',NULL,'United Kingdom','Sigiriya','2026-05-01','5','Sunrise at Sigiriya — A Moment to Never Forget','The climb before sunrise was magical. The view made every step worth it.',NULL,'Solo Trip','assets/images/about.jpg','FEATURED','1',NULL,'1','1',NULL,'2026-07-16 09:03:42','2026-07-16 09:03:42','2026-07-16 08:59:55','2026-07-16 09:03:42');
INSERT INTO `client_experiences` (`id`,`slug`,`full_name`,`email`,`phone`,`country`,`destination`,`trip_date`,`rating`,`title`,`story`,`highlight`,`trip_type`,`photo_path`,`status`,`is_featured`,`moderation_note`,`consent_given`,`privacy_consent`,`ip_hash`,`approved_at`,`published_at`,`created_at`,`updated_at`) VALUES ('5',NULL,'Sean Midality','demo8@vandilatours.com',NULL,'Germany','Local Market','2026-05-09','5','A Colorful Morning at the Local Market','A morning with local flavors, smiles, spices, and stories that made Sri Lanka feel like home.',NULL,'Food Trip','assets/images/train-photo.png','FEATURED','1',NULL,'1','1',NULL,'2026-07-16 09:03:41','2026-07-16 09:03:41','2026-07-16 08:59:55','2026-07-16 09:03:41');

DROP TABLE IF EXISTS `contact_messages`;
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


DROP TABLE IF EXISTS `currency_rates`;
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `currency_rates` (`id`,`base_currency`,`rates_json`,`fetched_at`,`source`,`created_at`,`updated_at`) VALUES ('1','LKR','{\"LKR\":1,\"USD\":0.002975,\"EUR\":0.0026,\"GBP\":0.00221,\"AUD\":0.004257,\"CAD\":0.004183,\"INR\":0.285925,\"CNY\":0.020125,\"JPY\":0.482389,\"CHF\":0.002404}','2026-07-16 09:00:18','https://open.er-api.com/v6/latest/LKR','2026-07-16 09:00:18','2026-07-16 09:00:18');

DROP TABLE IF EXISTS `custom_tour_requests`;
CREATE TABLE `custom_tour_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `destination` varchar(255) NOT NULL,
  `route` varchar(255) DEFAULT NULL,
  `tour_category` varchar(100) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `duration_days` int(11) NOT NULL,
  `adults` int(11) NOT NULL,
  `children` int(11) NOT NULL,
  `hotel_category` varchar(100) DEFAULT NULL,
  `room_type` varchar(100) DEFAULT NULL,
  `transport_preference` varchar(100) DEFAULT NULL,
  `meal_plan` varchar(100) DEFAULT NULL,
  `preferred_language` varchar(50) DEFAULT NULL,
  `pickup_location` varchar(255) DEFAULT NULL,
  `activities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`activities`)),
  `budget_min` decimal(10,2) DEFAULT NULL,
  `budget_max` decimal(10,2) DEFAULT NULL,
  `special_requests` text DEFAULT NULL,
  `uploaded_document` varchar(255) DEFAULT NULL,
  `status` enum('PENDING_REVIEW','QUOTE_DRAFTED','AWAITING_CONFIRMATION','CONFIRMED') DEFAULT 'PENDING_REVIEW',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `client_id` (`client_id`),
  CONSTRAINT `custom_tour_requests_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `custom_tour_requests` (`id`,`client_id`,`destination`,`route`,`tour_category`,`start_date`,`end_date`,`duration_days`,`adults`,`children`,`hotel_category`,`room_type`,`transport_preference`,`meal_plan`,`preferred_language`,`pickup_location`,`activities`,`budget_min`,`budget_max`,`special_requests`,`uploaded_document`,`status`,`created_at`) VALUES ('1','2','Sri Lanka','Cultural Triangle','Family','2026-08-10','2026-08-20','10','2','2','4 Star','Double','Private Car','Half Board','English','CMB Airport',NULL,NULL,NULL,NULL,NULL,'CONFIRMED','2026-07-16 08:59:39');
INSERT INTO `custom_tour_requests` (`id`,`client_id`,`destination`,`route`,`tour_category`,`start_date`,`end_date`,`duration_days`,`adults`,`children`,`hotel_category`,`room_type`,`transport_preference`,`meal_plan`,`preferred_language`,`pickup_location`,`activities`,`budget_min`,`budget_max`,`special_requests`,`uploaded_document`,`status`,`created_at`) VALUES ('2','3','Maldives','Male to Resort','Honeymoon','2026-09-01','2026-09-05','4','2','0','5 Star Luxury','Water Villa','Speedboat','All Inclusive','English','MLE Airport',NULL,NULL,NULL,NULL,NULL,'QUOTE_DRAFTED','2026-07-16 08:59:39');
INSERT INTO `custom_tour_requests` (`id`,`client_id`,`destination`,`route`,`tour_category`,`start_date`,`end_date`,`duration_days`,`adults`,`children`,`hotel_category`,`room_type`,`transport_preference`,`meal_plan`,`preferred_language`,`pickup_location`,`activities`,`budget_min`,`budget_max`,`special_requests`,`uploaded_document`,`status`,`created_at`) VALUES ('3','4','India','Golden Triangle','Cultural','2026-10-15','2026-10-22','7','4','0','3 Star','Twin','Minivan','Bed & Breakfast','English','DEL Airport',NULL,NULL,NULL,NULL,NULL,'PENDING_REVIEW','2026-07-16 08:59:39');
INSERT INTO `custom_tour_requests` (`id`,`client_id`,`destination`,`route`,`tour_category`,`start_date`,`end_date`,`duration_days`,`adults`,`children`,`hotel_category`,`room_type`,`transport_preference`,`meal_plan`,`preferred_language`,`pickup_location`,`activities`,`budget_min`,`budget_max`,`special_requests`,`uploaded_document`,`status`,`created_at`) VALUES ('4','5','Nepal','Everest Base Camp','Adventure','2026-11-05','2026-11-20','15','1','0','Budget','Single','Domestic Flight & Trek','Full Board','German','KTM Airport',NULL,NULL,NULL,NULL,NULL,'AWAITING_CONFIRMATION','2026-07-16 08:59:39');
INSERT INTO `custom_tour_requests` (`id`,`client_id`,`destination`,`route`,`tour_category`,`start_date`,`end_date`,`duration_days`,`adults`,`children`,`hotel_category`,`room_type`,`transport_preference`,`meal_plan`,`preferred_language`,`pickup_location`,`activities`,`budget_min`,`budget_max`,`special_requests`,`uploaded_document`,`status`,`created_at`) VALUES ('5','9','Singapore','City & Sentosa','Family','2026-12-10','2026-12-15','5','2','1','4 Star','Family Room','Private Transfer','Breakfast Only','English','SIN Airport',NULL,NULL,NULL,NULL,NULL,'CONFIRMED','2026-07-16 08:59:39');

DROP TABLE IF EXISTS `destination_photos`;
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
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('1','7','Sigiriya Rock Fortress','Central Province','A signature Vandila moment from this destination.','assets/images/home.webp','0.72','1','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('2','7','Scenic Journey','Central Province','Landscapes and local life captured on the route.','assets/images/home-vertical.webp','1.48','2','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('3','7','Local Highlights','Central Province','Culture, nature and everyday beauty in one frame.','assets/images/srilanka.jpg','1.35','3','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('4','7','Golden Hour','Central Province','Soft evening light across a memorable Sri Lanka scene.','assets/images/summary-train.jpg','1.55','4','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('5','7','Hidden Viewpoint','Central Province','A quiet stop chosen by the Vandila local team.','assets/images/home.webp','1.15','5','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('6','8','Nine Arch Bridge','Ella','A signature Vandila moment from this destination.','assets/images/summary-train.jpg','0.72','1','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('7','8','Scenic Journey','Ella','Landscapes and local life captured on the route.','assets/images/train-photo.png','1.48','2','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('8','8','Local Highlights','Ella','Culture, nature and everyday beauty in one frame.','assets/images/home.webp','1.35','3','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('9','8','Golden Hour','Ella','Soft evening light across a memorable Sri Lanka scene.','assets/images/home-vertical.webp','1.55','4','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('10','8','Hidden Viewpoint','Ella','A quiet stop chosen by the Vandila local team.','assets/images/summary-train.jpg','1.15','5','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('11','9','Temple of the Tooth','Kandy','A signature Vandila moment from this destination.','assets/images/srilanka.jpg','0.72','1','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('12','9','Scenic Journey','Kandy','Landscapes and local life captured on the route.','assets/images/home.webp','1.48','2','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('13','9','Local Highlights','Kandy','Culture, nature and everyday beauty in one frame.','assets/images/home-vertical.webp','1.35','3','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('14','9','Golden Hour','Kandy','Soft evening light across a memorable Sri Lanka scene.','assets/images/summary-train.jpg','1.55','4','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('15','9','Hidden Viewpoint','Kandy','A quiet stop chosen by the Vandila local team.','assets/images/srilanka.jpg','1.15','5','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('16','10','Galle Lighthouse','Galle Fort','A signature Vandila moment from this destination.','assets/images/contact-lighthouse-hero.png','0.72','1','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('17','10','Scenic Journey','Galle Fort','Landscapes and local life captured on the route.','assets/images/srilanka.jpg','1.48','2','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('18','10','Local Highlights','Galle Fort','Culture, nature and everyday beauty in one frame.','assets/images/home-vertical.webp','1.35','3','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('19','10','Golden Hour','Galle Fort','Soft evening light across a memorable Sri Lanka scene.','assets/images/home.webp','1.55','4','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('20','10','Hidden Viewpoint','Galle Fort','A quiet stop chosen by the Vandila local team.','assets/images/contact-lighthouse-hero.png','1.15','5','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('21','11','Mirissa Beach','Southern Coast','A signature Vandila moment from this destination.','assets/images/destinations/maldives.jpg','0.72','1','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('22','11','Scenic Journey','Southern Coast','Landscapes and local life captured on the route.','assets/images/contact-lighthouse-hero.png','1.48','2','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('23','11','Local Highlights','Southern Coast','Culture, nature and everyday beauty in one frame.','assets/images/home-vertical.webp','1.35','3','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('24','11','Golden Hour','Southern Coast','Soft evening light across a memorable Sri Lanka scene.','assets/images/home.webp','1.55','4','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('25','11','Hidden Viewpoint','Southern Coast','A quiet stop chosen by the Vandila local team.','assets/images/destinations/maldives.jpg','1.15','5','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('26','12','Yala Wildlife Safari','Yala National Park','A signature Vandila moment from this destination.','assets/images/tours/srilanka.jpg','0.72','1','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('27','12','Scenic Journey','Yala National Park','Landscapes and local life captured on the route.','assets/images/dashboard-hero-new.png','1.48','2','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('28','12','Local Highlights','Yala National Park','Culture, nature and everyday beauty in one frame.','assets/images/home-vertical.webp','1.35','3','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('29','12','Golden Hour','Yala National Park','Soft evening light across a memorable Sri Lanka scene.','assets/images/contact-lighthouse-hero.png','1.55','4','2026-07-16 08:59:46');
INSERT INTO `destination_photos` (`id`,`destination_id`,`name`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('30','12','Hidden Viewpoint','Yala National Park','A quiet stop chosen by the Vandila local team.','assets/images/tours/srilanka.jpg','1.15','5','2026-07-16 08:59:46');

DROP TABLE IF EXISTS `destination_tours`;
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
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `destination_tours` (`id`,`destination_id`,`title`,`category`,`duration`,`route`,`description`,`price_label`,`cover_image`,`sort_order`,`created_at`) VALUES ('1','7','Sigiriya Signature Trail','Culture','1 Day','Sigiriya','A carefully paced introduction with local stories, scenic stops and trusted Vandila support.','LKR 24,500','assets/images/home.webp','1','2026-07-16 08:59:46');
INSERT INTO `destination_tours` (`id`,`destination_id`,`title`,`category`,`duration`,`route`,`description`,`price_label`,`cover_image`,`sort_order`,`created_at`) VALUES ('2','7','Sigiriya Explorer','Adventure','2 Days','Sigiriya - Local Villages','Go deeper with handpicked highlights, relaxed timing and authentic local experiences.','LKR 42,000','assets/images/srilanka.jpg','2','2026-07-16 08:59:46');
INSERT INTO `destination_tours` (`id`,`destination_id`,`title`,`category`,`duration`,`route`,`description`,`price_label`,`cover_image`,`sort_order`,`created_at`) VALUES ('3','7','Sigiriya Memory Escape','Family','3 Days','Sigiriya - Scenic Route','A comfortable private journey designed for families, couples and first-time visitors.','LKR 58,000','assets/images/summary-train.jpg','3','2026-07-16 08:59:46');
INSERT INTO `destination_tours` (`id`,`destination_id`,`title`,`category`,`duration`,`route`,`description`,`price_label`,`cover_image`,`sort_order`,`created_at`) VALUES ('4','8','Ella Signature Trail','Culture','1 Day','Ella','A carefully paced introduction with local stories, scenic stops and trusted Vandila support.','LKR 31,500','assets/images/summary-train.jpg','1','2026-07-16 08:59:46');
INSERT INTO `destination_tours` (`id`,`destination_id`,`title`,`category`,`duration`,`route`,`description`,`price_label`,`cover_image`,`sort_order`,`created_at`) VALUES ('5','8','Ella Explorer','Adventure','2 Days','Ella - Local Villages','Go deeper with handpicked highlights, relaxed timing and authentic local experiences.','LKR 42,000','assets/images/train-photo.png','2','2026-07-16 08:59:46');
INSERT INTO `destination_tours` (`id`,`destination_id`,`title`,`category`,`duration`,`route`,`description`,`price_label`,`cover_image`,`sort_order`,`created_at`) VALUES ('6','8','Ella Memory Escape','Family','3 Days','Ella - Scenic Route','A comfortable private journey designed for families, couples and first-time visitors.','LKR 58,000','assets/images/home.webp','3','2026-07-16 08:59:46');
INSERT INTO `destination_tours` (`id`,`destination_id`,`title`,`category`,`duration`,`route`,`description`,`price_label`,`cover_image`,`sort_order`,`created_at`) VALUES ('7','9','Kandy Signature Trail','Culture','1 Day','Kandy','A carefully paced introduction with local stories, scenic stops and trusted Vandila support.','LKR 28,000','assets/images/srilanka.jpg','1','2026-07-16 08:59:46');
INSERT INTO `destination_tours` (`id`,`destination_id`,`title`,`category`,`duration`,`route`,`description`,`price_label`,`cover_image`,`sort_order`,`created_at`) VALUES ('8','9','Kandy Explorer','Adventure','2 Days','Kandy - Local Villages','Go deeper with handpicked highlights, relaxed timing and authentic local experiences.','LKR 42,000','assets/images/home.webp','2','2026-07-16 08:59:46');
INSERT INTO `destination_tours` (`id`,`destination_id`,`title`,`category`,`duration`,`route`,`description`,`price_label`,`cover_image`,`sort_order`,`created_at`) VALUES ('9','9','Kandy Memory Escape','Family','3 Days','Kandy - Scenic Route','A comfortable private journey designed for families, couples and first-time visitors.','LKR 58,000','assets/images/summary-train.jpg','3','2026-07-16 08:59:46');
INSERT INTO `destination_tours` (`id`,`destination_id`,`title`,`category`,`duration`,`route`,`description`,`price_label`,`cover_image`,`sort_order`,`created_at`) VALUES ('10','10','Galle Signature Trail','Culture','1 Day','Galle','A carefully paced introduction with local stories, scenic stops and trusted Vandila support.','LKR 29,500','assets/images/contact-lighthouse-hero.png','1','2026-07-16 08:59:46');
INSERT INTO `destination_tours` (`id`,`destination_id`,`title`,`category`,`duration`,`route`,`description`,`price_label`,`cover_image`,`sort_order`,`created_at`) VALUES ('11','10','Galle Explorer','Adventure','2 Days','Galle - Local Villages','Go deeper with handpicked highlights, relaxed timing and authentic local experiences.','LKR 42,000','assets/images/srilanka.jpg','2','2026-07-16 08:59:46');
INSERT INTO `destination_tours` (`id`,`destination_id`,`title`,`category`,`duration`,`route`,`description`,`price_label`,`cover_image`,`sort_order`,`created_at`) VALUES ('12','10','Galle Memory Escape','Family','3 Days','Galle - Scenic Route','A comfortable private journey designed for families, couples and first-time visitors.','LKR 58,000','assets/images/home-vertical.webp','3','2026-07-16 08:59:46');
INSERT INTO `destination_tours` (`id`,`destination_id`,`title`,`category`,`duration`,`route`,`description`,`price_label`,`cover_image`,`sort_order`,`created_at`) VALUES ('13','11','Mirissa Signature Trail','Culture','1 Day','Mirissa','A carefully paced introduction with local stories, scenic stops and trusted Vandila support.','LKR 33,500','assets/images/destinations/maldives.jpg','1','2026-07-16 08:59:46');
INSERT INTO `destination_tours` (`id`,`destination_id`,`title`,`category`,`duration`,`route`,`description`,`price_label`,`cover_image`,`sort_order`,`created_at`) VALUES ('14','11','Mirissa Explorer','Adventure','2 Days','Mirissa - Local Villages','Go deeper with handpicked highlights, relaxed timing and authentic local experiences.','LKR 42,000','assets/images/contact-lighthouse-hero.png','2','2026-07-16 08:59:46');
INSERT INTO `destination_tours` (`id`,`destination_id`,`title`,`category`,`duration`,`route`,`description`,`price_label`,`cover_image`,`sort_order`,`created_at`) VALUES ('15','11','Mirissa Memory Escape','Family','3 Days','Mirissa - Scenic Route','A comfortable private journey designed for families, couples and first-time visitors.','LKR 58,000','assets/images/home-vertical.webp','3','2026-07-16 08:59:46');
INSERT INTO `destination_tours` (`id`,`destination_id`,`title`,`category`,`duration`,`route`,`description`,`price_label`,`cover_image`,`sort_order`,`created_at`) VALUES ('16','12','Yala Safari Escape','Wildlife','1 Day','Yala National Park','A classic Yala safari experience to spot leopards, elephants and diverse wildlife.','LKR 19,500','assets/images/dashboard-hero-new.png','1','2026-07-16 08:59:46');
INSERT INTO `destination_tours` (`id`,`destination_id`,`title`,`category`,`duration`,`route`,`description`,`price_label`,`cover_image`,`sort_order`,`created_at`) VALUES ('17','12','Yala & South Coast Explorer','Wildlife','2 Days','Yala - Galle - Mirissa','Wildlife, beaches and local culture combined in this unforgettable 2-day journey.','LKR 38,500','assets/images/home-vertical.webp','2','2026-07-16 08:59:46');
INSERT INTO `destination_tours` (`id`,`destination_id`,`title`,`category`,`duration`,`route`,`description`,`price_label`,`cover_image`,`sort_order`,`created_at`) VALUES ('18','12','Wild Sri Lanka Adventure','Safari','3 Days','Yala - Ella - Udawalawe','Experience the best of southern Sri Lanka with safaris, scenery and heritage.','LKR 62,500','assets/images/tours/srilanka.jpg','3','2026-07-16 08:59:46');

DROP TABLE IF EXISTS `destinations`;
CREATE TABLE `destinations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(180) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `header_text` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `region` varchar(160) DEFAULT NULL,
  `category` varchar(120) DEFAULT NULL,
  `best_for` varchar(255) DEFAULT NULL,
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
  UNIQUE KEY `idx_destinations_slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `destinations` (`id`,`slug`,`name`,`header_text`,`description`,`region`,`category`,`best_for`,`image_url`,`hero_image`,`banner_image`,`quote_text`,`quote_credit`,`quote_image`,`spotlight_title`,`spotlight_description`,`stat_one_value`,`stat_one_label`,`stat_two_value`,`stat_two_label`,`stat_three_value`,`stat_three_label`,`sort_order`,`is_featured`,`booking_count`,`selected_tours`,`created_at`) VALUES ('1',NULL,'Sri Lanka',NULL,NULL,NULL,NULL,NULL,'assets/images/destinations/srilanka.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'0','0','450',NULL,'2026-07-16 08:59:39');
INSERT INTO `destinations` (`id`,`slug`,`name`,`header_text`,`description`,`region`,`category`,`best_for`,`image_url`,`hero_image`,`banner_image`,`quote_text`,`quote_credit`,`quote_image`,`spotlight_title`,`spotlight_description`,`stat_one_value`,`stat_one_label`,`stat_two_value`,`stat_two_label`,`stat_three_value`,`stat_three_label`,`sort_order`,`is_featured`,`booking_count`,`selected_tours`,`created_at`) VALUES ('2',NULL,'India',NULL,NULL,NULL,NULL,NULL,'assets/images/destinations/india.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'0','0','320',NULL,'2026-07-16 08:59:39');
INSERT INTO `destinations` (`id`,`slug`,`name`,`header_text`,`description`,`region`,`category`,`best_for`,`image_url`,`hero_image`,`banner_image`,`quote_text`,`quote_credit`,`quote_image`,`spotlight_title`,`spotlight_description`,`stat_one_value`,`stat_one_label`,`stat_two_value`,`stat_two_label`,`stat_three_value`,`stat_three_label`,`sort_order`,`is_featured`,`booking_count`,`selected_tours`,`created_at`) VALUES ('3',NULL,'Maldives',NULL,NULL,NULL,NULL,NULL,'assets/images/destinations/maldives.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'0','0','280',NULL,'2026-07-16 08:59:39');
INSERT INTO `destinations` (`id`,`slug`,`name`,`header_text`,`description`,`region`,`category`,`best_for`,`image_url`,`hero_image`,`banner_image`,`quote_text`,`quote_credit`,`quote_image`,`spotlight_title`,`spotlight_description`,`stat_one_value`,`stat_one_label`,`stat_two_value`,`stat_two_label`,`stat_three_value`,`stat_three_label`,`sort_order`,`is_featured`,`booking_count`,`selected_tours`,`created_at`) VALUES ('4',NULL,'Singapore',NULL,NULL,NULL,NULL,NULL,'assets/images/destinations/singapore.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'0','0','210',NULL,'2026-07-16 08:59:39');
INSERT INTO `destinations` (`id`,`slug`,`name`,`header_text`,`description`,`region`,`category`,`best_for`,`image_url`,`hero_image`,`banner_image`,`quote_text`,`quote_credit`,`quote_image`,`spotlight_title`,`spotlight_description`,`stat_one_value`,`stat_one_label`,`stat_two_value`,`stat_two_label`,`stat_three_value`,`stat_three_label`,`sort_order`,`is_featured`,`booking_count`,`selected_tours`,`created_at`) VALUES ('5',NULL,'Malaysia',NULL,NULL,NULL,NULL,NULL,'assets/images/destinations/malaysia.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'0','0','185',NULL,'2026-07-16 08:59:39');
INSERT INTO `destinations` (`id`,`slug`,`name`,`header_text`,`description`,`region`,`category`,`best_for`,`image_url`,`hero_image`,`banner_image`,`quote_text`,`quote_credit`,`quote_image`,`spotlight_title`,`spotlight_description`,`stat_one_value`,`stat_one_label`,`stat_two_value`,`stat_two_label`,`stat_three_value`,`stat_three_label`,`sort_order`,`is_featured`,`booking_count`,`selected_tours`,`created_at`) VALUES ('6',NULL,'Nepal',NULL,NULL,NULL,NULL,NULL,'assets/images/destinations/nepal.jpg',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'0','0','150',NULL,'2026-07-16 08:59:39');
INSERT INTO `destinations` (`id`,`slug`,`name`,`header_text`,`description`,`region`,`category`,`best_for`,`image_url`,`hero_image`,`banner_image`,`quote_text`,`quote_credit`,`quote_image`,`spotlight_title`,`spotlight_description`,`stat_one_value`,`stat_one_label`,`stat_two_value`,`stat_two_label`,`stat_three_value`,`stat_three_label`,`sort_order`,`is_featured`,`booking_count`,`selected_tours`,`created_at`) VALUES ('7','sigiriya','Sigiriya','Ancient rock fortress and UNESCO wonder.','Rising 200 meters above the plains, Sigiriya blends royal ruins, frescoes, gardens, and sweeping jungle views.','Central Province','Culture','History, Hiking','assets/images/home.webp','assets/images/home.webp','assets/images/home.webp','In Sigiriya, stone steps become a story of kings, clouds, and timeless Sri Lankan craft.','Climb with wonder.','assets/images/home.webp','Sigiriya - The Lion Rock','Explore one of the worldâ€™s most iconic ancient sites, from royal palace ruins to breathtaking summit views.','200m','Height','5th Century','Built','UNESCO','World Heritage','1','1','0',NULL,'2026-07-16 08:59:46');
INSERT INTO `destinations` (`id`,`slug`,`name`,`header_text`,`description`,`region`,`category`,`best_for`,`image_url`,`hero_image`,`banner_image`,`quote_text`,`quote_credit`,`quote_image`,`spotlight_title`,`spotlight_description`,`stat_one_value`,`stat_one_label`,`stat_two_value`,`stat_two_label`,`stat_three_value`,`stat_three_label`,`sort_order`,`is_featured`,`booking_count`,`selected_tours`,`created_at`) VALUES ('8','ella','Ella','Scenic highlands, waterfalls and tea country.','A misty hill-country escape where rail bridges, tea estates, hikes, and waterfalls unfold at a gentle pace.','Uva Province','Tea Country','Nature, Adventure','assets/images/summary-train.jpg','assets/images/summary-train.jpg','assets/images/train-photo.png','In Ella, every bend in the railway opens into green valleys and slow mountain light.','Breathe the hills.','assets/images/train-photo.png','Ella - The Hill Country Escape','Follow scenic trails, waterfalls, and tea country viewpoints with Vandila local guides.','1,041m','Elevation','9 Arch','Bridge','Tea','Country','2','0','0',NULL,'2026-07-16 08:59:46');
INSERT INTO `destinations` (`id`,`slug`,`name`,`header_text`,`description`,`region`,`category`,`best_for`,`image_url`,`hero_image`,`banner_image`,`quote_text`,`quote_credit`,`quote_image`,`spotlight_title`,`spotlight_description`,`stat_one_value`,`stat_one_label`,`stat_two_value`,`stat_two_label`,`stat_three_value`,`stat_three_label`,`sort_order`,`is_featured`,`booking_count`,`selected_tours`,`created_at`) VALUES ('9','kandy','Kandy','Sacred city of culture and traditions.','Kandy carries Sri Lankaâ€™s royal heritage through lake views, temple rituals, craft, music, and warm hill-country hospitality.','Central Province','Culture','Culture, Spiritual','assets/images/srilanka.jpg','assets/images/srilanka.jpg','assets/images/srilanka.jpg','Kandy keeps Sri Lankaâ€™s living heritage close, in drums, lamps, flowers, and devotion.','Feel the ritual.','assets/images/srilanka.jpg','Kandy - Sacred City','Visit the Temple of the Tooth, royal gardens, craft villages, and cultural performances.','UNESCO','Heritage','Temple','Sacred Relic','Culture','Capital','3','0','0',NULL,'2026-07-16 08:59:46');
INSERT INTO `destinations` (`id`,`slug`,`name`,`header_text`,`description`,`region`,`category`,`best_for`,`image_url`,`hero_image`,`banner_image`,`quote_text`,`quote_credit`,`quote_image`,`spotlight_title`,`spotlight_description`,`stat_one_value`,`stat_one_label`,`stat_two_value`,`stat_two_label`,`stat_three_value`,`stat_three_label`,`sort_order`,`is_featured`,`booking_count`,`selected_tours`,`created_at`) VALUES ('10','galle','Galle','Historic fort, charming streets and ocean views.','A coastal heritage city of lighthouse views, boutique lanes, old ramparts, cinnamon air, and sunset walks.','Southern Province','Beaches','Heritage, Beaches','assets/images/contact-lighthouse-hero.png','assets/images/contact-lighthouse-hero.png','assets/images/contact-lighthouse-hero.png','In Galle, sea wind moves through stone streets and every sunset feels handwritten.','Walk the fort.','assets/images/contact-lighthouse-hero.png','Galle - Coastal Heritage','Explore the Dutch Fort, lighthouse, ocean roads, art cafes, and southern beach life.','Fort','Heritage','1663','Dutch Era','Ocean','Views','4','0','0',NULL,'2026-07-16 08:59:46');
INSERT INTO `destinations` (`id`,`slug`,`name`,`header_text`,`description`,`region`,`category`,`best_for`,`image_url`,`hero_image`,`banner_image`,`quote_text`,`quote_credit`,`quote_image`,`spotlight_title`,`spotlight_description`,`stat_one_value`,`stat_one_label`,`stat_two_value`,`stat_two_label`,`stat_three_value`,`stat_three_label`,`sort_order`,`is_featured`,`booking_count`,`selected_tours`,`created_at`) VALUES ('11','mirissa','Mirissa','Tropical beaches and unforgettable whale watching.','A soft southern coast for turquoise mornings, palm beaches, whale watching, surf, and relaxed seafood evenings.','Southern Coast','Beaches','Beach, Marine Life','assets/images/destinations/maldives.jpg','assets/images/destinations/maldives.jpg','assets/images/contact-lighthouse-hero.png','Mirissa is where blue water, golden evenings, and easy days meet.','Follow the coast.','assets/images/destinations/maldives.jpg','Mirissa - Whale Coast','Slow down with whale watching, beaches, surf, and coastal villages along the south.','Whales','Marine Life','Surf','Beach Days','Sunset','Views','5','0','0',NULL,'2026-07-16 08:59:46');
INSERT INTO `destinations` (`id`,`slug`,`name`,`header_text`,`description`,`region`,`category`,`best_for`,`image_url`,`hero_image`,`banner_image`,`quote_text`,`quote_credit`,`quote_image`,`spotlight_title`,`spotlight_description`,`stat_one_value`,`stat_one_label`,`stat_two_value`,`stat_two_label`,`stat_three_value`,`stat_three_label`,`sort_order`,`is_featured`,`booking_count`,`selected_tours`,`created_at`) VALUES ('12','yala-national-park','Yala National Park','Wildlife safaris and incredible biodiversity.','Sri Lankaâ€™s most famous wildlife destination, home to leopards, elephants and rich biodiversity set against wild coastlines.','Southern Province','Wildlife','Wildlife & Safari','assets/images/tours/srilanka.jpg','assets/images/dashboard-hero-new.png','assets/images/dashboard-hero-new.png','In Yala, every sunrise tells a story and every moment connects us to natureâ€™s majesty.','Explore. Respect. Protect.','assets/images/dashboard-hero-new.png','Yala - Wild Sri Lanka','Track leopards, watch elephants, and discover lagoons, forests, and untamed southern coastlines.','215','Bird Species','44','Mammals','Safari','Wildlife','6','0','0',NULL,'2026-07-16 08:59:46');

DROP TABLE IF EXISTS `feedbacks`;
CREATE TABLE `feedbacks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `feedbacks` (`id`,`name`,`email`,`phone`,`subject`,`message`,`created_at`) VALUES ('1','James Wilson','james.w@example.com',NULL,'General Experience','Your website is very easy to use. Loved the booking process!','2026-06-28 14:30:00');
INSERT INTO `feedbacks` (`id`,`name`,`email`,`phone`,`subject`,`message`,`created_at`) VALUES ('2','Linda Brown','linda.b@example.com',NULL,'Bug Report','The customize tour page threw an error when I tried to submit a large PDF file.','2026-06-30 09:15:00');
INSERT INTO `feedbacks` (`id`,`name`,`email`,`phone`,`subject`,`message`,`created_at`) VALUES ('3','Test Client','client@jtours.lk',NULL,'Feature Request','Would love to see more European destinations added in the future.','2026-07-01 11:20:00');

DROP TABLE IF EXISTS `gallery_images`;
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
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('1','1','Mirissa Palm Bay','Beaches','Mirissa','A bright tropical bay framed by palms, soft white sand, and calm blue water.','assets/images/contact-lighthouse-hero.png','1.78','1','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('2','1','Galle Lighthouse Coast','Landscapes','Galle Fort','Ocean cliffs, colonial lighthouse views, and sunset waves along the southern coast.','assets/images/contact-lighthouse-hero.png','1.12','2','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('3','1','Palm Shore Walk','Beaches','Tangalle','A quiet golden beach lined with palms and warm afternoon light.','assets/images/home-vertical.webp','0.72','3','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('4','3','Sigiriya Rock Fortress','Culture','Central Province','The iconic rock fortress rising from Sri Lanka’s green heart.','assets/images/home.webp','1.48','4','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('5','2','Leopard in the Wild','Wildlife','Yala','A rare leopard sighting among forest rocks during a morning safari.','assets/images/tours/srilanka.jpg','0.82','5','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('6','3','Kandyan Dancers','Culture','Kandy','Traditional dancers in a glowing temple hall, carrying rhythm and ritual.','assets/images/cricket.jpg','0.78','6','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('7',NULL,'Nuwara Eliya Tea Country','Tea Country','Hill Country','Rolling tea gardens layered across cool misty hills.','assets/images/about.jpg','1.18','7','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('8',NULL,'Kitulgala Rafting','Adventure','Kitulgala','White-water rafting through lush jungle river scenery.','assets/images/dashboard-hero.jpg','1.05','8','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('9',NULL,'Ella Train Journey','Tea Country','Ella','A blue train winding through emerald tea fields and mountain valleys.','assets/images/train-photo.png','1.65','9','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('10','2','Elephant Gathering','Wildlife','Minneriya','Elephants crossing shallow water under warm evening skies.','assets/images/dashboard-hero-new.png','1.18','10','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('11','3','Temple at Sunset','Culture','Anuradhapura','A white stupa glowing softly as the day fades.','assets/images/srilanka.jpg','1.00','11','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('12',NULL,'Southern Coastal Road','Landscapes','Weligama','A scenic road tracing the edge of a blue ocean coastline.','assets/images/1about.jpg','0.62','12','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('13',NULL,'Mountain Viewpoint','Landscapes','Haputale','Highland ridges, clouds, and distant blue valleys.','assets/images/nepal.jpg','0.78','13','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('14','3','Ancient Cave Art','Culture','Dambulla','Stone-carved history and quiet cave temple details.','assets/images/india.jpg','1.34','14','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('15','1','Sunset Stilt Fishermen','Sunsets','Koggala','Silhouetted fishermen balancing above the sea at sunset.','assets/images/malaysia.jpg','0.80','15','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('16',NULL,'River Adventure','Adventure','Kitulgala','Friends paddling through rapids surrounded by rainforest.','assets/images/singapore.jpg','1.00','16','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('17','3','Temple of the Tooth','Culture','Kandy','A sacred evening view of Sri Lanka’s most revered temple.','assets/images/srilanka.jpg','1.20','101','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('18','3','Dambulla Cave Temple','Culture','Dambulla','Golden statues and painted ceilings inside ancient cave chambers.','assets/images/india.jpg','0.78','102','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('19','3','Kandy Esala Spirit','Culture','Kandy','Festival lights, drums, dancers, and living devotion.','assets/images/cricket.jpg','1.00','103','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('20','3','Ruwanwelisaya Stupa','Culture','Anuradhapura','A white sacred stupa under dramatic skies.','assets/images/srilanka.jpg','0.72','104','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('21','3','Temple Craftsmanship','Culture','Kandy','A local artisan preserving delicate heritage details.','assets/images/1about.jpg','1.18','105','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('22','2','Safari Road Encounter','Wildlife','Yala','A quiet jeep trail through wild forest habitat.','assets/images/dashboard-hero.jpg','1.28','101','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('23','2','Forest Giant','Wildlife','Udawalawe','An elephant moving through green forest shade.','assets/images/dashboard-hero-new.png','0.82','102','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('24','2','Highland Nature Trail','Wildlife','Knuckles','Mist and green ridges on a nature trail.','assets/images/about.jpg','1.25','103','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('25','1','Coastal Sunset','Sunsets','Koggala','Warm sunset silhouettes along the southern sea.','assets/images/malaysia.jpg','0.84','101','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('26','1','Blue Bay Escape','Beaches','Mirissa','Soft sand, palms, and bright island water.','assets/images/home-vertical.webp','0.74','102','2026-07-16 08:59:50');
INSERT INTO `gallery_images` (`id`,`story_id`,`name`,`category`,`location`,`description`,`image_path`,`aspect_ratio`,`sort_order`,`created_at`) VALUES ('27','1','Lighthouse Headland','Landscapes','Galle','A lighthouse watching over a rugged blue coastline.','assets/images/contact-lighthouse-hero.png','1.55','103','2026-07-16 08:59:50');

DROP TABLE IF EXISTS `gallery_stories`;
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `gallery_stories` (`id`,`slug`,`topic`,`subtitle`,`description`,`best_for`,`cover_image`,`banner_image`,`category`,`intro_title`,`intro_body`,`quote_text`,`quote_image`,`cta_label`,`cta_image`,`photo_count`,`sort_order`,`created_at`) VALUES ('1','coastal-escapes','Coastal Escapes','Sun, sea & serenity','A collection of Sri Lanka beach moments, turquoise bays, palm-lined shores, lighthouse views, and slow coastal journeys.','Beach lovers, honeymoon travelers, photographers','assets/images/contact-lighthouse-hero.png','assets/images/contact-lighthouse-hero.png','Beaches','A Journey Along Sri Lanka’s Golden Coast','The southern coast is a living postcard of palms, turquoise water, fishing villages, and old-world fort walls.\n\nFrom quiet sunrise beaches to lighthouse walks and seafood evenings, every coastal frame carries the ease of island life.\n\nLet Vandila Tours take you beyond the beach and into the rhythm of Sri Lanka’s shoreline.','The coast is more than a view - it is salt air, slow mornings, and memories carried home with sand between your toes.','assets/images/contact-lighthouse-hero.png','Plan Your Coastal Trip','assets/images/contact-lighthouse-hero.png','48','1','2026-07-16 08:59:50');
INSERT INTO `gallery_stories` (`id`,`slug`,`topic`,`subtitle`,`description`,`best_for`,`cover_image`,`banner_image`,`category`,`intro_title`,`intro_body`,`quote_text`,`quote_image`,`cta_label`,`cta_image`,`photo_count`,`sort_order`,`created_at`) VALUES ('2','wild-sri-lanka','Wild Sri Lanka','Untamed & unforgettable','Elephants, leopards, rainforest tracks, safari roads, and quiet wild encounters across the island.','Wildlife lovers, families, nature photographers','assets/images/tours/srilanka.jpg','assets/images/dashboard-hero-new.png','Wildlife','Into the Wild Heart of Sri Lanka','Sri Lanka’s wilderness is intimate, dramatic, and full of surprise. Elephants gather by ancient reservoirs, leopards move quietly through scrub jungle, and birds color the forest canopy.\n\nThese journeys are about patience, respect, and the thrill of seeing nature on its own terms.\n\nLet Vandila Tours guide you through the island’s most memorable wild places with care and local expertise.','In the wild, every quiet moment has a heartbeat - a rustle, a call, a memory waiting to happen.','assets/images/tours/srilanka.jpg','Plan Your Wildlife Trip','assets/images/dashboard-hero-new.png','52','2','2026-07-16 08:59:50');
INSERT INTO `gallery_stories` (`id`,`slug`,`topic`,`subtitle`,`description`,`best_for`,`cover_image`,`banner_image`,`category`,`intro_title`,`intro_body`,`quote_text`,`quote_image`,`cta_label`,`cta_image`,`photo_count`,`sort_order`,`created_at`) VALUES ('3','cultural-wonders','Cultural Wonders','Traditions that inspire','Discover Sri Lanka’s timeless traditions, sacred spaces, vibrant festivals, and the living heritage that connects generations.','Heritage Lovers','assets/images/cricket.jpg','assets/images/cricket.jpg','Culture','A Journey Through Sri Lanka’s Living Heritage','Culture in Sri Lanka is a living, breathing rhythm - passed down through generations with pride and devotion. From ancient temples carved in stone to Kandyan traditions that still echo through the hills, every moment reveals a deep connection to spirituality, art, and community.\n\nWitness sacred ceremonies, vibrant festivals, traditional dances, and the intricate craftsmanship of local artisans. These are not just sights to see, but stories to feel - shared with warmth and meaning by the people who call this island home.\n\nLet Cultural Wonders take you beyond monuments and into the soul of Sri Lanka’s living heritage.','Culture is more than monuments - it is music, devotion, movement, and memory. In Sri Lanka, heritage lives in the hearts of its people.','assets/images/cricket.jpg','Plan Your Cultural Trip','assets/images/cricket.jpg','40','3','2026-07-16 08:59:50');

DROP TABLE IF EXISTS `gallery_story_tours`;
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `gallery_story_tours` (`id`,`story_id`,`title`,`category`,`duration`,`route`,`description`,`visits`,`price`,`cover_image`,`sort_order`,`created_at`) VALUES ('1','3','Kandy Cultural Trail','Culture','1 Day','Kandy','Explore the city of kings, sacred temples, local artisans, and a rich blend of traditions.','Temple of the Tooth, Royal Botanical Gardens, Cultural Dance Show','28500.00','assets/images/srilanka.jpg','1','2026-07-16 08:59:50');
INSERT INTO `gallery_story_tours` (`id`,`story_id`,`title`,`category`,`duration`,`route`,`description`,`visits`,`price`,`cover_image`,`sort_order`,`created_at`) VALUES ('2','3','Ancient Kingdoms Heritage Tour','Heritage','3 Days','Anuradhapura - Polonnaruwa - Dambulla','Walk through the legacy of ancient kingdoms, sacred sites, and timeless architecture.','Anuradhapura, Polonnaruwa, Dambulla Cave Temple, Mihintale','82500.00','assets/images/india.jpg','2','2026-07-16 08:59:50');
INSERT INTO `gallery_story_tours` (`id`,`story_id`,`title`,`category`,`duration`,`route`,`description`,`visits`,`price`,`cover_image`,`sort_order`,`created_at`) VALUES ('3','3','Sacred Temples & Traditions','Culture','2 Days','Kandy - Dambulla','A spiritual journey through temples, rituals, and cultural experiences.','Dambulla Cave Temple, Temple of the Tooth, Kandy Viewpoint','54000.00','assets/images/srilanka.jpg','3','2026-07-16 08:59:50');
INSERT INTO `gallery_story_tours` (`id`,`story_id`,`title`,`category`,`duration`,`route`,`description`,`visits`,`price`,`cover_image`,`sort_order`,`created_at`) VALUES ('4','2','Yala Leopard Safari','Wildlife','2 Days','Yala','Search for leopards, elephants, and birds with expert naturalist guides.','Yala National Park, Sithulpawwa, Southern Coast','63500.00','assets/images/tours/srilanka.jpg','1','2026-07-16 08:59:50');
INSERT INTO `gallery_story_tours` (`id`,`story_id`,`title`,`category`,`duration`,`route`,`description`,`visits`,`price`,`cover_image`,`sort_order`,`created_at`) VALUES ('5','2','Elephant Gathering Trail','Wildlife','1 Day','Minneriya','Spend a day around reservoir landscapes and elephant habitats.','Minneriya National Park, Habarana, Village Lunch','38000.00','assets/images/dashboard-hero-new.png','2','2026-07-16 08:59:50');
INSERT INTO `gallery_story_tours` (`id`,`story_id`,`title`,`category`,`duration`,`route`,`description`,`visits`,`price`,`cover_image`,`sort_order`,`created_at`) VALUES ('6','1','Southern Coast Escape','Beaches','3 Days','Galle - Mirissa','Enjoy golden beaches, lighthouse walks, seafood, and slow coastal towns.','Galle Fort, Mirissa, Weligama, Coconut Tree Hill','73000.00','assets/images/contact-lighthouse-hero.png','1','2026-07-16 08:59:50');
INSERT INTO `gallery_story_tours` (`id`,`story_id`,`title`,`category`,`duration`,`route`,`description`,`visits`,`price`,`cover_image`,`sort_order`,`created_at`) VALUES ('7','1','Beach Relaxation Journey','Beaches','2 Days','Tangalle','A gentle beach break with palms, warm water, and local coastal flavor.','Tangalle Beach, Mulkirigala, Lagoon Views','47500.00','assets/images/home-vertical.webp','2','2026-07-16 08:59:50');

DROP TABLE IF EXISTS `hotel_rooms`;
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
  `price_per_night` decimal(10,2) DEFAULT NULL,
  `currency` varchar(10) DEFAULT 'USD',
  `main_image` varchar(255) DEFAULT NULL,
  `gallery_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery_images`)),
  `amenities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`amenities`)),
  `facilities_json` longtext DEFAULT NULL,
  `details_json` longtext DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `hotel_id` (`hotel_id`),
  CONSTRAINT `hotel_rooms_ibfk_1` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `hotels`;
CREATE TABLE `hotels` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `type` enum('hotel','villa','lodge','resort','restaurant','guesthouse','other') DEFAULT 'hotel',
  `tier` enum('premium','gold','silver') DEFAULT 'gold',
  `badge_label` varchar(120) DEFAULT NULL,
  `location_name` varchar(255) DEFAULT NULL,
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
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `newsletter_subscribers`;
CREATE TABLE `newsletter_subscribers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `subscribed_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `notifications`;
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `notifications` (`id`,`user_id`,`user_type`,`title`,`message`,`link`,`is_read`,`created_at`) VALUES ('1','1','ADMIN','New Booking Received','Client Sarah Jenkins booked Sri Lanka Wildlife Safari.','admin_bookings.php','0','2026-07-16 08:59:39');
INSERT INTO `notifications` (`id`,`user_id`,`user_type`,`title`,`message`,`link`,`is_read`,`created_at`) VALUES ('2','1','ADMIN','New Custom Tour Request','Client Emma Thompson requested a tour to India.','admin_custom_tours.php','0','2026-07-16 08:59:39');
INSERT INTO `notifications` (`id`,`user_id`,`user_type`,`title`,`message`,`link`,`is_read`,`created_at`) VALUES ('3','9','CLIENT','Quote Drafted','Admin drafted a quote for your Singapore request.','client_quotes.php','0','2026-07-16 08:59:39');
INSERT INTO `notifications` (`id`,`user_id`,`user_type`,`title`,`message`,`link`,`is_read`,`created_at`) VALUES ('4','9','CLIENT','Payment Received','Your payment for Singapore City Explorer was successful.','client_payments.php','1','2026-07-16 08:59:39');

DROP TABLE IF EXISTS `places`;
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
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `quote_line_items`;
CREATE TABLE `quote_line_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quote_id` int(11) NOT NULL,
  `description` varchar(255) NOT NULL,
  `unit_cost` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `quote_id` (`quote_id`),
  CONSTRAINT `quote_line_items_ibfk_1` FOREIGN KEY (`quote_id`) REFERENCES `quotes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `quote_line_items` (`id`,`quote_id`,`description`,`unit_cost`,`quantity`) VALUES ('1','1','4 Star Hotels for 10 Nights','10000.00','10');
INSERT INTO `quote_line_items` (`id`,`quote_id`,`description`,`unit_cost`,`quantity`) VALUES ('2','1','Private AC Van with Driver','8000.00','10');
INSERT INTO `quote_line_items` (`id`,`quote_id`,`description`,`unit_cost`,`quantity`) VALUES ('3','1','Sigiriya, Dambulla, Yala Entrance Fees','70000.00','1');
INSERT INTO `quote_line_items` (`id`,`quote_id`,`description`,`unit_cost`,`quantity`) VALUES ('4','2','5 Nights Water Villa','60000.00','5');
INSERT INTO `quote_line_items` (`id`,`quote_id`,`description`,`unit_cost`,`quantity`) VALUES ('5','2','Speedboat Return Transfer','80000.00','1');

DROP TABLE IF EXISTS `quote_template_items`;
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


DROP TABLE IF EXISTS `quote_templates`;
CREATE TABLE `quote_templates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `quotes`;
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `quotes` (`id`,`request_id`,`client_id`,`status`,`total_amount`,`valid_until`,`created_at`,`updated_at`) VALUES ('1','1','2','ACCEPTED','250000.00','2026-07-31','2026-07-16 08:59:39','2026-07-16 08:59:39');
INSERT INTO `quotes` (`id`,`request_id`,`client_id`,`status`,`total_amount`,`valid_until`,`created_at`,`updated_at`) VALUES ('2','2','3','PENDING_CLIENT_APPROVAL','380000.00','2026-08-15','2026-07-16 08:59:39','2026-07-16 08:59:39');
INSERT INTO `quotes` (`id`,`request_id`,`client_id`,`status`,`total_amount`,`valid_until`,`created_at`,`updated_at`) VALUES ('3','4','5','PENDING_CLIENT_APPROVAL','120000.00','2026-09-30','2026-07-16 08:59:39','2026-07-16 08:59:39');
INSERT INTO `quotes` (`id`,`request_id`,`client_id`,`status`,`total_amount`,`valid_until`,`created_at`,`updated_at`) VALUES ('4','5','9','ACCEPTED','195000.00','2026-11-01','2026-07-16 08:59:39','2026-07-16 08:59:39');

DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
  `setting_key` varchar(120) NOT NULL,
  `setting_value` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `site_settings` (`setting_key`,`setting_value`,`updated_at`) VALUES ('experience_approval_required','1','2026-07-16 08:59:38');

DROP TABLE IF EXISTS `testimonials`;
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `testimonials` (`id`,`client_id`,`review_text`,`rating`,`status`,`created_at`) VALUES ('1','5','Nepal was absolutely breathtaking! The guide was extremely professional and the views were out of this world.','5','APPROVED','2026-07-16 08:59:39');
INSERT INTO `testimonials` (`id`,`client_id`,`review_text`,`rating`,`status`,`created_at`) VALUES ('2','9','The cricket tour in India was a dream come true. Perfect seating and great hotels.','5','APPROVED','2026-07-16 08:59:39');
INSERT INTO `testimonials` (`id`,`client_id`,`review_text`,`rating`,`status`,`created_at`) VALUES ('3','2','Sri Lanka safari was great, but the jeep broke down for an hour. Otherwise fantastic trip.','4','APPROVED','2026-07-16 08:59:39');
INSERT INTO `testimonials` (`id`,`client_id`,`review_text`,`rating`,`status`,`created_at`) VALUES ('4','3','Maldives resort was exactly as pictured. Crystal clear waters and excellent service.','5','PENDING','2026-07-16 08:59:39');

DROP TABLE IF EXISTS `tour_categories`;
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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tour_categories` (`id`,`name`,`slug`,`icon_class`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('1','Adventure','adventure','fas fa-mountain','10','1','2026-07-16 08:59:46','2026-07-16 08:59:46');
INSERT INTO `tour_categories` (`id`,`name`,`slug`,`icon_class`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('2','Wildlife','wildlife','fas fa-paw','20','1','2026-07-16 08:59:46','2026-07-16 08:59:46');
INSERT INTO `tour_categories` (`id`,`name`,`slug`,`icon_class`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('3','Culture','culture','fas fa-landmark','30','1','2026-07-16 08:59:46','2026-07-16 08:59:46');
INSERT INTO `tour_categories` (`id`,`name`,`slug`,`icon_class`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('4','Luxury','luxury','fas fa-gem','40','1','2026-07-16 08:59:46','2026-07-16 08:59:46');
INSERT INTO `tour_categories` (`id`,`name`,`slug`,`icon_class`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('5','Family','family','fas fa-users','50','1','2026-07-16 08:59:46','2026-07-16 08:59:46');
INSERT INTO `tour_categories` (`id`,`name`,`slug`,`icon_class`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('6','Beach','beach','fas fa-umbrella-beach','60','1','2026-07-16 08:59:46','2026-07-16 08:59:46');
INSERT INTO `tour_categories` (`id`,`name`,`slug`,`icon_class`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('7','Cultural','cultural','fas fa-map-marked-alt','70','1','2026-07-16 08:59:46','2026-07-16 08:59:46');
INSERT INTO `tour_categories` (`id`,`name`,`slug`,`icon_class`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('8','Honeymoon','honeymoon','fas fa-heart','80','1','2026-07-16 08:59:46','2026-07-16 08:59:46');
INSERT INTO `tour_categories` (`id`,`name`,`slug`,`icon_class`,`sort_order`,`is_active`,`created_at`,`updated_at`) VALUES ('9','Cricket','cricket','fas fa-map-marked-alt','90','1','2026-07-16 08:59:46','2026-07-16 08:59:46');

DROP TABLE IF EXISTS `tour_destinations`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `tour_destinations_link`;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `tour_hotel_options`;
CREATE TABLE `tour_hotel_options` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tour_id` int(11) NOT NULL,
  `tour_place_id` int(11) DEFAULT NULL,
  `destination_id` int(11) DEFAULT NULL,
  `hotel_id` int(11) NOT NULL,
  `room_id` int(11) DEFAULT NULL,
  `day_number` int(11) DEFAULT NULL,
  `option_label` varchar(255) DEFAULT NULL,
  `tier` enum('premium','gold','silver','custom') DEFAULT 'gold',
  `sort_order` int(11) DEFAULT 0,
  `is_default` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `tour_id` (`tour_id`),
  KEY `hotel_id` (`hotel_id`),
  KEY `room_id` (`room_id`),
  KEY `fk_tour_hotel_options_dest` (`destination_id`),
  CONSTRAINT `fk_tour_hotel_options_dest` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tour_hotel_options_ibfk_1` FOREIGN KEY (`tour_id`) REFERENCES `tours` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tour_hotel_options_ibfk_2` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tour_hotel_options_ibfk_3` FOREIGN KEY (`room_id`) REFERENCES `hotel_rooms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tour_hotel_options_ibfk_4` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `tour_places`;
CREATE TABLE `tour_places` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tour_id` int(11) NOT NULL,
  `destination_id` int(11) DEFAULT NULL,
  `place_id` int(11) DEFAULT NULL,
  `place_name` varchar(255) NOT NULL,
  `place_type` enum('visit','activity','viewpoint','temple','beach','wildlife','cultural','food','other') DEFAULT 'visit',
  `short_description` text DEFAULT NULL,
  `full_description` text DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `day_number` int(11) DEFAULT 1,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `tour_reviews`;
CREATE TABLE `tour_reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tour_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_tour_review` (`user_id`,`tour_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tour_reviews` (`id`,`tour_id`,`user_id`,`rating`,`comment`,`created_at`) VALUES ('1','5','5','5','Incredible experience trekking the Himalayas. Highly recommended!','2026-07-16 08:59:39');
INSERT INTO `tour_reviews` (`id`,`tour_id`,`user_id`,`rating`,`comment`,`created_at`) VALUES ('2','6','9','5','Unforgettable cricket tour! JTours organized everything perfectly.','2026-07-16 08:59:39');
INSERT INTO `tour_reviews` (`id`,`tour_id`,`user_id`,`rating`,`comment`,`created_at`) VALUES ('3','3','2','4','Saw leopards and elephants, but the hotel could have been better.','2026-07-16 08:59:39');

DROP TABLE IF EXISTS `tours`;
CREATE TABLE `tours` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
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
  KEY `idx_tours_category_id` (`category_id`),
  CONSTRAINT `fk_tours_category` FOREIGN KEY (`category_id`) REFERENCES `tour_categories` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tours` (`id`,`title`,`subtitle`,`location`,`price`,`child_price`,`child_price_same_as_adult`,`special_offer`,`group_size`,`start_end_location`,`transport`,`best_time_to_visit`,`duration`,`nights`,`overview`,`cover_image`,`gallery_images`,`highlights`,`itinerary`,`inclusions`,`exclusions`,`important_info`,`feature_points`,`reviews_json`,`legal_notes`,`category`,`category_id`,`tour_type`,`badge_label`,`is_popular`,`is_best_seller`,`default_pickup_location`,`fixed_dates`,`whatsapp_number`,`wechat_id`,`whatsapp_qr`,`wechat_qr`,`created_at`) VALUES ('1','Golden Triangle Tour - India','Delhi, Agra, Jaipur','India','95000.00',NULL,'1','Free Airport Transfer','2-12 Pax',NULL,NULL,NULL,'6 Days / 5 Nights',NULL,'Experience the rich cultural heritage of India visiting the iconic Taj Mahal, the pink city of Jaipur, and the bustling streets of Delhi.','assets/images/tours/india.jpg',NULL,'[\"Luxury Hotels\",\"Expert Guide\",\"Scenic Views\"]','[\"Day 1: Arrival and Welcome\",\"Day 2: City Tour\",\"Day 3: Departure\"]','[\"Accommodation\",\"Breakfast\",\"Airport Transfers\"]','[\"Flights\",\"Visa Fees\",\"Personal Expenses\"]',NULL,NULL,NULL,NULL,'Cultural','7',NULL,NULL,'1','0',NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-16 08:59:39');
INSERT INTO `tours` (`id`,`title`,`subtitle`,`location`,`price`,`child_price`,`child_price_same_as_adult`,`special_offer`,`group_size`,`start_end_location`,`transport`,`best_time_to_visit`,`duration`,`nights`,`overview`,`cover_image`,`gallery_images`,`highlights`,`itinerary`,`inclusions`,`exclusions`,`important_info`,`feature_points`,`reviews_json`,`legal_notes`,`category`,`category_id`,`tour_type`,`badge_label`,`is_popular`,`is_best_seller`,`default_pickup_location`,`fixed_dates`,`whatsapp_number`,`wechat_id`,`whatsapp_qr`,`wechat_qr`,`created_at`) VALUES ('2','Tropical Paradise Retreat','Male, Maafushi','Maldives','145000.00',NULL,'1','Complimentary Spa Voucher','2-4 Pax',NULL,NULL,NULL,'4 Days / 3 Nights',NULL,'Unwind in the pristine beaches of the Maldives. Stay in luxury overwater bungalows and snorkel in crystal clear waters.','assets/images/tours/maldives.jpg',NULL,'[\"Luxury Hotels\",\"Expert Guide\",\"Scenic Views\"]','[\"Day 1: Arrival and Welcome\",\"Day 2: City Tour\",\"Day 3: Departure\"]','[\"Accommodation\",\"Breakfast\",\"Airport Transfers\"]','[\"Flights\",\"Visa Fees\",\"Personal Expenses\"]',NULL,NULL,NULL,NULL,'Honeymoon','8',NULL,NULL,'1','1',NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-16 08:59:39');
INSERT INTO `tours` (`id`,`title`,`subtitle`,`location`,`price`,`child_price`,`child_price_same_as_adult`,`special_offer`,`group_size`,`start_end_location`,`transport`,`best_time_to_visit`,`duration`,`nights`,`overview`,`cover_image`,`gallery_images`,`highlights`,`itinerary`,`inclusions`,`exclusions`,`important_info`,`feature_points`,`reviews_json`,`legal_notes`,`category`,`category_id`,`tour_type`,`badge_label`,`is_popular`,`is_best_seller`,`default_pickup_location`,`fixed_dates`,`whatsapp_number`,`wechat_id`,`whatsapp_qr`,`wechat_qr`,`created_at`) VALUES ('3','Sri Lanka Wildlife Safari','Yala, Udawalawe, Ella','Sri Lanka','75000.00',NULL,'1','Jeep Safari Included','2-8 Pax',NULL,NULL,NULL,'7 Days / 6 Nights',NULL,'Discover the incredible biodiversity of Sri Lanka. Spot leopards in Yala, elephants in Udawalawe, and enjoy the scenic hill country in Ella.','assets/images/tours/srilanka.jpg',NULL,'[\"Luxury Hotels\",\"Expert Guide\",\"Scenic Views\"]','[\"Day 1: Arrival and Welcome\",\"Day 2: City Tour\",\"Day 3: Departure\"]','[\"Accommodation\",\"Breakfast\",\"Airport Transfers\"]','[\"Flights\",\"Visa Fees\",\"Personal Expenses\"]',NULL,NULL,NULL,NULL,'Adventure','1',NULL,NULL,'0','1',NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-16 08:59:39');
INSERT INTO `tours` (`id`,`title`,`subtitle`,`location`,`price`,`child_price`,`child_price_same_as_adult`,`special_offer`,`group_size`,`start_end_location`,`transport`,`best_time_to_visit`,`duration`,`nights`,`overview`,`cover_image`,`gallery_images`,`highlights`,`itinerary`,`inclusions`,`exclusions`,`important_info`,`feature_points`,`reviews_json`,`legal_notes`,`category`,`category_id`,`tour_type`,`badge_label`,`is_popular`,`is_best_seller`,`default_pickup_location`,`fixed_dates`,`whatsapp_number`,`wechat_id`,`whatsapp_qr`,`wechat_qr`,`created_at`) VALUES ('4','Singapore City Explorer','Marina Bay, Sentosa, Gardens by the Bay','Singapore','120000.00',NULL,'1','','1-10 Pax',NULL,NULL,NULL,'5 Days / 4 Nights',NULL,'Explore the modern marvels of Singapore, from the iconic Marina Bay Sands to the futuristic Gardens by the Bay.','assets/images/tours/singapore.jpg',NULL,'[\"Luxury Hotels\",\"Expert Guide\",\"Scenic Views\"]','[\"Day 1: Arrival and Welcome\",\"Day 2: City Tour\",\"Day 3: Departure\"]','[\"Accommodation\",\"Breakfast\",\"Airport Transfers\"]','[\"Flights\",\"Visa Fees\",\"Personal Expenses\"]',NULL,NULL,NULL,NULL,'Family','5',NULL,NULL,'1','0',NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-16 08:59:39');
INSERT INTO `tours` (`id`,`title`,`subtitle`,`location`,`price`,`child_price`,`child_price_same_as_adult`,`special_offer`,`group_size`,`start_end_location`,`transport`,`best_time_to_visit`,`duration`,`nights`,`overview`,`cover_image`,`gallery_images`,`highlights`,`itinerary`,`inclusions`,`exclusions`,`important_info`,`feature_points`,`reviews_json`,`legal_notes`,`category`,`category_id`,`tour_type`,`badge_label`,`is_popular`,`is_best_seller`,`default_pickup_location`,`fixed_dates`,`whatsapp_number`,`wechat_id`,`whatsapp_qr`,`wechat_qr`,`created_at`) VALUES ('5','Himalayan Trekking Adventure','Kathmandu, Pokhara, Annapurna Base','Nepal','88000.00',NULL,'1','Free Trekking Gear Rental','4-15 Pax',NULL,NULL,NULL,'10 Days / 9 Nights',NULL,'A breathtaking journey through the Himalayas. Experience local sherpa culture and witness the worlds highest peaks.','assets/images/tours/nepal.jpg',NULL,'[\"Luxury Hotels\",\"Expert Guide\",\"Scenic Views\"]','[\"Day 1: Arrival and Welcome\",\"Day 2: City Tour\",\"Day 3: Departure\"]','[\"Accommodation\",\"Breakfast\",\"Airport Transfers\"]','[\"Flights\",\"Visa Fees\",\"Personal Expenses\"]',NULL,NULL,NULL,NULL,'Adventure','1',NULL,NULL,'0','0',NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-16 08:59:39');
INSERT INTO `tours` (`id`,`title`,`subtitle`,`location`,`price`,`child_price`,`child_price_same_as_adult`,`special_offer`,`group_size`,`start_end_location`,`transport`,`best_time_to_visit`,`duration`,`nights`,`overview`,`cover_image`,`gallery_images`,`highlights`,`itinerary`,`inclusions`,`exclusions`,`important_info`,`feature_points`,`reviews_json`,`legal_notes`,`category`,`category_id`,`tour_type`,`badge_label`,`is_popular`,`is_best_seller`,`default_pickup_location`,`fixed_dates`,`whatsapp_number`,`wechat_id`,`whatsapp_qr`,`wechat_qr`,`created_at`) VALUES ('6','India Cricket Tour 2026','Mumbai, Kolkata, Chennai','India','110000.00',NULL,'1','VIP Match Tickets Included','10-30 Pax',NULL,NULL,NULL,'8 Days / 7 Nights',NULL,'Follow the ultimate cricket experience across India\'s most iconic stadiums. Includes premium seating, stadium tours, and cultural sightseeing.','assets/images/tours/cricket.jpg',NULL,'[\"Luxury Hotels\",\"Expert Guide\",\"Scenic Views\"]','[\"Day 1: Arrival and Welcome\",\"Day 2: City Tour\",\"Day 3: Departure\"]','[\"Accommodation\",\"Breakfast\",\"Airport Transfers\"]','[\"Flights\",\"Visa Fees\",\"Personal Expenses\"]',NULL,NULL,NULL,NULL,'Cricket','9',NULL,NULL,'1','1',NULL,NULL,NULL,NULL,NULL,NULL,'2026-07-16 08:59:39');
INSERT INTO `tours` (`id`,`title`,`subtitle`,`location`,`price`,`child_price`,`child_price_same_as_adult`,`special_offer`,`group_size`,`start_end_location`,`transport`,`best_time_to_visit`,`duration`,`nights`,`overview`,`cover_image`,`gallery_images`,`highlights`,`itinerary`,`inclusions`,`exclusions`,`important_info`,`feature_points`,`reviews_json`,`legal_notes`,`category`,`category_id`,`tour_type`,`badge_label`,`is_popular`,`is_best_seller`,`default_pickup_location`,`fixed_dates`,`whatsapp_number`,`wechat_id`,`whatsapp_qr`,`wechat_qr`,`created_at`) VALUES ('7','Yala Wildlife Safari','Experience thrilling wildlife safaris in Sri Lankaâ€™s most famous national park.','Yala National Park','48000.00','32000.00','0','Free itinerary consultation included.','5 - 9 People','Colombo','Private A/C Vehicle','All Year Round','2 Days / 1 Night','1 Night','Experience thrilling wildlife safaris in Sri Lankaâ€™s most famous national park.\n\nThis Vandila tour is carefully planned with trusted transport, flexible pacing, local insight, and authentic Sri Lankan experiences.','assets/images/tours/srilanka.jpg','[\"assets\\/images\\/tours\\/srilanka.jpg\",\"assets\\/images\\/dashboard-hero-new.png\",\"assets\\/images\\/destinations\\/maldives.jpg\",\"assets\\/images\\/summary-train.jpg\"]','[\"Spot leopards, elephants and birdlife with a trained safari guide\",\"Private A\\/C transfer from Colombo or southern coast hotels\",\"Sunrise or sunset jeep safari inside Yala National Park\",\"Comfortable lodge stay near the park boundary\"]','[{\"day\":1,\"title\":\"Arrival and first experience\",\"description\":\"Meet your guide, begin the scenic route and settle into the destination with curated local stops.\"},{\"day\":2,\"title\":\"Signature highlights\",\"description\":\"Explore the main cultural, wildlife or coastal experiences included in this journey.\"},{\"day\":3,\"title\":\"Leisure, local life and return\",\"description\":\"Enjoy flexible time, optional activities and a comfortable return or onward transfer.\"}]','[\"Private A\\/C transport\",\"English-speaking driver-guide\",\"Selected hotel stays\",\"Daily breakfast\",\"Local support\"]','[\"International flights\",\"Personal expenses\",\"Travel insurance\",\"Optional activities not listed\"]','[\"Valid passport or national ID may be required for some sites.\",\"Prices can vary by season, hotel class and final group size.\",\"Wear comfortable footwear for walks and heritage sites.\"]','[{\"icon\":\"fa-landmark\",\"title\":\"UNESCO Sites\",\"text\":\"Iconic heritage locations\"},{\"icon\":\"fa-camera\",\"title\":\"Cultural Experiences\",\"text\":\"Authentic local interactions\"},{\"icon\":\"fa-map-location-dot\",\"title\":\"Expert Local Guides\",\"text\":\"Knowledgeable and friendly\"},{\"icon\":\"fa-shield-heart\",\"title\":\"Safe & Comfortable\",\"text\":\"Your safety is our priority\"}]','[{\"name\":\"Emma & Lucas\",\"country\":\"Australia\",\"rating\":5,\"comment\":\"Perfectly organized and full of warm local insights.\"},{\"name\":\"Nora Patel\",\"country\":\"United Kingdom\",\"rating\":5,\"comment\":\"Safe, flexible and beautifully paced from start to finish.\"}]','[\"This itinerary is an estimate and may be adjusted for weather, safety, traffic or site access.\",\"Final inclusions, accommodation class and cancellation terms are confirmed in the booking voucher.\",\"Guest information is used only for quotation, availability checking and tour coordination.\"]','Wildlife','2','Group Tour','BEST SELLER','0','1','Colombo','[]','94771234567','vandilatours','','','2026-07-16 08:59:46');
INSERT INTO `tours` (`id`,`title`,`subtitle`,`location`,`price`,`child_price`,`child_price_same_as_adult`,`special_offer`,`group_size`,`start_end_location`,`transport`,`best_time_to_visit`,`duration`,`nights`,`overview`,`cover_image`,`gallery_images`,`highlights`,`itinerary`,`inclusions`,`exclusions`,`important_info`,`feature_points`,`reviews_json`,`legal_notes`,`category`,`category_id`,`tour_type`,`badge_label`,`is_popular`,`is_best_seller`,`default_pickup_location`,`fixed_dates`,`whatsapp_number`,`wechat_id`,`whatsapp_qr`,`wechat_qr`,`created_at`) VALUES ('8','Sigiriya & Cultural Triangle','Discover ancient kingdoms, UNESCO sites and iconic landmarks.','Sigiriya, Dambulla, Polonnaruwa','78000.00','52000.00','0','Free itinerary consultation included.','2 - 12 People','Colombo','Private A/C Vehicle','All Year Round','3 Days / 2 Nights','2 Nights','Discover ancient kingdoms, UNESCO sites and iconic landmarks.\n\nThis Vandila tour is carefully planned with trusted transport, flexible pacing, local insight, and authentic Sri Lankan experiences.','assets/images/home.webp','[\"assets\\/images\\/home.webp\",\"assets\\/images\\/home-vertical.webp\",\"assets\\/images\\/srilanka.jpg\",\"assets\\/images\\/summary-train.jpg\",\"assets\\/images\\/tours\\/srilanka.jpg\",\"assets\\/images\\/destinations\\/maldives.jpg\"]','[\"Climb the iconic Sigiriya Rock Fortress\",\"Explore the ancient city of Polonnaruwa\",\"Visit Dambulla Cave Temple and sacred stupas\",\"Experience a traditional Sri Lankan village lunch\"]','[{\"day\":1,\"title\":\"Arrival and first experience\",\"description\":\"Meet your guide, begin the scenic route and settle into the destination with curated local stops.\"},{\"day\":2,\"title\":\"Signature highlights\",\"description\":\"Explore the main cultural, wildlife or coastal experiences included in this journey.\"},{\"day\":3,\"title\":\"Leisure, local life and return\",\"description\":\"Enjoy flexible time, optional activities and a comfortable return or onward transfer.\"}]','[\"Private A\\/C transport\",\"English-speaking driver-guide\",\"Selected hotel stays\",\"Daily breakfast\",\"Local support\"]','[\"International flights\",\"Personal expenses\",\"Travel insurance\",\"Optional activities not listed\"]','[\"Valid passport or national ID may be required for some sites.\",\"Prices can vary by season, hotel class and final group size.\",\"Wear comfortable footwear for walks and heritage sites.\"]','[{\"icon\":\"fa-landmark\",\"title\":\"UNESCO Sites\",\"text\":\"Iconic heritage locations\"},{\"icon\":\"fa-camera\",\"title\":\"Cultural Experiences\",\"text\":\"Authentic local interactions\"},{\"icon\":\"fa-map-location-dot\",\"title\":\"Expert Local Guides\",\"text\":\"Knowledgeable and friendly\"},{\"icon\":\"fa-shield-heart\",\"title\":\"Safe & Comfortable\",\"text\":\"Your safety is our priority\"}]','[{\"name\":\"Emma & Lucas\",\"country\":\"Australia\",\"rating\":5,\"comment\":\"Perfectly organized and full of warm local insights.\"},{\"name\":\"Nora Patel\",\"country\":\"United Kingdom\",\"rating\":5,\"comment\":\"Safe, flexible and beautifully paced from start to finish.\"}]','[\"This itinerary is an estimate and may be adjusted for weather, safety, traffic or site access.\",\"Final inclusions, accommodation class and cancellation terms are confirmed in the booking voucher.\",\"Guest information is used only for quotation, availability checking and tour coordination.\"]','Culture','3','Private Tour','CULTURAL','0','0','Colombo','[]','94771234567','vandilatours','','','2026-07-16 08:59:46');
INSERT INTO `tours` (`id`,`title`,`subtitle`,`location`,`price`,`child_price`,`child_price_same_as_adult`,`special_offer`,`group_size`,`start_end_location`,`transport`,`best_time_to_visit`,`duration`,`nights`,`overview`,`cover_image`,`gallery_images`,`highlights`,`itinerary`,`inclusions`,`exclusions`,`important_info`,`feature_points`,`reviews_json`,`legal_notes`,`category`,`category_id`,`tour_type`,`badge_label`,`is_popular`,`is_best_seller`,`default_pickup_location`,`fixed_dates`,`whatsapp_number`,`wechat_id`,`whatsapp_qr`,`wechat_qr`,`created_at`) VALUES ('9','Ella Tea Country Escape','Scenic train rides, lush tea plantations and breathtaking mountain views.','Ella, Nuwara Eliya','68000.00','44000.00','0','Free itinerary consultation included.','2 - 10 People','Colombo','Private A/C Vehicle','All Year Round','3 Days / 2 Nights','2 Nights','Scenic train rides, lush tea plantations and breathtaking mountain views.\n\nThis Vandila tour is carefully planned with trusted transport, flexible pacing, local insight, and authentic Sri Lankan experiences.','assets/images/summary-train.jpg','[\"assets\\/images\\/summary-train.jpg\",\"assets\\/images\\/train-photo.png\",\"assets\\/images\\/home.webp\",\"assets\\/images\\/destinations\\/maldives.jpg\"]','[\"Ride one of the world\\u00e2\\u20ac\\u2122s most scenic hill-country trains\",\"Walk through tea estates and waterfall viewpoints\",\"Visit Nine Arch Bridge and Little Adam\\u00e2\\u20ac\\u2122s Peak\",\"Stay in a cozy highland hotel\"]','[{\"day\":1,\"title\":\"Arrival and first experience\",\"description\":\"Meet your guide, begin the scenic route and settle into the destination with curated local stops.\"},{\"day\":2,\"title\":\"Signature highlights\",\"description\":\"Explore the main cultural, wildlife or coastal experiences included in this journey.\"},{\"day\":3,\"title\":\"Leisure, local life and return\",\"description\":\"Enjoy flexible time, optional activities and a comfortable return or onward transfer.\"}]','[\"Private A\\/C transport\",\"English-speaking driver-guide\",\"Selected hotel stays\",\"Daily breakfast\",\"Local support\"]','[\"International flights\",\"Personal expenses\",\"Travel insurance\",\"Optional activities not listed\"]','[\"Valid passport or national ID may be required for some sites.\",\"Prices can vary by season, hotel class and final group size.\",\"Wear comfortable footwear for walks and heritage sites.\"]','[{\"icon\":\"fa-landmark\",\"title\":\"UNESCO Sites\",\"text\":\"Iconic heritage locations\"},{\"icon\":\"fa-camera\",\"title\":\"Cultural Experiences\",\"text\":\"Authentic local interactions\"},{\"icon\":\"fa-map-location-dot\",\"title\":\"Expert Local Guides\",\"text\":\"Knowledgeable and friendly\"},{\"icon\":\"fa-shield-heart\",\"title\":\"Safe & Comfortable\",\"text\":\"Your safety is our priority\"}]','[{\"name\":\"Emma & Lucas\",\"country\":\"Australia\",\"rating\":5,\"comment\":\"Perfectly organized and full of warm local insights.\"},{\"name\":\"Nora Patel\",\"country\":\"United Kingdom\",\"rating\":5,\"comment\":\"Safe, flexible and beautifully paced from start to finish.\"}]','[\"This itinerary is an estimate and may be adjusted for weather, safety, traffic or site access.\",\"Final inclusions, accommodation class and cancellation terms are confirmed in the booking voucher.\",\"Guest information is used only for quotation, availability checking and tour coordination.\"]','Adventure','1','Private Tour','FEATURED','1','0','Colombo','[]','94771234567','vandilatours','','','2026-07-16 08:59:46');
INSERT INTO `tours` (`id`,`title`,`subtitle`,`location`,`price`,`child_price`,`child_price_same_as_adult`,`special_offer`,`group_size`,`start_end_location`,`transport`,`best_time_to_visit`,`duration`,`nights`,`overview`,`cover_image`,`gallery_images`,`highlights`,`itinerary`,`inclusions`,`exclusions`,`important_info`,`feature_points`,`reviews_json`,`legal_notes`,`category`,`category_id`,`tour_type`,`badge_label`,`is_popular`,`is_best_seller`,`default_pickup_location`,`fixed_dates`,`whatsapp_number`,`wechat_id`,`whatsapp_qr`,`wechat_qr`,`created_at`) VALUES ('10','South Coast Beach Retreat','Relax on golden beaches and enjoy the best of Sri Lankaâ€™s southern coast.','Mirissa, Unawatuna, Bentota','85000.00','55000.00','0','Free itinerary consultation included.','2 - 14 People','Colombo','Private A/C Vehicle','All Year Round','4 Days / 3 Nights','3 Nights','Relax on golden beaches and enjoy the best of Sri Lankaâ€™s southern coast.\n\nThis Vandila tour is carefully planned with trusted transport, flexible pacing, local insight, and authentic Sri Lankan experiences.','assets/images/destinations/maldives.jpg','[\"assets\\/images\\/destinations\\/maldives.jpg\",\"assets\\/images\\/contact-lighthouse-hero.png\",\"assets\\/images\\/tours\\/srilanka.jpg\",\"assets\\/images\\/summary-train.jpg\"]','[\"Unwind at Mirissa, Unawatuna and Bentota beaches\",\"Optional whale watching and surf lessons\",\"Explore Galle Fort with a local guide\",\"Private coastal transfers throughout the journey\"]','[{\"day\":1,\"title\":\"Arrival and first experience\",\"description\":\"Meet your guide, begin the scenic route and settle into the destination with curated local stops.\"},{\"day\":2,\"title\":\"Signature highlights\",\"description\":\"Explore the main cultural, wildlife or coastal experiences included in this journey.\"},{\"day\":3,\"title\":\"Leisure, local life and return\",\"description\":\"Enjoy flexible time, optional activities and a comfortable return or onward transfer.\"}]','[\"Private A\\/C transport\",\"English-speaking driver-guide\",\"Selected hotel stays\",\"Daily breakfast\",\"Local support\"]','[\"International flights\",\"Personal expenses\",\"Travel insurance\",\"Optional activities not listed\"]','[\"Valid passport or national ID may be required for some sites.\",\"Prices can vary by season, hotel class and final group size.\",\"Wear comfortable footwear for walks and heritage sites.\"]','[{\"icon\":\"fa-landmark\",\"title\":\"UNESCO Sites\",\"text\":\"Iconic heritage locations\"},{\"icon\":\"fa-camera\",\"title\":\"Cultural Experiences\",\"text\":\"Authentic local interactions\"},{\"icon\":\"fa-map-location-dot\",\"title\":\"Expert Local Guides\",\"text\":\"Knowledgeable and friendly\"},{\"icon\":\"fa-shield-heart\",\"title\":\"Safe & Comfortable\",\"text\":\"Your safety is our priority\"}]','[{\"name\":\"Emma & Lucas\",\"country\":\"Australia\",\"rating\":5,\"comment\":\"Perfectly organized and full of warm local insights.\"},{\"name\":\"Nora Patel\",\"country\":\"United Kingdom\",\"rating\":5,\"comment\":\"Safe, flexible and beautifully paced from start to finish.\"}]','[\"This itinerary is an estimate and may be adjusted for weather, safety, traffic or site access.\",\"Final inclusions, accommodation class and cancellation terms are confirmed in the booking voucher.\",\"Guest information is used only for quotation, availability checking and tour coordination.\"]','Beach','6','Private Tour','BEACH','0','0','Colombo','[]','94771234567','vandilatours','','','2026-07-16 08:59:46');
INSERT INTO `tours` (`id`,`title`,`subtitle`,`location`,`price`,`child_price`,`child_price_same_as_adult`,`special_offer`,`group_size`,`start_end_location`,`transport`,`best_time_to_visit`,`duration`,`nights`,`overview`,`cover_image`,`gallery_images`,`highlights`,`itinerary`,`inclusions`,`exclusions`,`important_info`,`feature_points`,`reviews_json`,`legal_notes`,`category`,`category_id`,`tour_type`,`badge_label`,`is_popular`,`is_best_seller`,`default_pickup_location`,`fixed_dates`,`whatsapp_number`,`wechat_id`,`whatsapp_qr`,`wechat_qr`,`created_at`) VALUES ('11','Kandy Heritage Journey','Explore the sacred Temple of the Tooth and Kandyâ€™s rich cultural heritage.','Kandy','42000.00','28000.00','0','Free itinerary consultation included.','2 - 8 People','Colombo','Private A/C Vehicle','All Year Round','2 Days / 1 Night','1 Night','Explore the sacred Temple of the Tooth and Kandyâ€™s rich cultural heritage.\n\nThis Vandila tour is carefully planned with trusted transport, flexible pacing, local insight, and authentic Sri Lankan experiences.','assets/images/srilanka.jpg','[\"assets\\/images\\/srilanka.jpg\",\"assets\\/images\\/home.webp\",\"assets\\/images\\/summary-train.jpg\",\"assets\\/images\\/destinations\\/maldives.jpg\"]','[\"Visit the Temple of the Tooth Relic\",\"Enjoy a Kandyan cultural dance performance\",\"Walk beside Kandy Lake and local markets\",\"Explore royal botanical gardens\"]','[{\"day\":1,\"title\":\"Arrival and first experience\",\"description\":\"Meet your guide, begin the scenic route and settle into the destination with curated local stops.\"},{\"day\":2,\"title\":\"Signature highlights\",\"description\":\"Explore the main cultural, wildlife or coastal experiences included in this journey.\"},{\"day\":3,\"title\":\"Leisure, local life and return\",\"description\":\"Enjoy flexible time, optional activities and a comfortable return or onward transfer.\"}]','[\"Private A\\/C transport\",\"English-speaking driver-guide\",\"Selected hotel stays\",\"Daily breakfast\",\"Local support\"]','[\"International flights\",\"Personal expenses\",\"Travel insurance\",\"Optional activities not listed\"]','[\"Valid passport or national ID may be required for some sites.\",\"Prices can vary by season, hotel class and final group size.\",\"Wear comfortable footwear for walks and heritage sites.\"]','[{\"icon\":\"fa-landmark\",\"title\":\"UNESCO Sites\",\"text\":\"Iconic heritage locations\"},{\"icon\":\"fa-camera\",\"title\":\"Cultural Experiences\",\"text\":\"Authentic local interactions\"},{\"icon\":\"fa-map-location-dot\",\"title\":\"Expert Local Guides\",\"text\":\"Knowledgeable and friendly\"},{\"icon\":\"fa-shield-heart\",\"title\":\"Safe & Comfortable\",\"text\":\"Your safety is our priority\"}]','[{\"name\":\"Emma & Lucas\",\"country\":\"Australia\",\"rating\":5,\"comment\":\"Perfectly organized and full of warm local insights.\"},{\"name\":\"Nora Patel\",\"country\":\"United Kingdom\",\"rating\":5,\"comment\":\"Safe, flexible and beautifully paced from start to finish.\"}]','[\"This itinerary is an estimate and may be adjusted for weather, safety, traffic or site access.\",\"Final inclusions, accommodation class and cancellation terms are confirmed in the booking voucher.\",\"Guest information is used only for quotation, availability checking and tour coordination.\"]','Culture','3','Private Tour','CULTURAL','0','0','Colombo','[]','94771234567','vandilatours','','','2026-07-16 08:59:46');
INSERT INTO `tours` (`id`,`title`,`subtitle`,`location`,`price`,`child_price`,`child_price_same_as_adult`,`special_offer`,`group_size`,`start_end_location`,`transport`,`best_time_to_visit`,`duration`,`nights`,`overview`,`cover_image`,`gallery_images`,`highlights`,`itinerary`,`inclusions`,`exclusions`,`important_info`,`feature_points`,`reviews_json`,`legal_notes`,`category`,`category_id`,`tour_type`,`badge_label`,`is_popular`,`is_best_seller`,`default_pickup_location`,`fixed_dates`,`whatsapp_number`,`wechat_id`,`whatsapp_qr`,`wechat_qr`,`created_at`) VALUES ('12','Hill Country Scenic Explorer','Hike, explore and unwind in Sri Lankaâ€™s stunning hill country.','Nuwara Eliya, Horton Plains, Ella','92000.00','61000.00','0','Free itinerary consultation included.','2 - 10 People','Colombo','Private A/C Vehicle','All Year Round','5 Days / 4 Nights','4 Nights','Hike, explore and unwind in Sri Lankaâ€™s stunning hill country.\n\nThis Vandila tour is carefully planned with trusted transport, flexible pacing, local insight, and authentic Sri Lankan experiences.','assets/images/train-photo.png','[\"assets\\/images\\/train-photo.png\",\"assets\\/images\\/summary-train.jpg\",\"assets\\/images\\/home.webp\",\"assets\\/images\\/destinations\\/maldives.jpg\"]','[\"Hike Horton Plains and Little Adam\\u00e2\\u20ac\\u2122s Peak\",\"Visit tea factories and misty viewpoints\",\"Enjoy waterfalls, gardens and scenic rail routes\",\"Travel with a flexible private driver-guide\"]','[{\"day\":1,\"title\":\"Arrival and first experience\",\"description\":\"Meet your guide, begin the scenic route and settle into the destination with curated local stops.\"},{\"day\":2,\"title\":\"Signature highlights\",\"description\":\"Explore the main cultural, wildlife or coastal experiences included in this journey.\"},{\"day\":3,\"title\":\"Leisure, local life and return\",\"description\":\"Enjoy flexible time, optional activities and a comfortable return or onward transfer.\"}]','[\"Private A\\/C transport\",\"English-speaking driver-guide\",\"Selected hotel stays\",\"Daily breakfast\",\"Local support\"]','[\"International flights\",\"Personal expenses\",\"Travel insurance\",\"Optional activities not listed\"]','[\"Valid passport or national ID may be required for some sites.\",\"Prices can vary by season, hotel class and final group size.\",\"Wear comfortable footwear for walks and heritage sites.\"]','[{\"icon\":\"fa-landmark\",\"title\":\"UNESCO Sites\",\"text\":\"Iconic heritage locations\"},{\"icon\":\"fa-camera\",\"title\":\"Cultural Experiences\",\"text\":\"Authentic local interactions\"},{\"icon\":\"fa-map-location-dot\",\"title\":\"Expert Local Guides\",\"text\":\"Knowledgeable and friendly\"},{\"icon\":\"fa-shield-heart\",\"title\":\"Safe & Comfortable\",\"text\":\"Your safety is our priority\"}]','[{\"name\":\"Emma & Lucas\",\"country\":\"Australia\",\"rating\":5,\"comment\":\"Perfectly organized and full of warm local insights.\"},{\"name\":\"Nora Patel\",\"country\":\"United Kingdom\",\"rating\":5,\"comment\":\"Safe, flexible and beautifully paced from start to finish.\"}]','[\"This itinerary is an estimate and may be adjusted for weather, safety, traffic or site access.\",\"Final inclusions, accommodation class and cancellation terms are confirmed in the booking voucher.\",\"Guest information is used only for quotation, availability checking and tour coordination.\"]','Adventure','1','Group Tour','ADVENTURE','0','0','Colombo','[]','94771234567','vandilatours','','','2026-07-16 08:59:46');

DROP TABLE IF EXISTS `users`;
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
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`,`full_name`,`email`,`mobile`,`country`,`password`,`role`,`created_at`,`oauth_provider`,`oauth_uid`,`profile_photo`) VALUES ('1','Jaliya Weerasinghe','admin@jtours.lk','0753519396','Sri Lanka','$2y$10$Nasucz292m8hWaVJnw5CEOBQGQzfgNnxFEAhTM9lWHRWTWsFAKUhu','ADMIN','2026-07-16 08:59:39',NULL,NULL,NULL);
INSERT INTO `users` (`id`,`full_name`,`email`,`mobile`,`country`,`password`,`role`,`created_at`,`oauth_provider`,`oauth_uid`,`profile_photo`) VALUES ('2','Sarah Jenkins','sarah.j@example.com','+44 7911 123456','United Kingdom','$2y$10$OvG6qgRutEJxWvgLKQo/VOcnSFGgi3hiB0JzSdH5mvrd01PcOAvRy','CLIENT','2026-07-16 08:59:39',NULL,NULL,NULL);
INSERT INTO `users` (`id`,`full_name`,`email`,`mobile`,`country`,`password`,`role`,`created_at`,`oauth_provider`,`oauth_uid`,`profile_photo`) VALUES ('3','Michael Chen','mchen.travels@example.com','+61 491 570 110','Australia','$2y$10$OvG6qgRutEJxWvgLKQo/VOcnSFGgi3hiB0JzSdH5mvrd01PcOAvRy','CLIENT','2026-07-16 08:59:39',NULL,NULL,NULL);
INSERT INTO `users` (`id`,`full_name`,`email`,`mobile`,`country`,`password`,`role`,`created_at`,`oauth_provider`,`oauth_uid`,`profile_photo`) VALUES ('4','Emma Thompson','emma.t@example.com','+1 555 0198 232','United States','$2y$10$OvG6qgRutEJxWvgLKQo/VOcnSFGgi3hiB0JzSdH5mvrd01PcOAvRy','CLIENT','2026-07-16 08:59:39',NULL,NULL,NULL);
INSERT INTO `users` (`id`,`full_name`,`email`,`mobile`,`country`,`password`,`role`,`created_at`,`oauth_provider`,`oauth_uid`,`profile_photo`) VALUES ('5','David Müller','david.muller@example.de','+49 151 2345 6789','Germany','$2y$10$OvG6qgRutEJxWvgLKQo/VOcnSFGgi3hiB0JzSdH5mvrd01PcOAvRy','CLIENT','2026-07-16 08:59:39',NULL,NULL,NULL);
INSERT INTO `users` (`id`,`full_name`,`email`,`mobile`,`country`,`password`,`role`,`created_at`,`oauth_provider`,`oauth_uid`,`profile_photo`) VALUES ('6','Priya Sharma','priya.sharma90@example.in','+91 98765 43210','India','$2y$10$OvG6qgRutEJxWvgLKQo/VOcnSFGgi3hiB0JzSdH5mvrd01PcOAvRy','CLIENT','2026-07-16 08:59:39',NULL,NULL,NULL);
INSERT INTO `users` (`id`,`full_name`,`email`,`mobile`,`country`,`password`,`role`,`created_at`,`oauth_provider`,`oauth_uid`,`profile_photo`) VALUES ('7','Lucas Silva','lucas.silva@example.br','+55 11 99999 9999','Brazil','$2y$10$OvG6qgRutEJxWvgLKQo/VOcnSFGgi3hiB0JzSdH5mvrd01PcOAvRy','CLIENT','2026-07-16 08:59:39',NULL,NULL,NULL);
INSERT INTO `users` (`id`,`full_name`,`email`,`mobile`,`country`,`password`,`role`,`created_at`,`oauth_provider`,`oauth_uid`,`profile_photo`) VALUES ('8','Sophie Martin','sophie.m@example.fr','+33 6 12 34 56 78','France','$2y$10$OvG6qgRutEJxWvgLKQo/VOcnSFGgi3hiB0JzSdH5mvrd01PcOAvRy','CLIENT','2026-07-16 08:59:39',NULL,NULL,NULL);
INSERT INTO `users` (`id`,`full_name`,`email`,`mobile`,`country`,`password`,`role`,`created_at`,`oauth_provider`,`oauth_uid`,`profile_photo`) VALUES ('9','Test Client','client@jtours.lk','0771234567','Sri Lanka','$2y$10$pWTVyS63W7BwTWBzMiAh0OiPLYA3ES4vyvwp1Xr3BMgWehpO7p/DS','CLIENT','2026-07-16 08:59:39',NULL,NULL,NULL);

DROP TABLE IF EXISTS `wishlists`;
CREATE TABLE `wishlists` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `tour_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_tour` (`user_id`,`tour_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `wishlists` (`id`,`user_id`,`tour_id`,`created_at`) VALUES ('1','9','1','2026-07-16 08:59:39');
INSERT INTO `wishlists` (`id`,`user_id`,`tour_id`,`created_at`) VALUES ('2','9','2','2026-07-16 08:59:39');
INSERT INTO `wishlists` (`id`,`user_id`,`tour_id`,`created_at`) VALUES ('3','9','6','2026-07-16 08:59:39');
INSERT INTO `wishlists` (`id`,`user_id`,`tour_id`,`created_at`) VALUES ('4','2','3','2026-07-16 08:59:39');
INSERT INTO `wishlists` (`id`,`user_id`,`tour_id`,`created_at`) VALUES ('5','2','4','2026-07-16 08:59:39');
INSERT INTO `wishlists` (`id`,`user_id`,`tour_id`,`created_at`) VALUES ('6','4','5','2026-07-16 08:59:39');
INSERT INTO `wishlists` (`id`,`user_id`,`tour_id`,`created_at`) VALUES ('7','4','2','2026-07-16 08:59:39');

SET FOREIGN_KEY_CHECKS=1;
