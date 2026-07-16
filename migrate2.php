<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/dal/PlaceDAL.php';
// $pdo is provided by db.php

$seedData = [
    [
        'name' => 'Colombo (Start)',
        'place_label' => 'City Tour',
        'highlight_label' => 'Commercial Capital',
        'short_description' => 'Explore the vibrant commercial capital of Sri Lanka, a mix of modern life and colonial heritage.',
        'full_description' => "Colombo is the commercial capital and largest city of Sri Lanka by population. It is a busy and vibrant place with a mixture of modern life and colonial buildings and ruins.\n\nEnjoy the seaside promenade of Galle Face Green, visit the bustling Pettah market, and see historic temples.",
        'estimated_duration' => '3 Hours',
        'main_image' => 'assets/images/about.webp',
        'gallery_images' => json_encode(['assets/images/tour-sigiriya.jpg', 'assets/images/tour-ella.jpg']),
        'activities' => json_encode(['Galle Face Green Walk', 'Pettah Floating Market', 'Gangaramaya Temple Visit', 'Lotus Tower Viewpoint']),
        'is_active' => 1,
    ],
    [
        'name' => 'Galle Fort',
        'place_label' => 'Historic Fort',
        'highlight_label' => 'Sunset Views',
        'short_description' => 'A UNESCO World Heritage site featuring Dutch colonial architecture, boutique shops, and stunning ocean views.',
        'full_description' => "Galle Fort, in the Bay of Galle on the south west coast of Sri Lanka, was built first in 1588 by the Portuguese, then extensively fortified by the Dutch during the 17th century.\n\nIt is a historical, archaeological and architectural heritage monument, which even after more than 432 years maintains a polished appearance.",
        'estimated_duration' => '2 Hours',
        'main_image' => 'assets/images/tour-sigiriya.jpg', // Reusing placeholder images for demo
        'gallery_images' => json_encode(['assets/images/about.webp']),
        'activities' => json_encode(['Walk the Fort Ramparts', 'Visit the Dutch Reformed Church', 'Explore Boutique Shops', 'Watch the Sunset at the Lighthouse']),
        'is_active' => 1,
    ],
    [
        'name' => 'Mirissa Beach',
        'place_label' => 'Beach Destination',
        'highlight_label' => 'Whale Watching',
        'short_description' => 'Relax on golden sands, surf the waves, or embark on a thrilling whale watching expedition.',
        'full_description' => "Mirissa is a small town on the south coast of Sri Lanka, located in the Matara District of the Southern Province. Mirissa's beach and nightlife make it a popular tourist destination. It is also a fishing port and one of the island's main whale and dolphin watching locations.",
        'estimated_duration' => '4 Hours',
        'main_image' => 'assets/images/tour-ella.jpg',
        'gallery_images' => json_encode(['assets/images/about.webp']),
        'activities' => json_encode(['Whale & Dolphin Watching', 'Surfing', 'Coconut Tree Hill Photography', 'Beachside Dining']),
        'is_active' => 1,
    ]
];

$updatedCount = 0;
foreach ($seedData as $data) {
    // Only update existing places if their names match
    $stmt = $pdo->prepare("SELECT id FROM places WHERE name = :name LIMIT 1");
    $stmt->execute(['name' => $data['name']]);
    $place = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($place) {
        $updateSql = "UPDATE places SET 
            place_label = :place_label,
            highlight_label = :highlight_label,
            short_description = :short_description,
            full_description = :full_description,
            estimated_duration = :estimated_duration,
            main_image = :main_image,
            gallery_images = :gallery_images,
            activities = :activities
        WHERE id = :id";
        
        $updateStmt = $pdo->prepare($updateSql);
        $updateStmt->execute([
            'id' => $place['id'],
            'place_label' => $data['place_label'],
            'highlight_label' => $data['highlight_label'],
            'short_description' => $data['short_description'],
            'full_description' => $data['full_description'],
            'estimated_duration' => $data['estimated_duration'],
            'main_image' => $data['main_image'],
            'gallery_images' => $data['gallery_images'],
            'activities' => $data['activities'],
        ]);
        $updatedCount++;
    }
}

echo "Seeded rich data for $updatedCount places.";
