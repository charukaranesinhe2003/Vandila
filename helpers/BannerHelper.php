<?php
declare(strict_types=1);

require_once __DIR__ . '/../dal/PageBannerDAL.php';
require_once __DIR__ . '/BannerRegistry.php';
require_once __DIR__ . '/ImageHelper.php';

final class BannerHelper
{
    private static ?PageBannerDAL $dal = null;
    private static array $cache = [];

    private static function dal(): PageBannerDAL
    {
        if (self::$dal === null) {
            global $pdo;
            if (!$pdo) require_once __DIR__ . '/../config/init.php';
            self::$dal = new PageBannerDAL($pdo);
        }
        return self::$dal;
    }

    public static function getBanners($pageSlug): array
    {
        return self::dal()->getBannersByPage((string)$pageSlug);
    }

    public static function getBanner($pageSlug, $defaultEyebrow = '', $defaultTitle = '', $defaultSubtitle = '', $defaultImage = '', ?string $entityType = null, ?int $entityId = null): array
    {
        $cacheKey = implode(':', [(string)$pageSlug, $entityType ?: 'global', (string)($entityId ?: 0)]);
        if (!array_key_exists($cacheKey, self::$cache)) {
            self::$cache[$cacheKey] = self::dal()->getPublishedConfig((string)$pageSlug, $entityType, $entityId);
        }
        $config = self::$cache[$cacheKey];

        if (!$config) {
            $image = self::modern((string)$defaultImage);
            return [
                'has_custom' => false,
                'eyebrow' => (string)$defaultEyebrow,
                'title' => (string)$defaultTitle,
                'subtitle' => (string)$defaultSubtitle,
                'image_path' => $image,
                'mobile_image_path' => $image,
                'focal_x' => 50, 'focal_y' => 50, 'mobile_focal_x' => 50, 'mobile_focal_y' => 50,
                'zoom' => 100, 'mobile_zoom' => 100,
                'banners' => [], 'slides' => [], 'config' => null,
                'primary_button' => null, 'secondary_button' => null,
            ];
        }

        $slides = self::activeSlides((array)($config['slides'] ?? []));
        if (!$slides) {
            $fallback = BannerRegistry::defaultConfig((string)$pageSlug)['slides'][0];
            $fallback['desktop_image'] = (string)$defaultImage;
            $slides = [$fallback];
        }
        $first = $slides[0];
        $elements = (array)($first['elements'] ?? []);
        $image = (array)($first['image'] ?? []);
        $one = self::content($elements, 'heading_1', strip_tags((string)$defaultTitle));
        $two = self::content($elements, 'heading_2', '');
        $title = self::headingHtml($one, $two);

        $flattened = [];
        foreach ($slides as $index => $slide) {
            $slideElements = (array)($slide['elements'] ?? []);
            $slideImage = (array)($slide['image'] ?? []);
            $slideOne = self::content($slideElements, 'heading_1', $one);
            $slideTwo = self::content($slideElements, 'heading_2', $two);
            $desktop = self::modern((string)($slide['desktop_image'] ?? $defaultImage));
            $mobile = self::modern((string)($slide['mobile_image'] ?? $desktop));
            $flattened[] = [
                'id' => $slide['uid'] ?? $index + 1,
                'image_path' => $desktop,
                'mobile_image_path' => $mobile ?: $desktop,
                'focal_x' => (float)($slideImage['position_x'] ?? 50),
                'focal_y' => (float)($slideImage['position_y'] ?? 50),
                'mobile_focal_x' => (float)($slideImage['mobile_position_x'] ?? 50),
                'mobile_focal_y' => (float)($slideImage['mobile_position_y'] ?? 50),
                'zoom' => (float)($slideImage['zoom'] ?? 100),
                'mobile_zoom' => (float)($slideImage['mobile_zoom'] ?? 100),
                'title' => self::headingHtml($slideOne, $slideTwo),
                'subtitle' => self::content($slideElements, 'description', (string)$defaultSubtitle, true),
                'eyebrow' => self::content($slideElements, 'eyebrow', (string)$defaultEyebrow),
                'sort_order' => $index,
                '_slide' => $slide,
            ];
        }

        $firstFlat = $flattened[0];
        return [
            'has_custom' => true,
            'eyebrow' => $firstFlat['eyebrow'],
            'title' => $firstFlat['title'],
            'subtitle' => $firstFlat['subtitle'],
            'image_path' => $firstFlat['image_path'] ?: self::modern((string)$defaultImage),
            'mobile_image_path' => $firstFlat['mobile_image_path'] ?: ($firstFlat['image_path'] ?: self::modern((string)$defaultImage)),
            'focal_x' => $firstFlat['focal_x'], 'focal_y' => $firstFlat['focal_y'],
            'mobile_focal_x' => $firstFlat['mobile_focal_x'], 'mobile_focal_y' => $firstFlat['mobile_focal_y'],
            'zoom' => $firstFlat['zoom'], 'mobile_zoom' => $firstFlat['mobile_zoom'],
            'banners' => $flattened,
            'slides' => $slides,
            'config' => $config,
            'primary_button' => $elements['primary_button'] ?? null,
            'secondary_button' => $elements['secondary_button'] ?? null,
        ];
    }

    public static function renderBannerCSS($slug, $bannerData, $selectorClass = ''): string
    {
        if (empty($bannerData['has_custom']) || empty($bannerData['config'])) return '';
        $selector = $selectorClass ?: '.' . preg_replace('/[^a-z0-9-]/', '', (string)$slug) . '-hero-bg';
        $config = $bannerData['config'];
        $settings = (array)($config['settings'] ?? []);
        $background = (array)($settings['background'] ?? []);
        $overlay = (array)($settings['overlay'] ?? []);
        $content = (array)($settings['content'] ?? []);
        $height = (array)($settings['height'] ?? []);
        $slides = (array)($bannerData['banners'] ?? []);
        $first = $slides[0] ?? $bannerData;
        $css = '<style data-vt-banner-style="' . self::h((string)$slug) . '">';
        $css .= self::backgroundRule($selector, $first, $background);
        if (!empty($height['desktop'])) $css .= self::rootSelector((string)$slug) . '{min-height:' . (int)$height['desktop'] . 'px!important;height:' . (int)$height['desktop'] . 'px!important;}';
        $css .= self::contentRule((string)$slug, $content);

        foreach ($slides as $index => $slide) {
            $nth = $selector . ':nth-child(' . ($index + 1) . ')';
            if (str_contains($selector, 'slide')) $css .= self::backgroundRule($nth, $slide, $background, true);
        }

        // The shared runtime applies one composed directional shade. Keeping the
        // legacy overlay colour transparent prevents two dark tints stacking.
        $css .= self::rootSelector((string)$slug) . ' [class*="overlay"],'.self::rootSelector((string)$slug).' .hero-overlay{background-color:transparent!important;}';
        $css .= '@media(max-width:1024px){';
        if (!empty($height['tablet'])) $css .= self::rootSelector((string)$slug) . '{min-height:' . (int)$height['tablet'] . 'px!important;height:' . (int)$height['tablet'] . 'px!important;}';
        $css .= '}@media(max-width:768px){';
        $css .= self::mobileBackgroundRule($selector, $first, $background);
        if (!empty($height['mobile'])) $css .= self::rootSelector((string)$slug) . '{min-height:' . (int)$height['mobile'] . 'px!important;height:' . (int)$height['mobile'] . 'px!important;}';
        foreach ($slides as $index => $slide) if (str_contains($selector, 'slide')) $css .= self::mobileBackgroundRule($selector . ':nth-child(' . ($index + 1) . ')', $slide, $background, true);
        $css .= '}</style>';

        $payload = $config;
        $payload['_runtime'] = ['page_key' => (string)$slug, 'root_selector' => self::rootSelector((string)$slug)];
        $json = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        $css .= '<script type="application/json" class="vt-banner-config" data-page-key="' . self::h((string)$slug) . '">' . $json . '</script>';
        return $css;
    }

    private static function rootSelector(string $key): string
    {
        $map = [
            'home'=>'.hero.hero-intro','about'=>'.about-hero','tours'=>'.tours-hero','tour-detail'=>'.td-hero',
            'destinations'=>'.dest-hero','destination-detail'=>'.dd-hero','experiences'=>'.experience-hero','gallery'=>'.gallery-hero',
            'gallery-story'=>'.gs-hero','contact'=>'.contact-hero','customize-tour'=>'.custom-hero','cricket'=>'.vt-hero',
            'terms'=>'.info-hero','login'=>'.auth-section','register'=>'.auth-section','client-dashboard'=>'.welcome-banner',
        ];
        return $map[$key] ?? '[data-vt-banner="' . preg_replace('/[^a-z0-9-]/', '', $key) . '"]';
    }

    private static function backgroundRule(string $selector, array $slide, array $background, bool $important = false): string
    {
        $image = self::cssUrl((string)($slide['image_path'] ?? $slide['desktop_image'] ?? ''));
        $x = (float)($slide['focal_x'] ?? ($slide['image']['position_x'] ?? 50));
        $y = (float)($slide['focal_y'] ?? ($slide['image']['position_y'] ?? 50));
        $zoom = (float)($slide['zoom'] ?? ($slide['image']['zoom'] ?? 100));
        $size = $zoom === 100.0 ? 'cover' : $zoom . '%';
        $fit = (string)($slide['image']['fit'] ?? 'cover');
        if ($fit !== 'cover' && $zoom === 100.0) $size = $fit;
        $flag = $important ? '!important' : '';
        $filter = 'brightness(' . (float)($background['brightness'] ?? 100) . '%) contrast(' . (float)($background['contrast'] ?? 100) . '%) saturate(' . (float)($background['saturation'] ?? 100) . '%) blur(' . (float)($background['blur'] ?? 0) . 'px)';
        return $selector . '{background-image:url("' . $image . '")' . $flag . ';background-position:' . $x . '% ' . $y . '%' . $flag . ';background-size:' . $size . $flag . ';filter:' . $filter . ';}';
    }

    private static function mobileBackgroundRule(string $selector, array $slide, array $background, bool $important = false): string
    {
        $image = (string)($slide['mobile_image_path'] ?? $slide['mobile_image'] ?? '');
        if ($image === '') $image = (string)($slide['image_path'] ?? $slide['desktop_image'] ?? '');
        $x = (float)($slide['mobile_focal_x'] ?? ($slide['image']['mobile_position_x'] ?? 50));
        $y = (float)($slide['mobile_focal_y'] ?? ($slide['image']['mobile_position_y'] ?? 50));
        $zoom = (float)($slide['mobile_zoom'] ?? ($slide['image']['mobile_zoom'] ?? 100));
        $size = $zoom === 100.0 ? 'cover' : $zoom . '%';
        $flag = $important ? '!important' : '';
        return $selector . '{background-image:url("' . self::cssUrl($image) . '")' . $flag . ';background-position:' . $x . '% ' . $y . '%' . $flag . ';background-size:' . $size . $flag . ';}';
    }

    private static function contentRule(string $slug, array $content): string
    {
        $align = in_array(($content['align'] ?? 'left'), ['left','center','right'], true) ? $content['align'] : 'left';
        $x = (float)($content['x'] ?? 0);
        $y = (float)($content['y'] ?? 0);
        $width = max(280, min(1400, (float)($content['max_width'] ?? 720)));
        return self::rootSelector($slug) . ' [class*="content"]{text-align:' . $align . ';max-width:' . $width . 'px;transform:translate(' . $x . '%,' . $y . '%);}';
    }

    private static function activeSlides(array $slides): array
    {
        $now = time();
        return array_values(array_filter($slides, static function ($slide) use ($now) {
            if (empty($slide['enabled'])) return false;
            $start = !empty($slide['schedule_start']) ? strtotime((string)$slide['schedule_start']) : false;
            $end = !empty($slide['schedule_end']) ? strtotime((string)$slide['schedule_end']) : false;
            return (!$start || $start <= $now) && (!$end || $end >= $now);
        }));
    }

    private static function content(array $elements, string $key, string $fallback, bool $rich = false): string
    {
        $element = (array)($elements[$key] ?? []);
        if (array_key_exists('enabled', $element) && !$element['enabled']) return '';
        $value = (string)($element['content'] ?? $fallback);
        return $rich ? strip_tags($value, '<br><strong><em>') : trim(strip_tags($value));
    }

    private static function headingHtml(string $one, string $two): string
    {
        $html = self::h($one);
        if ($two !== '') $html .= '<br><span class="text-gold">' . self::h($two) . '</span>';
        return $html;
    }

    private static function modern(string $path): string
    {
        return function_exists('jtours_prefer_modern_image') ? jtours_prefer_modern_image($path) : $path;
    }

    private static function cssUrl(string $path): string
    {
        return str_replace(['\\', '"', "'", "\n", "\r"], ['/', '', '', '', ''], self::modern($path));
    }

    private static function hexToRgb(string $hex): array
    {
        $hex = preg_match('/^#[0-9a-f]{6}$/i', $hex) ? substr($hex, 1) : '031226';
        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }

    private static function h(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
