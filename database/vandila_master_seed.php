<?php
/**
 * Master Database Seeder for Vandila Tours
 * Completely wipes the database and seeds destinations, places, tours, hotels, and user experiences.
 * Run via browser: http://localhost/Vandila/Vandila_tours/database/vandila_master_seed.php
 */

$root = dirname(__DIR__);
require_once $root . '/config/db.php';

try {
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    echo "<h2>Starting Vandila Master Seed...</h2>\n";

    // 1. Truncate Tables
    $tables = [
        'users', 'destinations', 'destination_photos', 'destination_tours', 'tours', 'tour_categories', 'places', 
        'custom_tour_requests', 'quotes', 'quote_line_items', 'quote_templates', 'quote_template_items',
        'bookings', 'testimonials', 'client_experiences', 'client_experience_photos', 'tour_reviews', 'wishlists', 
        'feedbacks', 'notifications', 'contact_messages', 'newsletter_subscribers', 
        'hotels', 'hotel_rooms', 'tour_hotel_options', 'tour_places', 'tour_destinations'
    ];
    
    foreach ($tables as $table) {
        try {
            if ($pdo->query("SHOW TABLES LIKE '$table'")->rowCount() > 0) {
                $pdo->exec("TRUNCATE TABLE `$table`");
            }
        } catch (PDOException $e) { }
    }
    echo "Wiped old data.<br>\n";

    // 2. Users
    $adminHash = password_hash('Admin@123', PASSWORD_BCRYPT);
    $pdo->exec("INSERT INTO users (full_name, email, mobile, country, password, role) VALUES ('Admin', 'admin@vandilatours.com', '0771234567', 'Sri Lanka', '$adminHash', 'ADMIN')");

    // 3. Destinations
    $destinations = [
        ['slug'=>'sigiriya', 'name'=>'Sigiriya', 'category'=>'Cultural', 'lat'=>7.9541, 'lon'=>80.7583, 'desc'=>'Ancient rock fortress and palace ruin.', 'img'=>'sigiriya_rock.png'],
        ['slug'=>'ella', 'name'=>'Ella', 'category'=>'Hill Country', 'lat'=>6.8667, 'lon'=>81.0466, 'desc'=>'Famous for Nine Arch Bridge and tea plantations.', 'img'=>'ella_bridge.png'],
        ['slug'=>'yala', 'name'=>'Yala', 'category'=>'Wildlife', 'lat'=>6.3768, 'lon'=>81.5204, 'desc'=>'National park known for leopards and elephants.', 'img'=>'yala_leopard.png'],
        ['slug'=>'mirissa', 'name'=>'Mirissa', 'category'=>'Beach', 'lat'=>5.9483, 'lon'=>80.4716, 'desc'=>'Tropical beach and whale watching hotspot.', 'img'=>'mirissa_beach.png'],
        ['slug'=>'kandy', 'name'=>'Kandy', 'category'=>'Cultural', 'lat'=>7.2906, 'lon'=>80.6337, 'desc'=>'Home to the Temple of the Tooth Relic.', 'img'=>'kandy_temple.png'],
        ['slug'=>'nuwara-eliya', 'name'=>'Nuwara Eliya', 'category'=>'Hill Country', 'lat'=>6.9708, 'lon'=>80.7829, 'desc'=>'Little England of Sri Lanka.', 'img'=>'kandy_temple.png'],
        ['slug'=>'trincomalee', 'name'=>'Trincomalee (Nilaveli)', 'category'=>'Beach', 'lat'=>8.5818, 'lon'=>81.2336, 'desc'=>'Pristine east coast beaches.', 'img'=>'mirissa_beach.png'],
        ['slug'=>'wadduwa', 'name'=>'Wadduwa', 'category'=>'Beach', 'lat'=>6.6713, 'lon'=>79.9329, 'desc'=>'Palm-fringed golden beaches.', 'img'=>'mirissa_beach.png'],
        ['slug'=>'kalutara', 'name'=>'Kalutara', 'category'=>'Beach', 'lat'=>6.5854, 'lon'=>79.9607, 'desc'=>'Historic town with beautiful coastal resorts.', 'img'=>'mirissa_beach.png'],
        ['slug'=>'colombo', 'name'=>'Colombo', 'category'=>'City', 'lat'=>6.9271, 'lon'=>79.8612, 'desc'=>'Commercial capital of Sri Lanka.', 'img'=>'ella_bridge.png'],
    ];

    $destStmt = $pdo->prepare("INSERT INTO destinations (slug, name, header_text, description, category, latitude, longitude, image_url, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $destIds = [];
    foreach ($destinations as $i => $d) {
        $destStmt->execute([$d['slug'], $d['name'], $d['name'], $d['desc'], $d['category'], $d['lat'], $d['lon'], 'assets/images/tours/'.$d['img'], $i]);
        $destIds[$d['slug']] = $pdo->lastInsertId();
    }
    echo "Seeded ".count($destinations)." destinations.<br>\n";

    // 3.5 Places & Activities
    $places = [
        ['name'=>'Sigiriya Rock Fortress', 'type'=>'cultural', 'dest'=>'sigiriya', 'lat'=>7.9570, 'lon'=>80.7603, 'duration'=>'3 Hours', 'activities'=>json_encode(['Rock Climbing', 'Photography', 'History Tour'])],
        ['name'=>'Temple of the Tooth', 'type'=>'cultural', 'dest'=>'kandy', 'lat'=>7.2936, 'lon'=>80.6413, 'duration'=>'2 Hours', 'activities'=>json_encode(['Cultural Tour', 'Buddhist Rituals', 'Museum Visit'])],
        ['name'=>'Yala Safari Experience', 'type'=>'wildlife', 'dest'=>'yala', 'lat'=>6.3533, 'lon'=>81.5173, 'duration'=>'4-5 Hours', 'activities'=>json_encode(['Jeep Safari', 'Leopard Spotting', 'Bird Watching'])],
        ['name'=>'Nine Arches Bridge', 'type'=>'viewpoint', 'dest'=>'ella', 'lat'=>6.8767, 'lon'=>81.0608, 'duration'=>'1.5 Hours', 'activities'=>json_encode(['Sightseeing', 'Photography', 'Hiking'])],
        ['name'=>'Whale Watching', 'type'=>'activity', 'dest'=>'mirissa', 'lat'=>5.9452, 'lon'=>80.4578, 'duration'=>'4 Hours', 'activities'=>json_encode(['Boat Tour', 'Whale Spotting', 'Marine Biology'])],
        ['name'=>'Galle Face Green', 'type'=>'visit', 'dest'=>'colombo', 'lat'=>6.9248, 'lon'=>79.8443, 'duration'=>'2 Hours', 'activities'=>json_encode(['Street Food', 'Sunset Viewing', 'City Walk'])],
        ['name'=>'Pigeon Island National Park', 'type'=>'wildlife', 'dest'=>'trincomalee', 'lat'=>8.7214, 'lon'=>81.1983, 'duration'=>'3 Hours', 'activities'=>json_encode(['Snorkeling', 'Scuba Diving', 'Beach Relaxation'])]
    ];
    $placeStmt = $pdo->prepare("INSERT INTO places (name, type, destination_id, latitude, longitude, estimated_duration, activities, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
    $placeIds = [];
    foreach ($places as $p) {
        $dId = isset($destIds[$p['dest']]) ? $destIds[$p['dest']] : null;
        $placeStmt->execute([$p['name'], $p['type'], $dId, $p['lat'], $p['lon'], $p['duration'], $p['activities']]);
        $placeIds[$p['dest']] = $pdo->lastInsertId(); // Store first place id per destination for mapping
    }
    echo "Seeded ".count($places)." realistic places and activities.<br>\n";

    // 4. Hotels
    $hotels = [
        ['slug'=>'nilaveli-beach', 'name'=>'Nilaveli Beach Hotel', 'location'=>'Trincomalee', 'lat'=>8.6811, 'lon'=>81.1927, 'desc'=>'Located on the pristine east coast.', 'rooms'=>[
            ['name'=>'Standard A/C', 'price'=>95, 'bb'=>80, 'fb'=>125],
            ['name'=>'Deluxe Room', 'price'=>120, 'bb'=>105, 'fb'=>150],
            ['name'=>'Ocean Premier', 'price'=>145, 'bb'=>130, 'fb'=>175]
        ]],
        ['slug'=>'blue-water', 'name'=>'The Blue Water Hotel & Spa', 'location'=>'Wadduwa', 'lat'=>6.6715, 'lon'=>79.9312, 'desc'=>'A luxurious coastal retreat by Geoffrey Bawa.', 'rooms'=>[
            ['name'=>'Deluxe', 'price'=>120, 'bb'=>115, 'fb'=>145],
            ['name'=>'Club Suite', 'price'=>160, 'bb'=>155, 'fb'=>185],
            ['name'=>'Presidential Suite', 'price'=>345, 'bb'=>340, 'fb'=>370]
        ]],
        ['slug'=>'water-garden', 'name'=>'Water Garden Sigiriya', 'location'=>'Sigiriya', 'lat'=>7.9405, 'lon'=>80.7226, 'desc'=>'Boutique resort with views of Sigiriya rock.', 'rooms'=>[
            ['name'=>'Deluxe Villa', 'price'=>560, 'bb'=>504, 'fb'=>605],
            ['name'=>'Superior Deluxe Villa with Plunge Pool', 'price'=>675, 'bb'=>607, 'fb'=>720],
            ['name'=>'Duplex Villa', 'price'=>1050, 'bb'=>945, 'fb'=>1095]
        ]],
        ['slug'=>'glenross', 'name'=>'Glenross Living', 'location'=>'Kalutara', 'lat'=>6.6022, 'lon'=>80.0543, 'desc'=>'Luxury boutique hotel hidden in Neboda.', 'rooms'=>[
            ['name'=>'Admiral Suite', 'price'=>415, 'bb'=>373, 'fb'=>460],
            ['name'=>'Pool Villa', 'price'=>615, 'bb'=>553, 'fb'=>660]
        ]],
        ['slug'=>'grand-hotel', 'name'=>'The Grand Hotel Nuwara Eliya', 'location'=>'Nuwara Eliya', 'lat'=>6.9734, 'lon'=>80.7675, 'desc'=>'Heritage colonial architecture in the hills.', 'rooms'=>[
            ['name'=>'Deluxe Room', 'price'=>240, 'bb'=>240, 'fb'=>280],
            ['name'=>'Junior Suite', 'price'=>365, 'bb'=>365, 'fb'=>405]
        ]],
        ['slug'=>'amaya-lake', 'name'=>'Amaya Lake', 'location'=>'Sigiriya', 'lat'=>7.8920, 'lon'=>80.7022, 'desc'=>'Rustic resort in Dambulla.', 'rooms'=>[
            ['name'=>'Standard Villa', 'price'=>100, 'bb'=>90, 'fb'=>130]
        ]],
        ['slug'=>'amaya-hills', 'name'=>'Amaya Hills', 'location'=>'Kandy', 'lat'=>7.2721, 'lon'=>80.6012, 'desc'=>'Palace in the hills overlooking Kandy.', 'rooms'=>[
            ['name'=>'Deluxe Room', 'price'=>125, 'bb'=>115, 'fb'=>155]
        ]],
        ['slug'=>'fairview', 'name'=>'Fairview Hotel Colombo', 'location'=>'Colombo', 'lat'=>6.8778, 'lon'=>79.8601, 'desc'=>'City hotel in Colombo 06.', 'rooms'=>[
            ['name'=>'Standard Room', 'price'=>65, 'bb'=>65, 'fb'=>95]
        ]],
        ['slug'=>'royal-palms', 'name'=>'Royal Palms Beach Hotel', 'location'=>'Kalutara', 'lat'=>6.5746, 'lon'=>79.9575, 'desc'=>'Vibrant beachfront resort.', 'rooms'=>[
            ['name'=>'Deluxe Room', 'price'=>130, 'bb'=>130, 'fb'=>175],
            ['name'=>'Studio', 'price'=>280, 'bb'=>280, 'fb'=>325]
        ]],
        ['slug'=>'tangerine', 'name'=>'Tangerine Beach Hotel', 'location'=>'Kalutara', 'lat'=>6.5762, 'lon'=>79.9576, 'desc'=>'Tropical garden beach hotel.', 'rooms'=>[
            ['name'=>'Standard Room', 'price'=>95, 'bb'=>95, 'fb'=>131]
        ]]
    ];

    $hotelStmt = $pdo->prepare("INSERT INTO hotels (slug, name, location_name, latitude, longitude, short_description, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)");
    $roomStmt = $pdo->prepare("INSERT INTO hotel_rooms (hotel_id, room_name, price_per_night, is_active) VALUES (?, ?, ?, 1)");
    $hotelIds = [];
    $roomIds = [];
    foreach ($hotels as $h) {
        $hotelStmt->execute([$h['slug'], $h['name'], $h['location'], $h['lat'], $h['lon'], $h['desc']]);
        $hId = $pdo->lastInsertId();
        $hotelIds[$h['slug']] = $hId;
        $firstRoom = true;
        foreach ($h['rooms'] as $r) {
            $roomStmt->execute([$hId, $r['name'], $r['price']]);
            if ($firstRoom) {
                $roomIds[$h['slug']] = $pdo->lastInsertId();
                $firstRoom = false;
            }
        }
    }
    echo "Seeded ".count($hotels)." realistic hotels & rooms based on PDFs.<br>\n";

    // 5. Tours
    $tours = [
        ['slug'=>'cultural-triangle-essentials', 'title'=>'Cultural Triangle Essentials', 'location'=>'Cultural Triangle, Sri Lanka', 'price'=>750, 'days'=>5, 'img'=>'sigiriya_rock.png', 'cat'=>'Cultural', 'locs'=>['sigiriya', 'kandy']],
        ['slug'=>'tea-country-and-southern-fort', 'title'=>'Hill Country & South Coast', 'location'=>'Hill Country & South, Sri Lanka', 'price'=>950, 'days'=>7, 'img'=>'ella_bridge.png', 'cat'=>'Adventure', 'locs'=>['kandy', 'nuwara-eliya', 'ella', 'yala', 'mirissa']],
        ['slug'=>'east-coast-cultural-beaches', 'title'=>'East Coast Cultural Beaches', 'location'=>'East Coast, Sri Lanka', 'price'=>850, 'days'=>6, 'img'=>'mirissa_beach.png', 'cat'=>'Beach', 'locs'=>['colombo', 'sigiriya', 'trincomalee']],
        ['slug'=>'grand-heritage-island-route', 'title'=>'Grand Heritage Island Route', 'location'=>'Island Wide, Sri Lanka', 'price'=>1200, 'days'=>10, 'img'=>'kandy_temple.png', 'cat'=>'Cultural', 'locs'=>['colombo', 'sigiriya', 'kandy', 'nuwara-eliya', 'yala', 'kalutara']],
        ['slug'=>'southern-wildlife-and-coast', 'title'=>'Southern Wildlife & Coast', 'location'=>'South Coast, Sri Lanka', 'price'=>800, 'days'=>6, 'img'=>'yala_leopard.png', 'cat'=>'Wildlife', 'locs'=>['wadduwa', 'yala', 'mirissa']]
    ];

    // Helper map to pick a hotel for a destination
    $hotelMap = [
        'sigiriya' => 'water-garden',
        'kandy' => 'amaya-hills',
        'nuwara-eliya' => 'grand-hotel',
        'trincomalee' => 'nilaveli-beach',
        'wadduwa' => 'blue-water',
        'kalutara' => 'glenross',
        'colombo' => 'fairview',
        'mirissa' => 'tangerine', // Fallback
        'ella' => 'grand-hotel', // Fallback
        'yala' => 'tangerine' // Fallback
    ];

    $tourStmt = $pdo->prepare("INSERT INTO tours (title, slug, location, price, currency, duration, overview, cover_image, gallery_images, category, is_popular) VALUES (?, ?, ?, ?, 'USD', ?, 'Experience the best of Sri Lanka with Vandila Tours.', ?, ?, ?, 1)");
    $tourDestStmt = $pdo->prepare("INSERT INTO tour_destinations (tour_id, destination_id, sort_order) VALUES (?, ?, ?)");
    
    $tourPlaceStmt = $pdo->prepare("INSERT INTO tour_places (tour_id, destination_id, place_id, place_name, day_number, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)");
    $tourHotelStmt = $pdo->prepare("INSERT INTO tour_hotel_options (tour_id, tour_place_id, destination_id, hotel_id, room_id, day_number, option_label, is_default, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, 1, 1)");

    foreach ($tours as $t) {
        $tourStmt->execute([$t['title'], $t['slug'], $t['location'], $t['price'], $t['days'].' Days', 'assets/images/tours/'.$t['img'], json_encode(['assets/images/tours/'.$t['img']]), $t['cat']]);
        $tId = $pdo->lastInsertId();
        
        $dayNumber = 1;
        foreach ($t['locs'] as $order => $locSlug) {
            if (isset($destIds[$locSlug])) {
                $dId = $destIds[$locSlug];
                $tourDestStmt->execute([$tId, $dId, $order]);
                
                // Assign a Place
                $pId = isset($placeIds[$locSlug]) ? $placeIds[$locSlug] : null;
                $placeName = "Explore " . ucfirst($locSlug);
                $tourPlaceStmt->execute([$tId, $dId, $pId, $placeName, $dayNumber, $order]);
                $tPlaceId = $pdo->lastInsertId();

                // Assign a Hotel
                if (isset($hotelMap[$locSlug])) {
                    $hSlug = $hotelMap[$locSlug];
                    $hId = $hotelIds[$hSlug];
                    $rId = $roomIds[$hSlug];
                    $tourHotelStmt->execute([$tId, $tPlaceId, $dId, $hId, $rId, $dayNumber, 'Default Contract Hotel']);
                }
                
                $dayNumber++;
            }
        }
    }
    echo "Seeded ".count($tours)." tours mapping to generated photos.<br>\n";

    // 6. Client Experiences
    $experiences = [
        ['name'=>'John Smith', 'country'=>'UK', 'dest'=>'Sigiriya & Kandy', 'rating'=>5, 'title'=>'Incredible Journey!', 'story'=>'We stayed at the Water Garden Sigiriya and it was breathtaking! Vandila organized everything perfectly.'],
        ['name'=>'Anna Müller', 'country'=>'Germany', 'dest'=>'Mirissa & Yala', 'rating'=>5, 'title'=>'Amazing Wildlife', 'story'=>'The leopard safari in Yala was unforgettable. We ended our trip relaxing at Tangerine Beach.'],
        ['name'=>'Robert Chen', 'country'=>'Australia', 'dest'=>'Ella', 'rating'=>4, 'title'=>'Beautiful Scenery', 'story'=>'The train ride to Ella was magical. The tea plantations are a must-see.'],
        ['name'=>'Emma Wilson', 'country'=>'USA', 'dest'=>'Cultural Triangle', 'rating'=>5, 'title'=>'Fascinating History', 'story'=>'We loved exploring the ancient ruins. Staying at Amaya Lake made the trip even more special.']
    ];
    $expStmt = $pdo->prepare("INSERT INTO client_experiences (full_name, email, country, destination, rating, title, story, trip_date, status) VALUES (?, 'client@example.com', ?, ?, ?, ?, ?, '2026-05-10', 'APPROVED')");
    foreach ($experiences as $e) {
        $expStmt->execute([$e['name'], $e['country'], $e['dest'], $e['rating'], $e['title'], $e['story']]);
    }
    echo "Seeded ".count($experiences)." client experiences.<br>\n";

    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
    echo "<h2 style='color:green'>Master Seed Complete! Database is fully populated with new photos and PDF hotel data.</h2>\n";

} catch (Exception $e) {
    echo "<h3 style='color:red'>Error: " . $e->getMessage() . "</h3>";
}
