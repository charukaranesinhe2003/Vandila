<?php

final class ExternalUrlHelper
{
    /**
     * Return a safe, absolute HTTP(S) URL or null when the value is unusable.
     * Protocol-less domains are treated as HTTPS.
     */
    public static function normalize(?string $value): ?string
    {
        $value = trim((string) $value);
        if ($value === '' || preg_match('/[\x00-\x20\x7F]/', $value)) {
            return null;
        }

        if (preg_match('/^[a-z][a-z0-9+.-]*:/i', $value)) {
            if (!preg_match('/^https?:\/\//i', $value)) {
                return null;
            }
        } else {
            $value = 'https://' . ltrim($value, '/');
        }

        if (!filter_var($value, FILTER_VALIDATE_URL)) {
            return null;
        }

        $parts = parse_url($value);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = (string) ($parts['host'] ?? '');

        if (!in_array($scheme, ['http', 'https'], true) || $host === '') {
            return null;
        }

        return $value;
    }
}
