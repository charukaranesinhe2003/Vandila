<?php
require_once __DIR__ . '/../dal/GalleryDAL.php';

class AdminGalleryImageController {
    private $dal;

    public function __construct() {
        global $pdo;
        $this->dal = new GalleryDAL($pdo);
    }

    public function handleAdminGalleryImages(): void {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
            header('Location: login.php');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost();
        }

        $editingImage = null;
        $editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
        if ($editId > 0) {
            $editingImage = $this->dal->getImageById($editId);
            if (!$editingImage) {
                $_SESSION['admin_gallery_image_error'] = 'Gallery image not found.';
                header('Location: admin_gallery_images.php');
                exit();
            }
        }

        $images = $this->dal->getAllImagesForAdmin();
        $stories = $this->dal->getStories();
        $success = $_SESSION['admin_gallery_image_success'] ?? '';
        $error = $_SESSION['admin_gallery_image_error'] ?? '';
        unset($_SESSION['admin_gallery_image_success'], $_SESSION['admin_gallery_image_error']);

        require_once __DIR__ . '/../views/admin/admin_gallery_images.php';
    }

    private function handlePost(): void {
        $action = $_POST['action'] ?? '';

        if ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0 && $this->dal->deleteImage($id)) {
                $_SESSION['admin_gallery_image_success'] = 'Gallery image deleted successfully.';
            } else {
                $_SESSION['admin_gallery_image_error'] = 'Unable to delete the selected gallery image.';
            }
            header('Location: admin_gallery_images.php');
            exit();
        }

        if ($action !== 'save') {
            $_SESSION['admin_gallery_image_error'] = 'Invalid gallery image action.';
            header('Location: admin_gallery_images.php');
            exit();
        }

        $id = (int)($_POST['id'] ?? 0);
        $existingImage = $id > 0 ? $this->dal->getImageById($id) : null;
        $uploadedPath = $this->handleUpload($_FILES['image_file'] ?? null);
        if ($uploadedPath === false) {
            $target = $id > 0 ? 'admin_gallery_images.php?edit=' . $id : 'admin_gallery_images.php';
            header('Location: ' . $target);
            exit();
        }

        $data = $this->normalizeImageData($_POST, $uploadedPath, $existingImage);
        $errors = $this->validateImageData($data);
        if (!empty($errors)) {
            $_SESSION['admin_gallery_image_error'] = implode(' ', $errors);
            $target = $id > 0 ? 'admin_gallery_images.php?edit=' . $id : 'admin_gallery_images.php';
            header('Location: ' . $target);
            exit();
        }

        if ($id > 0) {
            $ok = $this->dal->updateImage($id, $data);
            $_SESSION[$ok ? 'admin_gallery_image_success' : 'admin_gallery_image_error'] = $ok ? 'Gallery image updated successfully.' : 'Unable to update gallery image.';
            header('Location: admin_gallery_images.php?edit=' . $id);
            exit();
        }

        $newId = $this->dal->createImage($data);
        $_SESSION['admin_gallery_image_success'] = 'Gallery image added successfully.';
        header('Location: admin_gallery_images.php?edit=' . $newId);
        exit();
    }

    private function normalizeImageData(array $input, ?string $uploadedPath, ?array $existingImage): array {
        $imagePath = $uploadedPath ?: trim((string)($input['image_path'] ?? ''));
        if ($imagePath === '' && $existingImage) {
            $imagePath = (string)$existingImage['image_path'];
        }

        $storyId = (int)($input['story_id'] ?? 0);

        return [
            'story_id' => $storyId > 0 ? $storyId : null,
            'name' => trim((string)($input['name'] ?? '')),
            'category' => trim((string)($input['category'] ?? '')),
            'location' => trim((string)($input['location'] ?? '')),
            'description' => trim((string)($input['description'] ?? '')),
            'image_path' => $imagePath,
            'aspect_ratio' => max(0.20, min(5.00, (float)($input['aspect_ratio'] ?? 1))),
            'sort_order' => (int)($input['sort_order'] ?? 0),
        ];
    }

    private function validateImageData(array $data): array {
        $errors = [];
        foreach (['name', 'category', 'location', 'description', 'image_path'] as $field) {
            if ((string)$data[$field] === '') {
                $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
            }
        }
        return $errors;
    }

    private function handleUpload(?array $file) {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            $_SESSION['admin_gallery_image_error'] = 'Image upload failed. Please try again.';
            return false;
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $originalName = (string)($file['name'] ?? '');
        $extension = strtolower((string)pathinfo($originalName, PATHINFO_EXTENSION));
        if (!in_array($extension, $allowedExtensions, true)) {
            $_SESSION['admin_gallery_image_error'] = 'Only JPG, PNG, WEBP, and GIF images are allowed.';
            return false;
        }

        $uploadDir = dirname(__DIR__) . '/assets/images/gallery/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $baseName = preg_replace('/[^a-zA-Z0-9_-]+/', '-', pathinfo($originalName, PATHINFO_FILENAME));
        $baseName = trim((string)$baseName, '-');
        if ($baseName === '') {
            $baseName = 'gallery-image';
        }

        $filename = time() . '-' . $baseName . '.' . $extension;
        $targetPath = $uploadDir . $filename;

        if (!move_uploaded_file((string)$file['tmp_name'], $targetPath)) {
            $_SESSION['admin_gallery_image_error'] = 'Unable to save uploaded image.';
            return false;
        }

        return 'assets/images/gallery/' . $filename;
    }
}
