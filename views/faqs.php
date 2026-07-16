<?php
$body_class = 'page-info';
$page_title = 'FAQs - Vandila Tours';
$extra_css = ['assets/css/info-pages.css'];
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$heroImage = file_exists(__DIR__ . '/../assets/images/gallery/gal-train.webp')
    ? 'assets/images/gallery/gal-train.webp'
    : 'assets/images/home.webp';

$faqs = [
    [
        'q' => 'How do I book a tour with Vandila Tours?',
        'a' => 'Browse our tours online, request a custom itinerary, or contact us directly. Once we confirm availability and your preferred dates, we will send a clear proposal and booking instructions. A deposit is usually required to secure your trip.',
    ],
    [
        'q' => 'Can you create a fully custom itinerary?',
        'a' => 'Yes. Use our Customize Tour form or email us with your dates, group size, interests, and budget. Our planners will design a day-by-day journey with hotels, transfers, and experiences tailored to you.',
    ],
    [
        'q' => 'What is included in a typical tour price?',
        'a' => 'Most packages include accommodation, daily breakfast (and selected meals where stated), private transport with a driver-guide or chauffeur, entrance fees listed in the itinerary, and airport transfers. Flights to Sri Lanka, travel insurance, personal expenses, and optional activities are usually excluded unless noted.',
    ],
    [
        'q' => 'Do I need a visa for Sri Lanka?',
        'a' => 'Most nationalities require an Electronic Travel Authorization (ETA) or visa before arrival. We recommend checking the official Sri Lanka immigration website for your nationality and applying online ahead of travel. We can guide you through the process after booking.',
    ],
    [
        'q' => 'Is Sri Lanka safe for travellers?',
        'a' => 'Sri Lanka is generally welcoming and safe for visitors. As with any destination, use normal travel awareness, keep valuables secure, and follow local guidance. On our tours you travel with experienced local teams who know the routes and conditions well.',
    ],
    [
        'q' => 'What is the best time of year to visit?',
        'a' => 'It depends on the region. December to March is ideal for the west and south coasts and the Cultural Triangle. May to September often suits the east coast. The hill country stays cooler year-round. We plan routes around the seasons so you enjoy the best conditions for your dates.',
    ],
    [
        'q' => 'What is your cancellation and change policy?',
        'a' => 'Policies depend on the tour, hotels, and how far in advance changes are made. Full details appear in your booking confirmation and our Terms & Conditions. Please contact us as early as possible if you need to change dates — we will always try to help.',
    ],
    [
        'q' => 'Do you arrange hotel-only or transfer-only services?',
        'a' => 'Yes. Alongside full tours we can arrange selected hotels, private transfers, day trips, and add-on experiences. Tell us what you need and we will confirm options and rates.',
    ],
    [
        'q' => 'How can I pay?',
        'a' => 'We accept bank transfer and other payment methods confirmed at booking. Currency and installment options (if available) will be stated on your invoice. Never send payments to unofficial accounts — always use the details we provide in writing.',
    ],
    [
        'q' => 'How do I get in touch quickly?',
        'a' => 'Use the Contact page, WhatsApp, phone, or WeChat — whichever is easiest for you. Our team aims to respond promptly during business hours and as soon as possible outside them for urgent travel matters.',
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
            <h1 class="info-anim" data-anim="fade-up" data-delay="80">FAQs</h1>
            <div class="info-gold-line info-anim" data-anim="line" data-delay="140"></div>
            <p class="info-anim" data-anim="fade-up" data-delay="180">Quick answers about booking, visas, seasons, payments, and travelling with Vandila Tours.</p>
        </div>
        <div class="info-hero-scroll" aria-hidden="true"><span></span></div>
    </section>

    <section class="info-main">
        <div class="container">
            <div class="info-panel info-anim" data-anim="fade-up">
                <span class="info-eyebrow">Common questions</span>
                <h2>Frequently Asked Questions</h2>
                <div class="info-small-line"></div>
                <p class="lead">Cannot find what you need? Reach out — we are happy to help with anything specific to your trip.</p>

                <div class="info-faq-list">
                    <?php foreach ($faqs as $i => $faq): ?>
                        <details class="info-faq-item info-anim" data-anim="fade-up" data-delay="<?= (int)min(40 * $i, 200) ?>"<?= $i === 0 ? ' open' : '' ?>>
                            <summary><?= $e($faq['q']) ?></summary>
                            <div class="info-faq-body">
                                <p><?= $e($faq['a']) ?></p>
                            </div>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="info-cta">
        <div class="container info-cta-inner info-anim" data-anim="fade-up">
            <span class="info-eyebrow light">Still curious?</span>
            <h2>Ask Our Travel Team</h2>
            <div class="info-gold-line" style="margin-left:auto;margin-right:auto;background:linear-gradient(90deg,#ebd197,rgba(235,209,151,0.2));"></div>
            <p>Send us a message and we will get back with clear, friendly advice for your Sri Lanka plans.</p>
            <div class="info-cta-actions">
                <a href="contact.php" class="info-gold-btn">Contact Us <i class="fas fa-arrow-right"></i></a>
                <a href="tours.php" class="info-outline-btn">Browse Tours</a>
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
