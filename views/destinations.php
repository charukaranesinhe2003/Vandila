<?php
$body_class = 'page-destinations';
$page_title = 'Destinations - Vandila Tours';
$extra_css = ['assets/css/destinations.css'];
$heroImage = 'assets/images/destination.webp';

function dest_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function dest_tags($value) {
    return array_values(array_filter(array_map('trim', explode(',', (string)$value))));
}

include_once __DIR__ . '/partials/header.php';
?>

<section class="vd-dest-hero" style="background-image:url('<?php echo dest_h($heroImage); ?>')">
    <div class="vd-dest-hero__shade"></div>
    <div class="vd-dest-wrap vd-dest-hero__content">
        <p class="vd-eyebrow">Discover Sri Lanka</p>
        <h1>Explore Our<br><span>Destinations</span></h1>
        <p>Discover breathtaking places across Sri Lanka - from golden beaches and ancient cities to wildlife havens and misty highlands.</p>
    </div>
</section>

<section class="vd-dest-search" aria-label="Destination search">
    <form class="vd-dest-search__panel" action="destinations.php" method="get">
        <label class="vd-search-field">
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
        <button type="submit" aria-label="Search"><i class="fas fa-search"></i></button>
        <div class="vd-filter-pills">
            <?php $pills = ['All', 'Beaches', 'Culture', 'Wildlife', 'Tea Country', 'Adventure', 'Family', 'Luxury']; ?>
            <?php foreach ($pills as $pill): ?>
                <?php $pillValue = $pill === 'All' ? '' : $pill; ?>
                <a class="<?php echo (($_GET['category'] ?? '') === $pillValue || ($pill === 'All' && empty($_GET['category']))) ? 'active' : ''; ?>" href="destinations.php<?php echo $pillValue ? '?category=' . urlencode($pillValue) : ''; ?>"><?php echo dest_h($pill); ?></a>
            <?php endforeach; ?>
        </div>
    </form>
</section>

<main class="vd-dest-wrap vd-dest-main">
    <section>
        <h2 class="vd-section-title">Destinations</h2>
        <?php if (empty($destinations)): ?>
            <div class="vd-empty">No destinations matched your filters.</div>
        <?php else: ?>
            <div class="vd-destination-grid">
                <?php foreach ($destinations as $destination): ?>
                    <?php $url = 'destination.php?destination=' . urlencode($destination['slug']); ?>
                    <article class="vd-destination-card" style="background-image:url('<?php echo dest_h($destination['image_url'] ?: $destination['hero_image']); ?>')">
                        <a href="<?php echo dest_h($url); ?>" aria-label="Open <?php echo dest_h($destination['name']); ?>"></a>
                        <div>
                            <h3><?php echo dest_h($destination['name']); ?></h3>
                            <p class="vd-region"><?php echo dest_h($destination['region']); ?></p>
                            <p><?php echo dest_h($destination['header_text']); ?></p>
                            <div class="vd-card-tags">
                                <?php foreach (array_slice(dest_tags($destination['best_for']), 0, 2) as $tag): ?>
                                    <span><i class="fas fa-location-dot"></i><?php echo dest_h($tag); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <span class="vd-round-arrow"><i class="fas fa-arrow-right"></i></span>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <?php if ($destinationSpotlight): ?>
        <section class="vd-spotlight">
            <img src="<?php echo dest_h($destinationSpotlight['banner_image'] ?: $destinationSpotlight['image_url']); ?>" alt="<?php echo dest_h($destinationSpotlight['name']); ?>">
            <div class="vd-spotlight__copy">
                <p class="vd-eyebrow">Destination Spotlight</p>
                <h2><?php echo dest_h($destinationSpotlight['spotlight_title'] ?: $destinationSpotlight['name']); ?></h2>
                <p><?php echo dest_h($destinationSpotlight['spotlight_description'] ?: $destinationSpotlight['description']); ?></p>
                <div class="vd-stat-row">
                    <span><i class="fas fa-mountain-sun"></i><strong><?php echo dest_h($destinationSpotlight['stat_one_value']); ?></strong><?php echo dest_h($destinationSpotlight['stat_one_label']); ?></span>
                    <span><i class="fas fa-landmark"></i><strong><?php echo dest_h($destinationSpotlight['stat_two_value']); ?></strong><?php echo dest_h($destinationSpotlight['stat_two_label']); ?></span>
                    <span><i class="fas fa-certificate"></i><strong><?php echo dest_h($destinationSpotlight['stat_three_value']); ?></strong><?php echo dest_h($destinationSpotlight['stat_three_label']); ?></span>
                </div>
                <a class="vd-gold-btn" href="destination.php?destination=<?php echo urlencode($destinationSpotlight['slug']); ?>">View Destination Guide <i class="fas fa-arrow-right"></i></a>
            </div>
        </section>
    <?php endif; ?>

    <section class="vd-experience-block">
        <p class="vd-eyebrow">Browse By Experience</p>
        <h2 class="vd-section-title">Find Your Perfect Experience</h2>
        <div class="vd-experience-grid">
            <?php foreach ($experienceCards as $card): ?>
                <article>
                    <i class="fas <?php echo dest_h($card['icon']); ?>"></i>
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
</main>

<section class="vd-bottom-cta" style="background-image:url('assets/images/summary-train.jpg')">
    <div class="vd-dest-wrap">
        <div>
            <i class="fas fa-suitcase-rolling"></i>
            <h2>Ready to explore Sri Lanka?</h2>
            <p>Let our experts craft your perfect journey.</p>
            <a class="vd-gold-btn" href="customize-tour.php">Plan Your Trip Now <i class="fas fa-arrow-right"></i></a>
        </div>
        <ul>
            <li><i class="fas fa-map-location-dot"></i> Expert Local Team</li>
            <li><i class="fas fa-pen-to-square"></i> Personalized Trips</li>
            <li><i class="fas fa-shield-heart"></i> Safe & Secure</li>
        </ul>
    </div>
</section>

<?php include_once __DIR__ . '/partials/footer.php'; ?>
