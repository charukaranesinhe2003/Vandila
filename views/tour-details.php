<?php
$body_class = 'page-tour-details';
$page_title = ($tour['title'] ?? 'Tour') . ' - Vandila Tours';
$extra_css = [
    'assets/css/tour-details.css',
    'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css'
];

function td_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$gallery = !empty($tour['gallery_images']) ? array_values($tour['gallery_images']) : [$tour['cover_image']];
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
include_once __DIR__ . '/partials/header.php';
?>

<section class="td-hero" style="background-image:url('<?php echo td_h($tour['cover_image']); ?>')">
    <div class="td-hero__shade"></div>
    <div class="td-wrap td-hero__content">
        <nav><a href="index.php">Home</a><i class="fas fa-chevron-right"></i><a href="tours.php">Tours</a><i class="fas fa-chevron-right"></i><span><?php echo td_h($tour['title']); ?></span></nav>
        <h1><?php echo td_h($tour['title']); ?></h1>
        <p><?php echo td_h($tour['subtitle']); ?></p>
        <div class="td-hero__meta">
            <span><i class="fas fa-location-dot"></i><?php echo td_h($tour['tour_type'] ?: $tour['category']); ?></span>
            <span><i class="far fa-clock"></i><?php echo td_h($tour['duration']); ?></span>
            <span><i class="fas fa-users"></i><?php echo td_h($tour['group_size']); ?></span>
        </div>
        <aside class="td-hero-price">
            <span>From</span>
            <strong data-lkr="<?php echo td_h($adultPrice); ?>"><?php echo vt_money($adultPrice); ?></strong>
            <small>Per Person</small>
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
.td-map-container { width: 100%; height: 65vh; min-height: 500px; max-height: 800px; border-radius: 24px; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.1), 0 5px 15px rgba(0,0,0,0.05); z-index: 1; border: 1px solid rgba(0,0,0,0.08); position: relative; transition: all 0.4s ease; }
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
.td-timeline-item h4 { margin: 0 0 5px; font-size: 1.15rem; color: var(--earth-dark); font-weight: 600; font-family: "Playfair Display", serif; }
.td-timeline-item p { margin: 0; font-size: 0.85rem; color: var(--earth-gray); line-height: 1.6; }

.td-hotel-section { margin: 80px 0; padding: 40px; background: var(--earth-sand); border-radius: 30px; }
.td-hotel-section > h2 { font-family: "Playfair Display", serif; color: var(--earth-green); font-size: 2.2rem; margin-bottom: 10px; }
.td-hotel-section > p { color: var(--earth-gray); margin-bottom: 30px; font-size: 1.1rem; }

.td-hotel-tabs { display: flex; gap: 15px; margin-bottom: 40px; flex-wrap: wrap; }
.td-hotel-tabs button { padding: 12px 25px; border: 1px solid rgba(44,74,59,0.2); background: transparent; border-radius: 50px; cursor: pointer; transition: all 0.4s ease; font-weight: 600; color: var(--earth-green); font-size: 0.95rem; text-transform: uppercase; letter-spacing: 1px; }
.td-hotel-tabs button:hover { background: rgba(44,74,59,0.05); transform: translateY(-2px); }
.td-hotel-tabs button.active { background: var(--earth-green); color: #fff; border-color: var(--earth-green); box-shadow: 0 10px 20px rgba(44,74,59,0.2); }

.td-hotel-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px; }
.td-hotel-card { background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.04); transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1); display: flex; flex-direction: column; position: relative; border: 1px solid transparent; }
.td-hotel-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(44,74,59,0.12); }
.td-hotel-card img { width: 100%; height: 200px; object-fit: cover; transition: transform 0.7s ease; }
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

.leaflet-popup-content-wrapper { border-radius: 16px; overflow: hidden; padding: 0; box-shadow: 0 15px 35px rgba(0,0,0,0.2) !important; border: 2px solid var(--earth-gold); }
.leaflet-popup-content { margin: 0; width: 240px !important; }
.td-map-popup img { width: 100%; height: 140px; object-fit: cover; }
.td-map-popup-body { padding: 20px; text-align: center; background: #fff; }
.td-map-popup-body h4 { margin: 0 0 8px; font-size: 1.1rem; color: var(--earth-dark); font-family: "Playfair Display", serif; font-weight: 700; }
.td-map-popup-body p { margin: 0; font-size: 0.85rem; color: var(--earth-green); font-weight: 600; text-transform: uppercase; letter-spacing: 1px; }
.leaflet-popup-tip { background: var(--earth-gold) !important; }

/* Map Dropdown Navigator */
.td-map-dropdown-container { position: absolute; top: 85px; left: 10px; z-index: 1000; font-family: "Inter", sans-serif; }
.td-map-fm-btn { width: 45px; height: 45px; background: rgba(255, 255, 255, 0.6); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.4); border-radius: 50%; box-shadow: 0 5px 15px rgba(0,0,0,0.1); display: flex; justify-content: center; align-items: center; color: var(--earth-green); font-size: 1.2rem; cursor: pointer; transition: all 0.3s ease; }
.td-map-fm-btn:hover { background: rgba(255, 255, 255, 0.95); box-shadow: 0 8px 20px rgba(0,0,0,0.15); transform: scale(1.05); }
.td-map-dropdown-menu { position: absolute; top: 100%; left: 0; width: 280px; margin-top: 10px; background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(20px); border-radius: 16px; box-shadow: 0 15px 40px rgba(0,0,0,0.15); overflow-y: auto; max-height: 0; opacity: 0; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); pointer-events: none; }
.td-map-dropdown-container.open .td-map-dropdown-menu { max-height: 400px; opacity: 1; pointer-events: auto; }
.td-map-dropdown-item { padding: 12px 20px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid rgba(0,0,0,0.05); cursor: pointer; transition: background 0.2s ease; }
.td-map-dropdown-item:last-child { border-bottom: none; }
.td-map-dropdown-item:hover { background: rgba(212,175,55,0.1); }
.td-map-dropdown-item i { color: var(--earth-gold); width: 20px; text-align: center; }
.td-map-dropdown-item span { font-weight: 600; color: var(--earth-dark); font-size: 0.95rem; }

/* Full Screen Hotel Modal - Glassmorphism */
.td-fullscreen-modal { position: fixed; inset: 0; z-index: 999999; background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(15px); display: none; flex-direction: column; opacity: 0; transition: opacity 0.5s cubic-bezier(0.4, 0, 0.2, 1); perspective: 1200px; }
.td-fullscreen-modal.open { display: flex; opacity: 1; }
.td-fsm-close { position: absolute; top: 20px; right: 30px; z-index: 99; background: rgba(255,255,255,0.2); backdrop-filter: blur(5px); width: 50px; height: 50px; border-radius: 50%; border: 1px solid rgba(255,255,255,0.3); color: #fff; font-size: 2rem; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease; }
.td-fsm-close:hover { background: rgba(255,255,255,0.4); transform: rotate(90deg) scale(1.1); color: var(--earth-dark); }
.td-fsm-topbar { padding: 40px 60px 20px; text-align: center; transform: translateY(-20px); opacity: 0; transition: all 0.5s ease 0.1s; }
.td-fullscreen-modal.open .td-fsm-topbar { transform: translateY(0); opacity: 1; }
.td-fsm-topbar h2 { color: #fff; text-shadow: 0 2px 10px rgba(0,0,0,0.3); font-family: "Playfair Display", serif; font-size: 2.8rem; margin-bottom: 25px; }
.td-fsm-tabs { display: flex; gap: 15px; justify-content: center; flex-wrap: wrap; }
.td-fsm-tabs button { padding: 12px 30px; border: 1px solid rgba(255,255,255,0.4); background: rgba(255,255,255,0.1); backdrop-filter: blur(5px); color: #fff; border-radius: 50px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; font-size: 1.05rem; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
.td-fsm-tabs button:hover { background: rgba(255,255,255,0.25); transform: translateY(-2px); }
.td-fsm-tabs button.active { background: #fff; color: var(--earth-green); border-color: #fff; box-shadow: 0 5px 20px rgba(255,255,255,0.3); }
.td-fsm-content { flex: 1; padding: 20px 60px 60px; overflow-y: auto; display: flex; justify-content: center; align-items: center; }
.td-fsm-card { background: rgba(255, 255, 255, 0.95); border-radius: 24px; width: 100%; max-width: 1100px; display: flex; overflow: hidden; box-shadow: 0 25px 60px rgba(0,0,0,0.4); transform: scale(0.9) translateY(40px); opacity: 0; transition: all 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) 0.2s; }
.td-fullscreen-modal.open .td-fsm-card { transform: scale(1) translateY(0); opacity: 1; }
.td-fsm-card-img { width: 50%; object-fit: cover; }
.td-fsm-card-body { padding: 50px; width: 50%; display: flex; flex-direction: column; justify-content: space-between; }
.td-fsm-card-body h3 { font-family: "Playfair Display", serif; color: var(--earth-green); font-size: 2.2rem; margin: 0 0 15px; }
.td-fsm-card-body p { color: var(--earth-gray); line-height: 1.8; font-size: 1.05rem; }
.td-fsm-actions { display: flex; gap: 15px; margin-top: 40px; }
.td-fsm-btn { padding: 16px 30px; border-radius: 12px; font-weight: 700; font-size: 1.05rem; cursor: pointer; text-decoration: none; text-align: center; flex: 1; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px; }
.td-fsm-btn-primary { background: var(--earth-green); color: #fff; border: none; box-shadow: 0 8px 20px rgba(44, 74, 59, 0.3); }
.td-fsm-btn-primary:hover { background: var(--earth-gold); transform: translateY(-3px); box-shadow: 0 12px 25px rgba(212, 175, 55, 0.4); }
.td-fsm-btn-secondary { background: transparent; color: var(--earth-green); border: 2px solid var(--earth-green); }
.td-fsm-btn-secondary:hover { background: var(--earth-green); color: #fff; transform: translateY(-3px); }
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

            <div class="td-gallery">
                <img class="td-gallery-main" src="<?php echo td_h($gallery[0] ?? 'assets/images/placeholder.jpg'); ?>" alt="<?php echo td_h($tour['title']); ?>">
                <div class="td-thumbs">
                    <?php foreach (array_slice($gallery, 0, 6) as $index => $image): ?>
                        <button type="button" data-image="<?php echo td_h($image); ?>">
                            <img src="<?php echo td_h($image); ?>" alt="Tour photo <?php echo $index + 1; ?>">
                        </button>
                    <?php endforeach; ?>
                    <?php if (count($gallery) > 6): ?><span>+<?php echo count($gallery) - 6; ?><br>Photos</span><?php endif; ?>
                </div>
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
                    <p>Book this tour now and create memories that last a lifetime.</p>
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
                    </section>
                <?php endforeach; ?>
                <h3>Legal Notes</h3>
                <ol>
                    <?php foreach (($tour['legal_notes'] ?? []) as $note): ?><li><?php echo td_h($note); ?></li><?php endforeach; ?>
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
            <?php foreach ($reviews as $review): ?>
                <div class="td-review">
                    <strong><?php echo td_h($review['name'] ?? 'Guest'); ?></strong>
                    <span><?php echo str_repeat('*', (int)($review['rating'] ?? 5)); ?></span>
                    <p><?php echo td_h($review['comment'] ?? ''); ?></p>
                </div>
            <?php endforeach; ?>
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
            <span>Price Per Person</span>
            <strong data-lkr="<?php echo td_h($adultPrice); ?>"><?php echo vt_money($adultPrice); ?></strong>
            <small>Child price: <span data-lkr="<?php echo td_h($childPrice); ?>"><?php echo vt_money($childPrice); ?></span></small>
            <label class="td-booking-currency">Currency
                <select data-currency-select aria-label="Booking currency">
                    <?php foreach (vt_currency_options() as $code => $meta): ?>
                        <option value="<?php echo td_h($code); ?>" <?php echo vt_currency_code() === $code ? 'selected' : ''; ?>>
                            <?php echo td_h($code . ' - ' . $meta['label']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Adults<input id="adults" type="number" min="1" value="2"></label>
            <label>Children<input id="children" type="number" min="0" value="0"></label>
            <label>Travel Date<input id="travelDate" type="date"></label>
            <div class="td-total"><span>Total Estimate</span><strong id="totalPrice" data-lkr="<?php echo td_h($adultPrice * 2); ?>"><?php echo td_h(vt_currency_service()->format($adultPrice * 2)); ?></strong></div>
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
        <div><i class="fas fa-shield-dollar"></i><strong>Best Price Guarantee</strong><span>No hidden fees.</span></div>
        <div><i class="far fa-calendar-check"></i><strong>Flexible Booking</strong><span>Easy date changes.</span></div>
        <div><i class="far fa-user-star"></i><strong>Trusted Local Experts</strong><span>Experienced guides.</span></div>
        <div><i class="fas fa-headset"></i><strong>24/7 Support</strong><span>We are here anytime.</span></div>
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
        <img src="assets/images/wechat-qr.jpeg" alt="WeChat QR code">
    </div>
</div>

<div class="td-fullscreen-modal" id="hotelModal">
    <button class="td-fsm-close" onclick="closeHotelModal()">&times;</button>
    <div class="td-fsm-topbar">
        <h2>Choose Your Stay</h2>
        <div class="td-fsm-tabs" id="hotelModalTabs"></div>
    </div>
    <div class="td-fsm-content" id="hotelModalContent"></div>
</div>

<?php include_once __DIR__ . '/partials/footer.php'; ?>

<script>
const baseAdultPrice = <?php echo json_encode((float)$tour['price']); ?>;
const baseChildPrice = <?php echo json_encode(!empty($tour['child_price_same_as_adult']) ? (float)$tour['price'] : (float)($tour['child_price'] ?: (float)$tour['price'] * 0.7)); ?>;
const tourTitle = <?php echo json_encode($tour['title']); ?>;
const whatsAppNumber = <?php echo json_encode($whatsapp); ?>;
const wechatId = <?php echo json_encode($wechat); ?>;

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
const allHotels = <?php echo json_encode($tourHotels ?? []); ?>;
let layerGroup;
let map;
let markers = [];
let polyline = null;
let selectedHotels = JSON.parse(localStorage.getItem('vandila_tour_' + <?php echo $id ?? 0; ?> + '_hotels') || '{}');
let currentFilter = 'all';

if (mapPlaces.length > 0) {
    document.addEventListener('DOMContentLoaded', () => {
        map = L.map('map', { scrollWheelZoom: false });
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap contributors &copy; CARTO'
        }).addTo(map);

        setTimeout(() => {
            map.invalidateSize();
            updateMapRoute();
        }, 300);
    });
}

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
                marker.bindPopup(`
                    <div class="td-map-popup">
                        <img src="${markerImg || 'assets/images/about.jpg'}" alt="${markerTitle}">
                        <div class="td-map-popup-body">
                            <h4>${markerTitle}</h4>
                            <p>Day ${place.day_number || ''}</p>
                        </div>
                    </div>
                `);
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
                    <h4>${tlIcon}Day ${place.day_number || ''}: ${markerTitle}</h4>
                    <p>${markerDesc || ''}</p>
                </div>`;
                
            dropdownHTML += `
                <div class="td-map-dropdown-item" onclick="selectMapLocation(${pointIndex})">
                    ${tlIcon}
                    <span>Day ${place.day_number || ''}: ${markerTitle}</span>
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
        map.fitBounds(bounds, { padding: [50, 50] });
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
    options.forEach(opt => {
        let isActive = opt.room_id == selectedId ? 'active' : '';
        tabsHtml += `<button class="${isActive}" onclick="renderHotelModalContent(${opt.room_id})">${opt.hotel_name}</button>`;
    });
    document.getElementById('hotelModalTabs').innerHTML = tabsHtml;
    
    renderHotelModalContent(selectedId);
    
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
}

window.renderHotelModalContent = function(roomId) {
    const opt = activePlaceOptions.find(o => o.room_id == roomId);
    if (!opt) return;
    
    const tabs = document.getElementById('hotelModalTabs').querySelectorAll('button');
    tabs.forEach(t => {
        if (t.innerText === opt.hotel_name && t.getAttribute('onclick').includes(roomId)) {
             t.classList.add('active');
        } else {
             t.classList.remove('active');
        }
    });
    
    let extLink = opt.website_url ? `<a href="${opt.website_url}" target="_blank" class="td-fsm-btn td-fsm-btn-secondary"><i class="fas fa-external-link-alt"></i> Hotel Website</a>` : '';
    let hotelImage = opt.hotel_main_image ? opt.hotel_main_image : 'assets/images/about.jpg';
    let roomTierBadge = `<span style="background:var(--earth-gold);color:#fff;padding:4px 10px;border-radius:20px;font-size:0.8rem;font-weight:bold;text-transform:uppercase;">${opt.room_tier || 'Stay'}</span>`;
    
    const contentHtml = `
        <div class="td-fsm-card">
            <img src="${hotelImage}" alt="${opt.hotel_name}" class="td-fsm-card-img">
            <div class="td-fsm-card-body">
                <div>
                    <h3>${opt.hotel_name} <small style="display:block; font-size:1.1rem; margin-top:5px; font-weight:400; color:var(--earth-green);">- ${opt.room_name}</small></h3>
                    <div style="margin-bottom:15px; margin-top:10px;">${roomTierBadge} <span style="color:var(--earth-gray);"><i class="fas fa-map-marker-alt"></i> ${opt.location_name}</span></div>
                    <p style="margin-bottom: 10px; color:var(--earth-green); font-weight: bold;">Room Price: $${parseFloat(opt.price_per_night || 0).toFixed(2)} USD / Night</p>
                    <p>${opt.room_short_description || opt.hotel_full_description || opt.hotel_short_description || 'A beautiful stay to relax and recharge.'}</p>
                </div>
                <div class="td-fsm-actions">
                    <a href="hotel-details.php?slug=${opt.slug}" target="_blank" class="td-fsm-btn td-fsm-btn-secondary"><i class="fas fa-info-circle"></i> Details</a>
                    ${extLink}
                    <button class="td-fsm-btn td-fsm-btn-primary" onclick="selectHotel(${opt.room_id})"><i class="fas fa-check"></i> Choose this Stay</button>
                </div>
            </div>
        </div>
    `;
    document.getElementById('hotelModalContent').innerHTML = contentHtml;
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
  const totalText = window.VandilaCurrencyApi ? window.VandilaCurrencyApi.formatFromLkr(state.total) : 'LKR ' + new Intl.NumberFormat('en-US').format(state.total);

  const fields = {
    'Tour': tourTitle,
    'Travel Date': state.date,
    'Adults': state.adults,
    'Children': state.children,
    'Estimated Total': totalText
  };

  // Append hotel selections
  const hotelNames = [];
  Object.values(selectedHotels).forEach(id => {
      const h = allHotels.find(x => x.room_id == id);
      if (h) hotelNames.push(`${h.hotel_name} - ${h.room_name}`);
  });
  let hotelSummary = '';
  if (hotelNames.length > 0) {
      hotelSummary = `\nStay Options: ${hotelNames.join(', ')}`;
      fields['Stay Options'] = hotelNames.join(', ');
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
document.querySelectorAll('.td-thumbs button').forEach(button => {
  button.addEventListener('click', () => document.querySelector('.td-gallery-main').src = button.dataset.image);
});

// Initialize price
updatePrice();
</script>
