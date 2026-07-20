<?php
$body_class = 'page-home';
$page_title = 'Vandila Tours - Island of Wonders, Memories for Life';
$extra_css = ['assets/css/experiences.css'];
include_once __DIR__ . '/../helpers/ImageHelper.php';
require_once __DIR__ . '/../helpers/BannerHelper.php';

$homeBannerData = BannerHelper::getBanner('home', 'WELCOME TO SRI LANKA', 'Island of Wonders,<br><span class="text-gold">Memories for Life</span>', 'From ancient wonders to golden beaches, lush tea hills to wildlife safaris &ndash; experience the magic of Sri Lanka with comfort, trust &amp; unforgettable moments.');

if ($homeBannerData['has_custom'] && !empty($homeBannerData['banners'])) {
    $heroBanners = [];
    foreach ($homeBannerData['banners'] as $b) {
        $heroBanners[] = !empty($b['image_path']) ? $b['image_path'] : $homeBannerData['image_path'];
    }
} else {
    $heroBannerDir = __DIR__ . '/../assets/images/home-banner';
    $heroBannerFiles = ['banner-1.webp', 'banner-2.webp', 'banner-3.webp', 'banner-4.webp'];
    $heroBanners = [];
    foreach ($heroBannerFiles as $file) {
        $absolute = $heroBannerDir . DIRECTORY_SEPARATOR . $file;
        if (is_file($absolute)) {
            $heroBanners[] = 'assets/images/home-banner/' . $file;
        }
    }
    if (!$heroBanners) {
        $heroBanners[] = ImageHelper::getWebpPath('assets/images/home.webp');
    }
}

include_once __DIR__ . '/partials/header.php';
?>

<style>
.hero-parallax-wrapper {
    position: relative;
    z-index: 1;
}
.hero-parallax-content {
    position: relative;
    z-index: 2;
}
</style>
<?php
if ($homeBannerData['has_custom']) {
    echo BannerHelper::renderBannerCSS('home', $homeBannerData, '.home-hero-slide');
}
?>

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
            var maxReveal = window.innerWidth <= 768 ? 140 : 220;
            var scrollY = Math.max(0, lastScrollY);
            var rawProgress = Math.min(1, scrollY / maxReveal);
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
            document.body.classList.add('is-ready');

            // Published/draft Banner Studio slides are managed by the shared runtime.
            if (document.documentElement.dataset.vtHomeRuntime === '1') return;

            var slides = Array.prototype.slice.call(document.querySelectorAll('[data-hero-slide]'));
            var dots = Array.prototype.slice.call(document.querySelectorAll('[data-hero-dot]'));
            if (slides.length < 2) return;

            var index = 0;
            var timer = null;
            var swapEvery = 5500;

            function goTo(next) {
                slides[index].classList.remove('is-active');
                if (dots[index]) dots[index].classList.remove('is-active');
                index = (next + slides.length) % slides.length;
                slides[index].classList.add('is-active');
                if (dots[index]) dots[index].classList.add('is-active');
            }

            function start() {
                clearInterval(timer);
                timer = setInterval(function () {
                    goTo(index + 1);
                }, swapEvery);
            }

            dots.forEach(function (dot, i) {
                dot.addEventListener('click', function () {
                    goTo(i);
                    start();
                });
            });

            document.querySelector('[data-hero-prev]')?.addEventListener('click', function () {
                goTo(index - 1);
                start();
            });
            document.querySelector('[data-hero-next]')?.addEventListener('click', function () {
                goTo(index + 1);
                start();
            });

            start();
        });
    })();
</script>

<div class="hero-parallax-wrapper">
    <div class="hero-parallax-bg home-hero-slideshow" aria-hidden="true">
        <?php foreach ($heroBanners as $i => $bannerSrc): ?>
            <div class="home-hero-slide<?= $i === 0 ? ' is-active' : '' ?>" data-hero-slide style="background-image:url('<?= htmlspecialchars($bannerSrc) ?>?v=1');"></div>
        <?php endforeach; ?>
        <div class="hero-overlay"></div>
        <div class="home-hero-glow"></div>
    </div>

    <div class="hero-parallax-content">
        <section class="hero hero-intro">
            <div class="container">
                <div class="hero-content">
                    <span class="hero-eyebrow"><?= $homeBannerData['eyebrow'] ?></span>
                    <h1><?= $homeBannerData['title'] ?></h1>
                    <p class="hero-lead"><?= $homeBannerData['subtitle'] ?></p>
                    <div class="hero-actions">
                        <a href="tours.php" class="hero-btn-primary">Explore Tours <i class="fas fa-chevron-right"></i></a>
                        <a href="customize-tour.php" class="hero-btn-secondary">Custom Trip Planner <i class="far fa-edit"></i></a>
                    </div>

                    <?php if (count($heroBanners) > 1): ?>
                    <div class="home-hero-controls" aria-label="Banner slideshow controls">
                        <button type="button" class="home-hero-nav" data-hero-prev aria-label="Previous banner"><i class="fas fa-chevron-left"></i></button>
                        <div class="home-hero-dots">
                            <?php foreach ($heroBanners as $i => $bannerSrc): ?>
                                <button type="button" class="home-hero-dot<?= $i === 0 ? ' is-active' : '' ?>" data-hero-dot="<?= (int)$i ?>" aria-label="Show banner <?= (int)$i + 1 ?>"></button>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="home-hero-nav" data-hero-next aria-label="Next banner"><i class="fas fa-chevron-right"></i></button>
                    </div>
                    <?php endif; ?>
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
<section class="section-padding home-section home-featured-tours scroll-reveal">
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
        
        <div class="home-tour-carousel" data-tour-carousel>
            <?php if (count($featuredTours) > 1): ?>
                <button class="story-carousel-control story-carousel-control--prev home-tour-carousel-control" type="button" data-tour-prev aria-label="Show previous featured tours">
                    <i class="fas fa-chevron-left" aria-hidden="true"></i>
                </button>
            <?php endif; ?>
            <div class="home-tour-carousel-viewport" data-tour-rail tabindex="0" aria-label="Featured tours. Use the arrow keys or controls to browse.">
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
                        <img src="<?= htmlspecialchars(!empty($tour['cover_image']) ? $tour['cover_image'] : 'assets/images/home.webp') ?>" alt="<?= htmlspecialchars($tour['title']) ?>">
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
            <?php if (count($featuredTours) > 1): ?>
                <button class="story-carousel-control story-carousel-control--next home-tour-carousel-control" type="button" data-tour-next aria-label="Show next featured tours">
                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                </button>
            <?php endif; ?>
        </div>
        <?php if (count($featuredTours) > 1): ?>
            <div class="story-carousel-indicators home-tour-carousel-indicators">
                <div class="story-carousel-dots" data-tour-dots aria-label="Choose featured tour page"></div>
                <span class="story-carousel-status" data-tour-status aria-live="polite">Tour page 1</span>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- TOP DESTINATIONS -->
<section class="section-padding home-section home-destinations scroll-reveal">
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
                    $imgUrl = !empty($dest['image_url']) ? htmlspecialchars($dest['image_url']) : 'assets/images/hero-bg.webp';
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
<section class="section-padding home-section home-why scroll-reveal">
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
    $storySectionClass = 'home-story-collections home-section scroll-reveal';
    include __DIR__ . '/partials/story-collections.php';
?>

<!-- CURATED EXPERIENCES -->
<section class="experiences-wrap home-section home-experiences scroll-reveal">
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
            <div class="exp-item">
                <div class="exp-icon"><i class="fas fa-paw"></i></div>
                <div>
                    <h4>Wildlife Safaris</h4>
                    <p>Leopards, elephants & birdlife</p>
                </div>
            </div>
            <div class="exp-item">
                <div class="exp-icon"><i class="fas fa-umbrella-beach"></i></div>
                <div>
                    <h4>Beach Escapes</h4>
                    <p>Golden shores & coastal sunsets</p>
                </div>
            </div>
            <div class="exp-item">
                <div class="exp-icon"><i class="fas fa-landmark"></i></div>
                <div>
                    <h4>Heritage Trails</h4>
                    <p>Ancient cities & sacred temples</p>
                </div>
            </div>
            <div class="exp-item">
                <div class="exp-icon"><i class="fas fa-utensils"></i></div>
                <div>
                    <h4>Culinary Journeys</h4>
                    <p>Spice gardens & local flavors</p>
                </div>
            </div>
            <div class="exp-item">
                <div class="exp-icon"><i class="fas fa-mountain"></i></div>
                <div>
                    <h4>Hiking & Treks</h4>
                    <p>Peaks, viewpoints & trails</p>
                </div>
            </div>
            <div class="exp-item">
                <div class="exp-icon"><i class="fas fa-house-user"></i></div>
                <div>
                    <h4>Village Experiences</h4>
                    <p>Stay with locals & live the culture</p>
                </div>
            </div>
            <div class="exp-item">
                <div class="exp-icon"><i class="fas fa-camera"></i></div>
                <div>
                    <h4>Photography Tours</h4>
                    <p>Capture Sri Lanka’s best moments</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TRAVELER STORIES -->
<section class="section-padding home-section home-stories scroll-reveal">
    <div class="container">
        <div class="home-stories-header">
            <div>
                <span class="eyebrow">TRAVELER STORIES</span>
                <h2 class="section-title">Loved by Travelers<br>Around the World</h2>
            </div>
            <a href="experiences.php" class="btn btn-outline-dark">View All Reviews</a>
        </div>

        <div class="home-stories-carousel">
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
            $homeStoryCount = count($homeExperiences ?? []);
            ?>

            <div class="featured-slider home-stories-slider" data-featured-slider>
                <?php foreach (($homeExperiences ?? []) as $featuredExperience):
                    $featurePhotos = $getValidExperiencePhotos($featuredExperience);
                    $featureCover = $featurePhotos[0] ?? '';
                    $date = $featuredExperience['trip_date'] ?: ($featuredExperience['published_at'] ?? $featuredExperience['created_at'] ?? '');
                ?>
                <article class="featured-story home-featured-story">
                    <div class="featured-story__media">
                        <?php if ($featureCover): ?>
                            <img src="<?= $e($featureCover) ?>?v=10" alt="<?= $e($featuredExperience['title']) ?>" loading="eager" decoding="async">
                        <?php else: ?>
                            <div class="featured-fallback"><i class="fas fa-compass"></i><span><?= $e($featuredExperience['destination'] ?? 'Sri Lanka') ?></span></div>
                        <?php endif; ?>
                    </div>
                    <div class="featured-story__copy">
                        <span class="story-category"><?= $e($featuredExperience['destination'] ?? 'Sri Lanka') ?> · <?= $e($featuredExperience['trip_type'] ?? 'Traveler') ?></span>
                        <div class="featured-rating">
                            <span><?= str_repeat('★', max(1, min(5, (int)$featuredExperience['rating']))) ?></span> <?= number_format((float)$featuredExperience['rating'], 1) ?>
                        </div>
                        <h3><?= $e($featuredExperience['title']) ?></h3>
                        <blockquote>“<?= $e($featuredExperience['highlight'] ?: mb_substr((string)$featuredExperience['story'], 0, 180)) ?><?= mb_strlen((string)$featuredExperience['story']) > 180 ? '…' : '' ?>”</blockquote>
                        <div class="featured-traveler">
                            <span class="traveler-avatar"><?= $e($initials($featuredExperience['full_name'])) ?></span>
                            <span>
                                <strong><?= $e($featuredExperience['full_name']) ?></strong>
                                <small><?= $e($featuredExperience['country']) ?><?= $date ? ' · ' . $e(date('M Y', strtotime($date))) : '' ?></small>
                            </span>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>

            <?php if ($homeStoryCount > 1): ?>
            <div class="home-stories-nav">
                <button type="button" class="home-stories-arrow" data-stories-prev aria-label="Previous story"><i class="fas fa-chevron-left"></i></button>
                <div class="featured-slider-dots home-stories-dots">
                    <?php foreach (($homeExperiences ?? []) as $index => $exp): ?>
                    <span class="<?= $index === 0 ? 'is-active' : '' ?>" data-featured-dot="<?= $index ?>" aria-label="Go to slide <?= $index + 1 ?>"></span>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="home-stories-arrow" data-stories-next aria-label="Next story"><i class="fas fa-chevron-right"></i></button>
            </div>
            <?php endif; ?>

            <script src="assets/js/experiences.js?v=<?= @filemtime(__DIR__.'/../assets/js/experiences.js') ?: 1 ?>" defer></script>
            <script>
            document.addEventListener('DOMContentLoaded', function () {
                var slider = document.querySelector('.home-stories-slider[data-featured-slider]');
                if (!slider) return;
                var dots = Array.prototype.slice.call(document.querySelectorAll('.home-stories-dots [data-featured-dot]'));
                var prev = document.querySelector('[data-stories-prev]');
                var next = document.querySelector('[data-stories-next]');
                if (!dots.length) return;

                function slideWidth() {
                    return slider.clientWidth + 20;
                }
                function goTo(index) {
                    var i = (index + dots.length) % dots.length;
                    slider.scrollTo({ left: i * slideWidth(), behavior: 'smooth' });
                }
                function currentIndex() {
                    return Math.round(slider.scrollLeft / slideWidth());
                }
                prev && prev.addEventListener('click', function () { goTo(currentIndex() - 1); });
                next && next.addEventListener('click', function () { goTo(currentIndex() + 1); });
            });
            </script>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if ('IntersectionObserver' in window) {
        var revealObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        document.querySelectorAll('.page-home .scroll-reveal').forEach(function(el) {
            revealObserver.observe(el);
        });
    } else {
        document.querySelectorAll('.page-home .scroll-reveal').forEach(function(el) {
            el.classList.add('is-visible');
        });
    }
});
</script>


<?php include_once __DIR__ . '/partials/footer.php'; ?>
