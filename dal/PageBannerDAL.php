<?php
class PageBannerDAL {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->initTable();
    }

    private function initTable() {
        $sql = "CREATE TABLE IF NOT EXISTS `page_banners` (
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
            `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `idx_page_slug` (`page_slug`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        try {
            $this->pdo->exec($sql);
            
            // Apply migration if columns don't exist
            $this->pdo->exec("ALTER TABLE `page_banners` ADD COLUMN `zoom` float DEFAULT 100 AFTER `mobile_focal_y`");
            $this->pdo->exec("ALTER TABLE `page_banners` ADD COLUMN `mobile_zoom` float DEFAULT 100 AFTER `zoom`");
        } catch (PDOException $e) {
            // Ignore alter table errors if columns already exist
        }
    }

    public function getBannersByPage($pageSlug) {
        $stmt = $this->pdo->prepare("SELECT * FROM page_banners WHERE page_slug = ? ORDER BY sort_order ASC, id ASC");
        $stmt->execute([$pageSlug]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBannerById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM page_banners WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function saveBanner($data) {
        if (!empty($data['id'])) {
            $sql = "UPDATE page_banners SET 
                title = ?, subtitle = ?, eyebrow = ?, 
                image_path = ?, mobile_image_path = ?, 
                focal_x = ?, focal_y = ?, mobile_focal_x = ?, mobile_focal_y = ?,
                zoom = ?, mobile_zoom = ?,
                sort_order = ?
                WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $data['title'] ?? null,
                $data['subtitle'] ?? null,
                $data['eyebrow'] ?? null,
                $data['image_path'] ?? null,
                $data['mobile_image_path'] ?? null,
                $data['focal_x'] ?? 50,
                $data['focal_y'] ?? 50,
                $data['mobile_focal_x'] ?? 50,
                $data['mobile_focal_y'] ?? 50,
                $data['zoom'] ?? 100,
                $data['mobile_zoom'] ?? 100,
                $data['sort_order'] ?? 0,
                $data['id']
            ]);
            return $data['id'];
        } else {
            $sql = "INSERT INTO page_banners 
                (page_slug, title, subtitle, eyebrow, image_path, mobile_image_path, focal_x, focal_y, mobile_focal_x, mobile_focal_y, zoom, mobile_zoom, sort_order) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $data['page_slug'],
                $data['title'] ?? null,
                $data['subtitle'] ?? null,
                $data['eyebrow'] ?? null,
                $data['image_path'] ?? null,
                $data['mobile_image_path'] ?? null,
                $data['focal_x'] ?? 50,
                $data['focal_y'] ?? 50,
                $data['mobile_focal_x'] ?? 50,
                $data['mobile_focal_y'] ?? 50,
                $data['zoom'] ?? 100,
                $data['mobile_zoom'] ?? 100,
                $data['sort_order'] ?? 0
            ]);
            return $this->pdo->lastInsertId();
        }
    }

    public function deleteBanner($id) {
        $stmt = $this->pdo->prepare("DELETE FROM page_banners WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function reorderBanners($pageSlug, $ids) {
        $stmt = $this->pdo->prepare("UPDATE page_banners SET sort_order = ? WHERE id = ? AND page_slug = ?");
        foreach ($ids as $index => $id) {
            $stmt->execute([$index, $id, $pageSlug]);
        }
    }
}
