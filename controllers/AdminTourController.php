<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../dal/TourDAL.php';
require_once __DIR__ . '/../bll/TourBLL.php';

class AdminTourController {
    private $tourBLL;
    private $tourDAL;

    public function __construct() {
        global $pdo;
        $this->tourDAL = new TourDAL($pdo);
        $this->tourBLL = new TourBLL($this->tourDAL);
    }

    public function handleList() {
        // Fetch all tours for the admin panel, passing 0 as limit to fetch all
        $tours = $this->tourBLL->getAllTours('', '', '', '', '', null, 0, 0);
        require_once __DIR__ . '/../views/admin/tours.php';
    }

    public function handleCreate() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processSave();
            header("Location: admin_tours.php?msg=created");
            exit;
        }
        $tour = null; // null means new
        require_once __DIR__ . '/../views/admin/tour_form.php';
    }

    public function handleEdit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processSave($id);
            header("Location: admin_tours.php?msg=updated");
            exit;
        }
        $tour = $this->tourBLL->getTourById($id);
        if (!$tour) {
            header("Location: admin_tours.php?error=notfound");
            exit;
        }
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

    private function processSave($id = null) {
        global $pdo;
        
        $title = $_POST['title'] ?? '';
        $subtitle = $_POST['subtitle'] ?? '';
        $location = $_POST['location'] ?? '';
        $default_pickup_location = $_POST['default_pickup_location'] ?? '';
        $price = $_POST['price'] ?? 0;
        $child_price_same_as_adult = isset($_POST['child_price_same_as_adult']) ? 1 : 0;
        $child_price = $child_price_same_as_adult ? $price : ($_POST['child_price'] ?? $price);
        $special_offer = $_POST['special_offer'] ?? '';
        $group_size = $_POST['group_size'] ?? '';
        $duration = $_POST['duration'] ?? '';
        $overview = $_POST['overview'] ?? '';
        $category = $_POST['category'] ?? '';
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
                    $itinerary[] = [
                        'day' => ($i + 1),
                        'title' => $_POST['itinerary_title'][$i],
                        'description' => $_POST['itinerary_desc'][$i] ?? ''
                    ];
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
        if ($id) {
            $existingTour = $this->tourBLL->getTourById($id);
            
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
                title=?, subtitle=?, location=?, default_pickup_location=?, price=?, child_price=?, child_price_same_as_adult=?, special_offer=?, group_size=?, duration=?, 
                overview=?, category=?, is_popular=?, is_best_seller=?, 
                cover_image=?, gallery_images=?, highlights=?, itinerary=?, inclusions=?, exclusions=?, important_info=?, fixed_dates=?
                WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $title, $subtitle, $location, $default_pickup_location, $price, $child_price, $child_price_same_as_adult, $special_offer, $group_size, $duration,
                $overview, $category, $is_popular, $is_best_seller,
                $cover_image, $gallery_json, $highlights, $itinerary_json, $inclusions, $exclusions, $important_info, $fixed_dates,
                $id
            ]);
        } else {
            // Insert
            $sql = "INSERT INTO tours (
                title, subtitle, location, default_pickup_location, price, child_price, child_price_same_as_adult, special_offer, group_size, duration, 
                overview, category, is_popular, is_best_seller, 
                cover_image, gallery_images, highlights, itinerary, inclusions, exclusions, important_info, fixed_dates
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $title, $subtitle, $location, $default_pickup_location, $price, $child_price, $child_price_same_as_adult, $special_offer, $group_size, $duration,
                $overview, $category, $is_popular, $is_best_seller,
                $cover_image, $gallery_json, $highlights, $itinerary_json, $inclusions, $exclusions, $important_info, $fixed_dates
            ]);
        }
    }
}
