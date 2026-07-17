<?php
/**
 * Ultra Realistic Database Seeder for J Tours
 * Run via CLI: php database/realistic_seed.php
 * Or via browser: http://localhost/.../database/realistic_seed.php
 */

require_once __DIR__ . '/../config/db.php';

try {
    // $pdo is already defined in config/db.php
    
    // Disable FK checks to truncate tables
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    
    echo "<h2>Starting Ultra-Realistic Database Seed...</h2>\n";
    
    // 1. Truncate Tables
    $tables = [
        'users', 'destinations', 'destination_photos', 'destination_tours', 'tours', 'tour_categories', 'places', 'custom_tour_requests', 
        'quotes', 'quote_line_items', 'quote_templates', 'quote_template_items',
        'bookings', 'testimonials', 'client_experiences', 'client_experience_photos', 'tour_reviews', 'wishlists', 'feedbacks', 'notifications',
        'contact_messages', 'newsletter_subscribers'
    ];
    
    foreach ($tables as $table) {
        try {
            $pdo->exec("TRUNCATE TABLE `$table`");
            echo "Truncated table: $table<br>\n";
        } catch (PDOException $e) {
            echo "<span style='color:orange'>Skipped or error truncating $table: " . $e->getMessage() . "</span><br>\n";
        }
    }
    
    // 2. Seed Users
    $passwordHash = password_hash('Client@123', PASSWORD_BCRYPT);
    $adminHash = password_hash('Admin@123', PASSWORD_BCRYPT);
    
    $usersData = [
        ['Jaliya Weerasinghe', 'admin@jtours.lk', '0753519396', 'Sri Lanka', $adminHash, 'ADMIN'],
        ['Sarah Jenkins', 'sarah.j@example.com', '+44 7911 123456', 'United Kingdom', $passwordHash, 'CLIENT'],
        ['Michael Chen', 'mchen.travels@example.com', '+61 491 570 110', 'Australia', $passwordHash, 'CLIENT'],
        ['Emma Thompson', 'emma.t@example.com', '+1 555 0198 232', 'United States', $passwordHash, 'CLIENT'],
        ['David Müller', 'david.muller@example.de', '+49 151 2345 6789', 'Germany', $passwordHash, 'CLIENT'],
        ['Priya Sharma', 'priya.sharma90@example.in', '+91 98765 43210', 'India', $passwordHash, 'CLIENT'],
        ['Lucas Silva', 'lucas.silva@example.br', '+55 11 99999 9999', 'Brazil', $passwordHash, 'CLIENT'],
        ['Sophie Martin', 'sophie.m@example.fr', '+33 6 12 34 56 78', 'France', $passwordHash, 'CLIENT'],
        ['Test Client', 'client@jtours.lk', '0771234567', 'Sri Lanka', password_hash('Client@123', PASSWORD_BCRYPT), 'CLIENT']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, mobile, country, password, role) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($usersData as $u) {
        $stmt->execute($u);
    }
    echo "Seeded " . count($usersData) . " users.<br>\n";
    
    // 3. Seed Destinations
    $destData = [
        ['Sri Lanka', 'assets/images/destinations/srilanka.webp', 450],
        ['India', 'assets/images/destinations/india.webp', 320],
        ['Maldives', 'assets/images/destinations/maldives.webp', 280],
        ['Singapore', 'assets/images/destinations/singapore.webp', 210],
        ['Malaysia', 'assets/images/destinations/malaysia.webp', 185],
        ['Nepal', 'assets/images/destinations/nepal.webp', 150]
    ];
    $stmt = $pdo->prepare("INSERT INTO destinations (name, image_url, booking_count) VALUES (?, ?, ?)");
    foreach ($destData as $d) {
        $stmt->execute($d);
    }
    echo "Seeded " . count($destData) . " destinations.<br>\n";
    
    // 3b. Seed Tour Categories
    $categories = [
        ['Cultural', 'cultural', 'fa-monument', 1],
        ['Honeymoon', 'honeymoon', 'fa-heart', 2],
        ['Adventure', 'adventure', 'fa-hiking', 3],
        ['Family', 'family', 'fa-users', 4],
        ['Cricket', 'cricket', 'fa-baseball-ball', 5]
    ];
    if ($pdo->query("SHOW TABLES LIKE 'tour_categories'")->rowCount() > 0) {
        $stmt = $pdo->prepare("INSERT INTO tour_categories (name, slug, icon_class, sort_order, is_active) VALUES (?, ?, ?, ?, 1)");
        foreach ($categories as $cat) {
            $stmt->execute($cat);
        }
        echo "Seeded tour categories.<br>\n";
    }
    
    // 3c. Seed Places
    $placesData = [
        ['Taj Mahal', 'visit', 'Cultural', 2, 'Iconic marble mausoleum in Agra.', 'The Taj Mahal is an ivory-white marble mausoleum on the right bank of the river Yamuna in the Indian city of Agra.', 27.1751, 78.0421, '2-3 hours', 'Must See', 'assets/images/places/taj_mahal.jpg'],
        ['Yala National Park', 'wildlife', 'Wildlife', 1, 'Famous for leopards.', 'Yala National Park is a huge area of forest, grassland and lagoons bordering the Indian Ocean, in southeast Sri Lanka.', 6.3768, 81.5204, '4-5 hours', 'Safari', 'assets/images/places/yala.jpg']
    ];
    if ($pdo->query("SHOW TABLES LIKE 'places'")->rowCount() > 0) {
        $stmt = $pdo->prepare("INSERT INTO places (name, type, place_label, destination_id, short_description, full_description, latitude, longitude, estimated_duration, highlight_label, main_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($placesData as $p) {
            $stmt->execute($p);
        }
        echo "Seeded places.<br>\n";
    }
    
    // 4. Seed Tours
    $toursData = [
        [
            'title' => 'Golden Triangle Tour - India',
            'subtitle' => 'Delhi, Agra, Jaipur',
            'location' => 'India',
            'price' => 95000,
            'special_offer' => 'Free Airport Transfer',
            'group_size' => '2-12 Pax',
            'duration' => '6 Days / 5 Nights',
            'overview' => 'Experience the rich cultural heritage of India visiting the iconic Taj Mahal, the pink city of Jaipur, and the bustling streets of Delhi.',
            'cover_image' => 'assets/images/tours/india.webp',
            'category' => 'Cultural',
            'is_popular' => 1,
            'is_best_seller' => 0
        ],
        [
            'title' => 'Tropical Paradise Retreat',
            'subtitle' => 'Male, Maafushi',
            'location' => 'Maldives',
            'price' => 145000,
            'special_offer' => 'Complimentary Spa Voucher',
            'group_size' => '2-4 Pax',
            'duration' => '4 Days / 3 Nights',
            'overview' => 'Unwind in the pristine beaches of the Maldives. Stay in luxury overwater bungalows and snorkel in crystal clear waters.',
            'cover_image' => 'assets/images/tours/maldives.webp',
            'category' => 'Honeymoon',
            'is_popular' => 1,
            'is_best_seller' => 1
        ],
        [
            'title' => 'Sri Lanka Wildlife Safari',
            'subtitle' => 'Yala, Udawalawe, Ella',
            'location' => 'Sri Lanka',
            'price' => 75000,
            'special_offer' => 'Jeep Safari Included',
            'group_size' => '2-8 Pax',
            'duration' => '7 Days / 6 Nights',
            'overview' => 'Discover the incredible biodiversity of Sri Lanka. Spot leopards in Yala, elephants in Udawalawe, and enjoy the scenic hill country in Ella.',
            'cover_image' => 'assets/images/tours/srilanka.webp',
            'category' => 'Adventure',
            'is_popular' => 0,
            'is_best_seller' => 1
        ],
        [
            'title' => 'Singapore City Explorer',
            'subtitle' => 'Marina Bay, Sentosa, Gardens by the Bay',
            'location' => 'Singapore',
            'price' => 120000,
            'special_offer' => '',
            'group_size' => '1-10 Pax',
            'duration' => '5 Days / 4 Nights',
            'overview' => 'Explore the modern marvels of Singapore, from the iconic Marina Bay Sands to the futuristic Gardens by the Bay.',
            'cover_image' => 'assets/images/tours/singapore.webp',
            'category' => 'Family',
            'is_popular' => 1,
            'is_best_seller' => 0
        ],
        [
            'title' => 'Himalayan Trekking Adventure',
            'subtitle' => 'Kathmandu, Pokhara, Annapurna Base',
            'location' => 'Nepal',
            'price' => 88000,
            'special_offer' => 'Free Trekking Gear Rental',
            'group_size' => '4-15 Pax',
            'duration' => '10 Days / 9 Nights',
            'overview' => 'A breathtaking journey through the Himalayas. Experience local sherpa culture and witness the worlds highest peaks.',
            'cover_image' => 'assets/images/tours/nepal.webp',
            'category' => 'Adventure',
            'is_popular' => 0,
            'is_best_seller' => 0
        ],
        [
            'title' => 'India Cricket Tour 2026',
            'subtitle' => 'Mumbai, Kolkata, Chennai',
            'location' => 'India',
            'price' => 110000,
            'special_offer' => 'VIP Match Tickets Included',
            'group_size' => '10-30 Pax',
            'duration' => '8 Days / 7 Nights',
            'overview' => 'Follow the ultimate cricket experience across India\'s most iconic stadiums. Includes premium seating, stadium tours, and cultural sightseeing.',
            'cover_image' => 'assets/images/tours/cricket.webp',
            'category' => 'Cricket',
            'is_popular' => 1,
            'is_best_seller' => 1
        ]
    ];
    
    $stmt = $pdo->prepare("INSERT INTO tours (title, subtitle, location, price, special_offer, group_size, duration, overview, cover_image, category, is_popular, is_best_seller, itinerary, inclusions, exclusions, highlights) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $dummyJson = json_encode(['Day 1: Arrival and Welcome', 'Day 2: City Tour', 'Day 3: Departure']);
    $dummyInc = json_encode(['Accommodation', 'Breakfast', 'Airport Transfers']);
    $dummyExc = json_encode(['Flights', 'Visa Fees', 'Personal Expenses']);
    $dummyHigh = json_encode(['Luxury Hotels', 'Expert Guide', 'Scenic Views']);
    
    foreach ($toursData as $t) {
        $stmt->execute([
            $t['title'], $t['subtitle'], $t['location'], $t['price'], $t['special_offer'], 
            $t['group_size'], $t['duration'], $t['overview'], $t['cover_image'], 
            $t['category'], $t['is_popular'], $t['is_best_seller'],
            $dummyJson, $dummyInc, $dummyExc, $dummyHigh
        ]);
    }
    echo "Seeded " . count($toursData) . " tours.<br>\n";
    
    // 5. Seed Custom Tour Requests
    $requestData = [
        [2, 'Sri Lanka', 'Cultural Triangle', 'Family', '2026-08-10', '2026-08-20', 10, 2, 2, '4 Star', 'Double', 'Private Car', 'Half Board', 'English', 'CMB Airport', 'CONFIRMED'],
        [3, 'Maldives', 'Male to Resort', 'Honeymoon', '2026-09-01', '2026-09-05', 4, 2, 0, '5 Star Luxury', 'Water Villa', 'Speedboat', 'All Inclusive', 'English', 'MLE Airport', 'QUOTE_DRAFTED'],
        [4, 'India', 'Golden Triangle', 'Cultural', '2026-10-15', '2026-10-22', 7, 4, 0, '3 Star', 'Twin', 'Minivan', 'Bed & Breakfast', 'English', 'DEL Airport', 'PENDING_REVIEW'],
        [5, 'Nepal', 'Everest Base Camp', 'Adventure', '2026-11-05', '2026-11-20', 15, 1, 0, 'Budget', 'Single', 'Domestic Flight & Trek', 'Full Board', 'German', 'KTM Airport', 'AWAITING_CONFIRMATION'],
        [9, 'Singapore', 'City & Sentosa', 'Family', '2026-12-10', '2026-12-15', 5, 2, 1, '4 Star', 'Family Room', 'Private Transfer', 'Breakfast Only', 'English', 'SIN Airport', 'CONFIRMED']
    ];
    echo "Seeding custom tour requests...<br>\n";
    $stmt = $pdo->prepare("INSERT INTO custom_tour_requests (client_id, destination, route, tour_category, start_date, end_date, duration_days, adults, children, hotel_category, room_type, transport_preference, meal_plan, preferred_language, pickup_location, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($requestData as $r) {
        $stmt->execute($r);
    }
    echo "Seeded " . count($requestData) . " custom tour requests.<br>\n";
    
    // 6. Seed Quotes
    $quotesData = [
        [1, 2, 'ACCEPTED', 250000.00, '2026-07-31'], // Request 1 (Client 2)
        [2, 3, 'PENDING_CLIENT_APPROVAL', 380000.00, '2026-08-15'], // Request 2 (Client 3)
        [4, 5, 'PENDING_CLIENT_APPROVAL', 120000.00, '2026-09-30'], // Request 4 (Client 5)
        [5, 9, 'ACCEPTED', 195000.00, '2026-11-01'] // Request 5 (Test Client)
    ];
    echo "Seeding quotes...<br>\n";
    $stmt = $pdo->prepare("INSERT INTO quotes (request_id, client_id, status, total_amount, valid_until) VALUES (?, ?, ?, ?, ?)");
    foreach ($quotesData as $q) {
        $stmt->execute($q);
    }
    echo "Seeded quotes.<br>\n";
    
    // 6b. Seed Quote Line Items
    $lineItems = [
        [1, '4 Star Hotels for 10 Nights', 10000, 10],
        [1, 'Private AC Van with Driver', 8000, 10],
        [1, 'Sigiriya, Dambulla, Yala Entrance Fees', 70000, 1],
        [2, '5 Nights Water Villa', 60000, 5],
        [2, 'Speedboat Return Transfer', 80000, 1]
    ];
    echo "Seeding quote line items...<br>\n";
    $stmt = $pdo->prepare("INSERT INTO quote_line_items (quote_id, description, unit_cost, quantity) VALUES (?, ?, ?, ?)");
    foreach ($lineItems as $l) {
        $stmt->execute($l);
    }
    echo "Seeded quotes and line items.<br>\n";
    
    // 6c. Seed Quote Templates
    if ($pdo->query("SHOW TABLES LIKE 'quote_templates'")->rowCount() > 0) {
        $stmt = $pdo->prepare("INSERT INTO quote_templates (id, name, description) VALUES (1, 'Standard Sri Lanka Tour', 'Template for 7-day SL tour')");
        $stmt->execute();
        $stmt2 = $pdo->prepare("INSERT INTO quote_template_items (template_id, description, default_cost, default_quantity) VALUES (1, 'Private AC Van with Driver', 5000, 7), (1, '4 Star Hotels', 10000, 6)");
        $stmt2->execute();
        echo "Seeded quote templates.<br>\n";
    }
    
    // 7. Seed Bookings
    $bookingsData = [
        ['JT-2026-0001', 2, 'Sri Lanka Wildlife Safari', '2026-08-15', 'Paid', 'Confirmed', '2026-06-15 10:30:00'],
        ['JT-2026-0002', 3, 'Tropical Paradise Retreat', '2026-09-01', 'Partial', 'Pending', '2026-06-20 14:45:00'],
        ['JT-2026-0003', 4, 'Golden Triangle Tour - India', '2026-10-10', 'Pending', 'Pending', '2026-06-25 09:15:00'],
        ['JT-2026-0004', 5, 'Himalayan Trekking Adventure', '2025-11-10', 'Paid', 'Confirmed', '2025-08-12 11:00:00'], // Past booking
        ['JT-2026-0005', 9, 'Singapore City Explorer', '2026-12-10', 'Paid', 'Confirmed', '2026-07-01 16:20:00'],
        ['JT-2026-0006', 9, 'India Cricket Tour 2026', '2026-03-15', 'Paid', 'Confirmed', '2025-12-10 10:00:00'] // Past booking for test client
    ];
    $stmt = $pdo->prepare("INSERT INTO bookings (booking_ref, client_id, tour_name, travel_date, payment_status, booking_status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
    foreach ($bookingsData as $b) {
        $stmt->execute($b);
    }
    echo "Seeded " . count($bookingsData) . " bookings.<br>\n";
    
    // 8. Seed Testimonials & Reviews
    $reviewsData = [
        [5, 'Nepal was absolutely breathtaking! The guide was extremely professional and the views were out of this world.', 5, 'APPROVED'],
        [9, 'The cricket tour in India was a dream come true. Perfect seating and great hotels.', 5, 'APPROVED'],
        [2, 'Sri Lanka safari was great, but the jeep broke down for an hour. Otherwise fantastic trip.', 4, 'APPROVED'],
        [3, 'Maldives resort was exactly as pictured. Crystal clear waters and excellent service.', 5, 'PENDING']
    ];
    $stmt = $pdo->prepare("INSERT INTO testimonials (client_id, review_text, rating, status) VALUES (?, ?, ?, ?)");
    foreach ($reviewsData as $r) {
        $stmt->execute($r);
    }
    
    $tourReviews = [
        [5, 5, 5, 'Incredible experience trekking the Himalayas. Highly recommended!'],
        [6, 9, 5, 'Unforgettable cricket tour! JTours organized everything perfectly.'],
        [3, 2, 4, 'Saw leopards and elephants, but the hotel could have been better.']
    ];
    if ($pdo->query("SHOW TABLES LIKE 'tour_reviews'")->rowCount() > 0) {
        $stmt = $pdo->prepare("INSERT INTO tour_reviews (tour_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
        foreach ($tourReviews as $tr) {
            $stmt->execute($tr);
        }
    }
    echo "Seeded testimonials and reviews.<br>\n";
    
    // 8b. Seed Client Experiences
    if ($pdo->query("SHOW TABLES LIKE 'client_experiences'")->rowCount() > 0) {
        $stmt = $pdo->prepare("INSERT INTO client_experiences (id, full_name, email, country, destination, trip_date, rating, title, story, trip_type, status) VALUES (1, 'Sarah Jenkins', 'sarah.j@example.com', 'United Kingdom', 'Sri Lanka', '2026-05-10', 5, 'An Amazing Safari', 'We saw so many animals, it was incredible!', 'Family Trip', 'APPROVED')");
        $stmt->execute();
        if ($pdo->query("SHOW TABLES LIKE 'client_experience_photos'")->rowCount() > 0) {
            $stmt2 = $pdo->prepare("INSERT INTO client_experience_photos (experience_id, photo_path, sort_order) VALUES (1, 'assets/images/experiences/safari1.jpg', 0)");
            $stmt2->execute();
        }
        echo "Seeded client experiences.<br>\n";
    }
    
    // 9. Seed Wishlists
    $wishlistsData = [
        [9, 1], [9, 2], [9, 6], // Test Client wants India, Maldives, Cricket
        [2, 3], [2, 4], // Sarah wants SL, Singapore
        [4, 5], [4, 2] // Emma wants Nepal, Maldives
    ];
    if ($pdo->query("SHOW TABLES LIKE 'wishlists'")->rowCount() > 0) {
        $stmt = $pdo->prepare("INSERT INTO wishlists (user_id, tour_id) VALUES (?, ?)");
        foreach ($wishlistsData as $w) {
            $stmt->execute($w);
        }
        echo "Seeded wishlists.<br>\n";
    }
    
    // 10. Seed Feedbacks
    $feedbackData = [
        ['James Wilson', 'james.w@example.com', 'General Experience', 'Your website is very easy to use. Loved the booking process!', '2026-06-28 14:30:00'],
        ['Linda Brown', 'linda.b@example.com', 'Bug Report', 'The customize tour page threw an error when I tried to submit a large PDF file.', '2026-06-30 09:15:00'],
        ['Test Client', 'client@jtours.lk', 'Feature Request', 'Would love to see more European destinations added in the future.', '2026-07-01 11:20:00']
    ];
    if ($pdo->query("SHOW TABLES LIKE 'feedbacks'")->rowCount() > 0) {
        $stmt = $pdo->prepare("INSERT INTO feedbacks (name, email, subject, message, created_at) VALUES (?, ?, ?, ?, ?)");
        foreach ($feedbackData as $f) {
            $stmt->execute($f);
        }
        echo "Seeded feedbacks.<br>\n";
    }
    
    // 10b. Seed Contact Messages & Newsletter
    if ($pdo->query("SHOW TABLES LIKE 'contact_messages'")->rowCount() > 0) {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES ('John Doe', 'john@example.com', '1234567890', 'Inquiry', 'I would like to know more about the SL tour.')");
        $stmt->execute();
        echo "Seeded contact messages.<br>\n";
    }
    if ($pdo->query("SHOW TABLES LIKE 'newsletter_subscribers'")->rowCount() > 0) {
        $stmt = $pdo->prepare("INSERT INTO newsletter_subscribers (email) VALUES ('john@example.com'), ('sarah.j@example.com')");
        $stmt->execute();
        echo "Seeded newsletter subscribers.<br>\n";
    }
    
    // 11. Seed Notifications
    $notifData = [
        [1, 'ADMIN', 'New Booking Received', 'Client Sarah Jenkins booked Sri Lanka Wildlife Safari.', 'admin_bookings.php', 0],
        [1, 'ADMIN', 'New Custom Tour Request', 'Client Emma Thompson requested a tour to India.', 'admin_custom_tours.php', 0],
        [9, 'CLIENT', 'Quote Drafted', 'Admin drafted a quote for your Singapore request.', 'client_quotes.php', 0],
        [9, 'CLIENT', 'Payment Received', 'Your payment for Singapore City Explorer was successful.', 'client_payments.php', 1]
    ];
    if ($pdo->query("SHOW TABLES LIKE 'notifications'")->rowCount() > 0) {
        $stmt = $pdo->prepare("INSERT INTO notifications (user_id, user_type, title, message, link, is_read) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($notifData as $n) {
            $stmt->execute($n);
        }
        echo "Seeded notifications.<br>\n";
    }
    
    // Re-enable FK checks
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
    
    echo "<h3 style='color:green;'>Database successfully seeded with ultra-realistic data!</h3>";

} catch (Exception $e) {
    echo "<h3 style='color:red;'>Error during seeding: " . $e->getMessage() . "</h3>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>
