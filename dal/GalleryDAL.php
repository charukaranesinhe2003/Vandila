<?php
class GalleryDAL {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->ensureTables();
        $this->seedDefaultsIfEmpty();
    }

    private function ensureTables(): void {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS gallery_stories (
                id INT AUTO_INCREMENT PRIMARY KEY,
                slug VARCHAR(160) NOT NULL UNIQUE,
                topic VARCHAR(255) NOT NULL,
                subtitle VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                best_for VARCHAR(255) NOT NULL,
                cover_image VARCHAR(255) NOT NULL,
                banner_image VARCHAR(255) DEFAULT NULL,
                category VARCHAR(100) DEFAULT NULL,
                intro_title VARCHAR(255) DEFAULT NULL,
                intro_body TEXT DEFAULT NULL,
                quote_text TEXT DEFAULT NULL,
                quote_image VARCHAR(255) DEFAULT NULL,
                cta_label VARCHAR(255) DEFAULT NULL,
                cta_image VARCHAR(255) DEFAULT NULL,
                photo_count INT NOT NULL DEFAULT 0,
                sort_order INT NOT NULL DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $this->ensureStoryColumns();

        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS gallery_images (
                id INT AUTO_INCREMENT PRIMARY KEY,
                story_id INT NULL,
                name VARCHAR(255) NOT NULL,
                category VARCHAR(100) NOT NULL,
                location VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                image_path VARCHAR(255) NOT NULL,
                aspect_ratio DECIMAL(5,2) NOT NULL DEFAULT 1.00,
                sort_order INT NOT NULL DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_gallery_category (category),
                INDEX idx_gallery_story (story_id),
                CONSTRAINT fk_gallery_story FOREIGN KEY (story_id) REFERENCES gallery_stories(id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS gallery_story_tours (
                id INT AUTO_INCREMENT PRIMARY KEY,
                story_id INT NOT NULL,
                title VARCHAR(255) NOT NULL,
                category VARCHAR(100) NOT NULL,
                duration VARCHAR(80) NOT NULL,
                route VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                visits TEXT NOT NULL,
                price DECIMAL(10,2) NOT NULL DEFAULT 0,
                cover_image VARCHAR(255) NOT NULL,
                sort_order INT NOT NULL DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_story_tours_story (story_id),
                CONSTRAINT fk_gallery_story_tour_story FOREIGN KEY (story_id) REFERENCES gallery_stories(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }

    private function ensureStoryColumns(): void {
        $columns = [
            "ADD COLUMN banner_image VARCHAR(255) DEFAULT NULL",
            "ADD COLUMN category VARCHAR(100) DEFAULT NULL",
            "ADD COLUMN intro_title VARCHAR(255) DEFAULT NULL",
            "ADD COLUMN intro_body TEXT DEFAULT NULL",
            "ADD COLUMN quote_text TEXT DEFAULT NULL",
            "ADD COLUMN quote_image VARCHAR(255) DEFAULT NULL",
            "ADD COLUMN cta_label VARCHAR(255) DEFAULT NULL",
            "ADD COLUMN cta_image VARCHAR(255) DEFAULT NULL",
        ];

        foreach ($columns as $clause) {
            try {
                $this->pdo->exec("ALTER TABLE gallery_stories " . $clause);
            } catch (PDOException $e) {
                // Column already exists.
            }
        }
    }

    private function seedDefaultsIfEmpty(): void {
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS app_seed_status (seed_name VARCHAR(100) PRIMARY KEY, seeded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM app_seed_status WHERE seed_name = 'gallery'");
        $stmt->execute();
        if ((int)$stmt->fetchColumn() > 0) {
            return;
        }

        $count = (int)$this->pdo->query("SELECT COUNT(*) FROM gallery_images")->fetchColumn();
        if ($count > 0) {
            $this->pdo->exec("INSERT IGNORE INTO app_seed_status (seed_name) VALUES ('gallery')");
            return;
        }

        $stories = $this->defaultStories();

        $storyStmt = $this->pdo->prepare("
            INSERT INTO gallery_stories
            (slug, topic, subtitle, description, best_for, cover_image, banner_image, category, intro_title, intro_body, quote_text, quote_image, cta_label, cta_image, photo_count, sort_order)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        foreach ($stories as $story) {
            $storyStmt->execute($story);
        }

        $storyIds = [];
        $stmt = $this->pdo->query("SELECT id, slug FROM gallery_stories");
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $storyIds[$row['slug']] = (int)$row['id'];
        }

        $images = [
            ['coastal-escapes', 'Mirissa Palm Bay', 'Beaches', 'Mirissa', 'A bright tropical bay framed by palms, soft white sand, and calm blue water.', 'assets/images/gallery/gal-mirissa.webp', 1.78, 1],
            ['coastal-escapes', 'Galle Lighthouse Coast', 'Landscapes', 'Galle Fort', 'Ocean cliffs, colonial lighthouse views, and sunset waves along the southern coast.', 'assets/images/gallery/gal-galle.webp', 1.12, 2],
            ['coastal-escapes', 'Palm Shore Walk', 'Beaches', 'Tangalle', 'A quiet golden beach lined with palms and warm afternoon light.', 'assets/images/gallery/gal-tangalle.webp', 0.72, 3],
            ['cultural-wonders', 'Sigiriya Rock Fortress', 'Culture', 'Central Province', 'The iconic rock fortress rising from Sri Lanka’s green heart.', 'assets/images/gallery/gal-sigiriya.webp', 1.48, 4],
            ['wild-sri-lanka', 'Leopard in the Wild', 'Wildlife', 'Yala', 'A rare leopard sighting among forest rocks during a morning safari.', 'assets/images/gallery/gal-leopard.webp', 0.82, 5],
            ['cultural-wonders', 'Kandyan Dancers', 'Culture', 'Kandy', 'Traditional dancers in a glowing temple hall, carrying rhythm and ritual.', 'assets/images/gallery/gal-kandy-dance.webp', 0.78, 6],
            ['landscapes', 'Nuwara Eliya Tea Country', 'Tea Country', 'Hill Country', 'Rolling tea gardens layered across cool misty hills.', 'assets/images/gallery/gal-tea.webp', 1.18, 7],
            ['adventure', 'Kitulgala Rafting', 'Adventure', 'Kitulgala', 'White-water rafting through lush jungle river scenery.', 'assets/images/gallery/gal-rafting.webp', 1.05, 8],
            ['landscapes', 'Ella Train Journey', 'Tea Country', 'Ella', 'A blue train winding through emerald tea fields and mountain valleys.', 'assets/images/gallery/gal-train.webp', 1.65, 9],
            ['wild-sri-lanka', 'Elephant Gathering', 'Wildlife', 'Minneriya', 'Elephants crossing shallow water under warm evening skies.', 'assets/images/gallery/gal-elephants.webp', 1.18, 10],
            ['cultural-wonders', 'Temple at Sunset', 'Culture', 'Anuradhapura', 'A white stupa glowing softly as the day fades.', 'assets/images/gallery/gal-stupa.webp', 1.00, 11],
            ['landscapes', 'Southern Coastal Road', 'Landscapes', 'Weligama', 'A scenic road tracing the edge of a blue ocean coastline.', 'assets/images/gallery/gal-coast-road.webp', 0.62, 12],
            ['landscapes', 'Mountain Viewpoint', 'Landscapes', 'Haputale', 'Highland ridges, clouds, and distant blue valleys.', 'assets/images/gallery/gal-viewpoint.webp', 0.78, 13],
            ['cultural-wonders', 'Ancient Cave Art', 'Culture', 'Dambulla', 'Stone-carved history and quiet cave temple details.', 'assets/images/gallery/gal-cave.webp', 1.34, 14],
            ['coastal-escapes', 'Sunset Stilt Fishermen', 'Sunsets', 'Koggala', 'Silhouetted fishermen balancing above the sea at sunset.', 'assets/images/gallery/gal-sunset.webp', 0.80, 15],
            ['adventure', 'River Adventure', 'Adventure', 'Kitulgala', 'Friends paddling through rapids surrounded by rainforest.', 'assets/images/gallery/gal-river.webp', 1.00, 16],
        ];

        $imgStmt = $this->pdo->prepare("
            INSERT INTO gallery_images
            (story_id, name, category, location, description, image_path, aspect_ratio, sort_order)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        foreach ($images as $image) {
            [$storySlug, $name, $category, $location, $description, $path, $ratio, $sort] = $image;
            $imgStmt->execute([$storyIds[$storySlug] ?? null, $name, $category, $location, $description, $path, $ratio, $sort]);
        }

        $this->seedTours($storyIds);
        $this->seedSupplementalStoryImages($storyIds);
        
        $this->pdo->exec("INSERT IGNORE INTO app_seed_status (seed_name) VALUES ('gallery')");
    }

    private function getStoryIds(): array {
        $storyIds = [];
        $stmt = $this->pdo->query("SELECT id, slug FROM gallery_stories");
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $storyIds[$row['slug']] = (int)$row['id'];
        }
        return $storyIds;
    }

    private function defaultStories(): array {
        return [
            [
                'coastal-escapes',
                'Coastal Escapes',
                'Sun, sea & serenity',
                'A collection of Sri Lanka beach moments, turquoise bays, palm-lined shores, lighthouse views, and slow coastal journeys.',
                'Beach lovers, honeymoon travelers, photographers',
                'assets/images/contact-lighthouse-hero.webp',
                'assets/images/contact-lighthouse-hero.webp',
                'Beaches',
                'A Journey Along Sri Lanka’s Golden Coast',
                "The southern coast is a living postcard of palms, turquoise water, fishing villages, and old-world fort walls.\n\nFrom quiet sunrise beaches to lighthouse walks and seafood evenings, every coastal frame carries the ease of island life.\n\nLet Vandila Tours take you beyond the beach and into the rhythm of Sri Lanka’s shoreline.",
                'The coast is more than a view - it is salt air, slow mornings, and memories carried home with sand between your toes.',
                'assets/images/contact-lighthouse-hero.webp',
                'Plan Your Coastal Trip',
                'assets/images/contact-lighthouse-hero.webp',
                48,
                1
            ],
            [
                'wild-sri-lanka',
                'Wild Sri Lanka',
                'Untamed & unforgettable',
                'Elephants, leopards, rainforest tracks, safari roads, and quiet wild encounters across the island.',
                'Wildlife lovers, families, nature photographers',
                'assets/images/tours/srilanka.webp',
                'assets/images/dashboard-hero-new.webp',
                'Wildlife',
                'Into the Wild Heart of Sri Lanka',
                "Sri Lanka’s wilderness is intimate, dramatic, and full of surprise. Elephants gather by ancient reservoirs, leopards move quietly through scrub jungle, and birds color the forest canopy.\n\nThese journeys are about patience, respect, and the thrill of seeing nature on its own terms.\n\nLet Vandila Tours guide you through the island’s most memorable wild places with care and local expertise.",
                'In the wild, every quiet moment has a heartbeat - a rustle, a call, a memory waiting to happen.',
                'assets/images/tours/srilanka.webp',
                'Plan Your Wildlife Trip',
                'assets/images/dashboard-hero-new.webp',
                52,
                2
            ],
            [
                'cultural-wonders',
                'Cultural Wonders',
                'Traditions that inspire',
                'Discover Sri Lanka’s timeless traditions, sacred spaces, vibrant festivals, and the living heritage that connects generations.',
                'Heritage Lovers',
                'assets/images/cricket.webp',
                'assets/images/cricket.webp',
                'Culture',
                'A Journey Through Sri Lanka’s Living Heritage',
                "Culture in Sri Lanka is a living, breathing rhythm - passed down through generations with pride and devotion. From ancient temples carved in stone to Kandyan traditions that still echo through the hills, every moment reveals a deep connection to spirituality, art, and community.\n\nWitness sacred ceremonies, vibrant festivals, traditional dances, and the intricate craftsmanship of local artisans. These are not just sights to see, but stories to feel - shared with warmth and meaning by the people who call this island home.\n\nLet Cultural Wonders take you beyond monuments and into the soul of Sri Lanka’s living heritage.",
                'Culture is more than monuments - it is music, devotion, movement, and memory. In Sri Lanka, heritage lives in the hearts of its people.',
                'assets/images/cricket.webp',
                'Plan Your Cultural Trip',
                'assets/images/cricket.webp',
                40,
                3
            ],
        ];
    }

    private function seedTours(array $storyIds): void {
        $tourCount = (int)$this->pdo->query("SELECT COUNT(*) FROM gallery_story_tours")->fetchColumn();
        if ($tourCount > 0) {
            $this->normalizeTourPricesToLkr();
            return;
        }

        $tours = [
            ['cultural-wonders', 'Kandy Cultural Trail', 'Culture', '1 Day', 'Kandy', 'Explore the city of kings, sacred temples, local artisans, and a rich blend of traditions.', 'Temple of the Tooth, Royal Botanical Gardens, Cultural Dance Show', 28500, 'assets/images/srilanka.webp', 1],
            ['cultural-wonders', 'Ancient Kingdoms Heritage Tour', 'Heritage', '3 Days', 'Anuradhapura - Polonnaruwa - Dambulla', 'Walk through the legacy of ancient kingdoms, sacred sites, and timeless architecture.', 'Anuradhapura, Polonnaruwa, Dambulla Cave Temple, Mihintale', 82500, 'assets/images/india.webp', 2],
            ['cultural-wonders', 'Sacred Temples & Traditions', 'Culture', '2 Days', 'Kandy - Dambulla', 'A spiritual journey through temples, rituals, and cultural experiences.', 'Dambulla Cave Temple, Temple of the Tooth, Kandy Viewpoint', 54000, 'assets/images/srilanka.webp', 3],
            ['wild-sri-lanka', 'Yala Leopard Safari', 'Wildlife', '2 Days', 'Yala', 'Search for leopards, elephants, and birds with expert naturalist guides.', 'Yala National Park, Sithulpawwa, Southern Coast', 63500, 'assets/images/tours/srilanka.webp', 1],
            ['wild-sri-lanka', 'Elephant Gathering Trail', 'Wildlife', '1 Day', 'Minneriya', 'Spend a day around reservoir landscapes and elephant habitats.', 'Minneriya National Park, Habarana, Village Lunch', 38000, 'assets/images/dashboard-hero-new.webp', 2],
            ['coastal-escapes', 'Southern Coast Escape', 'Beaches', '3 Days', 'Galle - Mirissa', 'Enjoy golden beaches, lighthouse walks, seafood, and slow coastal towns.', 'Galle Fort, Mirissa, Weligama, Coconut Tree Hill', 73000, 'assets/images/contact-lighthouse-hero.webp', 1],
            ['coastal-escapes', 'Beach Relaxation Journey', 'Beaches', '2 Days', 'Tangalle', 'A gentle beach break with palms, warm water, and local coastal flavor.', 'Tangalle Beach, Mulkirigala, Lagoon Views', 47500, 'assets/images/home-vertical.webp', 2],
        ];

        $stmt = $this->pdo->prepare("
            INSERT INTO gallery_story_tours
            (story_id, title, category, duration, route, description, visits, price, cover_image, sort_order)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        foreach ($tours as $tour) {
            [$slug, $title, $category, $duration, $route, $description, $visits, $price, $cover, $sort] = $tour;
            if (!empty($storyIds[$slug])) {
                $stmt->execute([$storyIds[$slug], $title, $category, $duration, $route, $description, $visits, $price, $cover, $sort]);
            }
        }
    }

    private function normalizeTourPricesToLkr(): void {
        $prices = [
            'Kandy Cultural Trail' => 28500,
            'Ancient Kingdoms Heritage Tour' => 82500,
            'Sacred Temples & Traditions' => 54000,
            'Yala Leopard Safari' => 63500,
            'Elephant Gathering Trail' => 38000,
            'Southern Coast Escape' => 73000,
            'Beach Relaxation Journey' => 47500,
        ];
        $stmt = $this->pdo->prepare("UPDATE gallery_story_tours SET price = ? WHERE title = ? AND price < 1000");
        foreach ($prices as $title => $price) {
            $stmt->execute([$price, $title]);
        }
    }

    private function seedSupplementalStoryImages(array $storyIds): void {
        $extras = [
            ['cultural-wonders', 'Temple of the Tooth', 'Culture', 'Kandy', 'A sacred evening view of Sri Lanka’s most revered temple.', 'assets/images/srilanka.webp', 1.20, 101],
            ['cultural-wonders', 'Dambulla Cave Temple', 'Culture', 'Dambulla', 'Golden statues and painted ceilings inside ancient cave chambers.', 'assets/images/india.webp', 0.78, 102],
            ['cultural-wonders', 'Kandy Esala Spirit', 'Culture', 'Kandy', 'Festival lights, drums, dancers, and living devotion.', 'assets/images/cricket.webp', 1.00, 103],
            ['cultural-wonders', 'Ruwanwelisaya Stupa', 'Culture', 'Anuradhapura', 'A white sacred stupa under dramatic skies.', 'assets/images/srilanka.webp', 0.72, 104],
            ['cultural-wonders', 'Temple Craftsmanship', 'Culture', 'Kandy', 'A local artisan preserving delicate heritage details.', 'assets/images/1about.webp', 1.18, 105],
            ['wild-sri-lanka', 'Safari Road Encounter', 'Wildlife', 'Yala', 'A quiet jeep trail through wild forest habitat.', 'assets/images/dashboard-hero.webp', 1.28, 101],
            ['wild-sri-lanka', 'Forest Giant', 'Wildlife', 'Udawalawe', 'An elephant moving through green forest shade.', 'assets/images/dashboard-hero-new.webp', 0.82, 102],
            ['wild-sri-lanka', 'Highland Nature Trail', 'Wildlife', 'Knuckles', 'Mist and green ridges on a nature trail.', 'assets/images/about.webp', 1.25, 103],
            ['coastal-escapes', 'Coastal Sunset', 'Sunsets', 'Koggala', 'Warm sunset silhouettes along the southern sea.', 'assets/images/malaysia.webp', 0.84, 101],
            ['coastal-escapes', 'Blue Bay Escape', 'Beaches', 'Mirissa', 'Soft sand, palms, and bright island water.', 'assets/images/home-vertical.webp', 0.74, 102],
            ['coastal-escapes', 'Lighthouse Headland', 'Landscapes', 'Galle', 'A lighthouse watching over a rugged blue coastline.', 'assets/images/contact-lighthouse-hero.webp', 1.55, 103],
        ];

        $exists = $this->pdo->prepare("SELECT COUNT(*) FROM gallery_images WHERE story_id = ? AND name = ?");
        $insert = $this->pdo->prepare("
            INSERT INTO gallery_images
            (story_id, name, category, location, description, image_path, aspect_ratio, sort_order)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        foreach ($extras as $image) {
            [$slug, $name, $category, $location, $description, $path, $ratio, $sort] = $image;
            $storyId = $storyIds[$slug] ?? null;
            if (!$storyId) {
                continue;
            }
            $exists->execute([$storyId, $name]);
            if ((int)$exists->fetchColumn() === 0) {
                $insert->execute([$storyId, $name, $category, $location, $description, $path, $ratio, $sort]);
            }
        }
    }

    private function seedMissingDefaultStories(): void {
        $exists = $this->pdo->prepare("SELECT COUNT(*) FROM gallery_stories WHERE slug = ?");
        $insert = $this->pdo->prepare("
            INSERT INTO gallery_stories
            (slug, topic, subtitle, description, best_for, cover_image, banner_image, category, intro_title, intro_body, quote_text, quote_image, cta_label, cta_image, photo_count, sort_order)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        foreach ($this->defaultStories() as $story) {
            $exists->execute([$story[0]]);
            if ((int)$exists->fetchColumn() === 0) {
                $insert->execute($story);
            }
        }
    }

    public function getImages(?string $category = null): array {
        if ($category && strtolower($category) !== 'all') {
            $stmt = $this->pdo->prepare("
                SELECT gi.*, gs.slug AS story_slug, gs.topic AS story_topic
                FROM gallery_images gi
                LEFT JOIN gallery_stories gs ON gs.id = gi.story_id
                WHERE gi.category = ?
                ORDER BY gi.sort_order ASC, gi.id ASC
            ");
            $stmt->execute([$category]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        $stmt = $this->pdo->query("
            SELECT gi.*, gs.slug AS story_slug, gs.topic AS story_topic
            FROM gallery_images gi
            LEFT JOIN gallery_stories gs ON gs.id = gi.story_id
            ORDER BY gi.sort_order ASC, gi.id ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllImagesForAdmin(): array {
        $stmt = $this->pdo->query("
            SELECT gi.*, gs.topic AS story_topic, gs.slug AS story_slug
            FROM gallery_images gi
            LEFT JOIN gallery_stories gs ON gs.id = gi.story_id
            ORDER BY gi.sort_order ASC, gi.id DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getImageById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM gallery_images WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $image = $stmt->fetch(PDO::FETCH_ASSOC);
        return $image ?: null;
    }

    public function createImage(array $data): int {
        $stmt = $this->pdo->prepare("
            INSERT INTO gallery_images
            (story_id, name, category, location, description, image_path, aspect_ratio, sort_order)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['story_id'],
            $data['name'],
            $data['category'],
            $data['location'],
            $data['description'],
            $data['image_path'],
            $data['aspect_ratio'],
            $data['sort_order'],
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function updateImage(int $id, array $data): bool {
        $stmt = $this->pdo->prepare("
            UPDATE gallery_images
            SET story_id = ?, name = ?, category = ?, location = ?, description = ?, image_path = ?,
                aspect_ratio = ?, sort_order = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['story_id'],
            $data['name'],
            $data['category'],
            $data['location'],
            $data['description'],
            $data['image_path'],
            $data['aspect_ratio'],
            $data['sort_order'],
            $id,
        ]);
    }

    public function deleteImage(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM gallery_images WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getCategories(): array {
        $rows = $this->pdo->query("SELECT DISTINCT category FROM gallery_images ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
        return array_values(array_filter($rows));
    }

    public function getStories(): array {
        $stmt = $this->pdo->query("SELECT * FROM gallery_stories ORDER BY sort_order ASC, id ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStoryById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM gallery_stories WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $story = $stmt->fetch(PDO::FETCH_ASSOC);
        return $story ?: null;
    }

    public function getStoryBySlug(string $slug): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM gallery_stories WHERE slug = ? LIMIT 1");
        $stmt->execute([$slug]);
        $story = $stmt->fetch(PDO::FETCH_ASSOC);
        return $story ?: null;
    }

    public function storySlugExists(string $slug, ?int $ignoreId = null): bool {
        if ($ignoreId) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM gallery_stories WHERE slug = ? AND id <> ?");
            $stmt->execute([$slug, $ignoreId]);
        } else {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM gallery_stories WHERE slug = ?");
            $stmt->execute([$slug]);
        }
        return (int)$stmt->fetchColumn() > 0;
    }

    public function createStory(array $data): int {
        $stmt = $this->pdo->prepare("
            INSERT INTO gallery_stories
            (slug, topic, subtitle, description, best_for, cover_image, banner_image, category, intro_title, intro_body, quote_text, quote_image, cta_label, cta_image, photo_count, sort_order)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['slug'],
            $data['topic'],
            $data['subtitle'],
            $data['description'],
            $data['best_for'],
            $data['cover_image'],
            $data['banner_image'],
            $data['category'],
            $data['intro_title'],
            $data['intro_body'],
            $data['quote_text'],
            $data['quote_image'],
            $data['cta_label'],
            $data['cta_image'],
            $data['photo_count'],
            $data['sort_order'],
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function updateStory(int $id, array $data): bool {
        $stmt = $this->pdo->prepare("
            UPDATE gallery_stories
            SET slug = ?, topic = ?, subtitle = ?, description = ?, best_for = ?, cover_image = ?, banner_image = ?,
                category = ?, intro_title = ?, intro_body = ?, quote_text = ?, quote_image = ?, cta_label = ?,
                cta_image = ?, photo_count = ?, sort_order = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['slug'],
            $data['topic'],
            $data['subtitle'],
            $data['description'],
            $data['best_for'],
            $data['cover_image'],
            $data['banner_image'],
            $data['category'],
            $data['intro_title'],
            $data['intro_body'],
            $data['quote_text'],
            $data['quote_image'],
            $data['cta_label'],
            $data['cta_image'],
            $data['photo_count'],
            $data['sort_order'],
            $id,
        ]);
    }

    public function getSelectableTours(): array {
        $stmt = $this->pdo->query("
            SELECT id, title, category, duration, location, price, cover_image
            FROM tours
            ORDER BY title ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSelectedTourIdsForStory(int $storyId): array {
        $stmt = $this->pdo->prepare("
            SELECT t.id
            FROM gallery_story_tours gst
            INNER JOIN tours t ON t.title COLLATE utf8mb4_unicode_ci = gst.title COLLATE utf8mb4_unicode_ci
            WHERE gst.story_id = ?
            ORDER BY gst.sort_order ASC, gst.id ASC
        ");
        $stmt->execute([$storyId]);
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    public function replaceStoryToursFromTourIds(int $storyId, array $tourIds): bool {
        $tourIds = array_values(array_unique(array_filter(array_map('intval', $tourIds))));

        $this->pdo->beginTransaction();
        try {
            $delete = $this->pdo->prepare("DELETE FROM gallery_story_tours WHERE story_id = ?");
            $delete->execute([$storyId]);

            if ($tourIds) {
                $placeholders = implode(',', array_fill(0, count($tourIds), '?'));
                $tourStmt = $this->pdo->prepare("
                    SELECT id, title, category, duration, location, subtitle, overview, price, cover_image
                    FROM tours
                    WHERE id IN ($placeholders)
                ");
                $tourStmt->execute($tourIds);

                $toursById = [];
                foreach ($tourStmt->fetchAll(PDO::FETCH_ASSOC) as $tour) {
                    $toursById[(int)$tour['id']] = $tour;
                }

                $insert = $this->pdo->prepare("
                    INSERT INTO gallery_story_tours
                    (story_id, title, category, duration, route, description, visits, price, cover_image, sort_order)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");

                foreach ($tourIds as $index => $tourId) {
                    if (empty($toursById[$tourId])) {
                        continue;
                    }

                    $tour = $toursById[$tourId];
                    $description = trim((string)($tour['subtitle'] ?: $tour['overview']));
                    if ($description === '') {
                        $description = 'Explore this curated Vandila Tours experience.';
                    }

                    $insert->execute([
                        $storyId,
                        $tour['title'],
                        $tour['category'] ?: 'Featured',
                        $tour['duration'] ?: 'Flexible',
                        $tour['location'] ?: 'Sri Lanka',
                        substr($description, 0, 220),
                        $tour['location'] ?: 'Sri Lanka',
                        (float)$tour['price'],
                        $tour['cover_image'] ?: 'assets/images/home.webp',
                        $index + 1,
                    ]);
                }
            }

            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function deleteStory(int $id): bool {
        $this->pdo->beginTransaction();
        try {
            // Detach images
            $stmt1 = $this->pdo->prepare("UPDATE gallery_images SET story_id = NULL WHERE story_id = ?");
            $stmt1->execute([$id]);

            // Remove connected tours
            $stmt2 = $this->pdo->prepare("DELETE FROM gallery_story_tours WHERE story_id = ?");
            $stmt2->execute([$id]);

            // Delete the story itself
            $stmt3 = $this->pdo->prepare("DELETE FROM gallery_stories WHERE id = ?");
            $stmt3->execute([$id]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Error deleting story: " . $e->getMessage());
            return false;
        }
    }

    public function getImagesByStoryId(int $storyId): array {
        $stmt = $this->pdo->prepare("SELECT * FROM gallery_images WHERE story_id = ? ORDER BY sort_order ASC, id ASC");
        $stmt->execute([$storyId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getToursByStoryId(int $storyId): array {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM gallery_story_tours
            WHERE story_id = ?
            ORDER BY sort_order ASC, id ASC
        ");
        $stmt->execute([$storyId]);
        $storyTours = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$storyTours) {
            return [];
        }

        $titles = array_values(array_unique(array_filter(array_column($storyTours, 'title'))));
        $tourIdsByTitle = [];

        if ($titles) {
            $placeholders = implode(',', array_fill(0, count($titles), '?'));
            $tourStmt = $this->pdo->prepare("SELECT id, title FROM tours WHERE title IN ($placeholders)");
            $tourStmt->execute($titles);

            foreach ($tourStmt->fetchAll(PDO::FETCH_ASSOC) as $tour) {
                $tourIdsByTitle[$tour['title']] = $tour['id'];
            }
        }

        foreach ($storyTours as &$storyTour) {
            $storyTour['real_tour_id'] = $tourIdsByTitle[$storyTour['title']] ?? null;
        }

        return $storyTours;
    }
}
