<?php
$body_class = 'page-tour-details';
$page_title = ($tour['title'] ?? 'Tour') . ' - Vandila Tours';
$extra_css = [
    'assets/css/tour-details.css',
    'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
    'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css'
];

function td_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$fallbackImage = 'assets/images/home.webp';
$gallery = !empty($tour['gallery_images']) ? array_values(array_filter($tour['gallery_images'])) : [];
if (!$gallery) $gallery = [!empty($tour['cover_image']) ? $tour['cover_image'] : $fallbackImage];
$quoteRequired = ($tour['pricing_status'] ?? 'confirmed') === 'quote_required';
$adultPrice = (float)$tour['price'];

// Calculate extra cost for default hotel rooms
$hotelExtraCost = 0;
if (!empty($tourPlaces) && !empty($tourHotels)) {
    foreach ($tourPlaces as $place) {
        if (($place['place_type'] ?? '') === 'hotel') {
            $nights = (int)($place['nights'] ?? 1);
            foreach ($tourHotels as $hotelOpt) {
                if ($hotelOpt['tour_place_id'] == $place['id'] && $hotelOpt['is_default']) {
                    $hotelExtraCost += (float)($hotelOpt['price_per_night'] ?? 0) * $nights;
                    break;
                }
            }
        }
    }
}
$adultPrice += $hotelExtraCost;

$childPrice = !empty($tour['child_price_same_as_adult']) ? $adultPrice : (float)($tour['child_price'] ?: $adultPrice * 0.7);
$whatsapp = '94776288279';
$wechat = 'Vandila Tours';
require_once __DIR__ . '/../helpers/BannerHelper.php';
$bannerData = BannerHelper::getBanner('tour-detail', 'Signature Journey', (string)$tour['title'], (string)$tour['subtitle'], (string)($tour['cover_image'] ?: $fallbackImage), 'tour', (int)$tour['id']);
include_once __DIR__ . '/partials/header.php';
?>

<?php if ($bannerData['has_custom']) echo BannerHelper::renderBannerCSS('tour-detail', $bannerData, '.td-hero'); ?>
<section class="td-hero" style="background-image:url('<?php echo td_h($bannerData['image_path']); ?>')">
    <div class="td-hero__shade"></div>
    <div class="td-wrap td-hero__content">
        <nav><a href="index.php">Home</a><i class="fas fa-chevron-right"></i><a href="tours.php">Tours</a><i class="fas fa-chevron-right"></i><span><?php echo td_h($tour['title']); ?></span></nav>
        <h1><?php echo $bannerData['title']; ?></h1>
        <p><?php echo $bannerData['subtitle']; ?></p>
        <div class="td-hero__meta">
            <span><i class="fas fa-location-dot"></i><?php echo td_h($tour['tour_type'] ?: $tour['category']); ?></span>
            <span><i class="far fa-clock"></i><?php echo td_h($tour['duration']); ?></span>
            <span><i class="fas fa-users"></i><?php echo td_h($tour['group_size']); ?></span>
        </div>
        <aside class="td-hero-price">
            <span><?php echo $quoteRequired ? 'Flexible private tour' : 'From'; ?></span>
            <strong<?php echo $quoteRequired ? '' : ' data-lkr="' . td_h($adultPrice) . '"'; ?>><?php echo $quoteRequired ? 'Request a quote' : vt_money($adultPrice); ?></strong>
            <small><?php echo $quoteRequired ? 'Priced after dates and services are confirmed' : 'Per Person'; ?></small>
            <?php if (!$quoteRequired): ?>
            <label class="td-currency-switcher">
                <span>Currency</span>
                <select data-currency-select aria-label="Tour currency">
                    <?php foreach (vt_currency_options() as $code => $meta): ?>
                        <option value="<?php echo td_h($code); ?>" <?php echo vt_currency_code() === $code ? 'selected' : ''; ?>>
                            <?php echo td_h($code); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <?php endif; ?>
            <a href="javascript:void(0);" data-open-availability>Check Availability</a>
        </aside>
    </div>
</section>

<!-- Include Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
/* High-End Modern Earthy Theme */
:root {
    --earth-green: #2C4A3B;
    --earth-light-green: #3F6854;
    --earth-gold: #D4AF37;
    --earth-sand: #F5F2EB;
    --earth-dark: #1A1A1A;
    --earth-gray: #828282;
}

.td-map-section { margin: 60px 0; display: flex; flex-direction: column; gap: 30px; }
.td-map-container { width: 100%; height: 85vh; min-height: 600px; max-height: 900px; border-radius: 24px; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.1), 0 5px 15px rgba(0,0,0,0.05); z-index: 1; border: 1px solid rgba(0,0,0,0.08); position: relative; transition: all 0.4s ease; }
.td-map-container:hover { box-shadow: 0 20px 40px rgba(0,0,0,0.15), 0 8px 20px rgba(0,0,0,0.08); transform: translateY(-2px); }
.td-map-container::after { content:''; position:absolute; inset:0; pointer-events:none; border-radius:24px; box-shadow: inset 0 0 25px rgba(0,0,0,0.08); z-index:1000; }

.td-timeline { width: 100%; max-width: 100%; max-height: 450px; overflow-y: auto; padding: 30px 20px; background: var(--earth-sand); border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
.td-timeline::-webkit-scrollbar { width: 6px; }
.td-timeline::-webkit-scrollbar-thumb { background: var(--earth-gold); border-radius: 10px; }
.td-timeline-item { padding-left: 25px; position: relative; margin-bottom: 25px; cursor: pointer; transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); opacity: 0.7; }
.td-timeline-item::before { content: ''; position: absolute; left: 0; top: 6px; width: 12px; height: 12px; border-radius: 50%; background: var(--earth-green); border: 2px solid var(--earth-sand); box-shadow: 0 0 0 2px var(--earth-green); transition: all 0.4s ease; }
.td-timeline-item::after { content: ''; position: absolute; left: 5px; top: 22px; bottom: -25px; width: 2px; background: rgba(44,74,59,0.15); transition: all 0.4s ease; }
.td-timeline-item:last-child::after { display: none; }
.td-timeline-item:hover, .td-timeline-item.active { opacity: 1; transform: translateX(5px); }
.td-timeline-item:hover::before, .td-timeline-item.active::before { background: var(--earth-gold); box-shadow: 0 0 0 3px rgba(212,175,55,0.4); transform: scale(1.3); }
.td-timeline-item.active::after { background: var(--earth-gold); }
.td-review strong { display: block; font-size: 1.1rem; color: var(--earth-dark); margin-bottom: 5px; }
.td-review span { color: var(--earth-gold); font-size: 0.9rem; margin-bottom: 10px; display: inline-block; }
.td-review p { margin: 0; font-size: 0.95rem; line-height: 1.6; }
.td-review-form-container { margin-top: 40px; padding-top: 30px; border-top: 1px solid rgba(0,0,0,0.05); }
.td-review-form-container h3 { font-family: "Playfair Display", serif; font-size: 1.5rem; margin-bottom: 20px; color: var(--earth-dark); }
.td-review-form { display: flex; flex-direction: column; gap: 20px; }
.td-review-form .form-row { display: flex; gap: 20px; }
.td-review-form .form-row .form-group { flex: 1; }
.td-review-form .form-group { display: flex; flex-direction: column; gap: 8px; }
.td-review-form label { font-size: 0.9rem; font-weight: 600; color: var(--earth-dark); }
.td-review-form input, .td-review-form select, .td-review-form textarea { padding: 12px 15px; border: 1px solid rgba(0,0,0,0.1); border-radius: 8px; font-family: "Inter", sans-serif; font-size: 0.95rem; width: 100%; transition: border-color 0.3s; }
.td-review-form input:focus, .td-review-form select:focus, .td-review-form textarea:focus { outline: none; border-color: var(--earth-gold); }
.td-btn-submit-review { background: var(--earth-green); color: white; border: none; padding: 14px 24px; border-radius: 8px; font-weight: 600; font-family: "Inter", sans-serif; font-size: 1rem; cursor: pointer; transition: background 0.3s; align-self: flex-start; }
.td-btn-submit-review:hover { background: var(--earth-gold); }

/* Sidebar */
.td-timeline-item h4 { margin: 0 0 5px; font-size: 1.15rem; color: var(--earth-dark); font-weight: 600; font-family: "Playfair Display", serif; }
.td-timeline-item p { margin: 0; font-size: 0.85rem; color: var(--earth-gray); line-height: 1.6; }

/* Hotel Card Overrides */
.td-hotel-card { border: 1px solid rgba(0,0,0,0.05); border-radius: 20px; overflow: hidden; background: #fff; transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); cursor: pointer; position: relative; height: 100%; display: flex; flex-direction: column; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
.td-hotel-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(212,175,55,0.15); border-color: rgba(212,175,55,0.3); }
.td-hotel-card .img-wrapper { position: relative; height: 220px; overflow: hidden; border-radius: 20px 20px 0 0; }
.td-hotel-card img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease; }
.td-hotel-card:hover img { transform: scale(1.05); }
.td-hotel-card .badge-tier { position: absolute; top: 20px; right: 20px; background: rgba(255,255,255,0.95); padding: 6px 15px; border-radius: 30px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: var(--earth-gold); box-shadow: 0 5px 15px rgba(0,0,0,0.1); backdrop-filter: blur(5px); letter-spacing: 1px; }
.td-hotel-card-body { padding: 30px; flex: 1; display: flex; flex-direction: column; background: #fff; z-index: 2; position: relative; }
.td-hotel-card h4 { margin: 0 0 10px; font-size: 1.3rem; color: var(--earth-dark); font-family: "Playfair Display", serif; font-weight: 700; }
.td-hotel-card p { margin: 0 0 25px; font-size: 0.9rem; color: var(--earth-gray); line-height: 1.6; flex: 1; }
.td-hotel-card .btn-select { width: 100%; padding: 14px; border: 2px solid var(--earth-green); background: transparent; color: var(--earth-green); border-radius: 12px; font-weight: 700; font-size: 1rem; cursor: pointer; transition: all 0.4s ease; overflow: hidden; position: relative; z-index: 1; }
.td-hotel-card .btn-select::after { content: ''; position: absolute; bottom: 0; left: 0; width: 100%; height: 100%; background-color: var(--earth-green); border-radius: 10px; z-index: -2; transition: all 0.4s ease; transform: scaleY(0); transform-origin: bottom; }
.td-hotel-card .btn-select:hover::after { transform: scaleY(1); }
.td-hotel-card .btn-select:hover { color: #fff; }

.td-hotel-card.selected { border-color: var(--earth-gold); box-shadow: 0 0 0 3px rgba(212,175,55,0.3); transform: translateY(-5px); }
.td-hotel-card.selected .btn-select { background: var(--earth-gold); color: #fff; border-color: var(--earth-gold); }
.td-hotel-card.selected .btn-select::after { display: none; }
.td-hotel-card.selected .badge-tier { background: var(--earth-gold); color: #fff; }

/* Premium Leaflet Popup Overrides */
.leaflet-popup-content-wrapper { background: transparent; box-shadow: none !important; padding: 0; overflow: visible; border-radius: 0; border: none; }
.leaflet-popup-content { margin: 0; width: auto !important; }
.leaflet-popup-tip-container { display: none; /* Hide default pointer, we'll make a custom one inside the card */ }
.leaflet-container a.leaflet-popup-close-button { display: none; /* Hide default close, we have a custom one */ }

/* New Map Stop Card */
.map-stop-popup { 
    background: #ffffff; 
    border-radius: 16px; 
    box-shadow: 0 24px 70px rgba(0,0,0,0.22); 
    width: 480px; 
    display: flex; 
    flex-direction: column; 
    font-family: "Inter", sans-serif;
    position: relative;
    border: 1px solid rgba(212,175,55,0.15); /* subtle gold accent */
    transform: translateY(10px);
    opacity: 0;
    animation: popupFadeUp 0.35s cubic-bezier(0.22, 1, 0.36, 1) forwards;
}

@keyframes popupFadeUp {
    to { transform: translateY(0); opacity: 1; }
}

/* Custom Pointer */
.map-stop-pointer {
    position: absolute;
    bottom: -12px;
    left: 50%;
    transform: translateX(-50%);
    width: 0; 
    height: 0; 
    border-left: 12px solid transparent;
    border-right: 12px solid transparent;
    border-top: 12px solid #ffffff;
    filter: drop-shadow(0 5px 5px rgba(0,0,0,0.05));
}

.map-stop-close {
    position: absolute;
    top: -12px;
    right: -12px;
    width: 36px;
    height: 36px;
    background: #111827;
    color: #fff;
    border: 2px solid #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 16px;
    z-index: 20;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}
.map-stop-close:hover { background: #000; transform: scale(1.1) rotate(90deg); }

.map-stop-body {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 190px;
    gap: 18px;
    padding: 24px 24px 16px;
}

.map-stop-text {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.map-stop-day-badge {
    align-self: flex-start;
    background: #111827;
    color: var(--earth-gold);
    padding: 6px 13px;
    border-radius: 20px;
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 13px;
}

.map-stop-title {
    margin: 0 0 8px;
    font-size: 1.65rem;
    color: var(--earth-dark);
    font-family: "Playfair Display", serif;
    font-weight: 700;
    line-height: 1.1;
}

.map-stop-divider {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
}
.map-stop-divider::before, .map-stop-divider::after {
    content: '';
    height: 1px;
    background: var(--earth-gold);
}
.map-stop-divider::before { width: 40px; }
.map-stop-divider i { color: var(--earth-gold); font-size: 10px; }
.map-stop-divider i:not([class]) { font-size: 0; }
.map-stop-divider i:not([class])::before { content: "\f219"; font-family: "Font Awesome 6 Free"; font-weight: 900; font-size: 9px; }

.map-stop-description {
    font-size: 0.88rem;
    color: #4b5563;
    line-height: 1.55;
    margin: 0;
}

.map-stop-media {
    width: 190px;
    flex-shrink: 0;
}

.map-stop-main-image {
    width: 100%;
    height: 150px;
    border-radius: 12px;
    object-fit: cover;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    transition: opacity 0.3s ease;
}

.map-stop-footer {
    padding: 0 24px 24px;
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.map-stop-meta-grid {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.map-stop-chip {
    border: 1px solid #e5e7eb;
    padding: 8px 13px;
    border-radius: 11px;
    font-size: 0.82rem;
    color: #374151;
    display: flex;
    align-items: center;
    gap: 8px;
    background: #f9fafb;
}
.map-stop-chip i { color: #4b5563; }

.map-stop-gallery {
    display: flex;
    gap: 10px;
}

.map-stop-thumbnail {
    width: calc(25% - 7.5px);
    height: 52px;
    border-radius: 8px;
    object-fit: cover;
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.3s ease;
    opacity: 0.7;
}
.map-stop-thumbnail:hover { opacity: 1; transform: translateY(-2px); }
.map-stop-thumbnail.active { opacity: 1; border-color: var(--earth-gold); }

.map-stop-cta {
    display: block;
    width: 100%;
    background: #111827;
    color: var(--earth-gold);
    border: none;
    padding: 13px;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 600;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
}
.map-stop-cta:hover { background: #1f2937; color: #fff; }

@media (max-width: 768px) {
    .map-stop-popup { width: calc(100vw - 40px); max-width: 400px; }
    .map-stop-body { display: flex; flex-direction: column; padding: 20px 20px 10px; gap: 15px; }
    .map-stop-media { width: 100%; }
    .map-stop-title { font-size: 1.5rem; }
    .map-stop-main-image { height: 160px; }
    .map-stop-footer { padding: 0 20px 20px; }
    .map-stop-thumbnail { height: 45px; }
    .map-stop-chip { padding: 6px 12px; font-size: 0.8rem; }
}

.td-map-fit-btn {
    position: absolute;
    right: 18px;
    top: 18px;
    z-index: 1000;
    border: 0;
    border-radius: 12px;
    background: #111827;
    color: var(--earth-gold);
    padding: 11px 14px;
    box-shadow: 0 12px 28px rgba(0,0,0,0.18);
    font-weight: 800;
    cursor: pointer;
}

.td-map-fit-btn:hover { background: #1f2937; color: #fff; }

/* Map Dropdown Navigator */
.td-map-dropdown-container { position: absolute; top: 85px; left: 10px; z-index: 1000; font-family: "Inter", sans-serif; }
.td-map-fm-btn { width: 45px; height: 45px; background: rgba(255, 255, 255, 0.6); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.4); border-radius: 50%; box-shadow: 0 5px 15px rgba(0,0,0,0.1); display: flex; justify-content: center; align-items: center; color: var(--earth-green); font-size: 1.2rem; cursor: pointer; transition: all 0.3s ease; }
.td-map-fm-btn:hover { background: rgba(255, 255, 255, 0.95); box-shadow: 0 8px 20px rgba(0,0,0,0.15); transform: scale(1.05); }
.td-map-dropdown-menu { position: absolute; top: 100%; left: 0; width: 280px; margin-top: 10px; background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(20px); border-radius: 16px; box-shadow: 0 15px 40px rgba(0,0,0,0.15); overflow-y: auto; max-height: 0; opacity: 0; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); pointer-events: none; }
.td-map-dropdown-container.open .td-map-dropdown-menu { max-height: 650px; opacity: 1; pointer-events: auto; }
.td-map-dropdown-item { padding: 12px 20px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid rgba(0,0,0,0.05); cursor: pointer; transition: background 0.2s ease; }
.td-map-dropdown-item:last-child { border-bottom: none; }
.td-map-dropdown-item:hover { background: rgba(212,175,55,0.1); }
.td-map-dropdown-item i { color: var(--earth-gold); width: 20px; text-align: center; }
.td-map-dropdown-item span { font-weight: 600; color: var(--earth-dark); font-size: 0.95rem; }

/* Premium Stay Modal */
.stay-modal-overlay { position: fixed; inset: 0; z-index: 999999; background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(10px); display: none; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.35s ease; padding: 20px; }
.stay-modal-overlay.open { display: flex; opacity: 1; }
.stay-modal { background: #fdfbf7; border-radius: 24px; width: 100%; max-width: 960px; position: relative; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 30px 80px rgba(0,0,0,0.25); transform: scale(0.96) translateY(15px); opacity: 0; transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1) 0.05s; max-height: 90vh; }
.stay-modal-overlay.open .stay-modal { transform: scale(1) translateY(0); opacity: 1; }
.stay-modal-header { padding: 30px 40px 10px; text-align: center; position: relative; }
.stay-modal-close { position: absolute; top: 30px; right: 40px; width: 44px; height: 44px; background: #fff; border: 1px solid #e0ddd5; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 1.2rem; color: var(--earth-gray); transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(0,0,0,0.05); z-index: 10; }
.stay-modal-close:hover { transform: rotate(90deg); color: #111; border-color: #ccc; }
.stay-modal-title { font-family: "Playfair Display", serif; font-size: 2.4rem; color: var(--earth-green); margin: 0 0 5px; font-weight: 700; }
.stay-modal-divider { font-size: 0.9rem; color: var(--earth-gold); display: flex; align-items: center; justify-content: center; margin: 10px 0 20px; }
.stay-modal-divider::before, .stay-modal-divider::after { content: ""; width: 60px; height: 1px; background: #e0ddd5; margin: 0 15px; }

.stay-tabs { display: flex; justify-content: center; gap: 0; background: #fff; border-radius: 12px; border: 1px solid #e0ddd5; overflow: hidden; margin: 0 auto 20px; max-width: 500px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
.stay-tabs button { flex: 1; padding: 14px 20px; background: transparent; border: none; color: var(--earth-dark); font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px; }
.stay-tabs button i { font-size: 1.1rem; opacity: 0.6; }
.stay-tabs button:hover { background: #faf9f5; }
.stay-tabs button.active { background: var(--earth-green); color: #fff; border-bottom: 3px solid var(--earth-gold); }
.stay-tabs button.active i { opacity: 1; color: var(--earth-gold); }

.stay-modal-body { display: flex; flex-direction: row; align-items: flex-start; padding: 0 40px 20px; overflow-y: auto; gap: 30px; flex: 1; min-height: 0; }
.stay-gallery { width: calc(50% - 15px); display: flex; flex-direction: column; gap: 15px; flex-shrink: 0; }
.stay-main-image-wrapper { position: relative; width: 100%; aspect-ratio: 4/3; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
.stay-main-image { width: 100%; height: 100%; object-fit: cover; transition: opacity 0.3s ease; }
.stay-img-counter { position: absolute; top: 15px; right: 15px; background: rgba(0,0,0,0.6); backdrop-filter: blur(4px); color: #fff; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; display: flex; align-items: center; gap: 6px; }
.stay-img-counter::before { content: "\f3e0"; font-family: "Font Awesome 6 Free"; font-weight: 900; }
.stay-img-nav { position: absolute; top: 50%; transform: translateY(-50%); width: 36px; height: 36px; background: rgba(255,255,255,0.9); border: none; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; color: var(--earth-dark); box-shadow: 0 4px 10px rgba(0,0,0,0.15); transition: all 0.2s ease; z-index: 5; }
.stay-img-nav:hover { background: #fff; transform: translateY(-50%) scale(1.1); }
.stay-img-prev { left: 15px; }
.stay-img-next { right: 15px; }
.stay-thumbnails { display: flex; gap: 10px; overflow-x: auto; padding-bottom: 5px; }
.stay-thumbnail { width: calc(25% - 7.5px); aspect-ratio: 4/3; object-fit: cover; border-radius: 8px; cursor: pointer; opacity: 0.6; transition: all 0.3s ease; border: 2px solid transparent; }
.stay-thumbnail:hover { opacity: 0.9; }
.stay-thumbnail.active { opacity: 1; border-color: var(--earth-gold); box-shadow: 0 4px 12px rgba(197,141,50,0.3); }

.stay-details-card { width: calc(50% - 15px); background: #fff; border-radius: 16px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); display: flex; flex-direction: column; flex-shrink: 0; }
.stay-title-row { display: flex; align-items: center; gap: 10px; margin-bottom: 5px; }
.stay-title-row h3 { font-family: "Playfair Display", serif; font-size: 1.8rem; color: var(--earth-green); margin: 0; font-weight: 700; }
.stay-subtitle { font-size: 1.05rem; color: var(--earth-gray); margin-bottom: 12px; font-weight: 500; }
.stay-meta { display: flex; align-items: center; gap: 12px; padding-bottom: 20px; border-bottom: 1px solid #f0eee5; margin-bottom: 20px; }
.stay-tier-badge { background: var(--earth-gold); color: #fff; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
.stay-location { font-size: 0.9rem; color: var(--earth-gray); display: flex; align-items: center; gap: 5px; }

.stay-price-section { margin-bottom: 15px; }
.stay-price-label { font-size: 0.75rem; font-weight: 700; color: #999; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 2px; }
.stay-price-value { font-size: 1.6rem; font-weight: 700; color: var(--earth-green); display: flex; align-items: baseline; gap: 5px; }
.stay-price-night { font-size: 0.9rem; font-weight: 500; color: var(--earth-gray); }

.stay-description { font-size: 0.95rem; line-height: 1.6; color: var(--earth-gray); margin-bottom: 20px; }

.stay-amenities-list { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 30px; }
.stay-amenity-chip { background: #fdfbf7; border: 1px solid #f0eee5; padding: 6px 12px; border-radius: 8px; font-size: 0.85rem; color: var(--earth-dark); display: flex; align-items: center; gap: 6px; font-weight: 500; }
.stay-amenity-chip i { color: var(--earth-green); }

.stay-modal-actions { display: flex; align-items: center; justify-content: space-between; gap: 15px; margin-top: auto; }
.stay-full-details-link { font-size: 0.95rem; font-weight: 700; color: var(--earth-green); text-decoration: underline; text-underline-offset: 3px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; transition: color 0.3s ease; white-space: nowrap; }
.stay-full-details-link:hover { color: var(--earth-gold); text-decoration: underline; }
.stay-btn { padding: 14px 20px; border-radius: 10px; font-weight: 700; font-size: 0.95rem; cursor: pointer; text-decoration: none; text-align: center; flex: 1; transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1); display: flex; align-items: center; justify-content: center; gap: 8px; border: 2px solid transparent; }
.stay-btn-primary { background: var(--earth-green); color: #fff; }
.stay-btn-primary:hover { background: #1f372a; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(44,74,59,0.25); }
.stay-btn-secondary { background: transparent; color: var(--earth-green); border-color: #e0ddd5; }
.stay-btn-secondary:hover { background: #f4efdc; border-color: var(--earth-gold); color: var(--earth-dark); transform: translateY(-2px); }
.hotel-website-action { width: 100%; }
.hotel-website-button { width: 100%; min-height: 48px; border-color: var(--earth-green); }
.hotel-website-button:focus-visible { outline: 3px solid var(--earth-gold); outline-offset: 3px; }
.hotel-website-button .fa-external-link-alt { font-size: 0.8em; }

.stay-trust-row { display: flex; justify-content: space-between; padding: 15px 40px; background: #f8f6f0; border-top: 1px solid #e8e5dc; font-size: 0.85rem; color: var(--earth-gray); font-weight: 500; }
.stay-trust-row i { margin-right: 5px; }

@media (max-width: 900px) {
    .stay-modal-body { flex-direction: column; }
    .stay-gallery, .stay-details-card { width: 100%; }
    .stay-step-indicator { display: none; }
}
@media (max-width: 500px) {
    .stay-modal-actions { flex-direction: column; }
    .stay-trust-row { flex-direction: column; gap: 10px; text-align: center; }
}
</style>

<nav class="td-tabs" id="tdTabs">
    <button class="active" data-tab="overview"><i class="fas fa-hand-holding-heart"></i>Overview</button>
    <button data-tab="itinerary"><i class="far fa-calendar-alt"></i>Itinerary</button>
    <button data-tab="important"><i class="fas fa-circle-info"></i>Important Info</button>
    <button data-tab="reviews"><i class="far fa-star"></i>Reviews</button>
</nav>

<main class="td-wrap td-layout">
    <section class="td-main">
        <article class="td-panel active" id="tab-overview">
            
            <!-- JOURNEY MAP SECTION -->
            <?php if (!empty($tourPlaces)): ?>
            <div id="journey-map-section">
                <h2 style="font-family: 'Playfair Display', serif; color: var(--earth-green); font-size: 2.2rem; margin-bottom: 10px;">Journey Map</h2>
                <div class="td-map-section" style="position: relative;">
                    <div id="map" class="td-map-container"></div>
                    <button type="button" class="td-map-fit-btn" onclick="fitJourneyRoute()"><i class="fas fa-route"></i> Fit route</button>
                    
                    <div class="td-map-dropdown-container" id="mapDropdownContainer">
                        <button class="td-map-fm-btn active" title="Menu" onclick="toggleMapDropdown()">
                            <i class="fas fa-map"></i>
                        </button>
                        <div class="td-map-dropdown-menu" id="mapDropdownMenu">
                            <!-- Populated dynamically by JS -->
                        </div>
                    </div>

                    <div class="td-timeline" id="tdTimeline">
                        <?php foreach ($tourPlaces as $index => $place): ?>
                        <div class="td-timeline-item" data-index="<?php echo $index; ?>" data-lat="<?php echo $place['latitude']; ?>" data-lng="<?php echo $place['longitude']; ?>">
                            <h4>Day <?php echo td_h($place['day_number']); ?>: <?php echo td_h($place['place_name']); ?></h4>
                            <p><?php echo td_h($place['short_description']); ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <style>
                .td-coverflow-wrapper {
                    --side-peek: clamp(30px, 4.8vw, 48px);
                    position: relative;
                    margin: 40px 0 26px;
                    padding: 12px var(--side-peek) 0;
                    overflow: hidden;
                    background: transparent;
                    isolation: isolate;
                }
                .td-swiper-coverflow {
                    width: 100%;
                    overflow: visible;
                    padding: 14px 0 76px;
                }
                .td-swiper-coverflow .swiper-wrapper {
                    align-items: center;
                    transition-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
                }
                .td-swiper-coverflow .swiper-slide {
                    width: calc(100% - (var(--side-peek) * 2));
                    max-width: 900px;
                    aspect-ratio: 16 / 9;
                    height: auto;
                    border-radius: 18px;
                    overflow: hidden;
                    background-color: #08121f;
                    display: flex;
                    justify-content: center;
                    box-shadow: 0 12px 30px rgba(5, 13, 27, 0.24);
                    transition:
                        transform 940ms cubic-bezier(0.22, 1, 0.36, 1),
                        filter 940ms ease,
                        opacity 940ms ease,
                        box-shadow 940ms ease;
                    filter: brightness(0.56) blur(1.5px) saturate(0.84);
                    opacity: 0.64;
                    will-change: transform, opacity, filter;
                    z-index: 1;
                }
                .td-swiper-coverflow .swiper-slide::after {
                    content: "";
                    position: absolute;
                    inset: 0;
                    background: linear-gradient(90deg, rgba(5,13,27,.42), transparent 34%, transparent 66%, rgba(5,13,27,.42));
                    pointer-events: none;
                    opacity: 1;
                    transition: opacity 940ms ease;
                }
                .td-swiper-coverflow .swiper-slide-prev,
                .td-swiper-coverflow .swiper-slide-next {
                    z-index: 2;
                }
                .td-swiper-coverflow .swiper-slide-active {
                    filter: brightness(1) blur(0) saturate(1);
                    opacity: 1;
                    z-index: 5;
                    box-shadow: 0 28px 70px rgba(7, 18, 35, 0.34);
                }
                .td-swiper-coverflow .swiper-slide-active::after {
                    opacity: 0;
                }
                .td-swiper-coverflow .swiper-slide img {
                    display: block;
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                }
                .td-gallery-nav {
                    position: absolute;
                    top: calc(50% - 24px);
                    z-index: 10;
                    width: 44px;
                    height: 44px;
                    border: 1px solid rgba(255,255,255,.58);
                    border-radius: 50%;
                    background: rgba(9, 19, 33, 0.62);
                    color: #fff;
                    display: grid;
                    place-items: center;
                    cursor: pointer;
                    box-shadow: 0 12px 28px rgba(0,0,0,.24);
                    backdrop-filter: blur(8px);
                    transition: transform .28s ease, background .28s ease, border-color .28s ease;
                }
                .td-gallery-nav:hover {
                    transform: translateY(-1px) scale(1.04);
                    background: rgba(201, 143, 45, 0.9);
                    border-color: rgba(255,255,255,.9);
                }
                .td-gallery-nav--prev { left: calc(var(--side-peek) + 10px); }
                .td-gallery-nav--next { right: calc(var(--side-peek) + 10px); }
                .td-swiper-coverflow .swiper-pagination {
                    bottom: 24px;
                }
                .td-swiper-coverflow .swiper-pagination-bullet {
                    width: 11px;
                    height: 11px;
                    min-width: 11px;
                    min-height: 11px;
                    border-radius: 50%;
                    background: #9da3aa;
                    opacity: .55;
                    transition: transform .3s ease, opacity .3s ease, background .3s ease, box-shadow .3s ease;
                }
                .td-swiper-coverflow .swiper-pagination-bullet-active {
                    width: 11px;
                    height: 11px;
                    border-radius: 50%;
                    opacity: 1;
                    background: var(--vt-gold, #c58d32);
                    box-shadow: 0 0 0 3px rgba(197, 141, 50, .18);
                    transform: scale(1.18);
                }
                @media(max-width: 700px) {
                    .td-coverflow-wrapper {
                        --side-peek: 26px;
                        padding-left: var(--side-peek);
                        padding-right: var(--side-peek);
                    }
                    .td-swiper-coverflow .swiper-slide {
                        border-radius: 14px;
                    }
                    .td-gallery-nav {
                        width: 38px;
                        height: 38px;
                    }
                    .td-gallery-nav--prev { left: 34px; }
                    .td-gallery-nav--next { right: 34px; }
                }
            </style>
            <div class="td-coverflow-wrapper">
                <div class="swiper td-swiper-coverflow">
                    <div class="swiper-wrapper">
                        <?php foreach ($gallery as $index => $image): ?>
                            <div class="swiper-slide">
                                <img src="<?php echo td_h($image); ?>" alt="Tour photo <?php echo $index + 1; ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
                <button class="td-gallery-nav td-gallery-nav--prev" type="button" aria-label="Previous photo"><i class="fas fa-chevron-left"></i></button>
                <button class="td-gallery-nav td-gallery-nav--next" type="button" aria-label="Next photo"><i class="fas fa-chevron-right"></i></button>
            </div>

            <h2>Tour Highlights</h2>
            <ul class="td-check-grid">
                <?php foreach (($tour['highlights'] ?? []) as $highlight): ?>
                    <li><i class="fas fa-check"></i><?php echo td_h($highlight); ?></li>
                <?php endforeach; ?>
            </ul>


            <!-- OLD STAY OPTIONS REMOVED -->

            <div class="td-ready">
                <i class="far fa-calendar-days"></i>
                <div>
                    <h3>Ready to Explore Sri Lanka's Heritage?</h3>
                    <p>Request date-matched hotels, services and a transparent written quotation.</p>
                </div>
                <button type="button" data-open-availability>Enquire Now</button>
            </div>
        </article>

        <article class="td-panel" id="tab-itinerary">
            <h2>Generated Tour Documentation</h2>
            <div class="td-document">
                <h3>Vandila Tours - Provisional Travel Itinerary</h3>
                <p>This document summarizes the selected tour, travel dates, participant count, estimated charges, inclusions, exclusions and essential conditions. Final confirmation is issued only after availability is verified by Vandila Tours.</p>
                <dl>
                    <div><dt>Tour</dt><dd><?php echo td_h($tour['title']); ?></dd></div>
                    <div><dt>Duration</dt><dd><?php echo td_h($tour['duration']); ?></dd></div>
                    <div><dt>Tour Type</dt><dd><?php echo td_h($tour['tour_type']); ?></dd></div>
                    <div><dt>Start/End</dt><dd><?php echo td_h($tour['start_end_location']); ?></dd></div>
                    <div><dt>Transport</dt><dd><?php echo td_h($tour['transport']); ?></dd></div>
                </dl>
                <h3>Daily Itinerary</h3>
                <?php foreach (($tour['itinerary'] ?? []) as $day): ?>
                    <section>
                        <h4>Day <?php echo td_h($day['day'] ?? ''); ?>: <?php echo td_h($day['title'] ?? ''); ?></h4>
                        <p><?php echo td_h($day['description'] ?? ''); ?></p>
                        <?php if (!empty($day['starting_location']) || !empty($day['ending_location'])): ?>
                            <p><strong>Route:</strong> <?php echo td_h($day['starting_location'] ?? ''); ?> → <?php echo td_h($day['ending_location'] ?? ''); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($day['activities'])): ?><p><strong>Activities:</strong> <?php echo td_h(implode(' • ', $day['activities'])); ?></p><?php endif; ?>
                        <?php if (!empty($day['hotel'])): ?><p><strong>Stay:</strong> <?php echo td_h($day['hotel']); ?><?php echo !empty($day['room_category']) ? ' — ' . td_h($day['room_category']) : ''; ?></p><?php endif; ?>
                        <?php if (isset($day['approximate_driving_distance_km'])): ?><p><strong>Travel:</strong> about <?php echo td_h($day['approximate_driving_distance_km']); ?> km / <?php echo td_h($day['approximate_travel_time'] ?? ''); ?></p><?php endif; ?>
                        <?php if (!empty($day['important_notes'])): ?><p><strong>Note:</strong> <?php echo td_h($day['important_notes']); ?></p><?php endif; ?>
                    </section>
                <?php endforeach; ?>
                <h3>Legal Notes</h3>
                <ol>
                    <?php foreach (($tour['legal_notes'] ?? []) as $label => $note): ?><li><?php echo is_string($label) ? '<strong>' . td_h(ucwords(str_replace('_', ' ', $label))) . ':</strong> ' : ''; ?><?php echo td_h($note); ?></li><?php endforeach; ?>
                </ol>
            </div>
        </article>

        <article class="td-panel" id="tab-important">
            <h2>Important Info</h2>
            <ul class="td-info-list">
                <?php foreach (($tour['important_info'] ?? []) as $info): ?><li><i class="fas fa-circle-info"></i><?php echo td_h($info); ?></li><?php endforeach; ?>
            </ul>
            <h2>Included</h2>
            <ul class="td-check-grid">
                <?php foreach (($tour['inclusions'] ?? []) as $item): ?><li><i class="fas fa-check"></i><?php echo td_h($item); ?></li><?php endforeach; ?>
            </ul>
            <h2>Not Included</h2>
            <ul class="td-info-list">
                <?php foreach (($tour['exclusions'] ?? []) as $item): ?><li><i class="fas fa-xmark"></i><?php echo td_h($item); ?></li><?php endforeach; ?>
            </ul>
        </article>

        <article class="td-panel" id="tab-reviews">
            <h2>Reviews</h2>
            <?php $reviews = $tour['reviews_json'] ?? []; ?>
            <?php foreach ($reviews as $review): ?>
                <div class="td-review">
                    <strong><?php echo td_h($review['name'] ?? 'Guest'); ?></strong>
                    <span class="td-stars"><?php 
                        $rating = (int)($review['rating'] ?? 5);
                        for($i=1; $i<=5; $i++) echo $i <= $rating ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>'; 
                    ?></span>
                    <p><?php echo td_h($review['comment'] ?? ''); ?></p>
                </div>
            <?php endforeach; ?>
            <?php if (empty($reviews)): ?>
                <p>No reviews yet. Be the first to review this tour!</p>
            <?php endif; ?>

            <div class="td-review-form-container">
                <h3>Leave a Review</h3>
                <form action="" method="POST" class="td-review-form">
                    <input type="hidden" name="action" value="submit_review">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="review_name">Your Name</label>
                            <input type="text" id="review_name" name="review_name" placeholder="John Doe" required>
                        </div>
                        <div class="form-group">
                            <label for="review_rating">Rating</label>
                            <select id="review_rating" name="review_rating" required>
                                <option value="5">5 Stars - Excellent</option>
                                <option value="4">4 Stars - Very Good</option>
                                <option value="3">3 Stars - Average</option>
                                <option value="2">2 Stars - Poor</option>
                                <option value="1">1 Star - Terrible</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="review_comment">Your Review</label>
                        <textarea id="review_comment" name="review_comment" placeholder="Tell us about your experience..." rows="4" required></textarea>
                    </div>
                    <button type="submit" name="submit_review" class="td-btn-submit-review">Submit Review</button>
                </form>
            </div>
        </article>
    </section>

    <aside class="td-sidebar" id="availability">
        <div class="td-summary-card">
            <h2>Tour Summary</h2>
            <dl>
                <div><dt><i class="far fa-clock"></i>Duration</dt><dd><?php echo td_h($tour['duration']); ?></dd></div>
                <div><dt><i class="fas fa-location-dot"></i>Start/End Location</dt><dd><?php echo td_h($tour['start_end_location']); ?></dd></div>
                <div><dt><i class="fas fa-people-group"></i>Tour Type</dt><dd><?php echo td_h($tour['tour_type']); ?></dd></div>
                <div><dt><i class="fas fa-users"></i>Group Size</dt><dd><?php echo td_h($tour['group_size']); ?></dd></div>
                <div><dt><i class="fas fa-car"></i>Transport</dt><dd><?php echo td_h($tour['transport']); ?></dd></div>
                <div><dt><i class="far fa-calendar"></i>Best Time to Visit</dt><dd><?php echo td_h($tour['best_time_to_visit']); ?></dd></div>
            </dl>
        </div>

        <div class="td-booking-card">
            <span><?php echo $quoteRequired ? 'Tailored Pricing' : 'Price Per Person'; ?></span>
            <strong<?php echo $quoteRequired ? '' : ' data-lkr="' . td_h($adultPrice) . '"'; ?>><?php echo $quoteRequired ? 'Request a quote' : vt_money($adultPrice); ?></strong>
            <small><?php echo $quoteRequired ? 'Hotels, transport and activities are date-matched before pricing.' : 'Child price: <span data-lkr="' . td_h($childPrice) . '">' . vt_money($childPrice) . '</span>'; ?></small>
            <?php if (!$quoteRequired): ?>
            <label class="td-booking-currency">Currency
                <select data-currency-select aria-label="Booking currency">
                    <?php foreach (vt_currency_options() as $code => $meta): ?>
                        <option value="<?php echo td_h($code); ?>" <?php echo vt_currency_code() === $code ? 'selected' : ''; ?>>
                            <?php echo td_h($code . ' - ' . $meta['label']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <?php endif; ?>
            <label>Adults<input id="adults" type="number" min="1" value="2"></label>
            <label>Children<input id="children" type="number" min="0" value="0"></label>
            <label>Travel Date<input id="travelDate" type="date"></label>
            <div class="td-total"><span><?php echo $quoteRequired ? 'Price status' : 'Total Estimate'; ?></span><strong id="totalPrice"<?php echo $quoteRequired ? '' : ' data-lkr="' . td_h($adultPrice * 2) . '"'; ?>><?php echo $quoteRequired ? 'Pending tailored quote' : td_h(vt_currency_service()->format($adultPrice * 2)); ?></strong></div>
            <button type="button" data-open-availability>Check Availability</button>
            <button type="button" id="downloadDoc">Download Itinerary (PDF)</button>
        </div>

        <div class="td-help">
            <h3>Need Help?</h3>
            <p>Our travel experts are ready to assist you.</p>
            <a href="tel:+94776288279"><i class="fas fa-phone"></i>+94776288279</a>
            <a href="mailto:samithsisira1972@gmail.com"><i class="far fa-envelope"></i>samithsisira1972@gmail.com</a>
            <a href="https://wa.me/<?php echo td_h($whatsapp); ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i>WhatsApp: +94776288279</a>
            <button type="button" class="td-help-wechat" data-td-wechat-open><i class="fab fa-weixin"></i>WeChat QR</button>
        </div>
    </aside>
</main>

<section class="td-trust">
    <div class="td-wrap">
        <div><i class="fas fa-shield-dollar"></i><strong>Transparent Quotation</strong><span>Confirmed services are itemized.</span></div>
        <div><i class="far fa-calendar-check"></i><strong>Flexible Planning</strong><span>Dates are checked before confirmation.</span></div>
        <div><i class="far fa-user-star"></i><strong>Local Operations</strong><span>Sri Lanka-based route planning.</span></div>
        <div><i class="fas fa-headset"></i><strong>Trip Support</strong><span>Contact details are supplied at confirmation.</span></div>
    </div>
</section>

<div class="td-modal" id="availabilityModal" role="dialog" aria-modal="true" aria-label="Tour availability">
    <div class="td-modal__panel">
        <button class="td-modal__close" type="button" aria-label="Close">&times;</button>
        <h2>Availability Summary</h2>
        <p id="modalSummary"></p>
        <div class="td-qr-row">
            <div>
                <div class="td-fake-qr" aria-label="WhatsApp QR"><span></span><span></span><span></span></div>
                <strong>WhatsApp</strong>
                <a id="whatsappBook" target="_blank" rel="noopener">Send Booking Details</a>
            </div>
            <div>
                <div class="td-fake-qr alt" aria-label="WeChat QR"><span></span><span></span><span></span></div>
                <strong>WeChat</strong>
                <button type="button" id="copyWechat">Copy WeChat Summary</button>
            </div>
        </div>
    </div>
</div>

<div class="td-wechat-modal" id="tdWechatModal" hidden>
    <div class="td-wechat-backdrop" data-td-wechat-close></div>
    <div class="td-wechat-dialog" role="dialog" aria-modal="true" aria-label="WeChat QR code">
        <button type="button" class="td-wechat-close" data-td-wechat-close aria-label="Close">&times;</button>
        <h2>Scan WeChat QR</h2>
        <img src="assets/images/wechat-qr.webp" alt="WeChat QR code">
    </div>
</div>

<div class="stay-modal-overlay" id="hotelModal" onclick="if(event.target === this) closeHotelModal()">
    <div class="stay-modal">
        <button class="stay-modal-close" onclick="closeHotelModal()">&times;</button>
        <div class="stay-modal-header">
            <h2 class="stay-modal-title">Choose Your Stay</h2>
            <div class="stay-modal-divider"><i class="fas fa-leaf"></i></div>
            
            <div class="stay-tabs" id="hotelModalTabs">
                <!-- Dynamically populated -->
            </div>
        </div>
        <div id="hotelModalContent" style="display: flex; flex-direction: column; flex: 1; min-height: 0;">
            <!-- Dynamically populated -->
        </div>
    </div>
</div>

<div class="stay-modal-overlay" id="placeDetailsModal" onclick="if(event.target === this) closePlaceDetailsModal()">
    <div class="stay-modal" style="max-width: 600px;">
        <button class="stay-modal-close" onclick="closePlaceDetailsModal()">&times;</button>
        <div class="stay-modal-header">
            <h2 class="stay-modal-title" id="pdmTitle">Place Details</h2>
            <div class="stay-modal-divider" style="color: var(--earth-gold); font-weight: 700;"><i class="fas fa-map-marker-alt"></i> &nbsp;DAY <span id="pdmDay"></span></div>
        </div>
        <div style="padding: 0 40px 40px; overflow-y: auto;">
            <img id="pdmImage" src="" alt="" style="width: 100%; height: 250px; object-fit: cover; border-radius: 16px; margin-bottom: 20px; box-shadow: 0 10px 20px rgba(0,0,0,0.1);">
            <div id="pdmDesc" style="font-size: 1rem; color: #4b5563; line-height: 1.7; margin-bottom: 25px;"></div>
            
            <h4 style="font-family: 'Playfair Display', serif; color: var(--earth-dark); font-weight: 700; margin-bottom: 15px; font-size: 1.3rem;" id="pdmActivitiesTitle">Activities & Highlights</h4>
            <ul id="pdmActivities" style="list-style: none; padding: 0; margin: 0; color: #374151;">
                <!-- Dynamically populated -->
            </ul>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/partials/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
const baseAdultPrice = <?php echo json_encode((float)$tour['price']); ?>;
const baseChildPrice = <?php echo json_encode(!empty($tour['child_price_same_as_adult']) ? (float)$tour['price'] : (float)($tour['child_price'] ?: (float)$tour['price'] * 0.7)); ?>;
const quoteRequired = <?php echo $quoteRequired ? 'true' : 'false'; ?>;
const tourTitle = <?php echo json_encode($tour['title']); ?>;
const whatsAppNumber = <?php echo json_encode($whatsapp); ?>;
const wechatId = <?php echo json_encode($wechat); ?>;

window.openPlaceDetailsModal = function(title, day, descEnc, actsEnc, img) {
    document.getElementById('pdmTitle').innerText = title;
    document.getElementById('pdmDay').innerText = day;
    document.getElementById('pdmDesc').innerHTML = escapeHtml(decodeURIComponent(descEnc)).replace(/\n/g, '<br>');
    document.getElementById('pdmImage').src = img;
    
    let acts = [];
    try { acts = JSON.parse(decodeURIComponent(actsEnc)); } catch(e) {}
    
    const actsUl = document.getElementById('pdmActivities');
    const actsTitle = document.getElementById('pdmActivitiesTitle');
    
    if (acts && acts.length > 0) {
        actsTitle.style.display = 'block';
        actsUl.style.display = 'block';
        actsUl.innerHTML = acts.map(a => `<li style="margin-bottom: 10px; display: flex; gap: 10px; align-items: flex-start;"><i class="fas fa-check-circle" style="color: var(--earth-gold); margin-top: 5px;"></i> <span>${escapeHtml(a)}</span></li>`).join('');
    } else {
        actsTitle.style.display = 'none';
        actsUl.style.display = 'none';
    }
    
    document.getElementById('placeDetailsModal').classList.add('open');
    document.body.style.overflow = 'hidden';
};

window.closePlaceDetailsModal = function() {
    document.getElementById('placeDetailsModal').classList.remove('open');
    document.body.style.overflow = '';
};

window.updateMapMainImg = function(thumb, src) {
    let popupNode = thumb.closest('.map-stop-popup');
    if (!popupNode) return;
    const nextSrc = src || thumb.getAttribute('data-src') || thumb.src;
    popupNode.querySelector('.map-stop-main-image').src = nextSrc;
    popupNode.querySelectorAll('.map-stop-thumbnail').forEach(n => n.classList.remove('active'));
    thumb.classList.add('active');
};

function bookingState() {
  const adults = Math.max(1, parseInt(document.getElementById('adults').value || '1', 10));
  const children = Math.max(0, parseInt(document.getElementById('children').value || '0', 10));
  const date = document.getElementById('travelDate').value || 'Flexible date';
  
  let hotelExtras = 0;
  if (mapPlaces && allHotels) {
      mapPlaces.forEach(place => {
          if (place.place_type === 'hotel') {
              const nights = parseInt(place.nights) || 1;
              let selectedRoomId = selectedHotels[place.id];
              let roomOpt = null;
              
              if (selectedRoomId) {
                  roomOpt = allHotels.find(h => h.room_id == selectedRoomId);
              } else {
                  // Fallback to default room
                  roomOpt = allHotels.find(h => h.tour_place_id == place.id && h.is_default == 1);
                  if (!roomOpt) roomOpt = allHotels.find(h => h.tour_place_id == place.id);
              }
              
              if (roomOpt) {
                  hotelExtras += (parseFloat(roomOpt.price_per_night) || 0) * nights;
              }
          }
      });
  }
  
  const total = adults * (baseAdultPrice + hotelExtras) + children * (baseChildPrice + hotelExtras);
  return { adults, children, date, total };
}

// Map Logic
const mapPlaces = <?php echo json_encode($tourPlaces ?? []); ?>;
const allHotels = <?php echo json_encode($tourHotels ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
let layerGroup;
let map;
let markers = [];
let polyline = null;
let selectedHotels = JSON.parse(localStorage.getItem('vandila_tour_' + <?php echo $id ?? 0; ?> + '_hotels') || '{}');
let currentFilter = 'all';
let journeyBounds = null;

function mapArray(value) {
    if (Array.isArray(value)) return value.filter(Boolean);
    if (!value) return [];
    try {
        const parsed = JSON.parse(value);
        return Array.isArray(parsed) ? parsed.filter(Boolean) : [];
    } catch (e) {
        return [];
    }
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (char) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    }[char]));
}

function escapeAttr(value) {
    return escapeHtml(value).replace(/`/g, '&#096;');
}

function limitText(value, length) {
    const text = String(value || '').trim();
    return text.length > length ? text.slice(0, length).trim() + '...' : text;
}

if (mapPlaces.length > 0) {
    document.addEventListener('DOMContentLoaded', () => {
        map = L.map('map', {
            scrollWheelZoom: true,
            wheelDebounceTime: 35,
            wheelPxPerZoomLevel: 90,
            zoomSnap: 0.25,
            zoomDelta: 0.5,
            doubleClickZoom: true,
            touchZoom: true,
            dragging: true
        });
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap contributors &copy; CARTO'
        }).addTo(map);

        setTimeout(() => {
            map.invalidateSize();
            updateMapRoute();
        }, 300);
    });
}

window.fitJourneyRoute = function() {
    if (map && journeyBounds && journeyBounds.isValid()) {
        map.fitBounds(journeyBounds, { padding: [80, 80], maxZoom: 11 });
    }
};

window.toggleMapDropdown = function() {
    document.getElementById('mapDropdownContainer').classList.toggle('open');
};

window.selectMapLocation = function(index) {
    document.getElementById('mapDropdownContainer').classList.remove('open');
    if (markers[index]) {
        if (markers[index].getPopup()) markers[index].openPopup();
        else markers[index].fire('click'); // For hotels, triggers openHotelModal
        map.flyTo(markers[index].getLatLng(), 13, { duration: 1.5, easeLinearity: 0.25 });
        
        // Update button text
        const place = mapPlaces[index];
        const markerTitle = place.place_type === 'hotel' && allHotels.find(h => h.hotel_id == selectedHotels[place.id]) 
                            ? allHotels.find(h => h.hotel_id == selectedHotels[place.id]).hotel_name 
                            : place.place_name;
        document.getElementById('mapDropdownActiveText').innerText = `Day ${place.day_number || ''}: ${markerTitle}`;
    }
};

// Close dropdown if clicked outside
document.addEventListener('click', (e) => {
    const container = document.getElementById('mapDropdownContainer');
    if (container && !container.contains(e.target)) {
        container.classList.remove('open');
    }
});

function updateMapRoute() {
    if (!map) return;
    if (layerGroup) map.removeLayer(layerGroup);
    layerGroup = L.layerGroup().addTo(map);

    markers = [];
    const latlngs = [];
    const bounds = L.latLngBounds();
    let timelineHTML = '';
    let dropdownHTML = '';
    let pointIndex = 0;

    mapPlaces.forEach((place) => {
        let pType = place.place_type || 'visit';

        let pLat = parseFloat(place.latitude);
        let pLng = parseFloat(place.longitude);
        let markerTitle = place.place_name;
        let markerDesc = place.short_description;
        let markerImg = place.main_image;
        
        let placeOptions = [];
        let selectedHotel = null;

        if (pType === 'hotel') {
            placeOptions = allHotels.filter(h => h.tour_place_id == place.id);
            if (placeOptions.length > 0) {
                let sId = selectedHotels[place.id];
                selectedHotel = placeOptions.find(h => h.room_id == sId) || placeOptions.find(h => h.is_default == 1) || placeOptions[0];
                
                pLat = parseFloat(selectedHotel.latitude) || pLat;
                pLng = parseFloat(selectedHotel.longitude) || pLng;
                markerTitle = selectedHotel.hotel_name;
                markerDesc = selectedHotel.location_name + ' - Click to view options';
                markerImg = selectedHotel.hotel_main_image || selectedHotel.main_image;
            }
        }

        if (!isNaN(pLat) && !isNaN(pLng)) {
            let iconColor = pType === 'hotel' ? '#D4AF37' : (pType === 'activity' ? '#E67E22' : '#2C4A3B');
            let iconHtml = pType === 'hotel' ? '<i class="fas fa-bed" style="color:white; font-size:12px; line-height:22px; text-align:center; display:block;"></i>' : '';
            
            const customIcon = L.divIcon({
                className: 'custom-leaflet-marker',
                html: `<div style="background-color: ${iconColor}; width: 28px; height: 28px; border-radius: 50%; border: 3px solid white; box-shadow: 0 3px 10px rgba(0,0,0,0.3); transition: transform 0.3s ease;">${iconHtml}</div>`,
                iconSize: [28, 28],
                iconAnchor: [14, 14]
            });

            const marker = L.marker([pLat, pLng], {icon: customIcon}).addTo(layerGroup);
            markers[pointIndex] = marker;
            
            if (pType === 'hotel' && placeOptions.length > 0) {
                marker.on('click', () => openHotelModal(place.id, placeOptions));
            } else {
                const adminTitle = place.popup_title || markerTitle || place.place_name || 'Journey Stop';
                const safeTitle = escapeHtml(adminTitle);
                const safeType = escapeHtml(place.place_label || (pType === 'visit' ? 'Destination' : 'Stop'));
                const safeDuration = escapeHtml(place.estimated_duration || '');
                const safeHighlight = escapeHtml(place.highlight_label || '');
                const safeMainImage = escapeAttr(markerImg || 'assets/images/about.webp');
                let placeLabel = `<div class="map-stop-chip"><i class="fas fa-map-marker-alt"></i> ${safeType}</div>`;
                let durationLabel = safeDuration ? `<div class="map-stop-chip"><i class="far fa-clock"></i> ${safeDuration}</div>` : '';
                let highlightLabel = safeHighlight ? `<div class="map-stop-chip"><i class="far fa-star"></i> ${safeHighlight}</div>` : '';
                
                let galleryThumbs = '';
                const gImages = mapArray(place.gallery_images);
                const allImgs = [markerImg || 'assets/images/about.webp', ...gImages].filter(Boolean).slice(0, 5);
                if (allImgs.length > 1) {
                    galleryThumbs = `<div class="map-stop-gallery">`;
                    allImgs.forEach((img, idx) => {
                        let actCls = idx === 0 ? 'active' : '';
                        const safeImg = escapeAttr(img);
                        galleryThumbs += `<img src="${safeImg}" data-src="${safeImg}" alt="${safeTitle} photo ${idx + 1}" class="map-stop-thumbnail ${actCls}" onclick="updateMapMainImg(this)">`;
                    });
                    galleryThumbs += `</div>`;
                }
                
                let sDesc = markerDesc ? `<p class="map-stop-description">${escapeHtml(limitText(markerDesc, 170))}</p>` : '';
                let acts = encodeURIComponent(JSON.stringify(mapArray(place.activities)));
                let fDesc = encodeURIComponent(place.full_description || markerDesc || '');
                let encodedTitle = encodeURIComponent(adminTitle);

                marker.bindPopup(`
                    <div class="map-stop-popup">
                        <div class="map-stop-body">
                            <div class="map-stop-text">
                                <div class="map-stop-day-badge"><i class="fas fa-compass"></i> DAY ${escapeHtml(place.day_number || '')}</div>
                                <h4 class="map-stop-title">${safeTitle}</h4>
                                <div class="map-stop-divider"><i>✦</i></div>
                                ${sDesc}
                            </div>
                            <div class="map-stop-media">
                                <img src="${safeMainImage}" alt="${safeTitle}" class="map-stop-main-image">
                            </div>
                        </div>
                        <div class="map-stop-footer">
                            <div class="map-stop-meta-grid">
                                ${placeLabel}
                                ${durationLabel}
                                ${highlightLabel}
                            </div>
                            ${galleryThumbs}
                            <button class="map-stop-cta" onclick="openPlaceDetailsModal(decodeURIComponent('${encodedTitle}'), ${parseInt(place.day_number || 1, 10)}, '${fDesc}', '${acts}', '${safeMainImage}')">View Details &nbsp;<i class="fas fa-arrow-right"></i></button>
                        </div>
                        <div class="map-stop-pointer"></div>
                    </div>
                `, { maxWidth: 560, minWidth: 340, closeButton: false, autoPan: true, keepInView: true, offset: [0, -16], autoPanPadding: [60, 60] });
            }

            marker.on('click', () => {
                document.querySelectorAll('.td-timeline-item').forEach(el => el.classList.remove('active'));
                const timelineItem = document.querySelector(`.td-timeline-item[data-index="${pointIndex}"]`);
                if (timelineItem) {
                    timelineItem.classList.add('active');
                    timelineItem.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });

            latlngs.push([pLat, pLng]);
            bounds.extend([pLat, pLng]);
            
            let tlIcon = pType === 'hotel' ? '<i class="fas fa-bed"></i> ' : (pType === 'activity' ? '<i class="fas fa-person-hiking"></i> ' : '<i class="fas fa-map-marker-alt"></i> ');
            
            timelineHTML += `
                <div class="td-timeline-item" data-index="${pointIndex}">
                    <h4>${tlIcon}Day ${escapeHtml(place.day_number || '')}: ${escapeHtml(markerTitle)}</h4>
                    <p>${escapeHtml(markerDesc || '')}</p>
                </div>`;
                
            dropdownHTML += `
                <div class="td-map-dropdown-item" onclick="selectMapLocation(${pointIndex})">
                    ${tlIcon}
                    <span>Day ${escapeHtml(place.day_number || '')}: ${escapeHtml(markerTitle)}</span>
                </div>`;
                
            pointIndex++;
        }
    });

    document.getElementById('tdTimeline').innerHTML = timelineHTML;
    const dropdownMenu = document.getElementById('mapDropdownMenu');
    if (dropdownMenu) dropdownMenu.innerHTML = dropdownHTML;
    
    bindTimelineEvents();

    if (polyline) map.removeLayer(polyline);
    if (latlngs.length > 1) {
        const coordsStr = latlngs.map(ll => `${ll[1]},${ll[0]}`).join(';');
        fetch(`https://router.project-osrm.org/route/v1/driving/${coordsStr}?overview=full&geometries=geojson`)
            .then(response => response.json())
            .then(data => {
                if (data.routes && data.routes.length > 0) {
                    polyline = L.geoJSON(data.routes[0].geometry, {
                        style: { color: '#2C4A3B', weight: 4, opacity: 0.8, dashArray: '10, 10' }
                    }).addTo(map);
                } else {
                    polyline = L.polyline(latlngs, {color: '#2C4A3B', weight: 4, dashArray: '8, 12', opacity: 0.8}).addTo(map);
                }
            })
            .catch(err => {
                polyline = L.polyline(latlngs, {color: '#2C4A3B', weight: 4, dashArray: '8, 12', opacity: 0.8}).addTo(map);
            });
    }
    
    if (latlngs.length > 0) {
        journeyBounds = bounds;
        map.fitBounds(bounds, { padding: [80, 80], maxZoom: 11 });
    }
}

function bindTimelineEvents() {
    document.querySelectorAll('.td-timeline-item').forEach(item => {
        item.addEventListener('click', function() {
            const index = this.getAttribute('data-index');
            if (markers[index]) {
                if (markers[index].getPopup()) markers[index].openPopup();
                else markers[index].fire('click');
                map.flyTo(markers[index].getLatLng(), 12);
            }
            document.querySelectorAll('.td-timeline-item').forEach(el => el.classList.remove('active'));
            this.classList.add('active');
        });
    });
}

let activePlaceId = null;
let activePlaceOptions = [];

window.openHotelModal = function(placeId, options) {
    activePlaceId = placeId;
    activePlaceOptions = options;
    const modal = document.getElementById('hotelModal');
    
    // Default to the selected room_id, or the first option's room_id
    let selectedId = selectedHotels[placeId] || options[0].room_id;
    
    let tabsHtml = '';
    options.forEach((opt, index) => {
        let isActive = opt.room_id == selectedId ? 'active' : '';
        let tabIcon = index === 0 ? '<i class="fas fa-hotel"></i>' : '<i class="fas fa-bed"></i>';
        tabsHtml += `<button class="${isActive}" onclick="renderHotelModalContent(${opt.room_id})">${tabIcon} ${opt.hotel_name}</button>`;
    });
    document.getElementById('hotelModalTabs').innerHTML = tabsHtml;
    
    renderHotelModalContent(selectedId);
    
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
}

window.currentModalGallery = [];
window.currentModalGalleryIndex = 0;

window.setStayImage = function(index) {
    if(!window.currentModalGallery[index]) return;
    window.currentModalGalleryIndex = index;
    document.getElementById('stayMainImage').src = window.currentModalGallery[index];
    document.getElementById('stayImgCounter').innerHTML = `${index + 1} / ${window.currentModalGallery.length}`;
    
    // Update thumbnail classes
    document.querySelectorAll('#stayThumbnails .stay-thumbnail').forEach((thumb, i) => {
        if(i === index) thumb.classList.add('active');
        else thumb.classList.remove('active');
    });
}

window.navStayImage = function(dir) {
    let newIndex = window.currentModalGalleryIndex + dir;
    if(newIndex >= window.currentModalGallery.length) newIndex = 0;
    if(newIndex < 0) newIndex = window.currentModalGallery.length - 1;
    window.setStayImage(newIndex);
}

window.renderHotelModalContent = function(roomId) {
    const opt = activePlaceOptions.find(o => o.room_id == roomId);
    if (!opt) return;
    
    const tabs = document.getElementById('hotelModalTabs').querySelectorAll('button');
    tabs.forEach(t => {
        if (t.innerText.includes(opt.hotel_name) && t.getAttribute('onclick').includes(roomId)) {
             t.classList.add('active');
        } else {
             t.classList.remove('active');
        }
    });
    
    // Process Gallery
    let galleryArr = [];
    if (opt.room_gallery_images) {
        try { galleryArr = JSON.parse(opt.room_gallery_images); } catch(e){}
    }
    if (galleryArr.length === 0 && opt.hotel_gallery_images) {
        try { galleryArr = JSON.parse(opt.hotel_gallery_images); } catch(e){}
    }
    
    let mainImg = opt.hotel_main_image || 'assets/images/about.webp';
    if (galleryArr.length === 0) galleryArr = [mainImg, mainImg, mainImg, mainImg]; // Mock 4 items if empty
    else mainImg = galleryArr[0];
    
    window.currentModalGallery = galleryArr;
    window.currentModalGalleryIndex = 0;
    
    // Process Amenities
    let amenities = [];
    if (opt.room_amenities && opt.room_amenities !== 'null' && opt.room_amenities !== '[]') {
        try { amenities = JSON.parse(opt.room_amenities); } catch(e){}
    }
    if (amenities.length === 0 && opt.hotel_amenities && opt.hotel_amenities !== 'null' && opt.hotel_amenities !== '[]') {
        try { amenities = JSON.parse(opt.hotel_amenities); } catch(e){}
    }
    
    let amenitiesHtml = amenities.slice(0, 6).map(a => `<span class="stay-amenity-chip"><i class="fas fa-check-circle"></i> ${a}</span>`).join('');
    
    const roomPriceFormatted = window.VandilaCurrencyApi ? window.VandilaCurrencyApi.formatFromLkr(opt.price_per_night || 0) : 'LKR ' + parseFloat(opt.price_per_night || 0).toFixed(2);

    const contentHtml = `
        <div class="stay-modal-body">
            <!-- Left Side: Gallery -->
            <div class="stay-gallery">
                <div class="stay-main-image-wrapper">
                    <img src="${mainImg}" id="stayMainImage" class="stay-main-image" alt="Room View">
                    <div class="stay-img-counter" id="stayImgCounter">1 / ${galleryArr.length}</div>
                    <button class="stay-img-nav stay-img-prev" onclick="navStayImage(-1)"><i class="fas fa-chevron-left"></i></button>
                    <button class="stay-img-nav stay-img-next" onclick="navStayImage(1)"><i class="fas fa-chevron-right"></i></button>
                </div>
                <div class="stay-thumbnails" id="stayThumbnails">
                    ${galleryArr.map((src, i) => `<img src="${src}" class="stay-thumbnail ${i===0?'active':''}" onclick="setStayImage(${i})">`).join('')}
                </div>
            </div>
            
            <!-- Right Side: Details -->
            <div class="stay-details-card">
                <div class="stay-details-header">
                    <div class="stay-title-row">
                        <h3>${opt.hotel_name}</h3>
                    </div>
                    <div class="stay-subtitle">${opt.room_name || 'Standard Room'}</div>
                    <div class="stay-meta">
                        <span class="stay-tier-badge">${opt.room_tier || 'STAY'}</span>
                        <span class="stay-location"><i class="fas fa-map-marker-alt"></i> ${opt.location_name || 'Sri Lanka'}</span>
                    </div>
                </div>
                
                <div class="stay-price-section" style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 15px;">
                    <div>
                        <div class="stay-price-label">PRICE PER NIGHT</div>
                        <div class="stay-price-value">${roomPriceFormatted} <span class="stay-price-night">/ Night</span></div>
                    </div>
                    <button class="stay-btn stay-btn-primary" style="flex: 0 0 auto; padding: 12px 24px; font-size: 0.95rem;" onclick="selectHotel(${opt.room_id})">Confirm Selection <i class="fas fa-check ms-2"></i></button>
                </div>
                
                <div class="stay-description">
                    ${opt.room_short_description || opt.hotel_short_description || opt.hotel_full_description || ''}
                </div>
                
                <div class="stay-amenities-list">
                    ${amenitiesHtml}
                </div>
                
                <div class="stay-modal-actions hotel-website-action" data-hotel-website-action hidden>
                    <a class="stay-btn stay-btn-secondary hotel-website-button"
                       data-hotel-website-link
                       target="_blank"
                       rel="noopener noreferrer external"
                       aria-label="Visit Hotel Website (opens in a new tab)">
                        <i class="fas fa-globe" aria-hidden="true"></i>
                        <span>Visit Hotel Website</span>
                        <i class="fas fa-external-link-alt" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="stay-trust-row">
            <div class="stay-trust-left">
                <i class="fas fa-shield-alt" style="color:var(--earth-green);"></i> Secure booking &nbsp;&nbsp;&middot;&nbsp;&nbsp; No hidden charges
            </div>
            <div class="stay-trust-right">
                <i class="fas fa-leaf" style="color:var(--earth-green);"></i> You can change your choice later
            </div>
        </div>
    `;
    const modalContent = document.getElementById('hotelModalContent');
    modalContent.innerHTML = contentHtml;
    updateHotelWebsiteButton(modalContent, opt.official_website);
}

function updateHotelWebsiteButton(modalContent, websiteValue) {
    const action = modalContent.querySelector('[data-hotel-website-action]');
    const link = modalContent.querySelector('[data-hotel-website-link]');
    if (!action || !link) return;

    action.hidden = true;
    link.removeAttribute('href');

    if (typeof websiteValue !== 'string' || websiteValue.trim() === '') return;

    try {
        const website = new URL(websiteValue);
        if (!['http:', 'https:'].includes(website.protocol)) return;
        link.setAttribute('href', website.href);
        action.hidden = false;
    } catch (error) {
        // Invalid or incomplete URLs stay hidden.
    }
}

window.selectHotel = function(roomId) {
    if (activePlaceId) {
        selectedHotels[activePlaceId] = roomId;
        localStorage.setItem('vandila_tour_' + <?php echo $id ?? 0; ?> + '_hotels', JSON.stringify(selectedHotels));
        updateMapRoute();
        updatePrice();
    }
    closeHotelModal();
}

window.closeHotelModal = function() {
    document.getElementById('hotelModal').classList.remove('open');
    document.body.style.overflow = '';
}

function updatePrice() {
  const state = bookingState();
  if (quoteRequired) {
      const totalNode = document.getElementById('totalPrice');
      if (totalNode) totalNode.textContent = 'Pending tailored quote';
      return;
  }
  
  const formattedLkr = window.VandilaCurrencyApi ? window.VandilaCurrencyApi.formatFromLkr(state.total) : 'LKR ' + new Intl.NumberFormat('en-US').format(state.total);
  
  // Update Booking Form Total
  const totalNode = document.getElementById('totalPrice');
  if (totalNode) {
      totalNode.dataset.lkr = String(state.total);
      totalNode.textContent = formattedLkr;
  }
  
  // Update Hero Price (Per Person)
  const heroPriceNode = document.querySelector('.td-hero-price strong');
  if (heroPriceNode) {
      const heroPrice = baseAdultPrice + (state.total - (state.adults * baseAdultPrice + state.children * baseChildPrice)) / (state.adults + state.children);
      heroPriceNode.dataset.lkr = String(heroPrice);
      heroPriceNode.textContent = window.VandilaCurrencyApi ? window.VandilaCurrencyApi.formatFromLkr(heroPrice) : 'LKR ' + new Intl.NumberFormat('en-US').format(heroPrice);
  }
}

function openAvailability() {
  const state = bookingState();
  const totalText = quoteRequired ? 'Tailored quote required' : (window.VandilaCurrencyApi ? window.VandilaCurrencyApi.formatFromLkr(state.total) : 'LKR ' + new Intl.NumberFormat('en-US').format(state.total));

  const fields = {
    'Tour': tourTitle,
    'Travel Date': state.date,
    'Adults': state.adults,
    'Children': state.children,
    [quoteRequired ? 'Pricing' : 'Estimated Total']: totalText
  };

  // Append hotel selections
  const hotelNames = [];
  if (mapPlaces && allHotels) {
      mapPlaces.forEach(place => {
          if (place.place_type === 'hotel') {
              let selectedRoomId = selectedHotels[place.id];
              let roomOpt = null;
              if (selectedRoomId) {
                  roomOpt = allHotels.find(h => h.room_id == selectedRoomId);
              } else {
                  roomOpt = allHotels.find(h => h.tour_place_id == place.id && h.is_default == 1);
                  if (!roomOpt) roomOpt = allHotels.find(h => h.tour_place_id == place.id);
              }
              if (roomOpt) {
                  hotelNames.push(`Day ${place.day_number || ''}: ${roomOpt.hotel_name} (${roomOpt.room_name})`);
              }
          }
      });
  }
  
  let hotelSummary = '';
  if (hotelNames.length > 0) {
      hotelSummary = `\nStay Options:\n- ${hotelNames.join('\n- ')}`;
      fields['Stay Options'] = hotelNames.join(' | ');
  }

  if (window.VandilaTripContact) {
    window.VandilaTripContact.open({
      title: 'Tour Availability Request',
      whatsappNumber: whatsAppNumber,
      fields: fields
    });
    return;
  }

  // Legacy fallback
  const summary = `Vandila Tours - Tour Availability Request\nTour: ${tourTitle}\nTravel Date: ${state.date}\nAdults: ${state.adults}\nChildren: ${state.children}\nEstimated Total: ${totalText}${hotelSummary}`;
  document.getElementById('modalSummary').textContent = summary;
  document.getElementById('whatsappBook').href = 'https://wa.me/' + whatsAppNumber + '?text=' + encodeURIComponent(summary);
  document.getElementById('availabilityModal').classList.add('open');
  document.body.style.overflow = 'hidden';
}

document.querySelectorAll('#adults,#children').forEach(el => el.addEventListener('input', updatePrice));
document.querySelectorAll('[data-open-availability]').forEach(btn => btn.addEventListener('click', openAvailability));
const legacyModalClose = document.querySelector('.td-modal__close');
if (legacyModalClose) {
  legacyModalClose.addEventListener('click', () => {
    document.getElementById('availabilityModal').classList.remove('open');
    document.body.style.overflow = '';
  });
}
const legacyWechatCopy = document.getElementById('copyWechat');
if (legacyWechatCopy) {
  legacyWechatCopy.addEventListener('click', async () => {
    await navigator.clipboard.writeText(document.getElementById('modalSummary').textContent);
    legacyWechatCopy.textContent = 'Copied for WeChat';
  });
}
const tdWechatModal = document.getElementById('tdWechatModal');
if (tdWechatModal) {
  document.querySelectorAll('[data-td-wechat-open]').forEach(button => {
    button.addEventListener('click', () => {
      tdWechatModal.hidden = false;
      document.body.style.overflow = 'hidden';
    });
  });
  tdWechatModal.querySelectorAll('[data-td-wechat-close]').forEach(node => {
    node.addEventListener('click', () => {
      tdWechatModal.hidden = true;
      document.body.style.overflow = '';
    });
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && !tdWechatModal.hidden) {
      tdWechatModal.hidden = true;
      document.body.style.overflow = '';
    }
  });
}
document.getElementById('downloadDoc').addEventListener('click', () => {
  document.querySelector('[data-tab="itinerary"]').click();
  window.print();
});
document.querySelectorAll('.td-tabs button').forEach(button => {
  button.addEventListener('click', () => {
    document.querySelectorAll('.td-tabs button').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.td-panel').forEach(p => p.classList.remove('active'));
    button.classList.add('active');
    document.getElementById('tab-' + button.dataset.tab).classList.add('active');
  });
});

if (document.querySelector('.td-swiper-coverflow')) {
  new Swiper('.td-swiper-coverflow', {
    effect: 'creative',
    grabCursor: true,
    centeredSlides: true,
    slidesPerView: 'auto',
    speed: 900, // Smooth premium transition
    creativeEffect: {
      limitProgress: 2,
      prev: {
        translate: ['-93%', 0, -100], // -93% means 7% (~1/14) sticks out on the left
        scale: 0.92,
        opacity: 1, // Opacity is handled by CSS for better sync with filter
      },
      next: {
        translate: ['93%', 0, -100], // 93% means 7% sticks out on the right
        scale: 0.92,
        opacity: 1,
      },
    },
    loop: true,
    loopedSlides: 5,
    mousewheel: {
      forceToAxis: true,
    },
    keyboard: {
      enabled: true,
    },
    autoplay: {
      delay: 4500,
      disableOnInteraction: false,
      pauseOnMouseEnter: true,
    },
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
    navigation: {
      prevEl: '.td-gallery-nav--prev',
      nextEl: '.td-gallery-nav--next',
    },
  });
}

// Initialize price
updatePrice();
</script>
