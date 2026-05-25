<?php
/**
 * ===============================================
 * Dashboard / Homepage
 * Member 4: System & Session Management
 * ===============================================
 * 
 * This is the main dashboard page shown after login.
 * Displays overview information and low stock warnings.
 */

// Include database connection and session check
require_once '../config/db.php';
require_once '../includes/session-check.php';

// Set page title
$pageTitle = 'Dashboard - Warehouse & Inventory Management System';

// Initialize variables
$total_products = 0;
$total_suppliers = 0;
$low_stock_products = [];

try {
    // Get total number of products
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM products");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_products = $result['total'] ?? 0;
    
    // Get total number of suppliers
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM suppliers");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_suppliers = $result['total'] ?? 0;
    
    // Get products with low stock (below critical level)
    // This query joins products with suppliers to show supplier information
    $stmt = $pdo->prepare("
        SELECT 
            p.id,
            p.product_name,
            p.stock_quantity,
            p.critical_level,
            s.company_name
        FROM products p
        INNER JOIN suppliers s ON p.supplier_id = s.id
        WHERE p.stock_quantity < p.critical_level
        ORDER BY p.stock_quantity ASC
    ");
    $stmt->execute();
    $low_stock_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // Handle database errors
    $error_message = "Error retrieving dashboard data: " . $e->getMessage();
}

// Include page header
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<!-- Dashboard Content -->
<div class="container-fluid">
    <!-- Page Title -->
    <div class="mb-4">
        <h1 class="display-6">
            <i class="bi bi-speedometer2"></i> Dashboard
        </h1>
        <p class="text-muted">Welcome, <?php echo htmlspecialchars($user_name); ?></p>
    </div>

    <!-- Statistics Cards Row -->
    <div class="row mb-4">
        <!-- Total Products Card -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card border-start border-primary border-3">
                <div class="card-body">
                    <h6 class="card-title text-muted">Total Products</h6>
                    <h2 class="card-text text-primary"><?php echo $total_products; ?></h2>
                    <small class="text-muted">Items in inventory</small>
                </div>
            </div>
        </div>
        
        <!-- Total Suppliers Card -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card border-start border-success border-3">
                <div class="card-body">
                    <h6 class="card-title text-muted">Total Suppliers</h6>
                    <h2 class="card-text text-success"><?php echo $total_suppliers; ?></h2>
                    <small class="text-muted">Active suppliers</small>
                </div>
            </div>
        </div>
        
        <!-- Low Stock Products Count Card -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card border-start border-danger border-3">
                <div class="card-body">
                    <h6 class="card-title text-muted">Low Stock Items</h6>
                    <h2 class="card-text text-danger"><?php echo count($low_stock_products); ?></h2>
                    <small class="text-muted">Below critical level</small>
                </div>
            </div>
        </div>
        
        <!-- User Role Card -->
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card border-start border-info border-3">
                <div class="card-body">
                    <h6 class="card-title text-muted">Your Role</h6>
                    <h2 class="card-text text-info text-capitalize"><?php echo htmlspecialchars($user_role); ?></h2>
                    <small class="text-muted">System access level</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Low Stock Warning Section -->
    <div class="row">
        <div class="col-12">
            <!-- Section Title -->
            <h3 class="mb-3">
                <i class="bi bi-exclamation-triangle"></i> Low Stock Alert
            </h3>

            <!-- Check if there are any low stock products -->
            <?php if (count($low_stock_products) > 0): ?>
                <!-- Low Stock Products Table -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th><i class="bi bi-box"></i> Product Name</th>
                                <th><i class="bi bi-shop"></i> Supplier</th>
                                <th>Current Stock</th>
                                <th>Critical Level</th>
                                <th>Shortage</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Loop through low stock products -->
                            <?php foreach ($low_stock_products as $product): ?>
                                <?php
                                    // Calculate how much stock is needed to reach critical level
                                    $shortage = $product['critical_level'] - $product['stock_quantity'];
                                ?>
                                <tr class="border-danger border-start border-3">
                                    <td>
                                        <strong><?php echo htmlspecialchars($product['product_name']); ?></strong>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($product['company_name']); ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-danger">
                                            <?php echo $product['stock_quantity']; ?> units
                                        </span>
                                    </td>
                                    <td>
                                        <?php echo $product['critical_level']; ?> units
                                    </td>
                                    <td>
                                        <span class="low-stock-badge">
                                            -<?php echo $shortage; ?> units
                                        </span>
                                    </td>
                                    <td>
                                        <a href="edit-product.php?id=<?php echo $product['id']; ?>" 
                                           class="btn btn-sm btn-primary">
                                            <i class="bi bi-pencil"></i> Update Stock
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <!-- No Low Stock Alert -->
                <div class="alert alert-success" role="alert">
                    <i class="bi bi-check-circle"></i>
                    <strong>All Clear!</strong> All products are above their critical stock levels.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
// Include page footer
require_once '../includes/footer.php';
?>
