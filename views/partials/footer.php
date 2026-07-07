<footer class="main-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="index.php" class="footer-logo">
                    <img src="assets/images/logo2.png" alt="Vandila Tours">
                </a>
                <p class="footer-desc">Your trusted travel partner in Sri Lanka. We create journeys that inspire, connect and last a lifetime.</p>
                <div class="social-links">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    <a href="#" aria-label="TripAdvisor"><i class="fab fa-tripadvisor"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h4>QUICK LINKS</h4>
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
                <h4>INFORMATION</h4>
                <ul>
                    <li><a href="#">Travel Guide</a></li>
                    <li><a href="#">FAQs</a></li>
                    <li><a href="terms.php">Terms & Conditions</a></li>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                    <li><a href="#">Sitemap</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>CONTACT US</h4>
                <ul>
                    <li><i class="fas fa-phone"></i><a href="tel:+94776288279">+94776288279</a></li>
                    <li><i class="fas fa-envelope"></i><a href="mailto:samithsisira1972@gmail.com">samithsisira1972@gmail.com</a></li>
                    <li><i class="fab fa-whatsapp"></i><a href="https://wa.me/94776288279" target="_blank" rel="noopener">WhatsApp: +94776288279</a></li>
                    <li><i class="fab fa-weixin"></i><a href="assets/images/wechat-qr.jpeg" target="_blank" rel="noopener">WeChat QR</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>NEWSLETTER</h4>
                <p style="font-size: 0.85rem; color: #999; margin-bottom: 10px;">Subscribe for travel inspiration, special offers & updates.</p>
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
                <form class="newsletter-form" id="footerNewsletterForm">
                    <input type="email" id="newsletterEmail" placeholder="Enter your email" required>
                    <button type="submit" aria-label="Subscribe"><i class="fas fa-paper-plane"></i></button>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Vandila Tours (Pvt) Ltd. All Rights Reserved.</p>
            <p>Designed with <i class="fas fa-heart" style="color: #cfa15a;"></i> in Sri Lanka</p>
        </div>
    </div>
</footer>

<?php include_once __DIR__ . '/toast.php'; ?>

<script>
window.VandilaCurrency = <?php echo json_encode(vt_currency_service()->payload(false)); ?>;
window.VandilaCurrency.endpoint = 'api_currency.php';
window.VandilaTripContactConfig = <?php echo json_encode(vt_trip_contact_config()); ?>;
</script>
<script src="assets/js/currency.js?v=<?php echo time(); ?>"></script>
<script src="assets/js/trip-contact.js?v=<?php echo time(); ?>"></script>
<script src="assets/js/responsive.js?v=<?php echo time(); ?>"></script>
<script>
(function() {
    var form = document.getElementById('footerNewsletterForm');
    if (!form) return;
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        var email = document.getElementById('newsletterEmail').value;
        if (email) {
            alert('Thank you for subscribing, ' + email + '!');
            this.reset();
        }
    });
})();
</script>
