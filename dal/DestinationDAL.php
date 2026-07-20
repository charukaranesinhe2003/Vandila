<?php

class DestinationDAL {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->ensureTables();
        $this->seedDefaults();
    }

    private function ensureTables(): void {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS destinations (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                header_text VARCHAR(255),
                description TEXT,
                image_url VARCHAR(255),
                booking_count INT DEFAULT 0,
                selected_tours JSON,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $columns = [
            "ADD COLUMN slug VARCHAR(180) DEFAULT NULL AFTER id",
            "ADD COLUMN region VARCHAR(160) DEFAULT NULL AFTER description",
            "ADD COLUMN category VARCHAR(120) DEFAULT NULL AFTER region",
            "ADD COLUMN best_for VARCHAR(255) DEFAULT NULL AFTER category",
            "ADD COLUMN hero_image VARCHAR(255) DEFAULT NULL AFTER image_url",
            "ADD COLUMN banner_image VARCHAR(255) DEFAULT NULL AFTER hero_image",
            "ADD COLUMN quote_text TEXT DEFAULT NULL AFTER banner_image",
            "ADD COLUMN quote_credit VARCHAR(255) DEFAULT NULL AFTER quote_text",
            "ADD COLUMN quote_image VARCHAR(255) DEFAULT NULL AFTER quote_credit",
            "ADD COLUMN spotlight_title VARCHAR(255) DEFAULT NULL AFTER quote_image",
            "ADD COLUMN spotlight_description TEXT DEFAULT NULL AFTER spotlight_title",
            "ADD COLUMN stat_one_value VARCHAR(80) DEFAULT NULL AFTER spotlight_description",
            "ADD COLUMN stat_one_label VARCHAR(120) DEFAULT NULL AFTER stat_one_value",
            "ADD COLUMN stat_two_value VARCHAR(80) DEFAULT NULL AFTER stat_one_label",
            "ADD COLUMN stat_two_label VARCHAR(120) DEFAULT NULL AFTER stat_two_value",
            "ADD COLUMN stat_three_value VARCHAR(80) DEFAULT NULL AFTER stat_two_label",
            "ADD COLUMN stat_three_label VARCHAR(120) DEFAULT NULL AFTER stat_three_value",
            "ADD COLUMN sort_order INT NOT NULL DEFAULT 0 AFTER stat_three_label",
            "ADD COLUMN is_featured TINYINT(1) NOT NULL DEFAULT 0 AFTER sort_order"
        ];
        foreach ($columns as $column) {
            try { $this->pdo->exec("ALTER TABLE destinations " . $column); } catch (PDOException $e) { }
        }
        try { $this->pdo->exec("CREATE UNIQUE INDEX idx_destinations_slug ON destinations (slug)"); } catch (PDOException $e) { }

        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS destination_photos (
                id INT AUTO_INCREMENT PRIMARY KEY,
                destination_id INT NOT NULL,
                name VARCHAR(255) NOT NULL,
                location VARCHAR(255) NOT NULL,
                description TEXT,
                image_path VARCHAR(255) NOT NULL,
                aspect_ratio DECIMAL(5,2) NOT NULL DEFAULT 1.00,
                sort_order INT NOT NULL DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_destination_photos_destination (destination_id),
                CONSTRAINT fk_destination_photos_destination FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS destination_tours (
                id INT AUTO_INCREMENT PRIMARY KEY,
                destination_id INT NOT NULL,
                title VARCHAR(255) NOT NULL,
                category VARCHAR(120) NOT NULL,
                duration VARCHAR(80) NOT NULL,
                route VARCHAR(255) NOT NULL,
                description TEXT NOT NULL,
                price_label VARCHAR(120) NOT NULL,
                cover_image VARCHAR(255) NOT NULL,
                sort_order INT NOT NULL DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_destination_tours_destination (destination_id),
                CONSTRAINT fk_destination_tours_destination FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }

    private function seedDefaults(): void {
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS app_seed_status (seed_name VARCHAR(100) PRIMARY KEY, seeded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM app_seed_status WHERE seed_name = 'destinations'");
        $stmt->execute();
        if ((int)$stmt->fetchColumn() > 0) {
            return;
        }

        $count = (int)$this->pdo->query("SELECT COUNT(*) FROM destinations")->fetchColumn();
        if ($count > 0) {
            $this->pdo->exec("INSERT IGNORE INTO app_seed_status (seed_name) VALUES ('destinations')");
            return;
        }

        foreach ($this->defaultDestinations() as $destination) {
            $id = $this->upsertDestination($destination);
            $this->seedChildRows($id, $destination['photos'], 'destination_photos', [
                'name', 'location', 'description', 'image_path', 'aspect_ratio', 'sort_order'
            ]);
            $this->seedChildRows($id, $destination['tours'], 'destination_tours', [
                'title', 'category', 'duration', 'route', 'description', 'price_label', 'cover_image', 'sort_order'
            ]);
        }
        
        $this->pdo->exec("INSERT IGNORE INTO app_seed_status (seed_name) VALUES ('destinations')");
    }

    private function upsertDestination(array $destination): int {
        $stmt = $this->pdo->prepare("SELECT id FROM destinations WHERE slug = ? OR name = ? LIMIT 1");
        $stmt->execute([$destination['slug'], $destination['name']]);
        $id = $stmt->fetchColumn();

        $params = [
            ':slug' => $destination['slug'],
            ':name' => $destination['name'],
            ':header_text' => $destination['header_text'],
            ':description' => $destination['description'],
            ':region' => $destination['region'],
            ':category' => $destination['category'],
            ':best_for' => $destination['best_for'],
            ':image_url' => $destination['image_url'],
            ':hero_image' => $destination['hero_image'],
            ':banner_image' => $destination['banner_image'],
            ':quote_text' => $destination['quote_text'],
            ':quote_credit' => $destination['quote_credit'],
            ':quote_image' => $destination['quote_image'],
            ':spotlight_title' => $destination['spotlight_title'],
            ':spotlight_description' => $destination['spotlight_description'],
            ':stat_one_value' => $destination['stat_one_value'],
            ':stat_one_label' => $destination['stat_one_label'],
            ':stat_two_value' => $destination['stat_two_value'],
            ':stat_two_label' => $destination['stat_two_label'],
            ':stat_three_value' => $destination['stat_three_value'],
            ':stat_three_label' => $destination['stat_three_label'],
            ':sort_order' => $destination['sort_order'],
            ':is_featured' => $destination['is_featured'],
        ];

        if ($id) {
            $params[':id'] = $id;
            $sql = "UPDATE destinations SET
                slug = :slug, name = :name, header_text = :header_text, description = :description,
                region = :region, category = :category, best_for = :best_for, image_url = :image_url,
                hero_image = :hero_image, banner_image = :banner_image, quote_text = :quote_text,
                quote_credit = :quote_credit, quote_image = :quote_image, spotlight_title = :spotlight_title,
                spotlight_description = :spotlight_description, stat_one_value = :stat_one_value,
                stat_one_label = :stat_one_label, stat_two_value = :stat_two_value, stat_two_label = :stat_two_label,
                stat_three_value = :stat_three_value, stat_three_label = :stat_three_label,
                sort_order = :sort_order, is_featured = :is_featured
                WHERE id = :id";
            $this->pdo->prepare($sql)->execute($params);
            return (int)$id;
        }

        $sql = "INSERT INTO destinations
            (slug, name, header_text, description, region, category, best_for, image_url, hero_image, banner_image,
             quote_text, quote_credit, quote_image, spotlight_title, spotlight_description,
             stat_one_value, stat_one_label, stat_two_value, stat_two_label, stat_three_value, stat_three_label,
             sort_order, is_featured)
            VALUES
            (:slug, :name, :header_text, :description, :region, :category, :best_for, :image_url, :hero_image, :banner_image,
             :quote_text, :quote_credit, :quote_image, :spotlight_title, :spotlight_description,
             :stat_one_value, :stat_one_label, :stat_two_value, :stat_two_label, :stat_three_value, :stat_three_label,
             :sort_order, :is_featured)";
        $this->pdo->prepare($sql)->execute($params);
        return (int)$this->pdo->lastInsertId();
    }

    private function seedChildRows(int $destinationId, array $rows, string $table, array $columns): void {
        $countStmt = $this->pdo->prepare("SELECT COUNT(*) FROM {$table} WHERE destination_id = ?");
        $countStmt->execute([$destinationId]);
        if ((int)$countStmt->fetchColumn() > 0) {
            return;
        }

        $columnSql = implode(', ', array_merge(['destination_id'], $columns));
        $placeholders = implode(', ', array_fill(0, count($columns) + 1, '?'));
        $stmt = $this->pdo->prepare("INSERT INTO {$table} ({$columnSql}) VALUES ({$placeholders})");
        foreach ($rows as $row) {
            $values = [$destinationId];
            foreach ($columns as $column) {
                $values[] = $row[$column] ?? null;
            }
            $stmt->execute($values);
        }
    }

    private function defaultDestinations(): array {
        $home = 'assets/images/home.webp';
        $vertical = 'assets/images/home-vertical.webp';
        $train = 'assets/images/summary-train.webp';
        $teaTrain = 'assets/images/train-photo.webp';
        $temple = 'assets/images/srilanka.webp';
        $lighthouse = 'assets/images/contact-lighthouse-hero.webp';
        $wild = 'assets/images/dashboard-hero-new.webp';
        $leopard = 'assets/images/tours/srilanka.webp';

        return [
            [
                'slug' => 'sigiriya',
                'name' => 'Sigiriya',
                'header_text' => 'Ancient rock fortress and UNESCO wonder.',
                'description' => 'Rising 200 meters above the plains, Sigiriya blends royal ruins, frescoes, gardens, and sweeping jungle views.',
                'region' => 'Central Province',
                'category' => 'Culture',
                'best_for' => 'History, Hiking',
                'image_url' => $home,
                'hero_image' => $home,
                'banner_image' => $home,
                'quote_text' => 'In Sigiriya, stone steps become a story of kings, clouds, and timeless Sri Lankan craft.',
                'quote_credit' => 'Climb with wonder.',
                'quote_image' => $home,
                'spotlight_title' => 'Sigiriya - The Lion Rock',
                'spotlight_description' => 'Explore one of the world\'s most iconic ancient sites, from royal palace ruins to breathtaking summit views.',
                'stat_one_value' => '200m',
                'stat_one_label' => 'Height',
                'stat_two_value' => '5th Century',
                'stat_two_label' => 'Built',
                'stat_three_value' => 'UNESCO',
                'stat_three_label' => 'World Heritage',
                'sort_order' => 1,
                'is_featured' => 1,
                'photos' => $this->photoSet($home, $vertical, $temple, $train, 'Sigiriya Rock Fortress', 'Central Province'),
                'tours' => $this->tourSet('Sigiriya', $home, $temple, $train, 'LKR 24,500')
            ],
            [
                'slug' => 'ella',
                'name' => 'Ella',
                'header_text' => 'Scenic highlands, waterfalls and tea country.',
                'description' => 'A misty hill-country escape where rail bridges, tea estates, hikes, and waterfalls unfold at a gentle pace.',
                'region' => 'Uva Province',
                'category' => 'Tea Country',
                'best_for' => 'Nature, Adventure',
                'image_url' => $train,
                'hero_image' => $train,
                'banner_image' => $teaTrain,
                'quote_text' => 'In Ella, every bend in the railway opens into green valleys and slow mountain light.',
                'quote_credit' => 'Breathe the hills.',
                'quote_image' => $teaTrain,
                'spotlight_title' => 'Ella - The Hill Country Escape',
                'spotlight_description' => 'Follow scenic trails, waterfalls, and tea country viewpoints with Vandila local guides.',
                'stat_one_value' => '1,041m',
                'stat_one_label' => 'Elevation',
                'stat_two_value' => '9 Arch',
                'stat_two_label' => 'Bridge',
                'stat_three_value' => 'Tea',
                'stat_three_label' => 'Country',
                'sort_order' => 2,
                'is_featured' => 0,
                'photos' => $this->photoSet($train, $teaTrain, $home, $vertical, 'Nine Arch Bridge', 'Ella'),
                'tours' => $this->tourSet('Ella', $train, $teaTrain, $home, 'LKR 31,500')
            ],
            [
                'slug' => 'kandy',
                'name' => 'Kandy',
                'header_text' => 'Sacred city of culture and traditions.',
                'description' => 'Kandy carries Sri Lankaâ€™s royal heritage through lake views, temple rituals, craft, music, and warm hill-country hospitality.',
                'region' => 'Central Province',
                'category' => 'Culture',
                'best_for' => 'Culture, Spiritual',
                'image_url' => $temple,
                'hero_image' => $temple,
                'banner_image' => $temple,
                'quote_text' => 'Kandy keeps Sri Lankaâ€™s living heritage close, in drums, lamps, flowers, and devotion.',
                'quote_credit' => 'Feel the ritual.',
                'quote_image' => $temple,
                'spotlight_title' => 'Kandy - Sacred City',
                'spotlight_description' => 'Visit the Temple of the Tooth, royal gardens, craft villages, and cultural performances.',
                'stat_one_value' => 'UNESCO',
                'stat_one_label' => 'Heritage',
                'stat_two_value' => 'Temple',
                'stat_two_label' => 'Sacred Relic',
                'stat_three_value' => 'Culture',
                'stat_three_label' => 'Capital',
                'sort_order' => 3,
                'is_featured' => 0,
                'photos' => $this->photoSet($temple, $home, $vertical, $train, 'Temple of the Tooth', 'Kandy'),
                'tours' => $this->tourSet('Kandy', $temple, $home, $train, 'LKR 28,000')
            ],
            [
                'slug' => 'galle',
                'name' => 'Galle',
                'header_text' => 'Historic fort, charming streets and ocean views.',
                'description' => 'A coastal heritage city of lighthouse views, boutique lanes, old ramparts, cinnamon air, and sunset walks.',
                'region' => 'Southern Province',
                'category' => 'Beaches',
                'best_for' => 'Heritage, Beaches',
                'image_url' => $lighthouse,
                'hero_image' => $lighthouse,
                'banner_image' => $lighthouse,
                'quote_text' => 'In Galle, sea wind moves through stone streets and every sunset feels handwritten.',
                'quote_credit' => 'Walk the fort.',
                'quote_image' => $lighthouse,
                'spotlight_title' => 'Galle - Coastal Heritage',
                'spotlight_description' => 'Explore the Dutch Fort, lighthouse, ocean roads, art cafes, and southern beach life.',
                'stat_one_value' => 'Fort',
                'stat_one_label' => 'Heritage',
                'stat_two_value' => '1663',
                'stat_two_label' => 'Dutch Era',
                'stat_three_value' => 'Ocean',
                'stat_three_label' => 'Views',
                'sort_order' => 4,
                'is_featured' => 0,
                'photos' => $this->photoSet($lighthouse, $temple, $vertical, $home, 'Galle Lighthouse', 'Galle Fort'),
                'tours' => $this->tourSet('Galle', $lighthouse, $temple, $vertical, 'LKR 29,500')
            ],
            [
                'slug' => 'mirissa',
                'name' => 'Mirissa',
                'header_text' => 'Tropical beaches and unforgettable whale watching.',
                'description' => 'A soft southern coast for turquoise mornings, palm beaches, whale watching, surf, and relaxed seafood evenings.',
                'region' => 'Southern Coast',
                'category' => 'Beaches',
                'best_for' => 'Beach, Marine Life',
                'image_url' => 'assets/images/destinations/maldives.webp',
                'hero_image' => 'assets/images/destinations/maldives.webp',
                'banner_image' => $lighthouse,
                'quote_text' => 'Mirissa is where blue water, golden evenings, and easy days meet.',
                'quote_credit' => 'Follow the coast.',
                'quote_image' => 'assets/images/destinations/maldives.webp',
                'spotlight_title' => 'Mirissa - Whale Coast',
                'spotlight_description' => 'Slow down with whale watching, beaches, surf, and coastal villages along the south.',
                'stat_one_value' => 'Whales',
                'stat_one_label' => 'Marine Life',
                'stat_two_value' => 'Surf',
                'stat_two_label' => 'Beach Days',
                'stat_three_value' => 'Sunset',
                'stat_three_label' => 'Views',
                'sort_order' => 5,
                'is_featured' => 0,
                'photos' => $this->photoSet('assets/images/destinations/maldives.webp', $lighthouse, $vertical, $home, 'Mirissa Beach', 'Southern Coast'),
                'tours' => $this->tourSet('Mirissa', 'assets/images/destinations/maldives.webp', $lighthouse, $vertical, 'LKR 33,500')
            ],
            [
                'slug' => 'yala-national-park',
                'name' => 'Yala National Park',
                'header_text' => 'Wildlife safaris and incredible biodiversity.',
                'description' => 'Sri Lankaâ€™s most famous wildlife destination, home to leopards, elephants and rich biodiversity set against wild coastlines.',
                'region' => 'Southern Province',
                'category' => 'Wildlife',
                'best_for' => 'Wildlife & Safari',
                'image_url' => $leopard,
                'hero_image' => $wild,
                'banner_image' => $wild,
                'quote_text' => 'In Yala, every sunrise tells a story and every moment connects us to natureâ€™s majesty.',
                'quote_credit' => 'Explore. Respect. Protect.',
                'quote_image' => $wild,
                'spotlight_title' => 'Yala - Wild Sri Lanka',
                'spotlight_description' => 'Track leopards, watch elephants, and discover lagoons, forests, and untamed southern coastlines.',
                'stat_one_value' => '215',
                'stat_one_label' => 'Bird Species',
                'stat_two_value' => '44',
                'stat_two_label' => 'Mammals',
                'stat_three_value' => 'Safari',
                'stat_three_label' => 'Wildlife',
                'sort_order' => 6,
                'is_featured' => 0,
                'photos' => $this->photoSet($leopard, $wild, $vertical, $lighthouse, 'Yala Wildlife Safari', 'Yala National Park'),
                'tours' => [
                    ['title' => 'Yala Safari Escape', 'category' => 'Wildlife', 'duration' => '1 Day', 'route' => 'Yala National Park', 'description' => 'A classic Yala safari experience to spot leopards, elephants and diverse wildlife.', 'price_label' => 'LKR 19,500', 'cover_image' => $wild, 'sort_order' => 1],
                    ['title' => 'Yala & South Coast Explorer', 'category' => 'Wildlife', 'duration' => '2 Days', 'route' => 'Yala - Galle - Mirissa', 'description' => 'Wildlife, beaches and local culture combined in this unforgettable 2-day journey.', 'price_label' => 'LKR 38,500', 'cover_image' => $vertical, 'sort_order' => 2],
                    ['title' => 'Wild Sri Lanka Adventure', 'category' => 'Safari', 'duration' => '3 Days', 'route' => 'Yala - Ella - Udawalawe', 'description' => 'Experience the best of southern Sri Lanka with safaris, scenery and heritage.', 'price_label' => 'LKR 62,500', 'cover_image' => $leopard, 'sort_order' => 3],
                ]
            ],
        ];
    }

    private function photoSet(string $one, string $two, string $three, string $four, string $name, string $location): array {
        return [
            ['name' => $name, 'location' => $location, 'description' => 'A signature Vandila moment from this destination.', 'image_path' => $one, 'aspect_ratio' => 0.72, 'sort_order' => 1],
            ['name' => 'Scenic Journey', 'location' => $location, 'description' => 'Landscapes and local life captured on the route.', 'image_path' => $two, 'aspect_ratio' => 1.48, 'sort_order' => 2],
            ['name' => 'Local Highlights', 'location' => $location, 'description' => 'Culture, nature and everyday beauty in one frame.', 'image_path' => $three, 'aspect_ratio' => 1.35, 'sort_order' => 3],
            ['name' => 'Golden Hour', 'location' => $location, 'description' => 'Soft evening light across a memorable Sri Lanka scene.', 'image_path' => $four, 'aspect_ratio' => 1.55, 'sort_order' => 4],
            ['name' => 'Hidden Viewpoint', 'location' => $location, 'description' => 'A quiet stop chosen by the Vandila local team.', 'image_path' => $one, 'aspect_ratio' => 1.15, 'sort_order' => 5],
        ];
    }

    private function tourSet(string $destination, string $one, string $two, string $three, string $price): array {
        return [
            ['title' => "{$destination} Signature Trail", 'category' => 'Culture', 'duration' => '1 Day', 'route' => $destination, 'description' => 'A carefully paced introduction with local stories, scenic stops and trusted Vandila support.', 'price_label' => $price, 'cover_image' => $one, 'sort_order' => 1],
            ['title' => "{$destination} Explorer", 'category' => 'Adventure', 'duration' => '2 Days', 'route' => "{$destination} - Local Villages", 'description' => 'Go deeper with handpicked highlights, relaxed timing and authentic local experiences.', 'price_label' => 'LKR 42,000', 'cover_image' => $two, 'sort_order' => 2],
            ['title' => "{$destination} Memory Escape", 'category' => 'Family', 'duration' => '3 Days', 'route' => "{$destination} - Scenic Route", 'description' => 'A comfortable private journey designed for families, couples and first-time visitors.', 'price_label' => 'LKR 58,000', 'cover_image' => $three, 'sort_order' => 3],
        ];
    }

    public function getAllDestinations() {
        $stmt = $this->pdo->query("SELECT * FROM destinations ORDER BY sort_order ASC, id ASC");
        $destinations = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Keep the destination admin form in sync with the relationship table
        // written by the tour admin form. The JSON column remains supported for
        // backwards compatibility, but the link table is the canonical source.
        $links = [];
        try {
            $linkRows = $this->pdo->query("SELECT destination_id, tour_id FROM tour_destinations_link ORDER BY destination_id, sort_order, id")
                ->fetchAll(PDO::FETCH_ASSOC);
            foreach ($linkRows as $link) {
                $links[(int)$link['destination_id']][] = (int)$link['tour_id'];
            }
        } catch (PDOException $e) {
            // Older installations may not have the link table yet.
        }

        foreach ($destinations as &$destination) {
            $id = (int)$destination['id'];
            if (isset($links[$id])) {
                $destination['selected_tours'] = json_encode(array_values(array_unique($links[$id])));
            }
        }
        unset($destination);

        return $destinations;
    }

    public function getDisplayDestinations(array $filters = []): array {
        $rows = array_values(array_filter($this->getAllDestinations(), function ($row) {
            return !empty($row['slug']) && !empty($row['category']) && !empty($row['hero_image']);
        }));
        $q = strtolower(trim((string)($filters['q'] ?? '')));
        $category = strtolower(trim((string)($filters['category'] ?? '')));
        $bestFor = strtolower(trim((string)($filters['best_for'] ?? '')));
        $region = strtolower(trim((string)($filters['region'] ?? '')));

        $rows = array_values(array_filter($rows, function ($row) use ($q, $category, $bestFor, $region) {
            $haystack = strtolower(implode(' ', [
                $row['name'] ?? '', $row['header_text'] ?? '', $row['description'] ?? '',
                $row['region'] ?? '', $row['category'] ?? '', $row['best_for'] ?? ''
            ]));
            if ($q !== '' && strpos($haystack, $q) === false) return false;
            if ($category !== '' && $category !== 'all' && strtolower((string)$row['category']) !== $category) return false;
            if ($region !== '' && $region !== 'all' && strtolower((string)$row['region']) !== $region) return false;
            if ($bestFor !== '' && $bestFor !== 'all' && strpos(strtolower((string)$row['best_for']), $bestFor) === false) return false;
            return true;
        }));

        if (($filters['sort'] ?? '') === 'name') {
            usort($rows, fn($a, $b) => strcmp($a['name'], $b['name']));
        }

        return $rows;
    }

    public function getDestinationBySlug(string $slug): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM destinations WHERE slug = ? LIMIT 1");
        $stmt->execute([$slug]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function getPhotosByDestinationId(int $destinationId): array {
        $stmt = $this->pdo->prepare("SELECT * FROM destination_photos WHERE destination_id = ? ORDER BY sort_order ASC, id ASC");
        $stmt->execute([$destinationId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Synchronize the admin form's ordered image-path list without replacing
     * metadata on rows that already exist. This keeps imported names, captions,
     * aspect ratios, and creation dates intact when an admin only reorders them.
     */
    public function syncPhotoPaths(int $destinationId, $paths, string $destinationName): void {
        if (!is_array($paths)) {
            throw new InvalidArgumentException('Destination photo paths must be an array.');
        }

        $normalized = [];
        foreach ($paths as $path) {
            $path = str_replace('\\', '/', trim((string)$path));
            if ($path === '') {
                continue;
            }
            if (strpos($path, '..') !== false || !preg_match('#^assets/[A-Za-z0-9._/ -]+$#', $path)) {
                throw new InvalidArgumentException('Invalid destination photo path: ' . $path);
            }
            $normalized[$path] = true;
        }
        $paths = array_keys($normalized);

        $existing = $this->getPhotosByDestinationId($destinationId);
        $existingByPath = [];
        foreach ($existing as $photo) {
            $existingByPath[$photo['image_path']] = $photo;
        }

        $startedTransaction = !$this->pdo->inTransaction();
        if ($startedTransaction) {
            $this->pdo->beginTransaction();
        }

        try {
            if ($paths) {
                $placeholders = implode(',', array_fill(0, count($paths), '?'));
                $delete = $this->pdo->prepare("DELETE FROM destination_photos WHERE destination_id = ? AND image_path NOT IN ({$placeholders})");
                $delete->execute(array_merge([$destinationId], $paths));
            } else {
                $delete = $this->pdo->prepare("DELETE FROM destination_photos WHERE destination_id = ?");
                $delete->execute([$destinationId]);
            }

            $update = $this->pdo->prepare("UPDATE destination_photos SET sort_order = ? WHERE id = ?");
            $insert = $this->pdo->prepare(
                "INSERT INTO destination_photos
                 (destination_id, name, location, description, image_path, aspect_ratio, sort_order)
                 VALUES (?, ?, ?, ?, ?, 1.00, ?)"
            );

            foreach ($paths as $index => $path) {
                $sortOrder = $index + 1;
                if (isset($existingByPath[$path])) {
                    $update->execute([$sortOrder, $existingByPath[$path]['id']]);
                    continue;
                }

                $label = pathinfo($path, PATHINFO_FILENAME);
                $label = trim(preg_replace('/[-_]+/', ' ', preg_replace('/-[a-f0-9]{12}$/i', '', $label)));
                $insert->execute([
                    $destinationId,
                    $label !== '' ? ucwords($label) : $destinationName,
                    $destinationName,
                    '',
                    $path,
                    $sortOrder,
                ]);
            }

            if ($startedTransaction) {
                $this->pdo->commit();
            }
        } catch (Throwable $e) {
            if ($startedTransaction && $this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function getToursByDestinationId(int $destinationId): array {
        try {
            $stmt = $this->pdo->prepare("
                SELECT t.id, t.title, COALESCE(NULLIF(t.category, ''), 'Featured') AS category,
                       COALESCE(NULLIF(t.duration, ''), 'Flexible') AS duration,
                       COALESCE(NULLIF(t.location, ''), 'Sri Lanka') AS route,
                       COALESCE(NULLIF(t.subtitle, ''), NULLIF(t.overview, ''), 'Explore this curated Vandila Tours experience.') AS description,
                       CONCAT('LKR ', FORMAT(COALESCE(t.price, 0), 0)) AS price_label,
                       COALESCE(NULLIF(t.cover_image, ''), 'assets/images/home.webp') AS cover_image,
                       l.sort_order
                FROM tour_destinations_link l
                INNER JOIN tours t ON t.id = l.tour_id
                WHERE l.destination_id = ?
                ORDER BY l.sort_order ASC, t.id ASC
            ");
            $stmt->execute([$destinationId]);
            $tours = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if ($tours) {
                return $tours;
            }
        } catch (PDOException $e) {
            // Fall back to legacy destination cards on older schemas.
        }

        $stmt = $this->pdo->prepare("SELECT * FROM destination_tours WHERE destination_id = ? ORDER BY sort_order ASC, id ASC");
        $stmt->execute([$destinationId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function syncSelectedTours(int $destinationId, $tourIds): void {
        if (!is_array($tourIds)) {
            $tourIds = [];
        }
        $tourIds = array_values(array_unique(array_filter(array_map('intval', $tourIds), static fn($id) => $id > 0)));

        try {
            $delete = $this->pdo->prepare("DELETE FROM tour_destinations_link WHERE destination_id = ?");
            $delete->execute([$destinationId]);

            $insert = $this->pdo->prepare("
                INSERT INTO tour_destinations_link (tour_id, destination_id, sort_order)
                VALUES (?, ?, ?)
            ");
            foreach ($tourIds as $index => $tourId) {
                $insert->execute([$tourId, $destinationId, $index]);
            }
        } catch (PDOException $e) {
            // Preserve compatibility with installations that only use selected_tours JSON.
        }
    }

    public function getCategories(): array {
        return array_values(array_filter($this->pdo->query("SELECT DISTINCT category FROM destinations ORDER BY category")->fetchAll(PDO::FETCH_COLUMN)));
    }

    public function getRegions(): array {
        return array_values(array_filter($this->pdo->query("SELECT DISTINCT region FROM destinations ORDER BY region")->fetchAll(PDO::FETCH_COLUMN)));
    }

    public function countDestinations() {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM destinations");
        return (int) $stmt->fetchColumn();
    }

    public function getDestinationsPaginated($limit, $offset) {
        $stmt = $this->pdo->prepare("SELECT * FROM destinations ORDER BY sort_order ASC, id ASC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getDestinationById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM destinations WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getDestinationByName($name) {
        $stmt = $this->pdo->prepare("SELECT * FROM destinations WHERE name = :name");
        $stmt->execute(['name' => $name]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createDestination($data) {
        $data['slug'] = $data['slug'] ?? $this->slugify($data['name']);
        $sql = "INSERT INTO destinations (slug, name, header_text, description, image_url, selected_tours)
                VALUES (:slug, :name, :header_text, :description, :image_url, :selected_tours)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':slug' => $data['slug'],
            ':name' => $data['name'],
            ':header_text' => $data['header_text'] ?? null,
            ':description' => $data['description'] ?? null,
            ':image_url' => $data['image_url'] ?? null,
            ':selected_tours' => isset($data['selected_tours']) ? json_encode($data['selected_tours']) : null
        ]);
        $id = (int)$this->pdo->lastInsertId();
        $this->syncSelectedTours($id, $data['selected_tours'] ?? []);
        return $id;
    }

    public function updateDestination($id, $data) {
        $data['slug'] = $data['slug'] ?? $this->slugify($data['name']);
        $sql = "UPDATE destinations SET
                slug = :slug, name = :name, header_text = :header_text,
                description = :description, image_url = :image_url, selected_tours = :selected_tours
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $result = $stmt->execute([
            ':id' => $id,
            ':slug' => $data['slug'],
            ':name' => $data['name'],
            ':header_text' => $data['header_text'] ?? null,
            ':description' => $data['description'] ?? null,
            ':image_url' => $data['image_url'] ?? null,
            ':selected_tours' => isset($data['selected_tours']) ? json_encode($data['selected_tours']) : null
        ]);
        if ($result) {
            $this->syncSelectedTours((int)$id, $data['selected_tours'] ?? []);
        }
        return $result;
    }

    public function deleteDestination($id) {
        $this->pdo->beginTransaction();
        try {
            $stmt1 = $this->pdo->prepare("DELETE FROM destination_photos WHERE destination_id = :id");
            $stmt1->execute([':id' => $id]);

            $stmt2 = $this->pdo->prepare("DELETE FROM destination_tours WHERE destination_id = :id");
            $stmt2->execute([':id' => $id]);

            $stmt3 = $this->pdo->prepare("DELETE FROM destinations WHERE id = :id");
            $result = $stmt3->execute([':id' => $id]);

            $this->pdo->commit();
            return $result;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    private function slugify(string $value): string {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value);
        return trim($value, '-') ?: 'destination';
    }
}
