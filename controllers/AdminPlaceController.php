<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../dal/PlaceDAL.php';
require_once __DIR__ . '/../dal/DestinationDAL.php';

class AdminPlaceController {
    private $placeDAL;
    private $destDAL;

    public function __construct($pdo) {
        $this->placeDAL = new PlaceDAL($pdo);
        $this->destDAL = new DestinationDAL($pdo);
    }

    public function index() {
        $places = $this->placeDAL->getAllPlaces();
        require __DIR__ . '/../views/admin/admin_places.php';
    }

    public function create() {
        $allDestinations = $this->destDAL->getAllDestinations();
        $place = null;
        $this->applyAiDraftData($place);
        require __DIR__ . '/../views/admin/place_form.php';
    }

    public function edit($id) {
        $place = $this->placeDAL->getPlaceById($id);
        if (!$place) {
            header('Location: admin_places.php?msg=not_found');
            exit;
        }
        $allDestinations = $this->destDAL->getAllDestinations();
        $this->applyAiDraftData($place);
        require __DIR__ . '/../views/admin/place_form.php';
    }

    private function applyAiDraftData(&$place) {
        if (!isset($_GET['from_ai']) || empty($_SESSION['ai_draft_data'])) {
            return;
        }

        $draft = $_SESSION['ai_draft_data'];
        if ($draft['entity_type'] !== 'place' && $draft['entity_type'] !== 'activity') {
            return;
        }

        $fields = $draft['fields'] ?? [];

        if ($place === null) $place = [];
        foreach ($fields as $key => $val) {
            $place[$key] = is_array($val) ? json_encode($val) : $val;
        }
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'type' => $_POST['type'] ?? 'visit',
                'destination_id' => !empty($_POST['destination_id']) ? (int)$_POST['destination_id'] : null,
                'short_description' => trim($_POST['short_description'] ?? ''),
                'full_description' => trim($_POST['full_description'] ?? ''),
                'latitude' => !empty($_POST['latitude']) ? (float)$_POST['latitude'] : null,
                'longitude' => !empty($_POST['longitude']) ? (float)$_POST['longitude'] : null,
                'estimated_duration' => trim($_POST['estimated_duration'] ?? ''),
                'place_label' => trim($_POST['place_label'] ?? ''),
                'highlight_label' => trim($_POST['highlight_label'] ?? ''),
                'activities' => isset($_POST['activities']) && is_array($_POST['activities']) ? json_encode(array_values(array_filter(array_map('trim', $_POST['activities'])))) : '[]',
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];

            // Handle main image upload
            $data['main_image'] = $_POST['existing_main_image'] ?? '';
            if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../assets/images/places/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                $ext = pathinfo($_FILES['main_image']['name'], PATHINFO_EXTENSION);
                $filename = uniqid('place_') . '.' . $ext;
                if (move_uploaded_file($_FILES['main_image']['tmp_name'], $uploadDir . $filename)) {
                    $data['main_image'] = 'assets/images/places/' . $filename;
                }
            }

            // Handle gallery images
            $existingGallery = isset($_POST['existing_gallery_images']) ? $_POST['existing_gallery_images'] : [];
            $newGallery = [];
            
            if (isset($_FILES['gallery_images'])) {
                $uploadDir = __DIR__ . '/../assets/images/places/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                $files = $_FILES['gallery_images'];
                for ($i = 0; $i < count($files['name']); $i++) {
                    if ($files['error'][$i] === UPLOAD_ERR_OK) {
                        $ext = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
                        $filename = uniqid('gallery_') . '.' . $ext;
                        if (move_uploaded_file($files['tmp_name'][$i], $uploadDir . $filename)) {
                            $newGallery[] = 'assets/images/places/' . $filename;
                        }
                    }
                }
            }
            $allGallery = array_merge($existingGallery, $newGallery);
            $data['gallery_images'] = json_encode(array_values($allGallery));

            if ($id > 0) {
                $this->placeDAL->updatePlace($id, $data);
                header('Location: admin_places.php?msg=updated');
            } else {
                $this->placeDAL->createPlace($data);
                header('Location: admin_places.php?msg=created');
            }
            exit;
        }
    }

    public function delete($id) {
        $this->placeDAL->deletePlace($id);
        header('Location: admin_places.php?msg=deleted');
        exit;
    }
}
