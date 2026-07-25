<?php

require_once __DIR__ . '/TourCategoryDAL.php';

class TourDAL {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;

        $this->ensureHotelDetailSchema();

        // Self-healing: create tours table if not exists
        try {
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS tours (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                subtitle VARCHAR(255),
                location VARCHAR(100),
                price DECIMAL(10, 2) NOT NULL,
                child_price DECIMAL(10, 2) NULL DEFAULT NULL,
                child_price_same_as_adult TINYINT(1) DEFAULT 1,
                special_offer VARCHAR(255),
                group_size VARCHAR(100),
                duration VARCHAR(100),
                overview TEXT,
                cover_image VARCHAR(255),
                gallery_images JSON,
                highlights JSON,
                itinerary JSON,
                inclusions JSON,
                exclusions JSON,
                important_info JSON,
                category VARCHAR(100),
                is_popular BOOLEAN DEFAULT FALSE,
                is_best_seller BOOLEAN DEFAULT FALSE,
                default_pickup_location VARCHAR(255) DEFAULT NULL,
                fixed_dates JSON DEFAULT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");
        } catch (PDOException $e) {
            // Ignore
        }

        $this->ensureTourColumns();
        $this->seedDefaultTours();
        new TourCategoryDAL($this->pdo);
        
        // Self-healing: create wishlists table if not exists
        try {
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS wishlists (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                tour_id INT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY unique_user_tour (user_id, tour_id)
            )");
        } catch (PDOException $e) {
            // Ignore
        }
        
        // Ensure tour_reviews table exists for JOINs
        try {
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS tour_reviews (
                id INT AUTO_INCREMENT PRIMARY KEY,
                tour_id INT NOT NULL,
                user_id INT NOT NULL,
                rating INT NOT NULL CHECK(rating >= 1 AND rating <= 5),
                comment TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY unique_user_tour_review (user_id, tour_id)
            )");
        } catch (PDOException $e) {
            // Ignore
        }
    }

    private function ensureTourColumns(): void {
        $columns = [
            "ADD COLUMN tour_type VARCHAR(120) DEFAULT NULL AFTER category",
            "ADD COLUMN badge_label VARCHAR(80) DEFAULT NULL AFTER tour_type",
            "ADD COLUMN nights VARCHAR(80) DEFAULT NULL AFTER duration",
            "ADD COLUMN start_end_location VARCHAR(255) DEFAULT NULL AFTER group_size",
            "ADD COLUMN transport VARCHAR(255) DEFAULT NULL AFTER start_end_location",
            "ADD COLUMN best_time_to_visit VARCHAR(255) DEFAULT NULL AFTER transport",
            "ADD COLUMN feature_points JSON DEFAULT NULL AFTER important_info",
            "ADD COLUMN reviews_json JSON DEFAULT NULL AFTER feature_points",
            "ADD COLUMN legal_notes JSON DEFAULT NULL AFTER reviews_json",
            "ADD COLUMN whatsapp_number VARCHAR(50) DEFAULT NULL AFTER fixed_dates",
            "ADD COLUMN wechat_id VARCHAR(100) DEFAULT NULL AFTER whatsapp_number",
            "ADD COLUMN whatsapp_qr VARCHAR(255) DEFAULT NULL AFTER wechat_id",
            "ADD COLUMN wechat_qr VARCHAR(255) DEFAULT NULL AFTER whatsapp_qr"
        ];

        foreach ($columns as $column) {
            try { $this->pdo->exec("ALTER TABLE tours " . $column); } catch (PDOException $e) { }
        }
    }

    private function seedDefaultTours(): void {
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS app_seed_status (seed_name VARCHAR(100) PRIMARY KEY, seeded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM app_seed_status WHERE seed_name = 'tours'");
        $stmt->execute();
        if ((int)$stmt->fetchColumn() > 0) {
            return;
        }

        $count = (int)$this->pdo->query("SELECT COUNT(*) FROM tours")->fetchColumn();
        if ($count > 0) {
            $this->pdo->exec("INSERT IGNORE INTO app_seed_status (seed_name) VALUES ('tours')");
            return;
        }

        foreach ($this->defaultTours() as $tour) {
            $stmt = $this->pdo->prepare("SELECT id FROM tours WHERE title = ? LIMIT 1");
            $stmt->execute([$tour['title']]);
            $id = $stmt->fetchColumn();

            if ($id) {
                // Tour already exists, do not overwrite user data like reviews.
                continue;
            }

            $params = [
                ':title' => $tour['title'],
                ':subtitle' => $tour['subtitle'],
                ':location' => $tour['location'],
                ':price' => $tour['price'],
                ':child_price' => $tour['child_price'],
                ':child_price_same_as_adult' => 0,
                ':special_offer' => $tour['special_offer'],
                ':group_size' => $tour['group_size'],
                ':duration' => $tour['duration'],
                ':nights' => $tour['nights'],
                ':overview' => $tour['overview'],
                ':cover_image' => $tour['cover_image'],
                ':gallery_images' => json_encode($tour['gallery_images']),
                ':highlights' => json_encode($tour['highlights']),
                ':itinerary' => json_encode($tour['itinerary']),
                ':inclusions' => json_encode($tour['inclusions']),
                ':exclusions' => json_encode($tour['exclusions']),
                ':important_info' => json_encode($tour['important_info']),
                ':category' => $tour['category'],
                ':tour_type' => $tour['tour_type'],
                ':badge_label' => $tour['badge_label'],
                ':is_popular' => $tour['is_popular'],
                ':is_best_seller' => $tour['is_best_seller'],
                ':default_pickup_location' => $tour['default_pickup_location'],
                ':fixed_dates' => json_encode($tour['fixed_dates']),
                ':start_end_location' => $tour['start_end_location'],
                ':transport' => $tour['transport'],
                ':best_time_to_visit' => $tour['best_time_to_visit'],
                ':feature_points' => json_encode($tour['feature_points']),
                ':reviews_json' => json_encode($tour['reviews_json'] ?? []),
                ':legal_notes' => json_encode($tour['legal_notes'] ?? []),
                ':whatsapp_number' => $tour['whatsapp_number'] ?? '94776288279',
                ':wechat_id' => $tour['wechat_id'] ?? 'Vandila Tours',
                ':whatsapp_qr' => $tour['whatsapp_qr'] ?? '',
                ':wechat_qr' => $tour['wechat_qr'] ?? '',
            ];

            $sql = "INSERT INTO tours
                (title, subtitle, location, price, child_price, child_price_same_as_adult, special_offer,
                 group_size, duration, nights, overview, cover_image, gallery_images, highlights, itinerary,
                 inclusions, exclusions, important_info, category, tour_type, badge_label, is_popular,
                 is_best_seller, default_pickup_location, fixed_dates, start_end_location, transport,
                 best_time_to_visit, feature_points, reviews_json, legal_notes, whatsapp_number, wechat_id,
                 whatsapp_qr, wechat_qr)
                VALUES
                (:title, :subtitle, :location, :price, :child_price, :child_price_same_as_adult, :special_offer,
                 :group_size, :duration, :nights, :overview, :cover_image, :gallery_images, :highlights, :itinerary,
                 :inclusions, :exclusions, :important_info, :category, :tour_type, :badge_label, :is_popular,
                 :is_best_seller, :default_pickup_location, :fixed_dates, :start_end_location, :transport,
                 :best_time_to_visit, :feature_points, :reviews_json, :legal_notes, :whatsapp_number, :wechat_id,
                 :whatsapp_qr, :wechat_qr)";
            $this->pdo->prepare($sql)->execute($params);
        }
        
        $this->pdo->exec("INSERT IGNORE INTO app_seed_status (seed_name) VALUES ('tours')");
    }

    private function defaultTours(): array {
        $sigiriya = 'assets/images/home.webp';
        $yala = 'assets/images/tours/srilanka.webp';
        $ella = 'assets/images/summary-train.webp';
        $beach = 'assets/images/destinations/maldives.webp';
        $kandy = 'assets/images/srilanka.webp';
        $hills = 'assets/images/train-photo.webp';
        $gallery = [$sigiriya, 'assets/images/home-vertical.webp', $kandy, $ella, $yala, $beach];

        $commonFeatures = [
            ['icon' => 'fa-landmark', 'title' => 'UNESCO Sites', 'text' => 'Iconic heritage locations'],
            ['icon' => 'fa-camera', 'title' => 'Cultural Experiences', 'text' => 'Authentic local interactions'],
            ['icon' => 'fa-map-location-dot', 'title' => 'Expert Local Guides', 'text' => 'Knowledgeable and friendly'],
            ['icon' => 'fa-shield-heart', 'title' => 'Safe & Comfortable', 'text' => 'Your safety is our priority'],
        ];

        return [
            $this->tourSeed('Yala Wildlife Safari', 'Experience thrilling wildlife safaris in Sri Lankaâ€™s most famous national park.', 'Yala National Park', 48000, 32000, '2 Days', '1 Night', '5 - 9 People', 'Wildlife', 'Group Tour', 'BEST SELLER', $yala, [$yala, 'assets/images/dashboard-hero-new.webp', $beach, $ella], [
                'Spot leopards, elephants and birdlife with a trained safari guide',
                'Private A/C transfer from Colombo or southern coast hotels',
                'Sunrise or sunset jeep safari inside Yala National Park',
                'Comfortable lodge stay near the park boundary'
            ], $commonFeatures),
            $this->tourSeed('Sigiriya & Cultural Triangle', 'Discover ancient kingdoms, UNESCO sites and iconic landmarks.', 'Sigiriya, Dambulla, Polonnaruwa', 78000, 52000, '3 Days', '2 Nights', '2 - 12 People', 'Culture', 'Private Tour', 'CULTURAL', $sigiriya, $gallery, [
                'Climb the iconic Sigiriya Rock Fortress',
                'Explore the ancient city of Polonnaruwa',
                'Visit Dambulla Cave Temple and sacred stupas',
                'Experience a traditional Sri Lankan village lunch'
            ], $commonFeatures),
            $this->tourSeed('Ella Tea Country Escape', 'Scenic train rides, lush tea plantations and breathtaking mountain views.', 'Ella, Nuwara Eliya', 68000, 44000, '3 Days', '2 Nights', '2 - 10 People', 'Adventure', 'Private Tour', 'FEATURED', $ella, [$ella, $hills, $sigiriya, $beach], [
                'Ride one of the worldâ€™s most scenic hill-country trains',
                'Walk through tea estates and waterfall viewpoints',
                'Visit Nine Arch Bridge and Little Adamâ€™s Peak',
                'Stay in a cozy highland hotel'
            ], $commonFeatures),
            $this->tourSeed('South Coast Beach Retreat', 'Relax on golden beaches and enjoy the best of Sri Lankaâ€™s southern coast.', 'Mirissa, Unawatuna, Bentota', 85000, 55000, '4 Days', '3 Nights', '2 - 14 People', 'Beach', 'Private Tour', 'BEACH', $beach, [$beach, 'assets/images/contact-lighthouse-hero.webp', $yala, $ella], [
                'Unwind at Mirissa, Unawatuna and Bentota beaches',
                'Optional whale watching and surf lessons',
                'Explore Galle Fort with a local guide',
                'Private coastal transfers throughout the journey'
            ], $commonFeatures),
            $this->tourSeed('Kandy Heritage Journey', 'Explore the sacred Temple of the Tooth and Kandyâ€™s rich cultural heritage.', 'Kandy', 42000, 28000, '2 Days', '1 Night', '2 - 8 People', 'Culture', 'Private Tour', 'CULTURAL', $kandy, [$kandy, $sigiriya, $ella, $beach], [
                'Visit the Temple of the Tooth Relic',
                'Enjoy a Kandyan cultural dance performance',
                'Walk beside Kandy Lake and local markets',
                'Explore royal botanical gardens'
            ], $commonFeatures),
            $this->tourSeed('Hill Country Scenic Explorer', 'Hike, explore and unwind in Sri Lankaâ€™s stunning hill country.', 'Nuwara Eliya, Horton Plains, Ella', 92000, 61000, '5 Days', '4 Nights', '2 - 10 People', 'Adventure', 'Group Tour', 'ADVENTURE', $hills, [$hills, $ella, $sigiriya, $beach], [
                'Hike Horton Plains and Little Adamâ€™s Peak',
                'Visit tea factories and misty viewpoints',
                'Enjoy waterfalls, gardens and scenic rail routes',
                'Travel with a flexible private driver-guide'
            ], $commonFeatures),
        ];
    }

    private function tourSeed($title, $subtitle, $location, $price, $childPrice, $days, $nights, $groupSize, $category, $type, $badge, $cover, array $gallery, array $highlights, array $features): array {
        return [
            'title' => $title,
            'subtitle' => $subtitle,
            'location' => $location,
            'price' => $price,
            'child_price' => $childPrice,
            'special_offer' => 'Free itinerary consultation included.',
            'group_size' => $groupSize,
            'duration' => $days . ' / ' . $nights,
            'nights' => $nights,
            'overview' => $subtitle . "\n\nThis Vandila tour is carefully planned with trusted transport, flexible pacing, local insight, and authentic Sri Lankan experiences.",
            'cover_image' => $cover,
            'gallery_images' => $gallery,
            'highlights' => $highlights,
            'itinerary' => [
                ['day' => 1, 'title' => 'Arrival and first experience', 'description' => 'Meet your guide, begin the scenic route and settle into the destination with curated local stops.'],
                ['day' => 2, 'title' => 'Signature highlights', 'description' => 'Explore the main cultural, wildlife or coastal experiences included in this journey.'],
                ['day' => 3, 'title' => 'Leisure, local life and return', 'description' => 'Enjoy flexible time, optional activities and a comfortable return or onward transfer.']
            ],
            'inclusions' => ['Private A/C transport', 'English-speaking driver-guide', 'Selected hotel stays', 'Daily breakfast', 'Local support'],
            'exclusions' => ['International flights', 'Personal expenses', 'Travel insurance', 'Optional activities not listed'],
            'important_info' => ['Valid passport or national ID may be required for some sites.', 'Prices can vary by season, hotel class and final group size.', 'Wear comfortable footwear for walks and heritage sites.'],
            'category' => $category,
            'tour_type' => $type,
            'badge_label' => $badge,
            'is_popular' => $badge === 'FEATURED' ? 1 : 0,
            'is_best_seller' => $badge === 'BEST SELLER' ? 1 : 0,
            'default_pickup_location' => 'Colombo',
            'fixed_dates' => [],
            'start_end_location' => 'Colombo',
            'transport' => 'Private A/C Vehicle',
            'best_time_to_visit' => 'All Year Round',
            'feature_points' => $features,
            'reviews_json' => [
                ['name' => 'Emma & Lucas', 'country' => 'Australia', 'rating' => 5, 'comment' => 'Perfectly organized and full of warm local insights.'],
                ['name' => 'Nora Patel', 'country' => 'United Kingdom', 'rating' => 5, 'comment' => 'Safe, flexible and beautifully paced from start to finish.']
            ],
            'legal_notes' => ['This itinerary is an estimate and may be adjusted for weather, safety, traffic or site access.', 'Final inclusions, accommodation class and cancellation terms are confirmed in the booking voucher.', 'Guest information is used only for quotation, availability checking and tour coordination.'],
            'whatsapp_number' => '94771234567',
            'wechat_id' => 'vandilatours',
            'whatsapp_qr' => '',
            'wechat_qr' => ''
        ];
    }

    private function ensureHotelDetailSchema() {
        $hotelChanges = [
            "ADD COLUMN badge_label VARCHAR(120) NULL AFTER tier",
            "ADD COLUMN best_for VARCHAR(255) NULL AFTER location_name",
            "ADD COLUMN distance_note VARCHAR(255) NULL AFTER best_for",
            "ADD COLUMN check_in_time VARCHAR(40) NULL AFTER distance_note",
            "ADD COLUMN check_out_time VARCHAR(40) NULL AFTER check_in_time",
            "ADD COLUMN meal_plan VARCHAR(120) NULL AFTER check_out_time",
            "ADD COLUMN cancellation_policy VARCHAR(255) NULL AFTER meal_plan",
            "ADD COLUMN detail_highlights LONGTEXT NULL AFTER amenities",
            "ADD COLUMN quick_facts LONGTEXT NULL AFTER detail_highlights",
            "ADD COLUMN dining_json LONGTEXT NULL AFTER quick_facts",
            "ADD COLUMN map_points_json LONGTEXT NULL AFTER dining_json",
            "ADD COLUMN policies_json LONGTEXT NULL AFTER map_points_json",
            "ADD COLUMN reviews_json LONGTEXT NULL AFTER policies_json",
            "ADD COLUMN certifications_json LONGTEXT NULL AFTER reviews_json"
        ];
        foreach ($hotelChanges as $change) {
            try { $this->pdo->exec("ALTER TABLE hotels $change"); } catch (PDOException $e) {}
        }
        foreach ([
            "ADD COLUMN facilities_json LONGTEXT NULL AFTER amenities",
            "ADD COLUMN details_json LONGTEXT NULL AFTER facilities_json"
        ] as $change) {
            try { $this->pdo->exec("ALTER TABLE hotel_rooms $change"); } catch (PDOException $e) {}
        }
    }

    public function getAllTours($search = '', $destination = '', $type = '', $duration = '', $sortBy = '', $wishlistUserId = null, $limit = 6, $offset = 0, $includeUnpublished = false) {
        $query = "SELECT tours.*, COALESCE(r.avg_rating, 0) as avg_rating, COALESCE(r.review_count, 0) as review_count 
                  FROM tours 
                  LEFT JOIN (
                      SELECT tour_id, ROUND(AVG(rating), 1) as avg_rating, COUNT(*) as review_count 
                      FROM tour_reviews 
                      GROUP BY tour_id
                  ) r ON tours.id = r.tour_id ";
        
        if ($wishlistUserId) {
            $query .= "INNER JOIN wishlists w ON tours.id = w.tour_id ";
        }
        
        $query .= "WHERE 1=1 ";
        $params = [];

        if (!$includeUnpublished) {
            $query .= " AND publication_status = 'published'";
        }

        if (!empty($search)) {
            $query .= " AND (title LIKE :search_title OR location LIKE :search_location OR category LIKE :search_category)";
            $params[':search_title'] = '%' . $search . '%';
            $params[':search_location'] = '%' . $search . '%';
            $params[':search_category'] = '%' . $search . '%';
        }

        if (!empty($destination)) {
            $query .= " AND (location LIKE :destination_like OR EXISTS (
                SELECT 1 FROM tour_destinations_link tdl
                INNER JOIN destinations d ON d.id = tdl.destination_id
                WHERE tdl.tour_id = tours.id AND d.name = :destination
            ))";
            $params[':destination'] = $destination;
            $params[':destination_like'] = '%' . $destination . '%';
        }

        if (!empty($type)) {
            $query .= " AND (category = :type_name OR category_id IN (SELECT id FROM tour_categories WHERE slug = :type_slug))";
            $params[':type_name'] = $type;
            $params[':type_slug'] = $type;
        }

        if (!empty($duration)) {
            if ($duration === 'short') {
                $query .= " AND CAST(SUBSTRING_INDEX(duration, ' ', 1) AS UNSIGNED) BETWEEN 1 AND 3";
            } elseif ($duration === 'medium') {
                $query .= " AND CAST(SUBSTRING_INDEX(duration, ' ', 1) AS UNSIGNED) BETWEEN 4 AND 7";
            } elseif ($duration === 'long') {
                $query .= " AND CAST(SUBSTRING_INDEX(duration, ' ', 1) AS UNSIGNED) >= 8";
            }
        }

        if ($wishlistUserId) {
            $query .= " AND w.user_id = :wishlist_user_id";
            $params[':wishlist_user_id'] = $wishlistUserId;
        }

        if (!empty($sortBy)) {
            if ($sortBy === 'Recommended') {
                $query .= $this->recommendedOrderSql();
            } elseif ($sortBy === 'Popular') {
                $query .= " ORDER BY is_popular DESC, id ASC";
            } elseif ($sortBy === 'Price: Low to High') {
                $query .= " ORDER BY price ASC";
            } elseif ($sortBy === 'Price: High to Low') {
                $query .= " ORDER BY price DESC";
            } else {
                $query .= $this->recommendedOrderSql();
            }
        } else {
            $query .= $this->recommendedOrderSql();
        }

        if ($limit > 0) {
            $query .= " LIMIT :limit OFFSET :offset";
            $params[':limit'] = (int)$limit;
            $params[':offset'] = (int)$offset;
        }

        $stmt = $this->pdo->prepare($query);
        foreach ($params as $key => &$val) {
            if ($key === ':limit' || $key === ':offset') {
                $stmt->bindParam($key, $val, PDO::PARAM_INT);
            } else {
                $stmt->bindParam($key, $val);
            }
        }
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function recommendedOrderSql(): string {
        return " ORDER BY
            CASE WHEN title IN (
                'Yala Wildlife Safari',
                'Sigiriya & Cultural Triangle',
                'Ella Tea Country Escape',
                'South Coast Beach Retreat',
                'Kandy Heritage Journey',
                'Hill Country Scenic Explorer'
            ) THEN 0 ELSE 1 END,
            FIELD(title,
                'Yala Wildlife Safari',
                'Sigiriya & Cultural Triangle',
                'Ella Tea Country Escape',
                'South Coast Beach Retreat',
                'Kandy Heritage Journey',
                'Hill Country Scenic Explorer'
            ),
            is_best_seller DESC,
            is_popular DESC,
            tours.id ASC";
    }

    public function getTotalToursCount($search = '', $destination = '', $type = '', $duration = '', $wishlistUserId = null) {
        $query = "SELECT COUNT(*) FROM tours ";
        if ($wishlistUserId) {
            $query .= "INNER JOIN wishlists w ON tours.id = w.tour_id ";
        }
        $query .= "WHERE 1=1 ";
        $params = [];

        if (!empty($search)) {
            $query .= " AND (title LIKE :search_title OR location LIKE :search_location OR category LIKE :search_category)";
            $params[':search_title'] = '%' . $search . '%';
            $params[':search_location'] = '%' . $search . '%';
            $params[':search_category'] = '%' . $search . '%';
        }
        if (!empty($destination)) {
            $query .= " AND (location LIKE :destination_like OR EXISTS (
                SELECT 1 FROM tour_destinations_link tdl
                INNER JOIN destinations d ON d.id = tdl.destination_id
                WHERE tdl.tour_id = tours.id AND d.name = :destination
            ))";
            $params[':destination'] = $destination;
            $params[':destination_like'] = '%' . $destination . '%';
        }
        if (!empty($type)) {
            $query .= " AND (category = :type_name OR category_id IN (SELECT id FROM tour_categories WHERE slug = :type_slug))";
            $params[':type_name'] = $type;
            $params[':type_slug'] = $type;
        }
        if (!empty($duration)) {
            if ($duration === 'short') {
                $query .= " AND CAST(SUBSTRING_INDEX(duration, ' ', 1) AS UNSIGNED) BETWEEN 1 AND 3";
            } elseif ($duration === 'medium') {
                $query .= " AND CAST(SUBSTRING_INDEX(duration, ' ', 1) AS UNSIGNED) BETWEEN 4 AND 7";
            } elseif ($duration === 'long') {
                $query .= " AND CAST(SUBSTRING_INDEX(duration, ' ', 1) AS UNSIGNED) >= 8";
            }
        }
        if ($wishlistUserId) {
            $query .= " AND w.user_id = :wishlist_user_id";
            $params[':wishlist_user_id'] = $wishlistUserId;
        }

        $stmt = $this->pdo->prepare($query);
        foreach ($params as $key => &$val) {
            $stmt->bindParam($key, $val);
        }
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function getTourById($id) {
        $stmt = $this->pdo->prepare("
            SELECT tours.*, COALESCE(r.avg_rating, 0) as avg_rating, COALESCE(r.review_count, 0) as review_count 
            FROM tours 
            LEFT JOIN (
                SELECT tour_id, ROUND(AVG(rating), 1) as avg_rating, COUNT(*) as review_count 
                FROM tour_reviews 
                GROUP BY tour_id
            ) r ON tours.id = r.tour_id 
            WHERE tours.id = :id
        ");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function toggleWishlist($userId, $tourId) {
        $stmt = $this->pdo->prepare("SELECT id FROM wishlists WHERE user_id = ? AND tour_id = ?");
        $stmt->execute([$userId, $tourId]);
        
        if ($stmt->fetch()) {
            // Remove from wishlist
            $del = $this->pdo->prepare("DELETE FROM wishlists WHERE user_id = ? AND tour_id = ?");
            $del->execute([$userId, $tourId]);
            return ['status' => 'removed'];
        } else {
            // Add to wishlist
            $ins = $this->pdo->prepare("INSERT INTO wishlists (user_id, tour_id) VALUES (?, ?)");
            $ins->execute([$userId, $tourId]);
            return ['status' => 'added'];
        }
    }
    
    public function getUserWishlistTourIds($userId) {
        if (!$userId) return [];
        $stmt = $this->pdo->prepare("SELECT tour_id FROM wishlists WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    public function getAllTourCategories() {
        $stmt = $this->pdo->query("SELECT name FROM tour_categories WHERE is_active = 1 ORDER BY sort_order ASC, name ASC");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // New methods for Tour Places, Hotels, etc.
    public function getTourPlaces($tourId) {
        $stmt = $this->pdo->prepare("
            SELECT tp.*, d.name as destination_name,
                   COALESCE(p.name, tp.place_name) as place_name,
                   p.place_label as place_label,
                   COALESCE(p.short_description, tp.short_description) as short_description,
                   COALESCE(p.full_description, tp.full_description) as full_description,
                   COALESCE(p.latitude, tp.latitude) as latitude,
                   COALESCE(p.longitude, tp.longitude) as longitude,
                   COALESCE(p.estimated_duration, tp.estimated_duration) as estimated_duration,
                   p.highlight_label as highlight_label,
                   COALESCE(p.main_image, tp.main_image) as main_image,
                   COALESCE(p.gallery_images, tp.gallery_images) as gallery_images,
                   COALESCE(p.activities, tp.activities) as activities
            FROM tour_places tp
            LEFT JOIN destinations d ON tp.destination_id = d.id
            LEFT JOIN places p ON tp.place_id = p.id
            WHERE tp.tour_id = :tour_id AND tp.is_active = 1
            ORDER BY tp.day_number ASC, tp.sort_order ASC
        ");
        $stmt->execute(['tour_id' => $tourId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTourHotelOptions($tourId) {
        $stmt = $this->pdo->prepare("
            SELECT tho.*, h.name as hotel_name, h.type, h.tier as hotel_tier,
                   h.is_active as hotel_is_active, h.publication_status as hotel_status,
                   h.location_name, h.short_description as hotel_short_description, 
                   h.full_description as hotel_full_description, h.main_image as hotel_main_image, 
                   h.amenities as hotel_amenities, h.gallery_images as hotel_gallery_images, h.slug, h.website_url, h.latitude, h.longitude,
                   r.room_name, r.room_type, r.tier as room_tier, r.capacity_adults, r.capacity_children,
                   r.price_per_night, r.currency, r.is_active as room_is_active, r.rooms_available,
                   r.short_description as room_short_description, r.gallery_images as room_gallery_images, r.amenities as room_amenities
            FROM tour_hotel_options tho
            LEFT JOIN hotel_rooms r ON tho.room_id = r.id
            LEFT JOIN hotels h ON tho.hotel_id = h.id
            WHERE tho.tour_id = :tour_id AND tho.is_active = 1
            ORDER BY tho.day_number ASC, tho.sort_order ASC
        ");
        $stmt->execute(['tour_id' => $tourId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getHotelById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM hotels WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getHotelRooms($hotelId) {
        $stmt = $this->pdo->prepare("SELECT * FROM hotel_rooms WHERE hotel_id = :hotel_id ORDER BY sort_order ASC, id ASC");
        $stmt->execute(['hotel_id' => $hotelId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllHotels($filters = []) {
        $query = "SELECT * FROM hotels WHERE is_active = 1";
        $params = [];
        if (!empty($filters['tier'])) {
            $query .= " AND tier = :tier";
            $params['tier'] = $filters['tier'];
        }
        if (!empty($filters['type'])) {
            $query .= " AND type = :type";
            $params['type'] = $filters['type'];
        }
        $query .= " ORDER BY name ASC";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllHotelRooms() {
        $rooms = [];
        foreach ($this->getHotelRoomCatalog() as $hotel) {
            foreach ($hotel['rooms'] as $room) $rooms[] = $room;
        }
        return $rooms;
    }

    /**
     * One-query, non-cached room catalog for the admin tour editor.
     * Active draft and published hotels are included; archived/disabled hotels
     * are excluded from new selections. Disabled rooms remain in the payload so
     * an existing tour selection can be described as unavailable.
     */
    public function getHotelRoomCatalog() {
        $sql = "SELECT
                    h.id AS hotel_id, h.name AS hotel_name, h.location_name,
                    h.city, h.tier AS hotel_tier, h.meal_plan,
                    h.publication_status AS hotel_status, h.is_active AS hotel_is_active,
                    r.id AS room_id, r.room_name, r.room_type, r.tier AS room_tier,
                    r.price_per_night, COALESCE(NULLIF(r.currency, ''), 'USD') AS currency,
                    r.capacity_adults, r.capacity_children, r.max_occupancy,
                    r.rooms_available, r.is_active AS room_is_active
                FROM hotels h
                LEFT JOIN hotel_rooms r ON r.hotel_id = h.id
                WHERE h.is_active = :active
                  AND h.publication_status IN ('draft', 'published')
                ORDER BY h.name ASC, r.sort_order ASC, r.room_name ASC, r.id ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['active' => 1]);

        $catalog = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $hotelId = (int)$row['hotel_id'];
            if (!isset($catalog[$hotelId])) {
                $catalog[$hotelId] = [
                    'hotel_id' => $hotelId,
                    'hotel_name' => (string)$row['hotel_name'],
                    'location_name' => (string)($row['location_name'] ?? ''),
                    'city' => (string)($row['city'] ?? ''),
                    'hotel_tier' => (string)($row['hotel_tier'] ?? ''),
                    'meal_plan' => (string)($row['meal_plan'] ?? ''),
                    'hotel_status' => (string)($row['hotel_status'] ?? 'draft'),
                    'hotel_is_active' => (bool)$row['hotel_is_active'],
                    'rooms' => [],
                ];
            }
            if ($row['room_id'] === null) continue;
            $catalog[$hotelId]['rooms'][] = [
                'id' => (int)$row['room_id'],
                'hotel_id' => $hotelId,
                'hotel_name' => (string)$row['hotel_name'],
                'location_name' => (string)($row['location_name'] ?? ''),
                'city' => (string)($row['city'] ?? ''),
                'hotel_tier' => (string)($row['hotel_tier'] ?? ''),
                'hotel_status' => (string)($row['hotel_status'] ?? 'draft'),
                'meal_plan' => (string)($row['meal_plan'] ?? ''),
                'room_name' => (string)$row['room_name'],
                'room_type' => (string)($row['room_type'] ?? ''),
                'tier' => (string)($row['room_tier'] ?? ''),
                'price_per_night' => (float)($row['price_per_night'] ?? 0),
                'currency' => (string)$row['currency'],
                'capacity_adults' => (int)($row['capacity_adults'] ?? 0),
                'capacity_children' => (int)($row['capacity_children'] ?? 0),
                'max_occupancy' => (int)($row['max_occupancy'] ?? 0),
                'rooms_available' => (int)($row['rooms_available'] ?? 0),
                'is_active' => (bool)$row['room_is_active'],
            ];
        }
        return array_values($catalog);
    }

    public function addReviewJson($tourId, $name, $rating, $comment) {
        $tour = $this->getTourById($tourId);
        if (!$tour) return false;
        
        $reviews = json_decode($tour['reviews_json'] ?? '[]', true);
        if (!is_array($reviews)) $reviews = [];
        
        // Add new review at the beginning
        array_unshift($reviews, [
            'name' => $name,
            'rating' => (int)$rating,
            'comment' => $comment,
            'date' => date('Y-m-d')
        ]);
        
        $stmt = $this->pdo->prepare("UPDATE tours SET reviews_json = :reviews WHERE id = :id");
        return $stmt->execute([
            'reviews' => json_encode($reviews),
            'id' => $tourId
        ]);
    }
}
