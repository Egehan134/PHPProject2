<?php
/**
 * ===============================================
 * Session Verification and Role Authorization
 * Member 4: System & Session Management
 * ===============================================
 * 
 * This file should be included at the TOP of every protected page.
 * It verifies that the user is logged in and has proper authorization.
 * Usage: Include this file at the beginning of protected pages like:
 *        require_once '../includes/session-check.php';
 */

// Start PHP session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in (session variable exists)
if (!isset($_SESSION['user_id'])) {
    // User is not logged in, redirect to login page
    header("Location: ../pages/login.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit();
}

// Store user information from session for easy access
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_role = $_SESSION['user_role'];

/**
 * Function to check if current user has admin role
 * Returns true if user is admin, false otherwise
 */
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Function to require admin privileges
 * Terminates script if user is not admin
 */
function requireAdmin() {
    if (!isAdmin()) {
        die("Access denied. Admin privileges required.");
    }
}

/**
 * Function to check if current user has staff role
 * Returns true if user is staff, false otherwise
 */
function isStaff() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'staff';
}
?>
