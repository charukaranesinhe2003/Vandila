<?php
class ExperienceDAL {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
        $this->ensureTable();
        $this->seedDefaultsIfEmpty();
    }

    private function ensureTable(): void {
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS client_experiences (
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
            status ENUM('PENDING','APPROVED','REJECTED','FEATURED','ARCHIVED') NOT NULL DEFAULT 'PENDING',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $this->ensureColumn('client_experiences', 'phone', "VARCHAR(50) DEFAULT NULL AFTER email");
        $this->ensureColumn('client_experiences', 'highlight', "VARCHAR(500) DEFAULT NULL AFTER story");
        $this->ensureColumn('client_experiences', 'slug', "VARCHAR(190) DEFAULT NULL AFTER id");
        $this->ensureColumn('client_experiences', 'is_featured', "TINYINT(1) NOT NULL DEFAULT 0 AFTER status");
        $this->ensureColumn('client_experiences', 'moderation_note', "TEXT DEFAULT NULL AFTER is_featured");
        $this->ensureColumn('client_experiences', 'consent_given', "TINYINT(1) NOT NULL DEFAULT 0 AFTER moderation_note");
        $this->ensureColumn('client_experiences', 'privacy_consent', "TINYINT(1) NOT NULL DEFAULT 0 AFTER consent_given");
        $this->ensureColumn('client_experiences', 'ip_hash', "CHAR(64) DEFAULT NULL AFTER privacy_consent");
        $this->ensureColumn('client_experiences', 'approved_at', "DATETIME DEFAULT NULL AFTER ip_hash");
        $this->ensureColumn('client_experiences', 'published_at', "DATETIME DEFAULT NULL AFTER approved_at");
        $this->ensureColumn('client_experiences', 'updated_at', "TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at");
        $statusType = (string)$this->pdo->query("SELECT COLUMN_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='client_experiences' AND COLUMN_NAME='status'")->fetchColumn();
        if (stripos($statusType, 'FEATURED') === false || stripos($statusType, 'ARCHIVED') === false) {
            $this->pdo->exec("ALTER TABLE client_experiences MODIFY status ENUM('PENDING','APPROVED','REJECTED','FEATURED','ARCHIVED') NOT NULL DEFAULT 'PENDING'");
        }

        $this->pdo->exec("CREATE TABLE IF NOT EXISTS client_experience_photos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            experience_id INT NOT NULL,
            photo_path VARCHAR(255) NOT NULL,
            alt_text VARCHAR(255) DEFAULT NULL,
            sort_order INT NOT NULL DEFAULT 0,
            is_cover TINYINT(1) NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_experience_photos_experience (experience_id),
            CONSTRAINT fk_experience_photos_experience FOREIGN KEY (experience_id) REFERENCES client_experiences(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $this->ensureColumn('client_experience_photos', 'alt_text', "VARCHAR(255) DEFAULT NULL AFTER photo_path");
        $this->ensureColumn('client_experience_photos', 'is_cover', "TINYINT(1) NOT NULL DEFAULT 0 AFTER sort_order");

        $this->pdo->exec("CREATE TABLE IF NOT EXISTS site_settings (
            setting_key VARCHAR(120) PRIMARY KEY,
            setting_value TEXT NOT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $this->pdo->exec("INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES ('experience_approval_required', '1')");
        $this->ensureIndex('client_experiences', 'idx_experience_public', 'status, is_featured, created_at');
        $this->ensureIndex('client_experiences', 'idx_experience_destination', 'destination');
        $this->ensureIndex('client_experiences', 'idx_experience_rating', 'rating');
        $this->ensureIndex('client_experiences', 'idx_experience_slug', 'slug');
    }

    private function ensureColumn(string $table, string $column, string $definition): void {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?");
        $stmt->execute([$table, $column]);
        if ((int)$stmt->fetchColumn() === 0) $this->pdo->exec("ALTER TABLE `$table` ADD COLUMN `$column` $definition");
    }

    private function ensureIndex(string $table, string $name, string $columns): void {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND INDEX_NAME=?");
        $stmt->execute([$table, $name]);
        if ((int)$stmt->fetchColumn() === 0) $this->pdo->exec("ALTER TABLE `$table` ADD INDEX `$name` ($columns)");
    }

    private function seedDefaultsIfEmpty(): void {
        if ((int)$this->pdo->query("SELECT COUNT(*) FROM client_experiences")->fetchColumn() > 0) return;
        $rows = [
            ['Nore Respe','demo4@vandilatours.com','Sri Lanka','Kandy','2026-03-25',5,'Kandy Temple Visit','A memorable visit to the Temple of the Sacred Tooth Relic, filled with history, devotion, and warm local hospitality.','Cultural Trip','assets/images/stories/exp-kandy.webp'],
            ['Auth Kitry','demo5@vandilatours.com','Australia','Arugam Bay','2026-04-02',5,'Arugam Bay Surf Trip was Epic','Catching waves and exploring the coastline on an unforgettable solo trip.','Solo Trip','assets/images/stories/exp-surf.webp'],
            ['Tie Taps','demo6@vandilatours.com','France','Ella','2026-04-15',5,'Ella Hiking and Tea Gardens','Exploring the hills, tea estates, and a scenic train journey through the heart of the country.','Couple Holiday','assets/images/stories/exp-ella.webp'],
            ['Sophie Trip','demo7@vandilatours.com','United Kingdom','Sigiriya','2026-05-01',5,'Sunrise at Sigiriya — A Moment to Never Forget','The climb before sunrise was magical. The view made every step worth it.','Solo Trip','assets/images/stories/exp-sigiriya.webp'],
            ['Sean Midality','demo8@vandilatours.com','Germany','Local Market','2026-05-09',5,'A Colorful Morning at the Local Market','A morning with local flavors, smiles, spices, and stories that made Sri Lanka feel like home.','Food Trip','assets/images/stories/exp-market.webp'],
        ];
        $stmt = $this->pdo->prepare("INSERT INTO client_experiences (full_name,email,country,destination,trip_date,rating,title,story,trip_type,photo_path,status,consent_given,privacy_consent) VALUES (?,?,?,?,?,?,?,?,?,?,'APPROVED',1,1)");
        foreach ($rows as $row) $stmt->execute($row);
    }

    public function createExperience(array $data) {
        $stmt = $this->pdo->prepare("INSERT INTO client_experiences
            (slug,full_name,email,phone,country,destination,trip_date,rating,title,story,highlight,trip_type,photo_path,status,is_featured,moderation_note,consent_given,privacy_consent,ip_hash,approved_at,published_at)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $ok = $stmt->execute([
            $data['slug'] ?? null, $data['full_name'], $data['email'], $data['phone'] ?? null, $data['country'], $data['destination'],
            $data['trip_date'] ?: null, (int)$data['rating'], $data['title'], $data['story'], $data['highlight'] ?? null,
            $data['trip_type'] ?? 'Solo Trip', $data['photo_path'] ?? null, $data['status'] ?? 'PENDING', !empty($data['is_featured']) ? 1 : 0,
            $data['moderation_note'] ?? null, !empty($data['consent_given']) ? 1 : 0, !empty($data['privacy_consent']) ? 1 : 0,
            $data['ip_hash'] ?? null, $data['approved_at'] ?? null, $data['published_at'] ?? null,
        ]);
        return $ok ? (int)$this->pdo->lastInsertId() : false;
    }

    public function createExperienceWithPhotos(array $data, array $photos): int {
        $this->pdo->beginTransaction();
        try {
            $id = (int)$this->createExperience($data);
            if (!$id) throw new RuntimeException('Experience could not be created.');
            $this->addExperiencePhotos($id, $photos);
            $this->pdo->commit();
            return $id;
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $error;
        }
    }

    private function publicWhere(array $filters, array &$params): string {
        $where = ["status IN ('APPROVED','FEATURED')"];
        if ($filters['q'] ?? '') { $where[] = '(title LIKE ? OR full_name LIKE ? OR destination LIKE ? OR story LIKE ?)'; $q = '%' . $filters['q'] . '%'; array_push($params, $q, $q, $q, $q); }
        if ($filters['destination'] ?? '') { $where[] = 'destination = ?'; $params[] = $filters['destination']; }
        if ($filters['trip_type'] ?? '') { $where[] = 'trip_type = ?'; $params[] = $filters['trip_type']; }
        if (($filters['rating'] ?? 0) > 0) { $where[] = 'rating >= ?'; $params[] = (int)$filters['rating']; }
        
        if (!empty($filters['exclude_ids']) && is_array($filters['exclude_ids'])) {
            $ids = array_map('intval', $filters['exclude_ids']);
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $where[] = "id NOT IN ($placeholders)";
            $params = array_merge($params, $ids);
        } elseif ((int)($filters['exclude_id'] ?? 0) > 0) { 
            $where[] = 'id <> ?'; 
            $params[] = (int)$filters['exclude_id']; 
        }
        return implode(' AND ', $where);
    }

    public function searchApprovedExperiences(array $filters, int $limit = 9, int $offset = 0): array {
        $params = []; $where = $this->publicWhere($filters, $params);
        $sort = $filters['sort'] ?? 'featured';
        $order = $sort === 'rating' ? 'rating DESC, created_at DESC, id DESC' : ($sort === 'newest' ? 'COALESCE(published_at, created_at) DESC, id DESC' : "(status='FEATURED' OR is_featured=1) DESC, rating DESC, COALESCE(published_at, created_at) DESC, id DESC");
        $stmt = $this->pdo->prepare("SELECT * FROM client_experiences WHERE $where ORDER BY $order LIMIT ? OFFSET ?");
        $position = 1; foreach ($params as $value) $stmt->bindValue($position++, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        $stmt->bindValue($position++, $limit, PDO::PARAM_INT); $stmt->bindValue($position, $offset, PDO::PARAM_INT); $stmt->execute();
        return $this->attachPhotos($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public function countApprovedExperiences(array $filters = []): int {
        $params = []; $where = $this->publicWhere($filters, $params);
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM client_experiences WHERE $where"); $stmt->execute($params); return (int)$stmt->fetchColumn();
    }

    public function getFeaturedExperiences(int $limit = 5): array {
        $stmt = $this->pdo->prepare("SELECT * FROM client_experiences WHERE status='FEATURED' OR is_featured=1 ORDER BY rating DESC, COALESCE(published_at,created_at) DESC, id DESC LIMIT ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $this->attachPhotos($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public function getPublicStats(): array {
        $row = $this->pdo->query("SELECT COUNT(*) stories, COALESCE(AVG(rating),0) average_rating, COUNT(DISTINCT destination) destinations FROM client_experiences WHERE status IN ('APPROVED','FEATURED')")->fetch(PDO::FETCH_ASSOC);
        return ['stories'=>(int)$row['stories'],'average_rating'=>(float)$row['average_rating'],'destinations'=>(int)$row['destinations']];
    }

    public function getPublicFilterOptions(): array {
        return [
            'destinations'=>$this->pdo->query("SELECT DISTINCT destination FROM client_experiences WHERE status IN ('APPROVED','FEATURED') AND destination<>'' ORDER BY destination")->fetchAll(PDO::FETCH_COLUMN),
            'trip_types'=>$this->pdo->query("SELECT DISTINCT trip_type FROM client_experiences WHERE status IN ('APPROVED','FEATURED') AND trip_type<>'' ORDER BY trip_type")->fetchAll(PDO::FETCH_COLUMN),
        ];
    }

    public function getExperiences(int $limit = 18, int $offset = 0): array { return $this->searchApprovedExperiences([], $limit, $offset); }
    public function getApprovedExperiences(int $limit = 18, int $offset = 0): array { return $this->getExperiences($limit, $offset); }
    public function getApprovedExperiencesCount(): int { return $this->countApprovedExperiences(); }
    public function getAllExperiences(): array { return $this->attachPhotos($this->pdo->query("SELECT * FROM client_experiences ORDER BY created_at DESC,id DESC")->fetchAll(PDO::FETCH_ASSOC)); }

    public function getExperienceById(int $id): ?array {
        $stmt=$this->pdo->prepare("SELECT * FROM client_experiences WHERE id=? LIMIT 1"); $stmt->execute([$id]); $row=$stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) { $row['photo_records']=$this->getExperiencePhotoRecords($id,$row['photo_path']??null); $row['photos']=array_column($row['photo_records'],'photo_path'); }
        return $row ?: null;
    }

    public function hasRecentDuplicate(string $email, string $title, int $minutes = 15): bool {
        $stmt=$this->pdo->prepare("SELECT COUNT(*) FROM client_experiences WHERE email=? AND title=? AND created_at>=DATE_SUB(NOW(),INTERVAL ? MINUTE)");
        $stmt->execute([$email,$title,$minutes]); return (int)$stmt->fetchColumn()>0;
    }

    public function updateExperience(int $id, array $data): bool {
        $status = in_array($data['status'] ?? '', ['PENDING','APPROVED','REJECTED','FEATURED','ARCHIVED'], true) ? $data['status'] : 'PENDING';
        $stmt=$this->pdo->prepare("UPDATE client_experiences SET full_name=?,email=?,phone=?,country=?,destination=?,trip_date=?,rating=?,title=?,story=?,highlight=?,trip_type=?,photo_path=?,status=?,is_featured=?,moderation_note=?,approved_at=IF(? IN ('APPROVED','FEATURED'),COALESCE(approved_at,NOW()),approved_at),published_at=IF(? IN ('APPROVED','FEATURED'),COALESCE(published_at,NOW()),published_at) WHERE id=?");
        return $stmt->execute([$data['full_name'],$data['email'],$data['phone']??null,$data['country'],$data['destination'],$data['trip_date']?:null,(int)$data['rating'],$data['title'],$data['story'],$data['highlight']??null,$data['trip_type'],$data['photo_path']?:null,$status,!empty($data['is_featured'])||$status==='FEATURED'?1:0,$data['moderation_note']??null,$status,$status,$id]);
    }

    public function updateExperienceStatus(int $id, string $status): bool {
        if (!in_array($status,['PENDING','APPROVED','REJECTED','FEATURED','ARCHIVED'],true)) return false;
        $stmt=$this->pdo->prepare("UPDATE client_experiences SET status=?,is_featured=?,approved_at=IF(? IN ('APPROVED','FEATURED'),COALESCE(approved_at,NOW()),approved_at),published_at=IF(? IN ('APPROVED','FEATURED'),COALESCE(published_at,NOW()),published_at) WHERE id=?");
        return $stmt->execute([$status,$status==='FEATURED'?1:0,$status,$status,$id]);
    }
    public function deleteExperience(int $id): bool { $stmt=$this->pdo->prepare("DELETE FROM client_experiences WHERE id=?"); return $stmt->execute([$id]); }

    public function addExperiencePhotos(int $experienceId, array $photos): void {
        if (!$photos) return;
        $stmt=$this->pdo->prepare("INSERT INTO client_experience_photos (experience_id,photo_path,alt_text,sort_order,is_cover) VALUES (?,?,?,?,?)");
        foreach(array_values($photos) as $index=>$photo) {
            $record=is_array($photo)?$photo:['path'=>$photo]; $path=trim((string)($record['path']??$record['photo_path']??'')); if($path==='')continue;
            $stmt->execute([$experienceId,$path,trim((string)($record['alt_text']??'')),$index+1,!empty($record['is_cover'])?1:($index===0?1:0)]);
        }
    }
    public function replaceExperiencePhotos(int $experienceId,array $photos):void{$stmt=$this->pdo->prepare("DELETE FROM client_experience_photos WHERE experience_id=?");$stmt->execute([$experienceId]);$this->addExperiencePhotos($experienceId,$photos);}
    public function getExperiencePhotoRecords(int $experienceId,?string $fallback=null):array{$stmt=$this->pdo->prepare("SELECT photo_path,alt_text,sort_order,is_cover FROM client_experience_photos WHERE experience_id=? ORDER BY is_cover DESC,sort_order,id");$stmt->execute([$experienceId]);$rows=$stmt->fetchAll(PDO::FETCH_ASSOC);if(!$rows&&$fallback)$rows=[['photo_path'=>$fallback,'alt_text'=>'','sort_order'=>1,'is_cover'=>1]];return $rows;}
    public function getExperiencePhotos(int $experienceId,?string $fallback=null):array{return array_column($this->getExperiencePhotoRecords($experienceId,$fallback),'photo_path');}

    private function attachPhotos(array $rows): array {
        if (!$rows) return $rows; $ids=array_map(static fn($row)=>(int)$row['id'],$rows);$marks=implode(',',array_fill(0,count($ids),'?'));
        $stmt=$this->pdo->prepare("SELECT experience_id,photo_path,alt_text,sort_order,is_cover FROM client_experience_photos WHERE experience_id IN ($marks) ORDER BY is_cover DESC,sort_order,id");$stmt->execute($ids);$by=[];
        foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $photo)$by[(int)$photo['experience_id']][]=$photo;
        foreach($rows as &$row){$records=$by[(int)$row['id']]??[];if(!$records&&!empty($row['photo_path']))$records=[['photo_path'=>$row['photo_path'],'alt_text'=>'','sort_order'=>1,'is_cover'=>1]];$row['photo_records']=$records;$row['photos']=array_column($records,'photo_path');}unset($row);return $rows;
    }

    public function isApprovalRequired(): bool { return true; }
    public function setApprovalRequired(bool $required): bool { $stmt=$this->pdo->prepare("INSERT INTO site_settings(setting_key,setting_value) VALUES('experience_approval_required','1') ON DUPLICATE KEY UPDATE setting_value='1'");return $stmt->execute(); }
}
