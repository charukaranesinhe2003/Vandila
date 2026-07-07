<?php
class ExperienceDAL {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->ensureTable();
        $this->seedDefaultsIfEmpty();
    }

    private function ensureTable(): void {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS client_experiences (
                id INT AUTO_INCREMENT PRIMARY KEY,
                full_name VARCHAR(255) NOT NULL,
                email VARCHAR(255) NOT NULL,
                country VARCHAR(120) NOT NULL,
                destination VARCHAR(255) NOT NULL,
                trip_date DATE NULL,
                rating TINYINT NOT NULL DEFAULT 5,
                title VARCHAR(255) NOT NULL,
                story TEXT NOT NULL,
                trip_type VARCHAR(120) DEFAULT 'Solo Trip',
                photo_path VARCHAR(255) DEFAULT NULL,
                status ENUM('APPROVED','PENDING') NOT NULL DEFAULT 'APPROVED',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        try {
            $this->pdo->exec("ALTER TABLE client_experiences ADD COLUMN status ENUM('APPROVED','PENDING') NOT NULL DEFAULT 'APPROVED'");
        } catch (PDOException $e) {
            // Column already exists.
        }

        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS site_settings (
                setting_key VARCHAR(120) PRIMARY KEY,
                setting_value TEXT NOT NULL,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS client_experience_photos (
                id INT AUTO_INCREMENT PRIMARY KEY,
                experience_id INT NOT NULL,
                photo_path VARCHAR(255) NOT NULL,
                sort_order INT NOT NULL DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_experience_photos_experience (experience_id),
                CONSTRAINT fk_experience_photos_experience FOREIGN KEY (experience_id) REFERENCES client_experiences(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $stmt = $this->pdo->prepare("
            INSERT IGNORE INTO site_settings (setting_key, setting_value)
            VALUES ('experience_approval_required', '1')
        ");
        $stmt->execute();
    }

    private function seedDefaultsIfEmpty(): void {
        $count = (int)$this->pdo->query("SELECT COUNT(*) FROM client_experiences")->fetchColumn();
        if ($count > 0) {
            return;
        }

        $rows = [
            ['Titicikar Sri Lanka', 'demo1@vandilatours.com', 'United Kingdom', 'Lenune Ensace', '2026-01-08', 5, 'Titicikar Sri Lanka', 'Our trip captured our hearts. From the wild to the city, the safari adventures have left an indelible impression on our family and personally my life forever.', 'Solo Trip', null],
            ['Ceylon Magic', 'demo2@vandilatours.com', 'Switzerland', 'Gambulla, Ella, Wlis', '2026-02-11', 5, 'Ceylon Magic', 'The culture, the food, the people - everything was incredible! The tours were carefully and thoughtfully organized to get us into the culture and get to know the locals.', 'Family Trip', null],
            ['Sigiriya Adventure', 'demo3@vandilatours.com', 'Australia', 'Sigithyo, Mitrve', '2026-03-03', 5, 'Sigiriya Adventure', 'From jungle trekking to white-sand beaches, this island has it all. We felt safe and incredibly well looked after. Planning our next trip now.', 'Couple Trip', null],
            ['Nore Respe', 'demo4@vandilatours.com', 'Sri Lanka', 'Kandy', '2026-03-25', 5, 'Kandy Temple Visit', 'A short description of our visit to the Temple of the Sacred Tooth Relic.', 'Cultural Trip', 'assets/images/srilanka.jpg'],
            ['Auth Kitry', 'demo5@vandilatours.com', 'Australia', 'Arugam Bay', '2026-04-02', 5, 'Arugam Bay Surf Trip was Epic', 'Catching waves and exploring the coastline on an unforgettable solo trip.', 'Solo Trip', 'assets/images/contact-lighthouse-hero.png'],
            ['Tie Taps', 'demo6@vandilatours.com', 'France', 'Ella', '2026-04-15', 5, 'Ella Hiking and Tea Gardens', 'Exploring the hills, tea estates, and a scenic train journey through the heart of the country.', 'Couple Holiday', 'assets/images/summary-train.jpg'],
            ['Sophie Trip', 'demo7@vandilatours.com', 'United Kingdom', 'Sigiriya', '2026-05-01', 5, 'Sunrise at Sigiriya - A Moment to Never Forget', 'The climb before sunrise was magical. The view made every step worth it.', 'Solo Trip', 'assets/images/about.jpg'],
            ['Sean Midality', 'demo8@vandilatours.com', 'Germany', 'Local Market', '2026-05-09', 5, 'Local Market Freely from Sri Lanka', 'A colorful morning with local flavors, smiles, spices, and stories.', 'Food Trip', 'assets/images/train-photo.png'],
        ];

        $stmt = $this->pdo->prepare("
            INSERT INTO client_experiences
            (full_name, email, country, destination, trip_date, rating, title, story, trip_type, photo_path)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        foreach ($rows as $row) {
            $stmt->execute($row);
        }
    }

    public function createExperience(array $data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO client_experiences
            (full_name, email, country, destination, trip_date, rating, title, story, trip_type, photo_path, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $ok = $stmt->execute([
            $data['full_name'],
            $data['email'],
            $data['country'],
            $data['destination'],
            $data['trip_date'] ?: null,
            (int)$data['rating'],
            $data['title'],
            $data['story'],
            $data['trip_type'] ?? 'Solo Trip',
            $data['photo_path'] ?? null,
            $data['status'] ?? 'PENDING',
        ]);

        return $ok ? (int)$this->pdo->lastInsertId() : false;
    }

    public function getApprovedExperiences(int $limit = 18, int $offset = 0): array {
        $stmt = $this->pdo->prepare("
            SELECT * FROM client_experiences
            WHERE status = 'APPROVED'
            ORDER BY created_at DESC, id DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $this->attachPhotos($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public function getApprovedExperiencesCount(): int {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM client_experiences WHERE status = 'APPROVED'")->fetchColumn();
    }

    public function getAllExperiences(): array {
        $stmt = $this->pdo->query("SELECT * FROM client_experiences ORDER BY created_at DESC, id DESC");
        return $this->attachPhotos($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public function getExperienceById(int $id): ?array {
        $stmt = $this->pdo->prepare("SELECT * FROM client_experiences WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $experience = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($experience) {
            $experience['photos'] = $this->getExperiencePhotos($id, $experience['photo_path'] ?? null);
        }
        return $experience ?: null;
    }

    public function updateExperience(int $id, array $data): bool {
        $stmt = $this->pdo->prepare("
            UPDATE client_experiences
            SET full_name = ?, email = ?, country = ?, destination = ?, trip_date = ?, rating = ?,
                title = ?, story = ?, trip_type = ?, photo_path = ?, status = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['full_name'],
            $data['email'],
            $data['country'],
            $data['destination'],
            $data['trip_date'] ?: null,
            (int)$data['rating'],
            $data['title'],
            $data['story'],
            $data['trip_type'],
            $data['photo_path'] ?: null,
            $data['status'],
            $id,
        ]);
    }

    public function updateExperienceStatus(int $id, string $status): bool {
        $stmt = $this->pdo->prepare("UPDATE client_experiences SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function deleteExperience(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM client_experiences WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function addExperiencePhotos(int $experienceId, array $paths): void {
        if (empty($paths)) {
            return;
        }

        $stmt = $this->pdo->prepare("
            INSERT INTO client_experience_photos (experience_id, photo_path, sort_order)
            VALUES (?, ?, ?)
        ");
        foreach (array_values($paths) as $index => $path) {
            if (trim((string)$path) !== '') {
                $stmt->execute([$experienceId, $path, $index + 1]);
            }
        }
    }

    public function replaceExperiencePhotos(int $experienceId, array $paths): void {
        $stmt = $this->pdo->prepare("DELETE FROM client_experience_photos WHERE experience_id = ?");
        $stmt->execute([$experienceId]);
        $this->addExperiencePhotos($experienceId, $paths);
    }

    public function getExperiencePhotos(int $experienceId, ?string $fallbackPhoto = null): array {
        $stmt = $this->pdo->prepare("SELECT photo_path FROM client_experience_photos WHERE experience_id = ? ORDER BY sort_order ASC, id ASC");
        $stmt->execute([$experienceId]);
        $paths = $stmt->fetchAll(PDO::FETCH_COLUMN);
        if (empty($paths) && $fallbackPhoto) {
            $paths = [$fallbackPhoto];
        }
        return array_values(array_filter(array_unique($paths)));
    }

    private function attachPhotos(array $experiences): array {
        if (empty($experiences)) {
            return $experiences;
        }

        $ids = array_map(static fn($row) => (int)$row['id'], $experiences);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->pdo->prepare("
            SELECT experience_id, photo_path
            FROM client_experience_photos
            WHERE experience_id IN ($placeholders)
            ORDER BY sort_order ASC, id ASC
        ");
        $stmt->execute($ids);

        $photosByExperience = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $photo) {
            $photosByExperience[(int)$photo['experience_id']][] = $photo['photo_path'];
        }

        foreach ($experiences as &$experience) {
            $id = (int)$experience['id'];
            $photos = $photosByExperience[$id] ?? [];
            if (empty($photos) && !empty($experience['photo_path'])) {
                $photos[] = $experience['photo_path'];
            }
            $experience['photos'] = array_values(array_filter(array_unique($photos)));
        }
        unset($experience);

        return $experiences;
    }

    public function isApprovalRequired(): bool {
        $stmt = $this->pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = 'experience_approval_required' LIMIT 1");
        $stmt->execute();
        return (string)$stmt->fetchColumn() === '1';
    }

    public function setApprovalRequired(bool $required): bool {
        $stmt = $this->pdo->prepare("
            INSERT INTO site_settings (setting_key, setting_value)
            VALUES ('experience_approval_required', ?)
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
        ");
        return $stmt->execute([$required ? '1' : '0']);
    }
}
