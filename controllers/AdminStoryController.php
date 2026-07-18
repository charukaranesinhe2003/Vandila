<?php
require_once __DIR__ . '/../dal/GalleryDAL.php';
require_once __DIR__ . '/../bll/GalleryBLL.php';
require_once __DIR__ . '/../services/FileUploadService.php';

class AdminStoryController {
    private $dal;

    public function __construct() {
        global $pdo;
        $this->dal = new GalleryDAL($pdo);
    }

    public function handleAdminStories(): void {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
            header('Location: login.php');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost();
        }

        $editingStory = null;
        
        // Handle AI drafts for stories
        if (isset($_GET['from_ai']) && !empty($_SESSION['ai_draft_data']) && $_SESSION['ai_draft_data']['entity_type'] === 'story') {
            $draft = $_SESSION['ai_draft_data'];
            $editingStory = $draft['fields'] ?? [];
            if ($draft['operation'] === 'update' && $draft['record_id']) {
                $_GET['edit'] = $draft['record_id'];
                $existing = $this->dal->getStoryById($draft['record_id']);
                if ($existing) {
                    $editingStory = array_merge($existing, $editingStory);
                }
            } else {
                $_GET['edit'] = -1; // Force the UI to show the form
            }
            unset($_SESSION['ai_draft_data']);
        }

        $editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
        if ($editId > 0 && empty($editingStory)) {
            $editingStory = $this->dal->getStoryById($editId);
            if (!$editingStory) {
                $_SESSION['admin_story_error'] = 'Story not found.';
                header('Location: admin_stories.php');
                exit();
            }
        }

        $selectableTours = $this->dal->getSelectableTours();
        $selectedTourIds = $editingStory ? $this->dal->getSelectedTourIdsForStory((int)$editingStory['id']) : [];
        $stories = $this->dal->getStories();
        $success = $_SESSION['admin_story_success'] ?? '';
        $error = $_SESSION['admin_story_error'] ?? '';
        unset($_SESSION['admin_story_success'], $_SESSION['admin_story_error']);

        require_once __DIR__ . '/../views/admin/admin_stories.php';
    }

    private function handlePost(): void {
        $action = $_POST['action'] ?? '';

        if ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0 && $this->dal->deleteStory($id)) {
                $_SESSION['admin_story_success'] = 'Story deleted successfully.';
            } else {
                $_SESSION['admin_story_error'] = 'Unable to delete the selected story.';
            }
            header('Location: admin_stories.php');
            exit();
        }

        if ($action !== 'save') {
            $_SESSION['admin_story_error'] = 'Invalid story action.';
            header('Location: admin_stories.php');
            exit();
        }

        $id = (int)($_POST['id'] ?? 0);
        $data = $this->normalizeStoryData($_POST);

        $uploadedImages = $this->handleStoryImageUploads();
        if ($uploadedImages === false) {
            $target = $id > 0 ? 'admin_stories.php?edit=' . $id : 'admin_stories.php';
            header('Location: ' . $target . '#story-form');
            exit();
        }

        foreach ($uploadedImages as $field => $path) {
            if ($path !== null) {
                $data[$field] = $path;
            }
        }

        $errors = $this->validateStoryData($data, $id ?: null);

        if (!empty($errors)) {
            $_SESSION['admin_story_error'] = implode(' ', $errors);
            $target = $id > 0 ? 'admin_stories.php?edit=' . $id : 'admin_stories.php';
            header('Location: ' . $target);
            exit();
        }

        if ($id > 0) {
            $ok = $this->dal->updateStory($id, $data);
            if ($ok) {
                $this->dal->replaceStoryToursFromTourIds($id, $this->selectedTourIdsFromPost());
            }
            $_SESSION[$ok ? 'admin_story_success' : 'admin_story_error'] = $ok ? 'Story updated successfully.' : 'Unable to update story.';
            header('Location: admin_stories.php?edit=' . $id);
            exit();
        }

        $newId = $this->dal->createStory($data);
        $this->dal->replaceStoryToursFromTourIds($newId, $this->selectedTourIdsFromPost());
        $_SESSION['admin_story_success'] = 'Story added successfully.';
        header('Location: admin_stories.php?edit=' . $newId);
        exit();
    }

    private function normalizeStoryData(array $input): array {
        $topic = trim((string)($input['topic'] ?? ''));
        $slug = trim((string)($input['slug'] ?? ''));
        if ($slug === '') {
            $slug = $topic;
        }

        return [
            'slug' => $this->slugify($slug),
            'topic' => $topic,
            'subtitle' => trim((string)($input['subtitle'] ?? '')),
            'description' => trim((string)($input['description'] ?? '')),
            'best_for' => trim((string)($input['best_for'] ?? '')),
            'cover_image' => trim((string)($input['cover_image'] ?? '')),
            'banner_image' => trim((string)($input['banner_image'] ?? '')),
            'category' => trim((string)($input['category'] ?? '')),
            'intro_title' => trim((string)($input['intro_title'] ?? '')),
            'intro_body' => trim((string)($input['intro_body'] ?? '')),
            'quote_text' => trim((string)($input['quote_text'] ?? '')),
            'quote_image' => trim((string)($input['quote_image'] ?? '')),
            'cta_label' => trim((string)($input['cta_label'] ?? '')),
            'cta_image' => trim((string)($input['cta_image'] ?? '')),
            'photo_count' => max(0, (int)($input['photo_count'] ?? 0)),
            'sort_order' => (int)($input['sort_order'] ?? 0),
        ];
    }

    private function validateStoryData(array $data, ?int $id = null): array {
        $errors = [];
        foreach (['topic', 'subtitle', 'description', 'best_for', 'cover_image'] as $field) {
            if ($data[$field] === '') {
                $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
            }
        }

        if ($data['slug'] === '') {
            $errors[] = 'Slug is required.';
        } elseif ($this->dal->storySlugExists($data['slug'], $id)) {
            $errors[] = 'Slug already exists. Use a unique slug.';
        }

        return $errors;
    }

    private function handleStoryImageUploads() {
        $fields = [
            'cover_image' => 'cover_image_file',
            'banner_image' => 'banner_image_file',
            'quote_image' => 'quote_image_file',
            'cta_image' => 'cta_image_file',
        ];

        $paths = [];
        $uploader = new FileUploadService();

        foreach ($fields as $dataField => $fileField) {
            $file = $_FILES[$fileField] ?? null;
            if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                $paths[$dataField] = null;
                continue;
            }

            $upload = $uploader->uploadPublicImage($file, 'stories');
            if (empty($upload['success'])) {
                $_SESSION['admin_story_error'] = $upload['error'] ?? 'Unable to upload story image.';
                return false;
            }

            $paths[$dataField] = $upload['path'];
        }

        return $paths;
    }

    private function selectedTourIdsFromPost(): array {
        $ids = $_POST['connected_tours'] ?? [];
        if (!is_array($ids)) {
            return [];
        }

        return array_values(array_unique(array_filter(array_map('intval', $ids))));
    }

    private function slugify(string $value): string {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value);
        $value = trim((string)$value, '-');
        return $value;
    }
}
