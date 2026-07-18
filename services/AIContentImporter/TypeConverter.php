<?php
// services/AIContentImporter/TypeConverter.php
require_once __DIR__ . '/CoordinateParser.php';

class TypeConverter {
    public static function convert(string $rawValue, array $fieldDef) {
        $type = $fieldDef['type'] ?? 'string';
        $val = trim($rawValue);
        
        if ($val === '') {
            return null; // Empty strings become null during parsing
        }

        switch ($type) {
            case 'boolean':
                $lower = strtolower($val);
                if (in_array($lower, ['1', 'true', 'yes', 'y', 'on', 'active'])) return 1;
                if (in_array($lower, ['0', 'false', 'no', 'n', 'off', 'inactive'])) return 0;
                return null;
            case 'decimal':
                if (strpos(strtolower($fieldDef['label'] ?? ''), 'latitude') !== false) {
                    return CoordinateParser::parseLatitude($val);
                }
                if (strpos(strtolower($fieldDef['label'] ?? ''), 'longitude') !== false) {
                    return CoordinateParser::parseLongitude($val);
                }
                $clean = preg_replace('/[^0-9\.-]/', '', $val);
                return $clean === '' ? null : (float)$clean;
            case 'integer':
                $clean = preg_replace('/[^0-9-]/', '', $val);
                return $clean === '' ? null : (int)$clean;
            case 'json_list':
                // AI usually returns bulleted lists (- item 1 \n - item 2)
                $lines = explode("\n", $val);
                $list = [];
                foreach ($lines as $line) {
                    $line = trim(preg_replace('/^[-*\x{2022}]\s*/u', '', trim($line))); // Remove bullets
                    if ($line !== '') {
                        $list[] = $line;
                    }
                }
                return json_encode($list);
            case 'json_array':
                // Try to parse the raw JSON string
                // AI might wrap in markdown code blocks like ```json ... ```
                $cleanJson = preg_replace('/```(?:json)?|```/i', '', $val);
                $decoded = json_decode(trim($cleanJson), true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    return $decoded;
                }
                return null;
            case 'enum':
                $allowed = $fieldDef['allowed_values'] ?? [];
                $lower = strtolower($val);
                foreach ($allowed as $a) {
                    if (strtolower($a) === $lower) {
                        return $a; // return exact case from schema
                    }
                }
                return null; // Invalid enum
            case 'string':
            case 'longtext':
            default:
                return $val;
        }
    }
}
