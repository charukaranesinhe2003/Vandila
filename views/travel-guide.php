<?php
$body_class = 'page-info';
$page_title = 'Travel Guide - Vandila Tours';
$extra_css = ['assets/css/info-pages.css'];
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$heroImage = file_exists(__DIR__ . '/../assets/images/gallery/gal-sigiriya.webp')
    ? 'assets/images/gallery/gal-sigiriya.webp'
    : 'assets/images/home.webp';
include_once __DIR__ . '/partials/header.php';
?>

<main>
    <section class="info-hero is-ready">
        <div class="info-hero-bg" style="background-image:url('<?= $e($heroImage) ?>');"></div>
        <div class="info-hero-overlay"></div>
        <div class="info-hero-glow" aria-hidden="true"></div>
        <div class="container info-hero-content">
            <span class="info-hero-kicker info-anim" data-anim="fade-up">Vandila Tours</span>
            <h1 class="info-anim" data-anim="fade-up" data-delay="80">Travel Guide</h1>
            <div class="info-gold-line info-anim" data-anim="line" data-delay="140"></div>
            <p class="info-anim" data-anim="fade-up" data-delay="180">Practical tips to help you prepare for Sri Lanka — from the best season to visit to local etiquette and what to pack.</p>
        </div>
        <div class="info-hero-scroll" aria-hidden="true"><span></span></div>
    </section>

    <section class="info-main">
        <div class="container">
            <div class="info-panel info-anim" data-anim="fade-up">
                <span class="info-eyebrow">Plan with confidence</span>
                <h2>Essential Sri Lanka Tips</h2>
                <div class="info-small-line"></div>
                <p class="lead">Whether you are joining a guided tour or building a custom itinerary with us, these essentials will make your journey smoother from day one.</p>

                <div class="info-guide-grid">
                    <article class="info-guide-card info-anim" data-anim="fade-up">
                        <div class="info-guide-icon" aria-hidden="true"><i class="fas fa-cloud-sun"></i></div>
                        <h3>Best Time to Visit</h3>
                        <p>Sri Lanka has two monsoons, so you can often find good weather somewhere on the island year-round.</p>
                        <ul>
                            <li><strong>Dec–Mar:</strong> Best for the west &amp; south coasts and the Cultural Triangle</li>
                            <li><strong>May–Sep:</strong> Best for the east coast and Trincomalee</li>
                            <li>Hill country stays pleasant most of the year with cooler evenings</li>
                        </ul>
                    </article>

                    <article class="info-guide-card info-anim" data-anim="fade-up" data-delay="60">
                        <div class="info-guide-icon" aria-hidden="true"><i class="fas fa-passport"></i></div>
                        <h3>Visas &amp; Entry</h3>
                        <p>Most visitors need an Electronic Travel Authorization (ETA) or visa before arrival.</p>
                        <ul>
                            <li>Apply online before you travel via the official immigration portal</li>
                            <li>Passports should be valid for at least six months</li>
                            <li>Keep digital and paper copies of your ETA confirmation</li>
                        </ul>
                    </article>

                    <article class="info-guide-card info-anim" data-anim="fade-up" data-delay="80">
                        <div class="info-guide-icon" aria-hidden="true"><i class="fas fa-car"></i></div>
                        <h3>Getting Around</h3>
                        <p>Private transfers and chauffeurs are the most comfortable way to cover longer distances.</p>
                        <ul>
                            <li>Our tours include air-conditioned vehicles and experienced drivers</li>
                            <li>Trains are scenic for selected routes (e.g. Kandy to Ella)</li>
                            <li>Domestic flights can save time between Colombo and the south or east</li>
                        </ul>
                    </article>

                    <article class="info-guide-card info-anim" data-anim="fade-up" data-delay="100">
                        <div class="info-guide-icon" aria-hidden="true"><i class="fas fa-money-bill-wave"></i></div>
                        <h3>Money &amp; Payments</h3>
                        <p>The local currency is the Sri Lankan Rupee (LKR). Cards are widely accepted in cities and hotels.</p>
                        <ul>
                            <li>Carry some cash for markets, tips, and rural stops</li>
                            <li>ATMs are common in major towns</li>
                            <li>Inform your bank before international travel</li>
                        </ul>
                    </article>

                    <article class="info-guide-card info-anim" data-anim="fade-up" data-delay="120">
                        <div class="info-guide-icon" aria-hidden="true"><i class="fas fa-suitcase-rolling"></i></div>
                        <h3>What to Pack</h3>
                        <p>Pack light, breathable clothing and a few smart pieces for temples and nicer dinners.</p>
                        <ul>
                            <li>Light cottons, a light jacket for hill country, and comfortable walking shoes</li>
                            <li>Shoulders and knees covered for religious sites</li>
                            <li>Reef-safe sunscreen, insect repellent, and a reusable water bottle</li>
                        </ul>
                    </article>

                    <article class="info-guide-card info-anim" data-anim="fade-up" data-delay="140">
                        <div class="info-guide-icon" aria-hidden="true"><i class="fas fa-hands-praying"></i></div>
                        <h3>Culture &amp; Etiquette</h3>
                        <p>Sri Lankans are warm and welcoming. A little cultural awareness goes a long way.</p>
                        <ul>
                            <li>Remove shoes and hats before entering temples</li>
                            <li>Ask before photographing people or sacred rituals</li>
                            <li>Use your right hand when giving or receiving items</li>
                        </ul>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="info-cta">
        <div class="container info-cta-inner info-anim" data-anim="fade-up">
            <span class="info-eyebrow light">Need a personal plan?</span>
            <h2>Let Us Shape Your Itinerary</h2>
            <div class="info-gold-line" style="margin-left:auto;margin-right:auto;background:linear-gradient(90deg,#ebd197,rgba(235,209,151,0.2));"></div>
            <p>Tell us your dates, interests, and pace — our local team will craft a journey that fits you.</p>
            <div class="info-cta-actions">
                <a href="customize-tour.php" class="info-gold-btn">Customize a Tour <i class="fas fa-arrow-right"></i></a>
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
