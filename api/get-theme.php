<?php
require_once '../config/settings.php';

header('Content-Type: application/json');

try {
    echo json_encode([
        'success' => true,
        'theme' => getThemeMode(),
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to load theme',
    ]);
}




