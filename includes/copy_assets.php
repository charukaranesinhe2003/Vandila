<?php
// Function to copy generated artifacts to assets folder
function copy_asset($src, $dest) {
    if (file_exists($src) && !file_exists($dest)) {
        copy($src, $dest);
    }
}

// Ensure directories exist
if (!is_dir('assets/images')) {
    mkdir('assets/images', 0777, true);
}

// Copy generated images from artifacts
$brain_dir = 'C:/Users/charu/.gemini/antigravity-ide/brain/28dc31bb-1c88-4d93-9b71-58d188ca8087/';
copy_asset($brain_dir . 'logo_1782547563756.png', 'assets/images/logo.png');
copy_asset($brain_dir . 'hero_bg_1782547574083.png', 'assets/images/hero-bg.webp');
copy_asset($brain_dir . 'india_1782547630460.png', 'assets/images/india.webp');
copy_asset($brain_dir . 'cricket_1782547645278.png', 'assets/images/cricket.webp');
copy_asset($brain_dir . 'singapore_1782547657961.png', 'assets/images/singapore.webp');
copy_asset($brain_dir . 'malaysia_1782547669960.png', 'assets/images/malaysia.webp');
copy_asset($brain_dir . 'srilanka_1782547682510.png', 'assets/images/srilanka.webp');
copy_asset($brain_dir . 'nepal_1782547696162.png', 'assets/images/nepal.webp');
copy_asset($brain_dir . 'about_1782547924228.png', 'assets/images/about.webp');
copy_asset($brain_dir . 'auth_bg_1782685980206.png', 'assets/images/auth-bg.webp');
copy_asset($brain_dir . 'dashboard_hero_1782686364812.png', 'assets/images/dashboard-hero.webp');
copy_asset($brain_dir . 'summary_train_1782686377352.png', 'assets/images/summary-train.webp');
?>
