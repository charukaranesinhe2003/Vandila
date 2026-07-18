<?php
// services/AIContentImporter/ImportController.php

require_once __DIR__ . '/EntitySchemaRegistry.php';
require_once __DIR__ . '/TemplateGenerator.php';
require_once __DIR__ . '/StructuredBlockParser.php';
require_once __DIR__ . '/ContentSanitizer.php';
require_once __DIR__ . '/TypeConverter.php';
require_once __DIR__ . '/EntityValidator.php';

class ImportController {
    
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function handleRequest() {
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'ADMIN') {
            http_response_code(403);
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }

        $action = $_POST['action'] ?? '';

        try {
            switch ($action) {
                case 'get_template':
                    $this->getTemplate();
                    break;
                case 'parse_text':
                    $this->parseText();
                    break;
                case 'save_content':
                    $this->saveContent();
                    break;
                default:
                    throw new Exception("Unknown action");
            }
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    private function getTemplate() {
        $entityType = $_POST['entity_type'] ?? '';
        $operation = $_POST['operation'] ?? 'create';
        $recordId = isset($_POST['record_id']) ? (int)$_POST['record_id'] : null;
        
        $schema = EntitySchemaRegistry::getSchema($entityType);
        if (!$schema) throw new Exception("Invalid entity type");

        $existingData = null;
        if ($operation === 'update' && $recordId) {
            // Load existing data
            $stmt = $this->pdo->prepare("SELECT * FROM `{$schema['table']}` WHERE `{$schema['primary_key']}` = ?");
            $stmt->execute([$recordId]);
            $existingData = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$existingData) {
                throw new Exception("Record not found.");
            }
        }

        $template = TemplateGenerator::generateTemplate($entityType, $operation, $existingData, $recordId);
        
        echo json_encode(['success' => true, 'template' => $template]);
    }

    private function parseText() {
        $rawText = $_POST['raw_text'] ?? '';
        if (!$rawText) throw new Exception("No text provided.");

        $parsed = StructuredBlockParser::parse($rawText);
        $entityType = $parsed['entity_type'];
        $operation = $parsed['operation'];
        $recordId = $parsed['record_id'];
        
        $schema = EntitySchemaRegistry::getSchema($entityType);
        if (!$schema) throw new Exception("Could not detect valid entity type from parsed block.");

        $sanitized = ContentSanitizer::sanitize($parsed['fields'], $schema);
        $validationResult = EntityValidator::validate($sanitized, $schema);

        if (!$validationResult['valid']) {
            echo json_encode([
                'success' => false,
                'error' => "Validation failed. Please ensure all required fields are present.",
                'details' => $validationResult['errors']
            ]);
            return;
        }

        $validFields = $validationResult['validated_fields'];

        // Store draft
        $_SESSION['ai_draft_data'] = [
            'entity_type' => $entityType,
            'operation' => $operation,
            'record_id' => $recordId,
            'fields' => $validFields
        ];

        // Determine redirect URL
        $redirectUrl = 'admin_dashboard.php';
        if ($entityType === 'tour') {
            $redirectUrl = 'admin_tours.php?action=' . ($operation === 'update' ? "edit&id={$recordId}" : "create") . '&from_ai=1';
        } else if ($entityType === 'place' || $entityType === 'activity') {
            $redirectUrl = 'admin_places.php?action=' . ($operation === 'update' ? "edit&id={$recordId}" : "create") . '&from_ai=1';
        } else if ($entityType === 'destination') {
            $redirectUrl = 'admin_destinations.php?action=create&from_ai=1';
        } else if ($entityType === 'hotel') {
            $redirectUrl = 'admin_hotels.php?action=' . ($operation === 'update' ? "edit&id={$recordId}" : "create") . '&from_ai=1';
        } else if ($entityType === 'story') {
            $redirectUrl = 'admin_stories.php?from_ai=1';
        }

        echo json_encode([
            'success' => true,
            'message' => 'AI data parsed successfully!',
            'redirect_url' => $redirectUrl
        ]);
    }

    private function generateSlug(string $string, string $table) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
        
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM `$table` WHERE slug = ?");
        $stmt->execute([$slug]);
        if ($stmt->fetchColumn() > 0) {
            $slug .= '-' . time();
        }
        return $slug;
    }
}
