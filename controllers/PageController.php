<?php
class PageController {
    public function handleAbout() {
        require_once __DIR__ . '/../views/about.php';
    }
    public function handleContact() {
        $success = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_feedback'])) {
            require_once __DIR__ . '/../dal/ContactMessageDAL.php';
            require_once __DIR__ . '/../bll/ContactMessageBLL.php';
            
            global $pdo;
            $bll = new ContactMessageBLL(new ContactMessageDAL($pdo));
            
            $result = $bll->submitMessage($_POST);
            if ($result['success']) {
                $success = 'Thank you! Your message has been sent successfully.';
            } else {
                $error = $result['error'] ?? 'An error occurred. Please try again.';
            }
        }

        require_once __DIR__ . '/../views/contact.php';
    }
    public function handleExperiences() {
        require_once __DIR__ . '/../dal/ExperienceDAL.php';
        require_once __DIR__ . '/../bll/ExperienceBLL.php';

        global $pdo;
        $bll = new ExperienceBLL(new ExperienceDAL($pdo));
        $success = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_experience'])) {
            $result = $bll->submitExperience($_POST, $_FILES['photos'] ?? ($_FILES['photo'] ?? null));
            if ($result['success']) {
                $success = !empty($result['requires_approval'])
                    ? 'Thank you! Your experience has been submitted and is waiting for admin approval.'
                    : 'Thank you! Your experience has been added.';
            } else {
                $error = $result['error'] ?? 'An error occurred. Please try again.';
            }
        }

        $experienceLimit = 6;
        $experiencePage = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $totalExperiences = $bll->getApprovedExperiencesCount();
        $totalExperiencePages = max(1, (int)ceil($totalExperiences / $experienceLimit));
        if ($experiencePage > $totalExperiencePages) {
            $experiencePage = $totalExperiencePages;
        }
        $experienceOffset = ($experiencePage - 1) * $experienceLimit;
        $experiences = $bll->getExperiences($experienceLimit, $experienceOffset);
        require_once __DIR__ . '/../views/experiences.php';
    }
    public function handleGallery() {
        require_once __DIR__ . '/../dal/GalleryDAL.php';
        require_once __DIR__ . '/../bll/GalleryBLL.php';

        global $pdo;
        $bll = new GalleryBLL(new GalleryDAL($pdo));
        $selectedCategory = trim((string)($_GET['category'] ?? 'All'));
        $galleryData = $bll->getGalleryData($selectedCategory);
        $galleryImages = $galleryData['images'];
        $galleryColumns = $galleryData['columns'];
        $galleryCategories = $galleryData['categories'];
        $galleryStories = $galleryData['stories'];

        require_once __DIR__ . '/../views/gallery.php';
    }
    public function handleGalleryStory() {
        require_once __DIR__ . '/../dal/GalleryDAL.php';
        require_once __DIR__ . '/../bll/GalleryBLL.php';

        global $pdo;
        $bll = new GalleryBLL(new GalleryDAL($pdo));
        $slug = trim((string)($_GET['story'] ?? ''));
        $storyData = $bll->getStoryPage($slug);

        if (!$storyData) {
            http_response_code(404);
            echo '<!DOCTYPE html><html><head><title>Story Not Found</title></head><body><h1>Story not found</h1><p><a href="gallery.php">Back to gallery</a></p></body></html>';
            return;
        }

        $galleryStory = $storyData['story'];
        $storyImages = $storyData['images'];
        $storyColumns = $storyData['columns'];
        $storyTours = $storyData['tours'];

        require_once __DIR__ . '/../views/gallery-story.php';
    }
    public function handleCricket() {
        require_once __DIR__ . '/../views/cricket.php';
    }
    public function handleDestinations() {
        require_once __DIR__ . '/../dal/DestinationDAL.php';
        require_once __DIR__ . '/../bll/DestinationBLL.php';
        require_once __DIR__ . '/../dal/GalleryDAL.php';
        require_once __DIR__ . '/../bll/GalleryBLL.php';

        global $pdo;
        $destinationBLL = new DestinationBLL(new DestinationDAL($pdo));
        $destinationData = $destinationBLL->getDestinationPageData([
            'q' => $_GET['q'] ?? '',
            'region' => $_GET['region'] ?? '',
            'category' => $_GET['category'] ?? '',
            'best_for' => $_GET['best_for'] ?? '',
            'sort' => $_GET['sort'] ?? '',
        ]);
        $destinations = $destinationData['destinations'];
        $destinationCategories = $destinationData['categories'];
        $destinationRegions = $destinationData['regions'];
        $destinationSpotlight = $destinationData['spotlight'];
        $experienceCards = $destinationData['experienceCards'];

        $galleryBLL = new GalleryBLL(new GalleryDAL($pdo));
        $galleryStories = array_slice($galleryBLL->getGalleryData('All')['stories'], 0, 3);

        require_once __DIR__ . '/../views/destinations.php';
    }

    public function handleDestinationDetail() {
        require_once __DIR__ . '/../dal/DestinationDAL.php';
        require_once __DIR__ . '/../bll/DestinationBLL.php';

        global $pdo;
        $destinationBLL = new DestinationBLL(new DestinationDAL($pdo));
        $slug = trim((string)($_GET['destination'] ?? $_GET['slug'] ?? ''));
        $destinationData = $destinationBLL->getDestinationDetail($slug);

        if (!$destinationData) {
            http_response_code(404);
            echo '<!DOCTYPE html><html><head><title>Destination Not Found</title></head><body><h1>Destination not found</h1><p><a href="destinations.php">Back to destinations</a></p></body></html>';
            return;
        }

        $destination = $destinationData['destination'];
        $destinationPhotos = $destinationData['photos'];
        $destinationTours = $destinationData['tours'];

        require_once __DIR__ . '/../views/destination.php';
    }

    private function countToursForDestination($tourBLL, $dest) {
        $count = $tourBLL->getTotalToursCount('', $dest['name'], '', '', null);
        if ($count > 0) {
            return $count;
        }

        if (strpos($dest['name'], '/') !== false) {
            $parts = array_map('trim', explode('/', $dest['name']));
            $total = 0;
            foreach ($parts as $part) {
                $total += $tourBLL->getTotalToursCount('', $part, '', '', null);
            }
            if ($total > 0) {
                return $total;
            }
        }

        $selected = json_decode($dest['selected_tours'] ?? '[]', true);
        return is_array($selected) ? count($selected) : 0;
    }
    
    public function handleAdminFeedbacks() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
            header('Location: login.php');
            exit();
        }
        
        require_once __DIR__ . '/../dal/FeedbackDAL.php';
        require_once __DIR__ . '/../bll/FeedbackBLL.php';
        
        global $pdo;
        $bll = new FeedbackBLL(new FeedbackDAL($pdo));
        
        $feedbacks = $bll->getAllFeedbacks();
        
        require_once __DIR__ . '/../views/admin/admin_feedbacks.php';
    }

    public function handleAdminContactMessages() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
            header('Location: login.php');
            exit();
        }

        require_once __DIR__ . '/../dal/ContactMessageDAL.php';
        require_once __DIR__ . '/../bll/ContactMessageBLL.php';

        global $pdo;
        $bll = new ContactMessageBLL(new ContactMessageDAL($pdo));

        $messages = $bll->getAllMessages();

        require_once __DIR__ . '/../views/admin/admin_contact_messages.php';
    }
}
