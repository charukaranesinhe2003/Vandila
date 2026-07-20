<?php
declare(strict_types=1);

require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/dal/PageBannerDAL.php';
require_once __DIR__ . '/helpers/BannerRegistry.php';
require_once __DIR__ . '/services/BannerConfigValidator.php';
require_once __DIR__ . '/services/FileUploadService.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function bannerApiResponse(array $payload, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

if (empty($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'ADMIN') {
    bannerApiResponse(['success' => false, 'error' => 'Unauthorized'], 401);
}

if (empty($_SESSION['banner_csrf'])) $_SESSION['banner_csrf'] = bin2hex(random_bytes(32));

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$contentType = strtolower((string)($_SERVER['CONTENT_TYPE'] ?? ''));
$input = [];
if ($method === 'POST' && str_contains($contentType, 'application/json')) {
    $decoded = json_decode((string)file_get_contents('php://input'), true);
    $input = is_array($decoded) ? $decoded : [];
} elseif ($method === 'POST') {
    $input = $_POST;
} else {
    $input = $_GET;
}

$action = (string)($input['action'] ?? $_GET['action'] ?? 'state');
if ($method !== 'GET') {
    $token = (string)($input['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''));
    if ($token === '' || !hash_equals((string)$_SESSION['banner_csrf'], $token)) {
        bannerApiResponse(['success' => false, 'error' => 'Your editor session expired. Reload the page and try again.'], 419);
    }
}

global $pdo;
$dal = new PageBannerDAL($pdo);
$validator = new BannerConfigValidator();
$userId = (int)$_SESSION['user_id'];

try {
    if ($action === 'registry') {
        bannerApiResponse([
            'success' => true,
            'pages' => BannerRegistry::pages(),
            'groups' => BannerRegistry::groups(),
            'statuses' => $dal->statuses(),
            'animations' => BannerRegistry::animationPresets(),
            'welcome_modes' => BannerRegistry::welcomeModes(),
        ]);
    }

    if ($action === 'state') {
        $pageKey = trim((string)($input['page_key'] ?? 'home'));
        $page = BannerRegistry::get($pageKey);
        if (!$page) bannerApiResponse(['success' => false, 'error' => 'Unsupported banner page.'], 422);
        $entityType = $page['entity_type'] ?: null;
        $entityId = isset($input['entity_id']) && (int)$input['entity_id'] > 0 ? (int)$input['entity_id'] : null;
        $config = $dal->getEditableConfig($pageKey, $entityType, $entityId) ?? BannerRegistry::defaultConfig($pageKey);
        bannerApiResponse([
            'success' => true,
            'page' => $page,
            'config' => $config,
            'entities' => $entityType ? $dal->entities($entityType) : [],
            'revisions' => $dal->revisions($pageKey, $entityType, $entityId),
            'status' => $dal->getTarget($pageKey, $entityType, $entityId),
        ]);
    }

    if ($action === 'upload') {
        if (empty($_FILES['image'])) bannerApiResponse(['success' => false, 'error' => 'Choose an image first.'], 422);
        $upload = (new FileUploadService())->uploadPublicImage($_FILES['image'], 'banners');
        if (empty($upload['success'])) bannerApiResponse($upload, 422);
        $absolute = __DIR__ . '/' . $upload['path'];
        $dimensions = @getimagesize($absolute) ?: [0, 0];
        bannerApiResponse([
            'success' => true,
            'path' => $upload['path'],
            'width' => (int)$dimensions[0],
            'height' => (int)$dimensions[1],
            'bytes' => is_file($absolute) ? filesize($absolute) : 0,
        ]);
    }

    $pageKey = trim((string)($input['page_key'] ?? ''));
    $page = BannerRegistry::get($pageKey);
    if (!$page) bannerApiResponse(['success' => false, 'error' => 'Unsupported banner page.'], 422);
    $entityType = $page['entity_type'] ?: null;
    $entityId = isset($input['entity_id']) && (int)$input['entity_id'] > 0 ? (int)$input['entity_id'] : null;
    if ($entityType && !$entityId && !empty($input['entity_override'])) {
        bannerApiResponse(['success' => false, 'error' => 'Select an entity for this override.'], 422);
    }

    if ($action === 'save_draft') {
        $rawConfig = $input['config'] ?? [];
        if (is_string($rawConfig)) $rawConfig = json_decode($rawConfig, true);
        if (!is_array($rawConfig)) bannerApiResponse(['success' => false, 'error' => 'Banner configuration is invalid.'], 422);
        $config = $validator->validate($rawConfig, $pageKey);
        $result = $dal->saveDraft($pageKey, $config, $entityType, $entityId, $userId);
        bannerApiResponse(['success' => true, 'message' => 'Draft saved.', 'result' => $result, 'config' => $config]);
    }

    if ($action === 'publish') {
        // Publishing can include the latest unsaved editor state atomically.
        if (isset($input['config'])) {
            $rawConfig = is_string($input['config']) ? json_decode($input['config'], true) : $input['config'];
            if (!is_array($rawConfig)) bannerApiResponse(['success' => false, 'error' => 'Banner configuration is invalid.'], 422);
            $config = $validator->validate($rawConfig, $pageKey);
            $dal->saveDraft($pageKey, $config, $entityType, $entityId, $userId);
        }
        $result = $dal->publish($pageKey, $entityType, $entityId, $userId);
        bannerApiResponse(['success' => true, 'message' => 'Banner published.', 'result' => $result]);
    }

    if ($action === 'restore_published') {
        bannerApiResponse(['success' => true, 'message' => 'Published version restored to the editor.', 'result' => $dal->restorePublished($pageKey, $entityType, $entityId, $userId)]);
    }

    if ($action === 'restore_revision') {
        $revisionId = (int)($input['revision_id'] ?? 0);
        if ($revisionId < 1) bannerApiResponse(['success' => false, 'error' => 'Select a valid revision.'], 422);
        bannerApiResponse(['success' => true, 'message' => 'Revision restored as a draft.', 'result' => $dal->restoreRevision($revisionId, $userId)]);
    }

    if ($action === 'reset_default') {
        $dal->resetTarget($pageKey, $entityType, $entityId);
        bannerApiResponse(['success' => true, 'message' => 'System default restored.', 'config' => BannerRegistry::defaultConfig($pageKey)]);
    }

    if ($action === 'duplicate') {
        $targetPage = trim((string)($input['target_page_key'] ?? ''));
        $target = BannerRegistry::get($targetPage);
        if (!$target) bannerApiResponse(['success' => false, 'error' => 'Choose a valid destination page.'], 422);
        $targetEntityType = $target['entity_type'] ?: null;
        $targetEntityId = isset($input['target_entity_id']) && (int)$input['target_entity_id'] > 0 ? (int)$input['target_entity_id'] : null;
        $result = $dal->duplicateTarget($pageKey, $entityType, $entityId, $targetPage, $targetEntityType, $targetEntityId, $userId);
        bannerApiResponse(['success' => true, 'message' => 'Configuration duplicated as a draft.', 'result' => $result]);
    }

    bannerApiResponse(['success' => false, 'error' => 'Unknown banner action.'], 404);
} catch (InvalidArgumentException $error) {
    bannerApiResponse(['success' => false, 'error' => $error->getMessage()], 422);
} catch (Throwable $error) {
    error_log('Banner API error: ' . $error->getMessage());
    bannerApiResponse(['success' => false, 'error' => 'The banner operation could not be completed.'], 500);
}

