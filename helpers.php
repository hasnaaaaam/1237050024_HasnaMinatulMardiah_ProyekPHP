<?php

/**
 * Helper functions for the application
 */

// Secure session initialization
function secureSession() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
        // Set session cookie parameters
        session_set_cookie_params([
            'httponly' => true,
            'secure' => isset($_SERVER['HTTPS']),
            'samesite' => 'Lax'
        ]);
    }
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['username']) && isset($_SESSION['id']);
}

// Redirect to login if not authenticated
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// XSS Protection - Escape output
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Sanitize input
function sanitizeInput($input) {
    return trim(stripslashes($input));
}

// Validate email
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Validate username
function isValidUsername($username) {
    return strlen($username) >= 3 && strlen($username) <= 50 && 
           preg_match('/^[a-zA-Z0-9_\-\.]+$/', $username);
}

// Validate password strength
function isStrongPassword($password) {
    return strlen($password) >= 6;
}

// Logout user
function logoutUser() {
    session_destroy();
    header("Location: index.php");
    exit();
}

// Get user by ID
function getUserById($conn, $id) {
    $stmt = $conn->prepare("SELECT id, username, email FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Check if email exists
function emailExists($conn, $email) {
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows > 0;
}

?>
