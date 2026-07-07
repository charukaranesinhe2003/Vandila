<?php
class BookingDAL {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function getAllBookings() {
        $stmt = $this->pdo->query("
            SELECT b.*, u.full_name, u.email 
            FROM bookings b 
            JOIN users u ON b.client_id = u.id 
            ORDER BY b.created_at DESC
        ");
        return $stmt->fetchAll();
    }
    
    public function getRecentBookings($limit = 5) {
        $stmt = $this->pdo->prepare("
            SELECT b.*, u.full_name, u.email 
            FROM bookings b 
            JOIN users u ON b.client_id = u.id 
            ORDER BY b.created_at DESC 
            LIMIT ?
        ");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function updateBookingStatus($id, $bookingStatus, $paymentStatus) {
        $stmt = $this->pdo->prepare("
            UPDATE bookings 
            SET booking_status = ?, payment_status = ? 
            WHERE id = ?
        ");
        return $stmt->execute([$bookingStatus, $paymentStatus, $id]);
    }
    
    public function getBookingByQuoteId($quoteId) {
        $stmt = $this->pdo->prepare("SELECT * FROM bookings WHERE quote_id = ? LIMIT 1");
        $stmt->execute([$quoteId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function createBooking($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO bookings (
                booking_ref, client_id, quote_id, tour_id, tour_name, travel_date, 
                adults, children, total_guests, pickup_location, pickup_time, 
                emergency_contact, special_requests, total_price, 
                payment_status, booking_status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Paid', 'Confirmed')
        ");
        
        $bookingRef = 'JT-' . date('Ymd') . '-' . rand(1000, 9999);
        
        $quoteId = !empty($data['quote_id']) ? $data['quote_id'] : null;
        $tourId = !empty($data['tour_id']) ? $data['tour_id'] : null;
        
        return $stmt->execute([
            $bookingRef,
            $data['client_id'],
            $quoteId,
            $tourId,
            $data['tour_name'],
            $data['travel_date'],
            $data['adults'],
            $data['children'],
            $data['total_guests'],
            $data['pickup_location'],
            $data['pickup_time'],
            $data['emergency_contact'],
            $data['special_requests'],
            $data['total_price']
        ]);
    }
    
    public function updateDraftBooking($id, $clientId, $data) {
        $stmt = $this->pdo->prepare("
            UPDATE bookings SET
                travel_date = ?,
                adults = ?,
                children = ?,
                total_guests = ?,
                pickup_location = ?,
                pickup_time = ?,
                emergency_contact = ?,
                special_requests = ?,
                total_price = ?
            WHERE id = ? AND client_id = ? AND booking_status = 'Draft'
        ");
        
        return $stmt->execute([
            $data['travel_date'],
            $data['adults'],
            $data['children'],
            $data['total_guests'],
            $data['pickup_location'],
            $data['pickup_time'],
            $data['emergency_contact'],
            $data['special_requests'],
            $data['total_price'],
            $id,
            $clientId
        ]);
    }
    
    public function getClientBookings($clientId) {
        $stmt = $this->pdo->prepare("
            SELECT b.*, q.total_amount as quote_amount 
            FROM bookings b 
            LEFT JOIN quotes q ON b.quote_id = q.id
            WHERE b.client_id = ? 
            ORDER BY b.created_at DESC
        ");
        $stmt->execute([$clientId]);
        $stmt->execute([$clientId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function deleteDraftBooking($id, $clientId) {
        $stmt = $this->pdo->prepare("DELETE FROM bookings WHERE id = ? AND client_id = ? AND booking_status = 'Draft'");
        return $stmt->execute([$id, $clientId]);
    }
}
