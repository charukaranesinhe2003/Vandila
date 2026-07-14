<?php
$body_class = 'page-home';
$page_title = 'Vandila Tours - Island of Wonders, Memories for Life';
include_once __DIR__ . '/../helpers/ImageHelper.php';

$hero_bg_desktop = ImageHelper::getWebpPath('assets/images/home.webp'); 
$hero_bg_mobile = ImageHelper::getWebpPath('assets/images/home-vertical.webp'); 

include_once __DIR__ . '/partials/header.php';
?>

<style>
.hero-parallax-wrapper {
    position: relative;
    z-index: 1;
}
.hero-parallax-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: -1;
    background-image: url('<?php echo htmlspecialchars($hero_bg_desktop); ?>');
    background-size: cover;
    background-position: center;
}
@media (max-width: 768px) {
    .hero-parallax-bg {
        background-image: url('<?php echo htmlspecialchars($hero_bg_mobile); ?>'), url('<?php echo htmlspecialchars($hero_bg_desktop); ?>');
    }
}
.hero-parallax-content {
    position: relative;
}
</style>

<script>
    (function () {
        var root = document.documentElement;
        var ticking = false;
        var lastScrollY = 0;

        function setViewportHeight() {
            var vh = window.innerHeight * 0.01;
            root.style.setProperty('--vh', vh + 'px');
        }

        function easeOutQuad(t) {
            return t * (2 - t);
        }

        function updateIntroProgress() {
            // Scroll distance needed to complete the intro reveal
            var maxReveal = window.innerWidth <= 768 ? 140 : 220;
            var scrollY = Math.max(0, lastScrollY);
            var rawProgress = Math.min(1, scrollY / maxReveal);
            // Apply easing for smooth, natural feel
            var progress = easeOutQuad(rawProgress);

            root.style.setProperty('--intro-progress', progress.toFixed(4));

            if (rawProgress > 0.02) {
                document.body.classList.add('intro-started');
            } else {
                document.body.classList.remove('intro-started');
            }

            if (rawProgress >= 1) {
                document.body.classList.add('intro-complete');
            } else {
                document.body.classList.remove('intro-complete');
            }
        }

        function onScroll() {
            lastScrollY = window.scrollY || window.pageYOffset || 0;
            if (!ticking) {
                requestAnimationFrame(function () {
                    updateIntroProgress();
                    ticking = false;
                });
                ticking = true;
            }
        }

        window.addEventListener('resize', function () {
            setViewportHeight();
            lastScrollY = window.scrollY || window.pageYOffset || 0;
            updateIntroProgress();
        });

        window.addEventListener('orientationchange', function () {
            setViewportHeight();
            lastScrollY = window.scrollY || window.pageYOffset || 0;
            updateIntroProgress();
        });

        window.addEventListener('scroll', onScroll, { passive: true });

        document.addEventListener('DOMContentLoaded', function () {
            setViewportHeight();
            lastScrollY = window.scrollY || window.pageYOffset || 0;
            updateIntroProgress();
            document.body.classList.add('home-ready');
        });
    })();
</script>

<div class="hero-parallax-wrapper">
    <!-- STICKY BACKGROUND LAYER -->
    <div class="hero-parallax-bg">
        <div class="hero-overlay"></div>
    </div>

    <!-- CONTENT THAT SCROLLS OVER THE BACKGROUND -->
    <div class="hero-parallax-content">
        <!-- HERO SECTION -->
        <section class="hero hero-intro">
            <div class="container">
                <div class="hero-content">
                    <span class="hero-eyebrow">WELCOME TO SRI LANKA</span>
                    <h1>Island of Wonders,<br><span class="text-gold">Memories for Life</span></h1>
                    <p class="hero-lead">From ancient wonders to golden beaches, lush tea hills to wildlife safaris &ndash; experience the magic of Sri Lanka with comfort, trust &amp; unforgettable moments.</p>
                    <div class="hero-actions">
                        <a href="tours.php" class="hero-btn-primary">Explore Tours <i class="fas fa-chevron-right"></i></a>
                        <a href="customize-tour.php" class="hero-btn-secondary">Custom Trip Planner <i class="far fa-edit"></i></a>
                    </div>
                </div>
            </div>
        </section>

        <!-- BOOKING WIDGET & TRUST BAR -->
        <section class="booking-section intro-reveal-panel" aria-label="Tour search and highlights">
            <div class="container">
                <?php include __DIR__ . '/partials/tour_search_widget.php'; ?>
                
                <!-- Trust Bar -->
                <div class="trust-bar">
                    <div class="trust-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div class="trust-item-text">
                            <h4>Local Expertise</h4>
                            <p>Trusted local team</p>
                        </div>
                    </div>
                    <div class="trust-item">
                        <i class="fas fa-certificate"></i>
                        <div class="trust-item-text">
                            <h4>Best Price Guarantee</h4>
                            <p>No hidden charges</p>
                        </div>
                    </div>
                    <div class="trust-item">
                        <i class="fas fa-magic"></i>
                        <div class="trust-item-text">
                            <h4>Custom Tailor-Made</h4>
                            <p>Trips made for you</p>
                        </div>
                    </div>
                    <div class="trust-item">
                        <i class="fas fa-headset"></i>
                        <div class="trust-item-text">
                            <h4>24/7 Support</h4>
                            <p>We're here for you</p>
                        </div>
                    </div>
                    <div class="trust-item">
                        <i class="fas fa-lock"></i>
                        <div class="trust-item-text">
                            <h4>Safe & Secure</h4>
                            <p>Travel with confidence</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div> <!-- /hero-parallax-content -->
</div> <!-- /hero-parallax-wrapper -->

<!-- FEATURED TOURS -->
<section class="section-padding">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="eyebrow">FEATURED TOURS</span>
                <h2 class="section-title" style="margin-bottom:0;">Handpicked Journeys, Unforgettable Memories</h2>
            </div>
            <div class="home-tour-actions">
                <label class="home-currency-switcher">
                    <i class="fas fa-coins" aria-hidden="true"></i>
                    <select data-currency-select aria-label="Currency">
                        <?php foreach (vt_currency_options() as $code => $meta): ?>
                            <option value="<?= htmlspecialchars($code) ?>" <?= vt_currency_code() === $code ? 'selected' : '' ?>>
                                <?= htmlspecialchars($code) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <a href="tours.php" class="btn btn-outline-dark">View All Tours</a>
            </div>
        </div>
        
        <div class="tours-grid">
            <?php if (!empty($featuredTours)): ?>
                <?php foreach ($featuredTours as $tour): 
                    // Determine tag styling
                    $tagLabel = 'FEATURED';
                    $tagStyle = '';
                    if (!empty($tour['is_best_seller'])) {
                        $tagLabel = 'BEST SELLER';
                        $tagStyle = ''; // default gold
                    } elseif (stripos($tour['category'] ?? '', 'Cultural') !== false) {
                        $tagLabel = 'CULTURAL';
                        $tagStyle = 'background:#555;';
                    } elseif (stripos($tour['category'] ?? '', 'Beach') !== false) {
                        $tagLabel = 'BEACH ESCAPE';
                        $tagStyle = 'background:#4A90E2;';
                    } elseif (stripos($tour['category'] ?? '', 'Wild') !== false || stripos($tour['category'] ?? '', 'Safari') !== false) {
                        $tagLabel = 'WILDLIFE';
                        $tagStyle = 'background:#8b5a2b;';
                    } elseif (!empty($tour['is_popular'])) {
                        $tagLabel = 'POPULAR';
                        $tagStyle = 'background: #27ae60;'; // green
                    }
                ?>
                <div class="tour-card" onclick="window.location.href='tour-details.php?id=<?= $tour['id'] ?>'" style="cursor: pointer;">
                    <div class="tour-img">
                        <img src="<?= htmlspecialchars($tour['cover_image'] ?? 'assets/images/placeholder.jpg') ?>" alt="<?= htmlspecialchars($tour['title']) ?>">
                        <span class="tour-tag" style="<?= $tagStyle ?>"><?= $tagLabel ?></span>
                    </div>
                    <div class="tour-content">
                        <h3><?= htmlspecialchars($tour['title']) ?></h3>
                        <div class="tour-duration"><i class="far fa-clock"></i> <?= htmlspecialchars($tour['duration']) ?></div>
                        <div class="tour-route">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?= htmlspecialchars($tour['subtitle'] ?? $tour['location']) ?></span>
                        </div>
                        <div class="tour-price">From <strong><?= vt_money((float)$tour['price']) ?></strong> /person</div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No featured tours available at the moment.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- TOP DESTINATIONS -->
<section class="section-padding">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="eyebrow">TOP DESTINATIONS</span>
                <h2 class="section-title" style="margin-bottom:0;">Explore the Best of Sri Lanka</h2>
            </div>
            <a href="destinations.php" class="btn btn-outline-dark">View All Destinations</a>
        </div>
        
        <div class="dest-grid">
            <?php if (!empty($destRows)): ?>
                <?php 
                $count = 0;
                foreach ($destRows as $dest): 
                    if ($count >= 7) break; // Display only up to 7 destinations in this grid
                    $isLarge = ($count === 0);
                    $imgUrl = !empty($dest['image_url']) ? htmlspecialchars($dest['image_url']) : 'assets/images/hero-bg.jpg';
                    $toursUrl = 'tours.php?destination=' . urlencode($dest['name']);
                ?>
                <div class="dest-card <?= $isLarge ? 'large' : '' ?>" onclick="window.location.href='<?= $toursUrl ?>'" style="cursor: pointer;">
                    <img src="<?= $imgUrl ?>" alt="<?= htmlspecialchars($dest['name']) ?>">
                    <div class="dest-overlay">
                        <h4><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($dest['name']) ?></h4>
                        <p><?= htmlspecialchars($dest['header_text'] ?? 'Discover this beautiful location') ?></p>
                    </div>
                </div>
                <?php 
                    $count++;
                endforeach; 
                ?>
            <?php else: ?>
                <p>No destinations found.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="section-padding">
    <div class="container">
        <div class="why-section">
            <div class="why-left">
                <span class="eyebrow">WHY CHOOSE VANDILA TOURS</span>
                <h2 class="section-title">Travel with Confidence</h2>
                <p>We go beyond ordinary tours to deliver authentic, seamless and unforgettable travel experiences across Sri Lanka.</p>
                <a href="about.php" class="btn btn-gold">Our Story <i class="fas fa-chevron-right"></i></a>
            </div>
            
            <div class="why-right">
                <div class="feature-box">
                    <div class="feature-icon"><i class="fas fa-user-friends"></i></div>
                    <div class="feature-text">
                        <h4>Expert Local Team</h4>
                        <p>Passionate locals with deep knowledge.</p>
                    </div>
                </div>
                
                <div class="feature-box">
                    <div class="feature-icon"><i class="fas fa-gem"></i></div>
                    <div class="feature-text">
                        <h4>Handpicked Experiences</h4>
                        <p>Carefully selected for authentic memories.</p>
                    </div>
                </div>

                <div class="feature-box">
                    <div class="feature-icon"><i class="fas fa-bed"></i></div>
                    <div class="feature-text">
                        <h4>Premium Comfort</h4>
                        <p>Quality stays & comfortable transport.</p>
                    </div>
                </div>

                <div class="feature-box">
                    <div class="feature-icon"><i class="fas fa-leaf"></i></div>
                    <div class="feature-text">
                        <h4>Sustainable Travel</h4>
                        <p>Responsible tourism for a better future.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
    $storySectionClass = 'home-story-collections';
    include __DIR__ . '/partials/story-collections.php';
?>

<!-- CURATED EXPERIENCES -->
<section class="experiences-wrap">
    <div class="container exp-container">
        <div class="exp-title">
            <span class="eyebrow">CURATED EXPERIENCES</span>
            <h2 class="section-title" style="margin-bottom:0;">More Than<br>Just a Trip</h2>
        </div>
        
        <div class="exp-list">
            <div class="exp-item">
                <div class="exp-icon"><i class="fas fa-leaf"></i></div>
                <div>
                    <h4>Tea Plantation Tours</h4>
                    <p>Walk through lush tea estates</p>
                </div>
            </div>
            <div class="exp-item">
                <div class="exp-icon"><i class="fas fa-om"></i></div>
                <div>
                    <h4>Cultural Encounters</h4>
                    <p>Connect with local traditions</p>
                </div>
            </div>
            <div class="exp-item">
                <div class="exp-icon"><i class="fas fa-train"></i></div>
                <div>
                    <h4>Scenic Train Rides</h4>
                    <p>Iconic journeys through stunning landscapes</p>
                </div>
            </div>
            <div class="exp-item">
                <div class="exp-icon"><i class="fas fa-water"></i></div>
                <div>
                    <h4>Water Adventures</h4>
                    <p>Whale watching, surfing & more</p>
                </div>
            </div>
            <div class="exp-item">
                <div class="exp-icon"><i class="fas fa-spa"></i></div>
                <div>
                    <h4>Wellness & Retreats</h4>
                    <p>Relax, rejuvenate & restore</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TRAVELER STORIES -->
<section class="section-padding">
    <div class="container stories-container">
        <div class="stories-title">
            <span class="eyebrow">TRAVELER STORIES</span>
            <h2 class="section-title">Loved by Travelers<br>Around the World</h2>
            <a href="experiences.php" class="btn btn-outline-dark" style="margin-top: 15px;">View All Reviews</a>
        </div>
        
        <div class="stories-carousel" style="display: block; min-width: 0; flex: 1;">
            <?php
            if (!isset($e)) {
                $e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
            }
            if (!isset($initials)) {
                $initials = static function($name) {
                    $parts = preg_split('/\s+/', trim((string)$name));
                    return strtoupper(substr($parts[0] ?? 'T', 0, 1) . substr($parts[1] ?? '', 0, 1));
                };
            }
            if (!isset($storyPayload)) {
                $storyPayload = static function(array $item): array {
                    return ['title'=>$item['title']??'','full_name'=>$item['full_name']??'','country'=>$item['country']??'','destination'=>$item['destination']??'','trip_date'=>$item['trip_date']??'','published_date'=>$item['published_at']??$item['created_at']??'','rating'=>(int)($item['rating']??5),'story'=>$item['story']??'','highlight'=>$item['highlight']??'','trip_type'=>$item['trip_type']??'Traveler','photos'=>$item['photos']??[]];
                };
            }
            if (!isset($getValidExperiencePhotos)) {
                $getValidExperiencePhotos = static function(array $item): array {
                    $photos = array_values(array_filter($item['photos'] ?? []));
                    if (empty($photos) && !empty($item['photo_path'])) {
                        $photos = [$item['photo_path']];
                    }
                    return array_values(array_unique(array_filter($photos)));
                };
            }
            ?>
            <link rel="stylesheet" href="assets/css/experiences.css?v=<?= time() ?>">
            <div class="featured-slider" data-featured-slider>
                <?php foreach (($homeExperiences ?? []) as $featuredExperience): 
                    $featurePhotos = $getValidExperiencePhotos($featuredExperience);
                    $featureCover = $featurePhotos[0] ?? '';
                    $payload = $storyPayload($featuredExperience);
                    $date = $featuredExperience['trip_date'] ?: ($featuredExperience['published_at'] ?? $featuredExperience['created_at'] ?? '');
                ?>
                <article class="featured-story home-featured-story" data-experience-card data-experience='<?= $e(json_encode($payload, JSON_HEX_APOS | JSON_HEX_QUOT)) ?>'>
                    <button type="button" class="story-card__open" data-open-story aria-label="Read full story: <?= $e($featuredExperience['title']) ?>"></button>
                    <div class="featured-story__media">
                        <?php if ($featureCover): ?>
                            <img src="<?= $e($featureCover) ?>" alt="<?= $e($featuredExperience['title']) ?>" loading="lazy" decoding="async">
                        <?php else: ?>
                            <div class="featured-fallback"><i class="fas fa-compass"></i><span><?= $e($featuredExperience['destination'] ?? 'Sri Lanka') ?></span></div>
                        <?php endif; ?>
                    </div>
                    <div class="featured-story__copy">
                        <span class="story-category"><?= $e($featuredExperience['destination'] ?? 'Sri Lanka') ?> · <?= $e($featuredExperience['trip_type'] ?? 'Traveler') ?></span>
                        <div class="featured-rating">
                            <span><?= str_repeat('★', (int)$featuredExperience['rating']) ?></span> <?= number_format((float)$featuredExperience['rating'], 1) ?>
                        </div>
                        <h3><?= $e($featuredExperience['title']) ?></h3>
                        <blockquote style="margin: 15px 0; font-size: 0.95rem; line-height: 1.6;">“<?= $e($featuredExperience['highlight'] ?: mb_substr($featuredExperience['story'], 0, 180)) ?><?= mb_strlen($featuredExperience['story']) > 180 ? '…' : '' ?>”</blockquote>
                        <div class="featured-traveler">
                            <span class="traveler-avatar"><?= $e($initials($featuredExperience['full_name'])) ?></span>
                            <span>
                                <strong><?= $e($featuredExperience['full_name']) ?></strong>
                                <small><?= $e($featuredExperience['country']) ?><?= $date ? ' · ' . $e(date('M Y', strtotime($date))) : '' ?></small>
                            </span>
                        </div>
                        <button class="story-text-link" type="button" data-open-story>Read Full Story <i class="fas fa-arrow-right"></i></button>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
            
            <?php if (count($homeExperiences ?? []) > 1): ?>
            <div class="featured-slider-nav">
                <div class="featured-dots" style="justify-content: flex-start; padding-left: 20px;">
                    <?php foreach (($homeExperiences ?? []) as $index => $exp): ?>
                    <span class="featured-dot <?= $index === 0 ? 'is-active' : '' ?>" data-featured-dot aria-label="Go to story <?= $index + 1 ?>"></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <style>
                .home-featured-story {
                    grid-template-columns: minmax(0, 1fr) minmax(340px, 1fr);
                    min-height: 380px;
                    border-radius: 16px;
                }
                .home-featured-story .featured-story__media {
                    min-height: 100%;
                    height: 100%;
                }
                .home-featured-story .featured-story__copy {
                    padding: 30px;
                }
                .home-featured-story h3 {
                    font-size: 1.8rem;
                }
                .home-featured-story blockquote {
                    color: #55534d;
                }
                
                @media (max-width: 992px) {
                    .home-featured-story {
                        grid-template-columns: 1fr;
                        min-height: auto;
                    }
                    .home-featured-story .featured-story__media {
                        min-height: 250px;
                        height: 250px;
                    }
                }
            </style>
            
            <script src="assets/js/experiences.js?v=<?= time() ?>"></script>
        </div>
    </div>
</section>

<!-- GALLERY -->
<section class="section-padding" style="padding-top: 0;">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="eyebrow">GALLERY</span>
                <h2 class="section-title" style="margin-bottom:0;">Moments from Sri Lanka</h2>
            </div>
            <a href="gallery.php" class="btn btn-outline-dark">View Gallery</a>
        </div>
    </div>
    <div class="gallery-grid home-gallery-flip-grid" data-gallery-pool='<?= htmlspecialchars(json_encode(array_values($homeGalleryImages ?? [])), ENT_QUOTES, 'UTF-8') ?>'>
        <?php foreach (array_slice(($homeGalleryImages ?? []), 0, 6) as $index => $image): ?>
            <a href="gallery.php" class="gallery-item home-gallery-flip" data-slot="<?= (int)$index ?>">
                <span class="home-gallery-inner">
                    <img src="<?= htmlspecialchars($image['image_path']) ?>" alt="<?= htmlspecialchars($image['name']) ?>">
                    <span class="home-gallery-caption">
                        <strong><?= htmlspecialchars($image['name']) ?></strong>
                        <small><?= htmlspecialchars($image['location']) ?></small>
                    </span>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var grid = document.querySelector('.home-gallery-flip-grid');
    if (!grid) return;
    var pool = [];
    try { pool = JSON.parse(grid.getAttribute('data-gallery-pool') || '[]'); } catch (e) { pool = []; }
    if (pool.length < 2) return;
    var cards = Array.prototype.slice.call(grid.querySelectorAll('.home-gallery-flip'));
    var cursor = cards.length;

    var flipEveryMs = 7000;
    var swapAtMs = 420;
    var flipDurationMs = 900;

    setInterval(function() {
        if (!cards.length) return;
        var card = cards[Math.floor(Math.random() * cards.length)];
        var image = pool[cursor % pool.length];
        cursor++;
        if (!image || !image.image_path) return;
        card.classList.add('is-flipping');
        setTimeout(function() {
            var img = card.querySelector('img');
            var title = card.querySelector('strong');
            var loc = card.querySelector('small');
            img.src = image.image_path;
            img.alt = image.name || 'Sri Lanka gallery image';
            title.textContent = image.name || 'Sri Lanka Moment';
            loc.textContent = image.location || '';
        }, swapAtMs);
        setTimeout(function() {
            card.classList.remove('is-flipping');
        }, flipDurationMs);
    }, flipEveryMs);
});
</script>

<?php include_once __DIR__ . '/partials/footer.php'; ?>
