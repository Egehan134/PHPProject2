<?php
/**
 * ===============================================
 * Edit Supplier Page
 * Member 3: Suppliers CRUD
 * ===============================================
 * 
 * This page allows users to edit an existing supplier's details.
 * Users can modify supplier information and save changes to database.
 */

// Include database connection and session check
require_once '../config/db.php';
require_once '../includes/session-check.php';

// Set page title
$pageTitle = 'Edit Supplier - Warehouse & Inventory Management System';

// Initialize variables
$supplier = [];
$error_message = '';
$success_message = '';
$supplier_id = intval($_GET['id'] ?? 0);

// Validate supplier ID
if ($supplier_id <= 0) {
    die("Invalid supplier ID.");
}

try {
    // Fetch the supplier to edit
    $stmt = $pdo->prepare("SELECT * FROM suppliers WHERE id = ?");
    $stmt->execute([$supplier_id]);
    $supplier = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Check if supplier exists
    if (!$supplier) {
        die("Supplier not found.");
    }
    
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// Check if form was submitted for updating
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get and trim form inputs
    $company_name = trim($_POST['company_name'] ?? '');
    $contact_name = trim($_POST['contact_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    
    // Validate form inputs
    if (empty($company_name)) {
        $error_message = 'Company name is required.';
    } elseif (empty($contact_name)) {
        $error_message = 'Contact person name is required.';
    } elseif (empty($phone)) {
        $error_message = 'Phone number is required.';
    } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } else {
        try {
            // Prepare UPDATE statement
            $stmt = $pdo->prepare("
                UPDATE suppliers 
                SET company_name = ?,
                    contact_name = ?,
                    phone = ?,
                    email = ?,
                    address = ?
                WHERE id = ?
            ");
            
            // Execute with form data
            $stmt->execute([
                $company_name,
                $contact_name,
                $phone,
                $email,
                $address,
                $supplier_id
            ]);
            
            // Redirect to suppliers page with success message
            header("Location: suppliers.php?success=updated");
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

<!-- Edit Supplier Form Content -->
<div class="container-fluid">
    <!-- Page Header -->
    <div class="mb-4">
        <h1 class="display-6">
            <i class="bi bi-pencil-square"></i> Edit Supplier
        </h1>
        <p class="text-muted">Update supplier details and information</p>
    </div>

    <!-- Display Error Message -->
    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle"></i>
            <?php echo htmlspecialchars($error_message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Edit Supplier Form -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        Supplier: <?php echo htmlspecialchars($supplier['company_name']); ?>
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="" class="needs-validation" novalidate>
                        
                        <!-- Company Name Field -->
                        <div class="mb-3">
                            <label for="company_name" class="form-label">
                                <i class="bi bi-shop"></i> Company Name
                            </label>
                            <input type="text" class="form-control" id="company_name" 
                                   name="company_name" 
                                   value="<?php echo htmlspecialchars($supplier['company_name']); ?>" 
                                   required>
                            <div class="invalid-feedback">
                                Company name is required.
                            </div>
                        </div>

                        <!-- Contact Person Name Field -->
                        <div class="mb-3">
                            <label for="contact_name" class="form-label">
                                <i class="bi bi-person"></i> Contact Person
                            </label>
                            <input type="text" class="form-control" id="contact_name" 
                                   name="contact_name" 
                                   value="<?php echo htmlspecialchars($supplier['contact_name']); ?>" 
                                   required>
                            <div class="invalid-feedback">
                                Contact person name is required.
                            </div>
                        </div>

                        <!-- Phone Number Field -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">
                                    <i class="bi bi-telephone"></i> Phone Number
                                </label>
                                <input type="tel" class="form-control" id="phone" 
                                       name="phone" 
                                       value="<?php echo htmlspecialchars($supplier['phone']); ?>" 
                                       required>
                                <div class="invalid-feedback">
                                    Phone number is required.
                                </div>
                            </div>

                            <!-- Email Address Field -->
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    <i class="bi bi-envelope"></i> Email Address
                                </label>
                                <input type="email" class="form-control" id="email" 
                                       name="email" 
                                       value="<?php echo htmlspecialchars($supplier['email'] ?? ''); ?>">
                                <small class="text-muted">Optional</small>
                                <div class="invalid-feedback">
                                    Please enter a valid email address.
                                </div>
                            </div>
                        </div>

                        <!-- Address Field -->
                        <div class="mb-3">
                            <label for="address" class="form-label">
                                <i class="bi bi-geo-alt"></i> Address
                            </label>
                            <textarea class="form-control" id="address" name="address" 
                                      rows="3"><?php echo htmlspecialchars($supplier['address'] ?? ''); ?></textarea>
                            <small class="text-muted">Optional</small>
                        </div>

                        <!-- Supplier Metadata -->
                        <div class="alert alert-info">
                            <small>
                                <strong>Created:</strong> <?php echo $supplier['created_at']; ?>
                            </small>
                        </div>

                        <!-- Form Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Save Changes
                            </button>
                            <a href="suppliers.php" class="btn btn-secondary">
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
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Supplier Info</h5>
                </div>
                <div class="card-body">
                    <p class="mb-3">
                        <strong>ID:</strong> #<?php echo $supplier['id']; ?>
                    </p>
                    <hr>
                    <h6>Quick Actions:</h6>
                    <a href="suppliers.php" class="btn btn-sm btn-outline-secondary w-100 mb-2">
                        <i class="bi bi-arrow-left"></i> Back to Suppliers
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
