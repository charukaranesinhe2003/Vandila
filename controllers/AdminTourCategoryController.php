<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../dal/TourCategoryDAL.php';

class AdminTourCategoryController
{
    private TourCategoryDAL $categories;

    public function __construct()
    {
        global $pdo;
        $this->categories = new TourCategoryDAL($pdo);
    }

    public function handle(): void
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost();
        }

        $categories = $this->categories->getAll();
        $editCategory = null;
        if (!empty($_GET['edit'])) {
            $editCategory = $this->categories->getById((int)$_GET['edit']);
        }
        require __DIR__ . '/../views/admin/tour_categories.php';
    }

    private function handlePost(): void
    {
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
            $this->redirect('error', 'Your session expired. Please try again.');
        }

        $action = $_POST['category_action'] ?? '';
        try {
            if ($action === 'create') {
                $this->categories->create($_POST);
                $this->redirect('success', 'Tour category added. It is now available in the tour editor and filter bar.');
            }
            if ($action === 'update') {
                $this->categories->update((int)($_POST['id'] ?? 0), $_POST);
                $this->redirect('success', 'Tour category updated everywhere.');
            }
            if ($action === 'delete') {
                $this->categories->delete((int)($_POST['id'] ?? 0));
                $this->redirect('success', 'Tour category deleted.');
            }
            $this->redirect('error', 'Unknown category action.');
        } catch (PDOException $e) {
            $message = (int)($e->errorInfo[1] ?? 0) === 1062
                ? 'A category with that name already exists.'
                : 'The category could not be saved. Please check the values and try again.';
            $this->redirect('error', $message);
        } catch (Throwable $e) {
            $this->redirect('error', $e->getMessage());
        }
    }

    private function redirect(string $type, string $message): void
    {
        header('Location: admin_tour_categories.php?' . http_build_query([$type => $message]));
        exit;
    }
}
