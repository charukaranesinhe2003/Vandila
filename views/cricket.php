<?php
$body_class = 'page-cricket';
$page_title = 'Cricket Tours - Vandila Tours';
$extra_css = ['assets/css/tours.css'];
require_once __DIR__ . '/../helpers/BannerHelper.php';
$bannerData = BannerHelper::getBanner('cricket', 'Sports & Adventure', 'Cricket Tours', 'Follow your passion for cricket across the globe with curated match-day journeys and destination experiences.', 'assets/images/cricket.webp');
include_once __DIR__ . '/partials/header.php';
?>

<?php if ($bannerData['has_custom']) echo BannerHelper::renderBannerCSS('cricket', $bannerData, '.vt-hero'); ?>
<section class="vt-hero" style="background-image:url('<?= htmlspecialchars($bannerData['image_path']) ?>')">
    <div class="vt-hero__shade"></div>
    <div class="vt-wrap vt-hero__content">
        <p class="vt-eyebrow"><i class="fas fa-baseball-ball"></i> Sports & Adventure</p>
        <h1><?= $bannerData['title'] ?></h1>
        <nav aria-label="Breadcrumb"><a href="index.php">Home</a><i class="fas fa-chevron-right"></i><span>Cricket Tours</span></nav>
        <p><?= $bannerData['subtitle'] ?></p>
    </div>
</section>

<main class="vt-wrap vt-main" style="padding-top:60px;">
    <section class="vt-section-head">
        <h2>Upcoming Cricket Tours</h2>
        <p>Match-day journeys with comfortable transport, hotel stays and local support.</p>
    </section>

    <?php if (empty($tours)): ?>
        <div class="vt-empty">No cricket tours found right now. Ask us to build a custom cricket tour for you.</div>
    <?php else: ?>
        <section class="vt-grid">
            <?php foreach ($tours as $tour): ?>
                <article class="vt-card">
                    <a href="tour-details.php?id=<?= (int)$tour['id'] ?>" class="vt-card__link" aria-label="Open <?= htmlspecialchars($tour['title']) ?>"></a>
                    <div class="vt-card__media">
                        <img src="<?= htmlspecialchars($tour['cover_image'] ?? 'assets/images/cricket.webp') ?>" alt="<?= htmlspecialchars($tour['title']) ?>">
                        <span class="vt-badge purple">Cricket</span>
                    </div>
                    <div class="vt-card__body">
                        <h3><?= htmlspecialchars($tour['title']) ?></h3>
                        <div class="vt-meta">
                            <span><i class="far fa-clock"></i><?= htmlspecialchars($tour['duration']) ?></span>
                            <span><i class="fas fa-location-dot"></i><?= htmlspecialchars($tour['location'] ?? '') ?></span>
                        </div>
                        <p><?= htmlspecialchars($tour['subtitle'] ?? 'Cricket tour experience') ?></p>
                        <div class="vt-price">
                            <span>From <strong><?= vt_money((float)$tour['price']) ?></strong></span>
                            <a href="tour-details.php?id=<?= (int)$tour['id'] ?>" aria-label="View tour"><i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <div class="cricket-cta">
        <h2>Can't find the cricket tour you're looking for?</h2>
        <p>Tell us which matches, stadiums and destinations you want. We'll craft a custom cricket experience for you.</p>
        <div class="cricket-cta-actions">
            <a href="customize-tour.php" class="cricket-cta-btn-primary"><i class="fas fa-pen-ruler"></i> Create Custom Cricket Tour</a>
            <a href="contact.php" class="cricket-cta-btn-secondary"><i class="fas fa-envelope"></i> Contact Us</a>
        </div>
    </div>
</main>

<?php include_once __DIR__ . '/partials/footer.php'; ?>
