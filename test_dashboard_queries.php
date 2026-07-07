<?php
require_once __DIR__ . '/config/init.php';
try {
    global $pdo;
    $dal = new DashboardDAL($pdo);
    echo "Requests: " . $dal->getTotalRequests('2020-01-01', '2030-01-01') . "\n";
    echo "Quotes: " . $dal->getTotalQuotes('2020-01-01', '2030-01-01') . "\n";
    echo "Bookings: " . $dal->getConfirmedBookings('2020-01-01', '2030-01-01') . "\n";
    echo "Pending Requests: " . $dal->getPendingRequestsCount('2020-01-01', '2030-01-01') . "\n";
    echo "Revenue: " . $dal->getRevenue('2020-01-01', '2030-01-01') . "\n";
    echo "SUCCESS";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
