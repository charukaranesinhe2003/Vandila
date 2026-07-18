<?php
require_once __DIR__ . '/config/init.php';
global $pdo;

$sql = "
CREATE TABLE IF NOT EXISTS `page_banners` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `page_slug` varchar(50) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `mobile_image_path` varchar(255) DEFAULT NULL,
  `focal_x` float DEFAULT 50,
  `focal_y` float DEFAULT 50,
  `mobile_focal_x` float DEFAULT 50,
  `mobile_focal_y` float DEFAULT 50,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` text DEFAULT NULL,
  `eyebrow` varchar(255) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_page_slug` (`page_slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

try {
    $pdo->exec($sql);
    echo "page_banners table created successfully.\n";
} catch (PDOException $e) {
    echo "Error creating table: " . $e->getMessage() . "\n";
}
