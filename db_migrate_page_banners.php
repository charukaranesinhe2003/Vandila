<?php
declare(strict_types=1);

require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/dal/PageBannerDAL.php';

$isCli = PHP_SAPI === 'cli';
$isAdmin = !empty($_SESSION['user_id']) && ($_SESSION['user_role'] ?? '') === 'ADMIN';
if (!$isCli && !$isAdmin) {
    http_response_code(403);
    exit('Administrator access required.');
}

header_remove('X-Powered-By');
header('Content-Type: text/plain; charset=utf-8');

try {
    global $pdo;
    new PageBannerDAL($pdo);
    echo "Banner Studio schema is ready. Existing page_banners data was preserved.\n";
} catch (Throwable $error) {
    error_log('Banner migration failed: ' . $error->getMessage());
    http_response_code(500);
    echo "Banner Studio migration failed. Check the server error log.\n";
    exit(1);
}
