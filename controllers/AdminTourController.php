<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../dal/TourDAL.php';
require_once __DIR__ . '/../dal/TourCategoryDAL.php';
require_once __DIR__ . '/../bll/TourBLL.php';

class AdminTourController {
    private $tourBLL;
    private $tourDAL;
    private $categoryDAL;

    public function __construct() {
        global $pdo;
        $this->tourDAL = new TourDAL($pdo);
        $this->categoryDAL = new TourCategoryDAL($pdo);
        $this->tourBLL = new TourBLL($this->tourDAL);
    }

    public function handleList() {
        // Fetch all tours for the admin panel, passing 0 as limit to fetch all
        $tours = $this->tourBLL->getAllTours('', '', '', '', '', null, 0, 0, true);
        require_once __DIR__ . '/../views/admin/tours.php';
    }

    public function handleCreate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $saved = $this->processSave();
            header("Location: admin_tours.php?" . ($saved ? 'msg=created' : 'error=save_failed'));
            exit;
        }
        $tour = null; // null means new
        $tour_destination_ids = [];
        $tour_places = [];
        $tour_hotel_options = [];
        $hotelCatalogError = '';
        try {
            $hotelRoomCatalog = $this->tourBLL->getHotelRoomCatalog();
        } catch (Throwable $e) {
            error_log('Hotel room catalog load failed: ' . $e->getMessage());
            $hotelRoomCatalog = [];
            $hotelCatalogError = 'Hotels and rooms could not be loaded. Please refresh the page and try again.';
        }
        global $pdo;
        $allGlobalPlaces = $pdo->query("SELECT id, name, type FROM places WHERE is_active = 1 ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $tourCategories = $this->categoryDAL->getAll();
        
        $this->applyAiDraftData($tour, $tour_destination_ids, $tour_places, $tour_hotel_options);

        require_once __DIR__ . '/../views/admin/tour_form.php';
    }

    public function handleEdit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $saved = $this->processSave($id);
            header("Location: admin_tours.php?" . ($saved ? 'msg=updated' : 'action=edit&id=' . (int)$id . '&error=save_failed'));
            exit;
        }
        $tour = $this->tourBLL->getTourById($id);
        if (!$tour) {
            header("Location: admin_tours.php?error=notfound");
            exit;
        }
        
        global $pdo;
        // Fetch selected destinations
        $stmt = $pdo->prepare("SELECT destination_id FROM tour_destinations_link WHERE tour_id = ? ORDER BY sort_order ASC");
        $stmt->execute([$id]);
        $tour_destination_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

        // Fetch tour places
        $tour_places = $this->tourBLL->getTourPlaces($id);

        // Fetch tour hotel options
        $tour_hotel_options = $this->tourBLL->getTourHotelOptions($id);
        
        $hotelCatalogError = '';
        try {
            $hotelRoomCatalog = $this->tourBLL->getHotelRoomCatalog();
        } catch (Throwable $e) {
            error_log('Hotel room catalog load failed: ' . $e->getMessage());
            $hotelRoomCatalog = [];
            $hotelCatalogError = 'Hotels and rooms could not be loaded. Please refresh the page and try again.';
        }
        $allGlobalPlaces = $pdo->query("SELECT id, name, type FROM places WHERE is_active = 1 ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
        $tourCategories = $this->categoryDAL->getAll();
        
        $this->applyAiDraftData($tour, $tour_destination_ids, $tour_places, $tour_hotel_options);
        
        require_once __DIR__ . '/../views/admin/tour_form.php';
    }

    public function handleDelete($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            global $pdo;
            $stmt = $pdo->prepare("DELETE FROM tours WHERE id = ?");
            $stmt->execute([$id]);
            header("Location: admin_tours.php?msg=deleted");
            exit;
        }
    }

    private function applyAiDraftData(&$tour, &$tour_destination_ids, &$tour_places, &$tour_hotel_options) {
        if (!isset($_GET['from_ai']) || empty($_SESSION['ai_draft_data'])) {
            return;
        }

        $draft = $_SESSION['ai_draft_data'];
        if ($draft['entity_type'] !== 'tour') {
            return;
        }

        $fields = $draft['fields'] ?? [];

        // Map basic and JSON array fields
        if ($tour === null) $tour = [];
        foreach ($fields as $key => $val) {
            if ($key !== 'destination_names' && $key !== 'route_places') {
                $tour[$key] = $val;
            }
        }

        // Map destination names to IDs
        if (!empty($fields['destination_names'])) {
            global $pdo;
            $names = array_map('trim', explode(',', $fields['destination_names']));
            $tour_destination_ids = [];
            foreach ($names as $name) {
                if (empty($name)) continue;
                $stmt = $pdo->prepare("SELECT id FROM destinations WHERE name LIKE ? LIMIT 1");
                $stmt->execute(['%' . $name . '%']);
                $id = $stmt->fetchColumn();
                if ($id) {
                    $tour_destination_ids[] = $id;
                }
            }
        }

        // Map route places
        if (!empty($fields['route_places']) && is_array($fields['route_places'])) {
            global $pdo;
            $tour_places = [];
            foreach ($fields['route_places'] as $rp) {
                $placeName = $rp['place_name'] ?? '';
                if (empty($placeName)) continue;
                
                $placeObj = [
                    'place_name' => $placeName,
                    'place_type' => $rp['place_type'] ?? 'visit',
                    'nights' => $rp['nights'] ?? 0,
                    'place_id' => null,
                    'id' => 'draft_' . uniqid() // mock ID for UI
                ];

                // Attempt to match place_id
                $stmt = $pdo->prepare("SELECT id FROM places WHERE name LIKE ? LIMIT 1");
                $stmt->execute(['%' . $placeName . '%']);
                $pid = $stmt->fetchColumn();
                if ($pid) {
                    $placeObj['place_id'] = $pid;
                }

                $tour_places[] = $placeObj;
            }
        }

        // Clear draft so it doesn't persist forever, unless we want them to refresh. 
        // We'll leave it for now in case they refresh the page by accident, 
        // it will get overwritten on next AI import anyway.
    }

    private function processSave($id = null) {
        global $pdo;
        if (
            empty($_SESSION['csrf_token']) ||
            empty($_POST['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], (string)$_POST['csrf_token'])
        ) {
            error_log('Tour save rejected: invalid CSRF token.');
            return false;
        }
        $existingTour = $id ? $this->tourBLL->getTourById($id) : null;
        
        $title = $_POST['title'] ?? '';
        $subtitle = $_POST['subtitle'] ?? '';
        $location = $_POST['location'] ?? '';
        $default_pickup_location = $_POST['default_pickup_location'] ?? '';
        $price = $_POST['price'] ?? 0;
        $child_price_same_as_adult = isset($_POST['child_price_same_as_adult']) ? 1 : 0;
        $child_price = $child_price_same_as_adult ? $price : ($_POST['child_price'] ?? $price);
        $special_offer = $_POST['special_offer'] ?? '';
        $group_size = $_POST['group_size'] ?? '';
        $start_end_location = $_POST['start_end_location'] ?? '';
        $transport = $_POST['transport'] ?? '';
        $best_time_to_visit = $_POST['best_time_to_visit'] ?? '';
        $duration = $_POST['duration'] ?? '';
        $nights = $_POST['nights'] ?? '';
        $overview = $_POST['overview'] ?? '';
        $category_id = (int)($_POST['category_id'] ?? 0);
        $selectedCategory = $category_id > 0 ? $this->categoryDAL->getById($category_id) : null;
        $category = $selectedCategory['name'] ?? '';
        $tour_type = $_POST['tour_type'] ?? '';
        $badge_label = $_POST['badge_label'] ?? '';
        $is_popular = isset($_POST['is_popular']) ? 1 : 0;
        $is_best_seller = isset($_POST['is_best_seller']) ? 1 : 0;

        // JSON fields processing
        $highlights = isset($_POST['highlights']) && is_array($_POST['highlights']) ? json_encode(array_values(array_filter($_POST['highlights']))) : '[]';
        $inclusions = isset($_POST['inclusions']) && is_array($_POST['inclusions']) ? json_encode(array_values(array_filter($_POST['inclusions']))) : '[]';
        $exclusions = isset($_POST['exclusions']) && is_array($_POST['exclusions']) ? json_encode(array_values(array_filter($_POST['exclusions']))) : '[]';
        $important_info = isset($_POST['important_info']) && is_array($_POST['important_info']) ? json_encode(array_values(array_filter($_POST['important_info']))) : '[]';
        $fixed_dates = isset($_POST['fixed_dates']) && is_array($_POST['fixed_dates']) ? json_encode(array_values(array_filter($_POST['fixed_dates']))) : '[]';

        // Itinerary processing
        $itinerary = [];
        if (isset($_POST['itinerary_title']) && is_array($_POST['itinerary_title'])) {
            for ($i = 0; $i < count($_POST['itinerary_title']); $i++) {
                if (!empty($_POST['itinerary_title'][$i])) {
                    $existingDay = is_array($existingTour['itinerary'][$i] ?? null) ? $existingTour['itinerary'][$i] : [];
                    $itinerary[] = array_merge($existingDay, [
                        'day' => ($i + 1),
                        'title' => $_POST['itinerary_title'][$i],
                        'description' => $_POST['itinerary_desc'][$i] ?? ''
                    ]);
                }
            }
        }
        $itinerary_json = json_encode($itinerary);
        
        // Gallery Images processing (from URLs)
        $gallery_images = [];
        if (isset($_POST['gallery_urls']) && is_array($_POST['gallery_urls'])) {
            foreach ($_POST['gallery_urls'] as $url) {
                if (!empty($url)) {
                    $gallery_images[] = $url;
                }
            }
        }

        // Handle cover image upload
        $cover_image = $_POST['cover_image_url'] ?? '';
        if (isset($_FILES['cover_image_file']) && $_FILES['cover_image_file']['error'] == UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../assets/images/tours/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $filename = time() . '_' . basename($_FILES['cover_image_file']['name']);
            $targetPath = $uploadDir . $filename;
            if (move_uploaded_file($_FILES['cover_image_file']['tmp_name'], $targetPath)) {
                $cover_image = 'assets/images/tours/' . $filename;
            }
        }

        // Handle gallery image uploads
        if (isset($_FILES['gallery_files'])) {
            $uploadDir = __DIR__ . '/../assets/images/tours/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $fileCount = count($_FILES['gallery_files']['name']);
            for ($i = 0; $i < $fileCount; $i++) {
                if ($_FILES['gallery_files']['error'][$i] == UPLOAD_ERR_OK) {
                    $filename = time() . '_' . $i . '_' . basename($_FILES['gallery_files']['name'][$i]);
                    $targetPath = $uploadDir . $filename;
                    if (move_uploaded_file($_FILES['gallery_files']['tmp_name'][$i], $targetPath)) {
                        $gallery_images[] = 'assets/images/tours/' . $filename;
                    }
                }
            }
        }
        
        $gallery_json = json_encode($gallery_images);

        // Retain existing images if not updated and we are editing
        try {
            $pdo->beginTransaction();

        if ($id) {
            // Handle Cover Image
            $remove_cover = isset($_POST['remove_cover']) && $_POST['remove_cover'] == '1';
            if ($remove_cover) {
                $cover_image = ''; // Explicitly remove
            } else if (empty($cover_image) && empty($_FILES['cover_image_file']['name'])) {
                $cover_image = $existingTour['cover_image']; // Keep existing if not removing and not uploading new
            }

            // Handle Gallery Images
            $kept_gallery_images = $_POST['existing_gallery_images'] ?? [];
            if (!empty($gallery_images) || !empty($kept_gallery_images) || isset($_POST['existing_gallery_images'])) {
                // If they submitted existing_gallery_images (even if empty, meaning they removed all), 
                // we merge the kept ones with any newly uploaded ones.
                $gallery_images = array_merge($kept_gallery_images, $gallery_images);
                $gallery_json = json_encode($gallery_images);
            } else {
                // Fallback: if existing_gallery_images wasn't in POST at all (maybe form error), keep original
                $gallery_json = json_encode($existingTour['gallery_images'] ?? []);
            }
        }

        if ($id) {
            // Update
            $sql = "UPDATE tours SET 
                title=?, subtitle=?, location=?, default_pickup_location=?, price=?, child_price=?, child_price_same_as_adult=?, special_offer=?, group_size=?,
                start_end_location=?, transport=?, best_time_to_visit=?, duration=?, nights=?, overview=?, category=?, category_id=?, tour_type=?, badge_label=?, is_popular=?, is_best_seller=?, 
                cover_image=?, gallery_images=?, highlights=?, itinerary=?, inclusions=?, exclusions=?, important_info=?, fixed_dates=?
                WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $title, $subtitle, $location, $default_pickup_location, $price, $child_price, $child_price_same_as_adult, $special_offer, $group_size,
                $start_end_location, $transport, $best_time_to_visit, $duration, $nights, $overview, $category, $category_id ?: null, $tour_type, $badge_label, $is_popular, $is_best_seller,
                $cover_image, $gallery_json, $highlights, $itinerary_json, $inclusions, $exclusions, $important_info, $fixed_dates,
                $id
            ]);
            $tour_id = $id;
        } else {
            // Insert
            $sql = "INSERT INTO tours (
                title, subtitle, location, default_pickup_location, price, child_price, child_price_same_as_adult, special_offer, group_size,
                start_end_location, transport, best_time_to_visit, duration, nights, overview, category, category_id, tour_type, badge_label, is_popular, is_best_seller,
                cover_image, gallery_images, highlights, itinerary, inclusions, exclusions, important_info, fixed_dates
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $title, $subtitle, $location, $default_pickup_location, $price, $child_price, $child_price_same_as_adult, $special_offer, $group_size,
                $start_end_location, $transport, $best_time_to_visit, $duration, $nights, $overview, $category, $category_id ?: null, $tour_type, $badge_label, $is_popular, $is_best_seller,
                $cover_image, $gallery_json, $highlights, $itinerary_json, $inclusions, $exclusions, $important_info, $fixed_dates
            ]);
            $tour_id = $pdo->lastInsertId();
        }

        // Process Destinations Link
        $pdo->prepare("DELETE FROM tour_destinations_link WHERE tour_id = ?")->execute([$tour_id]);
        if (isset($_POST['destination_ids']) && is_array($_POST['destination_ids'])) {
            $stmt = $pdo->prepare("INSERT INTO tour_destinations_link (tour_id, destination_id, sort_order) VALUES (?, ?, ?)");
            foreach ($_POST['destination_ids'] as $index => $dest_id) {
                if (!empty($dest_id)) {
                    $stmt->execute([$tour_id, $dest_id, $index]);
                }
            }
        }

        // Process Tour Places & associated Hotels. Existing place and room
        // option IDs are updated in place so unrelated edits do not break links.
        $existingPlaceStmt = $pdo->prepare("SELECT id FROM tour_places WHERE tour_id = ?");
        $existingPlaceStmt->execute([$tour_id]);
        $existingPlaceIds = array_map('intval', $existingPlaceStmt->fetchAll(PDO::FETCH_COLUMN));
        $submittedPlaceIds = [];

        $roomCatalog = [];
        foreach ($this->tourBLL->getHotelRoomCatalog() as $catalogHotel) {
            foreach ($catalogHotel['rooms'] as $catalogRoom) {
                $roomCatalog[(int)$catalogRoom['id']] = $catalogRoom;
            }
        }
        $existingRoomMetadata = [];
        if ($id) {
            $existingRoomMetaStmt = $pdo->prepare(
                "SELECT r.id, r.hotel_id, r.room_name, r.tier, h.name AS hotel_name, h.meal_plan
                 FROM tour_hotel_options o
                 JOIN hotel_rooms r ON r.id = o.room_id
                 JOIN hotels h ON h.id = o.hotel_id
                 WHERE o.tour_id = ?"
            );
            $existingRoomMetaStmt->execute([$tour_id]);
            foreach ($existingRoomMetaStmt->fetchAll(PDO::FETCH_ASSOC) as $roomMeta) {
                $existingRoomMetadata[(int)$roomMeta['id']] = $roomMeta;
            }
        }

        if (isset($_POST['places']) && is_array($_POST['places'])) {
            $insertPlaceStmt = $pdo->prepare("INSERT INTO tour_places (tour_id, destination_id, place_name, latitude, longitude, sort_order, place_type, nights, place_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $updatePlaceStmt = $pdo->prepare("UPDATE tour_places SET destination_id=?, place_name=?, latitude=?, longitude=?, sort_order=?, place_type=?, nights=?, place_id=?, is_active=1 WHERE id=? AND tour_id=?");
            $existingOptionStmt = $pdo->prepare("SELECT id, room_id FROM tour_hotel_options WHERE tour_id = ? AND tour_place_id = ?");
            $insertOptionStmt = $pdo->prepare("INSERT INTO tour_hotel_options (tour_id, tour_place_id, hotel_id, room_id, nights, meal_plan, option_label, tier, sort_order, is_default, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)");
            $updateOptionStmt = $pdo->prepare("UPDATE tour_hotel_options SET hotel_id=?, nights=?, meal_plan=?, option_label=?, tier=?, sort_order=?, is_default=?, is_active=1 WHERE id=? AND tour_id=? AND tour_place_id=?");
            
            foreach ($_POST['places'] as $index => $place) {
                if (!empty(trim($place['place_name'] ?? '')) || !empty($place['place_id'])) {
                    $ptype = $place['place_type'] ?? 'visit';
                    if ($ptype === 'global') $ptype = 'visit';
                    
                    $placeValues = [
                        empty($place['destination_id']) ? null : (int)$place['destination_id'],
                        trim($place['place_name'] ?? ''),
                        ($place['lat'] ?? '') === '' ? null : $place['lat'],
                        ($place['lng'] ?? '') === '' ? null : $place['lng'],
                        (int)$index,
                        $ptype,
                        max(0, (int)($place['nights'] ?? 1)),
                        !empty($place['place_id']) ? (int)$place['place_id'] : null,
                    ];
                    $submittedId = !empty($place['id']) ? (int)$place['id'] : 0;
                    if ($submittedId && in_array($submittedId, $existingPlaceIds, true)) {
                        $updatePlaceStmt->execute(array_merge($placeValues, [$submittedId, $tour_id]));
                        $place_id = $submittedId;
                    } else {
                        $insertPlaceStmt->execute(array_merge([$tour_id], $placeValues));
                        $place_id = (int)$pdo->lastInsertId();
                    }
                    $submittedPlaceIds[] = $place_id;
                    
                    $existingOptionStmt->execute([$tour_id, $place_id]);
                    $existingOptions = [];
                    foreach ($existingOptionStmt->fetchAll(PDO::FETCH_ASSOC) as $existingOption) {
                        $existingOptions[(int)$existingOption['room_id']] = (int)$existingOption['id'];
                    }
                    $submittedRoomIds = [];
                    $requestedRoomIds = (($place['place_type'] ?? '') === 'hotel' && is_array($place['room_ids'] ?? null))
                        ? array_values(array_unique(array_map('intval', $place['room_ids'])))
                        : [];
                    $requestedRoomIds = array_values(array_filter($requestedRoomIds, function ($roomId) use ($roomCatalog, $existingOptions) {
                        return isset($existingOptions[$roomId]) || (
                            isset($roomCatalog[$roomId]) &&
                            !empty($roomCatalog[$roomId]['is_active']) &&
                            (int)($roomCatalog[$roomId]['rooms_available'] ?? 0) > 0
                        );
                    }));
                    $defaultRoomId = (int)($place['default_room_id'] ?? 0);
                    if ($requestedRoomIds && !in_array($defaultRoomId, $requestedRoomIds, true)) $defaultRoomId = $requestedRoomIds[0];

                    foreach ($requestedRoomIds as $roomIndex => $roomId) {
                        // A previously selected disabled room is valid for
                        // preservation, but cannot be added to a new stay.
                        $roomMeta = $roomCatalog[$roomId] ?? ($existingRoomMetadata[$roomId] ?? null);
                        if (!$roomMeta || empty($roomMeta['hotel_id'])) continue;
                        $optionValues = [
                            (int)$roomMeta['hotel_id'],
                            max(0, (int)($place['nights'] ?? 1)),
                            $roomMeta['meal_plan'] ?? '',
                            ($roomMeta['hotel_name'] ?? 'Hotel') . ' - ' . ($roomMeta['room_name'] ?? 'Room'),
                            $roomMeta['tier'] ?? 'standard',
                            (int)$roomIndex,
                            $roomId === $defaultRoomId ? 1 : 0,
                        ];
                        if (isset($existingOptions[$roomId])) {
                            $updateOptionStmt->execute(array_merge($optionValues, [$existingOptions[$roomId], $tour_id, $place_id]));
                        } else {
                            $insertOptionStmt->execute(array_merge([$tour_id, $place_id], array_slice($optionValues, 0, 1), [$roomId], array_slice($optionValues, 1)));
                        }
                        $submittedRoomIds[] = $roomId;
                    }
                    $removedRoomIds = array_diff(array_keys($existingOptions), $submittedRoomIds);
                    if ($removedRoomIds) {
                        $marks = implode(',', array_fill(0, count($removedRoomIds), '?'));
                        $pdo->prepare("DELETE FROM tour_hotel_options WHERE tour_id=? AND tour_place_id=? AND room_id IN ($marks)")
                            ->execute(array_merge([$tour_id, $place_id], array_values($removedRoomIds)));
                    }
                }
            }
        }
        $removedPlaceIds = array_diff($existingPlaceIds, $submittedPlaceIds);
        if ($removedPlaceIds) {
            $marks = implode(',', array_fill(0, count($removedPlaceIds), '?'));
            $pdo->prepare("DELETE FROM tour_hotel_options WHERE tour_id=? AND tour_place_id IN ($marks)")
                ->execute(array_merge([$tour_id], array_values($removedPlaceIds)));
            $pdo->prepare("DELETE FROM tour_places WHERE tour_id=? AND id IN ($marks)")
                ->execute(array_merge([$tour_id], array_values($removedPlaceIds)));
        }

            $pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            error_log('Tour save failed: ' . $e->getMessage());
            return false;
        }
    }
}
