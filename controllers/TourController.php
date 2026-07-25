<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../dal/TourDAL.php';
require_once __DIR__ . '/../dal/TourCategoryDAL.php';
require_once __DIR__ . '/../bll/TourBLL.php';
require_once __DIR__ . '/../helpers/ExternalUrlHelper.php';

class TourController {
    private $tourBLL;
    private $categoryDAL;

    public function __construct() {
        global $pdo;
        $tourDAL = new TourDAL($pdo);
        $this->tourBLL = new TourBLL($tourDAL);
        $this->categoryDAL = new TourCategoryDAL($pdo);
    }

    public function handleTours() {
        $search = $_GET['q'] ?? '';
        $destination = $_GET['destination'] ?? '';
        $type = $_GET['type'] ?? '';
        $duration = $_GET['duration'] ?? '';
        $sortBy = $_GET['sort'] ?? '';

        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $limit = 6;
        $offset = ($page - 1) * $limit;

        $tours = $this->tourBLL->getAllTours($search, $destination, $type, $duration, $sortBy, null, $limit, $offset);
        $totalTours = $this->tourBLL->getTotalToursCount($search, $destination, $type, $duration, null);
        $totalPages = ceil($totalTours / $limit);
        $startCount = $totalTours > 0 ? $offset + 1 : 0;
        $endCount = min($offset + $limit, $totalTours);

        // Destination filters come from admin-managed destinations
        global $pdo;
        $destDAL = new DestinationDAL($pdo);
        $destRows = $destDAL->getAllDestinations();
        $destinationOptions = [];
        foreach ($destRows as $row) {
            $name = trim((string)($row['name'] ?? ''));
            if ($name !== '') {
                $destinationOptions[] = $name;
            }
        }
        $destinationOptions = array_values(array_unique($destinationOptions));
        sort($destinationOptions, SORT_NATURAL | SORT_FLAG_CASE);

        $tourTypes = $this->tourBLL->getAllTourCategories();
        $tourCategories = $this->categoryDAL->getAll(true);
        $currentCategoryFilter = $type;
        foreach ($tourCategories as $category) {
            if (strcasecmp($type, (string)$category['name']) === 0 || strcasecmp($type, (string)$category['slug']) === 0) {
                $currentCategoryFilter = $category['slug'];
                break;
            }
        }

        require_once __DIR__ . '/../views/tours.php';
    }

    public function handleApiTours() {
        $search = $_GET['q'] ?? '';
        $destination = $_GET['destination'] ?? '';
        $type = $_GET['type'] ?? '';
        $duration = $_GET['duration'] ?? '';
        $sortBy = $_GET['sort'] ?? '';

        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $limit = 6;
        $offset = ($page - 1) * $limit;

        // Get wishlist for the current user if logged in
        $wishlistUserId = null;
        if (isset($_SESSION['user_id'])) {
            $wishlistUserId = $_SESSION['user_id'];
        }
        $wishlistIds = [];
        if ($wishlistUserId) {
            $wishlistIds = $this->tourBLL->getUserWishlistTourIds($wishlistUserId);
        }

        $tours = $this->tourBLL->getAllTours($search, $destination, $type, $duration, $sortBy, null, $limit, $offset);
        $totalTours = $this->tourBLL->getTotalToursCount($search, $destination, $type, $duration, null);
        $totalPages = ceil($totalTours / $limit);
        $startCount = $totalTours > 0 ? $offset + 1 : 0;
        $endCount = min($offset + $limit, $totalTours);

        // Generate HTML for tours
        ob_start();
        if (empty($tours)) {
            echo '<div class="tours-empty">
                    <i class="fas fa-compass"></i>
                    <h3>No tours found</h3>
                    <p>Try adjusting your search or filters.</p>
                  </div>';
        } else {
            foreach ($tours as $tour) {
                $inWishlist = in_array($tour['id'], $wishlistIds ?? []);
                $title = htmlspecialchars($tour['title']);
                $subtitle = htmlspecialchars($tour['subtitle'] ?? $tour['location']);
                $image = htmlspecialchars($tour['cover_image'] ?? 'assets/images/placeholder.jpg');
                $price = ($tour['pricing_status'] ?? 'confirmed') === 'quote_required'
                    ? 'Request a tailored quote'
                    : vt_money((float)$tour['price']);
                $durationStr = htmlspecialchars($tour['duration']);
                $ratingStr = $tour['avg_rating'] > 0 ? $tour['avg_rating'] . ' (' . $tour['review_count'] . ')' : 'New';
                
                // Determine tag styling
                $tagLabel = 'FEATURED';
                $tagStyle = '';
                if (!empty($tour['is_best_seller'])) {
                    $tagLabel = 'BEST SELLER';
                    $tagStyle = ''; // default gold
                } elseif (stripos($tour['category'] ?? '', 'Cultural') !== false) {
                    $tagLabel = 'CULTURAL';
                    $tagStyle = 'background:#555;';
                } elseif (stripos($tour['category'] ?? '', 'Beach') !== false) {
                    $tagLabel = 'BEACH ESCAPE';
                    $tagStyle = 'background:#4A90E2;';
                } elseif (stripos($tour['category'] ?? '', 'Wild') !== false || stripos($tour['category'] ?? '', 'Safari') !== false) {
                    $tagLabel = 'WILDLIFE';
                    $tagStyle = 'background:#8b5a2b;';
                } elseif (!empty($tour['is_popular'])) {
                    $tagLabel = 'POPULAR';
                    $tagStyle = 'background: #27ae60;'; // green
                }

                $heartClass = $inWishlist ? 'fas fa-heart text-danger' : 'far fa-heart';
                $heartColor = $inWishlist ? '#ef4444' : '#94a3b8';

                echo "
                <div class=\"tour-card\" id=\"tour-card-{$tour['id']}\" onclick=\"if(!event.target.closest('.wishlist-btn')) window.location.href='tour-details.php?id={$tour['id']}'\" style=\"cursor: pointer; position: relative;\">
                    <button type=\"button\" class=\"wishlist-btn\" aria-label=\"Add to wishlist\" onclick=\"toggleWishlist(event, {$tour['id']})\" style=\"position: absolute; top: 15px; right: 15px; z-index: 10; background: white; border: none; border-radius: 50%; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1); cursor: pointer; transition: transform 0.2s ease;\">
                        <i class=\"{$heartClass}\" id=\"wishlist-icon-{$tour['id']}\" style=\"color: {$heartColor};\"></i>
                    </button>
                    <div class=\"tour-img\">
                        <img src=\"{$image}\" alt=\"{$title}\" loading=\"lazy\" style=\"width: 100%; height: 100%; object-fit: cover;\">
                        <span class=\"tour-tag\" style=\"{$tagStyle}\">{$tagLabel}</span>
                    </div>
                    <div class=\"tour-content\">
                        <h3 style=\"margin: 0 0 8px; font-size: 1.1rem; color: #1e293b;\">{$title}</h3>
                        <div class=\"tour-duration\" style=\"font-size: 0.85rem; color: #64748b; margin-bottom: 8px;\"><i class=\"far fa-clock\" style=\"margin-right: 5px;\"></i> {$durationStr}</div>
                        <div class=\"tour-route\" style=\"font-size: 0.85rem; color: #64748b; margin-bottom: 15px; display: flex; gap: 8px;\">
                            <i class=\"fas fa-map-marker-alt\" style=\"color: var(--accent-green); margin-top: 3px;\"></i>
                            <span>{$subtitle}</span>
                        </div>
                        <div class=\"tour-price\" style=\"border-top: 1px solid #eef2f6; padding-top: 12px; font-size: 0.85rem; color: #64748b;\"><strong style=\"color: var(--primary-blue); font-size: 1.05rem;\">{$price}</strong></div>
                    </div>
                </div>
                ";
            }
        }
        $html = ob_get_clean();

        // Generate Pagination HTML
        ob_start();
        if ($totalPages > 1) {
            echo '<nav class="pagination" aria-label="Tour pages">';
            
            // Need to build query string for JS to process, but since JS is handling clicks, 
            // we can just output buttons with data-page attributes.
            if ($page > 1) {
                $prev = $page - 1;
                echo "<button type=\"button\" class=\"page-btn\" aria-label=\"Previous page\" data-page=\"{$prev}\"><i class=\"fas fa-chevron-left\"></i></button>";
            }
            
            for ($i = 1; $i <= $totalPages; $i++) {
                $activeClass = ($i === $page) ? 'active' : '';
                $aria = ($i === $page) ? 'aria-current="page"' : '';
                echo "<button type=\"button\" class=\"page-btn {$activeClass}\" {$aria} data-page=\"{$i}\">{$i}</button>";
            }
            
            if ($page < $totalPages) {
                $next = $page + 1;
                echo "<button type=\"button\" class=\"page-btn\" aria-label=\"Next page\" data-page=\"{$next}\"><i class=\"fas fa-chevron-right\"></i></button>";
            }
            
            echo '</nav>';
        }
        $paginationHtml = ob_get_clean();

        header('Content-Type: application/json');
        echo json_encode([
            'html' => $html,
            'pagination' => $paginationHtml,
            'totalTours' => $totalTours,
            'startCount' => $startCount,
            'endCount' => $endCount
        ]);
        exit;
    }
    
    public function handleTourDetails() {
        $id = $_GET['id'] ?? 0;
        
        // Handle review submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'submit_review') {
            $name = trim($_POST['review_name'] ?? '');
            if (empty($name)) $name = 'Guest';
            $rating = (int)($_POST['review_rating'] ?? 5);
            $comment = trim($_POST['review_comment'] ?? '');
            
            if ($rating >= 1 && $rating <= 5 && !empty($comment)) {
                $this->tourBLL->addReviewJson($id, $name, $rating, $comment);
                // PRG pattern to avoid duplicate submission on refresh
                header("Location: tour-details.php?id=$id#tab-reviews");
                exit;
            }
        }

        $tour = $this->tourBLL->getTourById($id);

        if (!$tour) {
            header("Location: tours.php");
            exit;
        }

        // Fetch new interactive map and hotel data
        $tourPlaces = $this->tourBLL->getTourPlaces($id);
        $tourHotels = $this->tourBLL->getTourHotelOptions($id);
        foreach ($tourHotels as &$tourHotel) {
            $tourHotel['official_website'] = ExternalUrlHelper::normalize($tourHotel['website_url'] ?? null);
            unset($tourHotel['website_url']);
        }
        unset($tourHotel);

        // Group hotels by tier and day
        $hotelTiers = ['premium' => [], 'gold' => [], 'silver' => [], 'standard' => []];
        foreach ($tourHotels as $hotel) {
            $tier = strtolower($hotel['room_tier']);
            if (isset($hotelTiers[$tier])) {
                $hotelTiers[$tier][] = $hotel;
            }
        }

        require_once __DIR__ . '/../views/tour-details.php';
    }
}
