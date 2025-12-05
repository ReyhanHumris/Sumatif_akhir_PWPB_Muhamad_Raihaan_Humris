<?php
require_once '../config/session.php';
require_once '../config/settings.php';

header('Content-Type: application/json');

if (!isAdminLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

$theme = strtolower(trim($_POST['theme'] ?? ''));

try {
    updateThemeMode($theme);
    echo json_encode([
        'success' => true,
        'theme' => $theme,
        'message' => 'Tema berhasil diperbarui',
    ]);
} catch (InvalidArgumentException $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan tema']);
}




