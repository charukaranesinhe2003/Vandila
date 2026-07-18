<?php
// services/AIContentImporter/CoordinateParser.php

class CoordinateParser {
    public static function parseLatitude(string $raw): ?float {
        $val = self::extractDecimal($raw);
        if ($val === null) return null;
        if ($val >= -90 && $val <= 90) return $val;
        return null; // Invalid range
    }

    public static function parseLongitude(string $raw): ?float {
        $val = self::extractDecimal($raw);
        if ($val === null) return null;
        if ($val >= -180 && $val <= 180) return $val;
        return null; // Invalid range
    }

    private static function extractDecimal(string $raw): ?float {
        // Strip everything except numbers, dot, minus
        $clean = preg_replace('/[^0-9\.-]/', '', $raw);
        if ($clean === '') return null;
        return (float)$clean;
    }
}
