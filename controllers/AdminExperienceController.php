<?php
require_once __DIR__ . '/../dal/ExperienceDAL.php';
require_once __DIR__ . '/../bll/ExperienceBLL.php';

class AdminExperienceController {
    private $dal;

    public function __construct() {
        global $pdo;
        $this->dal = new ExperienceDAL($pdo);
    }

    public function handleAdminExperiences(): void {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
            header('Location: login.php');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost();
        }

        $editingExperience = null;
        $editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
        if ($editId > 0) {
            $editingExperience = $this->dal->getExperienceById($editId);
            if (!$editingExperience) {
                $_SESSION['admin_experience_error'] = 'Experience not found.';
                header('Location: admin_experiences.php');
                exit();
            }
        }

        $experiences = $this->dal->getAllExperiences();
        $approvalRequired = $this->dal->isApprovalRequired();
        $success = $_SESSION['admin_experience_success'] ?? '';
        $error = $_SESSION['admin_experience_error'] ?? '';
        unset($_SESSION['admin_experience_success'], $_SESSION['admin_experience_error']);

        require_once __DIR__ . '/../views/admin/admin_experiences.php';
    }

    private function handlePost(): void {
        $action = $_POST['action'] ?? '';

        if ($action === 'toggle_approval') {
            $required = ($_POST['approval_required'] ?? '0') === '1';
            $ok = $this->dal->setApprovalRequired($required);
            $_SESSION[$ok ? 'admin_experience_success' : 'admin_experience_error'] = $ok
                ? 'Experience approval setting updated.'
                : 'Unable to update approval setting.';
            header('Location: admin_experiences.php');
            exit();
        }

        $statusActions = ['approve'=>'APPROVED','reject'=>'REJECTED','feature'=>'FEATURED','archive'=>'ARCHIVED','pending'=>'PENDING'];
        if (isset($statusActions[$action])) {
            $id = (int)($_POST['id'] ?? 0);
            $status = $statusActions[$action];
            $ok = $id > 0 && $this->dal->updateExperienceStatus($id, $status);
            $_SESSION[$ok ? 'admin_experience_success' : 'admin_experience_error'] = $ok
                ? 'Experience status changed to ' . ucfirst(strtolower($status)) . '.'
                : 'Unable to update experience status.';
            header('Location: admin_experiences.php');
            exit();
        }

        if ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            $ok = $id > 0 && $this->dal->deleteExperience($id);
            $_SESSION[$ok ? 'admin_experience_success' : 'admin_experience_error'] = $ok
                ? 'Experience deleted.'
                : 'Unable to delete experience.';
            header('Location: admin_experiences.php');
            exit();
        }

        if ($action !== 'save') {
            $_SESSION['admin_experience_error'] = 'Invalid experience action.';
            header('Location: admin_experiences.php');
            exit();
        }

        $id = (int)($_POST['id'] ?? 0);
        $existing = $id > 0 ? $this->dal->getExperienceById($id) : null;
        $uploadedPaths = $this->handleUpload($_FILES['photo_file'] ?? null);
        if ($uploadedPaths === false) {
            $target = $id > 0 ? 'admin_experiences.php?edit=' . $id : 'admin_experiences.php';
            header('Location: ' . $target);
            exit();
        }

        $data = $this->normalizeExperienceData($_POST, $uploadedPaths, $existing);
        $errors = $this->validateExperienceData($data);
        if (!empty($errors)) {
            $_SESSION['admin_experience_error'] = implode(' ', $errors);
            $target = $id > 0 ? 'admin_experiences.php?edit=' . $id : 'admin_experiences.php';
            header('Location: ' . $target);
            exit();
        }

        if ($id > 0) {
            $ok = $this->dal->updateExperience($id, $data);
            if ($ok && is_array($uploadedPaths) && !empty($uploadedPaths)) {
                $this->dal->replaceExperiencePhotos($id, $uploadedPaths);
            } elseif ($ok && !empty($data['photo_path'])) {
                $this->dal->replaceExperiencePhotos($id, [$data['photo_path']]);
            }
            $_SESSION[$ok ? 'admin_experience_success' : 'admin_experience_error'] = $ok
                ? 'Experience updated.'
                : 'Unable to update experience.';
            header('Location: admin_experiences.php?edit=' . $id);
            exit();
        }

        $newId = $this->dal->createExperience($data);
        if ($newId) {
            $this->dal->addExperiencePhotos((int)$newId, !empty($uploadedPaths) ? $uploadedPaths : array_filter([$data['photo_path']]));
        }
        $_SESSION[$newId ? 'admin_experience_success' : 'admin_experience_error'] = $newId
            ? 'Experience added.'
            : 'Unable to add experience.';
        header('Location: admin_experiences.php');
        exit();
    }

    private function normalizeExperienceData(array $input, ?array $uploadedPaths, ?array $existing): array {
        $photoPath = $uploadedPaths[0] ?? trim((string)($input['photo_path'] ?? ''));
        if ($photoPath === '' && $existing) {
            $photoPath = (string)($existing['photo_path'] ?? '');
        }

        $status = strtoupper(trim((string)($input['status'] ?? 'PENDING')));
        if (!in_array($status, ['PENDING','APPROVED','REJECTED','FEATURED','ARCHIVED'], true)) {
            $status = 'PENDING';
        }

        return [
            'full_name' => trim((string)($input['full_name'] ?? '')),
            'email' => trim((string)($input['email'] ?? '')),
            'phone' => trim((string)($input['phone'] ?? '')),
            'country' => trim((string)($input['country'] ?? '')),
            'destination' => trim((string)($input['destination'] ?? '')),
            'trip_date' => trim((string)($input['trip_date'] ?? '')),
            'rating' => max(1, min(5, (int)($input['rating'] ?? 5))),
            'title' => trim((string)($input['title'] ?? '')),
            'story' => trim((string)($input['story'] ?? '')),
            'highlight' => trim((string)($input['highlight'] ?? '')),
            'trip_type' => trim((string)($input['trip_type'] ?? 'Solo Trip')),
            'photo_path' => $photoPath,
            'status' => $status,
            'is_featured' => $status === 'FEATURED' || !empty($input['is_featured']),
            'moderation_note' => trim((string)($input['moderation_note'] ?? '')),
        ];
    }

    private function validateExperienceData(array $data): array {
        $errors = [];
        foreach (['full_name', 'email', 'country', 'destination', 'title', 'story', 'trip_type'] as $field) {
            if ($data[$field] === '') {
                $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
            }
        }

        if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email address is invalid.';
        }

        return $errors;
    }

    private function handleUpload(?array $file) {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE || (is_array($file['error'] ?? null) && count(array_filter($file['error'], static fn($error) => $error !== UPLOAD_ERR_NO_FILE)) === 0)) {
            return null;
        }

        if (!is_array($file['error'] ?? null) && ($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            $_SESSION['admin_experience_error'] = 'Photo upload failed. Please try again.';
            return false;
        }

        require_once __DIR__ . '/../services/FileUploadService.php';
        $upload = (new FileUploadService())->uploadPublicImages($file, 'experiences');
        if (empty($upload['success'])) {
            $_SESSION['admin_experience_error'] = $upload['error'] ?? 'Unable to upload photo.';
            return false;
        }

        return $upload['paths'] ?? [];
    }
}
