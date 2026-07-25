<?php
$body_class = 'page-hotels';
$page_title = 'Hotels - Vandila Tours';
// Reusing tours.css for identical grid and hero styling
$extra_css = ['assets/css/tours.css'];
$heroImage = 'assets/images/teastate.webp'; // Or a default hotel hero image if exists

function hotel_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function hotel_badge_class($badge) {
    $badge = strtoupper((string)$badge);
    if (strpos($badge, 'LUXURY') !== false) return 'gold';
    if (strpos($badge, 'BOUTIQUE') !== false) return 'purple';
    if (strpos($badge, 'RESORT') !== false) return 'aqua';
    if (strpos($badge, 'CAMP') !== false) return 'green';
    return 'gold';
}

$currentSort = $_GET['sort'] ?? 'Recommended';
$filterChips = [
    '' => ['All Hotels', 'fa-hotel'],
    'Resort' => ['Resort', 'fa-umbrella-beach'],
    'Boutique' => ['Boutique', 'fa-gem'],
    'Camp' => ['Safari Camp', 'fa-campground'],
    'Villa' => ['Villa', 'fa-house-user'],
];

include_once __DIR__ . '/partials/header.php';
?>

<section class="vt-hero" style="background-image:url('<?php echo hotel_h($heroImage); ?>')">
    <div class="vt-hero__shade"></div>
    <div class="vt-wrap vt-hero__content">
        <p class="vt-eyebrow"><i class="fas fa-bed"></i> Curated Stays</p>
        <h1>Our Hotels</h1>
        <nav aria-label="Breadcrumb"><a href="index.php">Home</a><i class="fas fa-chevron-right"></i><span>Hotels</span></nav>
        <p>Explore our handpicked collection of luxury resorts, boutique villas, and scenic safari camps.</p>
    </div>
</section>

<section class="vt-search">
    <form class="vt-search__box" action="hotels.php" method="get">
        <label>
            <span><i class="fas fa-magnifying-glass"></i> Search Name</span>
            <input type="text" name="q" placeholder="E.g. Gold Safari..." value="<?php echo hotel_h($_GET['q'] ?? ''); ?>">
        </label>
        <label>
            <span><i class="fas fa-layer-group"></i> Tier</span>
            <select name="tier">
                <option value="">All Tiers</option>
                <option value="gold" <?php echo ($_GET['tier'] ?? '') === 'gold' ? 'selected' : ''; ?>>Gold</option>
                <option value="premium" <?php echo ($_GET['tier'] ?? '') === 'premium' ? 'selected' : ''; ?>>Premium</option>
                <option value="standard" <?php echo ($_GET['tier'] ?? '') === 'standard' ? 'selected' : ''; ?>>Standard</option>
            </select>
        </label>
        <label>
            <span><i class="fas fa-building"></i> Type</span>
            <select name="type">
                <option value="">All Types</option>
                <option value="Resort" <?php echo ($_GET['type'] ?? '') === 'Resort' ? 'selected' : ''; ?>>Resort</option>
                <option value="Boutique" <?php echo ($_GET['type'] ?? '') === 'Boutique' ? 'selected' : ''; ?>>Boutique</option>
                <option value="Camp" <?php echo ($_GET['type'] ?? '') === 'Camp' ? 'selected' : ''; ?>>Safari Camp</option>
            </select>
        </label>
        <button type="submit" style="grid-column: span 2;">Search Hotels <i class="fas fa-arrow-right"></i></button>
    </form>
</section>

<main class="vt-wrap vt-main">
    <div class="vt-tools">
        <div class="vt-chips">
            <?php foreach ($filterChips as $value => [$label, $icon]): ?>
                <a class="<?php echo ($_GET['type'] ?? '') === $value ? 'active' : (($value === '' && empty($_GET['type'])) ? 'active' : ''); ?>" href="hotels.php<?php echo $value !== '' ? '?type=' . urlencode($value) : ''; ?>">
                    <i class="fas <?php echo hotel_h($icon); ?>"></i><?php echo hotel_h($label); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <section class="vt-section-head">
        <h2>Find Your Perfect Stay</h2>
        <p>Exceptional accommodations across Sri Lanka, selected for comfort and unique experiences.</p>
    </section>

    <?php if (empty($hotels)): ?>
        <div class="vt-empty">No hotels found. Try adjusting your search or filters.</div>
    <?php else: ?>
        <section class="vt-grid">
            <?php foreach ($hotels as $hotel): ?>
                <?php
                    $badge = $hotel['tier'] ? ucfirst($hotel['tier']) : 'PREMIUM';
                    $detailsUrl = 'hotel-details.php?id=' . (int)$hotel['id'];
                    $img = $hotel['main_image'] ?: (!empty($hotel['gallery_images'][0]) ? $hotel['gallery_images'][0] : 'assets/images/home.webp');
                ?>
                <article class="vt-card">
                    <a href="<?php echo $detailsUrl; ?>" class="vt-card__link" aria-label="Open <?php echo hotel_h($hotel['name']); ?>"></a>
                    <button class="vt-heart" type="button" aria-label="Save hotel"><i class="far fa-heart"></i></button>
                    <div class="vt-card__media">
                        <img src="<?php echo hotel_h($img); ?>" alt="<?php echo hotel_h($hotel['name']); ?>">
                        <span class="vt-badge <?php echo hotel_badge_class($badge); ?>"><?php echo hotel_h($badge); ?></span>
                    </div>
                    <div class="vt-card__body">
                        <h3><?php echo hotel_h($hotel['name']); ?></h3>
                        <div class="vt-meta">
                            <span><i class="fas fa-location-dot"></i><?php echo hotel_h($hotel['location_name']); ?></span>
                            <?php if ($hotel['type']): ?>
                                <span><i class="fas fa-building"></i><?php echo hotel_h($hotel['type']); ?></span>
                            <?php endif; ?>
                        </div>
                        <p><?php echo hotel_h($hotel['short_description']); ?></p>
                        <div class="vt-price">
                            <span><strong><?php echo count($hotel['amenities'] ?? []) > 0 ? hotel_h(implode(' • ', array_slice($hotel['amenities'], 0, 3))) : 'Luxury Stay'; ?></strong></span>
                        </div>
                        <div class="vt-card__actions" style="margin-top:12px; padding-top:12px; border-top:1px solid #f0eee5; position:relative; z-index:2;">
                            <?php 
                                $rawWebUrl = trim((string)($hotel['website_url'] ?? ''));
                                if ($rawWebUrl !== '') {
                                    $hotelWebUrl = preg_match('/^https?:\/\//i', $rawWebUrl) ? $rawWebUrl : 'https://' . $rawWebUrl;
                                } else {
                                    $hotelWebUrl = $detailsUrl;
                                }
                            ?>
                            <a href="<?php echo hotel_h($hotelWebUrl); ?>" target="_blank" rel="noopener" class="vt-btn-website" style="width:100%; padding:10px 16px; border:1px solid #e0ddd5; border-radius:10px; font-weight:700; font-size:0.9rem; color:var(--earth-green,#1b4332); text-decoration:none; display:inline-flex; align-items:center; justify-content:center; gap:8px; background:#fff; transition:all 0.3s ease;"><i class="fas fa-globe"></i> Visit Website</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
</main>

<?php include_once __DIR__ . '/partials/footer.php'; ?>
