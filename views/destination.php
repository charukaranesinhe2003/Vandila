<?php
$body_class = 'page-destination-detail';
$page_title = ($destination['name'] ?? 'Destination') . ' - Vandila Tours';
$extra_css = ['assets/css/destinations.css'];

function dd_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$heroImage = $destination['hero_image'] ?: $destination['banner_image'] ?: $destination['image_url'];
include_once __DIR__ . '/partials/header.php';
?>

<section class="vd-detail-hero" style="background-image:url('<?php echo dd_h($heroImage); ?>')">
    <div class="vd-detail-hero__shade"></div>
    <div class="vd-dest-wrap vd-detail-hero__content">
        <span class="vd-detail-badge"><i class="fas fa-paw"></i><?php echo dd_h($destination['category']); ?> Destination</span>
        <nav class="vd-detail-breadcrumb" aria-label="Breadcrumb">
            <a href="index.php">Home</a><i class="fas fa-chevron-right"></i>
            <a href="destinations.php">Destinations</a><i class="fas fa-chevron-right"></i>
            <span><?php echo dd_h($destination['name']); ?></span>
        </nav>
        <h1><?php echo dd_h($destination['name']); ?></h1>
        <p><?php echo dd_h($destination['description']); ?></p>
        <div class="vd-best-for">
            <i class="fas fa-paw"></i>
            <span><strong>Best For</strong><?php echo dd_h($destination['best_for']); ?></span>
        </div>
        <div class="vd-detail-actions">
            <a class="vd-gold-btn" href="#destination-tours">Explore Tours <i class="fas fa-plane"></i></a>
            <a class="vd-outline-btn" href="#destination-gallery">View Gallery <i class="far fa-image"></i></a>
        </div>
    </div>
</section>

<main class="vd-detail-main">
    <section class="vd-dest-wrap vd-tours-section" id="destination-tours">
        <p class="vd-eyebrow">Handpicked Experiences</p>
        <h2>Tours Connected to <?php echo dd_h($destination['name']); ?></h2>
        <p class="vd-section-lead">Curated adventures and experiences around <?php echo dd_h($destination['name']); ?>.</p>
        <div class="vd-tour-grid">
            <?php foreach ($destinationTours as $tour): ?>
                <article class="vd-tour-card">
                    <img src="<?php echo dd_h($tour['cover_image']); ?>" alt="<?php echo dd_h($tour['title']); ?>">
                    <div>
                        <h3><?php echo dd_h($tour['title']); ?></h3>
                        <p><?php echo dd_h($tour['description']); ?></p>
                        <div class="vd-tour-meta">
                            <span><i class="far fa-calendar"></i><?php echo dd_h($tour['duration']); ?></span>
                            <span><i class="fas fa-route"></i><?php echo dd_h($tour['route']); ?></span>
                        </div>
                        <?php $tourLkr = vt_price_from_label($tour['price_label'] ?? null); ?>
                        <div class="vd-tour-price">
                            <span>From <strong><?php echo $tourLkr !== null ? vt_money($tourLkr) : dd_h($tour['price_label']); ?></strong> / person</span>
                            <a href="tours.php" aria-label="View tour"><i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="vd-quote-band" style="background-image:url('<?php echo dd_h($destination['quote_image'] ?: $destination['banner_image']); ?>')">
        <div class="vd-dest-wrap">
            <blockquote>
                <i class="fas fa-quote-left"></i>
                <p><?php echo dd_h($destination['quote_text']); ?></p>
                <cite>- <?php echo dd_h($destination['quote_credit']); ?></cite>
            </blockquote>
        </div>
    </section>

    <section class="vd-dest-wrap vd-photo-section" id="destination-gallery">
        <p class="vd-eyebrow">Moments from <?php echo dd_h($destination['name']); ?></p>
        <h2>Discover <?php echo dd_h(preg_replace('/\s+National Park$/', '', $destination['name'])); ?></h2>
        <p class="vd-section-lead">Glimpses of wildlife, landscapes and unforgettable moments.</p>
        <div class="vd-photo-mosaic">
            <?php foreach ($destinationPhotos as $index => $photo): ?>
                <figure class="<?php echo $index === 0 ? 'tall' : ($index === 4 ? 'wide' : ''); ?>">
                    <img src="<?php echo dd_h($photo['image_path']); ?>" alt="<?php echo dd_h($photo['name']); ?>">
                    <figcaption>
                        <strong><?php echo dd_h($photo['name']); ?></strong>
                        <span><?php echo dd_h($photo['location']); ?></span>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php include_once __DIR__ . '/partials/footer.php'; ?>
