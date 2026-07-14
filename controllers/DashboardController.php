<?php
class DashboardController {
    private $bll;
    
    public function __construct() {
        global $pdo;
        $dal = new DashboardDAL($pdo);
        $this->bll = new DashboardBLL($dal);
    }
    
    public function handleAdminDashboard() {
        // Strict Role-Based Access Control (RBAC)
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'ADMIN') {
            header("Location: login.php");
            exit();
        }
        
        $startDate = $_GET['start'] ?? date('Y-m-d', strtotime('-30 days'));
        $endDate = $_GET['end'] ?? date('Y-m-d');
        
        $dashboardData = $this->bll->getDashboardData($startDate, $endDate);
        
        // Extract variables for the view
        $total_requests = $dashboardData['total_requests'];
        $pending_requests = $dashboardData['pending_requests'];
        $total_quotes = $dashboardData['total_quotes'];
        $total_bookings = $dashboardData['total_bookings'];
        $monthly_revenue = $dashboardData['monthly_revenue'];
        $active_tours = $dashboardData['active_tours'];
        $pending_testimonials = $dashboardData['pending_testimonials'];
        $requests = $dashboardData['requests'];
        $pending_quote_tasks = $dashboardData['pending_quote_tasks'];
        $top_destinations = $dashboardData['top_destinations'];
        
        $total_destinations = $dashboardData['total_destinations'];
        $total_places = $dashboardData['total_places'];
        $total_hotels = $dashboardData['total_hotels'];
        $total_subscribers = $dashboardData['total_subscribers'];
        $total_contact_messages = $dashboardData['total_contact_messages'];
        $recent_subscribers = $dashboardData['recent_subscribers'];
        $recent_contact_messages = $dashboardData['recent_contact_messages'];
        
        $bookingDal = new BookingDAL($GLOBALS['pdo']);
        $recentBookings = $bookingDal->getRecentBookings(5);
        
        require_once __DIR__ . '/../views/admin/dashboard.php';
    }
    
    public function handleClientDashboard() {
        if (!isset($_SESSION['user_id']) || (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'ADMIN')) {
            header("Location: login.php");
            exit();
        }
        
        $clientId = $_SESSION['user_id'];
        $clientName = $_SESSION['user_name'] ?? 'Client';
        $dashboardData = $this->bll->getClientDashboardData($clientId);
        
        require_once __DIR__ . '/../views/client/dashboard.php';
    }
}
