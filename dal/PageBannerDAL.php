<?php
declare(strict_types=1);

require_once __DIR__ . '/../helpers/BannerRegistry.php';

final class PageBannerDAL
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->ensureTables();
    }

    public function ensureTables(): void
    {
        // Keep the original prototype table untouched for backwards compatibility.
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS page_banners (
            id INT AUTO_INCREMENT PRIMARY KEY,
            page_slug VARCHAR(50) NOT NULL,
            image_path VARCHAR(255) DEFAULT NULL,
            mobile_image_path VARCHAR(255) DEFAULT NULL,
            focal_x FLOAT DEFAULT 50,
            focal_y FLOAT DEFAULT 50,
            mobile_focal_x FLOAT DEFAULT 50,
            mobile_focal_y FLOAT DEFAULT 50,
            zoom FLOAT DEFAULT 100,
            mobile_zoom FLOAT DEFAULT 100,
            title VARCHAR(255) DEFAULT NULL,
            subtitle TEXT DEFAULT NULL,
            eyebrow VARCHAR(255) DEFAULT NULL,
            sort_order INT DEFAULT 0,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_page_slug (page_slug)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $this->pdo->exec("CREATE TABLE IF NOT EXISTS page_banner_configs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            page_key VARCHAR(80) NOT NULL,
            entity_type VARCHAR(40) DEFAULT NULL,
            entity_id INT DEFAULT NULL,
            entity_key VARCHAR(100) NOT NULL DEFAULT 'global',
            status ENUM('DRAFT','PUBLISHED') NOT NULL DEFAULT 'DRAFT',
            draft_json LONGTEXT DEFAULT NULL,
            published_json LONGTEXT DEFAULT NULL,
            draft_version INT NOT NULL DEFAULT 0,
            published_version INT NOT NULL DEFAULT 0,
            created_by INT DEFAULT NULL,
            updated_by INT DEFAULT NULL,
            published_by INT DEFAULT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            published_at DATETIME DEFAULT NULL,
            UNIQUE KEY uq_banner_target (page_key, entity_key),
            INDEX idx_banner_page (page_key),
            INDEX idx_banner_entity (entity_type, entity_id),
            INDEX idx_banner_status (status),
            INDEX idx_banner_updated (updated_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $this->pdo->exec("CREATE TABLE IF NOT EXISTS page_banner_revisions (
            id BIGINT AUTO_INCREMENT PRIMARY KEY,
            banner_config_id INT NOT NULL,
            revision_number INT NOT NULL,
            action VARCHAR(40) NOT NULL,
            config_json LONGTEXT NOT NULL,
            created_by INT DEFAULT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_banner_revision (banner_config_id, revision_number),
            INDEX idx_banner_revision_created (created_at),
            CONSTRAINT fk_banner_revision_config FOREIGN KEY (banner_config_id) REFERENCES page_banner_configs(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    public function getTarget(string $pageKey, ?string $entityType = null, ?int $entityId = null): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM page_banner_configs WHERE page_key = ? AND entity_key = ? LIMIT 1');
        $stmt->execute([$pageKey, $this->entityKey($entityType, $entityId)]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function getEditableConfig(string $pageKey, ?string $entityType = null, ?int $entityId = null): ?array
    {
        $row = $this->getTarget($pageKey, $entityType, $entityId);
        if (!$row) return null;
        $json = $row['draft_json'] ?: $row['published_json'];
        $config = $this->decode($json);
        if (!$config) return null;
        $config['_meta'] = $this->meta($row, $row['draft_json'] ? 'draft' : 'published');
        return $config;
    }

    public function getPublishedConfig(string $pageKey, ?string $entityType = null, ?int $entityId = null): ?array
    {
        if ($entityType && $entityId) {
            $specific = $this->getTarget($pageKey, $entityType, $entityId);
            if ($specific && $specific['published_json']) {
                $config = $this->decode($specific['published_json']);
                if ($config) {
                    $config['_meta'] = $this->meta($specific, 'entity');
                    return $config;
                }
            }
        }

        $global = $this->getTarget($pageKey);
        if ($global && $global['published_json']) {
            $config = $this->decode($global['published_json']);
            if ($config) {
                $config['_meta'] = $this->meta($global, 'page');
                return $config;
            }
        }

        return $this->legacyConfig($pageKey);
    }

    public function saveDraft(string $pageKey, array $config, ?string $entityType, ?int $entityId, int $userId): array
    {
        $json = $this->encode($config);
        $entityKey = $this->entityKey($entityType, $entityId);
        $this->pdo->beginTransaction();
        try {
            $row = $this->getTarget($pageKey, $entityType, $entityId);
            if ($row) {
                $version = (int)$row['draft_version'] + 1;
                $stmt = $this->pdo->prepare("UPDATE page_banner_configs SET draft_json=?, draft_version=?, status='DRAFT', updated_by=? WHERE id=?");
                $stmt->execute([$json, $version, $userId ?: null, $row['id']]);
                $id = (int)$row['id'];
            } else {
                $version = 1;
                $stmt = $this->pdo->prepare("INSERT INTO page_banner_configs
                    (page_key,entity_type,entity_id,entity_key,status,draft_json,draft_version,created_by,updated_by)
                    VALUES (?,?,?,?, 'DRAFT', ?,1,?,?)");
                $stmt->execute([$pageKey, $entityType, $entityId, $entityKey, $json, $userId ?: null, $userId ?: null]);
                $id = (int)$this->pdo->lastInsertId();
            }
            $this->addRevision($id, $version, 'SAVE_DRAFT', $json, $userId);
            $this->pdo->commit();
            return ['id' => $id, 'draft_version' => $version];
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $error;
        }
    }

    public function publish(string $pageKey, ?string $entityType, ?int $entityId, int $userId): array
    {
        $this->pdo->beginTransaction();
        try {
            $row = $this->getTarget($pageKey, $entityType, $entityId);
            if (!$row || !$row['draft_json']) throw new RuntimeException('Save a valid draft before publishing.');
            $version = (int)$row['published_version'] + 1;
            $stmt = $this->pdo->prepare("UPDATE page_banner_configs SET published_json=draft_json, published_version=?, status='PUBLISHED', published_by=?, published_at=NOW() WHERE id=?");
            $stmt->execute([$version, $userId ?: null, $row['id']]);
            $this->addRevision((int)$row['id'], $version, 'PUBLISH', (string)$row['draft_json'], $userId);
            $this->pdo->commit();
            return ['id' => (int)$row['id'], 'published_version' => $version];
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $error;
        }
    }

    public function restorePublished(string $pageKey, ?string $entityType, ?int $entityId, int $userId): array
    {
        $row = $this->getTarget($pageKey, $entityType, $entityId);
        if (!$row || !$row['published_json']) throw new RuntimeException('There is no published version to restore.');
        $version = (int)$row['draft_version'] + 1;
        $stmt = $this->pdo->prepare("UPDATE page_banner_configs SET draft_json=published_json,draft_version=?,status='PUBLISHED',updated_by=? WHERE id=?");
        $stmt->execute([$version, $userId ?: null, $row['id']]);
        $this->addRevision((int)$row['id'], $version, 'RESTORE_PUBLISHED', (string)$row['published_json'], $userId);
        return ['id' => (int)$row['id'], 'draft_version' => $version];
    }

    public function restoreRevision(int $revisionId, int $userId): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM page_banner_revisions WHERE id=? LIMIT 1');
        $stmt->execute([$revisionId]);
        $revision = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$revision) throw new RuntimeException('Revision not found.');
        $rowStmt = $this->pdo->prepare('SELECT * FROM page_banner_configs WHERE id=? LIMIT 1');
        $rowStmt->execute([$revision['banner_config_id']]);
        $row = $rowStmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) throw new RuntimeException('Banner configuration not found.');
        $version = (int)$row['draft_version'] + 1;
        $update = $this->pdo->prepare("UPDATE page_banner_configs SET draft_json=?,draft_version=?,status='DRAFT',updated_by=? WHERE id=?");
        $update->execute([$revision['config_json'], $version, $userId ?: null, $row['id']]);
        $this->addRevision((int)$row['id'], $version, 'RESTORE_REVISION', (string)$revision['config_json'], $userId);
        return ['page_key' => $row['page_key'], 'entity_type' => $row['entity_type'], 'entity_id' => $row['entity_id']];
    }

    public function resetTarget(string $pageKey, ?string $entityType, ?int $entityId): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM page_banner_configs WHERE page_key=? AND entity_key=?');
        return $stmt->execute([$pageKey, $this->entityKey($entityType, $entityId)]);
    }

    public function duplicateTarget(string $sourcePage, ?string $sourceEntityType, ?int $sourceEntityId, string $targetPage, ?string $targetEntityType, ?int $targetEntityId, int $userId): array
    {
        $source = $this->getEditableConfig($sourcePage, $sourceEntityType, $sourceEntityId)
            ?? $this->getPublishedConfig($sourcePage, $sourceEntityType, $sourceEntityId);
        if (!$source) throw new RuntimeException('The source banner has no configuration to duplicate.');
        unset($source['_meta']);
        $source['page_key'] = $targetPage;
        return $this->saveDraft($targetPage, $source, $targetEntityType, $targetEntityId, $userId);
    }

    public function statuses(): array
    {
        $rows = $this->pdo->query("SELECT page_key,entity_key,status,draft_version,published_version,published_at,updated_at,
            (published_json IS NOT NULL) AS has_published,(draft_json IS NOT NULL) AS has_draft
            FROM page_banner_configs ORDER BY page_key,entity_key")->fetchAll(PDO::FETCH_ASSOC);
        $out = [];
        foreach ($rows as $row) $out[$row['page_key']][$row['entity_key']] = $row;
        return $out;
    }

    public function revisions(string $pageKey, ?string $entityType = null, ?int $entityId = null, int $limit = 20): array
    {
        $row = $this->getTarget($pageKey, $entityType, $entityId);
        if (!$row) return [];
        $stmt = $this->pdo->prepare("SELECT r.*,COALESCE(u.full_name,u.email,CONCAT('User #',r.created_by)) AS editor
            FROM page_banner_revisions r LEFT JOIN users u ON u.id=r.created_by
            WHERE r.banner_config_id=? ORDER BY r.id DESC LIMIT ?");
        $stmt->bindValue(1, (int)$row['id'], PDO::PARAM_INT);
        $stmt->bindValue(2, max(1, min(100, $limit)), PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function entities(string $entityType): array
    {
        $map = [
            'tour' => ['table' => 'tours', 'label' => 'title', 'slug' => null],
            'destination' => ['table' => 'destinations', 'label' => 'name', 'slug' => 'slug'],
            'story' => ['table' => 'gallery_stories', 'label' => 'topic', 'slug' => 'slug'],
        ];
        if (!isset($map[$entityType])) return [];
        $meta = $map[$entityType];
        $slugSql = $meta['slug'] ? ',`' . $meta['slug'] . '` AS slug' : ",CAST(id AS CHAR) AS slug";
        $sql = 'SELECT id,`' . $meta['label'] . '` AS label' . $slugSql . ' FROM `' . $meta['table'] . '` ORDER BY `' . $meta['label'] . '`';
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBannersByPage($pageSlug): array
    {
        $config = $this->getPublishedConfig((string)$pageSlug);
        if ($config && !empty($config['slides'])) return $this->flattenSlides($config['slides']);
        $stmt = $this->pdo->prepare('SELECT * FROM page_banners WHERE page_slug=? ORDER BY sort_order,id');
        $stmt->execute([$pageSlug]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBannerById($id)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM page_banners WHERE id=?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function saveBanner($data)
    {
        if (!empty($data['id'])) {
            $stmt = $this->pdo->prepare('UPDATE page_banners SET title=?,subtitle=?,eyebrow=?,image_path=?,mobile_image_path=?,focal_x=?,focal_y=?,mobile_focal_x=?,mobile_focal_y=?,zoom=?,mobile_zoom=?,sort_order=? WHERE id=?');
            $stmt->execute([$data['title']??null,$data['subtitle']??null,$data['eyebrow']??null,$data['image_path']??null,$data['mobile_image_path']??null,$data['focal_x']??50,$data['focal_y']??50,$data['mobile_focal_x']??50,$data['mobile_focal_y']??50,$data['zoom']??100,$data['mobile_zoom']??100,$data['sort_order']??0,$data['id']]);
            return $data['id'];
        }
        $stmt = $this->pdo->prepare('INSERT INTO page_banners (page_slug,title,subtitle,eyebrow,image_path,mobile_image_path,focal_x,focal_y,mobile_focal_x,mobile_focal_y,zoom,mobile_zoom,sort_order) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
        $stmt->execute([$data['page_slug'],$data['title']??null,$data['subtitle']??null,$data['eyebrow']??null,$data['image_path']??null,$data['mobile_image_path']??null,$data['focal_x']??50,$data['focal_y']??50,$data['mobile_focal_x']??50,$data['mobile_focal_y']??50,$data['zoom']??100,$data['mobile_zoom']??100,$data['sort_order']??0]);
        return $this->pdo->lastInsertId();
    }

    public function deleteBanner($id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM page_banners WHERE id=?');
        return $stmt->execute([$id]);
    }

    public function reorderBanners($pageSlug, $ids): void
    {
        $stmt = $this->pdo->prepare('UPDATE page_banners SET sort_order=? WHERE id=? AND page_slug=?');
        foreach ((array)$ids as $index => $id) $stmt->execute([$index, $id, $pageSlug]);
    }

    private function legacyConfig(string $pageKey): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM page_banners WHERE page_slug=? ORDER BY sort_order,id');
        $stmt->execute([$pageKey]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (!$rows) return null;
        $config = BannerRegistry::defaultConfig($pageKey);
        $config['banner_mode'] = count($rows) > 1 ? 'slideshow' : 'single';
        $config['slides'] = [];
        foreach ($rows as $index => $row) {
            $slide = BannerRegistry::defaultConfig($pageKey)['slides'][0];
            $slide['uid'] = 'legacy-' . $row['id'];
            $slide['desktop_image'] = $row['image_path'] ?: $slide['desktop_image'];
            $slide['mobile_image'] = $row['mobile_image_path'] ?: '';
            $slide['image']['position_x'] = (float)$row['focal_x'];
            $slide['image']['position_y'] = (float)$row['focal_y'];
            $slide['image']['mobile_position_x'] = (float)$row['mobile_focal_x'];
            $slide['image']['mobile_position_y'] = (float)$row['mobile_focal_y'];
            $slide['image']['zoom'] = (float)$row['zoom'];
            $slide['image']['mobile_zoom'] = (float)$row['mobile_zoom'];
            $slide['elements']['eyebrow']['content'] = (string)$row['eyebrow'];
            $title = preg_split('/<br\s*\/?>/i', strip_tags((string)$row['title'], '<br>'), 2);
            $slide['elements']['heading_1']['content'] = trim(strip_tags($title[0] ?? ''));
            $slide['elements']['heading_2']['content'] = trim(strip_tags($title[1] ?? ''));
            $slide['elements']['description']['content'] = (string)$row['subtitle'];
            $slide['is_default'] = $index === 0;
            $config['slides'][] = $slide;
        }
        $config['_meta'] = ['source' => 'legacy', 'status' => 'PUBLISHED'];
        return $config;
    }

    private function flattenSlides(array $slides): array
    {
        $rows = [];
        foreach ($slides as $index => $slide) {
            if (empty($slide['enabled'])) continue;
            $elements = $slide['elements'] ?? [];
            $one = $elements['heading_1']['content'] ?? '';
            $two = $elements['heading_2']['content'] ?? '';
            $image = $slide['image'] ?? [];
            $rows[] = [
                'id' => $slide['uid'] ?? $index + 1,
                'page_slug' => '',
                'image_path' => $slide['desktop_image'] ?? '',
                'mobile_image_path' => $slide['mobile_image'] ?? '',
                'focal_x' => $image['position_x'] ?? 50,
                'focal_y' => $image['position_y'] ?? 50,
                'mobile_focal_x' => $image['mobile_position_x'] ?? 50,
                'mobile_focal_y' => $image['mobile_position_y'] ?? 50,
                'zoom' => $image['zoom'] ?? 100,
                'mobile_zoom' => $image['mobile_zoom'] ?? 100,
                'title' => trim($one . ($two !== '' ? '<br><span class="text-gold">' . $two . '</span>' : '')),
                'subtitle' => $elements['description']['content'] ?? '',
                'eyebrow' => $elements['eyebrow']['content'] ?? '',
                'sort_order' => $index,
                '_slide' => $slide,
            ];
        }
        return $rows;
    }

    private function addRevision(int $configId, int $version, string $action, string $json, int $userId): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO page_banner_revisions (banner_config_id,revision_number,action,config_json,created_by) VALUES (?,?,?,?,?)');
        $stmt->execute([$configId, $version, $action, $json, $userId ?: null]);
    }

    private function meta(array $row, string $source): array
    {
        return [
            'id' => (int)$row['id'], 'source' => $source, 'status' => $row['status'],
            'draft_version' => (int)$row['draft_version'], 'published_version' => (int)$row['published_version'],
            'updated_at' => $row['updated_at'], 'published_at' => $row['published_at'],
        ];
    }

    private function decode(?string $json): ?array
    {
        if (!$json) return null;
        $value = json_decode($json, true);
        return is_array($value) ? $value : null;
    }

    private function encode(array $config): string
    {
        $json = json_encode($config, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($json === false) throw new RuntimeException('Banner configuration could not be encoded.');
        return $json;
    }

    private function entityKey(?string $entityType, ?int $entityId): string
    {
        return $entityType && $entityId ? $entityType . ':' . $entityId : 'global';
    }
}

