<?php
require_once __DIR__ . '/../../helpers/BannerHelper.php';
$bannerData = BannerHelper::getBanner('login', 'Welcome back', 'Continue Your Journey', 'Sign in to manage your bookings, quotes and travel plans.', 'assets/images/auth-bg.webp');
include_once 'views/partials/header.php';
if ($bannerData['has_custom']) echo BannerHelper::renderBannerCSS('login', $bannerData, '.auth-section');
?>

<style>
    @media (max-width: 991px) {
        .auth-layout-wrapper {
            flex-direction: column !important;
            min-height: auto !important;
            padding-bottom: 40px !important;
        }
        .auth-left {
            padding: 20px 0 40px 0 !important;
            flex: none !important;
            align-items: center !important;
            text-align: center !important;
        }
        .auth-left-content {
            text-align: center !important;
        }
        .auth-left-content p {
            text-align: center !important;
        }
        .auth-right {
            padding: 0 !important;
            margin-top: 0 !important;
            justify-content: center !important;
            flex: none !important;
        }
        .auth-form-wrapper {
            padding: 30px 20px !important;
        }
        .auth-features {
            align-items: center !important;
        }
        .auth-feature-card {
            width: 100% !important;
            max-width: 400px !important;
        }
    }
</style>

<section class="auth-section" style="position: relative; background-color: #f4f7f6; overflow: hidden; padding-bottom: 30px;">
    <!-- Full-width background image with fade effect to the right and bottom -->
    <div class="auth-bg-layer" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 0;">
        <div style="position: absolute; top: 0; left: 0; width: 80%; height: 100%; background-image: url('assets/images/auth-bg.webp'); background-size: cover; background-position: left center; background-repeat: no-repeat;">
            <!-- Dark blue gradient over the image itself to make text readable -->
            <div style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(11, 37, 89, 0.85) 0%, rgba(11, 37, 89, 0.2) 100%);"></div>
            <!-- Fade to background color on the right -->
            <div style="position: absolute; inset: 0; background: linear-gradient(to right, rgba(244, 247, 246, 0) 50%, #f4f7f6 100%);"></div>
            <!-- Fade to background color on the bottom -->
            <div style="position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(244, 247, 246, 0) 70%, #f4f7f6 100%);"></div>
        </div>
    </div>

    <!-- Content Container (above background) -->
    <div class="container" style="position: relative; z-index: 2;">
        <!-- Breadcrumb and Page Title -->
        <div style="padding-top: 50px; padding-bottom: 20px;">
            <div style="font-size: 0.95rem; color: rgba(255,255,255,0.8); margin-bottom: 10px; font-weight: 500;">
                <a href="index.php" style="color: white;"><i class="fas fa-home"></i></a> <span style="margin: 0 10px; color: rgba(255,255,255,0.5);">/</span> <span style="color: white;">Client Login</span>
            </div>
        </div>

        <div class="auth-layout-wrapper" style="display: flex; min-height: 750px; padding: 10px 0;">
            
            <!-- Left Panel: Info & Features -->
            <div class="auth-left" style="background: transparent; padding: 40px 60px 40px 0; flex: 1.2; display: flex; flex-direction: column; justify-content: flex-start; align-items: flex-start;">
                <div class="auth-left-content" style="max-width: 500px; padding: 0; margin: 0; text-align: left; height: auto; flex: 0 0 auto;">
                    <h1 style="color: white; margin: 0 0 15px 0;">Welcome back,<br><span style="color: var(--accent-green);">Let's continue your<br>journey!</span></h1>
                    <p class="auth-subtitle" style="color: rgba(255,255,255,0.9); margin: 0 0 40px 0; padding: 0; text-align: left;">Sign in to your J Tours account and<br>unlock a world of seamless travel<br>experiences.</p>
                </div>
                
                <div class="auth-features" style="display: flex; flex-direction: column; gap: 15px; margin-top: 0; width: 100%;">
                    <div class="auth-feature-card">
                        <div class="auth-icon" style="color: #031226; font-size: 1.5rem; display: flex; align-items: center; justify-content: center;">
                            <i class="far fa-calendar-alt"></i>
                        </div>
                        <div class="auth-feature-text">
                            <strong>Manage bookings</strong>
                            <span>View and manage your trips in one place.</span>
                        </div>
                    </div>
                    
                    <div class="auth-feature-card">
                        <div class="auth-icon" style="color: #031226; font-size: 1.5rem; display: flex; align-items: center; justify-content: center;">
                            <i class="far fa-file-alt"></i>
                        </div>
                        <div class="auth-feature-text">
                            <strong>View quotes</strong>
                            <span>Access and review your saved quotes.</span>
                        </div>
                    </div>
                    
                    <div class="auth-feature-card">
                        <div class="auth-icon" style="color: #031226; font-size: 1.5rem; display: flex; align-items: center; justify-content: center;">
                            <i class="far fa-map"></i>
                        </div>
                        <div class="auth-feature-text">
                            <strong>Confirm custom tours</strong>
                            <span>Review itineraries and confirm with ease.</span>
                        </div>
                    </div>
                    
                    <div class="auth-feature-card">
                        <div class="auth-icon" style="color: #031226; font-size: 1.5rem; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                        <div class="auth-feature-text">
                            <strong>Track reservations</strong>
                            <span>Stay updated on your reservations.</span>
                        </div>
                    </div>
                </div>
            </div>
        
        <!-- Right Panel: Login Form -->
        <div class="auth-right" style="background: transparent; padding: 20px; flex: 1; display: flex; justify-content: flex-end; align-items: flex-start; margin-top: -30px;">
            <div class="auth-form-wrapper" style="background: white; padding: 50px; border-radius: 16px; box-shadow: 0 30px 60px rgba(0,0,0,0.1); width: 100%; max-width: 500px; display: flex; flex-direction: column; justify-content: center; z-index: 5;">
                <div class="auth-header-text" style="text-align: center; margin-bottom: 30px;">
                    <h2 style="color: #031226; font-size: 2rem; margin-bottom: 8px; font-weight: 800;">Login to your account</h2>
                    <p style="color: #777; font-size: 0.9rem;">Enter your details to access your dashboard.</p>
                </div>
                
                <?php if (isset($error) && $error): ?>
                    <div class="alert alert-danger" style="color: #d32f2f; background: #fde0dc; padding: 10px; border-radius: 6px; margin-bottom: 20px; font-size: 0.9rem;">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="login.php" class="auth-form">
                    <div class="form-group" style="margin-bottom: 18px;">
                        <label style="font-size: 0.85rem; font-weight: 700; color: #333; margin-bottom: 6px; display: block; text-align: left;">Email / Phone</label>
                        <div class="input-with-icon" style="position: relative;">
                            <i class="far fa-user" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #aaa;"></i>
                            <input type="text" name="email" placeholder="Enter your email or phone number" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" style="width: 100%; padding: 14px 15px 14px 45px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 0.9rem; color: #333; outline: none; transition: border-color 0.3s;">
                        </div>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 18px;">
                        <label style="font-size: 0.85rem; font-weight: 700; color: #333; margin-bottom: 6px; display: block; text-align: left;">Password</label>
                        <div class="input-with-icon" style="position: relative;">
                            <i class="fas fa-lock" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #aaa;"></i>
                            <input type="password" name="password" id="password" placeholder="Enter your password" required style="width: 100%; padding: 14px 45px 14px 45px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 0.9rem; color: #333; outline: none; transition: border-color 0.3s;">
                            <i class="far fa-eye toggle-password" onclick="togglePassword('password', this)" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #aaa; cursor: pointer;"></i>
                        </div>
                    </div>
                    
                    <div class="form-group" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                        <label class="custom-checkbox" style="display: flex; align-items: center; gap: 8px; font-size: 0.85rem; color: #555; cursor: pointer;">
                            <input type="checkbox" name="remember" style="width: 16px; height: 16px; border: 1px solid #ccc; border-radius: 4px; accent-color: var(--primary-blue);">
                            Remember me
                        </label>
                        <a href="#" class="forgot-password" style="font-size: 0.85rem; color: #1877F2; text-decoration: none; font-weight: 500;">Forgot Password?</a>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-full" style="width: 100%; padding: 15px; background-color: #031226; color: white; border: none; border-radius: 6px; font-size: 1rem; font-weight: 700; display: flex; justify-content: center; align-items: center; gap: 10px; cursor: pointer; transition: background 0.3s; box-shadow: 0 4px 10px rgba(3, 18, 38, 0.3);">
                        <i class="fas fa-sign-in-alt"></i> Login to Dashboard
                    </button>
                    
                    <div class="auth-divider" style="display: flex; align-items: center; text-align: center; margin: 25px 0;">
                        <div style="flex: 1; height: 1px; background: #eee;"></div>
                        <span style="margin: 0 15px; font-size: 0.85rem; color: #999;">or continue with</span>
                        <div style="flex: 1; height: 1px; background: #eee;"></div>
                    </div>
                    
                    <div class="social-buttons" style="display: flex; gap: 15px;">
                        <a href="oauth.php?action=redirect&provider=google" class="btn-social" style="flex: 1; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; background: white; display: flex; align-items: center; justify-content: center; gap: 10px; font-size: 0.85rem; font-weight: 600; color: #555; cursor: pointer; text-decoration: none; transition: background 0.3s;">
                            <img src="https://img.icons8.com/color/48/000000/google-logo.png" alt="Google" style="width: 18px; height: 18px;"> Continue with Google
                        </a>
                    </div>
                    
                    <div class="auth-footer-link" style="margin-top: 35px; text-align: center; font-size: 0.95rem; color: #555;">
                        Don't have an account? <a href="register.php" class="text-green" style="color: var(--accent-green); font-weight: 700; text-decoration: none;">Register</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Trust Banner -->
<section class="trust-banner-wrapper" style="background-color: #f8f9fa; padding-bottom: 60px;">
    <div class="container">
        <div style="background: white; border-radius: 20px; padding: 45px 50px; box-shadow: 0 10px 40px rgba(0,0,0,0.04);">
            <div class="trust-banner" style="display: flex; justify-content: space-between; align-items: center; text-align: left; gap: 20px;">
                <div class="trust-item" style="display: flex; align-items: center; gap: 15px; flex: 1;">
                    <div style="color: #031226;">
                        <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="M9 12l2 2 4-4"></path></svg>
                    </div>
                    <div>
                        <strong style="display: block; color: #031226; font-size: 1.05rem; margin-bottom: 2px; font-weight: 700;">Trusted & Secure</strong>
                        <span style="color: #777; font-size: 0.85rem;">Your data is safe with us.</span>
                    </div>
                </div>
                <div class="trust-item" style="display: flex; align-items: center; gap: 15px; flex: 1;">
                    <div style="color: #031226;">
                        <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                    </div>
                    <div>
                        <strong style="display: block; color: #031226; font-size: 1.05rem; margin-bottom: 2px; font-weight: 700;">24/7 Support</strong>
                        <span style="color: #777; font-size: 0.85rem;">We're here to help anytime.</span>
                    </div>
                </div>
                <div class="trust-item" style="display: flex; align-items: center; gap: 15px; flex: 1;">
                    <div style="color: #031226;">
                        <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
                    </div>
                    <div>
                        <strong style="display: block; color: #031226; font-size: 1.05rem; margin-bottom: 2px; font-weight: 700;">Best Price Guarantee</strong>
                        <span style="color: #777; font-size: 0.85rem; line-height: 1.3; display: block;">Get the best value for<br>amazing trips.</span>
                    </div>
                </div>
                <div class="trust-item" style="display: flex; align-items: center; gap: 15px; flex: 1;">
                    <div style="color: #031226;">
                        <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                    </div>
                    <div>
                        <strong style="display: block; color: #031226; font-size: 1.05rem; margin-bottom: 2px; font-weight: 700;">Tailor-Made Experiences</strong>
                        <span style="color: #777; font-size: 0.85rem;">Trips designed just for you.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function togglePassword(inputId, icon) {
    const input = document.getElementById(inputId);
    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>

<?php include_once 'views/partials/footer.php'; ?>

