<footer class="main-footer">
    <div class="footer-newsletter-band">
        <div class="container footer-newsletter-inner">
            <div class="footer-newsletter-copy">
                <span class="footer-kicker">Stay inspired</span>
                <h3>Travel ideas, offers &amp; island stories</h3>
                <p>Subscribe for curated Sri Lanka inspiration and exclusive updates.</p>
            </div>
            <form class="newsletter-form" id="footerNewsletterForm">
                <label class="sr-only" for="newsletterEmail">Email address</label>
                <input type="email" name="email" id="newsletterEmail" placeholder="Enter your email" required autocomplete="email">
                <button type="submit" aria-label="Subscribe">Subscribe <i class="fas fa-arrow-right"></i></button>
            </form>
        </div>
    </div>

    <div class="container footer-main">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="index.php" class="footer-logo">
                    <img src="assets/images/logo2.png" alt="Vandila Tours">
                </a>
                <p class="footer-desc">Your trusted travel partner in Sri Lanka. We create journeys that inspire, connect and last a lifetime.</p>
                <div class="social-links">
                    <a href="https://www.facebook.com/vandilatours" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/vandilatours/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.tiktok.com/@vandilatours" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                    <a href="https://www.youtube.com/@vandilatours" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h4>Explore</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="tours.php">Tours</a></li>
                    <li><a href="destinations.php">Destinations</a></li>
                    <li><a href="experiences.php">Experiences</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Information</h4>
                <ul>
                    <li><a href="travel-guide.php">Travel Guide</a></li>
                    <li><a href="faqs.php">FAQs</a></li>
                    <li><a href="terms.php">Terms &amp; Conditions</a></li>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                    <li><a href="sitemap.php">Sitemap</a></li>
                </ul>
            </div>

            <div class="footer-col footer-contact">
                <h4>Contact</h4>
                <ul>
                    <li>
                        <i class="fas fa-phone" aria-hidden="true"></i>
                        <a href="tel:+94776288279">+94 77 628 8279</a>
                    </li>
                    <li>
                        <i class="fas fa-envelope" aria-hidden="true"></i>
                        <a href="mailto:samithsisira1972@gmail.com">samithsisira1972@gmail.com</a>
                    </li>
                    <li>
                        <i class="fab fa-whatsapp" aria-hidden="true"></i>
                        <a href="https://wa.me/94776288279" target="_blank" rel="noopener">Chat on WhatsApp</a>
                    </li>
                    <li>
                        <i class="fab fa-weixin" aria-hidden="true"></i>
                        <a href="assets/images/wechat-qr.webp" target="_blank" rel="noopener">WeChat QR</a>
                    </li>
                </ul>

                <label class="footer-currency">
                    <span>Currency</span>
                    <select data-currency-select aria-label="Currency">
                        <?php foreach (vt_currency_options() as $code => $meta): ?>
                            <option value="<?php echo htmlspecialchars($code); ?>" <?php echo vt_currency_code() === $code ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($code . ' - ' . $meta['label']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
        </div>
    </div>

    <div class="footer-bottom-wrap">
        <div class="container footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Vandila Tours (Pvt) Ltd. All Rights Reserved.</p>
            <p>Designed with <i class="fas fa-heart" aria-hidden="true"></i> in Sri Lanka</p>
        </div>
    </div>
</footer>

<?php include_once __DIR__ . '/toast.php'; ?>

<script>
window.VandilaCurrency = <?php echo json_encode(vt_currency_service()->payload(false)); ?>;
window.VandilaCurrency.endpoint = 'api_currency.php';
window.VandilaTripContactConfig = <?php echo json_encode(vt_trip_contact_config()); ?>;
</script>
<script src="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/js/currency.js') : 'assets/js/currency.js'); ?>" defer></script>
<script src="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/js/trip-contact.js') : 'assets/js/trip-contact.js'); ?>" defer></script>
<script src="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/js/responsive.js') : 'assets/js/responsive.js'); ?>" defer></script>
<script src="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/js/story-collections.js') : 'assets/js/story-collections.js'); ?>" defer></script>
<script src="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/js/tour-carousel.js') : 'assets/js/tour-carousel.js'); ?>" defer></script>
<script src="<?php echo htmlspecialchars(function_exists('vt_asset_url') ? vt_asset_url('assets/js/banner-runtime.js') : 'assets/js/banner-runtime.js'); ?>" defer></script>
<script>
(function() {
    var form = document.getElementById('footerNewsletterForm');
    if (!form) return;
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        var emailInput = document.getElementById('newsletterEmail');
        var btn = form.querySelector('button');
        var originalBtnHtml = btn.innerHTML;
        
        if (emailInput.value) {
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            btn.disabled = true;
            
            fetch('api_newsletter.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email: emailInput.value })
            })
            .then(res => res.json())
            .then(data => {
                showNewsletterToast(data.message || 'Subscribed successfully!');
                if (data.success) {
                    form.reset();
                    btn.innerHTML = '<i class="fas fa-check"></i> Subscribed';
                    setTimeout(function() { btn.innerHTML = originalBtnHtml; btn.disabled = false; }, 3000);
                } else {
                    btn.innerHTML = originalBtnHtml; btn.disabled = false;
                }
            })
            .catch(err => {
                showNewsletterToast('An error occurred. Please try again.');
                btn.innerHTML = originalBtnHtml; btn.disabled = false;
            });
        }
    });

    function showNewsletterToast(message) {
        var container = document.getElementById('toastContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toastContainer';
            container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
            container.style.zIndex = '1055';
            document.body.appendChild(container);
        }
        
        var toastEl = document.createElement('div');
        toastEl.className = 'toast align-items-center text-bg-dark border-0 show';
        toastEl.setAttribute('role', 'alert');
        toastEl.setAttribute('aria-live', 'assertive');
        toastEl.setAttribute('aria-atomic', 'true');
        
        toastEl.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-info-circle me-2"></i> ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close" onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        `;
        
        container.appendChild(toastEl);
        
        setTimeout(function() {
            toastEl.classList.remove('show');
            setTimeout(function() { toastEl.remove(); }, 300);
        }, 3000);
    }
})();
</script>
