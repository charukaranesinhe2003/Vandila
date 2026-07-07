<?php
$body_class = 'page-gallery page-gallery-story';
$page_title = ($galleryStory['topic'] ?? 'Gallery Story') . ' - Vandila Tours';
$extra_css = ['assets/css/gallery.css'];
$bannerImage = $galleryStory['banner_image'] ?: $galleryStory['cover_image'];
$quoteImage = $galleryStory['quote_image'] ?: $galleryStory['cover_image'];
$ctaImage = $galleryStory['cta_image'] ?: $galleryStory['cover_image'];

include_once __DIR__ . '/partials/header.php';
?>

<main>
    <section class="story-hero story-collection-hero" style="background-image: url('<?php echo htmlspecialchars($bannerImage); ?>');">
        <div class="story-hero-overlay"></div>
        <div class="container story-hero-content">
            <span>FEATURED STORY COLLECTION</span>
            <h1><?php echo htmlspecialchars($galleryStory['topic']); ?></h1>
            <p><?php echo htmlspecialchars($galleryStory['description']); ?></p>
            <div class="story-hero-actions">
                <a href="#story-tours" class="gallery-gold-btn">Explore <?php echo htmlspecialchars(str_replace(' Wonders', '', $galleryStory['topic'])); ?> Tours <i class="fas fa-chevron-right"></i></a>
                <a href="#story-photos" class="story-outline-btn">View Photo Story <i class="far fa-image"></i></a>
            </div>
        </div>
    </section>

    <section class="story-detail-section">
        <div class="container story-detail-grid">
            <article class="story-copy">
                <h2><?php echo htmlspecialchars($galleryStory['intro_title'] ?: $galleryStory['subtitle']); ?></h2>
                <div class="story-gold-line"></div>
                <?php foreach (preg_split('/\R\R+/', (string)($galleryStory['intro_body'] ?: $galleryStory['description'])) as $paragraph): ?>
                    <p><?php echo htmlspecialchars(trim($paragraph)); ?></p>
                <?php endforeach; ?>
            </article>
            <aside class="story-facts-card">
                <div class="story-fact">
                    <i class="fas fa-landmark"></i>
                    <div>
                        <span>Category</span>
                        <strong><?php echo htmlspecialchars($galleryStory['category'] ?: 'Story'); ?></strong>
                    </div>
                </div>
                <div class="story-fact">
                    <i class="far fa-heart"></i>
                    <div>
                        <span>Best For</span>
                        <strong><?php echo htmlspecialchars($galleryStory['best_for']); ?></strong>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <section class="story-photo-section" id="story-photos">
        <div class="container">
            <div class="story-section-head">
                <div>
                    <h2>Moments from the Story</h2>
                    <div class="story-gold-line"></div>
                </div>
                <a href="gallery.php" class="story-small-outline">View Full Photo Story <i class="far fa-image"></i></a>
            </div>
            <div class="story-photo-grid">
                <?php foreach (($storyImages ?? []) as $index => $image): ?>
                    <?php
                        $classes = ['story-photo-tile'];
                        if (in_array($index, [2, 4], true)) $classes[] = 'tall';
                        if (in_array($index, [0, 7], true)) $classes[] = 'wide';
                    ?>
                    <figure class="<?php echo implode(' ', $classes); ?>">
                        <img src="<?php echo htmlspecialchars($image['image_path']); ?>" alt="<?php echo htmlspecialchars($image['name']); ?>">
                        <?php if ($index === 1 || $index === 2 || $index === 4): ?>
                            <figcaption><i class="fas fa-location-dot"></i><strong><?php echo htmlspecialchars($image['name']); ?></strong><small><?php echo htmlspecialchars($image['location']); ?></small></figcaption>
                        <?php endif; ?>
                    </figure>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="story-quote-section">
        <div class="container">
            <blockquote class="story-quote-card" style="background-image: linear-gradient(90deg, rgba(255,255,255,.95) 0%, rgba(255,255,255,.82) 48%, rgba(255,255,255,.2) 100%), url('<?php echo htmlspecialchars($quoteImage); ?>');">
                <i class="fas fa-quote-left"></i>
                <p><?php echo htmlspecialchars($galleryStory['quote_text'] ?: $galleryStory['description']); ?></p>
                <span></span>
            </blockquote>
        </div>
    </section>

    <section class="story-tour-section" id="story-tours">
        <div class="container">
            <div class="story-section-head">
                <div>
                    <h2>Tours Connected to This Story</h2>
                    <div class="story-gold-line"></div>
                </div>
                <a href="tours.php" class="story-small-outline">View All Tours <i class="fas fa-chevron-right"></i></a>
            </div>
            <div class="story-tour-grid">
                <?php foreach (($storyTours ?? []) as $tour): ?>
                    <?php $tourLink = !empty($tour['real_tour_id']) ? 'tour-details.php?id=' . $tour['real_tour_id'] : 'tours.php'; ?>
                    <article class="story-tour-card" onclick="window.location.href='<?php echo htmlspecialchars($tourLink); ?>'" style="cursor: pointer; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='none'">
                        <div class="story-tour-image">
                            <img src="<?php echo htmlspecialchars($tour['cover_image']); ?>" alt="<?php echo htmlspecialchars($tour['title']); ?>">
                            <span><?php echo htmlspecialchars($tour['category']); ?></span>
                        </div>
                        <div class="story-tour-body">
                            <h3><?php echo htmlspecialchars($tour['title']); ?></h3>
                            <div class="story-tour-meta">
                                <span><i class="far fa-clock"></i> <?php echo htmlspecialchars($tour['duration']); ?></span>
                                <span><i class="fas fa-location-dot"></i> <?php echo htmlspecialchars($tour['route']); ?></span>
                            </div>
                            <p><?php echo htmlspecialchars($tour['description']); ?></p>
                            <p class="story-tour-visits"><strong>Visits:</strong> <?php echo htmlspecialchars($tour['visits']); ?></p>
                            <div class="story-tour-bottom">
                                <span>From <strong><?php echo vt_money((float)$tour['price']); ?></strong> / person</span>
                                <a href="<?php echo htmlspecialchars($tourLink); ?>"><i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="story-trip-cta" style="background-image: linear-gradient(90deg, rgba(0,0,0,.88), rgba(0,0,0,.72)), url('<?php echo htmlspecialchars($ctaImage); ?>');">
        <div class="container story-trip-cta-inner">
            <div class="gallery-camera"><i class="fas fa-camera"></i></div>
            <div>
                <span>LET <?php echo strtoupper(htmlspecialchars($galleryStory['category'] ?: 'CULTURE')); ?> INSPIRE YOU</span>
                <h2>Plan your <?php echo strtolower(htmlspecialchars($galleryStory['category'] ?: 'cultural')); ?> journey<br>through the heart of Sri Lanka.</h2>
            </div>
            <a href="customize-tour.php" class="gallery-gold-btn"><?php echo htmlspecialchars($galleryStory['cta_label'] ?: 'Plan Your Trip'); ?> <i class="fas fa-plane"></i></a>
        </div>
        <div class="container story-trip-features">
            <span><i class="fas fa-people-group"></i> Expert Local Team</span>
            <span><i class="fas fa-route"></i> Personalized Trips</span>
            <span><i class="fas fa-icons"></i> <?php echo htmlspecialchars($galleryStory['category'] ?: 'Cultural'); ?> Experiences</span>
            <span><i class="fas fa-shield-halved"></i> Safe &amp; Secure</span>
        </div>
    </section>
</main>

<?php include_once __DIR__ . '/partials/footer.php'; ?>
