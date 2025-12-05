<?php
require_once '../config/session.php';
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isUserLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$trip_id = intval($data['trip_id'] ?? 0);

if ($trip_id <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid trip ID']);
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    $conn = getDBConnection();
    
    // Check if already saved
    $stmt = $conn->prepare("SELECT id FROM user_itineraries WHERE user_id = ? AND trip_guide_id = ?");
    $stmt->bind_param("ii", $user_id, $trip_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $saved = $result->num_rows > 0;
    $stmt->close();
    
    if ($saved) {
        // Remove from saved
        $stmt = $conn->prepare("DELETE FROM user_itineraries WHERE user_id = ? AND trip_guide_id = ?");
        $stmt->bind_param("ii", $user_id, $trip_id);
        $stmt->execute();
        $stmt->close();
        
        echo json_encode(['success' => true, 'saved' => false, 'message' => 'Itinerary dihapus dari tersimpan']);
    } else {
        // Add to saved
        $stmt = $conn->prepare("INSERT INTO user_itineraries (user_id, trip_guide_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $user_id, $trip_id);
        $stmt->execute();
        $stmt->close();
        
        echo json_encode(['success' => true, 'saved' => true, 'message' => 'Itinerary disimpan']);
    }
    
    $conn->close();
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>





