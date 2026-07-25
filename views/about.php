<?php
$body_class = 'page-about';
$page_title = 'About Us - Vandila Tours';
$extra_css = ['assets/css/about.css'];
require_once __DIR__ . '/../helpers/BannerHelper.php';
$bannerData = BannerHelper::getBanner('about', 'Vandila Tours', 'About Us', 'We are a Sri Lanka based travel company passionate about sharing the beauty, culture and genuine hospitality of our island with the world.', 'assets/images/about/about-hero.webp');
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$breadcrumbLabel = trim(strip_tags((string)$bannerData['title'])) ?: 'About Us';

include_once __DIR__ . '/partials/header.php';
?>

<?php if ($bannerData['has_custom']) echo BannerHelper::renderBannerCSS('about', $bannerData); ?>
<section class="about-hero is-ready">
    <div class="about-hero-bg" style="background-image: url('<?= htmlspecialchars($bannerData['image_path']) ?>');"></div>
    <div class="about-hero-overlay"></div>
    <div class="about-hero-glow" aria-hidden="true"></div>
    <div class="container about-hero-container">
        <div class="about-hero-content">
            <span class="about-hero-kicker about-anim" data-anim="fade-up"><?= $bannerData['eyebrow'] ?></span>
            <h1 class="about-anim" data-anim="fade-up" data-delay="80"><?= $bannerData['title'] ?></h1>
            <div class="about-gold-line about-anim" data-anim="line" data-delay="160"></div>
            <nav class="about-breadcrumb about-anim" data-anim="fade-up" data-delay="180" aria-label="Breadcrumb">
                <a href="index.php">Home</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <span><?= $e($breadcrumbLabel) ?></span>
            </nav>
            <p class="about-anim" data-anim="fade-up" data-delay="220"><?= $bannerData['subtitle'] ?></p>
        </div>
    </div>
    <div class="about-hero-scroll" aria-hidden="true"><span></span></div>
</section>

<main class="about-main">
    <section class="about-story">
        <div class="container about-story-grid">
            <div class="about-story-copy about-anim" data-anim="fade-right">
                <span class="about-eyebrow">Our Story</span>
                <h2>Sharing Sri Lanka With the World</h2>
                <div class="about-small-line"></div>
                <p>Founded with a deep love for our island, Vandila Tours was born from the belief that travel is more than visiting places. It is about creating meaningful connections between people, culture and landscape.</p>
                <p>We design authentic journeys that go beyond the ordinary — helping guests discover Sri Lanka through local stories, warm hospitality, carefully chosen stays and smooth, comfortable travel every day of the trip.</p>
                <p>From first-time visitors to returning explorers, our team plans each itinerary with care so your time on the island feels personal, effortless and unforgettable.</p>
                <div class="about-story-actions">
                    <a href="tours.php" class="about-gold-btn">Discover Our Tours <i class="fas fa-arrow-right"></i></a>
                    <a href="customize-tour.php" class="about-ghost-btn">Plan a Custom Trip</a>
                </div>
            </div>
            <div class="about-story-media about-anim" data-anim="fade-left" data-delay="120">
                <div class="about-story-frame">
                    <img class="about-story-main" src="assets/images/about/about-culture.webp" alt="Sri Lanka heritage and culture" width="800" height="600" loading="lazy" decoding="async">
                </div>
                <img loading="lazy" decoding="async" class="about-story-float" src="assets/images/about/about-tea.webp" alt="Tea country landscapes">
                <span class="about-story-badge"><i class="fas fa-map-marked-alt"></i> Local-led journeys</span>
            </div>
        </div>
    </section>

    <section class="about-stats">
        <div class="container about-stats-grid about-anim" data-anim="scale-in">
            <article>
                <strong data-count="15" data-suffix="+">0</strong>
                <span>Years of local expertise</span>
            </article>
            <article>
                <strong data-count="2500" data-suffix="+">0</strong>
                <span>Happy travelers hosted</span>
            </article>
            <article>
                <strong data-count="120" data-suffix="+">0</strong>
                <span>Curated island experiences</span>
            </article>
            <article>
                <strong data-count="24" data-suffix="/7">0</strong>
                <span>On-trip guest support</span>
            </article>
        </div>
    </section>

    <section class="about-mission">
        <div class="container">
            <div class="about-centered-heading about-anim" data-anim="fade-up">
                <span class="about-eyebrow">What Guides Us</span>
                <h2>Our Mission &amp; Values</h2>
                <div class="about-small-line"></div>
                <p>To deliver unforgettable travel experiences while supporting local communities and preserving Sri Lanka's natural and cultural heritage.</p>
            </div>
            <div class="about-mission-grid">
                <article class="about-anim" data-anim="fade-up" data-delay="0">
                    <span class="mission-icon"><i class="far fa-heart"></i></span>
                    <h3>Authentic Experiences</h3>
                    <p>Real journeys that connect you with local culture, food, people and places.</p>
                </article>
                <article class="about-anim" data-anim="fade-up" data-delay="80">
                    <span class="mission-icon"><i class="fas fa-users"></i></span>
                    <h3>Guest Satisfaction</h3>
                    <p>We go the extra mile so every day of your trip feels thoughtful and well cared for.</p>
                </article>
                <article class="about-anim" data-anim="fade-up" data-delay="160">
                    <span class="mission-icon"><i class="fas fa-leaf"></i></span>
                    <h3>Responsible Travel</h3>
                    <p>We respect nature, wildlife and communities through more sustainable choices.</p>
                </article>
                <article class="about-anim" data-anim="fade-up" data-delay="240">
                    <span class="mission-icon"><i class="far fa-handshake"></i></span>
                    <h3>Local Partnership</h3>
                    <p>We work with trusted guides, hotels and makers to create positive local impact.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="about-believe">
        <div class="container about-believe-grid">
            <div class="about-believe-copy about-anim" data-anim="fade-right">
                <span class="about-eyebrow">How We Travel</span>
                <h2>Travel That Feels Personal, Safe &amp; Well Planned</h2>
                <div class="about-small-line"></div>
                <p>Every Vandila journey is shaped around your pace, interests and comfort. Whether you want wildlife, heritage, beaches, tea country or a mix of everything, we build the route with clear timing, quality stays and reliable transport.</p>
                <ul class="about-check-list">
                    <li><i class="fas fa-check"></i>Private and small-group options with local chauffeurs</li>
                    <li><i class="fas fa-check"></i>Handpicked hotels, boutique stays and vetted partners</li>
                    <li><i class="fas fa-check"></i>Transparent pricing with no hidden surprises</li>
                    <li><i class="fas fa-check"></i>Flexible changes when weather or mood shifts the plan</li>
                </ul>
            </div>
            <div class="about-believe-gallery about-anim" data-anim="fade-left" data-delay="100">
                <img loading="lazy" decoding="async" src="assets/images/about/about-local.webp" alt="Exploring Sri Lanka with a local guide">
                <img loading="lazy" decoding="async" src="assets/images/about/about-wildlife-local.webp" alt="Wildlife safari experience">
                <img loading="lazy" decoding="async" src="assets/images/about/about-beach.webp" alt="Coastal Sri Lanka">
                <img loading="lazy" decoding="async" src="assets/images/about/about-family.webp" alt="Family travel moments">
            </div>
        </div>
    </section>

    <section class="about-fleet">
        <div class="container">
            <div class="about-centered-heading about-anim" data-anim="fade-up">
                <span class="about-eyebrow">Travel in Comfort</span>
                <h2>Our Fleet</h2>
                <div class="about-small-line"></div>
                <p>Vandila Tours maintains a modern, well-kept vehicle range so your island journey stays comfortable, safe and flexible — from private couples to family groups and larger parties.</p>
            </div>

            <div class="about-fleet-grid">
                <article class="fleet-card about-anim" data-anim="fade-up" data-delay="0">
                    <div class="fleet-card-media">
                        <img loading="lazy" decoding="async" src="assets/images/about/fleet-car.webp" alt="Luxury sedan for private transfers">
                    </div>
                    <div class="fleet-card-body">
                        <h3>Luxury Sedan</h3>
                        <p>Ideal for airport transfers, couples and executive travel with smooth highway comfort.</p>
                        <span class="fleet-meta"><i class="fas fa-user-friends"></i> 1–3 guests</span>
                    </div>
                </article>

                <article class="fleet-card about-anim" data-anim="fade-up" data-delay="70">
                    <div class="fleet-card-media">
                        <img loading="lazy" decoding="async" src="assets/images/about/fleet-suv.webp" alt="Comfort SUV for island touring">
                    </div>
                    <div class="fleet-card-body">
                        <h3>Comfort SUV</h3>
                        <p>Spacious touring for families and friends with room for luggage across longer routes.</p>
                        <span class="fleet-meta"><i class="fas fa-user-friends"></i> 2–5 guests</span>
                    </div>
                </article>

                <article class="fleet-card about-anim" data-anim="fade-up" data-delay="140">
                    <div class="fleet-card-media">
                        <img loading="lazy" decoding="async" src="assets/images/about/fleet-offroad.webp" alt="Adventure 4x4 for scenic routes">
                    </div>
                    <div class="fleet-card-body">
                        <h3>Adventure 4x4</h3>
                        <p>Built for hill country, remote tracks and scenic routes where road conditions change.</p>
                        <span class="fleet-meta"><i class="fas fa-user-friends"></i> 2–6 guests</span>
                    </div>
                </article>

                <article class="fleet-card about-anim" data-anim="fade-up" data-delay="0">
                    <div class="fleet-card-media">
                        <img loading="lazy" decoding="async" src="assets/images/about/fleet-van.webp" alt="Passenger van for group travel">
                    </div>
                    <div class="fleet-card-body">
                        <h3>Passenger Van</h3>
                        <p>Reliable day-to-day transport for families and small groups exploring multiple regions.</p>
                        <span class="fleet-meta"><i class="fas fa-user-friends"></i> 4–8 guests</span>
                    </div>
                </article>

                <article class="fleet-card about-anim" data-anim="fade-up" data-delay="70">
                    <div class="fleet-card-media">
                        <img loading="lazy" decoding="async" src="assets/images/about/fleet-minivan.webp" alt="Scenic minivan for flexible trips">
                    </div>
                    <div class="fleet-card-body">
                        <h3>Scenic Minivan</h3>
                        <p>Flexible mid-size option for mixed itineraries with easy boarding and city-to-coast comfort.</p>
                        <span class="fleet-meta"><i class="fas fa-user-friends"></i> 4–7 guests</span>
                    </div>
                </article>

                <article class="fleet-card about-anim" data-anim="fade-up" data-delay="140">
                    <div class="fleet-card-media">
                        <img loading="lazy" decoding="async" src="assets/images/about/fleet-bus.webp" alt="Group coach for large parties">
                    </div>
                    <div class="fleet-card-body">
                        <h3>Group Coach</h3>
                        <p>High-capacity comfort for larger parties, incentive groups and multi-stop island tours.</p>
                        <span class="fleet-meta"><i class="fas fa-user-friends"></i> 12+ guests</span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="about-why">
        <div class="container about-why-grid">
            <div class="about-collage about-anim" data-anim="fade-right">
                <img loading="lazy" decoding="async" class="collage-large" src="assets/images/about/about-temple.webp" alt="Cultural landmarks of Sri Lanka">
                <img loading="lazy" decoding="async" class="collage-small top" src="assets/images/about/about-roadtrip.webp" alt="Scenic road travel">
                <img loading="lazy" decoding="async" class="collage-small bottom" src="assets/images/about/about-promise.webp" alt="Memorable travel moments">
            </div>
            <div class="about-why-copy about-anim" data-anim="fade-left" data-delay="100">
                <span class="about-eyebrow">Why Travel With Us</span>
                <h2>More Than a Trip — A Memory for Life</h2>
                <div class="about-small-line"></div>
                <ul class="about-check-list">
                    <li><i class="fas fa-check"></i>Expert local team with deep destination knowledge</li>
                    <li><i class="fas fa-check"></i>Handpicked tours crafted with care and passion</li>
                    <li><i class="fas fa-check"></i>Comfortable transport and quality accommodation</li>
                    <li><i class="fas fa-check"></i>24/7 support throughout your journey</li>
                    <li><i class="fas fa-check"></i>Flexible itineraries tailored to your interests</li>
                    <li><i class="fas fa-check"></i>Honest advice — what to do, and what to skip</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="about-process">
        <div class="container">
            <div class="about-centered-heading about-anim" data-anim="fade-up">
                <span class="about-eyebrow">Simple &amp; Clear</span>
                <h2>How Your Journey Comes Together</h2>
                <div class="about-small-line"></div>
                <p>From the first conversation to your farewell transfer, we keep planning clear, personal and easy to follow.</p>
            </div>
            <div class="about-process-grid">
                <article class="about-anim" data-anim="fade-up" data-delay="0">
                    <span class="process-step">01</span>
                    <h3>Share Your Ideas</h3>
                    <p>Tell us your dates, style, budget and must-see places — or ask us to suggest a route.</p>
                </article>
                <article class="about-anim" data-anim="fade-up" data-delay="90">
                    <span class="process-step">02</span>
                    <h3>We Shape the Plan</h3>
                    <p>Our team builds a clear itinerary with stays, experiences, transport and timing that fits you.</p>
                </article>
                <article class="about-anim" data-anim="fade-up" data-delay="180">
                    <span class="process-step">03</span>
                    <h3>Confirm With Confidence</h3>
                    <p>Review the details, refine anything you like, then lock in with transparent inclusions.</p>
                </article>
                <article class="about-anim" data-anim="fade-up" data-delay="270">
                    <span class="process-step">04</span>
                    <h3>Travel With Care</h3>
                    <p>Meet your chauffeur-guide, enjoy the island, and stay supported every step of the way.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="about-promise">
        <div class="container about-promise-inner about-anim" data-anim="scale-in">
            <div class="about-promise-copy">
                <span class="about-eyebrow">Our Promise</span>
                <h2>Island hospitality you can feel</h2>
                <p>Warm welcomes, thoughtful planning and reliable support — so you can focus on the moments that matter: sunrise viewpoints, quiet temples, wildlife encounters and long coastal evenings.</p>
                <div class="about-story-actions">
                    <a href="contact.php" class="about-gold-btn">Talk to Our Team <i class="fas fa-arrow-right"></i></a>
                    <a href="experiences.php" class="about-ghost-btn light">Browse Experiences</a>
                </div>
            </div>
            <div class="about-promise-media">
                <img loading="lazy" decoding="async" src="assets/images/about/about-travelers.webp" alt="Travelers exploring with Vandila Tours">
            </div>
        </div>
    </section>
</main>

<section class="about-cta">
    <div class="container about-cta-inner about-anim" data-anim="fade-up">
        <div>
            <h2>Let's Create Your Sri Lanka Story</h2>
            <p>Ready when you are — share a few details and we'll craft a journey around you.</p>
        </div>
        <a href="customize-tour.php" class="about-gold-btn">Start Planning <i class="fas fa-arrow-right"></i></a>
    </div>
</section>

<script>
(function () {
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var items = Array.prototype.slice.call(document.querySelectorAll('.page-about .about-anim'));

    function reveal(el) {
        var delay = parseInt(el.getAttribute('data-delay') || '0', 10);
        window.setTimeout(function () {
            el.classList.add('is-in');
        }, reduced ? 0 : delay);
    }

    function animateCount(el) {
        if (el.dataset.counted === '1') return;
        el.dataset.counted = '1';
        var target = parseInt(el.getAttribute('data-count') || '0', 10);
        var suffix = el.getAttribute('data-suffix') || '';
        if (reduced) {
            el.textContent = target.toLocaleString() + suffix;
            return;
        }
        var start = null;
        var duration = 1400;
        function frame(ts) {
            if (!start) start = ts;
            var p = Math.min(1, (ts - start) / duration);
            var eased = 1 - Math.pow(1 - p, 3);
            var value = Math.round(target * eased);
            el.textContent = value.toLocaleString() + suffix;
            if (p < 1) requestAnimationFrame(frame);
        }
        requestAnimationFrame(frame);
    }

    if (!('IntersectionObserver' in window) || reduced) {
        items.forEach(function (el) {
            el.classList.add('is-in');
            el.querySelectorAll('[data-count]').forEach(animateCount);
        });
        document.querySelectorAll('.page-about [data-count]').forEach(animateCount);
        return;
    }

    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            reveal(entry.target);
            entry.target.querySelectorAll('[data-count]').forEach(animateCount);
            if (entry.target.hasAttribute('data-count')) animateCount(entry.target);
            io.unobserve(entry.target);
        });
    }, { threshold: 0.16, rootMargin: '0px 0px -40px 0px' });

    items.forEach(function (el) { io.observe(el); });

    // Hero items are above fold — kick them in immediately
    document.querySelectorAll('.about-hero .about-anim').forEach(reveal);
})();
</script>

<?php include_once __DIR__ . '/partials/footer.php'; ?>
