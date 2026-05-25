<?php
/**
 * ===============================================
 * Sidebar Navigation Menu
 * Member 1: Interface and Template
 * ===============================================
 * 
 * This sidebar contains the main navigation menu.
 * It is included after header.php on pages with session.
 * Include this file with: require_once '../includes/sidebar.php';
 */
?>

<!-- Sidebar Navigation -->
<aside class="bg-light p-3" style="width: 250px; min-height: 500px;">
    <div class="sidebar-sticky">
        <!-- Navigation Menu List -->
        <ul class="nav flex-column">
            <!-- Dashboard Link -->
            <li class="nav-item mb-2">
                <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], 'index.php') !== false ? 'active' : ''; ?>" 
                   href="../pages/index.php">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>
            </li>
            
            <!-- Products Management Section -->
            <li class="nav-item mb-2">
                <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], 'product') !== false ? 'active' : ''; ?>" 
                   href="../pages/products.php">
                    <i class="bi bi-box"></i> Products
                </a>
            </li>
            
            <!-- Suppliers Management Section -->
            <li class="nav-item mb-2">
                <a class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], 'supplier') !== false ? 'active' : ''; ?>" 
                   href="../pages/suppliers.php">
                    <i class="bi bi-shop"></i> Suppliers
                </a>
            </li>
            
            <!-- Admin-only section separator -->
            <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                <hr class="my-3">
                
                <!-- Admin Panel (only visible to admin users) -->
                <li class="nav-item mb-2">
                    <span class="nav-link text-muted">
                        <i class="bi bi-gear"></i> Admin Panel
                    </span>
                </li>
                
                <li class="nav-item mb-2">
                    <a class="nav-link ps-4" href="#">
                        <i class="bi bi-person-check"></i> User Management
                    </a>
                </li>
            <?php endif; ?>
        </ul>
        
        <!-- Sidebar Footer -->
        <hr class="my-4">
        <small class="text-muted d-block">
            <i class="bi bi-info-circle"></i> System v1.0
        </small>
    </div>
</aside>

<!-- Main Content Area -->
<main class="flex-grow-1 p-4" style="overflow-y: auto;">
