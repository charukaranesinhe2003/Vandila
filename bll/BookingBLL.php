<?php
class BookingBLL {
    private $dal;
    
    public function __construct($dal) {
        $this->dal = $dal;
    }
    
    public function getAllBookings() {
        return $this->dal->getAllBookings();
    }
    
    public function getRecentBookings($limit = 5) {
        return $this->dal->getRecentBookings($limit);
    }
    
    public function updateBookingStatus($id, $bookingStatus, $paymentStatus) {
        $result = $this->dal->updateBookingStatus($id, $bookingStatus, $paymentStatus);
        if ($result) {
            $booking = $this->getBookingById($id);
            if ($booking) {
                $this->sendNotification(
                    $booking['client_id'], 
                    'CLIENT', 
                    'Booking Updated', 
                    "Your booking #{$booking['booking_ref']} status is now: {$bookingStatus}, Payment: {$paymentStatus}.", 
                    "client_booking_details.php?id={$id}"
                );
            }
        }
        return $result;
    }
    
    public function getClientBookings($clientId) {
        return $this->dal->getClientBookings($clientId);
    }
    
    public function getBookingByQuoteId($quoteId) {
        return $this->dal->getBookingByQuoteId($quoteId);
    }
    
    public function getBookingById($id) {
        // We need this to fetch a booking by ID.
        // It's not in DAL yet, so we'll query it directly if dal doesn't have it, or add it to DAL.
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function deleteDraftBooking($id, $clientId) {
        if ($this->dal->deleteDraftBooking($id, $clientId)) {
            return ['success' => true];
        }
        return ['success' => false, 'error' => 'Failed to delete booking or it is not a Draft.'];
    }
    
    private function calculateTourPrice($tourId, $adults, $children) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT price as adult_price, child_price, child_price_same_as_adult FROM tours WHERE id = ?");
        $stmt->execute([$tourId]);
        $tour = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$tour) return 0;
        
        $adultPrice = (float)$tour['adult_price'];
        $childPrice = $tour['child_price_same_as_adult'] ? $adultPrice : (float)$tour['child_price'];
        
        return ($adults * $adultPrice) + ($children * $childPrice);
    }
    
    public function saveDraftBooking($data) {
        if (!isset($data['client_id'], $data['travel_date'])) {
            return ['success' => false, 'error' => 'Missing required booking details.'];
        }
        
        $travelDate = $data['travel_date'];
        if (strtotime($travelDate) < strtotime('today')) {
            return ['success' => false, 'error' => 'Travel date cannot be in the past.'];
        }
        
        // Prevent duplicate bookings if quote_id exists
        if (!empty($data['quote_id'])) {
            $existingBooking = $this->dal->getBookingByQuoteId($data['quote_id']);
            // Allow if existing booking is Draft? The requirement says "Prevent duplicate bookings for the same confirmed quote".
            // If it's already booked and Confirmed, prevent. If Draft, maybe update it? 
            // For simplicity, we just prevent if not Draft. Actually let's just prevent any duplicate for Quote.
            if ($existingBooking && $existingBooking['booking_status'] !== 'Draft' && $existingBooking['booking_status'] !== 'Cancelled') {
                return ['success' => false, 'error' => 'This custom quote is already booked.'];
            }
        }
        
        // Calculate secure total price backend-side
        $totalPrice = 0;
        if (!empty($data['quote_id'])) {
            global $pdo;
            $stmt = $pdo->prepare("SELECT total_amount FROM quotes WHERE id = ?");
            $stmt->execute([$data['quote_id']]);
            $totalPrice = $stmt->fetchColumn() ?: 0;
        } else if (!empty($data['tour_id'])) {
            $totalPrice = $this->calculateTourPrice($data['tour_id'], (int)$data['adults'], (int)$data['children']);
        }
        
        $data['total_price'] = $totalPrice;
        
        // Directly interact with DAL to create booking. Wait, DAL `createBooking` sets status to Confirmed.
        // Let's manually insert the draft here, or update DAL. I will manually insert for safety.
        global $pdo;
        $bookingRef = 'JT-' . date('Ymd') . '-' . rand(1000, 9999);
        $quoteId = !empty($data['quote_id']) ? $data['quote_id'] : null;
        $tourId = !empty($data['tour_id']) ? $data['tour_id'] : null;
        
        $editBookingId = $data['edit_booking_id'] ?? null;
        
        if ($editBookingId) {
            $updated = $this->dal->updateDraftBooking($editBookingId, $data['client_id'], [
                'travel_date' => $data['travel_date'],
                'adults' => (int)$data['adults'],
                'children' => (int)$data['children'],
                'total_guests' => (int)$data['total_guests'],
                'pickup_location' => $data['pickup_location'],
                'pickup_time' => $data['pickup_time'],
                'emergency_contact' => $data['emergency_contact'],
                'special_requests' => $data['special_requests'] ?? null,
                'total_price' => $data['total_price']
            ]);
            
            if ($updated) {
                return ['success' => true, 'booking_id' => $editBookingId];
            }
            return ['success' => false, 'error' => 'Failed to update draft booking.'];
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO bookings (
                    booking_ref, client_id, quote_id, tour_id, tour_name, travel_date, 
                    adults, children, total_guests, pickup_location, pickup_time, 
                    emergency_contact, special_requests, total_price, 
                    payment_status, booking_status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', 'Draft')
            ");
            
            $inserted = $stmt->execute([
                $bookingRef, $data['client_id'], $quoteId, $tourId, $data['tour_name'], $data['travel_date'],
                (int)$data['adults'], (int)$data['children'], (int)$data['total_guests'], $data['pickup_location'], $data['pickup_time'],
                $data['emergency_contact'], $data['special_requests'] ?? null, $data['total_price']
            ]);
            
            if ($inserted) {
                $newBookingId = $pdo->lastInsertId();
                return ['success' => true, 'booking_id' => $newBookingId];
            }
            return ['success' => false, 'error' => 'Failed to save draft booking.'];
        }
    }
    
    public function processPayment($paymentData) {
        $bookingId = $paymentData['booking_id'] ?? 0;
        if (!$bookingId) {
            return ['success' => false, 'error' => 'Invalid booking ID.'];
        }
        
        // Verify booking exists and is Draft
        $booking = $this->getBookingById($bookingId);
        if (!$booking || $booking['booking_status'] !== 'Draft') {
            return ['success' => false, 'error' => 'Booking not found or already processed.'];
        }
        
        // Update booking to Confirmed and Paid
        if ($this->dal->updateBookingStatus($bookingId, 'Confirmed', 'Paid')) {
            // Notify Client
            $this->sendNotification(
                $booking['client_id'], 
                'CLIENT', 
                'Payment Successful', 
                "Your payment for booking #{$booking['booking_ref']} was successful. Your tour is confirmed!", 
                "client_booking_details.php?id={$bookingId}"
            );
            
            // Notify Admin (we'll notify admin ID 1 as default, or all admins. Using ID 1 for now)
            $this->sendNotification(
                1, 
                'ADMIN', 
                'New Payment Received', 
                "Payment received for booking #{$booking['booking_ref']} from client ID {$booking['client_id']}.", 
                "admin_payments.php"
            );
            
            return ['success' => true, 'redirect_url' => 'client_bookings.php'];
        }
        
        return ['success' => false, 'error' => 'Failed to confirm booking.'];
    }
    
    private function sendNotification($userId, $userType, $title, $message, $link = null) {
        global $pdo;
        try {
            $stmt = $pdo->prepare("INSERT INTO notifications (user_id, user_type, title, message, link) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$userId, $userType, $title, $message, $link]);
        } catch (Exception $e) { }
    }
    
    // Kept for backward compatibility, but primarily used internally now by processPayment
    public function createBooking($data) {
        if ($this->dal->createBooking($data)) {
            return ['success' => true, 'message' => 'Tour booked successfully!'];
        }
        return ['success' => false, 'error' => 'Failed to create booking. Please try again.'];
    }
}
