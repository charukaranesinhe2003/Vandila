<?php
$body_class = 'page-destination-detail';
$page_title = ($destination['name'] ?? 'Destination') . ' - Vandila Tours';
$extra_css = ['assets/css/destinations.css'];

function dd_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$heroImage = $destination['hero_image'] ?: $destination['banner_image'] ?: $destination['image_url'];
$shortName = preg_replace('/\s+National Park$/', '', (string)($destination['name'] ?? ''));
require_once __DIR__ . '/../helpers/BannerHelper.php';
$bannerData = BannerHelper::getBanner('destination-detail', 'Discover Sri Lanka', (string)$destination['name'], (string)$destination['description'], (string)$heroImage, 'destination', (int)$destination['id']);
$heroImage = $bannerData['image_path'];
include_once __DIR__ . '/partials/header.php';
?>

<?php if ($bannerData['has_custom']) echo BannerHelper::renderBannerCSS('destination-detail', $bannerData, '.dd-hero-bg'); ?>
<section class="dd-hero is-ready">
    <div class="dd-hero-bg" style="background-image:url('<?php echo dd_h($heroImage); ?>')"></div>
    <div class="dd-hero-overlay"></div>
    <div class="dd-hero-glow" aria-hidden="true"></div>
    <div class="container dd-hero-content">
        <span class="dd-badge dd-anim" data-anim="fade-up">
            <i class="fas fa-map-marker-alt"></i>
            <?php echo dd_h($destination['category']); ?> Destination
        </span>
        <nav class="dd-breadcrumb dd-anim" data-anim="fade-up" data-delay="40" aria-label="Breadcrumb">
            <a href="index.php">Home</a>
            <i class="fas fa-chevron-right" aria-hidden="true"></i>
            <a href="destinations.php">Destinations</a>
            <i class="fas fa-chevron-right" aria-hidden="true"></i>
            <span><?php echo dd_h($destination['name']); ?></span>
        </nav>
        <h1 class="dd-anim" data-anim="fade-up" data-delay="80"><?php echo $bannerData['title']; ?></h1>
        <div class="dd-gold-line dd-anim" data-anim="line" data-delay="140"></div>
        <p class="dd-anim" data-anim="fade-up" data-delay="180"><?php echo $bannerData['subtitle']; ?></p>
        <div class="dd-best-for dd-anim" data-anim="fade-up" data-delay="220">
            <i class="fas fa-star"></i>
            <span><strong>Best For</strong><?php echo dd_h($destination['best_for']); ?></span>
        </div>
        <div class="dd-hero-actions dd-anim" data-anim="fade-up" data-delay="260">
            <a class="dd-gold-btn" href="#destination-tours">Explore Tours <i class="fas fa-arrow-right"></i></a>
            <a class="dd-ghost-btn" href="#destination-gallery">View Gallery <i class="far fa-image"></i></a>
        </div>
    </div>
    <div class="dd-hero-scroll" aria-hidden="true"><span></span></div>
</section>

<main class="dd-main">
    <section class="dd-tours" id="destination-tours">
        <div class="container">
            <div class="dd-section-head centered dd-anim" data-anim="fade-up">
                <span class="dd-eyebrow">Handpicked Experiences</span>
                <h2>Tours Connected to <?php echo dd_h($destination['name']); ?></h2>
                <div class="dd-small-line"></div>
                <p>Curated adventures and experiences around <?php echo dd_h($destination['name']); ?>.</p>
            </div>

            <?php if (empty($destinationTours)): ?>
                <div class="dd-empty dd-anim" data-anim="fade-up">No tours linked to this destination yet.</div>
            <?php else: ?>
                <div class="dd-tour-grid">
                    <?php foreach ($destinationTours as $i => $tour): ?>
                        <?php
                            $delay = ($i % 3) * 70;
                            $tourUrl = !empty($tour['id']) ? ('tour-details.php?id=' . (int)$tour['id']) : 'tours.php';
                            $tourLkr = vt_price_from_label($tour['price_label'] ?? null);
                        ?>
                        <article class="dd-tour-card dd-anim" data-anim="fade-up" data-delay="<?php echo (int)$delay; ?>">
                            <div class="dd-tour-media">
                                <img src="<?php echo dd_h($tour['cover_image'] ?: 'assets/images/home.webp'); ?>" alt="<?php echo dd_h($tour['title']); ?>">
                            </div>
                            <div class="dd-tour-body">
                                <h3><?php echo dd_h($tour['title']); ?></h3>
                                <p><?php echo dd_h($tour['description']); ?></p>
                                <div class="dd-tour-meta">
                                    <span><i class="far fa-calendar"></i><?php echo dd_h($tour['duration']); ?></span>
                                    <span><i class="fas fa-route"></i><?php echo dd_h($tour['route']); ?></span>
                                </div>
                                <div class="dd-tour-price">
                                    <span>From <strong><?php echo $tourLkr !== null ? vt_money($tourLkr) : dd_h($tour['price_label']); ?></strong> / person</span>
                                    <a href="<?php echo dd_h($tourUrl); ?>" aria-label="View tour"><i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php if (!empty($destination['quote_text'])): ?>
    <section class="dd-quote">
        <div class="dd-quote-bg" style="background-image:url('<?php echo dd_h($destination['quote_image'] ?: $destination['banner_image'] ?: $heroImage); ?>')"></div>
        <div class="dd-quote-overlay"></div>
        <div class="container dd-quote-inner dd-anim" data-anim="fade-up">
            <blockquote>
                <i class="fas fa-quote-left"></i>
                <p><?php echo dd_h($destination['quote_text']); ?></p>
                <?php if (!empty($destination['quote_credit'])): ?>
                    <cite>— <?php echo dd_h($destination['quote_credit']); ?></cite>
                <?php endif; ?>
            </blockquote>
        </div>
    </section>
    <?php endif; ?>

    <section class="dd-gallery" id="destination-gallery">
        <div class="container">
            <div class="dd-section-head centered dd-anim" data-anim="fade-up">
                <span class="dd-eyebrow">Moments from <?php echo dd_h($destination['name']); ?></span>
                <h2>Discover <?php echo dd_h($shortName); ?></h2>
                <div class="dd-small-line"></div>
                <p>Glimpses of wildlife, landscapes and unforgettable moments.</p>
            </div>

            <?php if (empty($destinationPhotos)): ?>
                <div class="dd-empty dd-anim" data-anim="fade-up">Gallery photos coming soon.</div>
            <?php else: ?>
                <div class="dd-photo-mosaic">
                    <?php foreach ($destinationPhotos as $index => $photo): ?>
                        <figure class="dd-anim <?php echo $index === 0 ? 'is-tall' : ($index === 4 ? 'is-wide' : ''); ?>" data-anim="fade-up" data-delay="<?php echo (int)(($index % 4) * 60); ?>">
                            <img src="<?php echo dd_h($photo['image_path']); ?>" alt="<?php echo dd_h($photo['name']); ?>">
                            <figcaption>
                                <strong><?php echo dd_h($photo['name']); ?></strong>
                                <span><?php echo dd_h($photo['location']); ?></span>
                            </figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<section class="dd-cta">
    <div class="container dd-cta-inner dd-anim" data-anim="fade-up">
        <div>
            <h2>Plan your trip to <?php echo dd_h($destination['name']); ?></h2>
            <p>Tell us your dates and style — we'll craft a journey around this destination.</p>
        </div>
        <div class="dd-cta-actions">
            <a href="customize-tour.php" class="dd-gold-btn">Custom Trip Planner <i class="fas fa-arrow-right"></i></a>
            <a href="destinations.php" class="dd-ghost-btn dark">All Destinations</a>
        </div>
    </div>
</section>

<script>
(function () {
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var items = Array.prototype.slice.call(document.querySelectorAll('.page-destination-detail .dd-anim'));

    function reveal(el) {
        var delay = parseInt(el.getAttribute('data-delay') || '0', 10);
        window.setTimeout(function () {
            el.classList.add('is-in');
        }, reduced ? 0 : delay);
    }

    if (!('IntersectionObserver' in window) || reduced) {
        items.forEach(function (el) { el.classList.add('is-in'); });
        return;
    }

    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            reveal(entry.target);
            io.unobserve(entry.target);
        });
    }, { threshold: 0.14, rootMargin: '0px 0px -36px 0px' });

    items.forEach(function (el) { io.observe(el); });
    document.querySelectorAll('.dd-hero .dd-anim').forEach(reveal);
})();
</script>

<?php include_once __DIR__ . '/partials/footer.php'; ?>
