<?php
require_once __DIR__ . '/config/init.php';
require_once __DIR__ . '/dal/PageBannerDAL.php';

header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['admin_logged_in'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$action = $_REQUEST['action'] ?? '';
global $pdo;
$dal = new PageBannerDAL($pdo);

if ($action === 'list') {
    $pageSlug = $_GET['page_slug'] ?? '';
    if (empty($pageSlug)) {
        echo json_encode(['success' => false, 'error' => 'Page slug is required']);
        exit;
    }
    $banners = $dal->getBannersByPage($pageSlug);
    echo json_encode(['success' => true, 'banners' => $banners]);
    exit;
}

if ($action === 'save') {
    $id = $_POST['id'] ?? null;
    $pageSlug = $_POST['page_slug'] ?? '';
    if (empty($pageSlug)) {
        echo json_encode(['success' => false, 'error' => 'Page slug is required']);
        exit;
    }
    
    $data = [
        'id' => $id,
        'page_slug' => $pageSlug,
        'title' => $_POST['title'] ?? '',
        'subtitle' => $_POST['subtitle'] ?? '',
        'eyebrow' => $_POST['eyebrow'] ?? '',
        'focal_x' => (float)($_POST['focal_x'] ?? 50),
        'focal_y' => (float)($_POST['focal_y'] ?? 50),
        'mobile_focal_x' => (float)($_POST['mobile_focal_x'] ?? 50),
        'mobile_focal_y' => (float)($_POST['mobile_focal_y'] ?? 50),
        'zoom' => (float)($_POST['zoom'] ?? 100),
        'mobile_zoom' => (float)($_POST['mobile_zoom'] ?? 100),
        'sort_order' => (int)($_POST['sort_order'] ?? 0)
    ];

    // Handle image upload if provided
    $uploadDir = __DIR__ . '/assets/images/uploads/banners/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if (!empty($_FILES['image']['tmp_name'])) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = uniqid('banner_') . '.' . $ext;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
            $data['image_path'] = 'assets/images/uploads/banners/' . $filename;
        }
    } else {
        $data['image_path'] = $_POST['existing_image_path'] ?? null;
    }

    if (!empty($_FILES['mobile_image']['tmp_name'])) {
        $ext = pathinfo($_FILES['mobile_image']['name'], PATHINFO_EXTENSION);
        $filename = uniqid('banner_mob_') . '.' . $ext;
        if (move_uploaded_file($_FILES['mobile_image']['tmp_name'], $uploadDir . $filename)) {
            $data['mobile_image_path'] = 'assets/images/uploads/banners/' . $filename;
        }
    } else {
        $data['mobile_image_path'] = $_POST['existing_mobile_image_path'] ?? null;
    }

    try {
        $newId = $dal->saveBanner($data);
        echo json_encode(['success' => true, 'id' => $newId]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

if ($action === 'delete') {
    $id = $_POST['id'] ?? null;
    if ($id && $dal->deleteBanner($id)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to delete']);
    }
    exit;
}

if ($action === 'reorder') {
    $pageSlug = $_POST['page_slug'] ?? '';
    $ids = $_POST['ids'] ?? [];
    if (!empty($pageSlug) && is_array($ids)) {
        $dal->reorderBanners($pageSlug, $ids);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid data']);
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Unknown action']);
exit;
