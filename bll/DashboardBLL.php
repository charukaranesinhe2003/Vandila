<?php
class DashboardBLL {
    private $dal;
    
    public function __construct(DashboardDAL $dal) {
        $this->dal = $dal;
    }
    
    public function getDashboardData($start = null, $end = null) {
        return [
            'total_requests' => $this->dal->getTotalRequests($start, $end),
            'pending_requests' => $this->dal->getPendingRequestsCount($start, $end),
            'total_quotes' => $this->dal->getTotalQuotes($start, $end),
            'total_bookings' => $this->dal->getConfirmedBookings($start, $end),
            'monthly_revenue' => $this->dal->getRevenue($start, $end),
            'active_tours' => $this->dal->getActiveToursCount(),
            'pending_testimonials' => $this->dal->getPendingTestimonials(),
            'requests' => $this->dal->getRecentRequests(10),
            'pending_quote_tasks' => $this->dal->getPendingQuoteTasks(5),
            'top_destinations' => $this->dal->getTopDestinations(4),
            'total_destinations' => $this->dal->getTotalDestinations(),
            'total_places' => $this->dal->getTotalPlaces(),
            'total_hotels' => $this->dal->getTotalHotels(),
            'total_subscribers' => $this->dal->getTotalSubscribers(),
            'total_contact_messages' => $this->dal->getTotalContactMessages(),
            'recent_subscribers' => $this->dal->getRecentSubscribers(5),
            'recent_contact_messages' => $this->dal->getRecentContactMessages(5)
        ];
    }
    
    public function getClientDashboardData($clientId) {
        return $this->dal->getClientDashboardData($clientId);
    }
}
