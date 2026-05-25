<?php
/**
 * ===============================================
 * Edit Product Page
 * Member 2: Products CRUD
 * ===============================================
 * 
 * This page allows users to edit an existing product's details.
 * Users can modify product information and save changes to database.
 */

// Include database connection and session check
require_once '../config/db.php';
require_once '../includes/session-check.php';

// Set page title
$pageTitle = 'Edit Product - Warehouse & Inventory Management System';

// Initialize variables
$product = [];
$suppliers = [];
$error_message = '';
$success_message = '';
$product_id = intval($_GET['id'] ?? 0);

// Validate product ID
if ($product_id <= 0) {
    die("Invalid product ID.");
}

try {
    // Fetch the product to edit
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Check if product exists
    if (!$product) {
        die("Product not found.");
    }
    
    // Fetch all suppliers for dropdown
    $stmt = $pdo->prepare("SELECT id, company_name FROM suppliers ORDER BY company_name");
    $stmt->execute();
    $suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// Check if form was submitted for updating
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
            // Prepare UPDATE statement
            $stmt = $pdo->prepare("
                UPDATE products 
                SET product_name = ?,
                    stock_quantity = ?,
                    critical_level = ?,
                    supplier_id = ?,
                    price = ?,
                    description = ?
                WHERE id = ?
            ");
            
            // Execute with form data
            $stmt->execute([
                $product_name,
                $stock_quantity,
                $critical_level,
                $supplier_id,
                $price,
                $description,
                $product_id
            ]);
            
            // Redirect to products page with success message
            header("Location: products.php?success=updated");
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

<!-- Edit Product Form Content -->
<div class="container-fluid">
    <!-- Page Header -->
    <div class="mb-4">
        <h1 class="display-6">
            <i class="bi bi-pencil-square"></i> Edit Product
        </h1>
        <p class="text-muted">Update product details and information</p>
    </div>

    <!-- Display Error Message -->
    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle"></i>
            <?php echo htmlspecialchars($error_message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Edit Product Form -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        Product: <?php echo htmlspecialchars($product['product_name']); ?>
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="" class="needs-validation" novalidate>
                        
                        <!-- Product Name Field -->
                        <div class="mb-3">
                            <label for="product_name" class="form-label">
                                <i class="bi bi-box"></i> Product Name
                            </label>
                            <input type="text" class="form-control" id="product_name" 
                                   name="product_name" 
                                   value="<?php echo htmlspecialchars($product['product_name']); ?>" 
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
                                    <option value="<?php echo $supplier['id']; ?>"
                                            <?php echo $supplier['id'] == $product['supplier_id'] ? 'selected' : ''; ?>>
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
                                       name="stock_quantity" 
                                       value="<?php echo $product['stock_quantity']; ?>" 
                                       min="0" required>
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
                                       name="critical_level" 
                                       value="<?php echo $product['critical_level']; ?>" 
                                       min="1" required>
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
                                       name="price" 
                                       value="<?php echo number_format($product['price'], 2); ?>" 
                                       step="0.01" min="0" required>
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
                                      rows="4"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                        </div>

                        <!-- Product Metadata -->
                        <div class="alert alert-info">
                            <small>
                                <strong>Created:</strong> <?php echo $product['created_at']; ?><br>
                                <strong>Last Updated:</strong> <?php echo $product['updated_at']; ?>
                            </small>
                        </div>

                        <!-- Form Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Save Changes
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
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Product Info</h5>
                </div>
                <div class="card-body">
                    <p class="mb-3">
                        <strong>ID:</strong> #<?php echo $product['id']; ?>
                    </p>
                    <p class="mb-3">
                        <strong>Status:</strong>
                        <?php 
                        if ($product['stock_quantity'] < $product['critical_level']) {
                            echo '<span class="badge bg-danger">Low Stock</span>';
                        } else {
                            echo '<span class="badge bg-success">In Stock</span>';
                        }
                        ?>
                    </p>
                    <hr>
                    <h6>Quick Actions:</h6>
                    <a href="products.php" class="btn btn-sm btn-outline-secondary w-100 mb-2">
                        <i class="bi bi-arrow-left"></i> Back to Products
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Include page footer
require_once '../includes/footer.php';
?>
