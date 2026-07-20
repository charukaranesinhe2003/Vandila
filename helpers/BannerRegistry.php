<?php
declare(strict_types=1);

final class BannerRegistry
{
    public static function groups(): array
    {
        return [
            'main' => 'Main pages',
            'tours' => 'Tour pages',
            'destinations' => 'Destination pages',
            'stories' => 'Stories & gallery',
            'accounts' => 'Account pages',
            'other' => 'Other pages',
        ];
    }

    public static function pages(): array
    {
        return [
            'home' => self::page('Home', 'main', 'index.php', null, 'WELCOME TO SRI LANKA', 'Island of Wonders,', 'Memories for Life', 'From ancient wonders to golden beaches, lush tea hills to wildlife safaris – experience the magic of Sri Lanka with comfort, trust & unforgettable moments.', 'assets/images/home-banner/banner-1.webp'),
            'about' => self::page('About Us', 'main', 'about.php', null, 'Vandila Tours', 'About Us', '', 'We are a Sri Lanka based travel company passionate about sharing the beauty, culture and genuine hospitality of our island with the world.', 'assets/images/about/about-hero.webp'),
            'tours' => self::page('Tours', 'tours', 'tours.php', null, 'Curated Experiences', 'Our Tours', '', 'Explore our handpicked Sri Lanka tours or let us craft a custom journey just for you.', 'assets/images/teastate.webp'),
            'tour-detail' => self::page('Tour Details', 'tours', 'tour-details.php?id={entity_id}', 'tour', 'Signature Journey', 'Tour Details', '', 'Discover a carefully designed Vandila journey across Sri Lanka.', 'assets/images/home.webp'),
            'destinations' => self::page('Destinations', 'destinations', 'destinations.php', null, 'Discover Sri Lanka', 'Explore Our', 'Destinations', 'Discover breathtaking places across Sri Lanka — from golden beaches and ancient cities to wildlife havens and misty highlands.', 'assets/images/destination.webp'),
            'destination-detail' => self::page('Destination Details', 'destinations', 'destination.php?destination={entity_slug}', 'destination', 'Discover Sri Lanka', 'Destination', '', 'Explore the places, stories and journeys that make this destination unforgettable.', 'assets/images/destination.webp'),
            'experiences' => self::page('Experiences', 'stories', 'experiences.php', null, 'Real People. Real Journeys.', 'Traveler', 'Experiences', 'Honest stories, unforgettable places, and the moments that made Sri Lanka feel extraordinary.', 'assets/images/experiencebanner.webp'),
            'gallery' => self::page('Gallery', 'stories', 'gallery.php', null, 'Sri Lanka through our lens', 'Moments from', 'the Island', 'Beaches, wildlife, tea country, and ancient wonders — curated travel photography from journeys across Sri Lanka.', 'assets/images/gallery/gal-hero.webp'),
            'gallery-story' => self::page('Gallery Story', 'stories', 'gallery-story.php?story={entity_slug}', 'story', 'Featured Story Collection', 'Sri Lanka Story', '', 'Discover the people, places and history behind this collection.', 'assets/images/gallery/gal-hero.webp'),
            'contact' => self::page('Contact Us', 'main', 'contact.php', null, 'Vandila Tours', 'Contact Us', '', 'We would love to hear from you. Our local team is ready to help plan your perfect Sri Lanka adventure.', 'assets/images/contact-lighthouse-hero.webp'),
            'customize-tour' => self::page('Plan Your Trip', 'main', 'customize-tour.php', null, 'Custom trip planner', 'Craft Your Perfect', 'Journey', 'Tell us your travel preferences and our local experts will design a personalized Sri Lanka itinerary just for you.', 'assets/images/gallery/gal-hero.webp'),
            'cricket' => self::page('Cricket Tours', 'other', 'cricket.php', null, 'Cricket journeys', 'Follow the Game,', 'Explore the World', 'Match-day travel and memorable journeys designed around the cricket you love.', 'assets/images/cricket.webp'),
            'terms' => self::page('Terms & Conditions', 'other', 'terms.php', null, 'Vandila Tours', 'Terms & Conditions', '', 'Please read these terms carefully before booking. They form the basis of your agreement with Vandila Tours.', 'assets/images/gallery/gal-galle.webp'),
            'login' => self::page('Login', 'accounts', 'login.php', null, 'Welcome back', 'Continue Your', 'Journey', 'Sign in to manage your bookings, quotes and travel plans.', 'assets/images/auth-bg.webp'),
            'register' => self::page('Registration', 'accounts', 'register.php', null, 'Join Vandila Tours', 'Create Your', 'Account', 'Save favourite tours and request personalized journeys.', 'assets/images/auth-bg.webp'),
            'client-dashboard' => self::page('Client Dashboard', 'accounts', 'client_dashboard.php', null, 'Welcome', 'Your Travel', 'Dashboard', 'Manage bookings, payments, quotes and travel plans in one place.', 'assets/images/dashboard-hero-new.webp'),
        ];
    }

    private static function page(string $label, string $group, string $url, ?string $entityType, string $eyebrow, string $headingOne, string $headingTwo, string $description, string $image): array
    {
        return [
            'label' => $label,
            'group' => $group,
            'url' => $url,
            'entity_type' => $entityType,
            'defaults' => [
                'eyebrow' => $eyebrow,
                'heading_1' => $headingOne,
                'heading_2' => $headingTwo,
                'description' => $description,
                'image' => $image,
            ],
        ];
    }

    public static function get(string $pageKey): ?array
    {
        return self::pages()[$pageKey] ?? null;
    }

    public static function defaultConfig(string $pageKey): array
    {
        $page = self::get($pageKey) ?? self::pages()['home'];
        $default = $page['defaults'];
        
        $slides = [self::defaultSlide($default, $pageKey)];
        
        if ($pageKey === 'home') {
            $extraImages = ['assets/images/home-banner/banner-2.webp', 'assets/images/home-banner/banner-3.webp', 'assets/images/home-banner/banner-4.webp'];
            foreach ($extraImages as $img) {
                $slide = self::defaultSlide($default, $pageKey);
                $slide['desktop_image'] = $img;
                $slide['is_default'] = false;
                $slides[] = $slide;
            }
        }

        return [
            'version' => 2,
            'page_key' => $pageKey,
            'banner_mode' => count($slides) > 1 ? 'slideshow' : 'single',
            'settings' => [
                'height' => ['desktop' => 0, 'tablet' => 0, 'mobile' => 0],
                'content' => [
                    'align' => 'left', 'vertical' => 'middle', 'max_width' => 720,
                    'x' => 0, 'y' => 0, 'padding_x' => 0, 'padding_y' => 0, 'gap' => 16,
                    'tablet' => [], 'mobile' => [],
                ],
                'overlay' => ['color' => '#031226', 'opacity' => 28, 'gradient' => '', 'vignette' => 0],
                'background' => ['color' => '#031226', 'effect' => 'none', 'parallax' => 0, 'brightness' => 100, 'contrast' => 100, 'saturation' => 100, 'blur' => 0],
                'slideshow' => ['autoplay' => false, 'interval' => 6500, 'transition' => 'crossfade', 'duration' => 1200, 'pause_control' => true],
                'welcome' => ['mode' => 'none', 'duration' => 900, 'delay' => 0, 'frequency' => 'every_visit', 'show_logo' => false, 'show_skip' => true, 'disable_mobile' => false],
            ],
            'slides' => $slides,
        ];
    }

    private static function defaultSlide(array $default, string $pageKey): array
    {
        $buttons = [
            'home' => ['Explore Tours', 'tours.php', 'Custom Trip Planner', 'customize-tour.php'],
            'experiences' => ['Share Your Experience', '#share-experience', 'Explore Stories', '#story-collection'],
            'gallery' => ['Browse Gallery', '#gallery-grid', 'Explore Stories', '#story-collections'],
            'destination-detail' => ['Explore Tours', '#destination-tours', 'View Gallery', '#destination-gallery'],
            'gallery-story' => ['Explore Tours', '#story-tours', 'View Photo Story', '#story-photos'],
        ][$pageKey] ?? ['', '', '', ''];
        return [
            'uid' => 'slide-' . bin2hex(random_bytes(4)),
            'enabled' => true,
            'is_default' => true,
            'schedule_start' => '',
            'schedule_end' => '',
            'desktop_image' => $default['image'],
            'mobile_image' => '',
            'image_alt' => $default['heading_1'],
            'image_attribution' => '',
            'image' => [
                'fit' => 'cover', 'position_x' => 50, 'position_y' => 50, 'focal_x' => 50, 'focal_y' => 50,
                'zoom' => 100, 'scale' => 100, 'rotation' => 0, 'flip_x' => false,
                'mobile_position_x' => 50, 'mobile_position_y' => 50, 'mobile_focal_x' => 50, 'mobile_focal_y' => 50, 'mobile_zoom' => 100,
            ],
            'elements' => [
                'eyebrow' => self::textElement($default['eyebrow'], 'fade-up', 0),
                'heading_1' => self::textElement($default['heading_1'], 'fade-up', 80),
                'heading_2' => self::textElement($default['heading_2'], 'fade-up', 140, ['color' => '#d4a44f', 'italic' => true]),
                'description' => self::textElement($default['description'], 'fade-up', 220),
                'primary_button' => self::buttonElement($buttons[0], $buttons[1], 'fade-up', 300),
                'secondary_button' => self::buttonElement($buttons[2], $buttons[3], 'fade-up', 360),
            ],
        ];
    }

    private static function textElement(string $content, string $animation, int $delay, array $style = []): array
    {
        return [
            'enabled' => $content !== '', 'content' => $content,
            'style' => array_merge(['color' => '', 'font' => '', 'size' => 0, 'weight' => 0, 'letter_spacing' => 0, 'line_height' => 0, 'max_width' => 0, 'italic' => false], $style),
            'responsive' => ['tablet' => [], 'mobile' => []],
            'animation' => ['preset' => $animation, 'duration' => 800, 'delay' => $delay, 'easing' => 'ease-out', 'stagger' => 0, 'play_once' => true, 'disable_mobile' => false],
        ];
    }

    private static function buttonElement(string $label, string $url, string $animation, int $delay): array
    {
        return [
            'enabled' => $label !== '', 'label' => $label, 'url' => $url, 'new_tab' => false,
            'icon' => '', 'icon_position' => 'right', 'mobile_full_width' => false,
            'style' => ['background' => '', 'color' => '', 'border' => '', 'radius' => 0, 'hover' => 'lift'],
            'animation' => ['preset' => $animation, 'duration' => 800, 'delay' => $delay, 'easing' => 'ease-out', 'play_once' => true, 'disable_mobile' => false],
        ];
    }

    public static function animationPresets(): array
    {
        return [
            'none' => 'None', 'fade-in' => 'Fade In', 'fade-up' => 'Fade Up', 'fade-down' => 'Fade Down',
            'fade-left' => 'Fade Left', 'fade-right' => 'Fade Right', 'slide-up' => 'Slide Up', 'slide-down' => 'Slide Down',
            'slide-left' => 'Slide Left', 'slide-right' => 'Slide Right', 'scale-in' => 'Scale In', 'soft-zoom' => 'Soft Zoom',
            'blur-reveal' => 'Blur Reveal', 'clip-reveal' => 'Clip Reveal', 'character-reveal' => 'Character Reveal',
            'word-reveal' => 'Word Reveal', 'staggered-lines' => 'Staggered Lines', 'cinematic-reveal' => 'Cinematic Reveal',
            'parallax-reveal' => 'Parallax Reveal',
        ];
    }

    public static function welcomeModes(): array
    {
        return [
            'none' => 'No welcome animation', 'fade' => 'Simple fade', 'cinematic' => 'Cinematic image reveal',
            'logo' => 'Logo reveal', 'text-first' => 'Text-first reveal', 'zoom' => 'Background zoom reveal',
            'curtain' => 'Curtain reveal', 'mask' => 'Mask reveal', 'staggered' => 'Staggered content reveal',
        ];
    }
}
