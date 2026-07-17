<?php
$body_class = 'page-tours';
$page_title = 'Tours - Vandila Tours';
$extra_css = ['assets/css/tours.css'];
$heroImage = 'assets/images/teastate.webp';

function tour_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function tour_badge_class($badge) {
    $badge = strtoupper((string)$badge);
    if (strpos($badge, 'CULT') !== false) return 'purple';
    if (strpos($badge, 'BEACH') !== false) return 'aqua';
    if (strpos($badge, 'ADVENTURE') !== false) return 'green';
    return 'gold';
}

$currentSort = $_GET['sort'] ?? 'Recommended';
$sortOptions = ['Recommended', 'Price: Low to High', 'Price: High to Low'];
$filterChips = [['value' => '', 'label' => 'All Tours', 'icon_class' => 'fas fa-th']];
foreach (($tourCategories ?? []) as $category) {
    $filterChips[] = [
        'value' => $category['slug'],
        'label' => $category['name'],
        'icon_class' => $category['icon_class'] ?: 'fas fa-map-marked-alt',
    ];
}

include_once __DIR__ . '/partials/header.php';
?>

<section class="vt-hero" style="background-image:url('<?php echo tour_h($heroImage); ?>')">
    <div class="vt-hero__shade"></div>
    <div class="vt-wrap vt-hero__content">
        <p class="vt-eyebrow"><i class="fas fa-leaf"></i> Curated Experiences</p>
        <h1>Our Tours</h1>
        <nav aria-label="Breadcrumb"><a href="index.php">Home</a><i class="fas fa-chevron-right"></i><span>Tours</span></nav>
        <p>Explore our handpicked Sri Lanka tours or let us craft a custom journey just for you.</p>
    </div>
</section>

<section class="vt-search">
    <form class="vt-search__box" action="tours.php" method="get">
        <label>
            <span><i class="fas fa-location-dot"></i> Destination / Where To</span>
            <select name="destination">
                <option value="">All Destinations</option>
                <?php foreach (($destinationOptions ?? []) as $dest): ?>
                    <option value="<?php echo tour_h($dest); ?>" <?php echo ($_GET['destination'] ?? '') === $dest ? 'selected' : ''; ?>><?php echo tour_h($dest); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            <span><i class="far fa-calendar"></i> Check In</span>
            <input type="date" name="check_in" value="<?php echo tour_h($_GET['check_in'] ?? ''); ?>">
        </label>
        <label>
            <span><i class="far fa-calendar"></i> Check Out</span>
            <input type="date" name="check_out" value="<?php echo tour_h($_GET['check_out'] ?? ''); ?>">
        </label>
        <label>
            <span><i class="fas fa-users"></i> Travelers</span>
            <select name="travelers">
                <option value="2">2 Adults, 0 Children</option>
                <option value="1">1 Adult</option>
                <option value="3">3 Travelers</option>
                <option value="4">4 Travelers</option>
                <option value="5">5+ Travelers</option>
            </select>
        </label>
        <input type="hidden" name="type" value="<?php echo tour_h($currentCategoryFilter ?? ($_GET['type'] ?? '')); ?>">
        <button type="submit">Search Tours <i class="fas fa-magnifying-glass"></i></button>
        <div class="vt-currency">
            <i class="fas fa-coins"></i>
            <span>Currency</span>
            <select name="currency" aria-label="Currency" data-currency-select>
                <?php foreach (vt_currency_options() as $code => $meta): ?>
                    <option value="<?php echo tour_h($code); ?>" <?php echo vt_currency_code() === $code ? 'selected' : ''; ?>>
                        <?php echo tour_h($code . ' (' . $meta['label'] . ')'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>
</section>

<main class="vt-wrap vt-main">
    <div class="vt-tools">
        <div class="vt-chips">
            <?php foreach ($filterChips as $chip): ?>
                <?php $value = $chip['value']; $chipQuery = $_GET; unset($chipQuery['page']); if ($value === '') unset($chipQuery['type']); else $chipQuery['type'] = $value; ?>
                <a class="<?php echo ($currentCategoryFilter ?? ($_GET['type'] ?? '')) === $value ? 'active' : (($value === '' && empty($_GET['type'])) ? 'active' : ''); ?>" href="tours.php<?php echo $chipQuery ? '?' . tour_h(http_build_query($chipQuery)) : ''; ?>">
                    <i class="<?php echo tour_h($chip['icon_class']); ?>"></i><?php echo tour_h($chip['label']); ?>
                </a>
            <?php endforeach; ?>
        </div>
        <form class="vt-sort" method="get" action="tours.php">
            <?php foreach (['q', 'destination', 'type', 'duration'] as $key): ?>
                <?php if (!empty($_GET[$key])): ?><input type="hidden" name="<?php echo tour_h($key); ?>" value="<?php echo tour_h($_GET[$key]); ?>"><?php endif; ?>
            <?php endforeach; ?>
            <label for="tour-sort">Sort By</label>
            <select id="tour-sort" name="sort" onchange="this.form.submit()">
                <?php foreach ($sortOptions as $opt): ?>
                    <option value="<?php echo tour_h($opt); ?>" <?php echo $currentSort === $opt ? 'selected' : ''; ?>><?php echo tour_h($opt); ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <section class="vt-section-head">
        <h2>Find Your Perfect Tour</h2>
        <p>Handpicked experiences across Sri Lanka, crafted for unforgettable memories.</p>
    </section>

    <?php if (empty($tours)): ?>
        <div class="vt-empty">No tours found. Try adjusting the filters.</div>
    <?php else: ?>
        <section class="vt-grid">
            <?php foreach ($tours as $tour): ?>
                <?php
                    $badge = $tour['badge_label'] ?: ($tour['is_best_seller'] ? 'BEST SELLER' : ($tour['category'] ?: 'FEATURED'));
                    $detailsUrl = 'tour-details.php?id=' . (int)$tour['id'];
                ?>
                <article class="vt-card">
                    <a href="<?php echo $detailsUrl; ?>" class="vt-card__link" aria-label="Open <?php echo tour_h($tour['title']); ?>"></a>
                    <button class="vt-heart" type="button" aria-label="Save tour"><i class="far fa-heart"></i></button>
                    <div class="vt-card__media">
                        <img src="<?php echo tour_h($tour['cover_image'] ?: 'assets/images/home.webp'); ?>" alt="<?php echo tour_h($tour['title']); ?>">
                        <span class="vt-badge <?php echo tour_badge_class($badge); ?>"><?php echo tour_h($badge); ?></span>
                    </div>
                    <div class="vt-card__body">
                        <h3><?php echo tour_h($tour['title']); ?></h3>
                        <div class="vt-meta">
                            <span><i class="far fa-clock"></i><?php echo tour_h($tour['duration']); ?></span>
                            <span><i class="fas fa-location-dot"></i><?php echo tour_h($tour['location']); ?></span>
                        </div>
                        <p><?php echo tour_h($tour['subtitle']); ?></p>
                        <div class="vt-price">
                            <?php if (($tour['pricing_status'] ?? 'confirmed') === 'quote_required'): ?>
                                <span><strong>Request a tailored quote</strong></span>
                            <?php else: ?>
                                <span>From <strong><?php echo vt_money((float)$tour['price']); ?></strong></span>
                            <?php endif; ?>
                            <a href="<?php echo $detailsUrl; ?>" aria-label="View tour"><i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
        <nav class="vt-pagination" aria-label="Tour pages">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php $qs = $_GET; $qs['page'] = $i; ?>
                <a class="<?php echo $i === $page ? 'active' : ''; ?>" href="tours.php?<?php echo http_build_query($qs); ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): $qs = $_GET; $qs['page'] = $page + 1; ?>
                <a href="tours.php?<?php echo http_build_query($qs); ?>" aria-label="Next page"><i class="fas fa-chevron-right"></i></a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</main>

<?php include_once __DIR__ . '/partials/footer.php'; ?>
