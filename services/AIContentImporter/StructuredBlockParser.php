<?php
// services/AIContentImporter/StructuredBlockParser.php

class StructuredBlockParser {

    /**
     * Parses the strict block text format and returns an array of extracted fields.
     */
    public static function parse(string $rawText): array {
        $result = [
            'entity_type' => null,
            'operation' => null,
            'record_id' => null,
            'fields' => [],
            'unrecognized' => [],
            'raw_text' => $rawText
        ];

        // 1. Normalize line endings
        $text = str_replace(["\r\n", "\r"], "\n", $rawText);
        
        // 2. Extract block
        if (preg_match('/=== VANDILA_CONTENT_START ===(.*?)=== VANDILA_CONTENT_END ===/is', $text, $matches)) {
            $content = trim($matches[1]);
        } else {
            // Try fallback parsing if the block markers were stripped
            $content = trim($text);
            // If it still doesn't look like our format, throw error
            if (strpos($content, 'ENTITY_TYPE:') === false && strpos($content, '[') === false) {
                throw new Exception("Could not find VANDILA_CONTENT_START/END markers, and text does not resemble the required format.");
            }
        }

        // 3. Extract Metadata
        if (preg_match('/ENTITY_TYPE:\s*([a-zA-Z0-9_]+)/i', $content, $m)) {
            $result['entity_type'] = strtolower(trim($m[1]));
        }
        if (preg_match('/OPERATION:\s*([a-zA-Z0-9_]+)/i', $content, $m)) {
            $result['operation'] = strtolower(trim($m[1]));
        }
        if (preg_match('/RECORD_ID:\s*([0-9]+)/i', $content, $m)) {
            $result['record_id'] = (int)trim($m[1]);
        }

        // 4. Extract fields based on [field_name]
        $sections = preg_split('/^\[([a-zA-Z0-9_]+)\]$/m', $content, -1, PREG_SPLIT_DELIM_CAPTURE);
        
        // $sections[0] is the metadata before the first [field_name].
        // Then it alternates: $sections[1] = field1, $sections[2] = content1, $sections[3] = field2, $sections[4] = content2, etc.
        for ($i = 1; $i < count($sections); $i += 2) {
            $key = strtolower(trim($sections[$i]));
            $fieldContent = trim($sections[$i+1] ?? '');
            
            // Extract the 'value:' part
            // It might be single line or multiline
            if (preg_match('/^value:\s*(.*?)(?=\n(?:description|required|allowed_values):|$)/is', $fieldContent, $valMatch)) {
                $value = trim($valMatch[1]);
                $result['fields'][$key] = $value;
            } else {
                // Fallback: just try to grab everything after value:
                if (preg_match('/^value:\s*(.*)/is', $fieldContent, $valMatch)) {
                    $result['fields'][$key] = trim($valMatch[1]);
                } else {
                    $result['fields'][$key] = ''; // Could not find value: marker
                }
            }
        }

        return $result;
    }
}
