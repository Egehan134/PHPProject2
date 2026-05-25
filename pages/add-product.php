<?php
/**
 * ===============================================
 * Add New Product Page
 * Member 2: Products CRUD
 * ===============================================
 * 
 * This page allows users to add a new product to inventory.
 * The form collects product details and saves them to the database.
 */

// Include database connection and session check
require_once '../config/db.php';
require_once '../includes/session-check.php';

// Set page title
$pageTitle = 'Add Product - Warehouse & Inventory Management System';

// Initialize variables
$suppliers = [];
$error_message = '';
$success_message = '';

try {
    // Fetch all suppliers for dropdown selection
    $stmt = $pdo->prepare("SELECT id, company_name FROM suppliers ORDER BY company_name");
    $stmt->execute();
    $suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    $error_message = "Error retrieving suppliers: " . $e->getMessage();
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get and trim form inputs
    $product_name = trim($_POST['product_name'] ?? '');
    $stock_quantity = intval($_POST['stock_quantity'] ?? 0);
    $critical_level = intval($_POST['critical_level'] ?? 10);
    $supplier_id = intval($_POST['supplier_id'] ?? 0);
    $price = floatval($_POST['price'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    
    // Validate form inputs
    if (empty($product_name)) {
        $error_message = 'Product name is required.';
    } elseif ($stock_quantity < 0) {
        $error_message = 'Stock quantity cannot be negative.';
    } elseif ($critical_level <= 0) {
        $error_message = 'Critical level must be greater than zero.';
    } elseif ($supplier_id <= 0) {
        $error_message = 'Please select a supplier.';
    } elseif ($price < 0) {
        $error_message = 'Price cannot be negative.';
    } else {
        try {
            // Prepare INSERT statement to add new product
            $stmt = $pdo->prepare("
                INSERT INTO products 
                (product_name, stock_quantity, critical_level, supplier_id, price, description)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            // Execute with form data
            $stmt->execute([
                $product_name,
                $stock_quantity,
                $critical_level,
                $supplier_id,
                $price,
                $description
            ]);
            
            // Redirect to products page with success message
            header("Location: products.php?success=added");
            exit();
            
        } catch (PDOException $e) {
            $error_message = "Database error: " . $e->getMessage();
        }
    }
}

// Include page header and sidebar
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<!-- Add Product Form Content -->
<div class="container-fluid">
    <!-- Page Header -->
    <div class="mb-4">
        <h1 class="display-6">
            <i class="bi bi-plus-circle"></i> Add New Product
        </h1>
        <p class="text-muted">Add a new product to the warehouse inventory</p>
    </div>

    <!-- Display Error Message -->
    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle"></i>
            <?php echo htmlspecialchars($error_message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Add Product Form -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Product Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="" class="needs-validation" novalidate>
                        
                        <!-- Product Name Field -->
                        <div class="mb-3">
                            <label for="product_name" class="form-label">
                                <i class="bi bi-box"></i> Product Name
                            </label>
                            <input type="text" class="form-control" id="product_name" 
                                   name="product_name" placeholder="e.g., Laptop Computer" 
                                   required>
                            <div class="invalid-feedback">
                                Product name is required.
                            </div>
                        </div>

                        <!-- Supplier Selection Field -->
                        <div class="mb-3">
                            <label for="supplier_id" class="form-label">
                                <i class="bi bi-shop"></i> Supplier
                            </label>
                            <select class="form-select" id="supplier_id" name="supplier_id" required>
                                <option value="" selected>-- Select a Supplier --</option>
                                <?php foreach ($suppliers as $supplier): ?>
                                    <option value="<?php echo $supplier['id']; ?>">
                                        <?php echo htmlspecialchars($supplier['company_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">
                                Please select a supplier.
                            </div>
                        </div>

                        <!-- Stock Quantity Field -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="stock_quantity" class="form-label">
                                    <i class="bi bi-box-seam"></i> Stock Quantity
                                </label>
                                <input type="number" class="form-control" id="stock_quantity" 
                                       name="stock_quantity" value="0" min="0" required>
                                <div class="invalid-feedback">
                                    Stock quantity must be a positive number.
                                </div>
                            </div>

                            <!-- Critical Level Field -->
                            <div class="col-md-6 mb-3">
                                <label for="critical_level" class="form-label">
                                    <i class="bi bi-exclamation-triangle"></i> Critical Level
                                </label>
                                <input type="number" class="form-control" id="critical_level" 
                                       name="critical_level" value="10" min="1" required>
                                <small class="text-muted">Alert when stock falls below this level</small>
                                <div class="invalid-feedback">
                                    Critical level must be at least 1.
                                </div>
                            </div>
                        </div>

                        <!-- Price Field -->
                        <div class="mb-3">
                            <label for="price" class="form-label">
                                <i class="bi bi-tag"></i> Price (USD)
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" id="price" 
                                       name="price" placeholder="0.00" step="0.01" 
                                       value="0" min="0" required>
                            </div>
                            <div class="invalid-feedback">
                                Price must be a valid number.
                            </div>
                        </div>

                        <!-- Description Field -->
                        <div class="mb-3">
                            <label for="description" class="form-label">
                                <i class="bi bi-file-text"></i> Description
                            </label>
                            <textarea class="form-control" id="description" name="description" 
                                      rows="4" placeholder="Enter product description"></textarea>
                        </div>

                        <!-- Form Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-plus-circle"></i> Add Product
                            </button>
                            <a href="products.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Sidebar -->
        <div class="col-lg-4">
            <div class="card bg-light">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Help</h5>
                </div>
                <div class="card-body">
                    <h6>Product Fields:</h6>
                    <ul class="small">
                        <li><strong>Product Name:</strong> The name of the product being added</li>
                        <li><strong>Supplier:</strong> The company supplying this product</li>
                        <li><strong>Stock Quantity:</strong> Current number of units in stock</li>
                        <li><strong>Critical Level:</strong> Minimum stock before alert is triggered</li>
                        <li><strong>Price:</strong> Unit price in USD</li>
                        <li><strong>Description:</strong> Additional product details</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Include page footer
require_once '../includes/footer.php';
?>
