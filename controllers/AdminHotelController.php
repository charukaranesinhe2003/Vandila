<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../dal/TourDAL.php';
require_once __DIR__ . '/../bll/TourBLL.php';

class AdminHotelController {
    private $tourBLL;

    public function __construct() {
        global $pdo;
        $tourDAL = new TourDAL($pdo);
        $this->tourBLL = new TourBLL($tourDAL);
    }

    public function handleList() {
        $hotels = $this->tourBLL->getAllHotels();
        require_once __DIR__ . '/../views/admin/hotels.php';
    }

    public function handleCreate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processSave();
            header("Location: admin_hotels.php?msg=created");
            exit;
        }
        $hotel = null;
        require_once __DIR__ . '/../views/admin/hotel_form.php';
    }

    public function handleEdit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processSave($id);
            header("Location: admin_hotels.php?msg=updated");
            exit;
        }
        $hotel = $this->tourBLL->getHotelById($id);
        if (!$hotel) {
            header("Location: admin_hotels.php?error=notfound");
            exit;
        }
        $hotel_rooms = $this->tourBLL->getHotelRooms($id);
        require_once __DIR__ . '/../views/admin/hotel_form.php';
    }

    public function handleDelete($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            global $pdo;
            $stmt = $pdo->prepare("DELETE FROM hotels WHERE id = ?");
            $stmt->execute([$id]);
            header("Location: admin_hotels.php?msg=deleted");
            exit;
        }
    }

    private function processSave($id = null) {
        global $pdo;
        $name = $_POST['name'] ?? '';
        $slug = $_POST['slug'] ?? strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        $type = $_POST['type'] ?? 'hotel';
        $tier = $_POST['tier'] ?? 'gold';
        $location_name = $_POST['location_name'] ?? '';
        $latitude = $_POST['latitude'] ?: null;
        $longitude = $_POST['longitude'] ?: null;
        $short_description = $_POST['short_description'] ?? '';
        $full_description = $_POST['full_description'] ?? '';
        $website_url = $_POST['website_url'] ?? '';
        $contact_email = $_POST['contact_email'] ?? '';
        $contact_phone = $_POST['contact_phone'] ?? '';
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        $amenities = isset($_POST['amenities']) && is_array($_POST['amenities']) ? json_encode(array_values(array_filter($_POST['amenities']))) : '[]';

        $main_image = $_POST['existing_main_image'] ?? '';
        if (isset($_FILES['main_image_file']) && $_FILES['main_image_file']['error'] == UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../assets/images/hotels/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $filename = time() . '_' . basename($_FILES['main_image_file']['name']);
            if (move_uploaded_file($_FILES['main_image_file']['tmp_name'], $uploadDir . $filename)) {
                $main_image = 'assets/images/hotels/' . $filename;
            }
        }

        $gallery_images = $_POST['existing_gallery_images'] ?? [];
        if (isset($_FILES['gallery_files'])) {
            $uploadDir = __DIR__ . '/../assets/images/hotels/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            for ($i = 0; $i < count($_FILES['gallery_files']['name']); $i++) {
                if ($_FILES['gallery_files']['error'][$i] == UPLOAD_ERR_OK) {
                    $filename = time() . '_' . $i . '_' . basename($_FILES['gallery_files']['name'][$i]);
                    if (move_uploaded_file($_FILES['gallery_files']['tmp_name'][$i], $uploadDir . $filename)) {
                        $gallery_images[] = 'assets/images/hotels/' . $filename;
                    }
                }
            }
        }
        $gallery_json = json_encode($gallery_images);

        if ($id) {
            $sql = "UPDATE hotels SET name=?, slug=?, type=?, tier=?, location_name=?, latitude=?, longitude=?, short_description=?, full_description=?, website_url=?, contact_email=?, contact_phone=?, is_active=?, main_image=?, gallery_images=?, amenities=? WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $slug, $type, $tier, $location_name, $latitude, $longitude, $short_description, $full_description, $website_url, $contact_email, $contact_phone, $is_active, $main_image, $gallery_json, $amenities, $id]);
            $hotel_id = $id;
        } else {
            $sql = "INSERT INTO hotels (name, slug, type, tier, location_name, latitude, longitude, short_description, full_description, website_url, contact_email, contact_phone, is_active, main_image, gallery_images, amenities) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $slug, $type, $tier, $location_name, $latitude, $longitude, $short_description, $full_description, $website_url, $contact_email, $contact_phone, $is_active, $main_image, $gallery_json, $amenities]);
            $hotel_id = $pdo->lastInsertId();
        }

        // Process dynamic rooms
        if (isset($_POST['rooms']) && is_array($_POST['rooms'])) {
            // Delete existing rooms
            $pdo->prepare("DELETE FROM hotel_rooms WHERE hotel_id = ?")->execute([$hotel_id]);
            
            $roomStmt = $pdo->prepare("INSERT INTO hotel_rooms (hotel_id, room_name, room_type, tier, capacity_adults, capacity_children, price_per_night, short_description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            
            foreach ($_POST['rooms'] as $room) {
                if (empty(trim($room['room_name'] ?? ''))) continue;
                
                $roomStmt->execute([
                    $hotel_id,
                    trim($room['room_name']),
                    trim($room['room_type'] ?? ''),
                    $room['tier'] ?? 'standard',
                    (int)($room['capacity_adults'] ?? 2),
                    (int)($room['capacity_children'] ?? 0),
                    (float)($room['price_per_night'] ?? 0.0),
                    trim($room['short_description'] ?? '')
                ]);
            }
        }
    }
}
