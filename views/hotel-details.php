<?php
$body_class = 'page-hotel-details';
$page_title = hotel_h($hotel['name']) . ' - Vandila Tours';
$extra_css = ['assets/css/hotel-details.css'];

function hotel_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function hotel_list($value, $fallback = []) {
    return is_array($value) && $value ? $value : $fallback;
}

function hotel_rich_text($value) {
    $value = trim((string)$value);
    if ($value === '') return '';
    if ($value === strip_tags($value)) return nl2br(hotel_h($value));
    $clean = strip_tags($value, '<p><strong><em><ul><ol><li><br><a>');
    return preg_replace_callback('/<(\/?)(p|strong|em|ul|ol|li|br|a)\b([^>]*)>/i', function ($match) {
        $tag = strtolower($match[2]);
        if ($tag === 'a' && $match[1] === '') {
            preg_match('/href\s*=\s*["\']([^"\']+)["\']/i', $match[3], $href);
            $url = $href[1] ?? '';
            return filter_var($url, FILTER_VALIDATE_URL) && preg_match('/^https?:\/\//i', $url) ? '<a href="' . hotel_h($url) . '" target="_blank" rel="noopener">' : '<a>';
        }
        return '<' . $match[1] . $tag . '>';
    }, $clean);
}

function hotel_room_price_label($room) {
    $price = isset($room['price_per_night']) ? (float)$room['price_per_night'] : 0;
    if ($price <= 0) return 'Request a quote';
    $currency = strtoupper((string)($room['currency'] ?? 'LKR'));
    return $currency . ' ' . number_format($price, 2);
}

function hotel_room_lkr($room) {
    $price = isset($room['price_per_night']) ? (float)$room['price_per_night'] : 0;
    if ($price <= 0) return 0.0;
    $currency = strtoupper((string)($room['currency'] ?? 'USD'));
    if ($currency === 'USD') {
        $service = vt_currency_service();
        $rates = $service->rates();
        $usdRate = (float)($rates['USD'] ?? 0.0033);
        return $usdRate > 0 ? $price / $usdRate : $price * 300.0;
    }
    return $price;
}


$fallbackImages = ['assets/images/home.webp', 'assets/images/contact-lighthouse-hero.webp', 'assets/images/srilanka.webp', 'assets/images/summary-train.webp', 'assets/images/dashboard-hero-new.webp'];
$gallery = hotel_list($hotel['gallery_images'] ?? [], $fallbackImages);
$heroImage = $hotel['main_image'] ?: ($gallery[0] ?? 'assets/images/home.webp');
$rooms = $rooms ?: [[
    'room_name' => 'Deluxe Room',
    'capacity_adults' => 2,
    'capacity_children' => 0,
    'price_per_night' => 290,
    'short_description' => 'Spacious and elegant room with a private balcony.',
    'main_image' => $gallery[1] ?? $heroImage,
    'gallery_images' => array_slice($gallery, 0, 5),
    'amenities' => ['Wi-Fi', 'Air Conditioning', 'Private Balcony', 'Breakfast Included'],
    'details_json' => [['label' => 'Room Size', 'value' => '35 m2'], ['label' => 'Bed Type', 'value' => '1 King Bed'], ['label' => 'View', 'value' => 'Park View']]
]];
$firstRoom = $rooms[0];
$firstRoomPriceLabel = hotel_room_price_label($firstRoom);
$detailHighlights = hotel_list($hotel['detail_highlights'] ?? [], [
    $hotel['short_description'] ?: 'Property details are verified before quotation.',
    'Room category, meal plan and contract validity are matched to the requested travel dates.'
]);
$quickFacts = hotel_list($hotel['quick_facts'] ?? [], [
    ['icon' => 'fa-hotel', 'label' => 'Hotel Type', 'value' => ucfirst($hotel['type'] ?: 'Hotel')],
    ['icon' => 'fa-crown', 'label' => 'Tier', 'value' => ucfirst($hotel['tier'] ?: 'Premium')],
    ['icon' => 'fa-users', 'label' => 'Best For', 'value' => $hotel['best_for'] ?: 'Confirmed on request'],
    ['icon' => 'fa-location-dot', 'label' => 'Distance', 'value' => $hotel['distance_note'] ?: 'Route-dependent'],
    ['icon' => 'fa-calendar-check', 'label' => 'Check-in', 'value' => $hotel['check_in_time'] ?: '14:00'],
    ['icon' => 'fa-calendar-xmark', 'label' => 'Check-out', 'value' => $hotel['check_out_time'] ?: '11:00'],
    ['icon' => 'fa-utensils', 'label' => 'Meal Options', 'value' => $hotel['meal_plan'] ?: 'BB, HB, FB'],
]);
$dining = hotel_list($hotel['dining_json'] ?? [], []);
$mapPoints = hotel_list($hotel['map_points_json'] ?? [], [
    ['label' => $hotel['location_name'] ?: 'Hotel Location', 'distance' => 'You are here'],
    ['label' => 'Nearest town', 'distance' => '15 mins'],
    ['label' => 'Airport', 'distance' => 'Approx. 3.5 hrs']
]);
$policies = hotel_list($hotel['policies_json'] ?? [], [
    ['label' => 'Child and Extra Bed Policy', 'description' => 'Matched to the selected room, contract market and stay dates in the written quotation.'],
    ['label' => 'Cancellation Policy', 'description' => $hotel['cancellation_policy'] ?: 'Supplier terms vary by contract and stay dates and are confirmed before booking.'],
    ['label' => 'Payment Conditions', 'description' => 'Issued in the final written quotation after availability and applicable contract terms are verified.']
]);
$reviews = hotel_list($hotel['reviews_json'] ?? [], []);
$allAmenities = hotel_list($hotel['amenities'] ?? [], ['Wi-Fi', 'Air Conditioning', 'Private Bathroom', 'Swimming Pool', 'Spa & Wellness', 'Restaurant', 'Laundry Service', 'Airport Transfer', 'Doctor on Call']);

include_once __DIR__ . '/partials/header.php';
$roomsForJs = array_map(function($room) {
    $room['public_price_label'] = hotel_room_price_label($room);
    return $room;
}, array_values($rooms));
?>

<section class="hd-hero" style="background-image:url('<?php echo hotel_h($heroImage); ?>')">
    <div class="hd-hero__shade"></div>
    <div class="hd-wrap hd-hero__inner">
        <div class="hd-hero__copy">
            <nav class="hd-breadcrumb"><a href="index.php">Home</a><i class="fas fa-chevron-right"></i><a href="hotels.php">Hotels</a><i class="fas fa-chevron-right"></i><span><?php echo hotel_h($hotel['name']); ?></span></nav>
            <h1><?php echo hotel_h($hotel['name']); ?></h1>
            <span class="hd-badge"><?php echo hotel_h($hotel['badge_label'] ?: ucfirst($hotel['tier']) . ' ' . ucfirst($hotel['type'])); ?> <i class="fas fa-arrow-right"></i></span>
            <p class="hd-location"><i class="fas fa-location-dot"></i><?php echo hotel_h($hotel['location_name']); ?></p>
            <p class="hd-intro"><?php echo hotel_h($hotel['short_description'] ?: 'A luxurious stay offering elegant comfort, authentic hospitality and unforgettable travel experiences.'); ?></p>
            <?php if ($reviews): ?><div class="hd-rating"><span><?php echo str_repeat('*', 5); ?></span><strong>Guest feedback</strong><small>(<?= count($reviews) ?> published)</small></div><?php endif; ?>
            <div class="hd-hero__actions">
                <a href="#rooms">Select This Hotel</a>
                <a href="#rooms" class="ghost">View Rooms</a>
                <?php if (!empty($hotel['website_url'])): ?><a href="<?php echo hotel_h($hotel['website_url']); ?>" target="_blank" rel="noopener" class="ghost">Visit Website <i class="fas fa-up-right-from-square"></i></a><?php endif; ?>
            </div>
        </div>
        <aside class="hd-price-card">
            <div><span>Room pricing</span><strong><?php echo hotel_h($firstRoomPriceLabel); ?></strong><small>Date and market matched</small></div>
            <p><i class="far fa-file-lines"></i> Contract-Matched Stay<br><b><?php echo hotel_h(ucfirst($hotel['tier'] ?: 'Hotel')); ?></b></p>
            <ul>
                <li><i class="far fa-calendar-check"></i><span>Check-in</span><b><?php echo hotel_h($hotel['check_in_time'] ?: '14:00'); ?></b></li>
                <li><i class="far fa-calendar-xmark"></i><span>Check-out</span><b><?php echo hotel_h($hotel['check_out_time'] ?: '11:00'); ?></b></li>
                <li><i class="fas fa-utensils"></i><span>Meal Plan</span><b><?php echo hotel_h($hotel['meal_plan'] ?: 'Breakfast Included'); ?></b></li>
                <li><i class="fas fa-shield-heart"></i><span>Cancellation</span><b><?php echo hotel_h($hotel['cancellation_policy'] ?: 'Confirmed in quote'); ?></b></li>
            </ul>
        </aside>
    </div>
</section>

<main class="hd-wrap hd-page">
    <section class="hd-facts">
        <?php foreach ($quickFacts as $fact): ?>
            <article><i class="fas <?php echo hotel_h($fact['icon'] ?? 'fa-check'); ?>"></i><div><strong><?php echo hotel_h($fact['label'] ?? 'Detail'); ?></strong><span><?php echo hotel_h($fact['value'] ?? ''); ?></span></div></article>
        <?php endforeach; ?>
    </section>

    <section class="hd-about-grid">
        <article class="hd-about">
            <h2>About <?php echo hotel_h($hotel['name']); ?></h2>
            <div class="hd-rich-description"><?php echo hotel_rich_text($hotel['full_description'] ?: $hotel['short_description'] ?: 'A carefully selected hotel designed for comfort, memorable experiences and relaxed Sri Lankan hospitality.'); ?></div>
            <ul><?php foreach ($detailHighlights as $item): ?><li><i class="fas fa-check"></i><?php echo hotel_h($item); ?></li><?php endforeach; ?></ul>
        </article>
        <div class="hd-photo-grid">
            <img class="large" src="<?php echo hotel_h($gallery[0] ?? $heroImage); ?>" alt="<?php echo hotel_h($hotel['name']); ?>">
            <?php foreach (array_slice($gallery, 1, 4) as $image): ?><img src="<?php echo hotel_h($image); ?>" alt="Hotel photo"><?php endforeach; ?>
            <button type="button" data-open-gallery>View All Photos <i class="far fa-images"></i></button>
        </div>
    </section>

    <section class="hd-two-col" id="rooms">
        <div>
            <h2>Room Types</h2>
            <div class="hd-room-grid">
                <?php foreach ($rooms as $index => $room): ?>
                    <?php $roomImage = $room['main_image'] ?: (($room['gallery_images'][0] ?? null) ?: ($gallery[$index % count($gallery)] ?? $heroImage)); ?>
                    <article class="hd-room-card" data-room-index="<?php echo $index; ?>">
                        <img src="<?php echo hotel_h($roomImage); ?>" alt="<?php echo hotel_h($room['room_name']); ?>">
                        <div>
                            <h3><?php echo hotel_h($room['room_name']); ?></h3>
                            <p><i class="far fa-square"></i><?php echo hotel_h($room['room_type'] ?: 'Park View'); ?> <i class="fas fa-user-group"></i><?php echo (int)$room['capacity_adults']; ?> Guests</p>
                            <p><?php echo hotel_h($room['short_description'] ?: 'Breakfast Included'); ?></p>
                            <div class="hd-room-icons"><?php foreach (array_slice($room['amenities'] ?: $allAmenities, 0, 6) as $amenity): ?><span title="<?php echo hotel_h($amenity); ?>"><i class="fas fa-check"></i></span><?php endforeach; ?></div>
                            <?php $roomPriceLkr = hotel_room_lkr($room); ?>
                            <?php if ($roomPriceLkr > 0): ?>
                                <strong data-lkr="<?php echo hotel_h($roomPriceLkr); ?>"><?php echo vt_money($roomPriceLkr); ?></strong><small>/ night</small>
                            <?php else: ?>
                                <strong>Request a quote</strong>
                            <?php endif; ?>
                            <footer><button type="button" data-room-detail="<?php echo $index; ?>">View Details</button><a href="customize-tour.php">Select Room</a></footer>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
        <aside class="hd-room-detail" id="roomDetailPanel"></aside>
    </section>

    <section class="hd-card">
        <h2>Amenities & Facilities</h2>
        <div class="hd-amenity-grid"><?php foreach ($allAmenities as $amenity): ?><span><i class="fas fa-award"></i><?php echo hotel_h($amenity); ?></span><?php endforeach; ?></div>
    </section>

    <section class="hd-lower-grid">
        <article class="hd-card hd-dining">
            <h2>Dining</h2>
            <?php foreach ($dining as $item): ?>
                <div><img src="<?php echo hotel_h($item['image'] ?: $gallery[0]); ?>" alt=""><div><h3><?php echo hotel_h($item['title']); ?></h3><p><?php echo hotel_h($item['description']); ?></p><ul><?php foreach (explode(',', $item['points'] ?? '') as $point): if(trim($point) !== ''): ?><li><i class="fas fa-check"></i><?php echo hotel_h(trim($point)); ?></li><?php endif; endforeach; ?></ul></div></div>
            <?php endforeach; ?>
        </article>
        <article class="hd-card hd-map">
            <h2>Location & Map</h2>
            <iframe title="<?php echo hotel_h($hotel['name']); ?> map" src="https://maps.google.com/maps?q=<?php echo urlencode(($hotel['latitude'] && $hotel['longitude']) ? $hotel['latitude'] . ',' . $hotel['longitude'] : $hotel['location_name'] . ' Sri Lanka'); ?>&z=11&output=embed"></iframe>
            <ul><?php foreach ($mapPoints as $point): ?><li><i class="fas fa-location-dot"></i><span><?php echo hotel_h($point['label']); ?></span><b><?php echo hotel_h($point['distance']); ?></b></li><?php endforeach; ?></ul>
        </article>
        <article class="hd-card hd-policies">
            <h2>Policies & Important Info</h2>
            <?php foreach ($policies as $index => $policy): ?><details <?php echo $index === 0 ? 'open' : ''; ?>><summary><i class="far fa-file-lines"></i><?php echo hotel_h($policy['label']); ?></summary><p><?php echo hotel_h($policy['description']); ?></p></details><?php endforeach; ?>
        </article>
    </section>

    <section class="hd-bottom-grid">
        <article class="hd-card">
            <h2>Included in These Tours</h2>
            <div class="hd-tour-strip">
                <?php foreach (($connectedTours ?? []) as $tour): ?>
                    <a href="tour-details.php?id=<?php echo (int)$tour['id']; ?>"><img src="<?php echo hotel_h($tour['cover_image'] ?: $heroImage); ?>" alt=""><span><strong><?php echo hotel_h($tour['title']); ?></strong><small><?php echo hotel_h($tour['duration']); ?></small><b><?php echo ($tour['pricing_status'] ?? 'confirmed') === 'quote_required' ? 'Request a tailored quote' : 'From ' . vt_money((float)$tour['price']); ?></b></span></a>
                <?php endforeach; ?>
            </div>
        </article>
        <article class="hd-card hd-reviews">
            <h2>Guest Reviews</h2>
            <?php if ($reviews): ?>
                <?php foreach (array_slice($reviews, 0, 2) as $review): ?><blockquote><b><?php echo hotel_h($review['name']); ?></b><span><?php echo str_repeat('*', max(1, min(5, (int)($review['rating'] ?? 5)))); ?></span><p><?php echo hotel_h($review['comment']); ?></p></blockquote><?php endforeach; ?>
            <?php else: ?><p>No verified guest reviews have been published for this property.</p><?php endif; ?>
        </article>
    </section>

    <section class="hd-cta">
        <i class="fas fa-suitcase-rolling"></i>
        <div><h2>Add <?php echo hotel_h($hotel['name']); ?> to Your Tour</h2><p>Book this hotel as part of a customized Sri Lanka journey.</p></div>
        <a href="customize-tour.php">Check Availability <i class="fas fa-arrow-right"></i></a>
    </section>
</main>

<div class="hd-lightbox" id="hotelGallery"><button type="button" data-close-gallery>&times;</button><img src="<?php echo hotel_h($heroImage); ?>" alt=""></div>

<?php include_once __DIR__ . '/partials/footer.php'; ?>

<script>
const hotelRooms = <?php echo json_encode($roomsForJs); ?>;
const hotelFallbackImages = <?php echo json_encode($gallery); ?>;
function roomImage(room, index) {
  return room.main_image || (room.gallery_images && room.gallery_images[0]) || hotelFallbackImages[index % hotelFallbackImages.length];
}
function renderRoom(index) {
  const room = hotelRooms[index] || hotelRooms[0];
  const panel = document.getElementById('roomDetailPanel');
  const images = (room.gallery_images && room.gallery_images.length ? room.gallery_images : hotelFallbackImages).slice(0, 5);
  const amenities = (room.amenities && room.amenities.length ? room.amenities : ['Wi-Fi','Air Conditioning','Breakfast Included','Private Bathroom']).slice(0, 8);
  const details = (room.details_json && room.details_json.length ? room.details_json : [
    {label:'Room Size', value: room.room_type || '35 m2'},
    {label:'Occupancy', value: (room.capacity_adults || 2) + ' Adults'},
    {label:'Bed Type', value:'King Bed'}
  ]);
  panel.innerHTML = `<button type="button" class="hd-room-close" aria-label="Close">&times;</button>
    <h2>${room.room_name || 'Deluxe Room'}</h2>
    <img class="hd-room-hero-img" src="${roomImage(room, index)}" alt="">
    <div class="hd-room-thumbs">${images.map(src => `<img src="${src}" alt="">`).join('')}</div>
    <p>${room.full_description || room.short_description || 'Spacious and elegant rooms designed for comfort and relaxation.'}</p>
    <dl>${details.map(item => `<div><dt>${item.label || ''}</dt><dd>${item.value || ''}</dd></div>`).join('')}</dl>
    <h3>Amenities</h3>
    <div class="hd-detail-amenities">${amenities.map(item => `<span><i class="fas fa-check"></i>${item}</span>`).join('')}</div>
    <footer><span>Room pricing<br><strong>${room.public_price_label || 'Request a quote'}</strong></span><a href="customize-tour.php">Request This Room</a></footer>`;
  panel.querySelector('.hd-room-close').addEventListener('click', () => panel.classList.remove('show'));
  panel.classList.add('show');
}
document.querySelectorAll('[data-room-detail]').forEach(btn => btn.addEventListener('click', () => renderRoom(parseInt(btn.dataset.roomDetail, 10))));
renderRoom(0);
const lightbox = document.getElementById('hotelGallery');
document.querySelectorAll('.hd-photo-grid img').forEach(img => img.addEventListener('click', () => { lightbox.querySelector('img').src = img.src; lightbox.classList.add('open'); }));
document.querySelector('[data-open-gallery]').addEventListener('click', () => lightbox.classList.add('open'));
document.querySelector('[data-close-gallery]').addEventListener('click', () => lightbox.classList.remove('open'));
</script>
