<?php
// config/init.php

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Require database connection
require_once __DIR__ . '/db.php';
require_once dirname(__DIR__) . '/services/CurrencyService.php';
require_once dirname(__DIR__) . '/helpers/flash.php';
require_once dirname(__DIR__) . '/helpers/currency.php';
require_once dirname(__DIR__) . '/helpers/trip_contact.php';

if (!function_exists('jtours_prefer_modern_image')) {
    /**
     * Prefer a .webp version of an asset when available.
     * Example: assets/images/hero-bg.webp -> assets/images/hero-bg.webp
     * Logos and favicons are left unchanged.
     */
    function jtours_prefer_modern_image(string $path): string
    {
        $normalized = ltrim(str_replace('\\', '/', $path), '/');
        $base = strtolower(basename($normalized));
        if (preg_match('/^(logo|favicon|apple-touch)/', $base)) {
            return $path;
        }

        $ext = strtolower((string) pathinfo($normalized, PATHINFO_EXTENSION));
        if ($ext === '') {
            return $path;
        }

        if (in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
            $webpRelative = preg_replace('/\.(jpg|jpeg|png)$/i', '.webp', $normalized);
            if ($webpRelative) {
                $webpAbsolute = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $webpRelative);
                if (file_exists($webpAbsolute)) {
                    return $webpRelative;
                }
            }
        }

        return $path;
    }
}

if (!function_exists('vt_asset_url')) {
    /**
     * Cache-friendly asset URL using filemtime (not time()).
     */
    function vt_asset_url(string $relativePath): string
    {
        $normalized = ltrim(str_replace('\\', '/', $relativePath), '/');
        $absolute = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $normalized);
        $version = is_file($absolute) ? (string) filemtime($absolute) : '1';
        return $normalized . '?v=' . $version;
    }
}

// OAuth Configuration
define('GOOGLE_CLIENT_ID', '[YOUR_GOOGLE_CLIENT_ID]');
define('GOOGLE_CLIENT_SECRET', '[YOUR_GOOGLE_CLIENT_SECRET]');

// Dynamically generate the redirect URI
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
// Remove the filename from PHP_SELF to get the directory
$base_dir = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
define('OAUTH_REDIRECT_URI', $protocol . '://' . $host . $base_dir . '/oauth.php');

// Simple Autoloader for N-Tier Architecture classes
spl_autoload_register(function ($class_name) {
    // Define the directories where classes are stored
    $directories = [
        'bll',
        'controllers',
        'dal',
        'services',
        'libs'
    ];
    
    // Project root directory
    $root_dir = dirname(__DIR__);
    
    foreach ($directories as $dir) {
        $file = $root_dir . DIRECTORY_SEPARATOR . $dir . DIRECTORY_SEPARATOR . $class_name . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Sync user status and profile data
if (isset($_SESSION['user_id'])) {
    try {
        $stmt = $pdo->prepare("SELECT status, full_name, profile_photo FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            if ($user['status'] === 'DISABLED') {
                session_destroy();
                header("Location: login.php?error=disabled");
                exit();
            }
            // Keep session data fresh
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['profile_photo'] = $user['profile_photo'] ?? '';
        }
    } catch (PDOException $e) {
        // Status column might not exist yet, ignore
    }
}

// Auto-create notifications table if missing
try {
    $pdo->exec("
    CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        user_type ENUM('ADMIN', 'CLIENT') NOT NULL DEFAULT 'CLIENT',
        title VARCHAR(255) NOT NULL,
        message TEXT NOT NULL,
        link VARCHAR(255) DEFAULT NULL,
        is_read TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
} catch (PDOException $e) {
    // Ignore error
}

// Auto-update users table for OAuth
try {
    $pdo->exec("
        ALTER TABLE users 
        ADD COLUMN oauth_provider VARCHAR(50) DEFAULT NULL,
        ADD COLUMN oauth_uid VARCHAR(100) DEFAULT NULL,
        ADD COLUMN profile_photo VARCHAR(255) DEFAULT NULL;
    ");
} catch (PDOException $e) {
    // Columns likely already exist
}

try {
    // Make traditional fields nullable to support OAuth users
    $pdo->exec("
        ALTER TABLE users 
        MODIFY password VARCHAR(255) NULL,
        MODIFY mobile VARCHAR(50) NULL,
        MODIFY country VARCHAR(100) NULL;
    ");
} catch (PDOException $e) {
    // Ignore error if it fails
}
