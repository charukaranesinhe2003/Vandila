<?php
$body_class = 'page-contact';
$page_title = 'Contact Us - Vandila Tours';
$extra_css = ['assets/css/contact.css'];
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$defaultImage = file_exists(__DIR__ . '/../assets/images/gallery/gal-galle.webp')
    ? 'assets/images/gallery/gal-galle.webp'
    : 'assets/images/contact-lighthouse-hero.webp';

require_once __DIR__ . '/../helpers/BannerHelper.php';
$bannerData = BannerHelper::getBanner('contact', 'Vandila Tours', 'Contact Us', 'We would love to hear from you. Our local team is ready to help plan your perfect Sri Lanka adventure.', $defaultImage);
$heroImage = $bannerData['image_path'];

include_once __DIR__ . '/partials/header.php';
?>

<?php if ($bannerData['has_custom']) echo BannerHelper::renderBannerCSS('contact', $bannerData, '.contact-hero-bg'); ?>
<main>
    <section class="contact-hero is-ready">
        <div class="contact-hero-bg" style="background-image:url('<?= $e($heroImage) ?>');"></div>
        <div class="contact-hero-overlay"></div>
        <div class="contact-hero-glow" aria-hidden="true"></div>
        <div class="container contact-hero-content">
            <span class="contact-hero-kicker contact-anim" data-anim="fade-up"><?= $bannerData['eyebrow'] ?></span>
            <h1 class="contact-anim" data-anim="fade-up" data-delay="80"><?= $bannerData['title'] ?></h1>
            <div class="contact-gold-line contact-anim" data-anim="line" data-delay="140"></div>
            <p class="contact-anim" data-anim="fade-up" data-delay="180"><?= $bannerData['subtitle'] ?></p>
            <div class="contact-hero-features contact-anim" data-anim="fade-up" data-delay="240">
                <span><i class="far fa-clock"></i> Open 24/7</span>
                <span><i class="fas fa-headset"></i> Quick response</span>
                <span><i class="far fa-heart"></i> Friendly experts</span>
            </div>
        </div>
        <div class="contact-hero-scroll" aria-hidden="true"><span></span></div>
    </section>

    <section class="contact-main" id="get-in-touch">
        <div class="container contact-layout">
            <div class="contact-form-panel contact-anim" data-anim="fade-up">
                <span class="contact-eyebrow">Get in touch</span>
                <h2>Send Us a Message</h2>
                <div class="contact-small-line"></div>
                <p>Have a question, need travel advice, or want to customize your tour? Tell us a little about your plans and we will get back to you soon.</p>

                <?php if (!empty($success)): ?>
                    <div class="contact-alert success" role="status"><i class="fas fa-circle-check"></i><span><?= $e($success) ?></span></div>
                <?php endif; ?>
                <?php if (!empty($error)): ?>
                    <div class="contact-alert error" role="alert"><i class="fas fa-circle-exclamation"></i><span><?= $e($error) ?></span></div>
                <?php endif; ?>

                <form class="contact-form" action="contact.php#get-in-touch" method="post">
                    <input type="hidden" name="submit_feedback" value="1">
                    <div class="form-row">
                        <label>
                            <span>Full name <em>Required</em></span>
                            <input type="text" name="name" placeholder="Your full name" required autocomplete="name">
                        </label>
                        <label>
                            <span>Email address <em>Required</em></span>
                            <input type="email" name="email" placeholder="you@email.com" required autocomplete="email">
                        </label>
                    </div>
                    <div class="form-row">
                        <label>
                            <span>Phone number</span>
                            <input type="tel" name="phone" placeholder="+94 77 000 0000" autocomplete="tel">
                        </label>
                        <label>
                            <span>Subject <em>Required</em></span>
                            <select name="subject" required>
                                <option value="">Choose a subject</option>
                                <option>Tour Inquiry</option>
                                <option>Custom Trip</option>
                                <option>Support</option>
                            </select>
                        </label>
                    </div>
                    <label class="wide">
                        <span>Your message <em>Required</em></span>
                        <textarea name="message" placeholder="Tell us about your dates, destinations, or questions..." required rows="6"></textarea>
                    </label>
                    <button class="contact-gold-btn" type="submit">Send Message <i class="fas fa-paper-plane"></i></button>
                </form>
                <p class="privacy-note"><i class="fas fa-lock"></i> Your information is safe with us. We respect your privacy.</p>
            </div>

            <aside class="contact-info-panel contact-anim" data-anim="fade-up" data-delay="120">
                <span class="contact-eyebrow">Reach us directly</span>
                <h2>Contact Information</h2>
                <div class="contact-small-line"></div>
                <p>Prefer a quick chat? Call, email, or message us anytime — we are happy to help.</p>

                <div class="contact-info-list">
                    <article class="contact-info-card">
                        <span class="contact-info-icon"><i class="fas fa-phone"></i></span>
                        <div>
                            <h3>Call Us</h3>
                            <p><a href="tel:+94776288279">+94 77 628 8279</a></p>
                        </div>
                    </article>
                    <article class="contact-info-card">
                        <span class="contact-info-icon"><i class="far fa-envelope"></i></span>
                        <div>
                            <h3>Email Us</h3>
                            <p><a href="mailto:samithsisira1972@gmail.com">samithsisira1972@gmail.com</a></p>
                        </div>
                    </article>
                    <article class="contact-info-card">
                        <span class="contact-info-icon whatsapp"><i class="fab fa-whatsapp"></i></span>
                        <div>
                            <h3>WhatsApp</h3>
                            <p><a href="https://wa.me/94776288279" target="_blank" rel="noopener">+94 77 628 8279</a></p>
                            <small>Chat with us on WhatsApp</small>
                        </div>
                    </article>
                    <article class="contact-info-card">
                        <span class="contact-info-icon wechat"><i class="fab fa-weixin"></i></span>
                        <div>
                            <h3>WeChat</h3>
                            <p>Scan our QR code to connect</p>
                            <button type="button" class="wechat-qr-btn" data-wechat-qr-open>View QR Code</button>
                        </div>
                    </article>
                </div>

                <div class="contact-side-note">
                    <i class="fas fa-map-marked-alt"></i>
                    <div>
                        <strong>Based in Sri Lanka</strong>
                        <span>Local guides, private transport, and island-wide tour planning.</span>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <section class="contact-promise">
        <div class="container">
            <div class="contact-promise-grid contact-anim" data-anim="scale-in">
                <article>
                    <span class="promise-icon"><i class="fas fa-reply-all"></i></span>
                    <h3>Fast Replies</h3>
                    <p>Most inquiries are answered within a few hours, day or night.</p>
                </article>
                <article>
                    <span class="promise-icon"><i class="fas fa-route"></i></span>
                    <h3>Tailored Plans</h3>
                    <p>We shape routes around your pace, interests, and travel style.</p>
                </article>
                <article>
                    <span class="promise-icon"><i class="fas fa-shield-heart"></i></span>
                    <h3>Trusted Local Care</h3>
                    <p>From first message to farewell transfer, we stay with you.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="contact-cta">
        <div class="container">
            <div class="contact-cta-inner contact-anim" data-anim="scale-in">
                <div class="contact-cta-copy">
                    <span class="contact-eyebrow light">Prefer to browse first?</span>
                    <h2>Explore Tours While You Decide</h2>
                    <div class="contact-small-line light"></div>
                    <p>Discover curated journeys across beaches, wildlife, tea country, and heritage — or ask us to build a custom itinerary.</p>
                    <div class="contact-cta-actions">
                        <a class="contact-gold-btn" href="tours.php">Browse Tours <i class="fas fa-arrow-right"></i></a>
                        <a class="contact-outline-btn" href="customize-tour.php">Plan a Custom Trip</a>
                    </div>
                </div>
                <div class="contact-cta-media" style="background-image:url('assets/images/gallery/gal-cta.webp');" role="img" aria-label="Sri Lanka tea country landscape"></div>
            </div>
        </div>
    </section>
</main>

<div class="wechat-qr-modal" id="wechatQrModal" hidden>
    <div class="wechat-qr-backdrop" data-wechat-qr-close></div>
    <div class="wechat-qr-dialog" role="dialog" aria-modal="true" aria-label="WeChat QR code">
        <button type="button" class="wechat-qr-close" data-wechat-qr-close aria-label="Close"><i class="fas fa-times"></i></button>
        <h2>Scan WeChat QR</h2>
        <img src="assets/images/wechat-qr.webp" alt="WeChat QR code">
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('wechatQrModal');
    if (modal) {
        document.querySelectorAll('[data-wechat-qr-open]').forEach(function (button) {
            button.addEventListener('click', function () {
                modal.hidden = false;
                document.body.style.overflow = 'hidden';
            });
        });
        modal.querySelectorAll('[data-wechat-qr-close]').forEach(function (node) {
            node.addEventListener('click', function () {
                modal.hidden = true;
                document.body.style.overflow = '';
            });
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !modal.hidden) {
                modal.hidden = true;
                document.body.style.overflow = '';
            }
        });
    }

    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var items = Array.prototype.slice.call(document.querySelectorAll('.page-contact .contact-anim'));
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
    document.querySelectorAll('.contact-hero .contact-anim').forEach(reveal);
});
</script>

<?php include_once __DIR__ . '/partials/footer.php'; ?>
