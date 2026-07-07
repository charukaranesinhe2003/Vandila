<?php
class ImageHelper {
    
    /**
     * Converts an image to WebP format if it isn't already.
     * 
     * @param string $sourcePath Absolute or relative path to source image
     * @param int $quality WebP compression quality (0-100)
     * @return string The URL/path to the WebP image, or original if conversion fails
     */
    public static function getWebpPath($sourcePath, $quality = 85) {
        // If it's already a webp, return it
        if (strtolower(pathinfo($sourcePath, PATHINFO_EXTENSION)) === 'webp') {
            return $sourcePath;
        }

        // Handle absolute vs relative paths for the filesystem
        $fullPath = (strpos($sourcePath, $_SERVER['DOCUMENT_ROOT']) === 0) 
            ? $sourcePath 
            : $_SERVER['DOCUMENT_ROOT'] . '/' . ltrim($sourcePath, '/');

        // If running locally without Document Root matching the exact folder, adjust here
        if (!file_exists($fullPath)) {
            $fullPath = __DIR__ . '/../' . ltrim($sourcePath, '/');
            if (!file_exists($fullPath)) return $sourcePath; // Fallback
        }

        $dir = dirname($fullPath);
        $filename = pathinfo($fullPath, PATHINFO_FILENAME);
        $webpPath = $dir . '/' . $filename . '.webp';
        
        $relativeDir = dirname($sourcePath);
        $relativeWebp = $relativeDir . '/' . $filename . '.webp';

        // If WebP version already exists, just return it
        if (file_exists($webpPath)) {
            return $relativeWebp;
        }

        // Try to create WebP
        if (!function_exists('imagecreatefrompng') || !function_exists('imagewebp')) {
            // GD library is not enabled or WebP support is missing. Fallback to original.
            return $sourcePath;
        }

        $mime = mime_content_type($fullPath);
        $image = null;

        switch ($mime) {
            case 'image/jpeg':
            case 'image/jpg':
                $image = @imagecreatefromjpeg($fullPath);
                break;
            case 'image/png':
                $image = @imagecreatefrompng($fullPath);
                if ($image) {
                    imagepalettetotruecolor($image);
                    imagealphablending($image, true);
                    imagesavealpha($image, true);
                }
                break;
            case 'image/gif':
                $image = @imagecreatefromgif($fullPath);
                break;
        }

        if ($image !== false && $image !== null) {
            if (imagewebp($image, $webpPath, $quality)) {
                imagedestroy($image);
                return $relativeWebp;
            }
            imagedestroy($image);
        }

        // Fallback to original if conversion failed
        return $sourcePath;
    }
}
