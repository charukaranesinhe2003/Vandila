<?php
$file = 'f:\\CHANDILA\\Vandila\\Vandila_tours\\dal\\TourDAL.php';
$content = file_get_contents($file);

// We need to restore lines 132 to 145 to the proper structure.
// Let's just find the `defaultTours()` function, and replace everything from `private function seedDefaultTours() {` to `private function defaultTours(): array {`

$startPos = strpos($content, 'private function seedDefaultTours() {');
$endPos = strpos($content, 'private function defaultTours(): array {');

if ($startPos !== false && $endPos !== false) {
    $newSeedFunc = 'private function seedDefaultTours() {
        $tours = $this->defaultTours();
        foreach ($tours as $tour) {
            $stmt = $this->pdo->prepare("SELECT id FROM tours WHERE title = ?");
            $stmt->execute([$tour[\'title\']]);
            $id = $stmt->fetchColumn();

            $params = [
                \':title\' => $tour[\'title\'],
                \':subtitle\' => $tour[\'subtitle\'],
                \':location\' => $tour[\'location\'],
                \':price\' => $tour[\'price\'],
                \':child_price\' => $tour[\'child_price\'],
                \':child_price_same_as_adult\' => 0,
                \':special_offer\' => $tour[\'special_offer\'],
                \':group_size\' => $tour[\'group_size\'],
                \':duration\' => $tour[\'duration\'],
                \':nights\' => $tour[\'nights\'],
                \':overview\' => $tour[\'overview\'],
                \':cover_image\' => $tour[\'cover_image\'],
                \':gallery_images\' => json_encode($tour[\'gallery_images\']),
                \':highlights\' => json_encode($tour[\'highlights\']),
                \':itinerary\' => json_encode($tour[\'itinerary\']),
                \':inclusions\' => json_encode($tour[\'inclusions\']),
                \':exclusions\' => json_encode($tour[\'exclusions\']),
                \':important_info\' => json_encode($tour[\'important_info\']),
                \':category\' => $tour[\'category\'],
                \':tour_type\' => $tour[\'tour_type\'],
                \':badge_label\' => $tour[\'badge_label\'],
                \':is_popular\' => $tour[\'is_popular\'],
                \':is_best_seller\' => $tour[\'is_best_seller\'],
                \':default_pickup_location\' => $tour[\'default_pickup_location\'],
                \':fixed_dates\' => json_encode($tour[\'fixed_dates\']),
                \':start_end_location\' => $tour[\'start_end_location\'],
                \':transport\' => $tour[\'transport\'],
                \':best_time_to_visit\' => $tour[\'best_time_to_visit\'],
                \':feature_points\' => json_encode($tour[\'feature_points\']),
                \':reviews_json\' => json_encode($tour[\'reviews_json\']),
                \':legal_notes\' => json_encode($tour[\'legal_notes\']),
                \':whatsapp_number\' => $tour[\'whatsapp_number\'] ?? \'94776288279\',
                \':wechat_id\' => $tour[\'wechat_id\'] ?? \'Vandila Tours\',
                \':whatsapp_qr\' => $tour[\'whatsapp_qr\'] ?? \'\',
                \':wechat_qr\' => $tour[\'wechat_qr\'] ?? \'\',
            ];

            if ($id) {
                // Tour already exists, do not overwrite user data like reviews.
                continue;
            }

            $sql = "INSERT INTO tours
                (title, subtitle, location, price, child_price, child_price_same_as_adult, special_offer,
                 group_size, duration, nights, overview, cover_image, gallery_images, highlights, itinerary,
                 inclusions, exclusions, important_info, category, tour_type, badge_label, is_popular,
                 is_best_seller, default_pickup_location, fixed_dates, start_end_location, transport,
                 best_time_to_visit, feature_points, reviews_json, legal_notes, whatsapp_number, wechat_id,
                 whatsapp_qr, wechat_qr)
                VALUES
                (:title, :subtitle, :location, :price, :child_price, :child_price_same_as_adult, :special_offer,
                 :group_size, :duration, :nights, :overview, :cover_image, :gallery_images, :highlights, :itinerary,
                 :inclusions, :exclusions, :important_info, :category, :tour_type, :badge_label, :is_popular,
                 :is_best_seller, :default_pickup_location, :fixed_dates, :start_end_location, :transport,
                 :best_time_to_visit, :feature_points, :reviews_json, :legal_notes, :whatsapp_number, :wechat_id,
                 :whatsapp_qr, :wechat_qr)";
            $this->pdo->prepare($sql)->execute($params);
        }
    }

    ';
    
    $newContent = substr_replace($content, $newSeedFunc, $startPos, $endPos - $startPos);
    file_put_contents($file, $newContent);
    echo "TourDAL.php fixed!\n";
} else {
    echo "Could not find target strings.\n";
}
