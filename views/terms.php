<?php
$body_class = 'page-info';
$page_title = 'Terms & Conditions - Vandila Tours';
$extra_css = ['assets/css/info-pages.css'];
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$heroImage = file_exists(__DIR__ . '/../assets/images/gallery/gal-galle.webp')
    ? 'assets/images/gallery/gal-galle.webp'
    : 'assets/images/home.webp';
require_once __DIR__ . '/../helpers/BannerHelper.php';
$bannerData = BannerHelper::getBanner('terms', 'Vandila Tours', 'Terms & Conditions', 'Please read these terms carefully before booking. They form the basis of your agreement with Vandila Tours.', $heroImage);
$heroImage = $bannerData['image_path'];
include_once __DIR__ . '/partials/header.php';
?>

<main>
    <?php if ($bannerData['has_custom']) echo BannerHelper::renderBannerCSS('terms', $bannerData, '.info-hero-bg'); ?>
    <section class="info-hero is-ready">
        <div class="info-hero-bg" style="background-image:url('<?= $e($heroImage) ?>');"></div>
        <div class="info-hero-overlay"></div>
        <div class="info-hero-glow" aria-hidden="true"></div>
        <div class="container info-hero-content">
            <span class="info-hero-kicker info-anim" data-anim="fade-up"><?= $e($bannerData['eyebrow']) ?></span>
            <h1 class="info-anim" data-anim="fade-up" data-delay="80"><?= $bannerData['title'] ?></h1>
            <div class="info-gold-line info-anim" data-anim="line" data-delay="140"></div>
            <p class="info-anim" data-anim="fade-up" data-delay="180"><?= $bannerData['subtitle'] ?></p>
        </div>
        <div class="info-hero-scroll" aria-hidden="true"><span></span></div>
    </section>

    <section class="info-main">
        <div class="container">
            <div class="info-panel info-anim" data-anim="fade-up">
                <span class="info-updated"><i class="far fa-calendar-alt"></i> Last updated: July 2026</span>
                <h2>Booking Terms</h2>
                <div class="info-small-line"></div>
                <p class="lead">By confirming a booking with Vandila Tours you agree to the following terms. Your booking confirmation and invoice may include additional trip-specific conditions.</p>

                <div class="info-legal">
                    <section>
                        <h3>1. Definitions</h3>
                        <p>“Vandila Tours”, “we”, “us”, and “our” refer to Vandila Tours. “You” and “your” refer to the person making the booking and all travellers named on it. “Services” means tours, transfers, accommodation arrangements, and related travel services we provide or organise.</p>
                    </section>

                    <section>
                        <h3>2. Bookings &amp; Confirmation</h3>
                        <p>A booking is confirmed only when we issue a written confirmation and the required deposit or payment has been received. Please check all names, dates, and services carefully and notify us of any errors immediately.</p>
                    </section>

                    <section>
                        <h3>3. Prices &amp; Payments</h3>
                        <ul>
                            <li>Prices are quoted in the currency shown on your proposal or invoice and may change until booking is confirmed.</li>
                            <li>A deposit is typically required to reserve services; the balance is due by the date stated on your invoice.</li>
                            <li>Failure to pay on time may result in cancellation of reserved services.</li>
                        </ul>
                    </section>

                    <section>
                        <h3>4. Changes by You</h3>
                        <p>We will try to accommodate reasonable changes after confirmation. Hotel, transport, and activity changes may incur supplier fees, fare differences, and an administration charge. Changes are subject to availability.</p>
                    </section>

                    <section>
                        <h3>5. Cancellations by You</h3>
                        <p>Cancellation charges depend on how close the departure date is and the policies of hotels and other suppliers. Specific terms will be stated in your confirmation. Unused services after departure are generally non-refundable.</p>
                    </section>

                    <section>
                        <h3>6. Changes or Cancellations by Us</h3>
                        <p>We may need to alter itineraries due to weather, road conditions, safety, supplier issues, or events beyond our control. Where a significant change is required before departure, we will offer suitable alternatives or a refund of affected unused services where reasonably possible.</p>
                    </section>

                    <section>
                        <h3>7. Travel Documents &amp; Insurance</h3>
                        <ul>
                            <li>You are responsible for valid passports, visas, vaccinations, and entry requirements.</li>
                            <li>We strongly recommend comprehensive travel insurance covering cancellation, medical expenses, and personal belongings.</li>
                        </ul>
                    </section>

                    <section>
                        <h3>8. Health, Conduct &amp; Safety</h3>
                        <p>Please inform us of any medical conditions or accessibility needs before travel. We reserve the right to refuse or discontinue services if a traveller’s conduct endangers safety or significantly disrupts others, without refund for unused portions in serious cases.</p>
                    </section>

                    <section>
                        <h3>9. Liability</h3>
                        <p>We take reasonable care in selecting suppliers. We are not liable for losses arising from circumstances outside our reasonable control, including but not limited to natural events, strikes, government actions, or supplier insolvency. Nothing in these terms excludes liability that cannot be excluded by applicable law.</p>
                    </section>

                    <section>
                        <h3>10. Complaints</h3>
                        <p>If something is not as expected during your trip, please tell your guide or contact us immediately so we can help. Written complaints after travel should be sent as soon as possible to <a href="contact.php">our contact team</a>.</p>
                    </section>

                    <section>
                        <h3>11. Governing Law</h3>
                        <p>These terms are governed by the laws of Sri Lanka. Disputes shall be subject to the courts of Sri Lanka, unless mandatory consumer protections in your country of residence require otherwise.</p>
                    </section>
                </div>
            </div>
        </div>
    </section>

    <section class="info-cta">
        <div class="container info-cta-inner info-anim" data-anim="fade-up">
            <span class="info-eyebrow light">Questions about a booking?</span>
            <h2>We Are Here to Clarify</h2>
            <div class="info-gold-line" style="margin-left:auto;margin-right:auto;background:linear-gradient(90deg,#ebd197,rgba(235,209,151,0.2));"></div>
            <p>Contact us before you book if anything in these terms is unclear — we are happy to explain how they apply to your trip.</p>
            <div class="info-cta-actions">
                <a href="contact.php" class="info-gold-btn">Contact Us <i class="fas fa-arrow-right"></i></a>
                <a href="privacy.php" class="info-outline-btn">Privacy Policy</a>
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
