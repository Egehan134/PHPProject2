<?php
/**
 * ===============================================
 * Website Header Template
 * Member 1: Interface and Template
 * ===============================================
 * 
 * This header file contains the HTML structure and Bootstrap navbar.
 * It is included at the top of every page to maintain consistent design.
 * Include this file with: require_once '../includes/header.php';
 */

// Start session if not already started (for navbar user info)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta tags for responsive design and character encoding -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Page title (can be overridden in individual pages) -->
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Warehouse & Inventory Management System'; ?></title>
    
    <!-- Bootstrap 5 CSS Framework from CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons for UI elements -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Custom CSS for additional styling -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <!-- Brand Logo -->
            <a class="navbar-brand fw-bold" href="../pages/index.php">
                <i class="bi bi-building"></i> Warehouse & Inventory System
            </a>
            
            <!-- Responsive Toggle Button for Mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Navbar Links (Right Side) -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <!-- Check if user is logged in to show user info -->
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <span class="navbar-text text-light me-3">
                                <i class="bi bi-person-circle"></i>
                                <?php echo htmlspecialchars($_SESSION['user_name']); ?> 
                                <span class="badge bg-info"><?php echo htmlspecialchars($_SESSION['user_role']); ?></span>
                            </span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/logout.php">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        </li>
                    <?php else: ?>
                        <!-- Show login link if not logged in -->
                        <li class="nav-item">
                            <a class="nav-link" href="../pages/login.php">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Main Content Container -->
    <div class="d-flex flex-grow-1">
