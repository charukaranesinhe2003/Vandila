<?php
class TourRequestDAL {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->ensureSchema();
    }

    private function ensureSchema() {
        $changes = [
            "MODIFY client_id INT(11) NULL",
            "MODIFY start_date DATE NULL",
            "MODIFY end_date DATE NULL",
            "ADD COLUMN full_name VARCHAR(160) NULL AFTER client_id",
            "ADD COLUMN email VARCHAR(190) NULL AFTER full_name",
            "ADD COLUMN phone_code VARCHAR(20) NULL AFTER email",
            "ADD COLUMN phone VARCHAR(80) NULL AFTER phone_code",
            "ADD COLUMN country VARCHAR(120) NULL AFTER phone",
            "ADD COLUMN flexible_dates TINYINT(1) NOT NULL DEFAULT 0 AFTER duration_days",
            "ADD COLUMN flights_booked VARCHAR(20) NULL AFTER children",
            "ADD COLUMN children_ages VARCHAR(120) NULL AFTER flights_booked",
            "ADD COLUMN arrival_time VARCHAR(40) NULL AFTER pickup_location",
            "ADD COLUMN departure_time VARCHAR(40) NULL AFTER arrival_time",
            "ADD COLUMN budget_tier VARCHAR(80) NULL AFTER budget_max",
            "ADD COLUMN pace VARCHAR(80) NULL AFTER budget_tier",
            "ADD COLUMN interests_json LONGTEXT NULL AFTER activities",
            "ADD COLUMN dietary_json LONGTEXT NULL AFTER interests_json",
            "ADD COLUMN allergies TEXT NULL AFTER dietary_json",
            "ADD COLUMN mobility_restrictions VARCHAR(20) NULL AFTER dietary_json",
            "ADD COLUMN accessibility_details TEXT NULL AFTER mobility_restrictions",
            "ADD COLUMN trip_purpose VARCHAR(120) NULL AFTER accessibility_details",
            "ADD COLUMN agree_contact TINYINT(1) NOT NULL DEFAULT 0 AFTER special_requests",
            "ADD COLUMN message_summary TEXT NULL AFTER agree_contact"
        ];

        foreach ($changes as $change) {
            try {
                $this->pdo->exec("ALTER TABLE custom_tour_requests $change");
            } catch (PDOException $e) {
                // Existing columns or already-compatible definitions are fine.
            }
        }
    }
    
    public function createRequest($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO custom_tour_requests 
            (client_id, full_name, email, phone_code, phone, country, destination, route, tour_category, start_date, end_date, duration_days, flexible_dates, adults, children, flights_booked, children_ages, hotel_category, room_type, transport_preference, meal_plan, preferred_language, pickup_location, arrival_time, departure_time, activities, interests_json, dietary_json, allergies, budget_min, budget_max, budget_tier, pace, mobility_restrictions, accessibility_details, trip_purpose, special_requests, agree_contact, message_summary, uploaded_document)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $data['client_id'], $data['full_name'], $data['email'], $data['phone_code'], $data['phone'], $data['country'],
            $data['destination'], $data['route'], $data['tour_category'], $data['start_date'], $data['end_date'],
            $data['duration_days'], $data['flexible_dates'], $data['adults'], $data['children'], $data['flights_booked'],
            $data['children_ages'], $data['hotel_category'], $data['room_type'], $data['transport_preference'],
            $data['meal_plan'], $data['preferred_language'], $data['pickup_location'], $data['arrival_time'],
            $data['departure_time'], $data['activities'], $data['interests_json'], $data['dietary_json'], $data['allergies'],
            $data['budget_min'], $data['budget_max'], $data['budget_tier'], $data['pace'], $data['mobility_restrictions'],
            $data['accessibility_details'], $data['trip_purpose'], $data['special_requests'], $data['agree_contact'],
            $data['message_summary'], $data['uploaded_document']
        ]);

        return (int)$this->pdo->lastInsertId();
    }
    
    public function updateRequest($id, $data) {
        $query = "
            UPDATE custom_tour_requests SET
                destination = ?, route = ?, tour_category = ?, start_date = ?, end_date = ?, 
                duration_days = ?, adults = ?, children = ?, hotel_category = ?, room_type = ?, 
                transport_preference = ?, meal_plan = ?, preferred_language = ?, pickup_location = ?, 
                activities = ?, budget_min = ?, budget_max = ?, special_requests = ?, status = 'PENDING_REVIEW'
        ";
        $params = [
            $data['destination'], $data['route'], $data['tour_category'], 
            $data['start_date'], $data['end_date'], $data['duration_days'], $data['adults'], 
            $data['children'], $data['hotel_category'], $data['room_type'], $data['transport_preference'], 
            $data['meal_plan'], $data['preferred_language'], $data['pickup_location'], $data['activities'], 
            $data['budget_min'], $data['budget_max'], $data['special_requests']
        ];
        
        if ($data['uploaded_document'] !== null) {
            $query .= ", uploaded_document = ?";
            $params[] = $data['uploaded_document'];
        }
        
        $query .= " WHERE id = ? AND client_id = ?";
        $params[] = $id;
        $params[] = $data['client_id'];
        
        $stmt = $this->pdo->prepare($query);
        return $stmt->execute($params);
    }
    
    public function getAllRequests() {
        $stmt = $this->pdo->query("
            SELECT c.*, COALESCE(u.full_name, c.full_name) AS full_name, COALESCE(u.email, c.email) AS email, COALESCE(u.mobile, c.phone) AS mobile 
            FROM custom_tour_requests c 
            LEFT JOIN users u ON c.client_id = u.id 
            ORDER BY c.id DESC
        ");
        return $stmt->fetchAll();
    }
    
    public function getRequestsByClientId($clientId) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM custom_tour_requests 
            WHERE client_id = ? 
            ORDER BY created_at DESC
        ");
        $stmt->execute([$clientId]);
        return $stmt->fetchAll();
    }
    
    public function getRequestById($id) {
        $stmt = $this->pdo->prepare("
            SELECT c.*, COALESCE(u.full_name, c.full_name) AS full_name, COALESCE(u.email, c.email) AS email, COALESCE(u.mobile, c.phone) AS mobile 
            FROM custom_tour_requests c 
            LEFT JOIN users u ON c.client_id = u.id 
            WHERE c.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function updateRequestStatus($id, $status) {
        $stmt = $this->pdo->prepare("UPDATE custom_tour_requests SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }
}
