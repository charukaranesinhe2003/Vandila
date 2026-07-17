<?php
class BookingController {
    private $bll;
    
    public function __construct() {
        global $pdo;
        $dal = new BookingDAL($pdo);
        $this->bll = new BookingBLL($dal);
    }
    
    public function handleBookTour() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: login.php');
            exit();
        }
        
        $editBookingId = $_GET['edit_booking'] ?? 0;
        $editBooking = null;
        
        if ($editBookingId) {
            $editBooking = $this->bll->getBookingById($editBookingId);
            if (!$editBooking || $editBooking['client_id'] !== $_SESSION['user_id'] || $editBooking['booking_status'] !== 'Draft') {
                header('Location: client_bookings.php?error=invalid_booking');
                exit();
            }
            $quoteId = $editBooking['quote_id'] ?? 0;
            $tourId = $editBooking['tour_id'] ?? 0;
        } else {
            $quoteId = $_GET['quote_id'] ?? 0;
            $tourId = $_GET['tour_id'] ?? 0;
        }
        
        if (!$quoteId && !$tourId) {
            header('Location: client_dashboard.php');
            exit();
        }
        
        $isDirect = ($tourId > 0);
        $quote = null;
        $request = null;
        $tour = null;
        
        if (!$isDirect) {
            require_once __DIR__ . '/../dal/QuoteDAL.php';
            require_once __DIR__ . '/../dal/TourRequestDAL.php';
            $quoteDal = new QuoteDAL($GLOBALS['pdo']);
            $reqDal = new TourRequestDAL($GLOBALS['pdo']);
            
            $stmt = $GLOBALS['pdo']->prepare("SELECT * FROM quotes WHERE id = ? AND client_id = ? LIMIT 1");
            $stmt->execute([$quoteId, $_SESSION['user_id']]);
            $quote = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$quote || $quote['status'] !== 'ACCEPTED') {
                header('Location: client_quotes.php?error=invalid_quote');
                exit();
            }
            
            $quote['items'] = $quoteDal->getLineItemsByQuoteId($quote['id']);
            $request = $reqDal->getRequestById($quote['request_id']);
            
            // Check if already booked, unless we are editing the draft
            if (!$editBookingId) {
                $existingBooking = $this->bll->getBookingByQuoteId($quoteId);
                if ($existingBooking) {
                    header('Location: client_bookings.php');
                    exit();
                }
            }
        } else {
            require_once __DIR__ . '/../dal/TourDAL.php';
            require_once __DIR__ . '/../bll/TourBLL.php';
            $tourDal = new TourDAL($GLOBALS['pdo']);
            $tourBll = new TourBLL($tourDal);
            
            $tour = $tourBll->getTourById($tourId);
            if (!$tour) {
                header('Location: tours.php');
                exit();
            }
            if (($tour['pricing_status'] ?? 'confirmed') === 'quote_required') {
                header('Location: customize-tour.php?source_tour_id=' . (int)$tourId . '&message=quote_required');
                exit();
            }
        }
        
        require_once __DIR__ . '/../views/client/book_tour.php';
    }
    
    public function handleCheckout() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: login.php');
            exit();
        }
        
        $bookingId = $_GET['booking_id'] ?? 0;
        if (!$bookingId) {
            header('Location: client_bookings.php?error=invalid_booking');
            exit();
        }
        
        $booking = $this->bll->getBookingById($bookingId);
        
        if (!$booking || $booking['client_id'] !== $_SESSION['user_id'] || $booking['booking_status'] !== 'Draft') {
            header('Location: client_bookings.php?error=invalid_checkout');
            exit();
        }
        
        $checkoutData = $booking; // Alias for checkout view
        require_once __DIR__ . '/../views/client/checkout.php';
    }
    
    public function handleClientBookings() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: login.php');
            exit();
        }
        
        $clientId = $_SESSION['user_id'];
        $bookings = $this->bll->getClientBookings($clientId);
        
        require_once __DIR__ . '/../views/client/my_bookings.php';
    }
    
    public function handleApi() {
        header('Content-Type: application/json');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'error' => 'Unauthorized']);
            exit();
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input && isset($_POST['action'])) {
            $input = $_POST;
        }
        
        $action = $input['action'] ?? '';
        
        if ($action === 'save_draft_booking') {
            $result = $this->bll->saveDraftBooking($input);
            echo json_encode($result);
            exit();
        }
        
        if ($action === 'delete_draft') {
            $bookingId = $input['booking_id'] ?? 0;
            $result = $this->bll->deleteDraftBooking($bookingId, $_SESSION['user_id']);
            echo json_encode($result);
            exit();
        }
        
        if ($action === 'process_payment') {
            $result = $this->bll->processPayment($input);
            echo json_encode($result);
            exit();
        }
        
        echo json_encode(['success' => false, 'error' => 'Unknown action']);
        exit();
    }
    
    public function handleAdminBookings() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
            header('Location: login.php');
            exit();
        }
        
        $success = '';
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
            $id = $_POST['booking_id'] ?? 0;
            $paymentStatus = $_POST['payment_status'] ?? 'Pending';
            $bookingStatus = $_POST['booking_status'] ?? 'Pending';
            
            if ($this->bll->updateBookingStatus($id, $bookingStatus, $paymentStatus)) {
                $success = "Booking status updated successfully.";
            } else {
                $error = "Failed to update booking status.";
            }
        }
        
        $bookings = $this->bll->getAllBookings();
        require_once __DIR__ . '/../views/admin/bookings.php';
    }
    public function handleClientBookingDetails() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: login.php');
            exit();
        }
        
        $bookingId = $_GET['id'] ?? 0;
        if (!$bookingId) {
            header('Location: client_bookings.php');
            exit();
        }
        
        $booking = $this->bll->getBookingById($bookingId);
        
        if (!$booking || $booking['client_id'] !== $_SESSION['user_id']) {
            header('Location: client_bookings.php?error=invalid_booking');
            exit();
        }
        
        // Fetch quote details if it exists
        $quote = null;
        if ($booking['quote_id']) {
            require_once __DIR__ . '/../dal/QuoteDAL.php';
            $quoteDal = new QuoteDAL($GLOBALS['pdo']);
            $stmt = $GLOBALS['pdo']->prepare("SELECT * FROM quotes WHERE id = ?");
            $stmt->execute([$booking['quote_id']]);
            $quote = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($quote) {
                $quote['items'] = $quoteDal->getLineItemsByQuoteId($quote['id']);
            }
        }
        
        require_once __DIR__ . '/../views/client/client_booking_details.php';
    }
    
    public function handleAdminBookingDetails() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
            header('Location: login.php');
            exit();
        }
        
        $bookingId = $_GET['id'] ?? 0;
        if (!$bookingId && !isset($_POST['booking_id'])) {
            header('Location: admin_bookings.php');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
            $id = $_POST['booking_id'] ?? 0;
            $paymentStatus = $_POST['payment_status'] ?? 'Pending';
            $bookingStatus = $_POST['booking_status'] ?? 'Pending';
            
            $this->bll->updateBookingStatus($id, $bookingStatus, $paymentStatus);
            header("Location: admin_booking_details.php?id={$id}&success=1");
            exit();
        }
        
        $booking = $this->bll->getBookingById($bookingId);
        if (!$booking) {
            header('Location: admin_bookings.php?error=not_found');
            exit();
        }
        
        // Fetch client details
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$booking['client_id']]);
        $client = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $quote = null;
        if ($booking['quote_id']) {
            require_once __DIR__ . '/../dal/QuoteDAL.php';
            $quoteDal = new QuoteDAL($GLOBALS['pdo']);
            $stmt = $GLOBALS['pdo']->prepare("SELECT * FROM quotes WHERE id = ?");
            $stmt->execute([$booking['quote_id']]);
            $quote = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($quote) {
                $quote['items'] = $quoteDal->getLineItemsByQuoteId($quote['id']);
            }
        }
        
        require_once __DIR__ . '/../views/admin/admin_booking_details.php';
    }

    public function handleClientPayments() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: login.php');
            exit();
        }
        
        $clientId = $_SESSION['user_id'];
        $allBookings = $this->bll->getClientBookings($clientId);
        
        // Filter only paid bookings
        $paidBookings = array_filter($allBookings, function($b) {
            return $b['payment_status'] === 'Paid';
        });
        
        require_once __DIR__ . '/../views/client/client_payments.php';
    }

    public function handleAdminPayments() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
            header('Location: login.php');
            exit();
        }
        
        $allBookings = $this->bll->getAllBookings();
        
        // Pass all bookings so the admin can filter by Paid/Pending in the view
        $bookings = $allBookings;
        
        require_once __DIR__ . '/../views/admin/admin_payments.php';
    }
}

