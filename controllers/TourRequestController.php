<?php
class TourRequestController {
    private $bll;
    private $quoteDAL;
    
    public function __construct() {
        global $pdo;
        $dal = new TourRequestDAL($pdo);
        $fileService = new FileUploadService();
        $this->bll = new TourRequestBLL($dal, $fileService);
        
        // Setup Quote objects to fetch templates
        require_once __DIR__ . '/../dal/QuoteDAL.php';
        $this->quoteDAL = new QuoteDAL($pdo);
    }
    
    public function handleCustomizeTour() {
        // Removed ensureClientAccess to make it a public page
        
        $success = '';
        $error = '';
        $submittedContactPayload = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $isUpdate = !empty($_POST['request_id']);
            // If user is not logged in, we can either pass null for user_id or handle it in BLL.
            // Assuming for a public form, user_id can be null or 0.
            $userId = $_SESSION['user_id'] ?? null;
            $result = $this->bll->processRequest($_POST, $_FILES, $userId);
            
            if ($result['success'] && $isUpdate) {
                $quote = $this->quoteDAL->getQuoteByRequestId($_POST['request_id']);
                if ($quote) {
                    $this->quoteDAL->updateQuoteStatus($quote['id'], 'DRAFT');
                }
            }
            
            // Check if request is AJAX
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                header('Content-Type: application/json');
                echo json_encode($result);
                exit();
            }
            
            if ($result['success']) {
                $success = $result['message'];
                $submittedContactPayload = $result['contact_payload'] ?? null;
            } else {
                $error = $result['error'];
            }
        }
        
        // Fetch form options
        $optionsPath = __DIR__ . '/../config/form_options.json';
        $formOptions = file_exists($optionsPath) ? json_decode(file_get_contents($optionsPath), true) : [];
        
        // Fetch quote templates
        $templates = $this->quoteDAL->getAllTemplates();
        foreach ($templates as &$tpl) {
            $items = $this->quoteDAL->getTemplateItems($tpl['id']);
            $total = 0;
            foreach ($items as $item) {
                $total += $item['default_cost'] * $item['default_quantity'];
            }
            $tpl['total_price'] = $total;
        }
        
        // Fetch existing request if ID provided for editing
        $existingRequest = null;
        if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
            $req = $this->bll->getRequestById($_GET['id']);
            // Verify it belongs to the logged in user
            if ($req && $req['client_id'] == $_SESSION['user_id']) {
                $existingRequest = $req;
            }
        }
        
        require_once __DIR__ . '/../views/customize-tour.php';
    }
    
    public function handleAdminCustomTours() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
            header("Location: login.php");
            exit();
        }
        
        $success = '';
        $error = '';
        
        // Handle Status Update
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
            $reqId = $_POST['request_id'] ?? 0;
            $status = $_POST['status'] ?? '';
            $result = $this->bll->updateRequestStatus($reqId, $status);
            
            if ($result['success']) {
                $success = $result['message'];
            } else {
                $error = $result['error'];
            }
        }
        
        $requests = $this->bll->getAllRequests();
        
        // Fetch templates for the quote builder
        $templates = $this->quoteDAL->getAllTemplates();
        
        // Fetch existing quotes for these requests
        foreach ($requests as &$req) {
            $req['quote'] = $this->quoteDAL->getQuoteByRequestId($req['id']);
        }
        
        $optionsPath = __DIR__ . '/../config/form_options.json';
        $formOptions = file_exists($optionsPath) ? json_decode(file_get_contents($optionsPath), true) : [];
        
        require_once __DIR__ . '/../views/admin/unified_tour_manager.php';
    }
}
