<?php
require_once __DIR__ . '/../../helpers/BannerHelper.php';
$bannerData = BannerHelper::getBanner('register', 'Join Vandila Tours', 'Create Your Account', 'Save favourite tours and request personalized journeys.', 'assets/images/auth-bg.webp');
include_once 'views/partials/header.php';
if ($bannerData['has_custom']) echo BannerHelper::renderBannerCSS('register', $bannerData, '.auth-section');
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
                <a href="index.php" style="color: white;"><i class="fas fa-home"></i></a> <span style="margin: 0 10px; color: rgba(255,255,255,0.5);">/</span> <span style="color: white;">Create Your Account</span>
            </div>
        </div>

        <div class="auth-layout-wrapper" style="display: flex; min-height: 750px; padding: 10px 0;">
            
            <!-- Left Panel: Info & Features -->
            <div class="auth-left" style="background: transparent; padding: 40px 60px 40px 0; flex: 1.2; display: flex; flex-direction: column; justify-content: flex-start; align-items: flex-start;">
                <div class="auth-left-content" style="max-width: 500px; padding: 0; margin: 0; text-align: left; height: auto; flex: 0 0 auto;">
                    <h1 style="color: white; margin: 0 0 15px 0;">Create Your Account</h1>
                    <p class="auth-subtitle" style="color: rgba(255,255,255,0.9); margin: 0 0 40px 0; padding: 0; text-align: left;">Join J Tours and start your journey<br>to unforgettable experiences.</p>
                </div>
                
                <div class="auth-features" style="display: flex; flex-direction: column; gap: 15px; margin-top: 0; width: 100%;">
                    <div class="auth-feature-card">
                        <div class="auth-icon" style="color: #031226;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                        </div>
                        <div class="auth-feature-text">
                            <strong>Save favorite tours</strong>
                            <span>Bookmark and revisit tours you love.</span>
                        </div>
                    </div>
                    
                    <div class="auth-feature-card">
                        <div class="auth-icon" style="color: #031226;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                        </div>
                        <div class="auth-feature-text">
                            <strong>Request customized tours</strong>
                            <span>Tell us your preferences and we'll plan it for you.</span>
                        </div>
                    </div>
                    
                    <div class="auth-feature-card">
                        <div class="auth-icon" style="color: #031226;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        </div>
                        <div class="auth-feature-text">
                            <strong>Receive quotes from admin</strong>
                            <span>Get personalized quotes directly from our team.</span>
                        </div>
                    </div>
                    
                    <div class="auth-feature-card">
                        <div class="auth-icon" style="color: #031226;">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line><path d="M8 14h.01"></path><path d="M12 14h.01"></path><path d="M16 14h.01"></path><path d="M8 18h.01"></path><path d="M12 18h.01"></path><path d="M16 18h.01"></path></svg>
                        </div>
                        <div class="auth-feature-text">
                            <strong>Confirm and reserve your trip</strong>
                            <span>Confirm your booking and we'll handle the rest.</span>
                        </div>
                    </div>
                </div>
            </div>
        
        <!-- Right Panel: Registration Form -->
        <div class="auth-right" style="background: transparent; padding: 20px; flex: 1; display: flex; justify-content: flex-end; align-items: flex-start; margin-top: -30px;">
            <div class="auth-form-wrapper" style="background: white; padding: 50px; border-radius: 16px; box-shadow: 0 30px 60px rgba(0,0,0,0.1); width: 100%; max-width: 500px; display: flex; flex-direction: column; justify-content: center; z-index: 5;">
                <div class="auth-header-text" style="text-align: center; margin-bottom: 30px;">
                    <h2 style="color: #031226; font-size: 2rem; margin-bottom: 8px; font-weight: 800;">Create Account</h2>
                    <p style="color: #777; font-size: 0.9rem;">Please fill in the details below to create your account.</p>
                </div>
                
                <?php if (isset($error) && $error): ?>
                    <div class="alert alert-danger" style="color: #d32f2f; background: #fde0dc; padding: 10px; border-radius: 6px; margin-bottom: 20px; font-size: 0.9rem;">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($success) && $success): ?>
                    <div class="alert alert-success" style="color: #2e7d32; background: #e8f5e9; padding: 10px; border-radius: 6px; margin-bottom: 20px; font-size: 0.9rem;">
                        <?php echo htmlspecialchars($success); ?> <a href="login.php" style="font-weight: bold; color: #1b5e20;">Login here</a>.
                    </div>
                <?php endif; ?>

                <form method="POST" action="register.php" class="auth-form">
                    <div class="form-group" style="margin-bottom: 18px;">
                        <label style="font-size: 0.85rem; font-weight: 700; color: #333; margin-bottom: 6px; display: block; text-align: left;">Full Name</label>
                        <div class="input-with-icon" style="position: relative;">
                            <i class="far fa-user" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #aaa;"></i>
                            <input type="text" name="full_name" placeholder="Enter your full name" required value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" style="width: 100%; padding: 14px 15px 14px 45px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 0.9rem; color: #333; outline: none; transition: border-color 0.3s;">
                        </div>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 18px;">
                        <label style="font-size: 0.85rem; font-weight: 700; color: #333; margin-bottom: 6px; display: block; text-align: left;">Email Address</label>
                        <div class="input-with-icon" style="position: relative;">
                            <i class="far fa-envelope" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #aaa;"></i>
                            <input type="email" name="email" placeholder="Enter your email address" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" style="width: 100%; padding: 14px 15px 14px 45px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 0.9rem; color: #333; outline: none; transition: border-color 0.3s;">
                        </div>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 18px;">
                        <label style="font-size: 0.85rem; font-weight: 700; color: #333; margin-bottom: 6px; display: block; text-align: left;">Mobile Number</label>
                        <div class="input-with-icon" style="position: relative;">
                            <i class="fas fa-phone-alt" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #aaa;"></i>
                            <input type="text" name="mobile" placeholder="Enter your mobile number" required value="<?php echo isset($_POST['mobile']) ? htmlspecialchars($_POST['mobile']) : ''; ?>" style="width: 100%; padding: 14px 15px 14px 45px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 0.9rem; color: #333; outline: none; transition: border-color 0.3s;">
                        </div>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 18px;">
                        <label style="font-size: 0.85rem; font-weight: 700; color: #333; margin-bottom: 6px; display: block; text-align: left;">Country</label>
                        <div class="input-with-icon" style="position: relative;">
                            <i class="fas fa-globe" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #aaa; z-index: 2;"></i>
                            <select name="country" required style="width: 100%; padding: 14px 15px 14px 45px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 0.9rem; color: #333; outline: none; appearance: none; background: white url('data:image/svg+xml;utf8,<svg fill=\"%23999\" height=\"24\" viewBox=\"0 0 24 24\" width=\"24\" xmlns=\"http://www.w3.org/2000/svg\"><path d=\"M7 10l5 5 5-5z\"/></svg>') no-repeat right 10px center; transition: border-color 0.3s;">
                                <option value="">Select your country</option>
                                <option value="Sri Lanka">Sri Lanka</option>
                                <option value="India">India</option>
                                <option value="UK">United Kingdom</option>
                                <option value="USA">United States</option>
                                <option value="Australia">Australia</option>
                            </select>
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
                    
                    <div class="form-group" style="margin-bottom: 25px;">
                        <label style="font-size: 0.85rem; font-weight: 700; color: #333; margin-bottom: 6px; display: block; text-align: left;">Confirm Password</label>
                        <div class="input-with-icon" style="position: relative;">
                            <i class="fas fa-lock" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #aaa;"></i>
                            <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm your password" required style="width: 100%; padding: 14px 45px 14px 45px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 0.9rem; color: #333; outline: none; transition: border-color 0.3s;">
                            <i class="far fa-eye toggle-password" onclick="togglePassword('confirm_password', this)" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #aaa; cursor: pointer;"></i>
                        </div>
                    </div>
                    
                    <div class="form-group checkbox-group" style="margin-bottom: 25px;">
                        <label style="display: flex; align-items: center; gap: 10px; font-size: 0.85rem; color: #555; cursor: pointer; justify-content: flex-start;">
                            <input type="checkbox" required style="width: 18px; height: 18px; border: 1px solid #ccc; border-radius: 4px; accent-color: var(--accent-green);">
                            <span>I agree to the <a href="terms.php" target="_blank" class="text-green" style="color: var(--accent-green); text-decoration: none; font-weight: 500;">Terms & Privacy Policy</a></span>
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-green btn-full" style="width: 100%; padding: 15px; background-color: var(--accent-green); color: white; border: none; border-radius: 6px; font-size: 1rem; font-weight: 700; display: flex; justify-content: center; align-items: center; gap: 10px; cursor: pointer; transition: background 0.3s; box-shadow: 0 4px 10px rgba(140, 198, 63, 0.3);">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg> Create Account
                    </button>
                    
                    <div class="auth-divider" style="display: flex; align-items: center; text-align: center; margin: 25px 0;">
                        <div style="flex: 1; height: 1px; background: #eee;"></div>
                        <span style="margin: 0 15px; font-size: 0.85rem; color: #999;">or</span>
                        <div style="flex: 1; height: 1px; background: #eee;"></div>
                    </div>
                    
                    <div class="auth-footer-link" style="text-align: center; font-size: 0.95rem; color: #555;">
                        Already have an account? <a href="login.php" style="color: #031226; font-weight: 700; text-decoration: none;">Login</a>
                    </div>
                </form>
            </div>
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
