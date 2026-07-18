<?php
$body_class = 'page-gallery';
$page_title = 'Gallery - Vandila Tours';
$extra_css = ['assets/css/gallery.css'];

require_once __DIR__ . '/../helpers/BannerHelper.php';
$bannerData = BannerHelper::getBanner('gallery', 'Sri Lanka through our lens', 'Moments from<br>the Island', 'Beaches, wildlife, tea country, and ancient wonders — curated travel photography from journeys across Sri Lanka.', 'assets/images/gallery/gal-hero.webp');
$heroImage = $bannerData['image_path'];

$activeCategory = $selectedCategory ?: 'All';
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$totalPhotos = is_array($galleryImages ?? null) ? count($galleryImages) : 0;

include_once __DIR__ . '/partials/header.php';
?>
<?php if ($bannerData['has_custom']) echo BannerHelper::renderBannerCSS('gallery', $bannerData, '.gallery-hero-bg'); ?>
<main>
    <section class="gallery-hero is-ready">
        <div class="gallery-hero-bg" style="background-image:url('<?= $e($heroImage) ?>');"></div>
        <div class="gallery-hero-overlay"></div>
        <div class="gallery-hero-glow" aria-hidden="true"></div>
        <div class="container gallery-hero-content">
            <span class="gallery-hero-kicker gal-anim" data-anim="fade-up"><?= $bannerData['eyebrow'] ?></span>
            <h1 class="gal-anim" data-anim="fade-up" data-delay="80"><?= $bannerData['title'] ?></h1>
            <div class="gallery-gold-line gal-anim" data-anim="line" data-delay="140"></div>
            <p class="gal-anim" data-anim="fade-up" data-delay="180"><?= $bannerData['subtitle'] ?></p>
            <div class="gallery-hero-actions gal-anim" data-anim="fade-up" data-delay="240">
                <a class="gallery-gold-btn" href="#gallery-grid">Browse Gallery <i class="fas fa-arrow-right"></i></a>
                <a class="gallery-ghost-btn" href="#story-collections">Explore Stories</a>
            </div>
        </div>
        <div class="gallery-hero-scroll" aria-hidden="true"><span></span></div>
    </section>

    <section class="gallery-main" id="gallery-grid">
        <div class="container">
            <div class="gallery-intro gal-anim" data-anim="fade-up">
                <span class="gallery-eyebrow">Photo collection</span>
                <h2>Island Frames Worth Keeping</h2>
                <div class="gallery-small-line"></div>
                <p>Filter by mood and place, then open any image for the full story behind the frame.</p>
            </div>

            <nav class="gallery-filters gal-anim" data-anim="fade-up" data-delay="80" aria-label="Gallery filters">
                <a href="gallery.php#gallery-grid" class="<?= strcasecmp($activeCategory, 'All') === 0 ? 'active' : '' ?>">All</a>
                <?php
                $preferred = ['Beaches', 'Wildlife', 'Culture', 'Landscapes', 'Tea Country', 'Adventure', 'Sunsets'];
                $orderedCategories = array_values(array_unique(array_merge($preferred, $galleryCategories ?? [])));
                foreach ($orderedCategories as $category):
                ?>
                    <a href="gallery.php?category=<?= urlencode($category) ?>#gallery-grid" class="<?= strcasecmp($activeCategory, $category) === 0 ? 'active' : '' ?>"><?= $e($category) ?></a>
                <?php endforeach; ?>
            </nav>

            <p class="gallery-count gal-anim" data-anim="fade-up"><?= (int)$totalPhotos ?> photo<?= $totalPhotos === 1 ? '' : 's' ?><?= strcasecmp($activeCategory, 'All') !== 0 ? ' in ' . $e($activeCategory) : '' ?></p>

            <div class="gallery-masonry gal-anim" data-anim="fade-up" data-delay="100" aria-label="Sri Lanka gallery">
                <?php foreach (($galleryColumns ?? []) as $column): ?>
                    <div class="gallery-column">
                        <?php foreach ($column as $image): ?>
                            <?php
                                $ratio = max(0.5, min(2.1, (float)($image['aspect_ratio'] ?? 1)));
                                $padding = 100 / $ratio;
                            ?>
                            <button
                                type="button"
                                class="gallery-tile"
                                style="--tile-pad: <?= number_format($padding, 2) ?>%;"
                                data-name="<?= $e($image['name']) ?>"
                                data-category="<?= $e($image['category']) ?>"
                                data-location="<?= $e($image['location']) ?>"
                                data-description="<?= $e($image['description']) ?>"
                                data-image="<?= $e($image['image_path']) ?>"
                                data-story="<?= $e($image['story_topic'] ?? '') ?>"
                                data-story-url="<?= !empty($image['story_slug']) ? 'gallery-story.php?story=' . urlencode($image['story_slug']) : '' ?>"
                            >
                                <span class="tile-ratio">
                                    <img src="<?= $e($image['image_path']) ?>" alt="<?= $e($image['name']) ?>" loading="lazy" decoding="async">
                                    <span class="tile-shade"></span>
                                    <span class="tile-caption">
                                        <i class="fas fa-location-dot"></i>
                                        <strong><?= $e($image['name']) ?></strong>
                                        <small><?= $e($image['location']) ?></small>
                                    </span>
                                </span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (empty($galleryImages)): ?>
                <div class="gallery-empty">
                    <i class="fas fa-camera"></i>
                    <h3>No photos in this category yet</h3>
                    <p>Try another filter to discover more island frames.</p>
                    <a class="gallery-gold-btn" href="gallery.php#gallery-grid">View all photos</a>
                </div>
            <?php endif; ?>

            <?php
                $storyCollections = $galleryStories ?? [];
                $storySectionClass = 'gallery-story-block';
                $storyKicker = 'Featured collections';
                $storyTitle = 'Explore by Story';
                include __DIR__ . '/partials/story-collections.php';
            ?>
        </div>
    </section>

    <section class="gallery-cta">
        <div class="container">
            <div class="gallery-cta-inner gal-anim" data-anim="scale-in">
                <div class="gallery-cta-copy">
                    <span class="gallery-eyebrow light">Create your own frames</span>
                    <h2>Ready to See Sri Lanka for Yourself?</h2>
                    <div class="gallery-small-line light"></div>
                    <p>Turn these moments into your itinerary — beaches, wildlife, heritage, and hill country, planned with local care.</p>
                    <div class="gallery-cta-actions">
                        <a class="gallery-gold-btn" href="tours.php">Browse Tours <i class="fas fa-arrow-right"></i></a>
                        <a class="gallery-outline-btn" href="customize-tour.php">Plan a Custom Trip</a>
                    </div>
                </div>
                <div class="gallery-cta-media" style="background-image:url('assets/images/gallery/gal-cta.webp');" role="img" aria-label="Tea country landscape in Sri Lanka"></div>
            </div>
        </div>
    </section>
</main>

<div class="gallery-modal" id="galleryModal" hidden>
    <div class="gallery-modal-backdrop" data-close-gallery-modal></div>
    <div class="gallery-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="galleryModalTitle">
        <button type="button" class="gallery-modal-close" data-close-gallery-modal aria-label="Close"><i class="fas fa-times"></i></button>
        <img id="galleryModalImage" src="assets/images/logo.png" alt="">
        <div class="gallery-modal-info">
            <span id="galleryModalCategory"></span>
            <h2 id="galleryModalTitle"></h2>
            <p class="modal-location"><i class="fas fa-location-dot"></i> <span id="galleryModalLocation"></span></p>
            <p id="galleryModalDescription"></p>
            <a id="galleryModalStory" href="#" class="gallery-modal-story">Open connected story <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</div>

<script>
(function () {
    const modal = document.getElementById('galleryModal');
    if (!modal) return;
    const img = document.getElementById('galleryModalImage');
    const title = document.getElementById('galleryModalTitle');
    const category = document.getElementById('galleryModalCategory');
    const location = document.getElementById('galleryModalLocation');
    const description = document.getElementById('galleryModalDescription');
    const story = document.getElementById('galleryModalStory');

    document.querySelectorAll('.gallery-tile').forEach((tile) => {
        tile.addEventListener('click', () => {
            img.src = tile.dataset.image || '';
            img.alt = tile.dataset.name || '';
            title.textContent = tile.dataset.name || '';
            category.textContent = tile.dataset.category || '';
            location.textContent = tile.dataset.location || '';
            description.textContent = tile.dataset.description || '';
            if (tile.dataset.storyUrl) {
                story.hidden = false;
                story.href = tile.dataset.storyUrl;
                story.innerHTML = 'Open ' + (tile.dataset.story || 'connected story') + ' <i class="fas fa-arrow-right"></i>';
            } else {
                story.hidden = true;
            }
            modal.hidden = false;
            document.body.classList.add('gallery-modal-open');
        });
    });

    function closeModal() {
        modal.hidden = true;
        document.body.classList.remove('gallery-modal-open');
    }

    modal.querySelectorAll('[data-close-gallery-modal]').forEach((node) => node.addEventListener('click', closeModal));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.hidden) closeModal();
    });

    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var items = Array.prototype.slice.call(document.querySelectorAll('.page-gallery .gal-anim'));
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
    document.querySelectorAll('.gallery-hero .gal-anim').forEach(reveal);
})();
</script>

<?php include_once __DIR__ . '/partials/footer.php'; ?>
