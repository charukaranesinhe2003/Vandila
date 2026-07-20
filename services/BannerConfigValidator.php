<?php
declare(strict_types=1);

require_once __DIR__ . '/../helpers/BannerRegistry.php';

final class BannerConfigValidator
{
    private array $errors = [];

    public function validate(array $input, string $pageKey): array
    {
        $this->errors = [];
        if (!BannerRegistry::get($pageKey)) {
            throw new InvalidArgumentException('Unsupported banner page.');
        }

        $defaults = BannerRegistry::defaultConfig($pageKey);
        $config = $defaults;
        $config['version'] = 2;
        $config['page_key'] = $pageKey;
        $config['banner_mode'] = in_array(($input['banner_mode'] ?? ''), ['single', 'slideshow'], true) ? $input['banner_mode'] : 'single';
        $config['settings'] = $this->settings((array)($input['settings'] ?? []), $defaults['settings']);

        $slides = array_values((array)($input['slides'] ?? []));
        if (!$slides) $slides = $defaults['slides'];
        if (count($slides) > 12) {
            $this->errors[] = 'A banner can contain no more than 12 slides.';
            $slides = array_slice($slides, 0, 12);
        }
        $config['slides'] = [];
        foreach ($slides as $index => $slide) {
            if (!is_array($slide)) continue;
            $config['slides'][] = $this->slide($slide, $defaults['slides'][0], $index);
        }
        if (!$config['slides']) $config['slides'] = $defaults['slides'];

        if ($this->errors) {
            throw new InvalidArgumentException(implode(' ', array_unique($this->errors)));
        }
        return $config;
    }

    private function settings(array $value, array $default): array
    {
        $height = (array)($value['height'] ?? []);
        $content = (array)($value['content'] ?? []);
        $overlay = (array)($value['overlay'] ?? []);
        $background = (array)($value['background'] ?? []);
        $slideshow = (array)($value['slideshow'] ?? []);
        $welcome = (array)($value['welcome'] ?? []);
        return [
            'height' => [
                'desktop' => $this->number($height['desktop'] ?? 0, 0, 1400),
                'tablet' => $this->number($height['tablet'] ?? 0, 0, 1200),
                'mobile' => $this->number($height['mobile'] ?? 0, 0, 1000),
            ],
            'content' => [
                'align' => $this->choice($content['align'] ?? 'left', ['left','center','right'], 'left'),
                'vertical' => $this->choice($content['vertical'] ?? 'middle', ['top','middle','bottom'], 'middle'),
                'max_width' => $this->number($content['max_width'] ?? 720, 280, 1400),
                'x' => $this->number($content['x'] ?? 0, -40, 40),
                'y' => $this->number($content['y'] ?? 0, -40, 40),
                'padding_x' => $this->number($content['padding_x'] ?? 0, 0, 20),
                'padding_y' => $this->number($content['padding_y'] ?? 0, 0, 20),
                'gap' => $this->number($content['gap'] ?? 16, 0, 80),
                'tablet' => $this->responsiveContent((array)($content['tablet'] ?? [])),
                'mobile' => $this->responsiveContent((array)($content['mobile'] ?? [])),
            ],
            'overlay' => [
                'color' => $this->color($overlay['color'] ?? '#031226', '#031226'),
                'opacity' => $this->number($overlay['opacity'] ?? ($default['overlay']['opacity'] ?? 28), 0, 95),
                'gradient' => mb_substr(strip_tags((string)($overlay['gradient'] ?? '')), 0, 500),
                'vignette' => $this->number($overlay['vignette'] ?? 0, 0, 100),
            ],
            'background' => [
                'color' => $this->color($background['color'] ?? '#031226', '#031226'),
                'effect' => $this->choice($background['effect'] ?? 'none', ['none','slow-pan','ken-burns','parallax','mouse-depth','gradient-motion','particles'], 'none'),
                'parallax' => $this->number($background['parallax'] ?? 0, 0, 30),
                'brightness' => $this->number($background['brightness'] ?? 100, 20, 180),
                'contrast' => $this->number($background['contrast'] ?? 100, 20, 180),
                'saturation' => $this->number($background['saturation'] ?? 100, 0, 200),
                'blur' => $this->number($background['blur'] ?? 0, 0, 16),
            ],
            'slideshow' => [
                'autoplay' => $this->boolean($slideshow['autoplay'] ?? false),
                'interval' => $this->number($slideshow['interval'] ?? 6500, 2500, 30000),
                'transition' => $this->choice($slideshow['transition'] ?? 'crossfade', ['fade','crossfade','slide','soft-zoom','mask'], 'crossfade'),
                'duration' => $this->number($slideshow['duration'] ?? 1200, 200, 5000),
                'pause_control' => $this->boolean($slideshow['pause_control'] ?? true),
            ],
            'welcome' => [
                'mode' => $this->choice($welcome['mode'] ?? 'none', array_keys(BannerRegistry::welcomeModes()), 'none'),
                'duration' => $this->number($welcome['duration'] ?? 900, 200, 5000),
                'delay' => $this->number($welcome['delay'] ?? 0, 0, 3000),
                'frequency' => $this->choice($welcome['frequency'] ?? 'every_visit', ['session','visitor','every_visit'], 'every_visit'),
                'show_logo' => $this->boolean($welcome['show_logo'] ?? false),
                'show_skip' => $this->boolean($welcome['show_skip'] ?? true),
                'disable_mobile' => $this->boolean($welcome['disable_mobile'] ?? false),
            ],
        ];
    }

    private function slide(array $value, array $default, int $index): array
    {
        $image = (array)($value['image'] ?? []);
        $elements = (array)($value['elements'] ?? []);
        return [
            'uid' => preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($value['uid'] ?? 'slide-' . ($index + 1))) ?: 'slide-' . ($index + 1),
            'enabled' => $this->boolean($value['enabled'] ?? true),
            'is_default' => $this->boolean($value['is_default'] ?? $index === 0),
            'schedule_start' => $this->dateTime($value['schedule_start'] ?? ''),
            'schedule_end' => $this->dateTime($value['schedule_end'] ?? ''),
            'desktop_image' => $this->imagePath($value['desktop_image'] ?? $default['desktop_image']),
            'mobile_image' => $this->imagePath($value['mobile_image'] ?? ''),
            'image_alt' => mb_substr(trim(strip_tags((string)($value['image_alt'] ?? ''))), 0, 255),
            'image_attribution' => mb_substr(trim(strip_tags((string)($value['image_attribution'] ?? ''))), 0, 255),
            'desktop_meta' => $this->imageMeta((array)($value['desktop_meta'] ?? [])),
            'mobile_meta' => $this->imageMeta((array)($value['mobile_meta'] ?? [])),
            'image' => [
                'fit' => $this->choice($image['fit'] ?? 'cover', ['cover','contain','fill','custom'], 'cover'),
                'position_x' => $this->number($image['position_x'] ?? 50, 0, 100),
                'position_y' => $this->number($image['position_y'] ?? 50, 0, 100),
                'focal_x' => $this->number($image['focal_x'] ?? 50, 0, 100),
                'focal_y' => $this->number($image['focal_y'] ?? 50, 0, 100),
                'zoom' => $this->number($image['zoom'] ?? 100, 50, 300),
                'scale' => $this->number($image['scale'] ?? 100, 50, 300),
                'rotation' => $this->number($image['rotation'] ?? 0, -10, 10),
                'flip_x' => $this->boolean($image['flip_x'] ?? false),
                'mobile_position_x' => $this->number($image['mobile_position_x'] ?? 50, 0, 100),
                'mobile_position_y' => $this->number($image['mobile_position_y'] ?? 50, 0, 100),
                'mobile_focal_x' => $this->number($image['mobile_focal_x'] ?? 50, 0, 100),
                'mobile_focal_y' => $this->number($image['mobile_focal_y'] ?? 50, 0, 100),
                'mobile_zoom' => $this->number($image['mobile_zoom'] ?? 100, 50, 300),
            ],
            'elements' => [
                'eyebrow' => $this->textElement((array)($elements['eyebrow'] ?? []), $default['elements']['eyebrow']),
                'heading_1' => $this->textElement((array)($elements['heading_1'] ?? []), $default['elements']['heading_1']),
                'heading_2' => $this->textElement((array)($elements['heading_2'] ?? []), $default['elements']['heading_2']),
                'description' => $this->textElement((array)($elements['description'] ?? []), $default['elements']['description'], true),
                'primary_button' => $this->buttonElement((array)($elements['primary_button'] ?? []), $default['elements']['primary_button']),
                'secondary_button' => $this->buttonElement((array)($elements['secondary_button'] ?? []), $default['elements']['secondary_button']),
            ],
        ];
    }

    private function textElement(array $value, array $default, bool $allowFormatting = false): array
    {
        $style = (array)($value['style'] ?? []);
        $content = (string)($value['content'] ?? $default['content']);
        $content = $allowFormatting ? strip_tags($content, '<br><strong><em>') : trim(strip_tags($content));
        return [
            'enabled' => $this->boolean($value['enabled'] ?? $default['enabled']),
            'content' => mb_substr($content, 0, $allowFormatting ? 1500 : 500),
            'style' => [
                'color' => !isset($style['color']) || $style['color'] === '' ? '' : $this->color($style['color'], ''),
                'font' => $this->choice($style['font'] ?? '', ['', 'Outfit', 'Cormorant Garamond', 'Georgia', 'Arial'], ''),
                'size' => $this->number($style['size'] ?? 0, 0, 180),
                'weight' => $this->number($style['weight'] ?? 0, 0, 900),
                'letter_spacing' => $this->number($style['letter_spacing'] ?? 0, -2, 20),
                'line_height' => $this->number($style['line_height'] ?? 0, 0, 3),
                'max_width' => $this->number($style['max_width'] ?? 0, 0, 1400),
                'italic' => $this->boolean($style['italic'] ?? false),
            ],
            'responsive' => ['tablet' => [], 'mobile' => []],
            'animation' => $this->animation((array)($value['animation'] ?? []), $default['animation']),
        ];
    }

    private function buttonElement(array $value, array $default): array
    {
        $style = (array)($value['style'] ?? []);
        return [
            'enabled' => $this->boolean($value['enabled'] ?? $default['enabled']),
            'label' => mb_substr(trim(strip_tags((string)($value['label'] ?? $default['label']))), 0, 100),
            'url' => $this->safeUrl((string)($value['url'] ?? $default['url'])),
            'new_tab' => $this->boolean($value['new_tab'] ?? false),
            'icon' => preg_replace('/[^a-zA-Z0-9 _-]/', '', (string)($value['icon'] ?? '')),
            'icon_position' => $this->choice($value['icon_position'] ?? 'right', ['left','right'], 'right'),
            'mobile_full_width' => $this->boolean($value['mobile_full_width'] ?? false),
            'style' => [
                'background' => ($style['background'] ?? '') === '' ? '' : $this->color($style['background'], ''),
                'color' => ($style['color'] ?? '') === '' ? '' : $this->color($style['color'], ''),
                'border' => ($style['border'] ?? '') === '' ? '' : $this->color($style['border'], ''),
                'radius' => $this->number($style['radius'] ?? 0, 0, 100),
                'hover' => $this->choice($style['hover'] ?? 'lift', ['none','lift','glow','invert'], 'lift'),
            ],
            'animation' => $this->animation((array)($value['animation'] ?? []), $default['animation']),
        ];
    }

    private function animation(array $value, array $default): array
    {
        return [
            'preset' => $this->choice($value['preset'] ?? $default['preset'], array_keys(BannerRegistry::animationPresets()), 'none'),
            'duration' => $this->number($value['duration'] ?? $default['duration'], 100, 5000),
            'delay' => $this->number($value['delay'] ?? $default['delay'], 0, 5000),
            'easing' => $this->choice($value['easing'] ?? 'ease-out', ['linear','ease','ease-in','ease-out','ease-in-out','cubic-bezier(.22,1,.36,1)'], 'ease-out'),
            'stagger' => $this->number($value['stagger'] ?? 0, 0, 500),
            'play_once' => $this->boolean($value['play_once'] ?? true),
            'disable_mobile' => $this->boolean($value['disable_mobile'] ?? false),
        ];
    }

    private function responsiveContent(array $value): array
    {
        $out = [];
        if (isset($value['align']) && in_array($value['align'], ['left','center','right'], true)) $out['align'] = $value['align'];
        foreach (['x','y','max_width','padding_x','padding_y','gap'] as $key) if (isset($value[$key]) && $value[$key] !== '') $out[$key] = (float)$value[$key];
        return $out;
    }

    private function imagePath($value): string
    {
        $path = ltrim(str_replace('\\', '/', trim((string)$value)), '/');
        if ($path === '') return '';
        if (str_contains($path, '..') || !preg_match('#^assets/[a-zA-Z0-9._/ -]+$#', $path)) {
            $this->errors[] = 'An image path is invalid.';
            return '';
        }
        return mb_substr($path, 0, 500);
    }

    private function imageMeta(array $value): array
    {
        return [
            'width' => (int)$this->number($value['width'] ?? 0, 0, 20000),
            'height' => (int)$this->number($value['height'] ?? 0, 0, 20000),
            'bytes' => (int)$this->number($value['bytes'] ?? 0, 0, 5242880),
        ];
    }

    private function safeUrl(string $value): string
    {
        $value = trim($value);
        if ($value === '') return '';
        if (preg_match('~^(?:https?://[^\s]+|mailto:[^\s]+|tel:[+0-9()\s-]+|\#[a-zA-Z0-9_-]*|[a-zA-Z0-9_./?=&%+\-]+)$~', $value) !== 1
            || preg_match('~^(?:javascript|data|vbscript):~i', $value)) {
            $this->errors[] = 'A button URL uses an unsupported protocol.';
            return '';
        }
        return mb_substr($value, 0, 500);
    }

    private function color($value, string $fallback): string
    {
        $value = trim((string)$value);
        return preg_match('/^#[0-9a-f]{6}$/i', $value) ? strtolower($value) : $fallback;
    }

    private function dateTime($value): string
    {
        $value = trim((string)$value);
        if ($value === '') return '';
        $time = strtotime($value);
        if ($time === false) {
            $this->errors[] = 'A slide schedule date is invalid.';
            return '';
        }
        return date('Y-m-d\TH:i', $time);
    }

    private function number($value, float $min, float $max): float
    {
        $number = is_numeric($value) ? (float)$value : $min;
        return max($min, min($max, $number));
    }

    private function boolean($value): bool
    {
        return filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false;
    }

    private function choice($value, array $allowed, string $fallback): string
    {
        return in_array((string)$value, $allowed, true) ? (string)$value : $fallback;
    }
}
