<?php
$body_class = 'page-info';
$page_title = 'Sitemap - Vandila Tours';
$extra_css = ['assets/css/info-pages.css'];
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$heroImage = file_exists(__DIR__ . '/../assets/images/gallery/gal-mirissa.webp')
    ? 'assets/images/gallery/gal-mirissa.webp'
    : 'assets/images/home.webp';

$sitemap = [
    [
        'title' => 'Explore',
        'links' => [
            ['Home', 'index.php'],
            ['Tours', 'tours.php'],
            ['Destinations', 'destinations.php'],
            ['Experiences', 'experiences.php'],
            ['Gallery', 'gallery.php'],
            ['Customize Tour', 'customize-tour.php'],
        ],
    ],
    [
        'title' => 'Company',
        'links' => [
            ['About Us', 'about.php'],
            ['Contact', 'contact.php'],
            ['Travel Guide', 'travel-guide.php'],
            ['FAQs', 'faqs.php'],
        ],
    ],
    [
        'title' => 'Policies',
        'links' => [
            ['Terms & Conditions', 'terms.php'],
            ['Privacy Policy', 'privacy.php'],
            ['Sitemap', 'sitemap.php'],
        ],
    ],
];

include_once __DIR__ . '/partials/header.php';
?>

<main>
    <section class="info-hero is-ready">
        <div class="info-hero-bg" style="background-image:url('<?= $e($heroImage) ?>');"></div>
        <div class="info-hero-overlay"></div>
        <div class="info-hero-glow" aria-hidden="true"></div>
        <div class="container info-hero-content">
            <span class="info-hero-kicker info-anim" data-anim="fade-up">Vandila Tours</span>
            <h1 class="info-anim" data-anim="fade-up" data-delay="80">Sitemap</h1>
            <div class="info-gold-line info-anim" data-anim="line" data-delay="140"></div>
            <p class="info-anim" data-anim="fade-up" data-delay="180">A simple map of our public pages so you can find tours, destinations, and company information quickly.</p>
        </div>
        <div class="info-hero-scroll" aria-hidden="true"><span></span></div>
    </section>

    <section class="info-main">
        <div class="container">
            <div class="info-panel info-anim" data-anim="fade-up">
                <span class="info-eyebrow">Site overview</span>
                <h2>All Main Pages</h2>
                <div class="info-small-line"></div>
                <p class="lead">Use the links below to jump to any key section of the Vandila Tours website.</p>

                <div class="info-sitemap-grid">
                    <?php foreach ($sitemap as $i => $col): ?>
                        <div class="info-sitemap-col info-anim" data-anim="fade-up" data-delay="<?= (int)($i * 60) ?>">
                            <h3><?= $e($col['title']) ?></h3>
                            <div class="info-small-line"></div>
                            <ul>
                                <?php foreach ($col['links'] as $link): ?>
                                    <li>
                                        <a href="<?= $e($link[1]) ?>">
                                            <i class="fas fa-chevron-right" aria-hidden="true"></i>
                                            <?= $e($link[0]) ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="info-cta">
        <div class="container info-cta-inner info-anim" data-anim="fade-up">
            <span class="info-eyebrow light">Ready to explore?</span>
            <h2>Start With Our Tours</h2>
            <div class="info-gold-line" style="margin-left:auto;margin-right:auto;background:linear-gradient(90deg,#ebd197,rgba(235,209,151,0.2));"></div>
            <p>Discover curated journeys across Sri Lanka — or tell us what you want and we will build it with you.</p>
            <div class="info-cta-actions">
                <a href="tours.php" class="info-gold-btn">View Tours <i class="fas fa-arrow-right"></i></a>
                <a href="contact.php" class="info-outline-btn">Contact Us</a>
            </div>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var items = Array.prototype.slice.call(document.querySelectorAll('.page-info .info-anim'));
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
    document.querySelectorAll('.info-hero .info-anim').forEach(reveal);
});
</script>

<?php include_once __DIR__ . '/partials/footer.php'; ?>
