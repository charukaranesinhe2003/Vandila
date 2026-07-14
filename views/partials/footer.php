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
                <form class="newsletter-form" id="footerNewsletterForm">
                    <input type="email" name="email" id="newsletterEmail" placeholder="Enter your email" required>
                    <button type="submit" aria-label="Subscribe"><i class="fas fa-paper-plane"></i></button>
                </form>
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
                    btn.innerHTML = '<i class="fas fa-check"></i>';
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
        
        // Automatically disappear after 3 seconds
        setTimeout(function() {
            toastEl.classList.remove('show');
            setTimeout(function() { toastEl.remove(); }, 300);
        }, 3000);
    }
})();
</script>
