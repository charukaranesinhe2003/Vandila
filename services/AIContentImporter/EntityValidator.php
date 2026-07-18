<?php
// services/AIContentImporter/EntityValidator.php

class EntityValidator {
    public static function validate(array $sanitizedFields, array $schema): array {
        $errors = [];
        $validated = [];
        $unrecognized = [];

        // 1. Check all required fields
        foreach ($schema['fields'] as $key => $fieldDef) {
            $value = $sanitizedFields[$key] ?? null;

            if ($fieldDef['required'] && ($value === null || $value === '')) {
                $errors[$key] = "Field is required.";
            }
        }

        // 2. Validate extracted fields
        foreach ($sanitizedFields as $key => $value) {
            if (!isset($schema['fields'][$key])) {
                $unrecognized[$key] = $value;
                continue;
            }

            $fieldDef = $schema['fields'][$key];

            // If empty and not required, it's valid
            if (($value === null || $value === '') && !$fieldDef['required']) {
                $validated[$key] = null;
                continue;
            }

            // Type checks
            if ($value !== null) {
                if ($fieldDef['type'] === 'decimal' && !is_numeric($value)) {
                    $errors[$key] = "Must be a decimal number.";
                }
                if ($fieldDef['type'] === 'integer' && !is_int($value)) {
                    $errors[$key] = "Must be an integer.";
                }
                if ($fieldDef['type'] === 'enum') {
                    $allowed = $fieldDef['allowed_values'] ?? [];
                    if (!in_array($value, $allowed, true)) {
                        $errors[$key] = "Invalid option. Allowed: " . implode(', ', $allowed);
                    }
                }
            }

            if (!isset($errors[$key])) {
                $validated[$key] = $value;
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'validated_fields' => $validated,
            'unrecognized' => $unrecognized
        ];
    }
}
