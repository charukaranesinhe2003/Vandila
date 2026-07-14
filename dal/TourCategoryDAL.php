<?php

class TourCategoryDAL
{
    private PDO $pdo;

    private const DEFAULTS = [
        ['Adventure', 'fas fa-mountain'],
        ['Wildlife', 'fas fa-paw'],
        ['Culture', 'fas fa-landmark'],
        ['Luxury', 'fas fa-gem'],
        ['Family', 'fas fa-users'],
        ['Beach', 'fas fa-umbrella-beach'],
    ];

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->ensureSchema();
    }

    private function ensureSchema(): void
    {
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS tour_categories (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            slug VARCHAR(120) NOT NULL,
            icon_class VARCHAR(80) NOT NULL DEFAULT 'fa-map-marked-alt',
            sort_order INT NOT NULL DEFAULT 0,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uq_tour_categories_name (name),
            UNIQUE KEY uq_tour_categories_slug (slug),
            KEY idx_tour_categories_public (is_active, sort_order)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        try {
            $this->pdo->exec("ALTER TABLE tours ADD COLUMN category_id INT UNSIGNED NULL AFTER category");
        } catch (PDOException $e) {
            // The column already exists.
        }
        try {
            $this->pdo->exec("ALTER TABLE tours ADD KEY idx_tours_category_id (category_id)");
        } catch (PDOException $e) {
            // The index already exists.
        }

        $existing = $this->pdo->query("SELECT DISTINCT TRIM(category) AS name FROM tours WHERE category IS NOT NULL AND TRIM(category) <> ''")->fetchAll(PDO::FETCH_COLUMN);
        $seedNames = [];
        if ((int)$this->pdo->query('SELECT COUNT(*) FROM tour_categories')->fetchColumn() === 0) {
            foreach (self::DEFAULTS as $default) {
                $seedNames[$default[0]] = $default[1];
            }
        }
        foreach ($existing as $name) {
            $name = trim((string)$name);
            if ($name !== '' && !isset($seedNames[$name])) {
                $seedNames[$name] = $this->suggestIcon($name);
            }
        }

        $insert = $this->pdo->prepare("INSERT IGNORE INTO tour_categories (name, slug, icon_class, sort_order) VALUES (?, ?, ?, ?)");
        $nameExists = $this->pdo->prepare('SELECT id FROM tour_categories WHERE name = ? LIMIT 1');
        $order = (int)$this->pdo->query('SELECT COALESCE(MAX(sort_order), 0) FROM tour_categories')->fetchColumn() + 10;
        foreach ($seedNames as $name => $icon) {
            $nameExists->execute([$name]);
            if ($nameExists->fetchColumn()) {
                continue;
            }
            $insert->execute([$name, $this->uniqueSlug($name), $icon, $order]);
            $order += 10;
        }

        $this->pdo->exec("UPDATE tour_categories SET icon_class = CONCAT('fas ', icon_class) WHERE icon_class LIKE 'fa-%'");
        $this->pdo->exec("UPDATE tour_categories SET icon_class = 'fas fa-mountain' WHERE icon_class = 'fas fa-mountain-sun'");

        $this->pdo->exec("UPDATE tours t
            INNER JOIN tour_categories c ON LOWER(TRIM(t.category)) COLLATE utf8mb4_unicode_ci = LOWER(c.name)
            SET t.category_id = c.id
            WHERE t.category_id IS NULL");
        try {
            $this->pdo->exec("ALTER TABLE tours ADD CONSTRAINT fk_tours_category FOREIGN KEY (category_id) REFERENCES tour_categories(id) ON UPDATE CASCADE ON DELETE RESTRICT");
        } catch (PDOException $e) {
            // The foreign key already exists or the legacy table cannot add it yet.
        }
    }

    public function getAll(bool $activeOnly = false): array
    {
        $where = $activeOnly ? 'WHERE c.is_active = 1' : '';
        $sql = "SELECT c.*, COUNT(t.id) AS tour_count
            FROM tour_categories c
            LEFT JOIN tours t ON t.category_id = c.id
            $where
            GROUP BY c.id
            ORDER BY c.sort_order ASC, c.name ASC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT c.*, COUNT(t.id) AS tour_count
            FROM tour_categories c LEFT JOIN tours t ON t.category_id = c.id
            WHERE c.id = ? GROUP BY c.id");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $name = $this->cleanName($data['name'] ?? '');
        $slug = $this->uniqueSlug($data['slug'] ?? $name);
        $stmt = $this->pdo->prepare("INSERT INTO tour_categories (name, slug, icon_class, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $slug, $this->cleanIcon($data['icon_class'] ?? ''), (int)($data['sort_order'] ?? 0), !empty($data['is_active']) ? 1 : 0]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $category = $this->getById($id);
        if (!$category) {
            throw new InvalidArgumentException('Category not found.');
        }
        $name = $this->cleanName($data['name'] ?? '');
        $slug = $this->uniqueSlug($data['slug'] ?? $name, $id);

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("UPDATE tour_categories SET name = ?, slug = ?, icon_class = ?, sort_order = ?, is_active = ? WHERE id = ?");
            $stmt->execute([$name, $slug, $this->cleanIcon($data['icon_class'] ?? ''), (int)($data['sort_order'] ?? 0), !empty($data['is_active']) ? 1 : 0, $id]);
            $sync = $this->pdo->prepare("UPDATE tours SET category = ?, category_id = ? WHERE category_id = ? OR (category_id IS NULL AND category = ?)");
            $sync->execute([$name, $id, $id, $category['name']]);
            $this->pdo->commit();
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function delete(int $id): void
    {
        $category = $this->getById($id);
        if (!$category) {
            throw new InvalidArgumentException('Category not found.');
        }
        if ((int)$category['tour_count'] > 0) {
            throw new DomainException('Move the assigned tours to another category before deleting this category.');
        }
        $stmt = $this->pdo->prepare('DELETE FROM tour_categories WHERE id = ?');
        $stmt->execute([$id]);
    }

    private function cleanName(string $name): string
    {
        $name = trim(preg_replace('/\s+/', ' ', $name));
        if ($name === '' || strlen($name) > 100) {
            throw new InvalidArgumentException('Enter a category name up to 100 characters.');
        }
        return $name;
    }

    private function cleanIcon(string $icon): string
    {
        $icon = trim($icon);
        return preg_match('/^fa[srb]?\s+fa-[a-z0-9-]+$/i', $icon) ? $icon : (preg_match('/^fa-[a-z0-9-]+$/i', $icon) ? 'fas ' . $icon : 'fas fa-map-marked-alt');
    }

    private function slugify(string $value): string
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value);
        $value = trim((string)$value, '-');
        return $value !== '' ? substr($value, 0, 110) : 'tour-category';
    }

    private function uniqueSlug(string $value, int $ignoreId = 0): string
    {
        $base = $this->slugify($value);
        $slug = $base;
        $suffix = 2;
        do {
            $stmt = $this->pdo->prepare('SELECT id FROM tour_categories WHERE slug = ? AND id <> ? LIMIT 1');
            $stmt->execute([$slug, $ignoreId]);
            if (!$stmt->fetchColumn()) return $slug;
            $slug = substr($base, 0, 105) . '-' . $suffix++;
        } while ($suffix < 1000);
        throw new RuntimeException('Could not create a unique category URL.');
    }

    private function suggestIcon(string $name): string
    {
        $name = strtolower($name);
        foreach ([
            'wild' => 'fas fa-paw', 'adventure' => 'fas fa-mountain-sun', 'culture' => 'fas fa-landmark',
            'beach' => 'fas fa-umbrella-beach', 'family' => 'fas fa-users', 'luxury' => 'fas fa-gem',
            'city' => 'fas fa-city', 'honeymoon' => 'fas fa-heart', 'wellness' => 'fas fa-spa'
        ] as $needle => $icon) {
            if (strpos($name, $needle) !== false) return $icon;
        }
        return 'fas fa-map-marked-alt';
    }
}
