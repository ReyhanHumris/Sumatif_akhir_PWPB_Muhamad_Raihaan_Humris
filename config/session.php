<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function isUserLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'user';
}

// Check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
}

// Check if guide is logged in
function isGuideLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'guide';
}

// Get current user name
function getCurrentUserName() {
    if (isUserLoggedIn() || isAdminLoggedIn() || isGuideLoggedIn()) {
        return $_SESSION['user_name'] ?? 'User';
    }
    return null;
}

// Redirect if not logged in
function requireUserLogin() {
    if (!isUserLoggedIn()) {
        header('Location: login.html');
        exit();
    }
}

// Redirect if not admin
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: admin-login.html');
        exit();
    }
}

// Redirect if not guide
function requireGuideLogin() {
    if (!isGuideLoggedIn()) {
        header('Location: guide-login.html');
        exit();
    }
}
?>

