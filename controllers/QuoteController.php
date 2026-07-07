<?php
require_once __DIR__ . '/../bll/QuoteBLL.php';
require_once __DIR__ . '/../bll/TourRequestBLL.php';

class QuoteController {
    private $bll;
    private $tourRequestBll;
    
    public function __construct() {
        global $pdo;
        $this->bll = new QuoteBLL($pdo);
        $tourRequestDal = new TourRequestDAL($pdo);
        require_once __DIR__ . '/../services/FileUploadService.php';
        $fileUploadService = new FileUploadService();
        $this->tourRequestBll = new TourRequestBLL($tourRequestDal, $fileUploadService);
    }
    
    // Serve the Quote Builder Page
    public function handleBuilder() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
            header("Location: login.php");
            exit();
        }
        
        $reqId = $_GET['request_id'] ?? 0;
        $requestData = null;
        $existingQuote = null;
        if ($reqId) {
            $requestData = $this->tourRequestBll->getRequestById($reqId);
            $existingQuote = $this->bll->getQuoteByRequestId($reqId);
        }
        
        $templates = $this->bll->getTemplates();
        
        require_once __DIR__ . '/../views/admin/quote_builder.php';
    }
    
    // Serve the Client My Quotes Page
    public function handleClientQuotes() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit();
        }
        
        $clientId = $_SESSION['user_id'];
        
        // We actually want to show all requests the client made, and their attached quotes if any
        $requests = $this->tourRequestBll->getRequestsByClientId($clientId);
        
        require_once __DIR__ . '/../dal/BookingDAL.php';
        $bookingDal = new BookingDAL($GLOBALS['pdo']);
        
        foreach ($requests as &$req) {
            $req['quote'] = $this->bll->getQuoteByRequestId($req['id']);
            if ($req['quote'] && $req['status'] === 'CONFIRMED') {
                $req['booking'] = $bookingDal->getBookingByQuoteId($req['quote']['id']);
            } else {
                $req['booking'] = false;
            }
        }
        
        require_once __DIR__ . '/../views/client/my_quotes.php';
    }

    
    // Serve the Quote Templates Manager
    public function handleTemplatesManager() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
            header("Location: login.php");
            exit();
        }
        
        $templates = $this->bll->getTemplates();
        foreach ($templates as &$tpl) {
            $items = $this->bll->getTemplateItems($tpl['id']);
            $total = 0;
            foreach ($items as $item) {
                $total += $item['default_cost'] * $item['default_quantity'];
            }
            $tpl['total_price'] = $total;
        }
        
        require_once __DIR__ . '/../dal/DashboardDAL.php';
        $dashboardDal = new DashboardDAL($GLOBALS['pdo']);
        $pending_quote_tasks = $dashboardDal->getPendingQuoteTasks();
        
        $optionsPath = __DIR__ . '/../config/form_options.json';
        $formOptions = file_exists($optionsPath) ? json_decode(file_get_contents($optionsPath), true) : [];
        
        require_once __DIR__ . '/../views/admin/quote_templates.php';
    }
    
    // API Endpoint for AJAX Requests
    public function handleApi() {
        header('Content-Type: application/json');
        $input = json_decode(file_get_contents('php://input'), true);
        $action = $input['action'] ?? ($_GET['action'] ?? '');
        
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'error' => 'Unauthorized']);
            exit();
        }
        
        if ($action !== 'accept_quote' && (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'ADMIN')) {
            echo json_encode(['success' => false, 'error' => 'Unauthorized']);
            exit();
        }
        
        if ($action === 'get_template_items') {
            $tid = $_GET['template_id'] ?? 0;
            $items = $this->bll->getTemplateItems($tid);
            echo json_encode(['success' => true, 'items' => $items]);
            exit();
        }
        
        if ($action === 'accept_quote') {
            // Read JSON payload
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);
            
            $quoteId = $data['quote_id'] ?? 0;
            $requestId = $data['request_id'] ?? 0;
            
            $result = $this->bll->acceptQuote($quoteId, $requestId);
            echo json_encode($result);
            exit();
        }
        

        
        switch ($action) {
            case 'save_quote':
                $result = $this->bll->saveQuote($input);
                echo json_encode($result);
                break;
                
            case 'save_template':
                $result = $this->bll->saveTemplate($input['name'], $input['description'], $input['items']);
                echo json_encode($result);
                break;
                
            case 'update_template':
                $result = $this->bll->updateTemplate($input['id'], $input['name'], $input['description'], $input['items']);
                echo json_encode($result);
                break;
                
            case 'save_form_options':
                $optionsPath = __DIR__ . '/../config/form_options.json';
                $opts = $input['options'] ?? [];
                file_put_contents($optionsPath, json_encode($opts, JSON_PRETTY_PRINT));
                echo json_encode(['success' => true]);
                break;
                
            default:
                echo json_encode(['success' => false, 'error' => 'Unknown action']);
        }
        exit();
    }
}
