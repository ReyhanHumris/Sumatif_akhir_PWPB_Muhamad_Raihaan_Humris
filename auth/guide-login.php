<?php
require_once '../config/database.php';
require_once '../config/session.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Validation
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Email tidak valid']);
    exit();
}

if (empty($password)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Password harus diisi']);
    exit();
}

try {
    $conn = getDBConnection();
    
    // Check guide in guides table
    $stmt = $conn->prepare("SELECT id, name, email, password, status FROM guides WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt->close();
        $conn->close();
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Email atau password salah']);
        exit();
    }
    
    $guide = $result->fetch_assoc();
    
    // Check if guide is active
    if ($guide['status'] !== 'active') {
        $stmt->close();
        $conn->close();
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Akun guide belum aktif. Silakan hubungi admin.']);
        exit();
    }
    
    // Verify password
    if (!password_verify($password, $guide['password'])) {
        $stmt->close();
        $conn->close();
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Email atau password salah']);
        exit();
    }
    
    // Set session
    $_SESSION['user_id'] = $guide['id'];
    $_SESSION['user_name'] = $guide['name'];
    $_SESSION['user_email'] = $guide['email'];
    $_SESSION['user_type'] = 'guide';
    
    $stmt->close();
    $conn->close();
    
    echo json_encode([
        'success' => true, 
        'message' => 'Login berhasil!',
        'redirect' => 'guide-dashboard.php'
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
}
?>





