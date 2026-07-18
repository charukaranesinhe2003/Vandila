<?php
// services/AIContentImporter/ContentSanitizer.php

class ContentSanitizer {
    public static function sanitize(array $parsedFields, array $schema): array {
        $sanitized = [];
        foreach ($parsedFields as $key => $value) {
            $fieldDef = $schema['fields'][$key] ?? null;
            if (!$fieldDef || $value === null) {
                // Keep the raw value if not found in schema or if null, handled by validator later
                $sanitized[$key] = $value;
                continue;
            }

            // Type conversion
            $val = TypeConverter::convert($value, $fieldDef);

            // Sanitization (prevent XSS)
            if (is_string($val)) {
                if ($fieldDef['type'] === 'longtext' && stripos($fieldDef['description'] ?? '', 'HTML') !== false) {
                    // Allow simple HTML, strip scripts
                    $val = self::sanitizeHtml($val);
                } else {
                    // Plain text: encode entities
                    // but don't double encode if already encoded
                    $val = htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
                }
            }
            
            $sanitized[$key] = $val;
        }
        return $sanitized;
    }

    private static function sanitizeHtml(string $html): string {
        // Very basic script stripping
        $html = preg_replace('#<script(.*?)>(.*?)</script>#is', '', $html);
        $html = preg_replace('#<iframe(.*?)>(.*?)</iframe>#is', '', $html);
        $html = preg_replace('#onload="([^"]*)"#i', '', $html);
        $html = preg_replace('#onerror="([^"]*)"#i', '', $html);
        $html = preg_replace('#javascript:#i', '', $html);
        return trim($html);
    }
}
