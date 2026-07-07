<?php
session_start();
require '../../config/db.php';

// Auto-migrate profile_photo column if it doesn't exist
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM `users` LIKE 'profile_photo'");
    if ($stmt->rowCount() == 0) {
        $pdo->exec("ALTER TABLE `users` ADD COLUMN `profile_photo` VARCHAR(255) DEFAULT NULL");
    }
} catch (PDOException $e) {
    // Ignore error if we don't have permissions, assume it exists
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $mobile = $_POST['mobile'] ?? '';
    $country = $_POST['country'] ?? '';
    
    if (empty($fullName) || empty($email)) {
        echo json_encode(['success' => false, 'error' => 'Name and Email are required.']);
        exit;
    }

    $photoPath = null;

    // Handle File Upload
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../../assets/uploads/profiles/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileInfo = pathinfo($_FILES['profile_photo']['name']);
        $ext = strtolower($fileInfo['extension']);
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($ext, $allowed)) {
            $newFilename = 'user_' . $user_id . '_' . time() . '.' . $ext;
            $destination = $uploadDir . $newFilename;
            
            if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $destination)) {
                $photoPath = 'assets/uploads/profiles/' . $newFilename;
            } else {
                echo json_encode(['success' => false, 'error' => 'Failed to upload photo.']);
                exit;
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Invalid file format. Only JPG, PNG, GIF allowed.']);
            exit;
        }
    }

    try {
        if ($photoPath) {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, mobile = ?, country = ?, profile_photo = ? WHERE id = ?");
            $stmt->execute([$fullName, $email, $mobile, $country, $photoPath, $user_id]);
            $_SESSION['profile_photo'] = $photoPath; // Update session
        } else {
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, mobile = ?, country = ? WHERE id = ?");
            $stmt->execute([$fullName, $email, $mobile, $country, $user_id]);
        }
        
        $_SESSION['user_name'] = $fullName; // Update session
        
        echo json_encode(['success' => true, 'message' => 'Profile updated successfully!', 'photo_url' => $photoPath]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
    }
}
?>
