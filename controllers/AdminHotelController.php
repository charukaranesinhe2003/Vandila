<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../dal/TourDAL.php';
require_once __DIR__ . '/../bll/TourBLL.php';
require_once __DIR__ . '/../helpers/ExternalUrlHelper.php';

class AdminHotelController
{
    private $tourBLL;
    private $pdo;
    private const MAX_IMAGE_BYTES = 8388608;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
        $this->ensureHotelDetailSchema();
        $this->tourBLL = new TourBLL(new TourDAL($pdo));
    }

    private function ensureHotelDetailSchema()
    {
        $hotelChanges = [
            "ADD COLUMN badge_label VARCHAR(120) NULL AFTER tier",
            "ADD COLUMN address VARCHAR(255) NULL AFTER location_name",
            "ADD COLUMN city VARCHAR(120) NULL AFTER address",
            "ADD COLUMN country VARCHAR(120) NULL DEFAULT 'Sri Lanka' AFTER city",
            "ADD COLUMN best_for VARCHAR(255) NULL AFTER country",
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
            "ADD COLUMN certifications_json LONGTEXT NULL AFTER reviews_json",
            "ADD COLUMN gallery_alt_json LONGTEXT NULL AFTER certifications_json",
            "ADD COLUMN publication_status ENUM('draft','published','archived') NOT NULL DEFAULT 'draft' AFTER is_active"
        ];
        $hotelColumns = $this->pdo->query('SHOW COLUMNS FROM hotels')->fetchAll(PDO::FETCH_COLUMN);
        foreach ($hotelChanges as $change) {
            preg_match('/ADD COLUMN ([a-z0-9_]+)/i', $change, $match);
            if (!empty($match[1]) && in_array($match[1], $hotelColumns, true)) continue;
            try { $this->pdo->exec("ALTER TABLE hotels $change"); } catch (PDOException $e) { error_log('Hotel schema update skipped: ' . $e->getMessage()); }
        }

        $roomChanges = [
            "ADD COLUMN facilities_json LONGTEXT NULL AFTER amenities",
            "ADD COLUMN details_json LONGTEXT NULL AFTER facilities_json",
            "ADD COLUMN max_occupancy INT NULL AFTER capacity_children",
            "ADD COLUMN bed_count INT NOT NULL DEFAULT 1 AFTER max_occupancy",
            "ADD COLUMN bed_types VARCHAR(255) NULL AFTER bed_count",
            "ADD COLUMN rooms_available INT NOT NULL DEFAULT 1 AFTER bed_types",
            "ADD COLUMN sort_order INT NOT NULL DEFAULT 0 AFTER is_active"
        ];
        $roomColumns = $this->pdo->query('SHOW COLUMNS FROM hotel_rooms')->fetchAll(PDO::FETCH_COLUMN);
        foreach ($roomChanges as $change) {
            preg_match('/ADD COLUMN ([a-z0-9_]+)/i', $change, $match);
            if (!empty($match[1]) && in_array($match[1], $roomColumns, true)) continue;
            try { $this->pdo->exec("ALTER TABLE hotel_rooms $change"); } catch (PDOException $e) { error_log('Room schema update skipped: ' . $e->getMessage()); }
        }
    }

    public function handleList()
    {
        $hotels = $this->tourBLL->getAllHotels();
        require __DIR__ . '/../views/admin/hotels.php';
    }

    public function handleCreate()
    {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $hotelId = $this->processSave(null, $errors);
            if ($hotelId) {
                header('Location: admin_hotels.php?action=edit&id=' . $hotelId . '&msg=created');
                exit;
            }
            $hotel = $this->postedHotel();
            $hotel_rooms = $this->postedRooms();
        } else {
            $hotel = null;
            $hotel_rooms = [];
        }
        
        $this->applyAiDraftData($hotel, $hotel_rooms);
        
        require __DIR__ . '/../views/admin/hotel_form.php';
    }

    public function handleEdit($id)
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: admin_hotels.php?error=notfound');
            exit;
        }
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $saved = $this->processSave($id, $errors);
            if ($saved) {
                header('Location: admin_hotels.php?action=edit&id=' . $id . '&msg=updated');
                exit;
            }
            $hotel = array_merge($this->tourBLL->getHotelById($id) ?: [], $this->postedHotel());
            $hotel_rooms = $this->postedRooms();
        } else {
            $hotel = $this->tourBLL->getHotelById($id);
            if (!$hotel) {
                header('Location: admin_hotels.php?error=notfound');
                exit;
            }
            // Always reload the persisted rooms. Without this, a normal hotel
            // edit rendered an empty room list and the next save removed them.
            $hotel_rooms = $this->tourBLL->getHotelRooms($id);
        }
        
        $this->applyAiDraftData($hotel, $hotel_rooms);
        
        require __DIR__ . '/../views/admin/hotel_form.php';
    }

    private function applyAiDraftData(&$hotel, &$hotel_rooms) {
        if (!isset($_GET['from_ai']) || empty($_SESSION['ai_draft_data'])) {
            return;
        }

        $draft = $_SESSION['ai_draft_data'];
        if ($draft['entity_type'] !== 'hotel') {
            return;
        }

        $fields = $draft['fields'] ?? [];

        if ($hotel === null) $hotel = [];
        foreach ($fields as $key => $val) {
            $hotel[$key] = $val;
        }

        // Room arrays might need special parsing depending on schema, but basic mapping works for now.
    }

    public function handleDelete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$this->validCsrf()) {
            http_response_code(405);
            header('Location: admin_hotels.php?error=invalid_request');
            exit;
        }
        $stmt = $this->pdo->prepare('DELETE FROM hotels WHERE id = ?');
        $stmt->execute([(int)$id]);
        header('Location: admin_hotels.php?msg=deleted');
        exit;
    }

    private function processSave($id, &$errors)
    {
        if (!$this->validCsrf()) {
            $errors['_form'] = 'Your session expired. Refresh the page and try again.';
            return false;
        }

        $name = trim($_POST['name'] ?? '');
        $type = $_POST['type'] ?? 'hotel';
        $tier = $_POST['tier'] ?? 'gold';
        $latitude = trim($_POST['latitude'] ?? '');
        $longitude = trim($_POST['longitude'] ?? '');
        $websiteInput = trim($_POST['website_url'] ?? '');
        $website = ExternalUrlHelper::normalize($websiteInput);
        $status = $_POST['publication_status'] ?? 'draft';
        $submitAction = $_POST['submit_action'] ?? 'update';
        if ($submitAction === 'draft') $status = 'draft';
        if ($submitAction === 'publish') $status = 'published';

        if ($name === '') $errors['name'] = 'Enter the hotel name.';
        if (!in_array($type, ['hotel','villa','lodge','resort','restaurant','guesthouse','other'], true)) $errors['type'] = 'Choose a valid hotel type.';
        if (!in_array($tier, ['premium','gold','silver'], true)) $errors['tier'] = 'Choose a valid tier.';
        if (!in_array($status, ['draft','published','archived'], true)) $errors['publication_status'] = 'Choose a valid publication status.';
        if ($status === 'published') {
            if (trim($_POST['location_name'] ?? '') === '') $errors['location_name'] = 'Enter a location before publishing.';
            if (trim($_POST['short_description'] ?? '') === '') $errors['short_description'] = 'Enter a short description before publishing.';
            if (trim($_POST['full_description'] ?? '') === '') $errors['full_description'] = 'Enter a full description before publishing.';
            if (trim($_POST['existing_main_image'] ?? '') === '' && empty($_FILES['main_image_file']['name'])) $errors['main_image_file'] = 'Add a cover image before publishing.';
        }
        if ($websiteInput !== '' && $website === null) $errors['website_url'] = 'Enter a valid website address using http:// or https://.';
        if ($latitude !== '' && (!is_numeric($latitude) || $latitude < -90 || $latitude > 90)) $errors['latitude'] = 'Latitude must be between -90 and 90.';
        if ($longitude !== '' && (!is_numeric($longitude) || $longitude < -180 || $longitude > 180)) $errors['longitude'] = 'Longitude must be between -180 and 180.';
        foreach (['check_in_time' => 'check-in', 'check_out_time' => 'check-out'] as $field => $label) {
            $time = trim($_POST[$field] ?? '');
            if ($time !== '' && !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time)) $errors[$field] = "Enter a valid $label time.";
        }

        $rooms = $_POST['rooms'] ?? [];
        if (!is_array($rooms)) $rooms = [];
        foreach ($rooms as $index => $room) {
            if (trim($room['room_name'] ?? '') === '') $errors["rooms.$index.room_name"] = 'Enter a room name.';
            if (($room['price_per_night'] ?? '') !== '' && (!is_numeric($room['price_per_night']) || (float)$room['price_per_night'] < 0)) $errors["rooms.$index.price_per_night"] = 'Price cannot be negative.';
            foreach (['capacity_adults','capacity_children','max_occupancy','bed_count','rooms_available'] as $numberField) {
                $value = $room[$numberField] ?? '';
                if ($value !== '' && (filter_var($value, FILTER_VALIDATE_INT) === false || (int)$value < 0)) $errors["rooms.$index.$numberField"] = 'Enter a whole number of zero or more.';
            }
        }
        if ($errors) return false;

        $existing = $id ? $this->tourBLL->getHotelById($id) : null;
        $mainImage = trim($_POST['existing_main_image'] ?? '');
        try {
            if (!empty($_FILES['main_image_file']['name'])) $mainImage = $this->storeImage($_FILES['main_image_file']);
        } catch (RuntimeException $e) {
            $errors['main_image_file'] = $e->getMessage();
            return false;
        }

        $gallery = $this->listArray($_POST['existing_gallery_images'] ?? []);
        if (!empty($_FILES['gallery_files']['name']) && is_array($_FILES['gallery_files']['name'])) {
            foreach ($_FILES['gallery_files']['name'] as $i => $filename) {
                if ($filename === '') continue;
                try { $gallery[] = $this->storeImage($this->fileAt($_FILES['gallery_files'], $i)); }
                catch (RuntimeException $e) { $errors['gallery_files'] = $e->getMessage(); }
            }
        }
        if ($errors) return false;
        $gallery = array_values(array_unique($gallery));

        $slugInput = trim($_POST['slug'] ?? '');
        $slug = $slugInput !== '' ? $this->slugify($slugInput) : $this->slugify($name);
        $bestFor = $this->listArray($_POST['best_for'] ?? []);
        $amenities = $this->listArray($_POST['amenities'] ?? []);
        $highlights = $this->listArray($_POST['detail_highlights'] ?? []);
        $quickFacts = $this->cleanRows($_POST['quick_facts'] ?? [], ['icon','label','value','description']);
        $dining = $this->cleanRows($_POST['dining'] ?? [], ['title','type','description','cuisine','hours','image','url','points']);
        $mapPoints = $this->cleanRows($_POST['map_points'] ?? [], ['label','distance']);
        $policies = $this->cleanRows($_POST['policies'] ?? [], ['label','description']);
        $reviews = $this->cleanRows($_POST['reviews'] ?? [], ['name','country','rating','comment','stay_date','image','published']);
        $certifications = $this->cleanRows($_POST['certifications'] ?? [], ['name','organization','number','issue_date','expiry_date','file','url']);
        $galleryAlts = [];
        foreach ($_POST['gallery_alt'] ?? [] as $path => $alt) $galleryAlts[(string)$path] = trim((string)$alt);

        $columns = [
            'name' => $name, 'slug' => $slug, 'type' => $type, 'tier' => $tier,
            'badge_label' => trim($_POST['badge_label'] ?? ''), 'location_name' => trim($_POST['location_name'] ?? ''),
            'address' => trim($_POST['address'] ?? ''), 'city' => trim($_POST['city'] ?? ''), 'country' => trim($_POST['country'] ?? 'Sri Lanka'),
            'best_for' => implode(', ', $bestFor), 'distance_note' => trim($_POST['distance_note'] ?? ''),
            'check_in_time' => trim($_POST['check_in_time'] ?? ''), 'check_out_time' => trim($_POST['check_out_time'] ?? ''),
            'meal_plan' => trim($_POST['meal_plan'] ?? ''), 'cancellation_policy' => trim($_POST['cancellation_policy'] ?? ''),
            'latitude' => $latitude === '' ? null : $latitude, 'longitude' => $longitude === '' ? null : $longitude,
            'short_description' => trim(strip_tags($_POST['short_description'] ?? '')), 'full_description' => $this->sanitizeRichText($_POST['full_description'] ?? ''),
            'website_url' => $website ?? '', 'contact_email' => trim($_POST['contact_email'] ?? ''), 'contact_phone' => trim($_POST['contact_phone'] ?? ''),
            'is_active' => isset($_POST['is_active']) ? 1 : 0, 'publication_status' => $status, 'main_image' => $mainImage,
            'gallery_images' => $this->encode($gallery), 'gallery_alt_json' => $this->encode($galleryAlts),
            'amenities' => $this->encode($amenities), 'detail_highlights' => $this->encode($highlights), 'quick_facts' => $this->encode($quickFacts),
            'dining_json' => $this->encode($dining), 'map_points_json' => $this->encode($mapPoints), 'policies_json' => $this->encode($policies),
            'reviews_json' => $this->encode($reviews), 'certifications_json' => $this->encode($certifications)
        ];

        try {
            $this->pdo->beginTransaction();
            if ($id) {
                $sets = implode(', ', array_map(function ($key) { return "$key = :$key"; }, array_keys($columns)));
                $columns['id'] = $id;
                $this->pdo->prepare("UPDATE hotels SET $sets WHERE id = :id")->execute($columns);
                $hotelId = $id;
            } else {
                $names = implode(', ', array_keys($columns));
                $params = ':' . implode(', :', array_keys($columns));
                $this->pdo->prepare("INSERT INTO hotels ($names) VALUES ($params)")->execute($columns);
                $hotelId = (int)$this->pdo->lastInsertId();
            }
            $this->saveRooms($hotelId, $rooms);
            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            error_log('Hotel save failed: ' . $e->getMessage());
            $errors['_form'] = 'The hotel could not be saved. Your entries are still here; please try again.';
            return false;
        }

        if ($existing) {
            $removed = array_diff($existing['gallery_images'] ?? [], $gallery);
            if (!empty($existing['main_image']) && $existing['main_image'] !== $mainImage) $removed[] = $existing['main_image'];
            foreach ($removed as $path) $this->deleteManagedImage($path);
        }
        return $hotelId;
    }

    private function saveRooms($hotelId, $rooms)
    {
        $existingStmt = $this->pdo->prepare('SELECT id FROM hotel_rooms WHERE hotel_id = ?');
        $existingStmt->execute([$hotelId]);
        $existingIds = array_map('intval', $existingStmt->fetchAll(PDO::FETCH_COLUMN));
        $submittedIds = [];
        foreach ($rooms as $order => $room) {
            $roomId = !empty($room['id']) ? (int)$room['id'] : null;
            $mainImage = trim($room['main_image'] ?? '');
            if (!empty($_FILES['room_files']['name'][$order])) $mainImage = $this->storeImage($this->fileAt($_FILES['room_files'], $order));
            $row = [
                'hotel_id' => $hotelId, 'room_name' => trim($room['room_name'] ?? ''), 'room_type' => trim($room['room_type'] ?? ''),
                'tier' => in_array($room['tier'] ?? '', ['premium','gold','silver','standard'], true) ? $room['tier'] : 'standard',
                'capacity_adults' => (int)($room['capacity_adults'] ?? 2), 'capacity_children' => (int)($room['capacity_children'] ?? 0),
                'max_occupancy' => (int)($room['max_occupancy'] ?? ((int)($room['capacity_adults'] ?? 2) + (int)($room['capacity_children'] ?? 0))),
                'bed_count' => (int)($room['bed_count'] ?? 1), 'bed_types' => trim($room['bed_types'] ?? ''), 'rooms_available' => (int)($room['rooms_available'] ?? 1),
                'price_per_night' => (float)($room['price_per_night'] ?? 0), 'short_description' => trim($room['short_description'] ?? ''),
                'full_description' => trim($room['full_description'] ?? ''), 'main_image' => $mainImage,
                'gallery_images' => $this->encode($this->listArray($room['gallery_images'] ?? [])),
                'amenities' => $this->encode($this->listArray($room['amenities'] ?? [])),
                'facilities_json' => $this->encode($this->listArray($room['amenities'] ?? [])),
                'details_json' => $this->encode($this->cleanRows($room['details'] ?? [], ['label','value'])),
                'is_active' => isset($room['is_active']) ? 1 : 0, 'sort_order' => (int)$order
            ];
            if ($roomId && in_array($roomId, $existingIds, true)) {
                $sets = implode(', ', array_map(function ($key) { return "$key = :$key"; }, array_keys($row)));
                $row['id'] = $roomId;
                $this->pdo->prepare("UPDATE hotel_rooms SET $sets WHERE id = :id")->execute($row);
                $submittedIds[] = $roomId;
            } else {
                $names = implode(', ', array_keys($row));
                $params = ':' . implode(', :', array_keys($row));
                $this->pdo->prepare("INSERT INTO hotel_rooms ($names) VALUES ($params)")->execute($row);
                $submittedIds[] = (int)$this->pdo->lastInsertId();
            }
        }
        $remove = array_diff($existingIds, $submittedIds);
        if ($remove) {
            $marks = implode(',', array_fill(0, count($remove), '?'));
            $referencedStmt = $this->pdo->prepare(
                "SELECT DISTINCT room_id FROM tour_hotel_options
                 WHERE room_id IN ($marks)"
            );
            $referencedStmt->execute(array_values($remove));
            $referenced = array_map('intval', $referencedStmt->fetchAll(PDO::FETCH_COLUMN));
            $unreferenced = array_values(array_diff($remove, $referenced));

            // Keep referenced room IDs stable so existing tours can show the
            // choice as unavailable instead of silently losing it.
            if ($referenced) {
                $refMarks = implode(',', array_fill(0, count($referenced), '?'));
                $this->pdo->prepare(
                    "UPDATE hotel_rooms SET is_active = 0, rooms_available = 0
                     WHERE hotel_id = ? AND id IN ($refMarks)"
                )->execute(array_merge([$hotelId], $referenced));
            }
            if ($unreferenced) {
                $deleteMarks = implode(',', array_fill(0, count($unreferenced), '?'));
                $this->pdo->prepare(
                    "DELETE FROM hotel_rooms WHERE hotel_id = ? AND id IN ($deleteMarks)"
                )->execute(array_merge([$hotelId], $unreferenced));
            }
        }
    }

    private function postedHotel()
    {
        $hotel = $_POST;
        $hotel['id'] = $_GET['id'] ?? null;
        $hotel['is_active'] = isset($_POST['is_active']);
        $hotel['best_for'] = $this->listArray($_POST['best_for'] ?? []);
        $hotel['amenities'] = $this->listArray($_POST['amenities'] ?? []);
        $hotel['detail_highlights'] = $this->listArray($_POST['detail_highlights'] ?? []);
        $hotel['quick_facts'] = $_POST['quick_facts'] ?? [];
        $hotel['dining_json'] = $_POST['dining'] ?? [];
        $hotel['map_points_json'] = $_POST['map_points'] ?? [];
        $hotel['policies_json'] = $_POST['policies'] ?? [];
        $hotel['reviews_json'] = $_POST['reviews'] ?? [];
        $hotel['certifications_json'] = $_POST['certifications'] ?? [];
        $hotel['gallery_images'] = $this->listArray($_POST['existing_gallery_images'] ?? []);
        return $hotel;
    }

    private function postedRooms() { return is_array($_POST['rooms'] ?? null) ? $_POST['rooms'] : []; }
    private function validCsrf() { return isset($_SESSION['csrf_token'], $_POST['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string)$_POST['csrf_token']); }
    private function slugify($value) { return trim(strtolower(preg_replace('/[^A-Za-z0-9]+/', '-', $value)), '-'); }

    private function listArray($value)
    {
        if (!is_array($value)) $value = preg_split('/\r\n|\r|\n|,/', (string)$value);
        return array_values(array_filter(array_map(function ($item) { return trim((string)$item); }, $value), function ($item) { return $item !== ''; }));
    }

    private function cleanRows($rows, $keys)
    {
        if (!is_array($rows)) return [];
        $clean = [];
        foreach ($rows as $row) {
            if (!is_array($row)) continue;
            $entry = [];
            $hasValue = false;
            foreach ($keys as $key) {
                $value = $row[$key] ?? '';
                if (is_array($value)) $value = implode(', ', $this->listArray($value));
                $entry[$key] = trim((string)$value);
                if ($entry[$key] !== '') $hasValue = true;
            }
            if ($hasValue) $clean[] = $entry;
        }
        return $clean;
    }

    private function encode($value)
    {
        $json = json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($json === false) throw new RuntimeException('Structured content could not be saved.');
        return $json;
    }

    private function sanitizeRichText($value)
    {
        $clean = strip_tags(trim((string)$value), '<p><strong><em><ul><ol><li><br><a>');
        return preg_replace_callback('/<(\/?)(p|strong|em|ul|ol|li|br|a)\b([^>]*)>/i', function ($match) {
            $tag = strtolower($match[2]);
            if ($tag === 'a' && $match[1] === '') {
                preg_match('/href\s*=\s*["\']([^"\']+)["\']/i', $match[3], $href);
                $url = $href[1] ?? '';
                return filter_var($url, FILTER_VALIDATE_URL) && preg_match('/^https?:\/\//i', $url) ? '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener">' : '<a>';
            }
            return '<' . $match[1] . $tag . '>';
        }, $clean);
    }

    private function fileAt($files, $index)
    {
        return ['name' => $files['name'][$index] ?? '', 'type' => $files['type'][$index] ?? '', 'tmp_name' => $files['tmp_name'][$index] ?? '', 'error' => $files['error'][$index] ?? UPLOAD_ERR_NO_FILE, 'size' => $files['size'][$index] ?? 0];
    }

    private function storeImage($file)
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) throw new RuntimeException('An image could not be uploaded. Please choose it again.');
        if (($file['size'] ?? 0) > self::MAX_IMAGE_BYTES) throw new RuntimeException('Images must be 8 MB or smaller.');
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($extensions[$mime])) throw new RuntimeException('Use a JPG, PNG, or WEBP image.');
        if (@getimagesize($file['tmp_name']) === false) throw new RuntimeException('The selected file is not a valid image.');
        $dir = dirname(__DIR__) . '/assets/images/hotels/';
        if (!is_dir($dir) && !mkdir($dir, 0755, true)) throw new RuntimeException('The image folder is unavailable.');
        $name = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
        if (!move_uploaded_file($file['tmp_name'], $dir . $name)) throw new RuntimeException('The image could not be stored.');
        return 'assets/images/hotels/' . $name;
    }

    private function deleteManagedImage($path)
    {
        $normalized = str_replace('\\', '/', (string)$path);
        if (strpos($normalized, 'assets/images/hotels/') !== 0) return;
        $base = realpath(dirname(__DIR__) . '/assets/images/hotels');
        $file = realpath(dirname(__DIR__) . '/' . $normalized);
        if ($base && $file && strpos($file, $base . DIRECTORY_SEPARATOR) === 0 && is_file($file)) @unlink($file);
    }
}
