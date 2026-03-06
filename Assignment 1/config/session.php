<?php
/*
 * Session Configuration
 */
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/*
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/*
 * Require login - redirect to login page if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: /Assignment%201/views/auth/login.php");
        exit();
    }
}

/*
 * Get current user ID
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/*
 * Get current username
 */
function getCurrentUsername() {
    return $_SESSION['username'] ?? null;
}

/*
 * Logout user
 */
function logout() {
    session_destroy();
    header("Location: /Assignment%201/views/auth/login.php");
    exit();
}
?>
