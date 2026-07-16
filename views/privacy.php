<?php
$body_class = 'page-info';
$page_title = 'Privacy Policy - Vandila Tours';
$extra_css = ['assets/css/info-pages.css'];
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$heroImage = file_exists(__DIR__ . '/../assets/images/gallery/gal-safari.webp')
    ? 'assets/images/gallery/gal-safari.webp'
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
            <h1 class="info-anim" data-anim="fade-up" data-delay="80">Privacy Policy</h1>
            <div class="info-gold-line info-anim" data-anim="line" data-delay="140"></div>
            <p class="info-anim" data-anim="fade-up" data-delay="180">How we collect, use, and protect your personal information when you use Vandila Tours.</p>
        </div>
        <div class="info-hero-scroll" aria-hidden="true"><span></span></div>
    </section>

    <section class="info-main">
        <div class="container">
            <div class="info-panel info-anim" data-anim="fade-up">
                <span class="info-updated"><i class="far fa-calendar-alt"></i> Last updated: July 2026</span>
                <h2>Your Privacy Matters</h2>
                <div class="info-small-line"></div>
                <p class="lead">Vandila Tours respects your privacy. This policy explains what data we collect, why we use it, and the choices you have.</p>

                <div class="info-legal">
                    <section>
                        <h3>1. Information We Collect</h3>
                        <ul>
                            <li><strong>Contact details:</strong> name, email, phone number, and message content when you use our forms or communicate with us</li>
                            <li><strong>Booking details:</strong> travel dates, preferences, passport information where required for reservations, and payment-related records</li>
                            <li><strong>Account data:</strong> if you register, login details and profile information you provide</li>
                            <li><strong>Technical data:</strong> IP address, browser type, and basic usage data that help us secure and improve the website</li>
                        </ul>
                    </section>

                    <section>
                        <h3>2. How We Use Your Information</h3>
                        <ul>
                            <li>To respond to enquiries and provide travel quotations</li>
                            <li>To process bookings, payments, and trip arrangements with hotels and other suppliers</li>
                            <li>To send booking updates and, where you opt in, newsletters or offers</li>
                            <li>To improve our website, services, and customer support</li>
                            <li>To meet legal and regulatory obligations</li>
                        </ul>
                    </section>

                    <section>
                        <h3>3. Sharing Your Information</h3>
                        <p>We share personal data only when needed to deliver your trip or run our business — for example with hotels, transport providers, payment processors, and trusted service partners. We do not sell your personal information.</p>
                    </section>

                    <section>
                        <h3>4. Cookies &amp; Similar Technologies</h3>
                        <p>Our website may use cookies or similar tools for essential functionality, security, and analytics. You can control cookies through your browser settings; disabling some cookies may affect site features.</p>
                    </section>

                    <section>
                        <h3>5. Data Retention</h3>
                        <p>We keep personal data only as long as needed for the purposes described above, including booking records and legal or accounting requirements, after which it is deleted or anonymised where practicable.</p>
                    </section>

                    <section>
                        <h3>6. Security</h3>
                        <p>We take reasonable technical and organisational measures to protect your information. No online transmission is completely secure; please use strong passwords and keep your login details confidential.</p>
                    </section>

                    <section>
                        <h3>7. Your Rights</h3>
                        <p>Depending on applicable law, you may request access to, correction of, or deletion of your personal data, or object to certain processing. To make a request, please <a href="contact.php">contact us</a>. We may need to verify your identity before responding.</p>
                    </section>

                    <section>
                        <h3>8. Children</h3>
                        <p>Our services are not directed at children under 16 without parental involvement. If you believe we have collected data from a child inappropriately, please contact us so we can take appropriate action.</p>
                    </section>

                    <section>
                        <h3>9. Policy Updates</h3>
                        <p>We may update this Privacy Policy from time to time. The “Last updated” date at the top of this page will change when we do. Continued use of our website after updates constitutes acceptance of the revised policy where permitted by law.</p>
                    </section>

                    <section>
                        <h3>10. Contact</h3>
                        <p>For privacy questions or requests, reach us via our <a href="contact.php">Contact</a> page. We aim to respond promptly.</p>
                    </section>
                </div>
            </div>
        </div>
    </section>

    <section class="info-cta">
        <div class="container info-cta-inner info-anim" data-anim="fade-up">
            <span class="info-eyebrow light">Need help?</span>
            <h2>Talk to Our Team</h2>
            <div class="info-gold-line" style="margin-left:auto;margin-right:auto;background:linear-gradient(90deg,#ebd197,rgba(235,209,151,0.2));"></div>
            <p>Questions about your data or a booking? We are happy to help.</p>
            <div class="info-cta-actions">
                <a href="contact.php" class="info-gold-btn">Contact Us <i class="fas fa-arrow-right"></i></a>
                <a href="terms.php" class="info-outline-btn">Terms &amp; Conditions</a>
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
