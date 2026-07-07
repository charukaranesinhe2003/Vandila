<?php
require_once __DIR__ . '/config/init.php';

header('Content-Type: application/json');

try {
    $service = vt_currency_service();
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $input = [];

    if ($method === 'POST') {
        $raw = file_get_contents('php://input');
        $input = json_decode($raw ?: '{}', true);
        if (!is_array($input)) {
            $input = $_POST;
        }
        if (!empty($input['currency'])) {
            $service->setCurrency((string)$input['currency']);
        }
    } elseif (!empty($_GET['currency'])) {
        $service->setCurrency((string)$_GET['currency']);
    }

    $force = !empty($_GET['refresh']) || !empty($input['refresh']);
    echo json_encode(['success' => true] + $service->payload($force));
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Unable to load currency rates.']);
}
