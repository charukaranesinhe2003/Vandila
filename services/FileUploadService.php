<?php
class FileUploadService {
    public function uploadPublicImage($file, $subFolder = 'general') {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => 'No file uploaded or upload error.'];
        }

        $uploadDir = dirname(__DIR__) . '/assets/uploads/' . $subFolder . '/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $extension = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($extension, $allowedTypes, true)) {
            return ['success' => false, 'error' => 'Only JPG, PNG, and WEBP images are allowed.'];
        }

        if ((int)$file['size'] > 5242880) {
            return ['success' => false, 'error' => 'Image size must be 5MB or less.'];
        }

        $baseName = preg_replace('/[^a-zA-Z0-9_-]+/', '-', pathinfo((string)$file['name'], PATHINFO_FILENAME));
        $baseName = trim((string)$baseName, '-');
        if ($baseName === '') {
            $baseName = 'image';
        }

        $fileName = time() . '_' . $baseName . '.' . $extension;
        $targetFile = $uploadDir . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $targetFile)) {
            return ['success' => false, 'error' => 'Failed to save uploaded image.'];
        }

        return [
            'success' => true,
            'filename' => $fileName,
            'path' => 'assets/uploads/' . trim($subFolder, '/\\') . '/' . $fileName,
        ];
    }

    public function uploadPublicImages($files, $subFolder = 'general') {
        if (!isset($files['name']) || !is_array($files['name'])) {
            $single = $this->uploadPublicImage($files, $subFolder);
            return empty($single['success']) ? $single : ['success' => true, 'paths' => [$single['path']]];
        }

        $paths = [];
        $count = count($files['name']);
        for ($i = 0; $i < $count; $i++) {
            if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            $file = [
                'name' => $files['name'][$i],
                'type' => $files['type'][$i] ?? '',
                'tmp_name' => $files['tmp_name'][$i],
                'error' => $files['error'][$i],
                'size' => $files['size'][$i],
            ];
            $upload = $this->uploadPublicImage($file, $subFolder);
            if (empty($upload['success'])) {
                return $upload;
            }
            $paths[] = $upload['path'];
        }

        return ['success' => true, 'paths' => $paths];
    }

    public function uploadDocument($file, $subFolder = 'general') {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => 'No file uploaded or upload error.'];
        }
        
        $uploadDir = dirname(__DIR__) . '/secure_uploads/' . $subFolder . '/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
            file_put_contents(dirname(__DIR__) . '/secure_uploads/.htaccess', "Order deny,allow\nDeny from all");
        }
        
        $fileName = time() . '_' . basename($file['name']);
        $targetFile = $uploadDir . $fileName;
        
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowedTypes = ['pdf', 'jpg', 'jpeg', 'png'];
        
        if (in_array($fileType, $allowedTypes) && $file['size'] <= 10485760) {
            if (move_uploaded_file($file['tmp_name'], $targetFile)) {
                return ['success' => true, 'filename' => $fileName];
            } else {
                return ['success' => false, 'error' => 'Failed to move uploaded file.'];
            }
        }
        
        return ['success' => false, 'error' => 'Invalid file type or size exceeds 10MB.'];
    }
}
