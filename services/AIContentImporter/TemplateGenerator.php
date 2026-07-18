<?php
// services/AIContentImporter/TemplateGenerator.php

require_once __DIR__ . '/EntitySchemaRegistry.php';

class TemplateGenerator {

    public static function generateTemplate(string $entityType, string $operation, ?array $existingData = null, ?int $recordId = null): string {
        $schema = EntitySchemaRegistry::getSchema($entityType);
        if (!$schema) {
            throw new Exception("Invalid entity type: {$entityType}");
        }

        $isUpdate = ($operation === 'update');

        $out = "You are an expert Sri Lankan travel copywriter and data formatter. Your task is to output a single structured Vandila format block containing factual, engaging, and professional tourism content.\n\n";
        
        $out .= "=== RULES ===\n";
        $out .= "1. ONLY output the text exactly between the === VANDILA_CONTENT_START === and === VANDILA_CONTENT_END === markers. Do not add conversational text or markdown code fences (like ```text) around the block.\n";
        $out .= "2. Preserve all [field_keys] exactly as provided. Do not rename them or add new ones.\n";
        $out .= "3. Format your answers directly after 'value:' on the same line, or on the next line for long text.\n";
        if ($isUpdate) {
            $out .= "4. PRESERVE existing values unless specifically instructed to change them.\n";
        }
        $out .= "5. Do not invent details like IDs, passwords, or image paths.\n";
        $out .= "6. Ensure all coordinates are valid decimal degrees (e.g. 7.9570).\n";
        $out .= "7. Leave a field blank if you do not have factual information for it.\n\n";

        $out .= "=== VANDILA_CONTENT_START ===\n";
        $out .= "ENTITY_TYPE: {$entityType}\n";
        $out .= "OPERATION: {$operation}\n";
        if ($isUpdate && $recordId) {
            $out .= "RECORD_ID: {$recordId}\n";
        }
        $out .= "FORMAT_VERSION: 1.0\n\n";

        foreach ($schema['fields'] as $key => $field) {
            if (empty($field['ai_editable'])) continue;

            $out .= "[{$key}]\n";
            
            $value = "";
            if ($isUpdate && $existingData !== null && isset($existingData[$key])) {
                $value = $existingData[$key];
                if (is_array($value)) {
                    $value = implode("\n", $value);
                }
            } elseif (isset($field['default'])) {
                $value = $field['default'];
            }

            if ($field['type'] === 'longtext' || $field['type'] === 'json_list' || $field['type'] === 'json_array') {
                $out .= "value:\n" . ($value ? $value . "\n" : "\n");
            } else {
                $out .= "value: {$value}\n";
            }
            
            $out .= "description: " . ($field['description'] ?? $field['label']) . "\n";
            $out .= "required: " . ($field['required'] ? 'yes' : 'no') . "\n";
            
            if (!empty($field['allowed_values'])) {
                $out .= "allowed_values: " . implode(' | ', $field['allowed_values']) . "\n";
            }
            
            $out .= "\n";
        }

        $out .= "=== VANDILA_CONTENT_END ===\n";

        return $out;
    }
}
