<?php
/**
 * ===============================================
 * Products List Page
 * Member 2: Products CRUD
 * ===============================================
 * 
 * This page displays all products in a table format.
 * Users can view, edit, and delete products from this page.
 */

// Include database connection and session check
require_once '../config/db.php';
require_once '../includes/session-check.php';

// Set page title
$pageTitle = 'Products - Warehouse & Inventory Management System';

// Initialize variables
$products = [];
$error_message = '';
$success_message = '';

// Check for success/error messages from form submission
if (isset($_GET['success'])) {
    $success_message = 'Product ' . htmlspecialchars($_GET['success']) . ' successfully!';
}
if (isset($_GET['error'])) {
    $error_message = 'Error: ' . htmlspecialchars($_GET['error']);
}

try {
    // Prepare SQL query to fetch all products with supplier information
    $stmt = $pdo->prepare("
        SELECT 
            p.id,
            p.product_name,
            p.stock_quantity,
            p.critical_level,
            p.price,
            s.company_name,
            p.created_at
        FROM products p
        INNER JOIN suppliers s ON p.supplier_id = s.id
        ORDER BY p.created_at DESC
    ");
    
    // Execute the prepared statement
    $stmt->execute();
    
    // Fetch all products as associative array
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // Handle database errors
    $error_message = "Error retrieving products: " . $e->getMessage();
}

// Include page header and sidebar
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<!-- Products List Content -->
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="display-6">
                <i class="bi bi-box"></i> Products Management
            </h1>
            <p class="text-muted">View and manage all inventory products</p>
        </div>
        <!-- Add New Product Button -->
        <a href="add-product.php" class="btn btn-success btn-lg">
            <i class="bi bi-plus-circle"></i> Add New Product
        </a>
    </div>

    <!-- Display Success Message -->
    <?php if (!empty($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i>
            <?php echo $success_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Display Error Message -->
    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle"></i>
            <?php echo $error_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Products Table -->
    <?php if (count($products) > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <!-- Table Header -->
                <thead class="table-light">
                    <tr>
                        <th><i class="bi bi-hash"></i> ID</th>
                        <th><i class="bi bi-box"></i> Product Name</th>
                        <th><i class="bi bi-shop"></i> Supplier</th>
                        <th>Stock Quantity</th>
                        <th>Critical Level</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                
                <!-- Table Body -->
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <?php
                            // Determine stock status (low or normal)
                            $stock_status = $product['stock_quantity'] < $product['critical_level'] ? 'danger' : 'success';
                            $stock_text = $product['stock_quantity'] < $product['critical_level'] ? 'Low Stock' : 'In Stock';
                        ?>
                        <tr>
                            <!-- Product ID -->
                            <td>
                                <strong>#<?php echo $product['id']; ?></strong>
                            </td>
                            
                            <!-- Product Name -->
                            <td>
                                <?php echo htmlspecialchars($product['product_name']); ?>
                            </td>
                            
                            <!-- Supplier Name -->
                            <td>
                                <small class="text-muted">
                                    <?php echo htmlspecialchars($product['company_name']); ?>
                                </small>
                            </td>
                            
                            <!-- Stock Quantity -->
                            <td>
                                <strong><?php echo $product['stock_quantity']; ?></strong> units
                            </td>
                            
                            <!-- Critical Level -->
                            <td>
                                <?php echo $product['critical_level']; ?> units
                            </td>
                            
                            <!-- Price -->
                            <td>
                                $<?php echo number_format($product['price'], 2); ?>
                            </td>
                            
                            <!-- Stock Status Badge -->
                            <td>
                                <span class="badge bg-<?php echo $stock_status; ?>">
                                    <?php echo $stock_text; ?>
                                </span>
                            </td>
                            
                            <!-- Action Buttons -->
                            <td class="action-buttons">
                                <!-- Edit Button -->
                                <a href="edit-product.php?id=<?php echo $product['id']; ?>" 
                                   class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                
                                <!-- Delete Button -->
                                <a href="delete-product.php?id=<?php echo $product['id']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirmDelete('<?php echo htmlspecialchars($product['product_name']); ?>');">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <!-- No Products Message -->
        <div class="alert alert-info" role="alert">
            <i class="bi bi-info-circle"></i>
            <strong>No products found.</strong> 
            <a href="add-product.php">Add your first product</a>
        </div>
    <?php endif; ?>
</div>

<?php
// Include page footer
require_once '../includes/footer.php';
?>
