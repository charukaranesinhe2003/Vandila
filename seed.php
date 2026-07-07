<?php
require_once __DIR__ . '/config/init.php';

echo "<h1>Seeding Database...</h1>";

try {
    global $pdo;

    // 1. Seed Dummy Users (Clients)
    $users = [
        ['Anushka Perera', 'anushka@example.com', '0771234567', 'Sri Lanka'],
        ['Rohan Dissanayake', 'rohan@example.com', '0719876543', 'Australia'],
        ['Nadeesha Silva', 'nadeesha@example.com', '0765554444', 'UK']
    ];

    $clientIds = [];
    $stmt = $pdo->prepare("INSERT IGNORE INTO users (full_name, email, mobile, country, password, role) VALUES (?, ?, ?, ?, 'hashed_pass_123', 'CLIENT')");
    
    foreach ($users as $u) {
        $stmt->execute([$u[0], $u[1], $u[2], $u[3]]);
        // Fetch ID
        $idStmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $idStmt->execute([$u[1]]);
        $clientIds[] = $idStmt->fetchColumn();
    }
    
    echo "<p>Users seeded successfully.</p>";

    // 2. Seed Custom Tour Requests
    if (!empty($clientIds)) {
        // Clear old ones just for a fresh start (optional, I will just append)
        $reqs = [
            [
                $clientIds[0], 'Sri Lanka', 'Colombo, Kandy, Nuwara Eliya', 'Family Tour', '2025-09-15', '2025-09-22', 8, 4, 0, '4 Star', 'Deluxe Room', 'Private Vehicle', 'Breakfast & Dinner', 'English', 'Colombo', '["Sightseeing", "Trekking"]', 100000, 120000, 'We need a baby seat in the car.', 'PENDING_REVIEW'
            ],
            [
                $clientIds[1], 'India', 'Golden Triangle', 'Adventure', '2025-10-10', '2025-10-17', 8, 2, 0, '3 Star', 'Standard Room', 'Train', 'Breakfast Only', 'English', 'Delhi', '["Sightseeing"]', 80000, 100000, 'Vegetarian meals only.', 'QUOTE_DRAFTED'
            ],
            [
                $clientIds[2], 'Maldives', 'Male, Maafushi', 'Honeymoon', '2025-11-05', '2025-11-11', 7, 2, 0, '5 Star', 'Water Villa', 'Speedboat', 'All Inclusive', 'English', 'Male Airport', '["Scuba Diving", "Photography"]', 200000, 250000, 'Ocean view room please.', 'CONFIRMED'
            ],
            [
                $clientIds[0], 'Nepal', 'Kathmandu, Pokhara', 'Adventure', '2025-12-01', '2025-12-10', 10, 6, 0, '3 Star', 'Standard Room', 'Private Vehicle', 'Breakfast & Dinner', 'English', 'Kathmandu', '["Trekking"]', 120000, 150000, 'Need an experienced trekking guide.', 'AWAITING_CONFIRMATION'
            ]
        ];
        
        $reqStmt = $pdo->prepare("INSERT INTO custom_tour_requests 
            (client_id, destination, route, tour_category, start_date, end_date, duration_days, adults, children, hotel_category, room_type, transport_preference, meal_plan, preferred_language, pickup_location, activities, budget_min, budget_max, special_requests, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
        foreach ($reqs as $r) {
            $reqStmt->execute($r);
        }
        
        echo "<p>Custom Tour Requests seeded successfully.</p>";
    }

    echo "<h3>Done! You can now view your Dashboard.</h3>";
    echo "<a href='admin_dashboard.php'>Go to Dashboard</a> | <a href='admin_custom_tours.php'>Go to Custom Tours</a>";

} catch (PDOException $e) {
    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
}
