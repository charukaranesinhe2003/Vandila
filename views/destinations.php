<?php
$body_class = 'page-destinations';
$page_title = 'Destinations - Vandila Tours';
$extra_css = ['assets/css/destinations.css'];

require_once __DIR__ . '/../helpers/BannerHelper.php';
$bannerData = BannerHelper::getBanner('destinations', 'Discover Sri Lanka', 'Explore Our<br><span>Destinations</span>', 'Discover breathtaking places across Sri Lanka — from golden beaches and ancient cities to wildlife havens and misty highlands.', 'assets/images/destination.webp');
$heroImage = $bannerData['image_path'];

function dest_h($value) {
    if (function_exists('jtours_prefer_modern_image')) {
        $value = jtours_prefer_modern_image((string)$value);
    }
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function dest_tags($value) {
    return array_values(array_filter(array_map('trim', explode(',', (string)$value))));
}

include_once __DIR__ . '/partials/header.php';
?>

<?php if ($bannerData['has_custom']) echo BannerHelper::renderBannerCSS('destinations', $bannerData, '.dest-hero-bg'); ?>
<section class="dest-hero is-ready">
    <div class="dest-hero-bg" style="background-image:url('<?php echo dest_h($heroImage); ?>')"></div>
    <div class="dest-hero-overlay"></div>
    <div class="dest-hero-glow" aria-hidden="true"></div>
    <div class="container dest-hero-content">
        <span class="dest-hero-kicker dest-anim" data-anim="fade-up"><?= $bannerData['eyebrow'] ?></span>
        <h1 class="dest-anim" data-anim="fade-up" data-delay="80"><?= $bannerData['title'] ?></h1>
        <div class="dest-gold-line dest-anim" data-anim="line" data-delay="160"></div>
        <p class="dest-anim" data-anim="fade-up" data-delay="220"><?= $bannerData['subtitle'] ?></p>
    </div>
    <div class="dest-hero-scroll" aria-hidden="true"><span></span></div>
</section>

<section class="dest-search" aria-label="Destination search">
    <div class="container">
        <form class="dest-search-card dest-anim" data-anim="scale-in" id="dest-filters" action="destinations.php" method="get">
            <label class="dest-search-field">
                <i class="fas fa-search"></i>
                <input type="search" name="q" placeholder="Search destinations, regions, or experiences" value="<?php echo dest_h($_GET['q'] ?? ''); ?>">
            </label>
            <select name="region" aria-label="Region">
                <option value="">Region</option>
                <?php foreach ($destinationRegions as $region): ?>
                    <option value="<?php echo dest_h($region); ?>" <?php echo ($_GET['region'] ?? '') === $region ? 'selected' : ''; ?>><?php echo dest_h($region); ?></option>
                <?php endforeach; ?>
            </select>
            <select name="category" aria-label="Category">
                <option value="">Category</option>
                <?php foreach ($destinationCategories as $category): ?>
                    <option value="<?php echo dest_h($category); ?>" <?php echo ($_GET['category'] ?? '') === $category ? 'selected' : ''; ?>><?php echo dest_h($category); ?></option>
                <?php endforeach; ?>
            </select>
            <select name="best_for" aria-label="Best for">
                <option value="">Best For</option>
                <option value="history" <?php echo ($_GET['best_for'] ?? '') === 'history' ? 'selected' : ''; ?>>History</option>
                <option value="nature" <?php echo ($_GET['best_for'] ?? '') === 'nature' ? 'selected' : ''; ?>>Nature</option>
                <option value="wildlife" <?php echo ($_GET['best_for'] ?? '') === 'wildlife' ? 'selected' : ''; ?>>Wildlife</option>
                <option value="beach" <?php echo ($_GET['best_for'] ?? '') === 'beach' ? 'selected' : ''; ?>>Beach</option>
            </select>
            <select name="sort" aria-label="Sort by">
                <option value="">Sort By</option>
                <option value="name" <?php echo ($_GET['sort'] ?? '') === 'name' ? 'selected' : ''; ?>>Name</option>
            </select>
            <button type="submit" class="dest-search-btn" aria-label="Search"><i class="fas fa-search"></i></button>

            <div class="dest-chips">
                <?php $pills = ['All', 'Beaches', 'Culture', 'Wildlife', 'Tea Country', 'Adventure', 'Family', 'Luxury']; ?>
                <?php foreach ($pills as $pill): ?>
                    <?php
                        $pillValue = $pill === 'All' ? '' : $pill;
                        $isActive = (($_GET['category'] ?? '') === $pillValue) || ($pill === 'All' && empty($_GET['category']));
                        $href = 'destinations.php' . ($pillValue ? '?category=' . urlencode($pillValue) : '') . '#dest-filters';
                    ?>
                    <a class="<?php echo $isActive ? 'is-active' : ''; ?>" href="<?php echo dest_h($href); ?>"><?php echo dest_h($pill); ?></a>
                <?php endforeach; ?>
            </div>
        </form>
    </div>
</section>

<main class="dest-main">
    <div class="container">
        <div class="dest-section-head dest-anim" data-anim="fade-up">
            <span class="dest-eyebrow">Island Places</span>
            <h2>Destinations</h2>
            <div class="dest-small-line"></div>
            <p>Handpicked regions and places across Sri Lanka, ready for your next journey.</p>
        </div>

        <?php if (empty($destinations)): ?>
            <div class="dest-empty dest-anim" data-anim="fade-up">No destinations matched your filters.</div>
        <?php else: ?>
            <div class="destinations-grid">
                <?php foreach ($destinations as $i => $destination): ?>
                    <?php
                        $url = 'destination.php?destination=' . urlencode($destination['slug']);
                        $delay = ($i % 3) * 70;
                        $image = $destination['image_url'] ?: $destination['hero_image'];
                    ?>
                    <article class="destinations-card dest-anim" data-anim="fade-up" data-delay="<?php echo (int)$delay; ?>" style="background-image:url('<?php echo dest_h($image); ?>')">
                        <a href="<?php echo dest_h($url); ?>" aria-label="Open <?php echo dest_h($destination['name']); ?>"></a>
                        <div class="destinations-card-copy">
                            <h3><?php echo dest_h($destination['name']); ?></h3>
                            <p class="dest-region"><?php echo dest_h($destination['region']); ?></p>
                            <p><?php echo dest_h($destination['header_text']); ?></p>
                            <div class="destinations-card-tags">
                                <?php foreach (array_slice(dest_tags($destination['best_for']), 0, 2) as $tag): ?>
                                    <span><i class="fas fa-location-dot"></i><?php echo dest_h($tag); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <span class="destinations-card-arrow"><i class="fas fa-arrow-right"></i></span>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($destinationSpotlight): ?>
            <section class="dest-spotlight dest-anim" data-anim="scale-in">
                <div class="dest-spotlight-media">
                    <img src="<?php echo dest_h($destinationSpotlight['banner_image'] ?: $destinationSpotlight['image_url']); ?>" alt="<?php echo dest_h($destinationSpotlight['name']); ?>">
                </div>
                <div class="dest-spotlight-copy">
                    <span class="dest-eyebrow">Destination Spotlight</span>
                    <h2><?php echo dest_h($destinationSpotlight['spotlight_title'] ?: $destinationSpotlight['name']); ?></h2>
                    <p><?php echo dest_h($destinationSpotlight['spotlight_description'] ?: $destinationSpotlight['description']); ?></p>
                    <div class="dest-stat-row">
                        <span><i class="fas fa-mountain-sun"></i><strong><?php echo dest_h($destinationSpotlight['stat_one_value']); ?></strong><?php echo dest_h($destinationSpotlight['stat_one_label']); ?></span>
                        <span><i class="fas fa-landmark"></i><strong><?php echo dest_h($destinationSpotlight['stat_two_value']); ?></strong><?php echo dest_h($destinationSpotlight['stat_two_label']); ?></span>
                        <span><i class="fas fa-certificate"></i><strong><?php echo dest_h($destinationSpotlight['stat_three_value']); ?></strong><?php echo dest_h($destinationSpotlight['stat_three_label']); ?></span>
                    </div>
                    <a class="dest-gold-btn" href="destination.php?destination=<?php echo urlencode($destinationSpotlight['slug']); ?>">View Destination Guide <i class="fas fa-arrow-right"></i></a>
                </div>
            </section>
        <?php endif; ?>

        <section class="dest-experience dest-anim" data-anim="fade-up">
            <div class="dest-section-head centered">
                <span class="dest-eyebrow">Browse By Experience</span>
                <h2>Find Your Perfect Experience</h2>
                <div class="dest-small-line"></div>
            </div>
            <div class="dest-experience-grid">
                <?php foreach ($experienceCards as $i => $card): ?>
                    <article class="dest-anim" data-anim="fade-up" data-delay="<?php echo (int)(($i % 6) * 60); ?>">
                        <span class="dest-exp-icon"><i class="fas <?php echo dest_h($card['icon']); ?>"></i></span>
                        <h3><?php echo dest_h($card['title']); ?></h3>
                        <p><?php echo dest_h($card['text']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <?php
            $storyCollections = $galleryStories ?? [];
            $storySectionClass = 'dest-story-collections';
            include __DIR__ . '/partials/story-collections.php';
        ?>
    </div>
</main>

<section class="dest-cta">
    <div class="container dest-cta-inner dest-anim" data-anim="fade-up">
        <div>
            <h2>Ready to explore Sri Lanka?</h2>
            <p>Let our experts craft your perfect journey across the island's finest destinations.</p>
        </div>
        <a href="customize-tour.php" class="dest-gold-btn">Plan Your Trip Now <i class="fas fa-arrow-right"></i></a>
    </div>
</section>

<script>
(function () {
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var items = Array.prototype.slice.call(document.querySelectorAll('.page-destinations .dest-anim'));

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
        document.querySelectorAll('.dest-hero .dest-anim').forEach(reveal);
    }

    function stickToFilters() {
        if (window.location.hash !== '#dest-filters') return;
        var target = document.getElementById('dest-filters');
        if (!target) return;
        var header = document.getElementById('mainHeader');
        var offset = (header ? header.offsetHeight : 72) + 12;
        var top = target.getBoundingClientRect().top + window.pageYOffset - offset;
        window.scrollTo({ top: Math.max(0, top), behavior: 'auto' });
    }

    if (document.readyState === 'complete') stickToFilters();
    else window.addEventListener('load', stickToFilters);
})();
</script>

<?php include_once __DIR__ . '/partials/footer.php'; ?>
