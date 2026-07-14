<?php
class DashboardDAL {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function getTotalRequests($start = null, $end = null) {
        $sql = "SELECT COUNT(*) FROM custom_tour_requests";
        if ($start && $end) $sql .= " WHERE DATE(created_at) BETWEEN ? AND ?";
        $stmt = $this->pdo->prepare($sql);
        if ($start && $end) $stmt->execute([$start, $end]);
        else $stmt->execute();
        return $stmt->fetchColumn();
    }
    
    public function getTotalQuotes($start = null, $end = null) {
        try {
            $sql = "SELECT COUNT(*) FROM quotes";
            if ($start && $end) $sql .= " WHERE DATE(created_at) BETWEEN ? AND ?";
            $stmt = $this->pdo->prepare($sql);
            if ($start && $end) $stmt->execute([$start, $end]);
            else $stmt->execute();
            return $stmt->fetchColumn();
        } catch(PDOException $e) {
            return 0;
        }
    }
    
    public function getConfirmedBookings($start = null, $end = null) {
        try {
            $sql = "SELECT COUNT(*) FROM bookings WHERE booking_status = 'Confirmed'";
            if ($start && $end) $sql .= " AND DATE(created_at) BETWEEN ? AND ?";
            $stmt = $this->pdo->prepare($sql);
            if ($start && $end) $stmt->execute([$start, $end]);
            else $stmt->execute();
            return $stmt->fetchColumn();
        } catch(PDOException $e) {
            return 0;
        }
    }
    
    public function getPendingTestimonials() {
        try {
            $stmt = $this->pdo->query("SELECT COUNT(*) FROM testimonials WHERE status = 'PENDING'");
            return $stmt->fetchColumn();
        } catch(PDOException $e) {
            return 0;
        }
    }
    
    public function getPendingRequestsCount($start = null, $end = null) {
        try {
            $sql = "SELECT COUNT(*) FROM custom_tour_requests WHERE status IN ('PENDING_REVIEW', 'QUOTE_DRAFTED')";
            if ($start && $end) $sql .= " AND DATE(created_at) BETWEEN ? AND ?";
            $stmt = $this->pdo->prepare($sql);
            if ($start && $end) $stmt->execute([$start, $end]);
            else $stmt->execute();
            return $stmt->fetchColumn();
        } catch(PDOException $e) {
            return 0;
        }
    }
    
    public function getRevenue($start = null, $end = null) {
        try {
            $sql = "SELECT SUM(total_price) FROM bookings WHERE booking_status = 'Confirmed'";
            if ($start && $end) {
                $sql .= " AND DATE(created_at) BETWEEN ? AND ?";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([$start, $end]);
            } else {
                $sql .= " AND MONTH(created_at) = MONTH(CURRENT_DATE()) AND YEAR(created_at) = YEAR(CURRENT_DATE())";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute();
            }
            $revenue = $stmt->fetchColumn();
            return $revenue ? (float)$revenue : 0;
        } catch(PDOException $e) {
            return 0;
        }
    }
    
    public function getTopDestinations($limit = 4) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT t.location as destination, COUNT(b.id) as booking_count 
                FROM bookings b
                JOIN tours t ON b.tour_id = t.id
                WHERE b.booking_status = 'Confirmed'
                GROUP BY t.location
                ORDER BY booking_count DESC
                LIMIT ?
            ");
            $stmt->bindValue(1, $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            return [];
        }
    }

    public function getActiveToursCount() {
        try {
            // Check if there is an active column, otherwise just return total tours
            $stmt = $this->pdo->query("SELECT COUNT(*) FROM tours");
            return $stmt->fetchColumn();
        } catch(PDOException $e) {
            return 0;
        }
    }
    
    public function getRecentRequests($limit = 10) {
        $stmt = $this->pdo->prepare("
            SELECT c.id, c.destination, c.start_date, c.end_date, c.adults, c.budget_max, c.status, c.tour_category, c.created_at, u.full_name, u.email 
            FROM custom_tour_requests c 
            JOIN users u ON c.client_id = u.id 
            ORDER BY c.created_at DESC 
            LIMIT ?
        ");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getPendingQuoteTasks($limit = 5) {
        // Fetch tasks that are PENDING_REVIEW or QUOTE_DRAFTED
        $stmt = $this->pdo->prepare("
            SELECT c.id, c.destination, c.start_date, c.status, c.created_at, u.full_name 
            FROM custom_tour_requests c 
            JOIN users u ON c.client_id = u.id 
            WHERE c.status IN ('PENDING_REVIEW', 'QUOTE_DRAFTED')
            ORDER BY c.start_date ASC 
            LIMIT ?
        ");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getClientDashboardData($clientId) {
        $data = [
            'total_quotes' => 0,
            'confirmed_quotes' => 0,
            'total_bookings' => 0,
            'upcoming_tours' => 0,
            'recent_quotes' => [],
            'recent_bookings' => []
        ];
        
        try {
            // Quotes stats
            $stmt = $this->pdo->prepare("SELECT COUNT(*) as total, SUM(IF(status = 'ACCEPTED', 1, 0)) as confirmed FROM quotes WHERE client_id = ?");
            $stmt->execute([$clientId]);
            $quoteStats = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($quoteStats) {
                $data['total_quotes'] = (int)$quoteStats['total'];
                $data['confirmed_quotes'] = (int)$quoteStats['confirmed'];
            }
            
            // Bookings stats
            $stmt = $this->pdo->prepare("SELECT COUNT(*) as total, SUM(IF(travel_date >= CURDATE() AND booking_status != 'Cancelled', 1, 0)) as upcoming FROM bookings WHERE client_id = ?");
            $stmt->execute([$clientId]);
            $bookingStats = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($bookingStats) {
                $data['total_bookings'] = (int)$bookingStats['total'];
                $data['upcoming_tours'] = (int)$bookingStats['upcoming'];
            }
            
            // Recent Quotes (latest 5)
            $stmt = $this->pdo->prepare("SELECT q.*, r.destination, r.start_date FROM quotes q JOIN custom_tour_requests r ON q.request_id = r.id WHERE q.client_id = ? ORDER BY q.created_at DESC LIMIT 5");
            $stmt->execute([$clientId]);
            $data['recent_quotes'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Recent Bookings (latest 5)
            $stmt = $this->pdo->prepare("SELECT * FROM bookings WHERE client_id = ? ORDER BY created_at DESC LIMIT 5");
            $stmt->execute([$clientId]);
            $data['recent_bookings'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch(PDOException $e) {
            // Return empty data on error
        }
        
        return $data;
    }

    public function getTotalDestinations() {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM destinations")->fetchColumn();
    }
    public function getTotalPlaces() {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM places")->fetchColumn();
    }
    public function getTotalHotels() {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM hotels")->fetchColumn();
    }
    public function getTotalSubscribers() {
        try {
            return (int)$this->pdo->query("SELECT COUNT(*) FROM newsletter_subscribers")->fetchColumn();
        } catch(PDOException $e) { return 0; }
    }
    public function getTotalContactMessages() {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
    }
    public function getRecentSubscribers($limit = 5) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM newsletter_subscribers ORDER BY subscribed_at DESC LIMIT " . (int)$limit);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) { return []; }
    }
    public function getRecentContactMessages($limit = 5) {
        $stmt = $this->pdo->prepare("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT " . (int)$limit);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
