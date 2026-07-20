<?php
$body_class = 'page-gallery-story';
$page_title = ($galleryStory['topic'] ?? 'Gallery Story') . ' - Vandila Tours';
$extra_css = ['assets/css/gallery-story.css'];
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$img = static function ($path) {
    $path = (string)$path;
    if ($path !== '' && function_exists('jtours_prefer_modern_image')) {
        $path = jtours_prefer_modern_image($path);
    }
    return $path;
};

$bannerImage = $img($galleryStory['banner_image'] ?: $galleryStory['cover_image'] ?: 'assets/images/gallery/gal-hero.webp');
$quoteImage = $img($galleryStory['quote_image'] ?: $galleryStory['cover_image'] ?: $bannerImage);
$ctaImage = $img($galleryStory['cta_image'] ?: $galleryStory['cover_image'] ?: $bannerImage);
$topic = (string)($galleryStory['topic'] ?? 'Story Collection');
$category = (string)($galleryStory['category'] ?? 'Story');
$introTitle = (string)($galleryStory['intro_title'] ?: ($galleryStory['subtitle'] ?: $topic));
$ctaLabel = (string)($galleryStory['cta_label'] ?: 'Plan Your Trip');
$tourLabel = trim(str_ireplace([' Wonders', ' Escapes', ' Moments'], '', $topic)) ?: $topic;

require_once __DIR__ . '/../helpers/BannerHelper.php';
$bannerData = BannerHelper::getBanner('gallery-story', 'Featured Story Collection', $topic, (string)($galleryStory['description'] ?? ''), $bannerImage, 'story', (int)$galleryStory['id']);
$bannerImage = $bannerData['image_path'];
include_once __DIR__ . '/partials/header.php';
?>

<main>
    <?php if ($bannerData['has_custom']) echo BannerHelper::renderBannerCSS('gallery-story', $bannerData, '.gs-hero-bg'); ?>
    <section class="gs-hero is-ready">
        <div class="gs-hero-bg" style="background-image:url('<?= $e($bannerImage) ?>');"></div>
        <div class="gs-hero-overlay"></div>
        <div class="gs-hero-glow" aria-hidden="true"></div>
        <div class="container gs-hero-content">
            <span class="gs-hero-kicker gs-anim" data-anim="fade-up"><?= $e($bannerData['eyebrow']) ?></span>
            <h1 class="gs-anim" data-anim="fade-up" data-delay="80"><?= $bannerData['title'] ?></h1>
            <div class="gs-gold-line gs-anim" data-anim="line" data-delay="140"></div>
            <p class="gs-anim" data-anim="fade-up" data-delay="180"><?= $bannerData['subtitle'] ?></p>
            <div class="gs-hero-actions gs-anim" data-anim="fade-up" data-delay="240">
                <a href="#story-tours" class="gs-gold-btn">Explore <?= $e($tourLabel) ?> Tours <i class="fas fa-arrow-right"></i></a>
                <a href="#story-photos" class="gs-outline-btn">View Photo Story <i class="far fa-image"></i></a>
            </div>
        </div>
        <div class="gs-hero-scroll" aria-hidden="true"><span></span></div>
    </section>

    <section class="gs-intro">
        <div class="container gs-intro-grid">
            <article class="gs-intro-copy gs-anim" data-anim="fade-up">
                <span class="gs-eyebrow">The Story</span>
                <h2><?= $e($introTitle) ?></h2>
                <div class="gs-small-line"></div>
                <?php foreach (preg_split('/\R\R+/', (string)($galleryStory['intro_body'] ?: $galleryStory['description'])) as $paragraph): ?>
                    <?php if (trim($paragraph) !== ''): ?>
                        <p><?= $e(trim($paragraph)) ?></p>
                    <?php endif; ?>
                <?php endforeach; ?>
            </article>

            <aside class="gs-facts gs-anim" data-anim="fade-up" data-delay="100">
                <span class="gs-eyebrow">At a glance</span>
                <h3>Story Details</h3>
                <div class="gs-small-line"></div>
                <div class="gs-fact">
                    <div class="gs-fact-icon" aria-hidden="true"><i class="fas fa-landmark"></i></div>
                    <div>
                        <span>Category</span>
                        <strong><?= $e($category) ?></strong>
                    </div>
                </div>
                <div class="gs-fact">
                    <div class="gs-fact-icon" aria-hidden="true"><i class="far fa-heart"></i></div>
                    <div>
                        <span>Best For</span>
                        <strong><?= $e($galleryStory['best_for'] ?? 'Travelers') ?></strong>
                    </div>
                </div>
                <div class="gs-facts-actions">
                    <a href="gallery.php" class="gs-ghost-btn">Back to Gallery</a>
                    <a href="customize-tour.php" class="gs-gold-btn">Customize a Trip <i class="fas fa-arrow-right"></i></a>
                </div>
            </aside>
        </div>
    </section>

    <section class="gs-photos" id="story-photos">
        <div class="container">
            <div class="gs-section-head gs-anim" data-anim="fade-up">
                <div>
                    <span class="gs-eyebrow">Gallery</span>
                    <h2>Moments from the Story</h2>
                    <div class="gs-small-line"></div>
                </div>
                <a href="gallery.php" class="gs-ghost-btn">View Full Gallery <i class="far fa-image"></i></a>
            </div>

            <?php if (!empty($storyImages)): ?>
                <div class="gs-photo-grid">
                    <?php foreach ($storyImages as $index => $image): ?>
                        <?php
                            $classes = ['gs-photo-tile', 'gs-anim'];
                            if (in_array($index, [2, 4], true)) $classes[] = 'tall';
                            if (in_array($index, [0, 7], true)) $classes[] = 'wide';
                            $photoPath = $img($image['image_path'] ?? '');
                        ?>
                        <figure class="<?= implode(' ', $classes) ?>" data-anim="fade-up" data-delay="<?= (int)min(40 * $index, 200) ?>">
                            <img src="<?= $e($photoPath) ?>" alt="<?= $e($image['name'] ?? $topic) ?>" loading="lazy" decoding="async">
                            <?php if ($index === 1 || $index === 2 || $index === 4): ?>
                                <figcaption>
                                    <strong><?= $e($image['name'] ?? '') ?></strong>
                                    <small><?= $e($image['location'] ?? '') ?></small>
                                </figcaption>
                            <?php endif; ?>
                        </figure>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="gs-empty">Photos for this story will appear here soon.</div>
            <?php endif; ?>
        </div>
    </section>

    <section class="gs-quote">
        <div class="container">
            <blockquote class="gs-quote-card gs-anim" data-anim="fade-up" style="background-image:url('<?= $e($quoteImage) ?>');">
                <div class="gs-quote-inner">
                    <i class="fas fa-quote-left" aria-hidden="true"></i>
                    <p><?= $e($galleryStory['quote_text'] ?: ($galleryStory['description'] ?? '')) ?></p>
                    <div class="gs-quote-line" aria-hidden="true"></div>
                </div>
            </blockquote>
        </div>
    </section>

    <section class="gs-tours" id="story-tours">
        <div class="container">
            <div class="gs-section-head gs-anim" data-anim="fade-up">
                <div>
                    <span class="gs-eyebrow">Travel further</span>
                    <h2>Tours Connected to This Story</h2>
                    <div class="gs-small-line"></div>
                </div>
                <a href="tours.php" class="gs-ghost-btn">View All Tours <i class="fas fa-arrow-right"></i></a>
            </div>

            <?php if (!empty($storyTours)): ?>
                <div class="gs-tour-grid">
                    <?php foreach ($storyTours as $i => $tour): ?>
                        <?php
                            $tourLink = !empty($tour['real_tour_id'])
                                ? 'tour-details.php?id=' . (int)$tour['real_tour_id']
                                : 'tours.php';
                            $cover = $img($tour['cover_image'] ?? 'assets/images/home.webp');
                        ?>
                        <a class="gs-tour-card gs-anim" href="<?= $e($tourLink) ?>" data-anim="fade-up" data-delay="<?= (int)min(60 * $i, 180) ?>">
                            <div class="gs-tour-media">
                                <img src="<?= $e($cover) ?>" alt="<?= $e($tour['title'] ?? 'Tour') ?>" loading="lazy" decoding="async">
                                <span><?= $e($tour['category'] ?? $category) ?></span>
                            </div>
                            <div class="gs-tour-body">
                                <h3><?= $e($tour['title'] ?? '') ?></h3>
                                <div class="gs-tour-meta">
                                    <span><i class="far fa-clock"></i><?= $e($tour['duration'] ?? '') ?></span>
                                    <span><i class="fas fa-location-dot"></i><?= $e($tour['route'] ?? '') ?></span>
                                </div>
                                <p><?= $e($tour['description'] ?? '') ?></p>
                                <?php if (!empty($tour['visits'])): ?>
                                    <p class="gs-tour-visits"><strong>Visits:</strong> <?= $e($tour['visits']) ?></p>
                                <?php endif; ?>
                                <div class="gs-tour-bottom">
                                    <span>From <strong><?= vt_money((float)($tour['price'] ?? 0)) ?></strong> / person</span>
                                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="gs-empty">Related tours will be linked here soon. <a href="tours.php">Browse all tours</a>.</div>
            <?php endif; ?>
        </div>
    </section>

    <section class="gs-cta">
        <div class="gs-cta-bg" style="background-image:url('<?= $e($ctaImage) ?>');" aria-hidden="true"></div>
        <div class="container gs-cta-inner gs-anim" data-anim="fade-up">
            <span class="gs-eyebrow light">Let <?= $e(strtoupper($category)) ?> inspire you</span>
            <h2>Plan your <?= $e(strtolower($category)) ?> journey through the heart of Sri Lanka</h2>
            <div class="gs-gold-line" style="margin-left:auto;margin-right:auto;background:linear-gradient(90deg,#ebd197,rgba(235,209,151,0.2));"></div>
            <p>Share your dates and pace — our local team will craft a trip shaped by this story.</p>
            <div class="gs-cta-features">
                <span><i class="fas fa-people-group"></i> Expert Local Team</span>
                <span><i class="fas fa-route"></i> Personalized Trips</span>
                <span><i class="fas fa-icons"></i> <?= $e($category) ?> Experiences</span>
                <span><i class="fas fa-shield-halved"></i> Safe &amp; Secure</span>
            </div>
            <div class="gs-cta-actions">
                <a href="customize-tour.php" class="gs-gold-btn"><?= $e($ctaLabel) ?> <i class="fas fa-plane"></i></a>
                <a href="contact.php" class="gs-outline-btn">Contact Us</a>
            </div>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var items = Array.prototype.slice.call(document.querySelectorAll('.page-gallery-story .gs-anim'));
    function reveal(el) {
        var delay = parseInt(el.getAttribute('data-delay') || '0', 10);
        window.setTimeout(function () { el.classList.add('is-in'); }, reduced ? 0 : delay);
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
    document.querySelectorAll('.gs-hero .gs-anim').forEach(reveal);
});
</script>

<?php include_once __DIR__ . '/partials/footer.php'; ?>
