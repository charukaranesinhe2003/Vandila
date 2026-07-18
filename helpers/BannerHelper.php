<?php
require_once __DIR__ . '/../dal/PageBannerDAL.php';
require_once __DIR__ . '/ImageHelper.php';

class BannerHelper {
    private static $dal = null;
    private static $cache = [];

    private static function getDAL() {
        if (self::$dal === null) {
            global $pdo;
            if (!$pdo) {
                require_once __DIR__ . '/../config/init.php';
            }
            self::$dal = new PageBannerDAL($pdo);
        }
        return self::$dal;
    }

    public static function getBanners($pageSlug) {
        if (!isset(self::$cache[$pageSlug])) {
            self::$cache[$pageSlug] = self::getDAL()->getBannersByPage($pageSlug);
        }
        return self::$cache[$pageSlug];
    }

    public static function getBanner($pageSlug, $defaultEyebrow = '', $defaultTitle = '', $defaultSubtitle = '', $defaultImage = '') {
        $banners = self::getBanners($pageSlug);
        $banner = $banners[0] ?? null;

        $eyebrow = $banner['eyebrow'] ?? $defaultEyebrow;
        $title = $banner['title'] ?? $defaultTitle;
        $subtitle = $banner['subtitle'] ?? $defaultSubtitle;
        
        $imagePath = !empty($banner['image_path']) ? $banner['image_path'] : $defaultImage;
        $mobileImagePath = !empty($banner['mobile_image_path']) ? $banner['mobile_image_path'] : $imagePath;

        // Apply ImageHelper if exists
        if (function_exists('jtours_prefer_modern_image')) {
            $imagePath = jtours_prefer_modern_image($imagePath);
            $mobileImagePath = jtours_prefer_modern_image($mobileImagePath);
        }

        return [
            'has_custom' => !empty($banner),
            'eyebrow' => $eyebrow,
            'title' => $title,
            'subtitle' => $subtitle,
            'image_path' => $imagePath,
            'mobile_image_path' => $mobileImagePath,
            'focal_x' => $banner['focal_x'] ?? 50,
            'focal_y' => $banner['focal_y'] ?? 50,
            'mobile_focal_x' => $banner['mobile_focal_x'] ?? 50,
            'mobile_focal_y' => $banner['mobile_focal_y'] ?? 50,
            'banners' => $banners // In case it's the home page and needs multiple
        ];
    }

    public static function renderBannerCSS($slug, $bannerData, $selectorClass = '') {
        $sel = $selectorClass ?: ".{$slug}-hero-bg";
        $css = "<style>";
        
        // Single banner background rules
        if (empty($selectorClass) || strpos($selectorClass, 'slide') === false) {
            $zoom = $bannerData['zoom'] ?? 100;
            $mZoom = $bannerData['mobile_zoom'] ?? 100;
            $bgSize = $zoom == 100 ? 'cover' : $zoom . '%';
            $mBgSize = $mZoom == 100 ? 'cover' : $mZoom . '%';
            
            $css .= "
                {$sel} {
                    background-image: url('" . htmlspecialchars($bannerData['image_path']) . "');
                    background-position: {$bannerData['focal_x']}% {$bannerData['focal_y']}%;
                    background-size: {$bgSize};
                }
                @media (max-width: 768px) {
                    {$sel} {
                        background-image: url('" . htmlspecialchars($bannerData['mobile_image_path']) . "');
                        background-position: {$bannerData['mobile_focal_x']}% {$bannerData['mobile_focal_y']}%;
                        background-size: {$mBgSize};
                    }
                }
            ";
        }
        
        // If there are multiple banners (for home page sliders)
        if (!empty($bannerData['banners'])) {
            foreach ($bannerData['banners'] as $i => $b) {
                $img = !empty($b['image_path']) ? $b['image_path'] : $bannerData['image_path'];
                $mImg = !empty($b['mobile_image_path']) ? $b['mobile_image_path'] : $img;
                
                if (function_exists('jtours_prefer_modern_image')) {
                    $img = jtours_prefer_modern_image($img);
                    $mImg = jtours_prefer_modern_image($mImg);
                }
                
                $fx = $b['focal_x'] ?? 50;
                $fy = $b['focal_y'] ?? 50;
                $mfx = $b['mobile_focal_x'] ?? 50;
                $mfy = $b['mobile_focal_y'] ?? 50;
                
                $z = $b['zoom'] ?? 100;
                $mz = $b['mobile_zoom'] ?? 100;
                
                $bgSize = $z == 100 ? 'cover' : $z . '%';
                $mBgSize = $mz == 100 ? 'cover' : $mz . '%';
                
                $css .= "
                    .home-hero-slide:nth-child(" . ($i + 1) . ") {
                        background-image: url('" . htmlspecialchars($img) . "') !important;
                        background-position: {$fx}% {$fy}% !important;
                        background-size: {$bgSize} !important;
                    }
                    @media (max-width: 768px) {
                        .home-hero-slide:nth-child(" . ($i + 1) . ") {
                            background-image: url('" . htmlspecialchars($mImg) . "') !important;
                            background-position: {$mfx}% {$mfy}% !important;
                            background-size: {$mBgSize} !important;
                        }
                    }
                ";
            }
        }
        
        $css .= "</style>";
        return $css;
    }
}
