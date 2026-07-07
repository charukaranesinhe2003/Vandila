<?php
$body_class = 'page-contact';
$page_title = 'Contact Us - Vandila Tours';
$extra_css = ['assets/css/contact.css'];
include_once __DIR__ . '/partials/header.php';
?>

<section class="contact-hero" style="background-image: url('assets/images/contact-lighthouse-hero.png');">
    <div class="contact-hero-overlay"></div>
    <div class="container contact-hero-content">
        <h1>Contact Us</h1>
        <div class="contact-hero-line"></div>
        <p>We would love to hear from you. Our friendly team is here to help you plan your perfect Sri Lanka adventure.</p>
        <div class="contact-hero-features">
            <span class="contact-hero-feature"><i class="far fa-clock"></i> We're Open 24/7</span>
            <span class="contact-hero-feature"><i class="fas fa-headset"></i> Quick Response</span>
            <span class="contact-hero-feature"><i class="far fa-heart"></i> Friendly Travel Experts</span>
        </div>
    </div>
</section>

<main class="contact-content">
    <div class="container contact-main-grid">
    <section class="contact-form-panel">
        <h2>Get in Touch</h2>
        <div class="section-accent"></div>
        <p>Have a question, need travel advice, or want to customize your tour? Fill out the form and we'll get back to you as soon as possible.</p>
        <?php if (!empty($success)): ?>
            <div class="contact-alert success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="contact-alert error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form class="contact-form" action="contact.php" method="post">
            <input type="hidden" name="submit_feedback" value="1">
            <div class="form-row">
            <input type="text" name="name" placeholder="Full Name *" required>
            <input type="email" name="email" placeholder="Email Address *" required>
            </div>
            <div class="form-row">
            <input type="tel" name="phone" placeholder="Phone Number *">
            <select name="subject" required>
                <option value="">Subject *</option>
                <option>Tour Inquiry</option>
                <option>Custom Trip</option>
                <option>Support</option>
            </select>
            </div>
            <textarea name="message" placeholder="Your Message *" required></textarea>
            <button class="contact-send-btn" type="submit"><i class="far fa-paper-plane"></i> Send Message</button>
        </form>
        <p class="privacy-note"><i class="fas fa-lock"></i> Your information is safe with us. We respect your privacy.</p>
    </section>

    <aside class="contact-info-panel">
        <h2>Contact Information</h2>
        <div class="contact-info-list">
            <article class="contact-info-card">
                <span class="contact-info-icon"><i class="fas fa-phone"></i></span>
                <div><h3>Call Us</h3><p><a href="tel:+94776288279">+94776288279</a></p></div>
            </article>
            <article class="contact-info-card">
                <span class="contact-info-icon"><i class="far fa-envelope"></i></span>
                <div><h3>Email Us</h3><p><a href="mailto:samithsisira1972@gmail.com">samithsisira1972@gmail.com</a></p></div>
            </article>
            <article class="contact-info-card">
                <span class="contact-info-icon whatsapp"><i class="fab fa-whatsapp"></i></span>
                <div><h3>WhatsApp</h3><p><a href="https://wa.me/94776288279" target="_blank" rel="noopener">+94776288279</a><br>Chat with us on WhatsApp</p></div>
            </article>
            <article class="contact-info-card">
                <span class="contact-info-icon wechat"><i class="fab fa-weixin"></i></span>
                <div><h3>Contact Us with WeChat</h3><button type="button" class="wechat-qr-btn" data-wechat-qr-open>QR</button></div>
            </article>
        </div>
    </aside>
    </div>
</main>

<div class="wechat-qr-modal" id="wechatQrModal" hidden>
    <div class="wechat-qr-backdrop" data-wechat-qr-close></div>
    <div class="wechat-qr-dialog" role="dialog" aria-modal="true" aria-label="WeChat QR code">
        <button type="button" class="wechat-qr-close" data-wechat-qr-close aria-label="Close"><i class="fas fa-times"></i></button>
        <h2>Scan WeChat QR</h2>
        <img src="assets/images/wechat-qr.jpeg" alt="WeChat QR code">
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('wechatQrModal');
    if (!modal) return;

    document.querySelectorAll('[data-wechat-qr-open]').forEach(function(button) {
        button.addEventListener('click', function() {
            modal.hidden = false;
            document.body.style.overflow = 'hidden';
        });
    });

    modal.querySelectorAll('[data-wechat-qr-close]').forEach(function(node) {
        node.addEventListener('click', function() {
            modal.hidden = true;
            document.body.style.overflow = '';
        });
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && !modal.hidden) {
            modal.hidden = true;
            document.body.style.overflow = '';
        }
    });
});
</script>

<?php include_once __DIR__ . '/partials/footer.php'; ?>
