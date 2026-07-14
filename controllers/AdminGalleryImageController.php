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
            try {
                $contentLength = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
                if (empty($_POST) && $contentLength > 0) {
                    $_SESSION['admin_gallery_image_error'] = 'The selected upload is too large. Keep the total selection under 32 MB and try again.';
                    header('Location: admin_gallery_images.php#image-form');
                    exit();
                }
                $this->handlePost();
            } catch (Throwable $error) {
                error_log('Gallery image save failed: ' . $error->getMessage());
                $_SESSION['admin_gallery_image_error'] = 'The images could not be saved. Please try again with fewer or smaller files.';
                if (headers_sent()) {
                    echo "<script>window.location.href='admin_gallery_images.php#image-form';</script>";
                } else {
                    header('Location: admin_gallery_images.php#image-form');
                }
                exit();
            }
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
        $uploadedImages = $this->handleUploads($_FILES['image_files'] ?? ($_FILES['image_file'] ?? null));
        if ($uploadedImages === false) {
            $target = $id > 0 ? 'admin_gallery_images.php?edit=' . $id : 'admin_gallery_images.php';
            header('Location: ' . $target);
            exit();
        }

        if ($id > 0) {
            if (count($uploadedImages) > 1) {
                $this->removeUploadedImages($uploadedImages);
                $_SESSION['admin_gallery_image_error'] = 'Choose only one replacement image while editing.';
                header('Location: admin_gallery_images.php?edit=' . $id . '#image-form');
                exit();
            }
            $uploaded = $uploadedImages[0] ?? null;
            $data = $this->normalizeImageData($_POST, $uploaded['path'] ?? null, $existingImage);
            if ($uploaded && !empty($uploaded['aspect_ratio'])) {
                $data['aspect_ratio'] = $uploaded['aspect_ratio'];
            }
            $errors = $this->validateImageData($data);
            if (!empty($errors)) {
                $this->removeUploadedImages($uploadedImages);
                $_SESSION['admin_gallery_image_error'] = implode(' ', $errors);
                header('Location: admin_gallery_images.php?edit=' . $id . '#image-form');
                exit();
            }
            $ok = $this->dal->updateImage($id, $data);
            $_SESSION[$ok ? 'admin_gallery_image_success' : 'admin_gallery_image_error'] = $ok ? 'Gallery image updated successfully.' : 'Unable to update gallery image.';
            header('Location: admin_gallery_images.php?edit=' . $id . '#image-form');
            exit();
        }

        if (empty($uploadedImages)) {
            $data = $this->normalizeImageData($_POST, null, null);
            $errors = $this->validateImageData($data);
            if (!empty($errors)) {
                $_SESSION['admin_gallery_image_error'] = implode(' ', $errors);
                header('Location: admin_gallery_images.php#image-form');
                exit();
            }
            $newId = $this->dal->createImage($data);
            $_SESSION['admin_gallery_image_success'] = 'Gallery image added successfully.';
            header('Location: admin_gallery_images.php?edit=' . $newId . '#image-form');
            exit();
        }

        $records = [];
        foreach ($uploadedImages as $index => $uploaded) {
            $data = $this->normalizeImageData($_POST, $uploaded['path'], null);
            $data['sort_order'] += $index;
            if (!empty($uploaded['aspect_ratio'])) {
                $data['aspect_ratio'] = $uploaded['aspect_ratio'];
            }
            $records[] = $data;
        }
        $errors = $this->validateImageData($records[0]);
        if (!empty($errors)) {
            $this->removeUploadedImages($uploadedImages);
            $_SESSION['admin_gallery_image_error'] = implode(' ', $errors);
            header('Location: admin_gallery_images.php#image-form');
            exit();
        }
        foreach ($records as $data) {
            $this->dal->createImage($data);
        }
        $count = count($records);
        $_SESSION['admin_gallery_image_success'] = $count . ' gallery image' . ($count === 1 ? '' : 's') . ' added successfully.';
        header('Location: admin_gallery_images.php#image-form');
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

    private function handleUploads(?array $files) {
        if (!$files || !isset($files['name'])) {
            return [];
        }
        $names = is_array($files['name']) ? $files['name'] : [$files['name']];
        $types = is_array($files['type'] ?? null) ? $files['type'] : [$files['type'] ?? ''];
        $tmpNames = is_array($files['tmp_name'] ?? null) ? $files['tmp_name'] : [$files['tmp_name'] ?? ''];
        $errors = is_array($files['error'] ?? null) ? $files['error'] : [$files['error'] ?? UPLOAD_ERR_NO_FILE];
        $sizes = is_array($files['size'] ?? null) ? $files['size'] : [$files['size'] ?? 0];
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $selectedCount = count(array_filter($errors, static fn($error) => (int)$error !== UPLOAD_ERR_NO_FILE));
        $totalSize = array_sum(array_map('intval', $sizes));
        if ($selectedCount > 20 || $totalSize > 33554432) {
            $_SESSION['admin_gallery_image_error'] = 'Upload up to 20 images with a combined size below 32 MB.';
            return false;
        }
        $uploadDir = dirname(__DIR__) . '/assets/images/gallery/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $uploaded = [];
        foreach ($names as $index => $originalName) {
            $error = (int)($errors[$index] ?? UPLOAD_ERR_NO_FILE);
            if ($error === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if ($error !== UPLOAD_ERR_OK) {
                $this->removeUploadedImages($uploaded);
                $_SESSION['admin_gallery_image_error'] = 'One or more image uploads failed. Please try again.';
                return false;
            }
            $extension = strtolower((string)pathinfo((string)$originalName, PATHINFO_EXTENSION));
            $tmpName = (string)($tmpNames[$index] ?? '');
            $detectedMime = function_exists('mime_content_type') ? @mime_content_type($tmpName) : '';
            $mime = $detectedMime ?: (string)($types[$index] ?? '');
            $size = (int)($sizes[$index] ?? 0);
            if (!in_array($extension, $allowedExtensions, true) || !in_array($mime, $allowedMimes, true) || $size > 8388608) {
                $this->removeUploadedImages($uploaded);
                $_SESSION['admin_gallery_image_error'] = 'Use JPG, PNG, WEBP, or GIF images up to 8 MB each.';
                return false;
            }
            $baseName = preg_replace('/[^a-zA-Z0-9_-]+/', '-', pathinfo((string)$originalName, PATHINFO_FILENAME));
            $baseName = trim((string)$baseName, '-') ?: 'gallery-image';
            $filename = date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '-' . $baseName . '.' . $extension;
            $targetPath = $uploadDir . $filename;
            if (!move_uploaded_file($tmpName, $targetPath)) {
                $this->removeUploadedImages($uploaded);
                $_SESSION['admin_gallery_image_error'] = 'Unable to save one or more uploaded images.';
                return false;
            }
            $dimensions = @getimagesize($targetPath);
            $ratio = !empty($dimensions[0]) && !empty($dimensions[1]) ? round($dimensions[0] / $dimensions[1], 2) : null;
            $uploaded[] = ['path' => 'assets/images/gallery/' . $filename, 'aspect_ratio' => $ratio];
        }
        return $uploaded;
    }

    private function removeUploadedImages(array $images): void {
        foreach ($images as $image) {
            $path = is_array($image) ? ($image['path'] ?? '') : $image;
            if (is_string($path) && str_starts_with($path, 'assets/images/gallery/')) {
                $fullPath = dirname(__DIR__) . '/' . $path;
                if (is_file($fullPath)) {
                    @unlink($fullPath);
                }
            }
        }
    }
}
