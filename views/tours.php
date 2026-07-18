<?php
$body_class = 'page-tours';
$page_title = 'Tours - Vandila Tours';
$extra_css = ['assets/css/tours.css'];

require_once __DIR__ . '/../helpers/BannerHelper.php';
$bannerData = BannerHelper::getBanner('tours', 'Curated Experiences', 'Our Tours', '', 'assets/images/teastate.webp');
$heroImage = $bannerData['image_path'];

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

<?php if ($bannerData['has_custom']) echo BannerHelper::renderBannerCSS('tours', $bannerData); ?>
<section class="tours-hero is-ready">
    <div class="tours-hero-bg" style="background-image:url('<?php echo tour_h($heroImage); ?>')"></div>
    <div class="tours-hero-overlay"></div>
    <div class="tours-hero-glow" aria-hidden="true"></div>
    <div class="container tours-hero-content">
        <span class="tours-hero-kicker tours-anim" data-anim="fade-up"><?= htmlspecialchars($bannerData['eyebrow']) ?></span>
        <h1 class="tours-anim" data-anim="fade-up" data-delay="80"><?= htmlspecialchars($bannerData['title']) ?></h1>
        <div class="tours-gold-line tours-anim" data-anim="line" data-delay="160"></div>
        <nav class="tours-breadcrumb tours-anim" data-anim="fade-up" data-delay="180" aria-label="Breadcrumb">
            <a href="index.php">Home</a>
            <i class="fas fa-chevron-right" aria-hidden="true"></i>
            <span>Tours</span>
        </nav>
        <?php if (!empty($bannerData['subtitle'])): ?>
            <p class="tours-anim" data-anim="fade-up" data-delay="220" style="margin-top:20px; font-size:1.1rem; opacity:0.9; max-width:600px;"><?= nl2br(htmlspecialchars($bannerData['subtitle'])) ?></p>
        <?php else: ?>
            <p class="tours-anim" data-anim="fade-up" data-delay="220">Explore our handpicked Sri Lanka tours or let us craft a custom journey just for you.</p>
        <?php endif; ?>
    </div>
    <div class="tours-hero-scroll" aria-hidden="true"><span></span></div>
</section>

<section class="tours-search">
    <div class="container">
        <form class="tours-search-card tours-anim" data-anim="scale-in" action="tours.php" method="get">
            <label>
                <span><i class="fas fa-location-dot"></i> Destination</span>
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
                    <option value="2" <?php echo ($_GET['travelers'] ?? '2') === '2' ? 'selected' : ''; ?>>2 Adults</option>
                    <option value="1" <?php echo ($_GET['travelers'] ?? '') === '1' ? 'selected' : ''; ?>>1 Adult</option>
                    <option value="3" <?php echo ($_GET['travelers'] ?? '') === '3' ? 'selected' : ''; ?>>3 Travelers</option>
                    <option value="4" <?php echo ($_GET['travelers'] ?? '') === '4' ? 'selected' : ''; ?>>4 Travelers</option>
                    <option value="5" <?php echo ($_GET['travelers'] ?? '') === '5' ? 'selected' : ''; ?>>5+ Travelers</option>
                </select>
            </label>
            <input type="hidden" name="type" value="<?php echo tour_h($currentCategoryFilter ?? ($_GET['type'] ?? '')); ?>">
            <button type="submit" class="tours-search-btn">Search Tours <i class="fas fa-magnifying-glass"></i></button>
            <div class="tours-currency">
                <span><i class="fas fa-coins"></i> Currency</span>
                <select name="currency" aria-label="Currency" data-currency-select>
                    <?php foreach (vt_currency_options() as $code => $meta): ?>
                        <option value="<?php echo tour_h($code); ?>" <?php echo vt_currency_code() === $code ? 'selected' : ''; ?>>
                            <?php echo tour_h($code . ' - ' . $meta['label']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>
    </div>
</section>

<main class="tours-main">
    <div class="container">
        <div class="tours-tools tours-anim" data-anim="fade-up" id="tours-filters">
            <div class="tours-chips">
                <?php foreach ($filterChips as $chip): ?>
                    <?php
                        $value = $chip['value'];
                        $chipQuery = $_GET;
                        unset($chipQuery['page']);
                        if ($value === '') unset($chipQuery['type']);
                        else $chipQuery['type'] = $value;
                        $isActive = ($currentCategoryFilter ?? ($_GET['type'] ?? '')) === $value || ($value === '' && empty($_GET['type']));
                        $chipHref = 'tours.php' . ($chipQuery ? '?' . tour_h(http_build_query($chipQuery)) : '') . '#tours-filters';
                    ?>
                    <a class="<?php echo $isActive ? 'is-active' : ''; ?>" href="<?php echo $chipHref; ?>">
                        <i class="<?php echo tour_h($chip['icon_class']); ?>"></i><?php echo tour_h($chip['label']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <form class="tours-sort" method="get" action="tours.php#tours-filters">
                <?php foreach (['q', 'destination', 'type', 'duration'] as $key): ?>
                    <?php if (!empty($_GET[$key])): ?>
                        <input type="hidden" name="<?php echo tour_h($key); ?>" value="<?php echo tour_h($_GET[$key]); ?>">
                    <?php endif; ?>
                <?php endforeach; ?>
                <label for="tour-sort">Sort By</label>
                <select id="tour-sort" name="sort" onchange="this.form.submit()">
                    <?php foreach ($sortOptions as $opt): ?>
                        <option value="<?php echo tour_h($opt); ?>" <?php echo $currentSort === $opt ? 'selected' : ''; ?>><?php echo tour_h($opt); ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <div class="tours-section-head tours-anim" data-anim="fade-up">
            <span class="tours-eyebrow">Handpicked Journeys</span>
            <h2>Find Your Perfect Tour</h2>
            <div class="tours-small-line"></div>
            <p>Handpicked experiences across Sri Lanka, crafted for unforgettable memories.</p>
        </div>

        <?php if (empty($tours)): ?>
            <div class="tours-empty tours-anim" data-anim="fade-up">No tours found. Try adjusting the filters.</div>
        <?php else: ?>
            <section class="tours-grid">
                <?php foreach ($tours as $i => $tour): ?>
                    <?php
                        $badge = $tour['badge_label'] ?: ($tour['is_best_seller'] ? 'BEST SELLER' : ($tour['category'] ?: 'FEATURED'));
                        $detailsUrl = 'tour-details.php?id=' . (int)$tour['id'];
                        $delay = ($i % 3) * 70;
                    ?>
                    <article class="tours-card tours-anim" data-anim="fade-up" data-delay="<?php echo (int)$delay; ?>">
                        <a href="<?php echo $detailsUrl; ?>" class="tours-card-link" aria-label="Open <?php echo tour_h($tour['title']); ?>"></a>
                        <button class="tours-heart" type="button" aria-label="Save tour"><i class="far fa-heart"></i></button>
                        <div class="tours-card-media">
                            <img src="<?php echo tour_h($tour['cover_image'] ?: 'assets/images/home.webp'); ?>" alt="<?php echo tour_h($tour['title']); ?>">
                            <span class="tours-badge <?php echo tour_badge_class($badge); ?>"><?php echo tour_h($badge); ?></span>
                        </div>
                        <div class="tours-card-body">
                            <h3><?php echo tour_h($tour['title']); ?></h3>
                            <div class="tours-meta">
                                <span><i class="far fa-clock"></i><?php echo tour_h($tour['duration']); ?></span>
                                <span><i class="fas fa-location-dot"></i><?php echo tour_h($tour['location']); ?></span>
                            </div>
                            <p><?php echo tour_h($tour['subtitle']); ?></p>
                            <div class="vt-price">
                                    <span>From <strong><?php echo vt_money((float)$tour['price']); ?></strong></span>
                                <a href="<?php echo $detailsUrl; ?>" class="tours-card-cta" aria-label="View tour"><i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>

        <?php if ($totalPages > 1): ?>
            <nav class="tours-pagination tours-anim" data-anim="fade-up" aria-label="Tour pages">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php $qs = $_GET; $qs['page'] = $i; ?>
                    <a class="<?php echo $i === $page ? 'is-active' : ''; ?>" href="tours.php?<?php echo http_build_query($qs); ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
                <?php if ($page < $totalPages): $qs = $_GET; $qs['page'] = $page + 1; ?>
                    <a href="tours.php?<?php echo http_build_query($qs); ?>" aria-label="Next page"><i class="fas fa-chevron-right"></i></a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    </div>
</main>

<section class="tours-cta">
    <div class="container tours-cta-inner tours-anim" data-anim="fade-up">
        <div>
            <h2>Need a trip shaped around you?</h2>
            <p>Tell us your dates and interests — we'll craft a custom Sri Lanka itinerary.</p>
        </div>
        <a href="customize-tour.php" class="tours-gold-btn">Custom Trip Planner <i class="fas fa-arrow-right"></i></a>
    </div>
</section>

<script>
(function () {
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var items = Array.prototype.slice.call(document.querySelectorAll('.page-tours .tours-anim'));

    function reveal(el) {
        var delay = parseInt(el.getAttribute('data-delay') || '0', 10);
        window.setTimeout(function () {
            el.classList.add('is-in');
        }, reduced ? 0 : delay);
    }

    if (!('IntersectionObserver' in window) || reduced) {
        items.forEach(function (el) { el.classList.add('is-in'); });
    } else {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                reveal(entry.target);
                io.unobserve(entry.target);
            });
        }, { threshold: 0.14, rootMargin: '0px 0px -36px 0px' });

        items.forEach(function (el) { io.observe(el); });
        document.querySelectorAll('.tours-hero .tours-anim').forEach(reveal);
    }

    // Keep filter/sort results at the chip section instead of jumping to the top
    function stickToFilters() {
        if (window.location.hash !== '#tours-filters') return;
        var target = document.getElementById('tours-filters');
        if (!target) return;
        var header = document.getElementById('mainHeader');
        var offset = (header ? header.offsetHeight : 72) + 12;
        var top = target.getBoundingClientRect().top + window.pageYOffset - offset;
        window.scrollTo({ top: Math.max(0, top), behavior: 'auto' });
    }

    if (document.readyState === 'complete') {
        stickToFilters();
    } else {
        window.addEventListener('load', stickToFilters);
    }
})();
</script>

<?php include_once __DIR__ . '/partials/footer.php'; ?>
